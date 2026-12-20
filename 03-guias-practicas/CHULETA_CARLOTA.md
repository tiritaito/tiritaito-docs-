# TIRITAITO.COM — Chuleta rápida de bocetos (Carlota)
**Referencia compacta para las cuentas de bocetos — Proyecto 4 y Proyecto 6**
*Destilada de `00_CORE.md`, `AVADA_BASE.md` y `AVADA_ELEMENTOS_Y_PATRONES.md` — 22 de septiembre de 2026, a raíz del estudio de consumo de uso de Claude · Sección 3 reescrita el 24 de septiembre de 2026: dibuja libre, la tabla queda como ayuda · Ampliada el 10 de octubre de 2026 con la Sección 7 (podcast y novenas) · Referencias actualizadas el 29 de noviembre de 2026 · Revisada el 18 de diciembre de 2026 tras la optimización de rendimiento (§1, §2 y §5)* 

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Qué es esto

Esta chuleta sustituye, en tus cuentas de bocetos, a `AVADA_BASE.md` + `AVADA_ELEMENTOS_Y_PATRONES.md` + `SISTEMAS_ACF.md` + `EQUIPO_Y_PROYECTOS_CLAUDE.md` + `ARQUITECTURA_Y_ROADMAP.md` + el export completo de Avada. Contiene solo lo que hace falta para decidir un boceto y saber qué es construible en Avada sin código. **`ALCANCE_WEB_NUEVA.md` sigue como documento aparte en tu proyecto** — ese sí lo necesitas completo, para saber qué se está diseñando y con qué prioridad.

No lleva nada de backend (endpoints, PHP, `wp_options`) — eso no te hace falta para dibujar.

Certeza tal como está en el documento de origen: ✅ confirmado · ⚠️ con un matiz sin cerrar · 🔲 sin confirmar · ❌ descartado.

---

## 1. Identidad visual — la paleta y tipografía reales

```css
:root {
  --tt-red:      #BF4646;  --tt-red-d:    #A33B3B;  --tt-red-bg:   #FDF2F2;
  --tt-txt:      #1d1d1f;  --tt-txt2:     #3a3a3c;  --tt-txt3:     #6e6e73;
  --tt-txt4:     #86868b;  --tt-sep:      #c7c7cc;
  --tt-bg:       #FFFFFF;  --tt-surf:     #FFFFFF;  --tt-surf2:    #F5F5F7;  --tt-surf3: #EBEBF0;
  --tt-green:    #34C759;  --tt-green-bg: #F0FAF4;  --tt-orange:   #FF9500;  --tt-alert: #FF3B30;
  --tt-r:        25px;     --tt-r-sm:     14px;     --tt-r-xs:     8px;
}
```

**Fondo siempre blanco puro — nunca modo oscuro.** Es identidad de marca, no una opción de tema.

**Tipografía:** en la web (Avada), **"Yeah Papa" en títulos y "Poppins" en el texto**; "Helvetica Neue" queda solo para los snippets y la app. ⚠️ "Yeah Papa" necesita un tamaño en px notablemente mayor que Helvetica Neue para el mismo peso visual — confirmado varias veces (ej.: un título se ajustó de 16px a 30px para verse con el mismo peso). Ten esto en cuenta al dibujar títulos: lo que "se ve bien" en px de una tipografía normal se queda pequeño en Yeah Papa. (Decisión del 23 oct 2026, `AVADA_BASE.md` Sección 5.) **No propongas letras ni pesos nuevos:** la familia de letra es identidad de marca y la deciden Carlitos y Hna C.

**Geometría:** 25px es la firma visual de Tiritaito (cards, botones, contenedores grandes). 14px para inputs e items secundarios. 8px para badges e iconos pequeños. ✅ Dentro de Avada, la norma general decidida el 24 de septiembre de 2026 es **15px** — puedes usarlo con confianza en un boceto pensado para Avada; los 25/14/8px siguen siendo la referencia de la web vieja, los snippets ya construidos y la app.

---

## 2. Valores reales de Avada Global Options — no diseñes "a ciegas"

