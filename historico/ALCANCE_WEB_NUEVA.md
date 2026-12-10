# TIRITAITO.COM — Alcance de la Web Nueva
**Estructura de la web nueva: páginas, secciones internas, prioridades y método de trabajo**
*Sustituye a `historico/ALCANCE_WEB_NUEVA_v1.md` — reestructuración completa a partir de la sesión con Hna C, 8-9 julio 2026 · Ampliado con criterios de diseño de la sesión de equipo del 14 julio 2026 · Actualizado 26 julio 2026 con la eliminación de "Tip" y el backend de Novedades · Actualizado 17 de septiembre de 2026 con las decisiones de equipo sobre los vídeos de seminarios (Sección 4.C) · Actualizado 3 de octubre de 2026 con el método de Hombres de Dios (Sección 4.H) · Actualizado 10 de octubre de 2026 con el podcast y con Oraciones/Novenas (4.E, 4.G, 4.H) · Actualizado 30 de octubre de 2026 con las decisiones de Tiritaito Music y el importador de vídeos de YouTube (4.E, 4.G, pregunta abierta 10) · Referencias repuntadas a `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md` y `EQUIPO_Y_PROYECTOS_CLAUDE.md` — 29 de noviembre de 2026 (sin cambios de contenido de producto)*
*Aprobación: Hna C · Redacción: Hno C*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

> **Regla de oro de este documento:**
> Lo que no está aquí no entra en la primera versión. Si algo nuevo surge durante el
> desarrollo, se anota y se evalúa. Hna C tiene la última palabra sobre qué entra y qué no.
>
> **Nota de espíritu, no solo de forma:** este documento es una brújula de trabajo, no una
> jaula. Si al construir se descubre que algo funciona mejor de otra manera, se cambia — y
> luego se actualiza aquí. La disciplina de documentar nunca debe convertirse en rigidez
> que bloquee una mejora real ni la creatividad del equipo. *Abiertos a la obra del
> Espíritu Santo.*

---

## 0. Qué es este documento

Responde: **¿qué páginas tiene la web nueva, qué lleva cada una, con qué prioridad, y qué
sigue sin decidir?**

| Si necesitas... | Ve a este documento en su lugar |
|---|---|
| Dónde y cómo construir en Avada una pieza ya decidida aquí (Global/Guardado/Snippet/ACF) | `METODOLOGIA_CONSTRUCCION.md` (pendiente de decidir si se conserva) y `SISTEMAS_ACF.md` |
| Qué contenido de la web vieja migrar y con qué método | `MIGRACION_CONTENIDO.md` |
| Cómo funciona Avada/Local mecánicamente, incluyendo altura de sección y previsualización | `AVADA_BASE.md` |
| **Qué construir, dónde vive cada cosa, y en qué orden** | **Este documento** |

---

## 1. Qué cambia respecto a la versión anterior (v1, histórica)

La versión anterior (`historico/ALCANCE_WEB_NUEVA_v1.md`) trataba Seminarios, Ejército de
Intercesores, Tiritaito Music, Charlas de la Biblia, Rincón de Nico, Hombres de Dios y
Oraciones como **secciones independientes de la home**, y dejaba Biblioteca pospuesta a v2.

La sesión de julio 2026 con Hna C reorganiza esto en **cuatro páginas contenedoras** (Qué
hacemos · Conecta cada día · Tiritaito · Biblioteca) que agrupan lo que antes eran
secciones sueltas, más una página que se mantiene independiente (Hombres de Dios), un
apartado que deja de ser página (Novedades, ahora parte de la home) y una pieza sin
resolver (Próximos eventos). Detalle completo en la Sección 4.

