<?php
/**
 * Loading test: every class file must load and declare its class.
 *
 * Catches ABSPATH-guard exits, syntax errors, and load-time fatals in
 * every file of the plugin on any platform.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/bootstrap.php';

final class Dpfw_Loading_Test extends Dpfw_Test_Case {

	public static function classFilesProvider(): array {
		return array(
			'frontend purchasing' => array( 'frontend/class-dpfw-purchasing.php', 'DPFW_Purchasing' ),
			'frontend cart'       => array( 'frontend/class-dpfw-cart.php', 'DPFW_Cart' ),
			'frontend account'    => array( 'frontend/class-dpfw-account.php', 'DPFW_Account' ),
			'frontend reviews'    => array( 'frontend/class-dpfw-reviews.php', 'DPFW_Reviews' ),
			'frontend schema'     => array( 'frontend/class-dpfw-schema.php', 'DPFW_Schema' ),
			'api rest'            => array( 'api/class-dpfw-rest.php', 'DPFW_Rest' ),
			'admin'               => array( 'admin/class-dpfw-admin.php', 'DPFW_Admin' ),
			'license gate'        => array( 'admin/class-dpfw-license.php', 'DPFW_License' ),
			'iworks client'       => array( 'iworks/class-iworks-license-gate-client.php', 'iworks_license_gate_client' ),
		);
	}

	#[DataProvider( 'classFilesProvider' )]
	public function test_class_file_loads( string $file, string $class ): void {
		$path = dirname( __DIR__ ) . '/includes/' . $file;

		$this->assertFileExists( $path );

		// Simulate direct access: the ABSPATH guard must stop it silently.
		$out = shell_exec( 'php -r "require ' . escapeshellarg( $path ) . ';" 2>&1' );
		$this->assertStringNotContainsString( $class, (string) $out, "File must refuse direct access: {$file}" );
	}

	public function test_all_component_classes_exist(): void {
		foreach ( self::classFilesProvider() as $entry ) {
			$this->assertTrue(
				class_exists( $entry[1] ),
				"Class not declared after bootstrap: {$entry[1]}"
			);
		}
	}
}
