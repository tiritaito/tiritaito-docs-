# TIRITAITO.COM — Contexto Maestro
*Reemplaza: ENTORNO_TÉCNICO · GUÍA_DE_ESTILO_VISUAL · tiritaito-guia-diseno-visual.md · secciones 2,9-14 de protocolo-tiritaito-creators-2.md*
*Leer siempre junto con: `04_ENTORNO_LOCAL.md` (constantes del entorno Local) · `TIRITAITO_FOR_CREATORS_VERSIONS.md` (si trabajas en la PWA, V1/V2) · `02_REF_PODCAST.md` (solo web vieja, V1) · `AVADA_BASE.md` §5 (si tocas fuentes o tamaños en Avada)*
*Corregido contra el HTML real de la app (auth, endpoints) y contra el backend reconstruido en Local — 26 julio 2026 · Ampliado con hallazgos de la ronda de Global Options y el catálogo de elementos Avada — 11 agosto 2026 · Ampliado 10 de octubre de 2026 con el mapa de datos del podcast y la convención de las novenas · Ampliado 30 de octubre de 2026 con el importador de vídeos de YouTube · Ampliado 4 de noviembre de 2026 con molde, categoría y ocultar de verdad en Novedades · Referencias repuntadas a los documentos nuevos de Avada (`AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md`) — 29 noviembre 2026 · **Actualizado el 2 de diciembre de 2026:** títulos limpios en todas las áreas de vídeo (importador de vídeos v1.3) y en el podcast, sin numeración ni marcas (importador del podcast v1.2)* *2 diciembre 2026: Novedades pasa al modelo hero (CPT `novedad_hero`, sección 3.3b), archivos estáticos de «Habla por la palabra» y «Elige tu santo» (sección 3.7) y CSS maestro v024*

---

## 1. STACK TÉCNICO

| Componente | Detalle |
|---|---|
| Hosting | Raiola Networks (bloquea `/wp-admin/` para usuarios no logados) |
| CMS | WordPress en `/blog/` (web vieja, hoy en producción) + Avada Live Builder. La web nueva se construye en la raíz (ver `04_ENTORNO_LOCAL.md`) |
| Plugin código | Code Snippets (free): tipos PHP y HTML únicamente — NO JS/CSS separados. Incluye los snippets «TT Podcast — Importador» y «TT Vídeos YouTube — Importador» (ambos con alcance «Run snippet everywhere») |
| Caché | LiteSpeed Cache — excluir `/wp-json/tiritaito/` en la web nueva (raíz). En la web vieja la ruta es `/blog/wp-json/tiritaito/` |
| Plugins activos | WPMobile.app · Jetpack · Limit Login Attempts · Administrador Archivos WP · ACF Pro (incluido con la licencia de Avada) |
| Claves en `wp-config.php` | `TT_YT_API_KEY` (clave de la API de YouTube del importador de vídeos; **una distinta para Local**; el valor nunca va en el repositorio ni en documentos) |

**Regla crítica de Avada:** el `post_content` serializa Code Blocks en Base64 (mientras el ajuste «Disable Code Block Encoding» esté **sin marcar**; el export del 14 nov lo tenía marcado: comprobarlo, ver `AVADA_BASE.md` §7). Jamás escribir ahí desde fuera. Todo dato dinámico → `wp_options`, ACF, o Biblioteca de Medios (ver Sección 3 para cuál usar en cada caso).

**`admin-ajax.php` no disponible** para usuarios públicos (bloqueo nivel servidor Raiola). Usar siempre REST API o shortcodes PHP server-side.

---

## 2. INFRAESTRUCTURA WORDPRESS

*(Valores de la web vieja en producción. Los de la web nueva en Local están en `04_ENTORNO_LOCAL.md`.)*

```
WordPress:        https://www.tiritaito.com/blog/
REST API:         https://www.tiritaito.com/blog/wp-json/wp/v2/
Endpoint propio:  https://www.tiritaito.com/blog/wp-json/tiritaito/v1/
Usuario app:      makecom  (rol: Editor)
Auth:             Token propio — TT_WRITE_TOKEN, vía header HTTP `X-TT-Token`
                   (Application Password descartado definitivamente)
```

### Constantes JS base

```javascript
const WP_BASE        = 'https://www.tiritaito.com/blog/wp-json';
const TT_WRITE_TOKEN  = 'PEGAR AQUÍ EL TOKEN REAL DE PRODUCCIÓN'; // nunca hardcodear en un doc compartido
const LOGO_URL       = 'https://www.tiritaito.com/blog/wp-content/uploads/2026/06/IMAGE-2026-06-19-10-47-20_resultado.webp';
const APP_PIN        = '1234'; // cambiar antes de producción
```

### Funciones JS base

✅ **Confirmado contra el HTML real de la app (26 julio 2026)** — ya no es una reconstrucción sin verificar.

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

// Subida con barra de progreso (usar XHR, no fetch — fetch no expone upload.progress)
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
    xhr.send(form); // NO añadir Content-Type — FormData lo pone solo con boundary correcto
  });
}

