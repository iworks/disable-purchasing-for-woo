<?php
/**
 * Site Health integration tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

/**
 * Test double that can fake WooCommerce availability.
 */
class Dpfw_Site_Health_Fake_Woo extends DPFW_Site_Health {
	public bool $fake_active = false;

	protected function woocommerce_active(): bool {
		return $this->fake_active;
	}
}

#[CoversClass( DPFW_Site_Health::class )]
final class Dpfw_Site_Health_Test extends Dpfw_Test_Case {

	public function test_site_health_test_is_registered(): void {
		$tests = apply_filters( 'site_status_tests', array( 'direct' => array() ) );
		$this->assertArrayHasKey( 'dpfw_purchasing_disabled', $tests['direct'] );
	}

	public function test_debug_information_section_is_added(): void {
		$info = apply_filters( 'debug_information', array() );
		$this->assertArrayHasKey( 'disable-purchasing-for-woo', $info );

		$fields = $info['disable-purchasing-for-woo']['fields'];
		$this->assertSame( DISABLE_PURCHASING_FOR_WOO_VERSION, $fields['version']['value'] );
		$this->assertSame( 'no', $fields['purchasable']['debug'] );
		$this->assertSame( 'yes', $fields['rest_blocked']['debug'] );
	}

	public function test_result_is_good_when_woocommerce_active(): void {
		$health = new Dpfw_Site_Health_Fake_Woo();
		$health->fake_active = true;
		$result = $health->get_test_purchasing_disabled();
		$this->assertSame( 'good', $result['status'] );
	}

	public function test_result_is_critical_without_woocommerce(): void {
		$health = new Dpfw_Site_Health_Fake_Woo();
		$health->fake_active = false;
		$result = $health->get_test_purchasing_disabled();
		$this->assertSame( 'critical', $result['status'] );
	}
}
