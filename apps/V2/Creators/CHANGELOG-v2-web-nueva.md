## v2-18 — 2026-12-30

✅ Papa León: en los apartados 1 y 2 el «Texto» pasa a ser «Fecha» (texto libre, máx. 100). `texto` y `texto_2` ya no se leen ni se envían
✅ Bloque nuevo «Intención del mes»: imagen, texto (máx. 3000) y vídeo de YouTube, con «Vaciar la intención»
✅ Si el `GET /papa` no trae las once claves: «El servidor aún no está actualizado. Avisa al equipo técnico.» y no deja editar
✅ Ayuda: «pasadas unas horas» → «pasados unos dos días». Pie y `sw.js`: v2-18
✅ Decisiones mías, no pedidas: ejemplo dentro del campo Fecha; la línea de estado dice si la intención está publicada o vacía
✅ Diferencias con el contrato: ninguna
⚠️ Verificado en el sandbox: `node --check` y 8 comprobaciones con jsdom (servidor SIMULADO). NO probado en navegador, móvil, iPhone ni contra el servidor real
✅ Comprobada por el equipo (30 dic): funciona bien
🔲 Sin confirmar en concreto: iPhone
▪️ No tocado: las demás secciones, el PHP, Avada y ACF
✅ Añadido (misma v2-18): «Foto de Lenguas» en Conecta → «Más duradero» (`tt_imagen_lenguas`). `sw.js`: v2-18.1
⚠️ La foto de Lenguas: probada solo con servidor SIMULADO; necesita que el PHP admita la clave

## v2-17 — 2026-12-29

✅ Biblioteca: se lee de `GET /tiritaito/v1/usos`; filtro por tipo y buscador en la app, de 24 en 24 con «Cargar más»
✅ Filtro «Sin uso encontrado», combinable con el tipo
✅ Ficha: apartado «Dónde se usa» (con «y N más»); los protegidos no tienen Eliminar
✅ Eliminar consulta antes `GET /usos/{id}` y avisa si está en uso o si no se puede comprobar
✅ Si `/usos` falla, la Biblioteca usa `/medios`, lo avisa y oculta el filtro
✅ Títulos y etiquetas escapados. Ayuda actualizada. Pie y `sw.js`: v2-17
✅ Decisiones mías, no pedidas: la Biblioteca se vuelve a leer cada vez que se abre; el buscador mira título y nombre del archivo, sin distinguir tildes
⚠️ Verificado en el sandbox: `node --check`, IDs y jsdom con servidor SIMULADO. NO probado en navegador, móvil ni contra el servidor real
⚠️ `tt-medios-usos.php` no estaba disponible: contrato tomado del traspaso del 28 dic, no del código
🔲 Las 4 pruebas del traspaso, en la app publicada
▪️ No tocado: acceso, Conecta, Portada, Seminarios, Eventos, Papa León, Actualizar ahora

## v2-16 — 2026-12-23

✅ Botón «Actualizar podcast y vídeos» en Inicio, debajo de las tarjetas: confirmación,
   avance «3 de 12 · nombre», botón desactivado y aviso «No cierres la app»
✅ Contrato (traspaso del 23 dic 2026): `GET` y `POST /tiritaito/v1/actualizar`, un paso cada
   vez; `pendiente` se repite (máx. 20) sumando cifras; `ocupado` espera 20 s (máx. 3);
   `finalizar` se llama al acabar aunque falle algún paso; sin respuesta en 90 s no se reintenta
✅ Resumen por canal y área (nuevos, cambiados, retirados) con sus avisos
✅ Ayuda: pregunta «¿Para qué sirve Actualizar podcast y vídeos?»
✅ Decisiones mías, no pedidas: con 401, 403 o 429 se detiene todo y NO se llama a
   `finalizar` (esa petición tampoco entraría); un 502/504 o un corte de red se trata como
   el 500; si tras 20 repeticiones sigue `pendiente`, se avisa de que vuelva a pulsar
✅ `sw.js`: VERSION v2-16, archivo completo (la copia recibida de la v2-15 tenía 3 líneas).
   Pie: v2-16
▪️ No tocado: acceso, Conecta, Portada, Seminarios, Eventos, Papa León, Biblioteca
⚠️ Verificado en el sandbox: `node --check`, IDs, balance de etiquetas y jsdom con servidor
   SIMULADO (pendiente, ocupado, 500, frenado, 404, 429). NO probado: navegador, móvil,
   iPhone, espera real de 90 s ni el servidor real
⚠️ `tt-actualizar-ahora.php` no estaba disponible: contrato tomado del traspaso, no del código
🔲 Pruebas del punto 7 del traspaso

