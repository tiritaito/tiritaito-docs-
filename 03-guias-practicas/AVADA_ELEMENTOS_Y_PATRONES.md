# TIRITAITO.COM — Avada: elementos y patrones
**«Tengo esta necesidad: ¿qué elemento de Avada la resuelve, cómo se configura y qué trampas hay?»**
*Documento 2 de 3 de la documentación de Avada · versión 1 · aprobada por Carlitos el 29 de noviembre de 2026 · Sustituye a `CATALOGO_ELEMENTOS_AVADA.md` y `CUADERNO_DEL_CONSTRUCTOR.md` · La parte de CSS queda pendiente de la nueva versión del CSS maestro*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

Ábrelo cuando **vayas a construir una pieza**. Está organizado por necesidad, no por nombre de elemento.

| Si necesitas… | Abre… |
|---|---|
| Qué elemento uso, cómo se configura, qué trampas hay | **Este documento** |
| Cómo funciona Avada, Local, tipografía, colores, lanzamiento | `AVADA_BASE.md` |
| El nombre exacto de una casilla o cómo está montado un sistema | `SISTEMAS_ACF.md` |

**Tres niveles de certeza** (nada más):

| | Significa |
|---|---|
| ✅ | Funciona: probado en Local con contenido real de Tiritaito (incluye lo que dice Álvaro sin captura) |
| 🔲 | Documentado por Avada, o intuido, **sin probar** aquí |
| ❌ | Probado y no funciona, o decidido no usarlo |

**Tres principios, sin rigidez:**
1. **Antes de escribir código, mira si lo resuelve un elemento nativo, solo o con ACF.** Es lo que casi siempre ha pasado: Avada resuelve más de lo que parece; lo difícil suele ser saber en qué pestaña está.
2. **Este documento recoge decisiones y hallazgos, no valores de ajustes.** Los valores reales de Global Options viven en `avada-global-options.json` (el export). Cuando una tabla de aquí y el export no coinciden, **manda el export**.
3. **Lo probado en Local manda sobre este documento.** Si ves algo funcionar o fallar distinto, créete tu prueba y anótalo en la Sección 12.

---

## 1. Cómo elegir (cuatro preguntas, en este orden)

1. **¿Lo hace un elemento nativo?** (Secciones 2–7.) Úsalo.
2. **¿Lo hace un elemento nativo con datos de ACF (Dynamic Content)?** (Sección 2 y `SISTEMAS_ACF.md`.) Úsalo.
3. **¿Es un efecto visual (borde, sombra, degradado, hover…)?** Mira primero la Sección 6: casi siempre está en una pestaña del propio elemento (Diseño, Fondo o Extras).
4. **Solo si de verdad no está:** consulta la Sección 11 (cuando hace falta código) antes de inventar nada.

**Dónde vive una pieza reutilizable** (si hay que repetirla):
- Idéntica en todas partes (footer, CTA fija) → elemento **Global** de la biblioteca.
- Misma estructura, contenido distinto, lo mantiene el equipo editorial → elemento **Guardado** (cada copia es independiente; si cambia el diseño, hay que entrar copia a copia).
- Entradas de un mismo tipo con secciones que cada una usa o no (santos) → **Layout único + CPT + ACF + «mostrar solo si»**.
- Contenido que llega de un feed externo → CPT + relaciones + importador.
- Lógica de servidor o datos en tiempo real → shortcode o snippet PHP (último recurso).

---

## 2. Listados y contenido dinámico

### 2.1 Rejilla o lista de tarjetas con contenido dinámico → **Post Cards**

- ✅ Es el elemento para cualquier tipo de contenido propio (CPT), páginas y entradas. Ya en uso: Novedades, Hombres de Dios, podcast, Música, Libros, Películas, novenas.
- ✅ **Ordena** de forma nativa por una casilla ACF (fecha, número) o por *Menu Order* (numérico: 2 antes que 10).
- ✅ **Filtra por categoría** (*Include Categories*) y **por valor de casilla** (*Posts By* = Custom Field). Los documentos antiguos decían que lo segundo no funcionaba: sí funciona (Avada 7.16.3).
- ✅ **Fuente = *ACF Relationship*** para tarjetas de una lista de entradas enlazadas, y **= *ACF Repeater*** para las filas de un repetidor.
- ✅ **Solo pinta entradas publicadas**: pasar a borrador oculta de verdad (así se «oculta» una novedad).
- ✅ Tarjetas alternas (la primera más grande) existen desde Avada 7.12 🔲 sin probar.
- ❌ Post Cards no tiene controles nativos de capas de imagen en ningún layout.

