<?php
/**
 * SEO local: título y descripción por página, robots, Open Graph,
 * datos estructurados y ajustes del sitemap nativo.
 *
 * Si se detecta un plugin SEO conocido (Yoast, Rank Math, SEOPress,
 * All in One SEO), las salidas de metadatos se desactivan para no duplicar.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿Hay otro plugin SEO activo?
 *
 * @return bool
 */
function vz_other_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * ¿Debe actuar el módulo SEO?
 *
 * @return bool
 */
function vz_seo_active() {
	return vz_opt( 'seo_enable' ) && ! vz_other_seo_plugin();
}

/**
 * Tipos de contenido con caja SEO.
 *
 * @return string[]
 */
function vz_seo_post_types() {
	return array( 'page', 'post', 'vz_proyecto' );
}

add_action(
	'init',
	static function () {
		foreach ( vz_seo_post_types() as $pt ) {
			foreach ( array( '_vz_seo_title', '_vz_seo_desc' ) as $key ) {
				register_post_meta(
					$pt,
					$key,
					array(
						'type'              => 'string',
						'single'            => true,
						'show_in_rest'      => true,
						'sanitize_callback' => 'sanitize_text_field',
						'auth_callback'     => static function () {
							return current_user_can( 'edit_posts' );
						},
					)
				);
			}
			register_post_meta(
				$pt,
				'_vz_noindex',
				array(
					'type'          => 'boolean',
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
);

/**
 * Caja SEO.
 */
add_action(
	'add_meta_boxes',
	static function () {
		if ( ! vz_seo_active() ) {
			return;
		}
		foreach ( vz_seo_post_types() as $pt ) {
			add_meta_box( 'vz_seo', __( 'SEO (VISITAZO)', 'visitazo-core' ), 'vz_seo_metabox_html', $pt, 'normal', 'default' );
		}
	}
);

/**
 * HTML de la caja SEO.
 *
 * @param WP_Post $post Entrada.
 */
function vz_seo_metabox_html( $post ) {
	wp_nonce_field( 'vz_seo_save', 'vz_seo_nonce' );
	$title = get_post_meta( $post->ID, '_vz_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_vz_seo_desc', true );
	$noidx = (bool) get_post_meta( $post->ID, '_vz_noindex', true );
	?>
	<p><label for="vz_seo_title"><strong><?php esc_html_e( 'Título para buscadores', 'visitazo-core' ); ?></strong></label>
	<input type="text" class="widefat" id="vz_seo_title" name="vz_seo_title" maxlength="70" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php echo esc_attr( get_the_title( $post ) . ' | ' . get_bloginfo( 'name' ) ); ?>">
	<span class="description"><?php esc_html_e( 'Recomendado: 50–60 caracteres. Vacío = título de la página + nombre del sitio.', 'visitazo-core' ); ?></span></p>
	<p><label for="vz_seo_desc"><strong><?php esc_html_e( 'Metadescripción', 'visitazo-core' ); ?></strong></label>
	<textarea class="widefat" id="vz_seo_desc" name="vz_seo_desc" rows="3" maxlength="170"><?php echo esc_textarea( $desc ); ?></textarea>
	<span class="description"><?php esc_html_e( 'Recomendado: 120–160 caracteres. Se usa también para Open Graph.', 'visitazo-core' ); ?></span></p>
	<p><label><input type="checkbox" name="vz_noindex" value="1" <?php checked( $noidx ); ?>> <?php esc_html_e( 'No indexar esta página (noindex) y excluirla del sitemap', 'visitazo-core' ); ?></label></p>
	<?php
}

add_action(
	'save_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['vz_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vz_seo_nonce'] ) ), 'vz_seo_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_vz_seo_title', isset( $_POST['vz_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['vz_seo_title'] ) ) : '' );
		update_post_meta( $post_id, '_vz_seo_desc', isset( $_POST['vz_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vz_seo_desc'] ) ) : '' );
		if ( ! empty( $_POST['vz_noindex'] ) ) {
			update_post_meta( $post_id, '_vz_noindex', 1 );
		} else {
			delete_post_meta( $post_id, '_vz_noindex' );
		}
	}
);

/**
 * ID de la entrada actual relevante para SEO.
 *
 * @return int
 */
function vz_seo_current_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}
	return 0;
}

/**
 * Título del documento.
 */
add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		if ( ! vz_seo_active() ) {
			return $title;
		}
		$id     = vz_seo_current_id();
		$custom = $id ? get_post_meta( $id, '_vz_seo_title', true ) : '';
		return $custom ? $custom : $title;
	},
	20
);

/**
 * Descripción para la página actual.
 *
 * @return string
 */
function vz_seo_description() {
	$id   = vz_seo_current_id();
	$desc = $id ? get_post_meta( $id, '_vz_seo_desc', true ) : '';
	if ( ! $desc && $id && has_excerpt( $id ) ) {
		$desc = get_the_excerpt( $id );
	}
	if ( ! $desc && ( is_front_page() || ! $id ) ) {
		$desc = vz_t( (string) vz_opt( 'business_desc' ) );
	}
	return trim( wp_strip_all_tags( (string) $desc ) );
}

