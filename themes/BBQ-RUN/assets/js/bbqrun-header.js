( function () {
	'use strict';

	const toggle = document.querySelector( '[data-bbq-menu-toggle]' );
	const menu = document.querySelector( '[data-bbq-menu]' );
	const search = document.querySelector( '[data-bbq-search]' );
	const searchToggle = document.querySelector( '[data-bbq-search-toggle]' );
	const searchInput = document.querySelector( '[data-bbq-search-input]' );

	if ( toggle && menu ) {
		toggle.addEventListener( 'click', function () {
			const isOpen = toggle.getAttribute( 'aria-expanded' ) === 'true';

			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
			menu.classList.toggle( 'is-open', ! isOpen );
		} );
	}

	if ( search && searchToggle && searchInput ) {
		searchToggle.addEventListener( 'click', function () {
			const isOpen = search.classList.toggle( 'is-open' );

			searchToggle.setAttribute( 'aria-expanded', String( isOpen ) );

			if ( isOpen ) {
				searchInput.focus();
			}
		} );

		searchInput.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}

			search.classList.remove( 'is-open' );
			searchToggle.setAttribute( 'aria-expanded', 'false' );
			searchToggle.focus();
		} );
	}
}() );