**Pestañas de filtro (*Show Filters*) en rejilla:**
- ✅ Funcionan con una taxonomía propia, pero **solo con *Number of Posts* = `-1` y *Pagination* = None** (trae todo). Con *Load More* o scroll infinito el filtro solo ve lo ya cargado y muestra filtros incompletos (hallazgo con Libros, 14 nov).
- Avada añade su pestaña «All» (en inglés); si creas además una categoría «Todas», salen duplicadas. «Yes without All» quita «All», pero entonces la página abre en la primera categoría.
- Las pestañas salen en **orden alfabético**, sin ajuste de orden ni de pestaña inicial.
- ❌ Con layout **Carousel no hay filtros**.
- Rendimiento: sin problema hasta ~100 libros con Lazy Load y Optimize Offscreen Rendering; usar un tamaño de portada mediano, no el original; replantear (una página por categoría) si el catálogo pasa de ~200–300.
- ❌ Descartado: un script en un Code Block que fuerza la carga por tandas (depende del funcionamiento interno de Avada y puede romperse con una actualización sin dar error).

**Páginas normales como fuente de un carrusel de tarjetas:** Post Cards admite «posts, pages, products o custom post types». Como WordPress no da categorías a las Páginas, la vía sin plugins es: *Orden* (1, 2, 3…) en Atributos de página de cada candidata, y en Post Cards *Posts By* = All + *Number of Posts* exacto + *Order By* = Menu Order + ascendente. ⚠️ Una página nueva con número de orden bajo puede colarse en el listado. 🔲 Pendiente de probar el resultado visual.

**Miniatura desde una casilla URL:** elemento **Image** con contenido dinámico «ACF Image». «Post Card Image» no ofrece leer una URL. ✅

**Tarjeta entera como enlace:** Column → Link URL → icono de discos apilados (no la cadena) → *Permalink*, con Before / After / Fallback vacíos. ✅

### 2.2 Carrusel de tarjetas (por ejemplo, los 9 días de una novena)

→ **Post Cards, layout *Carousel***, 1 tarjeta visible, flechas y puntos, sin autoplay, *Order By* = casilla del número (numérico, ascendente).
- ✅ Funciona en Novedades y en «Sus palabras» (autoplay sobre un repetidor).
- 🔲 Sin probar: deslizar con el dedo en un móvil real; que el orden sea 1, 2, 10 y no por fecha.
- ❌ Límites: el punto activo solo se distingue por color (no hay opción de alargarlo; confirmado contra todas las opciones de navegación); no hay contador «Día N de 9» (cada tarjeta lleva su etiqueta, leída de la casilla).
- **Vídeo vivo dentro de un carrusel: ❌** pueden sonar varios a la vez y sigue sonando al deslizar. Usa miniatura + Lightbox.

### 2.3 Rotar entre entradas distintas (portada de santos)

- ❌ **Post Slider no lee CPT**: confirmado contra el panel real, solo funciona con categorías estándar. Para una portada de santos, usa **Post Cards**.
- ⚠️ No confundir con **Options → Slideshows**, que solo controla cuántas imágenes puede tener **una misma entrada** (mini-carrusel dentro de una ficha). Esta confusión se cometió y corrigió dos veces.
- 🔲 Pendiente confirmar que «Show in Nav Menus» está activo en el tipo `hombres_de_dios` para que Post Cards lo pueda listar.

### 2.4 Que un bloque desaparezca si no hay contenido → **Conditional Rendering Logic**

Pestaña **Extras** de Container, Columna y de muchos elementos (YouTube, Post Cards, Text Block, Video…).

