<?php
/**
 * Title: Contenido 404
 * Slug: visitazo/404-content
 * Categories: visitazo
 * Inserter: no
 * Description: Mensaje para páginas no encontradas.
 */
?>
<!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Error 404', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'No encontramos esta página', 'visitazo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Es posible que el enlace haya cambiado. Puedes volver al inicio o solicitarnos una cotización directamente.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[visitazo_404_botones]
<!-- /wp:shortcode -->
