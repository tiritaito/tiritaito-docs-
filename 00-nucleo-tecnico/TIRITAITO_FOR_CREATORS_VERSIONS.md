# TIRITAITO_FOR_CREATORS_VERSIONS | Versiones de Tiritaito for Creators

**Dueño**: Hno A
**Audiencia**: Hno A · Carlitos (coordinación de GitHub)
**Propósito**: Diferencia entre V1 y V2 de la app, dónde vive cada archivo en GitHub, formato de changelog, y alcance confirmado de funcionalidades nuevas por versión
**Versión**: (controlada por Git)
**Última actualización**: 2026-11-29 (referencias repuntadas a `SISTEMAS_ACF.md` y `EQUIPO_Y_PROYECTOS_CLAUDE.md`; caducidad de V1 = día del lanzamiento)

---

## 0. Qué es este documento

⚠️ **Este documento absorbe `01_CREATORS_APP.md` (retirado, 26 julio 2026).** Ese documento
llevaba tiempo sin contenido propio más allá de una nota de "pendiente de actualizar" —
todo lo que debía describir (arquitectura, endpoints, especificación de módulos) ya vive
aquí, repartido entre las secciones 1, 6 y 7. No hay una sección separada de "arquitectura
general" porque la app es deliberadamente simple: un único archivo HTML autocontenido con
JS vanilla, que habla con WordPress vía los endpoints de la Sección 4 de `00_CORE.md` — no
hay más capas que documentar aparte de eso.

Responde: **¿qué diferencia hay entre V1 y V2 de Tiritaito for Creators, dónde vive cada archivo en GitHub, y qué funcionalidad nueva está confirmada para V2?**

| Si necesitas... | Ve a este documento en su lugar |
|---|---|
| Instrucciones completas del Proyecto 5 de Claude (protocolo de sesión) | `EQUIPO_Y_PROYECTOS_CLAUDE.md` (Sección 11.5) |
| Mapa completo de `wp_options` / ACF / CPT del sistema | `00_CORE.md` |
| **V1 vs V2, changelog, alcance confirmado por versión, especificación de cada módulo** | **Este documento** |

---

## 1. V1 vs V2 — diferencias clave

| | V1 (web vieja) | V2 (web nueva) |
|---|---|---|
| Endpoint | `tiritaito.com/blog/wp-json` | `tiritaito-real.local/wp-json` (en Local) |
| Ciclo de trabajo | Solo bugs críticos, sin funcionalidad nueva | Desarrollo activo, funcionalidades nuevas |
| Nombre del archivo en GitHub | ⚠️ **Fijo siempre**: `tiritaito-creators-v1-01.html` (ver Sección 2 — corregido 30 octubre 2026) | ⚠️ **Fijo siempre**: `tiritaito-creators-v2-01.html` (ver Sección 2 — decisión de Carlitos, 26 julio 2026) |
| Dónde vive el número real de versión | Solo en el footer del HTML y en el título de la entrada de `CHANGELOG-v1-web-vieja.md` (hoy **v1-15**) | Solo en el footer del HTML y en el título de la entrada de `CHANGELOG-v2-web-nueva.md` |
| Autenticación | Token `TT_WRITE_TOKEN`, header `X-TT-Token` | Token `TT_WRITE_TOKEN`, header `X-TT-Token` (mismo patrón, confirmado 26 julio 2026 contra el HTML real) |

El código de ambas versiones es muy parecido — los cambios son puntuales: el endpoint, y las funcionalidades nuevas exclusivas de V2.

