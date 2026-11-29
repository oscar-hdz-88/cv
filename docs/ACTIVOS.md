# Inventario de activos

Todos los recursos visuales incluidos son **ilustraciones de demostración** creadas para este proyecto. **No son fotografías ni trabajos reales de VISITAZO**, y el sitio las identifica como tales: texto alternativo «Ilustración de demostración: …», crédito visible en el hero y etiqueta «Demostración» en los proyectos. Deben sustituirse por material real y autorizado antes del lanzamiento.

## Imágenes

| Archivo (tema) | Uso | Origen | Licencia | Tipo |
|---|---|---|---|---|
| `assets/img/hero-demo.webp` | Hero de Inicio | Ilustración vectorial original creada para este proyecto (fuente: `design/source-art/hero-demo.svg`), rasterizada a WebP | GPL-2.0-or-later, igual que el tema | **Demostración** |
| `assets/img/demo-interior.webp` | Servicios (Fotografía), proyectos demo | Original (`design/source-art/demo-interior.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/demo-kitchen.webp` | Servicios (Video), proyectos demo | Original (`demo-kitchen.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/demo-aerial.webp` | Servicios (Dron), proyectos demo | Original (`demo-aerial.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/demo-vertical.webp` | Servicios (Redes), proyectos demo | Original (`demo-vertical.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/demo-exterior.webp` | Servicios (Marketing), proyectos demo | Original (`demo-exterior.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/demo-pool.webp` | Nosotros, proyectos demo | Original (`demo-pool.svg`) | GPL-2.0-or-later | **Demostración** |
| `assets/img/og-default.jpg` | Imagen por defecto al compartir en redes (Open Graph) | Composición del hero con el wordmark de texto «VISITAZO» | GPL-2.0-or-later | **Provisional** hasta tener logotipo y fotografía reales |

No se usaron bancos de imágenes, fotografías de terceros ni imágenes generadas con servicios externos de IA.

## Iconos y tipografía

| Recurso | Origen | Licencia |
|---|---|---|
| Icono de WhatsApp (SVG en línea en `visitazo-core/includes/contact.php`) | Trazado simplificado del logotipo de WhatsApp | El logotipo es marca de WhatsApp LLC / Meta; se usa solo para identificar el canal de contacto, conforme a sus lineamientos de marca. Verifica su uso vigente con el negocio. |
| Iconos de línea de los servicios, flechas y check | SVG en línea dentro del CSS del tema, creados para este proyecto | GPL-2.0-or-later |
| Tipografía de títulos: **Instrument Serif** (normal y cursiva) | Alojada en el tema (`assets/fonts/`), obtenida del paquete npm `@fontsource/instrument-serif` 5.2.8 | SIL Open Font License 1.1 (`assets/fonts/OFL-InstrumentSerif.txt`) |
| Tipografía de texto: **DM Sans** (variable) | Alojada en el tema, paquete npm `@fontsource-variable/dm-sans` 5.2.8 | SIL Open Font License 1.1 (`assets/fonts/OFL-DMSans.txt`) |
| Wordmark «VISITAZO.» | Texto en CSS (DM Sans en negrita, punto terracota) | Provisional; se oculta al subir el logotipo |

## Código de terceros

| Componente | Dónde | Licencia |
|---|---|---|
| Fragmento estándar de carga de Meta Pixel | `visitazo-core/assets/js/visitazo.js`, solo se ejecuta tras el consentimiento y si hay ID configurado | Código de instalación publicado por Meta |
| Bloques, lightbox y navegación de WordPress | Núcleo de WordPress | GPL-2.0-or-later |

No hay dependencias de npm ni de Composer en el tema ni en el plugin, y no se cargan CDN externos: las tipografías se sirven desde el propio sitio (sin Google Fonts).

## Material que debe aportar el negocio

- Logotipo definitivo (PNG transparente o SVG).
- Fotografías y videos reales con autorización de uso del propietario de cada inmueble y, si aparecen, de las personas.
- Imagen para compartir de 1200 × 630 px.
- Música con licencia para los videos (si se publican en el sitio).
