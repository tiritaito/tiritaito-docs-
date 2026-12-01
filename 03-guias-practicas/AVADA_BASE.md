# TIRITAITO.COM — Avada: base
**Cómo funciona Avada en nuestro entorno, qué decisiones globales están tomadas y por qué, y qué hay que vigilar al pasar a producción**
*Documento 1 de 3 de la documentación de Avada · versión 1 · aprobada por Carlitos el 29 de noviembre de 2026 · Sustituye a `GUIA_AVADA_LOCAL.md`, `TIPOGRAFIA_AVADA.md` y la parte de Avada de `METODOLOGIA_CONSTRUCCION.md` · Incorpora el CSS maestro v022 y la investigación de migración*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

Ábrelo cuando **configures algo global**, toques tipografía o colores, trabajes con Local o dos ordenadores, o prepares el lanzamiento.

| Si necesitas… | Abre… |
|---|---|
| **Cómo funciona Avada, Local, tipografía, CSS maestro, lanzamiento** | **Este documento** |
| Qué elemento uso para una necesidad concreta | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| El nombre exacto de una casilla o cómo está montado un sistema | `SISTEMAS_ACF.md` |
| URLs y constantes de Local frente a producción | `04_ENTORNO_LOCAL.md` (no se fusiona: es técnica general) |
| El valor real de un ajuste | `avada-global-options.json` (el export) |

**Estados:** ✅ funciona o está confirmado · 🔲 sin probar · ❌ no funciona o descartado.

**Principio que atraviesa todo:** este documento guarda **decisiones y razones**, no valores copiados. Los valores cambian y las tablas se quedan viejas; ya pasó (ver `AVADA_ELEMENTOS_Y_PATRONES.md`, Sección 10). Ante la duda, **manda el export**.

---

## 1. Cómo trabajamos (orientación, no reglamento)

1. **Mínimo código posible.** Antes de escribir nada, mira si lo resuelve un elemento nativo, solo o con ACF. Código es el último recurso, no un camino igual de válido. (Ya se construyó un shortcode por error el mismo día que ACF + Post Cards lo resolvía sin código.)
2. **Responsive es parte del diseño, no una revisión final.** Antes de dar nada por cerrado, decide cómo se ve y se comporta en Desktop, Medium (tablet) y Small (móvil), con el icono **Responsive** de cada elemento. No hay un «molde correcto»: lo que es fijo es la pregunta, *«¿es esta la mejor forma para cada pantalla, o solo una copia reducida?»*. Revisa con el editor, con DevTools responsive sobre `tiritaito-real.local` o con un móvil real, **nunca con Live Link**.
3. **Ninguna sección ocupa la pantalla completa por defecto** (`min-height: 100vh`), salvo razón explícita. Cada sección ocupa lo que su contenido necesita: evita que la página se haga larguísima, sobre todo en móvil. Es un criterio propio de Tiritaito, no una limitación de Avada.
4. **Boceto antes de construir** cualquier sección nueva (2–3 opciones, Carlota dibuja libre). Después, Álvaro construye con elementos nativos.
5. **Un solo desarrollador principal por sprint**: dos personas tocando lo mismo en Local crea conflictos (ver Sección 2.3 si hay que trabajar con dos ordenadores).
6. **La web vieja (V1) solo recibe correcciones críticas** y desaparece al lanzar la nueva.

**Cuándo saltarte esto:** cuando la prueba real en Local diga otra cosa. El documento está para ahorrar tiempo, no para frenar una mejora. Si algo funciona mejor de otra forma, se cambia y luego se actualiza aquí.

---

## 2. Local y entorno

### 2.1 Licencia y dominio

- ✅ **Cada licencia de Avada incluye un sitio de staging/desarrollo gratis.** `tiritaito-real.local` califica solo por terminar en `.local`. Se registra en Avada → Registro con el mismo código de compra. Si aun así pide licencia nueva, **no pagar**: contactar con soporte de Avada. La lista de patrones es cerrada: si se renombra el dominio, comprobar que sigue encajando.
- ✅ **Dominio real: `tiritaito-real.local`** (con guion). Cualquier código con `tiritaito.local` falla.
- ✅ **El Local vive en la raíz, sin `/blog/`** (producción sí lo usa). **No alinearlo con producción** en Ajustes → Generales: provoca un bucle de redirecciones y la pérdida de estilos (pasó el 12 jul 2026). Si el panel se bloquea, se arregla desde WP-CLI («Open Site Shell»): `wp option update siteurl` y `home` al dominio local, y `wp rewrite flush --hard`.
- ✅ **SSL:** hay que pulsar «Trust» en la pestaña SSL del sitio en Local; sin eso, `/wp-json` puede devolver un carácter suelto en vez del JSON.
- El detalle de constantes y tabla Local/producción: `04_ENTORNO_LOCAL.md`.

