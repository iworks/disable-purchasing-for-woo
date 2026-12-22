<?php
/**
 * REST API blocking tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Rest_Test extends Dpfw_Test_Case {

	public static function wooRoutesProvider(): array {
		return array(
			'orders'         => array( '/wc/v3/orders' ),
			'products'       => array( '/wc/v2/products' ),
			'legacy'         => array( '/wc/v1/orders' ),
			'auth'           => array( '/wc-auth/v1/authorize' ),
			'analytics'      => array( '/wc-analytics/reports/orders' ),
			'admin'          => array( '/wc-admin/options' ),
			'store checkout' => array( '/wc/store/v1/checkout' ),
		);
	}

	#[DataProvider( 'wooRoutesProvider' )]
	public function test_woo_routes_are_removed( string $route ): void {
		$endpoints = array(
			$route               => array(),
			'/wp/v2/posts'       => array(),
			'/my-plugin/v1/data' => array(),
		);
		$result = apply_filters( 'rest_endpoints', $endpoints );
		$this->assertArrayNotHasKey( $route, $result );
	}

	public function test_core_and_third_party_routes_survive(): void {
		$endpoints = array(
			'/wp/v2/posts'       => array(),
			'/my-plugin/v1/data' => array(),
		);
		$result = apply_filters( 'rest_endpoints', $endpoints );
		$this->assertSame( $endpoints, $result );
	}
}
