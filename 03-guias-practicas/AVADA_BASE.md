# TIRITAITO.COM — Avada: base
**Cómo funciona Avada en nuestro entorno, qué decisiones globales están tomadas y por qué, y qué hay que vigilar en la web publicada**
*Documento 1 de 3 de la documentación de Avada · versión 2 · 10 de diciembre de 2026, tras el lanzamiento (§6 y §7 actualizadas) · Versión 1 aprobada el 29 de noviembre*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

Ábrelo cuando **configures algo global**, toques tipografía o colores, cambies algo en la web publicada o trabajes con Local.

| Si necesitas… | Abre… |
|---|---|
| **Cómo funciona Avada, Local, tipografía, CSS maestro, web publicada** | **Este documento** |
| Qué elemento uso para una necesidad concreta | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| El nombre exacto de una casilla o cómo está montado un sistema | `SISTEMAS_ACF.md` |
| Direcciones y claves de Local frente a la web publicada | `04_ENTORNO_LOCAL.md` |
| Qué pasó al lanzar | `LANZAMIENTO_WEB_NUEVA.md` |
| El valor real de un ajuste | `avada-global-options.json` (el export) |

**Estados:** ✅ funciona o está confirmado · 🔲 sin probar o sin confirmar · ❌ no funciona o descartado.

**Principio:** este documento guarda **decisiones y razones**, no valores copiados. Ante la duda, **manda el export**. 🔲 El export es anterior al lanzamiento (14 nov): no refleja necesariamente la web publicada.

---

## 1. Cómo trabajamos (orientación, no reglamento)

1. **Mínimo código posible.** Antes de escribir nada, mira si lo resuelve un elemento nativo, solo o con ACF.
2. **Responsive es parte del diseño.** Decide cómo se ve en Desktop, Medium (tablet) y Small (móvil) con el icono **Responsive** de cada elemento. Revisa con el editor, DevTools o un móvil real, **nunca con Live Link**.
3. **Ninguna sección ocupa la pantalla completa por defecto** (`min-height: 100vh`), salvo razón explícita.
4. **Boceto antes de construir** una sección nueva (Hna C dibuja libre; Hno A construye con elementos nativos).
5. **Una sola persona construye a la vez.** La web publicada la ven los visitantes: un cambio a medias se nota.
6. **Antes de un cambio grande en la web publicada, ten una copia reciente** (JetBackup o propia). No se ha decidido tener un sitio de pruebas.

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
- Cuándo: antes y después de un cambio de configuración.
- Pasos: Avada → Options → Import/Export → Download Data File → guardar el original **fuera del repositorio** y nunca pegarlo en un chat → abrir el saneador con el export y `claves_conocidas.json` → *Procesar* → leer el veredicto → subir **solo** `avada-global-options.json` y `claves_conocidas.json` a `03-guias-practicas/exports/`.
- Si sale «A revisar»: credencial real → añadir a `CAMPOS_A_VACIAR`; falso positivo → `CAMPOS_CONFIRMADOS_INOFENSIVOS`. **Nunca pegar el valor en un chat.**
- Solo mira nombres de campo, no valores. **Nunca importar el JSON saneado en Avada**: borraría credenciales.
- 🔲 El saneador debe vaciar también `custom_css`.

---

## 3. Cómo organiza Avada una página

Cada página tiene **Header, Page Title Bar, Content y Footer**. Un **Layout** decide cuál se usa. Hay un **Layout Global** y Layouts **condicionales**; gana el más específico (si empatan, el que está más abajo). No se combinan.

✅ Al asignar una Header Section al Layout Global, las opciones de cabecera de Global Options **dejan de tener efecto**. Se usa Header Builder y no se toca la parte antigua de Global Options.

**Header o Footer nuevo:** Avada → Layouts → Layout Section Builder → tipo y nombre → Create → diseñar y guardar → Layout Builder → en el Layout Global, icono `+` → elegirlo.

**Layout condicional:** Layout Builder → Create New Layout → asignar secciones → **Conditions** → guardar.

**Página sin header:** se hace con las **Page Options** de la página. 🔲 Sin confirmar el campo de «clase CSS» de página; no se usa.

