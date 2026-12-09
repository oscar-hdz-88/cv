<?php
/**
 * Página de ajustes: Ajustes › VISITAZO.
 *
 * @package VisitazoCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	static function () {
		add_options_page( __( 'VISITAZO', 'visitazo-core' ), __( 'VISITAZO', 'visitazo-core' ), 'manage_options', 'visitazo', 'vz_settings_page' );
	}
);

add_action(
	'admin_init',
	static function () {
		register_setting(
			'visitazo',
			'visitazo_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'vz_sanitize_settings',
				'default'           => vz_default_settings(),
			)
		);
	}
);

/**
 * Sanea todos los ajustes. Conserva los valores de pestañas no enviadas.
 *
 * @param array $in Entrada.
 * @return array
 */
function vz_sanitize_settings( $in ) {
	$cur = vz_settings();
	$in  = is_array( $in ) ? $in : array();
	$out = $cur;

	$text = array( 'business_name', 'form_subject' );
	foreach ( $text as $k ) {
		if ( isset( $in[ $k ] ) ) {
			$out[ $k ] = sanitize_text_field( $in[ $k ] );
		}
	}
	foreach ( array( 'business_desc', 'whatsapp_message', 'area_served', 'form_services' ) as $k ) {
		if ( isset( $in[ $k ] ) ) {
			$out[ $k ] = sanitize_textarea_field( $in[ $k ] );
		}
	}
	foreach ( array( 'public_email', 'form_recipient' ) as $k ) {
		if ( isset( $in[ $k ] ) ) {
			$v         = sanitize_email( $in[ $k ] );
			$out[ $k ] = is_email( $v ) ? $v : '';
		}
	}
	if ( isset( $in['public_phone'] ) ) {
		$out['public_phone'] = preg_replace( '/[^0-9+\-\s()]/', '', $in['public_phone'] );
	}
	if ( isset( $in['whatsapp'] ) ) {
		$digits          = preg_replace( '/\D+/', '', $in['whatsapp'] );
		$out['whatsapp'] = ( strlen( $digits ) >= 10 && strlen( $digits ) <= 15 ) ? $digits : '';
		if ( '' !== trim( $in['whatsapp'] ) && '' === $out['whatsapp'] ) {
			add_settings_error( 'visitazo_settings', 'wa', __( 'El número de WhatsApp debe tener entre 10 y 15 dígitos en formato internacional (p. ej. 52 + 10 dígitos). Se dejó vacío y el botón permanece oculto.', 'visitazo-core' ) );
		}
	}
	foreach ( array( 'instagram', 'facebook', 'tiktok', 'youtube' ) as $k ) {
		if ( isset( $in[ $k ] ) ) {
			$out[ $k ] = esc_url_raw( $in[ $k ], array( 'https' ) );
		}
	}
	foreach ( array( 'form_retention' => array( 1, 3650 ), 'form_rate_limit' => array( 1, 100 ), 'privacy_page_id' => array( 0, PHP_INT_MAX ), 'og_image_id' => array( 0, PHP_INT_MAX ) ) as $k => $range ) {
		if ( isset( $in[ $k ] ) ) {
			$out[ $k ] = min( $range[1], max( $range[0], absint( $in[ $k ] ) ) );
		}
	}

	// Casillas: solo se procesan si su pestaña se envió.
	$tab_boxes = array(
		'negocio'    => array( 'whatsapp_float' ),
		'formulario' => array( 'form_store', 'phase3_enable' ),
		'seo'        => array( 'seo_enable', 'schema_enable' ),
	);
	$tab = isset( $in['_tab'] ) ? sanitize_key( $in['_tab'] ) : '';
	if ( isset( $tab_boxes[ $tab ] ) ) {
		foreach ( $tab_boxes[ $tab ] as $k ) {
			$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
		}
	}

	if ( isset( $in['portfolio_mode'] ) ) {
		$out['portfolio_mode'] = in_array( $in['portfolio_mode'], array( 'auto', 'hide', 'show' ), true ) ? $in['portfolio_mode'] : 'auto';
	}

	$patterns = array(
		'ga4_id'   => '/^G-[A-Z0-9]{4,20}$/',
		'gtm_id'   => '/^GTM-[A-Z0-9]{4,12}$/',
		'pixel_id' => '/^\d{6,20}$/',
	);
	foreach ( $patterns as $k => $re ) {
		if ( isset( $in[ $k ] ) ) {
			$v         = strtoupper( trim( (string) $in[ $k ] ) );
			$out[ $k ] = preg_match( $re, $v ) ? $v : '';
			if ( '' !== $v && '' === $out[ $k ] ) {
				/* translators: %s: valor */
				add_settings_error( 'visitazo_settings', $k, sprintf( __( 'Identificador no válido: %s. Se dejó vacío.', 'visitazo-core' ), esc_html( $v ) ) );
			}
		}
	}
	return $out;
}

