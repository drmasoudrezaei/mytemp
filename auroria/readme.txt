=== Auroria ===
Contributors: yourname
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: e-commerce, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-width-template, rtl-language-support, threaded-comments, translation-ready, wide-blocks

A modern, professional personal + WooCommerce theme with animated
backgrounds, a full Customizer *and* a dedicated wp-admin "Auroria
Settings" page, wallet-plugin compatibility, built-in Persian/Arabic/
English (fa/ar/en) readiness with automatic RTL, and a homepage built
from optional, toggleable sections so you can add any element you want
without touching PHP.

== Installation ==

1. Copy the `auroria` folder into `wp-content/themes/`.
2. In wp-admin, go to Appearance > Themes and activate Auroria.
3. Go to Appearance > Menus and assign a menu to "Primary Menu" (and
   optionally "Footer Menu").
4. Go to Appearance > Customize > Auroria Theme Options — or the
   dedicated **Auroria Settings** page in the wp-admin sidebar menu, see
   below — to set your colors, hero text, animated background settings,
   social links and which homepage sections are visible.
5. If you use WooCommerce, activate the plugin — Auroria automatically
   loads its WooCommerce-specific styles and integration code
   (inc/woocommerce.php only loads when WooCommerce is active).

== Auroria Settings (dedicated admin page) ==

Besides the live-preview Customizer, Auroria adds its own top-level
**Auroria Settings** menu item in wp-admin (next to Appearance) so every
option is also reachable as a classic settings screen, with tabs:

* **General & Language** — force RTL, Google Fonts on/off, language
  switcher visibility, footer credit text, plus a read-out of your
  current site language/text direction and whether a multilingual
  plugin was detected.
* **Design** — brand colors, corner roundness, animated background.
* **Homepage** — hero copy/buttons and the homepage section toggles.
* **Social Links** — Instagram, Telegram, X, YouTube, LinkedIn, WhatsApp.
* **Wallet** — header wallet pill visibility.

Both screens write to the exact same values (WordPress theme_mods), so
changing something in one place instantly shows up in the other — use
whichever UI you prefer.

== Persian, Arabic & English (trilingual) sites ==

Auroria is built with a Persian-first, trilingual (fa/ar/en) site in
mind:

* **Persian as the primary language:** set Settings > General > Site
  Language to "فارسی" (Persian) — Auroria's "Auroria Settings > General &
  Language" tab shows you exactly where that is and confirms the
  resulting text direction. The theme's own UI strings ship translated
  in `languages/auroria-fa_IR.po`/`.mo` (Persian) and
  `languages/auroria-ar.po`/`.mo` (Arabic) — English is the source
  language and needs no file.
* **Automatic RTL:** Persian and Arabic already render right-to-left
  automatically (`assets/css/rtl.css` is enqueued whenever `is_rtl()` is
  true). Use "Force RTL layout" in Auroria Settings if you want RTL
  under a different site language.
* **Persian/Arabic-friendly fonts:** Vazirmatn (covers Persian + Arabic
  script beautifully) is paired with Poppins/Inter for Latin text. If
  Google Fonts is slow or blocked for part of your audience, switch
  "Load Google Fonts" off in Auroria Settings to fall back to each
  visitor's local system font stack instead.
* **Actual trilingual content (fa + ar + en posts/products):**
  translating content itself is a job for a multilingual plugin, not a
  theme — install the free **Polylang** plugin (or **WPML**) and set up
  your three languages there. Auroria detects either plugin
  automatically and renders a themed language switcher in the header
  (`auroria_language_switcher()` in inc/language.php); toggle it under
  "Show language switcher in header". Polylang/WPML switchers placed in
  a menu or widget instead are styled too.

== Building your homepage ==

Auroria's front page works two ways:

* **Ready-made mode (default):** if the static front page set under
  Settings > Reading has no content, Auroria shows its own hero,
  features grid, featured products, marquee and call-to-action
  sections. Toggle any of them off in Customize > Homepage Sections.
