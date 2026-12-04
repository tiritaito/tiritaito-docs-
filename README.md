# tiritaito-docs
**Repositorio de documentación técnica y de producto para la reconstrucción de Tiritaito.com**

*Ad maiorem Dei gloriam et Mariae Virginis honorem*
*Actualizado el 3 de diciembre de 2026 (Misa v1.2, «Habla por la palabra» funcionando y «Dios te habla» en la página de Inicio). Actualizado el 2 de diciembre de 2026: documentación de Avada unificada en tres documentos (29 nov), equipo y Proyectos de Claude unificados en uno, nuevo documento de lanzamiento (que absorbe `MIGRACION_CONTENIDO.md`) y 14 documentos movidos a `historico/`.*

---

## Qué es este repositorio

Toda la documentación que el equipo usa para construir la Web Nueva de Tiritaito.com, en un solo sitio, sin fragmentación. Cada documento tiene **un dueño de contenido, una audiencia y una función clara** — si algo parece que debería estar en dos sitios a la vez, es una señal de que hay que fusionar, no duplicar.

**Regla de mantenimiento:** se edita el documento existente, no se crean copias con sufijo de versión (`_v2`, `_final`, `_nuevo`). El historial de versiones lo lleva git, no el nombre del archivo. **Excepción documentada:** el HTML de Tiritaito for Creators (`apps/v1/tiritaito-creators-v1-01.html` y `apps/v2/tiritaito-creators-v2-01.html`) es un caso especial — su nombre de archivo es siempre fijo (V2 por decisión de Carlitos del 26 julio 2026; V1 confirmado el 12 octubre 2026); el número real de versión (hoy v1-15 en V1) vive en el footer del HTML y en el changelog de cada versión, ver `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 2.

**Regla de movimiento a `historico/`:** los documentos que se sustituyen se mueven con `git mv` (así se conserva el historial) y, en el mismo commit, se sustituye este README.

---

## Estructura

```
tiritaito-docs/
├── README.md                              ← este documento
├── 00-nucleo-tecnico/
│   ├── 00_CORE.md
│   ├── 02_REF_PODCAST.md                    (solo el podcast de la web vieja, V1)
│   ├── 04_ENTORNO_LOCAL.md
│   └── TIRITAITO_FOR_CREATORS_VERSIONS.md   (absorbe 01_CREATORS_APP.md, retirado 26/07/2026)
├── 01-producto/
│   └── ALCANCE_WEB_NUEVA.md
├── 02-metodologia/
│   ├── METODOLOGIA_CONSTRUCCION.md
│   ├── LANZAMIENTO_WEB_NUEVA.md             ← nuevo, 1 diciembre 2026 — plan oficial del lanzamiento
│   │                                            (jornada única), recoge toda la investigación de migración
│   │                                            y, desde el 2 dic, la decisión de contenido (§4.15)
│   └── investigaciones/                     ← informes de investigación previos a una decisión de
│       ├── TIRITAITO_MUSIC_WEB_NUEVA.md         arquitectura, no documentos de referencia viva —
│       ├── SEMINARIOS_VIDEOS_WEB_NUEVA.md       se consultan, no se editan
│       ├── INVESTIGACION_PODCAST.md
│       └── INVESTIGACION_MIGRACION_LANZAMIENTO.md   ← 20/26 nov 2026 — constancia de la investigación
│                                                        de migración; el plan vivo es LANZAMIENTO_WEB_NUEVA.md
├── 03-guias-practicas/
│   ├── AVADA_BASE.md                        ← nuevo, 29 nov 2026 — cómo funciona Avada en nuestro
│   │                                            entorno: Local, Layouts, Global Options, tipografía,
│   │                                            CSS maestro, del Local a producción
│   ├── AVADA_ELEMENTOS_Y_PATRONES.md        ← nuevo, 29 nov 2026 — qué elemento resuelve cada necesidad,
│   │                                            cómo se configura y qué trampas hay; incluye el Cuaderno (§12)
│   ├── SISTEMAS_ACF.md                      ← nuevo, 29 nov 2026 — mapa de lo ya construido: casillas con
│   │                                            nombre exacto, piezas de Avada y trampas de cada sistema
│   ├── CHULETA_ALVARO.md                    ← base de Proyecto 3, 7 y 9
│   ├── CHULETA_CARLOTA.md                   ← base de Proyecto 4 y 6
│   ├── CHULETA_CODIGO_AVADA.md              ← base de Proyecto 11
│   ├── avada-custom-css.css                 ← archivo MAESTRO del CSS de mejoras de Avada (v024, confirmada el
│   │                                            2 dic 2026); manda sobre lo pegado en Avada → Options → Custom CSS
│   └── exports/
│       ├── avada-global-options.json        (export saneado, sin credenciales — no incluye el CSS de mejoras)
│       ├── claves_conocidas.json            (línea base de claves para detectar drift)
│       └── saneador-avada-options.html      (herramienta de saneado, corre en el navegador —
│                                                pendiente añadir el vaciado del campo custom_css)
├── 04-vision-y-equipo/
│   ├── ARQUITECTURA_Y_ROADMAP.md
│   └── EQUIPO_Y_PROYECTOS_CLAUDE.md         ← nuevo, 29 nov 2026 — roles, Proyectos de Claude, flujo,
│                                                GitHub, uso de Claude y texto exacto de las instrucciones
├── apps/
│   ├── v1/
│   │   ├── tiritaito-creators-v1-01.html            ← nombre SIEMPRE fijo, se sobreescribe (versión real: v1-15, en el footer)
│   │   └── CHANGELOG-v1-web-vieja.md
│   └── v2/
│       ├── tiritaito-creators-v2-01.html            ← nombre SIEMPRE fijo, se sobreescribe
│       ├── CHANGELOG-v2-web-nueva.md
│       ├── snippet-tt-creators-endpoint-central.php ← PHP del endpoint (✅ real y completo, 26/07/2026; 3/12/2026: «Dios te habla» en la página de Inicio)
│       ├── tt-podcast-importador.php                ← v1.1 (10 octubre 2026) — importador de feeds del podcast
│       ├── tt-video-importador.php                  ← v1.2 (7 noviembre 2026) — importador de vídeos de YouTube
│       │                                                (Música, Vía Crucis, Seminarios); probado en Local el 6/11
│       ├── tt-sem-tipo-automatico.php               ← v1.3 (7 noviembre 2026) — tipo de cada vídeo de seminario
│       │                                                como categoría `categoria_seminario`
│       ├── tt-misa-lecturas.php                     ← v1.2 (3 diciembre 2026) — lecturas de la Misa desde Evangelizo, con título litúrgico
│       ├── tt-salmo-del-dia.php                     ← Salmo del día (Evangelizo + podcast Salmos)
│       ├── tt-habla-js.html                         ← script de «Habla por la palabra» (va en un Code Block, no en Code Snippets)
│       │                                                (⚠️ ubicación propuesta: hoy no hay sitio fijado; igual que la copia de citas-biblicas-cee.json)
│       └── tt-salmo-verificar-episodios.php         ← solo lectura: comprueba los «Salmo N» del 1 al 150
│                                                        (⚠️ los tres últimos constan en `SISTEMAS_ACF.md`; confirmar que están subidos)
└── historico/
    ├── INFORME_ESTRATEGICO_2026_1.md
    ├── INVESTIGACION_HERRAMIENTAS_2026.md
    ├── METODOLOGIA_WEB_NUEVA_v2.md
    ├── Diagnóstico original v1.md
    ├── CONFIGURACION_PROYECTOS_CLAUDE_Y_GITHUB.md
    ├── ALCANCE_WEB_NUEVA_v1.md
    │   ── movidos el 29/11/2026 (sustituidos por los tres documentos de Avada y por el de equipo) ──
    │   ── y el 2/12/2026: MIGRACION_CONTENIDO.md (sustituido por LANZAMIENTO_WEB_NUEVA.md §4.15) ──
    ├── GUIA_AVADA_LOCAL.md · TIPOGRAFIA_AVADA.md · CATALOGO_ELEMENTOS_AVADA.md · CUADERNO_DEL_CONSTRUCTOR.md
    ├── GUIA_ANADIR_MOLDE_NOVEDADES.md · HOMBRES_DE_DIOS_ESTRUCTURA.md · PODCAST_ESTRUCTURA.md
    ├── VIDEOS_ESTRUCTURA.md · ORACIONES_ESTRUCTURA.md · conecta_estructura.md
    └── ORGANIZACION_EQUIPO_Y_HERRAMIENTAS.md · INSTRUCCIONES_PROYECTOS_CLAUDE.md · CONSUMO_USO_CLAUDE_EQUIPO.md
