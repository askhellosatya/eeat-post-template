/**
 * Front end: the copy-link share button, and highlighting the table of
 * contents entry for the section being read.
 */
/* global eeatPtData, IntersectionObserver */
( function () {
	document.addEventListener( 'click', function ( event ) {
		const button = event.target.closest( '.eeat-pt-share__copy' );
		if ( ! button || ! navigator.clipboard ) {
			return;
		}
		navigator.clipboard.writeText( button.dataset.url ).then( function () {
			const status = button
				.closest( '.eeat-pt-share' )
				.querySelector( '.eeat-pt-share__status' );
			if ( status ) {
				status.textContent = eeatPtData.copied;
				setTimeout( function () {
					status.textContent = '';
				}, 2500 );
			}
		} );
	} );

	const links = document.querySelectorAll( '.eeat-pt-toc--sidebar a' );
	if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	// When the sticky sidebar scrolls on its own, keep the current entry visible
	// (scrollIntoView() would scroll the page too).
	const keepInView = function ( link ) {
		const box = link.closest( '.eeat-pt-sidebar__sticky' );
		if ( ! box || box.scrollHeight <= box.clientHeight ) {
			return;
		}
		const top =
			link.getBoundingClientRect().top -
			box.getBoundingClientRect().top +
			box.scrollTop;
		if ( top < box.scrollTop ) {
			box.scrollTop = top - 16;
		} else if (
			top + link.offsetHeight >
			box.scrollTop + box.clientHeight
		) {
			box.scrollTop = top + link.offsetHeight - box.clientHeight + 16;
		}
	};

	const byId = {};
	links.forEach( function ( link ) {
		byId[ decodeURIComponent( link.hash.slice( 1 ) ) ] = link;
	} );

	const observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( ! entry.isIntersecting || ! byId[ entry.target.id ] ) {
					return;
				}
				links.forEach( function ( link ) {
					link.removeAttribute( 'aria-current' );
				} );
				byId[ entry.target.id ].setAttribute( 'aria-current', 'true' );
				keepInView( byId[ entry.target.id ] );
			} );
		},
		{ rootMargin: '0px 0px -70% 0px' }
	);

	Object.keys( byId ).forEach( function ( id ) {
		const heading = document.getElementById( id );
		if ( heading ) {
			observer.observe( heading );
		}
	} );
} )();
