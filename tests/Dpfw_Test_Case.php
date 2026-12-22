<?php
/**
 * Base test case with the shared instance helper.
 *
 * @package DisablePurchasingForWoo
 */

abstract class Dpfw_Test_Case extends PHPUnit\Framework\TestCase {

	/**
	 * Re-init a fresh plugin instance for isolation.
	 */
	protected function fresh_instance(): Disable_Purchasing_For_Woo {
		$class = new ReflectionClass( Disable_Purchasing_For_Woo::class );
		return $class->newInstanceWithoutConstructor();
	}
}
