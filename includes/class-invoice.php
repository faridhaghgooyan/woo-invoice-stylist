<?php
/**
 * Builds the data an invoice template needs from a WooCommerce order.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

use WC_Order;
use WC_Order_Item_Product;

defined( 'ABSPATH' ) || exit;

/**
 * Turns a WC_Order into a plain array for the templates, so templates never
 * call the WooCommerce API themselves. Values ending in `_html` contain
 * markup produced by WooCommerce and must be printed with wp_kses_post();
 * every other value is plain text and must be escaped.
 */
final class Invoice {

	/**
	 * Builds the template data for an order.
	 *
	 * @param WC_Order $order Order to render.
	 * @return array<string, mixed>
	 */
	public static function from_order( WC_Order $order ): array {
		$settings = Settings::all();
		$store    = Settings::store();

		$data = array(
			'order_id'          => $order->get_id(),
			'number'            => (string) $order->get_order_number(),
			'date'              => wc_format_datetime( $order->get_date_created() ),
			'status'            => wc_get_order_status_name( $order->get_status() ),
			'store'             => $store,
			'billing'           => self::billing( $order, (array) $settings['billing_fields'] ),
			'shipping'          => self::shipping( $order, (array) $settings['shipping_fields'] ),
			'items'             => self::items( $order ),
			'totals'            => self::totals( $order ),
			'payment_method'    => $settings['show_payment_method'] ? $order->get_payment_method_title() : '',
			'customer_note'     => $settings['show_customer_note'] ? $order->get_customer_note() : '',
			'show_print_button' => (bool) $settings['show_print_button'],
			'template'          => (string) $settings['template'],
			/* translators: 1: Order number, 2: Store name. */
			'document_title'    => sprintf( __( 'Invoice %1$s - %2$s', 'invoice-stylist' ), $order->get_order_number(), $store['name'] ),
			'labels'            => self::labels(),
		);

		/**
		 * Filters the data passed to the invoice template.
		 *
		 * @param array<string, mixed> $data  Template data.
		 * @param WC_Order             $order The order.
		 */
		return (array) apply_filters( 'invoice_stylist_invoice_data', $data, $order );
	}

	/**
	 * Translatable labels shared by all templates.
	 *
	 * @return array<string, string>
	 */
	private static function labels(): array {
		return array(
			'invoice'        => __( 'Invoice', 'invoice-stylist' ),
			'invoice_number' => __( 'Invoice no.', 'invoice-stylist' ),
			'date'           => __( 'Date', 'invoice-stylist' ),
			'bill_to'        => __( 'Bill to', 'invoice-stylist' ),
			'ship_to'        => __( 'Ship to', 'invoice-stylist' ),
			'item'           => __( 'Item', 'invoice-stylist' ),
			'quantity'       => __( 'Qty', 'invoice-stylist' ),
			'unit_price'     => __( 'Unit price', 'invoice-stylist' ),
			'total'          => __( 'Total', 'invoice-stylist' ),
			'sku'            => __( 'SKU', 'invoice-stylist' ),
			'payment_method' => __( 'Payment method', 'invoice-stylist' ),
			'customer_note'  => __( 'Note', 'invoice-stylist' ),
			'print'          => __( 'Print or save as PDF', 'invoice-stylist' ),
			'phone'          => __( 'Phone', 'invoice-stylist' ),
			'email'          => __( 'Email', 'invoice-stylist' ),
			'website'        => __( 'Website', 'invoice-stylist' ),
		);
	}

	/**
	 * Billing details, limited to the fields enabled in the settings.
	 *
	 * @param WC_Order $order  Order.
	 * @param string[] $fields Enabled fields.
	 * @return array<string, string> Keys: name, company, address_html, email, phone.
	 */
	private static function billing( WC_Order $order, array $fields ): array {
		$details = array(
			'name'         => in_array( 'name', $fields, true ) ? $order->get_formatted_billing_full_name() : '',
			'company'      => in_array( 'company', $fields, true ) ? $order->get_billing_company() : '',
			'address_html' => in_array( 'address', $fields, true ) ? self::address_html( $order, 'billing' ) : '',
			'email'        => in_array( 'email', $fields, true ) ? $order->get_billing_email() : '',
			'phone'        => in_array( 'phone', $fields, true ) ? $order->get_billing_phone() : '',
		);

		return array_filter( array_map( 'trim', $details ) );
	}

