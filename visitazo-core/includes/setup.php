<?php
/**
 * Asistente: crea páginas iniciales a partir de los patrones del tema,
 * el menú principal y (opcionalmente) proyectos de demostración etiquetados.
 *
 * Es idempotente: no duplica páginas que ya existen por su slug.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Definición de páginas iniciales.
 *
 * @return array
 */
function vz_setup_pages() {
	return array(
		'inicio'              => array(
			'title'    => __( 'Inicio', 'visitazo-core' ),
			'pattern'  => 'visitazo/page-home',
			'template' => 'page-no-title',
			'seo'      => array( 'Fotografía y video inmobiliario en Puerto Vallarta | VISITAZO', 'Fotografía inmobiliaria, video, dron y marketing para propiedades en Puerto Vallarta, Riviera Nayarit y Bahía de Banderas. Solicita una cotización.' ),
		),
		'servicios'           => array(
			'title'    => __( 'Servicios', 'visitazo-core' ),
			'pattern'  => 'visitazo/page-services',
			'template' => 'page-no-title',
			'seo'      => array( 'Servicios de fotografía, video y dron inmobiliario | VISITAZO', 'Fotografía de propiedades, video inmobiliario, dron, videos verticales para redes y campañas digitales en Puerto Vallarta y Riviera Nayarit.' ),
		),
		'portafolio'          => array(
			'title'    => __( 'Portafolio', 'visitazo-core' ),
			'pattern'  => 'visitazo/page-portfolio',
			'template' => 'page-no-title',
			'seo'      => array( 'Portafolio de fotografía y video inmobiliario | VISITAZO', 'Proyectos de fotografía, video, dron y contenido para redes de propiedades en Bahía de Banderas.' ),
		),
		'nosotros'            => array(
			'title'    => __( 'Nosotros', 'visitazo-core' ),
			'pattern'  => 'visitazo/page-about',
			'template' => 'page-no-title',
			'seo'      => array( 'Nosotros | VISITAZO, producción visual inmobiliaria', 'VISITAZO ayuda a profesionales inmobiliarios de Puerto Vallarta y Bahía de Banderas a presentar sus propiedades con imágenes de calidad.' ),
		),
		'contacto'            => array(
			'title'    => __( 'Contacto', 'visitazo-core' ),
			'pattern'  => 'visitazo/page-contact',
			'template' => 'page-no-title',
			'seo'      => array( 'Solicita una cotización | VISITAZO', 'Cotiza fotografía inmobiliaria, video, dron o contenido para redes en Puerto Vallarta y Riviera Nayarit.' ),
		),
		'aviso-de-privacidad' => array(
			'title'    => __( 'Aviso de privacidad', 'visitazo-core' ),
			'pattern'  => 'visitazo/privacy',
			'template' => '',
			'seo'      => array( '', '' ),
			'noindex'  => true,
		),
	);
}

/**
 * Contenido de un patrón con referencias anidadas expandidas.
 *
 * @param string $name  Nombre del patrón.
 * @param int    $depth Profundidad.
 * @return string
 */
function vz_pattern_content( $name, $depth = 0 ) {
	$registry = WP_Block_Patterns_Registry::get_instance();
	if ( $depth > 5 || ! $registry->is_registered( $name ) ) {
		return '';
	}
	$pattern = $registry->get_registered( $name );
	$content = $pattern['content'];
	return preg_replace_callback(
		'#<!-- wp:pattern \{"slug":"([^"]+)"\} /-->#',
		static function ( $m ) use ( $depth ) {
			return vz_pattern_content( $m[1], $depth + 1 );
		},
		$content
	);
}

/**
 * Crea páginas, menú y página de inicio.
 *
 * @return array Mensajes.
 */
