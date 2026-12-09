<?php
/**
 * Brand Book v2.0: visibilidad del portafolio y herramienta opcional para
 * aplicar el contenido nuevo a las páginas existentes.
 *
 * Nada de esto se ejecuta al activar o actualizar el plugin. La herramienta
 * solo actúa cuando el administrador elige páginas y pulsa el botón, guarda
 * antes una copia del contenido anterior y permite restaurarla.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Portafolio: mostrar solo con proyectos reales (o según el ajuste)
 * ------------------------------------------------------------------- */

/**
 * ¿Hay al menos un proyecto publicado que no sea de demostración?
 *
 * @return bool
 */
function vz_has_real_projects() {
	static $has = null;
	if ( null !== $has ) {
		return $has;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'vz_proyecto',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'lang'           => '',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array(
					'key'     => '_vz_demo',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'   => '_vz_demo',
					'value' => '0',
				),
			),
		)
	);
	$has = ! empty( $ids );
	return $has;
}

/**
 * ¿Se muestra el portafolio a los visitantes?
 *
 * @return bool
 */
function vz_portfolio_visible() {
	$mode = (string) vz_opt( 'portfolio_mode' );
	if ( 'hide' === $mode ) {
		return false;
	}
	if ( 'show' === $mode ) {
		return true;
	}
	return vz_has_real_projects();
}
add_filter( 'visitazo_portfolio_visible', 'vz_portfolio_visible' );

/**
 * IDs de la página Portafolio en todos los idiomas.
 *
 * @return int[]
 */
function vz_portfolio_page_ids() {
	$ids  = array();
	$page = get_page_by_path( 'portafolio' );
	if ( $page ) {
		$ids[] = (int) $page->ID;
		if ( function_exists( 'pll_get_post_translations' ) ) {
			$ids = array_merge( $ids, array_map( 'intval', array_values( (array) pll_get_post_translations( $page->ID ) ) ) );
		}
	}
	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * ¿El enlace apunta a la página Portafolio?
 *
 * @param string $html HTML del bloque.
 * @param array  $attrs Atributos.
 * @return bool
 */
function vz_links_to_portfolio( $html, $attrs = array() ) {
	if ( ! empty( $attrs['id'] ) && in_array( (int) $attrs['id'], vz_portfolio_page_ids(), true ) ) {
		return true;
	}
	return (bool) preg_match( '#href="[^"]*/(portafolio|portfolio)/?"#', $html );
}

/**
 * Oculta enlaces y secciones del portafolio cuando no debe mostrarse.
 * Solo afecta a la vista pública; el contenido guardado no cambia.
 *
 * @param string $content Bloque renderizado.
 * @param array  $block   Datos del bloque.
 * @return string
 */
function vz_filter_portfolio_blocks( $content, $block ) {
	if ( is_admin() || vz_portfolio_visible() ) {
		return $content;
	}
	$name  = isset( $block['blockName'] ) ? $block['blockName'] : '';
	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	if ( in_array( $name, array( 'core/navigation-link', 'core/list-item' ), true ) && vz_links_to_portfolio( $content, 'core/navigation-link' === $name ? $attrs : array() ) ) {
		return '';
	}
	if ( 'core/button' === $name && vz_links_to_portfolio( $content ) ) {
		return '';
	}
	return $content;
}
add_filter( 'render_block', 'vz_filter_portfolio_blocks', 6, 2 );

/**
 * Con el portafolio oculto, el shortcode no muestra nada a los visitantes.
 */
add_filter(
	'pre_do_shortcode_tag',
	static function ( $out, $tag ) {
		if ( 'visitazo_portafolio' !== $tag || vz_portfolio_visible() || 'hide' !== vz_opt( 'portfolio_mode' ) ) {
			return $out;
		}
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="vz-admin-note">' . esc_html__( 'Aviso para administradores: el portafolio está oculto en Ajustes › VISITAZO › Negocio y contacto.', 'visitazo-core' ) . '</div>';
		}
		return '';
	},
	10,
	2
);

/**
 * La página Portafolio no se indexa mientras esté oculta o vacía.
 */
add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( is_page() && ! vz_portfolio_visible() && in_array( (int) get_queried_object_id(), vz_portfolio_page_ids(), true ) ) {
			$robots['noindex'] = true;
		}
		return $robots;
	},
	20
);

/* ---------------------------------------------------------------------
 * Herramienta: aplicar el contenido del Brand Book v2.0
 * ------------------------------------------------------------------- */

/**
 * Páginas que pueden recibir el contenido v2.0: slug ES => patrón.
 *
 * @return array
 */
