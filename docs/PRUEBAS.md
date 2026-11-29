# Pruebas realizadas y pendientes

## Entorno de prueba (real, local)

| | |
|---|---|
| WordPress | 7.1.5 (clonado del repositorio oficial `WordPress/WordPress`) |
| PHP | 8.3.6 (CLI con servidor integrado `php -S`) |
| Base de datos | SQLite mediante el plugin oficial *SQLite Database Integration* v3.1.3 |
| Navegador | Chromium (Playwright), modo headless |
| Fecha | 25 de noviembre de 2026; repetidas el 29 de noviembre de 2026 tras el rediseño |

**No se probó en producción ni en un hosting real**, tampoco con MySQL/MariaDB, Apache/Nginx, HTTPS, caché de servidor ni un servidor de correo real. El entorno no tenía acceso a wordpress.org, por eso el registro de depuración muestra avisos de «no se pudo comprobar actualizaciones». Esos avisos son ajenos al tema y al plugin.

## Resultados

### Instalación

| Prueba | Resultado |
|---|---|
| `visitazo-theme.zip` y `visitazo-core.zip` se instalan y activan desde ZIP en un WordPress **nuevo y limpio** | ✅ |
| Asistente crea las 6 páginas, la portada y el menú | ✅ |
| Las 6 páginas y el sitemap responden 200; no hay errores PHP del tema ni del plugin en `debug.log` | ✅ |
| Sin proyectos publicados, la sección de portafolio no aparece para visitantes | ✅ |
| Tema sin plugin: las páginas cargan y no se muestran shortcodes en crudo | ✅ |
| Instalación en subdirectorio (`/wp/`): los enlaces relativos se reescriben correctamente | ✅ (detectado durante las pruebas) |
| Sintaxis PHP de todos los archivos (`php -l`) | ✅ |

### Bloques (editor)

| Prueba | Resultado |
|---|---|
| 19 patrones, 8 plantillas y 2 partes analizados con el parser del editor (`wp.blocks.parse`): sin bloques inválidos | ✅ 29/29 |
| Contenido generado por el asistente (Inicio, menú, proyecto con galería): sin bloques inválidos | ✅ |

### Diseño responsive (320, 390, 768 y 1280 px; 7 páginas)

| Prueba | Resultado |
|---|---|
| Sin desbordamiento horizontal en ningún ancho | ✅ |
| Sin errores de JavaScript en consola | ✅ |
| Capturas en `docs/capturas/` | ✅ |

### Formulario, portafolio y navegación (navegador): 25/25 ✅

- Servicio precargado desde `?servicio=dron`.
- Botones de WhatsApp ocultos cuando no hay número.
- Validación en cliente: errores accesibles, `aria-invalid` y foco en el primer error.
- Teléfono con menos de 10 dígitos rechazado.
- Envío válido **solo con teléfono** (sin correo): éxito, foco en el mensaje y `generate_lead` registrado una sola vez.
- `wp_mail()` recibe destinatario, asunto y cuerpo correctos. Sin correo no se agrega *Reply-To*; con correo, `Reply-To: Nombre <correo>`.
- Formulario breve de Inicio funcional.
- Filtros del portafolio: filtran, actualizan `aria-pressed` y anuncian el resultado.
- Etiqueta «Demostración» en todas las tarjetas de demostración y aviso en la página del proyecto.
- Ninguna petición externa antes de pulsar «Reproducir». Después se inserta un iframe `youtube-nocookie`.
- Galería con *lightbox* nativo.
- `quote_start` y `portfolio_view` registrados.
- Menú móvil: abre y se cierra con Escape. Existe el enlace «Saltar al contenido».

> Para verificar `wp_mail()` sin servidor de correo se usó un mu-plugin **solo de prueba** que intercepta `pre_wp_mail` y escribe el mensaje en un archivo. Ese mu-plugin no forma parte de los entregables.

### Seguridad del formulario (peticiones directas al servidor): 18/18 ✅

- Nonce inválido → 403.
- Envío en menos de 3 s → 429.
- Token de tiempo manipulado → 400.
- Honeypot lleno → respuesta neutra y **no se envía correo**.
- Validación en servidor (nombre, contacto, servicio, privacidad) → 422.
- Correo inválido rechazado.
- Intento de inyección de encabezados (`\r\nBcc:`) rechazado como correo inválido.
- Las etiquetas HTML se eliminan del contenido del correo.
- Sin JavaScript: redirección con estado y errores repoblados en la página.
- Límite de envíos por hora → 429.
- **Si `wp_mail` falla, el visitante ve un error (500) y no un éxito falso.** La copia queda marcada «Correo enviado: No».
- Solicitudes no expuestas por la API REST. Sitemap de usuarios desactivado. Proyectos de demostración con `noindex`.

### Analítica y consentimiento (con IDs ficticios solo en la base local): 11/11 ✅