```

---

## Índice de documentos

| Documento | Carpeta | Propósito — responde a... | Audiencia principal | Mantiene actualizado | Frecuencia |
|---|---|---|---|---|---|
| `00_CORE.md` | `00-nucleo-tecnico/` | Stack técnico, endpoints, convenciones de código, mapa de `wp_options`/ACF/CPT | Hno A | Hno A | Baja — cambia solo si cambia el stack |
| `02_REF_PODCAST.md` | `00-nucleo-tecnico/` | Arquitectura del sistema de podcast, shortcode `[tt_podcast]`. **Solo V1.** La web nueva se documenta en `SISTEMAS_ACF.md` (ficha del podcast) | Hno A | Hno A | Baja |
| `04_ENTORNO_LOCAL.md` | `00-nucleo-tecnico/` | Constantes y particularidades del entorno Local (distinto de producción) | Hno A | Hno A | Media — actualizado el 29/11/2026 (Avada 7.16.4, preguntas abiertas cerradas) |
| `TIRITAITO_FOR_CREATORS_VERSIONS.md` | `00-nucleo-tecnico/` | Qué es y cómo funciona la PWA de editores, V1 vs V2, dónde vive cada archivo en GitHub, formato de changelog, alcance confirmado por versión, especificación técnica de cada módulo | Hno A | Hno A | Media — cada versión nueva de la app |
| `ALCANCE_WEB_NUEVA.md` | `01-producto/` | Qué secciones tiene la web nueva y con qué prioridad | Hna C | Hna C | Alta mientras se decide el alcance |
| `METODOLOGIA_CONSTRUCCION.md` | `02-metodologia/` | Diagnóstico técnico heredado + dónde vive cada pieza de contenido ya decidida y su estado. ⚠️ Duplica en parte a `SISTEMAS_ACF.md`: pendiente decidir si se archiva | Hno A, Hna C | Hno C (investigación) | Media |
| `LANZAMIENTO_WEB_NUEVA.md` | `02-metodologia/` | **Nuevo, 1/12/2026.** Qué contenido se migra (Sección 4.15, absorbe `MIGRACION_CONTENIDO.md`) y cómo se pasa la web nueva de Local a producción en una jornada: decisiones, hallazgos, requisitos, día D (retirada, ensayo, GO/NO-GO, promoción), vuelta atrás, qué mirar en cPanel y qué se vigila después | Carlitos, Hno A, Hna C | Hno C (investigación) | Alta hasta el lanzamiento; después pasa a constancia |
| `AVADA_BASE.md` | `03-guias-practicas/` | **Nuevo, 29/11/2026.** Cómo funciona Avada en nuestro entorno: principios de trabajo, Local y licencia, dos ordenadores, Layouts, decisiones de Global Options, tipografía, reglas y estado del CSS maestro, y lo que toca a Avada al pasar a producción | Hno A | Hno C (investigación) | Media — cuando una configuración global cambia o madura |
| `AVADA_ELEMENTOS_Y_PATRONES.md` | `03-guias-practicas/` | **Nuevo, 29/11/2026.** «Tengo esta necesidad: ¿qué elemento de Avada la resuelve, cómo se configura y qué trampas hay?» — organizado por necesidad, con tres niveles de certeza (✅ 🔲 ❌). Su Sección 12 es el Cuaderno donde Álvaro anota hallazgos | Hno A (lo consulta antes de recomendar), Hna C (referencia opcional) | Hno A escribe, Hno C reconcilia | Media — crece según se prueban elementos |
| `SISTEMAS_ACF.md` | `03-guias-practicas/` | **Nuevo, 29/11/2026.** Mapa de lo ya construido: Novedades, Hombres de Dios, podcast, vídeos de YouTube, Oraciones y novenas y Conecta cada día — con el nombre exacto de cada casilla, las piezas de Avada y las trampas ya pisadas | Hno A, Hna C | Hno C (investigación), a partir de lo que devuelvan las cuentas | Alta mientras se construye |
| `CHULETA_ALVARO.md` | `03-guias-practicas/` | Referencia compacta para las cuentas ligeras de construcción (Proyecto 3, 7 y 9). La Clase CSS se resuelve pidiendo una clase a Proyecto 11, nunca escribiéndola por cuenta propia. Incluye lanzamiento y hallazgos del CSS maestro v022 | Hno A | Hno C (investigación) | Baja — solo cuando algo operativo cambia de verdad |
| `CHULETA_CARLOTA.md` | `03-guias-practicas/` | Referencia compacta para las cuentas ligeras de bocetos (Proyecto 4 y 6). Carlota dibuja libre; la tabla de «qué es nativo» queda como ayuda | Hna C | Hno C (investigación) | Baja |
| `CHULETA_CODIGO_AVADA.md` | `03-guias-practicas/` | Manual único de la cuenta de Código en Avada: reglas firmes, cómo escribir una ficha, formato de respuesta, diagnóstico paso a paso, ritual tras actualizar Avada | Hno A (Proyecto 11) | Hno C (investigación) | Media |
| `avada-custom-css.css` | `03-guias-practicas/` | El archivo MAESTRO del CSS de mejoras de elementos de Avada, con una ficha por bloque. Manda sobre lo pegado en Avada → Options → Custom CSS, que es solo su copia desplegada | Hno A (Proyecto 11 lo escribe y lo mantiene) | Proyecto 11 | Media — cada mejora nueva o corregida |
| `ARQUITECTURA_Y_ROADMAP.md` | `04-vision-y-equipo/` | FODA, política sobre la web vieja (incluida su caducidad), fases del proyecto con el lanzamiento en jornada única, glosario | Carlitos | Hno C (investigación) | Baja |
| `EQUIPO_Y_PROYECTOS_CLAUDE.md` | `04-vision-y-equipo/` | **Nuevo, 29/11/2026.** Roles, mapa de Proyectos de Claude, flujo de trabajo, decisiones que requieren coordinación, qué documento actualizar cuando cambia algo, GitHub, uso de Claude, WPMobile.app, Search Console, colaboración externa en pausa y el **texto exacto** de las instrucciones de cada Proyecto | Todos los dueños de cuenta, Carlitos | Hno C (investigación), con quien edite directamente en claude.ai | Media — cada vez que cambia la organización o el criterio de un Proyecto |

**`historico/`** — documentos superados, conservados como referencia de cómo evolucionaron las decisiones. No se editan ni se usan como fuente de verdad; si algo de ahí sigue siendo válido, ya está incorporado en la versión activa correspondiente. Desde el 29/11/2026 incluye los registros de cada sistema (podcast, vídeos, Oraciones, Hombres de Dios, Conecta, moldes de Novedades), con sus planes de pruebas paso a paso y sus inventarios de preguntas: si alguna vez hace falta una prueba concreta, está ahí.

**`apps/`** — código fuente de Tiritaito for Creators (HTML autocontenido), su changelog y los snippets PHP que sirven a la web nueva, en `v1/` (web vieja, solo mantenimiento; se retira el día del lanzamiento) y `v2/` (web nueva, desarrollo activo). Ver `TIRITAITO_FOR_CREATORS_VERSIONS.md` para el detalle de cada versión.

**`03-guias-practicas/exports/`** — export real y saneado de Avada Global Options (`avada-global-options.json`), su línea base de claves para detectar cambios (`claves_conocidas.json`) y la herramienta que genera ambos (`saneador-avada-options.html`, corre en el navegador). Se regenera cada vez que alguien cambia y guarda un ajuste de Avada Global Options — procedimiento en `AVADA_BASE.md` Sección 2.4. Cuando una tabla de un documento y el export no coinciden, **manda el export**. El CSS de mejoras (campo `custom_css`) ya no vive aquí: su fuente es `avada-custom-css.css`.

**`02-metodologia/investigaciones/`** — informes de investigación de Proyecto 2 sobre una pieza concreta antes de que el equipo decida su arquitectura (Tiritaito Music, vídeos de Seminarios, el podcast, la migración y el lanzamiento). Son una fotografía del momento en que se escribieron, no un documento vivo — cuando una decisión ya tomada aquí se aplica a los documentos de referencia, el informe se queda igual como constancia de cómo se llegó a esa decisión.

---

## Cómo empezar, según quién seas

| Si eres... | Lee primero |
|---|---|
| Nuevo en el equipo | Este README → `ARQUITECTURA_Y_ROADMAP.md` → `ALCANCE_WEB_NUEVA.md` |
| Hno A, sesión de código en Local | `00_CORE.md` + `04_ENTORNO_LOCAL.md` + el documento específico de tu tarea |
| Hno A, sesión de Avada/maquetación | `AVADA_BASE.md` + `AVADA_ELEMENTOS_Y_PATRONES.md` + `SISTEMAS_ACF.md` (la ficha del sistema que toque: Hombres de Dios, podcast, Novedades…) |
| Hno A, algo que Avada no ofrece nativo y necesita CSS/código visual | Genera el TRASPASO (formato en `CHULETA_ALVARO.md`) y llévalo a **Proyecto 11 — Código en Avada** — nunca lo resuelvas escribiendo la Clase CSS por tu cuenta |
| Hno A, sesión de Tiritaito for Creators (V1 o V2) | `TIRITAITO_FOR_CREATORS_VERSIONS.md` |
| Hno A, preparar Local para el lanzamiento | `LANZAMIENTO_WEB_NUEVA.md` (Secciones 4.4 y 6) + `AVADA_BASE.md` Sección 7 |
| Hno A, sesión del podcast, de vídeos, de una novena o de Conecta cada día | `SISTEMAS_ACF.md` (ficha correspondiente) + `AVADA_ELEMENTOS_Y_PATRONES.md` |
| Hna C, boceto de una sección nueva | Dibuja libre; `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 6 es una referencia opcional, no un paso obligatorio. Para el boceto de una sección con sistema ya construido, la ficha de `SISTEMAS_ACF.md` explica qué hay |
| Hna C, decisión de producto | `ALCANCE_WEB_NUEVA.md` |
| Hna C, revisando qué migrar | `LANZAMIENTO_WEB_NUEVA.md` Sección 4.15 |
| Hna C, avisos a los editores del día del lanzamiento | `LANZAMIENTO_WEB_NUEVA.md` (Secciones 6 a 8) |
| Carlitos, coordinación | `EQUIPO_Y_PROYECTOS_CLAUDE.md` |
| Carlitos, lanzamiento | `LANZAMIENTO_WEB_NUEVA.md` (Secciones 1, 5, 7 y 10) |
| Quien edite las instrucciones de un Proyecto en claude.ai | `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 11 — y traer el cambio de vuelta al documento |

---

## Estado global — pendientes que cruzan varios documentos

*(Panel de control rápido — el detalle de cada uno vive en su documento correspondiente.)*

### Organización de la documentación

| Pendiente | Dónde se resuelve | Bloquea a |
|---|---|---|
| **Repegar en claude.ai las instrucciones de los Proyectos afectados, reconectar el GitHub de cada Proyecto y pulsar «Sync now»** (subir a GitHub no actualiza las instrucciones personalizadas) | `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 12 | Que las cuentas trabajen con los documentos nuevos y no con los antiguos |
| Confirmar que existen y están configurados el Proyecto 9 (cuenta de repuesto de construcción) y el Proyecto 11 (Código en Avada) con su bloque | `EQUIPO_Y_PROYECTOS_CLAUDE.md` Secciones 11.9 y 11.11 | Que el sistema de código en Avada funcione de verdad |
| Comprobar que `MIGRACION_CONTENIDO.md` (ya en `historico/`) no contenía nada que no esté en `LANZAMIENTO_WEB_NUEVA.md` Sección 4.15 (no tengo su contenido completo); repuntar las citas que le queden en las chuletas y en `EQUIPO_Y_PROYECTOS_CLAUDE.md` | `LANZAMIENTO_WEB_NUEVA.md` Sección 4.15 | Que no se pierda ninguna decisión de contenido |
| Decidir si `METODOLOGIA_CONSTRUCCION.md` se archiva (duplica en parte a `SISTEMAS_ACF.md` y `AVADA_ELEMENTOS_Y_PATRONES.md`; hay que mantenerlo en dos sitios) | `METODOLOGIA_CONSTRUCCION.md` Sección 6 | Evitar mantenimiento doble |
| Ubicar `PREPARAR_MIGRACION_LOCAL.md` y `audit-code-blocks.php` (los citan `LANZAMIENTO_WEB_NUEVA.md` y `AVADA_BASE.md`, pero no constan en el árbol de este README) | `LANZAMIENTO_WEB_NUEVA.md` Sección 11 | La preparación de Local para el lanzamiento |
| Confirmar que `tt-salmo-del-dia.php` y `tt-salmo-verificar-episodios.php` están subidos a `apps/v2/` | `SISTEMAS_ACF.md` Sección 7 | Que el repositorio sea la copia de referencia de los snippets |
| Confirmar si `01_CREATORS_APP.md` tenía contenido real en GitHub que no llegara a este Proyecto antes de darlo por eliminado | `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 0 | Eliminación definitiva de ese archivo |
| Actualizar `CHULETA_ALVARO.md`: sigue con Helvetica Neue en el cuerpo (la decisión del 23/10 es Poppins) y remite los widgets propios a un Code Snippet, mientras «Habla por la palabra» y «Elige tu santo» se montaron en un Code Block; decidir cuál es el criterio | `CHULETA_ALVARO.md` · `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 11 | Que las cuentas de construcción no trabajen con criterios caducados |