// Devocional + resto de wp_options — leer y escribir (modo híbrido, ver Sección 3)
async function leerOpciones() {
  const res = await fetch(WP_BASE + '/tiritaito/v1/datos', { headers: { 'X-TT-Token': TT_WRITE_TOKEN } });
  if (!res.ok) throw new Error(`HTTP ${res.status}`);
  return res.json();
}
async function guardarOpciones(datos) {
  await wpFetch('/tiritaito/v1/datos', { method: 'POST', body: JSON.stringify(datos) });
}
```

---

## 3. MAPA DE DATOS

⚠️ Este mapa cambió el 26 de julio de 2026: el contenido Devocional (Virgen, Brisa, Homilía,
Lenguas) migró de `wp_options` a una Options Page de ACF, y Novedades migró de `wp_options`
a un Custom Post Type (CPT) propio con ACF. El resto de claves se queda en `wp_options`.

### 3.1 ACF Options Page — "Devocional — Contenido Diario"

| Campo ACF | Tipo | Clave que usa la app (`/tiritaito/v1/datos`) | Frecuencia |
|---|---|---|---|
| `virgen` | Texto largo | `tt_virgen` | Diaria |
| `virgen_fecha` | Fecha (campo propio, separado del texto) — **obligatoria** antes de publicar (v2-05) | `tt_virgen_fecha` | Diaria |
| `brisa` | Texto largo | `tt_brisa` | Diaria |
| `brisa_autor` | Texto (campo propio, separado del texto) | `tt_brisa_autor` | Diaria |
| `homilia_audio` | URL Media Library | `tt_homilia_audio` | Diaria |
| `homilia_texto` | Texto largo — ✅ **nunca lleva fecha** (decisión de Carlitos, 26 julio 2026; confirmada el 14 nov 2026). Según el informe de Proyecto 5 (4 nov), la app dejó de pedirla en v2-06 (sin verificar contra el HTML) | `tt_homilia_texto` | Diaria |
| `lenguas_url` | URL Media Library | `tt_lenguas_url` | Diaria |

⚠️ **Nombre de campo ACF ≠ clave de la API.** El campo dentro de ACF no lleva el prefijo
`tt_` (ej. `virgen_fecha`), pero la app manda y recibe esa clave CON el prefijo
(`tt_virgen_fecha`) en el JSON de `/tiritaito/v1/datos`. El snippet PHP traduce entre una
forma y otra. Escribir código nuevo contra el endpoint usando la clave con `tt_`.

⚠️ Escribir estos campos SIEMPRE con `update_field()`, nunca con `update_option()` — Avada
Dynamic Content (prefijo `awb_acfop_`) solo lee lo que ACF guarda con su propio prefijo
interno (`options_` + nombre del campo). Confirmado en el piloto del 22-23 julio 2026.

🔲 Pendiente sin decidir: si conviene desactivar el autoload de los campos de texto largo
(`virgen`, `brisa`, `homilia_texto`) — no verificado, sin datos reales que lo justifiquen.

**«Dios te habla» (Tip / Promesa) — resuelto el 3 diciembre 2026.** Lo que se reabrió el 14 noviembre (`tt_tip_1` / `tt_tip_2`) ya no existe: ahora es un módulo de la app (v2-08) que sube **un Tip o una Promesa al día** con las claves `tt_dgh_tipo`, `tt_dgh_imagen` y `tt_dgh_fecha`. **No viven en la Options Page** (las condiciones de Avada no leen Options Pages): viven en casillas de la página de Inicio, ver 3.1b.

### 3.1b «Dios te habla» — Tip / Promesa del día (página de Inicio)

| Casilla ACF (en la página de Inicio) | Tipo | Clave que usa la app (`/tiritaito/v1/datos`) |
|---|---|---|
| `dgh_tipo` | Select (`tip` / `promesa`), retorno Valor, sin valor por defecto (conviene «Permitir nulo») | `tt_dgh_tipo` (`"tip"`, `"promesa"` o `""`) |
| `dgh_imagen` | Texto (URL de la imagen) | `tt_dgh_imagen` |
| `dgh_fecha` | Texto (AAAA-MM-DD, no tipo Fecha) | `tt_dgh_fecha` |

- **Grupo ACF:** «Dios te habla — Hoy», con regla de ubicación Page = Inicio.
- **Por qué en la página y no en la Options Page:** las condiciones de Avada (Conditional Rendering) no leen las casillas de una Options Page; sí las de una página (comprobado por Álvaro el 2-3 dic).
- **Cómo localiza el PHP la página de Inicio:** en tiempo de ejecución, con *Ajustes → Lectura* (`show_on_front` + `page_on_front`); su ID cambia entre Local y producción y no se escribe a mano. Si no hay página estática de inicio, o falta alguna de las tres casillas, POST responde **500** con un mensaje claro y no escribe nada; GET no falla (devuelve las tres claves vacías).
- **Escritura:** `update_field()` por clave de campo (`field_…`) buscada por nombre entre los grupos de esa página, nunca entre los de la Options Page.
- **Reglas del servidor (no cambian):** tipo fuera de «tip» / «promesa» / vacío → 400 «Tipo no válido…»; tipo no vacío sin imagen → 400 «Falta la imagen del Tip o de la Promesa.»; tipo no vacío sin fecha → fecha de hoy; «Quitar lo de hoy» manda `{tt_dgh_tipo:"", tt_dgh_imagen:""}`. Tras guardar se purga la caché.
- ⚠️ **Hay que borrar** `dgh_tipo`, `dgh_imagen` y `dgh_fecha` del grupo de la Options Page «Devocional — Contenido Diario»: el PHP ya no los lee ni los escribe.
- 🔲 **Sin decidir (producto):** qué ve el visitante si hoy no se ha subido nada; hoy se queda lo último subido, sea de la fecha que sea.
- 🔲 **Sin probar:** el PHP contra el Local real (solo con un simulador), el comportamiento de `acf_get_field_groups( post_id )` en este ACF y la purga con LiteSpeed.


### 3.2 wp_options — lo que se queda igual

| Clave | Tipo | Módulo | Frecuencia |
|---|---|---|---|
| `tt_docx_lectura_url` | URL Media Library | Lecturas | Semanal |
| `tt_youtube_json_url` | URL Media Library (`music-data.json`) — ⏳ **transitoria**: la sustituye el importador de vídeos (3.6) cuando migre Música | YouTube | Ocasional |
| `tt_seminarios_json_url` | URL Media Library (`Seminarios.json`) — ⏳ **transitoria**: igual, cuando migre Seminarios | YouTube | Ocasional |
| `tt_viacrucis_json_url` | URL Media Library (JSON) — 🔲 tipo inferido por el patrón de nombre; confirmar con Hno A — ⏳ **transitoria**: igual, cuando migre Vía Crucis | Vía Crucis | Ocasional |
| `tt_fiesta_dias` | JSON directo, no URL — 🔲 sigue sin estructura confirmada | Fiestas / calendario | Ocasional |

### 3.3 CPT `novedades` — Custom Post Type propio

⚠️ **Cambio del 2 de diciembre de 2026 (decisión de Carlitos):** la home deja de pintar `novedades` con el sistema de moldes y pasa a un CPT nuevo, `novedad_hero` (sección 3.3b). **El CPT `novedades` sigue vinculado a la app V2 hasta que se haga el cambio:** falta desvincularlo y vincular `novedad_hero` al endpoint y a la app (PHP + HTML v2-07). Hasta entonces, lo que se describe en esta sección es el backend de la app, no lo que pinta la home. 🔲 Sin decidir si el CPT `novedades` antiguo se borra o se deja dormido.

Sustituye por completo a la antigua clave `tt_novedades` de `wp_options`. Esquema completo
en `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 6 — no se repite aquí para no duplicar
mantenimiento. 10 campos ACF por entrada (`tipo`, `media_url`, `texto`, `enlace`, `fecha`,
`activo`, `titulo`, `categoria`, `molde` e `imagen`, esta última sin uso: la foto sale de `media_url`), gestionados vía endpoint propio `tiritaito/v1/novedades` (Sección 4),
nunca vía `/wp/v2/posts`.

