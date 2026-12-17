<?php
/**
 * Main plugin class.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the plugin into WordPress once WooCommerce is available.
 */
final class Plugin {

	/**
	 * Single instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns the single instance, creating it on first call.
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Registers hooks, or an admin notice when WooCommerce is missing.
	 */
	private function __construct() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'missing_woocommerce_notice' ) );
			return;
		}

		( new Assets() )->register_hooks();
		( new Frontend() )->register_hooks();

		if ( is_admin() ) {
			( new Admin\Settings_Page() )->register_hooks();
			( new Admin\Order_Invoice() )->register_hooks();
		}

		add_filter( 'plugin_action_links_' . plugin_basename( INVOICE_STYLIST_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Adds a Settings link on the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public function action_links( array $links ): array {
		$settings = sprintf(
			'<a href="%s">%s</a>',
			esc_url( Admin\Settings_Page::url() ),
			esc_html__( 'Settings', 'invoice-stylist' )
		);

		array_unshift( $links, $settings );

		return $links;
	}

	/**
	 * Tells administrators that WooCommerce is required.
	 */
	public function missing_woocommerce_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'Invoice Stylist for WooCommerce needs WooCommerce to be installed and active.', 'invoice-stylist' )
		);
	}
}
