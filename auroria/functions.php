<?php
/**
 * Auroria theme bootstrap.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AURORIA_VERSION', '1.0.0' );
define( 'AURORIA_DIR', get_template_directory() );
define( 'AURORIA_URI', get_template_directory_uri() );

/**
 * Whether the site should render right-to-left.
 *
 * True automatically for RTL locales (Persian, Arabic, ...) via core's
 * is_rtl(), or when "Force RTL layout" is switched on in Theme Settings /
 * the Customizer — handy for a primarily-Persian site whose WordPress
 * language is still set to English.
 */
function auroria_is_rtl() {
	return is_rtl() || (bool) get_theme_mod( 'auroria_force_rtl', false );
}

/**
 * Theme setup: supports, menus, image sizes, text domain.
 */
function auroria_setup() {
	load_theme_textdomain( 'auroria', AURORIA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Custom color palette so block editor + Customizer stay in sync.
	add_theme_support( 'editor-color-palette', array(
		array(
			'name'  => __( 'Primary', 'auroria' ),
			'slug'  => 'primary',
			'color' => '#6d5efc',
		),
		array(
			'name'  => __( 'Secondary', 'auroria' ),
			'slug'  => 'secondary',
			'color' => '#20c9ac',
		),
		array(
			'name'  => __( 'Accent', 'auroria' ),
			'slug'  => 'accent',
			'color' => '#ff6b9d',
		),
		array(
			'name'  => __( 'Ink', 'auroria' ),
			'slug'  => 'ink',
			'color' => '#12121c',
		),
		array(
			'name'  => __( 'Surface', 'auroria' ),
			'slug'  => 'surface',
			'color' => '#ffffff',
		),
		array(
			'name'  => __( 'Surface Alt', 'auroria' ),
			'slug'  => 'surface-alt',
			'color' => '#f6f5ff',
		),
	) );

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'auroria' ),
		'footer'  => __( 'Footer Menu', 'auroria' ),
	) );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'auroria-card', 640, 480, true );
	add_image_size( 'auroria-wide', 1400, 700, true );
}
add_action( 'after_setup_theme', 'auroria_setup' );

/**
 * Content width for embeds/oEmbed.
 */
function auroria_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'auroria_content_width', 900 );
}
add_action( 'after_setup_theme', 'auroria_content_width', 0 );

/**
 * Register widget areas.
 */
