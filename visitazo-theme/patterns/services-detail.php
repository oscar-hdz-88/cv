<?php
/**
 * Title: Servicios (detalle por módulo)
 * Slug: visitazo/services-detail
 * Categories: visitazo, services
 * Keywords: servicios, detalle, entregables
 * Description: Un módulo editable por servicio: descripción, beneficios, propiedades, entregables, formatos, aplicaciones y botón de cotización. Fase 1 (principales) y Fase 2 (complementarios).
 * Viewport Width: 1400
 */

$visitazo_core = array(
	array(
		'slug'    => 'fotografia',
		'name'    => __( 'Fotografía inmobiliaria profesional', 'visitazo' ),
		'desc'    => __( 'Interiores y exteriores con perspectiva corregida y luz natural, listos para portal, ficha y redes.', 'visitazo' ),
		'benefit' => __( 'Las primeras fotos de una ficha deciden si alguien sigue viendo. Producimos una serie completa y consistente para presentar la propiedad con claridad.', 'visitazo' ),
		'props'   => __( 'Casas, departamentos, villas, desarrollos, terrenos y rentas vacacionales.', 'visitazo' ),
		'deliv'   => array( __( 'Serie de fotografías editadas', 'visitazo' ), __( 'Fachada, áreas sociales, cocina, recámaras, terraza o vista y amenidades', 'visitazo' ), __( 'Tomas de crepúsculo cuando la propiedad lo amerita', 'visitazo' ) ),
		'format'  => __( 'Alta resolución para impresión y versiones optimizadas para web y portales.', 'visitazo' ),
		'apps'    => __( 'Portales inmobiliarios · Fichas · Sitio web · Redes · Plataformas de renta', 'visitazo' ),
	),
	array(
		'slug'    => 'video',
		'name'    => __( 'Video cinematográfico inmobiliario', 'visitazo' ),
		'desc'    => __( 'Video horizontal que recorre la propiedad con movimientos lentos y continuos, de la llegada al cierre con la vista.', 'visitazo' ),
		'benefit' => __( 'Muestra cómo se conectan los espacios y cómo se vive la propiedad, algo que la fotografía sola no transmite.', 'visitazo' ),
		'props'   => __( 'Propiedades residenciales, villas, desarrollos y amenidades.', 'visitazo' ),
		'deliv'   => array( __( 'Video horizontal editado', 'visitazo' ), __( 'Versión corta para anuncios y redes', 'visitazo' ), __( 'Música con licencia comercial', 'visitazo' ) ),
		'format'  => __( '16:9 en alta definición; versión corta adaptada al canal.', 'visitazo' ),
		'apps'    => __( 'Sitio web · YouTube · Presentaciones · Seguimiento de prospectos', 'visitazo' ),
	),
	array(
		'slug'    => 'dron',
		'name'    => __( 'Fotografía y video con dron', 'visitazo' ),
		'desc'    => __( 'Tomas aéreas que muestran la propiedad en su contexto: mar, montaña, accesos y cercanía a servicios.', 'visitazo' ),
		'benefit' => __( 'Responde una de las primeras preguntas del comprador: dónde está y qué hay alrededor.', 'visitazo' ),
		'props'   => __( 'Desarrollos, terrenos, villas y propiedades con vista o entorno relevante.', 'visitazo' ),
		'deliv'   => array( __( 'Fotografías aéreas editadas', 'visitazo' ), __( 'Clips de video aéreo', 'visitazo' ), __( 'Tomas a distintas alturas: propiedad, contexto y ubicación', 'visitazo' ) ),
		'format'  => __( 'Fotografía en alta resolución y clips 16:9 o verticales.', 'visitazo' ),
		'apps'    => __( 'Ubicación · Avance de obra · Fichas · Anuncios', 'visitazo' ),
		'note'    => __( 'Cada vuelo se confirma según permisos, condiciones del lugar y clima.', 'visitazo' ),
	),
	array(
		'slug'    => 'recorridos',
		'name'    => __( 'Recorridos audiovisuales', 'visitazo' ),
		'desc'    => __( 'Recorrido continuo por los espacios en orden lógico, pensado para quien todavía no puede visitar la propiedad.', 'visitazo' ),
		'benefit' => __( 'Ayuda a compradores nacionales y extranjeros a entender la distribución antes de agendar una visita.', 'visitazo' ),
		'props'   => __( 'Departamentos, casas, preventas con unidad muestra y rentas.', 'visitazo' ),
		'deliv'   => array( __( 'Recorrido en video editado', 'visitazo' ), __( 'Versión para compartir por WhatsApp', 'visitazo' ) ),
		'format'  => __( 'Horizontal y vertical según el canal.', 'visitazo' ),
		'apps'    => __( 'Fichas · WhatsApp · Correo a prospectos · Sitio web', 'visitazo' ),
	),
);