- ✅ Cuando la condición no se cumple, el elemento **no forma parte del HTML** (comprobado con Ctrl+U): no deja hueco ni rastro.
- ✅ Condiciones útiles: *ACF Field* (campo sencillo, «no igual a» vacío), *ACF Repeater Count* (lista, «mayor que» 0), ***ACF Relationship Count*** (Equal To, Greater Than…), y *ACF Field `molde` igual a …* (moldes de Novedades).
- **Una sola condición por elemento, y basta.** El nombre del campo es el **técnico exacto**, nunca la etiqueta.
- ✅ Funciona también **dentro** del molde de una tarjeta (p. ej. autor opcional).
- ⚠️ El propio panel avisa que *«Server cache can interfere with results»*: con LiteSpeed, prueba con la caché activa antes de fiarte para contenido que cambia a diario.
- 🔲 Sin confirmar: si una **Columna o Nested Columns entera** lo admite (decide si basta un bloque por molde o hay que poner la condición en cada elemento).
- ❌ Las condiciones de Avada **no leen Options Pages**: copia el dato a una casilla de una entrada (ver `SISTEMAS_ACF.md`, Misa).

### 2.5 Listas dentro de una ficha

- **Acordeón alimentado por un repetidor sin Post Cards:** Toggles → Select Dynamic Data → ACF Repeater; un hijo = plantilla repetida por fila. ✅ (el Title de un Toggle admite un solo dato dinámico: el año va dentro del título).
- **Texto largo recortado:** Collapsible / Read More nativo, o *Collapsed Height* sobre una rejilla de Post Cards («Ver más»). ✅
- **Texto completo de la entrada en un Layout de un tipo propio:** ❌ no existe «Post Content» en el contenido dinámico del Text Block y *Excerpt* corta a ~20 palabras y aplana los párrafos. Usa una **casilla de tipo Editor** (`ep_texto`).
- **Enlazar un botón a una entrada guardada en una casilla:** ❌ *ACF Relationship* y Objeto de entrada no devuelven una dirección. Usa una casilla URL escrita por el importador.
- **Un título con contenido dinámico:** el elemento **Title SÍ admite Dynamic Data** en 7.16.3 (corregido el 27 oct); el Text Block también sirve.

### 2.6 Próximos eventos → **Events** (feature de Avada)

- ✅ Se puede usar tal cual: listado con filtro, ficha con imagen, compartir y meta. No hace falta construir nada.
- ⚠️ Sin resolver: ¿«Avada Builder Elements → Events» (estilo de la tarjeta suelta) y «Options → Events Calendar» (archivo/calendario) son el mismo panel o dos? Y si la tarjeta lleva texto de contexto (*Events Text Display*, hoy «No Text»). Confírmalo en Local antes de cerrar la pieza.

---

## 3. Piezas de contenido

| Necesidad | Elemento | Certeza y notas |
|---|---|---|
| Acordeón «¿Qué es X?» | **Toggles** (Boxed Mode) | ✅ En uso (Ejército, Rincón de Nico). El radio de esquinas no sale en su panel (hoy va por CSS global). Un toggle con vídeo + texto 50/50 necesita CSS propio |
| Tarjetas que giran | **Flip Boxes** | ✅ En uso en «Qué hacemos» (requirió un parche de CSS). Migración recomendada a largo plazo: **Column + Title + Text Block** (padding nativo, tarjeta entera enlazable sin código). 🔲 Sin estilo revisado |
| Pestañas | **Tabs** | ❌ Descartado para novenas y Conecta cada día (frágil con bloques grandes). Conecta usa un selector propio (ver `SISTEMAS_ACF.md`). ✅ Sigue siendo válido para casos simples como «Profundiza más» |
| Carrusel de imágenes | **Image Carousel** (5 layouts, autoplay, swipe, lightbox) | ✅ Confirmado en documentación. 🔲 Sin estilo revisado de «Carousel» como entrada propia |
| Carrusel con vídeo | **Avada Slider** (imagen y vídeo por diapositiva) | 🔲 Mejor candidato si mezcla vídeo; sin revisar |
| Galería con «Cargar más» | **Gallery** | ✅ «Cargar más», 3 columnas. Hover «None» (¿intencionado?) |
| Vídeo autoalojado | **Video** | ✅ Para YouTube se usa el elemento YouTube, no este |
| Vídeo de YouTube | **YouTube** + *Video Facade* | ✅ Solo muestra la miniatura hasta pulsar. **Un iframe pegado en un Code Block no aprovecha la fachada.** ❌ Sin Border Radius propio |
| Audio / reproductor del podcast | **Audio** con `ep_audio_url` como *ACF Link*, *Return HTML* = No | ✅ Con *Controls Color Scheme* = Light, iconos y tiempos salen blancos sobre gris claro; con Dark se leen pero la barra queda gruesa. Sus campos de Design solo afectan a ese elemento |
| Testimonios | **Testimonials** | ✅ Configurado. 🔲 Sin decidir si encaja frente a Post Cards o texto estático en el Ejército (depende del volumen) |
| Iconos | **Icon** | ✅ Circular (50 %), hover rojo |
| Contadores | **Counter Boxes** | 🔲 Sin caso de uso |
| Botón | **Button** | ✅ Poppins, radio 15 px. Bevel y Border sin efecto con tipo «Flat» y borde 0 |
| Imagen | **Image** | ✅ Radio global 0, cada imagen lleva el suyo |
| Título de sección | **Title** | ✅ Sin separador; márgenes 10/0/15/0 |
| Texto en varias columnas | **Text Block** | ✅ Desactivado (1 columna) |
| Aparición al hacer scroll | **Animations** | ⚠️ «Desktop Only»: en móvil no se ven; decisión de equipo pendiente |
| Columnas y contenedores | **Column**, **Container** | ✅ Márgenes y espaciado por defecto. **Legacy Container Support = Off** (decisión correcta en un sitio nuevo). 100% Height: poco probable que se use |