*Fuente: `avada-global-options.json` (export del 14 agosto 2026, anterior al lanzamiento y a la optimización de diciembre: para lo vigente manda `AVADA_BASE.md` §4). El boceto tiene que parecerse a la web real, no a lo que "en teoría" debería verse.*

| Ajuste | Valor real |
|---|---|
| Ancho del sitio | Wide, **1200px** |
| Breakpoints | ~**1024px** (tablet/Medium) y **480px** (móvil/Small) |
| El texto se reduce solo en pantallas pequeñas | **No por sensibilidad (hoy 0):** los tamaños son fluidos (`clamp`) y crecen con el ancho de pantalla (`AVADA_BASE.md` §5) |
| Radio de botón | La norma en Avada es **15px** (`--tt-r-web`). El export antiguo decía 10px en Toggles y Forms: pendiente de alinear. Dibuja con 15px |
| Lightbox (clic para ampliar imagen/vídeo) | Fondo Metro White, opacidad 0.90, con flechas |
| Portfolio | ❌ Desactivado — no lo cuentes como recurso disponible |
| Colores 9–13 (`--tt-red-bg`, `--tt-txt3`, `--tt-green`, `--tt-orange`, `--tt-alert`) | 🔲 Todavía sin cargar en el panel de Avada — puedes usarlos en el boceto (son parte de la marca), pero avisa de que hay que cargarlos antes de que Álvaro pueda usarlos como color de Avada |

---

## 3. Dibuja libre — esta tabla es una ayuda, no una obligación

**Desde el 24 de septiembre de 2026 ya no tienes que comprobar, elemento por elemento, si un efecto es nativo en Avada antes de dibujarlo, ni escalar nada si no lo es.** Esa comprobación la hace Álvaro al construir: tiene su propia chuleta y, si de verdad hace falta código, una cuenta dedicada a resolverlo (Proyecto 11). Tu boceto es libre — dibuja lo que represente mejor la marca Tiritaito.

La tabla de abajo te sigue siendo útil para calibrar qué es fácil de construir y qué puede llevar más trabajo, pero no la uses como un límite: si al construir tu boceto Álvaro descubre que algo necesita algo especial, ya tiene su propio camino para resolverlo.

| Quiero este efecto... | Es nativo en Avada, así |
|---|---|
| Bordes redondeados, sombra | Container/Columna → pestaña Diseño → Border Radius, Box Shadow |
| Degradado de fondo | Container/Columna → pestaña Fondo → Degradado |
| Cristal esmerilado / desenfoque de lo que hay detrás | Container/Columna → pestaña Extras → Filtros de Fondo — 🔲 hay que confirmar en Local que esta función ya está disponible antes de prometerlo en un boceto |
| Degradado de color EN el texto | Elemento Título (Gradient Font Color) o elemento Highlight — **no** el Bloque de Texto normal |
| Texto con sombra, contorno, o animado (aparece al hacer scroll, rota entre frases) | Elemento Título, con sus distintos "tipos" |
| 10 efectos distintos de hover en un botón | Ya vienen de fábrica en el elemento Botón — no hay que inventar ninguno |
| Un color distinto solo al pasar el ratón | Casi cualquier selector de color de Avada tiene un círculo pequeño al lado que activa el estado "Hover" |
| Alineación flexible de columnas (no en fila simple) | Container → pestaña General → Row/Column Alignment (Flexbox nativo) |
| Espaciado distinto en móvil/tablet/escritorio | El icono "Responsive" existe en Container, Columna, Botón, Imagen, Bloque de texto y Título |

**Lo que probablemente sí sigue necesitando código** (para que no prometas algo que luego no se puede construir): recortar una imagen en una forma libre no rectangular ("blob"), un cursor personalizado, un punto de navegación de carrusel que se alarga cuando está activo (confirmado que Post Cards no lo tiene, ni por tamaño ni por forma — solo por color).

Si un efecto no aparece aquí, dibújalo igual — no es tu trabajo confirmar si Avada lo tiene nativo. Solo si tú misma tienes curiosidad de cómo se construiría, la tabla te da una pista; si no la tienes, sigue dibujando sin más.

---

## 4. Qué elemento de Avada usar según lo que quieres mostrar

