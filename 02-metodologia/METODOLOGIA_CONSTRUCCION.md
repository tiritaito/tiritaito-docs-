# TIRITAITO.COM — Metodología de Construcción
**Diagnóstico heredado, inventario de consolidación y dónde se construye cada sección real de la web nueva**
*Actualizado tras la sesión de alcance de julio 2026 (`ALCANCE_WEB_NUEVA.md`) · 26 julio 2026 (Novedades y Devocional a ACF) · 11 agosto 2026 (catálogo de elementos) · 17 septiembre 2026 (vídeos de Seminarios y Tiritaito Music) · 3 octubre 2026 (Hombres de Dios) · 10 octubre 2026 (podcast y novenas) · 30 octubre 2026 (Tiritaito Music e importador de vídeos) · 14 noviembre 2026 (Tip reabierto, Habla por la palabra, Libros y Películas nativos) · **1 diciembre 2026: estado actualizado, referencias repuntadas a `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md` y `SISTEMAS_ACF.md`, y enlace al plan de lanzamiento***

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Qué es este documento

Responde una pregunta muy concreta, sección por sección: **"tengo esta pieza de contenido decidida en `ALCANCE_WEB_NUEVA.md` — ¿dónde y cómo la construyo?"**

| Si necesitas... | Ve a este documento en su lugar |
|---|---|
| Cómo funciona Avada mecánicamente (Layouts, Global Options, tipografía, CSS maestro, Local) | `AVADA_BASE.md` — **este documento no repite ese árbol, lo aplica** |
| Qué elemento concreto de Avada resuelve una necesidad, con su nivel de certeza | `AVADA_ELEMENTOS_Y_PATRONES.md` (el árbol de decisión está en su Sección 1) |
| El nombre exacto de una casilla o cómo está montado un sistema ya construido | `SISTEMAS_ACF.md` |
| Qué secciones tiene la web y con qué prioridad | `ALCANCE_WEB_NUEVA.md` |
| Qué contenido de la web vieja migrar y cómo se pasa la web nueva de Local a producción | `LANZAMIENTO_WEB_NUEVA.md` (Sección 4.15 para el contenido) |
| **Para una sección concreta ya decidida: dónde construirla y con qué patrón** | **Este documento** |

**Qué ha cambiado en este documento el 1 de diciembre de 2026:** desde la unificación del 29 de noviembre, la parte de Avada de este documento vive en `AVADA_BASE.md` y la de sistemas construidos en `SISTEMAS_ACF.md`. Aquí se quedan tres cosas: el diagnóstico heredado (Secciones 1 y 2), el **mapa de «dónde vive cada pieza»** (Sección 3, con su estado actual) y los checklists (Sección 5). ⚠️ La Sección 3 duplica en parte a `SISTEMAS_ACF.md` y a `AVADA_ELEMENTOS_Y_PATRONES.md` y hay que mantenerla en dos sitios: mi recomendación sigue siendo, cuando Carlitos lo decida, **archivar el diagnóstico en `historico/` y retirar este documento**; hasta entonces se mantiene al día.

