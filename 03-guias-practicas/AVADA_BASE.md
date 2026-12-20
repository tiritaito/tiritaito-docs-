# TIRITAITO.COM — Avada: base
**Cómo funciona Avada en nuestro entorno, qué decisiones globales están tomadas y por qué, y qué hay que vigilar en la web publicada**
*Documento 1 de 3 de la documentación de Avada · versión 3 · 18 de diciembre de 2026, tras la optimización de rendimiento (§0, §1, §4, §5, §6, §7 y §9 actualizadas; pendiente de revisión de Carlitos) · Versión 2 del 10 de diciembre · Versión 1 aprobada el 29 de noviembre*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

Ábrelo cuando **configures algo global**, toques tipografía o colores, cambies algo en la web publicada o trabajes con Local.

| Si necesitas… | Abre… |
|---|---|
| **Cómo funciona Avada, Local, tipografía, CSS maestro, web publicada, Critical CSS** | **Este documento** |
| Qué elemento uso para una necesidad concreta | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| El nombre exacto de una casilla o cómo está montado un sistema | `SISTEMAS_ACF.md` |
| Direcciones y claves de Local frente a la web publicada | `04_ENTORNO_LOCAL.md` |
| Qué pasó al lanzar | `LANZAMIENTO_WEB_NUEVA.md` |
| **Cuándo regenerar Critical CSS, purgar la caché, actualizar y volver atrás** | `RENDIMIENTO_Y_CACHE.md` |
| El valor real de un ajuste | `avada-global-options.json` (el export) |

**Estados:** ✅ funciona o está confirmado · ⚠️ deducido, conviene comprobarlo · 🔲 sin probar o sin confirmar · ❌ no funciona o descartado.

**Principio:** este documento guarda **decisiones y razones**, no valores copiados. Ante la duda, **manda el export**. 🔲 El export del repositorio es anterior al lanzamiento (14 nov) y a la optimización (15 a 18 dic): no refleja la web publicada. Hay que sacar un export saneado nuevo (§2.4) y subirlo a `exports/`.

**Documentación oficial:** la de nuestra versión (Avada Classic 7.17.x) está en **`classic.avada.com`**. `avada.com` describe ya **Avada One**, que es otro producto, de pago, y que no usamos. Las URL antiguas de `avada.com/documentation` suelen redirigir a `classic.avada.com`.

---

## 1. Cómo trabajamos (orientación, no reglamento)

1. **Mínimo código posible.** Antes de escribir nada, mira si lo resuelve un elemento nativo, solo o con ACF.
2. **Responsive es parte del diseño.** Decide cómo se ve en Desktop, Medium (tablet) y Small (móvil) con el icono **Responsive** de cada elemento. Revisa con el editor, DevTools o un móvil real, **nunca con Live Link**.
3. **Ninguna sección ocupa la pantalla completa por defecto** (`min-height: 100vh`), salvo razón explícita.
4. **Boceto antes de construir** una sección nueva (Hna C dibuja libre; Hno A construye con elementos nativos).
5. **Una sola persona construye a la vez.** La web publicada la ven los visitantes: un cambio a medias se nota.
6. **Antes de un cambio grande en la web publicada, ten una copia reciente** (JetBackup o propia). No se ha decidido tener un sitio de pruebas.
7. **Si el cambio afecta al aspecto de la parte de arriba de una página, regenera Critical CSS** al terminar (§4.3). Cambiar contenido (textos, enlaces, audios, fotos) no obliga a nada.
8. **La parte de arriba de cada página va ligera:** una imagen principal (con *Skip Lazy Loading*), sin animación de entrada, sin letras nuevas, sin vídeos pesados y con hueco reservado a imágenes y vídeos para que la página no salte.

**Cuándo saltarte esto:** cuando una prueba real diga otra cosa; después se actualiza aquí.

---

## 2. Local y entorno

*Local sigue existiendo, pero no se ha decidido usarlo como sitio de pruebas. Lo que sigue vale si se vuelve a abrir.*

### 2.1 Licencia y dominio

- ✅ Cada licencia de Avada incluye un sitio real y uno de pruebas gratis. `tiritaito-real.local` califica por terminar en `.local`. Si pide licencia nueva, **no pagar**: contactar con soporte.
- 🔲 Local se desvinculó para el lanzamiento; sin confirmar que se volviera a vincular.
- ✅ Dominio de Local: `tiritaito-real.local` (con guion).
- ✅ Local vive en la raíz. No añadir `/blog/`: provoca un bucle de redirecciones y pérdida de estilos (12 jul 2026). Se arregla con WP-CLI: `siteurl`, `home` y `wp rewrite flush --hard`.
- ✅ SSL: pulsar «Trust» en Local; sin eso, `/wp-json` puede responder mal.

### 2.2 Herramientas de Local

| Herramienta | Para qué | Aviso |
|---|---|---|
| Adminer («Database») | Mirar `wp_options` y casillas | — |
| WP-CLI («Open Site Shell») | Pruebas y arreglo si el panel se bloquea | — |
| Live Link | Enseñar la **estructura** | ❌ No sirve para revisar diseño |
| Blueprint | Foto fija; sirve de copia | No queda sincronizado |
| Cloud Backups (v10+) | Copia en Google Drive o Dropbox | Base del trabajo con dos ordenadores |

El Local se perdió por completo el 26 de julio de 2026: **guarda un Blueprint**.

