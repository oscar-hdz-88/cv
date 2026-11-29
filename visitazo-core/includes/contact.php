<?php
/**
 * WhatsApp, datos de contacto y pequeños shortcodes de presentación.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icono de WhatsApp (SVG en línea, sin dependencias externas).
 *
 * @return string
 */
function vz_whatsapp_icon() {
	return '<svg aria-hidden="true" focusable="false" width="22" height="22" viewBox="0 0 24 24"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2Zm0 18.15h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 1 1 6.99 3.86Zm4.52-6.16c-.25-.12-1.46-.72-1.69-.8-.23-.08-.39-.12-.56.12-.16.25-.64.8-.79.97-.14.16-.29.18-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.16.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.16 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.46-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/></svg>';
}

/**
 * [visitazo_whatsapp texto="..." mensaje="..."] — se oculta si no hay número.
 *
 * @param array $atts Atributos.
 * @return string
 */
function vz_shortcode_whatsapp( $atts ) {
	$atts = shortcode_atts(
		array(
			'texto'   => __( 'Escríbenos por WhatsApp', 'visitazo-core' ),
			'mensaje' => '',
		),
		$atts,
		'visitazo_whatsapp'
	);
	$url = vz_whatsapp_url( $atts['mensaje'] ? vz_t( $atts['mensaje'] ) : '' );
	if ( ! $url ) {
		return '';
	}
	return '<p class="vz-wa-inline"><a class="vz-wa-btn" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" data-vz-event="click_whatsapp">' . vz_whatsapp_icon() . '<span>' . esc_html( vz_t( $atts['texto'] ) ) . '</span><span class="screen-reader-text"> ' . esc_html__( '(se abre en una pestaña nueva)', 'visitazo-core' ) . '</span></a></p>';
}
add_shortcode( 'visitazo_whatsapp', 'vz_shortcode_whatsapp' );

/**
 * Botón flotante de WhatsApp.
 */
function vz_whatsapp_float() {
	if ( ! vz_opt( 'whatsapp_float' ) ) {
		return;
	}
	$url = vz_whatsapp_url();
	if ( ! $url ) {
		return;
	}
	echo '<a class="vz-wa-float" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" data-vz-event="click_whatsapp" aria-label="' . esc_attr__( 'Escríbenos por WhatsApp (se abre en una pestaña nueva)', 'visitazo-core' ) . '">' . vz_whatsapp_icon() . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_footer', 'vz_whatsapp_float', 5 );

/**
 * [visitazo_contacto mostrar_whatsapp="si"] — solo muestra datos configurados.
 *
 * @param array $atts Atributos.
 * @return string
 */
function vz_shortcode_contact( $atts ) {
	$atts  = shortcode_atts( array( 'mostrar_whatsapp' => 'si' ), $atts, 'visitazo_contacto' );
	$s     = vz_settings();
	$items = array();

	if ( is_email( $s['public_email'] ) ) {
		$items[] = '<li><span class="vz-contact__label">' . esc_html__( 'Correo', 'visitazo-core' ) . '</span> <a href="mailto:' . esc_attr( antispambot( $s['public_email'] ) ) . '">' . esc_html( antispambot( $s['public_email'] ) ) . '</a></li>';
	}
	$phone = vz_normalize_phone( $s['public_phone'] );
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) >= 10 ) {
		$items[] = '<li><span class="vz-contact__label">' . esc_html__( 'Teléfono', 'visitazo-core' ) . '</span> <a href="tel:' . esc_attr( $phone ) . '">' . esc_html( $s['public_phone'] ) . '</a></li>';
	}
	if ( 'si' === $atts['mostrar_whatsapp'] && vz_whatsapp_url() ) {
		$items[] = '<li><span class="vz-contact__label">WhatsApp</span> <a href="' . esc_url( vz_whatsapp_url() ) . '" target="_blank" rel="noopener" data-vz-event="click_whatsapp">' . esc_html__( 'Enviar mensaje', 'visitazo-core' ) . '<span class="screen-reader-text"> ' . esc_html__( '(se abre en una pestaña nueva)', 'visitazo-core' ) . '</span></a></li>';
	}

	$social = array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'tiktok'    => 'TikTok',
		'youtube'   => 'YouTube',
	);
	$links  = array();
	foreach ( $social as $key => $label ) {
		if ( ! empty( $s[ $key ] ) ) {
			$links[] = '<a href="' . esc_url( $s[ $key ] ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
		}
	}
	if ( $links ) {
		$items[] = '<li><span class="vz-contact__label">' . esc_html__( 'Redes', 'visitazo-core' ) . '</span> ' . implode( ' · ', $links ) . '</li>';
	}

	$areas = vz_areas();
	if ( $areas ) {
		$items[] = '<li><span class="vz-contact__label">' . esc_html__( 'Zona', 'visitazo-core' ) . '</span> ' . esc_html__( 'Puerto Vallarta y Bahía de Banderas', 'visitazo-core' ) . '</li>';
	}

	if ( ! $items ) {
		return '';
	}
	$html = '<ul class="vz-contact">' . implode( '', $items ) . '</ul>';
	if ( current_user_can( 'manage_options' ) && ! is_email( $s['public_email'] ) && ! vz_whatsapp_url() ) {
		$html .= '<p class="vz-admin-note">' . esc_html__( 'Aviso para administradores: configura correo, teléfono o WhatsApp en Ajustes › VISITAZO.', 'visitazo-core' ) . '</p>';
	}
	return $html;
}
add_shortcode( 'visitazo_contacto', 'vz_shortcode_contact' );

/**
 * [visitazo_anio] — año actual para el pie.
 *
 * @return string
 */
add_shortcode(
	'visitazo_anio',
	static function () {
		return esc_html( wp_date( 'Y' ) );
	}
);

/**
 * [visitazo_cookies] — enlace para reabrir preferencias (solo si hay analítica).
 *
 * @return string
 */
add_shortcode(
	'visitazo_cookies',
	static function () {
		if ( ! vz_has_tracking() ) {
			return '';
		}
		return '· <button type="button" class="vz-linkbtn" data-vz-consent-open>' . esc_html__( 'Preferencias de cookies', 'visitazo-core' ) . '</button>';
	}
);