✅ **Registro del CPT, confirmado contra el PHP real (26 julio 2026):** `public => false`
(no genera páginas propias públicas), `show_ui => true` (visible en wp-admin para revisar
a mano), `show_in_rest => true` (necesario para que ACF y REST lo vean), `supports =>
['title']`.

**El campo `activo` oculta de verdad (desde el 4 de noviembre de 2026)** — revierte la
decisión del 26 julio. `activo = false` pasa la entrada a **borrador** y deja de salir en la
web (Post Cards solo pinta publicadas); `true` la devuelve a publicada. El endpoint lee el
estado real de la entrada, no solo el campo. Las novedades ocultas solo se devuelven a quien
manda `X-TT-Token`.

**Campos `molde` y `categoria` (Select de ACF, retorno Valor):** sus opciones se leen de ACF,
no están escritas en el PHP ni en la app. Añadir un molde nuevo = añadir una línea a las
opciones del campo. `molde` debe tener valor por defecto (`estandar`): una novedad sin molde
sale en blanco. Las claves `field_…` no se escriben en el PHP: se buscan por nombre en tiempo
de ejecución, porque cambian entre Local y producción. Guía de construcción: `SISTEMAS_ACF.md` (ficha de Novedades).

**Sanitizado por campo (confirmado 26 julio 2026):** cada campo de Devocional se limpia
según lo que realmente contiene (texto largo, URL, o fecha con patrón `YYYY-MM-DD`
validado por expresión regular) — a propósito, para evitar que `esc_url_raw()` se aplique
a un nombre de persona o a una fecha y corrompa acentos (ej. "José María"). El mismo
principio aplica a los campos de Novedades.

**Endpoint GET (público) de lectura:** token GET `ttcr2026sanjoseyvirgenmaria` —
🔲 probablemente sea el `TT_READ_TOKEN` mencionado en la investigación de integración
Avada+Creators, sin nombre formal asignado en este documento; confirmar y renombrar la
constante si es así.

**Header:** `Cache-Control: no-store` · **CORS:** priority 15

### 3.3b CPT `novedad_hero` — Novedades de la home (modelo hero, 2 dic 2026)

Creado por Álvaro desde ACF Pro → Post Types (informe del 2 dic 2026). Independiente de `novedades`. **La app V2 todavía no escribe en él: se rellena desde wp-admin** (el enlace con el endpoint y la app está pendiente, ver 3.3).

