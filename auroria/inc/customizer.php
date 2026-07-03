<?php
/**
 * Auroria Customizer: colors, hero content, animated background, social
 * links and homepage section toggles — everything editable without code.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function auroria_customize_register( $wp_customize ) {

	/* ---------------------------------------------------------------
	 * Panel: Auroria Theme Options
	 * ------------------------------------------------------------- */
	$wp_customize->add_panel( 'auroria_options', array(
		'title'    => __( 'Auroria Theme Options', 'auroria' ),
		'priority' => 30,
	) );

	/* ---- Section: Colors ------------------------------------------------- */
	$wp_customize->add_section( 'auroria_colors', array(
		'title' => __( 'Colors', 'auroria' ),
		'panel' => 'auroria_options',
	) );

	$color_settings = array(
		'auroria_color_primary'   => array( '#6d5efc', __( 'Primary color', 'auroria' ) ),
		'auroria_color_secondary' => array( '#20c9ac', __( 'Secondary color', 'auroria' ) ),
		'auroria_color_accent'    => array( '#ff6b9d', __( 'Accent color', 'auroria' ) ),
	);

	foreach ( $color_settings as $id => $data ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $data[0],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control(
			$wp_customize,
			$id,
			array(
				'label'   => $data[1],
				'section' => 'auroria_colors',
			)
		) );
	}

	$wp_customize->add_setting( 'auroria_corner_radius', array(
		'default'           => 16,
		'sanitize_callback' => 'absint',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'auroria_corner_radius', array(
		'type'        => 'range',
		'section'     => 'auroria_colors',
		'label'       => __( 'Corner roundness (px)', 'auroria' ),
		'input_attrs' => array( 'min' => 0, 'max' => 32, 'step' => 1 ),
	) );

	/* ---- Section: Animated background ------------------------------------ */
	$wp_customize->add_section( 'auroria_motion', array(
		'title'       => __( 'Animated Background', 'auroria' ),
		'panel'       => 'auroria_options',
		'description' => __( 'Controls the floating gradient blobs and canvas particle field used site-wide. Automatically disabled for visitors who request reduced motion.', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_enable_motion_bg', array(
		'default'           => true,
		'sanitize_callback' => 'auroria_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'auroria_enable_motion_bg', array(
		'type'    => 'checkbox',
		'section' => 'auroria_motion',
		'label'   => __( 'Enable animated background', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_motion_density', array(
		'default'           => 60,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'auroria_motion_density', array(
		'type'        => 'range',
		'section'     => 'auroria_motion',
		'label'       => __( 'Particle density', 'auroria' ),
		'input_attrs' => array( 'min' => 10, 'max' => 140, 'step' => 5 ),
	) );

	/* ---- Section: Language & fonts (fa/ar/en, RTL) ------------------------- */
	$wp_customize->add_section( 'auroria_language', array(
		'title'       => __( 'Language, RTL & Fonts', 'auroria' ),
		'panel'       => 'auroria_options',
		'description' => __( 'Your site language is set under Settings > General — Auroria automatically switches to a right-to-left layout for Persian/Arabic. Use the options below for finer control, and see Auroria Settings in the admin menu for the full trilingual (fa/ar/en) guide.', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_force_rtl', array(
		'default'           => false,
		'sanitize_callback' => 'auroria_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'auroria_force_rtl', array(
		'type'    => 'checkbox',
		'section' => 'auroria_language',
		'label'   => __( 'Force RTL layout regardless of site language', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_use_google_fonts', array(
		'default'           => true,
		'sanitize_callback' => 'auroria_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'auroria_use_google_fonts', array(
		'type'        => 'checkbox',
		'section'     => 'auroria_language',
		'label'       => __( 'Load Poppins/Inter/Vazirmatn from Google Fonts', 'auroria' ),
		'description' => __( 'Turn off to use each visitor\'s local system fonts instead — recommended if Google Fonts is slow or blocked for your audience.', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_show_language_switcher', array(
		'default'           => true,
		'sanitize_callback' => 'auroria_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'auroria_show_language_switcher', array(
		'type'        => 'checkbox',
		'section'     => 'auroria_language',
		'label'       => __( 'Show language switcher in header', 'auroria' ),
		'description' => __( 'Only appears once a multilingual plugin (Polylang or WPML) is active and configured with more than one language.', 'auroria' ),
	) );

	/* ---- Section: Hero ----------------------------------------------------- */
	$wp_customize->add_section( 'auroria_hero', array(
		'title' => __( 'Homepage Hero', 'auroria' ),
		'panel' => 'auroria_options',
	) );

	$wp_customize->add_setting( 'auroria_hero_eyebrow', array(
		'default'           => __( 'Welcome', 'auroria' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'auroria_hero_eyebrow', array(
		'type'    => 'text',
		'section' => 'auroria_hero',
		'label'   => __( 'Eyebrow text', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_title', array(
		'default'           => __( 'Design that moves with you', 'auroria' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'auroria_hero_title', array(
		'type'    => 'text',
		'section' => 'auroria_hero',
		'label'   => __( 'Hero title', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_highlight', array(
		'default'           => __( 'moves with you', 'auroria' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'auroria_hero_highlight', array(
		'type'        => 'text',
		'section'     => 'auroria_hero',
		'label'       => __( 'Gradient highlight (must be part of the title)', 'auroria' ),
		'description' => __( 'This exact phrase inside the title above gets the animated gradient effect.', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_subtitle', array(
		'default'           => __( 'A personal + WooCommerce theme with motion-rich backgrounds, a full Customizer, and building blocks for any element you want to add.', 'auroria' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'auroria_hero_subtitle', array(
		'type'    => 'textarea',
		'section' => 'auroria_hero',
		'label'   => __( 'Hero subtitle', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_btn_primary_text', array(
		'default'           => __( 'Shop Now', 'auroria' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'auroria_hero_btn_primary_text', array(
		'type'    => 'text',
		'section' => 'auroria_hero',
		'label'   => __( 'Primary button text', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_btn_primary_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'auroria_hero_btn_primary_url', array(
		'type'    => 'url',
		'section' => 'auroria_hero',
		'label'   => __( 'Primary button URL', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_btn_secondary_text', array(
		'default'           => __( 'Learn More', 'auroria' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'auroria_hero_btn_secondary_text', array(
		'type'    => 'text',
		'section' => 'auroria_hero',
		'label'   => __( 'Secondary button text', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_hero_btn_secondary_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'auroria_hero_btn_secondary_url', array(
		'type'    => 'url',
		'section' => 'auroria_hero',
		'label'   => __( 'Secondary button URL', 'auroria' ),
	) );

	/* ---- Section: Homepage sections ---------------------------------------- */
	$wp_customize->add_section( 'auroria_home_sections', array(
		'title'       => __( 'Homepage Sections', 'auroria' ),
		'panel'       => 'auroria_options',
		'description' => __( 'Toggle the ready-made sections on front-page.php. Turn any of these off if you would rather build the homepage yourself with the block editor + a static front page.', 'auroria' ),
	) );

	$toggles = array(
		'auroria_show_hero'     => array( true, __( 'Show hero section', 'auroria' ) ),
		'auroria_show_features' => array( true, __( 'Show features grid', 'auroria' ) ),
		'auroria_show_products' => array( true, __( 'Show featured products (requires WooCommerce)', 'auroria' ) ),
		'auroria_show_marquee'  => array( true, __( 'Show scrolling logo/text marquee', 'auroria' ) ),
		'auroria_show_cta'      => array( true, __( 'Show call-to-action band', 'auroria' ) ),
		'auroria_show_widgets'  => array( true, __( 'Show "Homepage Extra" widget area', 'auroria' ) ),
	);

	foreach ( $toggles as $id => $data ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $data[0],
			'sanitize_callback' => 'auroria_sanitize_checkbox',
		) );
		$wp_customize->add_control( $id, array(
			'type'    => 'checkbox',
			'section' => 'auroria_home_sections',
			'label'   => $data[1],
		) );
	}

	/* ---- Section: Social links ---------------------------------------------- */
	$wp_customize->add_section( 'auroria_social', array(
		'title' => __( 'Social Links', 'auroria' ),
		'panel' => 'auroria_options',
	) );

	$networks = array( 'instagram', 'telegram', 'x', 'youtube', 'linkedin', 'whatsapp' );
	foreach ( $networks as $network ) {
		$id = 'auroria_social_' . $network;
		$wp_customize->add_setting( $id, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'type'    => 'url',
			'section' => 'auroria_social',
			'label'   => ucfirst( $network ),
		) );
	}

	/* ---- Section: Wallet ------------------------------------------------------ */
	$wp_customize->add_section( 'auroria_wallet', array(
		'title'       => __( 'Wallet Display', 'auroria' ),
		'panel'       => 'auroria_options',
		'description' => __( 'Auroria auto-detects popular WooCommerce wallet plugins (WooCommerce Wallet System, YITH Wallet, WC Wallet). These options control how/where the balance is shown.', 'auroria' ),
	) );

	$wp_customize->add_setting( 'auroria_show_wallet_header', array(
		'default'           => true,
		'sanitize_callback' => 'auroria_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'auroria_show_wallet_header', array(
		'type'    => 'checkbox',
		'section' => 'auroria_wallet',
		'label'   => __( 'Show wallet balance pill in the header (logged-in users)', 'auroria' ),
	) );

	/* ---- Footer text -------------------------------------------------------- */
	$wp_customize->add_setting( 'auroria_footer_text', array(
		'default'           => __( 'Built with Auroria — add anything you like from here.', 'auroria' ),
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'auroria_footer_text', array(
		'type'    => 'textarea',
		'section' => 'title_tagline',
		'label'   => __( 'Footer credit text', 'auroria' ),
	) );
}
add_action( 'customize_register', 'auroria_customize_register' );

function auroria_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === $checked ) || 1 === (int) $checked;
}

/**
 * Live-preview binding for postMessage-transport settings.
 */
function auroria_customize_preview_js() {
	wp_enqueue_script(
		'auroria-customizer-preview',
		AURORIA_URI . '/assets/js/customizer-preview.js',
		array( 'customize-preview' ),
		AURORIA_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'auroria_customize_preview_js' );