### Lanzamiento

| Pendiente | Dónde se resuelve | Bloquea a |
|---|---|---|
| **Cumplir los requisitos para fijar el día** (copias de la web vieja abiertas en Local y descarga cronometrada, Screaming Frog y tabla de 301, Local auditado y dos SQL generados, espacio medido, cPanel preparado, claves y token nuevos, editores avisados) — después el equipo elige el día | `LANZAMIENTO_WEB_NUEVA.md` Sección 5 | La jornada única de lanzamiento |
| Carlitos: mirar la lista de comprobaciones de cPanel (disco, JetBackup, `.htaccess`, PHP…) | `LANZAMIENTO_WEB_NUEVA.md` Sección 10 | Confirmar la decisión de raíz y los tiempos del día D |
| **Decidir Adapta RGPD (aviso de cookies) y qué se queda de Jetpack**; decidir fuentes de Google en modo Local y consentimiento si habrá YouTube incrustado o estadísticas | `LANZAMIENTO_WEB_NUEVA.md` Sección 4.3 · `AVADA_BASE.md` Sección 4 | Requisito previo al lanzamiento |
| Aplicar los prefijos de URL aprobados (`/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/` y categorías con guion) **antes** de lanzar y guardar los enlaces permanentes | `SISTEMAS_ACF.md` Sección 8 | Enlaces compartidos (cambiarlos después exige 301 de por vida) |
| **Limpieza de relleno de Global Options** (dirección de ejemplo de Brooklyn, teléfono y email de ejemplo, copyright de Avada, slugs traducidos, favicon): requisito de salida | `AVADA_BASE.md` Sección 7 | Salida a producción |
| Decidir qué valores de Global Options son los correctos en Local (el export del 14/11 no coincide con lo que se dio por configurado en Lightbox, búsqueda, compartir, Page Title Bar y breadcrumbs); producción hereda lo que haya | `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 10 | Lo que viaja a producción |
| Comprobar el valor actual de «Disable Code Block Encoding» (el export del 14/11 lo tenía marcado) y que ningún Code Block lleva el dominio de Local | `AVADA_BASE.md` Sección 7 · `LANZAMIENTO_WEB_NUEVA.md` Sección 4.4 | Migración correcta |
| Crear Search Console **después** de lanzar (prefijo de URL, archivo HTML) y enviar el mapa | `LANZAMIENTO_WEB_NUEVA.md` Secciones 4.13 y 8 · `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 9 | Datos reales de indexación |
| V1 desaparece el día del lanzamiento: retirar su HTML, repartir V2 con token y `WP_BASE` nuevos y archivar el Proyecto 1 a los 45 días | `LANZAMIENTO_WEB_NUEVA.md` Sección 4.12 · `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 1 | Archivado de V1 |
| Política de licencia de WPMobile.app (por sitio): por defecto no se activa en el ensayo, solo al cambiar de web | `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 8 | Cualquier prueba de la app contra staging |

