<?php
/**
 * Title: Página: Portafolio
 * Slug: visitazo/page-portfolio
 * Categories: visitazo-pages
 * Description: Composición completa de la página de portafolio.
 * Viewport Width: 1400
 * Post Types: page
 * Block Types: core/post-content
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"820px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Portafolio', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Trabajo <em>reciente.</em>', 'visitazo' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vz-lead"} -->
<p class="vz-lead"><?php esc_html_e( 'Una selección de producciones de fotografía, video, dron y contenido para redes.', 'visitazo' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:pattern {"slug":"visitazo/portfolio-full"} /--></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"visitazo/cta-quote"} /-->