## v2-15 — 2026-12-17

✅ Papa León: tarjeta propia en Inicio («Papa León», no dentro de Portada). Abre una
   sección con dos bloques, «Apartado 1» y «Apartado 2» (el 2, opcional). Cada uno:
   imagen, título (texto libre, máx. 200), texto (con saltos de línea) y enlace, más
   «Vaciar este apartado» con confirmación
✅ Contrato (traspaso del 17 dic 2026): `GET /tiritaito/v1/papa` → `{id, entrada, imagen,
   titulo, texto, enlace, imagen_2, titulo_2, texto_2, enlace_2}`; `PUT` con cualquiera de
   esas ocho claves → `{ok, item}`. Al guardar solo se mandan los campos modificados;
   `""` quita, sin la clave no se toca. La imagen viaja como dirección (la de `/subir`)
✅ Imagen: mismo selector y subida por `/subir` con barra de progreso (XHR) que Novedades
✅ Errores: los 400 y 404 se muestran con el texto del servidor; los 500 («No encuentro…»,
   «No se pudo…») añaden «Avisa al equipo técnico.» y no se reintentan solos; una clave
   en `rechazadas` se trata como error; 401 y 429 como en el resto de la app
✅ Decisiones mías, no pedidas: las imágenes se suben al pulsar «Publicar cambios», no al
   elegirlas (si se cancela, no queda un archivo suelto en la Biblioteca); si la subida
   va bien y el guardado falla, el reintento no vuelve a subir; el enlace lo valida el
   servidor (la app no lo filtra antes, para que su 400 se vea); campos y botones
   desactivados hasta leer lo publicado; reabrir la pantalla no pisa lo que se esté
   escribiendo; una línea de estado muestra lo publicado ahora («Apartado 1: «…» ·
   Apartado 2: vacío»); si el servidor aún no tiene la ruta, la app lo dice y no deja
   editar; «Reintentar» (manual) si falla la lectura
✅ `sw.js`: VERSION v2-15. Pie: v2-15
▪️ No tocado: acceso con clave, Conecta, Portada, Seminarios, Eventos, Novedades,
   Biblioteca, Ayuda (no se añadió pregunta nueva: no estaba en el traspaso), `/datos`
⚠️ Entregada como `index.html` completo y como script de parche (`parche-v2-15.py`). El
   `index.html` v2-14 no estaba en disco: se reconstruyó desde la base de conocimiento y se le
   aplicó el parche. No se pudo comparar byte a byte con el archivo real: antes del commit,
   `git diff` sobre `index.html` debe mostrar SOLO lo de la v2-15 (tarjeta, sección, código
   15i, tres líneas de `cambiarPagina`, pie). Si aparece algo más, usar el script sobre el
   archivo del repositorio (para en seco si un anclaje no coincide) y guardar copias `.bak`
⚠️ Verificado en el sandbox: `node --check` y 43 comprobaciones con jsdom (servidor
   SIMULADO): lectura, solo campos cambiados, imagen nueva/quitada, apartado 2 con `_2`,
   400/500/rechazadas, reintento sin repetir subida, fallo de subida, vaciar un apartado sin
   tocar el otro, reabrir sin pisar, ruta inexistente y respuesta inesperada. NO verificado
   en navegador ni en móvil real
⚠️ El PHP de P2 no estaba en la base de conocimiento: el contrato se tomó del traspaso, no
   del código. No se da nada por aplicado en el servidor
🔲 Pruebas del traspaso, con la ficha pública (copiar antes el texto y la imagen de la
   Novena de Navidad y restaurarlos): leer · cambiar título · cambiar y quitar imagen ·
   enlace sin http (400) · clave inventada (401) · apartado 2 vacío y mirar la web
🔲 Sin confirmar: iPhone (instalación y selector de imagen); que la web oculte el apartado 2
   vacío (lo dijo Carlitos, sin probar)

## v2-14 — 2026-12-13

✅ Eventos (The Events Calendar): la tarjeta «Eventos» de Inicio deja de estar
   «Próximamente» y abre la sección nueva, con pestañas Próximos | Pasados.
   Crear, editar, duplicar, ocultar/mostrar (borrador) y enviar a la papelera de
   WordPress (recuperable). «Limpiar pasados» manda varios a la papelera de una vez
   y avisa de los que no se pudieron enviar
✅ Eventos: tipos, horarios y categorías se leen del sitio en cada apertura
   (`/eventos/opciones`): la app no lleva ninguna lista escrita. Desplegable con
   «Otro…» y texto libre (excluyentes con el desplegable). En la edición solo se
   envía lo que ha cambiado, y el inicio y el fin siempre juntos
