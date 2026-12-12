<?php
/**
 * Inicio editorial (1.3.0): utilidades de la plantilla «Inicio editorial».
 *
 * La plantilla no se activa sola: se elige a mano en Páginas › Inicio ›
 * Plantilla (y en Home para inglés). No escribe en el contenido de ninguna
 * página. Las fotografías de cada espacio las coloca VISITAZO Core 1.3.0
 * (Ajustes › VISITAZO Inicio); sin el plugin, cada espacio muestra el
 * símbolo VZ sobre petróleo.
 *
 * @package Visitazo
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL de una página del sitio en el idioma actual, por su slug en español.
 *
 * @param string $slug  Slug en español (p. ej. «contacto»).
 * @param array  $query Parámetros opcionales (p. ej. array( 'servicio' => 'dron' )).
 * @return string
 */
function visitazo_home_link( $slug, $query = array() ) {
	if ( function_exists( 'vz_page_url' ) ) {
		$url = vz_page_url( $slug );
	} else {
		$page = get_page_by_path( $slug );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	return $query ? add_query_arg( $query, $url ) : $url;
}

/**
 * Correo público configurado en VISITAZO Core (Ajustes › VISITAZO › Negocio).
 * Sin plugin o sin correo, cadena vacía: el enlace no se muestra.
 *
 * @return string
 */
function visitazo_home_email() {
	if ( ! function_exists( 'vz_opt' ) ) {
		return '';
	}
	$email = (string) vz_opt( 'public_email' );
	return is_email( $email ) ? $email : '';
}

/**
 * Clase en <body> para la plantilla editorial (estilos acotados).
 *
 * @param string[] $classes Clases.
 * @return string[]
 */
function visitazo_home_body_class( $classes ) {
	if ( is_page() && 'page-home-editorial' === get_page_template_slug() ) {
		$classes[] = 'vz-home-editorial';
	}
	return $classes;
}
add_filter( 'body_class', 'visitazo_home_body_class' );
