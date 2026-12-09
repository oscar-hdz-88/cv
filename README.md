# VISITAZO — Sitio web en WordPress

Sitio comercial para **VISITAZO**, producción audiovisual y marketing inmobiliario en Puerto Vallarta y Bahía de Banderas.

Se compone de dos piezas:

| Pieza | Carpeta | ZIP instalable | Para qué sirve |
|---|---|---|---|
| Tema de bloques | `visitazo-theme/` | `dist/visitazo-theme.zip` | Diseño, plantillas, patrones de página, estilos (theme.json). |
| Plugin complementario | `visitazo-core/` | `dist/visitazo-core.zip` | Portafolio, formulario de cotización, WhatsApp, SEO local, analítica con consentimiento y asistente de páginas iniciales. |

La funcionalidad está en un plugin aparte para que no se pierda si algún día cambias de tema. No se usa Elementor ni ningún plugin de pago, y no hay dependencias externas: la tipografía (DM Sans, licencia OFL) se sirven desde el propio sitio y no hay librerías JS de terceros.

Otros documentos:

- [`docs/PRUEBAS.md`](docs/PRUEBAS.md): pruebas realizadas, resultados y lo que falta por probar.
- [`docs/ACTIVOS.md`](docs/ACTIVOS.md): inventario de imágenes y recursos, con su licencia y procedencia.
- [`docs/capturas/`](docs/capturas): capturas de la instalación de prueba.

---

## 1. Requisitos

| | Mínimo declarado | Probado realmente |
|---|---|---|
| WordPress | 6.6 (por `theme.json` v3) | **7.1.5** |
| PHP | 7.4 | **8.3.6** |
| Base de datos | MySQL 5.7+ / MariaDB 10.4+ (lo que pida tu versión de WordPress) | SQLite (plugin oficial *SQLite Database Integration*) en el entorno de pruebas |

> Solo se probó con WordPress 7.1.5 y PHP 8.3.6. Las versiones mínimas se deducen de las funciones usadas, pero **no se probaron**. Tampoco se probó con MySQL ni en un hosting real (ver `docs/PRUEBAS.md`).

---

## 2. Instalación

### 2.1 En un hosting (producción)

1. Haz una copia de seguridad si el sitio ya tiene contenido.
2. **Apariencia › Temas › Añadir nuevo › Subir tema** → `dist/visitazo-theme.zip` → Instalar → **Activar**.
3. **Plugins › Añadir nuevo › Subir plugin** → `dist/visitazo-core.zip` → Instalar → **Activar**.
3b. **Inglés:** **Plugins › Añadir nuevo** → busca **Polylang** (gratuito) → Instalar → **Activar**. Si aparece su asistente de configuración, puedes cerrarlo: el paso 6 crea los idiomas.
4. **Ajustes › Generales**: elige *Idioma del sitio: Español de México* y la zona horaria *Ciudad de México*.
5. **Ajustes › Enlaces permanentes**: elige *Nombre de la entrada* (`/%postname%/`) y guarda.
6. **Ajustes › VISITAZO › Herramientas › Crear páginas iniciales y menú** (ver sección 3).
7. Completa los datos de **Ajustes › VISITAZO** (sección 4) y configura el correo (sección 5).
8. Antes de publicar, revisa la lista de la sección 12.

### 2.2 En local

Cualquier entorno de WordPress local sirve (LocalWP, DevKinsta, wp-env, XAMPP/MAMP…). Instala los dos ZIP igual que en 2.1, o copia las carpetas `visitazo-theme/` y `visitazo-core/` en `wp-content/themes/` y `wp-content/plugins/`.

Con WP-CLI:

```bash
wp theme install dist/visitazo-theme.zip --activate
wp plugin install dist/visitazo-core.zip --activate
wp rewrite structure '/%postname%/'
wp visitazo setup        # páginas iniciales + menú
wp visitazo demo-delete  # eliminar los proyectos de demostración
```

---

## 3. Contenido inicial (páginas y menú)

### Opción A: automática (recomendada)

**Ajustes › VISITAZO › Herramientas › Crear páginas iniciales y menú** hace lo siguiente:

- Crea **Inicio, Servicios, Portafolio, Nosotros, Contacto y Aviso de privacidad** con el contenido de los patrones del tema.
- Pone *Inicio* como página de portada y el *Aviso de privacidad* como página de privacidad de WordPress.
- Rellena el título SEO y la metadescripción de cada página con las palabras clave propuestas.
- Crea el menú «Menú principal» (Servicios, Portafolio, Nosotros, Contacto).
- **Si Polylang está activo**: crea los idiomas Español (predeterminado, en `/`) e English (en `/en/`) si no existen, crea **Home, Services, Portfolio, About, Contact y Privacy notice** con el contenido en inglés, las vincula con su página en español, rellena su SEO en inglés y crea el menú «Main menu».

No sobrescribe nada: si ya existe una página con el mismo slug, la deja como está.

### Opción B: manual

1. **Páginas › Añadir nueva**, con el título y el slug de la tabla.
2. Al crear la página aparece el selector de patrones. Si no aparece: menú **+** › *Patrones* › categoría **VISITAZO · Páginas completas**.
3. En el panel lateral › *Plantilla*, elige **«Página de ancho completo (sin título)»** (excepto en el Aviso de privacidad).

| Página | Slug | Patrón |
|---|---|---|
| Inicio | `inicio` | Página: Inicio |
| Servicios | `servicios` | Página: Servicios |
| Portafolio | `portafolio` | Página: Portafolio |
| Nosotros | `nosotros` | Página: Nosotros |
| Contacto | `contacto` | Página: Contacto / Cotización |
| Aviso de privacidad | `aviso-de-privacidad` | Aviso de privacidad (borrador), con la plantilla *Páginas* normal |

4. **Ajustes › Lectura** → *Una página estática* → Portada: **Inicio**.
5. Menú: **Apariencia › Editor › Navegación**. Añade enlaces a Servicios, Portafolio, Nosotros y Contacto.

> Los enlaces de los patrones son relativos a la raíz (`/contacto/`, `/servicios/#dron`). Si WordPress está en un subdirectorio, el tema los reescribe solos. Si cambias el slug de una página, actualiza los botones que apuntan a ella.

---

## 4. Ajustes del negocio (sin tocar código)

**Ajustes › VISITAZO**:

| Pestaña | Qué se configura |
|---|---|
| Negocio y contacto | Nombre comercial, descripción, correo y teléfono públicos, **número de WhatsApp**, mensaje prellenado, botón flotante, localidades atendidas y redes sociales. |
| Formulario | Correo que recibe las solicitudes, asunto, lista de servicios, copia en el administrador, días de conservación, límite de envíos por hora y página del aviso de privacidad. |
| SEO | Activar o desactivar metadatos y datos estructurados, imagen para compartir y enlace al sitemap. |
| Analítica | IDs de Google Tag Manager, GA4 y Meta Pixel (opcionales). |
| Herramientas | Crear páginas y menú, enviar un correo de prueba, eliminar proyectos de demostración antiguos y aplicar o restaurar los textos del Brand Book v2.0. |

Los campos vacíos **no se muestran** en el sitio. No hay datos de contacto inventados: el sitio arranca sin teléfono, correo ni WhatsApp visibles hasta que los configures.

### WhatsApp

- Escribe el número **en formato internacional, solo con dígitos**: código de país + número. Para México: `52` seguido de los 10 dígitos.
- El enlace se arma como `https://wa.me/<número>?text=<mensaje prellenado>`.
- **Si el campo está vacío o el número no es válido, todos los botones de WhatsApp se ocultan** (el flotante, el de Contacto y el del formulario breve).
- Para poner un botón en cualquier página: bloque *Código corto* con `[visitazo_whatsapp texto="Escríbenos" mensaje="Hola, quiero cotizar un video"]`.

---

## 5. Formulario de cotización y correo

### Cómo funciona