✅ Eventos: las fechas son hora de Madrid y nunca pasan por `Date()` ni
   `Date.parse` (se parten en números y, para sumar, `Date.UTC`): la hora mostrada
   y la guardada no cambian con la zona horaria del dispositivo. Si el inicio pasa
   por detrás del fin, el fin se mueve conservando la duración
✅ Novedades: imagen interior opcional (vista previa, elegir/cambiar/quitar). La
   clave `imagen_interior` solo se envía si la persona la toca: sin tocar no se
   manda (así no se pierde la puesta desde wp-admin), `""` al quitarla
✅ Ayuda: botón «Comprobar Eventos» (diagnóstico para el equipo, sin claves; con
   fallo permite copiar el mensaje) y pregunta nueva sobre los eventos borrados
✅ Errores: los 400/404 de Eventos y el 400 de la imagen interior muestran el
   texto del servidor; los 500 con «No encuentro…»/«No se pudo…» añaden «Avisa al
   equipo técnico.». Seminarios muestra el código de error cuando no carga
✅ Decisiones mías, no pedidas: las imágenes de eventos y la interior de novedades
   se suben al pulsar «Guardar», no al elegirlas (si se cancela, no queda un
   archivo suelto en la Biblioteca); si el fin está vacío al elegir el inicio, se
   rellena con el mismo día y hora; los desplegables tienen «— Sin elegir —» y
   conservan un valor guardado que ya no esté en la lista; el aviso de «Limpiar
   pasados» concuerda en singular y plural y junta el aviso de omitidos
▪️ No tocado: acceso con clave, Conecta, Portada, Seminarios, orden de Novedades,
   Biblioteca. `sw.js`: VERSION v2-14. Pie: v2-14
⚠️ Verificado en el sandbox: `node --check`, auditoría de IDs, balance de
   `<div>`/`<section>`/`<details>` y 45 comprobaciones con jsdom (servidor
   SIMULADO), con el mismo resultado en tres zonas horarias (Madrid, Auckland y
   Los Ángeles). Después, Carlitos la probó en uso real y confirma que funciona
   todo correctamente
⚠️ El contrato de Eventos se tomó del traspaso del 12 dic 2026; el PHP real no
   estaba en la base de conocimiento de este proyecto
🔲 Sin confirmar por separado: instalación en iPhone y selector de fecha/hora en
   iPhone
🔲 Preguntas abiertas del traspaso: los eventos salen sin autor en wp-admin;
   seminarios como eventos (dos listas de fechas); aviso si el horario del
   desplegable contradice las horas; subidas que no se publican

## v2-13 — 2026-12-12

✅ Inicio nuevo: 4 tarjetas (Conecta cada día, Portada, Seminarios, Eventos). La
   barra inferior pasa de 5 a 3 botones (Inicio, Biblioteca, Ayuda). Dentro de una
   sección sale la flecha «atrás» y el título de la sección. Las pestañas «Hoy»,
   «Dios te habla» y «Novedades» dejan de existir como pestañas
✅ Conecta cada día: las 5 tarjetas de «Hoy» pasan a «Cada día», sin tocar su
   lógica. Bloque nuevo «Más duradero»: 4 fotos (cabecera, Misa, Hora de la brisa,
   Mensaje de la Virgen; ver, cambiar con barra de progreso, quitar con
   confirmación) y la introducción de Lenguas (`tt_intro_lenguas`). Una clave
   devuelta en `rechazadas` se trata como error. Se leen en `iniciarApp()`, no al
   abrir la pantalla, para no pisar lo que se esté escribiendo
✅ Portada: Dios te habla + Novedades en una sola página
✅ Novedades: orden deslizable con el asa ≡ (Pointer Events, hueco visible y
   desplazamiento automático) y botones ▲▼ de respaldo; se guarda en una sola
   petición (`PUT /novedades/orden`) con el estado final. En un 409 se recarga la
   lista; en otro error se revierte al orden anterior. Mientras se guarda se
   ignoran nuevos movimientos
✅ Novedades: fuera el campo «Fecha» del formulario y de la petición; la fecha ya
   no ordena. Una novedad nueva entra la primera
✅ Seminarios (nuevo): lista y edición de fechas y descripción en hoja inferior.
   Solo se envía lo que ha cambiado; aviso si el texto lleva formato y
   confirmación en el 409 (`confirmar_formato`); el error del servidor se muestra
   tal cual en 400, 404 y 500
