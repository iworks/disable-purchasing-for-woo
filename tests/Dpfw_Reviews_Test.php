<?php
/**
 * Product reviews (opinie) force-off tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Reviews_Test extends Dpfw_Test_Case {

	public function test_reviews_option_is_forced_off(): void {
		$this->assertSame( 'no', apply_filters( 'pre_option_woocommerce_enable_reviews', 'yes' ) );
	}

	public function test_ratings_option_is_forced_off(): void {
		$this->assertSame( 'no', apply_filters( 'pre_option_woocommerce_enable_review_rating', 'yes' ) );
	}

	public function test_comments_are_closed_on_products(): void {
		$GLOBALS['dpfw_test_post_type'] = 'product';
		$this->assertFalse( apply_filters( 'comments_open', true, 123 ) );
	}

	public function test_comments_elsewhere_are_untouched(): void {
		$GLOBALS['dpfw_test_post_type'] = 'post';
		$this->assertTrue( apply_filters( 'comments_open', true, 5 ) );

		$GLOBALS['dpfw_test_post_type'] = false;
		$this->assertTrue( apply_filters( 'comments_open', true, 0 ) );
	}

	public function test_reviews_tab_is_removed(): void {
		$tabs = array(
			'description' => array( 'title' => 'Description' ),
			'reviews'     => array( 'title' => 'Reviews' ),
		);
		$result = apply_filters( 'woocommerce_product_tabs', $tabs );
		$this->assertArrayNotHasKey( 'reviews', $result );
		$this->assertArrayHasKey( 'description', $result, 'Unrelated tabs must be kept' );
	}
}
