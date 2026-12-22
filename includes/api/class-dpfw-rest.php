<?php
/**
 * WooCommerce REST API blocker.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * REST API blocker.
 */
final class DPFW_Rest {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_filter( 'rest_endpoints', array( $this, 'filter_rest_endpoints' ), 1000 );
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
}
