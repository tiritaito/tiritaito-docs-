# TIRITAITO.COM — Contexto maestro
**Datos, rutas y normas de código de la web publicada**
*Actualizado el 30 de diciembre de 2026: App Creators **v2-18** (Papa León: fecha en los apartados y sección «Intención del mes»). Rendimiento: estado del 18 de diciembre (LiteSpeed Cache, Critical CSS y ajustes de Avada)*
*Leer con: `04_ENTORNO_LOCAL.md` (copia de Local) · `TIRITAITO_FOR_CREATORS_VERSIONS.md` (app) · `AVADA_BASE.md` §5 (tipografía) · `RENDIMIENTO_Y_CACHE.md` (guía de caché y Critical CSS; documento nuevo propuesto en `03-guias-practicas/`)*

**Marcas:** ✅ confirmado · ⚠️ deducido, conviene comprobarlo · 🔲 sin saber o sin confirmar.

---

## 1. Stack

| Componente | Detalle |
|---|---|
| Hosting | Raiola Networks (cPanel). Carlitos **sí tiene acceso a cPanel** (✅ 18 dic; documentos anteriores decían lo contrario por error) |
| WordPress | En la **raíz** de `www.tiritaito.com` |
| Avada | ✅ **7.17.3** (Avada Classic). Antes del lanzamiento y en la documentación vieja constaba la 7.16.4. 🔲 Quién la actualizó y cuándo |
| PHP | 8.4, fijado en el `.htaccess` |
| Código | Code Snippets (gratuito): PHP y HTML |
| Caché | ✅ **LiteSpeed Cache 7.9.5, instalado y activo** (desde el 16 dic). Detalle en §1.1. *(El plugin no estaba instalado el 12 dic; ya lo está.)* |
| Critical CSS | ✅ Activo en toda la web (17-18 dic). Detalle en §1.2 |
| Tareas programadas | WP-Cron. Se quitó `DISABLE_WP_CRON` del `wp-config` (según Carlitos). El cron de cPanel se aplazó: solo se retoma si el salmo o las lecturas no cambian solos tras medianoche. 🔲 Comprobar que las tareas se ejecutan |
| Plugins | ACF Pro y **FileBird Pro** (con la licencia de Avada) · **The Events Calendar** (gratuito, también con la licencia de Avada) · **LiteSpeed Cache** · Limit Login · Jetpack (se ve en el panel) · 🔲 sin confirmar WPMobile.app y Adapta RGPD |
| Clave de YouTube | `TT_YT_API_KEY` en `wp-config.php` |
| Web vieja | Retirada; `/blog` da 404 |

**Avada:** el contenido de los Code Blocks se guarda codificado («Disable Code Block Encoding» sin marcar). No escribir en `post_content` desde fuera. Los datos dinámicos van a ACF, `wp_options` o la Biblioteca de Medios.

**Documentación de Avada:** la de nuestra versión está en `classic.avada.com`. `avada.com` describe **Avada One**, que es otro producto y que no usamos.

⚠️ Según se anotó antes del lanzamiento, Raiola bloquea `/wp-admin/` (y `admin-ajax.php`) a quien no ha entrado: usar la API REST o shortcodes. 🔲 Confirmar en la web nueva.

### 1.1 Caché de páginas (LiteSpeed Cache 7.9.5)

*La caché guarda una copia ya montada de cada página para servirla más rápido. «Purgar» es tirar esas copias para que se rehagan con lo último.*

| Ajuste | Valor (16 dic, salvo lo indicado) |
|---|---|
| Caché de páginas | Activada, **1 hora** (TTL 3600) |
| Usuarios con sesión | Sin caché (no se les sirve copia) |
| REST API (`/wp-json/`) | Sin caché |
| Móvil | Caché propia para móviles, **activada el 18 dic** (✅ funciona). Escribe en el `.htaccess` |
| Excluidas de la caché | `/conecta-cada-dia/` y `/wp-json/tiritaito/` |
| Resto de funciones de LiteSpeed | Apagadas (en especial, **no activar la optimización de CSS/JS de LiteSpeed**: choca con la de Avada) |
| Protección de la API | Snippet `tt-cache-api.php` (impide que las rutas `/wp-json/tiritaito/` se guarden en caché) |
| Purga automática | A las **00:30** se purgan `/` y `/conecta-cada-dia/`; además, lo publicado desde la app se ve al instante (✅ probado) |
| Ajustes exportados | Sí, **fuera del repositorio** |

✅ Verificado el 16 dic: `/medios` sin clave da 401; `/datos` no entra en caché; lo publicado desde la app aparece al instante.

**Marcha atrás:** LiteSpeed → Caja de herramientas → Debug → «Disable All Features», o desactivar el plugin. Para la caché móvil: ponerla en Off (y comprobar el `.htaccess`).