**Dónde vive una pieza reutilizable:** `AVADA_ELEMENTOS_Y_PATRONES.md` §1.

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
| **Radios** | `--tt-r-web` = 15 px en Avada. `25/14/8` en snippets y app | Pendiente alinear Toggles y Forms (10 px) |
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

### Rendimiento

- Activado: Lazy Load (imágenes, iframes, contenedores), quitar jQuery Migrate (mantiene apagado el Elastic Slider), sin emojis, *Font Face Rendering* = Swap Non-Icon Fonts, precarga de fuentes, **Video Facade**, **Optimize Offscreen Rendering**.
- **Critical CSS y Performance Wizard:** solo tras una semana estable desde el lanzamiento (como pronto, hacia el 16 de diciembre). El Wizard desactiva funciones que no ve en uso.
- 🔲 Aviso «JS Compiler is disabled»: probar «Reset Avada Caches».

### Privacidad y fuentes de Google

🔲 **La web ya está publicada y no consta la decisión.** El export previo tenía las fuentes en `cdn` y el consentimiento de cookies apagado. Falta saber qué seguimiento tiene el sitio, si hay texto de Política de Privacidad y qué pasó con Adapta RGPD.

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
| Nada lo explica | Inspeccionar → Computed → `font-size`. Si es CSS nuestro, a Proyecto 11 |

### 5.6 Cómo tocar la tipografía global

1. Antes: copia reciente y export saneado «antes». Idioma de tu usuario en **inglés** mientras siga lo de 5.7.
2. Cambia un solo sitio. No escribas `var(--awb-…)` a mano. **No guardes un campo en rojo.**
3. Reset Avada Caches, vaciar LiteSpeed y recargar.
4. Medir a 375 / 768 / 1440 px.
5. Export «después». Un cambio de escala se avisa a Carlitos y Hna C; la **familia** de letra la deciden ellos.

### 5.7 Problema abierto: variables en español

Varias claves (Body, H1–H6, título de entrada, botón, menús, footer, FAQ) apuntan a variables que no existen (`var(--awb-tipografía4-línea-altura)`). Esas propiedades no se aplican. 🔲 Seguía así el 14 nov; sin confirmar en la web publicada.

**Receta:** buscar `tipograf` en el export → idioma English → volver a elegir el set en cada campo roto (1 = Headings, 2 = Subheadings, 3 = Lead, 4 = Body, 5 = Small), empezando por Body → Line Height → comprobar que `<body>` pasa a 1,72 → exportar y verificar que no queda `tipograf`.

**Otros, sin urgencia:** márgenes H1–H6 con coma decimal · unidades inválidas (`18 píxeles`, `100 píxeles`, `0,5`) · acordeón en Helvetica Nueva 200 · carrusel de santos con 9 H1 · comprobar que no se pide Poppins a `fonts.gstatic.com`.

---

## 6. CSS y código

### 6.1 Reglas

| Regla | Por qué |
|---|---|
| ❌ El campo «Clase CSS» no se rellena por cuenta propia. Única excepción: pegar una clase `tt-` dada por Proyecto 11 | Casi siempre hay una opción nativa |
| ❌ El ID nunca es gancho de estilo | Los ID de Avada cambian |
| ✅ `avada-custom-css.css` manda; lo pegado en Avada → Options → Custom CSS es su copia idéntica | Una sola fuente |
| ✅ Nadie edita el CSS a mano en Avada; todo pasa por Proyecto 11 | Evita diferencias |
| ✅ Funcionalidad que Avada no tiene: la diseña Carlitos, en un Code Block aparte | — |
| ✅ «Space before `</head>`/`</body>`» se rige como Code Snippets | Aceptan código ejecutable |

**Camino de una mejora:** boceto → construir con lo nativo → si no se puede, TRASPASO a Proyecto 11 → comprueba si ya existe; si no, la crea y la ficha → se sube a GitHub **y** se pega en la web publicada.

⚠️ **Ahora el cambio se ve al instante en la web real:** guarda antes lo que había pegado, vacía cachés y revisa en móvil.

**Convenciones:** prefijo `tt-` + BEM; `var(--tt-*)`, sin hex sueltos; cortes 1024/768/480; condicional de existencia fuera y lógica en un IIFE; los módulos no redefinen variables globales.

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

### 6.3 Hallazgos de la v022