### 2.3 Dos ordenadores a la vez

Local no sincroniza nada entre ordenadores. Regla: **el principal manda**.
1. Antes: en el principal, Backups → Create backup. En el segundo, borrar el sitio `tiritaito-real` viejo y restaurar ese backup.
2. Durante: llevar una tabla de cada cambio (panel, campo, valor).
3. Después: repetirlo a mano en el principal.

Si al conectar Drive sale `insufficient authentication scopes` o `Error 403`: Settings → Connected Accounts → Google Drive → Disconnect, volver a conectar y aceptar todos los permisos.

### 2.4 Export de Global Options y saneador

- Herramienta: `saneador-avada-options.html` (doble clic, funciona sin red).
- Cuándo: antes y después de un cambio de configuración, **y antes de actualizar Avada**.
- Pasos: Avada → Options → Import/Export → Download Data File → guardar el original **fuera del repositorio** y nunca pegarlo en un chat → abrir el saneador con el export y `claves_conocidas.json` → *Procesar* → leer el veredicto → subir **solo** `avada-global-options.json` y `claves_conocidas.json` a `03-guias-practicas/exports/`.
- Si sale «A revisar»: credencial real → añadir a `CAMPOS_A_VACIAR`; falso positivo → `CAMPOS_CONFIRMADOS_INOFENSIVOS`. **Nunca pegar el valor en un chat.**
- Solo mira nombres de campo, no valores. **Nunca importar el JSON saneado en Avada**: borraría credenciales.
- Para comparar valores entre dos exports, compara los JSON ya saneados: el saneador no compara valores.
- 🔲 El saneador debe vaciar también `custom_css`.

---

## 3. Cómo organiza Avada una página

Cada página tiene **Header, Page Title Bar, Content y Footer**. Un **Layout** decide cuál se usa. Hay un **Layout Global** y Layouts **condicionales**; gana el más específico (si empatan, el que está más abajo). No se combinan.

✅ Al asignar una Header Section al Layout Global, las opciones de cabecera de Global Options **dejan de tener efecto**. Se usa Header Builder y no se toca la parte antigua de Global Options.

**Header o Footer nuevo:** Avada → Layouts → Layout Section Builder → tipo y nombre → Create → diseñar y guardar → Layout Builder → en el Layout Global, icono `+` → elegirlo.

**Layout condicional:** Layout Builder → Create New Layout → asignar secciones → **Conditions** → guardar.

**Página sin header:** se hace con las **Page Options** de la página. 🔲 Sin confirmar el campo de «clase CSS» de página; no se usa.

**Dónde vive una pieza reutilizable:** `AVADA_ELEMENTOS_Y_PATRONES.md` §1.

**Layout y Critical CSS:** cambiar el Layout de un tipo de contenido (episodio, seminario…) obliga a regenerar Critical CSS de ese tipo; tocar cabecera, menú o pie, a regenerar todas (§4.3). La imagen principal de arriba de un tipo de contenido se marca **una vez, en su Layout**.

🔲 Sin confirmar cómo quedaron al publicar: retoques del header «Studio» (barra negra, buscador e iconos, fondo de acuarela, tipografía del título), menú móvil (Off-Canvas «Menu Movil») y Blueprint «de base».

---

## 4. Global Options: decisiones vigentes

| Área | Decisión | Por qué |
|---|---|---|
| **Ancho** | *Layout* = Wide + *Site Width* fijo | «Boxed» es un marco con sombra, no «contenido centrado» |
| **Default Page Template** | 100% Width | Solo da a cada Container la opción de ir a lo ancho |
| **Breakpoints** | ~1024 px; `visibility_small` 480 | Coincide con los snippets. Duda menor: header entre 800 y 1024 px |
| **Responsive Typography Sensitivity** | 0 | Mandan las fórmulas fluidas; un px fijo ya no se reduce en móvil |
| **Colores** | Paleta `--tt-*` en los slots de Avada | Elegir «Color N» da el color de marca |
| **Fondo** | Blanco, sin modo oscuro | Identidad de marca |
| **Radios** | `--tt-r-web` = 15 px en Avada. `25/14/8` en snippets y app | Pendiente alinear Toggles y Forms (10 px). ⚠️ La 7.17 trae radio de esquina propio en Toggles: revisar (§6.5) |
| **Page Title Bar** | Se gobierna por Layouts | Igual que el header |
| **Portfolio** | Desactivado | Post Cards cubre el carrusel |
| **Eventos, Forms, Off Canvas, ACF** | Activados | Ver `AVADA_ELEMENTOS_Y_PATRONES.md` |
| **Maintenance Mode** | Apagado | La web está publicada |

### Colores

| Slot | Variable | Nombre en el panel |
|---|---|---|
| Color 1 | `--tt-bg` | Fondo Blanco |
| Color 2 | `--tt-surf2` | Superficie secundaria |
| Color 3 | `--tt-sep` | Separador |
| Color 4 | `--tt-txt4` | Marcador de posición de texto |
| Color 5 | `--tt-red` | «Rojo Director» (conviene «Rojo Principal») |
| Color 6 | `--tt-red-d` | Rojo Hover |
| Color 7 | `--tt-txt2` | Texto secundario |
| Color 8 | `--tt-txt` | Texto Principal |
| Personalizado 1 | (parece `--tt-red-bg`) | Fondo Hover |

