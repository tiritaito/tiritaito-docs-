# TIRITAITO_FOR_CREATORS_VERSIONS | Tiritaito for Creators

**Dueño**: Hno A
**Audiencia**: Hno A · Carlitos
**Propósito**: Cómo es la app hoy, dónde viven sus archivos, cómo se publica una versión y qué hace cada módulo y cada ruta del servidor
**Última actualización**: 30 de diciembre de 2026 (v2-18: Papa León con fecha en los apartados y sección «Intención del mes»)

---

## 0. Qué es la app

La herramienta con la que los editores publican sin entrar al panel de WordPress. Es **un solo archivo HTML** con JavaScript (más `sw.js` y `manifest.json`), que habla con WordPress por las rutas de `00_CORE.md` §4.

**Marcas:** ✅ confirmado · 🔲 sin confirmar o sin probar.

| Si necesitas | Ve a |
|---|---|
| Instrucciones de la cuenta de Claude (Proyecto 5) | `EQUIPO_Y_PROYECTOS_CLAUDE.md` §11.5 |
| Mapa de datos y lista de rutas | `00_CORE.md` |
| Nombres exactos de casillas y montaje de cada sistema | `SISTEMAS_ACF.md` |
| Caché, Critical CSS y cómo se purga | `RENDIMIENTO_Y_CACHE.md` |
| **La app, sus módulos y su contrato con el servidor** | **Este documento** |

---

## 1. La app hoy

✅ **Solo existe la V2** (la V1 ya no existe). Versión publicada: **v2-18** (30 dic).

| Tema | Cómo es |
|---|---|
| Dirección | `https://www.tiritaito.com/Creators/` (con **C mayúscula**). 🔲 Algún documento escribe `/creators/`: comprobar la ruta real en cPanel |
| Tipo | PWA: se instala en el móvil como una app |
| API | `https://www.tiritaito.com/wp-json` |
| Entrada | Cada editor escribe la clave del equipo y la app la guarda en su dispositivo. **El PIN ya no existe** (se quitó en la v2-10) |
| La clave | Es el valor de `TT_WRITE_TOKEN` del snippet; viaja en la cabecera `X-TT-Token`. **Nunca va dentro del HTML** |
| Si la IP se bloquea | Tras 10 claves incorrectas en una hora, el servidor bloquea esa IP 24 h; la app ofrece un «código de desbloqueo» (el PUK). Ver §7.3 |
| Actualizaciones | Sale un aviso de «Actualizar» (✅ comprobado) |
| Estructura | Pantalla de inicio con tarjetas por sección y barra inferior de 3 botones (Inicio, Biblioteca, Ayuda) |
| Módulo Recursos | Quitado (v2-11) |
| Caché de la web | Las rutas `/wp-json/tiritaito/` **no se guardan nunca** en la caché de LiteSpeed (excluidas y protegidas por el snippet `tt-cache-api.php`). Lo publicado desde la app se ve al instante en la web (✅ probado el 16 dic). Detalle en `RENDIMIENTO_Y_CACHE.md` |

La clave y el PUK nunca se escriben en documentos, en el repositorio ni en chats. Si se cambia la clave en el snippet, cada editor tiene que escribir la nueva.

**Pendiente de seguridad y uso:**
- 🔲 Comprobar que la clave vieja ya no vale.
- 🔲 Comprobar que una clave inventada no entra ni puede escribir (y probar el bloqueo de IP, §7.3).
- 🔲 Probar en iPhone (instalación y selector de fecha y hora).
- 🔲 `.htaccess` en `/Creators/` para que `sw.js`, `index.html` y `manifest.json` no se guarden en caché (copiando antes el archivo desde cPanel; ahora hay además reglas de LiteSpeed en el `.htaccess` principal).
- El HTML ya lleva `<meta name="robots" content="noindex, nofollow">` (✅ visto en el código). Falta confirmar que no sale en buscadores.

---

## 2. Dónde viven los archivos

**En GitHub:**

```
apps/V2/
├── Creators/
│   ├── index.html                      ← la app (se llama index.html también en el servidor)
│   ├── CHANGELOG-v2-web-nueva.md
│   └── sw.js · manifest.json           🔲 confirmar que están en el repositorio
└── PHP/
    ├── snippet-tt-creators-endpoint-central.php   ← PHP de la app
    ├── tt-actualizar-ahora.php                    ← botón «Actualizar podcast y vídeos»
    ├── tt-medios-usos.php                         ← dónde se usa cada archivo de la Biblioteca
    └── tt-cache-api.php                           ← protege la API de la caché (🔲 confirmar que está)
```

