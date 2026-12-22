<?php
/**
 * Purchasing blocker: makes every product non-purchasable and rejects
 * every add-to-cart attempt.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Purchasing blocker.
 */
final class DPFW_Purchasing {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		// UI: hide Add to Cart everywhere (archives, singles, variations).
		add_filter( 'woocommerce_is_purchasable', array( $this, 'filter_is_purchasable' ), 1000 );
		add_filter( 'woocommerce_variation_is_purchasable', array( $this, 'filter_is_purchasable' ), 1000 );

		// Backend: reject every add-to-cart attempt regardless of surface.
		// Covers classic forms, ?add-to-cart= URLs, WC_Ajax, and the
		// Store API (cart blocks) in one hook.
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'filter_add_to_cart_validation' ), 1000, 5 );

		// Defense in depth: no payment gateways can ever be offered.
		add_filter( 'woocommerce_available_payment_gateways', array( $this, 'filter_payment_gateways' ), 1000 );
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
	 * @param bool $passed Whether the add-to-cart passed validation.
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
}
