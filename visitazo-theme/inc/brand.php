<?php
/**
 * Identidad Brand Book v2.0: logotipo maestro, favicon y limpieza de
 * elementos que ya no forman parte de la marca en contenido existente.
 *
 * Nada de lo que hay aquí modifica la base de datos: todo ocurre al
 * mostrar la página, así que basta con volver al tema anterior para
 * deshacerlo.
 *
 * @package Visitazo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Archivos maestros del logotipo (assets/brand), con sus proporciones.
 *
 * @return array
 */
function visitazo_logo_files() {
	return array(
		'horizontal'            => array( 'visitazo-horizontal-azul.svg', 827, 104 ),
		'horizontal-negativo'   => array( 'visitazo-horizontal-marfil.svg', 827, 104 ),
		'descriptor'            => array( 'visitazo-horizontal-descriptor-azul.svg', 827, 155 ),
		'descriptor-negativo'   => array( 'visitazo-horizontal-descriptor-marfil.svg', 827, 155 ),
		'vertical'              => array( 'visitazo-vertical-descriptor-azul.svg', 679, 330 ),
		'vertical-negativo'     => array( 'visitazo-vertical-descriptor-marfil.svg', 679, 330 ),
		'simbolo'               => array( 'visitazo-simbolo-azul.svg', 122, 115 ),
		'simbolo-negativo'      => array( 'visitazo-simbolo-marfil.svg', 122, 115 ),
	);
}

/**
 * Etiqueta <img> de una versión del logo.
 *
 * @param string $version Clave de visitazo_logo_files().
 * @param string $class   Clase CSS.
 * @return string
 */
function visitazo_logo_img( $version, $class = '' ) {
	$files = visitazo_logo_files();
	if ( empty( $files[ $version ] ) ) {
		$version = 'horizontal';
	}
	list( $file, $w, $h ) = $files[ $version ];
	return sprintf(
		'<img src="%s" width="%d" height="%d" alt="VISITAZO" class="%s" decoding="async">',
		esc_url( get_theme_file_uri( 'assets/brand/' . $file ) ),
		$w,
		$h,
		esc_attr( trim( 'vz-logo__img ' . $class ) )
	);
}

/**
 * El bloque «Título del sitio» muestra el logotipo maestro v2.0 en lugar de
 * texto: horizontal azul en el encabezado y horizontal con descriptor en
 * marfil en el pie (bloque con la clase vz-footer__brand).
 *
 * Se puede desactivar con add_filter( 'visitazo_use_brand_logo', '__return_false' ).
 *
 * @param string $content Bloque renderizado.
 * @param array  $block   Datos del bloque.
 * @return string
 */
function visitazo_site_title_logo( $content, $block ) {
	if ( ! apply_filters( 'visitazo_use_brand_logo', true ) ) {
		return $content;
	}
	$class  = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	$footer = false !== strpos( $class, 'vz-footer__brand' );
	$img    = visitazo_logo_img( $footer ? 'descriptor-negativo' : 'horizontal' );
	$label  = $footer ? '' : ' aria-label="' . esc_attr__( 'VISITAZO, ir al inicio', 'visitazo' ) . '"';
	return '<div class="wp-block-site-title vz-logo' . ( $footer ? ' vz-logo--footer' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home"' . $label . '>' . $img . '</a></div>';
}
add_filter( 'render_block_core/site-title', 'visitazo_site_title_logo', 10, 2 );

/**
 * Favicon oficial (kit v2.0) cuando no hay un «Icono del sitio» elegido en
 * WordPress. Si el administrador sube uno, WordPress usa ese.
 */
function visitazo_favicon_tags() {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_theme_file_uri( 'assets/favicon/' );
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon.ico' ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $base . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $base . 'apple-touch-icon.png' ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( $base . 'site.webmanifest' ) . '">' . "\n";
	echo '<meta name="theme-color" content="#17324D">' . "\n";
}
add_action( 'wp_head', 'visitazo_favicon_tags', 2 );
add_action( 'admin_head', 'visitazo_favicon_tags', 2 );
add_action( 'login_head', 'visitazo_favicon_tags', 2 );

/**
 * /favicon.ico: WordPress redirige al icono del sitio o al logo de WordPress.
 * Sin icono del sitio, se entrega el favicon oficial del tema.
 */
function visitazo_do_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$file = get_theme_file_path( 'assets/favicon/favicon.ico' );
	if ( ! is_readable( $file ) ) {
		return;
	}
	header( 'Content-Type: image/x-icon' );
	header( 'Cache-Control: public, max-age=604800' );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	exit;
}
add_action( 'do_favicon', 'visitazo_do_favicon', 1 );

/**
 * Contenido creado con versiones anteriores del tema: se ocultan al mostrar
 * la página (sin tocar la base de datos) las ilustraciones de demostración,
 * su leyenda «reemplázala por una fotografía real» y los servicios de Fase 3
 * (campañas y prospectos), que el Brand Book v2.0 no permite anunciar.
 *
 * @param string $content Bloque renderizado.
 * @param array  $block   Datos del bloque.
 * @return string
 */
function visitazo_clean_legacy_blocks( $content, $block ) {
	$name  = isset( $block['blockName'] ) ? $block['blockName'] : '';
	$class = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] . ' ' : '';

	if ( 'core/image' === $name && preg_match( '#/visitazo-theme/assets/img/(hero-demo|demo-[a-z]+)\.webp#', $content ) ) {
		return '';
	}
	if ( 'core/paragraph' === $name && false !== strpos( $class, ' vz-hero__credit ' ) ) {
		return '';
	}
	if ( apply_filters( 'visitazo_hide_phase3', true ) ) {
		if ( 'core/group' === $name && ( false !== strpos( $class, ' vz-svc--marketing ' ) || ( isset( $block['attrs']['anchor'] ) && 'marketing' === $block['attrs']['anchor'] ) ) ) {
			return '';
		}
	}
	// Botón «Ver portafolio»: solo cuando hay proyectos reales que mostrar.
	if ( 'core/button' === $name && false !== strpos( $class, ' vz-if-portfolio ' ) && ! apply_filters( 'visitazo_portfolio_visible', false ) ) {
		return '';
	}
	return $content;
}
add_filter( 'render_block', 'visitazo_clean_legacy_blocks', 5, 2 );
