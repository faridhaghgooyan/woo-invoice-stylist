<?php
/**
 * Modern invoice template.
 *
 * Override by copying to yourtheme/invoice-stylist/modern.php.
 * Values ending in `_html` are markup from WooCommerce: print them with
 * wp_kses_post(). Escape everything else.
 *
 * @package InvoiceStylist
 * @version 2.0.0
 *
 * @var array $invoice Invoice data from InvoiceStylist\Invoice::from_order().
 */

use InvoiceStylist\Frontend;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables live in the scope of wc_get_template().

$store  = $invoice['store'];
$labels = $invoice['labels'];
?>
<article class="invoice-stylist invoice-stylist--modern" data-invoice-stylist-title="<?php echo esc_attr( $invoice['document_title'] ); ?>">
	<header class="invoice-stylist__header">
		<div class="invoice-stylist__brand">
			<?php if ( $store['logo_url'] ) : ?>
				<img class="invoice-stylist__logo" src="<?php echo esc_url( $store['logo_url'] ); ?>" alt="<?php echo esc_attr( $store['name'] ); ?>">
			<?php else : ?>
				<p class="invoice-stylist__store-name"><?php echo esc_html( $store['name'] ); ?></p>
			<?php endif; ?>
		</div>
		<h2 class="invoice-stylist__title"><?php echo esc_html( $labels['invoice'] ); ?></h2>
	</header>

	<section class="invoice-stylist__intro">
		<div class="invoice-stylist__parties">
			<?php
			Frontend::part(
				'party',
				array(
					'heading' => $labels['bill_to'],
					'details' => $invoice['billing'],
				)
			);
			Frontend::part(
				'party',
				array(
					'heading' => $labels['ship_to'],
					'details' => $invoice['shipping'],
				)
			);
			?>
		</div>
		<dl class="invoice-stylist__meta">
			<dt><?php echo esc_html( $labels['invoice_number'] ); ?></dt>
			<dd>#<?php echo esc_html( $invoice['number'] ); ?></dd>
			<dt><?php echo esc_html( $labels['date'] ); ?></dt>
			<dd><?php echo esc_html( $invoice['date'] ); ?></dd>
		</dl>
	</section>

	<?php Frontend::part( 'items', array( 'invoice' => $invoice ) ); ?>

	<section class="invoice-stylist__summary">
		<div class="invoice-stylist__notes">
			<?php if ( $invoice['payment_method'] ) : ?>
				<h3 class="invoice-stylist__label"><?php echo esc_html( $labels['payment_method'] ); ?></h3>
				<p><?php echo esc_html( $invoice['payment_method'] ); ?></p>
			<?php endif; ?>
			<?php if ( $invoice['customer_note'] ) : ?>
				<h3 class="invoice-stylist__label"><?php echo esc_html( $labels['customer_note'] ); ?></h3>
				<p><?php echo nl2br( esc_html( $invoice['customer_note'] ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="invoice-stylist__summary-side">
			<?php Frontend::part( 'totals', array( 'invoice' => $invoice ) ); ?>
			<?php if ( $store['signature_url'] ) : ?>
				<div class="invoice-stylist__signature">
					<img src="<?php echo esc_url( $store['signature_url'] ); ?>" alt="">
					<p><?php echo esc_html( $store['name'] ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<footer class="invoice-stylist__footer">
		<?php if ( $store['footer_note'] ) : ?>
			<p class="invoice-stylist__footer-note"><?php echo nl2br( esc_html( $store['footer_note'] ) ); ?></p>
		<?php endif; ?>
		<p class="invoice-stylist__contact">
			<?php if ( $store['address'] ) : ?>
				<span><?php echo esc_html( str_replace( "\n", ', ', $store['address'] ) ); ?></span>
			<?php endif; ?>
			<?php if ( $store['phone'] ) : ?>
				<span><strong><?php echo esc_html( $labels['phone'] ); ?>:</strong> <?php echo esc_html( $store['phone'] ); ?></span>
			<?php endif; ?>
			<?php if ( $store['email'] ) : ?>
				<span><strong><?php echo esc_html( $labels['email'] ); ?>:</strong> <?php echo esc_html( $store['email'] ); ?></span>
			<?php endif; ?>
			<span><strong><?php echo esc_html( $labels['website'] ); ?>:</strong> <?php echo esc_html( $store['website_label'] ); ?></span>
		</p>
	</footer>
</article>
<?php
Frontend::part( 'actions', array( 'invoice' => $invoice ) );
