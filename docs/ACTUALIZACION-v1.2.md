# VISITAZO: actualización a Brand Book v2.0 (tema y plugin 1.2.0)

Fecha: 9 de diciembre de 2026. Paquetes: `visitazo-theme.zip` 1.2.0 y `visitazo-core.zip` 1.2.0.
Nada de esto se ha aplicado en visitazo.com: todo se probó en un entorno aparte.

---

## 1. Resumen de cambios

**Identidad (tema)**
- Paleta oficial v2.0: Azul profundo #17324D, Petróleo #1E4B4F, Terracota #B4573B (solo acento), Arena #D8C5A3, Marfil #F3EEE4 y Terracota oscuro #A04B32 para texto de acento. Fondo web #FAF8F4. Se desactivan los colores personalizados para que nadie salga de la paleta desde el editor.
- Solo DM Sans (400 a 700), alojada en el propio sitio. Se retira Instrument Serif. Los títulos antiguos en cursiva se muestran en DM Sans sin cursiva.
- Logotipo maestro en SVG (sin redibujar): horizontal azul en el header y horizontal con descriptor REAL ESTATE MARKETING STUDIO en marfil en el pie.
- Kit de favicon v2.0 (ico, svg, apple-touch, android 192/512 y manifest) e imagen para compartir 1200 × 630 con el logotipo oficial.
- Esquinas rectas (2 px máximo en botones), sin sombras ni degradados.
- Header: Inicio, Servicios, Portafolio, Nosotros, Contacto, ES/EN y botón «Solicita una cotización» (EN: Home, Services, Portfolio, About, Contact, «Request a quote»).
- Slogan ES «La primera mirada decide la visita.»; EN conserva «The first look inspires the visit.».

**Contenido y limpieza**
- Se eliminan del sitio público las ilustraciones de demostración, la leyenda del hero y la tarjeta de Marketing (Fase 3). Esto ocurre al mostrar la página, sin tocar la base de datos.
- Nuevos patrones con los textos v2.0: hero, 5 servicios de Fase 1 y 2, diferenciadores, proceso en 3 pasos, cobertura (Puerto Vallarta a Punta de Mita), detalle de servicios, Nosotros y cierre con formulario.
- El hero usa la **imagen destacada** de la página Inicio. Sin imagen, muestra el símbolo VZ sobre petróleo.
- Portafolio: se oculta solo (menú, botones y `noindex` en su página) mientras no haya proyectos reales publicados. Ajuste en *Ajustes › VISITAZO › Negocio*.

**Formulario y medición (plugin)**
- Servicios del formulario sin Fase 3: Fotografía, Video, Dron, Recorridos, Reels/redes, Fichas y materiales, «Varios / no estoy seguro».
- Nuevo campo opcional «Empresa o inmobiliaria», incluido en el correo y en el registro.
- Eventos: `generate_lead`, `whatsapp_click`, `email_click`, `quote_click`, `portfolio_view`. Los IDs de GA4/GTM/Pixel se capturan en *Ajustes › VISITAZO › Analítica*; no se incluye ninguno.
- Corrección del botón EN que apuntaba a `/en/en/contact/`.
- hreflang es-MX, en y x-default.
- Herramienta opcional «Brand Book v2.0» para reemplazar el contenido de las páginas ya creadas, con copia previa y botón de restaurar.

**Sin cambios**: SMTP, correos configurados, indexación, mecanismos de seguridad del hosting. No se añadieron servicios externos, plugins de pago ni accesos remotos.

## 2. Archivos modificados

**Tema `visitazo-theme`**
- Modificados: `style.css`, `theme.json`, `functions.php`, `assets/css/theme.css`, `assets/img/og-default.jpg`, `parts/header.html`, `parts/header-en.html`, `parts/footer.html`, `parts/footer-en.html`, `languages/en_US.po/.mo`, y los patrones `hero`, `services-grid`, `services-detail`, `benefits`, `process`, `coverage`, `cta-quote`, `about`, `contact`, `page-services`, `page-about`, `page-portfolio`, `page-contact`.
- Nuevos: `inc/brand.php`, `assets/brand/` (9 SVG maestros), `assets/favicon/` (6 archivos), `patterns/about-team.php` (estructura de equipo, no se inserta sola).
- Eliminados: Instrument Serif y su licencia, 7 imágenes `demo-*.webp` / `hero-demo.webp`.

**Plugin `visitazo-core`**
- Modificados: `visitazo-core.php`, `includes/helpers.php`, `includes/quote-form.php`, `includes/contact.php`, `includes/settings.php`, `includes/setup.php`, `assets/js/visitazo.js`, `assets/css/visitazo.css`, `languages/visitazo-core-en_US.po/.mo`.
- Nuevo: `includes/brand-v2.php`.

