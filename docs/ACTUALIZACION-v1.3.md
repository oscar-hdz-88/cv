# VISITAZO 1.3.0: Inicio editorial

Fecha: 12 de diciembre de 2026. Paquetes: `visitazo-theme.zip` 1.3.0 (sobre el tema 1.2.0) y `visitazo-core.zip` 1.3.0 (sobre Core 1.2.1, la versión de producción).
Nada de esto se ha aplicado en visitazo.com. Todo se probó en un entorno aparte.

**Lo esencial:** instalar los paquetes no cambia nada visible. El Inicio editorial aparece solo cuando eliges la plantilla «Inicio editorial» en Inicio y en Home. Para volver atrás, eliges otra vez la plantilla anterior.

---

## 1. Registro de cambios

### Tema VISITAZO 1.3.0

| Archivo | Cambio |
|---|---|
| `templates/page-home-editorial.html` | **Nuevo.** Plantilla de página «Inicio editorial»: header, cinco escenas y pie. No muestra el contenido guardado de la página, que queda intacto como respaldo. |
| `patterns/home-hero.php` | **Nuevo.** Foto a sangre y panel azul profundo con el eslogan, el subtítulo y el botón «Solicita una cotización». |
| `patterns/home-services.php` | **Nuevo.** Fotografía, Video y Dron, cada uno con su foto y el enlace «Cotizar». El enlace abre Contacto con el servicio ya elegido (`?servicio=`). Incluye una línea a Recorridos y Redes, y un enlace a todos los servicios. |
| `patterns/home-why.php` | **Nuevo.** Titular «Una fotografía inmobiliaria no solo debe verse bien…», tres diferenciadores y una foto de detalle. |
| `patterns/home-coverage.php` | **Nuevo.** Mapa SVG propio de la Bahía de Banderas, con posiciones proyectadas desde coordenadas reales. En móvil se muestra como un recorrido en lista. No usa servicios externos. |
| `patterns/home-cta.php` | **Nuevo.** Tres pasos y botón de cotización sobre petróleo, más el correo público configurado en Core. Sustituye al formulario del Home; el formulario sigue en Contacto. |
| `inc/home-editorial.php` | **Nuevo.** Enlaces en el idioma actual (usa `vz_page_url` de Core), correo público y una clase en `<body>`. |
| `functions.php` | Carga `inc/home-editorial.php`. Versión 1.3.0. |
| `theme.json` | Registra la plantilla «Inicio editorial» en `customTemplates`. |
| `assets/css/theme.css` | Bloque nuevo «Inicio editorial», acotado a `.vz-home`. Diseño móvil primero, con cortes a 641 y 1025 px. No modifica estilos anteriores. |
| `style.css` | Versión 1.3.0. |
| `languages/en_US.po` / `.mo` | **Solo se añadieron** 23 cadenas nuevas en inglés. Ninguna traducción existente cambió. |
| `languages/visitazo.pot` | Regenerado. |

Los patrones y plantillas anteriores no cambian; Servicios, Nosotros y Contacto los siguen usando.

### VISITAZO Core 1.3.0 (construido sobre 1.2.1)

| Archivo | Cambio |
|---|---|
| `includes/home-editorial.php` | **Nuevo.** Página *Ajustes › VISITAZO Inicio*: cinco espacios fotográficos elegidos de la Biblioteca de medios (hero, fotografía, video, dron y detalle), encuadre por espacio y lado del panel del hero. Inserta cada imagen con `srcset` y `sizes`. El hero carga con `fetchpriority="high"` y el resto en diferido. El hero no se estira más allá del ancho real de la foto. **Si no eliges foto para el hero,** se usa la imagen destacada; si tampoco hay, la imagen del primer bloque Portada guardado en la página (hoy, el medio 101). Solo guarda los IDs en la opción `visitazo_home_editorial`. |
| `assets/js/admin-media.js` | **Nuevo.** Selector de medios (`wp.media` de WordPress) para esa página. |
| `assets/js/visitazo.js` | `quote_click` añade `service` (el servicio de `?servicio=`) y un `source` más preciso (`home_hero`, `home_fotografia`, `home_video`, `home_dron`, `home_cierre`). Envía una vez por página y respeta el consentimiento, igual que antes. |
| `visitazo-core.php` | Carga el módulo nuevo. Versión 1.3.0. |
| `uninstall.php` | Al desinstalar, también borra `visitazo_home_editorial`. |
| `languages/visitazo-core.pot` | Regenerado. Las traducciones `.po`/`.mo` no cambian. |

