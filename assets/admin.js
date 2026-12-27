/* global wp */
jQuery( document ).ready( function ( $ ) {

	$( '.mmisdl-color-field' ).wpColorPicker();

	var frame;

	$( '#mmisdl-upload-image' ).on( 'click', function ( e ) {
		e.preventDefault();

		if ( frame ) {
			frame.open();
			return;
		}

		frame = wp.media( {
			title: 'Select a background image',
			button: { text: 'Use this image' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();

			$( '#mmisdl-bg-image' ).val( attachment.url );
			$( '#mmisdl-image-preview' ).attr( 'src', attachment.url ).show();
			$( '#mmisdl-remove-image' ).show();
		} );

		frame.open();
	} );

	$( '#mmisdl-remove-image' ).on( 'click', function ( e ) {
		e.preventDefault();

		$( '#mmisdl-bg-image' ).val( '' );
		$( '#mmisdl-image-preview' ).hide().attr( 'src', '' );
		$( this ).hide();
	} );
} );
