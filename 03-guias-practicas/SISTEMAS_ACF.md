# TIRITAITO.COM — Sistemas ACF
**Qué tipo de contenido, qué casillas (con su nombre exacto), qué piezas de Avada y qué trampas hay en cada sistema**
*Documento 3 de 3 de la documentación de Avada · versión 4 · 30 de diciembre de 2026, con la app Creators v2-18 (§3 y §7e actualizadas por Papa León)*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Para qué sirve

Ábrelo cuando vayas a **retocar o ampliar algo que ya existe** y necesites el nombre exacto de una casilla.

| Si necesitas… | Abre… |
|---|---|
| Avada, tipografía, CSS maestro | `AVADA_BASE.md` |
| Qué elemento uso para algo nuevo | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| **Casillas y montaje de un sistema** | **Este documento** |
| Cómo escribe la app en cada casilla | `TIRITAITO_FOR_CREATORS_VERSIONS.md` |

**Estados:** ✅ funciona (probado) · 🔲 pendiente o sin probar · ❌ no funciona.

⚠️ **Casi todo se probó en Local, antes de lanzar.** Que algo tenga ✅ no significa que se haya vuelto a probar en la web publicada, salvo lo que se marca como «en uso real». Los nombres de casilla son lo más fiable; los estados, lo menos.

---

## 1. Reglas comunes

1. Los nombres de casilla se escriben a mano: ACF suele inventar otro.
2. **Una casilla con contenido no se renombra.** El contenido queda huérfano y no hay aviso. (Una casilla vacía sí se puede renombrar sin riesgo.)
3. En «mostrar solo si» (Conditional Rendering) va el nombre técnico, no la etiqueta.
4. Escribir siempre con `update_field()`, por **clave de campo** (`field_…`) si la entrada o la casilla es nueva. Las claves se buscan por nombre al ejecutar.
5. Una relación se crea como **Relación**, no como Texto. No bidireccional.
6. Las condiciones de Avada **no leen las Options Pages**: copiar el dato a una casilla de una entrada. (Para mostrar una imagen o un texto no hace falta condición: ahí sí leen la Options Page.)
7. Post Cards guarda filtros antiguos: si algo va raro, crear uno nuevo.
8. El editor Live muestra mal lo dinámico: solo vale la web pública.
9. Los tipos que Post Cards liste deben ser públicos o tener «Show in Nav Menus».
10. La caída de un importador nunca borra nada.
11. Los títulos importados se corrigen **en su origen** (YouTube o Spotify). El número vive en su casilla (`ep_numero`, `vcr_numero`, `sem_anio`/`sem_mes`).
12. **La web publicada es la real:** no hacer pruebas con contenido de relleno visible para el público (para probar, crear algo **oculto** y mandarlo a la papelera).
13. **Imagen de ACF o texto con la dirección:** hay de los dos tipos. Un campo **Imagen** guarda un número; un campo de **texto** guarda la dirección. El endpoint de la app admite los dos y devuelve siempre la dirección. No cambiar el «Formato de retorno» de un campo Imagen después de conectarlo a Avada.
14. **Un campo WYSIWYG guarda texto con saltos de línea** y ACF le aplica párrafos al mostrarlo. La app lo edita como líneas sencillas.
15. **El orden manual de una lista usa `menu_order`** y las Post Cards tienen que ordenar por *Menu Order* para respetarlo.
16. Las casillas que tocan los editores pueden estar en dos sitios a la vez; si una lista (por ejemplo, las fechas de un seminario) existe en la ficha **y** en los eventos, hay **dos listas que mantener**. Preferir una sola fuente.

---

## 2. Novedades (home) — modelo hero

| | |
|---|---|
| **Tipo** | `novedad_hero` · creado en ACF Pro · `Public` apagado · REST activado · solo título · sin archivo |
| **Casillas** | `nvh_imagen_url` (Texto, URL del fondo) · `nvh_titulo` · `nvh_texto` (Área de texto) · `nvh_enlace` (URL) · `nvh_boton` (Texto, «Ver más») · **imagen interior opcional** (campo **Imagen** de ACF, etiqueta «Imagen», **nombre sin documentar**) |
| **Escribe** | La app, por `tiritaito/v1/novedades` (nunca `/wp/v2/posts`) |
| **Lee** | Post Cards en Carousel, molde «TT — Novedad Hero — Tarjeta», **Order By = Menu Order, ascendente** |

