/**
 * LobbyBoard Companies grid.
 *
 * Each company is one row of inputs. A change saves when the input loses focus
 * or when the user presses Enter. Escape restores the last saved value.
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
	var DATALIST_ID = 'lobbyboard-section-options';

	var state = { companies: [], sections: [] };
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
			if ( /^(aria-|data-)/.test( key ) || 'list' === key ) {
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
				company.status = data.status;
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

	function textInput( value, label, className ) {
		return h( 'input', { type: 'text', value: value, className: 'lobbyboard-input ' + ( className || '' ), 'aria-label': label } );
	}

	/* ---------- Sections cell ---------- */

	function refreshSectionLists() {
		state.sections.sort( function ( a, b ) {
			return compareNames( a.name, b.name );
		} );
		var current = el.sectionFilter.value;
		el.sectionFilter.length = 1;
		el.datalist.textContent = '';
		state.sections.forEach( function ( section ) {
			el.sectionFilter.append( h( 'option', { value: String( section.id ), textContent: section.name } ) );
			el.datalist.append( h( 'option', { value: section.name } ) );
		} );
		el.sectionFilter.value = current;
	}

	/**
	 * Returns the section with the name, created on the server when it does not exist.
	 *
	 * @param {string} name Section name.
	 * @return {Promise<Object>} Section.
	 */
	function getOrCreateSection( name ) {
		var existing = state.sections.find( function ( section ) {
			return normalize( section.name ) === normalize( name );
		} );
		if ( existing ) {
			return Promise.resolve( existing );
		}
		return apiFetch( { path: API + '/sections', method: 'POST', data: { name: name } } ).then( function ( section ) {
			if ( ! findSection( section.id ) ) {
				state.sections.push( section );
				refreshSectionLists();
				/* translators: %s: Section name. */
				speak( sprintf( __( 'Section %s created.', 'lobbyboard' ), section.name ) );
			}
			return section;
		} );
	}

	function renderChips( company ) {
		company.chipsEl.textContent = '';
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
				company.sections = company.sections.filter( function ( sectionId ) {
					return sectionId !== id;
				} );
				renderChips( company );
				company.sectionInput.focus();
				save( company, { sections: company.sections.slice() } );
			} );
			company.chipsEl.append( h( 'li', { className: 'lobbyboard-chip' }, [ h( 'span', { textContent: name } ), remove ] ) );
		} );
	}

	function addSectionFromInput( company ) {
		var name = company.sectionInput.value.trim();
		if ( ! name ) {
			return;
		}
		company.sectionInput.value = '';
		getOrCreateSection( name ).then( function ( section ) {
			if ( -1 === company.sections.indexOf( section.id ) ) {
				company.sections.push( section.id );
				renderChips( company );
				save( company, { sections: company.sections.slice() } );
			}
		} ).catch( function ( error ) {
			company.sectionInput.value = name;
			setStatus( company, 'error', errorMessage( error ) );
		} );
	}

	function sectionsCell( company ) {
		company.chipsEl = h( 'ul', { className: 'lobbyboard-chips' } );
		company.sectionInput = h( 'input', {
			type: 'text',
			className: 'lobbyboard-input lobbyboard-section-input',
			list: DATALIST_ID,
			placeholder: __( 'Add section', 'lobbyboard' ),
			'aria-label': __( 'Add a section. Type a new name to create a section.', 'lobbyboard' ),
		} );
		company.sectionInput.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key ) {
				event.preventDefault();
				addSectionFromInput( company );
			} else if ( 'Escape' === event.key ) {
				company.sectionInput.value = '';
			}
		} );
		company.sectionInput.addEventListener( 'blur', function () {
			addSectionFromInput( company );
		} );
		renderChips( company );
		return h( 'td', { className: 'lobbyboard-col-sections' }, [ company.chipsEl, company.sectionInput ] );
	}

	/* ---------- Contacts ---------- */

	function contactCountText( company ) {
		var count = company.contacts.length;
		/* translators: %d: Number of contacts. */
		return sprintf( _n( '%d contact', '%d contacts', count, 'lobbyboard' ), count );
	}

	function setContactsExpanded( company, expanded ) {
		company.expanded = expanded;
		company.contactsToggle.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );
		company.contactsRow.hidden = ! expanded || company.row.hidden;
	}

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
		company.contactsToggle.textContent = contactCountText( company );
		save( company, { contacts: companyData( company ).contacts } );
	}

	function moveContact( company, from, to ) {
		var moved = company.contacts.splice( from, 1 )[ 0 ];
		company.contacts.splice( to, 0, moved );
		renderContacts( company );
		saveContacts( company );
	}

	function contactButton( text, label, onClick ) {
		var button = h( 'button', { type: 'button', className: 'button button-small', textContent: text, 'aria-label': label } );
		button.addEventListener( 'click', onClick );
		return button;
	}

	function contactRow( company, contact, index ) {
		var count = company.contacts.length;
		var fields = {
			name: __( 'Contact name', 'lobbyboard' ),
			phone: __( 'Phone', 'lobbyboard' ),
			phone_ext: __( 'Extension', 'lobbyboard' ),
			email: __( 'Email', 'lobbyboard' ),
			website: __( 'Website', 'lobbyboard' ),
		};
		var cells = Object.keys( fields ).map( function ( field ) {
			/* translators: 1: Field name. 2: Contact number. */
			var input = textInput( contact[ field ] || '', sprintf( __( '%1$s, contact %2$d', 'lobbyboard' ), fields[ field ], index + 1 ), 'lobbyboard-contact-' + field );
			if ( 'email' === field ) {
				input.type = 'email';
				if ( contact.email && ! EMAIL_PATTERN.test( contact.email ) ) {
					input.setAttribute( 'aria-invalid', 'true' );
				}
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
			return h( 'td', {}, [ input ] );
		} );
		var up = contactButton( '↑', __( 'Move contact up', 'lobbyboard' ), function () {
			moveContact( company, index, index - 1 );
		} );
		var down = contactButton( '↓', __( 'Move contact down', 'lobbyboard' ), function () {
			moveContact( company, index, index + 1 );
		} );
		var remove = contactButton( __( 'Remove', 'lobbyboard' ), sprintf(
			/* translators: %d: Contact number. */
			__( 'Remove contact %d', 'lobbyboard' ),
			index + 1
		), function () {
			company.contacts.splice( index, 1 );
			renderContacts( company );
			saveContacts( company );
			company.addContactButton.focus();
		} );
		up.disabled = 0 === index;
		down.disabled = count - 1 === index;
		cells.push( h( 'td', { className: 'lobbyboard-contact-actions' }, [ up, down, remove ] ) );
		return h( 'tr', {}, cells );
	}

	function renderContacts( company ) {
		company.contactsBody.textContent = '';
		company.contacts.forEach( function ( contact, index ) {
			company.contactsBody.append( contactRow( company, contact, index ) );
		} );
		company.contactsToggle.textContent = contactCountText( company );
	}

	function contactsRow( company ) {
		var id = 'lobbyboard-contacts-' + company.rowId;
		var head = [ __( 'Contact name', 'lobbyboard' ), __( 'Phone', 'lobbyboard' ), __( 'Ext.', 'lobbyboard' ), __( 'Email', 'lobbyboard' ), __( 'Website', 'lobbyboard' ), __( 'Actions', 'lobbyboard' ) ];
		company.contactsBody = h( 'tbody' );
		company.addContactButton = h( 'button', { type: 'button', className: 'button', textContent: __( 'Add contact', 'lobbyboard' ) } );
		company.addContactButton.addEventListener( 'click', function () {
			company.contacts.push( { name: '', phone: '', phone_ext: '', email: '', website: '' } );
			renderContacts( company );
			company.contactsBody.lastChild.querySelector( 'input' ).focus();
		} );
		var table = h( 'table', { className: 'lobbyboard-contacts' }, [
			h( 'thead', {}, [ h( 'tr', {}, head.map( function ( label ) {
				return h( 'th', { scope: 'col', textContent: label } );
			} ) ) ] ),
			company.contactsBody,
		] );
		company.contactsRow = h( 'tr', { className: 'lobbyboard-contacts-row', id: id, hidden: true }, [
			h( 'td', { colSpan: 5 }, [ table, company.addContactButton ] ),
		] );
		company.contactsToggle = h( 'button', { type: 'button', className: 'button-link lobbyboard-contacts-toggle', 'aria-expanded': 'false', 'aria-controls': id } );
		company.contactsToggle.addEventListener( 'click', function () {
			setContactsExpanded( company, ! company.expanded );
		} );
		renderContacts( company );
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
		var nameInput = textInput( company.name, __( 'Company name', 'lobbyboard' ), 'lobbyboard-name-input' );
		var suiteInput = textInput( company.suite, __( 'Suite', 'lobbyboard' ), 'lobbyboard-suite-input' );
		var deleteButton = h( 'button', { type: 'button', className: 'button-link button-link-delete', textContent: __( 'Delete', 'lobbyboard' ) } );

		bindField( nameInput, function () {
			return company.name;
		}, function ( value ) {
			if ( ! value && company.id ) {
				nameInput.value = company.name;
				setStatus( company, 'error', __( 'Enter a company name.', 'lobbyboard' ) );
				return;
			}
			company.name = value;
			save( company, { name: value } );
		} );
		bindField( suiteInput, function () {
			return company.suite;
		}, function ( value ) {
			company.suite = value;
			save( company, { suite: value } );
		} );
		deleteButton.addEventListener( 'click', function () {
			deleteCompany( company );
		} );

		company.nameInput = nameInput;
		company.statusEl = h( 'span', { className: 'lobbyboard-status' } );
		contactsRow( company );

		company.row = h( 'tr', { className: 'lobbyboard-company-row' }, [
			h( 'td', { className: 'lobbyboard-col-name' }, [ nameInput ] ),
			h( 'td', { className: 'lobbyboard-col-suite' }, [ suiteInput ] ),
			sectionsCell( company ),
			h( 'td', { className: 'lobbyboard-col-contacts' }, [ company.contactsToggle ] ),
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
			status: data.status || 'publish',
			sections: ( data.sections || [] ).map( function ( section ) {
				return section.id;
			} ),
			contacts: data.contacts || [],
			expanded: false,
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
			setContactsExpanded( company, company.expanded );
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
		if ( ! navigator.clipboard ) {
			status.textContent = __( 'Select the shortcode and copy it.', 'lobbyboard' );
			return;
		}
		navigator.clipboard.writeText( text ).then( function () {
			status.textContent = __( 'Copied.', 'lobbyboard' );
		}, function () {
			status.textContent = __( 'Select the shortcode and copy it.', 'lobbyboard' );
		} );
	}

	function render( companies, sections ) {
		state.sections = sections;
		refreshSectionLists();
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
		el.datalist = h( 'datalist', { id: DATALIST_ID } );
		el.body.closest( '.wrap' ).append( el.datalist );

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