**En el servidor** (`public_html/Creators/`): `index.html`, `sw.js` y `manifest.json`.

El número real de versión está en el pie de la app y en el changelog.

⚠️ **El PHP del repositorio lleva valores de relleno** en las dos constantes de la Sección 0 (`TT_WRITE_TOKEN` y `TT_PUK`). El snippet activo del servidor lleva los reales. Es la única diferencia permitida entre los dos.

---

## 3. Formato del changelog

La entrada nueva va arriba:

```markdown
## v2-16 — 2026-12-XX

✅ Qué se ha añadido o arreglado
⚠️ Qué no se ha verificado
🔲 Qué queda pendiente
▪️ Qué no se ha tocado
```

Si una versión no se apuntó en su momento, no se inventa: se escribe qué se sabe y qué no. Las decisiones que el Proyecto 5 toma por su cuenta (no pedidas en el traspaso) se declaran en el changelog.

---

## 4. Cómo publicar una versión

⚠️ Se publica sobre la app que usan los editores. Guarda antes la versión anterior.

1. `git pull origin main`
2. Copiar el HTML nuevo a `apps/V2/Creators/index.html`
3. Cambiar `VERSION` en `sw.js` (si no, los móviles no reciben la actualización)
4. Apuntar la versión en el changelog
5. `git add`, `git commit -m "v2-NN: …"` y `git push origin main`
6. Subir a `public_html/Creators/`: `index.html` y el `sw.js` nuevo
7. Abrir la app, comprobar que sale «Actualizar» y que el pie muestra la versión nueva
8. «Sync now» en el Proyecto 5

Antes de subir, comprobar que el HTML **no lleva ninguna clave**.

**El PHP se despliega aparte y antes que la app**, con el procedimiento de §7.3 (copia previa, las dos constantes, pruebas). Si el cambio de PHP altera lo que se ve en páginas con caché, hay que purgar LiteSpeed (la app ya lo hace al publicar). Si la app cambia una imagen principal de arriba que lleva *Skip Lazy Loading* (por ejemplo, la de Brisa en Conecta), hay que **regenerar Critical CSS de esa página** (`RENDIMIENTO_Y_CACHE.md` §2).

---

## 5. Módulos (v2-18)

| Sección de la app | Contenido | Estado |
|---|---|---|
| **Conecta cada día → «Cada día»** | Mensaje de la Virgen, Hora de la brisa, Homilía (audio y texto), Lenguas de hoy (§7) | ✅ |
| **Conecta cada día → «Más duradero»** | Foto de la cabecera, fotos de Misa, Brisa y Virgen, introducción de Lenguas (§7) | ✅ |
| **Portada** | Dios te habla (Tip o Promesa, §7.2) y Novedades con orden deslizable e imagen interior (§6) | ✅ |
| **Seminarios** | Fechas y descripción de las fichas (§7.5) | ✅ |
| **Eventos** | The Events Calendar: lista, crear, editar, duplicar, ocultar, papelera y «Limpiar pasados» (§7.6) | ✅ |
| **Papa León** *(v2-18)* | Dos apartados (imagen, título, fecha y enlace) e «Intención del mes» (imagen, texto y vídeo de YouTube) (§7.7) | ✅ Funciona según el equipo técnico (30 dic). 🔲 iPhone |
| **Actualizar podcast y vídeos** *(v2-16)* | Botón en Inicio que lanza los importadores sin esperar a la tarea programada (§7.8) | ✅ |
| **Biblioteca** | Lista, subida y borrado. Dice dónde se usa cada archivo, filtra «Sin uso encontrado» y avisa antes de borrar uno en uso (§7.9) | ✅ v2-17 |
| **Ayuda** | Preguntas frecuentes, «Comprobar Eventos» y cerrar sesión | ✅ |
| Recursos | ❌ Quitado (con él, los generadores antiguos de YouTube) |
| Semáforo del importador de vídeos | 🔲 Estaba pendiente de pintarse en la app |

No dar por hecho un módulo nuevo hasta que se apunte aquí.

