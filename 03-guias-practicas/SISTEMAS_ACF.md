# TIRITAITO.COM — Sistemas ACF
**Mapa de lo ya construido: qué tipo de contenido, qué casillas (con su nombre exacto), qué piezas de Avada y qué trampas hay en cada sistema**
*Documento 3 de 3 de la documentación de Avada · versión 1 · aprobada por Carlitos el 29 de noviembre de 2026 · Sustituye a los registros largos de cada sistema (ver Sección 9) · **Actualizado el 2 de diciembre de 2026:** títulos limpios en el podcast (importador v1.2) y en todas las áreas de vídeo (importador v1.3)*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Para qué sirve y cuándo abrirlo

Ábrelo cuando vayas a **retocar o ampliar algo que ya existe** (Novedades, un santo, el podcast, los vídeos, una novena, Conecta cada día) y necesites el nombre exacto de una casilla o saber qué trampa ya se pisó.

| Si necesitas… | Abre… |
|---|---|
| Cómo funciona Avada, Local, tipografía, CSS maestro, lanzamiento | `AVADA_BASE.md` |
| Qué elemento de Avada uso para una necesidad nueva | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| **El nombre exacto de una casilla o cómo está montado un sistema** | **Este documento** |

**Cómo se lee:** cada sistema tiene una ficha corta. No explica por qué se decidió todo (eso quedó en los estudios de origen, que pasan a histórico); explica **qué hay, cómo se llama y qué conviene no repetir**.

**Estados:** ✅ funciona (probado en Local, incluido lo que dice Álvaro sin captura) · 🔲 pendiente o sin probar · ❌ probado y no funciona.

**Fiabilidad de las fichas:** se han montado a partir de los registros originales, de fechas distintas (podcast, 10 oct · Hombres de Dios, 3 oct · Oraciones, 10 oct · vídeos y Conecta, 20 nov). Donde un estado pueda haber cambiado desde entonces, se dice. **Los nombres de casilla son lo más fiable; los estados, lo menos.**

---

## 1. Reglas comunes (valen para todos los sistemas)

1. **Los nombres de casilla se escriben a mano.** ACF inventa un nombre a partir de la etiqueta y casi nunca coincide con el que usa el código.
2. **Una casilla con contenido real no se renombra.** El contenido quedaría huérfano y Avada no avisa: el bloque sale vacío.
3. **En «mostrar solo si» (Conditional Rendering) va el nombre técnico**, no la etiqueta. Con la etiqueta falla en silencio.
4. **Escribir siempre con `update_field()`**, y por **clave de campo** (`field_…`) si la entrada es nueva. Con `update_option()` Avada no lo ve. Las claves cambian entre Local y producción: se buscan por nombre en tiempo de ejecución, no se escriben en el código.
5. **Una relación se crea como Relación**, no como Texto (si no, Post Cards no ve nada). No bidireccional.
6. **Las Options Pages no las leen las condiciones de Avada.** Si un bloque debe desaparecer según un dato de una Options Page, se copia ese dato a una casilla de una entrada (patrón de Misa, ficha 8).
7. **Post Cards guarda filtros antiguos al editarlo.** Si algo se comporta raro tras cambiar la fuente, crea un Post Cards nuevo en vez de arreglar el viejo.
8. **El editor de Avada Live miente con lo dinámico**: lo muestra vacío o como marca literal (`{acf_text,field:…}`). Solo vale lo que se ve en la web pública.
9. **Los tipos de contenido que Post Cards debe listar tienen que ser públicos o tener «Show in Nav Menus»**; si no, no aparecen en ningún selector.
10. **Una caída de un importador nunca borra nada.** Es el criterio de diseño de los dos importadores.
11. **Los títulos que llegan de un importador se corrigen en su origen** (YouTube o Spotify), no en WordPress: los dos importadores reescriben el título de una ficha cuando cambia su contenido, y lo que se editó a mano se pierde. Ambos importadores **limpian el título al importar** (sin numeración ni marcas de canal; ver fichas 4 y 5) y conservan el original (`vid_titulo_yt` en vídeos). Para decidir qué se muestra en la web, el título **no** es el sitio donde meter el número: el número vive en su casilla (`ep_numero`, `vcr_numero`, `sem_anio`/`sem_mes`).

---

## 2. Novedades (home) — modelo hero

| | |
|---|---|
| **Tipo de contenido** | `novedad_hero` · creado desde ACF Pro (no lo registra el snippet) · `Public` apagado · REST activado · soporta solo título · sin archivo. Sustituye al tipo `novedades` y a su sistema de moldes (retirado el 3 dic 2026) |
| **Casillas (5)** | `nvh_imagen_url` (Texto, URL) · `nvh_titulo` (Texto) · `nvh_texto` (Área de texto) · `nvh_enlace` (URL) · `nvh_boton` (Texto, «Ver más») |
| **Escribe** | La app Tiritaito for Creators por `tiritaito/v1/novedades` (nunca por `/wp/v2/posts`) |
| **Lee Avada** | Post Cards en layout Carousel con el molde «TT — Novedad Hero — Tarjeta»; **ordenado por fecha descendente** |

**Orden y visibilidad:** la `fecha` de la app es la fecha de publicación de la entrada y ordena el carrusel (la más reciente primero). Ocultar = pasar a borrador (Post Cards solo pinta publicadas; si algo oculto sigue saliendo, es caché).

**Molde de la tarjeta (Álvaro, 2 dic):** Container a 100 % Width, padding 0; columna grande con la foto como Background Image dinámica («ACF Text» → `nvh_imagen_url`, Cover y Center); dentro, columna anidada con fondo translúcido y padding 30 px con Title (`nvh_titulo`), Text Block (`nvh_texto`) y Button (`nvh_enlace`, texto `nvh_boton`).