### 2.2 Herramientas de Local que aprovechamos

| Herramienta | Para qué | Aviso |
|---|---|---|
| Adminer («Database») | Inspeccionar `wp_options` y casillas sin pasar por el panel | — |
| WP-CLI («Open Site Shell») | Pruebas rápidas y única vía si el panel se bloquea | — |
| Live Link | Enseñar la **estructura** a alguien | ❌ No fiable para QA visual (fuentes y CSS con ruta absoluta pueden no cargar). Su nombre es aleatorio. Lleva usuario y contraseña |
| Blueprint | Foto fija del sitio; también sirve de copia de seguridad | No queda sincronizado |
| Cloud Backups (v10+) | Backup a Google Drive o Dropbox, restaurable en otro ordenador | Base del trabajo con dos ordenadores |

**Riesgo ya materializado:** el Local se perdió por completo el 26 de julio de 2026 y hubo que reconstruir el backend. **Guarda un Blueprint de vez en cuando.** Tras recrear el Local, comprobar que siguen existiendo el snippet del endpoint, los tipos de contenido y las Options Pages de ACF.

### 2.3 Dos ordenadores a la vez

Local **no sincroniza nada** entre ordenadores, ni en tiempo real ni de forma segura (WordPress vive sobre una base de datos MySQL: dos copias en uso no se pueden fusionar). La regla acordada:

> El ordenador principal es siempre la fuente de verdad. El segundo solo se activa para sesiones puntuales, arrancando de una copia reciente del principal. Al terminar **gana el principal**: lo hecho en el segundo se vuelve a aplicar a mano.

**Procedimiento:**
1. **Antes:** en el principal, Backups → Create backup. En el segundo, **borrar** cualquier sitio `tiritaito-real` viejo (usarían el mismo dominio) y crear el sitio **restaurando ese backup** desde la cuenta de Drive del equipo.
2. **Durante:** cada uno trabaja en el suyo, y se lleva una **tabla de registro** de cada cambio de configuración (panel, campo, valor). Sin ella, cada sesión es una apuesta a que nadie olvide nada.
3. **Después:** se reaplica a mano en el principal, con esa tabla como guía. El segundo vuelve a quedar sin usar.

**Error típico al conectar Drive** (`insufficient authentication scopes` / `Error 403`): Settings → Connected Accounts → Google Drive → Disconnect, volver a conectar y pulsar «Continuar» en el consentimiento completo.

### 2.4 Export de Global Options y saneador

- **Herramienta:** `saneador-avada-options.html` (se abre con doble clic, todo en local, sin red). Es la fuente única; el script Python está retirado.
- **Cuándo:** para dejar constancia de un cambio, antes y después de una tarea de configuración, o para renovar la línea base.
- **Pasos:** Avada → Options → Import/Export → Download Data File → guardar ese original **fuera del repositorio** y nunca pegarlo en un chat → abrir el saneador, subir el export y `claves_conocidas.json` → *Procesar* → leer el veredicto → descargar `avada-global-options.json` (limpio) y `claves_conocidas.json` (nuevo) → subir **solo esos dos** a `03-guias-practicas/exports/`.
- **Si sale «A revisar»:** abrir el archivo y buscar la ruta. Credencial real → añadir el campo a `CAMPOS_A_VACIAR` y repetir. Falso positivo → `CAMPOS_CONFIRMADOS_INOFENSIVOS`. **Nunca pegar el valor en un chat.**
- **Límites:** solo analiza nombres de campo, no valores; no compara valores entre exports. **Nunca importar el JSON limpio en Avada** (tiene credenciales vaciadas y las sobrescribiría con vacío): para volver atrás, Blueprint o el original privado.
- 🔲 El saneador debe vaciar también el campo `custom_css` (hoy el export lo trae entero; la fuente del CSS es el archivo maestro).

---

## 3. Cómo organiza Avada una página