**Cómo se trabaja:** cada versión sale de un **traspaso** que dice qué entra y qué no. Lo que no está en el traspaso, no se hace. **El Proyecto 5 entrega siempre el `index.html` completo**, ya hecho y con la versión nueva en el pie (más el `sw.js` con su `VERSION`): nunca un script de parche ni fragmentos para pegar.

---

## 6. Novedades — especificación técnica

✅ Revisado contra el snippet PHP el 12 de diciembre de 2026.

**Tipo de contenido:** `novedad_hero` (creado en ACF Pro).

**Casillas:** `nvh_imagen_url` (fondo), `nvh_titulo`, `nvh_texto`, `nvh_enlace`, `nvh_boton` («Ver más») y **la imagen interior opcional** (casilla de tipo Imagen de ACF, detectada por su tipo; ver `SISTEMAS_ACF.md` §2).

**Rutas `tiritaito/v1/novedades`:**

| Método | Ruta | Clave | Función |
|---|---|---|---|
| GET | `/tiritaito/v1/novedades` | Pública | Sin clave, solo publicadas; con clave, también ocultas. Ordenadas por `menu_order` y, a igualdad, la más reciente primero. Objeto: `{id, tipo:"imagen", media_url, texto, enlace, fecha, activo, titulo, boton, orden, imagen_interior, categoria:"", molde:"hero"}` |
| GET | `/tiritaito/v1/novedades/opciones` | Pública | Puente temporal: `{molde:[{valor:"hero"}], categoria:[], molde_defecto:"hero"}` |
| POST | `/tiritaito/v1/novedades` | `X-TT-Token` | Crea → `{id}`. `media_url` obligatoria. La nueva nace la **primera** |
| PUT | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Edita. Objeto completo; `boton`, `activo` e `imagen_interior` solo si se mandan |
| PUT | `/tiritaito/v1/novedades/orden` | `X-TT-Token` | `{ids:[…]}`: TODAS las novedades (visibles y ocultas) en el orden elegido. 400 si la lista no es válida; **409** si ya no coincide con las que existen |
| DELETE | `/tiritaito/v1/novedades/{id}` | `X-TT-Token` | Elimina; sus imágenes pasan a cuarentena (§7.4) |

**Correspondencia:** `titulo` → `nvh_titulo` y título de la entrada · `texto` → `nvh_texto` · `enlace` → `nvh_enlace` · `media_url` → `nvh_imagen_url` · `boton` → `nvh_boton` · `imagen_interior` → la casilla de tipo Imagen · `activo:false` → borrador · **orden → `menu_order`** (la fecha **ya no ordena**).

**`imagen_interior`:** con una dirección = se pone; `""` = se quita; **sin la clave = no se toca** (así una app antigua no borra la que se puso desde wp-admin).

**Orden:** al activar este código, las novedades existentes se numeraron una sola vez según su fecha (opción `tt_novedades_orden_ok`). Para que la web siga el orden de la app, las Post Cards de Novedades tienen que ordenar por **Menu Order**, ascendente (🔲 confirmar que Álvaro lo cambió).

**Imagen de fondo en Inicio:** el elemento principal de arriba de Inicio es el fondo de la Columna del bloque «Adviento» (una novedad editable desde la app). Si se le marca *Skip Lazy Loading*, cambiar esa imagen obliga a regenerar Critical CSS de Inicio. Lo decide Hno A (`AVADA_BASE.md` §4.2).

**Errores 400** (la app los reconoce por el inicio): «Tipo no válido: las novedades solo admiten imagen.» · «Falta la imagen de la novedad.» · «Fecha no válida: usa AAAA-MM-DD y no puede ser futura.» · «La imagen interior no es válida…». **Error 500:** falta el tipo o una casilla; no se escribe nada.

El puente (`molde`, `categoria`, `/opciones`) se quita cuando se confirme que ninguna app antigua lo usa.

---

## 7. Datos que escribe la app por `/datos`

**Options Page:** «Devocional — Contenido Diario». Las claves de la API llevan `tt_` delante del nombre de la casilla.