**Trampas:**
- El **Avada Slider no es dinámico**: no se conecta a ACF ni a un CPT. La vía nativa es Post Cards en Carousel (el Post Slider tampoco lee CPT).
- Al montar el molde, la web pública salió con las tarjetas **vacías** y se arregló sin saber qué lo resolvió. Si reaparece: nombre exacto de la casilla, tipo de contenido dinámico (¿«ACF Text» o «Custom Field»?) y entrada guardada y publicada.
- «Minimum Height» no aparece en la pestaña Design de la columna; sí en el Container: la altura fija de la tarjeta se pone ahí.
- Nunca se guarda una casilla por nombre en una entrada nueva: usar la clave de campo (el PHP lo hace).

**Qué desaparece:** molde, categoría y vídeo. El grupo ACF «Novedades — Campos» (molde, categoría…) queda huérfano y se borra a mano; las entradas del tipo viejo quedan en la base de datos hasta que se borren.

**Puente temporal para la app v2-08:** `GET /novedades/opciones` devuelve un único molde «hero» y ninguna categoría; POST/PUT ignoran `molde` y `categoria`. Se quita con la app v2-09.

**Sin confirmar:** si `Public` apagado impide que `novedad_hero` salga en «View Dynamic Data As» · si una **Columna entera** admite Conditional Rendering · segunda imagen a la derecha (`nvh_imagen2_url`, sin decidir) · dos columnas dentro de una columna con fondo (plan B: un Container con dos columnas y la foto de fondo en el Container) · altura fija, caja translúcida, texto blanco y móvil · degradado y ángulo por breakpoint (requisito del 17 sept, sin ajuste nativo: traspaso a Proyecto 11) · LiteSpeed.

---

## 3. Hombres de Dios (fichas de santos)

| | |
|---|---|
| **Tipo de contenido** | `hombres_de_dios` (público, sin archivo, slug `hombres-de-dios`) |
| **Layout** | «TT — HdD — Ficha del santo» (condición **All** del tipo), zona de contenido «TT — HdD — Contenido». **Un solo Layout para todos** |
| **Prefijo de casillas** | `hdd_` |
| **Idea** | Cada sección es un bloque que lee las casillas del santo y **desaparece entero si están vacías**. Añadir un santo = crear una entrada; no se toca la plantilla |

| Sección | Casillas | Desaparece si |
|---|---|---|
| Su vida | `hdd_biografia` (Área de texto, «Añadir párrafos automáticamente») | vacía |
| Discursos | `hdd_discurso_ultimo_titulo`, `_titulo_rojo`, `_texto` (WYSIWYG), `_imagen` · Repetidor `hdd_discursos` → `hdd_discurso_titulo`, `hdd_discurso_texto` | título vacío / 0 filas |
| Sus palabras | Repetidor `hdd_frases` → `hdd_frase_texto`, `hdd_frase_autor` (opcional) · fondo = imagen destacada | 0 filas |
| Vídeos | `hdd_video_url`, `hdd_video_titulo` · Repetidor `hdd_videos` → `hdd_vid_titulo`, `hdd_vid_url` | sin destacado / 0 filas |
| Podcast | `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios` (grupo aparte «TT — HdD — Podcast») | feed vacío (ver ficha 5) |

**Excepción de nombres decidida:** Vídeos mezcla `hdd_video_*` (destacado) con `hdd_vid_*` (lista). Se queda así y **no se replica**. Las subcasillas `hdd_discurso_anio` y `hdd_discurso_titulo_rojo` (dentro del repetidor) no se usan y estaban pendientes de borrar.

**Cómo está construido cada bloque (receta reutilizable):**
- Condición del bloque: Container → Conditional Rendering → *ACF Field* → casilla → *Not Equal To* → vacío (campo sencillo), o *ACF Repeater Count* → *Greater Than* → 0 (lista).
- Lista de filas: **Post Cards con Content Source = ACF Repeater** + molde propio, o **Toggles** con Select Dynamic Data → ACF Repeater.
- Vídeo: elemento YouTube con *ACF Text* en Video ID or Url (Video Facade activo). Miniaturas con **Lightbox desde una Columna** con Link URL dinámico.
- Plegado de texto largo: Collapsible / Read More nativo.

**Trampas:**
- En un molde sobre un repetidor, **«ACF Text» no lee subcasillas** y «ACF Repeater Single Value» repite la fila 1. Lo que funciona es **«ACF Repeater Sub Field»** (Post Cards) o «ACF Repeater Subfield» (Toggles).
- El molde de fábrica «Starter Blog Post Card» no lee subcasillas: hace falta uno propio, sin editar el de fábrica.
- Si el nombre de una subcasilla en el molde no coincide con el de ACF, la tarjeta sale vacía sin error.
- El Title de un Toggle admite **un solo** dato dinámico (el año va dentro del título).
- El elemento Title **sí** admite contenido dinámico en 7.16.3 (corregido el 27 oct).
- El elemento YouTube no tiene Border Radius (traspaso a Proyecto 11 si hace falta).
- En carruseles de Post Cards el punto activo solo se distingue por color.

**Pendiente:** confirmar Header y Footer del Layout (se vio el pie de ejemplo de Avada Studio) · «Show in Nav Menus» del tipo (para la portada) · decidir la barra de título de la ficha · 6 diferencias de Vídeos con el boceto · cargar los 12 santos reales · portada o rotación entre santos (**no con Post Slider**: no lee CPT; probar Post Cards).

---

## 4. Podcast (Canal → Temporada → Episodio)

*Estado de la ficha original: 10 de octubre. **Importador v1.2 (2 dic 2026): probado en Local, funciona** (títulos limpios; Salmos intactos). Comprobar que la v1.2 es la instalada también en producción el día del lanzamiento.*

