<?php
/**
 * Site Health integration: a direct test and debug information.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site Health integration.
 *
 * Not final: tests subclass it to fake WooCommerce availability.
 */
class DPFW_Site_Health {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_filter( 'site_status_tests', array( $this, 'filter_site_status_tests' ) );
		add_filter( 'debug_information', array( $this, 'filter_debug_information' ) );
	}

	/**
	 * Register the direct Site Health test.
	 *
	 * @param array $tests Site Health tests.
	 * @return array Tests with the purchasing test added.
	 */
	public function filter_site_status_tests( array $tests ): array {
		$tests['direct']['dpfw_purchasing_disabled'] = array(
			'label' => __( 'Purchasing is disabled site-wide', 'disable-purchasing-for-woo' ),
			'test'  => array( $this, 'get_test_purchasing_disabled' ),
		);

		return $tests;
	}

	/**
	 * Run the direct test.
	 *
	 * Reports good when WooCommerce is active (so the filters apply);
	 * critical when WooCommerce is missing, because then nothing is
	 * blocking purchasing.
	 *
	 * @return array Test result.
	 */
	public function get_test_purchasing_disabled(): array {
		$result = array(
			'badge'       => array(
				'label' => __( 'Disable Purchasing for Woo', 'disable-purchasing-for-woo' ),
				'color' => 'blue',
			),
			'test'        => 'dpfw_purchasing_disabled',
			'actions'     => '',
		);

		if ( $this->woocommerce_active() ) {
			$result['status']      = 'good';
			$result['label']       = __( 'Purchasing is disabled site-wide', 'disable-purchasing-for-woo' );
			$result['description'] = sprintf(
				'<p>%s</p>',
				esc_html__( 'No cart, no checkout, no orders: every path from visitor to order is blocked while prices and stock status stay visible.', 'disable-purchasing-for-woo' )
			);

			return $result;
		}

		$result['status']      = 'critical';
		$result['label']       = __( 'Disable Purchasing for Woo requires WooCommerce, which is not active', 'disable-purchasing-for-woo' );
		$result['description'] = sprintf(
			'<p>%s</p>',
			esc_html__( 'Activate WooCommerce so the purchasing blockers can run.', 'disable-purchasing-for-woo' )
		);

		return $result;
	}

	/**
	 * Add a debug information section to Site Health.
	 *
	 * @param array $info Debug information sections.
	 * @return array Sections with the plugin section added.
	 */
	public function filter_debug_information( array $info ): array {
		$info['disable-purchasing-for-woo'] = array(
			'label'  => __( 'Disable Purchasing for Woo', 'disable-purchasing-for-woo' ),
			'fields' => array(
				'version'      => array(
					'label' => __( 'Version', 'disable-purchasing-for-woo' ),
					'value' => DISABLE_PURCHASING_FOR_WOO_VERSION,
				),
				'woocommerce'  => array(
					'label' => __( 'WooCommerce active', 'disable-purchasing-for-woo' ),
					'value' => $this->woocommerce_active() ? __( 'Yes', 'disable-purchasing-for-woo' ) : __( 'No', 'disable-purchasing-for-woo' ),
					'debug' => $this->woocommerce_active() ? 'yes' : 'no',
				),
				'purchasable'  => array(
					'label' => __( 'Products purchasable', 'disable-purchasing-for-woo' ),
					'value' => __( 'No', 'disable-purchasing-for-woo' ),
					'debug' => 'no',
				),
				'rest_blocked' => array(
					'label' => __( 'WooCommerce REST API blocked', 'disable-purchasing-for-woo' ),
					'value' => __( 'Yes', 'disable-purchasing-for-woo' ),
					'debug' => 'yes',
				),
			),
		);

		return $info;
	}

	/**
	 * Whether WooCommerce is active.
	 *
	 * Kept as a small overridable method so tests can fake both states.
	 *
	 * @return bool
	 */
	protected function woocommerce_active(): bool {
		return class_exists( 'WooCommerce' );
	}
}
