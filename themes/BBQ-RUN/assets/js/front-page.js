( function () {
	'use strict';

	const trigger = document.querySelector( '[data-bbq-video-trigger]' );
	const dialog = document.querySelector( '#bbq-video-dialog' );

	if ( ! trigger || ! dialog || typeof dialog.showModal !== 'function' ) {
		return;
	}

	const closeButton = dialog.querySelector( '[data-bbq-video-close]' );
	const player = dialog.querySelector( '[data-bbq-video-player]' );
	const message = dialog.querySelector( '[data-bbq-video-message]' );
	let videoFrame = null;
	let previousBodyOverflow = '';

	const getYouTubeVideoId = function ( value ) {
		let videoUrl;

		try {
			videoUrl = new URL( value );
		} catch ( error ) {
			return '';
		}

		if ( 'https:' !== videoUrl.protocol || videoUrl.username || videoUrl.password ) {
			return '';
		}

		const hostname = videoUrl.hostname.toLowerCase();
		const isShortLink = 'youtu.be' === hostname || 'www.youtu.be' === hostname;
		const isYouTube = [ 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' ].includes( hostname );
		let videoId = '';

		if ( isShortLink ) {
			videoId = videoUrl.pathname.split( '/' ).filter( Boolean )[ 0 ] || '';
		} else if ( isYouTube && '/watch' === videoUrl.pathname ) {
			videoId = videoUrl.searchParams.get( 'v' ) || '';
		} else if ( isYouTube ) {
			const match = videoUrl.pathname.match( /^\/(?:embed|shorts|live)\/([A-Za-z0-9_-]{11})\/?$/ );
			videoId = match ? match[ 1 ] : '';
		}

		return /^[A-Za-z0-9_-]{11}$/.test( videoId ) ? videoId : '';
	};

	const openDialog = function () {
		if ( dialog.open ) {
			return;
		}

		const videoId = getYouTubeVideoId( trigger.dataset.bbqVideoUrl || '' );

		if ( videoId ) {
			videoFrame = document.createElement( 'iframe' );
			videoFrame.setAttribute( 'title', 'Vidéo BBQ RUN sur YouTube' );
			videoFrame.setAttribute( 'src', 'https://www.youtube-nocookie.com/embed/' + videoId + '?autoplay=1' );
			videoFrame.setAttribute( 'allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share' );
			videoFrame.setAttribute( 'referrerpolicy', 'strict-origin-when-cross-origin' );
			videoFrame.setAttribute( 'allowfullscreen', '' );
			player.appendChild( videoFrame );
			message.hidden = true;
		}

		dialog.showModal();
		previousBodyOverflow = document.body.style.overflow;
		document.body.style.overflow = 'hidden';
		closeButton.focus();
	};

	const cleanupPlayer = function () {
		if ( videoFrame && videoFrame.parentNode ) {
			videoFrame.parentNode.removeChild( videoFrame );
		}

		videoFrame = null;
		message.hidden = false;
		document.body.style.overflow = previousBodyOverflow;
	};

	trigger.addEventListener( 'click', openDialog );
	closeButton.addEventListener( 'click', function () {
		dialog.close();
	} );
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target === dialog ) {
			const bounds = dialog.getBoundingClientRect();

			if ( event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom ) {
				dialog.close();
			}
		}
	} );
	dialog.addEventListener( 'close', function () {
		cleanupPlayer();
		trigger.focus();
	} );
}() );
