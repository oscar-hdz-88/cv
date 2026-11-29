<?php
/**
 * Funciones del tema VISITAZO.
 *
 * El tema solo se ocupa de la presentación. La funcionalidad persistente
 * (portafolio, formulario, WhatsApp, SEO, analítica) vive en el plugin
 * "VISITAZO Core" para que no se pierda al cambiar de tema.
 *
 * @package Visitazo
 */

defined( 'ABSPATH' ) || exit;

define( 'VISITAZO_THEME_VERSION', '1.1.1' );

/**
 * Soportes del tema.
 */
function visitazo_setup() {
	load_theme_textdomain( 'visitazo', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Mantener la biblioteca de patrones enfocada en los patrones propios.
	remove_theme_support( 'core-block-patterns' );

	add_editor_style( 'assets/css/theme.css' );

	// Tamaños para tarjetas del portafolio (3:2) y vertical (4:5).
	add_image_size( 'visitazo-card', 900, 600, true );
	add_image_size( 'visitazo-portrait', 720, 900, true );
	add_image_size( 'visitazo-wide', 1920, 1080, false );
}
add_action( 'after_setup_theme', 'visitazo_setup' );

/**
 * Hoja de estilos complementaria (theme.json resuelve la mayor parte).
 */
function visitazo_enqueue() {
	wp_enqueue_style(
		'visitazo-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		VISITAZO_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'visitazo_enqueue' );

/**
 * Categoría de patrones.
 */
function visitazo_pattern_categories() {
	register_block_pattern_category(
		'visitazo',
		array(
			'label'       => __( 'VISITAZO', 'visitazo' ),
			'description' => __( 'Secciones del sitio VISITAZO.', 'visitazo' ),
		)
	);
	register_block_pattern_category(
		'visitazo-pages',
		array(
			'label'       => __( 'VISITAZO · Páginas completas', 'visitazo' ),
			'description' => __( 'Composiciones completas de página.', 'visitazo' ),
		)
	);
}
add_action( 'init', 'visitazo_pattern_categories', 9 );

/**
 * Cuando se sube un logotipo, se oculta el wordmark de texto para no duplicarlo.
 *
 * @param string $content Contenido del bloque.
 * @return string
 */
function visitazo_hide_title_with_logo( $content ) {
	if ( has_custom_logo() ) {
		return '';
	}
	return $content;
}
add_filter( 'render_block_core/site-title', 'visitazo_hide_title_with_logo' );

/**
 * URL de un recurso del tema (para patrones).
 *
 * @param string $file Ruta relativa dentro de assets/img.
 * @return string
 */
function visitazo_img( $file ) {
	return esc_url( get_theme_file_uri( 'assets/img/' . $file ) );
}

/**
 * Si el plugin VISITAZO Core no está activo, los shortcodes usados en
 * los patrones no deben mostrarse como texto crudo a los visitantes.
 */
function visitazo_fallback_shortcodes() {
	$tags = array(
		'visitazo_portafolio',
		'visitazo_cotizacion',
		'visitazo_contacto',
		'visitazo_whatsapp',
		'visitazo_proyecto_meta',
		'visitazo_cookies',
		'visitazo_anio',
		'visitazo_idiomas',
		'visitazo_404_botones',
	);
	foreach ( $tags as $tag ) {
		if ( ! shortcode_exists( $tag ) ) {
			add_shortcode( $tag, 'visitazo_fallback_shortcode_output' );
		}
	}
}
add_action( 'init', 'visitazo_fallback_shortcodes', 99 );

/**
 * Salida de respaldo.
 *
 * @param array|string $atts    Atributos.
 * @param string       $content Contenido.
 * @param string       $tag     Nombre del shortcode.
 * @return string
 */
function visitazo_fallback_shortcode_output( $atts, $content = '', $tag = '' ) {
	if ( 'visitazo_anio' === $tag ) {
		return esc_html( wp_date( 'Y' ) );
	}
	if ( 'visitazo_404_botones' === $tag ) {
		return '<p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Ir al inicio', 'visitazo' ) . '</a></p>';
	}
	if ( current_user_can( 'activate_plugins' ) && in_array( $tag, array( 'visitazo_cotizacion', 'visitazo_portafolio' ), true ) ) {
		return '<p class="visitazo-admin-note">' . esc_html__( 'Aviso para administradores: activa el plugin «VISITAZO Core» para mostrar esta sección.', 'visitazo' ) . '</p>';
	}
	return '';
}

/**
 * Aviso en el escritorio si falta el plugin complementario.
 */
function visitazo_admin_notice_core() {
	if ( defined( 'VISITAZO_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html__( 'El tema VISITAZO funciona mejor con el plugin «VISITAZO Core» (formulario de cotización, portafolio, WhatsApp, SEO y analítica). Instálalo y actívalo desde Plugins.', 'visitazo' ) . '</p></div>';
}
add_action( 'admin_notices', 'visitazo_admin_notice_core' );

/**
 * Los patrones y plantillas usan enlaces relativos a la raíz ("/contacto/")
 * para que puedan editarse sin conocer el dominio. Si WordPress está en un
 * subdirectorio, se reescriben hacia home_url() al renderizar.
 *
 * @param string $content Bloque renderizado.
 * @return string
 */
function visitazo_fix_root_relative_links( $content ) {
	static $base = null;
	if ( null === $base ) {
		$path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$base = ( $path && '/' !== $path ) ? untrailingslashit( home_url() ) : '';
	}
	if ( '' === $base || false === strpos( $content, 'href="/' ) ) {
		return $content;
	}
	return preg_replace( '#href="/(?!/)#', 'href="' . esc_url( $base ) . '/', $content );
}
add_filter( 'render_block', 'visitazo_fix_root_relative_links', 20 );

/**
 * Precarga de las tipografías principales para evitar saltos de diseño (CLS).
 */
function visitazo_preload_fonts() {
	$fonts = array( 'dm-sans-latin-wght-normal.woff2', 'instrument-serif-latin-400-normal.woff2', 'instrument-serif-latin-400-italic.woff2' );
	foreach ( $fonts as $font ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', 'visitazo_preload_fonts', 1 );

/**
 * Idiomas (Polylang): en un idioma distinto del predeterminado se usa la
 * parte de plantilla «header-{idioma}» / «footer-{idioma}» si existe.
 * Cada parte se edita por separado en Apariencia › Editor.
 *
 * @param array $block Datos del bloque.
 * @return array
 */
function visitazo_language_template_parts( $block ) {
	if ( 'core/template-part' !== $block['blockName'] || ! function_exists( 'pll_current_language' ) ) {
		return $block;
	}
	$slug = isset( $block['attrs']['slug'] ) ? $block['attrs']['slug'] : '';
	$lang = pll_current_language();
	if ( ! in_array( $slug, array( 'header', 'footer' ), true ) || ! $lang || pll_default_language() === $lang ) {
		return $block;
	}
	$candidate = $slug . '-' . sanitize_key( $lang );
	if ( get_block_template( get_stylesheet() . '//' . $candidate, 'wp_template_part' ) ) {
		$block['attrs']['slug'] = $candidate;
	}
	return $block;
}
add_filter( 'render_block_data', 'visitazo_language_template_parts' );
