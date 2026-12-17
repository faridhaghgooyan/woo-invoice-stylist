<?php
/**
 * Plugin Name:          Invoice Stylist for WooCommerce
 * Plugin URI:           https://github.com/faridhaghgooyan/woo-invoice-stylist
 * Description:          Turns the WooCommerce order page into a clean, branded invoice that customers and shop managers can print or save as PDF.
 * Version:              2.0.0
 * Requires at least:    6.5
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * Author:               Farid Haghgooyan
 * Author URI:           https://github.com/faridhaghgooyan
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          invoice-stylist
 * WC requires at least: 8.0
 * WC tested up to:      11.3
 *
 * @package InvoiceStylist
 */

defined( 'ABSPATH' ) || exit;

define( 'INVOICE_STYLIST_VERSION', '2.0.0' );
define( 'INVOICE_STYLIST_FILE', __FILE__ );
define( 'INVOICE_STYLIST_DIR', plugin_dir_path( __FILE__ ) );
define( 'INVOICE_STYLIST_URL', plugin_dir_url( __FILE__ ) );

require_once INVOICE_STYLIST_DIR . 'includes/class-autoloader.php';
InvoiceStylist\Autoloader::register();

/*
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS)
 * and the block-based cart and checkout. The plugin only reads orders through
 * the WC_Order API and never touches the checkout.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', INVOICE_STYLIST_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', INVOICE_STYLIST_FILE, true );
		}
	}
);

add_action( 'plugins_loaded', array( InvoiceStylist\Plugin::class, 'instance' ) );