function vz_v2_pages() {
	return array(
		'inicio'     => 'visitazo/page-home',
		'servicios'  => 'visitazo/page-services',
		'portafolio' => 'visitazo/page-portfolio',
		'nosotros'   => 'visitazo/page-about',
		'contacto'   => 'visitazo/page-contact',
	);
}

/**
 * Títulos SEO y descripciones v2.0 por slug ES (es, en).
 *
 * @return array
 */
function vz_v2_seo() {
	return array(
		'inicio'     => array(
			array( 'Fotografía y video inmobiliario en Puerto Vallarta y Riviera Nayarit | VISITAZO', 'Fotografía, video, dron y contenido digital para inmobiliarias, asesores y desarrolladores en Puerto Vallarta y Riviera Nayarit. Solicita una cotización.' ),
			array( 'Real Estate Photography & Video in Puerto Vallarta and Riviera Nayarit | VISITAZO', 'Photography, video, drone and digital content for real estate agencies, agents and developers in Puerto Vallarta and Riviera Nayarit. Request a quote.' ),
		),
		'servicios'  => array(
			array( 'Servicios de fotografía, video y dron inmobiliario | VISITAZO', 'Fotografía inmobiliaria, video cinematográfico, dron y recorridos audiovisuales para propiedades en Puerto Vallarta y Riviera Nayarit.' ),
			array( 'Real Estate Photo, Video & Drone Services | VISITAZO', 'Real estate photography, cinematic video, drone and property walkthroughs in Puerto Vallarta and Riviera Nayarit.' ),
		),
		'portafolio' => array(
			array( 'Portafolio de fotografía y video inmobiliario | VISITAZO', 'Proyectos de fotografía, video y dron realizados por VISITAZO en Puerto Vallarta y Riviera Nayarit.' ),
			array( 'Real Estate Photo & Video Portfolio | VISITAZO', 'Photography, video and drone projects produced by VISITAZO in Puerto Vallarta and Riviera Nayarit.' ),
		),
		'nosotros'   => array(
			array( 'Nosotros | VISITAZO, estudio de marketing inmobiliario', 'Estudio boutique de producción audiovisual y marketing inmobiliario en Puerto Vallarta y Riviera Nayarit.' ),
			array( 'About | VISITAZO, Real Estate Marketing Studio', 'Boutique studio for real estate visual production and marketing in Puerto Vallarta and Riviera Nayarit.' ),
		),
		'contacto'   => array(
			array( 'Solicita una cotización | VISITAZO', 'Cotiza fotografía, video, dron o recorridos audiovisuales para tu propiedad en Puerto Vallarta y Riviera Nayarit.' ),
			array( 'Request a Quote | VISITAZO', 'Get a quote for real estate photography, video, drone or walkthroughs in Puerto Vallarta and Riviera Nayarit.' ),
		),
	);
}

/**
 * Páginas existentes (ES y traducciones) que la herramienta puede actualizar.
 *
 * @return array Lista de [ id, slug_es, lang ].
 */