function vz_run_setup() {
	$log      = array();
	$ids      = array();
	$registry = WP_Block_Patterns_Registry::get_instance();
	if ( ! $registry->is_registered( 'visitazo/page-home' ) ) {
		$log[] = __( 'El tema VISITAZO no está activo: las páginas se crearán vacías. Activa el tema y vuelve a ejecutar el asistente sobre páginas nuevas.', 'visitazo-core' );
	}

	foreach ( vz_setup_pages() as $slug => $def ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			/* translators: %s: título */
			$log[] = sprintf( __( 'Ya existía «%s»; no se modificó.', 'visitazo-core' ), $def['title'] );
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def['title'],
				'post_name'    => $slug,
				'post_content' => vz_pattern_content( $def['pattern'] ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = $id->get_error_message();
			continue;
		}
		if ( $def['template'] ) {
			update_post_meta( $id, '_wp_page_template', $def['template'] );
		}
		if ( $def['seo'][0] ) {
			update_post_meta( $id, '_vz_seo_title', $def['seo'][0] );
			update_post_meta( $id, '_vz_seo_desc', $def['seo'][1] );
		}
		if ( ! empty( $def['noindex'] ) ) {
			update_post_meta( $id, '_vz_noindex', 1 );
		}
		$ids[ $slug ] = $id;
		/* translators: %s: título */
		$log[] = sprintf( __( 'Página creada: «%s».', 'visitazo-core' ), $def['title'] );
	}

	if ( ! empty( $ids['inicio'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
	}
	if ( ! empty( $ids['aviso-de-privacidad'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['aviso-de-privacidad'] );
		$s                    = vz_settings();
		$s['privacy_page_id'] = $ids['aviso-de-privacidad'];
		update_option( 'visitazo_settings', $s );
	}

	// Menú principal (bloque de navegación).
	$nav_exists = get_posts(
		array(
			'post_type'   => 'wp_navigation',
			'post_status' => 'publish',
			'numberposts' => 1,
			'title'       => 'Menú principal',
		)
	);
	if ( ! $nav_exists ) {
		$links = '';
		foreach ( array( 'servicios', 'portafolio', 'nosotros', 'contacto' ) as $slug ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			$links .= '<!-- wp:navigation-link ' . wp_json_encode(
				array(
					'label' => get_the_title( $ids[ $slug ] ),
					'type'  => 'page',
					'id'    => (int) $ids[ $slug ],
					'url'   => get_permalink( $ids[ $slug ] ),
					'kind'  => 'post-type',
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			) . ' /-->';
		}
		wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => 'Menú principal',
				'post_content' => $links,
			)
		);
		$log[] = __( 'Menú principal creado (Apariencia › Editor › Navegación).', 'visitazo-core' );
	}

	vz_ensure_portfolio_terms();
	flush_rewrite_rules();
	return $log;
}

/**
 * Importa una imagen del tema a la biblioteca de medios.
 *
 * @param string $file    Archivo en assets/img del tema.
 * @param string $alt     Texto alternativo.
 * @param int    $parent  Entrada padre.
 * @return int ID del adjunto o 0.
 */
function vz_import_theme_image( $file, $alt, $parent = 0 ) {
	$path = get_theme_file_path( 'assets/img/' . $file );
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'demo-' . $file,
			'tmp_name' => $tmp,
		),
		$parent
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_vz_demo', 1 );
	return (int) $id;
}

/**
 * Proyectos de demostración (claramente etiquetados).
 *
 * @return array Mensajes.
 */
function vz_create_demo_projects() {
	vz_ensure_portfolio_terms();
	$demo = array(
		array( 'Villa frente al mar (demostración)', 'Ejemplo — Punta de Mita', array( 'fotografia', 'dron' ), 'demo-exterior.webp', array( 'demo-pool.webp', 'demo-interior.webp' ), '' ),
		array( 'Departamento con vista a la bahía (demostración)', 'Ejemplo — Marina Vallarta', array( 'fotografia' ), 'demo-interior.webp', array( 'demo-kitchen.webp', 'demo-vertical.webp' ), '' ),
		array( 'Desarrollo residencial en la costa (demostración)', 'Ejemplo — Nuevo Nayarit', array( 'dron', 'video' ), 'demo-aerial.webp', array( 'demo-exterior.webp' ), '' ),
		array( 'Recorrido vertical para redes (demostración)', 'Ejemplo — Bucerías', array( 'redes-sociales', 'video' ), 'demo-vertical.webp', array( 'demo-interior.webp' ), '' ),
		array( 'Casa con alberca y terraza (demostración)', 'Ejemplo — La Cruz de Huanacaxtle', array( 'fotografia', 'video' ), 'demo-pool.webp', array( 'demo-exterior.webp', 'demo-kitchen.webp' ), '' ),
		array( 'Cocina y áreas sociales (demostración)', 'Ejemplo — Puerto Vallarta', array( 'fotografia' ), 'demo-kitchen.webp', array( 'demo-interior.webp' ), '' ),
	);
	$log  = array();
	$alts = array(
		'demo-exterior.webp' => 'Ilustración de demostración: fachada de residencia al anochecer',
		'demo-pool.webp'     => 'Ilustración de demostración: terraza con alberca frente al mar',
		'demo-interior.webp' => 'Ilustración de demostración: sala con ventanales',
		'demo-kitchen.webp'  => 'Ilustración de demostración: cocina contemporánea',
		'demo-vertical.webp' => 'Ilustración de demostración: recámara en formato vertical',
		'demo-aerial.webp'   => 'Ilustración de demostración: vista aérea de la costa',
	);
	foreach ( $demo as $i => $d ) {
		list( $title, $loc, $cats, $cover, $gallery ) = $d;
		$dupe = get_posts(
			array(
				'post_type'   => 'vz_proyecto',
				'post_status' => 'any',
				'title'       => $title,
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $dupe ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'vz_proyecto',
				'post_status' => 'publish',
				'post_title'  => $title,
				'menu_order'  => $i,
				'post_excerpt' => 'Proyecto de demostración con imágenes ilustrativas.',
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_vz_demo', 1 );
		update_post_meta( $id, '_vz_localidad', $loc );
		update_post_meta( $id, '_vz_noindex', 1 );
		wp_set_object_terms( $id, $cats, 'vz_categoria' );

		$thumb = vz_import_theme_image( $cover, $alts[ $cover ], $id );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		}
		$imgs = '';
		foreach ( $gallery as $g ) {
			$gid = vz_import_theme_image( $g, $alts[ $g ], $id );
			if ( ! $gid ) {
				continue;
			}
			$src   = wp_get_attachment_image_url( $gid, 'large' );
			$imgs .= '<!-- wp:image {"id":' . $gid . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alts[ $g ] ) . '" class="wp-image-' . $gid . '"/></figure><!-- /wp:image -->';
		}
		$content  = '<!-- wp:paragraph --><p>Este es un proyecto de demostración. Las imágenes son ilustraciones creadas para mostrar el diseño del portafolio y no corresponden a una propiedad ni a un trabajo real. Elimínalo desde Ajustes › VISITAZO cuando tengas proyectos reales.</p><!-- /wp:paragraph -->';
		$content .= '<!-- wp:gallery {"columns":2,"linkTo":"none"} --><figure class="wp-block-gallery has-nested-images columns-2 is-cropped">' . $imgs . '</figure><!-- /wp:gallery -->';
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => $content,
			)
		);
		/* translators: %s: título */
		$log[] = sprintf( __( 'Proyecto de demostración creado: %s', 'visitazo-core' ), $title );
	}
	return $log ? $log : array( __( 'Los proyectos de demostración ya existían.', 'visitazo-core' ) );
}