* **Full-freedom mode:** as soon as you add any content to that front
  page with the block editor (Gutenberg) — paragraphs, images, columns,
  the Shortcode block, embeds, whatever — Auroria shows that content
  instead and steps out of the way completely. This is how you "add any
  element you want": the theme never fights the editor.

A ready-made block pattern ("Auroria: Call to action banner") is
registered under the Patterns tab in the block inserter as a starting
point for your own sections.

== Adding elements / customizing further ==

* **Widgets:** Appearance > Widgets has areas for the blog sidebar, the
  WooCommerce shop sidebar, four footer columns, and a "Homepage Extra"
  area rendered near the bottom of the ready-made homepage. Drop any
  block/widget into these from wp-admin — no code required.
* **Colors & shape:** Customize > Colors changes the CSS custom
  properties (--auroria-primary, --auroria-secondary, --auroria-accent,
  --auroria-radius) that the entire theme is built from, including
  WooCommerce buttons and the block editor color palette.
* **Animated background:** Customize > Animated Background lets you
  turn the floating gradient blobs + canvas particle field off entirely,
  or tune particle density. It's automatically skipped for visitors who
  have "reduce motion" enabled at the OS level, and pauses itself while
  the browser tab is hidden.
* **New template parts:** template-parts/home/*.php are small,
  independent files (hero, features, marquee, products, cta) — copy the
  pattern to add your own section, then `get_template_part()` it from
  front-page.php.
* **Block patterns:** register more with `register_block_pattern()` in
  inc/template-functions.php (see the existing example) so authors can
  insert ready-made sections from the block editor.

== Wallet plugin compatibility ==

Auroria ships a small adapter (inc/wallet.php) that automatically
detects and styles the balance from common WooCommerce wallet plugins:

* WooCommerce Wallet System (realmag777 / "woo-wallet")
* YITH WooCommerce Wallet
* Any plugin storing the balance in user meta under `_wallet_balance`,
  `wallet_balance`, or `_woo_wallet_balance`

When one is detected and logged in, Auroria shows:

* a wallet balance pill in the header (Customize > Wallet Display to
  toggle),
* a "Wallet" tab + styled card on the My Account page,
* the `[auroria_wallet_balance]` shortcode to place the same wallet card
  on any page, post, or text/HTML widget.

If your wallet plugin isn't one of the above, hook into the
`auroria_wallet_provider` filter — a short example is included directly
above the filter call in inc/wallet.php:

    add_filter( 'auroria_wallet_provider', function( $data, $user_id ) {
        if ( function_exists( 'my_wallet_get_balance' ) ) {
            $balance = my_wallet_get_balance( $user_id );
            return array(
                'balance'   => $balance,
                'formatted' => wc_price( $balance ),
                'url'       => home_url( '/my-account/wallet/' ),
                'plugin'    => 'My Wallet Plugin',
            );
        }
        return $data;
    }, 10, 2 );

Put this snippet in a small must-use plugin or a child theme's
functions.php so it survives theme updates.

== A note on child themes ==

Auroria works well with a child theme for any customization beyond the
Customizer/widgets — create a `style.css` with a `Template: auroria`
header and your own `functions.php` that enqueues the parent stylesheet.

== Screenshot ==

Add a 1200x900 `screenshot.png` to the theme's root folder (this repo
does not ship a binary placeholder) so it appears in Appearance > Themes.

== Changelog ==

= 1.0.0 =
* Initial release.
* Dedicated "Auroria Settings" wp-admin page alongside the Customizer.
* Persian (fa_IR) and Arabic (ar) translations bundled; Persian-first
  trilingual (fa/ar/en) guidance, automatic/forceable RTL, Google Fonts
  on/off with a system-font fallback, and Polylang/WPML-aware language
  switcher.

== Credits ==

* Fonts: Poppins, Inter, Vazirmatn (Google Fonts, OFL).
* Icons: hand-drawn inline SVG, no external icon library.
