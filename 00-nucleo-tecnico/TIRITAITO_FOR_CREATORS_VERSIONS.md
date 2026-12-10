# TIRITAITO_FOR_CREATORS_VERSIONS | Tiritaito for Creators

**Dueño**: Hno A
**Audiencia**: Hno A · Carlitos
**Propósito**: Cómo es la app hoy, dónde viven sus archivos, cómo se publica una versión y qué hace cada módulo
**Última actualización**: 10 de diciembre de 2026 (la web nueva está publicada; la V1 ya no existe)

---

## 0. Qué es la app

La herramienta con la que los editores publican sin entrar al panel de WordPress. Es **un solo archivo HTML** con JavaScript, que habla con WordPress por las rutas de `00_CORE.md` §4.

**Marcas:** ✅ confirmado · 🔲 sin confirmar.

| Si necesitas | Ve a |
|---|---|
| Instrucciones de la cuenta de Claude (Proyecto 5) | `EQUIPO_Y_PROYECTOS_CLAUDE.md` §11.5 |
| Mapa de datos | `00_CORE.md` |
| **La app** | **Este documento** |

---

## 1. La app hoy

✅ **Solo existe la V2.** La V1 (de la web vieja) ya no está.

| Tema | Cómo es (v2-10 y v2-11) |
|---|---|
| Dirección | `https://www.tiritaito.com/Creators/` (con **C mayúscula**) |
| Tipo | PWA: se instala en el móvil como una app |
| API | `https://www.tiritaito.com/wp-json` |
| Entrada | Cada editor escribe una clave y la app la guarda en su dispositivo |
| La clave | Es el valor de `TT_WRITE_TOKEN` del snippet; viaja en la cabecera `X-TT-Token`. **Ya no va dentro del HTML** |
| Clave actual | ✅ Renovada tras el lanzamiento |
| Actualizaciones | Aparece un aviso de «Actualizar» (✅ comprobado) |
| Módulo Recursos | Quitado |
| PIN | 🔲 No se sabe si sigue |

La clave nunca se escribe en documentos, en el repositorio ni en chats. Si se cambia en el snippet, cada editor tiene que escribir la nueva.

**Pendiente de seguridad y uso:**
- 🔲 Comprobar que la clave vieja ya no vale.
- 🔲 Comprobar que una clave inventada no entra ni puede escribir.
- 🔲 Probar en iPhone.
- 🔲 `.htaccess` en `/Creators/` para que `sw.js`, `index.html` y `manifest.json` no se guarden en caché.
- 🔲 `noindex`, para que no salga en buscadores.

---

## 2. Dónde viven los archivos

**En GitHub:**

```
apps/v2/
├── tiritaito-creators-v2-01.html               ← la app (nombre siempre igual)
├── CHANGELOG-v2-web-nueva.md
└── snippet-tt-creators-endpoint-central.php    ← PHP de la app
```

🔲 Confirmar si `sw.js` y `manifest.json` están también en el repositorio. Conviene que estén.

**En el servidor** (`public_html/Creators/`): el HTML se llama **`index.html`**, junto a `sw.js` y `manifest.json`.

El número real de versión está en el pie de la app y en el changelog, no en el nombre del archivo.

---

## 3. Formato del changelog

La entrada nueva va arriba:

```markdown
## v2-12 — 2026-12-XX

✅ Qué se ha añadido o arreglado
⚠️ Qué queda pendiente
```

Si una versión no se apuntó en su momento, no se inventa: se escribe qué se sabe y qué no.

---

## 4. Cómo publicar una versión

⚠️ Se publica sobre la app que usan los editores. Guarda antes la versión anterior.

1. `git pull origin main`
2. Copiar el HTML nuevo a `apps/v2/` como `tiritaito-creators-v2-01.html`
3. Cambiar `VERSION` en `sw.js` (si no, los móviles no reciben la actualización)
4. Apuntar la versión en el changelog
5. `git add`, `git commit -m "v2-12: …"` y `git push origin main`
6. Subir a `public_html/Creators/`: el HTML **como `index.html`** y el `sw.js` nuevo
7. Abrir la app, comprobar que sale «Actualizar» y que el pie muestra la versión nueva
8. «Sync now» en el Proyecto 5

Antes de subir, comprobar que el HTML **no lleva ninguna clave**.

---

## 5. Módulos

| Módulo | Estado |
|---|---|
| Novedades | Servidor con el modelo «hero» (§6). 🔲 Sin confirmar que la app ya no pida molde ni categoría y tenga «Texto del botón» (lo que se llamó v2-09) |
| Devocional (Virgen, Brisa, Homilía, Lenguas) | En la app (§7). La Virgen pide fecha; la homilía no |
| Dios te habla (Tip / Promesa) | En la app desde v2-08 (§7.2). 🔲 Qué se ve si hoy no se sube nada |
| Recursos | ❌ Quitado |
| Semáforo del importador de vídeos | 🔲 Estaba pendiente de pintarse en la app |
| Generadores antiguos de YouTube | 🔲 Confirmar si se fueron con Recursos |

No dar por hecho un módulo nuevo hasta que se apunte aquí.

---

## 6. Novedades — especificación técnica

✅ Revisado contra el snippet PHP el 3 de diciembre.

