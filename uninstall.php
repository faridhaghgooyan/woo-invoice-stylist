<?php
/**
 * Removes the plugin's data when it is deleted from the Plugins screen.
 *
 * Images chosen as logo or signature stay in the media library.
 *
 * @package InvoiceStylist
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'invoice_stylist_settings' );