🔲 `--tt-txt3`, `--tt-green`, `--tt-orange` y `--tt-alert` sin cargar.

### 4.1 Rendimiento: valores vigentes (tras la optimización del 15 al 18 de diciembre)

*Un cambio cada vez. Tras cada cambio: **Reset Avada Caches → Purgar todo en LiteSpeed → mirar en ventana privada y en el móvil**. Antes de cambiar un valor, anotarlo: es la marcha atrás.*

| Ajuste (en Avada → Options) | Valor actual | Marcha atrás | Fecha |
|---|---|---|---|
| Lazy Load (imágenes, iframes, contenedores) | Activado (la imagen principal de arriba se marca con *Skip Lazy Loading*) | — | — |
| jQuery Migrate | Quitado (mantiene apagado el Elastic Slider) | — | — |
| Emojis | Quitados | — | — |
| *Font Face Rendering* | Swap Non-Icon Fonts (ver §5.8) | — | — |
| **Preload Key Fonts** | **Ninguna** (era «todas, solo el peso 400»). Las letras son archivos propios: la precarga se haría desde el `<head>` (§5.8) | Volver al valor anterior | 16 dic |
| Video Facade | Activado | — | — |
| **Optimize Offscreen Rendering** | Activado. Avada no dibuja los Containers de abajo hasta que te acercas; puede causar saltos. Se puede excluir Container por Container (pestaña Extras) sin apagarlo en toda la web | — | — |
| CSS Compiling Method / JS Compiler | File / On | — | — |
| Load Stylesheets In Footer | Off (encendido provoca saltos) | — | — |
| **Load Frontend Block Styles** | **Off** (antes On) | Poner On | 16 dic |
| **Número de revisiones** | **10** (antes sin límite) | Poner -1 | 16 dic |
| **Google Maps, Avada Slider y FAQs** | **Off** | Poner On | 16 dic |
| Forms, Off-Canvas, Studio | Se quedan activos (se usan) | — | 16 dic |
| jQuery en el pie | Se deja (Off) | — | 16 dic |
| **Avada Image Sizes** | Quitados los **9 tamaños marcados (L)** (los de blog, portfolio y similares). ⚠️ Los de ancho 200, 400, 600, 800 y 1200 siguen; la propuesta de dejar solo 400, 800 y 1200 **no consta aplicada** | Volver a marcarlos | 15-16 dic |
| **Big Image Size Threshold** | **1920** (antes 2560) | Poner 2560 | 15-16 dic |
| Upload Image Format / Keep Original | WebP / Off (guarda los originales fuera de la web) | — | — |
| **Video Preloading** | **None** (antes Auto). Es **global**: afecta a cualquier vídeo propio | Poner Auto | 16-17 dic |
| **Critical CSS** | **On** (Dynamic CSS & JS). Ver §4.3 | Off, o borrar lo generado | 17 dic |
| Gzip | Off (🔲 comprobar que el servidor ya comprime). Escribe en el `.htaccess` | — | — |

**No se usa el Performance Wizard** (el asistente de optimización de Avada): casi todo lo suyo ya está puesto a mano; su paso «Elements» apaga elementos del constructor en toda la web y afecta a páginas viejas y nuevas; el de letras usa los mismos ajustes de siempre. **Tampoco «Run Element Scan».** Volver a mirarlo solo si en enero los datos de usuarios reales siguen mal; si alguien lo ejecuta, export saneado antes y nunca el paso «Elements».

**Se queda en manos de LiteSpeed** la caché de páginas (1 hora; Conecta y `/wp-json/tiritaito/` no se guardan; móvil activada desde el 18 dic). **Se queda en manos de Avada** estilos, scripts, Critical CSS, imágenes y letras. Cada tarea tiene un solo dueño: **no activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada.** Detalle de LiteSpeed en `00_CORE.md` §1.1.

**Aplazado, sin cambios:** quitar tamaños de WordPress y regenerar miniaturas (**nunca** «Redimensionar imágenes existentes»); dejar solo 3 tamaños de Avada; 4 imágenes pesadas de la galería «¿Qué hacemos?»; comprimir antes de subir desde la app; jQuery en el pie; **Avada One** y **FileBird** (fase 6).

### 4.2 Imágenes: cómo se sirven

- Al subir una foto se crean copias (WordPress y Avada); el navegador **descarga solo una**, así que las copias ocupan disco pero no frenan la web. Lo que frena es que se elija una demasiado grande.
- En Avada 7.17 el visor que amplía imágenes abre el tamaño completo ✅: por eso interesa que el original no pase de **1920 px de ancho**.
- **Editores:** fotos de 1920 px de ancho como máximo y vídeos ligeros (el MP4 de Lenguas pesaba 23 MB y era el 96 % de los 24 MB de la página de Conecta).
- Si tras quitar un tamaño una página descarga la **original** donde antes bajaba una pequeña, volver a marcar el tamaño que falte.
- **Imagen principal de arriba** (la que Google llama LCP):
  - Elemento *Imagen*: *Skip Lazy Loading* y *Fetch Priority: High*.
  - Fondo de un Container o una Columna: *Skip Lazy Loading* (o *Preload*, según el elemento) y **después regenerar Critical CSS**, que adelanta la descarga de la imagen marcada ✅.
  - Una o dos por página; **nunca en global** (se descargarían todas a la vez y competirían).
  - Para un tipo de contenido se ajusta una vez, en su *Layout* ⚠️ (si la imagen es dinámica, comprobarlo en una ficha).
  - Cambiar una imagen de arriba que lleva *Skip Lazy Loading* obliga a regenerar esa página (si no, se adelanta la descarga de la antigua ⚠️).
  - Decisión del 18 dic (Carlitos): **no se hace nada más por ahora** con el aviso «Se debe aplicar fetchpriority=high» de PageSpeed (el beneficio es pequeño y el trabajo es por plantilla). Se revisa hacia el 14 de enero. Conecta ya lo tiene (`brisa.webp`). En Inicio el elemento principal es el fondo de la Columna del bloque «Adviento» (una novedad editable desde la app ⚠️): decide Hno A.

