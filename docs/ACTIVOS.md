# Activos del tema y del plugin (v1.2.0, Brand Book v2.0)

Desde la versión 1.2.0 el tema ya **no incluye ilustraciones de demostración**. Los únicos recursos gráficos son los archivos maestros de marca entregados por VISITAZO.

## Marca

| Archivo | Uso | Origen |
|---|---|---|
| `visitazo-theme/assets/brand/*.svg` (9 archivos) | Logotipo del header (horizontal azul), del pie (horizontal con descriptor, marfil) y símbolo VZ del hero sin imagen | Archivos maestros del paquete «Logos v2.0» de VISITAZO, sin modificar |
| `visitazo-theme/assets/favicon/*` | favicon.ico, favicon.svg, apple-touch-icon, android-chrome 192/512 y site.webmanifest | Kit de favicon v2.0 de VISITAZO |
| `visitazo-theme/assets/img/og-default.jpg` | Imagen por defecto al compartir (1200 × 630) | Fondo azul profundo #17324D con el logotipo vertical con descriptor (marfil) del kit oficial |

El logotipo nunca se redibuja ni se escribe con texto: se usa el SVG maestro.

## Tipografía

| Recurso | Origen | Licencia |
|---|---|---|
| **DM Sans** variable (400–700), normal y cursiva | Alojada en el tema, paquete npm `@fontsource-variable/dm-sans` 5.2.8 | SIL Open Font License 1.1 (`assets/fonts/OFL-DMSans.txt`) |

Instrument Serif se retiró en la v1.2.0 (el Brand Book v2.0 usa solo DM Sans).

## Iconos

| Recurso | Origen | Licencia |
|---|---|---|
| Icono de WhatsApp (SVG en línea en `visitazo-core/includes/contact.php`) | Trazado simplificado del logotipo de WhatsApp | Marca de WhatsApp LLC / Meta; se usa solo para identificar el canal de contacto |
| Flechas y check | SVG en línea dentro del CSS del tema | GPL-2.0-or-later |

## Código de terceros

| Componente | Dónde | Licencia |
|---|---|---|
| Fragmento estándar de carga de Meta Pixel | `visitazo-core/assets/js/visitazo.js`, solo tras consentimiento y con ID configurado | Código de instalación publicado por Meta |
| Bloques, lightbox y navegación | Núcleo de WordPress | GPL-2.0-or-later |

Sin dependencias de npm ni Composer y sin CDN externos.

## Material que debe aportar el negocio

- Fotografías y videos reales con autorización del propietario de cada inmueble.
- Proyectos reales para el portafolio (el portafolio se oculta solo mientras no haya ninguno).
- Número de WhatsApp real, si se quiere mostrar el botón.
- Música con licencia para los videos que se publiquen en el sitio.
