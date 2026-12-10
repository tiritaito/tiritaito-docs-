# TIRITAITO.COM — Sistemas ACF
**Qué tipo de contenido, qué casillas (con su nombre exacto), qué piezas de Avada y qué trampas hay en cada sistema**
*Documento 3 de 3 de la documentación de Avada · versión 2 · 10 de diciembre de 2026, con la web publicada (§8 actualizada)*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Para qué sirve

Ábrelo cuando vayas a **retocar o ampliar algo que ya existe** y necesites el nombre exacto de una casilla.

| Si necesitas… | Abre… |
|---|---|
| Avada, tipografía, CSS maestro | `AVADA_BASE.md` |
| Qué elemento uso para algo nuevo | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| **Casillas y montaje de un sistema** | **Este documento** |

**Estados:** ✅ funciona (probado en Local) · 🔲 pendiente o sin probar · ❌ no funciona.

⚠️ **Casi todo se probó en Local, antes de lanzar.** Que algo tenga ✅ no significa que se haya vuelto a probar en la web publicada. Los nombres de casilla son lo más fiable; los estados, lo menos.

---

## 1. Reglas comunes

1. Los nombres de casilla se escriben a mano: ACF suele inventar otro.
2. **Una casilla con contenido no se renombra.** El contenido queda huérfano y no hay aviso.
3. En «mostrar solo si» (Conditional Rendering) va el nombre técnico, no la etiqueta.
4. Escribir siempre con `update_field()`, por **clave de campo** (`field_…`) si la entrada es nueva. Las claves se buscan por nombre al ejecutar.
5. Una relación se crea como **Relación**, no como Texto. No bidireccional.
6. Las condiciones de Avada **no leen las Options Pages**: copiar el dato a una casilla de una entrada.
7. Post Cards guarda filtros antiguos: si algo va raro, crear uno nuevo.
8. El editor Live muestra mal lo dinámico: solo vale la web pública.
9. Los tipos que Post Cards liste deben ser públicos o tener «Show in Nav Menus».
10. La caída de un importador nunca borra nada.
11. Los títulos importados se corrigen **en su origen** (YouTube o Spotify). El número vive en su casilla (`ep_numero`, `vcr_numero`, `sem_anio`/`sem_mes`).
12. **La web publicada es la real:** no hacer pruebas con contenido de relleno visible para el público.

---

## 2. Novedades (home) — modelo hero

| | |
|---|---|
| **Tipo** | `novedad_hero` · creado en ACF Pro · `Public` apagado · REST activado · solo título · sin archivo |
| **Casillas** | `nvh_imagen_url` (Texto, URL) · `nvh_titulo` · `nvh_texto` (Área de texto) · `nvh_enlace` (URL) · `nvh_boton` (Texto, «Ver más») |
| **Escribe** | La app, por `tiritaito/v1/novedades` (nunca `/wp/v2/posts`) |
| **Lee** | Post Cards en Carousel, molde «TT — Novedad Hero — Tarjeta», fecha descendente |

La fecha de la app es la de publicación y ordena el carrusel. Ocultar = borrador (si algo oculto sigue saliendo, es caché).

**Molde:** Container 100 % Width, padding 0; columna grande con la foto como Background Image dinámica («ACF Text» → `nvh_imagen_url`, Cover y Center); columna anidada translúcida con padding 30 px: Title, Text Block y Button (texto `nvh_boton`).

**Trampas:**
- El Avada Slider y el Post Slider no leen CPT: usar Post Cards en Carousel.
- Si las tarjetas salen vacías: nombre exacto de la casilla, tipo dinámico (¿«ACF Text» o «Custom Field»?) y entrada guardada y publicada.
- La altura fija se pone en el Container («Minimum Height»), no en la columna.

El tipo viejo `novedades` ya no se registra; 🔲 borrar sus entradas y el grupo «Novedades — Campos».

**Puente temporal:** `GET /novedades/opciones` devuelve un molde «hero»; POST/PUT ignoran `molde` y `categoria`. 🔲 Quitarlo cuando se confirme que la app ya no lo usa.

