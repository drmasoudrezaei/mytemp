/**
 * Instant Customizer preview for postMessage-bound settings (colors +
 * corner radius). Everything else uses the default full-refresh preview.
 */
( function ( wp, $ ) {
	'use strict';

	if ( ! wp || ! wp.customize ) {
		return;
	}

	function bindColor( setting, cssVar ) {
		wp.customize( setting, function ( value ) {
			value.bind( function ( newVal ) {
				document.documentElement.style.setProperty( cssVar, newVal );
			} );
		} );
	}

	bindColor( 'auroria_color_primary', '--auroria-primary' );
	bindColor( 'auroria_color_secondary', '--auroria-secondary' );
	bindColor( 'auroria_color_accent', '--auroria-accent' );

	wp.customize( 'auroria_corner_radius', function ( value ) {
		value.bind( function ( newVal ) {
			document.documentElement.style.setProperty( '--auroria-radius', newVal + 'px' );
		} );
	} );

	wp.customize( 'auroria_hero_title', function ( value ) {
		value.bind( function ( newVal ) {
			var el = document.querySelector( '.auroria-hero h1' );
			if ( el ) {
				el.textContent = newVal;
			}
		} );
	} );

	wp.customize( 'auroria_hero_subtitle', function ( value ) {
		value.bind( function ( newVal ) {
			var el = document.querySelector( '.auroria-hero__subtitle' );
			if ( el ) {
				el.textContent = newVal;
			}
		} );
	} );
} )( window.wp, window.jQuery );
