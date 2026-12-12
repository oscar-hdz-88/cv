<?php
/**
 * Title: Inicio editorial: cómo trabajamos y cierre
 * Slug: visitazo/home-cta
 * Categories: visitazo
 * Inserter: no
 * Description: Tres pasos y botón de cotización sobre petróleo. Sustituye al formulario en el Inicio editorial; el formulario sigue en Contacto.
 * Viewport Width: 1400
 */

$visitazo_email = visitazo_home_email();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-home-section vz-home-cta","backgroundColor":"petroleo","textColor":"ivory","layout":{"type":"constrained","contentSize":"880px"}} -->
<section class="wp-block-group alignfull vz-home-section vz-home-cta has-ivory-color has-petroleo-background-color has-text-color has-background"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cómo trabajamos', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"vz-home-h2"} -->
<h2 class="wp-block-heading vz-home-h2"><?php esc_html_e( '¿Tienes una propiedad por presentar?', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"vz-home-steps"} -->
<ol class="wp-block-list vz-home-steps"><!-- wp:list-item -->
<li><?php esc_html_e( 'Nos cuentas qué necesitas', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Producimos con la mejor luz', 'visitazo' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Recibes todo listo para publicar', 'visitazo' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:buttons {"className":"vz-home-cta__actions","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons vz-home-cta__actions"><!-- wp:button {"className":"vz-btn-light vz-src-home_cierre"} -->
<div class="wp-block-button vz-btn-light vz-src-home_cierre"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( visitazo_home_link( 'contacto' ) ); ?>"><?php esc_html_e( 'Solicita una cotización', 'visitazo' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"vz-home-cta__note"} -->
<p class="vz-home-cta__note"><?php esc_html_e( 'Te respondemos con una propuesta.', 'visitazo' ); ?><?php if ( $visitazo_email ) : ?> <?php esc_html_e( 'O escríbenos a', 'visitazo' ); ?> <a href="mailto:<?php echo esc_attr( antispambot( $visitazo_email ) ); ?>"><?php echo esc_html( antispambot( $visitazo_email ) ); ?></a><?php endif; ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
