<?php
/**
 * Plugin loading and singleton tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Plugin_Test extends Dpfw_Test_Case {

	public function test_plugin_file_loads_and_defines_version(): void {
		$this->assertTrue( class_exists( Disable_Purchasing_For_Woo::class ) );
		$this->assertSame( '1.0.0', DISABLE_PURCHASING_FOR_WOO_VERSION );
	}

	public function test_plugin_header_declares_slug(): void {
		$headers = get_plugin_data_stub();
		$this->assertSame( 'disable-purchasing-for-woo', $headers['TextDomain'] );
	}

	public function test_singleton_returns_same_instance(): void {
		$this->assertSame( Disable_Purchasing_For_Woo::instance(), Disable_Purchasing_For_Woo::instance() );
	}

	public function test_singleton_cannot_be_cloned(): void {
		$this->expectException( Error::class );
		clone Disable_Purchasing_For_Woo::instance();
	}

	public function test_singleton_cannot_be_unserialized(): void {
		$this->expectException( RuntimeException::class );
		unserialize( 'O:26:"Disable_Purchasing_For_Woo":0:{}' );
	}
}

/** Minimal plugin header parser for the header test. */
function get_plugin_data_stub(): array {
	$file   = dirname( __DIR__ ) . '/disable-purchasing-for-woo.php';
	$source = file_get_contents( $file );
	preg_match( '/Text Domain:\s*(\S+)/', (string) $source, $m );
	return array( 'TextDomain' => $m[1] ?? '' );
}
