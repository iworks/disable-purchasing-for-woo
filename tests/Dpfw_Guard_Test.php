<?php
/**
 * ABSPATH guard test.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( Disable_Purchasing_For_Woo::class )]
final class Dpfw_Guard_Test extends Dpfw_Test_Case {

	public function test_plugin_file_refuses_direct_access(): void {
		$file = dirname( __DIR__ ) . '/disable-purchasing-for-woo.php';
		$out  = shell_exec( 'php -r "require ' . escapeshellarg( $file ) . ';" 2>&1' );
		$this->assertStringNotContainsString( 'Disable_Purchasing', (string) $out, 'Plugin must not run outside WordPress' );
	}
}
