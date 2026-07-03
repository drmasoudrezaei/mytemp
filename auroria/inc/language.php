<?php
/**
 * Multilingual support (Persian / Arabic / English, or any other language
 * combination).
 *
 * A theme cannot translate post/product content by itself — that is what
 * a multilingual plugin (Polylang or WPML) is for. Auroria's job is to:
 *  - stay fully translation-ready for its own UI strings (buttons, labels)
 *    via the "auroria" text domain — see languages/fa_IR.po and ar.po,
 *  - automatically switch to a right-to-left layout for RTL locales (or
 *    when "Force RTL layout" is enabled in Theme Settings),
 *  - detect Polylang/WPML when active and render a themed language
 *    switcher in the header, so a fa/ar/en site looks native immediately
 *    after one of those plugins is installed and configured.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True when a supported multilingual plugin is active.
 */
function auroria_has_multilingual_plugin() {
	return function_exists( 'pll_the_languages' ) || defined( 'ICL_SITEPRESS_VERSION' );
}

/**
 * Renders a themed language switcher in the header when Polylang or WPML
 * is active. Does nothing on a single-language site so the header stays
 * clean until you actually add a second language.
 */
function auroria_language_switcher() {
	if ( ! get_theme_mod( 'auroria_show_language_switcher', true ) ) {
		return;
	}

	// Polylang.
	if ( function_exists( 'pll_the_languages' ) ) {
		$languages = pll_the_languages( array(
			'raw'               => 1,
			'hide_if_empty'     => 0,
			'display_names_as'  => 'name',
		) );
		if ( empty( $languages ) ) {
			return;
		}
		echo '<div class="auroria-lang-switcher">';
		foreach ( $languages as $lang ) {
			printf(
				'<a href="%1$s" class="%2$s" lang="%3$s">%4$s</a>',
				esc_url( $lang['url'] ),
				$lang['current_lang'] ? 'is-current' : '',
				esc_attr( $lang['slug'] ),
				esc_html( strtoupper( $lang['slug'] ) )
			);
		}
		echo '</div>';
		return;
	}

	// WPML.
	if ( defined( 'ICL_SITEPRESS_VERSION' ) && has_filter( 'wpml_active_languages' ) ) {
		$languages = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		if ( empty( $languages ) ) {
			return;
		}
		echo '<div class="auroria-lang-switcher">';
		foreach ( $languages as $lang ) {
			printf(
				'<a href="%1$s" class="%2$s" lang="%3$s">%4$s</a>',
				esc_url( $lang['url'] ),
				! empty( $lang['active'] ) ? 'is-current' : '',
				esc_attr( $lang['language_code'] ),
				esc_html( strtoupper( $lang['language_code'] ) )
			);
		}
		echo '</div>';
	}
}
