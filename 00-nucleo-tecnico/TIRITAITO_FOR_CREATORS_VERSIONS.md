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
| Novedades | 🔄 **Modelo hero (decidido el 2 dic 2026), sustituye al sistema de moldes.** Servidor hecho el 3 dic: las rutas `/tiritaito/v1/novedades` leen y escriben el CPT `novedad_hero` (Sección 6); probado con simulador, sin probar en el Local real. Puente temporal para la app v2-08 (molde/categoría ignorados). 🔲 Falta la **app v2-09** (sin molde ni categoría, solo imágenes, con «Texto del botón»; traspaso a Proyecto 5), probarla en el navegador, la purga de LiteSpeed y la instalación en producción. Pendiente en Avada: Álvaro y Carlota acaban el diseño del hero |
| Devocional (Virgen, Brisa, Homilía, Lenguas) | 🔄 En migración parcial — 7 de 12 claves antiguas de `wp_options` migradas a ACF Options Page "Devocional — Contenido Diario" (ver Sección 7). Virgen y Brisa ya separan fecha/autor en campos propios en la app (v2-05); `virgen_fecha` es obligatoria antes de publicar. Homilía — texto: según el informe de Proyecto 5 (4 nov 2026), la petición de fecha se retiró en v2-06 (sin verificar contra el HTML) |
| Dios te habla (Tip / Promesa del día) | 🔄 Módulo v2-08 construido (según Proyecto 5, sin verificar contra el HTML): sube **un Tip o una Promesa al día** por `GET/POST /tiritaito/v1/datos` con `tt_dgh_tipo`, `tt_dgh_imagen` y `tt_dgh_fecha`, y tiene el botón «Quitar lo de hoy». Servidor: desde el 3 dic 2026 se guarda en casillas de la **página de Inicio** (Sección 7.2). Avada hecho y probado en Local. 🔲 Falta probar el PHP en el Local real y la app v2-08 en el navegador; decisión de producto abierta: qué se ve si hoy no se ha subido nada |
| Cualquier otro módulo nuevo | 🔲 Sin decidir — no dar nada por hecho hasta que se confirme aquí |

---

## 6. Novedades — especificación técnica (modelo hero, 3 dic 2026)

✅ Revisado contra el snippet PHP real (`apps/v2/snippet-tt-creators-endpoint-central.php`, 3 dic 2026) y contra el HTML de la app v2-08.

**CPT:** `novedad_hero`, creado desde ACF Pro (no lo registra el snippet). El tipo viejo `novedades`, con su sistema de moldes y categorías, se retiró el 3 dic 2026.

**Casillas (grupo «TT — Novedad Hero»):** `nvh_imagen_url` (Texto), `nvh_titulo` (Texto), `nvh_texto` (Área de texto), `nvh_enlace` (URL), `nvh_boton` (Texto, «Ver más»).

**Endpoint — `tiritaito/v1/novedades`** (nunca `/wp/v2/posts`):

| Método | Ruta | Auth | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/novedades` | Pública (con o sin token) | Sin token: solo las publicadas. Con `X-TT-Token`: publicadas y ocultas. **De la más reciente a la más antigua.** Cada objeto: `{id, tipo:"imagen", media_url, texto, enlace, fecha, activo, titulo, boton, categoria:"", molde:"hero"}` |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | **Puente temporal** para la v2-08: `{molde:[{valor:"hero"}], categoria:[], molde_defecto:"hero"}` |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea una novedad → `{id}`. Cuerpo: `media_url` (obligatoria), `titulo`, `texto`, `enlace`, `fecha`, `activo`, `boton` |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita. Objeto completo (imagen obligatoria; lo que no se manda se borra), salvo `boton` y `activo`, que solo se tocan si se mandan |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Elimina |

**Correspondencia:** `titulo` → `nvh_titulo` y título de la entrada · `texto` → `nvh_texto` · `enlace` → `nvh_enlace` · `media_url` → `nvh_imagen_url` · `boton` → `nvh_boton` (vacío o ausente en un alta = «Ver más») · **`fecha` → fecha de publicación de la entrada**, que ordena el carrusel (hoy = la hora actual; otro día = las 12:00; si el PUT trae la misma fecha, no se toca) · `activo:false` → borrador (sale de la web; el estado real de la entrada manda).

**Errores 400** (la app los reconoce por el inicio del texto): «Tipo no válido: las novedades solo admiten imagen.» · «Falta la imagen de la novedad.» · «Fecha no válida: usa AAAA-MM-DD y no puede ser futura.» **Errores 500:** falta el tipo `novedad_hero` o una casilla `nvh_*`; no se escribe nada. `molde` y `categoria` se aceptan e ignoran (puente).

**Qué desaparece:** molde, categoría, vídeo y la ruta de opciones reales. Al dejar de registrar `novedades` desaparece su menú de wp-admin; sus entradas quedan en la base de datos (hay que borrarlas a mano antes de instalar el PHP) y el grupo ACF «Novedades — Campos» queda huérfano.

**Probado:** 64 comprobaciones con un simulador de WordPress y ACF, todas bien. **Sin probar:** el PHP contra el Local real, la app v2-09 (no existe todavía), la purga con LiteSpeed y la instalación en producción.

**Pendiente:** app v2-09 (`TRASPASO_PROYECTO5_APP_V2-09.md`); quitar el puente cuando se reparta; en producción, por este orden: copia del snippet actual → comprobar que existen el tipo `novedad_hero` y sus casillas → instalar el snippet → cambiar `WP_BASE` de la app y revisar que el token coincide (**token nuevo**; PIN sin cambios) → probar la app y la purga de LiteSpeed.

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