- Campos: nombre, correo, teléfono/WhatsApp, servicio, localidad, mensaje y aceptación del aviso de privacidad.
- **Basta con correo *o* teléfono**: se exige al menos uno de los dos, no ambos.
- Se valida en el navegador y **otra vez en el servidor**, con mensajes de error accesibles: `aria-invalid`, `aria-describedby`, foco en el primer error y región `role="alert"`.
- Antispam sin servicios externos: nonce de WordPress, campo trampa (honeypot), tiempo mínimo firmado (3 s) y límite de envíos por hora por conexión (la IP solo se guarda como hash temporal).
- El envío usa `wp_mail()` y es real: si el correo falla, el visitante ve un mensaje de error. Nunca se muestra un «enviado» falso.
- Funciona también sin JavaScript (envío clásico con redirección).
- **Copia en el administrador** (opcional, activa por defecto): menú *Solicitudes*. Se borra sola después de N días (180 por defecto). Si un correo no se pudo enviar, el escritorio muestra un aviso.
- Uso: bloque *Código corto* con `[visitazo_cotizacion]` (formulario completo) o `[visitazo_cotizacion variante="breve"]`.
- Preselección de servicio: `/contacto/?servicio=dron` (las claves vienen de la lista de servicios).

### Destinatario

**Ajustes › VISITAZO › Formulario › Correo que recibe las solicitudes**. Si lo dejas vacío, se usa el correo del administrador.

### SMTP (recomendado)

Muchos hostings no entregan bien el correo enviado con `mail()` de PHP. Tienes dos opciones:

**Opción 1: constantes en `wp-config.php`.** La contraseña nunca se guarda en la base de datos ni aparece en el administrador:

```php
define( 'VISITAZO_SMTP_HOST', 'smtp.tu-proveedor.com' );
define( 'VISITAZO_SMTP_PORT', 587 );
define( 'VISITAZO_SMTP_SECURE', 'tls' );      // 'tls', 'ssl' o ''
define( 'VISITAZO_SMTP_USER', 'usuario@tudominio.com' );
define( 'VISITAZO_SMTP_PASS', 'contraseña-o-clave-de-aplicación' );
define( 'VISITAZO_SMTP_FROM', 'no-responder@tudominio.com' );  // debe ser del dominio autorizado
define( 'VISITAZO_SMTP_FROM_NAME', 'VISITAZO' );
```

**Opción 2: un plugin gratuito** como *FluentSMTP* o *WP Mail SMTP*. En ese caso no definas las constantes anteriores.

En ambos casos configura SPF, DKIM y DMARC del dominio con tu proveedor de correo.

### Cómo comprobar el envío

1. **Ajustes › VISITAZO › Herramientas › Enviar correo de prueba**. Revisa la bandeja de entrada y la carpeta de spam.
2. Envía una solicitud real desde `/contacto/`, una solo con teléfono y otra con correo, y verifica que:
   - el correo llega al destinatario;
   - al responder, la respuesta va al correo del visitante (encabezado *Reply-To*);
   - la copia aparece en *Solicitudes* con «Correo enviado: Sí».
3. Si usas caché de páginas, excluye `/contacto/` o confirma que el formulario sigue funcionando: el formulario pide un token nuevo al interactuar (`admin-ajax.php?action=vz_quote_token`), así que la caché no debería romperlo.

---

## 6. Portafolio

- **Portafolio › Añadir proyecto**: título, **imagen destacada** (portada), descripción y **galería** en el contenido. Las imágenes se amplían con el *lightbox* nativo de WordPress.
- Panel **Datos del proyecto**: localidad, enlace de video opcional (YouTube, Vimeo o `.mp4`) y la casilla «Proyecto de demostración».
- **Categorías**: Fotografía, Video, Dron y Redes sociales. Se crean al activar el plugin y sirven para los filtros.
- El video **no se carga hasta que el visitante pulsa «Reproducir»**: hasta entonces no se conecta con YouTube ni Vimeo. YouTube se carga en modo *nocookie* y Vimeo con `dnt=1`.
- **Si no hay proyectos publicados, la sección de portafolio no se muestra a los visitantes.** Los administradores ven un aviso en su lugar.
- **Visibilidad del portafolio** (*VISITAZO › Negocio › Portafolio*): «Automático» (se muestra solo cuando hay al menos un proyecto real publicado), «Ocultar» o «Mostrar». Oculto, desaparece del menú y de los botones y su página lleva `noindex`. La creación de proyectos de demostración se retiró en la v1.2.0; si quedan proyectos antiguos de demostración, *Herramientas › Eliminar proyectos de demostración* los borra.
- Shortcode: `[visitazo_portafolio limite="6" filtros="si" titulo="Trabajo reciente" etiqueta="Portafolio" boton="si" categoria="dron"]`.

