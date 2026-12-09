<?php
/**
 * Title: Cobertura geográfica
 * Slug: visitazo/coverage
 * Categories: visitazo
 * Keywords: cobertura, zonas, localidades
 * Description: Zonas de trabajo como lista tipográfica (sin mapas ni pines). Agrega o quita zonas editando la lista.
 * Viewport Width: 1400
 */

$visitazo_zones = array( 'Puerto Vallarta', 'Marina Vallarta', 'Nuevo Nayarit', 'Bucerías', 'La Cruz de Huanacaxtle', 'Punta de Mita' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section vz-coverage","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section vz-coverage has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cobertura', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Puerto Vallarta y Riviera Nayarit.', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Conocemos la luz, el clima y los accesos de cada zona. Confirmamos la cobertura según la fecha y el tipo de producción.', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:list {"className":"vz-zones"} -->
<ul class="wp-block-list vz-zones"><?php foreach ( $visitazo_zones as $visitazo_z ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $visitazo_z ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
