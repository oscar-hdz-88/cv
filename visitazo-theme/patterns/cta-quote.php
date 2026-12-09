<?php
/**
 * Title: Llamada a la acción con formulario breve
 * Slug: visitazo/cta-quote
 * Categories: visitazo, call-to-action
 * Keywords: cotización, contacto, formulario, cta
 * Description: Cierre comercial con formulario breve, correo y WhatsApp (solo aparecen si están configurados en Ajustes › VISITAZO).
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section vz-cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"ivory","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section vz-cta has-ivory-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cotización', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Presenta tus propiedades con la calidad que merecen.', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cuéntanos dónde está la propiedad y qué necesitas. Te respondemos con una propuesta.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[visitazo_contacto mostrar_whatsapp="no"]
<!-- /wp:shortcode -->

<!-- wp:shortcode -->
[visitazo_whatsapp]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:shortcode -->
[visitazo_cotizacion variante="breve"]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
