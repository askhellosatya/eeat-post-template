/**
 * wp-admin scripts: the colour picker on the settings page, and adding and
 * removing FAQ rows in the "E-E-A-T details" box.
 */
/* global jQuery */
jQuery( function ( $ ) {
	if ( $.fn.wpColorPicker ) {
		$( '.eeat-pt-color-field' ).wpColorPicker();
	}

	$( '.eeat-pt-faq-editor' ).each( function () {
		const $editor = $( this );
		const $rows = $editor.find( '.eeat-pt-faq-editor__rows' );
		const template = $editor
			.find( '.eeat-pt-faq-editor__template' )
			.get( 0 );

		$editor.on( 'click', '.eeat-pt-faq-editor__add', function () {
			const row = template.content.cloneNode( true );
			$rows.append( row );
			$rows
				.find( '.eeat-pt-faq-editor__row' )
				.last()
				.find( 'input' )
				.trigger( 'focus' );
		} );

		$editor.on( 'click', '.eeat-pt-faq-editor__remove', function () {
			$( this ).closest( '.eeat-pt-faq-editor__row' ).remove();
		} );
	} );
} );