🔲 Sin confirmar: «View Dynamic Data As» con `Public` apagado · Conditional Rendering en una columna entera · segunda imagen (`nvh_imagen2_url`) · altura, caja translúcida, texto blanco y móvil · degradado por breakpoint · LiteSpeed · boceto de Hna C.

---

## 3. Hombres de Dios

| | |
|---|---|
| **Tipo** | `hombres_de_dios` (público, sin archivo, slug `hombres-de-dios`) |
| **Layout** | «TT — HdD — Ficha del santo» (condición All), contenido «TT — HdD — Contenido». Uno para todos |
| **Prefijo** | `hdd_` |

Cada sección es un bloque que **desaparece si sus casillas están vacías**. Añadir un santo = crear una entrada.

| Sección | Casillas | Desaparece si |
|---|---|---|
| Su vida | `hdd_biografia` (Área de texto, con párrafos automáticos) | vacía |
| Discursos | `hdd_discurso_ultimo_titulo`, `_titulo_rojo`, `_texto` (WYSIWYG), `_imagen` · Repetidor `hdd_discursos` → `hdd_discurso_titulo`, `hdd_discurso_texto` | título vacío / 0 filas |
| Sus palabras | Repetidor `hdd_frases` → `hdd_frase_texto`, `hdd_frase_autor` · fondo = imagen destacada | 0 filas |
| Vídeos | `hdd_video_url`, `hdd_video_titulo` · Repetidor `hdd_videos` → `hdd_vid_titulo`, `hdd_vid_url` | sin destacado / 0 filas |
| Podcast | `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios` (grupo «TT — HdD — Podcast») | feed vacío |

La mezcla `hdd_video_*` / `hdd_vid_*` se queda y no se repite. Subcasillas sin uso: `hdd_discurso_anio` y `hdd_discurso_titulo_rojo` (dentro del repetidor).

**Receta:**
- Campo sencillo: *ACF Field* → *Not Equal To* → vacío. Lista: *ACF Repeater Count* → *Greater Than* 0.
- Filas: Post Cards con Content Source = ACF Repeater y molde propio, o Toggles con ACF Repeater.
- Vídeo: elemento YouTube con *ACF Text*. Miniaturas: Lightbox desde una Columna con Link URL dinámico.
- Texto largo: Collapsible / Read More.

**Trampas:**
- Sobre un repetidor funciona **«ACF Repeater Sub Field»** (Post Cards) o «ACF Repeater Subfield» (Toggles); «ACF Text» no lee subcasillas.
- El molde de fábrica no lee subcasillas.
- Un nombre de subcasilla mal escrito deja la tarjeta vacía sin error.
- El Title de un Toggle admite un solo dato dinámico.
- El Title sí admite contenido dinámico. YouTube no tiene Border Radius.
- En carruseles, el punto activo solo se distingue por color.

🔲 Header y Footer del Layout (se vio el pie de ejemplo de Avada) · «Show in Nav Menus» · barra de título · diferencias de Vídeos con el boceto · carga de los santos · portada o rotación (con Post Cards).

---

## 4. Podcast (Canal → Temporada → Episodio)

**Regla:** una entrada tiene podcast si su casilla de feed está rellena.

| | |
|---|---|
| **Tipos** | `episodio`, `temporada` (públicos, sin archivo) · taxonomía `canal` |
| **Importador** | `tt-podcast-importador.php` **v1.2** · Herramientas → Podcast — Importador · diario 04:30 · «Sincronizar ahora» |
| **Canal (santos)** | `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios` |
| **Canal (resto)** | grupo «TT — Podcast — Canal»: `pod_feed`, `pod_caratula`, `pod_temporadas`, `pod_episodios` (🔲 confirmar que existe) |
| **Temporada** | `tmp_numero`, `tmp_canal`, `tmp_episodios`, `tmp_canal_url`, `tmp_canal_nombre`, `tmp_descripcion` (a mano). Nombre = título; portada = imagen destacada |
| **Episodio** | `ep_guid`, `ep_audio_url` (URL), `ep_youtube_url` (Texto), `ep_imagen_url`, `ep_duracion`, `ep_numero`, `ep_temporada`, `ep_temporada_ref`, `ep_temporada_url`, `ep_texto` (Editor), `ep_hash` |
| **Privados** | `_tt_pod_clave`, `_tt_pod_canal`, `_tt_pod_term`, `tt_podcast_importador_log` (no editar) |

