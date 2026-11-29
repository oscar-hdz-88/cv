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
			'title'    => 'Inicio',
			'pattern'  => 'visitazo/page-home',
			'template' => 'page-no-title',
			'seo'      => array( 'Fotografía y video inmobiliario en Puerto Vallarta | VISITAZO', 'Fotografía inmobiliaria, video, dron y marketing para propiedades en Puerto Vallarta, Riviera Nayarit y Bahía de Banderas. Solicita una cotización.' ),
		),
		'servicios'           => array(
			'title'    => 'Servicios',
			'pattern'  => 'visitazo/page-services',
			'template' => 'page-no-title',
			'seo'      => array( 'Servicios de fotografía, video y dron inmobiliario | VISITAZO', 'Fotografía de propiedades, video inmobiliario, dron, videos verticales para redes y campañas digitales en Puerto Vallarta y Riviera Nayarit.' ),
		),
		'portafolio'          => array(
			'title'    => 'Portafolio',
			'pattern'  => 'visitazo/page-portfolio',
			'template' => 'page-no-title',
			'seo'      => array( 'Portafolio de fotografía y video inmobiliario | VISITAZO', 'Proyectos de fotografía, video, dron y contenido para redes de propiedades en Bahía de Banderas.' ),
		),
		'nosotros'            => array(
			'title'    => 'Nosotros',
			'pattern'  => 'visitazo/page-about',
			'template' => 'page-no-title',
			'seo'      => array( 'Nosotros | VISITAZO, producción visual inmobiliaria', 'VISITAZO ayuda a profesionales inmobiliarios de Puerto Vallarta y Bahía de Banderas a presentar sus propiedades con imágenes de calidad.' ),
		),
		'contacto'            => array(
			'title'    => 'Contacto',
			'pattern'  => 'visitazo/page-contact',
			'template' => 'page-no-title',
			'seo'      => array( 'Solicita una cotización | VISITAZO', 'Cotiza fotografía inmobiliaria, video, dron o contenido para redes en Puerto Vallarta y Riviera Nayarit.' ),
		),
		'aviso-de-privacidad' => array(
			'title'    => 'Aviso de privacidad',
			'pattern'  => 'visitazo/privacy',
			'template' => '',
			'seo'      => array( '', '' ),
			'noindex'  => true,
		),
	);
}

/**
 * Páginas en inglés (si Polylang está activo), vinculadas a su equivalente.
 *
 * @return array slug_es => definición en inglés.
 */
function vz_setup_pages_en() {
	return array(
		'inicio'              => array( 'home', 'Home', array( 'Real Estate Photography & Video in Puerto Vallarta | VISITAZO', 'Real estate photography, video, drone and marketing for properties in Puerto Vallarta, Riviera Nayarit and Banderas Bay. Request a quote.' ) ),
		'servicios'           => array( 'services', 'Services', array( 'Real Estate Photo, Video & Drone Services | VISITAZO', 'Property photography, real estate video, drone, vertical social media videos and digital campaigns in Puerto Vallarta and Riviera Nayarit.' ) ),
		'portafolio'          => array( 'portfolio', 'Portfolio', array( 'Real Estate Photo & Video Portfolio | VISITAZO', 'Photography, video, drone and social media projects for properties in Banderas Bay.' ) ),
		'nosotros'            => array( 'about', 'About', array( 'About | VISITAZO, Real Estate Visual Production', 'VISITAZO helps real estate professionals in Puerto Vallarta and Banderas Bay present their properties with high-quality images.' ) ),
		'contacto'            => array( 'contact', 'Contact', array( 'Request a Quote | VISITAZO', 'Get a quote for real estate photography, video, drone or social media content in Puerto Vallarta and Riviera Nayarit.' ) ),
		'aviso-de-privacidad' => array( 'privacy-notice', 'Privacy notice', array( '', '' ) ),
	);
}

/**
 * Archivos de patrones del tema activo: slug => ruta.
 *
 * @return array
 */
function vz_theme_pattern_files() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	foreach ( array_unique( array( get_stylesheet_directory(), get_template_directory() ) ) as $dir ) {
		foreach ( (array) glob( $dir . '/patterns/*.php' ) as $file ) {
			$head = get_file_data( $file, array( 'slug' => 'Slug' ) );
			if ( ! empty( $head['slug'] ) && ! isset( $map[ $head['slug'] ] ) ) {
				$map[ $head['slug'] ] = $file;
			}
		}
	}
	return $map;
}

/**
 * Contenido de un patrón del tema, con patrones anidados expandidos,
 * generado en el idioma indicado.
 *
 * @param string $name   Slug del patrón.
 * @param string $locale Configuración regional ('' = actual).
 * @param int    $depth  Profundidad.
 * @return string
 */
