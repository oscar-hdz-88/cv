<?php
/**
 * Title: Hero principal (Brand Book v2.0)
 * Slug: visitazo/hero
 * Categories: visitazo, banner
 * Keywords: hero, portada, inicio
 * Description: Texto sobre azul profundo y espacio para fotografía o video. La imagen se toma de la «Imagen destacada» de la página; también puedes elegir un video desde el bloque Portada.
 * Viewport Width: 1400
 */
?>
<!-- wp:columns {"align":"full","className":"vz-hero","backgroundColor":"deep"} -->
<div class="wp-block-columns alignfull vz-hero has-deep-background-color has-background"><!-- wp:column {"width":"50%","className":"vz-hero__text"} -->
<div class="wp-block-column vz-hero__text" style="flex-basis:50%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Puerto Vallarta · Riviera Nayarit', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'La primera mirada decide la visita.', 'visitazo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-hero__sub"} -->
<p class="vz-hero__sub"><?php esc_html_e( 'Fotografía, video y contenido digital especializado para inmobiliarias, asesores y desarrolladores.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"vz-hero__actions"} -->
<div class="wp-block-buttons vz-hero__actions"><!-- wp:button {"className":"vz-btn-light"} -->
<div class="wp-block-button vz-btn-light"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline vz-if-portfolio"} -->
<div class="wp-block-button is-style-outline vz-if-portfolio"><a class="wp-block-button__link wp-element-button" href="/portafolio/"><?php esc_html_e( 'Ver portafolio', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"vz-hero__media"} -->
<div class="wp-block-column vz-hero__media"><!-- wp:cover {"useFeaturedImage":true,"dimRatio":100,"overlayColor":"petroleo","isUserOverlayColor":true,"minHeight":340,"className":"vz-hero__cover","layout":{"type":"constrained"}} -->
<div class="wp-block-cover vz-hero__cover" style="min-height:340px"><span aria-hidden="true" class="wp-block-cover__background has-petroleo-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