**Título (v1.2):** sin numeración inicial ni marca final («Tiritaito», «Tiritaito Music», «Ejército de Intercesores»). No toca «Salmo 23», «Día 3», «Novena…».
**Número:** manda `<itunes:episode>`; si falta, el del título; si no, por fecha (con aviso).

**Piezas:** moldes «TT — Podcast — Episodio» y «— Temporada» · Layouts con los mismos nombres · bloque en la ficha del santo.

**Condiciones:** Container → `hdd_temporadas` *Count Greater Than* 0 · episodios → *Equal To* 1 · temporadas → *Greater Than* 1.

**Reproductor:** elemento Audio con `ep_audio_url` como *ACF Link*, *Return HTML* = No.

**Trampas:**
- Una Relación como *Button URL* no da dirección: usar `ep_temporada_url` o `tmp_canal_url`.
- No hay «Post Content» dinámico: usar `ep_texto`.
- Imagen de tarjeta: **Main Featured Image**.
- Título largo: Column en *No Wrap*, título 100 % (55 % en móvil), duración oculta en móvil.
- La identidad del canal es el ID de su entrada. **Cambiar el feed de entrada vuelve a crear los episodios.**
- ⚠️ **Salmos:** no cambiar a mano los títulos «Salmo N»: el Salmo del día busca por ellos.
- Un título que empiece por «2.5 …» perdería la cifra (revisar `tt_pod_limpiar_titulo()`).
- En Charlas la numeración reinicia por temporada; el enlace va tras «ver en YouTube:»; el slug usa las 8 últimas letras del GUID.
- Las temporadas dependen de `<itunes:season>` del feed.

**Canales:** San Serafín, Santa Teresita, Emiliano Tardif, Ana Catalina Emmerick, Charlas de la Biblia, Rincón de Nico, Rosario, Salmos, Adoraciones, Novenas. 🔲 Qué feeds están cargados en la web publicada.

🔲 San Serafín 36/36 sin duplicados · entradas de prueba borradas · pruebas P1b–P15 · traspasos a Proyecto 11 (vídeo/audio, barra, Anterior/Siguiente) · `ep_numero` en Charlas y Emmerick.

---

## 5. Vídeos de YouTube

Cada vídeo es una ficha. **YouTube manda**: se trabaja en las playlists.

| | |
|---|---|
| **Importador** | `tt-video-importador.php` **v1.3** · diario 05:15 · «Sincronizar ahora» y «Simular» |
| **Tipos** | `cancion` (público) · `viacrucis` · `video_seminario` (no confundir con `seminario`) |
| **Categorías** | `categoria_musica` · `categoria_viacrucis` · `categoria_seminario` (la asigna `tt-sem-tipo-automatico.php`) |
| **Casillas** | `vid_video_id`, `vid_youtube_url` (Texto), `vid_miniatura_url` (URL), `vid_fecha_video` (`AAAA-MM-DD`), `vid_comprobado`, `vid_hash` · opcionales: `vid_kids`, `vid_titulo_yt` (**obligatoria en Seminarios**), `vid_autora`, `sem_anio`, `sem_mes`, `vcr_numero` |
| **Orden** | `menu_order` (Avada: *Menu Order*, ascendente) |
| **Privados** | `_tt_vid_area`, `_tt_vid_playlists`, `_tt_vid_retirada`, `_tt_vid_vaciada`, `_tt_vid_playlist` · `tt_video_importador_filas`, `_log` |
| **Clave** | `TT_YT_API_KEY` en `wp-config.php`, propia de cada sitio |
| **Semáforo** | `GET /tiritaito/v1/videos/estado` |

**Títulos:** en Música, Vía Crucis y Lenguas se quitan las marcas y la autora (que va a `vid_autora`). Seminarios: «Mes Año». Se limpian las áreas de `tt_vid_areas_titulo_limpio()`; el área va en minúscula (`musica`, `viacrucis`, `lenguas`).