### Avada: CSS, tipografía y ajustes

| Pendiente | Dónde se resuelve | Bloquea a |
|---|---|---|
| **CSS maestro — hallazgos de la v022 a comprobar en la v024 (la vigente, confirmada el 2/12):** variables propias escritas con un solo guion (`-tt-r-web`, `-tt-chip-*`); el CSS y el script del selector de Conecta no están en el archivo (al migrar viaja lo pegado en Avada, no el maestro); dos mejoras con ID heredado (`#tt-conecta-tabs`, `#tt-toggle-intro`); archivo muy por encima del aviso de ~600 líneas (1207 en la v022, unas 1.600 según Álvaro en la v024), 64 `!important` y rutas con dominio de Local. Confirmar además que lo pegado en Avada y el archivo son idénticos (ya falló una vez en «Elige tu santo») y que el archivo v024 está subido a GitHub | `AVADA_BASE.md` Sección 6.3 | Exportar para el lanzamiento con las dos copias idénticas |
| Aplicar la norma de 15 px (`--tt-r-web`) en Toggles, Forms y el botón, que siguen en 10 px | `AVADA_BASE.md` Sección 4 | Bordes coherentes en elementos nuevos |
| **Tipografía:** ✅ hecho (6 sets, Poppins subida, escala v1.5). Pendiente sin urgencia: reparar 24 variables con nombre en español (`--awb-tipografía…`), márgenes de H1–H6 con coma decimal, acordeón en Helvetica, 9 H1 en el carrusel de santos, comprobar que ya no se pide Google Fonts; avisar a Carlota (Poppins, 4 niveles de texto); mirar la home en un móvil real | `AVADA_BASE.md` Secciones 5.7 | Cerrar la tipografía de la web nueva |
| Saneador: añadir el vaciado del campo `custom_css` del export | `AVADA_BASE.md` Sección 2.4 | Un export que no arrastre el CSS entero |
| Confirmar en Local que la versión de Avada instalada incluye Filtros de Fondo (Backdrop Filters) antes de que Carlota cuente con «cristal esmerilado» en un boceto | `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 6 | Cualquier boceto con ese efecto |
| Decidir si el campo de clase CSS a nivel de página entera (Page Options) entra en la prohibición del 6/09/2026 | `AVADA_BASE.md` Sección 3 | Uso de ese campo concreto |
| Probar el **Lightbox anidado dentro de un Modal** | `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 4.2 | Panel «Más información» de Seminarios |
| Completar el nombre de los ~70 elementos de Avada Builder Elements sin inventariar | `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 13 | Que el catálogo cubra todos los elementos activos |
| Confirmar en Local si el Off-Canvas «Menu Movil» está diseñado y probado por dentro, o solo registrado como borrador | `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 4.3 | Cierre del menú móvil |