**Regla única:** una entrada tiene podcast si su casilla de feed está rellena. El importador crea temporadas y episodios y rellena las relaciones; cada bloque se dibuja solo si su relación tiene más de 0 elementos.

| | |
|---|---|
| **Tipos y taxonomía** | `episodio`, `temporada` (públicos, sin archivo, **prefijo de URLs apagado**), taxonomía `canal` (solo en `episodio`) |
| **Importador** | `apps/v2/tt-podcast-importador.php` (**v1.2**), snippet PHP «Run everywhere» · Herramientas → Podcast — Importador · diario 04:30 (WP-Cron) · botón «Sincronizar ahora» |
| **Canal (santos)** | grupo «TT — HdD — Podcast»: `hdd_podcast_feed`, `hdd_podcast_caratula`, `hdd_temporadas`, `hdd_episodios` |
| **Canal (resto)** | grupo «TT — Podcast — Canal»: `pod_feed`, `pod_caratula`, `pod_temporadas`, `pod_episodios` (🔲 sin crear) |
| **Temporada** | `tmp_numero`, `tmp_canal`, `tmp_episodios`, `tmp_canal_url`, `tmp_canal_nombre`, `tmp_descripcion` (la rellena una persona). Nombre = título de la ficha; portada = imagen destacada. El importador no los toca una vez puestos |
| **Episodio** | `ep_guid`, `ep_audio_url` (URL), `ep_youtube_url` (**Texto**), `ep_imagen_url`, `ep_duracion`, `ep_numero`, `ep_temporada`, `ep_temporada_ref`, `ep_temporada_url`, `ep_texto` (**Editor**), `ep_hash` |
| **Título del episodio (v1.2)** | Se importa **sin numeración inicial** («1. », «12 - », «Episodio 3: », «Cap. 5 ») y **sin marca final** («Tiritaito», «Tiritaito Music», «Ejército de Intercesores»). **No se toca** «Salmo 23», «Día 3», «Novena…», ni un título que quedaría vacío (p. ej. solo «Episodio 5») |
| **Número del episodio** | Manda `<itunes:episode>` del feed. Si el feed no lo trae, se usa el número que llevaba el título. Si tampoco, se numera por los vecinos de fecha (con aviso). Avada pinta `ep_numero`; el título ya no lo repite |
| **Privados** | `_tt_pod_clave`, `_tt_pod_canal`, `_tt_pod_term` y `tt_podcast_importador_log` (no editar) |

**Piezas de Avada:** moldes de tarjeta «TT — Podcast — Episodio» y «TT — Podcast — Temporada» · Layouts «TT — Podcast — Temporada» y «TT — Podcast — Episodio» · bloque «Podcast» en la ficha del santo.

**Condiciones del bloque** (una por elemento): Container → `hdd_temporadas` *Count Greater Than* 0 · Post Cards de episodios → *Equal To* 1 · Post Cards de temporadas → *Greater Than* 1. Con una temporada se listan episodios; con varias, tarjetas de temporada.

**Reproductor:** elemento **Audio** de Avada con `ep_audio_url` como *ACF Link*, *Return HTML* = No. El audio sigue en Spotify.

**Trampas:**
- *ACF Relationship* u Objeto de entrada como *Button URL* **no da una dirección**: se usa una casilla URL escrita por el importador (`ep_temporada_url`, `tmp_canal_url`).
- No existe «Post Content» en el contenido dinámico; *Excerpt* corta a ~20 palabras. Por eso `ep_texto` (Editor).
- Imagen destacada en una tarjeta: elegir **Main Featured Image**.
- Una fila de tarjeta se rompe con un título largo: Column en *No Wrap*, título al 100 % (55 % en móvil), duración oculta en móvil.
- **La identidad del canal es el ID de su entrada.** Con la v1.0, renombrar el canal duplicaba todos los episodios; la v1.1 lo corrige. Cambiar el feed de entrada **vuelve a crear los episodios**.
- ✅ **Los títulos ya no llevan número ni marca (v1.2):** el número se muestra solo con `ep_numero`. Antes salía duplicado y a veces contradictorio («41. Fin del pentateuco» + 41). **Un título se corrige en Spotify**, no en WordPress. Tras instalar la v1.2, la primera sincronización reescribe los episodios una vez (es normal); los slugs existentes no cambian.
- ⚠️ **Salmos:** el snippet `tt-salmo-del-dia.php` busca el episodio por el título «Salmo N». La limpieza no lo toca, pero **no cambies a mano el título de esos episodios ni añadas texto delante**: dejarían de encontrarse. Verificación: `tt-salmo-verificar-episodios.php` (solo lectura; esperado: faltan ninguno, repetidos ninguno, sin audio ninguno).
- ⚠️ **Limitación conocida de la limpieza:** la regla de «1. Título» exige un separador (punto, dos puntos, paréntesis o guion) tras el número. Un título que empiece por una cifra seguida de punto como parte del texto («2.5 millones de…») perdería esa cifra. Es raro en nuestros feeds; si aparece, exigir un espacio tras el separador en `tt_pod_limpiar_titulo()`.
- En Charlas, la numeración **reinicia en cada temporada**; el enlace de YouTube de la charla va tras «ver en YouTube:» (antes hay enlaces de «Proyecto Biblia»); los primeros GUID son direcciones, por eso el slug usa las **8 últimas** letras.
- La agrupación por temporadas depende de `<itunes:season>` del feed: si todo es temporada 1, hay que etiquetarlo en Spotify.
- Tres averías de las pruebas: relación creada como Texto, filtros antiguos de Post Cards, un Layout editado en varias pestañas a la vez.