---

## 4. Ventanas emergentes y vídeo

### 4.1 Lightbox (motor: iLightbox)

- ✅ **Dónde existe «Link Target = Lightbox»:** **Columna** y **Botón** (probado con vídeo en Columna: abre, suena y se para al cerrar). **No** en Image ni en Post Card Image. También: Lightbox Element, Image con «Image Lightbox: Yes» + Gallery ID, Image Carousel, Gallery (por defecto), Slider, Post Slider (solo layout Attachment).
- **Trampa del «#» (causa confirmada con el inspector):** si el enlace de quien dispara el Lightbox se queda en `#` con Target = Lightbox, iLightbox lo carga como iframe de la propia página y **todo el sitio aparece dentro de la caja**. Pon siempre la dirección real del vídeo o la imagen.
- El Lightbox Element no tiene opciones globales propias: hereda todo de **Options → Lightbox**. Ese panel tiene 7 skins (Light, Dark, Mac, Metro Black, Metro White, Parade, Smooth).
- ⚠️ El catálogo antiguo decía «Metro White, opacidad 0,90»; **el export del 14 nov tiene `mac` y 0,72**. Valor real: el export. (Recuerda que un skin oscuro choca con el principio de marca «nunca modo oscuro».)
- Clases reales de este iLightbox (del DOM vivo): `.ilightbox-overlay` (fondo), `.ilightbox-holder`, `.ilightbox-container` (la caja, para el radio), `.ilightbox-toolbar` con `.ilightbox-close`/`-fullscreen`/`-play`, `.ilightbox-next-button`/`-prev-button`, `.ilightbox-social`. Avada trae un fork de iLightbox: los tutoriales genéricos pueden usar otros nombres.
- La personalización más allá de los skins (colores de botones, radio) no tiene campo nativo: es CSS.
- 🔲 «First Featured Image of Every Post» (comportamiento): sin comprobar qué pasa al navegar entre dos entradas.

### 4.2 Modal

- ✅ Elemento para **contenido libre** (no solo imagen o vídeo). Campos (pestaña General): *Name of Modal* (**único**, nunca genérico como «video» o «header»: choca con clases de Avada), *Heading*, *Size* (Small/Large), *Background Color*, *Border Color*, *Show Footer*, *Contents of Modal* (editor simple; lo potente es **anidar elementos reales** dentro del Modal en el canvas), clase e ID. Extras: Conditional Rendering.
- **Cómo se abre:** el campo *Modal Window Anchor* de un Botón (u otros elementos como Tagline Box), el elemento *Modal Text/HTML Link* o un enlace personalizado de menú. **Los tres deben llevar exactamente el mismo valor** que *Name of Modal*.
- Está construido sobre el modal de Bootstrap (`modal fade`). Cada modal fija en línea `--awb-border-color` y `--awb-background` (este último es el **fondo oscuro de detrás**, no el color de la caja).
- El Modal cubre todo el viewport y centrado: **no** replica un «velo solo sobre el bloque», como dibujaba el boceto de Seminarios (el equipo lo aceptó).
- ✅ Hay ya 5+ modales de seminarios construidos (patrón `modal-N modal-sem-{slug}`).
- ✅ YouTube dentro de un Modal: abre, suena y se para al cerrar (con ID fijo). 🔲 Con ID dinámico, sin probar.
- 🔲 **Pendiente que desbloquea Seminarios:** probar el **Lightbox anidado dentro de un Modal**. Avada dice que se pueden anidar elementos, pero no cita explícitamente este caso.

