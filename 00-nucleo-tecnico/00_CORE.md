# TIRITAITO.COM — Contexto maestro
**Datos, rutas y normas de código de la web publicada**
*Actualizado el 10 de diciembre de 2026, tras el lanzamiento*
*Leer con: `04_ENTORNO_LOCAL.md` (copia de Local) · `TIRITAITO_FOR_CREATORS_VERSIONS.md` (app) · `AVADA_BASE.md` §5 (tipografía)*

---

## 1. Stack

| Componente | Detalle |
|---|---|
| Hosting | Raiola Networks (cPanel) |
| WordPress | En la **raíz** de `www.tiritaito.com`, con Avada 7.16.4 |
| PHP | 8.4, fijado en el `.htaccess` |
| Código | Code Snippets (gratuito): PHP y HTML |
| Caché | LiteSpeed · excluir `/wp-json/tiritaito/` (🔲 confirmar) |
| Plugins | ACF Pro (incluido con Avada) · Limit Login · 🔲 sin confirmar WPMobile.app, Jetpack, Adapta RGPD |
| Clave de YouTube | `TT_YT_API_KEY` en `wp-config.php` |
| Web vieja | Retirada; `/blog` da 404 |

**Avada:** el contenido de los Code Blocks se guarda codificado («Disable Code Block Encoding» sin marcar). No escribir en `post_content` desde fuera. Los datos dinámicos van a ACF, `wp_options` o la Biblioteca de Medios.

⚠️ Según se anotó antes del lanzamiento, Raiola bloquea `/wp-admin/` (y `admin-ajax.php`) a quien no ha entrado: usar la API REST o shortcodes. 🔲 Confirmar en la web nueva.

---

## 2. Infraestructura

```
Web:              https://www.tiritaito.com/
REST de WP:       https://www.tiritaito.com/wp-json/wp/v2/
Endpoint propio:  https://www.tiritaito.com/wp-json/tiritaito/v1/
App:              https://www.tiritaito.com/Creators/
Entrada:          clave TT_WRITE_TOKEN en la cabecera X-TT-Token
```

- La clave está en el snippet del endpoint central. La app **no la lleva dentro**: la escribe cada editor.
- No se usa Application Password.
- 🔲 No se sabe si el usuario antiguo `makecom` hace falta en la web nueva.
- Subidas con barra de progreso: usar `XMLHttpRequest` (`fetch` no informa del avance) y no poner `Content-Type` a un `FormData`.
- El código real de la app está en `apps/v2/`.

⚠️ **Direcciones antiguas:** la carpeta `blog` se borró. Cualquier código que apunte a `/blog/wp-content/…` (por ejemplo, el logo o la fuente Yeah Papa en snippets, la app u otras PWAs) **probablemente ya no carga**. 🔲 Buscar `/blog/` en el código y sustituirlo.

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

La casilla no lleva `tt_`; la API sí. **Escribir siempre con `update_field()`**: con `update_option()` Avada no lo ve.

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

### 3.3 `novedad_hero`

Creado en ACF Pro. Casillas: `nvh_imagen_url`, `nvh_titulo`, `nvh_texto`, `nvh_enlace`, `nvh_boton`. La fecha de publicación ordena el carrusel; oculto = borrador. Detalle en `SISTEMAS_ACF.md` §2.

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

### 3.7 Archivos que leen los scripts

| Pieza | Ruta |
|---|---|
| Habla por la palabra | `/wp-content/uploads/citas/citas-biblicas-cee.json` (500 citas) |
| Elige tu santo | `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp` |

---

## 4. Endpoints

Todos bajo `/wp-json/`.

| Método | Ruta | Clave | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/datos` | Pública | Devocional, Dios te habla y `wp_options` |
| POST | `/tiritaito/v1/datos` | `X-TT-Token` | Guarda lo anterior |
| POST | `/tiritaito/v1/subir` | `X-TT-Token` | Sube un archivo |
| GET | `/tiritaito/v1/medios` | `X-TT-Token` | Lista la Biblioteca |
| DELETE | `/tiritaito/v1/medio/{id}` | `X-TT-Token` | Borra un archivo para siempre |
| GET | `/tiritaito/v1/novedades` | Pública | Lista (con clave, también ocultas) |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Puente temporal |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Borra |
| GET | `/tiritaito/v1/videos/estado` | `X-TT-Token` | Estado del importador |
| GET | `/tiritaito/v1/salmo/hoy` | 🔲 | Salmo del día |
| — | `/tiritaito/v1/salmo/sync` | 🔲 Comprobar que no cualquiera pueda lanzarlo | Fuerza la sincronización |

CORS abierto (`*`): la protección es la clave. Las rutas `/entradas` y `biblioteca/v1/*` del PHP antiguo no están.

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

🔲 Falta la dirección nueva del archivo; la antigua estaba en `/blog/`.

En snippets y app: H1 32 · H2 24 · H3 20 · texto 15 · pie 12 · etiqueta 11 px. Yeah Papa necesita más píxeles que otras letras.

---

## 7. Normas de módulos

| Regla | Valor |
|---|---|
| Snippet | HTML con `<style>` y `<script>` juntos |
| Clases | `tt-` + BEM |
| Colores | `var(--tt-*)` |
| Cortes | 1024 / 768 / 480 px |
| Aislamiento | No redefinir variables ni tocar elementos genéricos |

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

---

## 8. Trampas conocidas

| Trampa | Detalle |
|---|---|
| `has_shortcode()` con Avada | Da falso negativo: cargar el CSS en `wp_head` siempre |
| Dos snippets con la misma función | Error «Cannot redeclare». En la web publicada la tira: revisar antes de activar |
| JavaScript en snippet PHP | Va en snippet HTML |
| `post_content` de Avada | No sobrescribirlo desde fuera |
| `update_option()` en ACF | Invisible para Avada |
| `update_field()` por nombre en entrada nueva | Usar la clave `field_…` |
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
| PIN | Si se usa, con `sessionStorage` |
| Sin límite de peticiones ni control de subidas | 🔲 Abierto, y ahora la web es pública |

---

## 9. Antes de dar por bueno un componente

- [ ] ¿Lo resuelve un elemento nativo? (`AVADA_ELEMENTOS_Y_PATRONES.md` §1)
- [ ] Radio y colores correctos, fondo blanco
- [ ] Tipografía heredada
- [ ] Revisado en 1024 / 768 / 480 y en un móvil real
- [ ] Errores en lenguaje humano y barra de progreso en subidas
- [ ] Datos en ACF o `wp_options` según §3
- [ ] Sin direcciones `/blog/` ni de Local
- [ ] Sabes cómo volver atrás

---

## 10. Podcast antiguo

El reproductor `[tt_podcast]` (`.pp-*`) era de la web vieja y no pasó a la nueva. La web usa el elemento Audio de Avada (`SISTEMAS_ACF.md` §4).

---

## 11. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Buscar `/blog/` en snippets, app y PWAs y corregirlo.
2. Revisar quién puede llamar a `/salmo/sync`.
3. Decidir límite de peticiones y control de subidas.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Dónde está ahora la fuente Yeah Papa para snippets y app? |
| 2 | ¿Sigue Raiola bloqueando `/wp-admin/` y `admin-ajax.php`? |
| 3 | ¿Hace falta el usuario `makecom`? |

---

*Para la mayor gloria de Dios · tiritaito.com*