### 4.3 Critical CSS

*Critical CSS son los estilos mínimos para pintar lo primero que se ve. Avada los pone al principio de la página y deja el resto para el final. Es como una «foto» del aspecto de la parte de arriba.*

**Estado:** ✅ activado el 17 dic (Avada → Options → Performance → Dynamic CSS & JS) y generado el 18 dic en toda la web (páginas y tipos de contenido) sin fallos, según Carlitos. 🔲 **Episodio y Temporada:** regenerar cuando Hno A termine su arreglo de la página del episodio.

**Qué se puede generar:** el desplegable ofrece *Homepage*, *All Pages*, *Specific Pages & Posts* y un *Global Single* por cada tipo de contenido (Episodio, Temporada, Seminario, Hombre de Dios, Vía Crucis, Evento, las novenas…). Los *Global Single* de tipos propios llegaron con Avada **7.17.3**. Un solo Critical CSS vale para todas las fichas de ese tipo.

**Cuándo regenerar** (Critical CSS son estilos, no contenido):

| Qué se ha hecho | ¿Regenerar? |
|---|---|
| Cambiar textos, enlaces, audios o el contenido del día; poner otra foto | **No** |
| Cambiar la imagen principal de arriba, si lleva *Skip Lazy Loading* | **Sí**, esa página |
| Añadir, quitar o mover un elemento o contenedor de la primera pantalla; cambiar sus colores, tamaños, fondos o márgenes | **Sí**, esa página o ese tipo |
| Cambiar el *Layout* de un tipo de contenido | **Sí**, ese tipo |
| CSS propio nuevo o cambiado | **Sí**, donde se use ⚠️ (si no, puede quedar el estilo antiguo) |
| Cabecera, menú, pie, colores, letras o botones globales, CSS general, **actualizar Avada** | **Sí**, todas |
| Página nueva o duplicada | Al terminarla, generarla. Mientras tanto funciona sin él |

**Cómo:** Avada → Maintenance → Critical CSS → buscar la página → *Regenerate* (o marcar varias y regenerarlas a la vez) → esperar **sin cerrar la pestaña** → LiteSpeed → *Purgar todo* → mirar en ventana privada y en el móvil.

**Quién:** quien cambie el aspecto, al terminar. Los editores no tienen que hacer nada. **Red de seguridad (propuesta, pendiente de OK):** regenerar todas el primer lunes de cada mes y tras cada actualización.

**Criterio (decidido por Carlitos):** se trabaja **como si Avada no regenerara sola al guardar**, que es lo que indica su documentación. Regenerar de más no hace daño.

**Si alguien se olvida:** lo normal es que lo nuevo se vea un instante sin estilo o dé un pequeño salto; se arregla regenerando. No rompe la página ⚠️.

**Marcha atrás:** borrar lo generado (Acciones en lote) o poner Critical CSS en Off; después, purgar LiteSpeed. Es el interruptor de emergencia: se vuelve a encender cuando se arregle.

**Aviso de Avada 7.17.3:** su registro de cambios dice que también corrigió un Critical CSS que contenía una etiqueta de cierre de estilo y rompía la página. No se han encontrado publicadas las notas completas de la 7.17.3.

### Privacidad y fuentes de Google

🔲 **La web ya está publicada y no consta la decisión.** El export previo tenía las fuentes en `cdn` («Google Fonts Load Method») y el consentimiento de cookies apagado. Falta saber qué seguimiento tiene el sitio, si hay texto de Política de Privacidad y qué pasó con Adapta RGPD. Comprobar en el navegador (F12 → Red → filtro «Font» → recargar) que las letras vienen de `tiritaito.com`; si alguna viniera de Google, se enviarían a Google las IP de los visitantes (Avada lo avisa).

---

## 5. Tipografía

El tipo de letra y su tamaño se deciden en el **global** y los elementos heredan. El tamaño es **fluido** (`clamp`): crece con el ancho de pantalla.

### 5.1 Los seis sets

| Set | Para qué | Fuente |
|---|---|---|
| **Headings** | H1–H6 y títulos de página | Yeah Papa |
| **Subheadings** | Títulos de Toggles y tarjetas | Yeah Papa |
| **Lead** | Entradilla | Poppins |
| **Body** | Texto normal | Poppins |
| **Medium** | Texto secundario | Poppins |
| **Small** | Fechas, pies, etiquetas | Poppins |

- Texto en **Poppins**, títulos en **Yeah Papa** (23 oct). La app sigue en Helvetica Neue.
- Poppins es fuente propia (400/500/600/700). **No borrar Medium para recrearlo** (`custom_typography_1`).
- «Yeah Papa» necesita más píxeles: no bajar sus máximos.
- Texto en **Color 7**; titulares y enlaces en **Color 6**.
- **La familia de letra es identidad de marca**: la deciden Carlitos y Hna C. **No se cargan letras ni pesos nuevos.**

