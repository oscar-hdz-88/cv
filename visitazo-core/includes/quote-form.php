<?php
/**
 * Formulario de cotización.
 *
 * - Validación en cliente (assets/js/visitazo.js) y en servidor (aquí).
 * - Nonce de WordPress, campo trampa (honeypot), tiempo mínimo firmado y
 *   límite de envíos por hora y por IP (la IP solo se usa como hash temporal).
 * - Envío real con wp_mail(); la entrega depende del correo/SMTP del hosting.
 * - Copia opcional en el administrador con eliminación automática.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

const VZ_MIN_SECONDS = 3;

/**
 * Tipo de contenido privado para las copias de solicitudes.
 */
function vz_register_requests_cpt() {
	register_post_type(
		'vz_solicitud',
		array(
			'labels'          => array(
				'name'          => __( 'Solicitudes', 'visitazo-core' ),
				'singular_name' => __( 'Solicitud', 'visitazo-core' ),
				'menu_name'     => __( 'Solicitudes', 'visitazo-core' ),
				'edit_item'     => __( 'Ver solicitud', 'visitazo-core' ),
				'not_found'     => __( 'No hay solicitudes guardadas.', 'visitazo-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 22,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'rewrite'         => false,
			'query_var'       => false,
		)
	);
}
add_action( 'init', 'vz_register_requests_cpt' );

/**
 * Firma HMAC del instante en que se mostró el formulario.
 *
 * @param int $ts Marca de tiempo.
 * @return string
 */
function vz_sign_ts( $ts ) {
	return $ts . '.' . substr( hash_hmac( 'sha256', (string) $ts, wp_salt( 'nonce' ) ), 0, 20 );
}

/**
 * Comprueba la firma del tiempo y devuelve los segundos transcurridos o false.
 *
 * @param string $token Token.
 * @return int|false
 */
function vz_check_ts( $token ) {
	$parts = explode( '.', (string) $token );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return false;
	}
	if ( ! hash_equals( vz_sign_ts( (int) $parts[0] ), $token ) ) {
		return false;
	}
	return time() - (int) $parts[0];
}

/**
 * Nonce y token frescos (para páginas en caché).
 */
function vz_ajax_fresh_token() {
	nocache_headers();
	wp_send_json_success(
		array(
			'nonce' => wp_create_nonce( 'vz_quote' ),
			'ts'    => vz_sign_ts( time() ),
		)
	);
}
add_action( 'wp_ajax_vz_quote_token', 'vz_ajax_fresh_token' );
add_action( 'wp_ajax_nopriv_vz_quote_token', 'vz_ajax_fresh_token' );

/**
 * Normaliza un teléfono a dígitos (con + opcional).
 *
 * @param string $phone Teléfono.
 * @return string
 */
function vz_normalize_phone( $phone ) {
	$phone = trim( (string) $phone );
	$plus  = 0 === strpos( $phone, '+' ) ? '+' : '';
	return $plus . preg_replace( '/\D+/', '', $phone );
}

/**
 * Valida los datos enviados.
 *
 * @param array $raw Datos sin procesar (sin slashes).
 * @return array [ $data, $errors ]
 */
function vz_validate_quote( $raw ) {
	$services = vz_services();
	$areas    = vz_areas();

	$data = array(
		'nombre'     => sanitize_text_field( isset( $raw['nombre'] ) ? $raw['nombre'] : '' ),
		'empresa'    => sanitize_text_field( isset( $raw['empresa'] ) ? $raw['empresa'] : '' ),
		'email'      => sanitize_email( isset( $raw['email'] ) ? $raw['email'] : '' ),
		'telefono'   => sanitize_text_field( isset( $raw['telefono'] ) ? $raw['telefono'] : '' ),
		'servicio'   => sanitize_key( isset( $raw['servicio'] ) ? $raw['servicio'] : '' ),
		'localidad'  => sanitize_text_field( isset( $raw['localidad'] ) ? $raw['localidad'] : '' ),
		'mensaje'    => sanitize_textarea_field( isset( $raw['mensaje'] ) ? $raw['mensaje'] : '' ),
		'privacidad' => ! empty( $raw['privacidad'] ),
	);
	$raw_email = isset( $raw['email'] ) ? trim( (string) $raw['email'] ) : '';
	$errors    = array();

	$len = function_exists( 'mb_strlen' ) ? mb_strlen( $data['nombre'] ) : strlen( $data['nombre'] );
	if ( $len < 2 || $len > 100 ) {
		$errors['nombre'] = __( 'Escribe tu nombre (mínimo 2 caracteres).', 'visitazo-core' );
	}

	if ( '' !== $raw_email && ( ! is_email( $raw_email ) || sanitize_email( $raw_email ) !== $raw_email ) ) {
		$data['email']   = '';
		$errors['email'] = __( 'Escribe un correo válido, por ejemplo nombre@dominio.com.', 'visitazo-core' );
	} elseif ( '' !== $raw_email && ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Escribe un correo válido, por ejemplo nombre@dominio.com.', 'visitazo-core' );
	}

	$phone_digits = preg_replace( '/\D+/', '', $data['telefono'] );
	if ( '' !== $data['telefono'] && ( strlen( $phone_digits ) < 10 || strlen( $phone_digits ) > 15 ) ) {
		$errors['telefono'] = __( 'Escribe un teléfono válido de 10 a 15 dígitos.', 'visitazo-core' );
	}
	$data['telefono'] = '' !== $data['telefono'] ? vz_normalize_phone( $data['telefono'] ) : '';

	if ( '' === $raw_email && '' === $data['telefono'] ) {
		$errors['contacto'] = __( 'Indica al menos un correo o un teléfono/WhatsApp para contactarte.', 'visitazo-core' );
	}

	if ( ! isset( $services[ $data['servicio'] ] ) ) {
		$errors['servicio'] = __( 'Selecciona el servicio que te interesa.', 'visitazo-core' );
	}

	if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $data['empresa'] ) : strlen( $data['empresa'] ) ) > 120 ) {
		$errors['empresa'] = __( 'El nombre de la empresa no puede superar 120 caracteres.', 'visitazo-core' );
	}
	if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $data['localidad'] ) : strlen( $data['localidad'] ) ) > 120 ) {
		$errors['localidad'] = __( 'La ubicación no puede superar 120 caracteres.', 'visitazo-core' );
	}

	if ( ( function_exists( 'mb_strlen' ) ? mb_strlen( $data['mensaje'] ) : strlen( $data['mensaje'] ) ) > 2000 ) {
		$errors['mensaje'] = __( 'El mensaje no puede superar 2000 caracteres.', 'visitazo-core' );
	}

	if ( ! $data['privacidad'] ) {
		$errors['privacidad'] = __( 'Debes aceptar el aviso de privacidad para enviar la solicitud.', 'visitazo-core' );
	}

	return array( $data, $errors );
}

