<?php
/**
 * Wallet compatibility layer.
 *
 * Wallet/points plugins for WooCommerce (e.g. "WooCommerce Wallet System",
 * YITH WooCommerce Wallet, WC Wallet) each expose their own PHP API, so
 * instead of hard-coding one, Auroria talks to whichever is active through
 * a small, defensive adapter and exposes the result as a themed pill,
 * shortcode and My Account card. If none of the plugins this file already
 * recognizes is installed, hook `auroria_wallet_provider` (see readme.txt)
 * to plug in any other wallet plugin in a few lines.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detects the active wallet plugin and returns its balance/label/URL for
 * the current user, or false if no known wallet plugin is active.
 *
 * @return array|false {
 *     @type float  $balance   Raw numeric balance.
 *     @type string $formatted Balance already formatted with the store's currency.
 *     @type string $url       Where "view wallet" / "top up" should link to.
 *     @type string $plugin    Human-readable plugin name, for debugging.
 * }
 */
function auroria_get_wallet_provider() {
	if ( ! is_user_logged_in() ) {
		return false;
	}

	$user_id = get_current_user_id();
	$data    = false;

	// All of the built-in providers below rely on WooCommerce being active;
	// skip straight to the custom filter (child themes/mu-plugins may still
	// supply a non-WooCommerce wallet through it) if it isn't.
	if ( ! class_exists( 'WooCommerce' ) ) {
		return apply_filters( 'auroria_wallet_provider', false, $user_id );
	}

	// WooCommerce Wallet System (realmag777 / "woo-wallet").
	if ( false === $data && function_exists( 'woo_wallet' ) && function_exists( 'get_wallet_balance_html' ) ) {
		$data = array(
			'balance'   => (float) apply_filters( 'woo_wallet_amount_balance', 0, $user_id ),
			'formatted' => wp_strip_all_tags( get_wallet_balance_html( $user_id ) ),
			'url'       => function_exists( 'get_wallet_endpoint_url' ) ? get_wallet_endpoint_url() : wc_get_account_endpoint_url( 'wallet' ),
			'plugin'    => 'WooCommerce Wallet System',
		);
	}

	// YITH WooCommerce Wallet.
	if ( false === $data && class_exists( 'YITH_WC_Wallet' ) && function_exists( 'yith_wcwl_get_wallet_amount' ) ) {
		$balance = (float) yith_wcwl_get_wallet_amount( $user_id );
		$data    = array(
			'balance'   => $balance,
			'formatted' => function_exists( 'wc_price' ) ? wc_price( $balance ) : number_format_i18n( $balance, 2 ),
			'url'       => wc_get_account_endpoint_url( 'wallet' ),
			'plugin'    => 'YITH WooCommerce Wallet',
		);
	}

	// Generic fallback: a plugin that stores balance in user meta under a
	// commonly used key and exposes no API of its own.
	if ( false === $data ) {
		$meta_keys = array( '_wallet_balance', 'wallet_balance', '_woo_wallet_balance' );
		foreach ( $meta_keys as $key ) {
			$raw = get_user_meta( $user_id, $key, true );
			if ( '' !== $raw && null !== $raw ) {
				$balance = (float) $raw;
				$data    = array(
					'balance'   => $balance,
					'formatted' => function_exists( 'wc_price' ) ? wc_price( $balance ) : number_format_i18n( $balance, 2 ),
					'url'       => wc_get_account_endpoint_url( 'wallet' ),
					'plugin'    => 'Generic user-meta wallet',
				);
				break;
			}
		}
	}

	/**
	 * Filter: auroria_wallet_provider
	 *
	 * Plug in any other wallet plugin's balance here. Return an array with
	 * balance / formatted / url / plugin keys, or false to hide the wallet UI.
	 *
	 * Example (in a child theme's functions.php):
	 *
	 *     add_filter( 'auroria_wallet_provider', function( $data, $user_id ) {
	 *         if ( function_exists( 'my_wallet_get_balance' ) ) {
	 *             $balance = my_wallet_get_balance( $user_id );
	 *             return array(
	 *                 'balance'   => $balance,
	 *                 'formatted' => wc_price( $balance ),
	 *                 'url'       => home_url( '/my-account/wallet/' ),
	 *                 'plugin'    => 'My Wallet Plugin',
	 *             );
	 *         }
	 *         return $data;
	 *     }, 10, 2 );
	 */
	return apply_filters( 'auroria_wallet_provider', $data, $user_id );
}

/**
 * Small pill for the header. Hidden automatically when no wallet plugin is
 * detected or the Customizer toggle is off.
 */
function auroria_render_header_wallet_pill() {
	if ( ! get_theme_mod( 'auroria_show_wallet_header', true ) ) {
		return;
	}

	$wallet = auroria_get_wallet_provider();
	if ( ! $wallet ) {
		return;
	}

	printf(
		'<a href="%1$s" class="auroria-wallet-pill" title="%2$s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 7H5a2 2 0 0 1 0-4h13v4"/><path d="M3 7v11a2 2 0 0 0 2 2h16v-6"/><path d="M17 13a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg><span>%3$s</span></a>',
		esc_url( $wallet['url'] ),
		esc_attr( $wallet['plugin'] ),
		wp_kses_post( $wallet['formatted'] )
	);
}

/**
 * Full wallet card — bigger balance display with top-up/history actions,
 * meant for the homepage, a widget area, or the top of My Account.
 */
function auroria_render_wallet_card() {
	$wallet = auroria_get_wallet_provider();
	if ( ! $wallet ) {
		return '';
	}

	ob_start();
	?>
	<div class="auroria-wallet-card auroria-reveal">
		<span class="auroria-wallet-card__label"><?php esc_html_e( 'Wallet Balance', 'auroria' ); ?></span>
		<div class="auroria-wallet-card__amount"><?php echo wp_kses_post( $wallet['formatted'] ); ?></div>
		<div class="auroria-wallet-card__actions">
			<a href="<?php echo esc_url( $wallet['url'] ); ?>"><?php esc_html_e( 'View Wallet', 'auroria' ); ?></a>
			<a href="<?php echo esc_url( $wallet['url'] ); ?>"><?php esc_html_e( 'Top Up', 'auroria' ); ?></a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * [auroria_wallet_balance] — drop the wallet card anywhere: a page, a
 * text/HTML widget, or inside a block via the Shortcode block.
 */
add_shortcode( 'auroria_wallet_balance', function () {
	return auroria_render_wallet_card();
} );

/**
 * Add a "Wallet" tab to My Account when a wallet plugin is active but
 * hasn't already registered its own endpoint/tab.
 */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( ! auroria_get_wallet_provider() ) {
		return $items;
	}
	if ( isset( $items['wallet'] ) ) {
		return $items;
	}

	$logout = isset( $items['customer-logout'] ) ? $items['customer-logout'] : null;
	unset( $items['customer-logout'] );
	$items['wallet'] = __( 'Wallet', 'auroria' );
	if ( $logout ) {
		$items['customer-logout'] = $logout;
	}
	return $items;
} );

add_action( 'woocommerce_account_wallet_endpoint', function () {
	echo auroria_render_wallet_card(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} );

/**
 * Register the "wallet" endpoint so the tab above has somewhere to go,
 * even if the active wallet plugin didn't already add one itself.
 */
add_action( 'init', function () {
	add_rewrite_endpoint( 'wallet', EP_ROOT | EP_PAGES );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'wallet';
	return $vars;
} );
