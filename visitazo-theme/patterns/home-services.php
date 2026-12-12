<?php
/**
 * Title: Inicio editorial: servicios
 * Slug: visitazo/home-services
 * Categories: visitazo
 * Inserter: no
 * Description: Fotografía, Video y Dron con fotografía y enlace a Contacto con el servicio ya elegido.
 * Viewport Width: 1400
 */

$visitazo_items = array(
	array( 'fotografia', __( 'Fotografía', 'visitazo' ), __( 'Interiores y exteriores con luz natural y verticales rectas.', 'visitazo' ) ),
	array( 'video', __( 'Video', 'visitazo' ), __( 'Un recorrido cinematográfico, de la llegada a la vista.', 'visitazo' ) ),
	array( 'dron', __( 'Dron', 'visitazo' ), __( 'Ubicación, entorno y cercanía al mar desde el aire.', 'visitazo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-home-section vz-home-services","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-home-section vz-home-services"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Servicios', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"vz-home-h2"} -->
<h2 class="wp-block-heading vz-home-h2"><?php esc_html_e( 'Tres formatos para presentar cada propiedad.', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"vz-home-services__grid","layout":{"type":"default"}} -->
<div class="wp-block-group vz-home-services__grid"><?php foreach ( $visitazo_items as $visitazo_i ) : ?><!-- wp:group {"tagName":"article","className":"vz-home-card","layout":{"type":"default"}} -->
<article class="wp-block-group vz-home-card"><!-- wp:cover {"dimRatio":100,"overlayColor":"petroleo","isUserOverlayColor":true,"className":"vz-home-photo vz-slot-<?php echo esc_attr( $visitazo_i[0] ); ?>","layout":{"type":"default"}} -->
<div class="wp-block-cover vz-home-photo vz-slot-<?php echo esc_attr( $visitazo_i[0] ); ?>"><span aria-hidden="true" class="wp-block-cover__background has-petroleo-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $visitazo_i[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_i[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-home-link"} -->
<p class="vz-home-link"><a href="<?php echo esc_url( visitazo_home_link( 'contacto', array( 'servicio' => $visitazo_i[0] ) ) ); ?>" data-vz-source="home_<?php echo esc_attr( $visitazo_i[0] ); ?>"><?php esc_html_e( 'Cotizar', 'visitazo' ); ?><span class="screen-reader-text"> <?php echo esc_html( $visitazo_i[1] ); ?></span> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph --></article>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vz-home-services__more","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group vz-home-services__more"><!-- wp:paragraph -->
<p><?php esc_html_e( 'También: recorridos audiovisuales y contenido para redes.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vz-home-link"} -->
<p class="vz-home-link"><a href="<?php echo esc_url( visitazo_home_link( 'servicios' ) ); ?>"><?php esc_html_e( 'Ver todos los servicios', 'visitazo' ); ?> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
