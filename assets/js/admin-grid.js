/**
 * LobbyBoard Companies screen.
 *
 * Each company shows as a read-only card with an Edit button. Edit opens one
 * company as a labeled form. "Save changes" sends the whole company in one request.
 */
( function ( wp ) {
	'use strict';

	var __ = wp.i18n.__;
	var _n = wp.i18n._n;
	var sprintf = wp.i18n.sprintf;
	var apiFetch = wp.apiFetch;
	var speak = wp.a11y.speak;

	var API = '/lobbyboard/v1';
	var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var CONTACT_FIELDS = [ 'name', 'phone', 'phone_ext', 'email' ];

	var state = { companies: [], sections: [], editor: null, picker: null };
	var nextId = 1;
	var el = {};

	/**
	 * Creates an element.
	 *
	 * @param {string} tag   Tag name.
	 * @param {Object} props Properties. Keys that start with "aria-" or "data-" become attributes.
	 * @param {Array}  kids  Child nodes or strings. Empty values are skipped.
	 * @return {Element} Element.
	 */
	function h( tag, props, kids ) {
		var node = document.createElement( tag );
		Object.keys( props || {} ).forEach( function ( key ) {
			if ( /^(aria-|data-)/.test( key ) || 'for' === key ) {
				node.setAttribute( key, props[ key ] );
			} else {
				node[ key ] = props[ key ];
			}
		} );
		( kids || [] ).forEach( function ( kid ) {
			if ( kid || 0 === kid ) {
				node.append( kid );
			}
		} );
		return node;
	}

	function button( text, className, onClick, label ) {
		var node = h( 'button', { type: 'button', className: className, textContent: text } );
		if ( label ) {
			node.setAttribute( 'aria-label', label );
		}
		node.addEventListener( 'click', onClick );
		return node;
	}

	function normalize( text ) {
		return ( text || '' ).toLowerCase().replace( /\s+/g, ' ' ).trim();
	}

	function compareNames( a, b ) {
		return a.localeCompare( b, undefined, { sensitivity: 'base', numeric: true } );
	}

	function findSection( id ) {
		return state.sections.find( function ( section ) {
			return section.id === id;
		} );
	}

	function sectionName( id ) {
		var section = findSection( id );
		return section ? section.name : '';
	}

	function errorMessage( error ) {
		return ( error && error.message ) ||
			__( 'The change could not be saved. Check your connection and try again.', 'lobbyboard' );
	}

	function showNotice( message ) {
		el.notice.textContent = message;
		el.notice.hidden = ! message;
	}

	/**
	 * Returns a company model from REST data.
	 *
	 * @param {Object} data Company from the REST response, or an empty object.
	 * @return {Object} Company.
	 */
	function toCompany( data ) {
		return {
			key: nextId++,
			id: data.id || 0,
			name: data.name || '',
			suite: data.suite || '',
			website: data.website || '',
			websiteLabel: data.website_label || '',
			visible: false !== data.visible,
			sections: ( data.sections || [] ).map( function ( section ) {
				return section.id;
			} ),
			contacts: data.contacts || [],
		};
	}

	/* ---------- Read-only card ---------- */

	function renderPills( ids ) {
		if ( ! ids.length ) {
			return h( 'p', { className: 'lobbyboard-card-warning', textContent: __( 'No section. This company does not show in the directory.', 'lobbyboard' ) } );
		}
		return h( 'ul', { className: 'lobbyboard-pills', 'aria-label': __( 'Sections', 'lobbyboard' ) }, ids.map( function ( id ) {
			return h( 'li', { className: 'lobbyboard-pill', textContent: sectionName( id ) } );
		} ) );
	}

	function renderContactList( contacts ) {
		if ( ! contacts.length ) {
			return h( 'p', { className: 'lobbyboard-card-muted', textContent: __( 'No contacts', 'lobbyboard' ) } );
		}
		return h( 'ul', { className: 'lobbyboard-card-contacts', 'aria-label': __( 'Contacts', 'lobbyboard' ) }, contacts.map( function ( contact ) {
			return h( 'li', {}, [
				h( 'span', { className: 'lobbyboard-card-contact-name', textContent: contact.name || __( '(no name)', 'lobbyboard' ) } ),
				h( 'span', { className: 'lobbyboard-card-contact-phone', textContent: contact.phone_text || contact.phone || '' } ),
				h( 'span', { className: 'lobbyboard-card-contact-email', textContent: contact.email || '' } ),
			] );
		} ) );
	}

	/**
	 * Shows the read-only card of a company.
	 *
	 * @param {Object} company Company.
	 */
	function renderCard( company ) {
		/* translators: %s: Company name. */
		var editLabel = sprintf( __( 'Edit %s', 'lobbyboard' ), company.name );
		company.editButton = button( __( 'Edit', 'lobbyboard' ), 'button', function () {
			openEditor( company );
		}, editLabel );

		company.el.className = 'lobbyboard-card' + ( company.visible ? '' : ' is-hidden' );
		company.el.textContent = '';
		company.el.append(
			h( 'div', { className: 'lobbyboard-card-head' }, [
				h( 'div', { className: 'lobbyboard-card-title' }, [
					h( 'h2', { className: 'lobbyboard-card-name', textContent: company.name } ),
					/* translators: %s: Suite number. */
					company.suite ? h( 'span', { className: 'lobbyboard-card-suite', textContent: sprintf( __( 'Suite %s', 'lobbyboard' ), company.suite ) } ) : null,
					company.website ? h( 'a', { className: 'lobbyboard-card-website', href: company.website, target: '_blank', rel: 'noopener', textContent: company.websiteLabel || company.website } ) : null,
					company.visible ? null : h( 'span', { className: 'lobbyboard-card-hidden', textContent: __( 'Hidden', 'lobbyboard' ) } ),
				] ),
				company.editButton,
			] ),
			renderPills( company.sections ),
			renderContactList( company.contacts )
		);
	}

	/* ---------- Sections in the editor ---------- */

	function closePicker() {
		var picker = state.picker;
		if ( ! picker ) {
			return;
		}
		picker.panel.hidden = true;
		picker.toggle.setAttribute( 'aria-expanded', 'false' );
		state.picker = null;
	}

	/**
	 * Opens the checkbox list of existing sections.
	 *
	 * @param {Object} form Editor state.
	 */
	function openPicker( form ) {
		closePicker();
		var filter = h( 'input', { type: 'search', className: 'lobbyboard-picker-filter', placeholder: __( 'Filter sections', 'lobbyboard' ), 'aria-label': __( 'Filter sections', 'lobbyboard' ) } );
		var list = h( 'ul', { className: 'lobbyboard-picker-list' } );

		state.sections.forEach( function ( section ) {
			var box = h( 'input', { type: 'checkbox', checked: -1 !== form.sections.indexOf( section.id ) } );
			box.addEventListener( 'change', function () {
				form.sections = form.sections.filter( function ( id ) {
					return id !== section.id;
				} );
				if ( box.checked ) {
					form.sections.push( section.id );
				}
				renderEditorChips( form );
			} );
			list.append( h( 'li', { 'data-name': normalize( section.name ) }, [ h( 'label', {}, [ box, ' ', section.name ] ) ] ) );
		} );

		filter.addEventListener( 'input', function () {
			var query = normalize( filter.value );
			Array.prototype.forEach.call( list.children, function ( item ) {
				item.hidden = -1 === item.dataset.name.indexOf( query );
			} );
		} );

		form.picker.textContent = '';
		form.picker.append( filter, list, button( __( 'Done', 'lobbyboard' ), 'button button-small', function () {
			closePicker();
			form.selectButton.focus();
		} ) );
		form.picker.hidden = false;
		form.selectButton.setAttribute( 'aria-expanded', 'true' );
		state.picker = { panel: form.picker, toggle: form.selectButton };
		filter.focus();
	}

	function renderEditorChips( form ) {
		form.chips.textContent = '';
		if ( ! form.sections.length ) {
			form.chips.append( h( 'li', { className: 'lobbyboard-chips-empty', textContent: __( 'No sections selected', 'lobbyboard' ) } ) );
			return;
		}
		form.sections.forEach( function ( id ) {
			var name = sectionName( id );
			/* translators: %s: Section name. */
			var removeLabel = sprintf( __( 'Remove section %s', 'lobbyboard' ), name );
			var remove = button( '×', 'lobbyboard-chip-remove', function () {
				form.sections = form.sections.filter( function ( sectionId ) {
					return sectionId !== id;
				} );
				renderEditorChips( form );
				form.selectButton.focus();
			}, removeLabel );
			form.chips.append( h( 'li', { className: 'lobbyboard-chip' }, [ h( 'span', { textContent: name } ), remove ] ) );
		} );
	}

	function openAddSectionDialog( form ) {
		closePicker();
		el.dialogForm = form;
		el.dialogInput.value = '';
		el.dialogError.hidden = true;
		el.dialog.showModal();
		el.dialogInput.focus();
	}

	/**
	 * Creates the section, or uses the existing section with that name, and adds it to the open editor.
	 *
	 * @param {Event} event Submit event.
	 */
	function submitAddSection( event ) {
		event.preventDefault();
		var form = el.dialogForm;
		var name = el.dialogInput.value.trim();
		if ( ! name || ! form ) {
			return;
		}
		var existing = state.sections.find( function ( section ) {
			return normalize( section.name ) === normalize( name );
		} );
		var request = existing ? Promise.resolve( existing ) : apiFetch( { path: API + '/sections', method: 'POST', data: { name: name } } );

		el.dialogSubmit.disabled = true;
		request.then( function ( section ) {
			if ( ! findSection( section.id ) ) {
				state.sections.push( section );
				refreshSectionFilter();
			}
			if ( -1 === form.sections.indexOf( section.id ) ) {
				form.sections.push( section.id );
			}
			renderEditorChips( form );
			el.dialog.close();
			/* translators: %s: Section name. */
			speak( sprintf( __( 'Section %s added. Select "Save changes" to keep it.', 'lobbyboard' ), section.name ) );
		} ).catch( function ( error ) {
			el.dialogError.textContent = errorMessage( error );
			el.dialogError.hidden = false;
		} ).then( function () {
			el.dialogSubmit.disabled = false;
		} );
	}

	/* ---------- Contacts in the editor ---------- */

	function contactEditorRow( form, contact ) {
		var labels = {
			name: __( 'Name', 'lobbyboard' ),
			phone: __( 'Phone', 'lobbyboard' ),
			phone_ext: __( 'Ext.', 'lobbyboard' ),
			email: __( 'Email', 'lobbyboard' ),
		};
		var row = h( 'tr', { className: 'lobbyboard-contact-row' } );
		CONTACT_FIELDS.forEach( function ( key ) {
			var value = 'phone' === key ? ( contact.phone_input || contact.phone || '' ) : ( contact[ key ] || '' );
			var input = h( 'input', {
				type: 'email' === key ? 'email' : 'text',
				className: 'lobbyboard-input',
				value: value,
				'data-field': key,
				'aria-label': labels[ key ],
			} );
			row.append( h( 'td', { className: 'lobbyboard-contact-cell-' + key, 'data-label': labels[ key ] }, [ input ] ) );
		} );
		row.append( h( 'td', { className: 'lobbyboard-contact-actions' }, [
			button( __( 'Remove', 'lobbyboard' ), 'button-link button-link-delete', function () {
				var next = row.nextElementSibling || row.previousElementSibling;
				row.remove();
				( next ? next.querySelector( 'input' ) : form.addContactButton ).focus();
			}, __( 'Remove this contact', 'lobbyboard' ) ),
		] ) );
		return row;
	}

	function contactsFieldset( form, contacts ) {
		var head = [ __( 'Name', 'lobbyboard' ), __( 'Phone', 'lobbyboard' ), __( 'Ext.', 'lobbyboard' ), __( 'Email', 'lobbyboard' ), '' ];
		form.contactsBody = h( 'tbody', {}, contacts.map( function ( contact ) {
			return contactEditorRow( form, contact );
		} ) );
		form.addContactButton = button( __( 'Add contact', 'lobbyboard' ), 'button', function () {
			var row = contactEditorRow( form, {} );
			form.contactsBody.append( row );
			row.querySelector( 'input' ).focus();
		} );
		return h( 'fieldset', { className: 'lobbyboard-field' }, [
			h( 'legend', { textContent: __( 'Contacts', 'lobbyboard' ) } ),
			h( 'p', { className: 'description', textContent: __( 'Contacts show in order of last name.', 'lobbyboard' ) } ),
			h( 'table', { className: 'lobbyboard-contacts' }, [
				h( 'thead', {}, [ h( 'tr', {}, head.map( function ( text ) {
					return h( 'th', { scope: 'col', textContent: text } );
				} ) ) ] ),
				form.contactsBody,
			] ),
			form.addContactButton,
		] );
	}

	/* ---------- Editor ---------- */

	function field( id, labelText, input, help ) {
		input.id = id;
		var kids = [ h( 'label', { 'for': id, textContent: labelText } ), input ];
		if ( help ) {
			input.setAttribute( 'aria-describedby', id + '-help' );
			kids.push( h( 'span', { className: 'description', id: id + '-help', textContent: help } ) );
		}
		return h( 'div', { className: 'lobbyboard-field' }, kids );
	}

	/**
	 * Returns the values in the editor.
	 *
	 * @param {Object} form Editor state.
	 * @return {Object} Company data for the REST request.
	 */
	function collect( form ) {
		var contacts = Array.prototype.map.call( form.contactsBody.children, function ( row ) {
			var contact = {};
			row.querySelectorAll( 'input[data-field]' ).forEach( function ( input ) {
				contact[ input.dataset.field ] = input.value.trim();
			} );
			return contact;
		} ).filter( function ( contact ) {
			return CONTACT_FIELDS.some( function ( key ) {
				return contact[ key ];
			} );
		} );
		return {
			name: form.name.value.trim(),
			visible: form.visible.checked,
			suite: form.suite.value.trim(),
			website: form.website.value.trim(),
			sections: form.sections.slice(),
			contacts: contacts,
		};
	}

	/**
	 * Returns the error messages for the values, and marks the invalid fields.
	 *
	 * @param {Object} form Editor state.
	 * @return {string[]} Messages. Empty when the values are valid.
	 */
	function validate( form ) {
		var errors = [];
		form.el.querySelectorAll( '[aria-invalid]' ).forEach( function ( input ) {
			input.removeAttribute( 'aria-invalid' );
		} );
		if ( ! form.name.value.trim() ) {
			form.name.setAttribute( 'aria-invalid', 'true' );
			errors.push( __( 'Enter a company name.', 'lobbyboard' ) );
		}
		form.contactsBody.querySelectorAll( 'input[data-field="email"]' ).forEach( function ( input ) {
			var value = input.value.trim();
			if ( value && ! EMAIL_PATTERN.test( value ) ) {
				input.setAttribute( 'aria-invalid', 'true' );
				/* translators: %s: Email address. */
				errors.push( sprintf( __( '"%s" is not a valid email address.', 'lobbyboard' ), value ) );
			}
		} );
		return errors;
	}

	function showErrors( form, messages ) {
		form.errors.textContent = '';
		form.errors.hidden = ! messages.length;
		if ( messages.length ) {
			form.errors.append(
				h( 'p', { textContent: __( 'The company was not saved:', 'lobbyboard' ) } ),
				h( 'ul', {}, messages.map( function ( message ) {
					return h( 'li', { textContent: message } );
				} ) )
			);
			form.errors.focus();
		}
	}

	function isDirty( form ) {
		return JSON.stringify( collect( form ) ) !== form.initial;
	}

	function removeCompany( company ) {
		company.el.remove();
		state.companies = state.companies.filter( function ( item ) {
			return item !== company;
		} );
		updateCount();
		el.add.focus();
	}

	/**
	 * Closes the editor. Asks first when it has unsaved changes.
	 *
	 * @param {boolean} force True to close without asking.
	 * @return {boolean} True when the editor closed.
	 */
	function closeEditor( force ) {
		var form = state.editor;
		if ( ! form ) {
			return true;
		}
		if ( ! force && isDirty( form ) && ! window.confirm( __( 'Discard your unsaved changes to this company?', 'lobbyboard' ) ) ) {
			return false;
		}
		closePicker();
		state.editor = null;
		if ( form.company.id ) {
			renderCard( form.company );
			form.company.editButton.focus();
		} else {
			removeCompany( form.company );
		}
		return true;
	}

	function flash( company, text ) {
		var badge = h( 'span', { className: 'lobbyboard-card-saved', textContent: text } );
		company.el.querySelector( '.lobbyboard-card-title' ).append( badge );
		window.setTimeout( function () {
			badge.remove();
		}, 4000 );
	}

	function saveEditor( form ) {
		var errors = validate( form );
		var company = form.company;
		if ( errors.length ) {
			showErrors( form, errors );
			return;
		}
		showErrors( form, [] );
		form.saveButton.disabled = true;
		form.saveButton.textContent = __( 'Saving…', 'lobbyboard' );
		apiFetch( {
			path: API + '/companies' + ( company.id ? '/' + company.id : '' ),
			method: company.id ? 'PUT' : 'POST',
			data: collect( form ),
		} ).then( function ( response ) {
			Object.assign( company, toCompany( response ), { key: company.key, el: company.el } );
			closeEditor( true );
			/* translators: %s: Company name. */
			speak( sprintf( __( '%s saved.', 'lobbyboard' ), company.name ) );
			flash( company, __( 'Saved', 'lobbyboard' ) );
		} ).catch( function ( error ) {
			showErrors( form, [ errorMessage( error ) ] );
			form.saveButton.disabled = false;
			form.saveButton.textContent = __( 'Save changes', 'lobbyboard' );
		} );
	}

	function deleteFromEditor( form ) {
		var company = form.company;
		/* translators: %s: Company name. */
		if ( ! window.confirm( sprintf( __( 'Move "%s" to the Trash? It will no longer show in the directory.', 'lobbyboard' ), company.name ) ) ) {
			return;
		}
		apiFetch( { path: API + '/companies/' + company.id, method: 'DELETE' } ).then( function () {
			state.editor = null;
			removeCompany( company );
			/* translators: %s: Company name. */
			speak( sprintf( __( '%s moved to the Trash.', 'lobbyboard' ), company.name ) );
		} ).catch( function ( error ) {
			showErrors( form, [ errorMessage( error ) ] );
		} );
	}

	function sectionsFieldset( form ) {
		form.chips = h( 'ul', { className: 'lobbyboard-chips' } );
		form.picker = h( 'div', { className: 'lobbyboard-picker', id: form.prefix + '-picker', hidden: true } );
		form.selectButton = button( __( 'Select sections', 'lobbyboard' ), 'button button-small', function () {
			if ( state.picker && state.picker.panel === form.picker ) {
				closePicker();
			} else {
				openPicker( form );
			}
		} );
		form.selectButton.setAttribute( 'aria-expanded', 'false' );
		form.selectButton.setAttribute( 'aria-controls', form.picker.id );
		renderEditorChips( form );
		return h( 'fieldset', { className: 'lobbyboard-field lobbyboard-sections-field' }, [
			h( 'legend', { textContent: __( 'Sections', 'lobbyboard' ) } ),
			h( 'div', { className: 'lobbyboard-chips-box' }, [ form.chips ] ),
			h( 'div', { className: 'lobbyboard-section-actions' }, [
				form.selectButton,
				button( __( 'Add new section', 'lobbyboard' ), 'button button-small', function () {
					openAddSectionDialog( form );
				} ),
			] ),
			form.picker,
		] );
	}

	function editorActions( form ) {
		form.saveButton = h( 'button', { type: 'submit', className: 'button button-primary', textContent: __( 'Save changes', 'lobbyboard' ) } );
		return h( 'div', { className: 'lobbyboard-editor-actions' }, [
			form.saveButton,
			button( __( 'Cancel', 'lobbyboard' ), 'button', function () {
				closeEditor( false );
			} ),
			form.company.id ? button( __( 'Delete company', 'lobbyboard' ), 'button-link button-link-delete lobbyboard-editor-delete', function () {
				deleteFromEditor( form );
			} ) : null,
		] );
	}

	/**
	 * Opens a company as a labeled form. Only one company is open at a time.
	 *
	 * @param {Object} company Company.
	 */
	function openEditor( company ) {
		if ( ( state.editor && state.editor.company === company ) || ! closeEditor( false ) ) {
			return;
		}
		var form = { company: company, sections: company.sections.slice(), prefix: 'lobbyboard-edit-' + company.key };
		form.name = h( 'input', { type: 'text', className: 'lobbyboard-input', value: company.name, required: true } );
		form.suite = h( 'input', { type: 'text', className: 'lobbyboard-input', value: company.suite } );
		// Show "example.com" for an https address. Show an http address in full, so a save keeps http.
		var websiteValue = /^https:\/\//i.test( company.website ) ? company.websiteLabel : company.website;
		form.website = h( 'input', { type: 'text', className: 'lobbyboard-input', value: websiteValue, inputMode: 'url' } );
		form.visible = h( 'input', { type: 'checkbox', checked: company.visible, id: form.prefix + '-visible' } );
		form.errors = h( 'div', { className: 'notice notice-error inline lobbyboard-editor-errors', tabIndex: -1, hidden: true } );

		form.el = h( 'form', { className: 'lobbyboard-editor', noValidate: true, 'aria-labelledby': form.prefix + '-title' }, [
			h( 'h2', { id: form.prefix + '-title', className: 'lobbyboard-editor-title', textContent: company.id ? __( 'Edit company', 'lobbyboard' ) : __( 'New company', 'lobbyboard' ) } ),
			form.errors,
			h( 'div', { className: 'lobbyboard-field-row' }, [
				field( form.prefix + '-name', __( 'Company name (required)', 'lobbyboard' ), form.name ),
				field( form.prefix + '-suite', __( 'Suite', 'lobbyboard' ), form.suite ),
			] ),
			field( form.prefix + '-website', __( 'Website', 'lobbyboard' ), form.website, __( 'Optional. For example: example.com. The company name links to it in the directory.', 'lobbyboard' ) ),
			h( 'div', { className: 'lobbyboard-field' }, [
				h( 'label', { 'for': form.prefix + '-visible', className: 'lobbyboard-checkbox-label' }, [ form.visible, ' ', __( 'Show in the directory', 'lobbyboard' ) ] ),
				h( 'span', { className: 'description', textContent: __( 'Clear this box to hide the company without deleting it. A section with only hidden companies does not show.', 'lobbyboard' ) } ),
			] ),
			sectionsFieldset( form ),
			contactsFieldset( form, company.contacts ),
			editorActions( form ),
		] );

		form.el.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			saveEditor( form );
		} );
		form.el.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ! el.dialog.open ) {
				event.preventDefault();
				closeEditor( false );
			}
		} );

		company.el.className = 'lobbyboard-card is-editing';
		company.el.hidden = false;
		company.el.textContent = '';
		company.el.append( form.el );
		form.initial = JSON.stringify( collect( form ) );
		state.editor = form;
		form.name.focus();
	}

	/* ---------- List, filter, and setup ---------- */

	function refreshSectionFilter() {
		state.sections.sort( function ( a, b ) {
			return compareNames( a.name, b.name );
		} );
		var current = el.sectionFilter.value;
		el.sectionFilter.length = 1;
		state.sections.forEach( function ( section ) {
			el.sectionFilter.append( h( 'option', { value: String( section.id ), textContent: section.name } ) );
		} );
		el.sectionFilter.value = current;
	}

	function companyMatches( company, query, sectionId ) {
		if ( sectionId && -1 === company.sections.indexOf( sectionId ) ) {
			return false;
		}
		if ( ! query ) {
			return true;
		}
		var text = [ company.name, company.suite ]
			.concat( company.sections.map( sectionName ) )
			.concat( company.contacts.map( function ( contact ) {
				return contact.name;
			} ) );
		return text.some( function ( value ) {
			return -1 !== normalize( value ).indexOf( query );
		} );
	}

	function updateCount() {
		var shown = state.companies.filter( function ( company ) {
			return ! company.el.hidden;
		} ).length;
		var total = state.companies.length;
		el.count.textContent = shown === total
			/* translators: %d: Number of companies. */
			? sprintf( _n( '%d company', '%d companies', total, 'lobbyboard' ), total )
			/* translators: 1: Number of companies shown. 2: Total number of companies. */
			: sprintf( __( '%1$d of %2$d companies', 'lobbyboard' ), shown, total );
	}

	function applyFilter() {
		var query = normalize( el.search.value );
		var sectionId = parseInt( el.sectionFilter.value, 10 ) || 0;
		state.companies.forEach( function ( company ) {
			// Keep the open editor visible so that the user can finish it.
			var isOpen = state.editor && state.editor.company === company;
			company.el.hidden = ! isOpen && ! companyMatches( company, query, sectionId );
		} );
		updateCount();
	}

	function addCompany() {
		if ( ! closeEditor( false ) ) {
			return;
		}
		var company = toCompany( {} );
		company.el = h( 'li' );
		state.companies.unshift( company );
		el.body.prepend( company.el );
		updateCount();
		openEditor( company );
	}

	function copyShortcode() {
		var status = document.getElementById( 'lobbyboard-copy-status' );
		var text = document.getElementById( 'lobbyboard-shortcode' ).textContent;
		var fail = function () {
			status.textContent = __( 'Select the shortcode and copy it.', 'lobbyboard' );
		};
		if ( ! navigator.clipboard ) {
			fail();
			return;
		}
		navigator.clipboard.writeText( text ).then( function () {
			status.textContent = __( 'Copied.', 'lobbyboard' );
		}, fail );
	}

	function render( companies, sections ) {
		state.sections = sections;
		refreshSectionFilter();
		companies.sort( function ( a, b ) {
			return compareNames( a.name, b.name );
		} );
		el.body.textContent = '';
		companies.forEach( function ( data ) {
			var company = toCompany( data );
			company.el = h( 'li' );
			renderCard( company );
			state.companies.push( company );
			el.body.append( company.el );
		} );
		if ( ! companies.length ) {
			showNotice( __( 'No companies yet. Select "Add company" or use the Import screen.', 'lobbyboard' ) );
		}
		el.add.disabled = false;
		updateCount();
	}

	function bindDialog() {
		el.dialog = document.getElementById( 'lobbyboard-section-dialog' );
		el.dialogInput = document.getElementById( 'lobbyboard-new-section-name' );
		el.dialogError = document.getElementById( 'lobbyboard-section-dialog-error' );
		el.dialogSubmit = el.dialog.querySelector( '[type="submit"]' );
		document.getElementById( 'lobbyboard-section-form' ).addEventListener( 'submit', submitAddSection );
		document.getElementById( 'lobbyboard-section-dialog-cancel' ).addEventListener( 'click', function () {
			el.dialog.close();
		} );
		el.dialog.addEventListener( 'close', function () {
			if ( el.dialogForm && state.editor === el.dialogForm ) {
				el.dialogForm.selectButton.focus();
			}
		} );
	}

	function bindGlobalEvents() {
		document.addEventListener( 'click', function ( event ) {
			var picker = state.picker;
			if ( picker && ! picker.panel.contains( event.target ) && ! picker.toggle.contains( event.target ) ) {
				closePicker();
			}
		} );
		// Escape in the section list closes only the list, not the whole editor.
		document.addEventListener( 'keydown', function ( event ) {
			var picker = state.picker;
			if ( picker && 'Escape' === event.key ) {
				event.stopPropagation();
				event.preventDefault();
				closePicker();
				picker.toggle.focus();
			}
		}, true );
		window.addEventListener( 'beforeunload', function ( event ) {
			if ( state.editor && isDirty( state.editor ) ) {
				event.preventDefault();
				event.returnValue = '';
			}
		} );
	}

	function init() {
		var debounce = null;
		el.body = document.getElementById( 'lobbyboard-grid-body' );
		if ( ! el.body ) {
			return;
		}
		el.add = document.getElementById( 'lobbyboard-add-company' );
		el.search = document.getElementById( 'lobbyboard-grid-search' );
		el.sectionFilter = document.getElementById( 'lobbyboard-grid-section' );
		el.count = document.getElementById( 'lobbyboard-grid-count' );
		el.notice = document.getElementById( 'lobbyboard-grid-notice' );
		bindDialog();
		bindGlobalEvents();

		el.add.addEventListener( 'click', function () {
			showNotice( '' );
			addCompany();
		} );
		el.search.addEventListener( 'input', function () {
			window.clearTimeout( debounce );
			debounce = window.setTimeout( applyFilter, 150 );
		} );
		el.sectionFilter.addEventListener( 'change', applyFilter );
		document.getElementById( 'lobbyboard-copy-shortcode' ).addEventListener( 'click', copyShortcode );

		Promise.all( [
			apiFetch( { path: API + '/companies' } ),
			apiFetch( { path: API + '/sections' } ),
		] ).then( function ( results ) {
			render( results[ 0 ], results[ 1 ] );
		} ).catch( function ( error ) {
			el.body.textContent = '';
			showNotice( errorMessage( error ) );
		} );
	}

	init();
}( window.wp ) );
