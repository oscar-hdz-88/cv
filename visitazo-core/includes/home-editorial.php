<?php
/**
 * Inicio editorial (1.3.0): espacios fotográficos administrables.
 *
 * El tema VISITAZO 1.3.0 trae la plantilla «Inicio editorial» con cinco
 * espacios fotográficos (bloques Portada con la clase vz-slot-*). Este módulo
 * coloca en cada uno la imagen elegida en Ajustes › VISITAZO Inicio, con
 * srcset, tamaños y carga optimizada. No escribe en el contenido de ninguna
 * página ni en la Biblioteca de medios: solo guarda los IDs elegidos en la
 * opción «visitazo_home_editorial».
 *
 * Hero sin imagen elegida: imagen destacada de la página y, si no hay, la
 * imagen del primer bloque Portada o Imagen del contenido guardado de la
 * página (así se conserva la fotografía publicada sin volver a subirla).
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Espacios disponibles: clave => [etiqueta, recomendación, atributo sizes].
 *
 * @return array
 */
function vz_home_slots() {
	return array(
		'hero'       => array( __( 'Hero (fotografía principal)', 'visitazo-core' ), __( 'Horizontal, de 2000 px de ancho o más.', 'visitazo-core' ), '100vw' ),
		'fotografia' => array( __( 'Servicio: Fotografía', 'visitazo-core' ), __( 'Vertical u horizontal, mínimo 1200 px de lado menor.', 'visitazo-core' ), '(min-width: 1025px) 400px, (min-width: 641px) 33vw, 100vw' ),
		'video'      => array( __( 'Servicio: Video', 'visitazo-core' ), __( 'Fotograma o foto de producción, mínimo 1200 px de lado menor.', 'visitazo-core' ), '(min-width: 1025px) 400px, (min-width: 641px) 33vw, 100vw' ),
		'dron'       => array( __( 'Servicio: Dron', 'visitazo-core' ), __( 'Toma aérea, mínimo 1200 px de lado menor.', 'visitazo-core' ), '(min-width: 1025px) 400px, (min-width: 641px) 33vw, 100vw' ),
		'detalle'    => array( __( 'Por qué VISITAZO: detalle', 'visitazo-core' ), __( 'Detalle arquitectónico, vertical, mínimo 1200 px de ancho.', 'visitazo-core' ), '(min-width: 1025px) 520px, (min-width: 641px) 50vw, 100vw' ),
	);
}

/**
 * Encuadres disponibles (object-position).
 *
 * @return array
 */
function vz_home_positions() {
	return array(
		'center' => __( 'Centro', 'visitazo-core' ),
		'top'    => __( 'Arriba', 'visitazo-core' ),
		'bottom' => __( 'Abajo', 'visitazo-core' ),
		'left'   => __( 'Izquierda', 'visitazo-core' ),
		'right'  => __( 'Derecha', 'visitazo-core' ),
	);
}

/**
 * Ajustes guardados, con valores por defecto.
 *
 * @return array
 */
function vz_home_settings() {
	$saved = get_option( 'visitazo_home_editorial', array() );
	$out   = array();
	foreach ( array_keys( vz_home_slots() ) as $slot ) {
		$out[ $slot ]          = isset( $saved[ $slot ] ) ? absint( $saved[ $slot ] ) : 0;
		$out[ $slot . '_pos' ] = isset( $saved[ $slot . '_pos' ] ) && isset( vz_home_positions()[ $saved[ $slot . '_pos' ] ] ) ? $saved[ $slot . '_pos' ] : 'center';
	}
	$out['hero_panel'] = isset( $saved['hero_panel'] ) && 'right' === $saved['hero_panel'] ? 'right' : 'left';
	return $out;
}

/**
 * Primera imagen de un bloque Portada o Imagen dentro de unos bloques.
 *
 * @param array $blocks Bloques analizados.
 * @return int ID de adjunto o 0.
 */