| Necesito mostrar... | Elemento de Avada |
|---|---|
| Una rejilla de tarjetas con contenido dinámico (ej. Novedades) | **Post Cards** — admite filtros, ordena por campo personalizado |
| Rotar entre varias entradas distintas (ej. los 9 santos de Hombres de Dios) | **Post Slider** — no "Slideshows" (eso solo controla varias imágenes DENTRO de una misma entrada) |
| Un acordeón tipo "¿Qué es X?" | **Toggles** |
| Tarjetas que giran (imagen por un lado, texto por otro) | **Flip Boxes** — aunque el equipo prefiere ir migrando esto a Column + Title + Text Block a medio plazo |
| Ampliar una imagen o vídeo al hacer clic, sin salir de la página | **Lightbox Element**, o `Link Target = Lightbox` en una Columna |
| Una ventana emergente con contenido libre (no solo imagen/vídeo) | **Modal Element** |
| Un carrusel de imágenes | **Image Carousel Element**; si mezcla vídeo, **Avada Slider Element** |
| Un menú lateral para móvil | **Off Canvas Builder** (el Flyout clásico es legacy) — sin submenús desplegables resueltos de forma nativa |
| Testimonios | **Testimonials** |
| Contadores numéricos | **Counter Boxes** |
| Un índice de secciones al principio de una página larga | **Menu Anchor Element**, o Table of Contents Element |

---

## 5. Criterios de diseño ya decididos — no los repitas de cero en cada boceto

- **Ninguna sección debe ocupar la pantalla completa por defecto** — ni en la home ni en el resto de páginas — salvo que haya una razón explícita para ello. Cada sección ocupa lo que su contenido necesita.
- **Unidad dentro de la diversidad:** cuando una página agrupa contenido de naturaleza distinta (ej. Tiritaito: Music, Rincón de Nico, Charlas de la Biblia, Ejército de Intercesores), cada pieza puede tener tono propio, pero el patrón de presentación debe sentirse igual.
- **Siempre dos vistas mínimo en el boceto:** escritorio y móvil.
- **La web está optimizada para cargar rápido** (desde el 18 dic). Al dibujar la parte de arriba de una página: **una sola imagen principal**, sin vídeo pesado ni animación de entrada en lo primero que se ve, y sin letras nuevas. Reserva hueco a imágenes y vídeos para que la página no salte. No hace falta que lo resuelvas tú: Álvaro lo aplica al construir (`RENDIMIENTO_Y_CACHE.md`).
- Genera el boceto como archivo HTML autocontenido con la paleta real — nunca el modo rápido de visualización del chat (tiene su propio sistema de diseño, con tipografías limitadas y modo oscuro automático, y no representa la marca real).

---

## 6. Cómo trabajar de forma eficiente en esta cuenta

- **Un chat por boceto o por idea.** Cada vuelta de un hilo reenvía todo el HTML generado hasta ese momento — un hilo que acumula muchas versiones se vuelve muy pesado muy rápido.
- **Esfuerzo (junto al modelo): Medio para las primeras rondas de exploración**, cuando lo que hace falta es ver 2-3 direcciones distintas, no perfección. Sube a Alto solo para pulir la dirección ya elegida — no hace falta más exactitud de la que el boceto necesita en cada fase.
- Si algo de este documento no basta para resolver una duda de si algo es nativo en Avada, dilo — no lo inventes ni lo dejes en el aire.

---

## 7. Podcast y novenas — límites de diseño

- El podcast no puede tener barra de progreso ni punto de «novedad» como Spotify: dependen de lo que ha escuchado cada visitante y la web no guarda estado por persona.
- No se puede reproducir desde la tarjeta sin entrar en la ficha del episodio.
- El reproductor es el elemento **Audio** de Avada; su estilo propio es un traspaso a Proyecto 11.
- Los títulos de episodio ya llevan su número: valora no repetirlo en la tarjeta.
- Esquinas dentro de Avada: 15 px (no 25).
- Si necesitas el detalle (plantilla de ficha de las novenas, registro de piezas): pide que se adjunte al chat `SISTEMAS_ACF.md` (la ficha del sistema que toque). Solo si ayuda; dibuja libre mientras tanto.

---

*Para la mayor gloria de Dios · tiritaito.com*