### 5.2 La escala (v1.5)

Mínimo en 375 px → máximo en 1440 px:

| Rol | Mín → Máx | Rol | Mín → Máx |
|---|---|---|---|
| H1 | 34 → 56 | Subheadings | 22 → 30 |
| H2 | 30 → 48 | Lead | 18 → 22 |
| H3 | 26 → 40 | Body | 14 → 16 |
| H4 | 23 → 33 | Medium | 12,5 → 14 |
| H5 | 21 → 28 | Small | 11,5 → 12,5 |
| H6 | 19 → 22 | Título de entrada / Page Title Bar | 36 → 78 / 32 → 54 |

⚠️ En móvil, Body, Medium y Small quedan por debajo de 16 px por decisión de Carlitos. Si se lee mal, **subir Body primero**.

**Fórmula:** `clamp(MÍN px, A px + B vw, MÁX px)`, con B = (MÁX − MÍN) ÷ 1065 × 100 y A = MÍN − (B ÷ 100) × 375. Medir a 375, 768 y 1440 px.

### 5.3 Quién manda (de más fuerte a más débil)

1. Formato en línea en Avada Live.
2. Campo Typography del elemento.
3. Valores por defecto del elemento.
4. Typography global (Body, H1–H6).
5. Los sets (hay que seleccionarlos). Campo gris = viene de un set; blanco = propio.

**Islas** (tienen su propio campo): Page Title Bar, menús, sliders, formularios (16 px a propósito, no tocar) y Toggles.

### 5.4 Criterios

1. Fuente y tamaño viven en los sets, H1–H6 y Body.
2. El campo del elemento va vacío o enlazado a un set.
3. Para dar más importancia a un título, cambia su **nivel**, no su tamaño. Un solo H1 por página.
4. Sin tamaños ni fuentes en línea.
5. En CSS propio no se fija `font-size` en px ni `font-family`.
6. El color por defecto vive en el global.

### 5.5 Si un texto se ve mal

| Veo… | Haz… |
|---|---|
| Un título enorme en móvil | Vacía su campo Typography; mira la vista Texto por `style="font-size…"`; revisa el nivel |
| Todos los H2 o párrafos mal | Ajustar una vez en el global |
| Quiero entradilla, secundario, pie o título de tarjeta | Set Lead / Medium / Small / Subheadings |
| Menú, barra de título o Toggle | Es una isla |
| Se ve unos milisegundos una letra «equivocada» antes de la buena | Es el modo *swap* (§5.8); no es un fallo |
| Nada lo explica | Inspeccionar → Computed → `font-size`. Si es CSS nuestro, a Proyecto 11 |

### 5.6 Cómo tocar la tipografía global

1. Antes: copia reciente y export saneado «antes». Idioma de tu usuario en **inglés** mientras siga lo de 5.7.
2. Cambia un solo sitio. No escribas `var(--awb-…)` a mano. **No guardes un campo en rojo.**
3. Reset Avada Caches, vaciar LiteSpeed y recargar.
4. Medir a 375 / 768 / 1440 px.
5. Export «después». Un cambio de escala se avisa a Carlitos y Hna C; la **familia** de letra la deciden ellos.
6. **Cambiar letras, tamaños o colores globales obliga a regenerar todo Critical CSS** (§4.3).

### 5.7 Problema abierto: variables en español

Varias claves (Body, H1–H6, título de entrada, botón, menús, footer, FAQ) apuntan a variables que no existen (`var(--awb-tipografía4-línea-altura)`). Esas propiedades no se aplican. 🔲 Seguía así el 14 nov; sin confirmar en la web publicada.

**Receta:** buscar `tipograf` en el export → idioma English → volver a elegir el set en cada campo roto (1 = Headings, 2 = Subheadings, 3 = Lead, 4 = Body, 5 = Small), empezando por Body → Line Height → comprobar que `<body>` pasa a 1,72 → exportar y verificar que no queda `tipograf`.

**Otros, sin urgencia:** márgenes H1–H6 con coma decimal · unidades inválidas (`18 píxeles`, `100 píxeles`, `0,5`) · acordeón en Helvetica Nueva 200 · carrusel de santos con 9 H1 · comprobar que no se pide Poppins a `fonts.gstatic.com`.

### 5.8 La letra provisional y la precarga de las letras

*Desde la optimización, a veces se ve unos milisegundos una letra que no es la buena y luego cambia. Es el comportamiento normal de *Font Face Rendering* en modo *swap*: Avada enseña una letra provisional hasta que llega la tuya ✅.*