/**
 * Acciones de la pestaña Herramientas.
 */
add_action(
	'admin_post_vz_tools',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permisos suficientes.', 'visitazo-core' ) );
		}
		check_admin_referer( 'vz_tools' );
		$task = isset( $_POST['vz_task'] ) ? sanitize_key( $_POST['vz_task'] ) : '';
		$log  = array();
		switch ( $task ) {
			case 'setup':
				$log = vz_run_setup();
				break;
			case 'v2_apply':
				$log = vz_v2_apply( isset( $_POST['vz_pages'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['vz_pages'] ) ) : array(), ! empty( $_POST['vz_v2_services'] ) );
				break;
			case 'v2_restore':
				$log = vz_v2_restore( isset( $_POST['vz_pages'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['vz_pages'] ) ) : array() );
				break;
			case 'demo_delete':
				$log = vz_delete_demo_projects();
				break;
			case 'test_mail':
				delete_transient( 'vz_last_mail_error' );
				$to   = vz_form_recipient();
				$ok   = wp_mail( $to, __( 'Prueba de correo — VISITAZO', 'visitazo-core' ), __( 'Si recibes este mensaje, el sitio puede enviar correos al destinatario del formulario.', 'visitazo-core' ) );
				$err  = get_transient( 'vz_last_mail_error' );
				/* translators: %s: correo */
				$log[] = $ok ? sprintf( __( 'WordPress entregó el mensaje de prueba al servidor de correo para %s. Revisa la bandeja de entrada y la carpeta de spam para confirmar la recepción.', 'visitazo-core' ), $to )
					/* translators: %s: error */
					: sprintf( __( 'El envío falló: %s', 'visitazo-core' ), $err ? $err : __( 'error desconocido', 'visitazo-core' ) );
				break;
		}
		set_transient( 'vz_tools_log_' . get_current_user_id(), $log, MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'options-general.php?page=visitazo&tab=herramientas' ) );
		exit;
	}
);

/**
 * Campo de texto.
 *
 * @param string $key   Clave.
 * @param string $label Etiqueta.
 * @param string $help  Ayuda.
 * @param string $type  Tipo.
 */
function vz_field( $key, $label, $help = '', $type = 'text' ) {
	$s   = vz_settings();
	$id  = 'vz_' . $key;
	$val = isset( $s[ $key ] ) ? $s[ $key ] : '';
	echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		echo '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="visitazo_settings[' . esc_attr( $key ) . ']">' . esc_textarea( $val ) . '</textarea>';
	} elseif ( 'checkbox' === $type ) {
		echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="visitazo_settings[' . esc_attr( $key ) . ']" value="1" ' . checked( (bool) $val, true, false ) . '> ' . esc_html( $help ) . '</label>';
		$help = '';
	} else {
		echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="visitazo_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $val ) . '">';
	}
	if ( $help ) {
		echo '<p class="description">' . wp_kses_post( $help ) . '</p>';
	}
	echo '</td></tr>';
}

/**
 * Página de ajustes.
 */