---

## 7. Editar textos e imágenes

- **Textos de las páginas**: *Páginas* › editar. Todo el contenido es de bloques normales.
- **Encabezado y pie**: **Apariencia › Editor › Patrones › Partes de plantilla**. El bloque de contacto del pie toma los datos de *Ajustes › VISITAZO*.
- **Colores y tipografía**: **Apariencia › Editor › Estilos**. La paleta es la del Brand Book v2.0 (Azul profundo, Petróleo, Terracota, Arena, Marfil y tonos de apoyo). Todo el sitio usa DM Sans.
- **Palabras en cursiva de los títulos**: en el editor, selecciona la palabra y pulsa *Cursiva* (Ctrl/Cmd + I). Se pintan en terracota sobre fondos claros y en dorado sobre fondos oscuros.
- **Logotipo**: **Apariencia › Editor › Patrones › Encabezado** › bloque *Logo del sitio* › Subir. Cuando hay logotipo, el wordmark de texto «VISITAZO» se oculta solo. Se recomienda un PNG o SVG horizontal de unos 320 × 80 px.
- **Patrones reutilizables**: menú **+** › *Patrones* › **VISITAZO**: Hero, Servicios (tarjetas o detalle), Portafolio, Beneficios, Cómo trabajamos, Cobertura, CTA con formulario, Nosotros, Contacto, Aviso de privacidad y **Paquetes y precios**. Este último **no está en ninguna página**: insértalo solo cuando los precios estén aprobados.

### Imagen del hero (Inicio)

Desde la v1.2.0 el tema no trae imágenes de demostración. El hero de Inicio usa la **imagen destacada** de la página: en *Páginas › Inicio › Imagen destacada* sube una fotografía real. Mientras no haya imagen, se muestra el símbolo VZ sobre fondo petróleo.

1. Sube la foto como **Imagen destacada** de la página Inicio (y de *Home* en inglés).
2. Escribe un **texto alternativo** que describa la foto (ej. «Sala con ventanales y vista al mar en Nuevo Vallarta»).

Recomendaciones de imagen:

- Hero: 2400 × 1350 px, JPG o WebP, menos de 400 KB.
- Tarjetas y galerías: lado largo de 1600–2000 px.
- WordPress genera los tamaños responsivos (`srcset`) y aplica carga diferida a todo menos al hero. Desde WordPress 6.5 puedes subir WebP y AVIF si tu servidor los admite (*Herramientas › Salud del sitio* lo indica).

---

## 8. SEO local

- Cada página, entrada y proyecto tiene la caja **«SEO (VISITAZO)»**: título, metadescripción y opción *noindex*. El asistente las rellena con las palabras clave propuestas:
  - fotografía inmobiliaria Puerto Vallarta
  - video inmobiliario Riviera Nayarit
  - fotografía de propiedades Bahía de Banderas
  - dron inmobiliario Puerto Vallarta
- **Open Graph y X/Twitter**: título, descripción, URL e imagen. La imagen es la destacada de la página o, si no hay, la de *Ajustes › SEO*, o `og-default.jpg` del tema.
- **Datos estructurados (JSON-LD)**: `ProfessionalService` + `WebSite`, con nombre, descripción, logo, correo y teléfono (solo si están configurados), `areaServed` (las localidades), `sameAs` (redes) y un catálogo con los servicios del formulario. **Nunca se publica una dirección física, coordenadas ni valoraciones**: no existen datos reales para ello.
- **Sitemap nativo**: `/wp-sitemap.xml`. Excluye las páginas con *noindex* y el sitemap de usuarios. Envíalo en Google Search Console.
- URLs limpias: `/servicios/`, `/proyecto/<nombre>/`, `/categoria-portafolio/<categoría>/`.
- Si instalas Yoast, Rank Math, SEOPress o AIOSEO, VISITAZO deja de imprimir metadatos y JSON-LD para no duplicarlos.
- Recomendación para la siguiente fase: crear un **Perfil de Empresa en Google** con los datos reales.

---

## 9. Analítica y consentimiento

