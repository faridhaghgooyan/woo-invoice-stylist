<?php
/**
 * Registers the invoice stylesheet and script.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

defined( 'ABSPATH' ) || exit;

/**
 * Registers assets on every request so both the storefront and the admin
 * print view can enqueue them by handle.
 */
final class Assets {

	/**
	 * Style and script handle.
	 */
	public const HANDLE = 'invoice-stylist';

	/**
	 * Hooks asset registration.
	 */
	public function register_hooks(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'register' ), 5 );
		add_action( 'admin_enqueue_scripts', array( $this, 'register' ), 5 );
	}

	/**
	 * Registers the stylesheet, the accent color and the print script.
	 */
	public function register(): void {
		wp_register_style(
			self::HANDLE,
			INVOICE_STYLIST_URL . 'assets/css/invoice.css',
			array(),
			INVOICE_STYLIST_VERSION
		);

		$accent = sanitize_hex_color( (string) Settings::get( 'accent_color' ) );
		$accent = $accent ? $accent : Settings::DEFAULT_ACCENT;

		wp_add_inline_style( self::HANDLE, '.invoice-stylist{--invoice-stylist-accent:' . $accent . ';}' );

		wp_register_script(
			self::HANDLE,
			INVOICE_STYLIST_URL . 'assets/js/invoice.js',
			array(),
			INVOICE_STYLIST_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	/**
	 * Enqueues the registered invoice assets.
	 */
	public static function enqueue(): void {
		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );
	}
}
