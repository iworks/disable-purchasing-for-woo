<?php
/**
 * Plugin Name:       Disable Purchasing for Woo
 * Plugin URI:        https://example.com/disable-purchasing-for-woo
 * Description:       Disables purchasing site-wide: hides Add to Cart buttons, blocks direct cart/checkout access, and empties the cart.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Your Name
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       disable-purchasing-for-woo
 * Domain Path:       /languages
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'DISABLE_PURCHASING_FOR_WOO_VERSION', '1.0.0' );

/**
 * Main plugin bootstrap. Everything depends on WooCommerce being active.
 */
final class Disable_Purchasing_For_Woo {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Wire hooks. All hooks are prefixed with dpfw_ for clarity.
	 */
	private function __construct() {
		// 1. UI: hide Add to Cart everywhere (archives, singles, variations).
		add_filter( 'woocommerce_is_purchasable', array( $this, 'filter_is_purchasable' ), 1000 );
		add_filter( 'woocommerce_variation_is_purchasable', array( $this, 'filter_is_purchasable' ), 1000 );

		// 2. Backend: reject every add-to-cart attempt regardless of surface.
		// Covers classic forms, ?add-to-cart= URLs, WC_Ajax, and the
		// Store API (cart blocks) in one hook.
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'filter_add_to_cart_validation' ), 1000, 5 );

		// 3. Defense in depth: no payment gateways can ever be offered.
		add_filter( 'woocommerce_available_payment_gateways', array( $this, 'filter_payment_gateways' ), 1000 );

		// 4. Routes: redirect direct cart/checkout/endpoint visits.
		add_action( 'template_redirect', array( $this, 'block_cart_checkout' ) );

		// 5. Cart hygiene: empty the cart and remove cart UI widgets/scripts.
		add_action( 'wp_loaded', array( $this, 'empty_cart' ) );
		add_action( 'widgets_init', array( $this, 'unregister_cart_widget' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_cart_scripts' ), 100 );

		// 6. My Account: strip order history, downloads, and payment methods.
		add_filter( 'woocommerce_account_menu_items', array( $this, 'filter_account_menu_items' ), 1000 );

		// 7. Block the entire WooCommerce REST API (wc/v1-v3, wc-auth,
		// wc-analytics, wc-admin, etc.).
		add_filter( 'rest_endpoints', array( $this, 'filter_rest_endpoints' ), 1000 );

		// 8. Keep search engines informed: products still have a price and
		// are in stock, even though purchasing is disabled.
		add_filter( 'woocommerce_structured_data_product', array( $this, 'filter_structured_data_product' ), 1000 );

		// 9. i18n.
		add_action( 'init', array( $this, 'load_textdomain' ) );

		// 10. Admin notice so it is obvious why purchasing is off.
		add_action( 'admin_notices', array( $this, 'admin_notice' ) );

		// 11. Reviews: force reviews off everywhere, regardless of settings.
		add_filter( 'pre_option_woocommerce_enable_reviews', array( $this, 'filter_reviews_enabled' ), 1000 );
		add_filter( 'pre_option_woocommerce_enable_review_rating', array( $this, 'filter_reviews_enabled' ), 1000 );
		add_filter( 'comments_open', array( $this, 'filter_comments_open' ), 1000, 2 );
		add_filter( 'woocommerce_product_tabs', array( $this, 'filter_product_tabs' ), 1000 );
	}

	/**
	 * Force the reviews settings off.
	 *
	 * @param mixed $value Current option value.
	 * @return string Always 'no'.
	 */
	public function filter_reviews_enabled( mixed $value ): string {
		return 'no';
	}

	/**
	 * Close the comment form on every product.
	 *
	 * @param bool $open    Whether comments are open.
	 * @param int  $post_id Post ID.
	 * @return bool False for products, unchanged otherwise.
	 */
	public function filter_comments_open( bool $open, int $post_id ): bool {
		if ( $post_id && 'product' === get_post_type( $post_id ) ) {
			return false;
		}
		return $open;
	}

	/**
	 * Remove the reviews tab from single product pages.
	 *
	 * @param array $tabs Product tabs.
	 * @return array Filtered tabs.
	 */
	public function filter_product_tabs( array $tabs ): array {
		unset( $tabs['reviews'] );
		return $tabs;
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'disable-purchasing-for-woo',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	/**
	 * Show an admin notice explaining that purchasing is disabled.
	 *
	 * @return void
	 */
	public function admin_notice(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s</p></div>',
			esc_html__( 'Disable Purchasing for Woo is active: purchasing is disabled site-wide.', 'disable-purchasing-for-woo' )
		);
	}

	private function __clone() {}

	public function __wakeup() {
		throw new RuntimeException( 'Cannot unserialize a singleton.' );
	}

	/**
	 * Force every product (and variation) to be non-purchasable.
	 *
	 * Returning false on woocommerce_is_purchasable hides the Add to Cart
	 * button on shop archives and single product pages while keeping prices.
	 *
	 * @param bool $purchasable Whether the product is purchasable.
	 * @return bool Always false.
	 */
	public function filter_is_purchasable( bool $purchasable ): bool {
		return false;
	}

	/**
	 * Reject every add-to-cart attempt, whatever the entry point.
	 *
	 * woocommerce_add_to_cart_validation fires in WC()->cart->add_to_cart(),
	 * which backs the classic form, the ?add-to-cart= query parameter,
	 * the wc-ajax=add_to_cart endpoint, and the Store API add-item route —
	 * so items can never even enter the cart.
	 *
	 * @param bool $passed     Whether the add-to-cart passed validation.
	 * @return bool Always false.
	 */
	public function filter_add_to_cart_validation( bool $passed ): bool {
		return false;
	}

	/**
	 * Remove all payment gateways as a last line of defense.
	 *
	 * Even if a third-party plugin renders a checkout, there is nothing
	 * available to pay with.
	 *
	 * @param array $gateways Available gateways.
	 * @return array Always empty.
	 */
	public function filter_payment_gateways( array $gateways ): array {
		return array();
	}

	/**
	 * Unregister the WooCommerce cart widget so header/sidebars show no cart.
	 *
	 * @return void
	 */
	public function unregister_cart_widget(): void {
		unregister_widget( 'WC_Widget_Cart' );
	}

	/**
	 * Dequeue cart fragments so cached pages stop refreshing a mini-cart
	 * that is permanently empty.
	 *
	 * @return void
	 */
	public function dequeue_cart_scripts(): void {
		wp_dequeue_script( 'wc-cart-fragments' );
		wp_deregister_script( 'wc-cart-fragments' );
	}

	/**
	 * Strip order-related items from the My Account menu.
	 *
	 * Orders, downloads, and payment methods disappear from the account
	 * dashboard; the underlying endpoints are also blocked by the
	 * template_redirect guard.
	 *
	 * @param array $items My Account menu items.
	 * @return array Filtered menu items.
	 */
	public function filter_account_menu_items( array $items ): array {
		unset(
			$items['orders'],
			$items['downloads'],
			$items['payment-methods']
		);

		return $items;
	}

	/**
	 * Remove every WooCommerce REST route.
	 *
	 * The rest_endpoints filter receives the full route map before dispatch,
	 * so stripping the '/wc' prefixed routes makes all WooCommerce API
	 * namespaces (wc/v1, wc/v2, wc/v3, wc-auth, wc-analytics, wc-admin,
	 * wc-telemetry, ...) return 404. This closes the last possible
	 * order-creation path (POST /wc/v3/orders with an API key).
	 *
	 * WordPress core and third-party non-WooCommerce routes are untouched.
	 *
	 * @param array $endpoints Registered REST routes.
	 * @return array Filtered route map.
	 */
	public function filter_rest_endpoints( array $endpoints ): array {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wc' ) ) {
				unset( $endpoints[ $route ] );
			}
		}

		return $endpoints;
	}

	/**
	 * Force product structured data to advertise price and InStock.
	 *
	 * Purchasing is disabled, but the products themselves are still real,
	 * priced, and in stock. This keeps the schema.org Offer markup
	 * consistent for search engines regardless of what any theme or
	 * plugin does with the purchasable flag.
	 *
	 * @param array $markup Product structured data.
	 * @return array Updated markup.
	 */
	public function filter_structured_data_product( array $markup ): array {
		if ( empty( $markup['offers'] ) || ! is_array( $markup['offers'] ) ) {
			return $markup;
		}

		foreach ( $markup['offers'] as &$offer ) {
			if ( is_array( $offer ) ) {
				$offer['availability'] = 'http://schema.org/InStock';
			}
		}
		unset( $offer );

		return $markup;
	}

	/**
	 * Redirect direct visits to cart and checkout back to the shop page.
	 *
	 * Covers classic shortcodes, WooCommerce blocks, and the order-pay /
	 * order-received endpoints, so direct links cannot bypass the hidden UI.
	 *
	 * @return void
	 */
	public function block_cart_checkout(): void {
		if ( ! function_exists( 'is_checkout' ) || ! function_exists( 'wc_get_page_permalink' ) ) {
			return;
		}

		if ( is_cart() || is_checkout() || is_wc_endpoint_url() ) {
			wp_safe_redirect( wc_get_page_permalink( 'shop' ) );
			exit;
		}
	}

	/**
	 * Empty the cart on every front-end load so no items can linger
	 * (e.g. added before the plugin was enabled or via the Store API).
	 *
	 * @return void
	 */
	public function empty_cart(): void {
		if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}

		WC()->cart->empty_cart();
	}
}

Disable_Purchasing_For_Woo::instance();
