<?php
/**
 * Title: Inicio editorial: hero
 * Slug: visitazo/home-hero
 * Categories: visitazo
 * Inserter: no
 * Description: Fotografía principal a sangre con panel azul profundo. La foto la coloca VISITAZO Core (espacio «hero»).
 * Viewport Width: 1400
 */

$visitazo_quote = visitazo_home_link( 'contacto' );
?>
<!-- wp:group {"align":"full","className":"vz-home-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull vz-home-hero"><!-- wp:cover {"dimRatio":100,"overlayColor":"petroleo","isUserOverlayColor":true,"className":"vz-home-photo vz-slot-hero","layout":{"type":"default"}} -->
<div class="wp-block-cover vz-home-photo vz-slot-hero"><span aria-hidden="true" class="wp-block-cover__background has-petroleo-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"vz-home-hero__panel","backgroundColor":"deep","textColor":"ivory","layout":{"type":"default"}} -->
<div class="wp-block-group vz-home-hero__panel has-ivory-color has-deep-background-color has-text-color has-background"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Puerto Vallarta · Riviera Nayarit', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"vz-home-hero__title"} -->
<h1 class="wp-block-heading vz-home-hero__title"><?php esc_html_e( 'La primera mirada decide la visita.', 'visitazo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-home-hero__sub"} -->
<p class="vz-home-hero__sub"><?php esc_html_e( 'Fotografía, video y dron para inmobiliarias, asesores y desarrolladores.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"vz-home-hero__actions"} -->
<div class="wp-block-buttons vz-home-hero__actions"><!-- wp:button {"className":"vz-btn-light vz-src-home_hero"} -->
<div class="wp-block-button vz-btn-light vz-src-home_hero"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $visitazo_quote ); ?>"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
