<?php
/**
 * Structured data: keeps price and InStock in product schema.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Structured data.
 */
final class DPFW_Schema {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_filter( 'woocommerce_structured_data_product', array( $this, 'filter_structured_data_product' ), 1000 );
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
}
