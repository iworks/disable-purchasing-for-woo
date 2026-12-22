<?php
/**
 * Cart UI housekeeping tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Housekeeping_Test extends Dpfw_Test_Case {

	public function test_cart_widget_is_unregistered(): void {
		$GLOBALS['dpfw_test_widgets'] = array();
		$instance                     = $this->fresh_instance();
		$instance->unregister_cart_widget();
		$this->assertContains( 'WC_Widget_Cart', $GLOBALS['dpfw_test_widgets'] );
	}

	public function test_cart_fragments_script_is_removed(): void {
		$GLOBALS['dpfw_test_scripts'] = array(
			'enqueued'   => array(),
			'dequeued'   => array(),
			'deregister' => array(),
		);
		$instance                     = $this->fresh_instance();
		$instance->dequeue_cart_scripts();
		$this->assertContains( 'wc-cart-fragments', $GLOBALS['dpfw_test_scripts']['dequeued'] );
		$this->assertContains( 'wc-cart-fragments', $GLOBALS['dpfw_test_scripts']['deregister'] );
	}
}