function vz_home_first_block_image( $blocks ) {
	foreach ( $blocks as $b ) {
		if ( in_array( $b['blockName'], array( 'core/cover', 'core/image' ), true ) && ! empty( $b['attrs']['id'] ) && wp_attachment_is_image( (int) $b['attrs']['id'] ) ) {
			return (int) $b['attrs']['id'];
		}
		if ( ! empty( $b['innerBlocks'] ) ) {
			$id = vz_home_first_block_image( $b['innerBlocks'] );
			if ( $id ) {
				return $id;
			}
		}
	}
	return 0;
}

/**
 * Imagen del hero cuando no se eligió ninguna: destacada o del contenido.
 *
 * @param int $post_id Página.
 * @return int
 */
function vz_home_hero_fallback( $post_id ) {
	if ( ! $post_id ) {
		return 0;
	}
	$thumb = (int) get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		return $thumb;
	}
	return vz_home_first_block_image( parse_blocks( (string) get_post_field( 'post_content', $post_id ) ) );
}

/**
 * Adjunto que corresponde a un espacio en la página actual.
 *
 * @param string $slot    Espacio.
 * @param int    $post_id Página que se muestra.
 * @return int
 */
function vz_home_slot_image( $slot, $post_id = 0 ) {
	$s  = vz_home_settings();
	$id = isset( $s[ $slot ] ) ? (int) $s[ $slot ] : 0;
	if ( ! $id && 'hero' === $slot ) {
		$id = vz_home_hero_fallback( $post_id );
		if ( ! $id && function_exists( 'pll_get_post' ) && $post_id ) {
			// Home (EN) sin foto propia: la de la página en el idioma predeterminado.
			$def = pll_get_post( $post_id, pll_default_language() );
			if ( $def && (int) $def !== (int) $post_id ) {
				$id = vz_home_hero_fallback( (int) $def );
			}
		}
	}
	if ( $id && function_exists( 'pll_get_post' ) && pll_is_translated_post_type( 'attachment' ) ) {
		// Con traducción de medios activa en Polylang: texto alternativo del idioma actual.
		$tr = pll_get_post( $id );
		if ( $tr ) {
			$id = (int) $tr;
		}
	}
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * Coloca la imagen en los bloques Portada vz-slot-* de la plantilla.
 * Si alguien eligió una imagen directamente en el bloque (Editor del sitio),
 * se respeta y no se toca.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function vz_home_render_cover( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'vz-slot-' ) || ! empty( $block['attrs']['url'] ) || ! preg_match( '/vz-slot-([a-z]+)/', $class, $m ) ) {
		return $html;
	}
	$slot  = $m[1];
	$slots = vz_home_slots();
	if ( ! isset( $slots[ $slot ] ) ) {
		return $html;
	}
	$id = vz_home_slot_image( $slot, (int) get_queried_object_id() );
	if ( ! $id ) {
		return $html;
	}
	$s     = vz_home_settings();
	$pos   = isset( $s[ $slot . '_pos' ] ) ? $s[ $slot . '_pos' ] : 'center';
	$attrs = array(
		'class'    => 'wp-block-cover__image-background wp-image-' . $id,
		'sizes'    => $slots[ $slot ][2],
		'decoding' => 'async',
		'style'    => 'object-position:' . $pos,
	);
	if ( 'hero' === $slot ) {
		$attrs['loading']       = false;
		$attrs['fetchpriority'] = 'high';
		$meta                   = wp_get_attachment_metadata( $id );
		if ( ! empty( $meta['width'] ) ) {
			$GLOBALS['vz_home_hero_width'] = (int) $meta['width'];
		}
	} else {
		$attrs['loading'] = 'lazy';
	}
	$img = wp_get_attachment_image( $id, 'full', false, $attrs );
	if ( ! $img ) {
		return $html;
	}
	// Después de la capa de color, antes del contenedor interno.
	$html = preg_replace( '/(<span[^>]*wp-block-cover__background[^>]*><\/span>)/', '$1' . $img, $html, 1, $count );
	if ( ! $count ) {
		return $html;
	}
	return preg_replace( '/class="wp-block-cover /', 'class="wp-block-cover has-photo ', $html, 1 );
}
add_filter( 'render_block_core/cover', 'vz_home_render_cover', 10, 2 );