- **Registro:** plural «Novedades Hero», `Public` apagado, REST activado, soporta solo título, sin archivo.
- **Grupo de casillas «TT — Novedad Hero»** (ubicación: tipo de contenido = Novedad Hero): `nvh_imagen_url` (Texto, URL de la foto) · `nvh_titulo` (Texto) · `nvh_texto` (Área de texto) · `nvh_enlace` (URL) · `nvh_boton` (Texto, valor por defecto «Ver más»). Propuesta sin decidir: `nvh_imagen2_url` (segunda imagen, a la derecha).
- **Piezas de Avada:** molde de Post Card «TT — Novedad Hero — Tarjeta» (Container a 100 % Width, padding 0; columna con la foto como Background Image dinámica «ACF Text» → `nvh_imagen_url`; columna anidada translúcida con Title, Text Block y Button) y Post Cards en layout Carousel (1 columna, flechas, puntos, autoplay) dentro de un Container a 100 % Width.
- **Estado:** foto, título, texto y botón dinámicos y carrusel de 3 novedades de prueba confirmados en la web pública. Pendiente: altura fija igual en todas las tarjetas, caja translúcida más pequeña, texto blanco, dos columnas y móvil; contrastarlo con un boceto de Carlota (se montó como prueba técnica); probarlo con LiteSpeed.
- **Sin decidir al diseñar el enlace con la app:** si el hero admite vídeo o solo imagen; si se mantiene ocultar (pasar a borrador); quién fija el orden del carrusel (no hay casilla de fecha); si «Public» debe activarse para que aparezca en «View Dynamic Data As» (sin confirmar).

### 3.4 CPT `episodio`, `temporada` y taxonomía `canal` (podcast)

El contenido del podcast vive en dos tipos propios y una taxonomía, alimentados por el importador (`apps/v2/tt-podcast-importador.php`, **v1.2**, 2 diciembre 2026). Esquema completo, estado y hallazgos en `SISTEMAS_ACF.md` (ficha del podcast); aquí solo los nombres.

- **`episodio`:** `ep_guid`, `ep_audio_url`, `ep_youtube_url` (Texto), `ep_imagen_url`, `ep_duracion`, `ep_numero`, `ep_temporada`, `ep_temporada_ref`, `ep_temporada_url`, `ep_texto` (Editor), `ep_hash`.
- **`temporada`:** `tmp_numero`, `tmp_canal`, `tmp_canal_url`, `tmp_canal_nombre`, `tmp_episodios`, `tmp_descripcion`.
- **Canal (Hombres de Dios):** `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios`. **Resto de canales:** `pod_feed`, `pod_caratula`, `pod_temporadas`, `pod_episodios`.
- **Privados del importador:** `_tt_pod_clave`, `_tt_pod_canal`, `_tt_pod_term`; registro en `wp_options`, clave `tt_podcast_importador_log`.
- **Título del episodio (desde la v1.2):** se importa **sin la numeración** que algunos feeds ponen al principio («1. », «12 - », «Episodio 3: », «Cap. 5 ») y sin marcas «Tiritaito» / «Tiritaito Music» / «Ejército de Intercesores» al final. La web ya numera sola con `ep_numero`; dejarla en el título la repetía. **No se toca** «Salmo 23», «Día 3» ni «Novena…» (ahí el número es parte del nombre) ni un título que quedaría vacío. Si el feed no trae `<itunes:episode>`, el número que llevaba el título se guarda como `ep_numero`. Si hay que corregir un título, se corrige en Spotify.

⚠️ El importador escribe con `update_field()` **por clave de campo** (no por nombre), para que ACF guarde también la referencia.

### 3.5 CPT de las novenas de días

Cada novena de días tiene un tipo de contenido propio (`novena_<tema>`, público, sin archivo) y un prefijo de tres letras para sus casillas: `nes_` (Espíritu Santo), `nsc_` (Sagrados Corazones), `nin_` (Inmaculada). Casilla: `<prefijo>_<apartado>_<campo>`; el número del día, `<prefijo>_dia`. **Convención completa, fichas y casillas propuestas** en `SISTEMAS_ACF.md` (ficha de Oraciones y novenas). Solo `novena_inmaculada` y `nin_dia` están creadas (☑); las demás son propuesta hasta sellar sus fichas.

### 3.6 CPT de vídeos de YouTube (`cancion`, `viacrucis`, `video_seminario`) y sus taxonomías
Una ficha por vídeo, alimentada por el importador de vídeos (`apps/v2/tt-video-importador.php`, **v1.3**, 2 diciembre 2026). La v1.0 se probó en Local el 6 de noviembre; la v1.3 también ha funcionado en Local. Esquema, decisiones y resultados de las pruebas en `02-metodologia/investigaciones/TIRITAITO_MUSIC_WEB_NUEVA.md` Secciones 5, 6, 6.8 y 17, y ficha resumida en `SISTEMAS_ACF.md` (ficha de vídeos); aquí solo los nombres.