| Casilla ACF | Clave en `/tiritaito/v1/datos` | Tipo | Archivo |
|---|---|---|---|
| `virgen` | `tt_virgen` | Texto largo | — |
| `virgen_fecha` | `tt_virgen_fecha` | Fecha obligatoria (`AAAA-MM-DD`) | — |
| `brisa` | `tt_brisa` | Texto largo | — |
| `brisa_autor` | `tt_brisa_autor` | Texto | — |
| `homilia_audio` | `tt_homilia_audio` | URL | Diario (48 h) |
| `homilia_texto` | `tt_homilia_texto` | Texto largo, sin fecha | — |
| `lenguas_url` | `tt_lenguas_url` | URL | Diario (48 h) |
| `imagen_cabecera` | `tt_imagen_cabecera` | Imagen de ACF | Permanente (7 días) |
| `imagen_misa` | `tt_imagen_misa` | Texto (URL) | Permanente |
| `imagen_brisa` | `tt_imagen_brisa` | Texto (URL) | Permanente |
| `imagen_virgen` | `tt_imagen_virgen` | Texto (URL) | Permanente |
| `intro_lenguas` | `tt_intro_lenguas` | Área de texto | — |

- La casilla no lleva `tt_`; la clave de la API sí. El PHP traduce con `tt_mapa_campos_devocional()`.
- **`tt_imagen_cabecera`:** el servidor guarda el **número** del archivo (es un campo Imagen), pero la app envía y recibe una **dirección**. Un archivo que no sea una imagen de la Biblioteca se devuelve en `rechazadas`.
- **Una clave en `rechazadas` es un error**, no un éxito.
- Las cinco casillas de Conecta («más duradero») se escriben por su **clave de campo** (`field_…`), buscada por nombre en ese momento.
- **Limpieza:** textos largos con `sanitize_textarea_field()`, direcciones con `esc_url_raw()`, la fecha con comprobación de formato, el resto con `sanitize_text_field()`.
- **Peso de lo que se sube:** imágenes de 1920 px de ancho como máximo y vídeos ligeros (el MP4 de Lenguas pesaba 23 MB y el móvil lo descargaba entero). Conviene avisarlo en Ayuda 🔲 (decisión pendiente).

`tt_docx_lectura_url`, `tt_youtube_json_url`, `tt_seminarios_json_url`, `tt_viacrucis_json_url` y `tt_fiesta_dias` siguen en `wp_options` sin tocar; lo decide el Proyecto 3.

### 7.1 Avisos abiertos del servidor

| Aviso | Estado |
|---|---|
| Límite de intentos | ✅ Resuelto: por IP, con PUK (§7.3). 🔲 Falta la prueba real del bloqueo |
| Subida sin control de tipo | ✅ Resuelto: solo imágenes, audio (MP3, M4A, WAV), vídeo (MP4, MOV) y PDF |
| Subida sin tope de tamaño | 🔲 Manda el límite de PHP del servidor. Investigación aparte (hoy está en 30) |
| Peticiones normales sin límite | 🔲 Solo se limitan los intentos con clave incorrecta |
| Subidas que no se publican | 🔲 Quedan en la Biblioteca sin marca de borrado; decisión pendiente |
| Sin gestión de entradas desde la Biblioteca | 🔲 No se sabe si es a propósito |
| `/videos/estado` comprueba la clave sin el límite de intentos | 🔲 Corregir en el importador de vídeos |
| La tarea diaria del podcast puede no llegar a los últimos canales | 🔲 Deducido del código, sin confirmar: cada continuación empieza por el primer canal. Lo arregla Proyecto 2 |

### 7.2 «Dios te habla»

| Clave de la app | Casilla (página de Inicio) | Regla |
|---|---|---|
| `tt_dgh_tipo` | `dgh_tipo` | `tip`, `promesa` o vacío; otro → 400 «Tipo no válido: solo «tip», «promesa» o vacío.» |
| `tt_dgh_imagen` | `dgh_imagen` | Obligatoria si hay tipo → 400 «Falta la imagen del Tip o de la Promesa.». **Archivo diario (48 h)** |
| `tt_dgh_fecha` | `dgh_fecha` | `AAAA-MM-DD`; si no llega, la de hoy |

- GET devuelve siempre las tres claves; POST solo toca las enviadas y responde `{guardadas, rechazadas}`.
- Se guarda en la página de Inicio (*Ajustes → Lectura*). Sin página o sin casillas, POST da 500 sin escribir nada.
- «Quitar lo de hoy»: `{tt_dgh_tipo:"", tt_dgh_imagen:""}`. La imagen se retira de la Biblioteca pasadas 48 horas.
- 🔲 Confirmar que se borraron `dgh_*` de la Options Page.