Repositorio: rama `claude/visitazo-brand-book-v2` de `oscar-hdz-88/cv`.

## 3. Requisitos y compatibilidad

- WordPress 6.6 o superior. Probado en **WordPress 7.2** (la versión de producción).
- PHP 7.4 o superior declarado; **probado en PHP 8.3**. No se usó sintaxis exclusiva de PHP 8, pero PHP 7.4 no se probó. Recomendado: PHP 8.2 u 8.3 en NEUBOX.
- Polylang 3.7.5 (gratuito) para ES/EN.
- Navegadores con soporte de `:has()` (Safari 15.4+, Chrome 105+, Firefox 121+). En navegadores más viejos el hero muestra el fondo petróleo detrás de la foto, sin romper nada.
- Sin Elementor, sin plugins de pago, sin costos recurrentes.

## 4. Pruebas realizadas y pendientes

**Realizadas (entorno aparte: WP 7.2, PHP 8.3, SQLite, Polylang 3.7.5, copia del contenido v1.1)**
- Actualización desde wp-admin subiendo los ZIP con «Reemplazar actual con la subida»: tema y plugin actualizados sin errores, plugin activo y ajustes conservados.
- Inicio, Servicios, Nosotros, Contacto, Home, Services y Contact: respuesta 200 y sin desbordamiento horizontal a 390, 820 y 1440 px.
- Sin enlaces `/en/en/`; hreflang presente; `/favicon.ico` responde.
- Formulario: validación, envío correcto, correo con «Empresa», `generate_lead` una sola vez y sin servicios de Fase 3.
- Portafolio: aparece con un proyecto real y desaparece sin proyectos.
- Editor de bloques: 20 patrones, 13 páginas, 4 partes y 8 plantillas sin bloques inválidos.
- Herramienta v2.0: aplicar y restaurar en las 10 páginas ES/EN.
- `php -l` sin errores en todos los archivos PHP; registro de errores limpio (solo avisos de conexión a WordPress.org propios del entorno de prueba).

**Pendientes (requieren el sitio real o dispositivos reales)**
- Hosting NEUBOX con MariaDB y la versión de PHP real.
- Envío real con FluentSMTP / el SMTP configurado.
- iPhone, iPad y Android físicos (las vistas previas son emulación de Chrome).
- Favicon en Safari, Chrome y pantalla de inicio de iOS.
- Lighthouse / PageSpeed y revisión WCAG 2.2 AA con herramientas. **No se declara ninguna puntuación.**
- GA4/GTM con IDs reales (Etapa 2).

## 5. Copia de seguridad (antes de tocar nada)

Haz las dos; tardan unos minutos.

**A. UpdraftPlus (desde WordPress)**
1. *Ajustes › Respaldos de UpdraftPlus* › **Respaldar ahora**.
2. Marca «Incluir la base de datos» y «Incluir los archivos». Acepta.
3. Espera a que termine y confirma que la copia aparece en «Respaldos existentes» y en Google Drive.

**B. DirectAdmin (NEUBOX)**
1. Entra a DirectAdmin › **Administrar respaldos** (Create/Restore Backups).
2. Elige respaldo completo (sitio web, base de datos y correo) y créalo.
3. Cuando llegue el aviso, descarga el archivo a tu computadora.

**C. Guarda los ZIP actuales**
Ten a mano los ZIP de la versión 1.1.1 / 1.1.0 (los que me enviaste) para el procedimiento de reversión.

## 6. Actualización paso a paso desde wp-admin

Hazlo en un horario con poco tráfico. Orden: primero el plugin, luego el tema.