**Orden manual:** `menu_order` (la nueva nace la primera; el orden se cambia arrastrando en la app). Al activar el PHP nuevo se numeraron las existentes según su fecha. 🔲 Confirmar que Álvaro puso *Menu Order* en las Post Cards.

**Imagen interior:** una sola casilla de tipo Imagen en el grupo; el endpoint la detecta por su tipo. Si hubiera dos, hay que fijar su nombre con `TT_NVH_IMAGEN_INTERIOR` en el snippet. 🔲 Apuntar aquí el nombre exacto de la casilla.

Ocultar = borrador (si algo oculto sigue saliendo, es caché).

**Molde:** Container 100 % Width, padding 0; columna grande con la foto como Background Image dinámica («ACF Text» → `nvh_imagen_url`, Cover y Center); columna anidada translúcida con padding 30 px: Title, Text Block y Button (texto `nvh_boton`).

**Trampas:**
- El Avada Slider y el Post Slider no leen CPT: usar Post Cards en Carousel.
- Si las tarjetas salen vacías: nombre exacto de la casilla, tipo dinámico (¿«ACF Text» o «Custom Field»?) y entrada guardada y publicada.
- La altura fija se pone en el Container («Minimum Height»), no en la columna.

El tipo viejo `novedades` ya no se registra; 🔲 borrar sus entradas y el grupo «Novedades — Campos».

**Puente temporal:** `GET /novedades/opciones` devuelve un molde «hero»; POST/PUT ignoran `molde` y `categoria`. 🔲 Quitarlo cuando ninguna app antigua lo use.

🔲 Sin confirmar: «View Dynamic Data As» con `Public` apagado · Conditional Rendering en una columna entera · altura, caja translúcida, texto blanco y móvil · degradado por breakpoint · boceto de Hna C.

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
| Apartados (solo Papa León) | `hdd_apartado_imagen`, `hdd_apartado_titulo`, `hdd_apartado_fecha`, `hdd_apartado_enlace` y las cuatro con sufijo `_2` (ver §7e) | apartado 2 vacío |
| Intención del mes (solo Papa León) | `hdd_apartado_imagen_intenciones`, `hdd_apartado_texto_intenciones`, `hdd_apartado_urlvideo_intenciones` (ver §7e) | vacía (🔲 comprobar la condición) |

La mezcla `hdd_video_*` / `hdd_vid_*` se queda y no se repite. Subcasillas sin uso: `hdd_discurso_anio` y `hdd_discurso_titulo_rojo` (dentro del repetidor). Los «apartados» **no son los discursos** (`hdd_discurso_*`): son otra sección. Hoy solo los usa la ficha de Papa León.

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
| **Tipos** | `cancion` (público) · `viacrucis` · `video_seminario` (no confundir con `seminario`: ver §7c) |
| **Categorías** | `categoria_musica` · `categoria_viacrucis` · `categoria_seminario` (la asigna `tt-sem-tipo-automatico.php`) |
| **Casillas** | `vid_video_id`, `vid_youtube_url` (Texto), `vid_miniatura_url` (URL), `vid_fecha_video` (`AAAA-MM-DD`), `vid_comprobado`, `vid_hash` · opcionales: `vid_kids`, `vid_titulo_yt` (**obligatoria en Seminarios**), `vid_autora`, `sem_anio`, `sem_mes`, `vcr_numero` |
| **Orden** | `menu_order` (Avada: *Menu Order*, ascendente) |
| **Privados** | `_tt_vid_area`, `_tt_vid_playlists`, `_tt_vid_retirada`, `_tt_vid_vaciada`, `_tt_vid_playlist` · `tt_video_importador_filas`, `_log` |
| **Clave** | `TT_YT_API_KEY` en `wp-config.php`, propia de cada sitio |
| **Semáforo** | `GET /tiritaito/v1/videos/estado` |
| **Visitas** | `tt-video-vistas.php` v1.0 · diario 05:45 · Herramientas → Vídeos — Visitas · casilla `vid_vistas` (Número), solo `cancion` |