**Canales:** San Serafín (sincronizado, ya en su entrada real), Santa Teresita, Emiliano Tardif, Ana Catalina Emmerick, Charlas de la Biblia (3 temporadas, ~70 episodios), Rincón de Nico, Rosario (2 temporadas), Salmos (6 × 25), Adoraciones, Novenas. Falta conseguir los feeds de casi todos.

**Pendiente:** plan de pruebas P1b–P15 sin ejecutar · **prefijo de URLs** de `episodio` y `temporada` (propuesta: `/episodio/` y `/temporada/`, Sección 8) · ✅ San Serafín ya está en su ficha real (28 nov): comprobar 36/36 episodios y borrar la entrada de prueba · cron: se deja WP-Cron y se prueba el día del lanzamiento · traspasos a Proyecto 11 (botón vídeo/audio, barra del reproductor, Anterior/Siguiente) · comprobar tras sincronizar Charlas y Emmerick que `ep_numero` sale bien con la limpieza (la numeración de Charlas reinicia por temporada).

---

## 5. Vídeos de YouTube (Música, Vía Crucis, Seminarios, Lenguas)

**Idea:** cada vídeo es una ficha. YouTube manda: quien mantiene los vídeos solo trabaja en las playlists. **Un solo importador** para todas las áreas; un área nueva es una fila nueva en su tabla de ajustes.

| | |
|---|---|
| **Importador** | `apps/v2/tt-video-importador.php` (**v1.3**) · diario 05:15 · «Sincronizar ahora» y «Simular» |
| **Tipos** | `cancion` (público, página propia compartible) · `viacrucis` · `video_seminario` (**no confundir** con `seminario`, las fichas de tipo de seminario) |
| **Categorías** | `categoria_musica` · `categoria_viacrucis` · `categoria_seminario` (la asigna `tt-sem-tipo-automatico.php`, no el importador). «Todas» no es categoría: es la pestaña «All» de Avada |
| **Grupo «TT — Vídeo YouTube»** | `vid_video_id`, `vid_youtube_url` (Texto), `vid_miniatura_url` (URL), `vid_fecha_video` (Texto `AAAA-MM-DD`), `vid_comprobado`, `vid_hash` · opcionales: `vid_kids`, `vid_titulo_yt` (**obligatoria en Seminarios**), `vid_autora`, `sem_anio`, `sem_mes`, `vcr_numero` |
| **Títulos (v1.3)** | **Solo el nombre.** En **Música, Vía Crucis y Lenguas** se quitan «Tiritaito», «Tiritaito Music» y «Ejército de Intercesores» (al principio o al final) y la autora («Hna.», «Hno.», «Hermana», «Hermano» y lo que sigue, que va a `vid_autora`). Se conserva lo que no es marca, p. ej. «(XIII)» en Vía Crucis. **Seminarios:** solo «Mes Año». Sin cambios en el resto. Un caso dudoso nunca deja el título vacío: se queda el de YouTube. El original siempre está en `vid_titulo_yt`. Para corregir un título, se corrige en YouTube |
| **Qué áreas se limpian** | Las de `tt_vid_areas_titulo_limpio()` (`musica`, `viacrucis`, `lenguas`; filtro `tt_vid_areas_titulo_limpio` para añadir otra). El **área** es el texto de la columna «Área» de la fila, en minúscula: una fila de Lenguas con otra palabra no se limpia |
| **Orden** | `menu_order` nativo (Avada: *Order By* = Menu Order, ascendente). No hay casilla de orden. El orden de Vía Crucis sigue leyendo el número del título **original** de YouTube |
| **Privados** | `_tt_vid_area`, `_tt_vid_playlists`, `_tt_vid_retirada`, `_tt_vid_vaciada`, `_tt_vid_playlist` · opciones `tt_video_importador_filas` y `_log` |
| **Clave** | `TT_YT_API_KEY` en `wp-config.php` (**una distinta para Local y para producción**; nunca en el repositorio) |
| **Semáforo** | `GET /tiritaito/v1/videos/estado` (token `X-TT-Token`) |

**Reglas de YouTube que mandan en el diseño:**
- Los datos de la API solo se guardan 30 días sin refrescar: el importador refresca a diario, vacía las retiradas a los 25 días y avisa a los 10 (amarillo) y 20 (rojo).
- Una playlist **privada** no la lee una clave de API: la fila da error y nunca retira fichas por ello.
- **Error 153:** el reproductor exige la cabecera `Referer`; no suprimirla con un `Referrer-Policy` estricto.
- Freno de seguridad: si fuera a retirar más del 20 % de las fichas, se detiene.

**Piezas de Avada (probadas, 26–27 oct y 11 nov):**
- Rejilla con pestañas por categoría: Post Cards con *Show Filters*, *Number of Posts* = `-1` (con *Load More* el filtro solo ve lo ya cargado; con carrusel no hay filtros). Pestañas en orden alfabético y «All» en inglés.
- Filtrar por categoría: *Include Categories*. Filtrar por valor de casilla: *Posts By* = Custom Field (**funciona**).
- Miniatura desde una casilla URL: elemento Image con «ACF Image».
- **Lightbox: en Columna y Botón, no en Image ni en Post Card Image.** Abre, suena y se para al cerrar.
- Off-Canvas con vídeo: abre pero **no lo detiene al cerrar** (sirve para «Compartir», no para vídeo). Vídeo vivo en un carrusel: ❌ suenan varios a la vez; usa miniatura + Lightbox.
- Modal con YouTube: funciona y se para al cerrar (con ID fijo; con ID dinámico, sin probar).
- Elemento YouTube con Video Facade; **un iframe pegado en un Code Block no lo aprovecha**.
- Compartir: *Social Sharing* con el dato dinámico de la entrada. Salen etiquetas `og:` duplicadas (importador y Avada); qué usan WhatsApp y Telegram solo se sabe en producción.