### 4.3 Off-Canvas (menú móvil y paneles)

- ✅ Es el método actual de Avada; el Flyout clásico está marcado como *legacy*.
- ⚠️ Estado real: existe un Off-Canvas «Menu Movil» en Local con Conditions desactivadas (borrador). **No hay evidencia de que esté diseñado por dentro ni probado.**
- ❌ Ningún método nativo resuelve bien un menú con **submenús**. Sigue sin saberse si el de Tiritaito los lleva.
- **Para menú móvil:** tipo *Sliding Bar*, posición Left o Right, transición *Overlap*, ancho 300–400 px, Full Height. 🔲 Sin probar.
- **Pasos clave:** menú base en Apariencia → Menús · Avada → Off Canvas → Create New · pestaña General (tipo, dimensiones) · Design (**Z-Index** alto, p. ej. 9999, si queda oculto) · Overlay · Close (*on overlay click* y *ESC*, ambos On) · Animation (Slide) · **Conditions: `Enable Conditions` viene en No, lo que lo deja en borrador invisible; hay que ponerlo en Yes** · Triggers (ítem especial «Off-Canvas Toggle» en el menú, o contenido dinámico «Open Off-Canvas» en un icono del Header).
- ⚠️ «Sliding Bar» son **dos cosas**: el panel legacy de Global Options (sustituible, sin uso previsto) y un tipo de Off-Canvas.
- **Con vídeo:** abre y trae el vídeo de la entrada pulsada, pero **no lo detiene al cerrar**; un enlace en la Columna del molde impide que *Link Off Canvas* abra el panel (usa un botón dentro de la tarjeta). Sirve para «Compartir», no para vídeo.
- 🔲 Idea sin decidir: «vista rápida» desde Post Cards con *Link Off-Canvas* (para Biblioteca o santos).
- Accesibilidad a verificar a mano: foco al abrir y al cerrar, `aria-label` en el botón de cierre, contraste del overlay.
- Problemas típicos: no aparece (Conditions), aparece siempre (Display on Entire Site), oculto detrás (Z-Index), ESC no cierra (activarlo), enlaces del menú no funcionan (menú de WordPress sin asignar).
- Hooks genéricos si de verdad hace falta código: `avada_before_body_content`, `avada_after_main_content`; CSS y JS puntuales en las pestañas *Custom CSS* y *Code Fields* del propio Off-Canvas. 🔲 No verificados contra el backend real.

---

## 5. Compartir, formularios, mapa, búsqueda, social

| Necesidad | Elemento | Notas |
|---|---|---|
| Botones de compartir | **Social Sharing** con el dato dinámico de la entrada | Por defecto apuntaba a la portada. ⚠️ Salen etiquetas `og:` duplicadas (importador y Avada). Qué usan WhatsApp y Telegram solo se sabe en producción |
| Iconos sociales en header/footer | **Header Builder / Footer Builder**, no Global Options | ❌ «Header Social Icons Styling» no tiene efecto con una Header Section propia asignada |
| Formularios con estilo de marca | **Options → Forms** | Campo a 16 px a propósito (Safari en iPhone hace zoom con menos). *Enable Date/Time Picker Localization* On. El botón «Enviar» y los mensajes se configuran en el Form Builder, no aquí |
| Formulario de contacto y mapa de fábrica | **Contact Template**, **Google Map** | 🚨 La dirección de ejemplo de Brooklyn sigue puesta en el export: vacíala. Todo lo demás depende de si hace falta página de Contacto |
| Búsqueda | **Options → Search** | El export no refleja lo que se dio por configurado (ver Sección 10) |
| Blog clásico de WordPress | **Options → General Blog / Blog Meta / Blog Single** | ⚠️ **No es lo que se usa para Novedades ni listados reales** (esos son Post Cards). Del panel de blog solo importan el formato de fecha y el color de «Load More». Pendiente fuera de Avada: cerrar los comentarios en WordPress → Ajustes → Comentarios |

---

