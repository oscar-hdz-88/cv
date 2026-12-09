<?php
/**
 * Title: Por qué VISITAZO
 * Slug: visitazo/benefits
 * Categories: visitazo, featured
 * Keywords: beneficios, diferenciadores
 * Description: Seis diferenciadores del Brand Book v2.0, sin promesas de resultados.
 * Viewport Width: 1400
 */

$visitazo_items = array(
	array( __( 'Producción con intención comercial', 'visitazo' ), __( 'Planeamos tomas, duración y formatos según dónde se va a publicar: portal, ficha, Reel, WhatsApp o anuncio.', 'visitazo' ) ),
	array( __( 'Mirada arquitectónica', 'visitazo' ), __( 'Composición, verticales rectas y luz natural que respetan el diseño de cada propiedad.', 'visitazo' ) ),
	array( __( 'Especialización inmobiliaria', 'visitazo' ), __( 'Solo hacemos esto. Conocemos los tiempos, los formatos y lo que pregunta un comprador.', 'visitazo' ) ),
	array( __( 'Conocimiento local', 'visitazo' ), __( 'De Marina Vallarta a Punta de Mita: luz, clima, accesos y contexto de cada zona.', 'visitazo' ) ),
	array( __( 'Contenido bilingüe', 'visitazo' ), __( 'Textos y piezas pensados para compradores de México, Estados Unidos y Canadá.', 'visitazo' ) ),
	array( __( 'Un solo equipo, varios formatos', 'visitazo' ), __( 'De una producción salen fotografía, video horizontal, vertical y piezas para redes.', 'visitazo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-section has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Por qué VISITAZO', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Una fotografía inmobiliaria no solo debe verse bien: debe cumplir una función comercial.', 'visitazo' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"vz-benefits","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide vz-benefits" style="margin-top:var(--wp--preset--spacing--50)"><?php foreach ( $visitazo_items as $visitazo_i ) : ?><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $visitazo_i[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $visitazo_i[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