### 7.3 Acceso: clave, PUK y límite por IP

| Pieza | Cómo es |
|---|---|
| Clave de escritura | Constante `TT_WRITE_TOKEN` del snippet. Si vale el relleno (o está vacía), el endpoint **rechaza todo** |
| PUK | Constante `TT_PUK` del snippet (más de 30 caracteres al azar, distinto de la clave). Solo lo conocen Carlitos y una persona de reserva |
| Límite | **10 claves incorrectas en una hora** desde la misma IP bloquean esa IP **24 horas** (HTTP **429**, código `tt_bloqueado`, con `retry_after` en segundos). Solo cuentan las claves no vacías e incorrectas. Un acierto pone el contador a cero |
| Desbloqueo | `POST /tiritaito/v1/desbloquear` `{puk}`: 200 `{ok:true}` · 403 PUK incorrecto · 429 (3 fallos de PUK en una hora = 24 h) · 503 sin PUK configurado. El PUK solo levanta el bloqueo; la clave sigue haciendo falta |
| IP | Se lee de la conexión directa (`REMOTE_ADDR`). 🔲 Confirmar que es la IP real del visitante y no la de un intermediario: probar con el móvil con datos y el ordenador por wifi |
| Privacidad | En los contadores solo se guarda una huella de la IP con sal del sitio |

⚠️ En laboratorio, el bloqueo salta antes: cada clave mala cuenta dos veces y el 6.º intento ya da 429. 🔲 Sin confirmar en la web ni corregido.

**Reglas de despliegue del PHP** (el anexo completo está en `TRASPASO_P5_app-v2-12.md` §4, fuera del repositorio):

1. Compara el snippet activo con el del repositorio.
2. **Duplica el snippet activo** y deja la copia desactivada («Backup»). Es la vuelta atrás.
3. Anota la clave y el PUK reales (gestor de contraseñas, no chats).
4. Pega el archivo nuevo y **cambia solo las dos líneas `define(...)` de la Sección 0**.
5. ⚠️ **Trampa:** las funciones `tt_clave_configurada()` y `tt_puk_configurado()` **conservan su texto de relleno** (lo usan para saber si la constante está sin configurar). Si se sustituye ahí también la clave real, el endpoint rechaza todo.
6. Pruebas: entrar con la clave buena; clave inventada rechazada; lectura pública de `/datos`; bloqueo desde el móvil con datos (no con el wifi del centro); PUK.

### 7.4 Archivos: marcas y cuarentena

El servidor decide qué archivos puede borrar y cuándo. La app no hace nada.

| Concepto | Cómo es |
|---|---|
| Marca `_tt_app` | La pone `/subir` en cada archivo que sube la app. **Los archivos sin ella no se tocan nunca** (por ejemplo, lo subido desde wp-admin) |
| Marca de casilla | Al guardar un archivo en una casilla, queda anotado en cuál (`datos:homilia_audio`, `novedad:nvh_imagen_url`, `evento:imagen`…) y con qué política |
| Política **diaria** | `homilia_audio`, `lenguas_url`, `dgh_imagen`: 48 h de cuarentena |
| Política **permanente** | Fondo e imagen interior de las novedades, las cuatro imágenes de Conecta, la imagen del evento, **las tres imágenes de Papa León**: 7 días de cuarentena |
| Cuándo entra en cuarentena | Al **sustituir o quitar** el valor de esa casilla, o al borrar la novedad |
| Tarea diaria | `tt_limpieza_medios`, a las **03:30 de Madrid**. Borra lo vencido, **comprobando antes que nada lo use** (contenido, metadatos y opciones). Si sigue en uso, aplaza 24 h, hasta 3 veces; después lo deja y lo anota. Máximo 50 por pasada |
| Registro | Opción `tt_limpieza_log` (las últimas 50 entradas) |
| Eventos | Un evento enviado a la papelera **conserva** su imagen para poder recuperarlo |

