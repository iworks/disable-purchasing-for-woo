<?php
/**
 * Admin surface tests.
 *
 * @package DisablePurchasingForWoo
 */

use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/bootstrap.php';

#[CoversClass( DPFW_Admin::class )]
final class Dpfw_Admin_Test extends Dpfw_Test_Case {

	public function test_admin_bar_node_is_registered(): void {
		$bar    = new WP_Admin_Bar();
		$admin  = new DPFW_Admin();
		$admin->admin_bar_node( $bar );
		$this->assertArrayHasKey( 'dpfw-purchasing-disabled', $bar->nodes );
	}

	public function test_admin_bar_node_has_icon_and_badge(): void {
		$bar   = new WP_Admin_Bar();
		$admin = new DPFW_Admin();
		$admin->admin_bar_node( $bar );
		$item = $bar->nodes['dpfw-purchasing-disabled'];

		$this->assertStringContainsString( 'dpfw-no-cart', $item['title'], 'Icon wrapper missing' );
		$this->assertStringContainsString( '<svg', $item['title'], 'Inline SVG icon missing' );
		$this->assertMatchesRegularExpression( '/path fill="red"/', $item['title'], 'Red stripe missing' );
		$this->assertStringContainsString( 'screen-reader-text', $item['title'], 'Accessible label missing' );
		$this->assertSame(
			__( 'Disable Purchasing for Woo is active: purchasing is disabled site-wide.', 'disable-purchasing-for-woo' ),
			$item['meta']['title']
		);
	}

	public function test_styles_are_printed(): void {
		ob_start();
		( new DPFW_Admin() )->admin_bar_styles();
		$styles = (string) ob_get_clean();

		$this->assertStringContainsString( '#wpadminbar .dpfw-no-cart', $styles );
	}

	public function test_svg_is_embedded_verbatim(): void {
		$bar   = new WP_Admin_Bar();
		$admin = new DPFW_Admin();
		$admin->admin_bar_node( $bar );
		$title = $bar->nodes['dpfw-purchasing-disabled']['title'];

		$expected = (string) file_get_contents( dirname( __DIR__ ) . '/assets/images/no-cart.svg' );
		$this->assertStringContainsString( $expected, $title, 'The SVG must be embedded byte-for-byte, unmodified' );
	}

	public function test_svg_contains_no_script(): void {
		$svg = (string) file_get_contents( dirname( __DIR__ ) . '/assets/images/no-cart.svg' );

		$this->assertDoesNotMatchRegularExpression( '/<script[\s>]/i', $svg, 'SVG must not contain a <script> element' );
		$this->assertDoesNotMatchRegularExpression( '/javascript:/i', $svg, 'SVG must not use javascript: URLs' );
		$this->assertDoesNotMatchRegularExpression( '/\son[a-z]+\s*=/i', $svg, 'SVG must not use inline event handlers (onload, onclick, ...)' );
		$this->assertDoesNotMatchRegularExpression( '/<foreignObject[\s>]/i', $svg, 'SVG must not embed foreignObject (HTML/XSS carrier)' );
	}
}