- **No lo arregla el Performance Wizard** (usa estos mismos ajustes).
- **«Preload Key Fonts» no sirve aquí:** solo ofrece *All, Google Fonts, Icon Fonts* o *None* ✅, y Yeah Papa y Poppins son archivos propios.
- **Paso 1 (recomendado, 🔲 sin confirmar que se aplicó):** precargar las dos letras (Yeah Papa y **solo Poppins 400**) pegando dos líneas en Avada → Options → Advanced → Code Fields → «Space before `</head>`» (el nombre puede haber cambiado en la 7.17 ⚠️). La dirección debe ser **exactamente** la que usa Avada para esas letras (las de sus opciones de tipografía); la de Yeah Papa es la del archivo `.woff2` de `00_CORE.md` §6. Comprobar: F12 → *Network* con la caché desactivada: las dos letras se piden al principio. **Marcha atrás:** borrar las dos líneas, *Reset Avada Caches* y purgar LiteSpeed. Esa casilla se rige como Code Snippets (§6.1).
- **Paso 2 (opcional, decide Carlitos con Hna C):** letra de reserva sin serifas para los títulos. Si la provisional de los títulos tiene serifas (tipo Times), es porque Yeah Papa no tiene letra de reserva ⚠️ (el campo está vacío en el export): se puede poner `Arial, Helvetica, sans-serif` en Global Options → Typography. Marcha atrás: vaciar el campo.
- **Paso 3 (último recurso):** *Font Face Rendering* en *Block*: no sale la letra equivocada, pero el texto queda invisible hasta que llega la buena (hasta 3 s en el peor caso). Probar en móvil con red lenta antes de dejarlo.

---

## 6. CSS y código

### 6.1 Reglas

| Regla | Por qué |
|---|---|
| ❌ El campo «Clase CSS» no se rellena por cuenta propia. Única excepción: pegar una clase `tt-` dada por Proyecto 11 | Casi siempre hay una opción nativa |
| ❌ El ID nunca es gancho de estilo | Los ID de Avada cambian |
| ✅ `avada-custom-css.css` manda; lo pegado en Avada → Options → Custom CSS es su copia idéntica | Una sola fuente |
| 🔲 **Excepción propuesta (regla 6 de Proyecto 11), pendiente del OK de Carlitos:** el CSS que **oculta o reserva espacio** en el primer pintado va en un `<style>` **dentro del mismo Code Block**, no creado por el script; lo decorativo sigue en `avada-custom-css.css` | Si el CSS que oculta lo crea el script, la página salta al cargar (pasó en Conecta, §6.3). En el propio Code Block está desde el primer instante |
| ✅ Nadie edita el CSS a mano en Avada; todo pasa por Proyecto 11 | Evita diferencias |
| ✅ Funcionalidad que Avada no tiene: la diseña Carlitos, en un Code Block aparte | — |
| ✅ «Space before `</head>`/`</body>`» se rige como Code Snippets | Aceptan código ejecutable |
| ✅ **Code Block: el código se entrega en claro y se pega en el campo propio del elemento**, nunca dentro del shortcode en modo texto. Antes se guarda una copia del contenido actual (es la marcha atrás) | Con la codificación activa («Disable Code Block Encoding» sin marcar), pegar código normal en el shortcode en modo texto **rompe el elemento** (Conecta, 16 dic) |
| ✅ **Base64 solo como excepción** (editar el shortcode en modo texto): se **genera con un script**, se comprueba que al descodificarlo sale idéntico y se entrega como archivo junto a la versión legible. **Nunca se escribe a mano**: una letra mal y se rompe | Avada codifica sus Code Blocks y convierte solo lo que se pega en el campo propio ⚠️ |
| ✅ En scripts: IIFE, comprobar que el elemento existe, sin jQuery ni librerías externas; para medir tamaños, evento `load` de la ventana o `ResizeObserver` (no dar por aplicados los estilos de Avada); cada script con su marca `tt-…-js` | Evita errores en páginas con Critical CSS y con caché |
| ✅ Lo que dependa de la fecha o del azar se calcula **en el navegador** | Las páginas se guardan 1 hora en caché |
| ✅ Audio y vídeo propios: `preload` en `none` o `metadata`, sin autoplay. Iconos en SVG dentro del código (no Font Awesome). Reservar hueco (ancho y alto o `aspect-ratio`) a imágenes, vídeos y zonas que rellena un script | Rendimiento (§1, punto 8) |

**Camino de una mejora:** boceto → construir con lo nativo → si no se puede, TRASPASO a Proyecto 11 → comprueba si ya existe; si no, la crea y la ficha → se sube a GitHub **y** se pega en la web publicada → **se regenera Critical CSS** de donde se use (§4.3).

⚠️ **Ahora el cambio se ve al instante en la web real:** guarda antes lo que había pegado, vacía cachés y revisa en móvil.

**Convenciones:** prefijo `tt-` + BEM; `var(--tt-*, valor)`, sin hex sueltos; cortes 1024/768/480; condicional de existencia fuera y lógica en un IIFE; los módulos no redefinen variables globales.

**Cierre de cada entrega de Proyecto 11:** dónde se pega, cómo volver atrás, qué páginas o tipos regenerar en Critical CSS, y probar en ventana privada y móvil midiendo antes y después (saltos o CLS de 0,1 como máximo).

### 6.2 El CSS maestro

✅ La versión vigente es la **v024** (confirmada el 2 dic). 🔲 No tengo el archivo: la tabla es de la **v022** (28 nov) y puede faltar algo.