✅ Ayuda: textos actualizados («Conecta cada día», «Portada») y pregunta nueva
   «¿Qué es «Más duradero»?». El aviso «Elige una imagen o un vídeo» pasa a «Elige
   una imagen», porque Novedades ya es solo de imágenes. Pie: v2-13
⚠️ Verificado en el sandbox: `node --check`, auditoría de IDs, balance de etiquetas
   y 14 comprobaciones con jsdom (servidor SIMULADO). El arrastre real con el dedo
   no se pudo probar en el sandbox (jsdom no tiene layout)
🔲 Pendiente de Álvaro: poner *Order By* = *Menu Order* en las Post Cards de
   Novedades en Avada, o la web seguirá ordenando por fecha

## v2-12 — 2026-12-11

✅ Acceso: si la IP se bloquea por 10 claves incorrectas en una hora, la pantalla de
   acceso ofrece un «Código de desbloqueo» (`POST /desbloquear`). La clave guardada
   ya no se borra con un 429; si el código es correcto y hay clave guardada, la app
   la vuelve a probar sola. El código no se guarda ni se registra
✅ Mensajes nuevos para 415 (tipo de archivo no admitido) y 429
✅ Subidas: los selectores solo ofrecen los tipos que admite el servidor y se
   comprueba la extensión antes de enviar. Sin clave (o tras caducar la sesión) no
   se lanzan peticiones protegidas, para no gastar intentos
✅ Textos: «Quitar lo de hoy» y una pregunta nueva en Ayuda explican la retirada
   automática de archivos. Pie: v2-12. `sw.js`: VERSION v2-12
▪️ No tocado: Devocional, lógica de Dios te habla, payload de Novedades, Biblioteca
   (salvo `accept`), PWA, manifest
⚠️ Entregada como script de parche sobre la v2-11. Verificado con `node --check`,
   auditoría de IDs y 6 pruebas con fetch simulado sobre una maqueta. Probada
   después en uso real: la clave del snippet entra (hubo que dejar las funciones
   `tt_clave_configurada()` y `tt_puk_configurado()` con su texto de relleno; solo
   se cambian las dos líneas de la Sección 0)

## v2-11 — 2026-12-09

✅ Retirado por completo el módulo Recursos (todo se automatiza ya en la web nueva):
   pestaña «Recursos» de la barra (ahora 5 pestañas), clave de API de YouTube,
   Lecturas de la semana (DOCX), Lectura del santo (días de fiesta) y los
   Generadores YouTube (Música, Vía Crucis, Seminarios), con su CSS y su código
   (secciones 13b, 14, 14b y 15 del script) y las entradas de `S`
✅ Al arrancar, la app borra del dispositivo lo que dejó Recursos en `localStorage`
   (`tt-creators-yt-key`, `tt-creators-playlists-*`): la clave de YouTube deja de
   estar guardada en los móviles. Pie: v2-11. `sw.js`: VERSION v2-11
▪️ No tocado: acceso con clave, Hoy, Dios te habla, Novedades, Biblioteca, Ayuda
⚠️ Verificado en el sandbox: `node --check`, sin referencias colgantes a IDs ni a
   funciones `window.*` borradas, y las mismas 6 pruebas jsdom del acceso (servidor
   SIMULADO). NO verificado en navegador ni en móvil real
🔲 Claves de `wp_options` que ya nadie escribe desde la app: `tt_docx_lectura_url`,
   `tt_fiesta_dias`, `tt_youtube_json_url`, `tt_viacrucis_json_url`,
   `tt_seminarios_json_url`. No se borran sin OK de Carlitos; lo decide el Proyecto 3
   (el PHP las sigue aceptando). Pendiente de confirmar que la web nueva ya no las lee
🔲 Retirada de V1 (pendiente, con OK antes de borrar nada)

## v2-10 — 2026-12-09

✅ Acceso con clave en lugar del PIN: una sola clave de equipo (la misma que
   `TT_WRITE_TOKEN` del snippet). La app la comprueba contra WordPress
   (`GET /tiritaito/v1/medios` con `X-TT-Token`: 200 buena, 401/403 mala) y la guarda
   en `localStorage` de cada dispositivo
✅ El token de escritura ya NO está escrito en el HTML. Fuera `APP_PIN`, el teclado
   del PIN y su CSS
✅ Al arrancar con una clave guardada se vuelve a comprobar; si ya no vale, pide la
   clave de nuevo. Un 401 en medio del uso (`wpFetch`, subidas, `leerOpciones`,
   `cargarMedios`) también vuelve a la pantalla de acceso. Sin conexión se entra igual