**Regla de uso:** antes de construir cualquier pieza nueva, aplica primero el árbol de decisión de `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 1 — que empieza siempre preguntando si un elemento nativo de Avada, solo o combinado con ACF, ya resuelve la necesidad, antes de pasar a código. Este documento asume ese árbol ya conocido y solo lo aplica caso por caso.

---

## ✅ Nota resuelta — el diagnóstico original v1 ya apareció

El diagnóstico original de Hno C (`Diagnóstico original v1.md`) se localizó y se cruzó línea por línea contra el resumen que `METODOLOGIA_WEB_NUEVA_v2` hacía de él. **Sin contradicciones.** De lo que aportaba de nuevo:

1. **Incorporado** — evidencia técnica del Patrón C: el `<head>` actual ya carga `avada-swiper-md-css` condicionalmente (Sección 1.2).
2. **Resuelto — el teaser de "Ejército de Intercesores" en portada carga, pero lento.** No está roto; es un problema de rendimiento/optimización de imagen.
3. **Resuelto — el "Footer oficial" es un Global Layout heredado por todas las páginas**, sin duplicación.
4. **Descartado a propósito** — la fuente "Inter" es un detalle menor; no se actualiza ningún documento solo por eso.

---

## 1. Diagnóstico heredado — resumen

*(Metodología original: 2 auditorías Lighthouse/PageSpeed + código fuente completo de la página `ejercito-de-intercesores` + revisión estructural de `home`, `san-juan-pablo-ii`, `rincon-de-nico`.)*

### 1.1 Lo que funciona bien — no reinventar

| Elemento | Estado |
|---|---|
| Rendimiento real de usuario (datos de campo) | LCP 2,4s · CLS 0,09 · TTFB 0,6s — bueno |
| Sistema de variables CSS `--tt-*` | Bien diseñado; el problema es que no siempre se usa |
| `fetch_feed()` server-side para el podcast | Sólido, sin proxies externos |
| Shortcode `[tt_podcast]` | Confirmado funcionando correctamente (solo web vieja, V1) |
| Caché LiteSpeed + exclusión de `/wp-json/tiritaito/` | Correcta |

### 1.2 Los tres patrones de deuda técnica

| Patrón | Descripción | Ejemplo concreto |
|---|---|---|
| **A — Componentes reinventados** | Hasta tres sistemas de reproductor distintos haciendo lo mismo | `.pp-*`, `.mp-*`, `.hmds-*` — el accordion "¿Qué es X?" + vídeo copiado letra por letra en al menos dos páginas |
| **B — CSS/JS global cargándose donde no se usa** | Marcado "Run everywhere" por comodidad, no por necesidad real | `.tiritaito-santo` (~700 líneas) y `.tiritaito-libros` (~500 líneas) se cargan en páginas que no usan esas clases |
| **C — Funcionalidad nativa de Avada sustituida por código custom** | Se reinventó en JS/CSS lo que Avada ya resolvía nativamente | Menú flyout nativo forzado a `display:none` y sustituido por un hamburguesa a mano; Swiper.js cargado desde `unpkg.com` en cada página en vez del carrusel nativo. **Evidencia concreta:** el `<head>` actual ya carga `avada-swiper-md-css` condicionalmente |

**Causa raíz común:** todo el contenido se pegó directamente en el `post_content` de cada página, reinventando CSS/JS cada vez, en vez de construir snippets globales reutilizables o usar los elementos nativos de Fusion Builder. No es un problema de Avada — es un problema de disciplina de componentización. **El mismo patrón C es el motivo por el que, desde el 26 de julio de 2026, el equipo prioriza explícitamente ACF + elementos nativos de Avada sobre código nuevo — ver `AVADA_BASE.md` §1 (principio de mínimo código) y `AVADA_ELEMENTOS_Y_PATRONES.md` para identificar rápido qué elemento nativo aplica en cada caso.**

---

## 2. Inventario de componentes a consolidar

| Componente actual | Prefijo | Dónde se ha visto (web vieja) | Acción propuesta |
|---|---|---|---|
| Reproductor de podcast (RSS) | `.pp-*` | Global, `[tt_podcast]` | **Solo web vieja (V1).** En la web nueva se sustituye por el sistema de `SISTEMAS_ACF.md` (ficha del podcast: tipos propios + importador + elemento Audio de Avada). No se migra `[tt_podcast]` |
| "Tiritaito Music" (con cola) | `.mp-*` | Ejército de Intercesores | ✅ **Evaluación resuelta (16 sept 2026):** `[tt_podcast]` NO cubre el caso. ✅ **Decisión (22-28 oct 2026): A y luego D** — una ficha por canción, escaparate nativo de Avada primero y reproductor con cola después (el módulo `.mp-*` solo sobrevive, saneado, si se llega a D). Las fichas las crea un importador de servidor desde la API de YouTube (`apps/v2/tt-video-importador.php` v1.2). ✅ **Construido en Avada (11 nov 2026):** portada, «Todas las canciones», páginas de lista, ficha de canción y panel de compartir. Ver `TIRITAITO_MUSIC_WEB_NUEVA.md` §6.8 y §17 y `SISTEMAS_ACF.md` (ficha de vídeos) |
| Mini reproductor de un track | `.hmds-*` | Ejército de Intercesores | **Eliminar.** Si el contenido es un episodio de un feed, entra por el importador |
| Accordion "¿Qué es X?" + vídeo | `toggle-ios` | Ejército de Intercesores, Rincón de Nico | **Guardado (no-global)** o `[tt_accordion]`, **nunca Global** (`AVADA_ELEMENTOS_Y_PATRONES.md` §1) — en la web nueva aplica a la "Introducción" del Ejército (Sección 3). La mejora de CSS «Toggle de introducción» existe en el CSS maestro (`AVADA_BASE.md` §6.2), aún con gancho por ID heredado |
| Menú hamburguesa custom | (sin prefijo `tt-`) | Al menos Ejército de Intercesores | Sustituir por Off Canvas Builder nativo (`AVADA_ELEMENTOS_Y_PATRONES.md` §4.3) |
| Sistema de Santos | `.tiritaito-santo` | Global, Hombres de Dios | Mantener el CSS, pero cargarlo solo donde se usa — nunca "Run everywhere". ⚠️ Sin decidir si sigue haciendo falta: la ficha de Hombres de Dios se construye ahora con Layout + ACF y elementos nativos (Sección 4) — confirmar si este CSS se sigue usando |
| Sistema de Biblioteca | `.tiritaito-libros` | Global, sin páginas reales en la web vieja | ⚠️ En la web nueva, Biblioteca (Libros/Películas/Oraciones) es prioridad de v1 (`ALCANCE_WEB_NUEVA.md`): este CSS deja de ser hipotético. Libros y Películas ya funcionan de forma nativa (14 nov 2026). Sigue la regla de cargarlo solo donde se usa |
| Carrusel Swiper (`unpkg.com`) | — | Varias páginas | Sustituir por Image Carousel / Avada Slider nativo (o Post Cards en layout Carousel) |
| "Grupo de alabanza" | Sin confirmar | Home (web vieja) | ⚠️ En la web nueva pasa a ser un apartado informativo dentro de **Qué hacemos**. Sigue sin auditar a nivel de código |
| Teaser de "Ejército de Intercesores" | — | Home (web vieja) | 🔲 **Revisar con Hna C:** la home nueva ya no tiene necesariamente un teaser propio de Ejército — vive dentro del acceso general a **Tiritaito**. Confirmar si el teaser individual se mantiene o desaparece |
| "Tip del día" | `tt_tip_1` / `tt_tip_2` en `wp_options` | Devocional (web vieja y primera versión de la web nueva) | 🔄 **Reabierto el 14 nov 2026** junto con la promesa del día: se sube desde la app y va en «Dios te habla» (home). 🔲 Diseño de datos y UI de la app por decidir (`ALCANCE_WEB_NUEVA.md` §4.D) |

---

## 3. Dónde vive cada pieza — sección por sección

Cruce entre el árbol de decisión de `AVADA_ELEMENTOS_Y_PATRONES.md` y la estructura de `ALCANCE_WEB_NUEVA.md`. **El detalle de casillas, trampas y estado de cada sistema está en `SISTEMAS_ACF.md`**; aquí solo dónde vive y qué falta.

### Página de inicio y Novedades

| Pieza | Dónde vive | Nota |
|---|---|---|
| Página de inicio — estructura | Fusion Builder puro | Accesos a las cinco páginas contenedoras + apartado Novedades arriba de todo |
| Novedades | **Decidido el 2 dic 2026 — modelo hero:** CPT `novedad_hero` (casillas `nvh_imagen_url`, `nvh_titulo`, `nvh_texto`, `nvh_enlace`, `nvh_boton`) + molde de Post Card «TT — Novedad Hero — Tarjeta» + Post Cards en carrusel a ancho completo (Container a 100 % Width, padding 0). Sustituye al sistema de moldes de `novedades` | Montado por Álvaro como prueba técnica, sin boceto de Carlota: funciona en lo básico. **PHP hecho el 3 dic:** las rutas `/tiritaito/v1/novedades` leen y escriben `novedad_hero` (solo imagen, ocultar = borrador, `fecha` = fecha de publicación y orden del carrusel, más reciente primero); el tipo viejo `novedades` ya no se registra. Probado con simulador, **sin probar aún en el Local real**. Falta la **app v2-09** (sin molde ni categoría, con «Texto del botón»; hay puente temporal para la v2-08) y acabar el diseño: altura fija, caja translúcida, dos columnas, móvil. El Avada Slider **no** es dinámico: la vía es Post Cards en Carousel. ⚠️ `SISTEMAS_ACF.md` §2 sigue describiendo el sistema de moldes |

### Dios te habla (home)

| Pieza | Dónde vive | Nota |
|---|---|---|
| Habla por la palabra (generador de citas) | Off-Canvas «TT — Habla por la palabra» (tipo Popup) abierto desde una Image + elementos nativos (Title, 2 Text Block, 3 Button) + un Code Block con el script `tt-habla-js`; citas desde `citas-biblicas-cee.json` (500 citas, ids 1–500, el `id` ya es opcional) en `uploads/citas/` | ✅ **Funcionando (3 dic 2026).** Decisión de Carlitos (2 dic), sustituye a la Opción C: «Pide una palabra», «Guarda tu palabra» (PDF A5) y «Compartir» (enlace a «Dios te habla», sin cita). Falló porque al sustituir elementos en Avada **se perdieron las clases** `tt-habla-invitacion/-cita/-referencia/-pedir/-guardar/-compartir`; ahora el script dice en la consola cuál falta. Pendiente: ancla `dios-te-habla` en la home, pruebas en móvil real, `RUTA_JSON` y exclusión de LiteSpeed en producción, crédito y revisión de las citas (el archivo se llama «cee») |
| Promesa / Tip del día («Dios te habla») | App v2-08 (módulo «Dios te habla»: sube un Tip o una Promesa al día por `/tiritaito/v1/datos`) → casillas `dgh_tipo`, `dgh_imagen` y `dgh_fecha` en la **página de Inicio** (grupo «Dios te habla — Hoy») → dos Off-Canvas («TT — DGH — Tip» y «TT — DGH — Promesa») y dos imágenes con condición `dgh_tipo` | Avada hecho y probado en Local (Álvaro, 3 dic). Servidor: el PHP del 3 dic guarda en la página de Inicio (probado con un simulador, **sin probar todavía en el Local real**). Las condiciones de Avada no leen Options Pages: por eso las casillas viven en la página. 🔲 Decisión de producto: qué se ve si hoy no se ha subido nada |
| Elige tu santo | Off-Canvas tipo Popup «Elige tu santo» en una página de prueba; Image (`tt-santo-imagen`), botón «Guardar imagen» (`tt-santo-guardar`) y un Code Block con el script; 82 imágenes `santo-001.webp`… (`TOTAL = 82` en el script) | 🔲 **La ubicación sigue sin decidirse.** Incidencia del 28 nov: el CSS dejó de aplicarse hasta repegar el archivo completo y vaciar la caché (causa sin confirmar) |

### Qué hacemos

| Pieza | Dónde vive | Nota |
|---|---|---|
| Seminarios — próximos + panel "Más información" | Página Avada estática (Fusion Builder) — boceto "Boceto J — Seminarios v5". **Panel de cada uno de los 5 bloques: elemento Modal** | 🔲 Pendiente el rediseño de carteles. ⚠️ El Modal cubre todo el viewport: no replica el «velo solo sobre el bloque» del boceto (el equipo lo aceptó) |
| Seminarios — 2 vídeos más recientes (dentro del Modal) | Post Cards sobre el tipo `video_seminario`, filtrado por tipo de seminario (`categoria_seminario`), límite 2, *Order By* = Menu Order. Cada miniatura abre el vídeo en **Lightbox** (Columna con *Link Target = Lightbox*) | ✅ Datos listos en Local (29 fichas, título «Mes Año»). Si el seminario no tiene vídeos, la sección se oculta entera (Conditional Rendering). 🔲 **Pantalla sin construir y pendiente probar el Lightbox anidado dentro de un Modal** (bloquea Seminarios) |
| Seminarios — "Vídeos de los Seminarios" (catálogo completo) | Post Cards con *Show Filters* sobre `categoria_seminario` (*Number of Posts* = `-1`, sin paginación) | ✅ El mismo importador sirve a Música, Vía Crucis y Seminarios. 🔲 Falta construir la página con el diseño de Carlota. El código del módulo de vídeos de la web vieja se perdió y no se recupera |
| Grupo de alabanza | Fusion Builder puro | Contenido informativo, sin snippets |
| Día de familias | Fusion Builder puro | Contenido informativo — sección nueva, sin precedente técnico |

### Conecta cada día

*Seis secciones, siempre en este orden: Ejército · Hora de la brisa · Mensaje de la Virgen · Misa · Salmo del día · Lenguas. Selector de **6 botones + 6 bloques + un script pequeño** (sustituyó a Tabs, que rompía el diseño con bloques grandes). Detalle: `SISTEMAS_ACF.md` §7.*

| Pieza | Dónde vive | Nota |
|---|---|---|
| Hora de la brisa, Mensaje de la Virgen, Lenguas | ACF Options Page "Devocional — Contenido Diario" + Dynamic Content en Avada | La app los sube a diario; si un día no se sube nada, se queda lo del día anterior. `virgen_fecha` obligatoria en la app (v2-05) |
| Misa — lecturas | **Automáticas:** `tt-misa-lecturas.php` (**v1.2**, 3 dic 2026) las trae de Evangelizo cada hora (todo-o-nada): texto, referencia y **título litúrgico** (casillas opcionales `misa_primera_titulo`, `misa_salmo_titulo`, `misa_segunda_titulo`, `misa_evangelio_titulo`, con la tabla `tt_misa_libros()`). Se guardan en la entrada «Conecta cada dia», **ID 5514 en Local** (la 3572 ya no existe) | El salmo se muestra como «Salmo responsorial» más las estrofas, sin la respuesta repetida (decisión del 3 dic). Los textos fijos («Palabra de Dios»…) son texto fijo en Avada. ⚠️ La tabla de fórmulas está escrita de memoria: faltan por revisar profetas menores, Eclesiástico y Lamentaciones. 🔲 Crear (si faltan) `misa_fuente` y las cuatro `*_titulo` y comprobar los títulos en la web pública |
| Misa — homilía | Texto y audio subidos desde la app a la Options Page «Devocional»; copiados a la entrada («Conecta — Homilía») porque las condiciones de Avada no leen Options Pages. Sin fecha; **se vacía sola a las 48 h** | — |
| Salmo del día | Sección propia: Evangelizo da el número y el audio es el episodio «Salmo N» del canal de podcast **Salmos** (150 episodios). `tt-salmo-del-dia.php` → Options Page «Salmo del día». Totalmente automatizado, imagen única de Carlota | ⚠️ El audio no sonaba en Safari de Mac (sí en Chrome): probar en iPhone real antes de lanzar |
| Ejército | Options Page «Ejército — Contenido semanal» (28 casillas: título, intenciones, vídeo e imagen × 7 días) + siete columnas y un script que enseña solo la de hoy (hora de Madrid) | Se rellena una vez al año. Sustituye al CPT del Ejército (las fichas y el grupo `ejercito_dia` antiguos siguen sin borrar). **Necesita datos reales** (los de Local son de prueba) |
| Elige tu santo | Ver «Dios te habla» | 🔲 Sin ubicación decidida |

### Tiritaito

| Pieza | Dónde vive | Nota |
|---|---|---|
| Tiritaito Music | Fichas `cancion` + importador de vídeos + Post Cards, Layout y Off-Canvas de Avada | Construido en Local el 11 nov 2026. ⚠️ El importador avisó «frenado: iba a retirar 22 de 64 fichas» (sin causa conocida: no pulsar «Aplicar de todos modos» hasta entenderlo) |
| Rincón de Nico | Entrada propia con la casilla `pod_feed`; episodios por importador; bloque «Podcast» (Post Cards) + accordion «¿Qué es…?» | `SISTEMAS_ACF.md` §4 |
| Charlas de la Biblia | Entrada propia con `pod_feed` (feed de 3 temporadas y ~70 episodios) | **Vive en Tiritaito, no en Biblioteca** |
| Ejército de Intercesores — página | 🔲 **Necesita un estudio nuevo antes de construirse (14 nov 2026).** Partes: Introducción (Guardado no-global o `[tt_accordion]`), batalla de cada día y de la semana, formulario de inscripción (Avada Forms), claves de intercesión (Fusion Builder puro), testimonios (Post Cards si son muchos, estático si son pocos) | La «batalla de cada día» se resuelve ya en Conecta cada día (fila Ejército). Antes de tocar el contrato de datos de la app: coordinación previa (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §4) |

**Principio de unidad de podcast** (`ALCANCE_WEB_NUEVA.md` §5): Rincón de Nico y Charlas de la Biblia pueden tener tono y estilo propios, pero usan los mismos moldes y el mismo patrón (`SISTEMAS_ACF.md` §4).

**Rotar entre varias entradas distintas** (portada de santos, etc.): **Post Cards, no Post Slider** (Post Slider no lee CPT) y no confundir con *Slideshows* (`AVADA_ELEMENTOS_Y_PATRONES.md` §2.3).

### Biblioteca

| Pieza | Dónde vive | Nota |
|---|---|---|
| Libros | CPT propio + Post Card que imita la PWA original, con filtros por categoría (*Show Filters*, *Number of Posts* = `-1`) | ✅ Funciona (14 nov 2026). 🔲 Falta registrar los campos y cómo se cargan los libros |
| Películas | CPT propio y molde de Post Card propio | ✅ Funciona (14 nov 2026) |
| Oraciones | Página-portal con siete tipos: Adoraciones, Rosario, Salmos y Novenas llevan podcast; Lenguas y Vía Crucis dependen del importador de vídeos; Posesión mariana es una entrada sencilla | Sin decidir: arquitectura (entrada por tipo o tipo único) y diseño del portal. `SISTEMAS_ACF.md` §6 |
| Novenas | Ocho, en cinco formatos: **días de texto** (tipo propio + grupo de casillas + molde + portada con Post Cards en carrusel), **oración única**, **podcast**, **vídeo** (y lista de YouTube, descartada para la Inmaculada) | Declaradas construidas, pero **sin resultados de pruebas** (fichas con «[RELLENAR]»): tratarlas como no probadas. `SISTEMAS_ACF.md` §6 |

### Menú, Próximos eventos y Lanzamiento

| Pieza | Dónde vive | Nota |
|---|---|---|
| Menú / header | Off Canvas Builder nativo (`AVADA_ELEMENTOS_Y_PATRONES.md` §4.3) | ⚠️ Existe un Off-Canvas «Menu Movil» en Local con Conditions desactivadas: sin confirmar si está diseñado y probado por dentro. Pendiente confirmar si hay submenús |
| Próximos eventos | ✅ Feature «Eventos» de Avada tal cual (`AVADA_ELEMENTOS_Y_PATRONES.md` §2.6) | Pendiente de montaje real y de decidir si la tarjeta lleva texto de contexto |
| **Paso de Local a producción** | `LANZAMIENTO_WEB_NUEVA.md` | Jornada única: retirada de la web vieja, ensayo en `staging.` y promoción el mismo día si sale bien |

---

## 4. Hombres de Dios — Layout único + CPT + ACF (con "mostrar solo si" en cada bloque)

*El detalle vivo — secciones, nombres exactos de las casillas, trampas y pendientes — está en `SISTEMAS_ACF.md` §3; aquí solo la decisión y su porqué.*

Un **tipo de contenido propio** (CPT `hombres_de_dios`) con **campos ACF** (prefijo `hdd_`) y **un único Layout** de Avada que sirve de plantilla para todos los santos (hoy 12, y llegarán más). El Layout tiene un bloque (Container) por sección; cada bloque lee con Dynamic Content los campos del santo que se esté viendo y lleva **Conditional Rendering Logic**: si el campo está vacío, el bloque entero desaparece, sin hueco ni título.

**La razón:** diseñar cada sección una vez, que un cambio de diseño llegue a todos los santos a la vez y que cada santo cargue su propio contenido. Un elemento Global sincroniza también el contenido y uno Guardado no sincroniza el diseño: ninguno cumple las dos cosas. Layout + Dynamic Content sí. Comprobado en Local el 29-30 de septiembre de 2026 (el bloque vacío no deja rastro en el código de la página).

| Aspecto | Antes (Layout + Guardados) | Ahora (Layout único + ACF) |
|---|---|---|
| Consistencia de campos | Cada santo combina módulos distintos | Mismos campos para todos; los vacíos se ocultan |
| Mantenimiento | Manual: cada instancia por separado | Cambiar un bloque cambia todos los santos |
| Añadir un santo | Montar su ficha a mano | Crear una entrada y rellenar sus casillas; la plantilla no se toca |
| Añadir una sección nueva | Preparar un Guardado y repetirlo | Crear sus casillas y añadir un bloque al Layout |

**Estado:** mecanismo ✅ comprobado en Local. Secciones construidas (según Álvaro, sin captura revisada): Su vida, Discursos, Sus palabras, Vídeos y Podcast (este último declarado construido el 9 oct, pendiente de pruebas). 🔲 Resto de secciones del boceto de Carlota, confirmar Header y Footer del Layout y «Show in Nav Menus» del tipo, decidir la barra de título de la ficha, cargar los 12 santos reales y la portada o rotación entre santos (con Post Cards).

---

## 5. Checklists

### Antes de crear un módulo nuevo

- [ ] ¿Ya existe un elemento nativo de Fusion Builder (solo o con ACF) que resuelva esto? (`AVADA_ELEMENTOS_Y_PATRONES.md` §1) — pregunta siempre primero, es la opción de mínimo código
- [ ] ¿Ya existe un snippet global de Tiritaito con funcionalidad equivalente? (Sección 2 de este documento)
- [ ] Si se construye desde cero: ¿está pensado para reutilizarse — parámetros, no contenido fijo?
- [ ] Si es candidato a Avada Library: ¿Guardado o Global? (`AVADA_ELEMENTOS_Y_PATRONES.md` §1 — no son intercambiables)
- [ ] Si es candidato a ACF: ¿Options Page, CPT+ACF por entrada, o campos en Página/Entrada normal? (`SISTEMAS_ACF.md` §1 y `00_CORE.md` §3). Si un bloque debe desaparecer según un dato de una Options Page, copiar ese dato a una casilla de una entrada (las condiciones de Avada no leen Options Pages)
- [ ] ¿El JS sigue el patrón condicional + IIFE? (`00_CORE.md`)
- [ ] ¿Usa `var(--tt-*)` en vez de hex sueltos?
- [ ] ¿Se ha probado en consola del navegador que no hay errores de elementos inexistentes?
- [ ] Si toca `wp_options`, ACF o el contrato de datos de la app de editores: ¿se ha coordinado con el equipo antes? (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §4)
- [ ] Si el contenido lo va a gestionar el equipo desde Tiritaito for Creators: ¿se preparó el prompt completo para el Proyecto 5?
- [ ] **¿Esto lo va a necesitar también la app (WPMobile.app) algún día?** Cuanto más estructurado esté ahora (Posts, CPT), más fácil será que aparezca bien en la app (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §8)
- [ ] **¿Lleva script y se va a servir con LiteSpeed?** Hay que excluirlo de minificar, combinar, aplazar y retrasar JavaScript (`AVADA_BASE.md` §6.4)

### Antes de marcar un snippet "Run everywhere"

- [ ] ¿Se usa en más del 50% de las plantillas del sitio?
- [ ] Si la respuesta es "es más fácil que decidir dónde", **no marcarlo global** — es exactamente el Patrón B de la Sección 1
- [ ] ¿Se ha comprobado el peso que añade a páginas que no lo necesitan?

---

## 6. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Hno A, en Local: probar el **Lightbox anidado dentro de un Modal** (desbloquea Seminarios) y construir las pantallas de Seminarios y Vía Crucis (los datos ya están).
2. Hno A: montar Dynamic Content de Devocional (Virgen, Brisa, Lenguas) y la casilla `misa_fuente` con su crédito; acabar el hero de Novedades. **Novedades:** desvincular el CPT `novedades` de la app V2 y vincular `novedad_hero` al endpoint y a la app (PHP y HTML v2-07).
3. Confirmar si el Off-Canvas «Menu Movil» está diseñado y probado por dentro.
4. Carlitos: decidir el estudio de la página del Ejército de Intercesores, el diseño de datos de Tip y Promesa (informe el 3 dic) y dónde va «Elige tu santo».
5. Cuando se resuelvan las preguntas abiertas de `ALCANCE_WEB_NUEVA.md` sobre Oraciones, completar las filas correspondientes de la Sección 3.
6. Podcast: ejecutar el plan de pruebas del importador y montar Charlas de la Biblia; Novenas: sellar las fichas que faltan y recoger resultados de Álvaro (`SISTEMAS_ACF.md` §4 y §6).
7. **Preparar el lanzamiento** siguiendo `LANZAMIENTO_WEB_NUEVA.md` (requisitos en su Sección 5).
8. Carlitos: decidir si este documento se archiva en `historico/` (recomendado) y se retira.

**Preguntas abiertas propias de este documento:**

| # | Pregunta | Por qué importa |
|---|---|---|
| 1 | ¿Se mantiene el teaser individual de "Ejército de Intercesores" en la home, o desaparece al agruparse bajo Tiritaito? | Sección 2 |
| 2 | ¿Testimonios de intercesión: volumen aproximado, para decidir Post Cards frente a contenido estático? | Sección 3, Tiritaito |
| 3 | ¿Sigue haciendo falta el CSS `.tiritaito-santo` de la web vieja? | Sección 2 |
| 4 | ¿Se archiva este documento? | Duplica en parte a `SISTEMAS_ACF.md` |

**Cerradas desde la versión anterior:** Elementos Guardados para Hombres de Dios (ya no se usan; cada sección es un bloque del Layout único) · estructura de «Vídeos de los Seminarios» y si el mismo importador sirve a Música y Vía Crucis (sí, un solo importador) · Feature Eventos de Avada (tal cual) · Libros y Películas (CPT nativos con Post Card) · Salmo del día (sección propia, automatizado) · Misa (lecturas automáticas desde Evangelizo) · Habla por la palabra (home, «Dios te habla»; la Opción C se sustituyó el 2 dic por el Off-Canvas con PDF).

**Heredadas de `ALCANCE_WEB_NUEVA.md` (solo se enlazan):** siguen abiertas la ubicación de «Elige tu santo», «Canción del Ejército» y la estructura de Oraciones.

---

*Para la mayor gloria de Dios · tiritaito.com*