**Títulos:** en Música, Vía Crucis y Lenguas se quitan las marcas y la autora (que va a `vid_autora`). Seminarios: «Mes Año». Se limpian las áreas de `tt_vid_areas_titulo_limpio()`; el área va en minúscula (`musica`, `viacrucis`, `lenguas`).

**Reglas de YouTube:**
- Datos máximo 30 días sin refrescar: refresco diario, vaciado a los 25, aviso a los 10 y 20.
- Una playlist privada da error.
- Error 153: no suprimir la cabecera `Referer`.
- Si fuera a retirar más del 20 %, se detiene.

**Canciones más escuchadas (portada de Tiritaito Music):**
- ✅ El bloque muestra las 5 más escuchadas según el total histórico de YouTube.
- Post Cards: *Order By* = Custom Field, nombre `vid_vistas`, tipo numérico, descendente.
- Se actualiza solo a las 05:45. 🔲 Primera ejecución automática sin confirmar.
- Borradores y canciones fuera de la playlist principal valen 0. Un dato sin refrescar 25 días pasa a 0.
- No calcular métricas propias (por ejemplo, «visitas del mes»): la política de YouTube lo prohíbe.
- ⚠️ Abierto: no está claro si YouTube considera un «top 5» una clasificación que exige auditoría.
- **Marcha atrás:** restaurar el *Order By* anterior · botón «Poner todas a 0» · desactivar el snippet.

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
- 🔲 Caché: excluir `data-tt-sel` (el plugin LiteSpeed Cache **no está instalado**: ver investigación aparte).
- ⚠️ Su CSS y script no estaban en `avada-custom-css.css` (v022). 🔲 Comprobar antes de volver a pegar el CSS.

### 7.2 De dónde sale cada contenido

| Sección | Fuente y casillas | Quién |
|---|---|---|
| Ejército | Options Page «Ejército — Contenido semanal» (grupo «TT — Ejército — Semana», 28 casillas). Un script enseña el día (hora de Madrid). Vídeo `https://www.youtube.com/watch?v=…` | Una vez al año |
| Brisa, Virgen, Lenguas | «Devocional — Contenido Diario»: `virgen`, `virgen_fecha`, `brisa`, `brisa_autor`, `lenguas_url` | La app («Cada día») |
| Misa, lecturas | `tt-misa-lecturas.php` **v1.2** (cada hora, todo o nada) → entrada «Conecta cada Día»: `misa_fecha`, `misa_primera`, `misa_primera_cita`, `misa_salmo`, `misa_salmo_cita`, `misa_segunda`, `misa_segunda_cita`, `misa_evangelio`, `misa_evangelio_cita`, `misa_fuente`, `misa_primera_titulo`, `misa_salmo_titulo`, `misa_segunda_titulo`, `misa_evangelio_titulo` | Automático (Evangelizo) |
| Misa, homilía | `homilia_texto`, `homilia_audio`, copiadas a `cd_homilia_texto`, `cd_homilia_audio`. Se vacía a las 48 h | La app |
| Salmo del día | `tt-salmo-del-dia.php` → `salmo_hoy_numero`, `salmo_hoy_titulo`, `salmo_hoy_audio_url`, `salmo_hoy_fecha` · `/tiritaito/v1/salmo/hoy` y `/salmo/sync` | Automático |

**Más duradero (desde la app, sección «Conecta cada día → Más duradero»)** — todas en la Options Page «Devocional — Contenido Diario»:

| Casilla | Tipo | Qué es | Avada |
|---|---|---|---|
| `imagen_cabecera` | **Imagen** de ACF | Fondo del **Page Title Bar** de Conecta | Fondo dinámico de la sección del Page Title Bar, con la acuarela actual como Fallback |
| `imagen_misa` | Texto (URL) | Foto de la sección Misa | Fondo dinámico, con Fallback |
| `imagen_brisa` | Texto (URL) | Foto de la Hora de la brisa | Ídem |
| `imagen_virgen` | Texto (URL) | Foto del Mensaje de la Virgen | Ídem |
| `intro_lenguas` | Área de texto | Introducción de la sección Lenguas | Text Block con Dynamic Data (ACF Text) |