✅ Botón «Cerrar sesión en este dispositivo» (Ayuda) y pregunta nueva en las FAQ
✅ PWA: `manifest.json`, `apple-touch-icon`, iconos 192/512/maskable, `noindex`
   y `sw.js` (red primero; no toca `wp-json`). Botón «Actualizar» cuando hay versión
   nueva; en la primera instalación no recarga
✅ `LOGO_URL` corregida: ya no apunta a `tiritaito-web-vieja.local`
✅ Comprobación de claves no ASCII (las cabeceras HTTP no admiten tildes ni ñ)
▪️ No tocado: Recursos (se quitó en la v2-11), Novedades, Devocional, Dios te habla,
   Biblioteca de Medios
⚠️ Verificado en el sandbox: `node --check`, auditoría de IDs y 6 pruebas con jsdom y
   un servidor SIMULADO. Después se instaló en un móvil real y funcionó (tras renombrar
   el HTML a `index.html`; con otro nombre daba 404)
⚠️ NO verificado: que el PHP real responda 401 a `/medios` con una clave mala (el
   snippet no estaba disponible); instalación en iPhone; que la clave guardada
   sobreviva en la app instalada de iPhone
⚠️ El backend no limita intentos (aviso 7.1): la clave debe ser larga y aleatoria
   (32+ caracteres, solo letras y números)
🔲 Para que salga el aviso de actualización hay que cambiar `VERSION` en `sw.js` en
   cada versión nueva de la app

## v2-09 — 2026-12-04

✅ Novedades al modelo hero (traspaso del 3 dic 2026, contrato revisado contra el
   PHP del 3 dic): fuera Molde y Categoría del formulario, de la lista y del
   payload; fuera `cargarNovedadesOpciones()`, `etiquetaOpcion()`, `opcionesHtml()`
   y `S.novedadesOpciones`
✅ Solo imágenes: `accept="image/*"`, `tipo:"imagen"` fijo, quitadas las ramas de
   `<video>` (vista previa, miniatura y aviso al elegir archivo)
✅ Campo nuevo «Texto del botón (opcional)», «Ver más» por defecto, viaja como `boton`
✅ Fecha: etiqueta «Fecha de publicación (ordena el carrusel)», `max` = hoy y aviso
   previo si es futura. Se usa `hoyLocalISO()` (local) en lugar de
   `toISOString()` (UTC)
✅ `mensajeError()`: avisos humanos para los 400 nuevos («Tipo», «Falta la imagen»,
   «Fecha»), en lugar de los de Molde/Categoría
✅ Comentario del contrato de Novedades reescrito; pie: v2-09
✅ Decisión mía, no pedida: tras crear o editar, la lista local se ordena por fecha
   descendente (la nueva queda primera en su día), igual que el servidor; antes la
   nueva se añadía al final
⚠️ El traspaso no mencionaba `await cargarNovedadesOpciones()` dentro de
   `iniciarApp()`: al quitar la función sin quitar esa llamada, la app lanzaría un
   ReferenceError al arrancar. Quitada también
⚠️ NO verificado: la app v2-09 en el navegador ni contra el PHP real; el parche se
   escribió sin tener el HTML en disco (solo en la base de conocimiento)
🔲 Cuando la v2-09 esté repartida: avisar a Proyecto 2 para quitar el puente del PHP
   (`/novedades/opciones` y `molde`/`categoria` en las respuestas)

## v2-08 — 2026-11-12

✅ Módulo nuevo «Dios te habla» (Tip del día / Promesa de Dios): pestaña nueva
   en la barra inferior (segunda, tras «Hoy») con su propia pantalla. Reintroduce
   el Tip, eliminado el 26 julio 2026, por decisión de Carlitos y con otro
   formato. `tt_tip_1` / `tt_tip_2` NO se restauran (no existen en el backend y
   se rechazan): el módulo usa claves nuevas
✅ Cada día se sube UNA imagen que es un Tip O una Promesa. Pantalla: selector
   Tip del día / Promesa de Dios (obligatorio), subida de imagen con barra de
   progreso y vista previa antes de publicar, fecha (hoy por defecto, editable),
   botón «Publicar» y botón «Quitar lo de hoy» (con confirmación)
✅ Contrato (revisado contra el PHP real del 12 nov 2026, sin rutas nuevas):
   `GET /tiritaito/v1/datos` al abrir la pantalla → `tt_dgh_tipo`
   (`tip`|`promesa`|``), `tt_dgh_imagen` (URL), `tt_dgh_fecha` (YYYY-MM-DD).
   Publicar → `POST /datos` con SOLO esas 3 claves. Quitar → `POST /datos` con
   `{tt_dgh_tipo:"", tt_dgh_imagen:""}`. La imagen se sube con `subirArchivo()`
   a `/tiritaito/v1/subir` y se usa el `source_url` de la respuesta