## 6. Efectos visuales sin código: ¿en qué pestaña está?

La pregunta correcta nunca es «¿hace falta CSS?» sino **«¿en qué pestaña del propio elemento vive esto?»** Revisa todas las pestañas (Diseño, Fondo, Extras), no solo la primera. Si es un color, busca el círculo pequeño junto al selector: activa el estado **Hover** sin código.

| Necesito… | Dónde (nativo) |
|---|---|
| Bordes redondeados en Container o Columna | Diseño → *Border Radius* |
| Sombra (box-shadow) | Diseño/Extras → *Box Shadow* |
| Fondo con degradado | Fondo → sub-pestaña Degradado |
| «Cristal esmerilado» / desenfoque de lo de detrás | Container y Columna → Extras → *Filtros de Fondo* (Normal y Hover). 🔲 Función reciente: confirmar que la versión instalada la incluye y probarla en las novenas |
| Degradado de color **en el texto** | Elemento Title (tipo Texto) → *Gradient Font Color*, o elemento Highlight |
| Texto con sombra o contorno | Title → *Text Shadow*, *Text Stroke* |
| Texto animado (scroll reveal, marquee, rotativo) | Title → tipos «Scroll Reveal», «Marquee», «Rotating» |
| Radio, degradado y tipo de borde en un botón | Button → *Border Radius*, *Gradient Color*, *Button Type*, *Border* |
| Efecto al pasar el ratón en un botón | Button → 10 transiciones nativas (texto deslizante, subrayado, icono, fondo deslizante, borde girando…) |
| Alineación flexible de columnas | Container → General → *Row/Column Alignment*, *Column Justification* (Flexbox nativo) |
| Valores distintos por pantalla | Icono **Responsive** (Container, Columna, Botón, Imagen, Texto, Título): Desktop / Medium / Small |
| Aparición al hacer scroll | Panel *Animations* |

**Lo que probablemente sí necesita algo más** (tras comprobar lo anterior):
- Recortar una imagen en una forma libre («blob»): no está en el núcleo de Avada. Prueba antes un radio alto (óvalo, círculo).
- Cursor personalizado: no encontrado, ni a favor ni en contra.
- Alargar el punto activo de un carrusel: ❌ no existe (ver 2.2).
- Interacciones muy específicas: agota antes Toggles, Popover, Modal.

**Cuándo hace falta CSS o código:** ver la Sección 11.

---

## 7. Estructura de página (resumen; el detalle está en `AVADA_BASE.md`)

- **Ancho:** *Layout* = Wide + *Site Width* fijo. «Boxed» no es «contenido centrado con margen»: es un marco con sombra alrededor de todo el sitio.
- **`Default Page Template = 100% Width`** no fuerza nada a borde a borde: solo da a cada Container la **opción** de activar *Interior Content Width: 100%*. Ir a pantalla completa es siempre decisión por Container.
- **Page Title Bar:** se gobierna por Layouts (el panel de Global Options es solo el valor de respaldo). Para Hombres de Dios, sin decidir si lleva imagen propia o se apaga.
- **Breadcrumbs:** «Post Categories/Terms» estaba en Off por una decisión que ya se resolvió (CPT `hombres_de_dios`, sin categorías): ya se puede decidir.
- **Search «Limit Search Results Post Types»:** igual, ya se puede decidir.
- **Altura de sección:** ninguna sección ocupa la pantalla completa por defecto (`min-height: 100vh`) salvo razón explícita.

---

## 8. Cómo leen Avada y ACF: trampas