- Las cuatro imágenes son archivos **permanentes** (al cambiarlas, la anterior pasa 7 días a cuarentena).
- 🔲 **Page Title Bar:** si ese Page Title Bar lo comparten otras páginas, cambiar la foto cambia todas. Comprobar las condiciones del Layout; si hace falta, un Layout propio para Conecta.
- 🔲 Comprobar que el fondo del Page Title Bar lee una casilla de la Options Page.
- 🔲 Confirmar que Álvaro conectó los cinco con su Fallback.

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
- 🔲 Borrar el tipo y grupo antiguos `ejercito_dia` (en wp-admin sigue el menú «Ejército — Días») y los rellenos de 150/210 px.

---

## 7b. «Dios te habla» (home)

### Tip / Promesa
- App → `/tiritaito/v1/datos` → grupo «Dios te habla — Hoy» (página de Inicio): `dgh_tipo` (`tip` / `promesa`), `dgh_imagen`, `dgh_fecha`.
- `dgh_imagen` es un archivo **diario** (48 h de cuarentena al sustituirlo o quitarlo).
- Off-Canvas «TT — DGH — Tip» y «TT — DGH — Promesa». La condición `dgh_tipo` va **en cada imagen**, no en la columna.
- 🔲 Probar en la web publicada · borrar `dgh_*` de la Options Page · qué se ve si hoy no se sube nada.

### Habla por la palabra
- Off-Canvas «TT — Habla por la palabra» con Code Block `tt-habla-js`. Citas: `/wp-content/uploads/citas/citas-biblicas-cee.json` (500).
- ✅ Al abrir la ventana sale ya una cita al azar, sin pulsar el botón (29 dic 2026).
- Clases: `tt-habla-abrir`, `-invitacion`, `-cita`, `-referencia`, `-pedir`, `-guardar`, `-compartir`.
- ✅ El error 403 al cargar las citas se arregló tras lanzar (causa no anotada).
- **Al sustituir o duplicar un elemento se pierde su Clase CSS:** mirar la consola.
- 🔲 Ancla `dios-te-habla` · móvil y compartir · exclusión de `tt-habla-js` · el PDF es una imagen (no accesible) · revisar las citas · licencia y crédito («cee»).

### Elige tu santo
- Off-Canvas con `tt-santo-imagen`, `tt-santo-guardar` (URL `#`) y script. Imágenes `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp`; `TOTAL = 82`.
- Si pierde el estilo: volver a pegar el CSS completo y vaciar caché (28 nov, causa sin confirmar).
- 🔲 Dónde vive.

---

## 7c. Seminarios (fichas)

| | |
|---|---|
| **Tipo** | `seminario` (no confundir con `video_seminario`). 6 fichas publicadas el 22 oct 2026: Intercesión profética, Seminario de crecimiento, De discípulo a apóstol, Seminario Matrimonios, Seminario General y Seminario Jóvenes |
| **Grupo ACF** | «TT — Seminario — Ficha» |
| **Casillas** | `sem_descripcion` (Área de texto) · `sem_fechas` (**Editor WYSIWYG**) · `sem_video1_imagen` (Imagen) · `sem_video1_url` (Texto) · `sem_video2_imagen` (Imagen) · `sem_video2_url` (Texto) · `sem_videos_ancla` (Texto, p. ej. `videos-crecimiento`) |
| **Avada** | Cada off-canvas de cada tipo de seminario está conectado con su ficha por contenido dinámico |
| **App** | Edita `sem_fechas` y `sem_descripcion` (`/tiritaito/v1/seminarios`). Las fechas viajan como líneas de texto, una por línea |

- La web muestra «Próximas fechas» como una línea por fecha («4, 5 y 6 de diciembre 2026»).
- Si las fechas llevan formato (negrita, enlaces), la app avisa y pide confirmar antes de guardar.
- 🔲 **Borrar la Options Page «Seminarios — Fechas»** (slug `seminarios-fechas`, con `sem_fechas_general`, `_intercesion`, `_matrimonios`, `_discipulo`, `_crecimiento`): se creó por error el 11 dic y no se usa.
- 🔲 Dos listas de fechas: la ficha y los eventos. Ya se vio una diferencia (la ficha decía 22–24 de mayo y el evento, 28–30; el 22 de mayo de 2027 cae en sábado). Decidir una sola fuente.
- 🔲 ¿«Seminario Jóvenes» es un tipo más? Se habló de cinco tipos.

---

## 7d. Eventos

