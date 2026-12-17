<?php
/**
 * Order totals table.
 *
 * Override by copying to yourtheme/invoice-stylist/parts/totals.php.
 *
 * @package InvoiceStylist
 * @version 2.0.0
 *
 * @var array $invoice Invoice data from InvoiceStylist\Invoice::from_order().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables live in the scope of wc_get_template().
?>
<table class="invoice-stylist__totals">
	<tbody>
		<?php foreach ( $invoice['totals'] as $row ) : ?>
			<tr class="invoice-stylist__total invoice-stylist__total--<?php echo esc_attr( $row['key'] ); ?>">
				<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
				<td><?php echo wp_kses_post( $row['value_html'] ); ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
