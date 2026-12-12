/**
 * VISITAZO Core — comportamiento del frontend, sin dependencias.
 * Formulario (validación + envío), filtros del portafolio, video diferido,
 * consentimiento de cookies y eventos analíticos sin datos personales.
 */
( function () {
	'use strict';

	var D = window.vzData || {};
	var T = D.i18n || {};
	var cfg = D.tracking || {};
	var CONSENT_KEY = 'vz_consent';
	var loaded = false;

	/* ---------- Consentimiento y analítica ---------- */

	function hasTracking() {
		return !! ( cfg.ga4 || cfg.gtm || cfg.pixel );
	}

	function getConsent() {
		try {
			var v = window.localStorage.getItem( CONSENT_KEY );
			if ( v ) {
				return v;
			}
		} catch ( e ) {}
		var m = document.cookie.match( /(?:^|;\s*)vz_consent=(granted|denied)/ );
		return m ? m[ 1 ] : '';
	}

	function setConsent( value ) {
		try {
			window.localStorage.setItem( CONSENT_KEY, value );
		} catch ( e ) {}
		document.cookie = 'vz_consent=' + value + ';path=/;max-age=' + 60 * 60 * 24 * 180 + ';SameSite=Lax' + ( location.protocol === 'https:' ? ';Secure' : '' );
	}

	function addScript( src ) {
		var s = document.createElement( 'script' );
		s.async = true;
		s.src = src;
		document.head.appendChild( s );
	}

	function loadTags() {
		if ( loaded || ! hasTracking() ) {
			return;
		}
		loaded = true;
		window.dataLayer = window.dataLayer || [];
		if ( typeof window.gtag !== 'function' ) {
			window.gtag = function () {
				window.dataLayer.push( arguments );
			};
		}
		window.gtag( 'consent', 'update', {
			ad_storage: 'granted',
			analytics_storage: 'granted',
			ad_user_data: 'granted',
			ad_personalization: 'granted',
		} );
		if ( cfg.gtm ) {
			window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js' } );
			addScript( 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( cfg.gtm ) );
		}
		if ( cfg.ga4 ) {
			addScript( 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent( cfg.ga4 ) );
			window.gtag( 'js', new Date() );
			window.gtag( 'config', cfg.ga4 );
		}
		if ( cfg.pixel ) {
			/* Fragmento estándar de Meta Pixel, cargado solo tras consentimiento. */
			( function ( f, b, e, v, n, t, s ) {
				if ( f.fbq ) {
					return;
				}
				n = f.fbq = function () {
					n.callMethod ? n.callMethod.apply( n, arguments ) : n.queue.push( arguments );
				};
				if ( ! f._fbq ) {
					f._fbq = n;
				}
				n.push = n;
				n.loaded = true;
				n.version = '2.0';
				n.queue = [];
				t = b.createElement( e );
				t.async = true;
				t.src = v;
				s = b.getElementsByTagName( e )[ 0 ];
				s.parentNode.insertBefore( t, s );
			} )( window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js' );
			window.fbq( 'init', cfg.pixel );
			window.fbq( 'track', 'PageView' );
		}
		flushQueue();
	}

	var queue = [];
	function flushQueue() {
		while ( queue.length ) {
			var q = queue.shift();
			send( q[ 0 ], q[ 1 ] );
		}
	}

	var PIXEL_MAP = {
		generate_lead: [ 'track', 'Lead' ],
		portfolio_view: [ 'track', 'ViewContent' ],
		whatsapp_click: [ 'track', 'Contact' ],
		email_click: [ 'track', 'Contact' ],
		quote_click: [ 'trackCustom', 'QuoteClick' ],
	};

	function send( name, params ) {
		if ( cfg.gtm ) {
			var o = { event: name };
			for ( var k in params ) {
				o[ k ] = params[ k ];
			}
			window.dataLayer.push( o );
		} else if ( cfg.ga4 && window.gtag ) {
			window.gtag( 'event', name, params );
		}
		if ( cfg.pixel && window.fbq && PIXEL_MAP[ name ] ) {
			window.fbq( PIXEL_MAP[ name ][ 0 ], PIXEL_MAP[ name ][ 1 ], params );
		}
	}

	/**
	 * Registra un evento. Solo parámetros no personales (servicio, categoría).
	 * Sin consentimiento, el evento se descarta.
	 */
	function track( name, params ) {
		params = params || {};
		document.dispatchEvent( new CustomEvent( 'visitazo:track', { detail: { name: name, params: params } } ) );
		if ( ! hasTracking() || getConsent() !== 'granted' ) {
			return;
		}
		if ( ! loaded ) {
			queue.push( [ name, params ] );
			return;
		}
		send( name, params );
	}
	window.vzTrack = track;

	function initConsent() {
		var box = document.querySelector( '[data-vz-consent]' );
		if ( ! hasTracking() || ! box ) {
			return;
		}
		var state = getConsent();
		if ( state === 'granted' ) {
			loadTags();
		} else if ( ! state ) {
			box.hidden = false;
		}
		box.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '[data-vz-consent-choice]' );
			if ( ! btn ) {
				return;
			}
			var choice = btn.getAttribute( 'data-vz-consent-choice' );
			setConsent( choice );
			box.hidden = true;
			if ( choice === 'granted' ) {
				loadTags();
			} else if ( loaded ) {
				/* Si retira el consentimiento, se recarga para descargar las etiquetas. */
				window.location.reload();
			}
		} );
		document.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '[data-vz-consent-open]' ) ) {
				box.hidden = false;
				var first = box.querySelector( 'button' );
				if ( first ) {
					first.focus();
				}
			}
		} );
	}

	/* ---------- Eventos declarativos ---------- */

	/* quote_click: clic en un enlace o botón hacia la página de cotización
	   (/contacto/ o /en/contact/). Se registra una vez por página. */
	var quoteClicked = false;
	var CONTACT_RE = /\/(contacto|contact)\/?([?#]|$)/;
	/* Origen del clic: data-vz-source en el enlace o clase vz-src-* en un
	   contenedor (los bloques Botón no guardan atributos data-). */
	function quoteSource( a ) {
		if ( a.getAttribute( 'data-vz-source' ) ) {
			return a.getAttribute( 'data-vz-source' );
		}
		var box = a.closest( '[class*="vz-src-"]' );
		var m = box ? /(?:^|\s)vz-src-([a-z0-9_-]+)/.exec( box.className ) : null;
		if ( m ) {
			return m[ 1 ];
		}
		return a.closest( 'header' ) ? 'header' : 'content';
	}

	function quoteClick( source, href ) {
		if ( quoteClicked ) {
			return;
		}
		quoteClicked = true;
		var params = { source: source };
		// 1.3.0: servicio preseleccionado (?servicio=fotografia) en los CTA del Inicio editorial.
		var m = /[?&]servicio=([a-z0-9_-]+)/i.exec( href || '' );
		if ( m ) {
			params.service = m[ 1 ];
		}
		track( 'quote_click', params );
	}

	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest( 'a[href]' );
		if ( a ) {
			var href = a.getAttribute( 'href' ) || '';
			if ( /^mailto:/i.test( href ) ) {
				track( 'email_click', { location: a.closest( 'footer' ) ? 'footer' : 'content' } );
			} else if ( CONTACT_RE.test( href.split( '#' )[ 0 ] ) || CONTACT_RE.test( href ) ) {
				quoteClick( quoteSource( a ), href );
			}
		}
		var el = e.target.closest( '[data-vz-event]' );
		if ( ! el ) {
			return;
		}
		var ev = el.getAttribute( 'data-vz-event' );
		if ( ev === 'quote_click' || ev === 'quote_start' ) {
			quoteClick( 'cta' );
		} else if ( ev === 'whatsapp_click' || ev === 'click_whatsapp' ) {
			track( 'whatsapp_click', { location: el.classList.contains( 'vz-wa-float' ) ? 'float' : 'inline' } );
		}
	} );

	/* ---------- Formulario ---------- */

	function digits( v ) {
		return ( v || '' ).replace( /\D+/g, '' );
	}

	function validate( form ) {
		var errs = {};
		var f = form.elements;
		var name = ( f.nombre.value || '' ).trim();
		var email = ( f.email.value || '' ).trim();
		var tel = ( f.telefono.value || '' ).trim();
		if ( name.length < 2 ) {
			errs.nombre = T.name;
		}
		if ( email && ! /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( email ) ) {
			errs.email = T.email;
		}
		if ( tel && ( digits( tel ).length < 10 || digits( tel ).length > 15 ) ) {
			errs.telefono = T.phone;
		}
		if ( ! email && ! tel ) {
			errs.contacto = T.contact;
		}
		if ( ! f.servicio.value ) {
			errs.servicio = T.service;
		}
		if ( ! f.privacidad.checked ) {
			errs.privacidad = T.privacy;
		}
		return errs;
	}

	function fieldIds( form, key ) {
		var input = form.elements[ key ];
		var base = '';
		if ( input && input.id ) {
			base = input.id.replace( new RegExp( '-' + key + '$' ), '' );
		} else if ( form.elements.nombre ) {
			base = form.elements.nombre.id.replace( /-nombre$/, '' );
		}
		return { input: input, err: document.getElementById( base + '-' + key + '-err' ) };
	}

	function showErrors( form, errs ) {
		var keys = [ 'nombre', 'email', 'telefono', 'contacto', 'servicio', 'localidad', 'mensaje', 'privacidad' ];
		var first = null;
		keys.forEach( function ( k ) {
			var ids = fieldIds( form, k );
			var msg = errs[ k ];
			if ( ids.err ) {
				ids.err.textContent = msg || '';
				ids.err.hidden = ! msg;
			}
			var targets = k === 'contacto' ? [ form.elements.email, form.elements.telefono ] : [ ids.input ];
			targets.forEach( function ( t ) {
				if ( ! t || ! t.setAttribute ) {
					return;
				}
				if ( k === 'contacto' ) {
					if ( msg ) {
						t.setAttribute( 'aria-invalid', 'true' );
					}
				} else if ( msg ) {
					t.setAttribute( 'aria-invalid', 'true' );
				} else {
					t.removeAttribute( 'aria-invalid' );
				}
			} );
			if ( msg && ! first ) {
				first = k === 'contacto' ? form.elements.email : ids.input;
			}
		} );
		return first;
	}

	function setStatus( form, msg, type ) {
		var st = form.querySelector( '.vz-form__status' );
		if ( ! st ) {
			return;
		}
		st.textContent = msg || '';
		st.hidden = ! msg;
		st.className = 'vz-form__status' + ( type ? ' is-' + type : '' );
	}

	var tokenPromise = null;
	function refreshToken( form ) {
		if ( tokenPromise || ! D.ajaxUrl || ! window.fetch ) {
			return tokenPromise;
		}
		tokenPromise = fetch( D.ajaxUrl + '?action=vz_quote_token', { credentials: 'same-origin', cache: 'no-store' } )
			.then( function ( r ) {
				return r.json();
			} )
			.then( function ( j ) {
				if ( j && j.success ) {
					document.querySelectorAll( '[data-vz-form]' ).forEach( function ( f ) {
						f.elements._vz_nonce.value = j.data.nonce;
						f.elements.vz_ts.value = j.data.ts;
					} );
				}
			} )
			.catch( function () {} );
		return tokenPromise;
	}

	function initForm( form ) {
		form.addEventListener( 'focusin', function () {
			refreshToken( form );
		} );

		form.addEventListener( 'change', function ( e ) {
			if ( e.target.getAttribute( 'aria-invalid' ) === 'true' ) {
				var errs = validate( form );
				var key = e.target.name;
				if ( ! errs[ key ] ) {
					var ids = fieldIds( form, key );
					e.target.removeAttribute( 'aria-invalid' );
					if ( ids.err ) {
						ids.err.hidden = true;
					}
				}
			}
		} );

		form.addEventListener( 'submit', function ( e ) {
			if ( ! window.fetch || ! window.FormData ) {
				return; /* Envío tradicional sin JavaScript moderno. */
			}
			e.preventDefault();
			var errs = validate( form );
			var first = showErrors( form, errs );
			if ( first ) {
				setStatus( form, T.fixErrors, 'error' );
				first.focus();
				return;
			}
			var btn = form.querySelector( '.vz-form__submit' );
			var label = btn.textContent;
			btn.disabled = true;
			btn.textContent = T.sending;
			setStatus( form, '', '' );

			Promise.resolve( tokenPromise )
				.then( function () {
					var data = new FormData( form );
					data.append( 'vz_ajax', '1' );
					return fetch( D.postUrl, { method: 'POST', body: data, credentials: 'same-origin' } );
				} )
				.then( function ( r ) {
					return r.json().catch( function () {
						return { success: false, message: T.networkError };
					} );
				} )
				.then( function ( res ) {
					btn.disabled = false;
					btn.textContent = label;
					if ( res && res.success ) {
						var service = form.elements.servicio.value;
						var done = document.createElement( 'div' );
						done.className = 'vz-form-success';
						done.setAttribute( 'role', 'status' );
						done.setAttribute( 'tabindex', '-1' );
						var p = document.createElement( 'p' );
						var strong = document.createElement( 'strong' );
						strong.textContent = res.message;
						p.appendChild( strong );
						done.appendChild( p );
						form.parentNode.replaceChild( done, form );
						done.focus();
						track( 'generate_lead', { service: service } );
						return;
					}
					var f = showErrors( form, ( res && res.errors ) || {} );
					setStatus( form, ( res && res.message ) || T.networkError, 'error' );
					( f || btn ).focus();
				} )
				.catch( function () {
					btn.disabled = false;
					btn.textContent = label;
					setStatus( form, T.networkError, 'error' );
				} );
		} );
	}

	/* ---------- Portafolio ---------- */

	function initFilters( root ) {
		var buttons = root.querySelectorAll( '.vz-filter' );
		var cards = root.querySelectorAll( '.vz-pcard' );
		var status = root.querySelector( '.vz-filter-status' );
		buttons.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var f = b.getAttribute( 'data-filter' );
				var n = 0;
				buttons.forEach( function ( o ) {
					o.setAttribute( 'aria-pressed', o === b ? 'true' : 'false' );
				} );
				cards.forEach( function ( c ) {
					var show = f === '*' || ( ' ' + c.getAttribute( 'data-cats' ) + ' ' ).indexOf( ' ' + f + ' ' ) > -1;
					c.hidden = ! show;
					if ( show ) {
						n++;
					}
				} );
				if ( status && T.showing ) {
					status.textContent = T.showing.replace( '%d', n );
				}
			} );
		} );
	}

	function initVideo( btn ) {
		btn.addEventListener( 'click', function () {
			var wrap = btn.closest( '.vz-video' );
			var iframe = document.createElement( 'iframe' );
			iframe.src = btn.getAttribute( 'data-embed' );
			iframe.title = btn.getAttribute( 'data-title' ) || 'Video';
			iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
			iframe.allowFullscreen = true;
			wrap.innerHTML = '';
			wrap.classList.remove( 'vz-video--facade' );
			wrap.style.backgroundImage = '';
			wrap.appendChild( iframe );
			iframe.focus();
		} );
	}

	/* ---------- Arranque ---------- */

	function init() {
		initConsent();
		document.querySelectorAll( '[data-vz-form]' ).forEach( initForm );
		document.querySelectorAll( '.vz-portfolio' ).forEach( initFilters );
		document.querySelectorAll( '.vz-video__play' ).forEach( initVideo );
		var pv = document.querySelector( '[data-vz-portfolio-view]' );
		if ( pv ) {
			track( 'portfolio_view', { category: pv.getAttribute( 'data-vz-portfolio-view' ) || '' } );
		}
		var ok = document.querySelector( '.vz-form-success' );
		if ( ok && /[?&]vz_quote=ok/.test( location.search ) ) {
			ok.focus();
			track( 'generate_lead', {} );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
