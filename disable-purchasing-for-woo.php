<?php
/**
 * Plugin Name:       Disable Purchasing for Woo
 * Plugin URI:        https://premium.iworks.pl/product/wylaczenie-sprzedawania-w-woo/
 * Description:       Disables purchasing site-wide: hides Add to Cart buttons, blocks direct cart/checkout access, and empties the cart.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Requires Plugins:  woocommerce
 * Author:            Marcin Pietrzak
 * Author URI:        https://iworks.pl/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       disable-purchasing-for-woo
 * Domain Path:       /languages
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

define( 'DISABLE_PURCHASING_FOR_WOO_VERSION', '1.0.0' );
define( 'DISABLE_PURCHASING_FOR_WOO_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Load the component classes, grouped by target: admin surfaces,
 * front-end shop behavior, and the REST API.
 */
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/frontend/class-dpfw-purchasing.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/frontend/class-dpfw-cart.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/frontend/class-dpfw-account.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/frontend/class-dpfw-reviews.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/frontend/class-dpfw-schema.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/api/class-dpfw-rest.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/admin/class-dpfw-admin.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/admin/class-dpfw-site-health.php';
require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/admin/class-dpfw-license.php';

/**
 * Main plugin bootstrap. Instantiates every component, each of which
 * registers its own hooks. Everything depends on WooCommerce being active.
 */
final class Disable_Purchasing_For_Woo {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return self
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Instantiate every component. Each component registers its own hooks
	 * in its constructor.
	 */
	private function __construct() {
		new DPFW_Purchasing();
		new DPFW_Cart();
		new DPFW_Rest();
		new DPFW_Account();
		new DPFW_Reviews();
		new DPFW_Schema();
		new DPFW_Admin();
		new DPFW_Site_Health();
		new DPFW_License();
	}

	private function __clone() {}

	public function __wakeup() {
		throw new RuntimeException( 'Cannot unserialize a singleton.' );
	}
}

Disable_Purchasing_For_Woo::instance();
