( function () {
	'use strict';

	const toggle = document.querySelector( '[data-bbq-menu-toggle]' );
	const menu = document.querySelector( '[data-bbq-menu]' );
	const search = document.querySelector( '[data-bbq-search]' );
	const searchToggle = document.querySelector( '[data-bbq-search-toggle]' );
	const searchInput = document.querySelector( '[data-bbq-search-input]' );
	const header = document.querySelector( '[data-bbq-header]' );
	const hero = document.querySelector( '[data-bbq-hero]' );
	const homepageHeroHeader = hero && ( document.body.classList.contains( 'home' ) || document.body.classList.contains( 'front-page' ) );

	if ( header ) {
		let previousY = Math.max( 0, window.scrollY );
		let pending = false;
		const updateHeroHeader = function () {
			const heroPassed = homepageHeroHeader && hero.getBoundingClientRect().bottom <= 0;

			if ( ! homepageHeroHeader ) {
				return false;
			}

			header.classList.toggle( 'is-hero-passed', heroPassed );
			if ( heroPassed ) {
				window.requestAnimationFrame( function () {
					if ( header.classList.contains( 'is-hero-passed' ) ) {
						header.classList.add( 'is-hero-visible' );
					}
				} );
			} else {
				header.classList.remove( 'is-hero-visible' );
			}

			return true;
		};

		window.addEventListener( 'scroll', function () {
			if ( pending ) {
				return;
			}
			pending = true;
			window.requestAnimationFrame( function () {
				const currentY = Math.max( 0, window.scrollY );
				const difference = currentY - previousY;
				const isHomepageHero = updateHeroHeader();
				const isInteracting = ( menu && menu.classList.contains( 'is-open' ) ) ||
					( search && search.classList.contains( 'is-open' ) ) ||
					header.contains( document.activeElement );

				if ( isHomepageHero ) {
					header.classList.remove( 'is-scroll-hidden' );
				} else if ( currentY <= header.offsetHeight || isInteracting || difference < 0 ) {
					header.classList.remove( 'is-scroll-hidden' );
				} else if ( difference > 0 ) {
					header.classList.add( 'is-scroll-hidden' );
				}
				previousY = currentY;
				pending = false;
			} );
		}, { passive: true } );
		updateHeroHeader();

		// Garder les liens accessibles lors de la navigation au clavier.
		header.addEventListener( 'focusin', function () {
			header.classList.remove( 'is-scroll-hidden' );
		} );
	}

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