Cada página tiene cuatro secciones: **Header, Page Title Bar, Content y Footer**. Un **Layout** decide cuál se usa y bajo qué condiciones. Siempre hay un **Layout Global**; los **condicionales** se aplican por tipo de página y **gana el más específico** (si empatan, los que están más abajo en la lista tienen prioridad). Los Layouts **no se combinan**.

✅ **Causa raíz del problema de la web vieja:** en cuanto se asigna una Header Section personalizada al Layout Global, las opciones de cabecera de Global Options **dejan de tener efecto**. Por eso el header desactivado en Global Options sin ninguna Header Section asignada dejaba un hueco en blanco con el HTML descargado igualmente. **Se usa Header Builder y no se toca la parte legacy de Global Options** (menú, header y footer de Global Options quedan inactivos por diseño, no por descuido).

**Header o Footer nuevo:** Avada → Layouts → Layout Section Builder → elegir tipo (Header o Footer), nombre → Create → diseñar con Avada Builder o Live → guardar → Layout Builder → en el Layout Global, pasar el ratón sobre la sección → icono `+` → elegirlo. A partir de ahí aparece en todo el sitio. Header Builder elimina el hack de ocultar el header con CSS.

**Layout condicional** (p. ej. header distinto para una sección): Layout Builder → Create New Layout → asignar sus secciones → **Conditions** (p. ej. categoría = X) → guardar.

**Página sin header** (landing): el método simple **no es un Layout**: son las **Page Options** de esa página. 🔲 Sin confirmar si el campo de «clase CSS» a nivel de página existe como tal o es la pestaña *Custom CSS* de Page Options; mientras no se aclare, no se usa.

**Dónde vive una pieza reutilizable:** ver la Sección 1 de `AVADA_ELEMENTOS_Y_PATRONES.md`.

**Estado de construcción de la base (según los documentos de origen):** 🔲 el header «Studio» tiene cuatro retoques pendientes (barra negra superior, buscador y iconos de usuario/carrito, fondo de acuarela, tipografía del título) · 🔲 el menú móvil (Off-Canvas «Menu Movil») está registrado pero sin confirmar su diseño · 🔲 sin Blueprint «de base» de referencia confirmado.

---

## 4. Global Options: decisiones vigentes

*(Decisiones y razones; para el valor exacto, el export.)*

| Área | Decisión | Por qué |
|---|---|---|
| **Ancho** | *Layout* = Wide + *Site Width* fijo | «Boxed» es un marco con sombra alrededor de todo, no «contenido centrado» |
| **Default Page Template** | 100% Width (acuerdo del 30 jul 2026) | No fuerza nada a borde a borde: solo da a cada Container la **opción** de «Interior Content Width: 100%». Ir a pantalla completa es siempre decisión por Container |
| **Breakpoints** | Alineados a ~1024 px; `visibility_small` 480 | Coincide con el estándar de los snippets. Verificado sin roturas. Matiz sin cerrar: el header entre 800–1024 px (probablemente irrelevante). El `768` de `00_CORE` es convención propia, no un campo de Avada |
| **Responsive Typography Sensitivity** | 0 | Solo manda una fuente de verdad: las fórmulas fluidas. Consecuencia: un texto con px fijo ya no se reduce en móvil |
| **Colores** | Paleta `--tt-*` en los slots de Avada (tabla abajo) | Hna C puede elegir «Color N» en cualquier selector y obtener siempre el color de marca |
| **Fondo** | Blanco puro, sin modo oscuro | Identidad de marca |
| **Radios** | **`--tt-r-web` = 15 px dentro de Avada.** `25/14/8 px` (`--tt-r`, `-sm`, `-xs`) siguen en la web vieja, snippets y app | Decisión del 24 sep 2026. Pendiente alinear Toggles y Forms, que siguen en 10 px |
| **Page Title Bar** | Se gobierna por Layouts; Global Options es solo el valor de respaldo | Misma arquitectura que el header |
| **Portfolio** | Desactivado | Sin entradas reales; Post Cards cubre el carrusel |
| **Eventos, Forms, Off Canvas, ACF** | Activados | Ver `AVADA_ELEMENTOS_Y_PATRONES.md` |
| **Maintenance Mode** | Off hasta acercarse al lanzamiento | — |

### Mapa de los colores (Avada ↔ variable)

