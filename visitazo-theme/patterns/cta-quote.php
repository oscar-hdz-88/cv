<?php
/**
 * Title: CTA final con formulario breve
 * Slug: visitazo/cta-quote
 * Categories: visitazo, call-to-action
 * Keywords: cotización, contacto, formulario, cta
 * Description: Llamada a la acción final con formulario breve de cotización.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-cta" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cotizaciones', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php echo wp_kses( __( '¿Dónde está <em>tu propiedad?</em>', 'visitazo' ), array( 'em' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Pásanos la colonia o el nombre del desarrollo y qué necesitas. Te respondemos con una propuesta por el medio que prefieras.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[visitazo_whatsapp texto="Prefiero escribir por WhatsApp"]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:shortcode -->
[visitazo_cotizacion variante="breve"]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