**Páginas en caché 1 hora:** todo lo que dependa de la fecha o del azar en esas páginas se calcula **en el navegador**, no en el servidor.

⚠️ El código que llama a `litespeed_purge_all` (la app, al publicar) ahora **sí tiene efecto**, porque el plugin existe.

### 1.2 Critical CSS (Avada)

*Critical CSS es una «foto» de los estilos mínimos para pintar la parte de arriba de cada página. Se pinta antes y la página parece cargar más rápido.*

- ✅ Activado el 17 dic (Avada → Options → Performance → Dynamic CSS & JS). Generado primero para Inicio, Conecta y 18 páginas; el 18 dic se aplicó en toda la web (páginas y tipos de contenido), «sin fallos» según Carlitos.
- 🔲 **Episodio y Temporada:** regenerar cuando Hno A termine su arreglo de la página del episodio.
- **Regenerar** es sacar la foto otra vez: Avada → Maintenance → Critical CSS → *Regenerate* → LiteSpeed «Purgar todo» → mirar en ventana privada y móvil. Se trabaja **como si Avada no regenerara sola al guardar** (decisión de Carlitos); regenerar de más no hace daño.
- **No regenerar** al cambiar contenido: textos, enlaces, audios, contenido del día o fotos.
- **Regenerar esa página o ese tipo:** al cambiar la estructura o el aspecto de la parte de arriba, el *Layout* de un tipo, o la imagen principal de arriba si lleva Skip Lazy Loading.
- **Regenerar todas:** al tocar cabecera, menú, pie, colores, letras, botones, CSS general o al actualizar Avada.
- **Marcha atrás:** borrar lo generado (Acciones en lote) o ponerlo en Off, y purgar LiteSpeed.
- Guía completa para el equipo: `RENDIMIENTO_Y_CACHE.md`.

### 1.3 Ajustes de rendimiento de Avada (resumen)

| Qué | Valor | Fecha |
|---|---|---|
| Tamaños de imagen marcados (9) | Quitados | 15-16 dic |
| Umbral de imagen grande | De 2560 a **1920** px | 15-16 dic |
| Block Styles | Off | 16 dic |
| Preload Key Fonts | Ninguna (Yeah Papa y Poppins son archivos propios; la precarga de letras se haría desde «Space before `</head>`», 🔲 sin confirmar que se aplicó) | 16 dic |
| Límite de revisiones | 10 | 16 dic |
| Google Maps, Avada Slider y FAQs | Off | 16 dic |
| Forms, Off-Canvas, Studio | Se quedan | 16 dic |
| Video Preloading | De Auto a **None** (global). Afecta a cualquier vídeo propio: al pulsar play puede tardar algo más y no se ve la duración hasta entonces | 16-17 dic |
| jQuery en el pie | Se deja | 16 dic |

El valor real de cada ajuste manda en el export saneado (`AVADA_BASE.md` §2.4). **Performance Wizard: no se usa** (nunca su paso «Elements») ni «Run Element Scan». Detalle por ajuste en `AVADA_BASE.md`.

### 1.4 Resultados medidos (PageSpeed, móvil, laboratorio, una pasada, ruido de unos ±7)

| Página | 16 dic (partida) | Después | Lo principal se ve en |
|---|---|---|---|
| Inicio | 81 | **88** con Critical CSS | 4,5 s → 3,7 s |
| Conecta | 50 | 85 con los arreglos de Hno A; **91** con Critical CSS | 4,7 s → 2,6 s → 1,5 s |
| Seminarios | 84 | sin medir | 3,8 s |
| Episodio (Charlas de la Biblia, Moisés) | 81 | sin tocar; saltos (CLS) 0,121 | 4,1 s |
| Novena Espíritu Santo | 85 | sin medir | 3,8 s |

En ordenador: Inicio 99 y Conecta 91 (saltos 0,042). Los datos de usuarios reales de PageSpeed resumen 28 días: el efecto completo se verá **hacia el 14 de enero de 2027**. El «Speed Index» de Conecta sigue alto (≈ 8,6 s) y no está explicado.

---

## 2. Infraestructura

```
Web:              https://www.tiritaito.com/
REST de WP:       https://www.tiritaito.com/wp-json/wp/v2/
Endpoint propio:  https://www.tiritaito.com/wp-json/tiritaito/v1/
App:              https://www.tiritaito.com/Creators/
Entrada:          clave TT_WRITE_TOKEN en la cabecera X-TT-Token
```