| Mejora | Gancho | Script |
|---|---|---|
| Toggles redondeados | global (Boxed Mode) | no |
| Conecta: Tabs con imagen de fondo | `#tt-conecta-tabs` (ID heredado) | no |
| Toggle de introducción 50/50 | `#tt-toggle-intro` (ID heredado) | no |
| Tabs en píldoras «Profundiza más» | `tt-profundiza-tabs` | no |
| Filtros como chips (Biblioteca) | `tt-biblioteca-chips` | no |
| Flechas bajo el carrusel de novenas | `tt-novena-carrusel` | no |
| Vídeo / audio en el episodio | `tt-ep-modo-video`, `tt-ep-modo-audio`, `tt-ep-ir-audio`, `tt-ep-ir-video` | `tt-ep-js` |
| Título largo en una línea | `tt-titulo-marquesina` | `tt-marq-js` (Container Global) |
| «Elige tu santo» | `tt-santo-imagen`, `tt-santo-guardar` | `tt-santo-js` (`CARPETA`, `TOTAL` = 82) |
| **Selector de «Conecta cada día»** (pestañas Brisa, Virgen, Misa, Ejército, Salmo, Lenguas) | `tt-selector`, `tt-panel`, `data-tt-sel` | **v3 (16 dic) en un Code Block de la página**, no en el archivo maestro |

**Selector de Conecta, v3 (16 dic):** solo dos retoques sobre la v2. El `<style>` que crea el script ya no oculta Brisa (solo Virgen, Misa, Ejército, Salmo y Lenguas) y, al elegir otra pestaña, Brisa se oculta o se muestra a mano. Resultado: sin saltos en la fila del pie (CLS 0,264 → 0,037 en móvil). Entrando con un enlace tipo `/conecta-cada-dia/#tab-salmo`, Brisa se ve un instante y luego pasa a Salmo. 🔲 **Guardar en el repositorio la v3 y la v2 (esta, la marcha atrás).** 🔲 Dónde pegó Hno A la v3 exactamente (campo del elemento o shortcode en modo texto).

### 6.3 Hallazgos de la v022

🔲 Ninguno consta como resuelto, salvo lo que se dice. Comprobarlos en la web publicada:

1. Variables con **un solo guion** (`-tt-r-web`, `-tt-chip-bg`, `-tt-chip-velo`, `-tt-chip-borde-activo`). Necesitan `--`.
2. El CSS y script del selector de «Conecta cada día» (`tt-selector`, `tt-panel`, `data-tt-sel`) **no estaban en el archivo**. Si solo están en Avada o en el Code Block, se perderían al volver a pegar el maestro: **comprobarlo antes del próximo pegado**. (Ahora se sabe que el script vive en un Code Block de la página: §6.2.)
3. Dos mejoras con ID (`#tt-conecta-tabs`, `#tt-toggle-intro`); el bloque de Tabs probablemente ya no se usa.
4. Archivo muy grande (1207 líneas en la v022). Propuesta sin decidir: sacar los scripts a su carpeta.
5. 64 `!important` y rutas con `tiritaito-real.local` en las imágenes de Tabs.
6. «Elige tu santo» necesita las 82 imágenes numeradas sin saltos.

### 6.4 Caché LiteSpeed

✅ **LiteSpeed Cache 7.9.5 está instalado y configurado** (16 dic; caché móvil el 18 dic). Valores y marcha atrás en `00_CORE.md` §1.1; guía de uso en `RENDIMIENTO_Y_CACHE.md`.

- Excluidas de la caché: `/conecta-cada-dia/` y `/wp-json/tiritaito/` (esta, protegida además por el snippet `tt-cache-api.php`).
- Todo lo de «Page Optimization» (minificar, combinar, aplazar o retrasar JavaScript y CSS) e imágenes de LiteSpeed está **apagado**: lo hace Avada. Por eso las exclusiones de scripts (`data-tt-sel`, `tt-ep-js`, `tt-marq-js`, `tt-santo-js`, `tt-habla-js`) **no hacen falta hoy** ⚠️. Si algún día se activara esa optimización, habría que excluirlos.
- Purga automática a las 00:30 de `/` y `/conecta-cada-dia/`. Lo publicado desde la app se ve al instante.
- **Caché y Avada, en este orden** cuando se cambie algo de Avada (Global Options, cabecera, pie, menú, CSS maestro o una actualización): *Reset Avada Caches* → *Purgar todo* → mirar en ventana privada. Si no, LiteSpeed puede seguir enseñando páginas que apuntan a estilos recién borrados.
- Revisar que «Conecta cada día» no muestra el día anterior.

### 6.5 Tras actualizar Avada

La web está en **Avada 7.17.3** (Classic). 🔲 Quién y cuándo la actualizó. Las mejoras usan nombres internos de Avada que pueden cambiar. Archivo del CSS maestro sellado con la 7.16.4: 🔲 volver a sellarlo.

**Antes:** avisar al equipo (una persona actualiza; sin actualizaciones automáticas), anotar la versión, **export saneado de las Global Options** y copia de la web (JetBackup).

**Después:**
1. Mirar el aviso del panel: **Avada puede apagar Critical CSS** en una actualización grande.
2. Regenerar **todas** con *Acciones en lote*, reactivarlo si se apagó y purgar LiteSpeed.
3. Revisar, con una copia reciente: **Conecta y sus pestañas, y los componentes con script** primero. Lista: Toggles (la 7.17 cambió el elemento y trae radio de esquina propio ✅), flechas del carrusel de novenas (desde la 7.16.2 Avada las centra sobre las diapositivas ✅ y nuestro CSS las baja), imágenes que se amplían (la 7.17 cambió el visor ✅), botón vídeo/audio del episodio, Elige tu santo, Habla por la palabra, título deslizante, filtros de Biblioteca, el menú, las ventanas emergentes, las novenas y **un envío real de formulario** (✅ funcionan según Carlitos el 18 dic; repetir tras cada actualización).
4. Después de WordPress o de un parche: revisar a ojo y regenerar si algo se descuadra.