| Trampa | Qué hacer |
|---|---|
| Nombre de casilla distinto del de ACF → bloque vacío sin aviso | Comprobar con `wp post meta list <id>` contra un registro real; no fiarse del panel |
| El CPT no sale en «Post Type» ni en «View Dynamic Data As» | Añadir `show_in_nav_menus => true` (sin tocar `public`) |
| Datos «invisibles» tras reconstruir el Local | La casilla ACF tiene otro nombre/tipo que el que usa el backend (imagen vs `media_url` Texto) |
| «ACF Text» no lee subcasillas de un repetidor | «ACF Repeater Sub Field» (Post Cards) / «Subfield» (Toggles) |
| Molde de fábrica «Starter Blog Post Card» | No lee subcasillas: crea uno propio |
| Options Page escrita con `update_option()` | Invisible para Avada: usa `update_field()` |
| Relación creada como Texto | Rehacer como Relación; crear un Post Cards nuevo |
| Post Cards con filtros antiguos | Crear uno nuevo en vez de arreglar el viejo |
| Un Layout editado en varias pestañas a la vez | Una sola pestaña de edición |
| Elemento Video «huérfano» tras una reconstrucción | Revisar elemento por elemento el contenido dinámico |
| Editor Live muestra vacío o marca literal | Juzgar siempre por la web pública |
| Fallo por pasos de un sistema App → ACF → Avada | Tres capas, en orden: ¿el CPT es visible para Avada?, ¿ACF tiene los nombres exactos del backend?, ¿el molde apunta al campo correcto con la condición correcta? El síntoma («se ve en blanco») es el mismo en las tres |
| Code Blocks que se rompen, o direcciones de Local que se quedan tras migrar | El ajuste **«Disable Code Block Encoding»** debe estar **sin marcar**: con la codificación activada el contenido va en Base64 (un search-replace no lo toca: hay que auditar que no lleve direcciones de Local); marcada, el Code Block se comporta como un Text Block y WordPress puede estropear el código. El export del 14 nov la tenía marcada: comprobarlo en Local (`AVADA_BASE.md`, Sección 7.3) |

---

## 9. Elementos desactivados o en pausa

| Elemento | Estado |
|---|---|
| **Portfolio** | ❌ Desactivado a propósito (`Advanced → Post Types → Avada Portfolio → Off`). Tenía valores de estilo no de fábrica y ninguna entrada real. No hace falta reactivarlo para un carrusel: Post Cards ya lo hace |
| **Elastic Slider** | ❌ Desactivado (exigiría jQuery Migrate, que está quitado a propósito) |
| **Sliding Bar (panel legacy)** | 🔲 Sin uso decidido; candidato a desactivar |
| **Maintenance Mode** | Off (correcto en desarrollo) |
| **Custom Auth Pages** | WP Default: correcto mientras no haya zona pública con login |
| **WooCommerce / WPML** | No aplican hoy |

---

## 10. Valores: el export manda (desajustes conocidos)

Esta tabla existe para que no se copie un valor de un documento. **Antes de fiarte de un ajuste, mira `avada-global-options.json`.** Desajustes encontrados al cruzar el catálogo antiguo con el export del 14 de noviembre:

| Ajuste | El catálogo decía | El export dice |
|---|---|---|
| Lightbox | Metro White, opacidad 0,90 | `mac`, 0,72 |
| Búsqueda | Live Search On, mínimo 3 caracteres, «Load More», extracto 20 | `live_search: 0`, mínimo 4, paginación normal, extracto 10 |
| Compartir | 5 redes (Facebook, WhatsApp, Telegram, email, copiar enlace) | `social_sharing: []`; caja de compartir en entrada desactivada |
| Page Title Bar | alto 300/240 px | 140 / 110 px |
| Breadcrumbs | hover y página actual con Color 6 / Color 5 | `#ffffff` en varios campos |

⚠️ Esto puede significar que la configuración nunca llegó a aplicarse, o que se cambió después. No lo he podido determinar: **comprobar en Local qué es lo correcto y dejar constancia de la decisión, no del valor.** **Al migrar, producción hereda lo que haya en Local** (viaja la base de datos): decídelo **antes** del lanzamiento, no después.

---

## 11. Cuando hace falta código o CSS

*(El detalle del sistema, las reglas y el estado del CSS maestro v022 están en `AVADA_BASE.md`, Sección 6. Aquí solo lo que necesitas al construir una pieza.)*

Lo que ya está decidido y no cambia:
- **El campo «Clase CSS» de un elemento, columna o container no se rellena por cuenta propia** (ni Carlota ni Álvaro). El único gancho válido es una clase con prefijo `tt-` entregada por la cuenta de Código (Proyecto 11), con su ficha en el CSS maestro. **El ID nunca es gancho de estilo.**
- Funcionalidad que Avada no tiene de ninguna manera (REST, feeds, importadores, JSON): Code Snippets completos (PHP o HTML), diseñados por Carlitos.
- Lo que Avada **no** tiene (por eso es código): reproducción continua con cola, mini-reproductor persistente, búsqueda en vivo sobre una rejilla, enlace profundo `?mp_play=`.
- Los «Space before `</head>`/`</body>`» se rigen por el gobierno de Code Snippets, no como excepción de CSS.