/**
 * Límite de envíos por IP (hash temporal; no se guarda la IP).
 *
 * @return bool true si se permite.
 */
function vz_rate_limit_ok() {
	$limit = max( 1, (int) vz_opt( 'form_rate_limit' ) );
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key   = 'vz_rl_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), 0, 24 );
	$count = (int) get_transient( $key );
	if ( $count >= $limit ) {
		return false;
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	return true;
}

/**
 * Destinatario del formulario.
 *
 * @return string
 */
function vz_form_recipient() {
	$to = sanitize_email( (string) vz_opt( 'form_recipient' ) );
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

/**
 * Envía el correo de la solicitud.
 *
 * @param array  $data   Datos validados.
 * @param string $source Página de origen.
 * @return bool
 */
function vz_send_quote_mail( $data, $source ) {
	// El correo al negocio siempre va en el idioma predeterminado del sitio.
	// Los textos fuente del plugin están en español: si el sitio es en
	// español se usan tal cual; si no, se cambia a su configuración regional.
	$site_locale = vz_site_locale();
	$keep_source = 0 === strpos( $site_locale, 'es' );
	$untranslate = static function ( $translation, $text ) {
		return $text;
	};
	if ( $keep_source ) {
		add_filter( 'gettext_visitazo-core', $untranslate, 99, 2 );
	}
	$switched = $keep_source ? false : switch_to_locale( $site_locale );
	$services = vz_services( false );
	$service  = isset( $services[ $data['servicio'] ] ) ? $services[ $data['servicio'] ] : $data['servicio'];
	$clean    = static function ( $v ) {
		return str_replace( array( "\r", "\n" ), ' ', (string) $v );
	};

	$lines = array(
		__( 'Nueva solicitud de cotización desde el sitio web.', 'visitazo-core' ),
		'',
		__( 'Nombre:', 'visitazo-core' ) . ' ' . $clean( $data['nombre'] ),
		__( 'Empresa o inmobiliaria:', 'visitazo-core' ) . ' ' . ( ! empty( $data['empresa'] ) ? $clean( $data['empresa'] ) : '—' ),
		__( 'Correo:', 'visitazo-core' ) . ' ' . ( $data['email'] ? $data['email'] : '—' ),
		__( 'Teléfono / WhatsApp:', 'visitazo-core' ) . ' ' . ( $data['telefono'] ? $data['telefono'] : '—' ),
		__( 'Servicio:', 'visitazo-core' ) . ' ' . $clean( $service ),
		__( 'Ubicación de la propiedad:', 'visitazo-core' ) . ' ' . ( $data['localidad'] ? $clean( $data['localidad'] ) : '—' ),
		'',
		__( 'Mensaje:', 'visitazo-core' ),
		$data['mensaje'] ? $data['mensaje'] : '—',
		'',
		'—',
		__( 'Página de origen:', 'visitazo-core' ) . ' ' . $source,
		__( 'Fecha:', 'visitazo-core' ) . ' ' . wp_date( 'Y-m-d H:i' ),
		__( 'Aceptó el aviso de privacidad: sí', 'visitazo-core' ),
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $data['email'] && is_email( $data['email'] ) ) {
		$name      = trim( preg_replace( '/[^\p{L}\p{N} .\'-]/u', '', $data['nombre'] ) );
		$headers[] = 'Reply-To: ' . ( $name ? $name . ' ' : '' ) . '<' . $data['email'] . '>';
	}

	$subject = sanitize_text_field( (string) vz_opt( 'form_subject' ) );
	$subject = $subject ? $subject : __( 'Nueva solicitud de cotización', 'visitazo-core' );
	$subject .= ' · ' . $clean( $service );

	/**
	 * Permite modificar el correo antes de enviarlo.
	 */
	$mail = apply_filters(
		'visitazo_quote_mail',
		array(
			'to'      => vz_form_recipient(),
			'subject' => $subject,
			'body'    => implode( "\n", $lines ),
			'headers' => $headers,
		),
		$data
	);

	if ( $switched ) {
		restore_previous_locale();
	}
	remove_filter( 'gettext_visitazo-core', $untranslate, 99 );
	return wp_mail( $mail['to'], $mail['subject'], $mail['body'], $mail['headers'] );
}

/**
 * Guarda una copia privada.
 *
 * @param array $data    Datos.
 * @param bool  $sent    ¿Se envió el correo?
 * @param string $source Página de origen.
 * @return int
 */
function vz_store_quote( $data, $sent, $source ) {
	if ( ! vz_opt( 'form_store' ) ) {
		return 0;
	}
	$services = vz_services( false );
	$id       = wp_insert_post(
		array(
			'post_type'   => 'vz_solicitud',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s', $data['nombre'], isset( $services[ $data['servicio'] ] ) ? $services[ $data['servicio'] ] : $data['servicio'] ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	foreach ( array( 'empresa', 'email', 'telefono', 'servicio', 'localidad', 'mensaje' ) as $k ) {
		update_post_meta( $id, '_vz_' . $k, isset( $data[ $k ] ) ? $data[ $k ] : '' );
	}
	update_post_meta( $id, '_vz_source', esc_url_raw( $source ) );
	update_post_meta( $id, '_vz_mail_sent', $sent ? 1 : 0 );
	return $id;
}

/**
 * Respuesta uniforme (JSON para fetch, redirección sin JavaScript).
 *
 * @param bool   $ok      Éxito.
 * @param string $message Mensaje.
 * @param array  $errors  Errores por campo.
 * @param array  $data    Datos (para repoblar sin JS).
 * @param int    $status  Código HTTP para JSON.
 */
function vz_quote_respond( $ok, $message, $errors = array(), $data = array(), $status = 200 ) {
	$is_ajax = ! empty( $_POST['vz_ajax'] ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $is_ajax ) {
		wp_send_json(
			array(
				'success' => $ok,
				'message' => $message,
				'errors'  => (object) $errors,
			),
			$ok ? 200 : $status
		);
	}

	$back = wp_get_referer();
	$back = $back ? wp_validate_redirect( $back, home_url( '/' ) ) : home_url( '/' );
	$back = remove_query_arg( array( 'vz_quote', 'vz_t' ), $back );
	$args = array( 'vz_quote' => $ok ? 'ok' : 'error' );
	if ( ! $ok ) {
		$token = wp_generate_password( 16, false );
		unset( $data['privacidad'] );
		set_transient(
			'vz_form_' . $token,
			array(
				'message' => $message,
				'errors'  => $errors,
				'data'    => $data,
			),
			10 * MINUTE_IN_SECONDS
		);
		$args['vz_t'] = $token;
	}
	wp_safe_redirect( add_query_arg( $args, $back ) . '#vz-cotizacion' );
	exit;
}

/**
 * Responde en el idioma de la página donde está el formulario.
 *
 * @param string $locale Configuración regional enviada por el formulario.
 */
function vz_use_form_locale( $locale ) {
	$locale  = preg_replace( '/[^A-Za-z_]/', '', (string) $locale );
	$allowed = function_exists( 'pll_languages_list' ) ? (array) pll_languages_list( array( 'fields' => 'locale' ) ) : array( determine_locale() );
	if ( ! $locale || ! in_array( $locale, $allowed, true ) ) {
		return;
	}
	if ( 0 === strpos( $locale, 'es' ) ) {
		// Textos fuente en español: se usan sin traducir.
		$keep = static function ( $translation, $text ) {
			return $text;
		};
		add_filter( 'gettext_visitazo-core', $keep, 50, 2 );
	} else {
		switch_to_locale( $locale );
	}
}

/**
 * Procesa el envío.
 */
function vz_handle_quote() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verificado abajo.
	$raw = wp_unslash( $_POST );
	// phpcs:enable

	vz_use_form_locale( isset( $raw['vz_locale'] ) ? $raw['vz_locale'] : '' );

	$generic_error = __( 'No pudimos procesar tu solicitud. Recarga la página e inténtalo de nuevo.', 'visitazo-core' );

	if ( ! isset( $raw['_vz_nonce'] ) || ! wp_verify_nonce( $raw['_vz_nonce'], 'vz_quote' ) ) {
		vz_quote_respond( false, __( 'El formulario expiró. Recarga la página e inténtalo de nuevo.', 'visitazo-core' ), array(), array(), 403 );
	}

	// Campo trampa: los humanos no lo ven ni lo llenan. Se responde sin enviar nada.
	if ( ! empty( $raw['vz_website'] ) ) {
		vz_quote_respond( true, __( 'Gracias, recibimos tu solicitud.', 'visitazo-core' ) );
	}

	$elapsed = vz_check_ts( isset( $raw['vz_ts'] ) ? $raw['vz_ts'] : '' );
	if ( false === $elapsed || $elapsed > DAY_IN_SECONDS ) {
		vz_quote_respond( false, $generic_error, array(), array(), 400 );
	}
	if ( $elapsed < VZ_MIN_SECONDS ) {
		vz_quote_respond( false, __( 'El envío fue demasiado rápido. Espera unos segundos y vuelve a intentarlo.', 'visitazo-core' ), array(), array(), 429 );
	}

	list( $data, $errors ) = vz_validate_quote( $raw );
	if ( $errors ) {
		vz_quote_respond( false, __( 'Revisa los campos marcados.', 'visitazo-core' ), $errors, $data, 422 );
	}

	if ( ! vz_rate_limit_ok() ) {
		vz_quote_respond( false, __( 'Recibimos varias solicitudes desde tu conexión en poco tiempo. Inténtalo más tarde o escríbenos directamente.', 'visitazo-core' ), array(), $data, 429 );
	}

	$source = wp_get_referer();
	$source = $source ? esc_url_raw( $source ) : home_url( '/' );
	$sent   = vz_send_quote_mail( $data, $source );
	vz_store_quote( $data, $sent, $source );

	if ( ! $sent ) {
		$alt = vz_whatsapp_url() || vz_opt( 'public_email' )
			? __( ' Por favor usa los otros medios de contacto de esta página.', 'visitazo-core' )
			: '';
		vz_quote_respond( false, __( 'No pudimos enviar tu solicitud por un problema técnico del servidor de correo.', 'visitazo-core' ) . $alt, array(), $data, 500 );
	}

	do_action( 'visitazo_quote_sent', $data );
	vz_quote_respond( true, __( 'Gracias, recibimos tu solicitud. Te contactaremos pronto por el medio que nos indicaste.', 'visitazo-core' ) );
}
add_action( 'admin_post_nopriv_vz_quote', 'vz_handle_quote' );
add_action( 'admin_post_vz_quote', 'vz_handle_quote' );

/**
 * [visitazo_cotizacion variante="completa|breve"]
 *
 * @param array $atts Atributos.
 * @return string
 */
function vz_shortcode_quote( $atts ) {
	$atts = shortcode_atts( array( 'variante' => 'completa' ), $atts, 'visitazo_cotizacion' );
	$full = 'breve' !== $atts['variante'];
	$uid  = wp_unique_id( 'vzq' );

	// Estado tras un envío sin JavaScript.
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state  = isset( $_GET['vz_quote'] ) ? sanitize_key( $_GET['vz_quote'] ) : '';
	$token  = isset( $_GET['vz_t'] ) ? sanitize_key( $_GET['vz_t'] ) : '';
	$preset = isset( $_GET['servicio'] ) ? sanitize_key( $_GET['servicio'] ) : '';
	// phpcs:enable
	$saved  = $token ? get_transient( 'vz_form_' . $token ) : false;
	$errors = $saved && isset( $saved['errors'] ) ? (array) $saved['errors'] : array();
	$old    = $saved && isset( $saved['data'] ) ? (array) $saved['data'] : array();
	$val    = static function ( $k ) use ( $old ) {
		return isset( $old[ $k ] ) ? (string) $old[ $k ] : '';
	};
	$static_index = (int) wp_cache_get( 'vz_form_count', 'visitazo' );
	wp_cache_set( 'vz_form_count', $static_index + 1, 'visitazo' );
	$anchor = 0 === $static_index ? ' id="vz-cotizacion"' : '';

	if ( 'ok' === $state && 0 === $static_index ) {
		return '<div class="vz-form-wrap"' . $anchor . '><div class="vz-form-success" role="status" tabindex="-1"><p><strong>' . esc_html__( 'Gracias, recibimos tu solicitud.', 'visitazo-core' ) . '</strong></p><p>' . esc_html__( 'Te contactaremos pronto por el medio que nos indicaste.', 'visitazo-core' ) . '</p></div></div>';
	}

	$services = vz_services();
	$areas    = vz_areas();
	$selected = $val( 'servicio' ) ? $val( 'servicio' ) : $preset;
	$privacy  = vz_privacy_url();

	$err = static function ( $field ) use ( $errors, $uid ) {
		$msg = isset( $errors[ $field ] ) ? $errors[ $field ] : '';
		return '<p class="vz-field__error" id="' . esc_attr( $uid . '-' . $field . '-err' ) . '"' . ( $msg ? '' : ' hidden' ) . '>' . esc_html( $msg ) . '</p>';
	};
	$inv = static function ( $field ) use ( $errors ) {
		return isset( $errors[ $field ] ) ? ' aria-invalid="true"' : '';
	};
	$req = ' <span class="vz-req">' . esc_html__( '(obligatorio)', 'visitazo-core' ) . '</span>';

	ob_start();
	?>
	<div class="vz-form-wrap"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<form class="vz-form<?php echo $full ? '' : ' vz-form--brief'; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-vz-form>
		<div class="vz-form__status" role="alert" aria-live="assertive"<?php echo $saved ? '' : ' hidden'; ?>><?php echo $saved ? esc_html( $saved['message'] ) : ''; ?></div>

		<input type="hidden" name="action" value="vz_quote">
		<input type="hidden" name="vz_locale" value="<?php echo esc_attr( determine_locale() ); ?>">
		<input type="hidden" name="_vz_nonce" value="<?php echo esc_attr( wp_create_nonce( 'vz_quote' ) ); ?>">
		<input type="hidden" name="vz_ts" value="<?php echo esc_attr( vz_sign_ts( time() ) ); ?>">
		<div class="vz-hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-web"><?php esc_html_e( 'No llenes este campo', 'visitazo-core' ); ?></label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-web" name="vz_website" tabindex="-1" autocomplete="off">
		</div>

		<div class="vz-field">
			<label for="<?php echo esc_attr( $uid ); ?>-nombre"><?php esc_html_e( 'Nombre', 'visitazo-core' ); ?><?php echo $req; // phpcs:ignore ?></label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-nombre" name="nombre" autocomplete="name" required minlength="2" maxlength="100" value="<?php echo esc_attr( $val( 'nombre' ) ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-nombre-err"<?php echo $inv( 'nombre' ); // phpcs:ignore ?>>
			<?php echo $err( 'nombre' ); // phpcs:ignore ?>
		</div>

		<div class="vz-field">
			<label for="<?php echo esc_attr( $uid ); ?>-empresa"><?php esc_html_e( 'Empresa o inmobiliaria', 'visitazo-core' ); ?> <span class="vz-req"><?php esc_html_e( '(opcional)', 'visitazo-core' ); ?></span></label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-empresa" name="empresa" autocomplete="organization" maxlength="120" value="<?php echo esc_attr( $val( 'empresa' ) ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-empresa-err"<?php echo $inv( 'empresa' ); // phpcs:ignore ?>>
			<?php echo $err( 'empresa' ); // phpcs:ignore ?>
		</div>

		<fieldset class="vz-fieldset" aria-describedby="<?php echo esc_attr( $uid ); ?>-contacto-hint <?php echo esc_attr( $uid ); ?>-contacto-err">
			<legend><?php esc_html_e( '¿Cómo te contactamos?', 'visitazo-core' ); ?></legend>
			<p class="vz-hint" id="<?php echo esc_attr( $uid ); ?>-contacto-hint"><?php esc_html_e( 'Indica al menos uno: correo o teléfono/WhatsApp.', 'visitazo-core' ); ?></p>
			<div class="vz-row">
				<div class="vz-field">
					<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Correo electrónico', 'visitazo-core' ); ?></label>
					<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="email" autocomplete="email" inputmode="email" maxlength="120" value="<?php echo esc_attr( $val( 'email' ) ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-email-err"<?php echo $inv( 'email' ); // phpcs:ignore ?>>
					<?php echo $err( 'email' ); // phpcs:ignore ?>
				</div>
				<div class="vz-field">
					<label for="<?php echo esc_attr( $uid ); ?>-telefono"><?php esc_html_e( 'Teléfono o WhatsApp', 'visitazo-core' ); ?></label>
					<input type="tel" id="<?php echo esc_attr( $uid ); ?>-telefono" name="telefono" autocomplete="tel" inputmode="tel" maxlength="25" value="<?php echo esc_attr( $val( 'telefono' ) ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-telefono-err"<?php echo $inv( 'telefono' ); // phpcs:ignore ?>>
					<?php echo $err( 'telefono' ); // phpcs:ignore ?>
				</div>
			</div>
			<?php echo $err( 'contacto' ); // phpcs:ignore ?>
		</fieldset>

		<div class="vz-row">
			<div class="vz-field">
				<label for="<?php echo esc_attr( $uid ); ?>-servicio"><?php esc_html_e( 'Servicio de interés', 'visitazo-core' ); ?><?php echo $req; // phpcs:ignore ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-servicio" name="servicio" required aria-describedby="<?php echo esc_attr( $uid ); ?>-servicio-err"<?php echo $inv( 'servicio' ); // phpcs:ignore ?>>
					<option value=""><?php esc_html_e( 'Selecciona una opción', 'visitazo-core' ); ?></option>
					<?php foreach ( $services as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $selected, $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo $err( 'servicio' ); // phpcs:ignore ?>
			</div>
			<div class="vz-field">
				<label for="<?php echo esc_attr( $uid ); ?>-localidad"><?php esc_html_e( 'Ubicación de la propiedad', 'visitazo-core' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-localidad" name="localidad" maxlength="120" placeholder="<?php esc_attr_e( 'Colonia o desarrollo', 'visitazo-core' ); ?>" list="<?php echo esc_attr( $uid ); ?>-areas" value="<?php echo esc_attr( $val( 'localidad' ) ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-localidad-err"<?php echo $inv( 'localidad' ); // phpcs:ignore ?>>
				<?php if ( $areas ) : ?>
				<datalist id="<?php echo esc_attr( $uid ); ?>-areas">
					<?php foreach ( $areas as $area ) : ?>
						<option value="<?php echo esc_attr( $area ); ?>"></option>
					<?php endforeach; ?>
				</datalist>
				<?php endif; ?>
				<?php echo $err( 'localidad' ); // phpcs:ignore ?>
			</div>
		</div>

		<div class="vz-field">
			<label for="<?php echo esc_attr( $uid ); ?>-mensaje"><?php esc_html_e( 'Información adicional', 'visitazo-core' ); ?></label>
			<textarea id="<?php echo esc_attr( $uid ); ?>-mensaje" name="mensaje" rows="<?php echo $full ? 5 : 4; ?>" maxlength="2000" placeholder="<?php esc_attr_e( 'Tipo de propiedad, tamaño, canales donde se publicará y fecha tentativa', 'visitazo-core' ); ?>" aria-describedby="<?php echo esc_attr( $uid ); ?>-mensaje-err"<?php echo $inv( 'mensaje' ); // phpcs:ignore ?>><?php echo esc_textarea( $val( 'mensaje' ) ); ?></textarea>
			<?php echo $err( 'mensaje' ); // phpcs:ignore ?>
		</div>

		<div class="vz-field vz-field--check">
			<input type="checkbox" id="<?php echo esc_attr( $uid ); ?>-privacidad" name="privacidad" value="1" required aria-describedby="<?php echo esc_attr( $uid ); ?>-privacidad-err"<?php echo $inv( 'privacidad' ); // phpcs:ignore ?>>
			<label for="<?php echo esc_attr( $uid ); ?>-privacidad">
				<?php
				if ( $privacy ) {
					printf(
						/* translators: %s: enlace al aviso de privacidad */
						esc_html__( 'He leído y acepto el %s.', 'visitazo-core' ),
						'<a href="' . esc_url( $privacy ) . '" target="_blank" rel="noopener">' . esc_html__( 'aviso de privacidad', 'visitazo-core' ) . '</a>'
					);
				} else {
					esc_html_e( 'He leído y acepto el aviso de privacidad.', 'visitazo-core' );
				}
				echo $req; // phpcs:ignore
				?>
			</label>
			<?php echo $err( 'privacidad' ); // phpcs:ignore ?>
		</div>

		<div class="wp-block-buttons"><div class="wp-block-button vz-arrow">
			<button type="submit" class="wp-block-button__link wp-element-button vz-form__submit"><?php esc_html_e( 'Solicitar cotización', 'visitazo-core' ); ?></button>
		</div></div>
	</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'visitazo_cotizacion', 'vz_shortcode_quote' );

/**
 * Detalle de la solicitud en el administrador.
 */
add_action(
	'add_meta_boxes_vz_solicitud',
	static function () {
		add_meta_box(
			'vz_request_detail',
			__( 'Detalle de la solicitud', 'visitazo-core' ),
			static function ( $post ) {
				$services = vz_services();
				$rows     = array(
					__( 'Empresa', 'visitazo-core' )   => get_post_meta( $post->ID, '_vz_empresa', true ),
					__( 'Correo', 'visitazo-core' )    => get_post_meta( $post->ID, '_vz_email', true ),
					__( 'Teléfono', 'visitazo-core' )  => get_post_meta( $post->ID, '_vz_telefono', true ),
					__( 'Servicio', 'visitazo-core' )  => ( static function ( $s ) use ( $services ) {
						return isset( $services[ $s ] ) ? $services[ $s ] : $s;
					} )( get_post_meta( $post->ID, '_vz_servicio', true ) ),
					__( 'Localidad', 'visitazo-core' ) => get_post_meta( $post->ID, '_vz_localidad', true ),
					__( 'Mensaje', 'visitazo-core' )   => get_post_meta( $post->ID, '_vz_mensaje', true ),
					__( 'Origen', 'visitazo-core' )    => get_post_meta( $post->ID, '_vz_source', true ),
					__( 'Correo enviado', 'visitazo-core' ) => get_post_meta( $post->ID, '_vz_mail_sent', true ) ? __( 'Sí', 'visitazo-core' ) : __( 'No (revisa la configuración de correo)', 'visitazo-core' ),
				);
				echo '<table class="widefat striped"><tbody>';
				foreach ( $rows as $label => $value ) {
					echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( (string) $value ) ) . '</td></tr>';
				}
				echo '</tbody></table>';
			},
			'vz_solicitud',
			'normal',
			'high'
		);
	}
);

/**
 * Columna de estado del correo.
 */
add_filter(
	'manage_vz_solicitud_posts_columns',
	static function ( $cols ) {
		$cols['vz_mail'] = __( 'Correo enviado', 'visitazo-core' );
		return $cols;
	}
);
add_action(
	'manage_vz_solicitud_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'vz_mail' === $col ) {
			echo get_post_meta( $post_id, '_vz_mail_sent', true ) ? esc_html__( 'Sí', 'visitazo-core' ) : '<strong style="color:#B32D2E">' . esc_html__( 'No', 'visitazo-core' ) . '</strong>';
		}
	},
	10,
	2
);

/**
 * Eliminación automática según el plazo de conservación.
 */
function vz_cleanup_requests() {
	$days = max( 1, (int) vz_opt( 'form_retention' ) );
	$old  = get_posts(
		array(
			'post_type'      => 'vz_solicitud',
			'post_status'    => 'any',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'date_query'     => array( array( 'before' => $days . ' days ago' ) ),
		)
	);
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
}
add_action( 'vz_cleanup_requests', 'vz_cleanup_requests' );

/**
 * Aviso si hay solicitudes cuyo correo no se envió.
 */
add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$failed = get_posts(
			array(
				'post_type'      => 'vz_solicitud',
				'post_status'    => 'private',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_vz_mail_sent', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => '0', // phpcs:ignore WordPress.DB.SlowDBQuery
				'date_query'     => array( array( 'after' => '7 days ago' ) ),
			)
		);
		if ( $failed ) {
			echo '<div class="notice notice-error"><p>' . wp_kses_post(
				sprintf(
					/* translators: %s: URL */
					__( 'VISITAZO: hay solicitudes recientes cuyo correo no pudo enviarse. Revísalas en <a href="%s">Solicitudes</a> y configura el SMTP (ver README).', 'visitazo-core' ),
					esc_url( admin_url( 'edit.php?post_type=vz_solicitud' ) )
				)
			) . '</p></div>';
		}
	}
);
