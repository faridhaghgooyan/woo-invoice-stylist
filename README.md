# Invoice Stylist for WooCommerce

[![CI](https://github.com/faridhaghgooyan/woo-invoice-stylist/actions/workflows/ci.yml/badge.svg)](https://github.com/faridhaghgooyan/woo-invoice-stylist/actions/workflows/ci.yml)
![WordPress 6.5+](https://img.shields.io/badge/WordPress-6.5%2B-21759b)
![WooCommerce 8.0+](https://img.shields.io/badge/WooCommerce-8.0%2B-7f54b3)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
![License GPL-2.0-or-later](https://img.shields.io/badge/license-GPL--2.0--or--later-green)

Turns the WooCommerce order page into a clean, branded invoice that customers and shop managers can print or save as PDF.

| Classic | Modern |
| --- | --- |
| ![Classic template](.wordpress-org/screenshot-1.png) | ![Modern template](.wordpress-org/screenshot-2.png) |

## What it does

WooCommerce shows customers a plain table of order details. This plugin replaces it, on **My Account > Orders > View**, with a proper invoice:

- your logo, store name, address, phone, email and website;
- the customer's billing and shipping details, in their country's address format;
- line items, discounts, shipping, fees, every tax rate, refunds and the total, exactly as WooCommerce calculated them;
- an optional payment method, customer note, signature or stamp, and footer note (VAT number, bank details);
- a **Print or save as PDF** button that prints only the invoice, never your theme's header or sidebar.

Shop managers get the same invoice from an **Invoice** box on the order edit screen.

## Features

- Two templates, **Classic** and **Modern**, with your own accent color.
- Store details fall back to your WooCommerce settings, so the invoice works right after activation.
- Choose which billing and shipping fields appear.
- Replace the default order details, show the invoice below them, or keep it for shop managers only.
- Compatible with High-Performance Order Storage (HPOS) and the block-based cart and checkout.
- Theme-overridable templates and filters for developers.
- Translation ready. No external requests, no tracking, no custom tables.

## Requirements

| | Minimum | Tested up to |
| --- | --- | --- |
| WordPress | 6.5 | 7.2 |
| WooCommerce | 8.0 | 11.3 |
| PHP | 7.4 | 8.4 |

## Installation

1. Build a zip of the plugin from this repository:

   ```bash
   git archive --format=zip --prefix=invoice-stylist/ -o invoice-stylist.zip HEAD
   ```

   Development files are excluded through `.gitattributes`.
2. In WordPress, go to **Plugins > Add New > Upload Plugin**, upload `invoice-stylist.zip` and activate it.
3. Open **WooCommerce > Invoice Stylist**, pick a template, add your logo and click **Preview with the latest order**.

## Customizing

### Override a template from your theme

Copy any file from [`templates/`](templates) to `yourtheme/invoice-stylist/` and edit it there:

```text
yourtheme/
└── invoice-stylist/
    ├── classic.php
    └── parts/
        └── totals.php
```

Templates receive one variable, `$invoice`. Values whose key ends in `_html` are markup produced by WooCommerce (prices, item meta) and should be printed with `wp_kses_post()`. Escape everything else.

### Filters

```php
// Add a line to every invoice.
add_filter( 'invoice_stylist_invoice_data', function ( array $invoice, WC_Order $order ) {
	$invoice['store']['footer_note'] .= "\nPayment due within 14 days.";
	return $invoice;
}, 10, 2 );

// Override the store details printed on the invoice.
add_filter( 'invoice_stylist_store_details', function ( array $store ) {
	$store['phone'] = '+49 911 000000';
	return $store;
} );

// Offer your own template; ship it as yourtheme/invoice-stylist/minimal.php.
add_filter( 'invoice_stylist_templates', function ( array $templates ) {
	$templates['minimal'] = __( 'Minimal', 'your-theme' );
	return $templates;
} );
```

## Security

- Settings are saved through the WordPress Settings API, which checks a nonce and the `manage_woocommerce` capability.
- Every setting is sanitized on save, and every value is escaped in the templates.
- Customers only ever see their own orders: the invoice is rendered inside WooCommerce's view-order endpoint, after WooCommerce's own permission check.
- The admin print view checks a per-order nonce and the `edit_shop_orders` capability.
- Logo and signature are attachment IDs from the media library, not uploads handled by the plugin.

## Development

```bash
composer install     # WordPress Coding Standards and PHPCompatibility
composer lint        # run PHP_CodeSniffer
composer lint:fix    # fix what can be fixed automatically
```

Every push runs [CI](.github/workflows/ci.yml): a PHP 7.4–8.4 syntax check, WordPress Coding Standards, and the official WordPress.org [Plugin Check](https://wordpress.org/plugins/plugin-check/).

```text
invoice-stylist.php        Plugin header, constants, HPOS declaration, bootstrap
uninstall.php              Removes the settings when the plugin is deleted
includes/
├── class-plugin.php       Wires everything up once WooCommerce is loaded
├── class-settings.php     Defaults, sanitizing, store-detail fallbacks
├── class-invoice.php      Turns a WC_Order into plain template data
├── class-frontend.php     My Account > View order integration, template loading
├── class-assets.php       Stylesheet, accent color and print script
└── Admin/
    ├── class-settings-page.php   WooCommerce > Invoice Stylist screen
    └── class-order-invoice.php   Invoice box and printable view in the admin
templates/                 Overridable invoice templates
assets/                    CSS, JS and template thumbnails
languages/                 Translation template (.pot)
.wordpress-org/            Plugin directory banner, icon and screenshots
```

## Changelog

See [`readme.txt`](readme.txt#L87).

## License

[GPL-2.0-or-later](LICENSE.txt). Contributions are welcome: please open an issue or a pull request.