### Producto y construcción

| Pendiente | Dónde se resuelve | Bloquea a |
|---|---|---|
| Revisión final de `ALCANCE_WEB_NUEVA.md` con Hna C | `ALCANCE_WEB_NUEVA.md` | Fase 2 de `ARQUITECTURA_Y_ROADMAP.md` |
| Alcance completo de V2 de Tiritaito for Creators (solo Novedades y Devocional parcial confirmados) | `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 5 | Construcción de cualquier módulo nuevo |
| **Tip y Promesa del día («Dios te habla»):** Avada hecho y probado en Local (3/12); app v2-08 construida (según Proyecto 5, sin verificar contra el HTML); PHP del 3/12 guarda en casillas de la página de Inicio (probado con simulador). Falta: probar el PHP en el Local real (nueve pruebas con curl), confirmar en Ajustes → Lectura que Inicio es la página estática, borrar `dgh_*` de la Options Page «Devocional», decidir qué se ve si hoy no se ha subido nada, purga de LiteSpeed; actualizar `00_CORE.md` §3, `TIRITAITO_FOR_CREATORS_VERSIONS.md` §5 y §7, `ALCANCE_WEB_NUEVA.md` §4.D y `SISTEMAS_ACF.md` (ficha nueva) | `ALCANCE_WEB_NUEVA.md` §4.D · `snippet-tt-creators-endpoint-central.php` | «Dios te habla» en la home |
| **Habla por la palabra:** ✅ funcionando (3/12): 500 citas (`citas-biblicas-cee.json`), clases `tt-habla-*` restauradas. Falta: ancla `dios-te-habla` en la home; pruebas de compartir, móvil real y tablet; excluir `tt-habla-js` de LiteSpeed y cambiar `RUTA_JSON` en producción; comprobar si «cee» es la Conferencia Episcopal Española y si exige crédito; revisar las 500 citas contra la Biblia; fijar dónde se guardan el script y la copia del JSON; el PDF es una imagen (no accesible); falta su ficha en `SISTEMAS_ACF.md` | Informes de Proyecto 3 (1/12) y de cierre (3/12) · `METODOLOGIA_CONSTRUCCION.md` Sección 3 | «Dios te habla» |
| **Novedades — modelo hero (decidido el 2/12, sustituye al sistema de moldes):** CPT `novedad_hero` (casillas `nvh_*`), Post Cards en carrusel a ancho completo. **PHP hecho el 3/12:** las rutas `/novedades` leen y escriben `novedad_hero`; el tipo viejo `novedades` ya no se registra (desaparece su menú de wp-admin; las entradas viejas quedan en la base de datos). Solo imagen; ocultar = borrador; `fecha` = fecha de publicación y ordena el carrusel (más reciente primero); puente temporal `molde`/`categoria` para la app v2-08. **Falta:** probar el PHP en el Local real; **app v2-09** (traspaso a Proyecto 5: `TRASPASO_PROYECTO5_APP_V2-09.md`), y quitar el puente cuando se reparta; Álvaro: Post Cards ordenado por fecha descendente, altura fija, caja translúcida, dos columnas, móvil y boceto de Carlota; borrar las entradas viejas y el grupo ACF «Novedades — Campos»; probar con LiteSpeed. `TIRITAITO_FOR_CREATORS_VERSIONS.md` §5-6, `SISTEMAS_ACF.md` §2, `00_CORE.md` §3.3 y `ALCANCE_WEB_NUEVA.md` §4.B siguen describiendo los moldes | Informe de Álvaro (2/12) · `TRASPASO_PROYECTO5_APP_V2-09.md` · `snippet-tt-creators-endpoint-central.php` | Que los editores publiquen novedades desde la app y que se vean en la home |
| Confirmar con Hno A tres avisos del PHP real: sin límite de peticiones, sin validación de tipo/tamaño en subidas, sin Biblioteca ni gestión de entradas | `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 7.1 | Decidir si se restauran o si el sistema se queda así a propósito |
| Montar Dynamic Content de **Devocional** (Virgen, Brisa, Lenguas) en Avada (backend ACF confirmado) | `SISTEMAS_ACF.md` Sección 7 | Que Conecta cada día se vea en la web pública |
| **Hombres de Dios:** borrar en ACF las dos subcasillas sin uso de Discursos, confirmar Header y Footer del Layout y «Show in Nav Menus», decidir la barra de título, cargar los 12 santos reales y construir la portada o rotación (con Post Cards: Post Slider no lee CPT) | `SISTEMAS_ACF.md` Sección 3 | Cierre de la ficha y carga de contenido real |
| **Ejército de Intercesores (página):** necesita un estudio nuevo antes de construirse (14/11). La tarjeta diaria ya vive en Conecta cada día | `ALCANCE_WEB_NUEVA.md` §4.G | Página del Ejército |
| **Elige tu santo:** montado como Off-Canvas tipo Popup en una página de prueba (28/11), con 82 imágenes; la ubicación sigue sin decidirse; falta su ficha en `SISTEMAS_ACF.md`. Incidencia del 28/11: el CSS dejó de aplicarse hasta repegarlo (causa sin confirmar) | Informe de Álvaro (28/11) · `ALCANCE_WEB_NUEVA.md` §4.E | Montaje en una página |
| **Libros:** registrar los campos y cómo se cargan los libros; decidir qué pasa con la PWA original al lanzar | `ALCANCE_WEB_NUEVA.md` §4.H | Mantenimiento de Libros |
| **Vídeos de Seminarios:** datos listos (29 fichas); falta construir el panel «Más información» (Modal con 2 vídeos) y la entrada «Vídeos de los Seminarios», con el diseño de Carlota | `SISTEMAS_ACF.md` Sección 5 · `METODOLOGIA_CONSTRUCCION.md` Sección 3 | Boceto J v5 y la nueva entrada |
| **Tiritaito Music / vídeos:** explicar el aviso «frenado: iba a retirar 22 de 64 fichas» (no pulsar «Aplicar de todos modos» antes de entenderlo ni de exportar); por qué YouTube tiene 70 vídeos y la web carga 64; vista previa real al compartir (solo en producción); semáforo en la app (Proyecto 5); retirar los generadores antiguos de YouTube de la app al migrar; área de Lenguas sin crear | `SISTEMAS_ACF.md` Sección 5 · `TIRITAITO_FOR_CREATORS_VERSIONS.md` §8 | Lanzamiento de Música y de la página de vídeos de Seminarios |
| **Podcast:** instalar/confirmar el importador v1.1 y las casillas nuevas en Local; plan de pruebas P1b–P15 sin ejecutar; Charlas de la Biblia (3 temporadas, ~70 episodios) y feeds que faltan; comprobar San Serafín 36/36; traspasos a Proyecto 11 (botón vídeo/audio, barra del reproductor, Anterior/Siguiente). El cron: se deja WP-Cron y se prueba el día del lanzamiento | `SISTEMAS_ACF.md` Sección 4 | Paso a producción del podcast |
| **Conecta cada día:** audio del Salmo en Safari de Mac y en iPhone real (sin causa conocida); crear (si faltan) `misa_fuente` y las cuatro casillas `*_titulo` de Misa y comprobar los títulos; **revisar con el leccionario la tabla de fórmulas `tt_misa_libros()`** (escrita de memoria: faltan profetas menores, Eclesiástico y Lamentaciones) y pasar `tt_misa_auditar( 366 )` una vez; cargar los datos reales del Ejército y borrar el tipo y el CSS antiguos; quitar el relleno de 150/210 px de las pruebas; comprobar que LiteSpeed no deja el día anterior; **el ID de «Conecta cada dia» es 5514 en Local (la 3572 ya no existe): comprobar `tt_conecta_page_id`** | `SISTEMAS_ACF.md` Sección 7 · informe de cierre del 3/12 | Abrir Conecta cada día al público |
| **Oraciones y novenas:** sellar las fichas (faltan Espíritu Santo, Sagrados Corazones y Pentecostés) y recoger resultados de pruebas; confirmar el formato de la Inmaculada; contenido por revisar antes de cargarlo (títulos «[TÍTULO DEL DÍA N]», tildes, errata «Jn 15, 15»); decidir arquitectura de Oraciones (una entrada por tipo o tipo único), portal, Rosario y Adoraciones | `SISTEMAS_ACF.md` Sección 6 | Cierre de las novenas y de Oraciones |

