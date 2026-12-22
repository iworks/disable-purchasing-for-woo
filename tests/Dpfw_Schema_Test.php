<?php
/**
 * Structured data (schema) tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Schema_Test extends Dpfw_Test_Case {

	public function test_structured_data_keeps_instock(): void {
		$markup = array(
			'offers' => array(
				array(
					'price'        => '19.99',
					'availability' => 'http://schema.org/OutOfStock',
				),
			),
		);
		$result = apply_filters( 'woocommerce_structured_data_product', $markup );
		$this->assertSame( 'http://schema.org/InStock', $result['offers'][0]['availability'] );
		$this->assertSame( '19.99', $result['offers'][0]['price'], 'Price must be preserved' );
	}

	public function test_structured_data_handles_missing_offers(): void {
		$result = apply_filters( 'woocommerce_structured_data_product', array() );
		$this->assertSame( array(), $result );
	}

	public function test_structured_data_handles_non_array_offers(): void {
		$result = apply_filters( 'woocommerce_structured_data_product', array( 'offers' => false ) );
		$this->assertSame( array( 'offers' => false ), $result );
	}
}
