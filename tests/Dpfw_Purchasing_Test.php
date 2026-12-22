<?php
/**
 * Purchasing-blocking tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Purchasing_Test extends Dpfw_Test_Case {

	public function test_product_is_never_purchasable(): void {
		$this->assertFalse( apply_filters( 'woocommerce_is_purchasable', true ) );
	}

	public function test_variation_is_never_purchasable(): void {
		$this->assertFalse( apply_filters( 'woocommerce_variation_is_purchasable', true ) );
	}

	public function test_add_to_cart_is_always_rejected(): void {
		$this->assertFalse( apply_filters( 'woocommerce_add_to_cart_validation', true, 123, 2 ) );
	}

	public function test_no_payment_gateways_are_available(): void {
		$gateways = apply_filters( 'woocommerce_available_payment_gateways', array( 'bacs' => new stdClass() ) );
		$this->assertSame( array(), $gateways );
	}

	public function test_hooks_are_registered(): void {
		$filters = $GLOBALS['dpfw_test_filters'];
		foreach ( array( 'woocommerce_is_purchasable', 'woocommerce_variation_is_purchasable', 'woocommerce_add_to_cart_validation', 'woocommerce_available_payment_gateways' ) as $hook ) {
			$this->assertArrayHasKey( $hook, $filters, "Filter not registered: {$hook}" );
		}
	}
}
