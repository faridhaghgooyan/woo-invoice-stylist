<?php
/**
 * Class autoloader.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

defined( 'ABSPATH' ) || exit;

/**
 * Maps InvoiceStylist\Foo_Bar to includes/class-foo-bar.php and
 * InvoiceStylist\Admin\Foo_Bar to includes/Admin/class-foo-bar.php.
 */
final class Autoloader {

	/**
	 * Registers the autoloader with SPL.
	 */
	public static function register(): void {
		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	/**
	 * Loads a class file if it belongs to this plugin.
	 *
	 * @param string $class_name Fully qualified class name.
	 */
	public static function load( string $class_name ): void {
		$prefix = __NAMESPACE__ . '\\';

		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}

		$parts = explode( '\\', substr( $class_name, strlen( $prefix ) ) );
		$class = array_pop( $parts );
		$file  = 'class-' . str_replace( '_', '-', strtolower( $class ) ) . '.php';
		$path  = __DIR__ . '/' . ( $parts ? implode( '/', $parts ) . '/' : '' ) . $file;

		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
}