**Estado (2 dic):** importador **v1.3 funciona en Local** (la limpieza de títulos de Música, Vía Crucis y Lenguas, comprobada). Fichas (a 20 nov): Música 62 (+2 en borrador), Vía Crucis 28, Seminarios 29. **Pantallas construidas: solo Música** (portada, «Todas las canciones», páginas de lista, ficha y panel de compartir). Seminarios y Vía Crucis: datos listos, pantallas sin construir.

**Trampas de los títulos limpios:**
- Un título de ficha editado a mano se pierde en la siguiente sincronización que cambie esa ficha: se corrige en YouTube.
- La primera sincronización tras instalar la v1.3 reescribe las fichas afectadas una vez (el título entra en el control de cambios). Es normal. Si el freno del 20 % saltara, **no** es por esto: los títulos no influyen en las retiradas.
- Seminarios depende de que `vid_titulo_yt` guarde el título original: el snippet de tipos busca el tipo ahí. No se toca con esta limpieza.

**Pendiente importante:**
- ⚠️ **«Frenado: iba a retirar 22 de 64 fichas»** en Música: sin causa conocida; no pulsar «Aplicar de todos modos» hasta entenderlo (y antes de exportar).
- Seminarios: panel «Más información» (Modal con 2 vídeos) + entrada «Vídeos de los Seminarios». **Probar antes que el Lightbox funciona dentro del Modal.**
- Música: por qué YouTube tiene 70 vídeos y la web carga 64.
- **Prefijos de dirección** (propuesta aprobada, Sección 8): `/cancion/`, `/viacrucis/`, `/video-seminario/` y categorías `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/`; aplicarlos antes de lanzar (después exige redirecciones de por vida).
- Rincón de Nico: ¿usa este importador o solo el del podcast? Lenguas: área decidida, **fila sin crear** (con área = `lenguas`). Semáforo en la app (Proyecto 5). Retirar de la app los generadores antiguos de YouTube al migrar.

---

## 6. Oraciones y novenas

**Oraciones** es una página-portal que lleva a siete tipos:

| Tipo | Cómo se resuelve |
|---|---|
| Adoraciones | Canal del podcast + un vídeo aparte («Adorando en silencio») |
| Rosario | Canal del podcast, 2 temporadas (Rosario y Coronilla de la Divina Misericordia) |
| Salmos | Canal del podcast, 6 temporadas de 25 (150 salmos) |
| Novenas | 8 novenas, 5 formatos (abajo) |
| Oración en lenguas | Área del importador de vídeos (playlist «Lenguas»), sin crear |
| Vía Crucis | Área del importador de vídeos, pantalla aplazada |
| Posesión mariana | Página sencilla: explicación, vídeo y oración |

**Sin decidir:** si Oraciones es una entrada por tipo o un tipo de contenido con plantilla única (para el podcast es indiferente) · el diseño del portal · Rosario juntas o separadas · cómo se presenta el vídeo de Adoraciones.

**Novenas — cinco formatos, que funcionan como recetas:**

| Formato | Qué se crea | Novenas |
|---|---|---|
| **Días de texto** | Tipo propio + grupo de casillas + molde de tarjeta + portada (página) + 9 entradas. Post Cards en **carrusel** (1 tarjeta, flechas y puntos, sin autoplay), *Order By* = número del día, numérico y ascendente | Espíritu Santo, Sagrados Corazones, Inmaculada |
| **Oración única** | Una página con imagen y oración (duplicable) | San José, Lourdes |
| **Podcast** | Nada nuevo: es una temporada de un canal; su página es la de temporada. Solo una tarjeta en el portal | Santa Teresita, Divina Misericordia |
| **Vídeo** | Una página con un vídeo y su texto | Pentecostés |
| (lista de YouTube) | descartada para la Inmaculada | — |

**Convención (días de texto):**
- Tipo de contenido: `novena_<tema>`, **máximo 20 caracteres**, público, sin archivo. Reales: `novena_espiritu`, `novena_corazones`, `novena_inmaculada`.
- Prefijo de casillas de tres letras: `nes_`, `nsc_`, `nin_`. Casilla: `<prefijo>_<apartado>_<campo>`; el día, `<prefijo>_dia`; el vídeo, `<prefijo>_video` (Texto).
- Grupo y molde se llaman igual: «TT — Novena <Tema> — Día».
- **Casillas por día (propuesta, sin sellar):** `nes_dia`, `nes_video`, `nes_meditacion_texto`, `nes_cita_texto`, `nes_cita_autor` · `nsc_dia`, `nsc_video`, `nsc_cita_texto`, `nsc_cita_referencia`, `nsc_palabra_texto` · `nin_dia` (creada), más `nin_imagen`, `nin_video` por decidir. Solo `novena_inmaculada` y `nin_dia` constan como creadas.

**Reglas propias de las novenas:**
- **El orden de los apartados de un día es el orden en que se reza**: no se cambia sin permiso.
- **Los textos de las oraciones son sagrados**: no se resumen ni se corrigen por cuenta propia (para pruebas, texto de relleno).
- Cada parte del molde es autónoma (su título va dentro); no alternar fondos por posición.
- **Tabs descartado** (frágil); alto fijo con scroll interno aceptado, sin probar (¿admite `vh`?, ¿teclado?, ¿móvil real?).
- No hay contador «Día N de 9»: cada tarjeta lleva su etiqueta, leída de la casilla del número.

**Sin probar:** deslizar con el dedo en móvil real · orden numérico 1, 2, 10 · vídeo del día dentro del carrusel (¿sigue sonando al pasar?; si sí, miniatura + Lightbox) · el efecto de cristal (Backdrop Filters) de las tarjetas · qué se ve si alguien abre la dirección de un día suelto.