**Reglas de YouTube:**
- Datos máximo 30 días sin refrescar: refresco diario, vaciado a los 25, aviso a los 10 y 20.
- Una playlist privada da error.
- Error 153: no suprimir la cabecera `Referer`.
- Si fuera a retirar más del 20 %, se detiene.

**Avada:**
- Pestañas: Post Cards con *Show Filters* y *Number of Posts* = `-1` (con carrusel no hay filtros).
- Categoría: *Include Categories*. Casilla: *Posts By* = Custom Field.
- Miniatura: Image con «ACF Image».
- Lightbox en Columna y Botón, no en Image.
- Off-Canvas no detiene el vídeo al cerrar. Vídeo vivo en carrusel ❌.
- Modal con YouTube se detiene (con ID dinámico, sin probar).
- Elemento YouTube con Video Facade; un iframe en Code Block no lo usa.
- Compartir: *Social Sharing*. Salen etiquetas `og:` duplicadas. 🔲 **La vista previa en WhatsApp y Telegram no se ve en la web publicada.**

**Estado antes de lanzar:** Música 62 fichas (+2 borrador), Vía Crucis 28, Seminarios 29. Pantallas construidas: Música. 🔲 Seminarios y Vía Crucis sin confirmar.

🔲 Aviso «frenado: iba a retirar 22 de 64 fichas» (no pulsar «Aplicar de todos modos» sin entenderlo) · panel «Más información» y página de vídeos de Seminarios (probar Lightbox dentro de Modal) · 70 vídeos en YouTube frente a 64 · Rincón de Nico · fila de Lenguas · semáforo en la app.

---

## 6. Oraciones y novenas

| Tipo | Cómo se resuelve |
|---|---|
| Adoraciones | Canal del podcast + vídeo «Adorando en silencio» |
| Rosario | Canal del podcast, 2 temporadas |
| Salmos | Canal del podcast, 6 temporadas de 25 |
| Novenas | 8 novenas, varios formatos |
| Oración en lenguas | Área del importador de vídeos |
| Vía Crucis | Área del importador de vídeos |
| Posesión mariana | Página sencilla |

🔲 Entrada por tipo o plantilla única · diseño del portal · Rosario juntas o separadas · vídeo de Adoraciones.

| Formato de novena | Qué se crea | Novenas |
|---|---|---|
| Días de texto | Tipo propio, casillas, molde, portada y 9 entradas; Post Cards en carrusel (1 tarjeta, sin autoplay), orden numérico por día | Espíritu Santo, Sagrados Corazones, Inmaculada |
| Oración única | Una página | San José, Lourdes |
| Podcast | Una temporada de un canal | Santa Teresita, Divina Misericordia |
| Vídeo | Una página con vídeo y texto | Pentecostés |

**Convención:** tipo `novena_<tema>` (máx. 20 caracteres): `novena_espiritu`, `novena_corazones`, `novena_inmaculada`. Prefijos `nes_`, `nsc_`, `nin_`. Casilla `<prefijo>_<apartado>_<campo>`; día `<prefijo>_dia`; vídeo `<prefijo>_video`. Grupo y molde: «TT — Novena <Tema> — Día».

**Casillas propuestas:** `nes_dia`, `nes_video`, `nes_meditacion_texto`, `nes_cita_texto`, `nes_cita_autor` · `nsc_dia`, `nsc_video`, `nsc_cita_texto`, `nsc_cita_referencia`, `nsc_palabra_texto` · `nin_dia` (creada), `nin_imagen`, `nin_video`.

**Reglas:** el orden de los apartados es el del rezo · **los textos de las oraciones son sagrados** · no alternar fondos por posición · Tabs descartado · sin contador «Día N de 9».

🔲 Deslizar en móvil · orden 1, 2, 10 · vídeo en carrusel · efecto cristal · dirección de un día suelto · pruebas de las novenas · revisar títulos «[TÍTULO DEL DÍA N]», tildes y «Jn 15, 15» (equipo editorial).

---

## 7. Conecta cada día

**Seis botones, en este orden:** Ejército · Hora de la brisa · Mensaje de la Virgen · Misa · Salmo del día · Lenguas.

