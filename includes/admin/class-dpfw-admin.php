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
		add_action( 'admin_bar_menu', array( $this, 'admin_bar_node' ), 100 );
		add_action( 'admin_head', array( $this, 'admin_bar_styles' ) );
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
	 * Add an admin bar node with a cart icon and a red badge, so it is
	 * obvious why purchasing is off — without a notice on every screen.
	 *
	 * @param WP_Admin_Bar $admin_bar The admin bar object.
	 * @return void
	 */
	public function admin_bar_node( $admin_bar ): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}

		$title = sprintf(
			'<span class="ab-icon dpfw-no-cart" aria-hidden="true">%s</span>'
			. '<span class="screen-reader-text">%s</span>',
			$this->no_cart_svg(),
			esc_html__( 'Disable Purchasing for Woo is active: purchasing is disabled site-wide.', 'disable-purchasing-for-woo' )
		);
		$admin_bar->add_node(
			array(
				'id'    => 'dpfw-purchasing-disabled',
				'title' => $title,
				'href'  => admin_url( 'plugins.php#disable-purchasing-for-woo' ),
				'meta'  => array(
					'title' => __( 'Disable Purchasing for Woo is active: purchasing is disabled site-wide.', 'disable-purchasing-for-woo' ),
				),
			)
		);
	}

	/**
	 * The "no cart" icon: a white cart crossed out with a red stripe.
	 *
	 * Read verbatim from assets/icons/no-cart.svg — the file is the
	 * single source of truth and its markup is embedded unmodified.
	 * Sizing is done in CSS (admin_bar_styles()), never in the SVG.
	 *
	 * @return string SVG markup, exactly as in the file.
	 */
	private function no_cart_svg(): string {
		$svg = file_get_contents( DISABLE_PURCHASING_FOR_WOO_DIR . 'assets/images/no-cart.svg' );
		return is_string( $svg ) ? $svg : '';
	}

	/**
	 * Print the admin bar node styles: fit the verbatim 256x256 SVG
	 * into the 32px admin bar.
	 *
	 * @return void
	 */
	public function admin_bar_styles(): void {
		?>
		<style type="text/css" id="dpfw-admin-bar">
			#wpadminbar .dpfw-no-cart {
				display: inline-block;
				width: 20px;
				height: 20px;
				line-height: 0;
			}
			/* The SVG ships without a viewBox (kept verbatim), so it is
			   scaled with a transform: 20 / 256 = 0.078125. */
			#wpadminbar .dpfw-no-cart svg {
				display: block;
				margin-top: 5px;
				transform: scale(0.078125);
				transform-origin: 0 0;
			}
		</style>
		<?php
	}
}
