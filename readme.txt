=== Invoice Stylist for WooCommerce ===
Contributors: faridhaghgooyan
Donate link: https://www.buymeacoffee.com/mrhaghgooyan
Tags: woocommerce, invoice, print invoice, pdf invoice, order details
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Turn the WooCommerce order page into a clean, branded invoice that customers and shop managers can print or save as PDF.

== Description ==

Invoice Stylist for WooCommerce replaces the plain order details on **My Account > Orders > View** with a proper invoice: your logo, your store details, the customer's billing and shipping details, the line items and the totals exactly as WooCommerce calculated them.

Customers get a **Print or save as PDF** button that opens the browser's print dialog, so they can print the invoice or keep a PDF copy. Shop managers can open the same invoice from the order screen in the admin.

= Features =

* Two invoice templates, **Classic** and **Modern**, with your own accent color.
* Your logo, store name, address, phone, email, website, signature or stamp, and a footer note for details such as your VAT number or bank account.
* Store details fall back to your WooCommerce settings, so the invoice works the moment you activate the plugin.
* Choose which billing and shipping details appear on the invoice.
* Totals come straight from WooCommerce: discounts, shipping, fees, every tax rate and refunds, in the order's currency.
* Replace the default order details, show the invoice below them, or keep it for shop managers only.
* A printable invoice for every order from the order edit screen in the admin.
* Print styles that hide your theme's header, footer and sidebar.
* Compatible with High-Performance Order Storage (HPOS) and the block-based cart and checkout.
* Translation ready.
* No external requests, no tracking, no extra database tables.

= For developers =

* Copy any file from the plugin's `templates` folder to `yourtheme/invoice-stylist/` to override it.
* `invoice_stylist_invoice_data` filters everything passed to the templates.
* `invoice_stylist_store_details` filters the store details.
* `invoice_stylist_templates` adds your own templates to the settings screen.

Development happens on [GitHub](https://github.com/faridhaghgooyan/woo-invoice-stylist). Bug reports and pull requests are welcome.

== Installation ==

1. Install and activate WooCommerce.
2. In your WordPress admin, go to **Plugins > Add New**, search for "Invoice Stylist for WooCommerce", then install and activate it. Or upload the plugin folder to `/wp-content/plugins/` and activate it on the **Plugins** screen.
3. Go to **WooCommerce > Invoice Stylist** to pick a template, upload your logo and review your store details.
4. Click **Preview with the latest order** to see the result.

== Frequently Asked Questions ==

= Where do customers see the invoice? =

On **My Account > Orders**, when they click **View** on an order. You can also show it below the default order details, or hide it from customers.

= How do customers get a PDF? =

The **Print or save as PDF** button opens the browser's print dialog. Every modern browser offers **Save as PDF** as a destination there. The plugin suggests a file name such as "Invoice 1234 - Your Store".

= Does it email invoices or attach PDFs to order emails? =

No. The plugin focuses on the invoice page and keeps your store free of PDF libraries and background jobs.

= Can I print an invoice from the admin? =

Yes. Open an order in **WooCommerce > Orders** and click **Open printable invoice** in the Invoice box.

= Does it support HPOS? =

Yes. The plugin reads orders only through the WooCommerce order API and declares compatibility with High-Performance Order Storage.

= Can I change the template's HTML? =

Yes. Copy `templates/classic.php`, `templates/modern.php` or a file from `templates/parts/` into `yourtheme/invoice-stylist/` and edit it there. Your changes survive plugin updates.

= What happens to my settings when I delete the plugin? =

They are removed. Images you chose as logo or signature stay in your media library.

== Screenshots ==

1. The Classic template on the customer's order page.
2. The Modern template with a custom accent color and footer note.
3. The settings screen under WooCommerce > Invoice Stylist.
4. The printable invoice opened from the order screen.

== Changelog ==

= 2.0.0 =
* Rewritten from the ground up.
* Security: settings are saved through the WordPress Settings API with nonce and capability checks, every value is sanitized on save and escaped on output.
* Settings are stored in the database instead of a file inside the plugin folder, so updates no longer reset them.
* New: printable invoice from the admin order screen.
* New: footer note, email and signature fields, and fallbacks to the WooCommerce store settings.
* New: choose whether the invoice replaces or follows the order details.
* New: templates can be overridden from the theme.
* Fixed: the settings page no longer crashes.
* Fixed: shipping costs, taxes, fees and refunds are shown correctly.
* Fixed: guest orders and orders without shipping.
* The print button now uses the browser's print dialog; the bundled PDF library was removed.
* Declared compatibility with HPOS and the block-based checkout.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 2.0.0 =
Major security and reliability update. Settings moved to the database: review them under WooCommerce > Invoice Stylist after updating.