- 🔲 **Ruta de la app:** los documentos dicen `/Creators/` (con C mayúscula); en algún sitio aparece `/creators/`. Comprobar la real en cPanel (`public_html`) y unificar.
- La clave y el PUK están en el snippet del endpoint central, en **dos constantes** (`TT_WRITE_TOKEN` y `TT_PUK`). La app **no lleva la clave dentro**: la escribe cada editor.
- **En el repositorio las dos constantes llevan un valor de relleno; en el snippet activo, los reales.** Es la única diferencia permitida. Si una vale el relleno (o está vacía), esa función queda desactivada: sin clave, el endpoint rechaza todo.
- **Límite de intentos:** 10 claves incorrectas en una hora desde la misma IP bloquean esa IP 24 horas (HTTP 429). `POST /desbloquear` con el PUK lo levanta. Detalle en `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.3.
- **Caché y API:** las rutas `/wp-json/tiritaito/` no se guardan nunca en caché (excluidas en LiteSpeed y protegidas por el snippet `tt-cache-api.php`). No tocar sin avisar.
- No se usa Application Password.
- 🔲 No se sabe si el usuario antiguo `makecom` hace falta en la web nueva.
- Subidas con barra de progreso: usar `XMLHttpRequest` (`fetch` no informa del avance) y no poner `Content-Type` a un `FormData`.
- Archivos que sube la app: imágenes de **1920 px de ancho como máximo** y vídeos ligeros (el MP4 de Lenguas pesaba 23 MB y era el 96 % del peso de Conecta).
- El código real de la app está en `apps/V2/Creators/` y el del PHP en `apps/V2/PHP/`.

⚠️ **Direcciones antiguas:** la carpeta `blog` se borró. Cualquier código que apunte a `/blog/wp-content/…` (por ejemplo, el logo o la fuente Yeah Papa en snippets, la app u otras PWAs) **probablemente ya no carga**. 🔲 Buscar `/blog/` en el código y sustituirlo.

⚠️ **`.htaccess` y `wp-config.php`:** no escribir en ellos desde código o snippets, ni proponer ajustes que lo hagan, sin **copia previa** del archivo (cPanel → Administrador de archivos) y sin decir cómo restaurarlo. Ajustes de LiteSpeed como la caché móvil, la caché del navegador o la compresión Gzip escriben en el `.htaccess`.

---

## 3. Mapa de datos

### 3.1 Options Page «Devocional — Contenido Diario»

| Casilla | Tipo | Clave en la API |
|---|---|---|
| `virgen` | Texto largo | `tt_virgen` |
| `virgen_fecha` | Fecha, obligatoria | `tt_virgen_fecha` |
| `brisa` | Texto largo | `tt_brisa` |
| `brisa_autor` | Texto | `tt_brisa_autor` |
| `homilia_audio` | URL | `tt_homilia_audio` |
| `homilia_texto` | Texto largo, sin fecha | `tt_homilia_texto` |
| `lenguas_url` | URL | `tt_lenguas_url` |
| `imagen_cabecera` | **Imagen** de ACF (guarda el número del archivo) | `tt_imagen_cabecera` |
| `imagen_misa` | Texto (URL) | `tt_imagen_misa` |
| `imagen_brisa` | Texto (URL) | `tt_imagen_brisa` |
| `imagen_virgen` | Texto (URL) | `tt_imagen_virgen` |
| `intro_lenguas` | Área de texto | `tt_intro_lenguas` |

La casilla no lleva `tt_`; la API sí. **Escribir siempre con `update_field()`**: con `update_option()` Avada no lo ve. Las cinco últimas casillas se escriben por su **clave de campo** (`field_…`), buscada por nombre.

⚠️ **Imagen de Brisa:** en Conecta la imagen principal de arriba (`brisa.webp`, el elemento más grande que se pinta, «LCP») lleva *Skip Lazy Loading* y *Fetch Priority: High*. Si la app cambia esa imagen, hay que **regenerar Critical CSS de Conecta** (§1.2).

### 3.1b «Dios te habla» (página de Inicio)

Grupo «Dios te habla — Hoy»: `dgh_tipo` (`tip`/`promesa`), `dgh_imagen` (URL en texto), `dgh_fecha` (`AAAA-MM-DD`). Claves `tt_dgh_tipo`, `tt_dgh_imagen`, `tt_dgh_fecha`. Reglas en `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.2.

### 3.2 `wp_options` que siguen

| Clave | Uso |
|---|---|
| `tt_docx_lectura_url` | Lecturas |
| `tt_youtube_json_url` | Música (transitoria) |
| `tt_seminarios_json_url` | Seminarios (transitoria) |
| `tt_viacrucis_json_url` | Vía Crucis (transitoria) |
| `tt_fiesta_dias` | Fiestas (estructura sin confirmar) |

No tocarlas: lo decide el Proyecto 3.

