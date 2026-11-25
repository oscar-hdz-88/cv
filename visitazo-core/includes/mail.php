<?php
/**
 * Correo: SMTP opcional mediante constantes en wp-config.php (nunca en la
 * base de datos ni en el administrador) y registro del último error.
 *
 * Constantes admitidas:
 *   VISITAZO_SMTP_HOST, VISITAZO_SMTP_PORT, VISITAZO_SMTP_USER,
 *   VISITAZO_SMTP_PASS, VISITAZO_SMTP_SECURE ('tls' | 'ssl' | ''),
 *   VISITAZO_SMTP_FROM, VISITAZO_SMTP_FROM_NAME
 *
 * Si prefieres un plugin gratuito (FluentSMTP o WP Mail SMTP), no definas
 * estas constantes: el plugin se encargará de wp_mail().
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿Hay SMTP propio configurado?
 *
 * @return bool
 */
function vz_smtp_configured() {
	return defined( 'VISITAZO_SMTP_HOST' ) && VISITAZO_SMTP_HOST;
}

add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		if ( ! vz_smtp_configured() ) {
			return;
		}
		$phpmailer->isSMTP();
		$phpmailer->Host       = VISITAZO_SMTP_HOST;
		$phpmailer->Port       = defined( 'VISITAZO_SMTP_PORT' ) ? (int) VISITAZO_SMTP_PORT : 587;
		$phpmailer->SMTPSecure = defined( 'VISITAZO_SMTP_SECURE' ) ? VISITAZO_SMTP_SECURE : 'tls';
		if ( defined( 'VISITAZO_SMTP_USER' ) && VISITAZO_SMTP_USER ) {
			$phpmailer->SMTPAuth = true;
			$phpmailer->Username = VISITAZO_SMTP_USER;
			$phpmailer->Password = defined( 'VISITAZO_SMTP_PASS' ) ? VISITAZO_SMTP_PASS : '';
		}
		if ( defined( 'VISITAZO_SMTP_FROM' ) && is_email( VISITAZO_SMTP_FROM ) ) {
			$phpmailer->setFrom( VISITAZO_SMTP_FROM, defined( 'VISITAZO_SMTP_FROM_NAME' ) ? VISITAZO_SMTP_FROM_NAME : get_bloginfo( 'name' ), false );
		}
	}
);

/**
 * Guarda el último error de wp_mail (sin datos del mensaje).
 */
add_action(
	'wp_mail_failed',
	static function ( $error ) {
		if ( is_wp_error( $error ) ) {
			set_transient( 'vz_last_mail_error', sanitize_text_field( $error->get_error_message() ), DAY_IN_SECONDS );
		}
	}
);