- Los archivos que ya estaban publicados al activar este sistema no llevan marca: la primera sustitución de cada casilla no los borra (son como mucho unos pocos; se borran a mano desde la Biblioteca).
- 🔲 Comprobar la primera pasada real de la tarea (se ve a los tres días de sustituir un archivo diario).
- Depende de WP-Cron (se quitó `DISABLE_WP_CRON` del `wp-config`, según Carlitos). Con la caché de páginas, muchas visitas ya no llegan a WordPress y las tareas pueden retrasarse ⚠️; el cron de cPanel (cada 5 minutos) se **aplazó** y solo se retoma si el salmo o las lecturas no cambian solos tras medianoche.

**Cómo sabe si un archivo está en uso (desde el 29 dic):** `tt_media_en_uso()` pregunta al mismo buscador que la Biblioteca (§7.9). Si el snippet del buscador está desactivado o falla, responde que sí y no borra. Los archivos que la versión anterior dejó como «sigue en uso» no vuelven solos a la cola: se revisan en «Sin uso encontrado». 🔲 Falta ver la primera pasada real.

### 7.5 Seminarios

**Tipo de contenido:** `seminario` (6 fichas publicadas: Intercesión profética, Seminario de crecimiento, De discípulo a apóstol, Seminario Matrimonios, Seminario General, Seminario Jóvenes). Grupo ACF «TT — Seminario — Ficha».

La app solo edita dos casillas: `sem_fechas` (editor WYSIWYG) y `sem_descripcion` (área de texto). Las demás (vídeos, enlace «Ver más vídeos») no se tocan, y la app no crea ni borra fichas.

| Método | Ruta | Función |
|---|---|---|
| GET | `/tiritaito/v1/seminarios` | `[{id, titulo, fechas, fechas_tiene_formato, descripcion}]` (publicadas) |
| PUT | `/tiritaito/v1/seminarios/{id}` | `{fechas?, descripcion?, confirmar_formato?}`. Solo se toca lo que llega. → 200 `{ok, item}` |

- Las fechas viajan como **líneas de texto** (una por línea); se guardan sin etiquetas ni renglones vacíos. Máximo 3000 caracteres (fechas) y 2000 (descripción).
- Si las fechas guardadas llevan formato (negrita, enlaces…), el PUT responde **409** `{error, codigo:"formato"}` hasta que llegue `confirmar_formato:true`. 404 si no es un seminario; 500 si falta el tipo o una casilla (no se escribe nada).
- 🔲 **Borrar la Options Page «Seminarios — Fechas»** y su grupo (se creó por error el 11 de diciembre; las fechas ya vivían en el CPT).

### 7.6 Eventos

**Plugin:** The Events Calendar (gratuito, viene con la licencia de Avada). Tipo `tribe_events`, categorías en `tribe_events_cat`. Grupo ACF «TT — Evento — Ficha».

**Qué edita la app:** título, imagen destacada (= imagen de fondo), tipo (+ tipo libre), horario (+ horario libre), inicio y fin (día y hora), categorías y visibilidad. Todo lo demás es fijo y no se toca; al crear se aplican los valores de `tt_eventos_fijos()` (mapa y enlace al mapa activados; recinto, organizador, web y coste vacíos).

| Método | Ruta | Función |
|---|---|---|
| GET | `/tiritaito/v1/eventos?ambito=proximos\|pasados\|todos` | Lista. Incluye ocultos, no la papelera |
| GET | `/tiritaito/v1/eventos/opciones` | Tipos, horarios (de ACF) y categorías (de TEC): la app no lleva listas escritas |
| GET | `/tiritaito/v1/eventos/diagnostico` | Dice si todo se ha encontrado. No escribe nada |
| POST | `/tiritaito/v1/eventos` | Crea. `titulo`, `inicio` y `fin` obligatorios |
| PUT | `/tiritaito/v1/eventos/{id}` | Edita; solo lo que llega. Si llega `inicio` o `fin`, el otro se completa con el actual |
| DELETE | `/tiritaito/v1/eventos/{id}` | **A la papelera** (reversible) |
| POST | `/tiritaito/v1/eventos/papelera` | `{ids}`: manda a la papelera solo los ya terminados. → `{movidos, omitidos}` |

**Reglas:**

