/* VISITAZO Core: selector de la Biblioteca de medios para Ajustes › VISITAZO Inicio.
   Usa wp.media, incluido en WordPress. Solo guarda el ID elegido. */
( function ( $ ) {
	'use strict';
	$( '.vz-media' ).each( function () {
		var box = $( this );
		var frame;
		box.on( 'click', '.vz-media__choose', function ( e ) {
			e.preventDefault();
			if ( ! frame ) {
				frame = wp.media( {
					title: window.vzMedia.title,
					button: { text: window.vzMedia.button },
					library: { type: 'image' },
					multiple: false,
				} );
				frame.on( 'select', function () {
					var a = frame.state().get( 'selection' ).first().toJSON();
					var src = a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url;
					box.find( '.vz-media__id' ).val( a.id );
					box.find( '.vz-media__preview' ).empty().append( $( '<img>', { src: src, alt: '', style: 'max-width:240px;height:auto;display:block' } ) );
					box.find( '.vz-media__clear' ).prop( 'hidden', false );
				} );
			}
			frame.open();
		} );
		box.on( 'click', '.vz-media__clear', function ( e ) {
			e.preventDefault();
			box.find( '.vz-media__id' ).val( '' );
			box.find( '.vz-media__preview' ).empty();
			$( this ).prop( 'hidden', true );
		} );
	} );
} )( jQuery );
