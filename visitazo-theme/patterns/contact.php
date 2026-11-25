<?php
/**
 * Title: Contacto (formulario completo)
 * Slug: visitazo/contact
 * Categories: visitazo, call-to-action
 * Description: Formulario completo de cotización, WhatsApp y datos de contacto.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:group {"className":"vz-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group vz-card" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:shortcode -->
[visitazo_cotizacion variante="completa"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Otras formas de contacto', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[visitazo_whatsapp texto="Escríbenos por WhatsApp"]
<!-- /wp:shortcode -->

<!-- wp:shortcode -->
[visitazo_contacto mostrar_whatsapp="no"]
<!-- /wp:shortcode -->

<!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Qué pasa después', 'visitazo' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li><?php esc_html_e( 'Revisamos tu solicitud y la información de la propiedad.', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Te contactamos por el medio que nos indicaste para afinar detalles.', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Te enviamos una propuesta con alcance y condiciones.', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
