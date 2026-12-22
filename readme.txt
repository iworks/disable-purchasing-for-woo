=== Disable Purchasing for Woo ===
Contributors: iworks
Tags: woocommerce, purchasing, disable, maintenance, shop
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.0
Requires Plugins: woocommerce
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Disables purchasing site-wide: no cart, no checkout, no orders — while prices and stock status stay visible.

== Description ==

Turn your WooCommerce shop into a catalogue with one switch. Every path from visitor to order is closed:

* Add to Cart buttons are hidden on shop pages, product pages, and variations (prices stay visible).
* Every add-to-cart attempt is rejected: classic forms, `?add-to-cart=` URLs, AJAX, and the Store API.
* Cart and checkout pages (including order-pay and order-received endpoints) redirect to the shop page.
* The cart is emptied on every page load.
* The cart widget and mini-cart fragments are removed.
* All payment gateways are removed as a last line of defense.
* Orders, downloads, and payment methods disappear from My Account.
* The entire WooCommerce REST API (`wc/v1`, `wc/v2`, `wc/v3`, `wc-auth`, `wc-analytics`, …) returns 404.
* Reviews and ratings are forced off; review tabs and forms are hidden.

Search engines still see correct data: products keep their price and `InStock` structured data.

Admins and shop managers keep full control: manual order creation in wp-admin works as usual.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/disable-purchasing-for-woo` directory, or install the plugin through the WordPress plugins screen.
2. Activate the plugin. Purchasing is disabled immediately — there are no settings.

== Frequently Asked Questions ==

= Can I still create orders manually? =

Yes. Admin and shop manager order creation in wp-admin is untouched.

= Do prices disappear? =

No. Prices and stock status remain visible everywhere, including structured data for search engines.

= Does it block the WooCommerce REST API? =

Yes, all `wc/*` namespaces return 404. WordPress core REST routes are unaffected.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