function vz_pattern_content( $name, $locale = '', $depth = 0 ) {
	$files = vz_theme_pattern_files();
	if ( $depth > 5 || empty( $files[ $name ] ) ) {
		return '';
	}
	// Los textos fuente del tema están en español: para español se usan tal
	// cual (sin depender de que el paquete de idioma esté instalado).
	$source   = $locale && 0 === strpos( $locale, 'es' );
	$keep     = static function ( $translation, $text ) {
		return $text;
	};
	$switched = false;
	if ( $source ) {
		add_filter( 'gettext_visitazo', $keep, 99, 2 );
		add_filter( 'gettext_visitazo-core', $keep, 99, 2 );
	} elseif ( $locale ) {
		$switched = switch_to_locale( $locale );
	}
	ob_start();
	include $files[ $name ];
	$content = ob_get_clean();
	if ( $switched ) {
		restore_previous_locale();
	}
	if ( $source ) {
		remove_filter( 'gettext_visitazo', $keep, 99 );
		remove_filter( 'gettext_visitazo-core', $keep, 99 );
	}
	return trim(
		preg_replace_callback(
			'#<!-- wp:pattern \{"slug":"([^"]+)"\} /-->#',
			static function ( $m ) use ( $locale, $depth ) {
				return vz_pattern_content( $m[1], $locale, $depth + 1 );
			},
			$content
		)
	);
}

/**
 * Crea el menú de navegación de un idioma.
 *
 * @param string $title Título del menú.
 * @param array  $ids   IDs de páginas en orden.
 * @param string $lang  Código de idioma ('' sin Polylang).
 * @return int
 */
function vz_create_menu( $title, $ids, $lang = '' ) {
	$existing = get_posts(
		array(
			'post_type'   => 'wp_navigation',
			'post_status' => 'publish',
			'numberposts' => 1,
			'title'       => $title,
			'fields'      => 'ids',
			'lang'        => '',
		)
	);
	if ( $existing ) {
		if ( $lang ) {
			update_post_meta( $existing[0], '_vz_nav_lang', $lang );
		}
		return 0;
	}
	$links = '';
	foreach ( $ids as $id ) {
		$links .= '<!-- wp:navigation-link ' . wp_json_encode(
			array(
				'label' => get_the_title( $id ),
				'type'  => 'page',
				'id'    => (int) $id,
				'url'   => get_permalink( $id ),
				'kind'  => 'post-type',
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . ' /-->';
	}
	$menu = wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $links,
		)
	);
	if ( $menu && $lang ) {
		update_post_meta( $menu, '_vz_nav_lang', $lang );
	}
	return (int) $menu;
}

/**
 * Crea los idiomas Español (predeterminado) e Inglés en Polylang si no hay ninguno.
 *
 * @return array Mensajes.
 */
function vz_ensure_languages() {
	if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_languages_list' ) ) {
		return array();
	}
	if ( pll_languages_list() ) {
		return array();
	}
	$defs  = array(
		array( 'name' => 'Español', 'slug' => 'es', 'locale' => 'es_MX', 'rtl' => false, 'flag' => 'mx', 'term_group' => 0 ),
		array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => false, 'flag' => 'us', 'term_group' => 1 ),
	);
	$model = PLL()->model;
	foreach ( $defs as $def ) {
		if ( isset( $model->languages ) && method_exists( $model->languages, 'add' ) ) {
			$model->languages->add( $def );
		} elseif ( method_exists( $model, 'add_language' ) ) {
			$model->add_language( $def );
		}
	}
	if ( method_exists( $model, 'clean_languages_cache' ) ) {
		$model->clean_languages_cache();
	}
	return array( __( 'Idiomas creados en Polylang: Español (predeterminado) e English.', 'visitazo-core' ) );
}

/**
 * Crea páginas, menú y página de inicio (y su versión en inglés con Polylang).
 *
 * @return array Mensajes.
 */