---

## 7. La web publicada: cómo quedó Avada

✅ La web se lanzó el 9 de diciembre de 2026 en la raíz de `www.tiritaito.com`.

| Tema | Estado |
|---|---|
| Versión | ✅ **7.17.3** (Classic). Era la 7.16.4 en Local y producción antes de lanzar. 🔲 Quién y cuándo la actualizó |
| PHP | 8.4, por el `.htaccess` |
| Registro de Avada en producción | 🔲 |
| «Disable Code Block Encoding» (*Avada → Opciones → Avanzado → Características*) | 🔲 Debe estar **sin marcar** |
| CSS pegado igual que el maestro | 🔲 |
| Caché de páginas | ✅ LiteSpeed Cache 7.9.5 (§6.4) |
| Critical CSS | ✅ Activo en toda la web desde el 17-18 dic (§4.3). 🔲 Episodio y Temporada pendientes de regenerar |
| Ajustes de rendimiento | ✅ Aplicados el 15 a 18 dic (§4.1). 🔲 Export saneado «después» sin subir |
| Archivos de estilo y cachés | ✅ Se regeneran con *Reset Avada Caches* tras cada ajuste; los archivos de Avada pasaron de `ver=3.17.2` a `3.17.3` entre dos mediciones |
| Buscadores abiertos | ✅ |
| Prefijos de URL | 🔲 (`SISTEMAS_ACF.md` §8) |
| Datos de ejemplo de Avada (dirección de Brooklyn, teléfono, email, copyright, favicon, `portfolio_slug`, `faq_slug`) | 🔲 Revisar en la web: eran requisito de salida |
| Fuentes de Google y cookies | 🔲 (§4) |

**Resultados medidos** (PageSpeed, móvil, laboratorio, una pasada, ruido de unos ±7): Inicio 81 → 88; Conecta 50 → 91; en ordenador, Inicio 99 y Conecta 91. Cuadro completo y datos de usuarios reales (hacia el 14 de enero de 2027) en `00_CORE.md` §1.4.

**Para recordar:**
- **Code Blocks:** su contenido se guarda codificado y un cambio masivo de direcciones no lo toca. Si uno falla, mirar si lleva `tiritaito-real.local`. El código nuevo se pega en claro en el campo del elemento (§6.1).
- **Una Clase CSS se pierde al sustituir o duplicar un elemento.** Si algo con script deja de actuar, mirar la consola y las clases.
- **No activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada.**
- **Los ajustes que escriben en el `.htaccess`** (caché móvil, caché del navegador, Gzip) se pueden hacer, **copiando antes el archivo** desde cPanel → Administrador de archivos. Carlitos tiene acceso a cPanel, así que se puede restaurar.
- **Si algún día se crea otro sitio de pruebas en un subdominio**, debe empezar por `staging.`, `dev.` o `test.`; con otro nombre, Avada lo cuenta como sitio real.
- **No importar la base de datos de Local sobre la web publicada.**

---

## 8. Qué sustituye este documento

`GUIA_AVADA_LOCAL.md`, `TIPOGRAFIA_AVADA.md` y la parte de Avada de `METODOLOGIA_CONSTRUCCION.md` (en `historico/`). También recoge lo de Avada del `PLAN_RENDIMIENTO_WEB.md` (que pasa a ser un registro) y del informe de Critical CSS del 17 de diciembre.

---

## 9. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. **Carlitos:** decidir la regla 6 (§6.1) y, si se aprueba, quitar la marca 🔲 de esa fila.
2. Sacar un **export saneado nuevo** de las Global Options y subirlo a `exports/` (§2.4).
3. Hno A: precarga de las letras (§5.8, paso 1), repaso tras la 7.17 (§6.5), imagen de fondo de la novedad de Inicio y página del episodio; después, regenerar Critical CSS de Episodio y Temporada.
4. Comprobar que el CSS pegado en Avada y el maestro son iguales y guardar en el repositorio el selector de Conecta (v3 y v2) (§6.2 y §6.3).
5. Quitar los datos de ejemplo que se vean (§7).
6. Hacia el **14 de enero de 2027**: datos de usuarios reales de PageSpeed; decidir entonces si se vuelve a mirar el Performance Wizard o Avada One.
7. Propuesta: regenerar todo Critical CSS el primer lunes de cada mes y tras cada actualización.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Avada está registrada en producción? |
| 2 | ¿Qué contiene la v024 y qué hallazgos siguen abiertos? |
| 3 | ¿Cómo quedaron las fuentes de Google y el aviso de cookies? |
| 4 | ¿Se aprueba la regla 6 (CSS que oculta o reserva espacio, dentro del Code Block)? |
| 5 | ¿Se aplicó la precarga de las dos letras? ¿Se pone letra de reserva a los títulos? |
| 6 | ¿Dónde pegó Hno A el código de Conecta (campo del elemento o shortcode en modo texto)? |
| 7 | ¿Quién actualizó Avada a la 7.17.3 y cuándo? *(dato histórico; no bloquea nada)* |
| 8 | ¿Los tamaños de Avada 200 y 600 siguen marcados? ¿Se reduce a 400, 800 y 1200? |
| 9 | ¿Qué páginas muestran el aviso de *fetchpriority* en PageSpeed? |

---

*Para la mayor gloria de Dios · tiritaito.com*
