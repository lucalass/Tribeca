/* Apparition discrète des sections au défilement. Sans effet si l'utilisateur réduit les animations. */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	var root = document.documentElement;
	var targets = [];
	document.querySelectorAll( '.wp-block-post-content > section:not(:first-child) > .alignwide > *' ).forEach( function ( el ) {
		var isGrid = el.classList.contains( 'is-layout-grid' ) || el.classList.contains( 'is-style-steps' );
		Array.prototype.push.apply( targets, isGrid ? Array.prototype.slice.call( el.children ) : [ el ] );
	} );
	if ( ! targets.length ) {
		return;
	}
	root.classList.add( 'js-reveal' );
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting ) {
				e.target.classList.add( 'is-visible' );
				io.unobserve( e.target );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );
	targets.forEach( function ( el ) {
		var group = el.parentElement ? Array.prototype.indexOf.call( el.parentElement.children, el ) : 0;
		el.classList.add( 'reveal' );
		el.style.transitionDelay = Math.min( group, 4 ) * 70 + 'ms';
		var r = el.getBoundingClientRect();
		if ( r.top < window.innerHeight ) {
			el.classList.add( 'is-visible' );
		} else {
			io.observe( el );
		}
	} );
} )();
