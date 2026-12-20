# TIRITAITO.COM — Chuleta rápida de construcción (Álvaro)
**Referencia compacta para las cuentas ligeras de construcción — Proyecto 3 y Proyecto 7**
*Destilada de `00_CORE.md`, `04_ENTORNO_LOCAL.md`, `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md` y `SISTEMAS_ACF.md` — 22 de septiembre de 2026, a raíz del estudio de consumo de uso de Claude · Sección 7 reescrita el 24 de septiembre de 2026 con el sistema de código en Avada (Proyecto 11) · Ampliada el 10 de octubre de 2026 con la Sección 12 (podcast y novenas) · Referencias actualizadas y Sección 13 (lanzamiento) añadida el 29 de noviembre de 2026 · **Revisión parcial del 18 de diciembre de 2026:** §1 (caché), §6 (rendimiento), §13 (el lanzamiento ya ocurrió) y §14 nueva (rendimiento y Critical CSS). Endpoints, datos y tipografía de otras secciones pueden estar anteriores a la app v2-15: para eso manda `00_CORE.md` §3 y §4*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Qué es esto y qué hacer si no basta

Esta chuleta sustituye, en las cuentas **ligeras** de construcción (Proyecto 3 y Proyecto 7), a la base completa (`00_CORE.md` + `04_ENTORNO_LOCAL.md` + `AVADA_BASE.md` + `AVADA_ELEMENTOS_Y_PATRONES.md` + `SISTEMAS_ACF.md` + `apps/v2/` completa + `exports/`). Contiene solo lo que hace falta para el 90 % del trabajo diario: consultas puntuales y construcción rutinaria.

**Si la pregunta no está aquí, o necesitas leer el HTML/PHP real de la app, o algo requiere de verdad el histórico completo de una sección (`AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md`): dilo explícitamente y pásate a la cuenta de Consulta Técnica Profunda (Proyecto 10), que sí tiene el repositorio completo.** No inventes ni aproximes un valor que no está aquí.

Cada dato lleva su nivel de certeza tal como está en el documento de origen: ✅ confirmado · ⚠️ con un matiz sin cerrar · 🔲 sin confirmar · ❌ descartado.

---

## 1. Stack e infraestructura

| Componente | Detalle |
|---|---|
| Hosting (producción) | Raiola Networks — bloquea `/wp-admin/` a usuarios no logados. La web publicada es `https://www.tiritaito.com/` (en la raíz; la API, `https://www.tiritaito.com/wp-json`). Carlitos tiene acceso a cPanel |
| CMS | WordPress + Avada Live Builder |
| Entorno de trabajo | **Local by Flywheel**, dominio **`tiritaito-real.local`** — ⚠️ instalado en la **raíz**, sin `/blog/` como producción. Nunca intentes alinearlo con producción vía Ajustes → Generales: provoca un bucle de redirecciones y rompe los estilos. Si hace falta corregir algo, usa WP-CLI (botón "Open Site Shell" en Local) |
| Plugin de código | Code Snippets (free) — solo tipos **PHP** y **HTML**, nunca JS/CSS separados |
| Caché | ✅ **LiteSpeed Cache 7.9.5 activo** (16 dic): páginas 1 hora; «Conecta cada día» y `/wp-json/tiritaito/` no se guardan; móvil activa (18 dic). Se purga solo a las 00:30 y al publicar desde la app. **No tocar sus ajustes.** Ver §14 |
| ACF Pro / FileBird Pro | Incluidos gratis con la licencia de Avada |
| SSL en Local | Se genera solo, pero necesita "Trust" manual en la pestaña SSL del sitio — si no, puede romper en silencio las respuestas de la API |

**Regla crítica de Avada:** el `post_content` serializa Code Blocks en Base64. Nunca escribir ahí desde fuera. Todo dato dinámico va a `wp_options`, ACF, o Biblioteca de Medios (ver Sección 3).

**`admin-ajax.php` no disponible** para usuarios públicos (bloqueo de Raiola). Usar siempre REST API o shortcodes PHP server-side.

---

