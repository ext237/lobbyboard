/**
 * LobbyBoard Companies grid.
 *
 * Each company is one row of inputs, with its contacts below it. A change saves
 * when the input loses focus or when the user presses Enter. Escape restores
 * the last saved value.
 */
( function ( wp ) {
	'use strict';

	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var apiFetch = wp.apiFetch;
	var speak = wp.a11y.speak;

	var API = '/lobbyboard/v1';
	var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	var COLUMN_COUNT = 4;

	var state = { companies: [], sections: [], dialogCompany: null, openPicker: null };
	var nextRowId = 1;
	var el = {};

	/**
	 * Creates an element.
	 *
	 * @param {string} tag   Tag name.
	 * @param {Object} props Properties. Keys that start with "aria-" or "data-" become attributes.
	 * @param {Array}  kids  Child nodes or strings.
	 * @return {Element} Element.
	 */
	function h( tag, props, kids ) {
		var node = document.createElement( tag );
		Object.keys( props || {} ).forEach( function ( key ) {
			if ( /^(aria-|data-)/.test( key ) ) {
				node.setAttribute( key, props[ key ] );
			} else {
				node[ key ] = props[ key ];
			}
		} );
		( kids || [] ).forEach( function ( kid ) {
			node.append( kid );
		} );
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

	function errorMessage( error ) {
		return ( error && error.message ) ||
			__( 'The change could not be saved. Check your connection and try again.', 'lobbyboard' );
	}

	function showNotice( message ) {
		el.notice.textContent = message;
		el.notice.hidden = ! message;
	}

	/**
	 * Shows the save state of one company row.
	 *
	 * @param {Object} company Company.
	 * @param {string} status  "saving", "saved", "error", or "".
	 * @param {string} message Optional message for the error state.
	 */
	function setStatus( company, status, message ) {
		var labels = {
			saving: __( 'Saving…', 'lobbyboard' ),
			saved: __( 'Saved', 'lobbyboard' ),
			error: __( 'Error', 'lobbyboard' ),
		};
		company.statusEl.className = 'lobbyboard-status' + ( status ? ' is-' + status : '' );
		company.statusEl.textContent = status ? labels[ status ] + ( message ? ': ' + message : '' ) : '';
		if ( 'error' === status ) {
			speak( company.statusEl.textContent, 'assertive' );
		}
	}

	/**
	 * Returns the full data of a company for the create request.
	 *
	 * @param {Object} company Company.
	 * @return {Object} Request data.
	 */
	function companyData( company ) {
		return {
			name: company.name,
			suite: company.suite,
			website: company.website,
			sections: company.sections.slice(),
			contacts: company.contacts.map( function ( contact ) {
				return Object.assign( {}, contact );
			} ),
		};
	}

	/**
	 * Saves a change. Saves for one company run in order.
	 *
	 * A new company is created on its first save with a name. Until then, changes stay in the row.
	 *
	 * @param {Object} company Company.
	 * @param {Object} patch   Changed fields.
	 * @return {Promise} Resolves when the save completes or fails.
	 */
	function save( company, patch ) {
		company.queue = company.queue.then( function () {
			var request;
			if ( company.id ) {
				request = { path: API + '/companies/' + company.id, method: 'PUT', data: patch };
			} else if ( company.name ) {
				request = { path: API + '/companies', method: 'POST', data: companyData( company ) };
			} else {
				setStatus( company, '', '' );
				return null;
			}
			setStatus( company, 'saving', '' );
			return apiFetch( request ).then( function ( data ) {
				company.id = data.id;
				company.website = data.website;
				company.savedWebsite = data.website;
				setStatus( company, 'saved', '' );
			} );
		} ).catch( function ( error ) {
			setStatus( company, 'error', errorMessage( error ) );
		} );
		return company.queue;
	}

	/**
	 * Adds save-on-blur, Enter, and Escape behavior to a text input.
	 *
	 * @param {Element}  input    Input.
	 * @param {Function} getSaved Returns the last saved value.
	 * @param {Function} commit   Receives the new trimmed value.
	 */
	function bindField( input, getSaved, commit ) {
		function commitIfChanged() {
			var value = input.value.trim();
			if ( value !== getSaved() ) {
				commit( value );
			}
		}
		input.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key ) {
				event.preventDefault();
				commitIfChanged();
			} else if ( 'Escape' === event.key ) {
				event.preventDefault();
				input.value = getSaved();
				input.removeAttribute( 'aria-invalid' );
			}
		} );
		input.addEventListener( 'blur', commitIfChanged );
	}

	function textInput( value, label, className, placeholder ) {
		return h( 'input', {
			type: 'text',
			value: value || '',
			className: 'lobbyboard-input ' + ( className || '' ),
			placeholder: placeholder || '',
			'aria-label': label,
		} );
	}

	function smallButton( text, label, className, onClick ) {
		var button = h( 'button', { type: 'button', className: 'button button-small ' + ( className || '' ), textContent: text, 'aria-label': label || text } );
		button.addEventListener( 'click', onClick );
		return button;
	}

	/* ---------- Sections ---------- */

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

	function setSections( company, ids ) {
		company.sections = ids;
		renderChips( company );
		save( company, { sections: ids.slice() } );
	}

	function renderChips( company ) {
		company.chipsEl.textContent = '';
		if ( ! company.sections.length ) {
			company.chipsEl.append( h( 'li', { className: 'lobbyboard-chips-empty', textContent: __( 'No sections. The company does not show in the directory.', 'lobbyboard' ) } ) );
			return;
		}
		company.sections.forEach( function ( id ) {
			var section = findSection( id );
			var name = section ? section.name : String( id );
			var remove = h( 'button', {
				type: 'button',
				className: 'lobbyboard-chip-remove',
				textContent: '×',
				/* translators: %s: Section name. */
				'aria-label': sprintf( __( 'Remove section %s', 'lobbyboard' ), name ),
			} );
			remove.addEventListener( 'click', function () {
				setSections( company, company.sections.filter( function ( sectionId ) {
					return sectionId !== id;
				} ) );
				company.selectButton.focus();
			} );
			company.chipsEl.append( h( 'li', { className: 'lobbyboard-chip' }, [ h( 'span', { textContent: name } ), remove ] ) );
		} );
	}

	function closePicker() {
		var company = state.openPicker;
		if ( ! company ) {
			return;
		}
		company.picker.hidden = true;
		company.selectButton.setAttribute( 'aria-expanded', 'false' );
		state.openPicker = null;
	}

	/**
	 * Opens the list of existing sections, with a checkbox for each section.
	 *
	 * @param {Object} company Company.
	 */
	function openPicker( company ) {
		closePicker();
		var filter = h( 'input', { type: 'search', className: 'lobbyboard-picker-filter', placeholder: __( 'Filter sections', 'lobbyboard' ), 'aria-label': __( 'Filter sections', 'lobbyboard' ) } );
		var list = h( 'ul', { className: 'lobbyboard-picker-list' } );
		var done = smallButton( __( 'Done', 'lobbyboard' ), '', 'button-primary', function () {
			closePicker();
			company.selectButton.focus();
		} );

		state.sections.forEach( function ( section ) {
			var box = h( 'input', { type: 'checkbox', checked: -1 !== company.sections.indexOf( section.id ) } );
			box.addEventListener( 'change', function () {
				var ids = company.sections.filter( function ( id ) {
					return id !== section.id;
				} );
				if ( box.checked ) {
					ids.push( section.id );
				}
				setSections( company, ids );
			} );
			list.append( h( 'li', { 'data-name': normalize( section.name ) }, [ h( 'label', {}, [ box, ' ', section.name ] ) ] ) );
		} );

		filter.addEventListener( 'input', function () {
			var query = normalize( filter.value );
			Array.prototype.forEach.call( list.children, function ( item ) {
				item.hidden = -1 === item.dataset.name.indexOf( query );
			} );
		} );

		company.picker.textContent = '';
		company.picker.append( filter, list, done );
		company.picker.hidden = false;
		company.selectButton.setAttribute( 'aria-expanded', 'true' );
		state.openPicker = company;
		filter.focus();
	}

	function openAddSectionDialog( company ) {
		closePicker();
		state.dialogCompany = company;
		el.dialogInput.value = '';
		el.dialogError.hidden = true;
		el.dialog.showModal();
		el.dialogInput.focus();
	}

	/**
	 * Creates the section from the dialog, or uses the existing section with that name, and adds it to the company.
	 *
	 * @param {Event} event Submit event.
	 */
	function submitAddSection( event ) {
		event.preventDefault();
		var company = state.dialogCompany;
		var name = el.dialogInput.value.trim();
		if ( ! name || ! company ) {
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
			if ( -1 === company.sections.indexOf( section.id ) ) {
				setSections( company, company.sections.concat( section.id ) );
			}
			el.dialog.close();
			company.addSectionButton.focus();
			/* translators: %s: Section name. */
			speak( sprintf( __( 'Section %s added.', 'lobbyboard' ), section.name ) );
		} ).catch( function ( error ) {
			el.dialogError.textContent = errorMessage( error );
			el.dialogError.hidden = false;
		} ).then( function () {
			el.dialogSubmit.disabled = false;
		} );
	}

	function sectionsCell( company ) {
		company.chipsEl = h( 'ul', { className: 'lobbyboard-chips' } );
		company.picker = h( 'div', { className: 'lobbyboard-picker', hidden: true, id: 'lobbyboard-picker-' + company.rowId } );
		company.selectButton = smallButton( __( 'Select', 'lobbyboard' ), __( 'Select sections', 'lobbyboard' ), '', function () {
			if ( state.openPicker === company ) {
				closePicker();
			} else {
				openPicker( company );
			}
		} );
		company.selectButton.setAttribute( 'aria-expanded', 'false' );
		company.selectButton.setAttribute( 'aria-controls', company.picker.id );
		company.addSectionButton = smallButton( __( 'Add new', 'lobbyboard' ), __( 'Add a new section', 'lobbyboard' ), '', function () {
			openAddSectionDialog( company );
		} );
		renderChips( company );
		return h( 'td', { className: 'lobbyboard-col-sections' }, [
			h( 'div', { className: 'lobbyboard-chips-box' }, [ company.chipsEl ] ),
			h( 'div', { className: 'lobbyboard-section-actions' }, [ company.selectButton, company.addSectionButton ] ),
			company.picker,
		] );
	}

	/* ---------- Contacts ---------- */

	/**
	 * Validates the email fields and saves the contacts when all are valid.
	 *
	 * @param {Object} company Company.
	 */
	function saveContacts( company ) {
		var invalid = company.contacts.findIndex( function ( contact ) {
			return contact.email && ! EMAIL_PATTERN.test( contact.email );
		} );
		if ( -1 !== invalid ) {
			setStatus( company, 'error', sprintf(
				/* translators: %d: Contact number, starting at 1. */
				__( 'Contact %d has an email address that is not valid. It was not saved.', 'lobbyboard' ),
				invalid + 1
			) );
			return;
		}
		save( company, { contacts: companyData( company ).contacts } );
	}

	function contactRow( company, contact, index ) {
		var fields = {
			name: __( 'Contact name', 'lobbyboard' ),
			phone: __( 'Phone', 'lobbyboard' ),
			phone_ext: __( 'Ext.', 'lobbyboard' ),
			email: __( 'Email', 'lobbyboard' ),
		};
		var cells = Object.keys( fields ).map( function ( field ) {
			/* translators: 1: Field name. 2: Contact number. */
			var label = sprintf( __( '%1$s, contact %2$d', 'lobbyboard' ), fields[ field ], index + 1 );
			var input = textInput( contact[ field ], label, 'lobbyboard-contact-' + field, fields[ field ] );
			if ( 'email' === field && contact.email && ! EMAIL_PATTERN.test( contact.email ) ) {
				input.setAttribute( 'aria-invalid', 'true' );
			}
			bindField( input, function () {
				return contact[ field ] || '';
			}, function ( value ) {
				contact[ field ] = value;
				if ( 'email' === field && value && ! EMAIL_PATTERN.test( value ) ) {
					input.setAttribute( 'aria-invalid', 'true' );
				} else if ( 'email' === field ) {
					input.removeAttribute( 'aria-invalid' );
				}
				saveContacts( company );
			} );
			return h( 'td', { className: 'lobbyboard-contact-cell-' + field }, [ input ] );
		} );
		/* translators: %d: Contact number. */
		var remove = smallButton( '×', sprintf( __( 'Remove contact %d', 'lobbyboard' ), index + 1 ), 'lobbyboard-contact-remove', function () {
			company.contacts.splice( index, 1 );
			renderContacts( company );
			saveContacts( company );
			company.addContactButton.focus();
		} );
		cells.push( h( 'td', { className: 'lobbyboard-contact-actions' }, [ remove ] ) );
		return h( 'tr', {}, cells );
	}

	function renderContacts( company ) {
		company.contactsBody.textContent = '';
		company.contacts.forEach( function ( contact, index ) {
			company.contactsBody.append( contactRow( company, contact, index ) );
		} );
	}

	function contactsRow( company ) {
		company.contactsBody = h( 'tbody' );
		company.addContactButton = smallButton( __( '+ Add contact', 'lobbyboard' ), '', 'lobbyboard-add-contact', function () {
			company.contacts.push( { name: '', phone: '', phone_ext: '', email: '' } );
			renderContacts( company );
			company.contactsBody.lastChild.querySelector( 'input' ).focus();
		} );
		renderContacts( company );
		company.contactsRow = h( 'tr', { className: 'lobbyboard-contacts-row' }, [
			h( 'td', { colSpan: COLUMN_COUNT }, [
				h( 'table', { className: 'lobbyboard-contacts', 'aria-label': __( 'Contacts', 'lobbyboard' ) }, [ company.contactsBody ] ),
				company.addContactButton,
			] ),
		] );
	}

	/* ---------- Company rows ---------- */

	function deleteCompany( company ) {
		var name = company.name || __( 'this company', 'lobbyboard' );
		/* translators: %s: Company name. */
		if ( ! window.confirm( sprintf( __( 'Move "%s" to the Trash?', 'lobbyboard' ), name ) ) ) {
			return;
		}
		var done = function () {
			company.row.remove();
			company.contactsRow.remove();
			state.companies = state.companies.filter( function ( item ) {
				return item !== company;
			} );
			updateCount();
			/* translators: %s: Company name. */
			speak( sprintf( __( '%s moved to the Trash.', 'lobbyboard' ), name ) );
		};
		if ( ! company.id ) {
			done();
			return;
		}
		company.queue = company.queue.then( function () {
			setStatus( company, 'saving', '' );
			return apiFetch( { path: API + '/companies/' + company.id, method: 'DELETE' } ).then( done );
		} ).catch( function ( error ) {
			setStatus( company, 'error', errorMessage( error ) );
		} );
	}

	function companyRow( company ) {
		var nameInput = textInput( company.name, __( 'Company name', 'lobbyboard' ), 'lobbyboard-name-input', __( 'Company name', 'lobbyboard' ) );
		var suiteInput = textInput( company.suite, __( 'Suite', 'lobbyboard' ), 'lobbyboard-suite-input', __( 'Suite', 'lobbyboard' ) );
		var websiteInput = textInput( company.website, __( 'Company website', 'lobbyboard' ), 'lobbyboard-website-input', __( 'Website, such as example.com', 'lobbyboard' ) );
		var deleteButton = h( 'button', {
			type: 'button',
			className: 'button-link lobbyboard-delete',
			/* translators: %s: Company name. */
			'aria-label': sprintf( __( 'Delete %s', 'lobbyboard' ), company.name || __( 'company', 'lobbyboard' ) ),
			title: __( 'Delete', 'lobbyboard' ),
		}, [ h( 'span', { className: 'dashicons dashicons-trash', 'aria-hidden': 'true' } ) ] );

		bindField( nameInput, function () {
			return company.name;
		}, function ( value ) {
			if ( ! value && company.id ) {
				nameInput.value = company.name;
				setStatus( company, 'error', __( 'Enter a company name.', 'lobbyboard' ) );
				return;
			}
			company.name = value;
			/* translators: %s: Company name. */
			deleteButton.setAttribute( 'aria-label', sprintf( __( 'Delete %s', 'lobbyboard' ), value ) );
			save( company, { name: value } );
		} );
		bindField( suiteInput, function () {
			return company.suite;
		}, function ( value ) {
			company.suite = value;
			save( company, { suite: value } );
		} );
		bindField( websiteInput, function () {
			return company.website;
		}, function ( value ) {
			company.website = value;
			save( company, { website: value } ).then( function () {
				// Show the stored form, such as "https://example.com", unless the user is typing in the field.
				if ( company.savedWebsite !== undefined && document.activeElement !== websiteInput ) {
					websiteInput.value = company.savedWebsite;
				}
			} );
		} );
		deleteButton.addEventListener( 'click', function () {
			deleteCompany( company );
		} );

		company.nameInput = nameInput;
		company.statusEl = h( 'span', { className: 'lobbyboard-status' } );
		contactsRow( company );

		company.row = h( 'tr', { className: 'lobbyboard-company-row' }, [
			h( 'td', { className: 'lobbyboard-col-name' }, [ nameInput, websiteInput ] ),
			h( 'td', { className: 'lobbyboard-col-suite' }, [ suiteInput ] ),
			sectionsCell( company ),
			h( 'td', { className: 'lobbyboard-col-actions' }, [ deleteButton, company.statusEl ] ),
		] );
	}

	/**
	 * Returns a company model from server data.
	 *
	 * @param {Object} data Company from the REST response, or an empty object for a new company.
	 * @return {Object} Company.
	 */
	function createCompany( data ) {
		var company = {
			id: data.id || 0,
			rowId: nextRowId++,
			name: data.name || '',
			suite: data.suite || '',
			website: data.website || '',
			sections: ( data.sections || [] ).map( function ( section ) {
				return section.id;
			} ),
			contacts: data.contacts || [],
			queue: Promise.resolve(),
		};
		companyRow( company );
		return company;
	}

	/* ---------- Filter ---------- */

	function companyMatches( company, query, sectionId ) {
		if ( sectionId && -1 === company.sections.indexOf( sectionId ) ) {
			return false;
		}
		if ( ! query ) {
			return true;
		}
		var text = [ company.name, company.suite ]
			.concat( company.sections.map( function ( id ) {
				var section = findSection( id );
				return section ? section.name : '';
			} ) )
			.concat( company.contacts.map( function ( contact ) {
				return contact.name;
			} ) );
		return text.some( function ( value ) {
			return -1 !== normalize( value ).indexOf( query );
		} );
	}

	function updateCount() {
		var shown = state.companies.filter( function ( company ) {
			return ! company.row.hidden;
		} ).length;
		/* translators: 1: Number of companies shown. 2: Total number of companies. */
		el.count.textContent = sprintf( __( '%1$d of %2$d companies', 'lobbyboard' ), shown, state.companies.length );
	}

	function applyFilter() {
		var query = normalize( el.search.value );
		var sectionId = parseInt( el.sectionFilter.value, 10 ) || 0;
		state.companies.forEach( function ( company ) {
			// Keep a new, unsaved row visible so that the user can finish it.
			company.row.hidden = !! company.id && ! companyMatches( company, query, sectionId );
			company.contactsRow.hidden = company.row.hidden;
		} );
		updateCount();
	}

	/* ---------- Setup ---------- */

	function addCompany() {
		var company = createCompany( {} );
		state.companies.unshift( company );
		el.body.prepend( company.row, company.contactsRow );
		updateCount();
		company.nameInput.focus();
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
			var company = createCompany( data );
			state.companies.push( company );
			el.body.append( company.row, company.contactsRow );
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
			if ( state.dialogCompany ) {
				state.dialogCompany.addSectionButton.focus();
			}
		} );
	}

	function bindPickerDismiss() {
		document.addEventListener( 'click', function ( event ) {
			var company = state.openPicker;
			if ( company && ! company.picker.contains( event.target ) && ! company.selectButton.contains( event.target ) ) {
				closePicker();
			}
		} );
		document.addEventListener( 'keydown', function ( event ) {
			var company = state.openPicker;
			if ( company && 'Escape' === event.key && company.picker.contains( event.target ) ) {
				closePicker();
				company.selectButton.focus();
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
		bindPickerDismiss();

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
