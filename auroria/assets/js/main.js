/**
 * Auroria — core front-end interactivity.
 * Mobile navigation, submenu toggles, scroll reveal, card tilt / glow,
 * mini-cart drawer, dark-mode toggle and sticky header shrink.
 * Written in plain ES5-friendly JS with no build step required.
 */
( function () {
	'use strict';

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	/* ---------------------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------------------- */
	function initMobileNav() {
		var toggle = document.querySelector( '.auroria-mobile-toggle' );
		var nav = document.querySelector( '.auroria-nav' );
		if ( ! toggle || ! nav ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			document.body.classList.toggle( 'auroria-nav-open', isOpen );
		} );

		var parents = nav.querySelectorAll( '.menu-item-has-children > a' );
		parents.forEach( function ( link ) {
			link.addEventListener( 'click', function ( e ) {
				if ( window.innerWidth > 960 ) {
					return;
				}
				var parentLi = link.parentElement;
				var isExpanded = parentLi.classList.contains( 'is-expanded' );
				if ( ! isExpanded ) {
					e.preventDefault();
					parentLi.classList.add( 'is-expanded' );
				}
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Scroll reveal via IntersectionObserver
	 * ------------------------------------------------------------------- */
	function initScrollReveal() {
		var items = document.querySelectorAll( '.auroria-reveal' );
		if ( ! items.length ) {
			return;
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			items.forEach( function ( el ) {
				el.classList.add( 'is-visible' );
			} );
			return;
		}
		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
		);
		items.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Card tilt + cursor glow (skipped for touch / reduced motion)
	 * ------------------------------------------------------------------- */
	function initTiltAndGlow() {
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}
		if ( window.matchMedia( '(pointer: coarse)' ).matches ) {
			return;
		}

		document.querySelectorAll( '.auroria-tilt' ).forEach( function ( card ) {
			card.addEventListener( 'mousemove', function ( e ) {
				var rect = card.getBoundingClientRect();
				var px = ( e.clientX - rect.left ) / rect.width - 0.5;
				var py = ( e.clientY - rect.top ) / rect.height - 0.5;
				card.style.setProperty( '--tiltX', ( px * 10 ).toFixed( 2 ) + 'deg' );
				card.style.setProperty( '--tiltY', ( py * -10 ).toFixed( 2 ) + 'deg' );
			} );
			card.addEventListener( 'mouseleave', function () {
				card.style.setProperty( '--tiltX', '0deg' );
				card.style.setProperty( '--tiltY', '0deg' );
			} );
		} );

		document.querySelectorAll( '.auroria-glow-surface' ).forEach( function ( surface ) {
			surface.addEventListener( 'mousemove', function ( e ) {
				var rect = surface.getBoundingClientRect();
				surface.style.setProperty( '--mx', ( e.clientX - rect.left ) + 'px' );
				surface.style.setProperty( '--my', ( e.clientY - rect.top ) + 'px' );
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Sticky header shrink-on-scroll
	 * ------------------------------------------------------------------- */
	function initStickyHeader() {
		var header = document.querySelector( '.auroria-header' );
		if ( ! header ) {
			return;
		}
		var lastState = false;
		window.addEventListener(
			'scroll',
			function () {
				var shouldShrink = window.scrollY > 40;
				if ( shouldShrink !== lastState ) {
					header.classList.toggle( 'is-scrolled', shouldShrink );
					lastState = shouldShrink;
				}
			},
			{ passive: true }
		);
	}

	/* ---------------------------------------------------------------------
	 * Dark / light mode toggle, persisted in localStorage
	 * ------------------------------------------------------------------- */
	function initThemeToggle() {
		var toggle = document.querySelector( '[data-auroria-theme-toggle]' );
		if ( ! toggle ) {
			return;
		}
		var root = document.documentElement;
		var stored = window.localStorage.getItem( 'auroria-theme' );
		if ( stored ) {
			root.setAttribute( 'data-auroria-theme', stored );
		}
		toggle.addEventListener( 'click', function () {
			var current = root.getAttribute( 'data-auroria-theme' ) === 'dark' ? 'light' : 'dark';
			root.setAttribute( 'data-auroria-theme', current );
			window.localStorage.setItem( 'auroria-theme', current );
		} );
	}

	/* ---------------------------------------------------------------------
	 * WooCommerce mini-cart drawer
	 * Opens on click of .auroria-cart-toggle, refreshes via the standard
	 * wc_fragments AJAX events so totals stay accurate after add-to-cart.
	 * ------------------------------------------------------------------- */
	function initMiniCart() {
		var drawer = document.querySelector( '.auroria-mini-cart' );
		var overlay = document.querySelector( '.auroria-mini-cart__overlay' );
		var openers = document.querySelectorAll( '.auroria-cart-toggle' );
		var closer = document.querySelector( '.auroria-mini-cart-close' );

		if ( ! drawer || ! openers.length ) {
			return;
		}

		function open( e ) {
			if ( e ) {
				e.preventDefault();
			}
			drawer.classList.add( 'is-open' );
			if ( overlay ) {
				overlay.classList.add( 'is-open' );
			}
			document.body.style.overflow = 'hidden';
		}

		function close() {
			drawer.classList.remove( 'is-open' );
			if ( overlay ) {
				overlay.classList.remove( 'is-open' );
			}
			document.body.style.overflow = '';
		}

		openers.forEach( function ( btn ) {
			btn.addEventListener( 'click', open );
		} );
		if ( closer ) {
			closer.addEventListener( 'click', close );
		}
		if ( overlay ) {
			overlay.addEventListener( 'click', close );
		}
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				close();
			}
		} );

		// Auto-open the drawer right after a product is added to the cart.
		if ( typeof jQuery !== 'undefined' ) {
			jQuery( document.body ).on( 'added_to_cart', function () {
				open();
			} );
		}
	}

	ready( function () {
		initMobileNav();
		initScrollReveal();
		initTiltAndGlow();
		initStickyHeader();
		initThemeToggle();
		initMiniCart();
	} );
} )();