### 7.1 El selector

| Pieza | Nombre |
|---|---|
| Barra (6 columnas) | clase `tt-selector` |
| Botón sin enlace | `tt-boton-<nombre>` |
| Contenido (Container) | `tt-panel-<nombre>` |
| Nombres | `ejercito`, `brisa`, `virgen`, `misa`, `salmo`, `lenguas` |
| Script | Code Block en la última columna |

- Añadir o quitar una sección toca script, CSS y bloques a la vez.
- Sin JavaScript se ven los seis bloques.
- Al cambiar se pausan vídeos y audios; YouTube necesita `enablejsapi=1`.
- 🔲 LiteSpeed: excluir `data-tt-sel`.
- ⚠️ Su CSS y script no estaban en `avada-custom-css.css` (v022). 🔲 Comprobar antes de volver a pegar el CSS.

### 7.2 De dónde sale cada contenido

| Sección | Fuente y casillas | Quién |
|---|---|---|
| Ejército | Options Page «Ejército — Contenido semanal» (grupo «TT — Ejército — Semana», 28 casillas). Un script enseña el día (hora de Madrid). Vídeo `https://www.youtube.com/watch?v=…` | Una vez al año |
| Brisa, Virgen, Lenguas | «Devocional — Contenido Diario»: `virgen`, `virgen_fecha`, `brisa`, `brisa_autor`, `lenguas_url` | La app |
| Misa, lecturas | `tt-misa-lecturas.php` **v1.2** (cada hora, todo o nada) → entrada «Conecta cada Día»: `misa_fecha`, `misa_primera`, `misa_primera_cita`, `misa_salmo`, `misa_salmo_cita`, `misa_segunda`, `misa_segunda_cita`, `misa_evangelio`, `misa_evangelio_cita`, `misa_fuente`, `misa_primera_titulo`, `misa_salmo_titulo`, `misa_segunda_titulo`, `misa_evangelio_titulo` | Automático (Evangelizo) |
| Misa, homilía | `homilia_texto`, `homilia_audio`, copiadas a `cd_homilia_texto`, `cd_homilia_audio`. Se vacía a las 48 h | La app |
| Salmo del día | `tt-salmo-del-dia.php` → `salmo_hoy_numero`, `salmo_hoy_titulo`, `salmo_hoy_audio_url`, `salmo_hoy_fecha` · `/tiritaito/v1/salmo/hoy` y `/salmo/sync` | Automático |

**Misa:** el título litúrgico sale de `tt_misa_libros()`; si un libro no está, guarda el nombre y avisa. El salmo se muestra como «Salmo responsorial» sin la respuesta. 🔲 La tabla está escrita de memoria: revisarla con el leccionario (profetas menores, Eclesiástico, Lamentaciones). Auditor: `tt_misa_auditar( 30 )`.

**Crédito:** «Lecturas: Evangelizo.org» y `misa_fuente`.

**El ID de «Conecta cada Día»** era 5514 en Local y se conserva al importar. 🔲 Confirmar en la web publicada que `tt_conecta_page_id` coincide y que los grupos siguen asignados a esa entrada.

**Si falla:** mirar la opción `tt_conecta_page_id`, la casilla `misa_fecha`, el registro `tt_misa_log` y la tarea `tt_misa_tick`. En el servidor no consta que haya WP-CLI: se mira desde el panel. En Local: `wp option get …`, `wp cron event list`, `wp eval "echo tt_misa_sincronizar() ? 'OK' : 'FALLO';"`.

**Trampas:**
- Un ID repetido al duplicar columnas rompe el selector.
- El día del Ejército lo elige el script; Tabs no admite columnas con condición.
- El Code Block exige «Disable Code Block Encoding» sin marcar.
- El aviso `ultimo_error` del Salmo puede mostrar un error viejo; un día sin salmo deja las casillas vacías.
- 🔲 El audio del Salmo no sonaba en Safari de Mac: probar en iPhone.
- 🔲 Borrar el tipo y grupo antiguos `ejercito_dia` y los rellenos de 150/210 px.

---