function vz_v2_targets() {
	$out = array();
	foreach ( array_keys( vz_v2_pages() ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		$out[] = array( (int) $page->ID, $slug, 'es' );
		if ( function_exists( 'pll_get_post_translations' ) ) {
			foreach ( (array) pll_get_post_translations( $page->ID ) as $lang => $tid ) {
				if ( (int) $tid !== (int) $page->ID ) {
					$out[] = array( (int) $tid, $slug, (string) $lang );
				}
			}
		}
	}
	return $out;
}

/**
 * Contenido v2.0 de una página en su idioma, con enlaces internos al idioma.
 *
 * @param string $slug Slug ES.
 * @param string $lang Código de idioma.
 * @return string
 */
function vz_v2_content( $slug, $lang ) {
	$pages = vz_v2_pages();
	if ( 'es' === $lang ) {
		return vz_pattern_content( $pages[ $slug ], 'es_MX' );
	}
	$locale  = 'en' === $lang ? 'en_US' : $lang;
	$content = vz_pattern_content( $pages[ $slug ], $locale );
	if ( ! function_exists( 'pll_get_post' ) ) {
		return $content;
	}
	$map = array();
	foreach ( array( 'inicio', 'servicios', 'portafolio', 'nosotros', 'contacto', 'aviso-de-privacidad' ) as $es ) {
		$p = get_page_by_path( $es );
		if ( $p ) {
			$t = pll_get_post( $p->ID, $lang );
			if ( $t ) {
				$map[ $es ] = untrailingslashit( wp_make_link_relative( get_permalink( $t ) ) );
			}
		}
	}
	return preg_replace_callback(
		'#href="/([a-z0-9-]+)/#',
		static function ( $m ) use ( $map ) {
			return isset( $map[ $m[1] ] ) ? 'href="' . $map[ $m[1] ] . '/' : $m[0];
		},
		$content
	);
}

/**
 * Aplica el contenido v2.0 a las páginas elegidas. Guarda antes una copia.
 *
 * @param int[] $ids      IDs elegidos.
 * @param bool  $services Actualizar también la lista de servicios del formulario.
 * @return array Mensajes.
 */
function vz_v2_apply( $ids, $services = false ) {
	$log     = array();
	$allowed = array();
	foreach ( vz_v2_targets() as $t ) {
		$allowed[ $t[0] ] = $t;
	}
	if ( empty( vz_theme_pattern_files()['visitazo/page-home'] ) ) {
		return array( __( 'Activa primero el tema VISITAZO 1.2.0: el contenido nuevo se toma de sus patrones.', 'visitazo-core' ) );
	}
	$seo = vz_v2_seo();
	foreach ( (array) $ids as $id ) {
		if ( empty( $allowed[ $id ] ) || ! current_user_can( 'edit_post', $id ) ) {
			continue;
		}
		list( , $slug, $lang ) = $allowed[ $id ];
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		// Copia de seguridad (solo la primera vez, para no perder el original).
		if ( '' === (string) get_post_meta( $id, '_vz_v1_backup', true ) ) {
			update_post_meta(
				$id,
				'_vz_v1_backup',
				wp_slash(
					wp_json_encode(
						array(
							'content' => $post->post_content,
							'seo'     => array( get_post_meta( $id, '_vz_seo_title', true ), get_post_meta( $id, '_vz_seo_desc', true ) ),
							'date'    => current_time( 'mysql' ),
						)
					)
				)
			);
		}
		// Revisión con el contenido actual, visible en Revisiones del editor.
		if ( wp_revisions_enabled( $post ) ) {
			_wp_put_post_revision( $post );
		}
		$content = vz_v2_content( $slug, $lang );
		if ( '' === trim( $content ) ) {
			continue;
		}
		$r = wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( $content ),
			),
			true
		);
		if ( is_wp_error( $r ) ) {
			$log[] = $r->get_error_message();
			continue;
		}
		$pair = isset( $seo[ $slug ] ) ? $seo[ $slug ][ 'es' === $lang ? 0 : 1 ] : null;
		if ( $pair ) {
			update_post_meta( $id, '_vz_seo_title', $pair[0] );
			update_post_meta( $id, '_vz_seo_desc', $pair[1] );
		}
		/* translators: %s: título de la página */
		$log[] = sprintf( __( 'Contenido v2.0 aplicado a «%s».', 'visitazo-core' ), get_the_title( $id ) );
	}
	if ( $services ) {
		$s   = vz_settings();
		$old = "fotografia|Fotografía inmobiliaria\nvideo|Video y recorridos\ndron|Fotografía y video con dron\nredes|Videos para redes sociales\nmarketing|Campañas digitales y prospectos\nvarios|Varios servicios / no estoy seguro";
		if ( str_replace( "\r", '', trim( (string) $s['form_services'] ) ) === $old ) {
			$s['form_services'] = vz_default_settings()['form_services'];
			update_option( 'visitazo_settings', $s );
			$log[] = __( 'Lista de servicios del formulario actualizada al Brand Book v2.0.', 'visitazo-core' );
		} else {
			$log[] = __( 'La lista de servicios del formulario fue personalizada: no se cambió. Revísala en la pestaña Formulario.', 'visitazo-core' );
		}
	}
	if ( ! $log ) {
		$log[] = __( 'No se eligió ninguna página.', 'visitazo-core' );
	}
	return $log;
}

/**
 * Restaura el contenido anterior guardado por vz_v2_apply().
 *
 * @param int[] $ids IDs elegidos.
 * @return array Mensajes.
 */
function vz_v2_restore( $ids ) {
	$log = array();
	foreach ( (array) $ids as $id ) {
		if ( ! current_user_can( 'edit_post', $id ) ) {
			continue;
		}
		$raw  = (string) get_post_meta( $id, '_vz_v1_backup', true );
		$data = $raw ? json_decode( $raw, true ) : null;
		if ( ! is_array( $data ) || ! isset( $data['content'] ) ) {
			continue;
		}
		$post = get_post( $id );
		if ( $post && wp_revisions_enabled( $post ) ) {
			_wp_put_post_revision( $post );
		}
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( $data['content'] ),
			)
		);
		if ( ! empty( $data['seo'] ) ) {
			update_post_meta( $id, '_vz_seo_title', (string) $data['seo'][0] );
			update_post_meta( $id, '_vz_seo_desc', (string) $data['seo'][1] );
		}
		delete_post_meta( $id, '_vz_v1_backup' );
		/* translators: %s: título de la página */
		$log[] = sprintf( __( 'Contenido anterior restaurado en «%s».', 'visitazo-core' ), get_the_title( $id ) );
	}
	return $log ? $log : array( __( 'No había copias para restaurar en las páginas elegidas.', 'visitazo-core' ) );
}