**Opciones internas del endpoint central** (no se tocan a mano): `tt_limpieza_log` (registro de la limpieza de archivos), `tt_novedades_orden_ok` (marca de la numeración inicial de las novedades) y transitorios `tt_kf_`, `tt_kb_`, `tt_pf_`, `tt_pb_` (contadores del límite de intentos).

### 3.3 `novedad_hero`

Creado en ACF Pro. Casillas: `nvh_imagen_url`, `nvh_titulo`, `nvh_texto`, `nvh_enlace`, `nvh_boton` y **la imagen interior** (campo Imagen de ACF, se detecta por su tipo). El orden es **manual** (`menu_order`); oculto = borrador. Detalle en `SISTEMAS_ACF.md` §2.

⚠️ En Inicio, el elemento principal de arriba es el fondo de la Columna del bloque «Adviento» (una novedad editable desde la app). Decide Hno A si se marca su imagen (§8).

### 3.4 Podcast

Tipos `episodio` y `temporada`, taxonomía `canal`. Importador v1.2.
- Episodio: `ep_guid`, `ep_audio_url`, `ep_youtube_url`, `ep_imagen_url`, `ep_duracion`, `ep_numero`, `ep_temporada`, `ep_temporada_ref`, `ep_temporada_url`, `ep_texto`, `ep_hash`.
- Temporada: `tmp_numero`, `tmp_canal`, `tmp_canal_url`, `tmp_canal_nombre`, `tmp_episodios`, `tmp_descripcion`.
- Canal: `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios` (santos) o `pod_feed`, `pod_caratula`, `pod_temporadas`, `pod_episodios`.
- Privados: `_tt_pod_clave`, `_tt_pod_canal`, `_tt_pod_term`, `tt_podcast_importador_log`.

El título se importa sin numeración ni marcas; «Salmo N» no se toca.

### 3.5 Novenas

`novena_<tema>`, prefijos `nes_`, `nsc_`, `nin_`; casilla `<prefijo>_<apartado>_<campo>`. Ver `SISTEMAS_ACF.md` §6.

### 3.6 Vídeos de YouTube

Tipos `cancion`, `viacrucis`, `video_seminario`; categorías `categoria_musica`, `categoria_viacrucis`, `categoria_seminario`. Importador v1.3.
- Casillas: `vid_video_id`, `vid_youtube_url`, `vid_miniatura_url`, `vid_fecha_video`, `vid_comprobado`, `vid_hash`; opcionales `vid_kids`, `vid_titulo_yt`, `vid_autora`, `sem_anio`, `sem_mes`, `vcr_numero`.
- Orden en `menu_order`.
- YouTube solo permite guardar datos 30 días sin refrescar.
- `vid_vistas` (Número, solo `cancion`): visualizaciones totales en YouTube. La escribe `tt-video-vistas.php` v1.0 (diario 05:45), no el importador. Privado: `_tt_vistas_ts`. Registro: opción `tt_vistas_log`.

### 3.7 Archivos que leen los scripts

| Pieza | Ruta |
|---|---|
| Habla por la palabra | `/wp-content/uploads/citas/citas-biblicas-cee.json` (500 citas) |
| Elige tu santo | `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp` |

### 3.8 Seminarios (fichas)

Tipo `seminario` (no confundir con `video_seminario`), 6 fichas publicadas. Grupo «TT — Seminario — Ficha»: `sem_descripcion` (área de texto), `sem_fechas` (editor WYSIWYG), `sem_video1_imagen` y `sem_video2_imagen` (Imagen), `sem_video1_url` y `sem_video2_url` (Texto), `sem_videos_ancla` (Texto). La app edita `sem_fechas` y `sem_descripcion`. Detalle en `SISTEMAS_ACF.md` §7c.

### 3.9 Eventos

The Events Calendar: tipo `tribe_events`, categorías en `tribe_events_cat` («Próximos eventos» y «Seminarios De Vida» a 10 dic). Grupo ACF «TT — Evento — Ficha» con **Tipo**, **Tipo libre**, **Horario** y **Horario libre** (y más casillas que no se han documentado). Las fechas las guarda el plugin (`_EventStartDate`, `_EventEndDate`), en hora de Madrid. Detalle en `SISTEMAS_ACF.md` §7d.

### 3.10 Marcas de archivo (metadatos de la Biblioteca)

