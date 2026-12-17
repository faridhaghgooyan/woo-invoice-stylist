<?php
/**
 * Line items table.
 *
 * Override by copying to yourtheme/invoice-stylist/parts/items.php.
 *
 * @package InvoiceStylist
 * @version 2.0.0
 *
 * @var array $invoice Invoice data from InvoiceStylist\Invoice::from_order().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables live in the scope of wc_get_template().

$labels = $invoice['labels'];
?>
<table class="invoice-stylist__items">
	<thead>
		<tr>
			<th scope="col" class="invoice-stylist__col-name"><?php echo esc_html( $labels['item'] ); ?></th>
			<th scope="col" class="invoice-stylist__col-qty"><?php echo esc_html( $labels['quantity'] ); ?></th>
			<th scope="col" class="invoice-stylist__col-price"><?php echo esc_html( $labels['unit_price'] ); ?></th>
			<th scope="col" class="invoice-stylist__col-total"><?php echo esc_html( $labels['total'] ); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( $invoice['items'] as $line ) : ?>
			<tr>
				<td class="invoice-stylist__col-name">
					<span class="invoice-stylist__item-name"><?php echo esc_html( $line['name'] ); ?></span>
					<?php if ( $line['sku'] ) : ?>
						<span class="invoice-stylist__muted"><?php echo esc_html( $labels['sku'] . ': ' . $line['sku'] ); ?></span>
					<?php endif; ?>
					<?php echo wp_kses_post( $line['meta_html'] ); ?>
				</td>
				<td class="invoice-stylist__col-qty"><?php echo esc_html( (string) $line['quantity'] ); ?></td>
				<td class="invoice-stylist__col-price"><?php echo wp_kses_post( $line['unit_price_html'] ); ?></td>
				<td class="invoice-stylist__col-total"><?php echo wp_kses_post( $line['total_html'] ); ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