**No cambian:** formulario y validaciones (`quote-form.php`), correo y SMTP, SEO y JSON-LD (`seo.php`), consentimiento y carga de GTM/GA4 (`analytics.php`), asistente (`setup.php`), herramienta v2.0, portafolio, ajustes existentes, Biblioteca de medios, indexación y seguridad.

## 2. Requisitos y compatibilidad

- WordPress 6.6 o superior; probado en **7.2**.
- PHP 7.4 o superior declarado; probado en **8.3**. No se usa sintaxis exclusiva de PHP 8.
- Polylang 3.9.3, probado compilado desde su repositorio oficial.
- No se probó con Jetpack, FluentSMTP ni Imunify, porque no están en el entorno de prueba. El tema y Core no interactúan con ellos.
- Sin plugins de pago, sin librerías externas, sin JavaScript nuevo en el sitio público.

## 3. Pruebas realizadas

Entorno aparte: WordPress 7.2, PHP 8.3, SQLite, Polylang 3.9.3, Core 1.2.1 y tema 1.2.0. El hero se montó como en producción: un bloque Portada con la foto fija y sin imagen destacada.

| Prueba | Resultado |
|---|---|
| Actualización desde ZIP sobre 1.2.0/1.2.1, equivalente a «Reemplazar actual con la subida» | ✅ Sin errores. Contenido de Inicio y Home, y `visitazo_settings`, idénticos antes y después (comparación por hash) |
| Tras instalar, sin elegir plantilla | ✅ El Home sigue exactamente igual |
| Plantilla «Inicio editorial» en Inicio y Home | ✅ ES y EN con textos, enlaces y eslogan de cada idioma |
| Hero sin foto elegida | ✅ Toma la foto del bloque Portada (equivale al medio 101) en ES y en EN |
| Validez de bloques con el parser del editor | ✅ 5 patrones nuevos, la plantilla, 26 patrones VISITAZO y 13 páginas, sin bloques inválidos |
| Sin desplazamiento horizontal a 390, 820 y 1440 px, ES y EN | ✅ |
| Un solo `h1` por página | ✅ |
| axe-core 4.10 (WCAG 2.0, 2.1 y 2.2 A/AA y buenas prácticas), móvil ES y EN, con el aviso de cookies visible | ✅ 0 incidencias |
| Lighthouse 12, móvil (entorno local) | Rendimiento 97, Accesibilidad 100, Buenas prácticas 100, SEO 100 · LCP 2.5 s · **CLS 0** · 326 KiB |
| Lighthouse 12, escritorio (entorno local) | 100 / 100 / 100 / 100 · LCP 0.6 s · CLS 0 |
| Botón del hero visible sin desplazarse | ✅ 390 × 844: termina a 749 px · 1440 × 900: termina a 727 px |
| `quote_click` con consentimiento aceptado | ✅ `{event: "quote_click", source: "home_dron", service: "dron"}` en `dataLayer`; en EN, `source: "home_hero"` |
| Contacto con el servicio preseleccionado | ✅ `/contacto/?servicio=dron` y `/en/contact/?servicio=video` |
| Sin VISITAZO Core activo | ✅ Página 200. Los espacios muestran el símbolo VZ y los enlaces siguen funcionando |
| Ajustes › VISITAZO Inicio: elegir foto en el selector y guardar | ✅ |
| Volver a la plantilla anterior | ✅ El Home anterior reaparece igual |
| `php -l` en todos los PHP | ✅ |