## 2. Autenticación y funciones JS base

✅ Confirmado contra el HTML real de la app y el backend reconstruido.

```
Auth: token propio TT_WRITE_TOKEN, header HTTP X-TT-Token
      (Application Password descartado definitivamente — nunca usarlo)
```

```javascript
// Peticiones REST autenticadas
async function wpFetch(endpoint, options = {}) {
  const url     = WP_BASE + endpoint;
  const headers = { 'X-TT-Token': TT_WRITE_TOKEN, ...(options.headers || {}) };
  if (!(options.body instanceof FormData)) headers['Content-Type'] = 'application/json';
  const res = await fetch(url, { ...options, headers });
  if (!res.ok) throw new Error(`HTTP ${res.status}: ${await res.text()}`);
  return res.json();
}

// Subida con progreso — SIEMPRE XHR, nunca fetch (fetch no expone upload.progress)
function subirArchivo(file, onProgress) {
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest(), form = new FormData();
    form.append('file', file, file.name);
    xhr.upload.addEventListener('progress', e => {
      if (e.lengthComputable && onProgress) onProgress(Math.round((e.loaded/e.total)*100));
    });
    xhr.addEventListener('load', () => {
      xhr.status >= 200 && xhr.status < 300
        ? resolve(JSON.parse(xhr.responseText))
        : reject(new Error(`HTTP ${xhr.status}`));
    });
    xhr.addEventListener('error', () => reject(new Error('Error de red')));
    xhr.open('POST', WP_BASE + '/tiritaito/v1/subir');
    xhr.setRequestHeader('X-TT-Token', TT_WRITE_TOKEN);
    xhr.send(form); // NUNCA añadir Content-Type — FormData lo pone solo, con el boundary correcto
  });
}
```

**Dominio de Local para `WP_BASE`:** `https://tiritaito-real.local/wp-json` — nunca el de producción (`www.tiritaito.com/blog/wp-json`) para código que corre en Local. Si necesitas el token real o el PIN real, pídelo — no están en esta chuleta a propósito.

---

## 3. Mapa de datos — dónde vive cada cosa

⚠️ Cambió el 26 de julio de 2026: Devocional y Novedades migraron de `wp_options` a ACF. Antes de escribir código nuevo, comprueba aquí primero.

### 3.1 ACF Options Page — "Devocional — Contenido Diario"

| Campo ACF (sin prefijo `tt_`) | Clave API (con prefijo `tt_`) | Nota |
|---|---|---|
| `virgen` | `tt_virgen` | Texto largo |
| `virgen_fecha` | `tt_virgen_fecha` | **Obligatoria** antes de publicar; el PHP valida `YYYY-MM-DD` con regex |
| `brisa` | `tt_brisa` | Texto largo |
| `brisa_autor` | `tt_brisa_autor` | Texto simple |
| `homilia_audio` | `tt_homilia_audio` | URL Media Library |
| `homilia_texto` | `tt_homilia_texto` | Texto largo — ya NO lleva fecha pegada al final (corregido en v2-06) |
| `lenguas_url` | `tt_lenguas_url` | URL Media Library |

⚠️ **El nombre del campo ACF y la clave de la API no coinciden** (uno lleva `tt_`, el otro no) — el snippet PHP hace la traducción. Escribe código nuevo siempre con la clave `tt_`.

⚠️ **Escribe SIEMPRE con `update_field()`, nunca `update_option()`** — Avada Dynamic Content solo lee lo que ACF guarda con su prefijo interno `options_`, no con el nombre plano. Confundir esto deja el campo invisible para Avada sin dar ningún error.

**`tt_tip_1` / `tt_tip_2` — eliminados por decisión de producto.** Si ves esto en algún sitio, es deuda pendiente de retirar, no algo a mantener.

### 3.2 wp_options — lo que se queda igual

