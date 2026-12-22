<?php
/**
 * Admin surface: textdomain loading and the admin notice.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin surface.
 */
final class DPFW_Admin {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'admin_notices', array( $this, 'admin_notice' ) );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'disable-purchasing-for-woo',
			false,
			DISABLE_PURCHASING_FOR_WOO_DIR . 'languages'
		);
	}

	/**
	 * Show an admin notice explaining that purchasing is disabled.
	 *
	 * @return void
	 */
	public function admin_notice(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s</p></div>',
			esc_html__( 'Disable Purchasing for Woo is active: purchasing is disabled site-wide.', 'disable-purchasing-for-woo' )
		);
	}
}