- Si los campos de **Ajustes › VISITAZO › Analítica** están vacíos, **no se carga ningún script ni aviso de cookies**.
- Si configuras GTM, GA4 o Meta Pixel, aparece un aviso de cookies (Aceptar / Rechazar). **Ningún script de terceros se carga antes de aceptar**. Google Consent Mode v2 se inicia en «denegado».
- El pie incluye «Preferencias de cookies» para cambiar la decisión, que se guarda 180 días.
- Eventos (sin datos personales: solo servicio, categoría u origen):

| Evento | Cuándo | GA4 / GTM | Meta Pixel |
|---|---|---|---|
| `quote_start` | Primer clic hacia /contacto/ o primera interacción con el formulario | evento | `QuoteStart` (custom) |
| `generate_lead` | **Solo** tras un envío exitoso confirmado por el servidor | evento | `Lead` |
| `click_whatsapp` | Clic en cualquier botón de WhatsApp | evento | `ClickWhatsApp` (custom) |
| `portfolio_view` | Visita a la página de un proyecto | evento | `ViewContent` |

- Con **GTM**, los eventos llegan como `dataLayer.push({event: 'generate_lead', ...})`. Crea los activadores de *evento personalizado* en GTM y configura GA4 dentro de GTM (deja vacío el campo GA4 para no duplicar).
- Para integrar otra herramienta: `document.addEventListener('visitazo:track', e => …)`.
- Actualiza el aviso de privacidad según las herramientas que realmente actives.

---

## 10. Copias de seguridad y actualizaciones

- **Copias**: usa la herramienta de tu hosting o un plugin gratuito (por ejemplo *UpdraftPlus*). Respalda base de datos y `wp-content/uploads`, y descarga una copia fuera del servidor. Haz una antes de cada actualización.
- **WordPress y plugins**: actualízalos desde *Escritorio › Actualizaciones*.
- **Tema y plugin VISITAZO**: no se actualizan solos porque no están en el directorio oficial. Para una versión nueva:
  1. haz una copia de seguridad;
  2. sube el ZIP nuevo (WordPress ofrecerá «Reemplazar la actual por la subida»).
- **Tus cambios del Editor del sitio** (encabezado, pie, estilos) se guardan en la base de datos y **sobreviven** a la actualización del tema. Si editaste archivos del tema directamente, esos cambios se pierden al actualizar.
- **Desinstalar el plugin** borra sus ajustes y las copias de solicitudes. Los proyectos del portafolio se conservan.

---

## 11. Español e inglés (Polylang)

El sitio funciona en **español (predeterminado)** e **inglés** con el plugin gratuito **Polylang**. Sin Polylang, el sitio funciona en un solo idioma y no muestra ningún selector.

| Qué | Cómo se traduce |
|---|---|
| Páginas (Inicio, Servicios…) | Cada una tiene su versión en inglés, creada por el asistente. Se editan por separado en *Páginas*: el icono de bandera indica el idioma y permite saltar a la traducción. |
| Encabezado y pie | Partes de plantilla separadas: **Encabezado** / **Pie de página** (español) y **Encabezado (English)** / **Pie de página (English)**. Se editan en *Apariencia › Editor › Patrones › Partes de plantilla*. |
| Menú | «Menú principal» (español) y «Main menu» (inglés), en *Apariencia › Editor › Navegación*. |
| Textos de *Ajustes › VISITAZO* (descripción, mensaje de WhatsApp, nombres de servicios) | *Idiomas › Traducciones*, grupo «VISITAZO». Ya incluyen una traducción al inglés; si escribes otra ahí, tiene prioridad. |
| Formulario, avisos, portafolio, cookies | Incluidos en el plugin (`languages/visitazo-core-en_US.po`). |
| Selector de idioma | El encabezado muestra **ES / EN** y lleva a la página equivalente. En móvil solo muestra el otro idioma. |

Detalles:

- **Los correos de cotización te llegan siempre en español**, aunque el visitante escriba desde la versión en inglés. El visitante ve los mensajes en su idioma.
- **Proyectos del portafolio**: son los mismos en ambos idiomas (no hay que duplicarlos) y las categorías se muestran traducidas. El título y la descripción de cada proyecto se escriben una sola vez; si quieres que sirvan para ambos públicos, usa títulos neutros (ej. «Villa en Punta de Mita») o bilingües. La página individual de un proyecto se muestra con la interfaz del idioma predeterminado.
- **SEO**: Polylang agrega las etiquetas `hreflang` y el sitemap incluye ambos idiomas. Cada página en inglés tiene su propio título y metadescripción.
- **URLs**: español en `/servicios/`, inglés en `/en/services/`. La portada en inglés es `/en/`.
- Para cambiar los textos fijos del tema en inglés (por ejemplo, el titular del hero en futuras páginas creadas con patrones), edita `visitazo-theme/languages/en_US.po` con un editor de traducciones (Poedit o Loco Translate). Las páginas ya creadas se editan directamente en el editor.
- Si en el futuro quieres un tercer idioma, añádelo en *Idiomas* y crea las traducciones; el código no necesita cambios, solo las partes de encabezado y pie de ese idioma (`header-xx` / `footer-xx`).

---

## 12. Lista previa a la publicación (datos pendientes)

- [ ] Logotipo definitivo y lineamientos de marca (sube el logo; ajusta la paleta en *Estilos* si cambia).
- [ ] Fotografías y videos **reales y autorizados**: reemplaza las ilustraciones del hero, Servicios y Nosotros.
- [ ] Proyectos reales en el portafolio (mientras no haya ninguno, el portafolio se oculta del menú y los botones).
- [ ] Dominio, hosting con HTTPS y correo receptor del formulario.
- [ ] SMTP configurado y prueba de entrega correcta (sección 5).
- [ ] Número de WhatsApp comercial.
- [ ] Precios, paquetes, localidades atendidas y tiempos de entrega definitivos (los paquetes siguen ocultos).
- [ ] **Aviso de privacidad** completado con los datos del responsable y revisado por un especialista. Quita el recuadro «BORRADOR».
- [ ] IDs de analítica, si se decide usarlos.
- [ ] Revisar textos de Servicios, Nosotros y Cobertura con el negocio, en español **y en inglés**.
- [ ] Revisar la traducción del aviso de privacidad al inglés junto con la versión en español.
- [ ] *Ajustes › Lectura*: desmarcar «Pedir a los motores de búsqueda que no indexen» al publicar.
- [ ] Repetir las pruebas de `docs/PRUEBAS.md` en el hosting real (Lighthouse, formulario, móvil).

---

## 13. Estructura del código

```
visitazo-theme/
  style.css, theme.json, functions.php
  templates/   index, page, page-no-title, single, single-vz_proyecto, archive, search, 404
  parts/       header, footer
  patterns/    hero, services-grid, services-detail, portfolio-*, benefits, process, coverage,
               cta-quote, about, contact, privacy, packages, page-header, page-* (páginas completas)
  assets/css/theme.css   estilos complementarios
  assets/img/            og-default.jpg (imagen para compartir)
  assets/fonts/          DM Sans (woff2) con su licencia OFL
  assets/brand/          logotipos maestros v2.0 (SVG)
  assets/favicon/        kit de favicon v2.0
  languages/visitazo.pot
visitazo-core/
  visitazo-core.php      arranque, activación, recursos
  includes/helpers.php   ajustes y utilidades
  includes/portfolio.php tipo «Proyecto», categorías, campos, [visitazo_portafolio], video diferido
  includes/quote-form.php formulario, validación, antispam, correo, copias, limpieza programada
  includes/contact.php   WhatsApp, [visitazo_contacto], [visitazo_cookies], [visitazo_anio]
  includes/seo.php       título, descripción, robots, Open Graph, JSON-LD, sitemap
  includes/analytics.php Consent Mode + aviso de cookies
  includes/mail.php      SMTP por constantes, registro del último error
  includes/setup.php     asistente de páginas, menú y demostración (+ comandos WP-CLI)
  includes/settings.php  Ajustes › VISITAZO
  assets/js/visitazo.js  JS sin dependencias (formulario, filtros, video, consentimiento, eventos)
  assets/css/visitazo.css
  uninstall.php
docs/                    pruebas, inventario de activos y capturas
dist/                    ZIP instalables
```

Hooks disponibles para desarrolladores: `visitazo_quote_mail` (filtrar el correo), `visitazo_quote_sent` (acción tras un envío exitoso) y `visitazo_schema_graph` (ajustar el JSON-LD).