| Slot | Variable | Nombre en el panel |
|---|---|---|
| Color 1 | `--tt-bg` | Fondo Blanco |
| Color 2 | `--tt-surf2` | Superficie secundaria |
| Color 3 | `--tt-sep` | Separador |
| Color 4 | `--tt-txt4` | Marcador de posición de texto |
| Color 5 | `--tt-red` | «Rojo Director» (= el rojo principal de marca; conviene renombrarlo «Rojo Principal») |
| Color 6 | `--tt-red-d` | Rojo Hover |
| Color 7 | `--tt-txt2` | Texto secundario |
| Color 8 | `--tt-txt` | Texto Principal |
| Personalizado 1 | (parece `--tt-red-bg`) | Fondo Hover |

🔲 Los demás (`--tt-txt3`, `--tt-green`, `--tt-orange`, `--tt-alert`) siguen sin cargar: se añaden según haga falta; mientras tanto, hex directo con una nota de qué variable sustituyen.

**Notas:** el orden claro→oscuro fue confirmado con triple fuente (panel real, otra cuenta independiente y el propio Wizard). El Setup Wizard solo admitía 8 colores y no admitía fuentes propias.

### Rendimiento (decisiones)

- Activado desde el principio: Lazy Load (imágenes, iframes y contenedores), quitar jQuery Migrate (ojo: es lo que mantiene apagado el Elastic Slider), desactivar emojis, *Font Face Rendering* = Swap Non-Icon Fonts, precargar fuentes clave, **Video Facade On**, **Optimize Offscreen Rendering On**.
- ❌ **Critical CSS y el Performance Wizard: no ahora.** El propio Avada avisa de que hay que ejecutarlos con el sitio terminado, porque el Wizard desactiva funciones que no ve en uso. Van **tras el lanzamiento** (ver Sección 7).
- 🔲 Aviso «JS Compiler is disabled» con el interruptor en On: probar «Reset Avada Caches».

### Privacidad y fuentes de Google

🔲 **Decisión pendiente antes de lanzar:** el export tiene el modo de fuentes en `cdn` y las herramientas de consentimiento y la barra de cookies en Off. Decidir: pasar las fuentes a modo Local, y activar el consentimiento si habrá seguimiento o vídeos incrustados de terceros (YouTube). Necesita dos respuestas que nadie ha dado: qué herramientas de seguimiento tendrá el sitio y si existe texto legal de Política de Privacidad.

---

## 5. Tipografía

**Idea:** el tipo de letra y su tamaño se deciden en **un solo sitio, el global**, y los elementos heredan. El tamaño es **fluido** (`clamp`): tiene un mínimo para móvil, un máximo para escritorio, y crece solo con el ancho entre medias.

### 5.1 Los seis sets

| Set | Para qué | Fuente |
|---|---|---|
| **Headings** | H1–H6 y títulos de página | Yeah Papa |
| **Subheadings** | Títulos de Toggles y tarjetas | Yeah Papa |
| **Lead** | Entradilla | Poppins |
| **Body** | Texto normal | Poppins |
| **Medium** | Texto secundario (descripciones de tarjeta) | Poppins |
| **Small** | Fechas, pies de foto, etiquetas | Poppins |

- **Decisión de Carlitos (23 oct):** texto en **Poppins**, títulos en **Yeah Papa**. Norma de la **web nueva en Avada**; la web vieja y la app siguen en Helvetica Neue (🔲 pendiente decidir si también pasan a Poppins).
- Poppins está subida como **fuente propia** (Custom Fonts, 400/500/600/700). **No borrar Medium para recrearlo**: Avada lo guarda con un contador fijo (`custom_typography_1`).
- «Yeah Papa» necesita más píxeles que una sans estándar para el mismo peso visual (confirmado tres veces): no bajar más sus máximos.
- Colores: el texto por defecto va en **Color 7**; los titulares y los enlaces, en **Color 6** (decisión de Carlitos del 14 nov). El color se fija en el global y solo se cambia en un elemento con motivo concreto.

### 5.2 La escala vigente (v1.5)

Mínimo en 375 px → máximo en 1440 px (fórmula sin `font-size:` si va en un campo del panel):

| Rol | Mín → Máx | Rol | Mín → Máx |
|---|---|---|---|
| H1 | 34 → 56 | Subheadings | 22 → 30 |
| H2 | 30 → 48 | Lead | 18 → 22 |
| H3 | 26 → 40 | Body | 14 → 16 |
| H4 | 23 → 33 | Medium | 12,5 → 14 |
| H5 | 21 → 28 | Small | 11,5 → 12,5 |
| H6 | 19 → 22 | Título de entrada / Page Title Bar | 36 → 78 / 32 → 54 |

