<?php
/**
 * Customer details block (bill to / ship to).
 *
 * Override by copying to yourtheme/invoice-stylist/parts/party.php.
 *
 * @package InvoiceStylist
 * @version 2.0.0
 *
 * @var string               $heading Block heading.
 * @var array<string,string> $details Details from InvoiceStylist\Invoice.
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables live in the scope of wc_get_template().

if ( empty( $details ) ) {
	return;
}
?>
<div class="invoice-stylist__party">
	<h3 class="invoice-stylist__label"><?php echo esc_html( $heading ); ?></h3>
	<address>
		<?php if ( ! empty( $details['name'] ) ) : ?>
			<strong class="invoice-stylist__party-name"><?php echo esc_html( $details['name'] ); ?></strong><br>
		<?php endif; ?>
		<?php if ( ! empty( $details['company'] ) ) : ?>
			<?php echo esc_html( $details['company'] ); ?><br>
		<?php endif; ?>
		<?php if ( ! empty( $details['address_html'] ) ) : ?>
			<?php echo wp_kses( $details['address_html'], array( 'br' => array() ) ); ?><br>
		<?php endif; ?>
		<?php if ( ! empty( $details['email'] ) ) : ?>
			<?php echo esc_html( $details['email'] ); ?><br>
		<?php endif; ?>
		<?php if ( ! empty( $details['phone'] ) ) : ?>
			<?php echo esc_html( $details['phone'] ); ?><br>
		<?php endif; ?>
		<?php if ( ! empty( $details['method'] ) ) : ?>
			<span class="invoice-stylist__muted"><?php echo esc_html( $details['method'] ); ?></span>
		<?php endif; ?>
	</address>
</div>