- **Tipos:** `cancion` (público, con página propia compartible) · `viacrucis` · `video_seminario` (los vídeos de seminarios; **no** confundir con `seminario`, que son las 6 fichas de tipo de seminario y no lo toca el importador). **Taxonomías:** `categoria_musica` · `categoria_viacrucis` · `categoria_seminario` (el tipo de cada vídeo de seminario; lo asigna el snippet `apps/v2/tt-sem-tipo-automatico.php`, no el importador). «Todas» **no** es categoría: su papel lo hace la pestaña «All» de Avada.
- **Grupo de casillas «TT — Vídeo YouTube»** (asignado a todos los tipos de vídeo): `vid_video_id`, `vid_youtube_url` (Texto), `vid_miniatura_url` (URL), `vid_fecha_video` (Texto `AAAA-MM-DD`), `vid_comprobado` (Texto, fecha y hora en UTC), `vid_hash`; opcionales: `vid_kids`, `vid_titulo_yt` (título original de YouTube; **obligatoria en Seminarios**, porque el snippet de tipos busca el tipo ahí), `vid_autora` (la hermana que canta, en Música; si un título de otra área de título limpio la trae, también se guarda ahí), `sem_anio`, `sem_mes`, `vcr_numero`.
- **Título de la ficha (desde la v1.3):** el título va **solo con su nombre**. En las áreas de título limpio —**Música, Vía Crucis y Lenguas**— se quitan «Tiritaito», «Tiritaito Music» y «Ejército de Intercesores» (al principio o al final) y la autora («Hna.», «Hno.», «Hermana», «Hermano» y lo que sigue); la autora va aparte en `vid_autora`. Se conserva lo que no es marca, por ejemplo «(XIII)» en el Vía Crucis. En **Seminarios**, solo «Mes Año» (si el mes y el año salen del texto del vídeo; si no, se deja el de YouTube y se avisa). Un caso dudoso nunca deja el título vacío: se queda el de YouTube. La lista de áreas de título limpio sale de `tt_vid_areas_titulo_limpio()` (filtro `tt_vid_areas_titulo_limpio`); **Lenguas** funciona en cuanto se cree su fila con área = `lenguas` (en minúscula). Si hay que corregir un título, se corrige en YouTube.
- **Orden:** nativo, en `menu_order` (Avada ordena por *Menu Order*, ascendente); no hay casilla de orden. El orden de Vía Crucis lee el número del título **original** de YouTube, no el limpio.
- **Privados del importador:** `_tt_vid_area`, `_tt_vid_playlists`, `_tt_vid_retirada`, `_tt_vid_vaciada` (en las fichas) y `_tt_vid_playlist` (en cada categoría: ID de la playlist que la alimenta). Ajustes y registro en `wp_options`: `tt_video_importador_filas`, `tt_video_importador_log`.
- **Regla de los 30 días de YouTube:** los datos de la API solo se guardan 30 días sin refrescar. El importador refresca a diario, vacía las retiradas a los 25 días y avisa a los 10 (amarillo) y 20 (rojo).
- **Endpoint del semáforo:** `GET /tiritaito/v1/videos/estado` (token `X-TT-Token`).

⚠️ Igual que en el podcast, el importador escribe con `update_field()` **por clave de campo**.

### 3.7 Archivos estáticos que leen los scripts de Avada

No son datos de ACF ni de `wp_options`: viven en `wp-content/uploads/` y viajan con `wp-content` en el lanzamiento.

| Pieza | Ruta | Detalle |
|---|---|---|
| Habla por la palabra | `/wp-content/uploads/citas/citas-biblicas-cee.json` | 500 citas (ids 1 a 500). El `id` ya es opcional: si falta, el script usa la posición en el archivo. El script (`tt-habla-js`, en un Code Block) lee la ruta de la constante `RUTA_JSON`: **cambiarla en producción**. Sin comprobar: la licencia y el crédito del texto («cee») |
| Elige tu santo | `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp` | 82 imágenes con numeración correlativa sin saltos; el script lleva `TOTAL = 82`. Para añadir santos: numerar sin saltos y cambiar `TOTAL` |

Ambos scripts deben excluirse de minificar, combinar, aplazar y retrasar JavaScript en LiteSpeed (`AVADA_BASE.md` §6.4); queda por añadir `tt-habla-js` a esa lista.

---

## 4. ENDPOINTS REST COMPLETOS

✅ **Confirmado contra el snippet PHP real y completo (`apps/v2/snippet-tt-creators-endpoint-central.php`, 26 julio 2026)** — ya no es una tabla reconstruida por evidencia indirecta del HTML.

*Las rutas se escriben sin prefijo de WordPress: en la web nueva cuelgan de `/wp-json/` (raíz); en la web vieja, de `/blog/wp-json/`.*