| | |
|---|---|
| **Plugin** | The Events Calendar (gratuito, con la licencia de Avada) |
| **Tipo y taxonomía** | `tribe_events` · `tribe_events_cat` («Próximos eventos» y «Seminarios De Vida» a 10 dic) |
| **Grupo ACF** | «TT — Evento — Ficha» (ubicación: tipo `tribe_events`): **Tipo** (desplegable), **Tipo Libre** (texto), **Horario** (desplegable), **Horario libre** (texto) y otras casillas sin documentar |
| **Fechas** | Las guarda el plugin: inicio y fin con día y hora, zona `Europe/Madrid`. 🔲 Meta `_EventStartDate` y `_EventEndDate` |
| **Imagen** | La imagen destacada (recomendada 16:9) es la imagen de fondo |
| **App** | Edita título, imagen, tipo (+ libre), horario (+ libre), inicio y fin, categorías y visibilidad (`/tiritaito/v1/eventos`) |
| **Fijos al crear** | Mapa y enlace al mapa activados; recinto, organizador, web y coste, vacíos |

**Reglas:**
- Las casillas se localizan por su **etiqueta**: «Tipo», «Tipo libre», «Horario», «Horario libre». No cambiarlas.
- Tipo y tipo libre son excluyentes (igual horario): al elegir uno, el otro queda **vacío**.
- Las opciones de los desplegables se leen de ACF; las categorías, de The Events Calendar. La app no lleva listas escritas.
- Borrar desde la app = **papelera** (recuperable en wp-admin). La imagen de un evento en la papelera no se toca.
- Los eventos creados desde la app salen **sin autor**.

**Trampas:**
- Moneda por defecto del plugin: `$` / `USD`. Solo importa si algún día se muestra el coste.
- Las categorías se asignan con `wp_set_object_terms` (la API del plugin exige permisos de usuario).
- `GET /eventos/diagnostico` comprueba que todo está: usarlo antes de dar por buena una instalación.

🔲 Cómo usa la web el «Horario» (¿el desplegable o las horas del evento?) · valores fijos distintos del vacío · qué hacer con los eventos pasados (¿se conservan con su imagen?) · si las tarjetas de «Próximos eventos» llevan texto · «Avada Builder Elements → Events» y «Options → Events Calendar»: ¿el mismo panel?

---

## 7e. Apartados e intención del mes (Papa León)