⚠️ **V1 tiene fecha de caducidad conocida (decisión de Carlitos, 26 julio 2026): desaparece
por completo en cuanto la Web Nueva sea oficial.** Concretado el 29 noviembre 2026: **el día
del lanzamiento**, que es una jornada única (la web vieja se retira del servidor con copias
fuera, se ensaya en `staging.` y, si sale bien, se promociona ese mismo día; ver
`INVESTIGACION_MIGRACION_LANZAMIENTO.md`). Ese día se retira también el HTML de V1. No es un
mantenimiento indefinido — es un puente hasta el lanzamiento. Cuando llegue ese momento, esta
sección debe actualizarse para reflejar que V1 quedó retirada, y el Proyecto 1 (Web Vieja) se
archiva a los 45 días (ver `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 2).

---

## 2. Dónde vive cada archivo en GitHub

```
tiritaito-docs/
└── apps/
    ├── v1/
    │   ├── tiritaito-creators-v1-01.html   ← HTML de la app, web vieja (nombre fijo; versión real: v1-15)
    │   └── CHANGELOG-v1-web-vieja.md       ← changelog de V1
    └── v2/
        ├── tiritaito-creators-v2-01.html               ← HTML de la app (nombre fijo)
        ├── CHANGELOG-v2-web-nueva.md                    ← changelog de V2
        └── snippet-tt-creators-endpoint-central.php     ← PHP del endpoint (decisión de
                                                             Carlitos: vive aquí, no en
                                                             un documento aparte)
```

✅ **Resuelto (26 julio 2026):** la primera copia del PHP compartida ese mismo día era en
realidad la del sitio de producción (la web vieja) — desactualizada respecto a este
proyecto (sin las rutas de Novedades ni la lógica de ACF de Devocional) y llegó cortada a
mitad de una función, copiada de una conversación de Telegram. Se obtuvo después la versión
real y completa del backend de Local, verificada línea por línea contra lo reportado por
Hno A — coincide en todo. Lista para subir a `apps/v2/snippet-tt-creators-endpoint-central.php`.
Ver `TIRITAITO_FOR_CREATORS_VERSIONS.md` Sección 7.1 para tres avisos abiertos encontrados
al revisarla (sin bloquear la subida).

### ⚠️ Regla de nombres — V1 y V2 usan nombre de archivo FIJO (V1 corregida 30 octubre 2026)

**V1 — nombre de archivo FIJO, siempre `tiritaito-creators-v1-01.html`, se sobreescribe.** Es lo que el equipo ya hacía en la práctica (el archivo en GitHub se subía siempre con ese nombre); la regla antigua de «un archivo por versión» (`v1-07` → `v1-08`) **ya no vale**. El número real (hoy **v1-15**) vive solo en el footer del propio HTML y en el título de la entrada de `CHANGELOG-v1-web-vieja.md`. Confirmado por Carlitos (12 octubre 2026).

**V2 — nombre de archivo FIJO, siempre `tiritaito-creators-v2-01.html`, se sobreescribe.** Decisión de Carlitos, 26 julio 2026. El número real de la versión (v2-02, v2-03, v2-04, v2-05...) **vive solo en dos sitios**: el footer del propio HTML (`<div class="tt-footer-note">`) y el título de la entrada correspondiente en `CHANGELOG-v2-web-nueva.md`. El nombre del archivo en GitHub nunca cambia.

**Por qué el cambio:** esta regla ya se estaba rompiendo en la práctica desde hace tiempo sin que estuviera escrita así — el archivo en GitHub llevaba semanas subiéndose siempre como `tiritaito-creators-v2-01.html` mientras el número real avanzaba solo por dentro del HTML. Se detectó la discrepancia entre lo escrito y lo que hacía el equipo (Proyecto 5, sesión 26 julio 2026) y Carlitos decidió corregir el documento para que refleje la práctica real, en vez de forzar la práctica a seguir el documento.

**Consecuencia práctica al subir un cambio de V2:** aunque Claude entregue el archivo llamándolo `tiritaito-creators-v2-05.html` (o cualquier número), **hay que subirlo a GitHub como `tiritaito-creators-v2-01.html`, sobrescribiendo el que ya está ahí.** El número real solo se confirma leyendo el footer o el changelog.

⚠️ **Aviso de este mismo cambio de política:** si en algún momento se decide que sí conviene volver a un archivo por versión (por ejemplo, para poder comparar versiones antiguas directamente en GitHub sin depender del historial de commits), es una decisión reversible — pero mientras no se diga lo contrario, la regla es la de arriba.

---

## 3. Formato de changelog

Cada entrada nueva, arriba de las anteriores:

```markdown
## v2-02 — 2026-07-11

✅ Añadido módulo de Novedades (crear, editar, borrar)
✅ Guarda en wp_options como tt_novedades (JSON)
⚠️ Pendiente en Local: whitelist de tt_opciones_permitidas() + widget de home
```

**Si una versión no se registró en su momento** (pasó con v2-04, julio 2026): no se inventa contenido. Se escribe una entrada honesta explicando qué se sabe y qué no — ver el propio `CHANGELOG-v2-web-nueva.md`, entrada "v2-04 — fecha exacta sin confirmar", como ejemplo del formato a seguir en ese caso.

---

## 4. Cómo subir un cambio — paso a paso

### V1 — nombre fijo (actualizado 30 octubre 2026)

1. Descargar el HTML nuevo que entregó Claude en la sesión de trabajo
2. En local, en la carpeta del repo `tiritaito-docs`: `git pull origin main`
3. Copiar el HTML nuevo a `apps/v1/`, **renombrándolo siempre a `tiritaito-creators-v1-01.html`** — sobrescribe el que ya está
4. Abrir `CHANGELOG-v1-web-vieja.md` y pegar la entrada nueva arriba, con el número real de versión en el título (`## v1-16 — …`)
5. `git add` de los dos archivos (HTML + changelog)
6. `git commit -m "v1-16: descripción corta"` — el número va en el mensaje del commit, no en el nombre del archivo
7. `git push origin main`
8. Pulsar **"Sync now"** en el conector de GitHub del Proyecto 1 antes de la siguiente sesión

### V2 — nombre fijo (actualizado 26 julio 2026)

1. Descargar el HTML nuevo que entregó Claude (puede venir con cualquier número en el nombre — no importa)
2. En local, en la carpeta del repo `tiritaito-docs`: `git pull origin main`
3. Copiar el HTML nuevo a `apps/v2/`, **renombrándolo siempre a `tiritaito-creators-v2-01.html`** — sobrescribe el que ya está
4. Abrir `CHANGELOG-v2-web-nueva.md` y pegar la entrada nueva arriba, con el número real de versión en el título (`## v2-06 — 2026-08-XX`, etc.) — este número es la única referencia fiable a qué versión es
5. `git add` de los dos archivos (HTML + changelog)
6. `git commit -m "v2-06: descripción corta"` — el número va en el mensaje del commit, no en el nombre del archivo
7. `git push origin main`
8. Pulsar **"Sync now"** en el conector de GitHub del Proyecto 5 (y del Proyecto 3, si ese cambio también le afecta — ver `EQUIPO_Y_PROYECTOS_CLAUDE.md` Secciones 2 y 6) antes de la siguiente sesión

---

## 5. V2 — alcance confirmado hasta ahora

| Módulo | Estado (revisado 14 nov 2026) |
|---|---|
| Novedades | ✅ Backend probado en Local (4 nov 2026, Proyecto 3): CPT `novedades` + ACF (10 campos) + endpoint `tiritaito/v1/novedades`. **Ocultar una novedad la pasa a borrador y desaparece de la web** (revierte la decisión del 26 julio). Cada novedad tiene un **molde** (diseño) y una **categoría**, y las opciones de ambos se leen de ACF (ver Sección 6). App v2-07 con desplegables de molde y categoría. ⚠️ **La app v2-07 no se ha visto funcionar en el navegador** (solo verificada por sintaxis y pruebas simuladas), la purga de LiteSpeed no está probada y falta la instalación en producción. Pendiente en Avada: Álvaro y Carlota diseñan los moldes (Post Cards) |
| Devocional (Virgen, Brisa, Homilía, Lenguas) | 🔄 En migración parcial — 7 de 12 claves antiguas de `wp_options` migradas a ACF Options Page "Devocional — Contenido Diario" (ver Sección 7). Virgen y Brisa ya separan fecha/autor en campos propios en la app (v2-05); `virgen_fecha` es obligatoria antes de publicar. Homilía — texto: según el informe de Proyecto 5 (4 nov 2026), la petición de fecha se retiró en v2-06 (sin verificar contra el HTML) |
| Dios te habla (Tip / Promesa del día) | 🔄 Módulo v2-08 construido (según Proyecto 5, sin verificar contra el HTML): sube **un Tip o una Promesa al día** por `GET/POST /tiritaito/v1/datos` con `tt_dgh_tipo`, `tt_dgh_imagen` y `tt_dgh_fecha`, y tiene el botón «Quitar lo de hoy». Servidor: desde el 3 dic 2026 se guarda en casillas de la **página de Inicio** (Sección 7.2). Avada hecho y probado en Local. 🔲 Falta probar el PHP en el Local real y la app v2-08 en el navegador; decisión de producto abierta: qué se ve si hoy no se ha subido nada |
| Cualquier otro módulo nuevo | 🔲 Sin decidir — no dar nada por hecho hasta que se confirme aquí |

---

## 6. Novedades — especificación técnica

✅ **Confirmado contra el snippet PHP real y completo** (`apps/v2/snippet-tt-creators-endpoint-central.php`, subido 26 julio 2026 — la primera versión compartida ese mismo día estaba desactualizada y cortada; ver Sección 8 para el historial).

**CPT:** `novedades` — `public => false` (no genera páginas propias públicas), `show_ui => true` (visible en wp-admin), `show_in_rest => true` (necesario para ACF y REST), `supports => ['title']`. `rest_base` confirmado: `novedades`.

**Campos ACF (10):**

| Campo | Tipo | Nota |
|---|---|---|
| `tipo` | Texto | `"imagen"` o `"video"` |
| `media_url` | Texto/URL | ⚠️ Debe ser tipo Texto, no tipo "Image" de ACF — evita depender de un ID de archivo que la app no tiene (hallazgo del piloto, 23 julio) |
| `texto` | Texto largo | Opcional |
| `enlace` | Texto/URL | Opcional |
| `fecha` | Fecha, Return Format `Ymd` | El endpoint convierte `Ymd` ↔ `YYYY-MM-DD` en la frontera (`tt_novedades_fecha_a_app()` / `tt_novedades_fecha_a_acf()`) — el campo ACF interno se queda siempre en `Ymd` para que Post Cards ordene bien |
| `activo` | Verdadero/Falso | **Oculta de verdad (desde 4 nov 2026):** `false` pasa la entrada a **borrador** y deja de salir en la web; `true` la devuelve a publicada. La app y el endpoint leen el estado real de la entrada, no solo este campo. Revierte la decisión del 26 julio 2026 («no filtra») |
| `titulo` | Texto | Si llega vacío, el título del post se autogenera como `"Novedad " + fecha/hora`. Según el informe de Proyecto 5, la app ya lo envía desde v2-06 (sin verificar contra el HTML) |
| `categoria` | Selección (Select), retorno Valor | Badge de la tarjeta. Opciones en Local: `seminarios`, `santos`, `audio`, `adoracion`. Se leen de ACF |
| `molde` | Selección (Select), retorno Valor, valor por defecto `estandar` | Diseño con el que se pinta la novedad en la home. Opciones en Local: `estandar`, `nuevo_episodio`. Se leen de ACF. Nunca debe quedar vacío (una tarjeta sin molde sale en blanco) |
| `imagen` | Imagen | Sin uso: la foto sale de `media_url`. Aparece en el grupo de campos |

**Endpoint dedicado — `tiritaito/v1/novedades`** (nunca `/wp/v2/posts`):

| Método | Ruta | Auth | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/novedades` | Pública (con o sin token) | **Sin token:** solo las publicadas. **Con `X-TT-Token`:** publicadas y ocultas, para que la app pueda volver a mostrarlas. Incluye `categoria` y `molde`. `activo` refleja el estado real de la entrada |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Opciones de los desplegables, leídas de ACF: `{molde:[{valor,etiqueta}], categoria:[{valor,etiqueta}], molde_defecto}` |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea una novedad — el `id` lo asigna el servidor. Acepta `molde` y `categoria`; sin molde asigna el valor por defecto; sin `activo` nace visible. Un valor que no esté en las opciones de ACF da **400** y no escribe nada |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita una novedad. `molde`, `categoria` y `activo` solo se tocan si se mandan; los demás campos, **si no se mandan, se borran** (la app debe enviar siempre el objeto completo) |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Elimina una novedad |

**El shortcode `[tt_novedades]`** que se llegó a construir por error replicando el patrón antiguo de `wp_options` **queda descartado** — la lectura pública es Post Cards de Avada + Dynamic Content, no un shortcode propio. No está presente en el PHP real subido.

**Moldes — cómo funciona (4 nov 2026):** hay un solo Post Card en Avada con un bloque por molde; cada bloque se muestra solo si el campo `molde` de la novedad vale lo suyo (Conditional Rendering). Un molde que ninguna novedad usa no se pinta. **Añadir un molde nuevo es añadir una línea a las opciones del campo `molde` en ACF**: ni el PHP ni la app tienen la lista escrita. Las claves de campo (`field_…`) no están escritas en el PHP: se buscan por nombre en tiempo de ejecución, porque cambian entre Local y producción. Guía de construcción: `SISTEMAS_ACF.md` (ficha de Novedades).

**Quién hizo qué:** el parche del PHP lo redactó Proyecto 2; Proyecto 5 lo integró en el snippet y en la app (v2-07); Proyecto 3 lo instaló y lo probó en Local.

**Probado en Local (Proyecto 3):** opciones leídas de ACF, ocultar y mostrar (API y web), molde inexistente → 400 sin escribir, cuerpo no JSON sin error fatal, opción nueva en ACF visible sin tocar código, backfill de molde en las novedades existentes.

**Sin probar:** la app v2-07 en el navegador; la purga de caché de LiteSpeed tras cada cambio (en Local no hay LiteSpeed; si fallara, ocultar o mostrar tardaría en notarse, sin romper nada); la instalación en producción.

**Pendiente:**
- Probar la app v2-07 con la web instalada: añadir novedad (Molde y Categoría visibles, Estándar preseleccionado), publicar una con «Nuevo episodio», ocultarla (atenuada con «Oculta» y fuera de la web), mostrarla, borrarla
- Producción, por este orden: copia del snippet actual → crear en ACF `molde` y `categoria` (Select, retorno Valor, mismas opciones que en Local, `molde` con valor por defecto `estandar`) → instalar el snippet v2-07 → backfill de molde → cambiar `WP_BASE` de la app y revisar que el token coincide → probar la app y comprobar la purga de LiteSpeed. **Con el plan de lanzamiento ya definido** (`INVESTIGACION_MIGRACION_LANZAMIENTO.md`; jornada única): `WP_BASE` de la web nueva en la raíz (`https://www.tiritaito.com/wp-json`, ver `04_ENTORNO_LOCAL.md` §5), **token de escritura nuevo** (no reutilizar el de Local ni el de la web vieja). ⚠️ **PIN: contradicción sin resolver** — la hoja de referencias del 29 nov dice «PIN sin cambios», pero `00_CORE.md` §2 y `04_ENTORNO_LOCAL.md` dicen «cambiar antes de lanzar» y el README habla de «PIN de prueba 1234». Decidir cuál vale
- Álvaro y Carlota: diseñar los moldes en Avada (Post Cards)

---

## 7. Devocional — especificación técnica

✅ **Confirmado contra el snippet PHP real y completo** (`apps/v2/snippet-tt-creators-endpoint-central.php`, 26 julio 2026).

**ACF Options Page:** "Devocional — Contenido Diario"

| Campo ACF | Tipo | Clave que envía/recibe la app vía `/tiritaito/v1/datos` |
|---|---|---|
| `virgen` | Texto largo | `tt_virgen` |
| `virgen_fecha` | Fecha | `tt_virgen_fecha` — **obligatoria** antes de publicar (validación añadida en v2-05); el PHP valida el patrón `YYYY-MM-DD` con expresión regular y descarta el valor si no coincide |
| `brisa` | Texto largo | `tt_brisa` |
| `brisa_autor` | Texto | `tt_brisa_autor` |
| `homilia_audio` | URL Media Library | `tt_homilia_audio` |
| `homilia_texto` | Texto largo | `tt_homilia_texto` — ✅ **nunca lleva fecha** (decisión 26 julio 2026, confirmada el 14 nov). Según Proyecto 5 la app dejó de pedirla en v2-06 (sin verificar contra el HTML) |
| `lenguas_url` | URL Media Library | `tt_lenguas_url` |

⚠️ **Nota de nomenclatura, para no confundir campo ACF con clave de API:** el nombre del campo dentro de ACF no lleva el prefijo `tt_` (ej. `virgen_fecha`), pero la clave que la app manda y recibe en el JSON de `/tiritaito/v1/datos` sí lo lleva (`tt_virgen_fecha`). El snippet PHP hace la traducción entre una forma y otra (`tt_mapa_campos_devocional()`). Si en algún momento se escribe código nuevo contra este endpoint, usar la clave con `tt_`, no el nombre interno de ACF.

✅ **Sanitizado por tipo de campo, no binario texto/URL (confirmado 26 julio 2026):** `virgen`/`brisa`/`homilia_texto` usan `sanitize_textarea_field()`; `homilia_audio`/`lenguas_url` usan `esc_url_raw()`; `virgen_fecha` valida el patrón de fecha; `brisa_autor` y el resto usan `sanitize_text_field()`. A propósito, para que un nombre de persona (ej. "José María" en `brisa_autor`) no se trate como URL y se corrompan los acentos.

Las otras 5 claves antiguas de Devocional/Recursos (`tt_docx_lectura_url`, `tt_youtube_json_url`, `tt_seminarios_json_url`, `tt_viacrucis_json_url`, `tt_fiesta_dias`) **se quedan en `wp_options` sin tocar** — ver `00_CORE.md` Sección 3.2.

---

## 7.1 Avisos abiertos sobre el backend actual — no bloquean, pero hay que confirmarlos

Tres observaciones al revisar el PHP real y completo (26 julio 2026), comparándolo con la versión anterior del snippet (la de la web vieja, no la de este proyecto):

| Observación | Detalle | Estado |
|---|---|---|
| Sin límite de peticiones (rate limit) | El PHP anterior limitaba a 60 peticiones/hora por IP con el token de escritura. El actual no tiene ningún límite | 🔲 Sin confirmar si es una omisión temporal tras la reconstrucción del 26 de julio, o una decisión deliberada |
| Subida de archivos sin validar tipo ni tamaño | `tt_subir_archivo()` llama directo a `media_handle_upload()`, sin lista de tipos MIME permitidos ni tamaño máximo — el PHP anterior sí los comprobaba antes de subir | 🔲 Igual que arriba, sin confirmar |
| Sin rastro de Biblioteca (libros) ni de gestión de entradas (`/entradas`) | El PHP anterior tenía un subsistema completo `biblioteca/v1/*` (con `BIBLIOTECA_TOKEN` propio) y rutas `/tiritaito/v1/entradas` para gestionar posts normales desde la app. Ninguno de los dos está en el backend actual | 🔲 No se sabe si es un descarte deliberado o si simplemente no se han reconstruido todavía — relevante para la pregunta abierta #5 de `ALCANCE_WEB_NUEVA.md` sobre la PWA de Biblioteca (resuelta en parte el 14 nov: Libros y Películas se construyen de forma nativa; queda decidir qué pasa con la PWA original al lanzar) |

---

## 7.2 «Dios te habla» — especificación técnica

✅ Revisado contra el snippet PHP real (`apps/v2/snippet-tt-creators-endpoint-central.php`, 3 dic 2026).

| Clave de la app (`/tiritaito/v1/datos`) | Casilla ACF (página de Inicio) | Regla |
|---|---|---|
| `tt_dgh_tipo` | `dgh_tipo` | `"tip"`, `"promesa"` o `""`; otro valor → 400 «Tipo no válido: solo «tip», «promesa» o vacío.» |
| `tt_dgh_imagen` | `dgh_imagen` | URL. Con tipo no vacío es obligatoria (enviada o ya guardada): si no, 400 «Falta la imagen del Tip o de la Promesa.» |
| `tt_dgh_fecha` | `dgh_fecha` | AAAA-MM-DD. Si la app no la manda con un tipo no vacío, el servidor pone la de hoy |

- **Contrato con la app (no cambia):** misma ruta, mismas claves, GET devuelve siempre las tres claves como texto (vacío si no hay valor), POST solo toca las que se envían y responde `{guardadas:[...], rechazadas:[...]}`. La app identifica los 400 por el **inicio** del texto («Tipo», «Falta la imagen»): no cambiarlos.
- **Dónde se guarda:** en la página de Inicio, localizada en tiempo de ejecución con *Ajustes → Lectura*. Sin página estática o sin alguna casilla → POST da **500** sin escribir nada (ni siquiera lo del Devocional que viniera en el mismo cuerpo); GET devuelve las tres vacías.
- **Quitar lo de hoy:** `{tt_dgh_tipo:"", tt_dgh_imagen:""}` guarda ambos vacíos sin pedir imagen.
- **Cambio del 3 dic 2026:** antes se guardaba en la Options Page (campos con los mismos nombres); ya no se leen ni se escriben allí. Hay que borrarlos del grupo «Devocional — Contenido Diario».
- **Pruebas:** 44 comprobaciones con un simulador de WordPress y ACF, todas bien (incluidas las nueve de curl del encargo). **Sin probar:** el PHP contra el Local real, `acf_get_field_groups( post_id )` en este ACF y la purga con LiteSpeed.

---

## 8. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. ✅ Según el informe de Proyecto 5 (4 nov 2026), resueltos en v2-06 y sin verificar contra el HTML: input de `titulo` en Novedades, retirada de la fecha de Homilía-texto y retirada de la UI de «Tip del día» (⚠️ el Tip vuelve el 14 nov junto con la promesa del día: ver §5)
2. Subir v2-07 a GitHub (HTML + PHP + changelog) y pulsar «Sync now»
3. Probar la app v2-07 en el navegador y llevar Novedades a producción (ver Sección 6, «Pendiente», y `INVESTIGACION_MIGRACION_LANZAMIENTO.md`)
4. Al subir cualquiera de esos cambios: seguir el paso a paso de la Sección 4 — nombre de archivo fijo para V2, número real solo en el footer y en el changelog
5. Confirmar con Hno A qué cambió realmente en v2-04 (si se recuerda) para completar esa entrada del changelog — no es urgente, es un hueco honesto, no un bloqueante
6. ✅ Snippet PHP real y completo obtenido y subido a `apps/v2/snippet-tt-creators-endpoint-central.php` (26 julio 2026) — la primera versión compartida ese mismo día era de la web vieja, no de esta; ya corregido
7. Confirmar con Hno A los tres avisos de la Sección 7.1 (rate limit, validación de subidas, Biblioteca/entradas ausentes)
8. Dar acceso de lectura a Proyecto 5 sobre `apps/v2/snippet-tt-creators-endpoint-central.php` (`EQUIPO_Y_PROYECTOS_CLAUDE.md` Secciones 2 y 6) para que pueda verificar el contrato real antes de escribir cada fetch nuevo
9. Proyecto 5: pintar en la app el **semáforo del importador de vídeos** (verde / amarillo a 10 días / rojo a 20) leyendo `GET /tiritaito/v1/videos/estado` con el token (`00_CORE.md` Secciones 3.6 y 4). El semáforo ya funciona en la pantalla de Estado del importador (`TIRITAITO_MUSIC_WEB_NUEVA.md` §6.6 y §17). Los generadores de YouTube de la app (Música, Vía Crucis, Seminarios) y la lista de playlists del navegador quedan obsoletos: retirarlos cuando las tres áreas estén en producción, no antes
10. Decidir el PIN de producción (contradicción señalada en la Sección 6)

**Preguntas abiertas:**

| # | Pregunta | Por qué importa |
|---|---|---|
| 1 | ~~¿La regla de "nombre de archivo fijo" se extiende también a V1?~~ **Respondida (12 octubre 2026): sí.** V1 también usa `tiritaito-creators-v1-01.html` fijo; la versión real (v1-15) vive en el footer y el changelog | Resuelta — la asunción anterior («solo V2») era errónea |
| 2 | ¿Qué otras funcionalidades nuevas llevará V2, además de Novedades y Devocional? | El equipo aún no lo ha determinado — no asumir nada hasta que se confirme aquí |
| 3 | ¿`01_CREATORS_APP.md` tenía contenido real en el repositorio de GitHub que no llegó a este Proyecto de Investigación? | Antes de confirmar que su fusión aquí (Sección 0) no perdió nada, verificar contra el archivo real en GitHub |
| 4 | ¿Rate limit, validación de subidas, y Biblioteca/entradas ausentes (Sección 7.1) — deliberado o pendiente de reconstruir? | Determina si hace falta una sesión de Proyecto 3 para restaurarlas, o si el sistema se queda así a propósito |
| 5 | ¿PIN de producción: cambiar o dejar «1234»? | Documentos contradictorios (ver Sección 6) |


---

*Para la mayor gloria de Dios · tiritaito.com*
