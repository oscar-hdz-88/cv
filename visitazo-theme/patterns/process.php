<?php
/**
 * Title: Proceso de trabajo
 * Slug: visitazo/process
 * Categories: visitazo, featured
 * Keywords: proceso, pasos
 * Description: Tres pasos, sin plazos de entrega definitivos.
 * Viewport Width: 1400
 */

$visitazo_steps = array(
	array( '01', __( 'Cuéntanos sobre tu propiedad', 'visitazo' ), __( 'Dónde está, qué tipo de propiedad es y para qué canales necesitas el contenido.', 'visitazo' ) ),
	array( '02', __( 'Planeamos y realizamos la producción', 'visitazo' ), __( 'Definimos tomas, horario y formatos según la luz, el clima y el uso comercial.', 'visitazo' ) ),
	array( '03', __( 'Recibe tu contenido listo para publicar', 'visitazo' ), __( 'Fotografía y video editados en los formatos acordados para cada canal.', 'visitazo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section vz-process","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"deep","textColor":"ivory","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section vz-process has-ivory-color has-deep-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Proceso', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"ivory"} -->
<h2 class="wp-block-heading has-ivory-color has-text-color"><?php esc_html_e( 'Tres pasos, de la solicitud a la entrega.', 'visitazo' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)"><?php foreach ( $visitazo_steps as $visitazo_st ) : ?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"vz-step-number"} -->
<p class="vz-step-number"><?php echo esc_html( $visitazo_st[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"textColor":"ivory"} -->
<h3 class="wp-block-heading has-ivory-color has-text-color"><?php echo esc_html( $visitazo_st[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_st[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<?php endforeach; ?></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