- Aviso visible y **ninguna petición a Google/Meta antes de decidir**.
- Aceptar → se cargan `gtag.js` y `fbevents.js`.
- Rechazar → no se carga nada.
- La decisión se recuerda al recargar.
- El enlace «Preferencias de cookies» reabre el aviso.
- El botón de WhatsApp genera `https://wa.me/<número>?text=<mensaje>`.

### Administración: 13/13 ✅

- Las 5 pestañas de ajustes cargan sin errores.
- WhatsApp inválido rechazado con aviso.
- Guardar una pestaña no borra los valores de otras.
- La herramienta de correo de prueba informa el resultado.
- La caja SEO aparece en el editor.
- No se pueden crear solicitudes a mano.
- Aviso en el escritorio mientras existan proyectos de demostración.

### Accesibilidad (axe-core 4.10, WCAG 2.0/2.1 A y AA + buenas prácticas)

- 13 páginas (7 en español y 6 en inglés) × 2 anchos (390 y 1280 px): **0 violaciones** ✅.
- Problemas encontrados y corregidos durante las pruebas: contraste de los números de tarjeta, orden de encabezados en Portafolio y Nosotros, y una sección fuera de un *landmark* en la página de proyecto.

### Español e inglés con Polylang 3.9.2 (29 de noviembre de 2026): 15/15 ✅

Polylang se compiló desde su repositorio oficial de GitHub (versión 3.9.2), porque este entorno no tiene acceso a wordpress.org. En producción se instala desde el directorio de plugins.

- Instalación limpia desde los ZIP: el asistente crea los idiomas, las 12 páginas (6 por idioma), sus vínculos de traducción y los dos menús.
- `/en/` sirve la portada en inglés; `/en/home/` redirige a `/en/`.
- Formulario en inglés: etiquetas, servicio precargado, validación y mensaje de éxito en inglés, y enlace al aviso de privacidad en inglés.
- **El correo al negocio llega en español** aunque la solicitud venga de la página en inglés.
- Menú, pie, `lang="en-US"`, portafolio con categorías traducidas y página 404 en inglés.
- El selector de idioma enlaza la página equivalente (Servicios ↔ Services), y hay etiquetas `hreflang` es/en.
- Sin Polylang: el sitio funciona en un solo idioma, sin selector y con el menú del idioma del sitio.
- Detectado y corregido durante las pruebas: el mensaje de éxito salía en inglés en la página en español (ahora el formulario envía el idioma de la página), y la portada en inglés quedaba en `/en/home/` (el asistente activa la opción de Polylang correspondiente).

### Lighthouse 12.8 (móvil, configuración por defecto)

| Página | Rendimiento | Accesibilidad | Buenas prácticas | SEO | LCP | CLS | TBT |
|---|---|---|---|---|---|---|---|
| Inicio | 95 | 100 | 100 | 100 | 2.9 s | 0 | 0 ms |
| Contacto | 98 | 100 | 100 | 100 | 2.4 s | 0 | 0 ms |
| Portafolio | 97 | 100 | 100 | 100 | 2.5 s | 0 | 0 ms |
| Servicios | 94 | 100 | 100 | 100 | 3.0 s | 0 | 0 ms |

Medido tras el rediseño editorial (29 de noviembre de 2026). Respecto a la primera versión (98–99) bajó un poco por las dos tipografías propias (~120 KB en total, precargadas para evitar saltos de diseño).

**Factores a tener en cuenta:** se midió en local, sin latencia de red real, con ilustraciones WebP muy ligeras (3–15 KB) y tipografías alojadas en el propio sitio en lugar de fotografías, sin analítica activa y sin plugins adicionales. En el hosting real los resultados dependerán del servidor, de la caché, del peso de las fotografías reales y de las etiquetas de analítica que se activen. Es una referencia, no una garantía.

## Pendientes (requieren el entorno real o datos del negocio)

- [ ] Instalación en el hosting definitivo (versión de PHP, MySQL/MariaDB, HTTPS).
- [ ] Entrega real de correo con el SMTP elegido (bandeja de entrada y spam; SPF, DKIM y DMARC).
- [ ] Lighthouse en el dominio real con fotografías reales.
- [ ] Pruebas en dispositivos físicos: iPhone/Safari, Android/Chrome y tableta.
- [ ] Lectores de pantalla reales (VoiceOver, NVDA). Solo se hicieron pruebas automáticas con axe y de teclado básicas.
- [ ] Comportamiento con el plugin de caché o la CDN del hosting.
- [ ] Verificación de eventos en GA4 DebugView, GTM Preview y Meta Events Manager con los IDs reales.
- [ ] Validación de datos estructurados con la Prueba de resultados enriquecidos de Google una vez publicado el sitio.
- [ ] Revisión del aviso de privacidad por un especialista.
- [ ] Revisión de las traducciones al inglés por una persona nativa o con dominio profesional del idioma.
- [ ] Configuración de Polylang instalado desde wordpress.org en el hosting real.
- [ ] Prueba con versiones anteriores de WordPress (6.6–7.0) y PHP 7.4–8.2, si el hosting las usa.