/**
 * En escritorio el hero no se estira más allá del ancho real de la foto.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function vz_home_render_hero_group( $html, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( ! preg_match( '/(^|\s)vz-home-hero(\s|$)/', $class ) ) {
		return $html;
	}
	if ( 'right' === vz_home_settings()['hero_panel'] ) {
		$html = preg_replace( '/class="([^"]*\bvz-home-hero\b)/', 'class="$1 vz-home-hero--right', $html, 1 );
	}
	if ( empty( $GLOBALS['vz_home_hero_width'] ) ) {
		return $html;
	}
	$w = (int) $GLOBALS['vz_home_hero_width'];
	unset( $GLOBALS['vz_home_hero_width'] );
	return preg_replace( '/^(\s*<div\b)/', '$1 style="--vz-hero-max:' . $w . 'px"', $html, 1 );
}
add_filter( 'render_block_core/group', 'vz_home_render_hero_group', 10, 2 );

/* ---------- Administración: Ajustes › VISITAZO Inicio ---------- */

add_action(
	'admin_menu',
	static function () {
		add_options_page(
			__( 'VISITAZO: Inicio editorial', 'visitazo-core' ),
			__( 'VISITAZO Inicio', 'visitazo-core' ),
			'manage_options',
			'visitazo-inicio',
			'vz_home_admin_page'
		);
	}
);

add_action(
	'admin_init',
	static function () {
		register_setting(
			'visitazo_home_editorial',
			'visitazo_home_editorial',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'vz_home_sanitize',
				'default'           => array(),
			)
		);
	}
);

/**
 * Valida los IDs (solo imágenes existentes) y los encuadres.
 *
 * @param mixed $in Datos enviados.
 * @return array
 */
function vz_home_sanitize( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array();
	foreach ( array_keys( vz_home_slots() ) as $slot ) {
		$id                    = isset( $in[ $slot ] ) ? absint( $in[ $slot ] ) : 0;
		$out[ $slot ]          = ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
		$pos                   = isset( $in[ $slot . '_pos' ] ) ? sanitize_key( $in[ $slot . '_pos' ] ) : 'center';
		$out[ $slot . '_pos' ] = isset( vz_home_positions()[ $pos ] ) ? $pos : 'center';
	}
	$out['hero_panel'] = isset( $in['hero_panel'] ) && 'right' === $in['hero_panel'] ? 'right' : 'left';
	return $out;
}

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( 'settings_page_visitazo-inicio' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'visitazo-admin-media', VISITAZO_CORE_URL . 'assets/js/admin-media.js', array( 'jquery' ), VISITAZO_CORE_VERSION, true );
		wp_localize_script(
			'visitazo-admin-media',
			'vzMedia',
			array(
				'title'  => __( 'Elegir fotografía', 'visitazo-core' ),
				'button' => __( 'Usar esta fotografía', 'visitazo-core' ),
			)
		);
	}
);

/**
 * Página de ajustes.
 */
