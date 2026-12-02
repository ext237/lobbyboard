/**
 * LobbyBoard Import screen: "Select all tables" checkbox.
 */
( function () {
	'use strict';

	var selectAll = document.getElementById( 'lobbyboard-select-all-tables' );
	if ( ! selectAll ) {
		return;
	}
	var boxes = Array.prototype.slice.call( document.querySelectorAll( '.lobbyboard-table-choice' ) );

	function syncSelectAll() {
		var checked = boxes.filter( function ( box ) {
			return box.checked;
		} ).length;
		selectAll.checked = checked === boxes.length;
		selectAll.indeterminate = checked > 0 && checked < boxes.length;
	}

	selectAll.closest( '.lobbyboard-select-all' ).hidden = false;
	selectAll.addEventListener( 'change', function () {
		boxes.forEach( function ( box ) {
			box.checked = selectAll.checked;
		} );
	} );
	boxes.forEach( function ( box ) {
		box.addEventListener( 'change', syncSelectAll );
	} );
}() );
