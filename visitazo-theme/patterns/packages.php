<?php
/**
 * Title: Paquetes y precios (oculto hasta aprobación)
 * Slug: visitazo/packages
 * Categories: visitazo
 * Description: Tabla de paquetes con marcadores. No está incluida en ninguna página: insértala solo cuando el negocio apruebe precios.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"className":"vz-pending"} -->
<p class="vz-pending"><?php esc_html_e( 'Plantilla de paquetes: sustituye todos los campos entre corchetes por información aprobada antes de publicar. Elimina este aviso al terminar.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Paquetes', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"vz-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group vz-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">[Nombre del paquete]</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"x-large"} -->
<p class="has-x-large-font-size">[Precio por definir]</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"vz-checklist"} -->
<ul class="wp-block-list vz-checklist"><!-- wp:list-item -->
<li>[Entregable 1]</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>[Entregable 2]</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
