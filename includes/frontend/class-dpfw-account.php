<?php
/**
 * My Account page cleaner: strips order-related entries.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * My Account cleaner.
 */
final class DPFW_Account {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_filter( 'woocommerce_account_menu_items', array( $this, 'filter_account_menu_items' ), 1000 );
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
}