✅ Errores en lenguaje humano: un 400 del servidor («Falta la imagen…», «Tipo no
   válido…») se traduce con una función propia, `mensajeErrorDgh()`; no se ha
   tocado `mensajeError()`
✅ Protecciones del cliente (decisiones mías, no pedidas): (1) si se cambia de Tip a
   Promesa (o al revés) hay que subir imagen nueva, para no publicar la de ayer
   bajo la etiqueta equivocada; (2) al subir una imagen nueva, si la fecha no se ha
   tocado a mano, pasa a ser la de hoy; (3) la fecha «de hoy» es la local del
   dispositivo, no la UTC; (4) solo JPG, PNG o WebP; (5) si la subida no responde en
   120 s, se libera el botón Publicar con un aviso; (6) si el servidor no devuelve
   las claves `tt_dgh_*` o las rechaza, se avisa de que falta actualizar el PHP en
   vez de dar por publicado; (7) reabrir la pantalla no pisa lo que se está rellenando
✅ Ayuda: nueva pregunta frecuente sobre «Dios te habla». Pie: v2-08
▪️ No tocado: Novedades, Devocional (Virgen, Brisa, Homilía, Lenguas), Biblioteca de
   Medios, Recursos, PIN, token, `WP_BASE`, `subirArchivo()`, `mensajeError()`. Solo
   se añadió una línea a `cambiarPagina()` (título de la barra y apertura de la pantalla)
⚠️ Verificado en el sandbox, NO en el navegador: `node --check` del bloque
   `<script>` (OK), auditoría `getElementById` vs `id=` (sin referencias colgantes;
   solo los IDs de modales dinámicos, esperado), balance de `<div>`/`<section>`
   (183/183 y 6/6), todos los `onclick` nuevos cuelgan de `window.*`, y 60
   comprobaciones con jsdom (servidor y subida SIMULADOS) sobre: abrir, vacío,
   validación, subida + payload exacto, errores 400, servidor sin el módulo,
   quitar, fallos de subida, subida colgada y regresión de Novedades/Devocional
⚠️ Sin verificar: (1) cómo se ve la barra con SEIS pestañas en un móvil real (la
   etiqueta «Dios te habla» es la más larga y va en una sola línea; puede
   sobresalir 1-2 px); (2) una subida real de imagen — el bug de subida de V2
   (v2-03) sigue sin diagnosticar y este módulo depende de `subirArchivo()`;
   (3) los campos ACF `dgh_tipo`, `dgh_imagen` y `dgh_fecha` en la Options Page de
   Local y cómo guarda/lee `dgh_fecha`; (4) la purga de LiteSpeed; (5) que v2-07
   (base de esta versión) tampoco se ha visto aún en el navegador
⚠️ Reconstrucción del archivo: el HTML no estaba en disco en la sesión, así que
   v2-08 se escribió a partir de la copia v2-07 de la base de conocimiento. Antes
   del commit, `git diff` sobre `tiritaito-creators-v2-01.html` debe mostrar SOLO:
   bloque CSS «Módulo Dios te habla», `<section id="page-dios">`, botón de la
   barra, pregunta de Ayuda, pie v2-08, la línea de `cambiarPagina()` y la sección
   15c del script
🔲 Pendiente de Proyecto 3 / Hno A (PHP): confirmar que `acf_get_field($nombre)`
   resuelve el campo por nombre en la Options Page (el respaldo por nombre existe,
   pero sin la clave `field_…` Avada Dynamic Content podría no leerlo); confirmar el
   formato de `dgh_fecha` en ACF (Texto, o Fecha con retorno `Y-m-d`); una fecha mal
   formada con tipo no vacío se descarta en silencio, sin 400 (la app no la envía)
🔲 Pendiente (sin cambios desde v2-03): bug de subida en V2, sin diagnosticar

## v2-07 — 2026-11-04

✅ Novedades: ocultar de verdad. `activo:false` en el PUT pasa la entrada a
   borrador (deja de salir en la web); `true` la vuelve a publicar. La app
   (con token) recibe publicadas + ocultas; la lectura pública sigue
   devolviendo solo las publicadas. `activo` en la respuesta refleja el
   estado real de la entrada, no el campo ACF
✅ Novedades: dos desplegables nuevos en el formulario, Molde y Categoría.
   Sus opciones se leen de ACF vía `GET /tiritaito/v1/novedades/opciones`:
   ni la app ni el PHP llevan las listas escritas, ni claves `field_…`.
   Novedad nueva → molde por defecto (`molde_defecto`). Editar → se precargan
   los valores guardados. Sin opciones cargadas no se abre el formulario
