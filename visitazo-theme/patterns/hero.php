<?php
/**
 * Title: Hero principal
 * Slug: visitazo/hero
 * Categories: visitazo, banner
 * Keywords: hero, portada, inicio
 * Description: Hero dividido: texto sobre verde profundo a la izquierda y fotografía a la derecha.
 * Viewport Width: 1400
 */
?>
<!-- wp:columns {"align":"full","className":"vz-hero","backgroundColor":"deep"} -->
<div class="wp-block-columns alignfull vz-hero has-deep-background-color has-background"><!-- wp:column {"width":"52%","className":"vz-hero__text"} -->
<div class="wp-block-column vz-hero__text" style="flex-basis:52%"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Puerto Vallarta · Bahía de Banderas', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Hacemos que tus propiedades <em>destaquen.</em>', 'visitazo' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-hero__sub"} -->
<p class="vz-hero__sub"><?php esc_html_e( 'Desde un depa en Vallarta hasta una casa en Bucerías. Hacemos las fotos, los videos y el contenido que necesitas para publicar tu propiedad o compartirla con tus clientes.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"vz-hero__actions","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group vz-hero__actions"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"vz-arrow"} -->
<div class="wp-block-button vz-arrow"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"vz-textlink"} -->
<p class="vz-textlink"><a href="/servicios/"><?php esc_html_e( 'Explora nuestros servicios ↓', 'visitazo' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"vz-hero__media"} -->
<div class="wp-block-column vz-hero__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo visitazo_img( 'hero-demo.webp' ); ?>" alt="<?php echo esc_attr__( 'Ilustración de demostración: villa con alberca frente a la bahía al atardecer', 'visitazo' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"vz-hero__credit"} -->
<p class="vz-hero__credit"><?php esc_html_e( 'Ilustración de demostración · reemplázala por una fotografía real', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
