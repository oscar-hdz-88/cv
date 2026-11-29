<?php
/**
 * Idiomas: integración con Polylang (gratuito).
 *
 * - Textos de los ajustes (descripción, mensaje de WhatsApp, servicios)
 *   traducibles en Idiomas › Traducciones de cadenas.
 * - Selector de idioma [visitazo_idiomas] (no se muestra sin Polylang).
 * - Menú de navegación por idioma.
 * - Utilidades para enlazar a la página traducida.
 *
 * Sin Polylang, todo funciona en un solo idioma y nada de esto se muestra.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿Está Polylang activo?
 *
 * @return bool
 */
function vz_is_multilingual() {
	return function_exists( 'pll_current_language' ) && function_exists( 'pll_languages_list' );
}

/**
 * Traduce un texto configurable: primero la traducción de Polylang
 * (editable por el dueño), después la traducción incluida en el plugin.
 *
 * @param string $text Texto original (español).
 * @return string
 */
function vz_t( $text ) {
	$text = (string) $text;
	if ( '' === $text ) {
		return $text;
	}
	if ( function_exists( 'pll__' ) ) {
		$t = pll__( $text );
		if ( $t !== $text ) {
			return $t;
		}
	}
	// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- textos configurables con traducción incluida.
	return translate( $text, 'visitazo-core' );
}

/**
 * Registra los textos de los ajustes en Polylang.
 */
add_action(
	'init',
	static function () {
		if ( ! function_exists( 'pll_register_string' ) ) {
			return;
		}
		$s = vz_settings();
		pll_register_string( 'visitazo_business_desc', $s['business_desc'], 'VISITAZO', true );
		pll_register_string( 'visitazo_whatsapp_message', $s['whatsapp_message'], 'VISITAZO', true );
		foreach ( vz_services( false ) as $slug => $label ) {
			pll_register_string( 'visitazo_service_' . $slug, $label, 'VISITAZO' );
		}
	},
	20
);

/**
 * Página equivalente en el idioma actual.
 *
 * @param int $post_id ID en cualquier idioma.
 * @return int
 */
function vz_translated_id( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $post_id );
		if ( $tr ) {
			return (int) $tr;
		}
	}
	return $post_id;
}

/**
 * URL de una página del sitio por su slug en español, en el idioma actual.
 *
 * @param string $slug Slug en español (p. ej. 'contacto').
 * @return string
 */
function vz_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		return home_url( '/' );
	}
	return get_permalink( vz_translated_id( $page->ID ) );
}

/**
 * [visitazo_idiomas] — enlace al otro idioma (compacto, apto para móvil).
 *
 * @return string
 */
function vz_shortcode_languages() {
	if ( ! vz_is_multilingual() || ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$langs = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_empty'          => 0,
			'hide_if_no_translation' => 0,
		)
	);
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return '';
	}
	$items = array();
	foreach ( $langs as $l ) {
		$code = strtoupper( $l['slug'] );
		if ( ! empty( $l['current_lang'] ) ) {
			$items[] = '<span class="vz-lang__item is-current" aria-current="true" lang="' . esc_attr( $l['locale'] ) . '">' . esc_html( $code ) . '</span>';
		} else {
			$items[] = '<a class="vz-lang__item" href="' . esc_url( $l['url'] ) . '" hreflang="' . esc_attr( str_replace( '_', '-', $l['locale'] ) ) . '" lang="' . esc_attr( str_replace( '_', '-', $l['locale'] ) ) . '"><span class="screen-reader-text">' . esc_html( $l['name'] ) . ' — </span>' . esc_html( $code ) . '</a>';
		}
	}
	return '<nav class="vz-lang" aria-label="' . esc_attr__( 'Idioma', 'visitazo-core' ) . '">' . implode( '<span class="vz-lang__sep" aria-hidden="true">/</span>', $items ) . '</nav>';
}
add_shortcode( 'visitazo_idiomas', 'vz_shortcode_languages' );

/**
 * [visitazo_404_botones] — botones de la página 404 con enlaces del idioma actual.
 *
 * @return string
 */
add_shortcode(
	'visitazo_404_botones',
	static function () {
		$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
		return '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $home ) . '">' . esc_html( translate( 'Ir al inicio', 'visitazo' ) ) . '</a></div><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( vz_page_url( 'contacto' ) ) . '">' . esc_html( translate( 'Solicita una cotización', 'visitazo' ) ) . '</a></div></div>';
	}
);

/**
 * Menú por idioma: un bloque de navegación sin menú asignado usa el menú
 * marcado para el idioma actual (creado por el asistente).
 *
 * @param array $block Datos del bloque.
 * @return array
 */
function vz_navigation_by_language( $block ) {
	if ( 'core/navigation' !== $block['blockName'] || ! empty( $block['attrs']['ref'] ) ) {
		return $block;
	}
	// Con Polylang: idioma actual. Sin Polylang: idioma del sitio.
	$lang = vz_is_multilingual() ? pll_current_language() : substr( determine_locale(), 0, 2 );
	if ( ! $lang ) {
		return $block;
	}
	$menus = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_vz_nav_lang', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $lang, // phpcs:ignore WordPress.DB.SlowDBQuery
			'lang'           => '',
		)
	);
	if ( $menus ) {
		$block['attrs']['ref'] = (int) $menus[0];
	}
	return $block;
}
add_filter( 'render_block_data', 'vz_navigation_by_language' );

/**
 * Configuración regional del idioma predeterminado del sitio (para los
 * correos al negocio, que siempre van en ese idioma).
 *
 * @return string
 */
function vz_site_locale() {
	if ( function_exists( 'pll_default_language' ) ) {
		$loc = pll_default_language( 'locale' );
		if ( $loc ) {
			return $loc;
		}
	}
	$opt = get_option( 'WPLANG' );
	return $opt ? $opt : 'en_US';
}