- Fechas: `AAAA-MM-DD HH:MM`, **hora de Madrid**, sin zona horaria en el texto. La app **nunca** las pasa por `Date()` ni `Date.parse`.
- Tipo y tipo libre (igual horario y horario libre) son **excluyentes**: lo relleno vacía a su pareja; los dos rellenos = 400.
- Se crean y editan con la **API propia del plugin** (`tribe_events()`); las categorías se asignan aparte (la API exige permisos de usuario de WordPress y nuestra clave no es un usuario). Las casillas ACF se localizan por su **etiqueta** («Tipo», «Tipo libre», «Horario», «Horario libre»).
- Los eventos creados desde la app salen **sin autor** en wp-admin.
- `estado`: `publish` (visible, por defecto) o `draft` (oculto).

✅ Probado en uso real por Carlitos (13 dic). 🔲 Selector de fecha y hora en iPhone.

### 7.7 Papa León *(v2-18, 30 dic)*

**Tipo de contenido:** `hombres_de_dios`. La app edita **una sola entrada** y once casillas (`SISTEMAS_ACF.md` §7e). No crea ni borra fichas.

| Método | Ruta | Función |
|---|---|---|
| GET | `/tiritaito/v1/papa` | `{id, entrada, imagen, titulo, fecha, enlace, imagen_2, titulo_2, fecha_2, enlace_2, intencion_imagen, intencion_texto, intencion_video}`. Las imágenes, siempre como dirección |
| PUT | `/tiritaito/v1/papa` | Cualquiera de las once claves de contenido. Solo se toca lo que llega. → `{ok:true, item:{…}}` |

**Reglas:**
- **Vacío (`""`) = se quita; sin la clave = no se toca.**
- `texto` y `texto_2` ya no existen.
- Imágenes: dirección de una imagen de la Biblioteca. El servidor guarda el número. Archivo permanente (7 días de cuarentena).
- Título: máximo 200. Fecha: texto libre, máximo 100. Enlace: `http://` o `https://`.
- Texto de la intención: máximo 3000, con saltos de línea. Vídeo: solo direcciones de un vídeo de YouTube.
- **400** (la app los muestra tal cual): imagen, enlace o vídeo no válidos; título, fecha o texto demasiado largos; «No hay nada que guardar.»; valor no válido.
- **500** si no se encuentra la entrada o una casilla: no se escribe nada y la app no reintenta.
- La entrada se localiza por `TT_PAPA_SLUG` o, si está vacía, por «León» en el título.

**Pantalla:** tres bloques (Apartado 1, Apartado 2, Intención del mes), cada uno con su botón «Vaciar» y confirmación. Si el `GET` no trae las once claves, avisa de que el servidor no está actualizado y no deja editar.

**Decisiones de P5:** ejemplos dentro de los campos de fecha, texto y vídeo · el texto de la intención corta a los 3000 caracteres · «Publicado ahora» indica si la intención está publicada o vacía · las imágenes se suben al pulsar «Publicar cambios».

**Estado:**
- ✅ El equipo técnico confirma (30 dic) que funciona.
- ✅ Antes de entregar, P5 hizo 8 comprobaciones con servidor simulado.
- 🔲 La confirmación es general: sin detalle de pruebas, iPhone ni subida de imágenes.
- 🔲 La tarjeta de Inicio sigue diciendo «Apartados de su ficha».

### 7.8 Actualizar ahora *(v2-16)*

Lanza en el momento los importadores de podcast y de vídeos. PHP: `tt-actualizar-ahora.php` v1.0 (snippet aparte; no modifica los importadores).

| Método | Ruta (`/tiritaito/v1`) | Función |
|---|---|---|
| GET | `/actualizar` | `{pasos:[{paso, grupo, nombre}], faltan:[]}` |
| POST | `/actualizar` `{paso}` | Ejecuta un paso → `{paso, estado, creados, actualizados, retirados, mensaje}` |

**Pasos:** `podcast:ID` (un canal) · `videos:AREA` · `visitas` (canciones más escuchadas) · `finalizar` (purga LiteSpeed).

**Estados:** `ok` · `pendiente` (la app repite el paso, máx. 20) · `ocupado` (espera 20 s, máx. 3) · `frenado` · `con_errores` · `error`.

**Reglas:**
- Nunca fuerza el freno de retiradas.
- La clave se comprueba con el mismo permiso que `GET /medios` (incluido el límite por IP). Si ese permiso no aparece o deja pasar sin clave, la ruta responde 503.
- Con 401, 403 o 429 la app detiene todo. Sin respuesta en 90 s, 502, 504 o corte de red: no reintenta.
- No incluye el Salmo del día ni las lecturas de Misa (se actualizan solos cada hora). El tipo de seminario se asigna solo.