/**
 * Elimina proyectos e imágenes de demostración.
 *
 * @return array Mensajes.
 */
function vz_delete_demo_projects() {
	$count = 0;
	foreach ( array( 'vz_proyecto', 'attachment' ) as $pt ) {
		$ids = get_posts(
			array(
				'post_type'      => $pt,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_vz_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		foreach ( $ids as $id ) {
			if ( 'attachment' === $pt ) {
				wp_delete_attachment( $id, true );
			} else {
				wp_delete_post( $id, true );
				++$count;
			}
		}
	}
	/* translators: %d: número */
	return array( sprintf( __( 'Se eliminaron %d proyectos de demostración y sus imágenes.', 'visitazo-core' ), $count ) );
}

/**
 * Aviso mientras existan proyectos de demostración publicados.
 */
add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$demo = get_posts(
			array(
				'post_type'      => 'vz_proyecto',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_vz_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( $demo ) {
			echo '<div class="notice notice-warning"><p>' . wp_kses_post(
				sprintf(
					/* translators: %s: URL */
					__( 'VISITAZO: hay proyectos de <strong>demostración</strong> publicados (con etiqueta visible). Elimínalos antes del lanzamiento desde <a href="%s">Ajustes › VISITAZO › Herramientas</a>.', 'visitazo-core' ),
					esc_url( admin_url( 'options-general.php?page=visitazo&tab=herramientas' ) )
				)
			) . '</p></div>';
		}
	}
);

/**
 * WP-CLI: wp visitazo setup | demo | demo-delete
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'visitazo',
		static function ( $args ) {
			$cmd = isset( $args[0] ) ? $args[0] : 'setup';
			if ( 'demo' === $cmd ) {
				$log = vz_create_demo_projects();
			} elseif ( 'demo-delete' === $cmd ) {
				$log = vz_delete_demo_projects();
			} else {
				$log = vz_run_setup();
			}
			foreach ( $log as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Listo.' );
		}
	);
}