	/**
	 * Shipping details, limited to the fields enabled in the settings.
	 *
	 * Empty when the order has no shipping address (virtual products).
	 *
	 * @param WC_Order $order  Order.
	 * @param string[] $fields Enabled fields.
	 * @return array<string, string> Keys: name, company, address_html, phone, method.
	 */
	private static function shipping( WC_Order $order, array $fields ): array {
		if ( ! $order->has_shipping_address() ) {
			return array();
		}

		$details = array(
			'name'         => in_array( 'name', $fields, true ) ? $order->get_formatted_shipping_full_name() : '',
			'company'      => in_array( 'company', $fields, true ) ? $order->get_shipping_company() : '',
			'address_html' => in_array( 'address', $fields, true ) ? self::address_html( $order, 'shipping' ) : '',
			'phone'        => in_array( 'phone', $fields, true ) ? $order->get_shipping_phone() : '',
			'method'       => in_array( 'method', $fields, true ) ? $order->get_shipping_method() : '',
		);

		return array_filter( array_map( 'trim', $details ) );
	}

	/**
	 * Formats an address in the customer's country format, without the name
	 * and company lines, which the templates print separately.
	 *
	 * @param WC_Order $order Order.
	 * @param string   $type  "billing" or "shipping".
	 * @return string Escaped lines joined with <br>.
	 */
	private static function address_html( WC_Order $order, string $type ): string {
		$address = $order->get_address( $type );

		unset( $address['first_name'], $address['last_name'], $address['company'], $address['email'], $address['phone'] );

		$formatted = WC()->countries->get_formatted_address( $address, "\n" );
		$lines     = array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( $formatted ) ) ) );

		return implode( '<br>', array_map( 'esc_html', $lines ) );
	}

	/**
	 * Line items with prices formatted in the order currency.
	 *
	 * @param WC_Order $order Order.
	 * @return array<int, array<string, mixed>>
	 */
	private static function items( WC_Order $order ): array {
		$items       = array();
		$include_tax = 'incl' === get_option( 'woocommerce_tax_display_cart' );
		$currency    = array( 'currency' => $order->get_currency() );

		foreach ( $order->get_items() as $item ) {
			if ( ! $item instanceof WC_Order_Item_Product ) {
				continue;
			}

			$product = $item->get_product();

			$items[] = array(
				'name'            => $item->get_name(),
				'sku'             => $product ? $product->get_sku() : '',
				'meta_html'       => wc_display_item_meta(
					$item,
					array(
						'echo'      => false,
						'before'    => '<ul class="invoice-stylist__item-meta"><li>',
						'separator' => '</li><li>',
						'after'     => '</li></ul>',
					)
				),
				'quantity'        => $item->get_quantity(),
				'unit_price_html' => wc_price( $order->get_item_subtotal( $item, $include_tax, true ), $currency ),
				'total_html'      => $order->get_formatted_line_subtotal( $item ),
			);
		}

		return $items;
	}

	/**
	 * Order totals as WooCommerce calculates them (subtotal, discount,
	 * shipping, fees, taxes, refunds and grand total), without the payment
	 * method row, which templates show separately.
	 *
	 * @param WC_Order $order Order.
	 * @return array<int, array<string, string>> Rows with key, label and value_html.
	 */
	private static function totals( WC_Order $order ): array {
		$rows = array();

		foreach ( $order->get_order_item_totals() as $key => $total ) {
			if ( 'payment_method' === $key ) {
				continue;
			}

			$rows[] = array(
				'key'        => (string) $key,
				'label'      => rtrim( wp_strip_all_tags( $total['label'] ), ': ' ),
				'value_html' => $total['value'],
			);
		}

		return $rows;
	}
}