/**
 * Robots: noindex por página.
 */
add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( ! vz_seo_active() ) {
			return $robots;
		}
		$id = vz_seo_current_id();
		if ( ( $id && get_post_meta( $id, '_vz_noindex', true ) ) || is_search() || is_404() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/**
 * Imagen para compartir.
 *
 * @return array|null [url, width, height]
 */
function vz_seo_image() {
	$id = vz_seo_current_id();
	if ( $id && has_post_thumbnail( $id ) ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'large' );
		if ( $src ) {
			return $src;
		}
	}
	$default = (int) vz_opt( 'og_image_id' );
	if ( $default ) {
		$src = wp_get_attachment_image_src( $default, 'large' );
		if ( $src ) {
			return $src;
		}
	}
	$theme_og = get_theme_file_path( 'assets/img/og-default.jpg' );
	if ( file_exists( $theme_og ) ) {
		return array( get_theme_file_uri( 'assets/img/og-default.jpg' ), 1200, 630 );
	}
	return null;
}

/**
 * Metadescripción, Open Graph y tarjeta de X/Twitter.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! vz_seo_active() ) {
			return;
		}
		$desc  = vz_seo_description();
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
		$img   = vz_seo_image();

		echo "\n<!-- VISITAZO SEO -->\n";
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( array( 'post', 'vz_proyecto' ) ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $desc ) {
			echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		if ( $url ) {
			echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		}
		if ( $img ) {
			echo '<meta property="og:image" content="' . esc_url( $img[0] ) . '">' . "\n";
			if ( ! empty( $img[1] ) ) {
				echo '<meta property="og:image:width" content="' . (int) $img[1] . '">' . "\n";
				echo '<meta property="og:image:height" content="' . (int) $img[2] . '">' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="' . ( $img ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	},
	2
);

/**
 * Datos estructurados (JSON-LD) con información configurada; nunca
 * dirección, coordenadas ni valoraciones inventadas.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! vz_opt( 'schema_enable' ) || vz_other_seo_plugin() ) {
			return;
		}
		$s    = vz_settings();
		$home = home_url( '/' );

		$business = array(
			'@type'       => 'ProfessionalService',
			'@id'         => $home . '#negocio',
			'name'        => $s['business_name'] ? $s['business_name'] : get_bloginfo( 'name' ),
			'url'         => $home,
			'description' => vz_t( $s['business_desc'] ),
		);
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$logo = wp_get_attachment_image_url( $logo_id, 'full' );
			if ( $logo ) {
				$business['logo']  = $logo;
				$business['image'] = $logo;
			}
		}
		if ( is_email( $s['public_email'] ) ) {
			$business['email'] = $s['public_email'];
		}
		$phone = vz_normalize_phone( $s['public_phone'] );
		if ( strlen( preg_replace( '/\D/', '', $phone ) ) >= 10 ) {
			$business['telephone'] = $phone;
		}
		$areas = vz_areas();
		if ( $areas ) {
			$business['areaServed'] = array_map(
				static function ( $a ) {
					return array(
						'@type' => 'Place',
						'name'  => $a,
					);
				},
				$areas
			);
		}
		$same = array_values( array_filter( array( $s['instagram'], $s['facebook'], $s['tiktok'], $s['youtube'] ) ) );
		if ( $same ) {
			$business['sameAs'] = array_map( 'esc_url_raw', $same );
		}
		$offers = array();
		foreach ( vz_services() as $slug => $label ) {
			if ( 'varios' === $slug ) {
				continue;
			}
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type'    => 'Service',
					'name'     => $label,
					'provider' => array( '@id' => $home . '#negocio' ),
				),
			);
		}
		if ( $offers ) {
			$business['hasOfferCatalog'] = array(
				'@type'           => 'OfferCatalog',
				'name'            => __( 'Servicios', 'visitazo-core' ),
				'itemListElement' => $offers,
			);
		}

		$graph = array(
			$business,
			array(
				'@type'      => 'WebSite',
				'@id'        => $home . '#sitio',
				'url'        => $home,
				'name'       => get_bloginfo( 'name' ),
				'inLanguage' => str_replace( '_', '-', get_locale() ),
				'publisher'  => array( '@id' => $home . '#negocio' ),
			),
		);

		/**
		 * Permite ajustar el grafo de datos estructurados.
		 */
		$graph = apply_filters( 'visitazo_schema_graph', $graph );

		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . "</script>\n";
	},
	3
);

/**
 * Sitemap nativo: excluir páginas con noindex y el sitemap de usuarios
 * (evita exponer nombres de usuario).
 */
add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => '_vz_noindex',
				'compare' => 'NOT EXISTS',
			),
		);
		return $args;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
