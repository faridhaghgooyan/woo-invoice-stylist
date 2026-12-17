/**
 * Invoice Stylist for WooCommerce: print button.
 *
 * Prints only the invoice: it is copied, with its stylesheet, into a hidden
 * frame and the browser's print dialog opens for that frame. Customers can
 * print it or choose "Save as PDF". The frame's title becomes the suggested
 * PDF file name.
 */
( function () {
	'use strict';

	function escapeHtml( text ) {
		var node = document.createElement( 'div' );
		node.textContent = text;
		return node.innerHTML;
	}

	function printInvoice( invoice ) {
		var title = invoice.getAttribute( 'data-invoice-stylist-title' ) || document.title;
		var styles = '';
		var frame = document.createElement( 'iframe' );

		document.querySelectorAll( '#invoice-stylist-css, #invoice-stylist-inline-css' ).forEach( function ( node ) {
			styles += node.outerHTML;
		} );

		frame.setAttribute( 'aria-hidden', 'true' );
		frame.setAttribute( 'tabindex', '-1' );
		frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';

		frame.addEventListener( 'load', function () {
			var win = frame.contentWindow;
			var originalTitle = document.title;

			document.title = title;
			win.addEventListener( 'afterprint', function () {
				document.title = originalTitle;
				window.setTimeout( function () {
					frame.remove();
				}, 100 );
			} );
			win.focus();
			win.print();
		} );

		frame.srcdoc = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + escapeHtml( title ) + '</title>' +
			styles + '</head><body class="invoice-stylist-print-frame">' + invoice.outerHTML + '</body></html>';

		document.body.appendChild( frame );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-invoice-stylist-print]' );
		var invoice = document.querySelector( '.invoice-stylist' );

		if ( ! button || ! invoice ) {
			return;
		}

		event.preventDefault();
		printInvoice( invoice );
	} );
}() );
