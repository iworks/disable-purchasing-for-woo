<?php
/**
 * My Account menu tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Account_Menu_Test extends Dpfw_Test_Case {

	public static function removedItemsProvider(): array {
		return array(
			'orders'          => array( 'orders' ),
			'downloads'       => array( 'downloads' ),
			'payment methods' => array( 'payment-methods' ),
		);
	}

	#[DataProvider( 'removedItemsProvider' )]
	public function test_order_items_removed_from_account_menu( string $item ): void {
		$items = array(
			'dashboard'       => 'Dashboard',
			$item             => 'Item',
			'edit-address'    => 'Addresses',
			'edit-account'    => 'Account details',
			'customer-logout' => 'Log out',
		);
		$result = apply_filters( 'woocommerce_account_menu_items', $items );
		$this->assertArrayNotHasKey( $item, $result );
		$this->assertArrayHasKey( 'dashboard', $result, 'Unrelated items must be kept' );
		$this->assertArrayHasKey( 'customer-logout', $result, 'Unrelated items must be kept' );
	}
}