/**
 * Sección en Ajustes › VISITAZO › Herramientas.
 */
function vz_v2_tools_section() {
	$targets = vz_v2_targets();
	echo '<h2>' . esc_html__( 'Brand Book v2.0: actualizar el contenido de las páginas', 'visitazo-core' ) . '</h2>';
	echo '<p>' . esc_html__( 'Actualizar el tema cambia colores, tipografía, logo, encabezado y pie, pero no los textos de las páginas ya creadas. Aquí puedes reemplazar el contenido de las páginas que elijas por el diseño y los textos v2.0.', 'visitazo-core' ) . '</p>';
	echo '<p><strong>' . esc_html__( 'Antes de cada cambio se guarda una copia del contenido y del SEO actuales, y una revisión en el editor. Puedes restaurarlos con el segundo botón.', 'visitazo-core' ) . '</strong> ' . esc_html__( 'Los cambios que hayas hecho a mano en esas páginas se sustituyen: revísalas antes.', 'visitazo-core' ) . '</p>';
	if ( ! $targets ) {
		echo '<p>' . esc_html__( 'No se encontraron las páginas Inicio, Servicios, Portafolio, Nosotros o Contacto.', 'visitazo-core' ) . '</p>';
		return;
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'vz_tools' );
	echo '<input type="hidden" name="action" value="vz_tools">';
	echo '<fieldset><legend class="screen-reader-text">' . esc_html__( 'Páginas', 'visitazo-core' ) . '</legend><table class="widefat striped" style="max-width:720px"><thead><tr><th>' . esc_html__( 'Elegir', 'visitazo-core' ) . '</th><th>' . esc_html__( 'Página', 'visitazo-core' ) . '</th><th>' . esc_html__( 'Idioma', 'visitazo-core' ) . '</th><th>' . esc_html__( 'Copia guardada', 'visitazo-core' ) . '</th></tr></thead><tbody>';
	foreach ( $targets as $t ) {
		list( $id, , $lang ) = $t;
		$has = '' !== (string) get_post_meta( $id, '_vz_v1_backup', true );
		echo '<tr><td><input type="checkbox" name="vz_pages[]" value="' . esc_attr( $id ) . '" id="vz_page_' . esc_attr( $id ) . '"></td><td><label for="vz_page_' . esc_attr( $id ) . '">' . esc_html( get_the_title( $id ) ) . '</label> · <a href="' . esc_url( get_permalink( $id ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'ver', 'visitazo-core' ) . '</a></td><td>' . esc_html( strtoupper( $lang ) ) . '</td><td>' . ( $has ? esc_html__( 'Sí', 'visitazo-core' ) : '—' ) . '</td></tr>';
	}
	echo '</tbody></table></fieldset>';
	echo '<p><label><input type="checkbox" name="vz_v2_services" value="1"> ' . esc_html__( 'Actualizar también la lista de servicios del formulario (solo si no la has personalizado).', 'visitazo-core' ) . '</label></p>';
	echo '<p><button type="submit" name="vz_task" value="v2_apply" class="button button-primary">' . esc_html__( 'Aplicar contenido v2.0 a las páginas elegidas', 'visitazo-core' ) . '</button> ';
	echo '<button type="submit" name="vz_task" value="v2_restore" class="button">' . esc_html__( 'Restaurar contenido anterior', 'visitazo-core' ) . '</button></p>';
	echo '</form>';
}

/* ---------------------------------------------------------------------
 * hreflang: es-MX / en y x-default hacia el español (Polylang)
 * ------------------------------------------------------------------- */
add_filter(
	'pll_rel_hreflang_attributes',
	static function ( $hreflangs ) {
		if ( ! is_array( $hreflangs ) ) {
			return $hreflangs;
		}
		$out = array();
		foreach ( $hreflangs as $code => $url ) {
			$out[ 'es' === $code ? 'es-MX' : $code ] = $url;
		}
		if ( ! isset( $out['x-default'] ) ) {
			$default = isset( $out['es-MX'] ) ? $out['es-MX'] : reset( $out );
			if ( $default ) {
				$out['x-default'] = $default;
			}
		}
		return $out;
	}
);