`_tt_app` (lo subió la app), `_tt_slot` (casilla donde está), `_tt_politica` (`diaria` o `permanente`), `_tt_borrar_el` (fecha a partir de la cual se puede borrar) y `_tt_intentos`. Los archivos sin `_tt_app` no se tocan nunca. Detalle en `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.4.

### 3.11 Papa León (apartados e intención del mes)

Entrada del tipo `hombres_de_dios` con once casillas:

- Apartados: `hdd_apartado_imagen`, `hdd_apartado_titulo`, `hdd_apartado_fecha`, `hdd_apartado_enlace` y las mismas con sufijo `_2`.
- Intención del mes: `hdd_apartado_imagen_intenciones` (Imagen), `hdd_apartado_texto_intenciones` (Área de texto), `hdd_apartado_urlvideo_intenciones` (URL).

Las tres imágenes son campos **Imagen** de ACF (guardan un número). Las fechas son campos de **Texto**. Constantes del snippet: `TT_PAPA_SLUG` (opcional) y `TT_PAPA_INT_IMAGEN`, `TT_PAPA_INT_TEXTO`, `TT_PAPA_INT_VIDEO`. Las casillas de texto de los apartados se quitaron el 30 dic. Detalle en `SISTEMAS_ACF.md` §7e.

✅ v2-18 funcionando, según el equipo técnico (30 dic). 🔲 Sin detalle de las pruebas ni de iPhone.

---

## 4. Endpoints

Todos bajo `/wp-json/`. **Ninguno se guarda en caché** (§1.1).

| Método | Ruta | Clave | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/datos` | Pública | Devocional, Conecta (más duradero), Dios te habla y `wp_options` |
| POST | `/tiritaito/v1/datos` | `X-TT-Token` | Guarda lo anterior |
| POST | `/tiritaito/v1/desbloquear` | Pública | `{puk}`: levanta el bloqueo de la IP |
| POST | `/tiritaito/v1/subir` | `X-TT-Token` | Sube un archivo (solo tipos permitidos; otro → 415) |
| GET | `/tiritaito/v1/medios` | `X-TT-Token` | Lista la Biblioteca (✅ sin clave da 401) |
| GET | `/tiritaito/v1/usos` | `X-TT-Token` | Todos los archivos y dónde se usan |
| GET | `/tiritaito/v1/usos/{id}` | `X-TT-Token` | Dónde se usa un archivo |
| DELETE | `/tiritaito/v1/medio/{id}` | `X-TT-Token` | Borra un archivo para siempre (los protegidos, no: 403) |
| GET | `/tiritaito/v1/novedades` | Pública | Lista ordenada (con clave, también ocultas) |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Puente temporal |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea (la primera) |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita |
| PUT | `/tiritaito/v1/novedades/orden` | `X-TT-Token` | `{ids}`: orden manual |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Borra |
| GET | `/tiritaito/v1/seminarios` | `X-TT-Token` | Fichas con sus fechas |
| PUT | `/tiritaito/v1/seminarios/{id}` | `X-TT-Token` | Edita fechas y descripción |
| GET | `/tiritaito/v1/papa` | `X-TT-Token` | Apartados e intención del mes de Papa León |
| PUT | `/tiritaito/v1/papa` | `X-TT-Token` | Edita lo que llega (vacío = quita) |
| GET | `/tiritaito/v1/eventos` | `X-TT-Token` | Lista (`?ambito=proximos\|pasados\|todos`) |
| GET | `/tiritaito/v1/eventos/opciones` | `X-TT-Token` | Tipos, horarios y categorías |
| GET | `/tiritaito/v1/eventos/diagnostico` | `X-TT-Token` | Comprobación; no escribe nada |
| POST | `/tiritaito/v1/eventos` | `X-TT-Token` | Crea un evento |
| PUT | `/tiritaito/v1/eventos/{id}` | `X-TT-Token` | Edita un evento |
| DELETE | `/tiritaito/v1/eventos/{id}` | `X-TT-Token` | A la papelera (reversible) |
| POST | `/tiritaito/v1/eventos/papelera` | `X-TT-Token` | `{ids}`: manda a la papelera los ya terminados |
| GET | `/tiritaito/v1/videos/estado` | `X-TT-Token` | Estado del importador |
| GET | `/tiritaito/v1/salmo/hoy` | 🔲 | Salmo del día |
| — | `/tiritaito/v1/salmo/sync` | 🔲 Comprobar que no cualquiera pueda lanzarlo | Fuerza la sincronización |
| GET | `/tiritaito/v1/actualizar` | `X-TT-Token` | Pasos para actualizar ahora podcast y vídeos |
| POST | `/tiritaito/v1/actualizar` | `X-TT-Token` | `{paso}`: ejecuta un paso; `finalizar` purga la caché |

CORS abierto (`*`): la protección es la clave y el límite de intentos. Las rutas `/entradas` y `biblioteca/v1/*` del PHP antiguo no están.

**Errores del servidor que la app reconoce:** 401 (clave incorrecta), 403, 404, 413, **415** (tipo de archivo no permitido), **429** (IP bloqueada) y los 400 con su texto en español.

