<?php
/**
 * Portafolio: tipo de contenido "Proyecto", categorías, campos y shortcodes.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registro de tipo de contenido y taxonomía.
 */
function vz_register_portfolio() {
	register_post_type(
		'vz_proyecto',
		array(
			'labels'        => array(
				'name'               => __( 'Proyectos', 'visitazo-core' ),
				'singular_name'      => __( 'Proyecto', 'visitazo-core' ),
				'menu_name'          => __( 'Portafolio', 'visitazo-core' ),
				'add_new'            => __( 'Añadir proyecto', 'visitazo-core' ),
				'add_new_item'       => __( 'Añadir nuevo proyecto', 'visitazo-core' ),
				'edit_item'          => __( 'Editar proyecto', 'visitazo-core' ),
				'new_item'           => __( 'Nuevo proyecto', 'visitazo-core' ),
				'view_item'          => __( 'Ver proyecto', 'visitazo-core' ),
				'search_items'       => __( 'Buscar proyectos', 'visitazo-core' ),
				'not_found'          => __( 'No hay proyectos.', 'visitazo-core' ),
				'not_found_in_trash' => __( 'No hay proyectos en la papelera.', 'visitazo-core' ),
				'all_items'          => __( 'Todos los proyectos', 'visitazo-core' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-gallery',
			'menu_position' => 21,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'proyecto',
				'with_front' => false,
			),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
			'template'      => array(
				array(
					'core/paragraph',
					array( 'placeholder' => __( 'Describe brevemente el proyecto: tipo de propiedad, qué se produjo y para qué canal.', 'visitazo-core' ) ),
				),
				array( 'core/gallery', array( 'linkTo' => 'none' ) ),
			),
		)
	);

	register_taxonomy(
		'vz_categoria',
		'vz_proyecto',
		array(
			'labels'            => array(
				'name'          => __( 'Categorías de proyecto', 'visitazo-core' ),
				'singular_name' => __( 'Categoría de proyecto', 'visitazo-core' ),
				'menu_name'     => __( 'Categorías', 'visitazo-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'categoria-portafolio',
				'with_front' => false,
			),
		)
	);

	$meta = array(
		'_vz_localidad' => 'string',
		'_vz_video_url' => 'string',
		'_vz_demo'      => 'boolean',
	);
	foreach ( $meta as $key => $type ) {
		register_post_meta(
			'vz_proyecto',
			$key,
			array(
				'type'              => $type,
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => '_vz_video_url' === $key ? 'esc_url_raw' : ( 'boolean' === $type ? 'rest_sanitize_boolean' : 'sanitize_text_field' ),
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'vz_register_portfolio' );

/**
 * Categorías iniciales.
 */
function vz_ensure_portfolio_terms() {
	$terms = array(
		'fotografia'     => __( 'Fotografía', 'visitazo-core' ),
		'video'          => __( 'Video', 'visitazo-core' ),
		'dron'           => __( 'Dron', 'visitazo-core' ),
		'redes-sociales' => __( 'Redes sociales', 'visitazo-core' ),
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'vz_categoria' ) ) {
			wp_insert_term( $name, 'vz_categoria', array( 'slug' => $slug ) );
		}
	}
}

/**
 * Caja de datos del proyecto.
 */
function vz_project_metabox() {
	add_meta_box( 'vz_project_data', __( 'Datos del proyecto', 'visitazo-core' ), 'vz_project_metabox_html', 'vz_proyecto', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'vz_project_metabox' );

/**
 * HTML de la caja.
 *
 * @param WP_Post $post Proyecto.
 */
function vz_project_metabox_html( $post ) {
	wp_nonce_field( 'vz_project_save', 'vz_project_nonce' );
	$loc   = get_post_meta( $post->ID, '_vz_localidad', true );
	$video = get_post_meta( $post->ID, '_vz_video_url', true );
	$demo  = (bool) get_post_meta( $post->ID, '_vz_demo', true );
	?>
	<p><label for="vz_localidad"><strong><?php esc_html_e( 'Localidad', 'visitazo-core' ); ?></strong></label><br>
	<input type="text" class="widefat" id="vz_localidad" name="vz_localidad" value="<?php echo esc_attr( $loc ); ?>" placeholder="<?php esc_attr_e( 'Ej. Bucerías', 'visitazo-core' ); ?>"></p>
	<p><label for="vz_video_url"><strong><?php esc_html_e( 'Enlace de video (opcional)', 'visitazo-core' ); ?></strong></label><br>
	<input type="url" class="widefat" id="vz_video_url" name="vz_video_url" value="<?php echo esc_attr( $video ); ?>" placeholder="https://youtu.be/…"><br>
	<span class="description"><?php esc_html_e( 'YouTube, Vimeo o archivo .mp4 de la biblioteca. Se reproduce solo cuando el visitante lo solicita.', 'visitazo-core' ); ?></span></p>
	<p><label><input type="checkbox" name="vz_demo" value="1" <?php checked( $demo ); ?>> <?php esc_html_e( 'Proyecto de demostración (muestra una etiqueta visible «Demostración»)', 'visitazo-core' ); ?></label></p>
	<p class="description"><?php esc_html_e( 'Usa la imagen destacada como portada y añade la galería en el contenido. Las categorías se eligen en el panel «Categorías de proyecto».', 'visitazo-core' ); ?></p>
	<?php
}

/**
 * Guardado de la caja.
 *
 * @param int $post_id ID.
 */
function vz_project_save( $post_id ) {
	if ( ! isset( $_POST['vz_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vz_project_nonce'] ) ), 'vz_project_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_vz_localidad', isset( $_POST['vz_localidad'] ) ? sanitize_text_field( wp_unslash( $_POST['vz_localidad'] ) ) : '' );
	update_post_meta( $post_id, '_vz_video_url', isset( $_POST['vz_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['vz_video_url'] ) ) : '' );
	if ( ! empty( $_POST['vz_demo'] ) ) {
		update_post_meta( $post_id, '_vz_demo', 1 );
	} else {
		delete_post_meta( $post_id, '_vz_demo' );
	}
}
add_action( 'save_post_vz_proyecto', 'vz_project_save' );

/**
 * Columna «Demostración» en el listado.
 *
 * @param array $cols Columnas.
 * @return array
 */
function vz_project_columns( $cols ) {
	$cols['vz_demo'] = __( 'Tipo', 'visitazo-core' );
	return $cols;
}
add_filter( 'manage_vz_proyecto_posts_columns', 'vz_project_columns' );

add_action(
	'manage_vz_proyecto_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'vz_demo' === $col ) {
			echo get_post_meta( $post_id, '_vz_demo', true ) ? '<strong style="color:#B7791F">' . esc_html__( 'Demostración', 'visitazo-core' ) . '</strong>' : esc_html__( 'Real', 'visitazo-core' );
		}
	},
	10,
	2
);

/**
 * Categorías de un proyecto.
 *
 * @param int $post_id ID.
 * @return WP_Term[]
 */
function vz_project_terms( $post_id ) {
	$terms = get_the_terms( $post_id, 'vz_categoria' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * Etiqueta de demostración.
 *
 * @return string
 */
function vz_demo_badge() {
	return '<span class="vz-badge-demo">' . esc_html__( 'Demostración', 'visitazo-core' ) . '</span>';
}

/**
 * [visitazo_portafolio limite="6" filtros="si" titulo="" etiqueta="" boton="no"]
 *
 * Si no hay proyectos publicados, no se imprime nada para los visitantes.
 *
 * @param array $atts Atributos.
 * @return string
 */
function vz_shortcode_portfolio( $atts ) {
	$atts = shortcode_atts(
		array(
			'limite'    => 6,
			'filtros'   => 'si',
			'titulo'    => '',
			'etiqueta'  => '',
			'boton'     => 'no',
			'categoria' => '',
		),
		$atts,
		'visitazo_portafolio'
	);

	$args = array(
		'post_type'      => 'vz_proyecto',
		'post_status'    => 'publish',
		'posts_per_page' => max( -1, (int) $atts['limite'] ),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	);
	if ( $atts['categoria'] ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'vz_categoria',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_key', explode( ',', $atts['categoria'] ) ),
			),
		);
	}
	$q = new WP_Query( $args );

	if ( ! $q->have_posts() ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<div class="vz-admin-note">' . esc_html__( 'Aviso para administradores: la sección de portafolio está oculta para los visitantes porque no hay proyectos publicados. Añade proyectos en Portafolio › Añadir proyecto.', 'visitazo-core' ) . '</div>';
		}
		return '';
	}

	$used_terms = array();
	$has_demo   = false;
	$cards      = '';
	$htag = $atts['titulo'] ? 'h3' : 'h2';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id    = get_the_ID();
		$terms = vz_project_terms( $id );
		$slugs = wp_list_pluck( $terms, 'slug' );
		foreach ( $terms as $t ) {
			$used_terms[ $t->slug ] = vz_t( $t->name );
		}
		$demo     = (bool) get_post_meta( $id, '_vz_demo', true );
		$has_demo = $has_demo || $demo;
		$loc      = get_post_meta( $id, '_vz_localidad', true );
		$video    = get_post_meta( $id, '_vz_video_url', true );
		$img      = has_post_thumbnail( $id )
			? get_the_post_thumbnail( $id, 'visitazo-card', array( 'loading' => 'lazy', 'sizes' => '(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 400px' ) )
			: '<span class="vz-pcard__noimg" aria-hidden="true"></span>';
		$meta     = array_filter( array( $loc, implode( ' · ', array_map( 'vz_t', wp_list_pluck( $terms, 'name' ) ) ) ) );

		$cards .= '<article class="vz-pcard" data-cats="' . esc_attr( implode( ' ', $slugs ) ) . '">';
		$cards .= '<a class="vz-pcard__media" href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">' . $img;
		if ( $video ) {
			$cards .= '<span class="vz-pcard__play"></span>';
		}
		$cards .= '</a>';
		if ( $demo ) {
			$cards .= vz_demo_badge();
		}
		$cards .= '<' . $htag . ' class="vz-pcard__title"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></' . $htag . '>';
		if ( $meta ) {
			$cards .= '<p class="vz-pcard__meta">' . esc_html( implode( ' — ', $meta ) ) . ( $video ? ' <span class="vz-pcard__vlabel">' . esc_html__( '· Incluye video', 'visitazo-core' ) . '</span>' : '' ) . '</p>';
		}
		$cards .= '</article>';
	}
	wp_reset_postdata();

	$uid  = wp_unique_id( 'vz-portfolio-' );
	$html = '<div class="vz-portfolio alignfull" id="' . esc_attr( $uid ) . '"><div class="vz-portfolio__inner">';

	if ( $atts['titulo'] || $atts['etiqueta'] ) {
		$html .= '<div class="vz-portfolio__head">';
		if ( $atts['etiqueta'] ) {
			$html .= '<p class="vz-eyebrow">' . esc_html( vz_t( $atts['etiqueta'] ) ) . '</p>';
		}
		if ( $atts['titulo'] ) {
			$html .= '<h2 class="wp-block-heading">' . esc_html( vz_t( $atts['titulo'] ) ) . '</h2>';
		}
		$html .= '</div>';
	}

	if ( $has_demo ) {
		$html .= '<p class="vz-demo-note">' . esc_html__( 'Los proyectos marcados como «Demostración» usan imágenes ilustrativas y no corresponden a trabajos reales.', 'visitazo-core' ) . '</p>';
	}

	if ( 'si' === $atts['filtros'] && count( $used_terms ) > 1 ) {
		$html .= '<div class="vz-filters" role="group" aria-label="' . esc_attr__( 'Filtrar proyectos por categoría', 'visitazo-core' ) . '">';
		$html .= '<button type="button" class="vz-filter" aria-pressed="true" data-filter="*">' . esc_html__( 'Todos', 'visitazo-core' ) . '</button>';
		$order = array( 'fotografia', 'video', 'dron', 'redes-sociales' );
		uksort(
			$used_terms,
			static function ( $a, $b ) use ( $order ) {
				$ia = array_search( $a, $order, true );
				$ib = array_search( $b, $order, true );
				$ia = false === $ia ? 99 : $ia;
				$ib = false === $ib ? 99 : $ib;
				return $ia - $ib;
			}
		);
		foreach ( $used_terms as $slug => $name ) {
			$html .= '<button type="button" class="vz-filter" aria-pressed="false" data-filter="' . esc_attr( $slug ) . '">' . esc_html( $name ) . '</button>';
		}
		$html .= '</div><p class="screen-reader-text vz-filter-status" aria-live="polite"></p>';
	}

	$html .= '<div class="vz-pgrid">' . $cards . '</div>';

	if ( 'si' === $atts['boton'] ) {
		$page = get_page_by_path( 'portafolio' );
		if ( $page ) {
			$html .= '<div class="wp-block-buttons vz-portfolio__more"><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( get_permalink( vz_translated_id( $page->ID ) ) ) . '">' . esc_html__( 'Ver todo el portafolio', 'visitazo-core' ) . '</a></div></div>';
		}
	}

	$html .= '</div></div>';
	return $html;
}
add_shortcode( 'visitazo_portafolio', 'vz_shortcode_portfolio' );

/**
 * Extrae un reproductor diferido a partir de un enlace.
 *
 * @param string $url    Enlace.
 * @param int    $post_id Proyecto (para el póster).
 * @return string
 */
function vz_video_facade( $url, $post_id ) {
	$url    = esc_url_raw( $url );
	$poster = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'large' ) : '';
	$embed  = '';

	if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		$embed = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0';
	} elseif ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
		$embed = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&dnt=1';
	} elseif ( preg_match( '~\.(mp4|webm|mov)(\?.*)?$~i', $url ) ) {
		return '<div class="vz-video"><video controls preload="none" playsinline' . ( $poster ? ' poster="' . esc_url( $poster ) . '"' : '' ) . '><source src="' . esc_url( $url ) . '">' . esc_html__( 'Tu navegador no puede reproducir este video.', 'visitazo-core' ) . '</video></div>';
	}

	if ( ! $embed ) {
		return '<p><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Ver video del proyecto (se abre en una pestaña nueva)', 'visitazo-core' ) . '</a></p>';
	}

	$style = $poster ? ' style="background-image:url(' . esc_url( $poster ) . ')"' : '';
	return '<div class="vz-video vz-video--facade"' . $style . '><button type="button" class="vz-video__play" data-embed="' . esc_url( $embed ) . '" data-title="' . esc_attr( get_the_title( $post_id ) ) . '"><span class="vz-video__icon" aria-hidden="true"></span><span>' . esc_html__( 'Reproducir video', 'visitazo-core' ) . '</span></button><p class="vz-video__note">' . esc_html__( 'Al reproducir se cargará el reproductor de un servicio externo.', 'visitazo-core' ) . '</p></div>';
}