🔲 Ninguno consta como resuelto. Comprobarlos en la web publicada:

1. Variables con **un solo guion** (`-tt-r-web`, `-tt-chip-bg`, `-tt-chip-velo`, `-tt-chip-borde-activo`). Necesitan `--`.
2. El CSS y script del selector de «Conecta cada día» (`tt-selector`, `tt-panel`, `data-tt-sel`) **no estaban en el archivo**. Si solo están en Avada, se perderían al volver a pegar el maestro: **comprobarlo antes del próximo pegado**.
3. Dos mejoras con ID (`#tt-conecta-tabs`, `#tt-toggle-intro`); el bloque de Tabs probablemente ya no se usa.
4. Archivo muy grande (1207 líneas en la v022). Propuesta sin decidir: sacar los scripts a su carpeta.
5. 64 `!important` y rutas con `tiritaito-real.local` en las imágenes de Tabs.
6. «Elige tu santo» necesita las 82 imágenes numeradas sin saltos.

### 6.4 Caché LiteSpeed

🔲 **Sin confirmar que estén puestas en la web publicada.**

- Excluir de minificar, combinar, aplazar y retrasar JavaScript: `data-tt-sel` · `tt-ep-js` · `tt-marq-js` · `tt-santo-js` · `tt-habla-js`
- Excluir de la caché `/wp-json/tiritaito/`.
- Revisar que «Conecta cada día» no muestra el día anterior.

### 6.5 Tras actualizar Avada

Las mejoras usan nombres internos de Avada que pueden cambiar. Con una copia reciente antes, revisar **primero Conecta cada día y los componentes con script**. Archivo sellado con Avada 7.16.4.

---

## 7. La web publicada: cómo quedó Avada

✅ La web se lanzó el 9 de diciembre de 2026 en la raíz de `www.tiritaito.com`.

| Tema | Estado |
|---|---|
| Versión | 7.16.4 en Local y producción antes de lanzar |
| PHP | 8.4, por el `.htaccess` |
| Registro de Avada en producción | 🔲 |
| «Disable Code Block Encoding» (*Avada → Opciones → Avanzado → Características*) | 🔲 Debe estar **sin marcar** |
| CSS pegado igual que el maestro | 🔲 |
| Archivos de estilo y cachés regenerados | 🔲 No anotado |
| Buscadores abiertos | ✅ |
| Prefijos de URL | 🔲 (`SISTEMAS_ACF.md` §8) |
| Datos de ejemplo de Avada (dirección de Brooklyn, teléfono, email, copyright, favicon, `portfolio_slug`, `faq_slug`) | 🔲 Revisar en la web: eran requisito de salida |
| Fuentes de Google y cookies | 🔲 (§4) |

**Para recordar:**
- **Code Blocks:** su contenido se guarda codificado y un cambio masivo de direcciones no lo toca. Si uno falla, mirar si lleva `tiritaito-real.local`.
- **Una Clase CSS se pierde al sustituir o duplicar un elemento.** Si algo con script deja de actuar, mirar la consola y las clases.
- **No activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada.**
- **Si algún día se crea otro sitio de pruebas en un subdominio**, debe empezar por `staging.`, `dev.` o `test.`; con otro nombre, Avada lo cuenta como sitio real.
- **No importar la base de datos de Local sobre la web publicada.**

---

## 8. Qué sustituye este documento

`GUIA_AVADA_LOCAL.md`, `TIPOGRAFIA_AVADA.md` y la parte de Avada de `METODOLOGIA_CONSTRUCCION.md` (en `historico/`). Las URL antiguas de `avada.com/documentation` suelen redirigir a `classic.avada.com`, la documentación de la línea 7.16.x.

---

## 9. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Comprobar que el CSS pegado en Avada y el maestro son iguales (§6.3, punto 2).
2. Revisar las exclusiones de LiteSpeed (§6.4).
3. Quitar los datos de ejemplo que se vean (§7).
4. Tras una semana estable: Performance Wizard y Critical CSS.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Avada está registrada en producción? |
| 2 | ¿Qué contiene la v024 y qué hallazgos siguen abiertos? |
| 3 | ¿Cómo quedaron las fuentes de Google y el aviso de cookies? |

---

*Para la mayor gloria de Dios · tiritaito.com*
