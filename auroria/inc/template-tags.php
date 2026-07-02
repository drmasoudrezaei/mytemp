<?php
/**
 * Custom template tags for this theme.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'auroria_posted_on' ) ) {
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function auroria_posted_on() {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		printf(
			'<span class="posted-on">%1$s</span>',
			$time_string // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}

if ( ! function_exists( 'auroria_posted_by' ) ) {
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function auroria_posted_by() {
		printf(
			'<span class="byline">%1$s <a class="url fn n" href="%2$s">%3$s</a></span>',
			esc_html__( 'by', 'auroria' ),
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
}

if ( ! function_exists( 'auroria_entry_footer' ) ) {
	/**
	 * Prints categories, tags, and comment/edit links.
	 */
	function auroria_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( esc_html__( ', ', 'auroria' ) );
			if ( $categories_list ) {
				printf( '<span class="cat-links">%1$s</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'auroria' ) );
			if ( $tags_list && ! is_wp_error( $tags_list ) ) {
				printf( '<span class="tags-links">%1$s</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				esc_html__( 'Leave a comment', 'auroria' ),
				esc_html__( '1 Comment', 'auroria' ),
				esc_html__( '% Comments', 'auroria' )
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'auroria' ),
					array( 'span' => array( 'class' => array() ) )
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
}

if ( ! function_exists( 'auroria_the_archive_description' ) ) {
	/**
	 * Renders a styled archive/term description, if present.
	 */
	function auroria_the_archive_description() {
		$description = get_the_archive_description();
		if ( ! $description ) {
			return;
		}
		echo '<div class="archive-description">' . wp_kses_post( $description ) . '</div>';
	}
}

if ( ! function_exists( 'auroria_reveal_class' ) ) {
	/**
	 * Convenience helper: echo the scroll-reveal utility class plus an
	 * optional stagger delay, e.g. auroria_reveal_class( 2 ).
	 */
	function auroria_reveal_class( $delay_step = 0 ) {
		$classes = array( 'auroria-reveal' );
		if ( $delay_step > 0 ) {
			$classes[] = 'delay-' . min( (int) $delay_step, 4 );
		}
		echo esc_attr( implode( ' ', $classes ) );
	}
}

if ( ! function_exists( 'auroria_social_links' ) ) {
	/**
	 * Renders the social icon row configured in the Customizer.
	 */
	function auroria_social_links() {
		$networks = array(
			'instagram' => 'Instagram',
			'telegram'  => 'Telegram',
			'x'         => 'X',
			'youtube'   => 'YouTube',
			'linkedin'  => 'LinkedIn',
			'whatsapp'  => 'WhatsApp',
		);

		$links = array();
		foreach ( $networks as $key => $label ) {
			$url = get_theme_mod( 'auroria_social_' . $key );
			if ( $url ) {
				$links[ $key ] = array(
					'url'   => $url,
					'label' => $label,
				);
			}
		}

		if ( empty( $links ) ) {
			return;
		}

		echo '<div class="auroria-social">';
		foreach ( $links as $key => $data ) {
			printf(
				'<a href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="%2$s">%3$s</a>',
				esc_url( $data['url'] ),
				esc_attr( $data['label'] ),
				auroria_get_social_icon( $key ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}
		echo '</div>';
	}
}

if ( ! function_exists( 'auroria_get_social_icon' ) ) {
	/**
	 * Returns an inline SVG icon for a given social network key.
	 */
	function auroria_get_social_icon( $key ) {
		$icons = array(
			'instagram' => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2c2.7 0 3 .01 4.1.06 1.1.05 1.85.23 2.5.48.68.27 1.25.62 1.82 1.19.57.57.92 1.14 1.19 1.82.25.65.43 1.4.48 2.5.05 1.1.06 1.4.06 4.1s-.01 3-.06 4.1c-.05 1.1-.23 1.85-.48 2.5a4.9 4.9 0 0 1-1.19 1.82 4.9 4.9 0 0 1-1.82 1.19c-.65.25-1.4.43-2.5.48-1.1.05-1.4.06-4.1.06s-3-.01-4.1-.06c-1.1-.05-1.85-.23-2.5-.48a4.9 4.9 0 0 1-1.82-1.19 4.9 4.9 0 0 1-1.19-1.82c-.25-.65-.43-1.4-.48-2.5C2.01 15 2 14.7 2 12s.01-3 .06-4.1c.05-1.1.23-1.85.48-2.5.27-.68.62-1.25 1.19-1.82A4.9 4.9 0 0 1 5.55 1.4c.65-.25 1.4-.43 2.5-.48C8.7 2.01 9 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2A3.2 3.2 0 1 1 12 8.8a3.2 3.2 0 0 1 0 6.4zm5.2-8.4a1.17 1.17 0 1 1 0-2.34 1.17 1.17 0 0 1 0 2.34z"/></svg>',
			'telegram'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M21.7 3.4 2.8 10.8c-1.2.5-1.2 1.2-.2 1.5l4.8 1.5 1.8 5.6c.2.6.4.8.9.8.4 0 .6-.2.8-.4l2.2-2.1 4.6 3.4c.8.5 1.4.2 1.6-.8l3-14c.3-1.2-.4-1.7-1.2-1.4Zm-3.4 3.4-8 7.3-.3 3.2-1.5-4.8 9.3-6.1c.4-.3.8 0 .5.4Z"/></svg>',
			'x'         => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M3 3h4.6l4 5.6L16.2 3H21l-6.9 8.6L21.5 21h-4.6l-4.4-6.1L6.7 21H2l7.3-9.1L3 3Z"/></svg>',
			'youtube'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M23 12s0-3.4-.4-5a3 3 0 0 0-2.1-2.1C18.9 4.4 12 4.4 12 4.4s-6.9 0-8.5.5A3 3 0 0 0 1.4 7C1 8.6 1 12 1 12s0 3.4.4 5A3 3 0 0 0 3.5 19c1.6.5 8.5.5 8.5.5s6.9 0 8.5-.5a3 3 0 0 0 2.1-2.1c.4-1.6.4-5 .4-5ZM9.8 15.5v-7l6 3.5-6 3.5Z"/></svg>',
			'linkedin'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.05c.53-1 1.83-2 3.77-2 4.03 0 4.78 2.66 4.78 6.1V21h-4v-5.4c0-1.3-.02-3-1.83-3-1.83 0-2.1 1.4-2.1 2.9V21h-4V9Z"/></svg>',
			'whatsapp'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2Zm5.7 14.2c-.24.68-1.4 1.3-1.94 1.37-.5.07-1.12.1-1.8-.11-.42-.13-.96-.3-1.66-.6-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.2-1.6-1.2-3.06s.76-2.16 1.03-2.46c.26-.3.58-.36.77-.36h.55c.18 0 .42-.03.65.5.24.55.8 1.9.87 2.05.07.14.12.3.02.5-.1.19-.15.3-.3.46-.14.16-.3.35-.43.47-.14.14-.3.29-.13.57.17.28.75 1.24 1.62 2 1.12.99 2.06 1.3 2.34 1.44.28.14.45.12.6-.07.17-.2.7-.82.9-1.1.19-.28.38-.23.63-.14.26.1 1.6.76 1.88.9.28.14.46.2.53.32.07.12.07.68-.16 1.36Z"/></svg>',
		);
		return isset( $icons[ $key ] ) ? $icons[ $key ] : '';
	}
}