function vz_home_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s        = vz_home_settings();
	$front    = (int) get_option( 'page_on_front' );
	$fallback = vz_home_hero_fallback( $front );
	$active   = $front && 'page-home-editorial' === get_page_template_slug( $front );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'VISITAZO: Inicio editorial', 'visitazo-core' ); ?></h1>
		<p><?php esc_html_e( 'Fotografías de la plantilla «Inicio editorial». Se eligen de la Biblioteca de medios; aquí solo se guarda qué imagen va en cada espacio. Sin imagen, el espacio muestra el símbolo VZ sobre petróleo.', 'visitazo-core' ); ?></p>
		<p>
			<?php if ( $active ) : ?>
				<strong><?php esc_html_e( 'La página de inicio usa la plantilla «Inicio editorial».', 'visitazo-core' ); ?></strong>
			<?php else : ?>
				<?php esc_html_e( 'La página de inicio todavía no usa la plantilla «Inicio editorial». Para activarla: Páginas › Inicio › panel derecho › Plantilla › «Inicio editorial» › Guardar (y lo mismo en Home).', 'visitazo-core' ); ?>
			<?php endif; ?>
		</p>
		<p class="description"><?php esc_html_e( 'Las fotografías de banco con licencia comercial pueden usarse como ambientación editorial, nunca como portafolio, casos de éxito ni trabajos atribuidos a VISITAZO.', 'visitazo-core' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'visitazo_home_editorial' ); ?>
			<table class="form-table" role="presentation">
				<?php
				foreach ( vz_home_slots() as $slot => $def ) :
					$id   = $s[ $slot ];
					$prev = $id ? wp_get_attachment_image( $id, 'medium', false, array( 'style' => 'max-width:240px;height:auto;display:block' ) ) : '';
					?>
					<tr>
						<th scope="row"><?php echo esc_html( $def[0] ); ?></th>
						<td>
							<div class="vz-media" data-slot="<?php echo esc_attr( $slot ); ?>">
								<input type="hidden" name="visitazo_home_editorial[<?php echo esc_attr( $slot ); ?>]" value="<?php echo esc_attr( $id ); ?>" class="vz-media__id">
								<div class="vz-media__preview"><?php echo $prev; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
								<p>
									<button type="button" class="button vz-media__choose"><?php esc_html_e( 'Elegir de la Biblioteca', 'visitazo-core' ); ?></button>
									<button type="button" class="button-link-delete vz-media__clear"<?php echo $id ? '' : ' hidden'; ?>><?php esc_html_e( 'Quitar', 'visitazo-core' ); ?></button>
								</p>
								<p>
									<label><?php esc_html_e( 'Encuadre', 'visitazo-core' ); ?>
										<select name="visitazo_home_editorial[<?php echo esc_attr( $slot ); ?>_pos]">
											<?php foreach ( vz_home_positions() as $k => $label ) : ?>
												<option value="<?php echo esc_attr( $k ); ?>"<?php selected( $s[ $slot . '_pos' ], $k ); ?>><?php echo esc_html( $label ); ?></option>
											<?php endforeach; ?>
										</select>
									</label>
								</p>
								<p class="description"><?php echo esc_html( $def[1] ); ?>
									<?php
									if ( 'hero' === $slot && ! $id ) {
										if ( $fallback ) {
											$meta = wp_get_attachment_metadata( $fallback );
											/* translators: 1: ID del medio, 2: ancho, 3: alto */
											printf( ' ' . esc_html__( 'Sin elegir: se usa la fotografía ya publicada en Inicio (medio %1$d, %2$d × %3$d px).', 'visitazo-core' ), (int) $fallback, (int) ( $meta['width'] ?? 0 ), (int) ( $meta['height'] ?? 0 ) );
										} else {
											echo ' ' . esc_html__( 'Sin elegir y sin fotografía en Inicio: se muestra el símbolo VZ.', 'visitazo-core' );
										}
									}
									?>
								</p>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Panel azul del hero (escritorio)', 'visitazo-core' ); ?></th>
					<td>
						<select name="visitazo_home_editorial[hero_panel]">
							<option value="left"<?php selected( $s['hero_panel'], 'left' ); ?>><?php esc_html_e( 'Abajo a la izquierda', 'visitazo-core' ); ?></option>
							<option value="right"<?php selected( $s['hero_panel'], 'right' ); ?>><?php esc_html_e( 'Abajo a la derecha', 'visitazo-core' ); ?></option>
						</select>
						<p class="description"><?php esc_html_e( 'Elige el lado que no tape lo más importante de la foto (por ejemplo, la vista al mar). En tablet y móvil el panel va debajo de la foto.', 'visitazo-core' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