**Estado (10 oct):** Carlitos indica que las novenas están construidas, pero los resultados de pruebas no llegaron (fichas con «[RELLENAR]»). Trátalas como «declaradas», no probadas. **Contenido por revisar antes de cargar:** títulos «[TÍTULO DEL DÍA N]», tildes y la errata «Jn 15, 15» (lo corrige el equipo editorial, no Álvaro).

---

## 7. Conecta cada día

**Seis botones, siempre en este orden:** Ejército · Hora de la brisa · Mensaje de la Virgen · Misa · Salmo del día · Lenguas. (Tip, Promesa y Habla por la palabra están en la home, en «Dios te habla»; «Elige tu santo» sigue sin sitio.)

### 7.1 El selector (sustituye a Tabs)

Tabs rompía el diseño con bloques grandes. Ahora: **6 botones + 6 bloques normales + un script pequeño**.

| Pieza | Nombre |
|---|---|
| Barra de botones (Container con 6 columnas) | clase `tt-selector` |
| Cada botón (Botón de Avada, sin enlace) | `tt-boton-<nombre>` |
| Cada contenido (un Container) | `tt-panel-<nombre>` |
| Nombres | `ejercito`, `brisa`, `virgen`, `misa`, `salmo`, `lenguas` |
| Script | un Code Block en la última columna de la barra |

- **Si añades o quitas una sección, toca a la vez tres sitios:** script, CSS y bloques. Si no, se descuadra.
- Sin JavaScript (o dentro del editor Live) se ven los seis bloques a la vez: es lo esperado, nunca una pantalla en blanco.
- Al cambiar de botón se pausan solos los vídeos y audios del bloque oculto; los vídeos de YouTube necesitan `enablejsapi=1`.
- **LiteSpeed:** excluir el texto `data-tt-sel` de minificado, combinado, aplazado y retraso de JavaScript.
- ⚠️ **El CSS y el script del selector siguen sin estar en `avada-custom-css.css`** (comprobado en la v022 del 28 nov: no aparece `tt-selector`, `tt-panel` ni `data-tt-sel`), aunque la ficha de Conecta dice que sí. Si solo están pegados en Avada, las dos copias no son idénticas. El bloque de Tabs de Conecta (`#tt-conecta-tabs`) sigue en el archivo y probablemente ya no se usa.

### 7.2 De dónde sale cada contenido

| Sección | Fuente | Casillas / piezas | Quién lo sube |
|---|---|---|---|
| **Ejército** | Options Page «Ejército — Contenido semanal» (grupo «TT — Ejército — Semana», 28 casillas: título, intenciones, vídeo e imagen × 7 días) | Siete columnas (lunes a domingo); un script enseña solo la de hoy (hora de Madrid). Vídeo como `https://www.youtube.com/watch?v=…` (no `youtu.be`), en ventana flotante | Se rellena una vez al año |
| **Brisa, Virgen, Lenguas** | Options Page «Devocional — Contenido Diario» | `virgen`, `virgen_fecha` (obligatoria), `brisa`, `brisa_autor`, `lenguas_url` (en la API van con prefijo `tt_`) | La app, a diario. Si no se sube nada, se queda lo del día anterior |
| **Misa — lecturas** | Evangelizo, automático | `tt-misa-lecturas.php` (**v1.2**, cada hora, todo-o-nada) → entrada «Conecta cada Día» (**ID 5514 en Local**), grupo «Misa — Lecturas»: `misa_fecha`, `misa_primera`, `misa_primera_cita`, `misa_salmo`, `misa_salmo_cita`, `misa_segunda`, `misa_segunda_cita`, `misa_evangelio`, `misa_evangelio_cita`, `misa_fuente` (opcional) y, nuevas en la v1.2 y opcionales, los títulos litúrgicos `misa_primera_titulo`, `misa_salmo_titulo`, `misa_segunda_titulo`, `misa_evangelio_titulo` | Nadie |
| **Misa — homilía** | Options Page «Devocional» | `homilia_texto`, `homilia_audio`, copiadas a la entrada («Conecta — Homilía»: `cd_homilia_texto`, `cd_homilia_audio`) porque las condiciones no leen Options Pages. **Se vacía sola a las 48 h** sin renovar; sin fecha | La app |
| **Salmo del día** | Evangelizo da el número; el audio es el episodio «Salmo N» del podcast Salmos | `tt-salmo-del-dia.php` → Options Page «Salmo del día»: `salmo_hoy_numero`, `salmo_hoy_titulo`, `salmo_hoy_audio_url`, `salmo_hoy_fecha` · endpoints `/tiritaito/v1/salmo/hoy` y `/salmo/sync` · guarda 7 días de adelanto | Nadie |

**Misa v1.2 (3 dic 2026):** el título litúrgico («Lectura del libro de Isaías») se construye con la tabla `tt_misa_libros()` a partir del nombre del libro que da Evangelizo; si un libro no está en la tabla, **no inventa**: guarda el nombre tal cual y deja un `AVISO` en el registro. Si Evangelizo y la referencia discrepan en el número de una carta, manda la referencia. **El salmo se muestra como «Salmo responsorial» más las estrofas, sin la respuesta repetida** (Evangelizo no la incluye; decisión del 3 dic). Los textos fijos («Palabra de Dios», «Te alabamos, Señor», «Palabra del Señor», «Gloria a ti, Señor Jesús») no los guarda el snippet: son texto fijo en Avada. Si `tt_conecta_page_id` apunta a una entrada que no existe, el snippet escribe `ERROR` en el registro y no guarda en el vacío. ⚠️ La tabla de fórmulas está escrita de memoria: faltan por revisar profetas menores, Eclesiástico y Lamentaciones; la tiene que revisar alguien que conozca el leccionario español. Auditor sin escribir nada: `wp eval "echo tt_misa_auditar( 30 );"`.

