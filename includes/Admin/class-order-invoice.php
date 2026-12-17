<?php
/**
 * Printable invoice for shop managers, linked from the order edit screen.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist\Admin;

use InvoiceStylist\Assets;
use InvoiceStylist\Frontend;
use WC_Order;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Adds an "Invoice" box to the order screen (HPOS and legacy) and serves a
 * standalone, printable invoice page behind a nonce and capability check.
 */
final class Order_Invoice {

	/**
	 * Action name handled by admin-post.php.
	 */
	public const ACTION = 'invoice_stylist_print';

	/**
	 * Capability needed to print invoices from the admin.
	 */
	public const CAPABILITY = 'edit_shop_orders';

	/**
	 * Registers hooks.
	 */
	public function register_hooks(): void {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'admin_post_' . self::ACTION, array( $this, 'print_invoice' ) );
	}

	/**
	 * Signed URL of the printable invoice for an order.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function url( int $order_id ): string {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action'   => self::ACTION,
					'order_id' => $order_id,
				),
				admin_url( 'admin-post.php' )
			),
			self::ACTION . '_' . $order_id
		);
	}

	/**
	 * Invoice URL for the most recent order, used as a settings preview.
	 *
	 * @return string Empty when the store has no orders yet.
	 */
	public static function preview_url(): string {
		$orders = wc_get_orders(
			array(
				'limit'   => 1,
				'orderby' => 'date',
				'order'   => 'DESC',
				'type'    => 'shop_order',
				'return'  => 'ids',
			)
		);

		return $orders ? self::url( (int) $orders[0] ) : '';
	}

	/**
	 * Adds the meta box on the order edit screen.
	 */
	public function add_meta_box(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		add_meta_box(
			'invoice-stylist',
			__( 'Invoice', 'invoice-stylist' ),
			array( $this, 'render_meta_box' ),
			wc_get_page_screen_id( 'shop-order' ),
			'side',
			'default'
		);
	}

	/**
	 * Renders the meta box.
	 *
	 * @param WP_Post|WC_Order $post_or_order Post (legacy storage) or order (HPOS).
	 */
	public function render_meta_box( $post_or_order ): void {
		$order = $post_or_order instanceof WP_Post ? wc_get_order( $post_or_order->ID ) : $post_or_order;

		if ( ! $order instanceof WC_Order || ! $order->get_id() || 'auto-draft' === $order->get_status() ) {
			echo '<p>' . esc_html__( 'Save the order to create its invoice.', 'invoice-stylist' ) . '</p>';
			return;
		}

		printf(
			'<p><a class="button" href="%1$s" target="_blank" rel="noopener">%2$s</a></p>',
			esc_url( self::url( $order->get_id() ) ),
			esc_html__( 'Open printable invoice', 'invoice-stylist' )
		);
	}

	/**
	 * Outputs the standalone invoice page.
	 */
	public function print_invoice(): void {
		$order_id = isset( $_GET['order_id'] ) ? absint( $_GET['order_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified just below.

		check_admin_referer( self::ACTION . '_' . $order_id );

		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You are not allowed to view this invoice.', 'invoice-stylist' ), '', array( 'response' => 403 ) );
		}

		$order = wc_get_order( $order_id );

		if ( ! $order instanceof WC_Order ) {
			wp_die( esc_html__( 'Order not found.', 'invoice-stylist' ), '', array( 'response' => 404 ) );
		}

		( new Assets() )->register();
		Assets::enqueue();

		nocache_headers();
		?>
		<!DOCTYPE html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="<?php bloginfo( 'charset' ); ?>">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<meta name="robots" content="noindex, nofollow">
			<title>
				<?php
				/* translators: %s: Order number. */
				echo esc_html( sprintf( __( 'Invoice %s', 'invoice-stylist' ), $order->get_order_number() ) );
				?>
			</title>
			<?php wp_print_styles( array( Assets::HANDLE ) ); ?>
		</head>
		<body class="invoice-stylist-standalone">
			<?php Frontend::render( $order ); ?>
			<?php wp_print_scripts( array( Assets::HANDLE ) ); ?>
		</body>
		</html>
		<?php
		exit;
	}
}
