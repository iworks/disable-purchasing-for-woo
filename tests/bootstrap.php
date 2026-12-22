<?php
/**
 * PHPUnit bootstrap: a minimal WordPress shim.
 *
 * The plugin is a set of stateless filter callbacks, so the tests do not
 * need a full WordPress install. This bootstrap defines ABSPATH (so the
 * plugin file loads) and stubs every WordPress/WooCommerce function the
 * plugin calls, recording filter registrations so tests can assert wiring.
 *
 * @package DisablePurchasingForWoo
 */

define( 'ABSPATH', __DIR__ . '/../' );

/** Tracks registered filters/actions: name => [ priority => callable ]. */
$GLOBALS['dpfw_test_filters'] = array();

/** Tracks enqueued/dequeued scripts. */
$GLOBALS['dpfw_test_scripts'] = array(
	'enqueued'   => array(),
	'dequeued'   => array(),
	'deregister' => array(),
);

/** Tracks unregistered widgets. */
$GLOBALS['dpfw_test_widgets'] = array();

/** Option store. */
$GLOBALS['dpfw_test_options'] = array();

function add_filter( string $hook, callable $callback, int $priority = 10, int $args = 1 ): bool {
	$GLOBALS['dpfw_test_filters'][ $hook ][ $priority ][] = $callback;
	return true;
}

function add_action( string $hook, callable $callback, int $priority = 10, int $args = 1 ): bool {
	return add_filter( $hook, $callback, $priority, $args );
}

function apply_filters( string $hook, mixed $value, ...$args ): mixed {
	if ( ! isset( $GLOBALS['dpfw_test_filters'][ $hook ] ) ) {
		return $value;
	}
	$priorities = $GLOBALS['dpfw_test_filters'][ $hook ];
	ksort( $priorities );
	foreach ( $priorities as $callbacks ) {
		foreach ( $callbacks as $callback ) {
			$value = call_user_func( $callback, $value, ...$args );
		}
	}
	return $value;
}

function wp_dequeue_script( string $handle ): void {
	$GLOBALS['dpfw_test_scripts']['dequeued'][] = $handle;
}

function wp_deregister_script( string $handle ): void {
	$GLOBALS['dpfw_test_scripts']['deregister'][] = $handle;
}

function unregister_widget( string $widget ): void {
	$GLOBALS['dpfw_test_widgets'][] = $widget;
}

function load_plugin_textdomain( string $domain, bool $deprecated = false, string $path = '' ): bool {
	return true;
}

function plugin_basename( string $file ): string {
	return basename( $file );
}

function current_user_can( string $capability ): bool {
	return true;
}

/**
 * WP shim: accepts a post ID, a WP_Post, or null. The union type in the
 * signature is PHP 8-only and the 7.4 lint job parses this file, so the
 * accepted types are documented here instead of declared.
 *
 * @param int|WP_Post|null $post
 */
function get_post_type( $post = null ) {
	return $GLOBALS['dpfw_test_post_type'] ?? false;
}

function plugin_dir_path( string $file ): string {
	return rtrim( dirname( $file ), '/\\' ) . '/';
}

function sanitize_key( string $key ): string {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
}

function sanitize_text_field( string $str ): string {
	return trim( $str );
}

function esc_url_raw( string $url ): string {
	return $url;
}

function untrailingslashit( string $value ): string {
	return rtrim( $value, '/\\' );
}

function get_option( string $option, mixed $default = false ): mixed {
	return $GLOBALS['dpfw_test_options'][ $option ] ?? $default;
}

function update_option( string $option, mixed $value, bool $autoload = true ): bool {
	$GLOBALS['dpfw_test_options'][ $option ] = $value;
	return true;
}

function delete_option( string $option ): bool {
	unset( $GLOBALS['dpfw_test_options'][ $option ] );
	return true;
}

function admin_url( string $path = '' ): string {
	return 'https://example.org/wp-admin/' . $path;
}

class WP_Post {
}

function esc_html( string $text ): string {
	return $text;
}

function esc_html__( string $text, string $domain = 'default' ): string {
	return $text;
}

function __( string $text, string $domain = 'default' ): string {
	return $text;
}

function wp_safe_redirect( string $location, int $status = 302 ): void {
	throw new Dpfw_Test_Redirect_Exception( $location );
}

class WP_Admin_Bar {
	public array $nodes = array();

	public function add_node( array $node ): void {
		$this->nodes[ $node['id'] ] = $node;
	}
}

class Dpfw_Test_Redirect_Exception extends Exception {
}

require_once __DIR__ . '/Dpfw_Test_Case.php';
require_once __DIR__ . '/../disable-purchasing-for-woo.php';