**Diagnóstico si falla (Site Shell de Local):** `wp option get tt_conecta_page_id` (debe devolver 5514) · `wp post meta get 5514 misa_fecha` (la fecha de hoy) · `wp option get tt_misa_log` · `wp cron event list` (debe salir `tt_misa_tick` cada hora) · `wp eval "echo tt_misa_sincronizar() ? 'OK' : 'FALLO';"` para forzarlo.

**Salmo del día y los títulos del podcast (2 dic):** el snippet busca el episodio por una expresión que exige que el título **empiece por «Salmo N»**. La limpieza de títulos del importador del podcast (v1.2) no toca ese formato, y si Spotify trajera «23. Salmo 23» lo dejaría en «Salmo 23», que es el que el snippet encuentra. No cambies a mano esos títulos. Comprobación: `/wp-json/tiritaito/v1/salmo/sync` (`numero_hoy` coincide con el salmo de hoy; sin «AVISO: no hay episodio publicado» en el log) y `tt-salmo-verificar-episodios.php`.

**Crédito en la web:** bajo las lecturas, «Lecturas: Evangelizo.org» con enlace, y debajo un texto que lee `misa_fuente` (oculto si está vacío). Permiso de Evangelizo: decidido el 25 nov que no hace falta pedirlo.

**Datos de Local en producción:** la migración se hace importando la base de datos de Local, así que **la entrada «Conecta cada Día» conserva su ID (5514 en Local; la 3572 de antes ya no existe)** y también los grupos y las asignaciones. Solo hay que **verificar** que la opción `tt_conecta_page_id` coincide con el ID de la entrada **importada** y que «Misa — Lecturas» y «Conecta — Homilía» siguen asignados a esa entrada (en una revisión estaba asignado a otra y el editor mostraba las casillas vacías). Habría que indicar un ID nuevo solo en un WordPress limpio.

**Trampas:**
- Un **mismo identificador repetido** en varias columnas rompe el selector (pasó al duplicar columnas: siempre se veía el lunes). Al duplicar, cambia el ID.
- La condición de fecha nativa de Avada no filtró por día; el día lo elige el script.
- Tabs no admite columnas con condición dentro.
- **El script del selector vive en un Code Block:** el ajuste «Disable Code Block Encoding» de Avada debe estar sin marcar y el bloque no debe llevar direcciones de Local (`AVADA_BASE.md`, Sección 7.3).
- El aviso `ultimo_error` del Salmo sigue mostrando el error viejo tras recuperarse (cosmético). Los días sin salmo en el Reader (p. ej. un cántico) dejan las casillas vacías.
- **El audio del Salmo no sonaba en Safari de Mac** (sí en Chrome), sin causa conocida. Probar en iPhone real antes de lanzar.
- Quedan en la base el tipo de contenido y el grupo antiguos del Ejército (`ejercito_dia`): se borran cuando se dé por bueno el sistema nuevo. Quitar también el relleno grande (150/210 px) de columnas de las pruebas del Ejército.

---

## 7b. «Dios te habla» (home): Tip / Promesa, Habla por la palabra y Elige tu santo

