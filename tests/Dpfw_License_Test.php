<?php
/**
 * License gate integration tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( DPFW_License::class )]
final class Dpfw_License_Test extends Dpfw_Test_Case {

	public function test_client_class_is_available(): void {
		$this->assertTrue( class_exists( 'iworks_license_gate_client' ) );
	}

	public function test_license_row_is_registered(): void {
		$license = new DPFW_License();
		$rows    = apply_filters( 'iworks/license-gate/licenses', array() );

		$this->assertNotEmpty( $rows );

		$row = null;
		foreach ( $rows as $candidate ) {
			if ( 'disable-purchasing-for-woo' === ( $candidate['slug'] ?? '' ) ) {
				$row = $candidate;
				break;
			}
		}

		$this->assertNotNull( $row, 'Product row missing from the licenses filter' );
		$this->assertSame( 'disable-purchasing-for-woo', $row['slug'] );
		$this->assertSame( DISABLE_PURCHASING_FOR_WOO_VERSION, $row['version'] );
		$this->assertArrayHasKey( 'key', $row );
		$this->assertTrue( array_key_exists( 'valid', $row ) );
	}

	public function test_unknown_slug_row_is_not_added_by_others(): void {
		$license = new DPFW_License();
		$rows    = apply_filters( 'iworks/license-gate/licenses', array() );
		foreach ( $rows as $row ) {
			$this->assertSame( 'disable-purchasing-for-woo', $row['slug'] );
		}
	}
}
