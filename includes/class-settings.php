<?php
/**
 * Plugin settings: defaults, reading and sanitizing.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist;

defined( 'ABSPATH' ) || exit;

/**
 * Stores every setting in a single option and resolves the store details
 * shown on the invoice, falling back to the WooCommerce store settings.
 */
final class Settings {

	/**
	 * Option name in wp_options.
	 */
	public const OPTION = 'invoice_stylist_settings';

	/**
	 * Settings group used by the Settings API.
	 */
	public const GROUP = 'invoice_stylist';

	/**
	 * Default accent color (WooCommerce purple).
	 */
	public const DEFAULT_ACCENT = '#7f54b3';

	/**
	 * Available invoice templates, keyed by template file name.
	 *
	 * @return array<string, string>
	 */
	public static function templates(): array {
		$templates = array(
			'classic' => __( 'Classic', 'invoice-stylist' ),
			'modern'  => __( 'Modern', 'invoice-stylist' ),
		);

		/**
		 * Filters the invoice templates offered on the settings page.
		 *
		 * Add a key here and ship a matching `invoice-stylist/{key}.php`
		 * template in your theme to offer a custom design.
		 *
		 * @param array<string, string> $templates Template slug => label.
		 */
		return (array) apply_filters( 'invoice_stylist_templates', $templates );
	}

	/**
	 * Customer billing details that can be shown on the invoice.
	 *
	 * @return array<string, string>
	 */
	public static function billing_field_choices(): array {
		return array(
			'name'    => __( 'Name', 'invoice-stylist' ),
			'company' => __( 'Company', 'invoice-stylist' ),
			'address' => __( 'Address', 'invoice-stylist' ),
			'email'   => __( 'Email', 'invoice-stylist' ),
			'phone'   => __( 'Phone', 'invoice-stylist' ),
		);
	}

	/**
	 * Customer shipping details that can be shown on the invoice.
	 *
	 * @return array<string, string>
	 */
	public static function shipping_field_choices(): array {
		return array(
			'name'    => __( 'Name', 'invoice-stylist' ),
			'company' => __( 'Company', 'invoice-stylist' ),
			'address' => __( 'Address', 'invoice-stylist' ),
			'phone'   => __( 'Phone', 'invoice-stylist' ),
			'method'  => __( 'Shipping method', 'invoice-stylist' ),
		);
	}

	/**
	 * Default values for every setting.
	 *
	 * Store details are empty by default, which means "use the WooCommerce
	 * store settings" when the invoice is rendered.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults(): array {
		return array(
			'template'            => 'classic',
			'accent_color'        => self::DEFAULT_ACCENT,
			'placement'           => 'replace',
			'show_print_button'   => true,
			'show_payment_method' => true,
			'show_customer_note'  => true,
			'store_name'          => '',
			'store_address'       => '',
			'store_phone'         => '',
			'store_email'         => '',
			'store_website'       => '',
			'logo_id'             => 0,
			'signature_id'        => 0,
			'footer_note'         => '',
			'billing_fields'      => array( 'name', 'company', 'address', 'email', 'phone' ),
			'shipping_fields'     => array( 'name', 'company', 'address', 'method' ),
		);
	}

	/**
	 * Returns all settings merged with their defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function all(): array {
		$saved = get_option( self::OPTION, array() );

		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Returns one setting.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function get( string $key ) {
		$settings = self::all();

		return $settings[ $key ] ?? null;
	}

	/**
	 * Sanitizes the settings submitted from the settings page.
	 *
	 * Every key is rebuilt from scratch so unknown keys are dropped.
	 * Unchecked checkboxes are absent from the request and become false.
	 *
	 * @param mixed $input Raw submitted value.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ): array {
		$input    = is_array( $input ) ? wp_unslash( $input ) : array();
		$defaults = self::defaults();

		$template  = isset( $input['template'] ) ? sanitize_key( $input['template'] ) : '';
		$accent    = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : '';
		$placement = isset( $input['placement'] ) ? sanitize_key( $input['placement'] ) : '';

		return array(
			'template'            => array_key_exists( $template, self::templates() ) ? $template : $defaults['template'],
			'accent_color'        => $accent ? $accent : self::DEFAULT_ACCENT,
			'placement'           => in_array( $placement, array( 'replace', 'after', 'off' ), true ) ? $placement : $defaults['placement'],
			'show_print_button'   => ! empty( $input['show_print_button'] ),
			'show_payment_method' => ! empty( $input['show_payment_method'] ),
			'show_customer_note'  => ! empty( $input['show_customer_note'] ),
			'store_name'          => sanitize_text_field( $input['store_name'] ?? '' ),
			'store_address'       => sanitize_textarea_field( $input['store_address'] ?? '' ),
			'store_phone'         => sanitize_text_field( $input['store_phone'] ?? '' ),
			'store_email'         => sanitize_email( $input['store_email'] ?? '' ),
			'store_website'       => esc_url_raw( $input['store_website'] ?? '' ),
			'logo_id'             => self::sanitize_image_id( $input['logo_id'] ?? 0 ),
			'signature_id'        => self::sanitize_image_id( $input['signature_id'] ?? 0 ),
			'footer_note'         => sanitize_textarea_field( $input['footer_note'] ?? '' ),
			'billing_fields'      => self::sanitize_choices( $input['billing_fields'] ?? array(), self::billing_field_choices() ),
			'shipping_fields'     => self::sanitize_choices( $input['shipping_fields'] ?? array(), self::shipping_field_choices() ),
		);
	}

	/**
	 * Resolves the store details printed on the invoice.
	 *
	 * Empty settings fall back to the site name, the WooCommerce store
	 * address, the admin email and the home URL.
	 *
	 * @return array<string, string>
	 */
	public static function store(): array {
		$settings = self::all();

		$logo_id = (int) $settings['logo_id'];
		if ( ! $logo_id ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );
		}

