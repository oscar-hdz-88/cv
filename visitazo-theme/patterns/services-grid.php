<?php
/**
 * Title: Servicios (retícula)
 * Slug: visitazo/services-grid
 * Categories: visitazo, services
 * Keywords: servicios, tarjetas
 * Description: Cinco servicios y una celda de contacto en retícula de líneas.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"900px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Servicios', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo wp_kses( __( 'Material para <em>tu próxima publicación.</em>', 'visitazo' ), array( 'em' => array() ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"vz-svc-grid","style":{"spacing":{"blockGap":"0","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"19rem"}} -->
<div class="wp-block-group alignwide vz-svc-grid" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"vz-svc vz-svc--foto","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--foto" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Fotografía inmobiliaria', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fotos de cada espacio, desde la sala y la terraza hasta las áreas comunes. Listas para tu ficha y los portales inmobiliarios.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#fotografia"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php esc_html_e( 'Portales · Fichas · Catálogos', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-svc vz-svc--video","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--video" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Video y recorridos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Un recorrido para que tus clientes entiendan cómo se conecta cada espacio y cómo se vive la propiedad.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#video"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php esc_html_e( 'Recorridos · Anuncios · YouTube', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-svc vz-svc--dron","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--dron" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Foto y video con dron', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tomas para ubicar un terreno, mostrar el acceso a un desarrollo o enseñar qué tan cerca está la propiedad de la playa. Sujeto a condiciones de vuelo y permisos.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#dron"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php esc_html_e( 'Entorno · Ubicación · Desarrollos', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-svc vz-svc--redes","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--redes" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Videos para redes', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Reels y videos verticales para Instagram, TikTok o WhatsApp, con el ritmo y el formato de cada red.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#redes"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php esc_html_e( 'Reels · Historias · Estados', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-svc vz-svc--marketing","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--marketing" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Campañas y prospectos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Como servicio complementario, campañas digitales para dar visibilidad a tu propiedad y recibir contactos interesados.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-card__link"} -->
<p class="vz-card__link"><a href="/servicios/#marketing"><?php esc_html_e( 'Ver detalle', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-tags"} -->
<p class="vz-tags"><?php esc_html_e( 'Pauta · Públicos · Reportes', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-svc vz-svc--cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vz-svc vz-svc--cta" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( '¿Necesitas algo distinto?', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cuéntanos qué quieres publicar y armamos una propuesta a la medida de tu propiedad.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-textlink"} -->
<p class="vz-textlink"><a href="/contacto/"><?php esc_html_e( 'Hablemos de tu propiedad →', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
