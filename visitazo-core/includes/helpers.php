<?php
/**
 * Ajustes y utilidades compartidas.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valores por defecto. Ningún dato de contacto real se inventa: los campos
 * de contacto empiezan vacíos y la interfaz los oculta mientras lo estén.
 *
 * @return array
 */
function vz_default_settings() {
	return array(
		'business_name'    => 'VISITAZO',
		'business_desc'    => 'Fotografía, video y marketing inmobiliario en Puerto Vallarta y Riviera Nayarit.',
		'public_email'     => '',
		'public_phone'     => '',
		'whatsapp'         => '',
		'whatsapp_message' => 'Hola, me interesa cotizar un servicio de VISITAZO.',
		'whatsapp_float'   => 1,
		'instagram'        => '',
		'facebook'         => '',
		'tiktok'           => '',
		'youtube'          => '',
		'area_served'      => "Puerto Vallarta\nMarina Vallarta\nNuevo Nayarit\nBucerías\nLa Cruz de Huanacaxtle\nPunta de Mita",
		'form_recipient'   => '',
		'form_subject'     => 'Nueva solicitud de cotización — VISITAZO',
		'form_services'    => "fotografia|Fotografía inmobiliaria\nvideo|Video cinematográfico inmobiliario\ndron|Fotografía y video con dron\nrecorridos|Recorridos audiovisuales\nredes|Reels y contenido para redes\nfichas|Fichas y materiales digitales\nvarios|Varios servicios / no estoy seguro",
		'form_store'       => 1,
		'form_retention'   => 180,
		'form_rate_limit'  => 5,
		'privacy_page_id'  => 0,
		'seo_enable'       => 1,
		'schema_enable'    => 1,
		'og_image_id'      => 0,
		'ga4_id'           => '',
		'gtm_id'           => '',
		'pixel_id'         => '',
		'portfolio_mode'   => 'auto',
		'phase3_enable'    => 0,
	);
}

/**
 * Ajustes actuales combinados con los valores por defecto.
 *
 * @return array
 */
function vz_settings() {
	$saved = get_option( 'visitazo_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), vz_default_settings() );
}

/**
 * Un ajuste concreto.
 *
 * @param string $key Clave.
 * @return mixed
 */
function vz_opt( $key ) {
	$s = vz_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

/**
 * Convierte un texto multilínea en lista limpia.
 *
 * @param string $text Texto.
 * @return string[]
 */
function vz_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Servicios del formulario como [slug => etiqueta].
 *
 * @param bool $translate Traducir las etiquetas al idioma actual.
 * @return array
 */
function vz_services( $translate = true ) {
	$out = array();
	foreach ( vz_lines( vz_opt( 'form_services' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$label = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : $parts[0];
		$slug  = sanitize_key( remove_accents( $parts[0] ) );
		// Fase 3 del Brand Book (campañas, prospectos): no se ofrece mientras
		// no se active en Ajustes › VISITAZO. El texto guardado no se borra.
		if ( $slug && in_array( $slug, vz_phase3_keys(), true ) && ! vz_opt( 'phase3_enable' ) ) {
			continue;
		}
		if ( $slug ) {
			$out[ $slug ] = ( $translate && function_exists( 'vz_t' ) ) ? vz_t( $label ) : $label;
		}
	}
	return $out;
}

/**
 * Claves de servicio que pertenecen a la Fase 3 (expansión futura).
 *
 * @return string[]
 */
function vz_phase3_keys() {
	return (array) apply_filters( 'visitazo_phase3_keys', array( 'marketing', 'campanas', 'ads', 'prospectos', 'leads' ) );
}

/**
 * Localidades atendidas.
 *
 * @return string[]
 */
function vz_areas() {
	return vz_lines( vz_opt( 'area_served' ) );
}

/**
 * Número de WhatsApp normalizado (solo dígitos, formato internacional) o ''.
 *
 * @return string
 */
function vz_whatsapp_number() {
	$digits = preg_replace( '/\D+/', '', (string) vz_opt( 'whatsapp' ) );
	return ( strlen( $digits ) >= 10 && strlen( $digits ) <= 15 ) ? $digits : '';
}

/**
 * Enlace wa.me con mensaje prellenado, o '' si no hay número.
 *
 * @param string $message Mensaje opcional.
 * @return string
 */
function vz_whatsapp_url( $message = '' ) {
	$number = vz_whatsapp_number();
	if ( ! $number ) {
		return '';
	}
	$message = '' !== $message ? $message : vz_t( (string) vz_opt( 'whatsapp_message' ) );
	$url     = 'https://wa.me/' . $number;
	if ( '' !== trim( $message ) ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * URL del aviso de privacidad.
 *
 * @return string
 */
function vz_privacy_url() {
	$id = (int) vz_opt( 'privacy_page_id' );
	if ( ! $id ) {
		$id = (int) get_option( 'wp_page_for_privacy_policy' );
	}
	if ( ! $id ) {
		$page = get_page_by_path( 'aviso-de-privacidad' );
		$id   = $page ? $page->ID : 0;
	}
	if ( $id && function_exists( 'vz_translated_id' ) ) {
		$id = vz_translated_id( $id );
	}
	return ( $id && 'publish' === get_post_status( $id ) ) ? get_permalink( $id ) : '';
}

/**
 * Configuración de rastreo para el frontend (sin datos personales).
 *
 * @return array
 */
function vz_tracking_config() {
	$s = vz_settings();
	return array(
		'ga4'   => (string) $s['ga4_id'],
		'gtm'   => (string) $s['gtm_id'],
		'pixel' => (string) $s['pixel_id'],
	);
}

/**
 * ¿Hay alguna herramienta de analítica configurada?
 *
 * @return bool
 */
function vz_has_tracking() {
	return (bool) array_filter( vz_tracking_config() );
}