**Tipo de contenido:** `novedad_hero` (creado en ACF Pro).

**Casillas:** `nvh_imagen_url`, `nvh_titulo`, `nvh_texto`, `nvh_enlace`, `nvh_boton` («Ver más»).

**Rutas `tiritaito/v1/novedades`:**

| Método | Ruta | Clave | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/novedades` | Pública | Sin clave, solo publicadas; con clave, también ocultas. De la más reciente a la más antigua. Objeto: `{id, tipo:"imagen", media_url, texto, enlace, fecha, activo, titulo, boton, categoria:"", molde:"hero"}` |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Puente temporal: `{molde:[{valor:"hero"}], categoria:[], molde_defecto:"hero"}` |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea → `{id}`. `media_url` obligatoria; `titulo`, `texto`, `enlace`, `fecha`, `activo`, `boton` |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita. Objeto completo; `boton` y `activo` solo si se mandan |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Elimina |

**Correspondencia:** `titulo` → `nvh_titulo` y título de la entrada · `texto` → `nvh_texto` · `enlace` → `nvh_enlace` · `media_url` → `nvh_imagen_url` · `boton` → `nvh_boton` · `fecha` → fecha de publicación (ordena el carrusel; hoy = hora actual, otro día = 12:00; si no cambia, no se toca) · `activo:false` → borrador.

**Errores 400** (la app los reconoce por el inicio): «Tipo no válido: las novedades solo admiten imagen.» · «Falta la imagen de la novedad.» · «Fecha no válida: usa AAAA-MM-DD y no puede ser futura.» **Error 500:** falta el tipo o una casilla; no se escribe nada.

El puente (`molde`, `categoria`, `/opciones`) se quita cuando se confirme que la app ya no lo usa.

🔲 Probar en la web publicada: crear, ocultar, mostrar y borrar, y cuánto tarda la caché.

---

## 7. Devocional — especificación técnica

**Options Page:** «Devocional — Contenido Diario».

| Casilla ACF | Clave en `/tiritaito/v1/datos` | Nota |
|---|---|---|
| `virgen` | `tt_virgen` | Texto largo |
| `virgen_fecha` | `tt_virgen_fecha` | Obligatoria; formato `AAAA-MM-DD` |
| `brisa` | `tt_brisa` | Texto largo |
| `brisa_autor` | `tt_brisa_autor` | Texto |
| `homilia_audio` | `tt_homilia_audio` | URL |
| `homilia_texto` | `tt_homilia_texto` | Nunca lleva fecha |
| `lenguas_url` | `tt_lenguas_url` | URL |

La casilla no lleva `tt_`; la clave de la API sí. El PHP traduce con `tt_mapa_campos_devocional()`.

**Limpieza:** textos largos con `sanitize_textarea_field()`, direcciones con `esc_url_raw()`, la fecha con comprobación de formato, el resto con `sanitize_text_field()`.

`tt_docx_lectura_url`, `tt_youtube_json_url`, `tt_seminarios_json_url`, `tt_viacrucis_json_url` y `tt_fiesta_dias` siguen en `wp_options` sin tocar; lo decide el Proyecto 3.

---

## 7.1 Avisos abiertos del servidor

🔲 Ahora importan más, porque la web está publicada.

| Aviso | Detalle |
|---|---|
| Sin límite de peticiones | El PHP antiguo limitaba a 60 por hora e IP |
| Subida sin control de tipo ni tamaño | `tt_subir_archivo()` llama directo a `media_handle_upload()` |
| Sin Biblioteca ni gestión de entradas | 🔲 No se sabe si es a propósito |

---

## 7.2 «Dios te habla»

| Clave de la app | Casilla (página de Inicio) | Regla |
|---|---|---|
| `tt_dgh_tipo` | `dgh_tipo` | `tip`, `promesa` o vacío; otro → 400 «Tipo no válido: solo «tip», «promesa» o vacío.» |
| `tt_dgh_imagen` | `dgh_imagen` | Obligatoria si hay tipo → 400 «Falta la imagen del Tip o de la Promesa.» |
| `tt_dgh_fecha` | `dgh_fecha` | `AAAA-MM-DD`; si no llega, la de hoy |

- GET devuelve siempre las tres claves; POST solo toca las enviadas y responde `{guardadas, rechazadas}`.
- Se guarda en la página de Inicio (*Ajustes → Lectura*). Sin página o sin casillas, POST da 500 sin escribir nada.
- «Quitar lo de hoy»: `{tt_dgh_tipo:"", tt_dgh_imagen:""}`.
- 🔲 Probar en la web publicada y confirmar que se borraron `dgh_*` de la Options Page.

---

## 8. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Hacer las pruebas de la §1.
2. Poner el `.htaccess` y el `noindex` de `/Creators/`.
3. Subir a GitHub la versión actual, con `sw.js`, `manifest.json` y su changelog.
4. Actualizar las instrucciones del Proyecto 5: todavía hablan de V1 y V2.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿La versión publicada es la v2-11? |
| 2 | ¿La app sigue usando PIN? |
| 3 | ¿Novedades ya funciona sin el puente? |
| 4 | ¿Se añaden límite de peticiones y control de subidas? |

---

*Para la mayor gloria de Dios · tiritaito.com*