⚠️ **Excepción consciente:** en móvil, Body (14), Medium (12,5) y Small (11,5) quedan por debajo del criterio habitual de 16 px, por decisión de Carlitos (3 nov). Si en un móvil real se ve difícil de leer, **se sube Body primero**. Lead (18–22) se ve ahora grande junto a Body y probablemente convenga bajarlo (no se toca sin que se pida).

**Para recalcular una fórmula:** `clamp(MÍN px, A px + B vw, MÁX px)`, con B = (MÁX − MÍN) ÷ 1065 × 100 y A = MÍN − (B ÷ 100) × 375. Después mide a 375, 768 y 1440 px (Inspeccionar → Computed → `font-size`).

### 5.3 Cómo decide Avada el tamaño de un texto (de más fuerte a más débil)

1. **Formato en línea** (texto seleccionado en Avada Live con otro tamaño: fuente oculta de tamaños fijos).
2. **Campo Typography del propio elemento.**
3. **Valores por defecto del elemento** (Avada Builder Elements → [elemento]).
4. **Typography global** (Body y H1–H6).
5. **Los sets** (no se enlazan solos: hay que seleccionarlos). Un campo en **gris** viene de un set; en **blanco**, es propio.

**Islas** (tienen su propio campo y **no** siguen a H1–H6 ni a Body): Page Title Bar, menú (principal y móvil), sliders de Avada, formularios (16 px a propósito, por el zoom de Safari: no tocar), y Toggles (título vinculado a Subheadings o con su propio valor).

### 5.4 Criterios de trabajo (flexibles)

1. Fuente y tamaño viven en los 6 sets, en H1–H6 y en Body.
2. Lo normal: el campo Typography del elemento va **vacío o vinculado a un set**. Un caso concreto (un hero) puede tener el suyo, mejor fluido que fijo.
3. **Para cambiar la importancia de un título, cambia su nivel (H1–H6), no su tamaño.** (Una página debería tener un solo H1.)
4. Evita tamaños y fuentes en línea en Avada Live.
5. En CSS propio **no se fija `font-size` en px ni `font-family`**: se hereda.
6. El color por defecto vive en el global.

### 5.5 Qué hacer cuando un texto se ve mal

| Veo… | Haz… |
|---|---|
| Un título enorme en móvil | Vacía su campo Typography; si sigue, mira la vista **Texto** por si hay `style="font-size…"`; si sigue, revisa el nivel |
| **Todos** los H2 (o párrafos) mal | No lo arregles elemento a elemento: se ajusta una vez en el global |
| Quiero entradilla / secundario / pie / título de tarjeta | Elige el set Lead / Medium / Small / Subheadings en el campo Typography |
| El menú, la barra de título o un Toggle | Es una isla: su propio campo |
| Nada lo explica | Inspeccionar → Computed → `font-size`; la primera regla que lo fija manda. Si es CSS nuestro, traspaso a Proyecto 11 |

### 5.6 Cómo tocar la tipografía global

1. **Antes:** Blueprint y export saneado «antes» (en la tarea del 23 oct se omitieron y no hubo vuelta atrás limpia). Idioma de tu usuario en **inglés** mientras no se repare la Sección 5.7.
2. Cambia **un solo sitio**. Nunca escribas una variable `var(--awb-…)` a mano (elige el set con el selector del campo). **Nunca guardes un campo en rojo** (valor inválido).
3. Reset Avada Caches, purga del navegador, recarga.
4. Mide a 375 / 768 / 1440 px en una página de pruebas y en una real.
5. Export saneado «después» y compara solo las claves tocadas. Si cambia **la escala** de toda la web, avisa antes a Carlitos y a Hna C. No cambies la **familia** de un set sin decisión de Carlitos con Hna C (es identidad de marca).

### 5.7 Problema abierto: variables con nombre en español

✅ Confirmado: varias claves del export (Body, H1–H6, título de entrada, botón, menú, menú móvil, footer, FAQ) apuntan a variables con nombre en español (`var(--awb-tipografía4-línea-altura)`) que **no existen** (las reales están en inglés). Efecto: esas propiedades no se aplican (el interlineado de `<body>` salía «normal» aunque el set Body dice 1,72); los tamaños sí funcionan porque se escribieron directamente. **El export del 14 nov sigue mostrándolas**, así que **sigue pendiente** (30–60 min de Álvaro).