| | |
|---|---|
| **Tipo** | `hombres_de_dios`. **Una sola entrada** (la de Papa León) usa estas casillas |
| **Apartado 1** | `hdd_apartado_imagen` (Imagen), `hdd_apartado_titulo` (Texto), `hdd_apartado_fecha` (Texto), `hdd_apartado_enlace` (URL) |
| **Apartado 2** | Las mismas con sufijo `_2` |
| **Intención del mes** | `hdd_apartado_imagen_intenciones` (Imagen), `hdd_apartado_texto_intenciones` (Área de texto), `hdd_apartado_urlvideo_intenciones` (URL de YouTube) |
| **App** | Tarjeta «Papa León» en inicio. Edita las once casillas por `GET/PUT /tiritaito/v1/papa` (`TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.7). ✅ v2-18 |

**Reglas:**
- El título y la fecha se escriben a mano. La fecha es texto libre: se publica tal cual.
- Las tres imágenes son campos **Imagen** de ACF (guardan un número); la app maneja direcciones. No cambiar el «Formato de retorno» una vez conectadas a Avada (regla 13 de §1).
- El servidor no crea ni borra la entrada y no toca ninguna otra casilla de la ficha.
- La entrada se localiza por `TT_PAPA_SLUG` o, si está vacía, por «León» en el título.
- Las casillas de texto de los apartados (`hdd_apartado_texto` y `_2`) se quitaron el 30 dic.

**Trampas:**
- **Renombrar cualquiera de las once casillas en ACF hace que toda la pantalla de la app dé error 500.** Los nombres de la intención están además en las constantes `TT_PAPA_INT_*` del snippet.
- Si otro hombre de Dios usara estas casillas, la ruta `/papa` no sirve tal cual: haría falta una ruta por entrada.
- Las imágenes subidas desde wp-admin no llevan marca de la app y nunca se borran solas.

🔲 En la web publicada: que el apartado 2 y la intención vacíos no dejen hueco (tampoco en las fichas de otros santos) · Critical CSS de «Hombre de Dios» regenerado tras el cambio del Layout · slug de la entrada · las demás casillas del grupo siguen sin documentar.

---

## 8. Lo que cruza varios sistemas, en la web publicada

| Tema | Estado y qué hacer |
|---|---|
| **Prefijos de URL** | 🔲 Sin confirmar que se aplicaran `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`, `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/`. Mirar una dirección real. **Si no están, no cambiarlos sin preparar redirecciones:** los enlaces ya compartidos se romperían |
| **Tareas programadas** | Podcast 04:30, vídeos 05:15, visitas de canciones 05:45, Misa cada hora, Salmo cada hora y 00:05, **limpieza de archivos 03:30**. Usan WP-Cron. Se quitó `DISABLE_WP_CRON` (según Carlitos). 🔲 Confirmar el resultado de la primera noche. Zona horaria `Europe/Madrid` 🔲. Si no salen a su hora, añadir un cron de cPanel |
| **Claves** | ✅ Clave de escritura renovada · el PUK está en el snippet · 🔲 clave de YouTube de producción |
| **Límite de PHP** | 🔲 `max_execution_time` probablemente sigue en 30; los importadores usan tandas de 25 s. Conviene 300. Aparte, el límite de subida (hoy en 30) está en investigación |
| **Versión de importadores** | 🔲 Confirmar vídeos v1.3 y podcast v1.2. Una anterior volvería a ensuciar los títulos |
| **Buscadores** | ✅ Abiertos. Vídeos con `noindex`; episodios y temporadas indexables (revisar con Search Console) |
| **Caché** | El plugin **LiteSpeed Cache no está instalado**. Lo que el código llama a `litespeed_purge_all` no hace nada. Investigación aparte (caché, optimización de Avada) |
| **Archivos de la Biblioteca** | La app marca lo que sube y borra solo lo suyo, 48 h o 7 días después de sustituirlo (ver `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.4). 🔲 Primera pasada real. Idea aparte: carpetas de FileBird para ordenar lo subido por la app |
| **Entradas de prueba** | 🔲 Borrar «TT — Santo de prueba» y similares si se ven |
| **Script suelto** | 🔲 Borrar `tt-salmo-verificar-episodios.php` de `public_html` |
| **Tipos sin documentar** | En wp-admin hay tipos que este documento no describe: Batallas, Batallas de la semana, Vídeos del Ejército, Lenguas y Libros. 🔲 Documentarlos antes de ampliar la app. (Papa León **no** es un tipo aparte: es una entrada de hombres_de_dios, ver §7e) |
| **Datos de Local** | No importar su base de datos sobre la web publicada |

---

## 9. Qué sustituye este documento

En `historico/`: `HOMBRES_DE_DIOS_ESTRUCTURA.md` · `PODCAST_ESTRUCTURA.md` · `VIDEOS_ESTRUCTURA.md` · `ORACIONES_ESTRUCTURA.md` · `conecta_estructura.md` · `GUIA_ANADIR_MOLDE_NOVEDADES.md`. Allí están los planes de pruebas.

Si una casilla con contenido dice otra cosa que este documento, **manda la casilla**.

---

## 10. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Anotar aquí el nombre exacto de la casilla de la imagen interior de las novedades y las demás casillas de «TT — Evento — Ficha».
2. Borrar la Options Page «Seminarios — Fechas».
3. Confirmar que Álvaro conectó a Avada las cinco casillas nuevas de Conecta (con Fallback) y que cambió el *Order By* de Novedades.
4. Revisar las tareas automáticas y la primera pasada de la limpieza de archivos.
5. Documentar los tipos que aparecen en wp-admin y no están aquí.
6. Papa León (v2-18): comprobar en la web publicada que el apartado 2 y la intención vacíos no dejan hueco, y que se regeneró el Critical CSS de «Hombre de Dios».

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Qué pasó la primera noche de las tareas automáticas? |
| 2 | ¿Se aplicaron los prefijos de URL? |
| 3 | ¿Qué canales de podcast están publicados? |
| 4 | ¿Los seminarios son seis o cinco, y se siguen creando también como eventos? |
| 5 | ¿Qué hay en los tipos Batallas, Batallas de la semana, Vídeos del Ejército, Lenguas y Libros? |

---

*Para la mayor gloria de Dios · tiritaito.com*