La sesión de equipo del 14 de julio de 2026 añade dos criterios de diseño transversales
(Sección 5.1) y dos preguntas nuevas pendientes de discutir con el equipo (Sección 6, #8 y
#9) — no cambia la estructura de páginas ya definida, solo añade cómo deben verse y cómo se
decide su forma.

⚠️ **Actualización del 26 de julio de 2026:** el "Tip del día", que hasta ahora aparecía
como contenido duplicado a propósito entre Novedades y Conecta cada día, **desaparece
como concepto independiente** — ese contenido se sube ahora directamente como una Novedad
más. Ver Secciones 2, 4.B y 4.D. *(Matizado el 14 nov 2026: el Tip vuelve, junto con la
promesa del día, en «Dios te habla»; ver 4.D.)*

---

## 2. Mapa de la página de inicio

```
PÁGINA DE INICIO
│
├── NOVEDADES  (no es página — apartado de apertura de la home)
│     └── Avisos litúrgicos/eventos importantes de la Iglesia · noticias de Tiritaito
│         · cualquier contenido que antes se hubiera publicado como "Tip" (eliminado
│         como concepto independiente, 26 julio 2026 — se sube directamente aquí)
│         🔲 Patrón visual sin cerrar — ver Sección 5.1
│         ✅ Backend construido y probado (CPT + ACF) — falta el montaje visual en Avada
│
├── QUÉ HACEMOS (página)
│     ├── 1. Seminarios          — mayor prioridad, más contenido
│     ├── 2. Grupo de alabanza   — informativo
│     └── 3. Día de familias     — informativo
│
├── Dios te habla
│     ├── 1. Generador de citas          
│     ├── 2. Promesa/tip   
│
├── CONECTA CADA DÍA (página)
│     ├── Hora de la brisa
│     ├── Mensaje de la Virgen de hoy
│     ├── Misa                     
│     ├── Lenguas
│     ├── Salmo del día
│     ├── Ejército
│     └── 🔲 Elige tu santo — ubicación sin decidir
│
├── TIRITAITO (página) — 4 entradas propias
│     ├── Tiritaito Music
│     ├── Rincón de Nico            ⎫ misma unidad de presentación
│     ├── Charlas de la Biblia      ⎬ de podcast (patrón [tt_podcast]),
│     └── Ejército de Intercesores  ⎭ estilo propio de contenido
│
├── BIBLIOTECA (página) — 3 apartados, presentación distinta cada uno
│     ├── Libros      — sistema PWA existente, migra a formato de entrada
│     ├── Películas   — plantilla compartida con Libros
│     └── Oraciones   — 7 tipos con portal; novenas (8, cinco formatos) y canales de podcast (Adoraciones, Rosario, Salmos, Novenas). Ver SISTEMAS_ACF.md (ficha de Oraciones y novenas)
│
├── HOMBRES DE DIOS (página) — 9 entradas propias (y llegarán más)
│     └── CPT hombres_de_dios + campos ACF + Layout único; cada bloque
│         desaparece si su campo está vacío (Dynamic Content sí)
│
└── 🔲 PRÓXIMOS EVENTOS — sin resolver
      Candidato: feature "Eventos" de Avada (ya activada en el Setup Wizard)
```

---

## 3. Inventario de páginas — por prioridad

| # | Página / apartado | Tipo | Prioridad | Estado |
|---|---|---|---|---|
| — | Novedades | Apartado de home (no es página) | 🔴 Crítica | Backend confirmado (26 julio 2026) — patrón visual pendiente (Sección 5.1) |
| 1 | Qué hacemos | Página | 🔴 Crítica | Seminarios definido en parte, resto informativo |
| 2 | Conecta cada día | Página | 🔴 Crítica | Backend Devocional en ACF (parcial, 26 julio 2026), 2 piezas sin ubicar, falta Dynamic Content en Avada |
| 3 | Tiritaito | Página + 4 entradas | 🔴 Crítica | Definido — falta aplicar la unidad de podcast |
| 4 | Biblioteca | Página + 3 apartados | 🟡 Alta | Libros/Películas definidos, Oraciones con duda estructural |
| 5 | Hombres de Dios | Página + 9 entradas (y llegarán más) | 🟡 Alta | Método técnico comprobado en Local y en construcción (Sección 4.H) |
| — | Próximos eventos | Sin decidir | 🟢 Media | Candidato: feature Eventos de Avada |

---

## 4. Detalle por página

### A. Página de inicio

Novedades abre la página (lo primero que ve cualquier visitante, sin clic), seguido de
los accesos a las cinco páginas contenedoras. Próximos Eventos es la única pieza sin
encaje resuelto todavía en este mapa.

**Criterio de diseño transversal (14 julio 2026):** ninguna sección de la home debe ocupar
la pantalla completa por defecto — ver Sección 5.1 para el detalle y su razón de fondo.

### B. Novedades

⚠️ **Corrijo algo que entendí mal en la ronda anterior:** asumí que era página propia por
estar en amarillo en el post-it. Carlitos aclara que **no es página ni entrada** — es el
apartado con el que se abre la home.

Contenido: avisos de eventos importantes de la Iglesia o la liturgia (grandes fiestas),
recordatorios generales de Tiritaito.

**Actualizado 26 julio 2026 — "Tip" desaparece como concepto independiente:** lo que antes
se llamaba "Tip del día" ya no existe como pieza separada en `wp_options` ni en Conecta
cada día — ese contenido se sube ahora directamente aquí, como una Novedad más.

**Backend confirmado (26 julio 2026):** CPT `novedades` + ACF (10 campos: tipo, media_url,
texto, enlace, fecha, activo, titulo, categoria, molde e imagen sin uso) + endpoint propio
`tiritaito/v1/novedades`, probado de extremo a extremo desde la app (crear, editar,
ocultar/mostrar, borrar). Falta solo el montaje visual en Avada (Post Cards + Dynamic
Content) — ver `SISTEMAS_ACF.md` (ficha de Novedades). Ocultar una novedad desde la app la
pasa a borrador y deja de salir en la web (4 nov 2026, revierte la decisión del 26 julio).
Cada novedad lleva un molde (diseño) y una categoría; Álvaro y Carlota diseñan los moldes
(ver «Añadir un molde» en `SISTEMAS_ACF.md`).

*Implicación técnica a confirmar con Hno A:* sin URL propia — vive como sección del
Layout de la home, no como Post/Page independiente, salvo que se decida lo contrario.

**Patrón visual (añadido 14 julio 2026):** el equipo quiere que Novedades ocupe
aproximadamente "media pantalla", no toda — con una referencia visual externa de
inspiración que Carlitos compartirá con Hno C en foto. 🔲 El patrón exacto (si lleva una
noticia destacada grande + rejilla de tarjetas más pequeñas debajo, solo rejilla, u otro
formato) **queda sin cerrar todavía**: la primera captura compartida en la sesión de
investigación correspondía al hero/slider principal de la web de referencia, no al bloque
de noticias — no se tomó como válida. Se decide con la referencia correcta, al construir la
home de verdad (ver también `AVADA_BASE.md` §1, criterio de altura de sección).

**Actualización 2-3 dic 2026 — modelo hero (decisión de Carlitos):** Novedades pasa a un carrusel a ancho completo con imagen de fondo grande, caja translúcida con título, texto y botón, alimentado por el CPT `novedad_hero` (`SISTEMAS_ACF.md` §2). Sustituye al sistema de moldes y categorías del tipo `novedades`, que se retira. Solo imagen (sin vídeo); ocultar = pasar a borrador; el orden del carrusel es por fecha de publicación (la más reciente primero). Montado por Álvaro como prueba técnica **sin boceto de Carlota**: 🔲 hay que contrastarlo con un boceto y con el criterio de altura de la sección 5.1 (el hero lleva alturas fijas de 600 / 500 / 450 px por dispositivo). El servidor ya está hecho (3 dic); falta la app v2-09.

### C. Qué hacemos

Tres apartados jerarquizados por importancia:

1. **Seminarios** — el más importante, con más contenido
2. **Grupo de alabanza** — puramente informativo
3. **Día de familias** — puramente informativo

**Seminarios — lo ya decidido:**
- Explicación de qué es un seminario
- Carteles de próximos seminarios — 🔲 se van a rediseñar para que sean más visuales
- Fechas — 🔲 posible unificación con los carteles rediseñados, para no duplicar
  información (se decide al ver el rediseño)
- Información práctica: precio, contacto, cómo llegar
- Vídeos de seminarios anteriores — ✅ **Decisión de equipo (17 septiembre 2026)**, sobre
  el boceto vigente "Boceto J — Seminarios v5": dentro del panel de "Más información" de
  cada uno de los 5 seminarios (construido con el elemento **Modal** de Avada — preferido
  sobre Off-Canvas porque este no respetaba el diseño), se muestran los **2 vídeos más
  recientes** de ese tipo de seminario (abierto a sustituir uno por un vídeo elegido a mano
  como "el más evangelizador" — sin construir todavía). Cada miniatura abre el vídeo en
  **Lightbox**, siempre alojado en YouTube. Los 5 bloques, también en móvil, llevan esta
  sección. **Si un seminario no tiene vídeos, la sección se oculta entera**, sin hueco
  vacío. El enlace "Ver todos los vídeos →" lleva a una **entrada nueva** (nombre por
  decidir) con el catálogo completo de vídeos de todos los seminarios — ver más abajo y
  `METODOLOGIA_CONSTRUCCION.md` Sección 3. El código del antiguo módulo de vídeos de la web
  vieja se ha perdido; el equipo no lo considera necesario recuperar, se construye desde
  cero. **Actualización (12 noviembre 2026):** los vídeos de Seminarios ya están en WordPress (tipo `video_seminario`, 29 fichas) con el título **«Mes Año»**, porque cada vídeo vive en la categoría de su tipo y repetirlo en el título sería redundante. El tipo de cada vídeo es una categoría (`categoria_seminario`) que asigna el snippet `tt-sem-tipo-automatico.php`; sirve para el panel «Más información» (Post Cards filtrado por tipo, 2 vídeos) y para las pestañas de la página de vídeos. Detalle en `TIRITAITO_MUSIC_WEB_NUEVA.md` Sección 17 y `SISTEMAS_ACF.md` (ficha de vídeos).
- 🔲 **Nueva pieza, sin construir — "Vídeos de los Seminarios" (nombre provisional):**
  entrada que reúne el catálogo completo de vídeos de todos los tipos de seminario.
  Arquitectura decidida: **modelo híbrido** — la app sigue generando `Seminarios.json`
  exactamente igual que hoy; un snippet PHP nuevo lo sincroniza a un Custom Post Type de
  WordPress; desde ahí Avada pinta todo de forma nativa (Post Cards con filtro por tipo de
  seminario). Detalle técnico en `METODOLOGIA_CONSTRUCCION.md` Sección 3

**Grupo de alabanza y Día de familias:** contenido informativo, sin funcionalidad
adicional confirmada por ahora.

### D. Dios te habla

1. Generador de citas aleatorias: Concepto de producto ya fijado: pensado para evangelización, fácil de compartir por QR o URL; al compartirse debe verse atractivo. ✅ Funcionando desde el 3 dic 2026 (Off-Canvas desde una imagen, cita al azar, PDF A5 y «Compartir» al enlace de la sección; 500 citas).
2. Promesa / Tip del día: una imagen que, al pulsarla, abre un Off-Canvas con el Tip o con la Promesa **del día**, según cuál se haya subido ese día desde la app V2 (módulo «Dios te habla», v2-08; sube uno de los dos al día). Se guarda en casillas de la página de Inicio (`SISTEMAS_ACF.md` §7b). Avada hecho y probado en Local (3 dic 2026); falta probar el PHP en el Local real. 🔲 Decisión de producto abierta: qué ve el visitante si hoy no se ha subido nada (hoy se queda lo último subido).

### E. Conecta cada día

| Elemento | Estado |
|---|---|
| Hora de la brisa | ✅ Definido — ahora vía ACF Options Page (26 julio 2026), pendiente Dynamic Content en Avada |
| Mensaje de la Virgen de hoy | ✅ Definido — ahora vía ACF Options Page (26 julio 2026), pendiente Dynamic Content en Avada |
| Misa | ✅ Definido |
| Lenguas | ✅ Definido — ahora vía ACF Options Page (26 julio 2026), pendiente Dynamic Content en Avada |
| Salmo del día | ✅ Sección propia (no dentro de Misa): título que cambia solo cada día («Salmo del día: Salmo nn») y debajo el reproductor; imagen única de Carlota con un botón de play, no la miniatura de YouTube; totalmente automatizado. Fuente de datos: Evangelizo (validada el 12 nov). 🔲 Falta decidir si el audio sale del canal de podcast Salmos (ya importado) o del vídeo de YouTube |
| Ejército | 🔲 Estudio nuevo pendiente (14 nov 2026). Idea previa: un CPT del Ejército y una Post Card que lee la entrada del día: imagen con botón de play que abre el vídeo de YouTube de las lenguas de ese día, y debajo las intenciones del día y la oración final |
| Elige tu santo | 🔲 Sin resolver dónde vive |

### F. Tiritaito

Página contenedora de 4 entradas propias, cada una su propio post: **Tiritaito Music ·
Rincón de Nico · Charlas de la Biblia · Ejército de Intercesores** (detalle en G).

**Tiritaito Music** (decidido 22-28 octubre 2026; construido en Local el 11 noviembre): **una ficha por canción, con página propia compartible**, y presentación «escaparate nativo» primero y reproductor con cola después (A y luego D). Las canciones las crea y mantiene un importador de servidor que lee las playlists de YouTube (`apps/v2/tt-video-importador.php` v1.2, probado en Local el 6 noviembre); los títulos de Música van sin «Tiritaito Music» ni la autora. Páginas y fichas construidas en Avada (portada, «Todas las canciones», una página por lista, ficha de canción y panel de compartir). Detalle en `02-metodologia/investigaciones/TIRITAITO_MUSIC_WEB_NUEVA.md` Secciones 6.8 y 17.

**Principio de unidad de presentación** (aplica igual a Oraciones, Sección G): Rincón de
Nico y Charlas de la Biblia son ambos podcasts de Tiritaito. Cada uno puede tener su
propio estilo (Rincón de Nico más colorido y orientado a niños, Charlas de la Biblia más
sobrio), **pero el formato del reproductor debe ser el mismo**. Esto se resuelve en la web nueva con un sistema común: cada canal tiene su entrada, con un campo de feed; un importador crea las temporadas y los episodios, y todos los canales usan los mismos moldes de tarjeta, la misma página de temporada y la misma ficha de episodio (`SISTEMAS_ACF.md`, ficha del podcast). El shortcode `[tt_podcast]` queda solo para la web vieja (V1).

**Nota de arquitectura de información (añadida 14 julio 2026, ver Sección 5.1):**
Tiritaito es el ejemplo natural del criterio "sección con varias entradas propias" — cada
una de las 4 piezas tiene personalidad propia (estilo, formato, público), aunque las cuatro
están dirigidas al mismo tipo de público general de Tiritaito. Contrasta con páginas como
Qué Hacemos, donde los tres apartados están más unidos entre sí. Ver Sección 6, pregunta
#8, sobre si esto se convierte en regla formal.

### G. Ejército de Intercesores

Estructura confirmada en esta sesión:

🔲 **14 nov 2026: la página del Ejército necesita un estudio nuevo antes de construirse.** Lo de abajo es el punto de partida, no una estructura cerrada.

Estructura confirmada en la sesión de julio:

1. Introducción
2. **La batalla de cada día** — lo más importante, lo que verán a diario los
   intercesores para rezar: vídeo de las intenciones del día, intenciones del día
   (texto), lenguas del día
3. La batalla de la semana — intenciones de toda la semana
4. Formulario de inscripción al ejército
5. Claves de intercesión
6. Testimonios de intercesión

🔲 **Verificar con Carlitos:** `WEB_ACTUAL.docx` incluye también "Canción del Ejército",
que no apareció en el repaso de esta sesión. ¿Se mantiene, se descarta o se integra en
otro apartado?

### H. Biblioteca

Tres apartados, presentación visual distinta cada uno:

**Libros:** CPT propio y una Post Card que pinta cada libro imitando el diseño de la PWA original de libros, con filtros por categoría (Post Cards con *Show Filters*). ✅ Funciona (14 nov 2026). 🔲 Los nombres de los campos y cómo se cargan los libros no están registrados todavía: pendiente de un registro breve.

**Películas:** CPT propio y molde de Post Card propio (dos moldes distintos, no una plantilla compartida). ✅ Funciona (14 nov 2026).

**Oraciones:** una página-portal que lleva a siete tipos de contenido. Detalle y estado en `SISTEMAS_ACF.md` (ficha de Oraciones y novenas).

| Tipo | Cómo se resuelve |
|---|---|
| Adoraciones | Canal del podcast + un vídeo aparte, «Adorando en silencio (hora de la brisa)» |
| Rosario | Canal del podcast con 2 temporadas (Rosario y Coronilla de la Divina Misericordia); contenido fijo |
| Salmos | Canal del podcast con 6 temporadas de 25 episodios; contenido fijo |
| Novenas | Unas 8, en cinco formatos (días de texto, oración única, podcast, lista de YouTube, vídeo); página de Novenas con las tarjetas |
| Oración en lenguas | Área del importador de vídeos de YouTube, con el mismo formato que Tiritaito Music. El importador ya está probado: se crea su fila de ajustes (tipo y taxonomía incluidos) cuando se quiera lanzar esta área. Playlist: «Lenguas» (`PLX21N4KPkRTQotWXk-qpVQSSzaXGuFbwU`, 11 vídeos); «Lenguas Ejército» (`PLX21N4KPkRTRjM3ZaOA25EfPwOpojpvU8`, 8 vídeos) es un subconjunto y no se importa por ahora |
| Vía Crucis | Área del importador de vídeos de YouTube: 2 playlists ampliables, una ficha por estación (aplazada hasta que exista su tipo de contenido) |
| Posesión mariana | Entrada sencilla: explicación, vídeo de YouTube y oración escrita |

**Podcast en Oraciones:** cuatro tipos llevan podcast (Adoraciones, Rosario, Salmos, Novenas). Para el podcast basta con que cada canal sea una entrada propia; solo se desaconseja meter los canales en una sola entrada densa. **Sigue sin decidirse** si Oraciones es una entrada por tipo o un tipo de contenido con plantilla única.
**Principio de unidad de presentación:** aunque el contenido varíe, la sección debe sentirse como una sola.

### H. Hombres de Dios

Hoy son **9 santos, y llegarán más**. La web vieja tenía 9 entradas (Papa Francisco, Papa León, Juan Pablo II, Maximiliano Kolbe, Emiliano Tardif, Padre Pío, San Serafín de Sarov, Teresita, Ana Catalina), a las que se sumarán nuevas..

✅ **Método técnico decidido el 3 de octubre de 2026 — reemplaza la decisión anterior (Layout + Elementos Guardados):** un tipo de contenido propio (CPT `hombres_de_dios`) con campos ACF y un único Layout de Avada que sirve de plantilla para todos los santos. Cada sección es un bloque del Layout que lee los campos del santo que se esté viendo y desaparece entero si ese campo está vacío (Conditional Rendering Logic) — así cada santo muestra solo las secciones que usa (unos llevan audio, otros discursos, otros solo biografía), y un cambio de diseño en un bloque llega a todos a la vez.

**Esto deja sin efecto la decisión anterior**, que descartaba Dynamic Content por asumir una estructura de campos uniforme: con "mostrar solo si" no hace falta que todos los santos usen las mismas secciones. Un santo nuevo es una entrada nueva, sin tocar la plantilla. Comprobado en Local el 29-30 de septiembre de 2026; en construcción desde el 1 de octubre. Detalle, secciones ya construidas y pendientes: `SISTEMAS_ACF.md` (ficha de Hombres de Dios). El podcast ya es una sección más de la ficha, para los 4 santos que tienen programa (Santa Teresita, Emiliano Tardif, Ana Catalina Emmerick y San Serafín de Sarov): ☑ construido, `SISTEMAS_ACF.md` (ficha del podcast).

### I. Próximos eventos

✅ **Resuelto (11 agosto 2026):** se usa la feature «Eventos» de Avada tal cual (`AVADA_ELEMENTOS_Y_PATRONES.md` §2.6). 🔲 Queda decidir si cada tarjeta lleva texto de contexto (*Events Text Display*).

---

## 5. Principios transversales

### 5.0 Unidad dentro de la diversidad

Aparece dos veces en la sesión de julio (Tiritaito, Oraciones) y conviene dejarlo como
regla general del proyecto, no solo de esas dos páginas:

> Cuando una página agrupa contenido de naturaleza distinta, cada pieza puede tener su
> propio tono o estilo visual, **pero el patrón de presentación debe ser compartido**,
> para que la persona sienta que está dentro de la misma sección aunque el contenido
> cambie.

Técnicamente es lo que ya resuelve el árbol de decisión de `AVADA_ELEMENTOS_Y_PATRONES.md`
Sección 1 (elemento nativo + ACF, shortcode parametrizable, o elemento Guardado, según quién
mantenga el contenido) — no es un principio nuevo, es la razón de negocio detrás de una
decisión técnica ya tomada.

### 5.1 Altura de sección y previsualización — añadido 14 julio 2026

Surgido en la sesión de equipo sobre la página de inicio, pero declarado explícitamente
como aplicable **a toda la web**, no solo a la home:

> Ninguna sección debe ocupar la pantalla completa por defecto — ni en la página de
> inicio ni en el resto de páginas — salvo que haya una razón explícita para hacerlo.
> Cada sección ocupa aproximadamente lo que su contenido necesita. El motivo: evitar que
> la página se sienta excesivamente larga, sobre todo en móvil, donde cada scroll cuesta
> más que en escritorio, pero también en el resto de pantallas.

Técnicamente, esto se traduce (ver `AVADA_BASE.md` §1, punto 3) en evitar
`min-height: 100vh` como valor por defecto en los Containers de Avada, y en que el
Proyecto 3 (Hno A) proponga bocetos visuales antes de construir cada sección — para
decidir la altura con criterio, no por inercia del editor.

**Aplicación concreta ya conocida — Novedades:** ver Sección 4.B. Debe ocupar
aproximadamente "media pantalla", con una referencia visual externa (estilo a definir)
que Carlitos compartirá con Hno C en foto — 🔲 sin cerrar todavía el patrón exacto. Se
decide cuando se construya la home, no en este documento.

**Previsualización con bocetos (cambio de responsable, 1 de septiembre de 2026):** antes
de construir cualquier sección nueva (no solo en la home), Hna C (Carlota) propone 2-3
opciones visuales en el Proyecto 4 — Diseño, Avada y Bocetos, respetando el ADN de
Tiritaito. El detalle completo del criterio vive en `EQUIPO_Y_PROYECTOS_CLAUDE.md`
Sección 11.4 y en `AVADA_BASE.md` §1 — no se repite aquí para no duplicar
mantenimiento.

---

## 6. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Confirmar si este Alcance sustituye ya el stub de `01-producto/ALCANCE_WEB_NUEVA.md`,
   o si falta una vuelta más con Hna C
2. Una vez cerrado: ~~actualizar `METODOLOGIA_CONSTRUCCION.md` Sección 4 (Hombres de Dios, Dynamic Content → Guardados)~~ **hecho el 3 de octubre de 2026 (Hombres de Dios pasa a Layout único + ACF)**, y actualizar su Sección 3     (Ejército de Intercesores ya no es sección
   suelta; Biblioteca entra en v1; Charlas de la Biblia vive bajo Tiritaito, no Biblioteca)
3. Revisar si `MIGRACION_CONTENIDO.md` necesita el mismo ajuste en su checklist de
   migración por sección
4. Carlitos: compartir con Hno C la referencia visual correcta de Novedades (bloque de
   noticias, no el hero/slider) para cerrar la Sección 4.B / 5.1
5. ~~Proyecto 5: retirar la UI de «Tip del día»~~ **Cancelado:** el Tip vuelve (14 nov). Falta decidir su diseño de datos (Sección 4.D).

**Preguntas abiertas** (ninguna bloquea empezar a construir Qué hacemos y Conecta cada
día, que ya tienen lo esencial definido):

| # | Pregunta | Sección |
|---|---|---|
| 1 | ~~¿Salmo del día vive dentro de Misa, o mantiene apartado propio?~~ **Resuelto (12 nov 2026):** apartado propio | E |
| 2 | ~~¿Dónde vive «Habla por la palabra»?~~ **Resuelto:** en la home, en «Dios te habla». Sigue abierta la ubicación de «Elige tu santo» | D, E |
| 3 | ~~¿Cómo se integra el sistema de vídeos de seminarios pasados con el nuevo formato de carteles?~~ **Resuelto en parte (17 septiembre 2026)** — ver Sección 4.C: los 2 vídeos del panel de "Más información" ya están decididos. Sigue abierta la arquitectura exacta de la nueva entrada con el catálogo completo (pregunta #10) | C |
| 4 | ¿"Canción del Ejército" se mantiene? | F |
| 5 | ~~¿La PWA de libros es Tiritaito for Creators, un módulo suyo, u otra cosa?~~ **Resuelto (14 nov 2026):** Libros y Películas se construyen de forma nativa (un CPT cada uno + Post Card que imita la PWA) y ya funcionan. 🔲 Queda decidir qué pasa con la PWA original al lanzar | H |
| 6 | ~~¿Oraciones es una entrada única densa o necesita estructura distinta?~~ **Resuelto en parte (10 oct 2026):** es una página-portal con una entrada por tipo; falta decidir si cada tipo es una entrada o un tipo de contenido con plantilla única (`SISTEMAS_ACF.md`, ficha de Oraciones y novenas) | G |
| 7 | ~~¿Se usa la feature Eventos de Avada tal cual, o se personaliza?~~ **Resuelto:** tal cual (`AVADA_ELEMENTOS_Y_PATRONES.md` §2.6); queda el texto de contexto de la tarjeta | I |
| 8 | ¿Se fija como regla formal el criterio "sección = 1 página si todo su contenido cabe en un solo lugar y está muy relacionado y dirigido a un mismo público; sección = varias entradas si cada apartado tiene personalidad propia" (ej. Tiritaito y Qué Hacemos ya siguen este patrón de facto)? Carlitos necesita pensarlo con el equipo antes de fijarlo — no aplicar como regla formal todavía | 5.0, E |
| 9 | ¿Cuál es el patrón visual exacto de Novedades (destacada + rejilla, solo rejilla, u otro)? Pendiente de referencia visual correcta compartida por Carlitos | B, 5.1 |
| 10 | ~~¿Cuál es la estructura exacta de la nueva entrada "Vídeos de los Seminarios"? ¿El mismo snippet importador puede servir también a Tiritaito Music y a Vía Crucis?~~ **Respondida y construida (12 noviembre 2026):** un mismo importador sirve para Música, Vía Crucis y Seminarios. Seminarios: tipo `video_seminario` (29 fichas, título «Mes Año»), casillas `sem_anio` y `sem_mes`, y el tipo como categoría `categoria_seminario`; ver `TIRITAITO_MUSIC_WEB_NUEVA.md` §17 y `SISTEMAS_ACF.md` (ficha de vídeos) | C |
| 11 | ¿Las entradas de Charlas, Rincón y Oraciones son Entradas o Páginas? Decide dónde aparecen las casillas del podcast | G, E |

---

*Para la mayor gloria de Dios · tiritaito.com*
