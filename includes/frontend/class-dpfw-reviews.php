<?php
/**
 * Review blocker: forces product reviews and ratings off everywhere.
 *
 * @package DisablePurchasingForWoo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Review blocker.
 */
final class DPFW_Reviews {

	/**
	 * Wire hooks.
	 */
	public function __construct() {
		add_filter( 'pre_option_woocommerce_enable_reviews', array( $this, 'filter_reviews_enabled' ), 1000 );
		add_filter( 'pre_option_woocommerce_enable_review_rating', array( $this, 'filter_reviews_enabled' ), 1000 );
		add_filter( 'comments_open', array( $this, 'filter_comments_open' ), 1000, 2 );
		add_filter( 'woocommerce_product_tabs', array( $this, 'filter_product_tabs' ), 1000 );
	}

	/**
	 * Force the reviews settings off.
	 *
	 * @param mixed $value Current option value.
	 * @return string Always 'no'.
	 */
	public function filter_reviews_enabled( mixed $value ): string {
		return 'no';
	}

	/**
	 * Close the comment form on every product.
	 *
	 * @param bool $open    Whether comments are open.
	 * @param int  $post_id Post ID.
	 * @return bool False for products, unchanged otherwise.
	 */
	public function filter_comments_open( bool $open, int $post_id ): bool {
		if ( $post_id && 'product' === get_post_type( $post_id ) ) {
			return false;
		}
		return $open;
	}

	/**
	 * Remove the reviews tab from single product pages.
	 *
	 * @param array $tabs Product tabs.
	 * @return array Filtered tabs.
	 */
	public function filter_product_tabs( array $tabs ): array {
		unset( $tabs['reviews'] );
		return $tabs;
	}
}
