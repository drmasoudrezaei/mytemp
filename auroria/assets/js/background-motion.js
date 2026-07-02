/**
 * Auroria animated background — lightweight canvas particle field with
 * soft connecting lines, layered under the CSS gradient blobs.
 * No dependencies. Skips entirely for reduced-motion users or when the
 * "Enable animated background" Customizer setting is switched off.
 */
( function () {
	'use strict';

	function init() {
		if ( document.body.classList.contains( 'auroria-motion-off' ) ) {
			return;
		}
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}

		var wrap = document.querySelector( '.auroria-bg' );
		if ( ! wrap ) {
			return;
		}

		var canvas = document.createElement( 'canvas' );
		wrap.appendChild( canvas );
		var ctx = canvas.getContext( '2d' );

		var settings = window.auroriaMotion || {};
		var density = settings.density || 60;
		var color = settings.color || '109,94,252';
		var maxLinkDistance = 140;

		var width, height, dpr, particles;

		function resize() {
			dpr = Math.min( window.devicePixelRatio || 1, 2 );
			width = wrap.clientWidth;
			height = wrap.clientHeight;
			canvas.width = width * dpr;
			canvas.height = height * dpr;
			canvas.style.width = width + 'px';
			canvas.style.height = height + 'px';
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
		}

		function makeParticles() {
			var count = Math.round( ( width * height ) / 22000 );
			count = Math.max( 18, Math.min( count, density ) );
			particles = [];
			for ( var i = 0; i < count; i++ ) {
				particles.push( {
					x: Math.random() * width,
					y: Math.random() * height,
					vx: ( Math.random() - 0.5 ) * 0.35,
					vy: ( Math.random() - 0.5 ) * 0.35,
					r: Math.random() * 1.8 + 0.6
				} );
			}
		}

		function step() {
			ctx.clearRect( 0, 0, width, height );

			for ( var i = 0; i < particles.length; i++ ) {
				var p = particles[ i ];
				p.x += p.vx;
				p.y += p.vy;

				if ( p.x < 0 || p.x > width ) p.vx *= -1;
				if ( p.y < 0 || p.y > height ) p.vy *= -1;

				ctx.beginPath();
				ctx.arc( p.x, p.y, p.r, 0, Math.PI * 2 );
				ctx.fillStyle = 'rgba(' + color + ',.55)';
				ctx.fill();
			}

			for ( var a = 0; a < particles.length; a++ ) {
				for ( var b = a + 1; b < particles.length; b++ ) {
					var dx = particles[ a ].x - particles[ b ].x;
					var dy = particles[ a ].y - particles[ b ].y;
					var dist = Math.sqrt( dx * dx + dy * dy );
					if ( dist < maxLinkDistance ) {
						ctx.beginPath();
						ctx.moveTo( particles[ a ].x, particles[ a ].y );
						ctx.lineTo( particles[ b ].x, particles[ b ].y );
						ctx.strokeStyle = 'rgba(' + color + ',' + ( 0.12 * ( 1 - dist / maxLinkDistance ) ) + ')';
						ctx.lineWidth = 1;
						ctx.stroke();
					}
				}
			}

			raf = window.requestAnimationFrame( step );
		}

		var raf;
		var resizeTimer;

		function onResize() {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( function () {
				resize();
				makeParticles();
			}, 150 );
		}

		// Pause the animation loop while the tab is hidden to save battery/CPU.
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				window.cancelAnimationFrame( raf );
			} else {
				raf = window.requestAnimationFrame( step );
			}
		} );

		resize();
		makeParticles();
		raf = window.requestAnimationFrame( step );
		window.addEventListener( 'resize', onResize );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