**Receta:** en el export, busca `tipograf` · cambia el idioma de tu usuario a English y recarga · **vuelve a elegir el set en cada campo roto** (el número dice cuál: `tipografía1` = Headings, 2 = Subheadings, 3 = Lead, 4 = Body, 5 = Small) y guarda; empieza por Body → Line Height · comprueba que el campo deja de estar en rojo y que `<body>` pasa a 1,72 · al terminar, exporta y busca `tipograf`: no debe salir nada. Si no funciona, escribe el valor directamente en esos campos (anotarlo como excepción).

**Otros pendientes de tipografía, sin urgencia:** márgenes de H1–H6 con coma decimal (`0,6em`, CSS inválido) · unidades inválidas en funciones sin uso (`18 píxeles`, `100 píxeles`, `0,5`) · contenido del acordeón en Helvetica Nueva peso 200 · carrusel de santos con 9 H1 (pasar a H3) · comprobar en Network que ya no se pide Poppins a `fonts.gstatic.com`.

---

## 6. CSS y código

### 6.1 Las reglas, y por qué

| Regla | Por qué |
|---|---|
| ❌ **El campo «Clase CSS» de un elemento, columna o container no se rellena por cuenta propia** (Carlota ni Álvaro). La **única excepción**: pegar tal cual una clase `tt-` entregada por la cuenta de Código (Proyecto 11), con su ficha en el CSS maestro | Era un atajo que se colaba por fuera del árbol de decisión; casi siempre hay una pestaña nativa que ya lo resuelve |
| ❌ **El ID nunca es gancho de estilo**; solo clases | Los ID de Avada cambian al guardar; las clases `tt-` son estables |
| ✅ **El CSS maestro `avada-custom-css.css` manda.** Lo pegado en Avada → Options → Custom CSS es su copia desplegada y debe ser idéntica | Una sola fuente de verdad, con una ficha obligatoria por bloque |
| ✅ **Nadie edita el CSS a mano en Avada.** Todo cambio pasa por Proyecto 11 y por el archivo | Evita deriva |
| ✅ **Código completo** (PHP o HTML con `<style>`/`<script>`) para funcionalidad que Avada no tiene de ninguna manera: lo diseña Carlitos, en un Code Block aparte | — |
| ✅ Los «Space before `</head>`/`</body>`» se rigen por el gobierno de Code Snippets, no como excepción de CSS | Avada los documenta como campos que aceptan código ejecutable |

**Camino de una mejora:** Carlota dibuja libre → Álvaro construye con lo nativo → si de verdad no puede, genera un **TRASPASO** (formato en su chuleta) y lo lleva a Proyecto 11 → esa cuenta primero comprueba si ya existe algo en el archivo; si no, lo crea, lo prueba y lo ficha → se sube a GitHub **y** se pega en Avada, idénticos.

**Por qué este sistema:** se probó antes el campo Clase CSS y el panel global «bajo vigilancia»; el equipo prefirió una sola cuenta responsable y una ficha por mejora.

**Convenciones de código** (snippets propios): prefijo `tt-` + BEM; colores con `var(--tt-*)`, nunca hex sueltos; breakpoints 1024/768/480; condicional de existencia **fuera** de la función y lógica dentro de un IIFE; los módulos nunca redefinen variables del Global. Un módulo de snippet no es lo mismo que una mejora del CSS maestro: el CSS del módulo va dentro de su propio snippet.

### 6.2 Estado del CSS maestro (v022, 28 nov 2026)

Nueve mejoras, 1207 líneas:

| Mejora | Gancho | Lleva script |
|---|---|---|
| Toggles redondeados | global (Boxed Mode) | no |
| Conecta: Tabs con imagen de fondo | **`#tt-conecta-tabs` (ID heredado)** | no |
| Toggle de introducción, vídeo + texto 50/50 | **`#tt-toggle-intro` (ID heredado)** | no |
| Tabs en píldoras «Profundiza más» | `tt-profundiza-tabs` | no |
| Filtros de Post Cards como chips (Biblioteca) | `tt-biblioteca-chips` | no |
| Flechas debajo del carrusel de novenas | `tt-novena-carrusel` | no |
| Alternar vídeo / audio en la ficha del episodio | `tt-ep-modo-video`, `tt-ep-modo-audio`, `tt-ep-ir-audio`, `tt-ep-ir-video` | sí (`tt-ep-js`) |
| **Título largo en una línea, con difuminado y desplazamiento** | `tt-titulo-marquesina` | sí (`tt-marq-js`, guardado como **Container Global** de la Biblioteca y colocado en cada página que lo use) |
| **«Elige tu santo»: santo al azar y descarga** | `tt-santo-imagen`, `tt-santo-guardar` | sí (`tt-santo-js`; en el script, `CARPETA` y `TOTAL` = 82 santos, `santo-001.webp`…) |