/**
 * [visitazo_proyecto_meta] — datos en la plantilla de proyecto individual.
 *
 * @return string
 */
function vz_shortcode_project_meta() {
	$id = get_the_ID();
	if ( ! $id || 'vz_proyecto' !== get_post_type( $id ) ) {
		return '';
	}
	$terms = vz_project_terms( $id );
	$loc   = get_post_meta( $id, '_vz_localidad', true );
	$video = get_post_meta( $id, '_vz_video_url', true );
	$demo  = (bool) get_post_meta( $id, '_vz_demo', true );
	$cat   = $terms ? $terms[0]->slug : '';

	$html = '<div class="vz-project-meta" data-vz-portfolio-view="' . esc_attr( $cat ) . '">';
	if ( $demo ) {
		$html .= '<p class="vz-demo-banner">' . vz_demo_badge() . ' ' . esc_html__( 'Proyecto de demostración con imágenes ilustrativas. No corresponde a un trabajo real de VISITAZO.', 'visitazo-core' ) . '</p>';
	}
	$items = array();
	if ( $loc ) {
		$items[] = '<li><span>' . esc_html__( 'Localidad', 'visitazo-core' ) . '</span> ' . esc_html( $loc ) . '</li>';
	}
	if ( $terms ) {
		$links = array();
		foreach ( $terms as $t ) {
			$links[] = esc_html( vz_t( $t->name ) );
		}
		$items[] = '<li><span>' . esc_html__( 'Categoría', 'visitazo-core' ) . '</span> ' . implode( ', ', $links ) . '</li>';
	}
	if ( $items ) {
		$html .= '<ul class="vz-project-meta__list">' . implode( '', $items ) . '</ul>';
	}
	if ( $video ) {
		$html .= vz_video_facade( $video, $id );
	}
	$html .= '</div>';
	return $html;
}
add_shortcode( 'visitazo_proyecto_meta', 'vz_shortcode_project_meta' );