---

## 5. Colores y medidas

```css
:root {
  --tt-red: #BF4646;  --tt-red-d: #A33B3B;  --tt-red-bg: #FDF2F2;
  --tt-txt: #1d1d1f;  --tt-txt2: #3a3a3c;   --tt-txt3: #6e6e73;
  --tt-txt4: #86868b; --tt-sep: #c7c7cc;
  --tt-bg: #FFFFFF;   --tt-surf: #FFFFFF;   --tt-surf2: #F5F5F7;  --tt-surf3: #EBEBF0;
  --tt-green: #34C759; --tt-green-bg: #F0FAF4;
  --tt-orange: #FF9500; --tt-alert: #FF3B30;
  --tt-r: 25px; --tt-r-sm: 14px; --tt-r-xs: 8px;
  --tt-sh: 0 2px 16px rgba(0,0,0,.07);
  --tt-sh-md: 0 4px 28px rgba(0,0,0,.10);
  --tt-nav: 68px;
  --tt-sab: env(safe-area-inset-bottom, 0px);
  --tt-sat: env(safe-area-inset-top, 0px);
}
```

En Avada el radio es **15 px** (`--tt-r-web`). 25/14/8 siguen en snippets y app. Sin modo oscuro.

---

## 6. Tipografía

| Uso | Snippets y app | Avada |
|---|---|---|
| Títulos | Yeah Papa | Yeah Papa |
| Texto | Helvetica Neue | Poppins |

En Avada se decide en el global (`AVADA_BASE.md` §5). Fuera de Avada, la fuente se carga con `@font-face`:

```css
@font-face {
  font-family: 'Yeah Papa';
  src: url('DIRECCIÓN ACTUAL DEL ARCHIVO YeahPapa.woff2') format('woff2');
  font-display: swap;
}
```

La app ya carga la fuente desde `https://www.tiritaito.com/wp-content/uploads/2026/07/YeahPapa-Yeah-Papa-2.woff2`. 🔲 Falta la dirección para snippets (la antigua estaba en `/blog/`).

En snippets y app: H1 32 · H2 24 · H3 20 · texto 15 · pie 12 · etiqueta 11 px. Yeah Papa necesita más píxeles que otras letras.

**Letra provisional:** a veces se ve unos milisegundos una letra provisional antes de la buena. «Preload Key Fonts» de Avada solo ofrece All, Google Fonts, Icon Fonts o None, y Yeah Papa y Poppins son archivos propios. La propuesta (precargar Yeah Papa y Poppins 400 con dos líneas en Avada → Options → Advanced → Code Fields → «Space before `</head>`») está en `AVADA_BASE.md` §5. **No cargar letras ni pesos nuevos.** Si la letra provisional de los títulos tiene serifas (tipo Times), es porque Yeah Papa no tiene letra de reserva (el campo está vacío en el export ⚠️): se podría poner `Arial, Helvetica, sans-serif` en Global Options → Typography. Lo deciden Carlitos y Hna C (opcional).

---

## 7. Normas de módulos

| Regla | Valor |
|---|---|
| Snippet | HTML con `<style>` y `<script>` juntos |
| Clases | `tt-` + BEM |
| Colores | `var(--tt-*, valor)` |
| Cortes | 1024 / 768 / 480 px |
| Aislamiento | No redefinir variables ni tocar elementos genéricos |
| Rendimiento | Lo principal se ve sin esperar a JavaScript; hueco reservado (ancho y alto o `aspect-ratio`) a imágenes, vídeos y zonas que rellena el script; sin animación de entrada en el elemento principal; audio y vídeo con `preload` en `none` o `metadata` y sin autoplay; iconos en SVG |