$visitazo_more = array(
	array( 'reels', __( 'Reels y videos verticales', 'visitazo' ), __( 'Cortes verticales de 15 a 45 segundos que salen de la misma producción.', 'visitazo' ) ),
	array( 'redes', __( 'Contenido para redes sociales', 'visitazo' ), __( 'Piezas para Instagram, Facebook y TikTok con la presentación de cada propiedad.', 'visitazo' ) ),
	array( 'fichas', __( 'Fichas digitales de propiedades', 'visitazo' ), __( 'Presentación digital de la propiedad para compartir con prospectos.', 'visitazo' ) ),
	array( 'materiales', __( 'Materiales digitales para comercialización', 'visitazo' ), __( 'Piezas digitales de apoyo para la comercialización de la propiedad.', 'visitazo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><?php foreach ( $visitazo_core as $visitazo_s ) : ?><!-- wp:group {"anchor":"<?php echo esc_attr( $visitazo_s['slug'] ); ?>","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="<?php echo esc_attr( $visitazo_s['slug'] ); ?>" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $visitazo_s['name'] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-lead"} -->
<p class="vz-lead"><?php echo esc_html( $visitazo_s['desc'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_s['benefit'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=<?php echo esc_attr( $visitazo_s['slug'] ); ?>"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"vz-service__facts"} -->
<div class="wp-block-column vz-service__facts"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Tipos de propiedad', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_s['props'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Entregables posibles', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><?php foreach ( $visitazo_s['deliv'] as $visitazo_d ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $visitazo_d ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Formatos de entrega', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_s['format'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Aplicaciones comerciales', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php echo esc_html( $visitazo_s['apps'] ); ?></p>
<!-- /wp:paragraph --><?php if ( ! empty( $visitazo_s['note'] ) ) : ?>

<!-- wp:paragraph {"className":"vz-note"} -->
<p class="vz-note"><?php echo esc_html( $visitazo_s['note'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<?php endforeach; ?><!-- wp:group {"anchor":"complementarios","align":"wide","className":"vz-service vz-service--more","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="complementarios" class="wp-block-group alignwide vz-service vz-service--more" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Servicios complementarios', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Contenido comercial a partir de la misma producción.', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Disponibles según la agenda y el alcance de cada proyecto. Pregúntanos al cotizar.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"vz-benefits","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group vz-benefits" style="margin-top:var(--wp--preset--spacing--50)"><?php foreach ( $visitazo_more as $visitazo_m ) : ?><!-- wp:group {"anchor":"<?php echo esc_attr( $visitazo_m[0] ); ?>","layout":{"type":"default"}} -->
<div id="<?php echo esc_attr( $visitazo_m[0] ); ?>" class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $visitazo_m[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_m[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"wide","className":"vz-note"} -->
<p class="alignwide vz-note"><?php esc_html_e( 'Los entregables son orientativos. Alcance, cantidades, tiempos y condiciones se confirman en cada cotización según la propiedad y el proyecto.', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