## 7b. «Dios te habla» (home)

### Tip / Promesa
- App → `/tiritaito/v1/datos` → grupo «Dios te habla — Hoy» (página de Inicio): `dgh_tipo` (`tip` / `promesa`), `dgh_imagen`, `dgh_fecha`.
- Off-Canvas «TT — DGH — Tip» y «TT — DGH — Promesa». La condición `dgh_tipo` va **en cada imagen**, no en la columna.
- 🔲 Probar en la web publicada · borrar `dgh_*` de la Options Page · qué se ve si hoy no se sube nada · caché.

### Habla por la palabra
- Off-Canvas «TT — Habla por la palabra» con Code Block `tt-habla-js`. Citas: `/wp-content/uploads/citas/citas-biblicas-cee.json` (500).
- Clases: `tt-habla-abrir`, `-invitacion`, `-cita`, `-referencia`, `-pedir`, `-guardar`, `-compartir`.
- ✅ El error 403 al cargar las citas se arregló tras lanzar (causa no anotada).
- **Al sustituir o duplicar un elemento se pierde su Clase CSS:** mirar la consola.
- 🔲 Ancla `dios-te-habla` · móvil y compartir · exclusión de `tt-habla-js` · el PDF es una imagen (no accesible) · revisar las citas · licencia y crédito («cee»).

### Elige tu santo
- Off-Canvas con `tt-santo-imagen`, `tt-santo-guardar` (URL `#`) y script. Imágenes `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp`; `TOTAL = 82`.
- Si pierde el estilo: volver a pegar el CSS completo y vaciar caché (28 nov, causa sin confirmar).
- 🔲 Dónde vive.

---

## 8. Lo que cruza varios sistemas, en la web publicada

| Tema | Estado y qué hacer |
|---|---|
| **Prefijos de URL** | 🔲 Sin confirmar que se aplicaran `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`, `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/`. Mirar una dirección real. **Si no están, no cambiarlos sin preparar redirecciones:** los enlaces ya compartidos se romperían |
| **Tareas programadas** | Podcast 04:30, vídeos 05:15, Misa cada hora, Salmo cada hora y 00:05. Usan WP-Cron. 🔲 Confirmar que se borró `DISABLE_WP_CRON` y el resultado de la primera noche. Zona horaria `Europe/Madrid` 🔲. Si no salen a su hora, añadir un cron de cPanel |
| **Claves** | ✅ Clave de escritura renovada · 🔲 clave de YouTube de producción |
| **Límite de PHP** | 🔲 `max_execution_time` probablemente sigue en 30; los importadores usan tandas de 25 s. Conviene 300 |
| **Versión de importadores** | 🔲 Confirmar vídeos v1.3 y podcast v1.2. Una anterior volvería a ensuciar los títulos |
| **Buscadores** | ✅ Abiertos. Vídeos con `noindex`; episodios y temporadas indexables (revisar con Search Console) |
| **Entradas de prueba** | 🔲 Borrar «TT — Santo de prueba» y similares si se ven |
| **Script suelto** | 🔲 Borrar `tt-salmo-verificar-episodios.php` de `public_html` |
| **Datos de Local** | No importar su base de datos sobre la web publicada |

---

## 9. Qué sustituye este documento

En `historico/`: `HOMBRES_DE_DIOS_ESTRUCTURA.md` · `PODCAST_ESTRUCTURA.md` · `VIDEOS_ESTRUCTURA.md` · `ORACIONES_ESTRUCTURA.md` · `conecta_estructura.md` · `GUIA_ANADIR_MOLDE_NOVEDADES.md`. Allí están los planes de pruebas.

Si una casilla con contenido dice otra cosa que este documento, **manda la casilla**.

---

## 10. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Revisar las tareas automáticas y `DISABLE_WP_CRON`.
2. Comprobar una dirección real de canción y de episodio.
3. Recorrer cada sistema en la web publicada y marcar lo que funciona.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Qué pasó la primera noche? |
| 2 | ¿Se aplicaron los prefijos de URL? |
| 3 | ¿Qué canales de podcast están publicados? |

---

*Para la mayor gloria de Dios · tiritaito.com*
