/**
 * Invoice Stylist for WooCommerce: settings screen.
 *
 * Color picker and media library image pickers for the logo and signature.
 */
/* global jQuery, wp, invoiceStylistAdmin */
( function ( $ ) {
	'use strict';

	$( function () {
		$( '.invoice-stylist-color' ).wpColorPicker();

		$( '.invoice-stylist-image' ).each( function () {
			var $field = $( this );
			var $id = $field.find( '.invoice-stylist-image__id' );
			var $preview = $field.find( '.invoice-stylist-image__preview' );
			var $remove = $field.find( '.invoice-stylist-image__remove' );
			var frame;

			$field.on( 'click', '.invoice-stylist-image__choose', function ( event ) {
				event.preventDefault();

				if ( ! frame ) {
					frame = wp.media( {
						title: invoiceStylistAdmin.chooseImage,
						button: { text: invoiceStylistAdmin.useImage },
						library: { type: 'image' },
						multiple: false
					} );

					frame.on( 'select', function () {
						var image = frame.state().get( 'selection' ).first().toJSON();
						var size = image.sizes && image.sizes.medium ? image.sizes.medium : image;

						$id.val( image.id );
						$preview.attr( 'src', size.url ).prop( 'hidden', false );
						$remove.prop( 'hidden', false );
					} );
				}

				frame.open();
			} );

			$remove.on( 'click', function ( event ) {
				event.preventDefault();
				$id.val( '0' );
				$preview.attr( 'src', '' ).prop( 'hidden', true );
				$remove.prop( 'hidden', true );
			} );
		} );
	} );
}( jQuery ) );
