<?php
/**
 * Plugin Name:       VISITAZO Core
 * Plugin URI:        https://example.com/visitazo
 * Description:       Funcionalidad persistente del sitio VISITAZO: portafolio de proyectos, formulario de cotización con antispam, botón de WhatsApp, SEO local (metadatos, Open Graph, datos estructurados), analítica opcional con consentimiento y asistente de páginas iniciales.
 * Version:           1.3.0
 * Requires at least: 6.6
 * Tested up to:      7.2
 * Requires PHP:      7.4
 * Author:            VISITAZO
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       visitazo-core
 * Domain Path:       /languages
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

define( 'VISITAZO_CORE_VERSION', '1.3.0' );
define( 'VISITAZO_CORE_FILE', __FILE__ );
define( 'VISITAZO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'VISITAZO_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once VISITAZO_CORE_DIR . 'includes/helpers.php';
require_once VISITAZO_CORE_DIR . 'includes/i18n.php';
require_once VISITAZO_CORE_DIR . 'includes/portfolio.php';
require_once VISITAZO_CORE_DIR . 'includes/quote-form.php';
require_once VISITAZO_CORE_DIR . 'includes/contact.php';
require_once VISITAZO_CORE_DIR . 'includes/seo.php';
require_once VISITAZO_CORE_DIR . 'includes/analytics.php';
require_once VISITAZO_CORE_DIR . 'includes/mail.php';
require_once VISITAZO_CORE_DIR . 'includes/setup.php';
require_once VISITAZO_CORE_DIR . 'includes/settings.php';
require_once VISITAZO_CORE_DIR . 'includes/brand-v2.php';
require_once VISITAZO_CORE_DIR . 'includes/home-editorial.php';

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'visitazo-core', false, dirname( plugin_basename( VISITAZO_CORE_FILE ) ) . '/languages' );
	},
	1
);

/**
 * Recursos públicos compartidos (JS sin dependencias, ~9 KB).
 */
function vz_enqueue_assets() {
	wp_register_style( 'visitazo-core', VISITAZO_CORE_URL . 'assets/css/visitazo.css', array(), VISITAZO_CORE_VERSION );
	wp_register_script( 'visitazo-core', VISITAZO_CORE_URL . 'assets/js/visitazo.js', array(), VISITAZO_CORE_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	wp_enqueue_style( 'visitazo-core' );
	wp_enqueue_script( 'visitazo-core' );

	wp_localize_script(
		'visitazo-core',
		'vzData',
		array(
			'postUrl'  => esc_url_raw( admin_url( 'admin-post.php' ) ),
			'ajaxUrl'  => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
			'tracking' => vz_tracking_config(),
			'i18n'     => array(
				'required'     => __( 'Este campo es obligatorio.', 'visitazo-core' ),
				'name'         => __( 'Escribe tu nombre (mínimo 2 caracteres).', 'visitazo-core' ),
				'email'        => __( 'Escribe un correo válido, por ejemplo nombre@dominio.com.', 'visitazo-core' ),
				'phone'        => __( 'Escribe un teléfono válido de 10 a 15 dígitos.', 'visitazo-core' ),
				'contact'      => __( 'Indica al menos un correo o un teléfono/WhatsApp para contactarte.', 'visitazo-core' ),
				'company'      => __( 'El nombre de la empresa no puede superar 120 caracteres.', 'visitazo-core' ),
				'service'      => __( 'Selecciona el servicio que te interesa.', 'visitazo-core' ),
				'privacy'      => __( 'Debes aceptar el aviso de privacidad para enviar la solicitud.', 'visitazo-core' ),
				'sending'      => __( 'Enviando…', 'visitazo-core' ),
				'fixErrors'    => __( 'Revisa los campos marcados.', 'visitazo-core' ),
				'networkError' => __( 'No pudimos conectar con el servidor. Revisa tu conexión e inténtalo de nuevo.', 'visitazo-core' ),
				'showing'      => __( 'Mostrando %d proyectos.', 'visitazo-core' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'vz_enqueue_assets' );

/**
 * Activación: registrar tipos de contenido, términos y reglas de reescritura.
 */
function vz_activate() {
	vz_register_portfolio();
	vz_register_requests_cpt();
	vz_ensure_portfolio_terms();
	if ( ! get_option( 'visitazo_settings' ) ) {
		add_option( 'visitazo_settings', vz_default_settings() );
	}
	if ( ! wp_next_scheduled( 'vz_cleanup_requests' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'vz_cleanup_requests' );
	}
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'vz_activate' );

/**
 * Desactivación.
 */
function vz_deactivate() {
	wp_clear_scheduled_hook( 'vz_cleanup_requests' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'vz_deactivate' );