Las cifras de Lighthouse son del entorno local; en el hosting serán distintas. **No se declara ninguna puntuación para visitazo.com.**

**Altura y texto (entorno de prueba)**

| | Antes (1.2) | Después (1.3.0) |
|---|---|---|
| Alto en móvil 390 px | 7,438 px | 4,876 px (−34%) |
| Alto en escritorio 1440 px | 4,858 px | 4,131 px (−15%) |
| Palabras visibles en el contenido (ES) | ≈485 con el formulario | 191 |

**Pendientes (requieren el sitio real):** convivencia con Jetpack 16.5, FluentSMTP e Imunify; caché del hosting; iPhone, iPad y Android físicos; Tag Assistant con el contenedor GTM-WGP45ZKV real.

## 4. Antes de empezar: respaldo

1. UpdraftPlus › **Respaldar ahora**, con base de datos y archivos.
2. DirectAdmin › respaldo completo, y descárgalo.
3. Ten a mano los ZIP actuales (tema 1.2.0 y Core 1.2.1) para la reversión.
4. **Anota la plantilla actual** de Inicio y de Home: en *Páginas*, pasa el cursor sobre «Inicio» › **Edición rápida** › campo «Plantilla». Debería decir «Página de ancho completo (sin título)».

## 5. Instalación (no cambia nada visible)

En un horario de poco tráfico. Primero el plugin y luego el tema.

1. *Plugins › Añadir nuevo plugin › Subir plugin* › `visitazo-core.zip` › **Instalar ahora** › **Reemplazar actual con la subida**. Debe decir «Plugin actualizado correctamente».
2. *Apariencia › Temas › Añadir nuevo tema › Subir tema* › `visitazo-theme.zip` › **Instalar ahora** › **Reemplazar actual con la subida**.
3. Comprueba: *Plugins* muestra VISITAZO Core **1.3.0** y *Temas* muestra VISITAZO **1.3.0**.
4. Abre visitazo.com en incógnito: el Home debe verse **igual que antes**.

## 6. Activación del Inicio editorial

### 6.1 Fotografías (Ajustes › VISITAZO Inicio)

1. **Hero:** si lo dejas vacío, se conserva la foto publicada (medio 101, 1200 × 900). Recomendado: sube la versión de 2000 × 1500 a *Medios* y elígela aquí.
2. **Panel azul del hero:** con esta foto, elige **«Abajo a la derecha»**, para que el panel no tape la vista al mar (ver `maquetas/04-hero-panel-y-foto-actual.jpg`).
3. **Fotografía, Video, Dron y detalle:** elige fotos de la Biblioteca. Las de Pexels se pueden usar como ambientación, nunca como portafolio ni como trabajos de VISITAZO. No se muestran créditos sobre la imagen. Mientras un espacio esté vacío, muestra el símbolo VZ.
4. Revisa el **texto alternativo** de cada foto en *Medios*: es el que se usa en el sitio.
5. **Guardar cambios.**

### 6.2 Plantilla

Usa **Edición rápida**, que cambia solo la plantilla y no toca el contenido:

1. *Páginas* › cursor sobre **Inicio** › **Edición rápida** › Plantilla: **Inicio editorial** › **Actualizar**. Si tu escritorio de WordPress está en inglés, la opción se llama «Editorial home».
2. Lo mismo con **Home** (inglés). Si Polylang tiene activada la sincronización de «Plantilla de página», Home puede cambiar sola; compruébalo.
3. Abre `/` y `/en/` en incógnito, en el celular y en la computadora.

### 6.3 Medición (opcional, en GTM)

`generate_lead` no cambia. `quote_click` ya llega al `dataLayer` con `source` y `service`. Para verlo en GA4:

1. En GTM, crea las variables de capa de datos `source` y `service`.
2. Crea una etiqueta «Evento de GA4» llamada `quote_click`, con esos dos parámetros y el activador «Evento personalizado = quote_click».
3. Prueba con Tag Assistant y publica.

No instales GA4 directamente en el sitio, porque duplicaría la medición.

## 7. Reversión

**Rápida (1 minuto, sin reinstalar):** en *Páginas* › **Edición rápida** de Inicio y de Home, vuelve a la plantilla que anotaste (normalmente «Página de ancho completo (sin título)»). El Home anterior reaparece tal cual, porque su contenido nunca se tocó.

**Completa:**
1. Primero haz la reversión rápida. Si reinstalas el tema 1.2.0 con la plantilla editorial aún elegida, el Home se mostraría con la plantilla genérica y el título «Inicio» visible.
2. Sube Core **1.2.1** y el tema **1.2.0** con «Reemplazar actual con la subida».
3. La opción `visitazo_home_editorial` queda guardada sin efecto; no hace falta borrarla.

**Último recurso:** restaura el respaldo de UpdraftPlus o de DirectAdmin.

## 8. Checklist posterior a la instalación

- [ ] Core 1.3.0 y tema 1.3.0 activos; Jetpack, Polylang, FluentSMTP e Imunify siguen activos.
- [ ] Antes de elegir la plantilla, el Home se ve igual que antes.
- [ ] Con la plantilla elegida, `/` y `/en/` muestran el Inicio editorial con su idioma en textos, botones y menú.
- [ ] El hero muestra la foto correcta, con el panel del lado elegido; en móvil el botón se ve sin desplazarse.
- [ ] «Cotizar» de Fotografía, Video y Dron abre Contacto (ES) o Contact (EN) con el servicio ya elegido.
- [ ] El cierre muestra contacto@visitazo.com (sale de *Ajustes › VISITAZO › Negocio › Correo público*).
- [ ] El portafolio sigue oculto: no hay sección ni botón de portafolio.
- [ ] Banner de cookies: aparece; Aceptar y Rechazar funcionan.
- [ ] Tag Assistant: `quote_click` con `source` y `service` tras aceptar cookies; `generate_lead` al enviar una cotización de prueba, una sola vez.
- [ ] Cotización de prueba desde el celular: llega el correo por FluentSMTP.
- [ ] Sin desplazamiento lateral en iPhone, iPad y Android.
- [ ] *Ajustes › Lectura*: «Disuadir a los motores de búsqueda» sigue como estaba; no se activa la indexación.
- [ ] *Herramientas › Salud del sitio* sin avisos nuevos.

## 9. Conflicto conocido, sin cambios en esta versión: Open Graph duplicado

VISITAZO Core imprime sus etiquetas `og:*` porque no detecta Jetpack como plugin SEO. Si Jetpack tiene activos los módulos que generan Open Graph (Compartir o Publicize), la página puede llevar dos juegos de `og:title`, `og:image`, etc. Redes como Facebook o WhatsApp toman normalmente el primero, y eso puede mostrar una imagen o un texto distinto del esperado.

Opciones, para una versión aparte, sin tocar seguridad ni desconectar Jetpack:
- Que Core desactive el Open Graph de Jetpack con el filtro oficial `jetpack_enable_open_graph` cuando su SEO esté activo (recomendado: así manda la imagen OG de VISITAZO).
- O desactivar el Open Graph de Core y dejar el de Jetpack.

Para confirmarlo: ver el código fuente de visitazo.com y buscar `og:title`. Si aparece dos veces, el conflicto existe.

## 10. Notas

- En tablet (unos 820 px), el menú del header puede repartirse en dos líneas. Viene de versiones anteriores y esta versión no lo modifica.
- La foto del hero (medio 101) es de banco: se usa solo como ambientación, igual que las demás de Pexels.
- Código: rama `claude/visitazo-home-editorial` de `oscar-hdz-88/cv`.