```javascript
// Primero comprobar que el módulo existe en la página
if (document.getElementById('mi-modulo-root')) {
  function initMiModulo() {
    (function () {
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

Para medir tamaños, no dar por aplicados los estilos de Avada: usar el evento `load` de la ventana o `ResizeObserver`. Cada script lleva su marca `tt-…-js`, para excluirlo en LiteSpeed si hiciera falta.

---

## 8. Trampas conocidas

| Trampa | Detalle |
|---|---|
| `has_shortcode()` con Avada | Da falso negativo: cargar el CSS en `wp_head` siempre |
| Dos snippets con la misma función | Error «Cannot redeclare». En la web publicada la tira: revisar antes de activar |
| JavaScript en snippet PHP | Va en snippet HTML |
| `post_content` de Avada | No sobrescribirlo desde fuera |
| `update_option()` en ACF | Invisible para Avada |
| `update_field()` por nombre en entrada nueva o casilla nueva | Usar la clave `field_…` (el endpoint ya lo hace con las casillas nuevas de la Options Page) |
| Relación como Button URL | No da dirección: usar una casilla URL |
| Contenido completo de una entrada | No hay «Post Content»: casilla Editor |
| Renombrar un canal | Resuelto: la identidad es el ID de la entrada |
| Error 153 de YouTube | No suprimir `Referer` |
| Datos de YouTube | Máximo 30 días sin refrescar |
| Playlist privada | La clave no la lee |
| `is_singular( array() )` | Es verdadero en cualquier página |
| Avada Slider y Post Slider | No leen contenido de ACF o CPT: usar Post Cards |
| Tarjetas vacías | Nombre de casilla, tipo dinámico, entrada publicada |
| Títulos importados | Se corrigen en YouTube o Spotify |
| `[tt_podcast]` (web vieja) | Comillas mal anidadas fallaban en silencio |
| **Sustituir el relleno de las funciones de clave** | En el snippet del endpoint, `tt_clave_configurada()` y `tt_puk_configurado()` comparan con el **texto de relleno**. Solo se cambian las dos líneas `define(...)` de la Sección 0; si se sustituye también ahí, el endpoint rechaza todo |
| **IP detrás de un intermediario** | El límite de intentos usa `REMOTE_ADDR`. Si el hosting pusiera un proxy por delante, todos los visitantes parecerían uno: comprobar con móvil con datos y wifi |
| Campo Imagen de ACF frente a texto con URL | Hay de los dos tipos: `imagen_cabecera`, la imagen interior de la novedad, las imágenes de los seminarios y las tres imágenes de Papa León guardan un número; `imagen_misa`, `nvh_imagen_url`, `dgh_imagen`… guardan una **dirección**. Al leer, normalizar siempre a dirección |
| `get_field()` formatea | En campos WYSIWYG devuelve HTML con `<p>`. Para leer lo guardado, pasar `false` como tercer argumento |
| Fechas de eventos | Son hora de Madrid. Nunca pasarlas por `Date()` ni `Date.parse` en la app |
| Categorías de eventos | Se asignan con `wp_set_object_terms`: la API del plugin exige permisos de usuario de WordPress y nuestra clave no es un usuario |
| Un archivo en cuarentena que sigue en uso | La limpieza lo aplaza 24 h (hasta 3 veces) y lo deja; no se borra solo |
| Orden de las novedades | Manda `menu_order`. Si las Post Cards ordenan por fecha, la app y la web no coinciden |
| Subida sin tope de tamaño | 🔲 Manda el límite de PHP del servidor (investigación aparte) |
| **Código en un Code Block** | Con la codificación activa, **pegar código normal dentro del shortcode en modo texto rompe el elemento** (pasó en Conecta el 16 dic: se vieron todos los apartados y los botones sin estilo). Se pega **en claro, en el campo propio del elemento Code Block**, y antes se guarda una copia del que había. El base64 solo como excepción (editar el shortcode en modo texto), **generado con código y comprobando que se descodifica idéntico, nunca escrito a mano**. ⚠️ El informe del 17 dic decía «hay que pegar en base64»; manda la regla nueva. 🔲 Dónde pegó Hno A exactamente el código de Conecta |
| **`.htaccess` y su copia previa** | Los ajustes que lo escriben (caché móvil de LiteSpeed, caché del navegador, Gzip) se pueden hacer, pero **copiando antes el archivo** desde cPanel → Administrador de archivos. Si falla, se restaura la copia |
| **Critical CSS no se regenera solo** | Hay que regenerarlo a mano al cambiar el aspecto de la parte de arriba (§1.2). Si se olvida, lo normal es ver lo nuevo un instante sin estilo; se arregla regenerando |
| **Actualizar Avada puede apagar Critical CSS** | Mirar el aviso en su pantalla, regenerar todas, reactivarlo si se apagó y purgar LiteSpeed |
| **Documentación de Avada One** | `avada.com` ya explica Avada One, otro producto. La nuestra está en `classic.avada.com` |
| **Video Preloading** | Está en None (global). Un vídeo propio con «Default» hereda ese valor; antes heredaba Auto y el móvil bajaba el vídeo entero |
| **Skip Lazy Loading y Fetch Priority = High** | Solo en la imagen principal de arriba de cada página (una o dos), **nunca en global** (se descargarían todas a la vez). Para un tipo de contenido se ajusta una vez, en su *Layout*. En un fondo de Container o Columna: *Skip Lazy Loading* y después regenerar Critical CSS |
| **Optimize Offscreen Rendering** | Avada no dibuja los Containers de abajo hasta que te acercas; puede causar saltos. Se puede desactivar Container por Container (pestaña Extras) sin apagarlo en toda la web |
| **Selector de Conecta y saltos** | El script ocultaba Brisa hasta `DOMContentLoaded` y el pie saltaba. La v3 la deja visible desde el principio. Con un enlace tipo `/conecta-cada-dia/#tab-salmo`, Brisa se ve un instante antes de pasar a Salmo |
| **Dos optimizadores a la vez** | No activar la optimización de CSS/JS de LiteSpeed junto con la de Avada |
| Página en caché con contenido que depende de la fecha o del azar | Calcularlo en el navegador, o excluir esa página de la caché |

