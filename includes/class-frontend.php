<?php
/**
 * Shows the invoice on the customer's My Account > View order page.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

use WC_Order;

defined( 'ABSPATH' ) || exit;

/**
 * Hooks into the WooCommerce "view order" endpoint. WooCommerce has already
 * checked that the current user may view the order before this runs.
 */
final class Frontend {

	/**
	 * Registers hooks.
	 */
	public function register_hooks(): void {
		add_action( 'woocommerce_view_order', array( $this, 'maybe_render' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * Loads the invoice assets only on the view-order endpoint.
	 */
	public function enqueue(): void {
		if ( 'off' === Settings::get( 'placement' ) ) {
			return;
		}

		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'view-order' ) ) {
			Assets::enqueue();
		}
	}

	/**
	 * Renders the invoice, replacing or following the default order details.
	 *
	 * @param int $order_id Order ID passed by WooCommerce.
	 */
	public function maybe_render( $order_id ): void {
		$placement = Settings::get( 'placement' );
		$order     = wc_get_order( $order_id );

		if ( 'off' === $placement || ! $order instanceof WC_Order ) {
			return;
		}

		if ( 'replace' === $placement ) {
			remove_action( 'woocommerce_view_order', 'woocommerce_order_details_table', 10 );
		} else {
			add_action( 'woocommerce_view_order', array( $this, 'render_after' ), 20 );
			return;
		}

		self::render( $order );
	}

	/**
	 * Renders the invoice after the default order details.
	 *
	 * @param int $order_id Order ID passed by WooCommerce.
	 */
	public function render_after( $order_id ): void {
		$order = wc_get_order( $order_id );

		if ( $order instanceof WC_Order ) {
			self::render( $order );
		}
	}

	/**
	 * Prints the invoice for an order using the selected template.
	 *
	 * Themes can override a template by copying it to
	 * `yourtheme/invoice-stylist/{template}.php`.
	 *
	 * @param WC_Order $order Order to render.
	 */
	public static function render( WC_Order $order ): void {
		$invoice  = Invoice::from_order( $order );
		$template = array_key_exists( $invoice['template'], Settings::templates() ) ? $invoice['template'] : 'classic';

		wc_get_template(
			$template . '.php',
			array( 'invoice' => $invoice ),
			'invoice-stylist/',
			INVOICE_STYLIST_DIR . 'templates/'
		);
	}

	/**
	 * Prints a template part from templates/parts/.
	 *
	 * @param string               $name Part name, without extension.
	 * @param array<string, mixed> $args Variables for the part.
	 */
	public static function part( string $name, array $args ): void {
		wc_get_template(
			'parts/' . $name . '.php',
			$args,
			'invoice-stylist/',
			INVOICE_STYLIST_DIR . 'templates/'
		);
	}
}
