<?php
/**
 * WooCommerce > Invoice Stylist settings screen.
 *
 * @package InvoiceStylist
 */

namespace InvoiceStylist\Admin;

use InvoiceStylist\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Settings screen built on the WordPress Settings API, which handles the
 * nonce and capability checks when the form is saved through options.php.
 */
final class Settings_Page {

	/**
	 * Admin page slug.
	 */
	public const SLUG = 'invoice-stylist';

	/**
	 * Capability needed to see and save the settings.
	 */
	public const CAPABILITY = 'manage_woocommerce';

	/**
	 * Hook suffix returned by add_submenu_page().
	 *
	 * @var string
	 */
	private $hook_suffix = '';

	/**
	 * URL of the settings screen.
	 */
	public static function url(): string {
		return admin_url( 'admin.php?page=' . self::SLUG );
	}

	/**
	 * Registers hooks.
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'add_menu' ), 60 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_filter( 'option_page_capability_' . Settings::GROUP, array( $this, 'capability' ) );
	}

	/**
	 * Lets shop managers save the settings, not only administrators.
	 */
	public function capability(): string {
		return self::CAPABILITY;
	}

	/**
	 * Adds the screen under the WooCommerce menu.
	 */
	public function add_menu(): void {
		$this->hook_suffix = (string) add_submenu_page(
			'woocommerce',
			__( 'Invoice Stylist', 'invoice-stylist' ),
			__( 'Invoice Stylist', 'invoice-stylist' ),
			self::CAPABILITY,
			self::SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Loads the media picker, color picker and screen styles.
	 *
	 * @param string $hook_suffix Current admin screen.
	 */
	public function enqueue( $hook_suffix ): void {
		if ( $hook_suffix !== $this->hook_suffix ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style(
			'invoice-stylist-admin',
			INVOICE_STYLIST_URL . 'assets/css/admin.css',
			array(),
			INVOICE_STYLIST_VERSION
		);
		wp_enqueue_script(
			'invoice-stylist-admin',
			INVOICE_STYLIST_URL . 'assets/js/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			INVOICE_STYLIST_VERSION,
			true
		);
		wp_localize_script(
			'invoice-stylist-admin',
			'invoiceStylistAdmin',
			array(
				'chooseImage' => __( 'Choose image', 'invoice-stylist' ),
				'useImage'    => __( 'Use this image', 'invoice-stylist' ),
			)
		);
	}

	/**
	 * Registers the option, sections and fields.
	 */
	public function register_settings(): void {
		register_setting(
			Settings::GROUP,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
				'show_in_rest'      => false,
			)
		);

		$page = self::SLUG;

		add_settings_section( 'invoice_stylist_design', __( 'Design', 'invoice-stylist' ), '__return_false', $page );
		add_settings_section(
			'invoice_stylist_store',
			__( 'Store details', 'invoice-stylist' ),
			array( $this, 'store_section_intro' ),
			$page
		);
		add_settings_section( 'invoice_stylist_customer', __( 'Customer details', 'invoice-stylist' ), '__return_false', $page );

		$this->add_field( 'template', __( 'Template', 'invoice-stylist' ), 'field_template', 'invoice_stylist_design' );
		$this->add_field( 'accent_color', __( 'Accent color', 'invoice-stylist' ), 'field_color', 'invoice_stylist_design' );
		$this->add_field( 'placement', __( 'On the customer order page', 'invoice-stylist' ), 'field_placement', 'invoice_stylist_design' );
		$this->add_field(
			'show_print_button',
			__( 'Options', 'invoice-stylist' ),
			'field_display_options',
			'invoice_stylist_design'
		);

		$this->add_field( 'logo_id', __( 'Logo', 'invoice-stylist' ), 'field_image', 'invoice_stylist_store' );
		$this->add_field( 'store_name', __( 'Store name', 'invoice-stylist' ), 'field_text', 'invoice_stylist_store', array( 'placeholder' => get_bloginfo( 'name' ) ) );
		$this->add_field( 'store_address', __( 'Address', 'invoice-stylist' ), 'field_textarea', 'invoice_stylist_store', array( 'placeholder' => Settings::woocommerce_store_address() ) );
		$this->add_field( 'store_phone', __( 'Phone', 'invoice-stylist' ), 'field_text', 'invoice_stylist_store', array( 'type' => 'tel' ) );
		$this->add_field(
			'store_email',
			__( 'Email', 'invoice-stylist' ),
			'field_text',
			'invoice_stylist_store',
			array(
				'type'        => 'email',
				'placeholder' => get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) ),
			)
		);
		$this->add_field(
			'store_website',
			__( 'Website', 'invoice-stylist' ),
			'field_text',
			'invoice_stylist_store',
			array(
				'type'        => 'url',
				'placeholder' => home_url( '/' ),
			)
		);
		$this->add_field( 'signature_id', __( 'Signature or stamp', 'invoice-stylist' ), 'field_image', 'invoice_stylist_store' );
		$this->add_field(
			'footer_note',
			__( 'Footer note', 'invoice-stylist' ),
			'field_textarea',
			'invoice_stylist_store',
			array( 'description' => __( 'For example your VAT number, bank details or a thank-you message.', 'invoice-stylist' ) )
		);

		$this->add_field( 'billing_fields', __( 'Billing details', 'invoice-stylist' ), 'field_choices', 'invoice_stylist_customer', array( 'choices' => Settings::billing_field_choices() ) );
		$this->add_field( 'shipping_fields', __( 'Shipping details', 'invoice-stylist' ), 'field_choices', 'invoice_stylist_customer', array( 'choices' => Settings::shipping_field_choices() ) );
	}

