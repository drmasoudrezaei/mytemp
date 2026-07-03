<?php
/**
 * Auroria Settings — a dedicated wp-admin page (Settings API isn't used on
 * purpose: it stores plain wp_options, while everything here is read by
 * inc/customizer.php via get_theme_mod()/set_theme_mod(), so this page and
 * Appearance > Customize always show the exact same values). Every field
 * is saved individually so unrelated theme_mods (nav menu locations, the
 * custom logo, etc.) are never touched.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Central schema for every setting this page (and the Customizer) exposes,
 * grouped by tab. Keeping it in one array means the form, the save
 * handler and the defaults can never drift apart.
 */
function auroria_settings_schema() {
	return array(
		'general'  => array(
			'label'  => __( 'General & Language', 'auroria' ),
			'fields' => array(
				'auroria_force_rtl'             => array(
					'type'    => 'checkbox',
					'label'   => __( 'Force RTL layout regardless of site language', 'auroria' ),
					'desc'    => __( 'Site language is set under Settings > General. Persian and Arabic already render RTL automatically — use this only to force RTL under another language.', 'auroria' ),
					'default' => false,
				),
				'auroria_use_google_fonts'      => array(
					'type'    => 'checkbox',
					'label'   => __( 'Load Poppins / Inter / Vazirmatn from Google Fonts', 'auroria' ),
					'desc'    => __( 'Turn off to use each visitor\'s local system fonts instead — recommended if Google Fonts is slow or blocked for your audience.', 'auroria' ),
					'default' => true,
				),
				'auroria_show_language_switcher' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show language switcher in header', 'auroria' ),
					'desc'    => __( 'Only appears once Polylang or WPML is active and configured with more than one language.', 'auroria' ),
					'default' => true,
				),
				'auroria_footer_text'           => array(
					'type'    => 'textarea',
					'label'   => __( 'Footer credit text', 'auroria' ),
					'default' => __( 'Built with Auroria — add anything you like from here.', 'auroria' ),
				),
			),
		),
		'design'   => array(
			'label'  => __( 'Design', 'auroria' ),
			'fields' => array(
				'auroria_color_primary'    => array(
					'type'    => 'color',
					'label'   => __( 'Primary color', 'auroria' ),
					'default' => '#6d5efc',
				),
				'auroria_color_secondary'  => array(
					'type'    => 'color',
					'label'   => __( 'Secondary color', 'auroria' ),
					'default' => '#20c9ac',
				),
				'auroria_color_accent'     => array(
					'type'    => 'color',
					'label'   => __( 'Accent color', 'auroria' ),
					'default' => '#ff6b9d',
				),
				'auroria_corner_radius'    => array(
					'type'        => 'number',
					'label'       => __( 'Corner roundness (px)', 'auroria' ),
					'default'     => 16,
					'input_attrs' => array( 'min' => 0, 'max' => 32, 'step' => 1 ),
				),
				'auroria_enable_motion_bg' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Enable animated background', 'auroria' ),
					'default' => true,
				),
				'auroria_motion_density'   => array(
					'type'        => 'number',
					'label'       => __( 'Particle density', 'auroria' ),
					'default'     => 60,
					'input_attrs' => array( 'min' => 10, 'max' => 140, 'step' => 5 ),
				),
			),
		),
		'homepage' => array(
			'label'  => __( 'Homepage', 'auroria' ),
			'fields' => array(
				'auroria_hero_eyebrow'            => array(
					'type'    => 'text',
					'label'   => __( 'Eyebrow text', 'auroria' ),
					'default' => __( 'Welcome', 'auroria' ),
				),
				'auroria_hero_title'              => array(
					'type'    => 'text',
					'label'   => __( 'Hero title', 'auroria' ),
					'default' => __( 'Design that moves with you', 'auroria' ),
				),
				'auroria_hero_highlight'          => array(
					'type'    => 'text',
					'label'   => __( 'Gradient highlight (must be part of the title)', 'auroria' ),
					'default' => __( 'moves with you', 'auroria' ),
				),
				'auroria_hero_subtitle'           => array(
					'type'    => 'textarea',
					'label'   => __( 'Hero subtitle', 'auroria' ),
					'default' => __( 'A personal + WooCommerce theme with motion-rich backgrounds, a full Customizer, and building blocks for any element you want to add.', 'auroria' ),
				),
				'auroria_hero_btn_primary_text'   => array(
					'type'    => 'text',
					'label'   => __( 'Primary button text', 'auroria' ),
					'default' => __( 'Shop Now', 'auroria' ),
				),
				'auroria_hero_btn_primary_url'    => array(
					'type'    => 'url',
					'label'   => __( 'Primary button URL', 'auroria' ),
					'default' => '',
				),
				'auroria_hero_btn_secondary_text' => array(
					'type'    => 'text',
					'label'   => __( 'Secondary button text', 'auroria' ),
					'default' => __( 'Learn More', 'auroria' ),
				),
				'auroria_hero_btn_secondary_url'  => array(
					'type'    => 'url',
					'label'   => __( 'Secondary button URL', 'auroria' ),
					'default' => '',
				),
				'auroria_show_hero'               => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show hero section', 'auroria' ),
					'default' => true,
				),
				'auroria_show_features'           => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show features grid', 'auroria' ),
					'default' => true,
				),
				'auroria_show_products'           => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show featured products (requires WooCommerce)', 'auroria' ),
					'default' => true,
				),
				'auroria_show_marquee'            => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show scrolling logo/text marquee', 'auroria' ),
					'default' => true,
				),
				'auroria_show_cta'                => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show call-to-action band', 'auroria' ),
					'default' => true,
				),
				'auroria_show_widgets'            => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show "Homepage Extra" widget area', 'auroria' ),
					'default' => true,
				),
			),
		),
		'social'   => array(
			'label'  => __( 'Social Links', 'auroria' ),
			'fields' => array(
				'auroria_social_instagram' => array( 'type' => 'url', 'label' => 'Instagram', 'default' => '' ),
				'auroria_social_telegram'  => array( 'type' => 'url', 'label' => 'Telegram', 'default' => '' ),
				'auroria_social_x'         => array( 'type' => 'url', 'label' => 'X', 'default' => '' ),
				'auroria_social_youtube'   => array( 'type' => 'url', 'label' => 'YouTube', 'default' => '' ),
				'auroria_social_linkedin'  => array( 'type' => 'url', 'label' => 'LinkedIn', 'default' => '' ),
				'auroria_social_whatsapp'  => array( 'type' => 'url', 'label' => 'WhatsApp', 'default' => '' ),
			),
		),
		'wallet'   => array(
			'label'  => __( 'Wallet', 'auroria' ),
			'fields' => array(
				'auroria_show_wallet_header' => array(
					'type'    => 'checkbox',
					'label'   => __( 'Show wallet balance pill in the header (logged-in users)', 'auroria' ),
					'default' => true,
				),
			),
		),
	);
}

