<?php
/**
 * License gate integration: license key management and updates from
 * the iWorks License Gate server.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

require_once DISABLE_PURCHASING_FOR_WOO_DIR . 'includes/iworks/class-iworks-license-gate-client.php';

/**
 * License gate integration.
 */
final class DPFW_License {

	/**
	 * Product slug on the license server.
	 */
	private const SLUG = 'disable-purchasing-for-woo';

	/**
	 * License server base URL.
	 *
	 * The dev placeholder host is replaced with the production server
	 * (premium.iworks.pl) during the release build; see the
	 * replacements() step in build.ts.
	 */
	private const UPDATE_URL = 'https://wordpress.test';

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		iworks_license_gate_client::get_instance(
			array(
				'slug'       => self::SLUG,
				'version'    => DISABLE_PURCHASING_FOR_WOO_VERSION,
				'update_url' => self::UPDATE_URL,
			)
		);

		add_filter( 'iworks/license-gate/licenses', array( $this, 'filter_licenses' ) );
		add_action( 'init', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Load the client's own translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'iworks-license-gate-client',
			false,
			DISABLE_PURCHASING_FOR_WOO_DIR . 'languages'
		);
	}

	/**
	 * Register this product on the shared "iWorks Licenses" screen.
	 *
	 * @param array $rows License rows from all iWorks products.
	 * @return array Rows with this product added.
	 */
	public function filter_licenses( array $rows ): array {
		$client = iworks_license_gate_client::get_instance(
			array(
				'slug'       => self::SLUG,
				'version'    => DISABLE_PURCHASING_FOR_WOO_VERSION,
				'update_url' => self::UPDATE_URL,
			)
		);

		$status = $client->get_license_status();
		$valid  = null;
		if ( is_array( $status ) ) {
			$valid = ( 'yes' === ( $status['result']['valid'] ?? '' ) );
		}

		$rows[] = array(
			'name'    => __( 'Disable Purchasing for Woo', 'disable-purchasing-for-woo' ),
			'slug'    => self::SLUG,
			'version' => DISABLE_PURCHASING_FOR_WOO_VERSION,
			'key'     => $client->get_license_key(),
			'valid'   => $valid,
		);

		return $rows;
	}
}