function vz_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$tabs = array(
		'negocio'      => __( 'Negocio y contacto', 'visitazo-core' ),
		'formulario'   => __( 'Formulario', 'visitazo-core' ),
		'seo'          => __( 'SEO', 'visitazo-core' ),
		'analitica'    => __( 'Analítica', 'visitazo-core' ),
		'herramientas' => __( 'Herramientas', 'visitazo-core' ),
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$tab = isset( $_GET['tab'] ) && isset( $tabs[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'negocio';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'VISITAZO', 'visitazo-core' ); ?></h1>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $k => $label ) : ?>
				<a class="nav-tab <?php echo $k === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'options-general.php?page=visitazo&tab=' . $k ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'herramientas' === $tab ) : ?>
			<?php vz_tools_tab(); ?>
		<?php else : ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'visitazo' ); ?>
			<input type="hidden" name="visitazo_settings[_tab]" value="<?php echo esc_attr( $tab ); ?>">
			<table class="form-table" role="presentation">
			<?php
			if ( 'negocio' === $tab ) {
				vz_field( 'business_name', __( 'Nombre comercial', 'visitazo-core' ) );
				vz_field( 'business_desc', __( 'Descripción breve', 'visitazo-core' ), __( 'Se usa como metadescripción por defecto y en los datos estructurados.', 'visitazo-core' ), 'textarea' );
				vz_field( 'public_email', __( 'Correo público', 'visitazo-core' ), __( 'Se muestra en el pie y en Contacto. Vacío = oculto.', 'visitazo-core' ), 'email' );
				vz_field( 'public_phone', __( 'Teléfono público', 'visitazo-core' ), __( 'Opcional. Vacío = oculto.', 'visitazo-core' ) );
				vz_field( 'whatsapp', __( 'WhatsApp comercial', 'visitazo-core' ), __( 'Formato internacional, solo dígitos: código de país + número. Ej. México: 52 seguido de 10 dígitos. <strong>Si queda vacío, todos los botones de WhatsApp se ocultan.</strong>', 'visitazo-core' ) );
				vz_field( 'whatsapp_message', __( 'Mensaje prellenado', 'visitazo-core' ), '', 'textarea' );
				vz_field( 'whatsapp_float', __( 'Botón flotante', 'visitazo-core' ), __( 'Mostrar botón flotante de WhatsApp en todas las páginas', 'visitazo-core' ), 'checkbox' );
				vz_field( 'area_served', __( 'Localidades atendidas', 'visitazo-core' ), __( 'Una por línea. Se usan en el formulario y en los datos estructurados (areaServed). Confirma la cobertura real antes de publicar.', 'visitazo-core' ), 'textarea' );
				vz_field( 'instagram', 'Instagram', __( 'URL completa (https://…). Vacío = oculto.', 'visitazo-core' ), 'url' );
				vz_field( 'facebook', 'Facebook', '', 'url' );
				vz_field( 'tiktok', 'TikTok', '', 'url' );
				vz_field( 'youtube', 'YouTube', '', 'url' );
				$mode = (string) vz_opt( 'portfolio_mode' );
				echo '<tr><th scope="row"><label for="vz_portfolio_mode">' . esc_html__( 'Portafolio', 'visitazo-core' ) . '</label></th><td><select id="vz_portfolio_mode" name="visitazo_settings[portfolio_mode]">';
				foreach ( array(
					'auto' => __( 'Automático: mostrar solo cuando haya proyectos reales publicados', 'visitazo-core' ),
					'hide' => __( 'Ocultar la sección, el botón «Ver portafolio» y el enlace del menú', 'visitazo-core' ),
					'show' => __( 'Mostrar siempre', 'visitazo-core' ),
				) as $k => $label ) {
					echo '<option value="' . esc_attr( $k ) . '" ' . selected( $mode, $k, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select><p class="description">' . esc_html__( 'Los proyectos de demostración no cuentan como proyectos reales.', 'visitazo-core' ) . '</p></td></tr>';
			} elseif ( 'formulario' === $tab ) {
				vz_field( 'form_recipient', __( 'Correo que recibe las solicitudes', 'visitazo-core' ), sprintf( /* translators: %s: correo */ __( 'Vacío = correo del administrador (%s).', 'visitazo-core' ), esc_html( get_option( 'admin_email' ) ) ), 'email' );
				vz_field( 'form_subject', __( 'Asunto del correo', 'visitazo-core' ) );
				vz_field( 'form_services', __( 'Servicios del formulario', 'visitazo-core' ), __( 'Uno por línea con el formato <code>clave|Etiqueta visible</code>. La clave se usa en enlaces como <code>/contacto/?servicio=dron</code>.', 'visitazo-core' ), 'textarea' );
				vz_field( 'phase3_enable', __( 'Servicios de Fase 3', 'visitazo-core' ), __( 'Ofrecer en el formulario las opciones de campañas y generación de prospectos (claves marketing, campanas, ads, prospectos, leads). Déjalo desactivado hasta confirmar la capacidad operativa.', 'visitazo-core' ), 'checkbox' );
				vz_field( 'form_store', __( 'Copia en el administrador', 'visitazo-core' ), __( 'Guardar una copia privada de cada solicitud (menú «Solicitudes»), útil si el correo falla', 'visitazo-core' ), 'checkbox' );
				vz_field( 'form_retention', __( 'Conservar copias (días)', 'visitazo-core' ), __( 'Después de este plazo se eliminan automáticamente. Indícalo también en el aviso de privacidad.', 'visitazo-core' ), 'number' );
				vz_field( 'form_rate_limit', __( 'Límite por hora', 'visitazo-core' ), __( 'Máximo de solicitudes aceptadas por hora desde una misma conexión.', 'visitazo-core' ), 'number' );
				echo '<tr><th scope="row"><label for="vz_privacy_page_id">' . esc_html__( 'Página del aviso de privacidad', 'visitazo-core' ) . '</label></th><td>';
				wp_dropdown_pages(
					array(
						'name'              => 'visitazo_settings[privacy_page_id]',
						'id'                => 'vz_privacy_page_id',
						'selected'          => (int) vz_opt( 'privacy_page_id' ),
						'show_option_none'  => esc_html__( '— Usar la página de privacidad de WordPress —', 'visitazo-core' ),
						'option_none_value' => 0,
					)
				);
				echo '</td></tr>';
				echo '<tr><th scope="row">' . esc_html__( 'Envío de correo', 'visitazo-core' ) . '</th><td><p>' . ( vz_smtp_configured() ? esc_html__( 'SMTP configurado mediante constantes en wp-config.php.', 'visitazo-core' ) : esc_html__( 'Sin SMTP propio: se usa la función de correo del hosting o el plugin SMTP que tengas activo. Consulta el README para configurar SMTP y prueba el envío en «Herramientas».', 'visitazo-core' ) ) . '</p></td></tr>';
			} elseif ( 'seo' === $tab ) {
				if ( vz_other_seo_plugin() ) {
					echo '<tr><td colspan="2"><div class="notice notice-info inline"><p>' . esc_html__( 'Se detectó otro plugin SEO: VISITAZO no imprimirá metadatos ni datos estructurados para evitar duplicados.', 'visitazo-core' ) . '</p></div></td></tr>';
				}
				vz_field( 'seo_enable', __( 'Metadatos', 'visitazo-core' ), __( 'Título, metadescripción, robots y Open Graph por página', 'visitazo-core' ), 'checkbox' );
				vz_field( 'schema_enable', __( 'Datos estructurados', 'visitazo-core' ), __( 'Publicar JSON-LD del negocio y sus servicios (solo con datos configurados aquí)', 'visitazo-core' ), 'checkbox' );
				vz_field( 'og_image_id', __( 'Imagen para compartir (ID de medio)', 'visitazo-core' ), __( 'ID de una imagen de 1200×630 px de la biblioteca de medios. Vacío = imagen predeterminada del tema.', 'visitazo-core' ), 'number' );
				echo '<tr><th scope="row">' . esc_html__( 'Sitemap', 'visitazo-core' ) . '</th><td><p><a href="' . esc_url( home_url( '/wp-sitemap.xml' ) ) . '" target="_blank" rel="noopener">' . esc_html( home_url( '/wp-sitemap.xml' ) ) . '</a></p><p class="description">' . esc_html__( 'Sitemap nativo de WordPress. Envíalo en Google Search Console una vez publicado el sitio.', 'visitazo-core' ) . '</p></td></tr>';
			} elseif ( 'analitica' === $tab ) {
				echo '<tr><td colspan="2"><p>' . esc_html__( 'Deja estos campos vacíos si no usarás analítica: no se cargará ningún script ni aviso de cookies. Si completas alguno, se mostrará un aviso de consentimiento y las etiquetas solo se cargarán cuando el visitante acepte.', 'visitazo-core' ) . '</p><p>' . esc_html__( 'Eventos enviados (sin datos personales): generate_lead (solo tras un envío exitoso), quote_click, whatsapp_click, email_click y portfolio_view.', 'visitazo-core' ) . '</p></td></tr>';
				vz_field( 'gtm_id', __( 'Google Tag Manager', 'visitazo-core' ), __( 'Formato GTM-XXXXXXX. Si usas GTM, configura GA4 dentro de GTM y deja vacío el campo GA4.', 'visitazo-core' ) );
				vz_field( 'ga4_id', __( 'Google Analytics 4', 'visitazo-core' ), __( 'Formato G-XXXXXXXXXX.', 'visitazo-core' ) );
				vz_field( 'pixel_id', __( 'Meta Pixel', 'visitazo-core' ), __( 'Identificador numérico del píxel.', 'visitazo-core' ) );
			}
			?>
			</table>
			<?php submit_button(); ?>
		</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Pestaña Herramientas.
 */
function vz_tools_tab() {
	$log = get_transient( 'vz_tools_log_' . get_current_user_id() );
	if ( $log ) {
		delete_transient( 'vz_tools_log_' . get_current_user_id() );
		echo '<div class="notice notice-info"><ul>';
		foreach ( (array) $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
	$buttons = array(
		'setup'       => array( __( 'Crear páginas iniciales y menú', 'visitazo-core' ), __( 'Crea Inicio, Servicios, Portafolio, Nosotros, Contacto y Aviso de privacidad con los patrones del tema, define la portada y crea el menú principal. No modifica páginas existentes con el mismo slug.', 'visitazo-core' ), 'primary' ),
		'test_mail'   => array( __( 'Enviar correo de prueba', 'visitazo-core' ), sprintf( /* translators: %s: correo */ __( 'Envía un mensaje a %s para verificar la configuración de correo.', 'visitazo-core' ), vz_form_recipient() ), 'secondary' ),
		'demo_delete' => array( __( 'Eliminar proyectos de demostración', 'visitazo-core' ), __( 'Borra definitivamente los proyectos de demostración y sus imágenes. No afecta a proyectos reales.', 'visitazo-core' ), 'delete' ),
	);
	echo '<table class="form-table" role="presentation">';
	foreach ( $buttons as $task => $b ) {
		echo '<tr><th scope="row">' . esc_html( $b[0] ) . '</th><td><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'vz_tools' );
		echo '<input type="hidden" name="action" value="vz_tools"><input type="hidden" name="vz_task" value="' . esc_attr( $task ) . '">';
		submit_button( $b[0], $b[2], 'submit', false );
		echo '<p class="description">' . esc_html( $b[1] ) . '</p></form></td></tr>';
	}
	echo '</table>';
	vz_v2_tools_section();
}

/**
 * Enlace a ajustes en la lista de plugins.
 */
add_filter(
	'plugin_action_links_' . plugin_basename( VISITAZO_CORE_FILE ),
	static function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=visitazo' ) ) . '">' . esc_html__( 'Ajustes', 'visitazo-core' ) . '</a>' );
		return $links;
	}
);
