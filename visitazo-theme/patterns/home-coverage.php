<?php
/**
 * Title: Inicio editorial: cobertura
 * Slug: visitazo/home-coverage
 * Categories: visitazo
 * Inserter: no
 * Description: Mapa esquemático de la Bahía de Banderas (SVG propio, sin servicios externos) con las seis zonas; en móvil, recorrido en lista.
 * Viewport Width: 1400
 */

// Posiciones proyectadas de coordenadas reales (lat/long) a la caja 600 × 440.
$visitazo_zones = array(
	array( 'Punta de Mita', 72, 48, 72, 84, 'middle' ),
	array( 'La Cruz de Huanacaxtle', 288, 90, 288, 124, 'middle' ),
	array( 'Bucerías', 362, 70, 362, 50, 'middle' ),
	array( 'Nuevo Nayarit', 418, 160, 436, 165, 'start' ),
	array( 'Marina Vallarta', 496, 214, 514, 219, 'start' ),
	array( 'Puerto Vallarta', 530, 304, 548, 309, 'start' ),
);
$visitazo_bay = __( 'Bahía de Banderas', 'visitazo' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vz-home-section vz-home-coverage","backgroundColor":"sand","layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group alignfull vz-home-section vz-home-coverage has-sand-background-color has-background"><!-- wp:group {"className":"vz-home-coverage__grid","layout":{"type":"default"}} -->
<div class="wp-block-group vz-home-coverage__grid"><!-- wp:group {"className":"vz-home-coverage__text","layout":{"type":"default"}} -->
<div class="wp-block-group vz-home-coverage__text"><!-- wp:paragraph {"className":"vz-eyebrow"} -->
<p class="vz-eyebrow"><?php esc_html_e( 'Cobertura', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"vz-home-h2"} -->
<h2 class="wp-block-heading vz-home-h2"><?php esc_html_e( 'De Puerto Vallarta a Punta de Mita.', 'visitazo' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Otras zonas, según fecha y producción.', 'visitazo' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"vz-home-route"} -->
<ul class="wp-block-list vz-home-route"><?php foreach ( array_reverse( $visitazo_zones ) as $visitazo_z ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $visitazo_z[0] ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:html -->
<figure class="vz-home-map" aria-hidden="true"><svg viewBox="0 0 680 440" focusable="false" xmlns="http://www.w3.org/2000/svg"><path d="M8 24 C 40 30, 58 50, 84 54 C 150 62, 220 96, 288 92 C 322 90, 340 70, 362 68 C 394 68, 410 120, 420 160 C 432 198, 470 200, 496 214 C 520 230, 524 270, 530 304 C 536 340, 526 380, 500 424" fill="none" stroke="#17324D" stroke-width="1.5"/><text x="262" y="262" class="vz-home-map__bay" text-anchor="middle"><?php echo esc_html( function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $visitazo_bay ) : strtoupper( $visitazo_bay ) ); ?></text><?php foreach ( $visitazo_zones as $visitazo_z ) : ?><circle cx="<?php echo (int) $visitazo_z[1]; ?>" cy="<?php echo (int) $visitazo_z[2]; ?>" r="5" fill="#B4573B"/><circle cx="<?php echo (int) $visitazo_z[1]; ?>" cy="<?php echo (int) $visitazo_z[2]; ?>" r="10" fill="none" stroke="#B4573B"/><text x="<?php echo (int) $visitazo_z[3]; ?>" y="<?php echo (int) $visitazo_z[4]; ?>" text-anchor="<?php echo esc_attr( $visitazo_z[5] ); ?>"><?php echo esc_html( $visitazo_z[0] ); ?></text><?php endforeach; ?><text x="676" y="14" class="vz-home-map__note" text-anchor="end"><?php esc_html_e( 'Esquema ilustrativo, no a escala', 'visitazo' ); ?></text></svg></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