| Clave | Tipo | Módulo |
|---|---|---|
| `tt_docx_lectura_url` | URL Media Library | Lecturas semanales |
| `tt_youtube_json_url` | URL (`music-data.json`) | Tiritaito Music |
| `tt_seminarios_json_url` | URL (`Seminarios.json`) | Seminarios |
| `tt_viacrucis_json_url` | URL (JSON) | Vía Crucis |
| `tt_fiesta_dias` | JSON directo, no URL | Fiestas/calendario |

### 3.3 CPT `novedades`

`public => false` (no genera páginas propias) · `show_ui => true` · `show_in_rest => true` · `supports => ['title']`. 6 campos ACF: `tipo` (imagen/video), `media_url` (⚠️ tipo Texto, nunca "Image" de ACF), `texto`, `enlace`, `fecha` (Return Format `Ymd`, el endpoint convierte a `YYYY-MM-DD` en la frontera), `activo` (**no filtra el listado público** — decisión de equipo, Post Cards muestra todas), `titulo` (si llega vacío, autogenera "Novedad " + fecha/hora).

Endpoint dedicado `tiritaito/v1/novedades` — **nunca** `/wp/v2/posts`.

---

## 4. Endpoints REST completos

| Método | Ruta | Auth | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/datos` | Pública | Lee Devocional (ACF) + resto de `wp_options` |
| POST | `/tiritaito/v1/datos` | `X-TT-Token` | Guarda ambos |
| POST | `/tiritaito/v1/subir` | `X-TT-Token` | Sube archivo a Biblioteca de Medios — ⚠️ sin validar tipo MIME ni tamaño máximo |
| GET | `/tiritaito/v1/medios` | `X-TT-Token` | Lista Biblioteca — pide token incluso para leer |
| DELETE | `/tiritaito/v1/medio/{id}` | `X-TT-Token` | Elimina archivo permanente |
| GET | `/tiritaito/v1/novedades` | Pública | Lista todas (activas y ocultas) |
| POST/PUT/DELETE | `/tiritaito/v1/novedades[/{id}]` | `X-TT-Token` | Crea/edita/borra |

❌ **Ya NO existen:** `/tiritaito/v1/entradas`, `/tiritaito/v1/entrada/{id}`, ni el subsistema `biblioteca/v1/*`. 🔲 Sin confirmar si es deliberado o si falta reconstruirlo.

⚠️ **Sin rate limiting** en el backend actual (una versión anterior sí tenía 60 peticiones/hora por IP) — no confirmado si es temporal o definitivo.

---

## 5. Identidad visual — lo que hay que aplicar siempre

```css
:root {
  --tt-red:      #BF4646;  --tt-red-d:    #A33B3B;  --tt-red-bg:   #FDF2F2;
  --tt-txt:      #1d1d1f;  --tt-txt2:     #3a3a3c;  --tt-txt3:     #6e6e73;
  --tt-txt4:     #86868b;  --tt-sep:      #c7c7cc;
  --tt-bg:       #FFFFFF;  --tt-surf:     #FFFFFF;  --tt-surf2:    #F5F5F7;  --tt-surf3: #EBEBF0;
  --tt-green:    #34C759;  --tt-green-bg: #F0FAF4;  --tt-orange:   #FF9500;  --tt-alert: #FF3B30;
  --tt-r:        25px;     --tt-r-sm:     14px;     --tt-r-xs:     8px;
  --tt-r-web:    15px;
  --tt-nav:      68px;
}
```

✅ **Radio de la web nueva en Avada, decidido el 24 de septiembre de 2026: `--tt-r-web` = 15px**, cambiable puntualmente en un caso concreto. Los radios `--tt-r` / `--tt-r-sm` / `--tt-r-xs` (25/14/8px) son de la web vieja, de snippets ya construidos y de la app — no los uses como referencia dentro de Avada. El 10px que había en Toggles y Forms queda pendiente de alinear a 15px cuando la cuenta de Código (Proyecto 11) trate esos casos.

**Tipografía:** "Yeah Papa" en títulos (`h1` 32px / `h2` 24px / `h3` 20px), "Helvetica Neue" en cuerpo (15px). ⚠️ "Yeah Papa" necesita un tamaño en px notablemente mayor que Helvetica Neue para el mismo peso visual — confirmado varias veces (ej.: el título de Toggles se ajustó de 16px a 30px). Calíbralo así desde el principio, no lo descubras cada vez. **Ojo, web nueva:** en Avada los títulos van en Yeah Papa y el texto en **Poppins** (decisión del 23 oct 2026, `AVADA_BASE.md` Sección 5); Helvetica Neue queda para la web vieja, los snippets y la app.

**Breakpoints del código** (snippets propios): `1024px / 768px / 480px`.

---

## 6. Valores reales de Avada Global Options — verificado contra el export

*Fuente: `03-guias-practicas/exports/avada-global-options.json` (última actualización conocida: 14 agosto 2026). Si algo aquí no coincide con lo que ves en Local, confía en el export real, no en esta chuleta — pídelo si lo necesitas.*

| Ajuste | Valor real |
|---|---|
| Layout / Site Width | Wide, **1200px** |
| Colores 1–8 (orden confirmado en Local) | 1=`--tt-bg` #FFFFFF · 2=`--tt-surf2` #F5F5F7 · 3=`--tt-sep` #c7c7cc · 4=`--tt-txt4` #86868b · 5=`--tt-red` #BF4646 (llamado "Rojo Director" en el panel) · 6=`--tt-red-d` #A33B3B · 7=`--tt-txt2` #3a3a3c · 8=`--tt-txt` #1d1d1f |
| Colores 9–13 | 🔲 **Sin cargar todavía** (`--tt-red-bg`, `--tt-txt3`, `--tt-green`, `--tt-orange`, `--tt-alert`) — usa hex directo con nota de qué variable sustituye |
| Breakpoints responsive | ~**1024px** (Medium) y **480px** (Small) — el `768px` del código es convención propia, no existe como tal en el panel de Avada |
| Responsive Typography | Sensitivity **0.30**, Factor **1.50** — el texto SÍ se reduce solo en pantallas pequeñas |
| Radio de botón | El export (14 agosto) todavía dice 10px en las 4 esquinas. Ya no es una contradicción: la norma de Avada, decidida el 24/09/2026, es **15px** (`--tt-r-web`) — este campo está pendiente de alinearse a ese valor |
| Lightbox | Skin **Metro White**, opacidad **0.90**, flechas On, deeplinking On, autoplay Off |
| Rendimiento | Video Facade **On**, Offscreen Rendering **On**, Font Face Rendering **Swap**, Critical CSS **On**, Video Preloading **None** (global), Block Styles **Off**, umbral de imagen grande **1920**. Valores completos y marcha atrás: `AVADA_BASE.md` §4.1. ⚠️ El export antiguo dice `gfonts_load_method: cdn`: comprobar en el navegador que las letras vienen de `tiritaito.com` |
| Portfolio | ❌ Desactivado, confirmado — no lo reactives sin una decisión de equipo |
| Custom CSS global | Ya NO vive solo aquí: desde el 24/09/2026 el archivo que manda es `03-guias-practicas/avada-custom-css.css` (lo maneja Proyecto 11) — este export queda solo como fotografía histórica de ese campo |

---

## 7. Regla de oro — el campo "Clase CSS" tiene una sola puerta de entrada

**Desde el 6 de septiembre de 2026 sigue prohibido inventar nada en el campo "Clase CSS"** (pestaña Diseño) de cualquier elemento, columna o container. Lo que cambió el 24 de septiembre de 2026 es que ahora existe una única excepción: **escribir, tal cual, una clase que empiece por `tt-` y que venga de una ficha de `avada-custom-css.css` o que te haya dado la cuenta de Código (Proyecto 11).** Nunca un ID como gancho de estilo.

Antes de pedir nada, mira si ya es nativo:

| Necesito... | Dónde vive, sin código |
|---|---|
| Bordes redondeados, sombra | Container/Columna → Diseño/Extras → Border Radius, Box Shadow |
| Degradado de fondo | Container/Columna → Fondo → Degradado |
| Cristal esmerilado (desenfoque) | Container/Columna (y columnas anidadas) → Extras → Filtros de Fondo — 🔲 confirmar que la versión de Avada del Local ya lo trae |
| Degradado en el TEXTO | Elemento Título (Gradient Font Color) o elemento Highlight — nunca el Bloque de Texto normal |
| Hover de botón | El elemento Botón trae 10 transiciones nativas de fábrica |
| Un color distinto solo al pasar el ratón | El círculo junto al selector de color activa el estado "Hover" — patrón repetido en casi todos los elementos |
| Alineación flexible de columnas | Container → General → Row/Column Alignment/Justification (Flexbox nativo) |

**Si de verdad no está tras mirar todas las pestañas del elemento** (no solo "Diseño"): comprueba primero si ya existe una mejora hecha en `avada-custom-css.css` (te dice qué clase poner). Si no existe, genera un TRASPASO y llévalo tú mismo al chat de Proyecto 11 (Código en Avada):

```
TRASPASO A CÓDIGO
Qué quiero conseguir: (una frase)
Dónde: página · sección · elemento de Avada
Boceto de Carlota: (nombre o descripción)
Qué probé sin código y por qué no basta: (1-3 líneas)
Avada: (versión del sello de avada-custom-css.css)
```

Proyecto 11 te dará la clase a escribir, o los pasos si hace falta crear algo nuevo. Nunca lo resuelvas tú mismo escribiendo CSS, y nunca inventes una clase por tu cuenta.

---

## 8. Árbol de decisión — antes de escribir cualquier snippet

```
1. ¿Lo resuelve un elemento NATIVO de Avada, solo o con ACF (Dynamic Content)?
   → SÍ: úsalo. Cero código que mantener. ES LA OPCIÓN PREFERIDA.
   → NO: sigue.
2. ¿Ya existe un snippet global de Tiritaito que hace esto o algo parecido?
   → SÍ: reutilízalo o amplíalo.
   → NO: sigue.
3. ¿Se usa en más de una página?
   NO → Code Block de la entrada en Avada Live.
   SÍ → ¿Contenido EXACTAMENTE igual en todas partes?
          SÍ → Avada Library: elemento GLOBAL.
          NO → ¿Lo mantiene Hna C sin código? → Avada Library: GUARDADO (no-global).
               ¿Lo mantiene Hno A con lógica de servidor? → shortcode
               parametrizable (patrón [tt_podcast]) — ÚLTIMO RECURSO.
```

**Distinciones que ya se han confundido dos veces — no las repitas:**
- **Slideshows** (Options) = varias imágenes DENTRO de una misma entrada. **Post Slider** (Builder Element) = rotar ENTRE entradas distintas (ej. los 9 santos). No son lo mismo.
- **"Sliding Bar"** es dos cosas: un panel legacy de Global Options (a desactivar, como Portfolio) y un TIPO de Off-Canvas moderno (el que sí se usa para el menú móvil).
- **Flyout Menu** clásico = legacy. El método actual es el **Off Canvas Builder**. Ninguno de los dos resuelve nativamente submenús desplegables.

⚠️ Existe ya un Off-Canvas "Menu Movil" en Local, pero con Conditions desactivadas — no está confirmado si está diseñado por dentro y probado.

---

## 9. Trampas técnicas que más cuestan si se repiten

| Trampa | Qué pasa |
|---|---|
| `has_shortcode()` + Avada | Falso negativo — Avada codifica en Base64. El CSS de módulos va en `wp_head` siempre, incondicional |
| `fetch` para subidas | No expone `upload.progress` — usar XHR |
| `Content-Type` con FormData | Nunca lo añadas a mano — rompe el boundary |
| Snippets PHP duplicados | Mismo nombre de función en dos snippets → fatal "Cannot redeclare" |
| ACF Options Page + `update_option()` | Invisible para Dynamic Content — usa siempre `update_field()` |
| Confundir Slideshows con Post Slider | Ver Sección 8 |
| Atributo `seasons` de `[tt_podcast]` | Debe ser JSON válido con comillas dobles por dentro y comillas simples envolviendo todo (`seasons='{"1":"Nombre"}'`) — comillas simples anidadas rompen el parseo **en silencio**, sin error |
| Subida de archivos sin validar | `tt_subir_archivo()` no comprueba tipo MIME ni tamaño — una versión anterior sí lo hacía |

---

## 10. Convenciones de código

- Snippets tipo **HTML** con `<style>` + `<script>` juntos (Code Snippets free no separa CSS/JS)
- Prefijo `tt-` + BEM: `tt-modulo__elemento--modificador`
- Variables CSS siempre `var(--tt-*)`, nunca hex sueltos
- Patrón JS obligatorio:

```javascript
if (document.getElementById('mi-modulo-root')) {
  function initMiModulo() {
    (function() {
      'use strict';
      // lógica del módulo
    })();
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMiModulo);
  } else {
    initMiModulo();
  }
}
```

---

## 11. Cómo usar esta cuenta de forma eficiente

- **Esfuerzo (junto al modelo): Bajo o Medio** para consultas puntuales. Sube a Alto solo si de verdad es una tarea difícil — Máximo casi nunca hace falta para "dame el valor de X" y agota el uso mucho más rápido.
- **Un chat nuevo por consulta**, no reciclar un hilo largo — cada turno reenvía todo el historial.
- Si necesitas construir algo grande, verificar un contrato de endpoint que no esté aquí, o leer el HTML/PHP real de la app: pásate a **Proyecto 10 — Consulta Técnica Profunda**.
- Si lo que necesitas es CSS o un pequeño HTML/JS visual para un elemento de Avada que no se puede nativo: no lo pidas aquí. Genera el TRASPASO de la Sección 7 y llévalo a **Proyecto 11 — Código en Avada**.

---

## 12. Podcast y novenas — reglas rápidas

- Contar los elementos de una relación: *Conditional Rendering → ACF Relationship Count* (Equal To, Greater Than…); una sola condición por elemento.
- Enlazar un botón a otra entrada: **no** la casilla de entrada; usar la casilla URL que escribe el importador.
- Texto completo de una entrada en un Layout: casilla Editor, no *Excerpt*.
- Container de una novena de oración única: guardado como **Guardado (no global)**.
- Nunca Tabs.
- Si necesitas el detalle (nombres exactos de casillas, pruebas, pendientes): pide que se adjunte al chat `SISTEMAS_ACF.md` (la ficha del sistema que toque: podcast, Oraciones y novenas, Conecta cada día…). Solo si ayuda; no frenes el trabajo.
  
---

## 13. Lanzamiento (ya ocurrido el 9 de diciembre de 2026; se deja como referencia)

⚠️ **La web nueva está publicada.** Lo que sigue describe cómo se preparó. Qué pasó y qué falta: `LANZAMIENTO_WEB_NUEVA.md`. Los puntos sobre «Disable Code Block Encoding», el CSS pegado y los datos de ejemplo de Avada siguen vigentes como comprobaciones.

El lanzamiento es una **jornada única** (retirada de la web vieja, ensayo en `staging.`, promoción el mismo día si sale bien). El plan completo está en `INVESTIGACION_MIGRACION_LANZAMIENTO.md`; esto es lo tuyo:
- **Prepara Local con `PREPARAR_MIGRACION_LOCAL.md`:** limpiar contenido de prueba y plugins sobrantes, auditar Code Blocks con `audit-code-blocks.php` (solo lectura), clonar el sitio y generar los **dos SQL** (`staging.tiritaito.com` y `www.tiritaito.com`).
- **«Disable Code Block Encoding» debe estar sin marcar** (*Avada → Opciones → Avanzado → Características*). Con la casilla marcada, WordPress puede estropear el código de los Code Blocks; el export del 14 nov la tenía marcada, así que compruébala en Local. Un Code Block **nunca** lleva `tiritaito-real.local` ni ningún dominio absoluto: un search-replace no entra en un bloque codificado.
- **Lo pegado en Avada → Custom CSS es lo que viaja con la base de datos**: tiene que ser idéntico al archivo maestro `avada-custom-css.css`.
- **Limpia el relleno de Global Options:** mapa de Brooklyn, teléfono y email de ejemplo, copyright de Avada, slugs traducidos de Portfolio y FAQ, favicon.
- **Prefijos de URL** (propuesta aprobada): `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/` y categorías `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/`; se aplican antes de lanzar.
- Si algo del plan no cuadra con lo que ves en Local, dilo: lo probado en Local manda sobre lo escrito.

---

## 14. Rendimiento y Critical CSS (web publicada: Avada Classic 7.17.x, LiteSpeed Cache, Critical CSS activo)

*Guía completa para el equipo: `RENDIMIENTO_Y_CACHE.md`. Ajustes y marcha atrás: `AVADA_BASE.md` §4.*

**Qué hay**
- **Critical CSS** (los estilos mínimos para pintar lo primero que se ve) se genera por página y por tipo de contenido («Global Single Episodio», «Global Single Seminario»…), en Avada → Maintenance → Critical CSS. Lo que no está generado funciona como antes.
- **LiteSpeed Cache** guarda las páginas 1 hora (Conecta no). Se purga solo a las 00:30 y al publicar desde la app. La caché para móviles está activa.

**Cuándo regenerar Critical CSS**

Critical CSS son estilos (el aspecto), no el contenido. **No hace falta regenerar cada vez que se edita una página o entrada.**
- **No regenerar:** cambiar textos, enlaces, audios, el contenido del día o poner otra foto (salvo la imagen principal de arriba si lleva Skip Lazy Loading: esa sí).
- **Regenerar esa página o ese tipo:** añadir, quitar o mover un elemento o contenedor de la primera pantalla; cambiar su aspecto (colores, tamaños, fondos, márgenes); cambiar el Layout de un tipo de contenido; cambiar la imagen principal de arriba si lleva Skip Lazy Loading.
- **Regenerar todas:** cabecera, menú, pie, colores, letras o botones globales, CSS general, actualización de Avada.
- **Página nueva o duplicada:** al terminarla, generarla.

**Cómo:** Avada → Maintenance → Critical CSS → buscar la página → Regenerate (o marcar varias y regenerarlas a la vez) → esperar sin cerrar la pestaña → LiteSpeed: Purgar todo → mirar en ventana privada y móvil.

**Quién:** quien cambie el aspecto, al terminar. **Red de seguridad (propuesta):** regenerar todas el primer lunes de cada mes y tras cada actualización.

**Al construir**
- Imagen principal de arriba: en el elemento Imagen, Skip Lazy Loading y Fetch Priority High; si es el fondo de un Container o una Columna, Skip Lazy Loading y después regenerar Critical CSS. Una o dos por página; nunca en global. Si la imagen es de un tipo de contenido, se ajusta una vez en su Layout.
- Dar tamaño reservado a imágenes, vídeos y zonas dinámicas, para que no salte la página.
- Sin animación de entrada en el elemento principal.
- Vídeos propios: Video Preloading se deja en None (global) y los vídeos van ligeros. Fotos de 1920 píxeles de ancho como máximo.
- Código: lo entrega Proyecto 11. Se pega en claro en el campo del elemento Code Block, nunca en el shortcode en modo texto, y antes se guarda el contenido actual.
- Contenido que depende de la fecha en una página con caché: pedir a Proyecto 11 que lo calcule en el navegador, o excluir la página de la caché.

**No hacer**
- Performance Wizard (nunca el paso «Elements») y «Run Element Scan».
- Ajustes que escriben en `.htaccess` (caché del navegador, compresión Gzip…) sin copiar antes ese archivo desde cPanel.
- Cambiar otros ajustes de Performance sin export saneado y sin anotar el valor anterior.
- Cambiar letras.
- Actualizar Avada, WordPress o plugins sin avisar al equipo y sin seguir la guía de actualizaciones.

**Siempre:** decir cómo volver atrás. Documentación de Avada: `classic.avada.com` (`avada.com` describe Avada One, que no usamos).

---

*Para la mayor gloria de Dios · tiritaito.com*
