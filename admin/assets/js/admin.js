/**
 * Feeds for Pinterest: admin screens. Shortcode fields select their text on focus, for copying.
 */
( function () {
	'use strict';

	document.addEventListener( 'focusin', function ( event ) {
		var target = event.target;
		if ( target && target.classList && target.classList.contains( 'bpfeed-shortcode' ) ) {
			target.select();
		}
	} );
} )();
