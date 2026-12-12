<?php
/**
 * Analítica opcional (GA4, Google Tag Manager, Meta Pixel).
 *
 * Nada se carga si no hay identificadores configurados. Si los hay, se
 * muestra un aviso de consentimiento y las etiquetas se insertan SOLO
 * después de que el visitante acepta (assets/js/visitazo.js).
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Configuración temprana en <head>: Consent Mode por defecto denegado.
 * No carga ningún script de terceros.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! vz_has_tracking() ) {
			return;
		}
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('consent','default',{ad_storage:'denied',analytics_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',wait_for_update:500});</script>\n";
	},
	1
);

/**
 * Aviso de consentimiento.
 */
add_action(
	'wp_footer',
	static function () {
		if ( ! vz_has_tracking() ) {
			return;
		}
		$privacy = vz_privacy_url();
		?>
		<div class="vz-consent" role="region" aria-label="<?php esc_attr_e( 'Aviso de cookies', 'visitazo-core' ); ?>" hidden data-vz-consent>
			<p id="vz-consent-text">
				<?php esc_html_e( 'Usamos cookies de medición y publicidad solo si las aceptas. Nos ayudan a entender cómo se usa el sitio.', 'visitazo-core' ); ?>
				<?php if ( $privacy ) : ?>
					<a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Aviso de privacidad', 'visitazo-core' ); ?></a>
				<?php endif; ?>
			</p>
			<div class="vz-consent__actions">
				<button type="button" class="vz-consent__btn vz-consent__btn--ghost" data-vz-consent-choice="denied"><?php esc_html_e( 'Rechazar', 'visitazo-core' ); ?></button>
				<button type="button" class="vz-consent__btn" data-vz-consent-choice="granted"><?php esc_html_e( 'Aceptar', 'visitazo-core' ); ?></button>
			</div>
		</div>
		<?php
	},
	20
);