function auroria_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'auroria' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Shown on blog posts and archive pages.', 'auroria' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Shop Sidebar', 'auroria' ),
		'id'            => 'sidebar-shop',
		'description'   => __( 'Shown on WooCommerce shop and product pages.', 'auroria' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer column number */
			'name'          => sprintf( __( 'Footer Column %d', 'auroria' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => __( 'An easy drop zone — add any widget or block here.', 'auroria' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="auroria-footer__widget-title">',
			'after_title'   => '</h4>',
		) );
	}

	register_sidebar( array(
		'name'          => __( 'Homepage Extra', 'auroria' ),
		'id'            => 'home-extra',
		'description'   => __( 'Optional widget area rendered near the bottom of the homepage — drop in anything you like.', 'auroria' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'auroria_widgets_init' );

/**
 * Enqueue styles and scripts.
 */
function auroria_scripts() {
	if ( get_theme_mod( 'auroria_use_google_fonts', true ) ) {
		$google_fonts = 'https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Vazirmatn:wght@400;500;600;700;800&display=swap';
		wp_enqueue_style( 'auroria-fonts', $google_fonts, array(), null );
	}

	wp_enqueue_style( 'auroria-style', get_stylesheet_uri(), array(), AURORIA_VERSION );
	wp_enqueue_style( 'auroria-animations', AURORIA_URI . '/assets/css/animations.css', array( 'auroria-style' ), AURORIA_VERSION );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'auroria-woocommerce', AURORIA_URI . '/assets/css/woocommerce.css', array( 'auroria-style' ), AURORIA_VERSION );
	}

	if ( auroria_is_rtl() ) {
		wp_enqueue_style( 'auroria-rtl', AURORIA_URI . '/assets/css/rtl.css', array( 'auroria-style' ), AURORIA_VERSION );
	}

	wp_enqueue_script( 'auroria-main', AURORIA_URI . '/assets/js/main.js', array(), AURORIA_VERSION, true );

	$motion_enabled = get_theme_mod( 'auroria_enable_motion_bg', true );
	if ( $motion_enabled ) {
		wp_enqueue_script( 'auroria-background-motion', AURORIA_URI . '/assets/js/background-motion.js', array(), AURORIA_VERSION, true );
		wp_localize_script( 'auroria-background-motion', 'auroriaMotion', array(
			'density' => absint( get_theme_mod( 'auroria_motion_density', 60 ) ),
			'color'   => auroria_hex_to_rgb_string( get_theme_mod( 'auroria_color_primary', '#6d5efc' ) ),
		) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'auroria_scripts' );

/**
 * Body classes for motion toggle and RTL/dark helpers.
 */
function auroria_body_classes( $classes ) {
	if ( ! get_theme_mod( 'auroria_enable_motion_bg', true ) ) {
		$classes[] = 'auroria-motion-off';
	}
	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'auroria-has-woocommerce';
	}
	// Core only adds the "rtl" class for RTL locales; add it ourselves too
	// when "Force RTL layout" is on for a locale core doesn't consider RTL.
	if ( auroria_is_rtl() && ! in_array( 'rtl', $classes, true ) ) {
		$classes[] = 'rtl';
	}
	if ( ! get_theme_mod( 'auroria_use_google_fonts', true ) ) {
		$classes[] = 'auroria-fonts-system';
	}
	return $classes;
}
add_filter( 'body_class', 'auroria_body_classes' );

/**
 * Convert a hex color (e.g. from the Customizer) to an "r,g,b" string for
 * use in inline rgba() colors on the canvas background script.
 */
function auroria_hex_to_rgb_string( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( strlen( $hex ) !== 6 ) {
		return '109,94,252';
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	return "$r,$g,$b";
}

/**
 * Output Customizer color choices as CSS custom properties so every color
 * picker in the Customizer actually changes the live design tokens.
 */
function auroria_dynamic_css() {
	$primary   = get_theme_mod( 'auroria_color_primary', '#6d5efc' );
	$secondary = get_theme_mod( 'auroria_color_secondary', '#20c9ac' );
	$accent    = get_theme_mod( 'auroria_color_accent', '#ff6b9d' );
	$radius    = absint( get_theme_mod( 'auroria_corner_radius', 16 ) );
	?>
	<style id="auroria-dynamic-css">
		:root{
			--auroria-primary: <?php echo esc_html( $primary ); ?>;
			--auroria-secondary: <?php echo esc_html( $secondary ); ?>;
			--auroria-accent: <?php echo esc_html( $accent ); ?>;
			--auroria-radius: <?php echo esc_html( $radius ); ?>px;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'auroria_dynamic_css' );

/**
 * Register the block editor / classic-editor stylesheet as well so posts
 * authored with either editor preview correctly.
 */
function auroria_editor_assets() {
	if ( get_theme_mod( 'auroria_use_google_fonts', true ) ) {
		wp_enqueue_style( 'auroria-editor-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Vazirmatn:wght@400;500;600;700;800&display=swap', array(), null );
	}
}
add_action( 'enqueue_block_editor_assets', 'auroria_editor_assets' );

/** Includes. */
require AURORIA_DIR . '/inc/template-tags.php';
require AURORIA_DIR . '/inc/template-functions.php';
require AURORIA_DIR . '/inc/customizer.php';
require AURORIA_DIR . '/inc/theme-settings.php';
require AURORIA_DIR . '/inc/language.php';

if ( class_exists( 'WooCommerce' ) ) {
	require AURORIA_DIR . '/inc/woocommerce.php';
}

require AURORIA_DIR . '/inc/wallet.php';
