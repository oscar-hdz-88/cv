<?php
/**
 * Title: Cobertura geográfica
 * Slug: visitazo/coverage
 * Categories: visitazo
 * Keywords: cobertura, zonas, localidades
 * Description: Zona de trabajo (propuesta editable sujeta a confirmación).
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-coverage","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-coverage has-sand-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cobertura', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'De Vallarta a <em>Punta de Mita.</em>', 'visitazo' ), array( 'em' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-places-text","fontSize":"large"} -->
<p class="vz-places-text has-large-font-size"><?php esc_html_e( 'Trabajamos en Puerto Vallarta y Bahía de Banderas, con sesiones en Marina Vallarta, Nuevo Nayarit, Bucerías, La Cruz de Huanacaxtle y Punta de Mita.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Cobertura sujeta a confirmación según fecha y tipo de producción.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-textlink"} -->
<p class="vz-textlink"><a href="/contacto/"><?php esc_html_e( 'Hablemos de tu propiedad →', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"large","className":"vz-rounded vz-coverage__img"} -->
<figure class="wp-block-image size-large vz-rounded vz-coverage__img"><img src="<?php echo visitazo_img( 'demo-aerial.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: vista aérea de la costa', 'visitazo' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
