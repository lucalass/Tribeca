/* Tribeca : allumage des voyants de la baie au chargement, puis fondu discret des sections. */
( function () {
	var calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Voyants : s'allument l'un après l'autre, une seule fois.
	document.querySelectorAll( '.rack' ).forEach( function ( rack ) {
		var rows = rack.querySelectorAll( '.rack-row' );
		rows.forEach( function ( row, i ) {
			if ( calm ) {
				row.classList.add( 'is-on' );
			} else {
				setTimeout( function () { row.classList.add( 'is-on' ); }, 250 + i * 180 );
			}
		} );
	} );

	if ( calm || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	// Sections : fondu à l'arrivée dans l'écran.
	var sections = document.querySelectorAll( '.wp-block-post-content > section:not(:first-child)' );
	if ( ! sections.length ) {
		return;
	}
	document.documentElement.classList.add( 'js-reveal' );
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting ) {
				e.target.classList.add( 'is-visible' );
				io.unobserve( e.target );
			}
		} );
	}, { rootMargin: '0px 0px -10% 0px' } );
	sections.forEach( function ( s ) {
		s.classList.add( 'reveal' );
		if ( s.getBoundingClientRect().top < window.innerHeight ) {
			s.classList.add( 'is-visible' );
		} else {
			io.observe( s );
		}
	} );
} )();