**Vuelta atrás:** desactivar el snippet (el botón dejará de funcionar); para quitar el botón, volver a subir la app anterior con una `VERSION` nueva en `sw.js`.

🔲 Probar en iPhone.

### 7.9 Dónde se usa cada archivo *(v2-17)*

PHP: `tt-medios-usos.php` v1.1 (snippet aparte). Solo lee.

| Método | Ruta (`/tiritaito/v1`) | Función |
|---|---|---|
| GET | `/usos` | `{archivos:[ficha], calculado}`: todos los archivos |
| GET | `/usos/{id}` | La ficha de uno, calculada en el momento |

Ficha: `{id, title, media_type, source_url, date, media_details, usos:[{etiqueta, enlace}], total_usos, protegido}`. `usos` trae como mucho 6.

**Protegidos** (no se borran desde la app: 403): el logo de la app, el logo del reproductor, la letra Yeah Papa y **cualquier archivo cuyo nombre empiece por «logo»**. Un logo nuevo se sube con un nombre así. Desde wp-admin sí se pueden borrar.

**En la web:** Herramientas → Biblioteca — Dónde se usa.

**No puede ver:** enlaces puestos fuera de la web ni direcciones que un script compone solo.

**Vuelta atrás:** desactivar el snippet. La app sigue funcionando sin mostrar usos y la limpieza deja de borrar.

---

## 8. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Hacer las pruebas de la §1 (clave vieja, clave inventada, bloqueo de IP, iPhone).
2. Poner el `.htaccess` de `/Creators/` (copiando antes el archivo desde cPanel).
3. Subir a GitHub la versión actual con `sw.js`, `manifest.json` y el changelog (entradas v2-12, v2-13, v2-14 y v2-15, esta última escrita por P5).
4. Borrar la Options Page «Seminarios — Fechas».
5. Actualizar las instrucciones del Proyecto 5 (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §11.5, ya con las rutas de `apps/V2/Creators/` y el bloque de caché) y repegarlas en claude.ai.
6. Revisar la primera pasada de la limpieza de archivos (§7.4).
7. Papa León (v2-18): probar en iPhone, incluida la subida de imágenes, y definir `TT_PAPA_SLUG` si hace falta.
8. Subir a `apps/V2/PHP/` el snippet `tt-cache-api.php` si aún no está.
9. Actualizar ahora (v2-16): probar en iPhone y guardar `tt-actualizar-ahora.php` en `apps/V2/PHP/`.
10. Revisar si la tarea diaria del podcast llega a todos los canales (§7.1).
11. Comprobar que la limpieza nocturna borra los archivos sustituidos (a los pocos días deben desaparecer de la Biblioteca).
12. Próxima versión de la app: la tarjeta de Inicio de Papa León debe mencionar también la intención del mes (hoy dice «Apartados de su ficha»).
13. Probar la Biblioteca de la v2-17 en iPhone.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Álvaro cambió el *Order By* de las Post Cards de Novedades a *Menu Order*? |
| 2 | ¿Quedaron conectadas las fotos de Conecta y la introducción de Lenguas a Avada con su Fallback? |
| 3 | ¿Se siguen creando los seminarios también como eventos? Hay dos listas de fechas |
| 4 | ¿Hace falta un aviso cuando el horario del desplegable no coincide con las horas del evento? |
| 5 | ¿Se asigna un autor fijo a los eventos creados desde la app? |
| 6 | ¿Qué hacemos con las subidas que se hacen y no se publican? |
| 7 | Papa León está resuelto y publicado (entrada de `hombres_de_dios`, §7.7). Sigue abierto para **las demás zonas nuevas**: tipo de contenido y quién las edita |
| 8 | ¿Cuál es el slug de la entrada de Papa León? ¿Basta «León» en el título? |
| 9 | Si otros hombres de Dios usan los apartados, ¿se pasa a una ruta por entrada? |
| 10 | ¿Se añade una pregunta de Ayuda sobre Papa León y otra sobre el peso de las fotos y vídeos (1920 px y vídeos ligeros)? |
| 11 | ¿La app vive en `/Creators/` o en `/creators/`? |

---

*Para la mayor gloria de Dios · tiritaito.com*