---

## 9. Antes de dar por bueno un componente

- [ ] ¿Lo resuelve un elemento nativo? (`AVADA_ELEMENTOS_Y_PATRONES.md` §1)
- [ ] Radio y colores correctos, fondo blanco
- [ ] Tipografía heredada
- [ ] Revisado en 1024 / 768 / 480 y en un móvil real
- [ ] Errores en lenguaje humano y barra de progreso en subidas
- [ ] Datos en ACF o `wp_options` según §3
- [ ] Sin direcciones `/blog/` ni de Local
- [ ] Imágenes y vídeos con hueco reservado; nada pesado en la parte de arriba
- [ ] ¿Cambia el aspecto de arriba? Regenerar Critical CSS y purgar LiteSpeed (§1.2)
- [ ] Sabes cómo volver atrás

---

## 10. Podcast antiguo

El reproductor `[tt_podcast]` (`.pp-*`) era de la web vieja y no pasó a la nueva. La web usa el elemento Audio de Avada (`SISTEMAS_ACF.md` §4).

---

## 11. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Buscar `/blog/` en snippets, app y PWAs y corregirlo.
2. Revisar quién puede llamar a `/salmo/sync`.
3. Investigaciones aparte pendientes (anotadas por Carlitos): **límite de subida de WordPress (hoy en 30; aclarar si son MB o segundos)** y **carpetas de FileBird** para ordenar lo subido por la app. *(Caché y LiteSpeed, copias de imagen y optimización de Avada y LiteSpeed ya están resueltas: §1.)*
4. Comprobar la primera pasada de la limpieza de archivos y que las tareas automáticas se ejecutan sin `DISABLE_WP_CRON`.
5. Papa León: definir `TT_PAPA_SLUG` si «León» en el título no basta.
6. Regenerar Critical CSS de **Episodio y Temporada** cuando Hno A termine su arreglo.
7. Hacia el **14 de enero de 2027**: mirar los datos de usuarios reales de PageSpeed.
8. Propuesta: regenerar todo Critical CSS el primer lunes de cada mes y tras cada actualización.
9. **Regla 6 de Proyecto 11** (el CSS que oculta o reserva espacio va en un `<style>` del propio Code Block, no en el archivo maestro): cambia la norma de `AVADA_BASE.md` §6.1. Necesita el OK de Carlitos.
10. Opcional: caché del navegador para visitas repetidas, **copiando antes el `.htaccess`**.
11. Guardar en el repositorio el selector de Conecta (v3 y v2).
12. Aplazado sin cambios: 4 imágenes pesadas de la galería «¿Qué hacemos?»; quitar tamaños de WordPress y regenerar miniaturas (**nunca** «Redimensionar imágenes existentes»); comprimir antes de subir desde la app; jQuery en el pie; imagen de fondo de la novedad en Inicio; página del episodio. Fase 6: FileBird y Avada One.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Dónde está ahora la fuente Yeah Papa para snippets y app? |
| 2 | ¿Sigue Raiola bloqueando `/wp-admin/` y `admin-ajax.php`? |
| 3 | ¿Hace falta el usuario `makecom`? |
| 4 | ¿El servidor ve la IP real de los visitantes? (afecta al límite de intentos) |
| 5 | ¿Quién actualizó Avada a la 7.17.3 y cuándo? *(dato histórico; no bloquea nada)* |
| 6 | ¿La app está en `/Creators/` o en `/creators/`? |
| 7 | ¿Dónde pegó Hno A el código de Conecta (campo del elemento o shortcode en modo texto)? |
| 8 | ¿Se aplicó la precarga de las letras (Yeah Papa y Poppins 400)? ¿Se quiere una letra de reserva para los títulos? (opcional) |
| 9 | ¿Hace falta definir `TT_PAPA_SLUG` o basta «León» en el título? |
| 10 | ¿Qué páginas muestran el aviso «Se debe aplicar fetchpriority=high» en PageSpeed? Decisión del 18 dic: no hacer nada más por ahora; si una página clave sale mal, se marca solo su imagen principal |
| 11 | ¿Por qué el «Speed Index» de Conecta sigue alto (≈ 8,6 s)? |

---

*Para la mayor gloria de Dios · tiritaito.com*
