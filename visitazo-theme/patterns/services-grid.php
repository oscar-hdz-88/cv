<?php
/**
 * Title: Servicios (retícula)
 * Slug: visitazo/services-grid
 * Categories: visitazo, services
 * Keywords: servicios, tarjetas
 * Description: Servicios disponibles (Fase 1 y Fase 2 del Brand Book) con qué incluye, para quién y su uso comercial.
 * Viewport Width: 1400
 */

$visitazo_services = array(
	array(
		'slug' => 'fotografia',
		'num'  => '01',
		'name' => __( 'Fotografía', 'visitazo' ),
		'what' => __( 'Interiores y exteriores con perspectiva corregida y luz natural.', 'visitazo' ),
		'who'  => __( 'Para inmobiliarias, asesores y administradores de propiedades.', 'visitazo' ),
		'use'  => __( 'Portales · Fichas · Redes', 'visitazo' ),
	),
	array(
		'slug' => 'video',
		'num'  => '02',
		'name' => __( 'Video', 'visitazo' ),
		'what' => __( 'Video cinematográfico que presenta la propiedad en un orden lógico, de la llegada a la vista.', 'visitazo' ),
		'who'  => __( 'Para propiedades que necesitan mostrar cómo se vive el espacio.', 'visitazo' ),
		'use'  => __( 'Sitio web · YouTube · Presentaciones', 'visitazo' ),
	),
	array(
		'slug' => 'dron',
		'num'  => '03',
		'name' => __( 'Dron', 'visitazo' ),
		'what' => __( 'Fotografía y video aéreo para mostrar ubicación, contexto y cercanía al mar.', 'visitazo' ),
		'who'  => __( 'Para desarrollos, terrenos y propiedades con vista o entorno relevante.', 'visitazo' ),
		'use'  => __( 'Ubicación · Contexto · Avance de obra', 'visitazo' ),
	),
	array(
		'slug' => 'recorridos',
		'num'  => '04',
		'name' => __( 'Recorridos audiovisuales', 'visitazo' ),
		'what' => __( 'Recorrido continuo por los espacios para quien todavía no puede visitar la propiedad.', 'visitazo' ),
		'who'  => __( 'Para compradores nacionales y extranjeros que deciden a distancia.', 'visitazo' ),
		'use'  => __( 'Fichas · Seguimiento de prospectos · WhatsApp', 'visitazo' ),
	),
	array(
		'slug' => 'redes',
		'num'  => '05',
		'name' => __( 'Contenido para redes', 'visitazo' ),
		'what' => __( 'Reels y videos verticales que salen de la misma producción, según disponibilidad.', 'visitazo' ),
		'who'  => __( 'Para asesores y marcas inmobiliarias activas en Instagram, Facebook y TikTok.', 'visitazo' ),
		'use'  => __( 'Reels · Historias · Estados de WhatsApp', 'visitazo' ),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Servicios', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Producción audiovisual pensada para presentar y comercializar propiedades.', 'visitazo' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"vz-svc-grid","style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group alignwide vz-svc-grid" style="margin-top:var(--wp--preset--spacing--50)"><?php foreach ( $visitazo_services as $visitazo_s ) : ?><!-- wp:group {"className":"vz-svc vz-svc--<?php echo esc_attr( $visitazo_s['slug'] ); ?>","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--<?php echo esc_attr( $visitazo_s['slug'] ); ?>"><!-- wp:paragraph {"className":"vz-svc__num"} -->
<p class="vz-svc__num"><?php echo esc_html( $visitazo_s['num'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $visitazo_s['name'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_s['what'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-svc__who"} -->
<p class="vz-svc__who"><?php echo esc_html( $visitazo_s['who'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php echo esc_html( $visitazo_s['use'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#<?php echo esc_attr( $visitazo_s['slug'] ); ?>"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?><!-- wp:group {"className":"vz-svc vz-svc--cta","backgroundColor":"deep","textColor":"ivory","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--cta has-ivory-color has-deep-background-color has-text-color has-background"><!-- wp:heading {"level":3,"textColor":"ivory"} -->
<h3 class="wp-block-heading has-ivory-color has-text-color"><?php esc_html_e( '¿Necesitas una combinación?', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Planeamos una sola producción para obtener fotografía, video horizontal, vertical y tomas aéreas.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"vz-btn-light"} -->
<div class="wp-block-button vz-btn-light"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
