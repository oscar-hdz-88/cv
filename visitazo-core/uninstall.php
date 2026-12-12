<?php
/**
 * Desinstalación de VISITAZO Core.
 *
 * Se eliminan los ajustes y las copias de solicitudes (contienen datos
 * personales). Los proyectos del portafolio y sus imágenes se conservan
 * porque son contenido del sitio; bórralos manualmente si ya no los necesitas.
 *
 * @package VisitazoCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'visitazo_settings' );
delete_option( 'visitazo_home_editorial' );

$vz_requests = get_posts(
	array(
		'post_type'      => 'vz_solicitud',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);
foreach ( $vz_requests as $vz_id ) {
	wp_delete_post( $vz_id, true );
}
wp_clear_scheduled_hook( 'vz_cleanup_requests' );