### 6.3 Lo que he encontrado en la v022

1. ⚠️ **Las variables propias están mal escritas.** En `:root` aparece `-tt-r-web: 15px` y en `.tt-biblioteca-chips`, `-tt-chip-bg`, `-tt-chip-velo`, `-tt-chip-borde-activo`, **con un solo guion**. Una variable CSS necesita dos (`--`). Aunque la ficha dice que se corrigió en la v004, **sigue así en la v022**. Consecuencias probables: `border-radius: var(--tt-r-web) !important` del vídeo del Toggle de introducción queda sin valor, y los chips de Biblioteca pueden perder imagen y color de reserva. La propia ficha del carrusel (v013) ya anotaba que las variables propias «no funcionan». **Compruébalo en el inspector** y, si se confirma, es un cambio de cuatro líneas para Proyecto 11.
2. ⚠️ **El CSS y el script del selector de «Conecta cada día» siguen sin estar en el archivo** (no aparece ni `tt-selector`, ni `tt-panel`, ni `data-tt-sel`), aunque la ficha de Conecta dice que viven ahí. Dónde están hoy es la pregunta; si solo están pegados en Avada, **las dos copias no son idénticas** y se perderían en el siguiente pegado. Y como al migrar viaja lo pegado en Avada y no el archivo maestro, hay que aclararlo **antes** de exportar.
3. ⚠️ **Dos mejoras siguen con ID** (`#tt-conecta-tabs`, `#tt-toggle-intro`) y la propia nota final pide convertirlas a clase la primera vez que se toquen. El bloque de Tabs de Conecta probablemente **ya no se use** (Conecta ahora usa el selector de botones): confirmarlo y retirarlo.
4. ⚠️ **Tamaño:** supera de largo el aviso de ~600 líneas (1207). Buena parte son las copias de respaldo de los scripts dentro de las fichas. **Propuesta para decidir:** dejar en el CSS maestro solo CSS y ficha, y mover los scripts a una carpeta propia (`scripts/` o snippets) con la misma ficha. No cambia nada visible y reduce el riesgo de que el archivo se vuelva intocable.
5. ⚠️ Quedan **64 `!important`** y rutas con el dominio de Local en las imágenes de Tabs de Conecta (`https://tiritaito-real.local/…`): limpiar con el bloque de Tabs, antes de producción.
6. ⚠️ **Dos mejoras nuevas dependen de scripts y de exclusiones de caché** (ver 6.4). Y «Elige tu santo» depende de que existan en la biblioteca 82 imágenes con nombres correlativos sin saltos.

### 6.4 Exclusiones de LiteSpeed (producción)

Los scripts de las mejoras deben **excluirse de minificar, combinar, aplazar y retrasar JavaScript**; si no, el efecto llega tarde o parpadea. Textos a excluir (uno por script):

`data-tt-sel` (selector de Conecta) · `tt-ep-js` (alternar vídeo/audio) · `tt-marq-js` (títulos en marquesina) · `tt-santo-js` (Elige tu santo)

Además, excluir **`/wp-json/tiritaito/`** de la caché (decidida la web nueva en la raíz; la ruta `/blog/wp-json/tiritaito/` era la de la web vieja).

### 6.5 Qué hacer tras actualizar Avada

Las mejoras se apoyan en nombres internos de Avada que no son API pública (`fusion-builder-row`, `fusion-layout-column`, `fusion-button`, `.fusion-text`, `.fusion-tabs`, `.fusion-filters`, `.awb-swiper-button`…). **Después de cada actualización, revisar primero Conecta cada día y los componentes con script.** El archivo se selló con Avada 7.16.4.

---

## 7. Del Local a producción: lo que toca a Avada

*(El plan completo de lanzamiento vive en `INVESTIGACION_MIGRACION_LANZAMIENTO.md`; es una **jornada única**: se retira la web vieja del servidor con copias fuera, se ensaya en `staging.` y, si sale bien, se promociona ese mismo día; si no, se restaura la vieja. Aquí solo lo que afecta a Avada.)*