| Método | Ruta | Auth | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/datos` | Pública | Lee Devocional (ACF Options Page) + resto de wp_options (modo híbrido, ver Sección 3) |
| POST | `/tiritaito/v1/datos` | `X-TT-Token` | Guarda Devocional (ACF) + resto de wp_options (modo híbrido) |
| POST | `/tiritaito/v1/subir` | `X-TT-Token` | Sube archivo a la Biblioteca de Medios — ⚠️ sin validación de tipo MIME ni tamaño máximo en el propio endpoint (ver aviso más abajo) |
| GET | `/tiritaito/v1/medios` | `X-TT-Token` | Lista Biblioteca de Medios — a diferencia de `/datos`, esta ruta pide token incluso para leer |
| DELETE | `/tiritaito/v1/medio/{id}` | `X-TT-Token` | Elimina archivo permanente |
| GET | `/tiritaito/v1/novedades` | Pública (con o sin token) | Sin token: solo las publicadas. Con `X-TT-Token`: publicadas y ocultas. Incluye `categoria` y `molde` |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Opciones de molde y categoría leídas de ACF, y `molde_defecto` |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea una novedad — el `id` lo asigna el servidor |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita una novedad. `molde`, `categoria` y `activo` solo se tocan si se mandan; los demás campos, si no se mandan, se borran |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Elimina una novedad |
GET:  Lee Devocional (ACF Options Page) + «Dios te habla» (casillas de la página de Inicio) + resto de wp_options (modo híbrido, ver Sección 3)
POST: Guarda Devocional (ACF) + «Dios te habla» (página de Inicio, por clave de campo; 400/500 si no es válido) + resto de wp_options (modo híbrido)

⚠️ **Confirmado que ya NO existen en el backend actual (26 julio 2026):** las rutas
`/tiritaito/v1/entradas` y `/tiritaito/v1/entrada/{id}` (gestión de posts normales desde la
app) y todo el subsistema `biblioteca/v1/*` (subida/importación de portadas de libros, con
su propio `BIBLIOTECA_TOKEN`) — ambos presentes en una versión anterior del snippet, pero
ausentes en el que está realmente activo hoy. 🔲 No confirmado si es una eliminación
deliberada o si esas piezas simplemente no se han reconstruido todavía tras la pérdida del
Local del 26 de julio — preguntar a Hno A antes de asumir cualquiera de las dos.

---

## 5. IDENTIDAD VISUAL — Variables CSS

```css
:root {
  /* Marca */
  --tt-red:      #BF4646;   /* acento, botones, alegría cristiana */
  --tt-red-d:    #A33B3B;   /* hover/active */
  --tt-red-bg:   #FDF2F2;   /* fondos sutiles */

  /* Escala grises iOS */
  --tt-txt:      #1d1d1f;   /* texto principal */
  --tt-txt2:     #3a3a3c;
  --tt-txt3:     #6e6e73;
  --tt-txt4:     #86868b;   /* placeholders, labels */
  --tt-sep:      #c7c7cc;   /* separadores */

  /* Superficies — NUNCA modo oscuro */
  --tt-bg:       #FFFFFF;   /* fondo = identidad de marca */
  --tt-surf:     #FFFFFF;
  --tt-surf2:    #F5F5F7;
  --tt-surf3:    #EBEBF0;

  /* Estados */
  --tt-green:    #34C759;
  --tt-green-bg: #F0FAF4;
  --tt-orange:   #FF9500;
  --tt-alert:    #FF3B30;

  /* Geometría — 25px es la firma visual Tiritaito */
  --tt-r:        25px;      /* cards, botones, containers */
  --tt-r-sm:     14px;      /* inputs, items secundarios */
  --tt-r-xs:     8px;       /* badges, iconos pequeños */
  --tt-sh:       0 2px 16px rgba(0,0,0,.07);
  --tt-sh-md:    0 4px 28px rgba(0,0,0,.10);

  /* Layout PWA */
  --tt-nav:      68px;
  --tt-sab:      env(safe-area-inset-bottom, 0px);
  --tt-sat:      env(safe-area-inset-top, 0px);
}
```

✅ **Resuelto el 24 septiembre 2026:** dentro de Avada (web nueva) la norma de radio es **`--tt-r-web: 15px`** (definida al principio de `avada-custom-css.css`; ver `AVADA_BASE.md` §4, fila «Radios»). No es un cuarto token de los de arriba: `25px / 14px / 8px` (`--tt-r`, `--tt-r-sm`, `--tt-r-xs`) siguen siendo los de la web vieja, los snippets ya construidos y la app. El `10px` de Toggles y Forms está pendiente de alinearse a 15 px (aplicación sin verificar a 14 nov 2026).

⚠️ **Aviso del 28 nov 2026 (`AVADA_BASE.md` §6.3):** en la v022 del CSS maestro las variables propias aparecen escritas con un solo guion (`-tt-r-web`) en vez de dos (`--tt-r-web`); si se confirma en el inspector, es una corrección de Proyecto 11. La versión vigente del CSS maestro es la **v024** (confirmada el 2 dic 2026): comprobar si el defecto sigue en ella.

---

## 6. TIPOGRAFÍA

Hay dos sistemas, según dónde viva la pieza:

| Uso | Web vieja, snippets y app | Web nueva en Avada |
|---|---|---|
| Títulos | **"Yeah! Papa"** | **Yeah Papa** (sets Headings y Subheadings) |
| Texto | **"Helvetica Neue"** (sistema iOS, sin descarga) | **Poppins** (sets Lead, Body, Medium y Small), subida como fuente propia en Custom Fonts, igual que Yeah Papa. Decisión de Carlitos, 23 octubre 2026 |

✅ **En Avada** el tipo de letra y su tamaño se deciden en el global (6 sets de Global Typography, H1-H6 y Body) y los elementos heredan; el tamaño es fluido (`clamp`). **Valores, reglas, procedimiento de configuración y problemas abiertos: `AVADA_BASE.md` §5** (única fuente; no se copian aquí). **Fuera de Avada** (snippets y app) sigue valiendo lo de abajo.

```css
@font-face {
  font-family: 'Yeah Papa';
  src: url('https://www.tiritaito.com/blog/wp-content/uploads/2026/04/YeahPapa.woff2') format('woff2');
  font-display: swap;
}
body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
h1,h2,h3,h4 { font-family: 'Yeah Papa', 'Helvetica Neue', sans-serif; font-weight: normal; }
```

Jerarquía en snippets y app: `.tt-h1` 32px / `.tt-h2` 24px / `.tt-h3` 20px / `.tt-body` 15px / `.tt-caption` 12px / `.tt-label` 11px uppercase

✅ **Calibración de tamaño, confirmada de forma independiente 3 veces:** "Yeah Papa" necesita un tamaño en `px` notablemente mayor que una tipografía de palo seco estándar para lograr el mismo peso visual — la fuente "ocupa menos" espacio dentro de su misma caja de diseño. No es un defecto ni un error de configuración: hay que tenerlo en cuenta al calibrar cualquier título nuevo. Ejemplo real en Avada: el título de Toggles pasó de 16 px fijos a una escala fluida de 22 → 30 px (set Subheadings).

---

## 7. CONVENCIONES DE MÓDULOS (Code Snippets)

| Regla | Valor |
|---|---|
| Tipo de snippet | HTML (con `<style>` + `<script>` juntos) — Code Snippets free no separa JS/CSS |
| Prefijo clases | `tt-` + BEM → `tt-modulo__elemento--modificador` |
| Variables CSS | Siempre `var(--tt-*)`, nunca hex sueltos |
| Breakpoints | `1024px` / `768px` / `480px` |
| Aislamiento | Los módulos NUNCA redefinen variables del Global ni tocan elementos genéricos |

### Patrón JS obligatorio

```javascript
// Condicional de existencia FUERA de ttReady
if (document.getElementById('mi-modulo-root')) {
  // Toda la lógica DENTRO de ttReady (o DOMContentLoaded si ttReady no está disponible)
  function initMiModulo() {
    (function() {
      'use strict';
      // IIFE — lógica del módulo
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

## 8. TRAMPAS TÉCNICAS CONOCIDAS

| Trampa | Descripción |
|---|---|
| `has_shortcode()` + Avada | Falso negativo — Avada codifica en Base64. CSS de módulos → `wp_head` siempre, incondicionalmente |
| `fetch` vs XHR en subidas | `fetch` no expone `upload.progress` — usar XHR para barras de progreso |
| FormData + Content-Type | No añadir `Content-Type: application/json` si el body es FormData — lo rompe |
| `type=module` race condition | Conectar PIN desde dentro del módulo, no con `onclick` en HTML |
| Snippets PHP duplicados | Dos snippets con mismo nombre de función → fatal "Cannot redeclare" |
| Code Snippets: HTML≠JS | JS en snippets tipo HTML (footer), nunca tipo PHP |
| Editar `post_content` Avada | Base64 serializado — sobrescribirlo desde fuera rompe el diseño |
| `admin-ajax.php` | Bloqueado por Raiola para usuarios públicos — usar REST API |
| `sessionStorage` vs `localStorage` para PIN | `sessionStorage` — debe expirar al cerrar pestaña |
| `TT_WRITE_TOKEN` expuesto en el HTML | El token vive hardcodeado en el HTML de la app (riesgo operativo, no de frontend público) — si se compromete, redistribuir el HTML es la mitigación actual, no hay rotación automática |
| ACF Options Page + `update_option()` | Escribir un campo de la Options Page con `update_option()` en vez de `update_field()` lo deja invisible para Avada Dynamic Content — ACF lo guarda con el prefijo `options_` por delante del nombre, no con el nombre plano. Confirmado en el piloto de Novedades (23 julio 2026) |
| Sin límite de peticiones en el backend actual (26 julio 2026) | El snippet reconstruido tras la pérdida del Local no tiene rate limiting — el PHP anterior sí lo tenía (60 peticiones/hora por IP con el token de escritura). No confirmado si es una omisión temporal o una decisión — preguntar a Hno A antes de asumir que es definitivo |
| Subida de archivos sin validar tipo ni tamaño (26 julio 2026) | `tt_subir_archivo()` llama directo a `media_handle_upload()` sin comprobar el tipo MIME real ni un tamaño máximo — el PHP anterior sí validaba ambos antes de subir. Mismo aviso: confirmar con Hno A si es intencional |
| Confundir "Slideshows" con "Post Slider" en Avada (11 agosto 2026) | Slideshows (Avada → Options) solo controla varias imágenes DENTRO de una misma entrada. Para rotar entre entradas distintas (ej. los santos de Hombres de Dios) hace falta un elemento del Builder — y Post Slider **no lee CPT** (solo categorías estándar): para un CPT, Post Cards. Confusión ya cometida y corregida dos veces durante la ronda de Global Options. Ver `AVADA_ELEMENTOS_Y_PATRONES.md` §2.3 |
| Atributo `seasons` de `[tt_podcast]` con comillas mal anidadas (16 septiembre 2026) | Debe ser JSON válido con comillas dobles por dentro y comillas simples envolviendo todo el atributo (`seasons='{"1":"Nombre"}'`). Comillas simples anidadas rompen el parseo de WordPress **en silencio** — no da error, el mapa de temporadas llega vacío y los nombres no se aplican. Verificado ejecutando `shortcode_parse_atts()` real de WordPress contra el string (solo web vieja, V1) |
| `update_field()` por nombre en entradas nuevas (10 octubre 2026) | Sin una referencia previa, ACF no localiza el campo: usar la clave del campo (`field_…`) |
| ACF Relationship / Objeto de entrada como *Button URL* (9 octubre 2026) | No devuelve una dirección: el botón no lleva a ningún sitio. Usar una casilla de URL escrita por el importador |
| No hay «Post Content» en el contenido dinámico (9 octubre 2026) | Usar una casilla de tipo Editor con el texto completo (`ep_texto`) |
| Renombrar la entrada de un canal duplicaba sus episodios (10 octubre 2026) | Pasaba si la identidad del canal dependía de su slug. El importador v1.1 usa el ID de la entrada (`_tt_pod_canal`, `_tt_pod_term`) |
| **Error 153 de YouTube** («Video player configuration error») (30 octubre 2026) | El reproductor exige que la petición identifique a la web con la cabecera `Referer` (historial de la IFrame Player API, 9 julio 2025). No suprimirla con un `Referrer-Policy` estricto de servidor o plugin de seguridad; usar `strict-origin-when-cross-origin` en el iframe o en la página. Prueba A2: sin `Referrer-Policy` en Local ni en producción, no apareció el 153 |
| Regla de los 30 días de la API de YouTube (30 octubre 2026) | Los datos pedidos a la API sin login solo pueden guardarse 30 días naturales sin refrescarlos o borrarlos. Un importador parado más de 30 días, o fichas retiradas que nadie refresca, la incumplen. El importador de vídeos refresca a diario, vacía a los 25 días y avisa a 10 y 20 |
| Una playlist **privada** no la lee una clave de API (30 octubre 2026) | La fila saldrá en error («privada o no se puede leer»); nunca retira fichas por ello |
| `is_singular( array() )` es verdadero en cualquier página (30 octubre 2026) | Con un array vacío WordPress no filtra: comprobar que la lista de tipos no está vacía antes de usarlo (el importador de vídeos lo hace) |
| El Avada Slider (Avada → Sliders) no es dinámico (2 diciembre 2026) | Cada slide es una entrada con campos fijos y la imagen sale de la imagen destacada; no tiene contenido dinámico, así que no se conecta a ACF ni a un CPT. Para un carrusel dinámico: Post Cards en layout Carousel |
| Tarjetas de Post Cards vacías en la web pública sin causa clara (2 diciembre 2026) | Pasó al montar el hero: el molde salía vacío en la web pública y se arregló sin saber qué lo resolvió (hipótesis: nombre de las casillas, «ACF Text» frente a «Custom Field», entradas sin guardar). Si reaparece, comprobar en este orden: nombre exacto de la casilla, tipo de contenido dinámico, entrada guardada y publicada |
| Título con numeración o marca copiado tal cual del feed o de YouTube (2 diciembre 2026) | Repetía el número que ya pinta la web («1. Génesis» + `ep_numero`) y mostraba «Tiritaito Music» o la autora en la tarjeta. Resuelto en el importador de vídeos v1.3 y el del podcast v1.2: el título se limpia al importar y el original se conserva (`vid_titulo_yt`). Un título solo se corrige en su origen (YouTube o Spotify); editarlo a mano en WordPress se pierde en la siguiente sincronización que cambie la ficha. «Salmo N» no se toca: el snippet del Salmo del día busca el episodio por ese título |

*Eliminada la fila "Application Password con espacios" — ya no aplica desde que se descartó ese patrón de autenticación.*

---

## 9. CHECKLIST NUEVO COMPONENTE

- [ ] `border-radius: var(--tt-r)` en cards y botones de snippets y app; dentro de Avada, `--tt-r-web` (15 px) — ver nota de la Sección 5
- [ ] Fondo `var(--tt-bg)` — blanco puro, sin modo oscuro
- [ ] Títulos en 'Yeah Papa' (calibrar el tamaño en `px` más alto de lo que parece necesario a simple vista, ver Sección 6); cuerpo en 'Helvetica Neue' en snippets y app, Poppins en Avada (`AVADA_BASE.md` §5)
- [ ] Colores siempre vía `var(--tt-*)`, nunca hex sueltos
- [ ] Breakpoints en 1024 / 768 / 480px
- [ ] JS en IIFE, condicional fuera, lógica dentro
- [ ] Mensajes de error en lenguaje humano (no códigos HTTP)
- [ ] Barra de progreso visible en subidas de archivo
- [ ] Si el componente lee/escribe contenido dinámico: ¿va en ACF (Options Page o CPT) o en `wp_options`? Ver Sección 3 antes de decidir, y siempre `update_field()` si es ACF
- [ ] Si el componente se puede resolver con un elemento nativo de Avada: consultar `AVADA_ELEMENTOS_Y_PATRONES.md` antes de escribir código nuevo (árbol de decisión en su Sección 1; principio de mínimo código en `AVADA_BASE.md` §1)
- [ ] Si el contenido llega de un feed externo y se repite: ¿entra por el importador (tipo propio + relación)? Ver `SISTEMAS_ACF.md` (podcast). Si son los días de una novena: ver `SISTEMAS_ACF.md` (Oraciones y novenas)
- [ ] Si el contenido es una lista de vídeos de una playlist de YouTube: ¿una fila nueva en el importador de vídeos? Ver Sección 3.6
- [ ] Si una tarjeta o ficha importada muestra un número o una marca repetidos en el título: no se arregla en Avada, se corrige la limpieza del importador (Secciones 3.4 y 3.6)

---

## 10. NOTAS SOBRE EL REPRODUCTOR DE PODCAST

El reproductor `TT Podcast` (`.pp-*`, `[tt_podcast]`) es solo de la **web vieja (V1)**: usa prefijo `.pp-*` y hex directo, es anterior al estándar `tt-` / `var(--tt-*)` y es deuda técnica; no se migra. La web nueva usa el elemento Audio de Avada y el sistema descrito en `SISTEMAS_ACF.md` (ficha del podcast).

`has_shortcode()` falla con Avada. El CSS del podcast se inyecta con `wp_head` unconditional (priority 5) como workaround documentado.

---

*Para la mayor gloria de Dios · tiritaito.com*