### Tip / Promesa del día
| | |
|---|---|
| **App** | Módulo «Dios te habla» de la app V2 (v2-08): sube un Tip o una Promesa al día por `/tiritaito/v1/datos` (`TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.2) |
| **Casillas ACF** | Grupo «Dios te habla — Hoy», ubicación Page = Inicio: `dgh_tipo` (Select `tip` / `promesa`, retorno Valor, sin valor por defecto; conviene «Permitir nulo» para que guardar la página a mano en wp-admin no fuerce «tip»), `dgh_imagen` (Texto, URL), `dgh_fecha` (Texto AAAA-MM-DD) |
| **Avada** | Dos Off-Canvas, «TT — DGH — Tip» y «TT — DGH — Promesa» (Display on Entire Site), cada uno con la imagen leída de `dgh_imagen`. En la columna derecha de «Dios te habla» hay dos imágenes; cada una lleva la condición `dgh_tipo` (tip / promesa) **puesta en la propia imagen, no en la columna**: solo se ve la que toca y la otra no deja hueco |
| **Trampa** | Las condiciones de Avada **no leen las Options Pages**. Álvaro lo comprobó con la condición correcta y las casillas rellenas; con las casillas en la página de Inicio funciona. Por eso no viven en la Options Page |
| **Pendiente** | Probar el PHP en el Local real; borrar `dgh_*` de la Options Page «Devocional»; decidir qué se ve si hoy no se ha subido nada (hoy se queda lo último subido; `dgh_fecha` existe para eso, pero Avada no la usa todavía); purga con LiteSpeed |

### Habla por la palabra
| | |
|---|---|
| **Piezas** | Off-Canvas «TT — Habla por la palabra» (tipo Popup, todo el sitio) abierto desde una Image; Title, 2 Text Block (cita y referencia), 3 Button y un Code Block con el script `tt-habla-js`. Citas: `/wp-content/uploads/citas/citas-biblicas-cee.json` (500) |
| **Qué hace** | «Pide una palabra» (cita al azar distinta de la anterior), «Guarda tu palabra» (PDF A5) y «Compartir» (enlace a «Dios te habla», sin cita). Decisión de Carlitos del 2 dic; sustituye a la Opción C (enlace por cita y QR) |
| **Ganchos CSS** | `tt-habla-abrir` (Image), `tt-habla-invitacion` (Title), `tt-habla-cita` y `tt-habla-referencia` (Text Blocks), `tt-habla-pedir`, `tt-habla-guardar` y `tt-habla-compartir` (Buttons). Los da Proyecto 11 |
| **Trampa (3 dic)** | **Al sustituir o duplicar un elemento en Avada se pierde su Clase CSS.** Se perdieron las clases `tt-habla-*`, los botones quedaron como enlaces vacíos que suben al inicio de la página y el script no encontraba nada. El script ahora dice en la consola **cuál** falta. Si una pieza con script deja de actuar sin error, mirar primero la consola y las clases |
| **Pendiente** | Ancla `dios-te-habla` en la home; pruebas en móvil real, tablet y menú de compartir; `RUTA_JSON` y exclusión de `tt-habla-js` de LiteSpeed en producción; el PDF es una imagen (no accesible); revisar las 500 citas contra la Biblia; licencia y crédito del texto («cee») |

### Elige tu santo
| | |
|---|---|
| **Piezas** | Off-Canvas tipo Popup «Elige tu santo» (página de prueba «Prueba — Elige tu santo»): Image con la clase `tt-santo-imagen` (sin enlace ni Lightbox), botón «Guardar imagen» con `tt-santo-guardar` (Button URL `#`) y un Code Block con el script. Imágenes: `/wp-content/uploads/santos/santo-001.webp` … `santo-082.webp`; en el script `TOTAL = 82` |
| **Qué hace** | Al abrir sale un santo al azar; al pulsar la imagen (o Intro / Espacio) sale otro, sin repetir el anterior; «Guardar imagen» descarga el que se ve; si una imagen no carga, sale un mensaje y el botón se apaga |
| **Incidencia (28 nov)** | Dejaron de aplicarse el centrado, el ancho y el redondeo: la clase estaba puesta pero no cargaba ninguna regla `tt-santo` en la web. Se resolvió **volviendo a pegar el CSS completo y vaciando la caché**. Causa sin confirmar (¿pegado incompleto o caché?) |
| **Pendiente** | La ubicación sigue sin decidirse |

---

## 8. Cosas que cruzan varios sistemas (antes de lanzar)

| Tema | Qué hacer |
|---|---|
| **Prefijos de URL** | ✅ Propuesta aprobada: el nombre del tipo, en singular y sin tildes: `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`; categorías con guion: `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/`. Así no choca con una página llamada «Rosario» ni hay que inventar nombres. Aplicar **antes** de lanzar y guardar los enlaces permanentes: cambiarlo después rompe los enlaces compartidos |
| **Tareas programadas** | Podcast (04:30), vídeos (05:15), Misa (cada hora) y Salmo (cada hora y 00:05, hora de Madrid) dependen de WP-Cron. **Decidido:** se deja WP-Cron como está; se prueba el día del lanzamiento (Salud del sitio y un evento de prueba) y se vigila la primera noche. Solo se añadiría un cron de cPanel si las tareas no salen a su hora. Comprobar también la zona horaria de WordPress (`Europe/Madrid`) |
| **Claves y token** | Clave de YouTube propia de producción; **sustituir el token** de escritura antes de activar nada |
| **Versión de los importadores** | Antes de exportar la base de datos de Local, comprobar que los snippets instalados son **vídeos v1.3 y podcast v1.2** (títulos limpios). La base de datos viaja con los títulos ya limpios; si en producción se instala una versión anterior, la primera sincronización los volvería a ensuciar |
| **Plan de lanzamiento** | Jornada única: retirada de la web vieja del servidor con copias fuera, ensayo en `staging.` y promoción ese mismo día si sale bien. Detalle en `INVESTIGACION_MIGRACION_LANZAMIENTO.md` |
| **Entradas de prueba** | El feed de San Serafín **ya está en su entrada real** (28 nov). Comprobar 36/36 episodios y sin duplicados, y después borrar «TT — Santo de prueba» y similares **antes** de exportar |
| **Buscadores** | Las fichas de vídeo llevan `noindex`. **Episodios y temporadas: indexables** por defecto (se revisa tras unas semanas de Search Console). Comprobar que «Disuadir a los buscadores» no viaja marcado desde Local |
| **ACF en producción** | Con la base de datos de Local importada, **los tipos, taxonomías y grupos llegan ya hechos**, con los mismos nombres. Comprobar que ACF Pro tiene la misma versión y guardar los enlaces permanentes. Solo habría que recrearlos a mano en un WordPress limpio |

*El plan completo de lanzamiento está en `INVESTIGACION_MIGRACION_LANZAMIENTO.md` y las implicaciones de Avada, en `AVADA_BASE.md`.*

---

## 9. Qué sustituye este documento

Aprobado el 29 de noviembre: estos registros pasan a `historico/` (sus estudios de origen se quedan como constancia):

`HOMBRES_DE_DIOS_ESTRUCTURA.md` · `PODCAST_ESTRUCTURA.md` · `VIDEOS_ESTRUCTURA.md` · `ORACIONES_ESTRUCTURA.md` · `conecta_estructura.md` · `GUIA_ANADIR_MOLDE_NOVEDADES.md`

**Lo que se pierde a propósito:** los planes de pruebas paso a paso (P0–P15, M0–M24), los inventarios de 70 preguntas abiertas, los prompts para Carlota y Álvaro, las fichas de novenas recibidas con «[RELLENAR]» y el detalle de las decisiones D1–D12. Si alguna vez hace falta una prueba concreta, está en el histórico.

**Cuándo saltarte este documento:** si una casilla ya tiene contenido real y el documento dice otra cosa, manda la casilla. Si algo aquí está marcado 🔲 y lo has visto funcionar, créete tu prueba y actualízalo.

---

*Para la mayor gloria de Dios · tiritaito.com*
