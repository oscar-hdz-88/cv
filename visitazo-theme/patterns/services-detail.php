<?php
/**
 * Title: Servicios (detalle)
 * Slug: visitazo/services-detail
 * Categories: visitazo, services
 * Keywords: servicios, detalle, entregables
 * Description: Bloques individuales por servicio con descripción, entregables orientativos, tipo de cliente y CTA.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"anchor":"fotografia","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="fotografia" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded"} -->
<figure class="wp-block-image size-large vz-rounded"><img src="<?php echo visitazo_img( 'demo-interior.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: sala con ventanales hacia el mar', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Fotografía inmobiliaria', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fotografía de interiores y exteriores con composición arquitectónica, corrección de perspectiva y edición cuidada de color y luz. Pensada para portales, fichas de venta, renta vacacional y presentaciones a clientes.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Entregables orientativos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Selección de fotografías editadas en alta resolución', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Versiones optimizadas para web y portales', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Tomas de detalles, amenidades y áreas comunes', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'Ideal para:', 'visitazo' ); ?></strong> <?php esc_html_e( 'Asesores, agencias, propietarios y administradores de renta vacacional.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=fotografia"><?php esc_html_e( 'Cotizar este servicio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"video","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="video" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Video y recorridos cinematográficos', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Recorridos que cuentan cómo se vive la propiedad: distribución, luz, acabados y entorno. Edición con música licenciada y un ritmo pensado para retener la atención.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Entregables orientativos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Video horizontal editado para web y YouTube', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Versión corta para anuncios y redes', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Música con licencia de uso', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'Ideal para:', 'visitazo' ); ?></strong> <?php esc_html_e( 'Propiedades de gama media y alta, desarrollos y lanzamientos.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=video"><?php esc_html_e( 'Cotizar este servicio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded"} -->
<figure class="wp-block-image size-large vz-rounded"><img src="<?php echo visitazo_img( 'demo-kitchen.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: cocina contemporánea', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"dron","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="dron" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded"} -->
<figure class="wp-block-image size-large vz-rounded"><img src="<?php echo visitazo_img( 'demo-aerial.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: vista aérea de la costa', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Fotografía y video aéreo con dron', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tomas aéreas para mostrar ubicación, vistas, cercanía al mar y contexto del desarrollo. Cada vuelo depende de las condiciones climáticas, las restricciones del espacio aéreo y los permisos aplicables, que se revisan antes de confirmar la producción.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Entregables orientativos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Fotografías aéreas editadas', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Clips aéreos integrables al video de la propiedad', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Revisión previa de viabilidad del vuelo', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'Ideal para:', 'visitazo' ); ?></strong> <?php esc_html_e( 'Terrenos, desarrollos, villas con vista y propiedades frente al mar.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=dron"><?php esc_html_e( 'Cotizar este servicio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"redes","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="redes" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Videos verticales para redes sociales', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Piezas cortas en formato 9:16 pensadas para Reels, TikTok, historias y estados de WhatsApp. Ritmo ágil, textos en pantalla y versiones listas para publicar.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Entregables orientativos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Videos verticales editados', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Portadas y textos en pantalla', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Formatos adaptados a cada red', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'Ideal para:', 'visitazo' ); ?></strong> <?php esc_html_e( 'Asesores que promueven su inventario en redes y agencias con presencia digital.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=redes"><?php esc_html_e( 'Cotizar este servicio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded"} -->
<figure class="wp-block-image size-large vz-rounded"><img src="<?php echo visitazo_img( 'demo-vertical.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: recámara en formato vertical', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"marketing","align":"wide","className":"vz-service","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div id="marketing" class="wp-block-group alignwide vz-service" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded"} -->
<figure class="wp-block-image size-large vz-rounded"><img src="<?php echo visitazo_img( 'demo-exterior.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: fachada de residencia al anochecer', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Campañas digitales y generación de prospectos', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Servicio complementario para dar visibilidad a tus propiedades con campañas segmentadas y formularios de contacto. Los resultados dependen del mercado, la propiedad y el presupuesto de pauta; no se garantizan ventas ni un número de prospectos.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Entregables orientativos', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Planeación de campaña y públicos', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Creatividades a partir del material producido', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Reporte de resultados de la campaña', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><strong><?php esc_html_e( 'Ideal para:', 'visitazo' ); ?></strong> <?php esc_html_e( 'Agencias, desarrolladores y propietarios con inventario activo.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/?servicio=marketing"><?php esc_html_e( 'Cotizar este servicio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"wide","className":"vz-note"} -->
<p class="alignwide vz-note"><?php esc_html_e( 'Los entregables son orientativos y se confirman en cada cotización según la propiedad, la localidad y el alcance acordado. Paquetes, precios y tiempos de entrega se definen caso por caso.', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
