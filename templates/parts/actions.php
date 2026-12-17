<?php
/**
 * Print button shown under the invoice.
 *
 * Override by copying to yourtheme/invoice-stylist/parts/actions.php.
 *
 * @package InvoiceStylist
 * @version 2.0.0
 *
 * @var array $invoice Invoice data from InvoiceStylist\Invoice::from_order().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables live in the scope of wc_get_template().

if ( empty( $invoice['show_print_button'] ) ) {
	return;
}
?>
<p class="invoice-stylist-actions">
	<button type="button" class="button wp-element-button invoice-stylist-actions__print" data-invoice-stylist-print>
		<?php echo esc_html( $invoice['labels']['print'] ); ?>
	</button>
</p>
