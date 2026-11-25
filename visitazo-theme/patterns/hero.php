<?php
/**
 * Title: Hero principal
 * Slug: visitazo/hero
 * Categories: visitazo, banner
 * Keywords: hero, portada, inicio
 * Description: Imagen de gran formato con título, subtítulo y dos llamadas a la acción.
 * Viewport Width: 1400
 */
?>
<!-- wp:cover {"url":"<?php echo visitazo_img( 'hero-demo.webp' ); ?>","alt":"<?php echo esc_attr__( 'Ilustración de demostración: villa con alberca frente a la bahía al atardecer', 'visitazo' ); ?>","dimRatio":50,"overlayColor":"deep","isUserOverlayColor":true,"focalPoint":{"x":0.6,"y":0.55},"minHeight":760,"contentPosition":"bottom left","isDark":true,"align":"full","className":"vz-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left vz-hero" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:760px"><img class="wp-block-cover__image-background" alt="<?php echo esc_attr__( 'Ilustración de demostración: villa con alberca frente a la bahía al atardecer', 'visitazo' ); ?>" src="<?php echo visitazo_img( 'hero-demo.webp' ); ?>" style="object-position:60% 55%" data-object-fit="cover" data-object-position="60% 55%"/><span aria-hidden="true" class="wp-block-cover__background has-deep-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Puerto Vallarta · Riviera Nayarit', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Hacemos que tus propiedades destaquen.', 'visitazo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-hero__sub"} -->
<p class="vz-hero__sub"><?php esc_html_e( 'Fotografía, video y marketing inmobiliario en Puerto Vallarta y Riviera Nayarit.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/servicios/"><?php esc_html_e( 'Explora nuestros servicios', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"vz-demo-credit"} -->
<p class="vz-demo-credit"><?php esc_html_e( 'Ilustración de demostración · reemplázala por una fotografía real', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
