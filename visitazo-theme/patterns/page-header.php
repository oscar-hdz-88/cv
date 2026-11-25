<?php
/**
 * Title: Encabezado de página interior
 * Slug: visitazo/page-header
 * Categories: visitazo, header
 * Keywords: encabezado, título
 * Description: Título y entrada para páginas interiores.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"820px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'VISITAZO', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Título de la página', 'visitazo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-lead"} -->
<p class="vz-lead"><?php esc_html_e( 'Entrada breve de la página.', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