1. **Plugin**: *Plugins › Añadir nuevo plugin › Subir plugin* › elige `visitazo-core.zip` › **Instalar ahora**.
2. WordPress dirá que el plugin ya está instalado. Pulsa **Reemplazar actual con la subida**. Debe decir «Plugin actualizado correctamente». No hace falta reactivarlo.
3. **Tema**: *Apariencia › Temas › Añadir nuevo tema › Subir tema* › elige `visitazo-theme.zip` › **Instalar ahora** › **Reemplazar actual con la subida**. Debe decir «Tema actualizado correctamente».
4. Abre el sitio en una ventana de incógnito y revisa Inicio, Servicios y Contacto en ES y EN.
5. **Header y pie personalizados**: si en algún momento editaste el header o el pie en *Apariencia › Editor › Patrones › Partes de plantilla*, esas versiones guardadas tienen prioridad sobre las del tema. Si ves el header antiguo, abre la parte, menú ⋮ › **Restablecer** (o «Borrar personalizaciones»). Haz lo mismo con la plantilla de Inicio si la personalizaste.
6. **Logo e icono antiguos**: en *Apariencia › Editor › Estilos* o en el Personalizador, si hay un «Icono del sitio» o «Logo» anterior, quítalo. Si dejas un Icono del sitio, WordPress lo usa en lugar del favicon v2.0.
7. **Nombre del sitio en inglés**: *Idiomas › Traducciones de cadenas* › busca el título del sitio y la descripción y revisa el texto en inglés.
8. **Imagen del hero**: en *Páginas › Inicio* › **Imagen destacada**, sube una fotografía real (y en *Home* para inglés). Sin foto se ve el símbolo VZ.
9. **Textos de las páginas (opcional)**: actualizar el tema cambia diseño, colores, logo, header y pie, pero **no** los textos guardados de las páginas creadas con el asistente. Si quieres los textos y el diseño v2.0 completos:
   - Ve a *Ajustes › VISITAZO › Herramientas* › sección «Brand Book v2.0».
   - Marca las páginas (puedes empezar solo con Inicio) y, si no personalizaste la lista de servicios del formulario, marca también esa casilla.
   - Pulsa **Aplicar contenido v2.0 a las páginas elegidas**.
   - Antes de cambiar nada se guarda una copia del contenido y del SEO de cada página y una revisión. Si algo no te gusta, pulsa **Restaurar contenido anterior**.
   - Ojo: los cambios que hayas hecho a mano en esas páginas se sustituyen.
10. **Indexación**: no la actives todavía. Sigue igual hasta que lo autorices (Etapa 2).

## 7. Reversión (si algo sale mal)

**Rápida (5 minutos)**: repite el paso 6 con los ZIP anteriores (tema 1.1.1 y plugin 1.1.0) usando «Reemplazar actual con la subida». Los ajustes del plugin y los mensajes recibidos se conservan.
- Si usaste la herramienta v2.0, primero pulsa **Restaurar contenido anterior** en las mismas páginas (con el plugin 1.2.0 todavía instalado).
- Si el header o el pie se ven raros, restablece las partes de plantilla (paso 6.5).

**Completa**: restaura la copia de UpdraftPlus (*Respaldos existentes › Restaurar*, marca tema, plugins y base de datos) o, si no puedes entrar a WordPress, la copia de DirectAdmin.

## 8. Validación después de actualizar

- [ ] *Plugins*: VISITAZO Core 1.2.0 activo. *Apariencia › Temas*: VISITAZO 1.2.0 activo.
- [ ] Header con el logotipo oficial, menú completo, ES/EN y botón «Solicita una cotización».
- [ ] En inglés, el botón «Request a quote» abre `/en/contact/` (no `/en/en/contact/`).
- [ ] Sin imágenes de demostración, sin leyendas «demostración/pendiente» y sin Marketing/Ads/campañas.
- [ ] Portafolio oculto en el menú mientras no haya proyectos reales.
- [ ] Pie con el logotipo con descriptor y el slogan.
- [ ] Favicon nuevo en la pestaña del navegador (puede tardar; prueba en incógnito).
- [ ] Enviar una cotización de prueba desde el celular: mensaje de éxito y correo recibido en hola@visitazo.com con el campo «Empresa».
- [ ] *Ajustes › VISITAZO › Herramientas › Enviar correo de prueba* funciona.
- [ ] Revisar en iPhone y iPad: sin desplazamiento lateral, menú hamburguesa funciona.
- [ ] *Ajustes › Lectura*: «Disuadir a los motores de búsqueda» sigue como estaba (no cambiar).
- [ ] Sin avisos en *Herramientas › Salud del sitio*.

## 9. Datos y recursos que faltan

1. Versión de PHP del hosting (*Herramientas › Salud del sitio › Información › Servidor*).
2. Confirmar si Contact Form 7 está instalado. El formulario del sitio es el propio de VISITAZO Core, no CF7; si CF7 no se usa, se puede desactivar.
3. Si el header o el pie se editaron en el Editor del sitio.
4. Número de WhatsApp real (si se quiere mostrar el botón). Sin número, el botón no aparece.
5. Fotografías y videos reales con autorización: foto para el hero (horizontal, mínimo 1600 px de ancho) y proyectos para el portafolio.
6. Tiempo de respuesta real para cotizaciones (hoy el texto dice «te respondemos con una propuesta» sin plazo).
7. Cuentas de redes sociales (Instagram, Facebook, YouTube, TikTok) si se van a enlazar.
8. Nombre, foto y breve biografía del fundador o del equipo (patrón «Equipo» listo, no publicado).
9. Para Etapa 2: IDs de GA4/GTM, acceso a Search Console y perfil de Google Business, y tu autorización para indexar.