function vz_run_setup() {
	$log   = array();
	$ids   = array();
	$files = vz_theme_pattern_files();
	if ( empty( $files['visitazo/page-home'] ) ) {
		$log[] = __( 'El tema VISITAZO no está activo: las páginas se crearán vacías. Activa el tema y vuelve a ejecutar el asistente sobre páginas nuevas.', 'visitazo-core' );
	}

	$multi = function_exists( 'pll_set_post_language' );
	if ( $multi ) {
		$log = array_merge( $log, vz_ensure_languages() );
	}
	$default_lang = $multi ? pll_default_language() : '';
	$es_locale    = $multi ? pll_default_language( 'locale' ) : 'es_MX';

	foreach ( vz_setup_pages() as $slug => $def ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			if ( $multi && ! pll_get_post_language( $existing->ID ) ) {
				pll_set_post_language( $existing->ID, $default_lang );
			}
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
				'post_content' => vz_pattern_content( $def['pattern'], $es_locale ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = $id->get_error_message();
			continue;
		}
		if ( $multi ) {
			pll_set_post_language( $id, $default_lang );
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

	$menu_order = array( 'servicios', 'portafolio', 'nosotros', 'contacto' );
	if ( vz_create_menu( 'Menú principal', array_values( array_filter( array_map( static function ( $s ) use ( $ids ) {
		return isset( $ids[ $s ] ) ? $ids[ $s ] : 0;
	}, $menu_order ) ) ), $default_lang ) ) {
		$log[] = __( 'Menú principal creado (Apariencia › Editor › Navegación).', 'visitazo-core' );
	}

	// Versión en inglés.
	if ( $multi && in_array( 'en', pll_languages_list(), true ) ) {
		$en_ids = array();
		foreach ( vz_setup_pages_en() as $es_slug => $en ) {
			if ( empty( $ids[ $es_slug ] ) ) {
				continue;
			}
			$tr = pll_get_post( $ids[ $es_slug ], 'en' );
			if ( $tr ) {
				$en_ids[ $es_slug ] = $tr;
				continue;
			}
			$defs = vz_setup_pages();
			$id   = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $en[1],
					'post_name'   => $en[0],
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				$log[] = $id->get_error_message();
				continue;
			}
			pll_set_post_language( $id, 'en' );
			$translations             = pll_get_post_translations( $ids[ $es_slug ] );
			$translations['en']       = $id;
			$translations[ $default_lang ] = $ids[ $es_slug ];
			pll_save_post_translations( $translations );
			if ( $defs[ $es_slug ]['template'] ) {
				update_post_meta( $id, '_wp_page_template', $defs[ $es_slug ]['template'] );
			}
			if ( $en[2][0] ) {
				update_post_meta( $id, '_vz_seo_title', $en[2][0] );
				update_post_meta( $id, '_vz_seo_desc', $en[2][1] );
			}
			if ( ! empty( $defs[ $es_slug ]['noindex'] ) ) {
				update_post_meta( $id, '_vz_noindex', 1 );
			}
			$en_ids[ $es_slug ] = $id;
			/* translators: %s: título */
			$log[] = sprintf( __( 'Página en inglés creada: «%s».', 'visitazo-core' ), $en[1] );
		}

		// Contenido en inglés con los enlaces internos apuntando a las páginas en inglés.
		$map = array();
		foreach ( $en_ids as $es_slug => $en_id ) {
			$map[ $es_slug ] = wp_make_link_relative( get_permalink( $en_id ) );
		}
		foreach ( $en_ids as $es_slug => $en_id ) {
			if ( '' !== get_post_field( 'post_content', $en_id ) ) {
				continue;
			}
			$defs    = vz_setup_pages();
			$content = vz_pattern_content( $defs[ $es_slug ]['pattern'], 'en_US' );
			$content = preg_replace_callback(
				'#href="/([a-z0-9-]+)/#',
				static function ( $m ) use ( $map ) {
					return isset( $map[ $m[1] ] ) ? 'href="' . untrailingslashit( $map[ $m[1] ] ) . '/' : $m[0];
				},
				$content
			);
			wp_update_post(
				array(
					'ID'           => $en_id,
					'post_content' => $content,
				)
			);
		}
		if ( vz_create_menu( 'Main menu', array_values( array_filter( array_map( static function ( $s ) use ( $en_ids ) {
			return isset( $en_ids[ $s ] ) ? $en_ids[ $s ] : 0;
		}, $menu_order ) ) ), 'en' ) ) {
			$log[] = __( 'Menú en inglés creado.', 'visitazo-core' );
		}
	}

	if ( $multi ) {
		// La portada de cada idioma vive en su raíz (/en/) y no en /en/home/.
		$pll = function_exists( 'PLL' ) ? PLL() : null;
		if ( $pll && isset( $pll->options ) && is_object( $pll->options ) && $pll->options instanceof ArrayAccess ) {
			$pll->options['redirect_lang'] = true;
			if ( method_exists( $pll->options, 'save' ) ) {
				$pll->options->save();
			}
		} else {
			$pll_opts = get_option( 'polylang' );
			if ( is_array( $pll_opts ) && empty( $pll_opts['redirect_lang'] ) ) {
				$pll_opts['redirect_lang'] = true;
				update_option( 'polylang', $pll_opts );
			}
		}
		delete_transient( 'pll_languages_list' );
	}
	if ( $multi && function_exists( 'PLL' ) && method_exists( PLL()->model, 'clean_languages_cache' ) ) {
		PLL()->model->clean_languages_cache();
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