1. **Misma versión de Avada:** ✅ Local y producción están en **7.16.4**, con los plugins actualizados (confirmado por Carlitos, 28 nov). Avada Core y Builder alineados. Comprobar también que PHP es el mismo que el de Local.
2. **Licencia:** un solo staging por licencia (✅ FAQ de Avada). Desvincular Local **al empezar la jornada** y volver a vincularlo al terminar (promoción o vuelta atrás). El subdominio de pruebas debe llamarse `staging.`, `dev.` o `test.`: con cualquier otro nombre, Avada lo contaría como sitio vivo y podría bloquear la licencia. Al promocionar a `www.`, comprobar el registro de producción.
3. **Code Blocks:** el ajuste se llama **«Disable Code Block Encoding»** (*Avada → Opciones → Avanzado → Características*) y debe estar **sin marcar**. Con la codificación activada, el contenido va en Base64 y **un search-replace de URLs no lo toca**: hay que auditar que ningún Code Block lleve `tiritaito-real.local` dentro (script `audit-code-blocks.php`, de solo lectura). Con la casilla **marcada**, el Code Block se comporta como un Text Block y WordPress puede estropear el código; Avada dice que el elemento solo funciona con la codificación activada. ⚠️ **El export del 14 nov tiene `disable_code_block_encoding: 1` (codificación desactivada):** comprobar en Local el valor actual y dejar los bloques coherentes con él **antes** de migrar. La opción viaja con la base de datos, así que producción hereda lo que haya en Local.
4. **URLs del Local en lo serializado:** las opciones de Avada (logo, archivos de fuentes propias, **Custom CSS**, etc.) están serializadas; el reemplazo se hace con WP-CLI en un **clon** de Local (no con un SQL a ciegas) y de ahí salen los dos SQL (`staging.` y `www.`), según `PREPARAR_MIGRACION_LOCAL.md`. **Al migrar viaja lo que esté pegado en Avada → Custom CSS, no el archivo maestro:** antes de exportar hay que comprobar que ambos son idénticos (Sección 6.3.2). **El CSS maestro lleva rutas con dominio de Local** (Sección 6.3.5): el reemplazo las cubre, pero conviene limpiarlas en origen.
5. **Después de importar:** regenerar los archivos de estilo y las cachés de Avada («Reset Avada Caches»), vaciar LiteSpeed.
6. **No activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada** (se pisan).
7. **Performance Wizard y Critical CSS:** una semana después del lanzamiento, con el sitio estable (ver Sección 4).
8. **Decisiones globales que hay que cerrar antes:** fuentes de Google (`cdn` frente a Local) y consentimiento de cookies (Sección 4; la web vieja tiene el plugin Adapta RGPD y la nueva no tiene ningún aviso). **Prefijos de URL (decididos como propuesta):** el nombre del tipo en singular y sin tildes (`/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`) y las categorías con guion (`/categoria-musica/`…); ver `SISTEMAS_ACF.md`, Sección 8.
9. **Limpieza de relleno en Global Options** (valores de fábrica que no deben salir en producción; **requisito de salida del lanzamiento**): dirección de ejemplo de Brooklyn en el mapa, teléfono y email de ejemplo del header, texto de copyright de Avada en el footer, `portfolio_slug` y `faq_slug` con texto traducido, favicon sin subir. Comprobar cuáles usa de verdad el Header/Footer Builder.
10. **Antes de abrir al público:** revisar en Desktop / Medium / Small y en un móvil real, con LiteSpeed activo, que el día siguiente muestra el contenido nuevo y no el viejo.

---

## 8. Qué sustituye este documento

`GUIA_AVADA_LOCAL.md`, `TIPOGRAFIA_AVADA.md` y la parte de Avada de `METODOLOGIA_CONSTRUCCION.md` pasan a `historico/` (aprobado el 29 nov) (la parte de sistemas de `METODOLOGIA_CONSTRUCCION` vive en `SISTEMAS_ACF.md`).

**Se pierden a propósito:** las tablas de valores (viven en el export), las explicaciones de la ronda de Global Options por cuentas, la guía paso a paso de configuración inicial de tipografía de octubre (ya ejecutada), la mención de Live Link repetida en varios sitios y los listados de fuentes oficiales por sección (si hace falta una fuente, se busca de nuevo en `avada.com/documentation`; ojo: buena parte de esas URLs redirigen ya a `classic.avada.com`, que es la documentación de Avada Classic, la línea 7.16.x que usamos).

---

*Para la mayor gloria de Dios · tiritaito.com*