### Resuelto desde la versión anterior

| Qué | Cómo |
|---|---|
| Versión de Avada de producción | ✅ 7.16.4, igual que Local (28/11/2026) |
| Raíz o `/blog/` | ✅ La raíz (`LANZAMIENTO_WEB_NUEVA.md` Sección 3, D1); se confirma al mirar la redirección de la raíz |
| Cron de WordPress | ✅ Se deja WP-Cron y se prueba el día del lanzamiento (`SISTEMAS_ACF.md` Sección 8) |
| Prefijos de URL | ✅ Propuesta aprobada (`SISTEMAS_ACF.md` Sección 8); falta aplicarla |
| PIN y token de producción | ✅ Token de escritura nuevo; PIN sin cambios; token de lectura sin renovar (`LANZAMIENTO_WEB_NUEVA.md` Sección 3, D6) |
| Configuración de tipografía de la web nueva | ✅ Hecha (`AVADA_BASE.md` Sección 5) |
| Post Cards filtra por valor de casilla | ✅ Funciona (26-27/10/2026) |
| Plan de despliegue Local → producción | ✅ Documentado: jornada única (`LANZAMIENTO_WEB_NUEVA.md`) |
| Unificación de la documentación de Avada y del equipo | ✅ 29/11/2026 (tres documentos de Avada y `EQUIPO_Y_PROYECTOS_CLAUDE.md`) |
| Documentos nuevos subidos a GitHub y 14 sustituidos movidos a `historico/` (incluido `MIGRACION_CONTENIDO.md`) | ✅ 2/12/2026 |

---

*Para la mayor gloria de Dios · tiritaito.com*