		$website = $settings['store_website'] ? $settings['store_website'] : home_url( '/' );

		$store = array(
			'name'          => $settings['store_name'] ? $settings['store_name'] : get_bloginfo( 'name' ),
			'address'       => $settings['store_address'] ? $settings['store_address'] : self::woocommerce_store_address(),
			'phone'         => $settings['store_phone'],
			'email'         => $settings['store_email'] ? $settings['store_email'] : get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) ),
			'website'       => $website,
			'website_label' => preg_replace( '#^https?://#', '', untrailingslashit( $website ) ),
			'logo_url'      => $logo_id ? (string) wp_get_attachment_image_url( $logo_id, 'medium' ) : '',
			'signature_url' => $settings['signature_id'] ? (string) wp_get_attachment_image_url( (int) $settings['signature_id'], 'medium' ) : '',
			'footer_note'   => $settings['footer_note'],
		);

		/**
		 * Filters the store details printed on the invoice.
		 *
		 * @param array<string, string> $store Store details.
		 */
		return (array) apply_filters( 'invoice_stylist_store_details', $store );
	}

	/**
	 * Builds a plain-text store address from the WooCommerce settings.
	 *
	 * @return string One line per address part.
	 */
	public static function woocommerce_store_address(): string {
		if ( ! function_exists( 'WC' ) ) {
			return '';
		}

		$countries = WC()->countries;
		$formatted = $countries->get_formatted_address(
			array(
				'address_1' => $countries->get_base_address(),
				'address_2' => $countries->get_base_address_2(),
				'city'      => $countries->get_base_city(),
				'state'     => $countries->get_base_state(),
				'postcode'  => $countries->get_base_postcode(),
				'country'   => $countries->get_base_country(),
			),
			"\n"
		);

		return implode( "\n", array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( $formatted ) ) ) ) );
	}

	/**
	 * Keeps only allowed keys from a checkbox group.
	 *
	 * @param mixed                 $value   Submitted key => "1" pairs, or a list of keys.
	 * @param array<string, string> $choices Allowed choices.
	 * @return string[]
	 */
	private static function sanitize_choices( $value, array $choices ): array {
		if ( ! is_array( $value ) ) {
			return array();
		}

		// The form sends key => "1"; an already sanitized value is a list of keys.
		// WordPress can run the sanitize callback twice on the first save.
		$keys = wp_is_numeric_array( $value ) ? $value : array_keys( array_filter( $value ) );
		$keys = array_map( 'sanitize_key', array_map( 'strval', $keys ) );

		return array_values( array_intersect( array_keys( $choices ), $keys ) );
	}

	/**
	 * Accepts an attachment ID only if it points to an image.
	 *
	 * @param mixed $value Submitted attachment ID.
	 */
	private static function sanitize_image_id( $value ): int {
		$id = absint( $value );

		return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
	}
}
