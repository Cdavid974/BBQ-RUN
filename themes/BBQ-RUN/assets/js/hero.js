( function () {
	'use strict';

	const hero = document.querySelector( '[data-bbq-hero]' );

	if ( ! hero ) {
		return;
	}

	const slides = Array.from( hero.querySelectorAll( '[data-bbq-hero-slide]' ) );

	if ( slides.length < 2 ) {
		return;
	}

	let currentSlide = 0;

	const showNextSlide = function () {
		slides[ currentSlide ].classList.remove( 'is-active' );
		currentSlide = ( currentSlide + 1 ) % slides.length;
		slides[ currentSlide ].classList.add( 'is-active' );
	};

	window.setInterval( showNextSlide, 6000 );
}() );