✅ Lista de Novedades: las ocultas se ven atenuadas con la etiqueta «Oculta»
   y cada tarjeta muestra el nombre de su molde
✅ `mensajeError()`: ahora lee el código HTTP real del principio del mensaje.
   Antes un 400 caía en «Sin conexión» y `includes('5')` daba falsos «error
   de servidor» si el cuerpo contenía un 5. Un 400 por molde o categoría
   inexistente avisa en lenguaje humano
✅ PHP (snippet central): ruta nueva `GET /novedades/opciones`; `molde` y
   `categoria` en GET/POST/PUT; validación contra las opciones de ACF
   (400 sin escribir nada si no valen); molde por defecto si llega vacío;
   `activo` solo se toca en el PUT si la app lo manda; purga de LiteSpeed
   tras cada cambio; los Select de ACF se leen siempre como valor aunque su
   Formato de retorno sea «Matriz»
✅ PHP: corregidos dos fallos del parche original. (1) Decía «sustituir la
   Sección 7» pero en el snippet real esa es Biblioteca de Medios; Novedades
   es la Sección 8. (2) Con un cuerpo no JSON, `$body` era `null` y
   `array_key_exists()` daba error fatal en PHP 8: ahora `tt_novedades_body()`
   devuelve siempre un array
▪️ No tocado: Devocional, Biblioteca de Medios, Recursos, PIN, navegación,
   `subirArchivo()`
⚠️ Verificado en el sandbox sobre los archivos reales, NO en Local: `php -l` (anteponiendo `<?php`, porque el snippet no lo lleva) y 14 pruebas de lógica PHP
   con un WordPress simulado; `node --check` y 16 pruebas de las funciones
   JS nuevas. Sin probar contra el WordPress real: lectura de los campos ACF
   `molde` y `categoria` (deben ser tipo Select con esos nombres exactos),
   el respaldo por `get_field_object`, y la purga de LiteSpeed
🔲 Pendiente de Proyecto 3 en Local: pruebas curl 1–5 del prompt, backfill
   del Bloque C y los 4 criterios de «terminado» (en especial añadir un molde
   en ACF y comprobar que aparece en la app sin tocar código)
🔲 Pendiente (sin cambios desde v2-03): bug de subida en V2, sigue sin
   diagnosticar

## v2-06 — 2026-07-30

✅ Novedades: añadido input de "Título (opcional)" al formulario (crear
   y editar) — `guardarNovedad()` ahora incluye `titulo` en el payload
   enviado al backend. Confirmado contra el PHP real
   (`snippet-tt-creators-endpoint-central.php`) que `tt_novedades_crear()`
   y `tt_novedades_editar()` ya leían este campo desde antes; solo
   faltaba que la app lo mandara. Si `titulo` llega vacío, el PHP sigue
   autogenerando "Novedad " + fecha/hora como título del post — sin
   cambios en ese comportamiento
✅ Comentario de contrato de datos de Novedades (encima del código del
   módulo) actualizado: ya no dice "asumido, sin verificar contra el
   PHP real" — se revisó línea por línea antes de este cambio y el
   contrato queda confirmado, incluyendo `titulo` en los ejemplos de
   GET/POST/PUT
✅ Homilía — texto: quitado el campo de fecha del formulario y dejó de
   anexarse al final del texto publicado. `guardarHomiliaTexto()`
   simplificado — ya no lee `homilia-texto-fecha` ni construye el
   valor concatenado. La fecha real ya es la de publicación en
   WordPress, no hacía falta pedirla ni guardarla dentro del texto
✅ Retirada por completo la UI de "Tip del día": la tarjeta HTML (dos
   tips, inputs de archivo, botones "Quitar publicado"), las entradas
   `tip1`/`tip2` del mapa de `pintarEstadoDevocional()`, y los dos
   `addEventListener` de `tip1-input`/`tip2-input`. Cero referencias a
   `tt_tip_1`/`tt_tip_2` en todo el archivo (verificado por grep). La
   FAQ de Ayuda que mencionaba "tips" como parte de lo que se sube
   desde "Hoy" también se corrigió para no referenciar algo que ya no
   existe
▪️ No tocado en esta versión: Virgen, Brisa, Homilía-audio, Lenguas,
   Biblioteca de Medios, Recursos (Lecturas DOCX, Lectura del santo,
   Generadores YouTube), PIN, navegación — sin cambios