function auroria_admin_menu() {
	add_menu_page(
		__( 'Auroria Settings', 'auroria' ),
		__( 'Auroria Settings', 'auroria' ),
		'manage_options',
		'auroria-settings',
		'auroria_render_settings_page',
		'dashicons-admin-customizer',
		61
	);
}
add_action( 'admin_menu', 'auroria_admin_menu' );

/**
 * Sanitizes one field's raw POST value according to its schema type.
 */
function auroria_sanitize_field( $type, $raw ) {
	switch ( $type ) {
		case 'checkbox':
			return true; // Presence in $_POST already means "checked".
		case 'color':
			$color = sanitize_hex_color( wp_unslash( $raw ) );
			return $color ? $color : '';
		case 'number':
			return absint( $raw );
		case 'url':
			return esc_url_raw( wp_unslash( $raw ) );
		case 'textarea':
			return sanitize_textarea_field( wp_unslash( $raw ) );
		case 'text':
		default:
			return sanitize_text_field( wp_unslash( $raw ) );
	}
}

/**
 * Persists one tab's worth of fields as theme_mods.
 */
function auroria_save_settings_tab( $tab, $fields ) {
	foreach ( $fields as $key => $field ) {
		if ( 'checkbox' === $field['type'] ) {
			set_theme_mod( $key, isset( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			continue;
		}
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			set_theme_mod( $key, auroria_sanitize_field( $field['type'], $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
		}
	}
}

function auroria_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$schema = auroria_settings_schema();
	$tabs   = array_keys( $schema );
	$tab    = isset( $_GET['tab'] ) && in_array( $_GET['tab'], $tabs, true ) ? sanitize_key( $_GET['tab'] ) : $tabs[0]; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$saved = false;
	if ( isset( $_POST['auroria_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['auroria_settings_nonce'] ) ), 'auroria_save_settings' ) ) {
		$posted_tab = isset( $_POST['auroria_tab'] ) ? sanitize_key( wp_unslash( $_POST['auroria_tab'] ) ) : '';
		if ( isset( $schema[ $posted_tab ] ) ) {
			auroria_save_settings_tab( $posted_tab, $schema[ $posted_tab ]['fields'] );
			$tab   = $posted_tab;
			$saved = true;
		}
	}
	?>
	<div class="wrap auroria-settings-wrap">
		<h1><?php esc_html_e( 'Auroria Settings', 'auroria' ); ?></h1>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'auroria' ); ?></p></div>
		<?php endif; ?>

		<h2 class="nav-tab-wrapper">
			<?php foreach ( $schema as $tab_key => $tab_data ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'auroria-settings', 'tab' => $tab_key ), admin_url( 'admin.php' ) ) ); ?>"
					class="nav-tab <?php echo $tab_key === $tab ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $tab_data['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</h2>

		<?php if ( 'general' === $tab ) : ?>
			<div class="auroria-settings-info">
				<p>
					<?php
					printf(
						/* translators: 1: current site language name, 2: link to Settings > General */
						esc_html__( 'Current site language: %1$s — change it under %2$s if you want Persian, Arabic or English to be the primary language WordPress itself uses (admin emails, date formats, etc.).', 'auroria' ),
						'<strong>' . esc_html( get_locale() ) . '</strong>',
						'<a href="' . esc_url( admin_url( 'options-general.php' ) ) . '">' . esc_html__( 'Settings > General', 'auroria' ) . '</a>'
					);
					?>
				</p>
				<p>
					<?php
					printf(
						/* translators: %s: "RTL" or "LTR" */
						esc_html__( 'Current text direction: %s', 'auroria' ),
						'<strong>' . ( auroria_is_rtl() ? esc_html__( 'RTL (right-to-left)', 'auroria' ) : esc_html__( 'LTR (left-to-right)', 'auroria' ) ) . '</strong>'
					);
					?>
				</p>
				<p>
					<?php if ( auroria_has_multilingual_plugin() ) : ?>
						<span class="auroria-settings-badge auroria-settings-badge--ok">✓ <?php esc_html_e( 'Multilingual plugin detected — the header language switcher is active.', 'auroria' ); ?></span>
					<?php else : ?>
						<span class="auroria-settings-badge auroria-settings-badge--warn">
							<?php
							esc_html_e( 'No multilingual plugin detected yet.', 'auroria' );
							echo ' ';
							esc_html_e( 'For a real trilingual site (Persian + Arabic + English), install the free Polylang plugin (or WPML) — Auroria automatically styles its language switcher once it is configured.', 'auroria' );
							?>
						</span>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( 'wallet' === $tab ) : ?>
			<div class="auroria-settings-info">
				<p><?php esc_html_e( 'Auroria auto-detects WooCommerce Wallet System, YITH WooCommerce Wallet, or a generic user-meta wallet. To wire in a different plugin, use the auroria_wallet_provider filter documented in inc/wallet.php.', 'auroria' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( add_query_arg( array( 'page' => 'auroria-settings', 'tab' => $tab ), admin_url( 'admin.php' ) ) ); ?>">
			<?php wp_nonce_field( 'auroria_save_settings', 'auroria_settings_nonce' ); ?>
			<input type="hidden" name="auroria_tab" value="<?php echo esc_attr( $tab ); ?>" />

			<table class="form-table" role="presentation">
				<tbody>
				<?php foreach ( $schema[ $tab ]['fields'] as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
						<td>
							<?php auroria_render_settings_field( $key, $field ); ?>
							<?php if ( ! empty( $field['desc'] ) ) : ?>
								<p class="description"><?php echo esc_html( $field['desc'] ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<?php submit_button( __( 'Save Changes', 'auroria' ) ); ?>
		</form>

		<p class="description">
			<?php
			printf(
				/* translators: %s: link to the Customizer */
				esc_html__( 'These settings are shared with the live-preview Customizer — %s.', 'auroria' ),
				'<a href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'open it here', 'auroria' ) . '</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Renders a single form control for the settings page.
 */
function auroria_render_settings_field( $key, $field ) {
	$value = get_theme_mod( $key, $field['default'] );

	switch ( $field['type'] ) {
		case 'checkbox':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s /> %3$s</label>',
				esc_attr( $key ),
				checked( (bool) $value, true, false ),
				esc_html__( 'Enabled', 'auroria' )
			);
			break;

		case 'color':
			printf(
				'<input type="color" id="%1$s" name="%1$s" value="%2$s" />',
				esc_attr( $key ),
				esc_attr( $value ? $value : $field['default'] )
			);
			break;

		case 'number':
			$attrs = isset( $field['input_attrs'] ) ? $field['input_attrs'] : array();
			printf(
				'<input type="number" id="%1$s" name="%1$s" value="%2$s" min="%3$s" max="%4$s" step="%5$s" class="small-text" />',
				esc_attr( $key ),
				esc_attr( $value ),
				esc_attr( $attrs['min'] ?? 0 ),
				esc_attr( $attrs['max'] ?? 999 ),
				esc_attr( $attrs['step'] ?? 1 )
			);
			break;

		case 'url':
			printf(
				'<input type="url" id="%1$s" name="%1$s" value="%2$s" class="regular-text" placeholder="https://" />',
				esc_attr( $key ),
				esc_attr( $value )
			);
			break;

		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%1$s" rows="4" class="large-text">%2$s</textarea>',
				esc_attr( $key ),
				esc_textarea( $value )
			);
			break;

		case 'text':
		default:
			printf(
				'<input type="text" id="%1$s" name="%1$s" value="%2$s" class="regular-text" />',
				esc_attr( $key ),
				esc_attr( $value )
			);
			break;
	}
}

/**
 * A little admin-only CSS for the tabs/info boxes above.
 */
function auroria_settings_admin_css( $hook ) {
	if ( 'toplevel_page_auroria-settings' !== $hook ) {
		return;
	}
	?>
	<style>
		.auroria-settings-info{ background:#fff; border:1px solid #dcdcde; border-left:4px solid #6d5efc; padding:1px 16px; margin:16px 0; }
		.auroria-settings-badge{ display:inline-block; padding:.4em .8em; border-radius:6px; font-size:.9em; }
		.auroria-settings-badge--ok{ background:#edfaf4; color:#0a7a4c; }
		.auroria-settings-badge--warn{ background:#fff8e5; color:#8a6100; }
	</style>
	<?php
}
add_action( 'admin_head', 'auroria_settings_admin_css' );
