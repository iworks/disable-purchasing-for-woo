<?php
/**
 * Cart blocker: routes, cart contents, and cart UI housekeeping.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cart blocker.
 */
final class DPFW_Cart {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_action( 'template_redirect', array( $this, 'block_cart_checkout' ) );
		add_action( 'wp_loaded', array( $this, 'empty_cart' ) );
		add_action( 'widgets_init', array( $this, 'unregister_cart_widget' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_cart_scripts' ), 100 );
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
}