**Qué mejoras de CSS existen hoy** (sin detalle; se revisan con la nueva versión): radio de Toggles, Tabs de Conecta (por ID, heredado), Toggle de introducción (por ID, heredado), píldoras de Tabs «Profundiza más», chips de filtros de Biblioteca, flechas del carrusel de novenas, alternar vídeo/audio en la ficha del episodio, **título largo en una línea con difuminado y desplazamiento** (`tt-titulo-marquesina`, para cualquier lista de entradas) y **«Elige tu santo»**, santo al azar con descarga (`tt-santo-imagen`, `tt-santo-guardar`). Las tres últimas llevan script en un Code Block.

---

## 12. Cuaderno: entradas activas

*Lo recién descubierto, antes de pasarlo a este documento. Cada entrada nueva: qué pasó, cómo se resolvió, fecha.*

| # | Entrada | Estado |
|---|---|---|
| 1 | Carrusel de tarjetas con **páginas** como fuente (Orden en Atributos de página + Menu Order) | 🔲 Pendiente de que Álvaro lo pruebe en Local |
| 2 | Filtros completos con Post Cards: *Number of Posts* = -1 + *Pagination* = None | ✅ Música y Seminarios · 🔲 Libros en Local |
| 3 | Una Columna o Nested Columns entera con Conditional Rendering | 🔲 Primer encargo de Álvaro al construir un molde real |
| 4 | Lightbox dentro de un Modal | 🔲 Bloquea la construcción de Seminarios |
| 5 | Soporte de **vídeo** en Novedades (la subida de una novedad `tipo=video` falló en septiembre; sin diagnosticar) | 🔲 No darlo por confirmado |
| 6 | El elemento Video reapareció solo en una novedad tras devolverla a «Estándar» | ⚠️ Causa sin aclarar |
| 7 | **Al sustituir o duplicar un elemento se pierde su Clase CSS.** Los scripts y estilos con ganchos `tt-` dejan de actuar sin avisar (en «Habla por la palabra» los botones quedaron como enlaces vacíos). Mirar primero la consola y comprobar las clases | ✅ Resuelto el 3 dic 2026 restaurando las clases `tt-habla-*`; queda como aviso general |
| 8 | **Conditional Rendering puesto en la propia Imagen** (no en la columna) con un campo de la página de Inicio (`dgh_tipo`): solo se ve la que toca y la otra no deja hueco. Con casillas de una Options Page, la misma condición no funciona (ya figura en 2.4) | ✅ Probado en Local (Álvaro, 3 dic 2026); no resuelve la pregunta 3 (Columna entera) |
| 9 | CSS de «Elige tu santo» que dejó de aplicarse hasta volver a pegar el archivo completo y vaciar la caché | ⚠️ Causa sin confirmar (¿pegado incompleto o caché?); refuerza que lo pegado en Avada y el archivo maestro deben ser idénticos |

*Las entradas ya resueltas y trasladadas están en las Secciones 2–9 de este documento.*

---

## 13. Elementos sin revisar

De los ~100 elementos activos en `Avada → Options → Advanced → Avada Builder Elements`, no se han revisado a fondo: **Modal** (solo sus dos campos globales; ver 4.2), **Section Separator**, **Alert**, **Popover**, **FAQ** (elemento dedicado, distinto de Toggles: evaluar si encaja mejor para una futura página de preguntas frecuentes), **Blog** (cerrado en una sesión sin detalle disponible), **Flip Boxes** (sin estilo por defecto revisado) y unos ~70 sin siquiera inventariar. No se inventan nombres: se añaden cuando se copie la lista completa.

---

## 14. Qué sustituye este documento

`CATALOGO_ELEMENTOS_AVADA.md` y `CUADERNO_DEL_CONSTRUCTOR.md` pasan a `historico/` (aprobado el 29 nov). **Se pierden a propósito:** las transcripciones de valores campo por campo de las tres rondas de Global Options (viven en el export), las notas de origen entre cuentas («Cuenta 1/2/3»), y los siete marcadores de certeza.

**Cuándo saltarte este documento:** si algo está marcado ❌ o 🔲 y lo has visto funcionar en tu Local, créete tu prueba y actualízalo.

---

*Para la mayor gloria de Dios · tiritaito.com*