	/**
	 * Adds one settings field.
	 *
	 * @param string               $key      Setting key.
	 * @param string               $label    Field label.
	 * @param string               $callback Method name that renders the field.
	 * @param string               $section  Section ID.
	 * @param array<string, mixed> $args     Extra arguments for the callback.
	 */
	private function add_field( string $key, string $label, string $callback, string $section, array $args = array() ): void {
		$args['key'] = $key;

		if ( ! in_array( $callback, array( 'field_choices', 'field_template', 'field_display_options', 'field_image' ), true ) ) {
			$args['label_for'] = 'invoice-stylist-' . $key;
		}

		add_settings_field( 'invoice_stylist_' . $key, $label, array( $this, $callback ), self::SLUG, $section, $args );
	}

	/**
	 * Renders the settings screen.
	 */
	public function render(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		$preview_url = Order_Invoice::preview_url();
		?>
		<div class="wrap invoice-stylist-settings">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<p class="invoice-stylist-settings__intro">
				<?php esc_html_e( 'Customers see the invoice on My Account > Orders > View. Shop managers can print it from the order screen.', 'invoice-stylist' ); ?>
				<?php if ( $preview_url ) : ?>
					<a class="button" href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Preview with the latest order', 'invoice-stylist' ); ?>
					</a>
				<?php endif; ?>
			</p>
			<?php settings_errors(); ?>
			<form action="options.php" method="post">
				<?php
				settings_fields( Settings::GROUP );
				do_settings_sections( self::SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Explains the store detail fallbacks.
	 */
	public function store_section_intro(): void {
		echo '<p>' . esc_html__( 'Leave a field empty to use your WooCommerce store settings, shown as the placeholder.', 'invoice-stylist' ) . '</p>';
	}

	/**
	 * Renders the template picker.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_template( array $args ): void {
		$current = Settings::get( $args['key'] );

		echo '<fieldset class="invoice-stylist-templates">';
		printf( '<legend class="screen-reader-text">%s</legend>', esc_html__( 'Template', 'invoice-stylist' ) );

		foreach ( Settings::templates() as $slug => $label ) {
			$thumbnail = INVOICE_STYLIST_DIR . 'assets/images/template-' . $slug . '.png';

			printf(
				'<label class="invoice-stylist-template"><input type="radio" name="%1$s" value="%2$s" %3$s> %4$s <span class="invoice-stylist-template__name">%5$s</span></label>',
				esc_attr( $this->name( $args['key'] ) ),
				esc_attr( $slug ),
				checked( $current, $slug, false ),
				is_readable( $thumbnail )
					? sprintf( '<img src="%s" alt="" width="180" height="240">', esc_url( INVOICE_STYLIST_URL . 'assets/images/template-' . $slug . '.png' ) )
					: '',
				esc_html( $label )
			);
		}

		echo '</fieldset>';
	}

	/**
	 * Renders the accent color picker.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_color( array $args ): void {
		printf(
			'<input type="text" id="invoice-stylist-%1$s" class="invoice-stylist-color" name="%2$s" value="%3$s" data-default-color="%4$s">',
			esc_attr( $args['key'] ),
			esc_attr( $this->name( $args['key'] ) ),
			esc_attr( (string) Settings::get( $args['key'] ) ),
			esc_attr( Settings::DEFAULT_ACCENT )
		);
	}

	/**
	 * Renders the placement select.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_placement( array $args ): void {
		$options = array(
			'replace' => __( 'Replace the order details with the invoice', 'invoice-stylist' ),
			'after'   => __( 'Show the invoice below the order details', 'invoice-stylist' ),
			'off'     => __( 'Do not show the invoice to customers', 'invoice-stylist' ),
		);
		$current = Settings::get( $args['key'] );

		printf( '<select id="invoice-stylist-%1$s" name="%2$s">', esc_attr( $args['key'] ), esc_attr( $this->name( $args['key'] ) ) );

		foreach ( $options as $value => $label ) {
			printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $label ) );
		}

		echo '</select>';
	}

	/**
	 * Renders the display toggles.
	 */
	public function field_display_options(): void {
		$options = array(
			'show_print_button'   => __( 'Show a "Print or save as PDF" button', 'invoice-stylist' ),
			'show_payment_method' => __( 'Show the payment method', 'invoice-stylist' ),
			'show_customer_note'  => __( 'Show the customer\'s order note', 'invoice-stylist' ),
		);

		echo '<fieldset>';
		printf( '<legend class="screen-reader-text">%s</legend>', esc_html__( 'Options', 'invoice-stylist' ) );

		foreach ( $options as $key => $label ) {
			printf(
				'<label><input type="checkbox" name="%1$s" value="1" %2$s> %3$s</label><br>',
				esc_attr( $this->name( $key ) ),
				checked( (bool) Settings::get( $key ), true, false ),
				esc_html( $label )
			);
		}

		echo '</fieldset>';
	}

	/**
	 * Renders a text-like input.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_text( array $args ): void {
		printf(
			'<input type="%1$s" id="invoice-stylist-%2$s" class="regular-text" name="%3$s" value="%4$s" placeholder="%5$s">',
			esc_attr( $args['type'] ?? 'text' ),
			esc_attr( $args['key'] ),
			esc_attr( $this->name( $args['key'] ) ),
			esc_attr( (string) Settings::get( $args['key'] ) ),
			esc_attr( (string) ( $args['placeholder'] ?? '' ) )
		);
	}

	/**
	 * Renders a textarea.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_textarea( array $args ): void {
		printf(
			'<textarea id="invoice-stylist-%1$s" class="large-text" rows="4" name="%2$s" placeholder="%3$s">%4$s</textarea>',
			esc_attr( $args['key'] ),
			esc_attr( $this->name( $args['key'] ) ),
			esc_attr( (string) ( $args['placeholder'] ?? '' ) ),
			esc_textarea( (string) Settings::get( $args['key'] ) )
		);

		if ( ! empty( $args['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * Renders a media library image picker.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_image( array $args ): void {
		$id  = (int) Settings::get( $args['key'] );
		$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
		?>
		<div class="invoice-stylist-image">
			<input type="hidden" class="invoice-stylist-image__id" name="<?php echo esc_attr( $this->name( $args['key'] ) ); ?>" value="<?php echo esc_attr( (string) $id ); ?>">
			<img class="invoice-stylist-image__preview" src="<?php echo esc_url( (string) $url ); ?>" alt="" <?php echo $url ? '' : 'hidden'; ?>>
			<button type="button" class="button invoice-stylist-image__choose"><?php esc_html_e( 'Choose image', 'invoice-stylist' ); ?></button>
			<button type="button" class="button-link invoice-stylist-image__remove" <?php echo $id ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'invoice-stylist' ); ?></button>
			<?php if ( 'logo_id' === $args['key'] ) : ?>
				<p class="description"><?php esc_html_e( 'If empty, your theme\'s site logo is used.', 'invoice-stylist' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Renders a group of checkboxes.
	 *
	 * @param array<string, mixed> $args Field arguments.
	 */
	public function field_choices( array $args ): void {
		$selected = (array) Settings::get( $args['key'] );

		echo '<fieldset>';

		foreach ( $args['choices'] as $value => $label ) {
			printf(
				'<label class="invoice-stylist-choice"><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s> %4$s</label>',
				esc_attr( $this->name( $args['key'] ) ),
				esc_attr( $value ),
				checked( in_array( $value, $selected, true ), true, false ),
				esc_html( $label )
			);
		}

		echo '</fieldset>';
	}

	/**
	 * Builds the form field name for a setting key.
	 *
	 * @param string $key Setting key.
	 */
	private function name( string $key ): string {
		return Settings::OPTION . '[' . $key . ']';
	}
}