⚠️ Verificación de sintaxis y estructura realizada antes de entregar:
   `node --check` sobre el bloque `<script>` extraído (sin errores),
   audit Python de `getElementById` vs `id=` (sin referencias
   colgantes a tip1/tip2; los 11 "faltantes" restantes son IDs
   generados dinámicamente por plantillas con interpolación —
   `tt-modal-*`, `yt-${tipo}-*` — comportamiento esperado y ya
   documentado como seguro de ignorar), y conteo de balance de
   `<div>`/`<section>` en la zona donde se eliminó la tarjeta de Tip
   del día (44 aperturas / 44 cierres en Devocional, 5 tarjetas
   `tt-card` tras la retirada, tal como se esperaba)
🔲 Pendiente (no aplicado en esta versión, fuera del alcance de las
   tres mejoras pedidas): el bug de subida en V2 reportado en el
   changelog de v2-03 sigue sin diagnosticar — no se ha tocado nada
   relacionado con `subirArchivo()` en esta sesión


## v2-05 — 2026-07-26

✅ Mensaje de la Virgen y Hora de la Brisa: fecha y autor pasan a ser
   campos separados (tt_virgen_fecha, tt_brisa_autor) en vez de venir
   pegados dentro del texto — permite que Avada los muestre con
   estilo propio vía Dynamic Content
✅ Fecha del mensaje de la Virgen pasa a ser obligatoria antes de
   publicar (antes era opcional)
▪️ Sin cambios en el resto de módulos

---

## v2-04 — fecha exacta sin confirmar

⚠️ **Entrada reconstruida, no registrada en su momento.** Esta versión
   existió como paso de trabajo entre v2-03 y v2-05, pero su changelog
   nunca se escribió — Carlitos no recuerda con precisión qué cambió
   en ella, y el HTML que se usó como base para construir v2-05 resultó
   ser, según confirmación directa de Carlitos, idéntico al de v2-03
   salvo el número en el footer. No hay evidencia de código de ningún
   cambio funcional real entre v2-03 y v2-04.
🔲 Si Carlitos recuerda o encuentra más adelante qué se cambió
   realmente en v2-04, esta entrada debe corregirse con el detalle real
   — lo de arriba es un registro honesto de lo que se sabe ahora, no
   una afirmación de que no hubo cambios

---

## v2-03 — 2026-07-25

✅ Migrado el módulo Novedades: de un único blob JSON en `wp_options`
   (`tt_novedades`) a entradas reales de WordPress, Post Type propio
   "novedades" (CPT + ACF), vía endpoint dedicado `tiritaito/v1/novedades`
✅ `cargarNovedades()` (nueva): sustituye a `parseNovedades()` — GET al
   endpoint en vez de leer `S.opciones.tt_novedades`
✅ `guardarNovedad()`: ya no reescribe el array completo — POST para
   crear, PUT para editar, una novedad a la vez
✅ `eliminarNovedad()`: DELETE por id en vez de reescribir el blob entero
✅ El `id` de cada novedad ya no lo genera el navegador (antes
   `nov_<timestamp>_<random>`) — ahora es el ID real del post,
   asignado por el servidor al crear
✅ `iniciarApp()` actualizada: `await cargarNovedades()` en el mismo
   punto de inicialización única que ya usaba `S.fiestaDias`, respetando
   la regla de "solo se lee en iniciarApp, nunca en funciones de pintado
   de pestaña" (bug ya corregido una vez en v1-07, no se repite aquí)
✅ Contrato de datos documentado en comentario dentro del propio HTML,
   encima del código del módulo: qué manda y espera cada verbo
   (GET/POST/PUT/DELETE) contra `tiritaito/v1/novedades`
⚠️ Contrato de datos NO verificado contra el PHP real de Hno A — está
   escrito como lo que la app asume, a falta de la primera prueba real
   contra Local. Si el PHP devuelve una forma distinta (otros nombres
   de campo, respuesta envuelta en `{data:[...]}`, etc.), el wrapper de
   `cargarNovedades()` ya tolera el caso `{data:[...]}`, pero cualquier
   otra discrepancia necesitará un ajuste puntual — el comentario en el
   HTML indica exactamente qué se está asumiendo, para localizarlo rápido
⚠️ Pendiente de probar en Local contra el CPT real (`rest_base`
   confirmado: `novedades`) antes de dar la migración por cerrada
▪️ No tocado en esta versión: `subirArchivo()`, Devocional, Biblioteca
   de Medios, Recursos, PIN, navegación — sin cambios
▪️ Bug de subida en V2 (reportado, causa aún sin diagnosticar) — queda
   aparte, no se ha tocado en esta sesión; ver nota aparte para Hno C/Hno A
