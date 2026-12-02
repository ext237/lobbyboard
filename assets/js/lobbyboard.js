/**
 * LobbyBoard directory: mobile contact toggle and live filter.
 *
 * Without this script, the contacts stay visible and the search box stays hidden.
 */
( function () {
	'use strict';

	var MOBILE_QUERY = '(max-width: 640px)';
	var DEBOUNCE_MS = 150;
	var i18n = window.wp && window.wp.i18n;

	/**
	 * Returns lowercase text with whitespace collapsed.
	 *
	 * @param {string} text Text.
	 * @return {string} Normalized text.
	 */
	function normalize( text ) {
		return ( text || '' ).toLowerCase().replace( /\s+/g, ' ' ).trim();
	}

	/**
	 * Returns the translated, pluralized result count message.
	 *
	 * @param {number} count Number of companies shown.
	 * @return {string} Message.
	 */
	function resultMessage( count ) {
		if ( ! i18n ) {
			return count + ( 1 === count ? ' result' : ' results' );
		}
		/* translators: %d: Number of matching companies. */
		return i18n.sprintf( i18n._n( '%d result', '%d results', count, 'lobbyboard' ), count );
	}

	/**
	 * Sets the expanded state of one company's contacts.
	 *
	 * @param {Element} company  Company list item.
	 * @param {boolean} expanded True to show the contacts.
	 */
	function setExpanded( company, expanded ) {
		var toggle = company.querySelector( '.lobbyboard-toggle' );
		if ( ! toggle ) {
			return;
		}
		company.classList.toggle( 'lobbyboard-is-collapsed', ! expanded );
		toggle.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );
	}

	/**
	 * Adds the mobile toggle behavior to one directory.
	 *
	 * @param {Element} root Directory element.
	 */
	function initToggles( root ) {
		var media = window.matchMedia( MOBILE_QUERY );
		var companies = root.querySelectorAll( '.lobbyboard-company' );

		function applyBreakpoint() {
			companies.forEach( function ( company ) {
				// Wide screens always show contacts. Mobile starts collapsed.
				setExpanded( company, ! media.matches );
			} );
		}

		root.querySelectorAll( '.lobbyboard-toggle' ).forEach( function ( toggle ) {
			toggle.hidden = false;
			toggle.addEventListener( 'click', function () {
				var company = toggle.closest( '.lobbyboard-company' );
				setExpanded( company, 'true' !== toggle.getAttribute( 'aria-expanded' ) );
			} );
		} );

		media.addEventListener( 'change', applyBreakpoint );
		applyBreakpoint();
	}

	/**
	 * Shows or hides one company for the query and returns true when it is visible.
	 *
	 * @param {Element} company      Company list item.
	 * @param {string}  query        Normalized query.
	 * @param {boolean} sectionMatch True when the section name matches.
	 * @return {boolean} True when the company is visible.
	 */
	function filterCompany( company, query, sectionMatch ) {
		var contacts = company.querySelectorAll( '.lobbyboard-contact-row' );
		var showAll = '' === query || sectionMatch ||
			-1 !== normalize( company.dataset.lobbyboardName ).indexOf( query );
		var contactMatches = 0;

		contacts.forEach( function ( contact ) {
			var match = showAll || -1 !== normalize( contact.dataset.lobbyboardName ).indexOf( query );
			contact.hidden = ! match;
			contactMatches += match ? 1 : 0;
		} );

		var visible = showAll || contactMatches > 0;
		company.hidden = ! visible;
		return visible;
	}

	/**
	 * Applies the query to one directory.
	 *
	 * @param {Element} root  Directory element.
	 * @param {string}  query Raw query.
	 */
	function applyFilter( root, query ) {
		var normalized = normalize( query );
		var isFiltering = '' !== normalized;
		var shownCount = 0;

		root.classList.toggle( 'lobbyboard-is-filtering', isFiltering );

		root.querySelectorAll( '.lobbyboard-section' ).forEach( function ( section ) {
			var sectionMatch = isFiltering &&
				-1 !== normalize( section.dataset.lobbyboardName ).indexOf( normalized );
			var stripe = false;
			var sectionCount = 0;

			section.querySelectorAll( '.lobbyboard-company' ).forEach( function ( company ) {
				if ( filterCompany( company, normalized, sectionMatch ) ) {
					sectionCount++;
					company.classList.toggle( 'lobbyboard-company--alt', stripe );
					stripe = ! stripe;
					if ( isFiltering ) {
						setExpanded( company, true );
					}
				}
			} );

			section.hidden = 0 === sectionCount;
			shownCount += sectionCount;
		} );

		root.querySelector( '.lobbyboard-no-results' ).hidden = 0 !== shownCount;
		root.querySelector( '.lobbyboard-filter-status' ).textContent = isFiltering ? resultMessage( shownCount ) : '';
	}

	/**
	 * Adds the live filter to one directory.
	 *
	 * @param {Element} root Directory element.
	 */
	function initFilter( root ) {
		var wrapper = root.querySelector( '.lobbyboard-filter' );
		if ( ! wrapper ) {
			return;
		}
		var input = wrapper.querySelector( '.lobbyboard-filter-input' );
		var timer = null;

		wrapper.hidden = false;

		input.addEventListener( 'input', function () {
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				applyFilter( root, input.value );
			}, DEBOUNCE_MS );
		} );

		input.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				input.value = '';
				window.clearTimeout( timer );
				applyFilter( root, '' );
			}
		} );
	}

	document.querySelectorAll( '.lobbyboard' ).forEach( function ( root ) {
		initToggles( root );
		initFilter( root );
	} );
}() );
