# tiritaito-docs
**Documentación de Tiritaito.com**

*Ad maiorem Dei gloriam et Mariae Virginis honorem*
*Actualizado el 30 de diciembre de 2026: la web está publicada y **optimizada**, y **la app Creators está en la v2-18**. Fase: cuidar lo que hay y completar lo que falta.*

**Marcas:** ✅ confirmado · ⚠️ deducido, conviene comprobarlo · 🔲 sin saber o sin confirmar.

---

## Qué ha cambiado

- La web nueva está en `www.tiritaito.com`. La web vieja se retiró del servidor; quedan copias.
- **Optimización de rendimiento (15 a 18 dic):** la web usa **Avada 7.17.3** (Classic), **LiteSpeed Cache 7.9.5** (guarda una copia de cada página durante 1 hora; Conecta y la API de la app no se guardan) y **Critical CSS** (una «foto» de los estilos de la parte de arriba de cada página, para pintarla antes). El MP4 de Lenguas (23 MB) ya no se descarga solo y los saltos de Conecta están resueltos. Móvil, una pasada de laboratorio: Inicio 81 → 88 y Conecta 50 → 91. El efecto real se verá hacia el **14 de enero de 2027**. Reglas de uso en `RENDIMIENTO_Y_CACHE.md` (documento nuevo).
- **Para el día a día:** cambiar textos, audios, contenido del día o fotos **no** obliga a hacer nada. Cambiar el aspecto o la estructura de la parte de arriba de una página, o tocar cabecera, menú, colores, letras o actualizar Avada, obliga a **regenerar Critical CSS**.
- **Tiritaito for Creators** está en `https://www.tiritaito.com/Creators/`, versión **v2-15** (✅ publicada, con el PHP de Papa León desplegado, según Carlitos el 18 dic). Pantalla de inicio por secciones (Conecta cada día, Portada, Seminarios, Eventos, Papa León), Biblioteca y Ayuda. La V1 ya no existe.
- La app gestiona **Eventos** (The Events Calendar), las **fichas de Seminarios**, la **parte duradera de Conecta**, el **orden de las novedades** y los **dos apartados de Papa León**.
- El servidor limita los intentos con clave incorrecta (por IP) y ofrece un **código de desbloqueo (PUK)**. Los archivos que sube la app se **retiran solos** de la Biblioteca al sustituirse (48 h los diarios, 7 días los permanentes).
- ✅ **Carlitos sí tiene acceso a cPanel.** Los documentos que decían lo contrario eran un error.
- `OPERACION_WEB.md` se descartó: por ahora no se usa.
- No se ha decidido usar Local como sitio de pruebas.
- **v2-16:** botón «Actualizar podcast y vídeos» en Inicio, para no esperar a la tarea programada. Usa un snippet nuevo, `tt-actualizar-ahora.php`. En el punto de Creators, donde dice v2-15, la versión actual es la v2-16.
- **v2-17 (29 dic):** la Biblioteca de la app dice dónde se usa cada archivo y avisa antes de borrarlo; la limpieza nocturna usa el mismo buscador (snippet nuevo `tt-medios-usos.php`). La versión actual es la v2-17.
- **v2-18 (30 dic):** Papa León cambia el texto de los dos apartados por una fecha y añade «Intención del mes» (imagen, texto y vídeo de YouTube). Cambian la sección 11 del endpoint central y la app. La versión actual es la v2-18.

**Reglas del repositorio:** se edita el documento que existe (sin copias `_v2` o `_final`); lo sustituido se mueve a `historico/` con `git mv` y se actualiza este README en el mismo cambio. **Nunca se escriben contraseñas ni claves.** El PHP del repositorio lleva valores de relleno en las dos constantes de clave; los reales solo existen en el snippet activo. Los exports de Avada, solo saneados.

---

## Estructura

```
tiritaito-docs/
├── README.md
├── 00-nucleo-tecnico/
│   ├── 00_CORE.md
│   ├── 02_REF_PODCAST.md            (web vieja)
│   ├── 04_ENTORNO_LOCAL.md
│   └── TIRITAITO_FOR_CREATORS_VERSIONS.md
├── 02-metodologia/
│   ├── METODOLOGIA_CONSTRUCCION.md
│   ├── LANZAMIENTO_WEB_NUEVA.md     (registro del lanzamiento)
│   ├── PLAN_RENDIMIENTO_WEB.md      (pasa a registro de la optimización; 🔲 ruta por confirmar)
│   └── investigaciones/
│       └── INFORME_CRITICAL_CSS_PROYECTO11_WIZARD.md   (propuesta: guardarlo aquí)
├── 03-guias-practicas/
│   ├── AVADA_BASE.md · AVADA_ELEMENTOS_Y_PATRONES.md · SISTEMAS_ACF.md
│   ├── RENDIMIENTO_Y_CACHE.md       (NUEVO: guía operativa de caché y Critical CSS)
│   ├── CHULETA_ALVARO.md · CHULETA_CARLOTA.md · CHULETA_CODIGO_AVADA.md
│   ├── avada-custom-css.css         (archivo maestro del CSS)
│   └── exports/
├── 04-vision-y-equipo/
│   ├── EQUIPO_Y_PROYECTOS_CLAUDE.md
│   └── INSTRUCCIONES_CUENTAS_PARA_PEGAR.md   (NUEVO: el texto de cada cuenta, separado, para copiar en claude.ai)
├── apps/
│   └── V2/
│       ├── Creators/                (todo lo de la app)
│       │   ├── index.html           (la app; se llama así también en el servidor)
│       │   ├── CHANGELOG-v2-web-nueva.md
│       │   └── sw.js · manifest.json        🔲 confirmar que están
│       └── PHP/                     (todos los snippets de Code Snippets)
│           ├── snippet-tt-creators-endpoint-central.php
│           ├── tt-actualizar-ahora.php     (botón «Actualizar podcast y vídeos»; 🔲 confirmar que está)
│           ├── tt-cache-api.php     (NUEVO: protege la API de la caché; 🔲 confirmar que está en el repositorio)
│           ├── tt-podcast-importador.php
│           ├── tt-video-importador.php
│           ├── tt-video-vistas.php          (visitas de las canciones: «más escuchadas»)
│           ├── tt-sem-tipo-automatico.php
│           ├── tt-misa-lecturas.php
│           ├── tt-salmo-del-dia.php
│           └── tt-salmo-verificar-episodios.php   (solo comprueba, no cambia nada)
│           ├── tt-medios-usos.php          (dónde se usa cada archivo de la Biblioteca)
└── historico/
    ├── 01-producto/ALCANCE_WEB_NUEVA.md
    ├── 02-metodologia/MIGRACION_CONTENIDO.md
    ├── 02-metodologia/ (propuesta, una vez aplicados: TRASPASO_ALVARO_CONECTA.md, Informe-rendimiento-Conecta-17dic2026.md, AJUSTE_INSTRUCCIONES_CUENTAS_IA.md, PROMPT_ACTUALIZAR_DOCUMENTOS.md)
    ├── 04-vision-y-equipo/ARQUITECTURA_Y_ROADMAP.md
    ├── apps/v1/                     (app antigua)
    └── (documentos retirados antes)
```

**Las dos carpetas de `apps/V2/`:**

| Carpeta | Qué va dentro |
|---|---|
| `Creators/` | La app, su changelog y sus demás archivos |
| `PHP/` | La copia de cada snippet que se pega en Code Snippets |

La copia del repositorio y el snippet activo deben ser iguales, **salvo las dos constantes de clave** del endpoint central. Subir un archivo a GitHub **no** lo cambia en la web.

🔲 La lista de `PHP/` es la que citan los documentos: comprobar que están todos. El script `tt-habla-js` va en un Code Block, no en Code Snippets: falta decidir dónde se guarda. **El selector de Conecta (v3 y v2)** también debe guardarse en el repositorio.

---

## Índice

| Documento | Para qué |
|---|---|
| `00_CORE.md` | Datos, rutas y normas de código; resumen de caché, Critical CSS y mediciones |
| `02_REF_PODCAST.md` | Podcast de la web vieja |
| `04_ENTORNO_LOCAL.md` | La copia de Local |
| `TIRITAITO_FOR_CREATORS_VERSIONS.md` | La app y su contrato con el servidor (lo mantiene el Proyecto 5). Solo existe la V2 |
| `LANZAMIENTO_WEB_NUEVA.md` | Qué pasó al lanzar y qué quedó pendiente |
| `PLAN_RENDIMIENTO_WEB.md` | Registro de la optimización: fases, resultados y lo aplazado |
| `METODOLOGIA_CONSTRUCCION.md` | Dónde vive cada pieza. 🔲 Decidir si se archiva |
| `AVADA_BASE.md` | Cómo funciona Avada aquí |
| `AVADA_ELEMENTOS_Y_PATRONES.md` | Qué elemento resuelve cada necesidad |
| `SISTEMAS_ACF.md` | Casillas y piezas de cada sistema (Novedades, Seminarios, Eventos, Conecta, Papa León…) |
| **`RENDIMIENTO_Y_CACHE.md`** | **Guía para todo el equipo: cuándo regenerar Critical CSS, purgar, actualizar Avada, medir y volver atrás** |
| Chuletas | Resumen para las cuentas de Claude |
| `EQUIPO_Y_PROYECTOS_CLAUDE.md` | Quién hace qué e instrucciones de cada cuenta |
| `INSTRUCCIONES_CUENTAS_PARA_PEGAR.md` | El texto de cada cuenta, separado, listo para pegar en claude.ai |

---

## Pendiente tras el lanzamiento

El detalle está en `LANZAMIENTO_WEB_NUEVA.md` §8 y §11, y en los «Próximos pasos» de cada documento.

| Área | Pendiente |
|---|---|
| Código | Buscar direcciones `/blog/` (ya no existen) en snippets, app y PWAs |
| Seguridad | Probar que ni la clave vieja ni una inventada entran o escriben · probar el bloqueo por IP y el PUK · contraseña de administración · protección de `/wp-admin/` · 🔲 comprobar que el servidor ve la IP real de los visitantes |
| Funcionamiento | `DISABLE_WP_CRON` ya se quitó (según Carlitos): comprobar que las tareas automáticas se ejecutan y la **primera pasada de la limpieza de archivos** (03:30). El cron de cPanel se retoma solo si el salmo o las lecturas no cambian solos tras medianoche |
| App | Probar en iPhone (instalación, selector de fecha y hora y botón de actualizar) · `.htaccess` de `/Creators/` para que `sw.js`, `index.html` y `manifest.json` no se guarden en caché (copiando antes el archivo desde cPanel) · subir a GitHub `sw.js`, `manifest.json`, `tt-actualizar-ahora.php` y las entradas v2-12 a v2-16 del changelog · actualizar las instrucciones del Proyecto 5 · definir `TT_PAPA_SLUG` si hace falta |
| Rendimiento: Critical CSS | Revisar las 18 páginas en el móvil hasta el 24 dic · **regenerar Episodio y Temporada** cuando Hno A termine su arreglo · propuesta: regenerar todo el primer lunes de cada mes y tras cada actualización · hacia el **14 de enero de 2027**, mirar los datos de usuarios reales de PageSpeed |
| Rendimiento: Avada (Álvaro) | Precarga de las letras (Yeah Papa y Poppins 400) en «Space before `</head>`» · repaso tras la 7.17 (Toggles, flechas del carrusel de novenas, visor de imágenes, Conecta, botón vídeo/audio, Elige tu santo, Habla por la palabra, título deslizante, filtros de Biblioteca, un formulario real) · imagen de fondo de la novedad de Inicio · página del episodio (saltos 0,121) |
| Rendimiento: decisiones de Carlitos | OK a la **regla 6 de Proyecto 11** (cambia `AVADA_BASE.md` §6.1) · letra de reserva para los títulos (opcional) · caché del navegador (opcional, con copia del `.htaccess`) |
| Avada (Álvaro) | Poner *Order By = Menu Order* en las Post Cards de Novedades · conectar a Avada las fotos de Conecta y la introducción de Lenguas con Fallback · comprobar si el Page Title Bar de Conecta se comparte con otras páginas |
| Limpieza | **Borrar la Options Page «Seminarios — Fechas»** (se creó por error) · borrar `dgh_*` de la Options Page de Devocional · borrar el tipo antiguo `ejercito_dia` |
| Documentación | Apuntar el nombre de la casilla de la imagen interior de las novedades y las demás casillas de «TT — Evento — Ficha» · documentar los tipos de wp-admin que no aparecen (Batallas, Batallas de la semana, Vídeos del Ejército, Lenguas, Libros) |
| Visibilidad | Vista previa en WhatsApp y Telegram · Search Console y mapa del sitio · página 404 amable |
| Servidor | Borrar `tt-salmo-verificar-episodios.php` de `public_html` |
| Web vieja | Guardar copias hasta ~23 de enero de 2027 · decidir qué audios, imágenes y PWAs rescatar · archivar el Proyecto 1 |

**Ya resuelto en la optimización:** caché y LiteSpeed · copias de imagen (quitados 9 tamaños, umbral de imagen grande de 2560 a 1920) · optimización de Avada y LiteSpeed · formularios de Avada (envío real probado el 18 dic) · Performance Wizard (decidido: no se usa).

### Investigaciones aparte (anotadas por Carlitos)

| Tema | Estado |
|---|---|
| Caché y LiteSpeed | ✅ Resuelta: LiteSpeed Cache 7.9.5 instalado y configurado (`00_CORE.md` §1.1) |
| Copias de imagen | ✅ Resuelta en parte. **Aplazado:** quitar tamaños de WordPress y regenerar miniaturas (nunca «Redimensionar imágenes existentes»); comprimir antes de subir desde la app; 4 imágenes pesadas de la galería «¿Qué hacemos?» |
| Optimización | ✅ Resuelta. Queda la revisión de enero con datos de usuarios reales |
| Límite de subida | 🔲 Cómo subir el límite de subida de WordPress, que hoy está en 30 (aclarar si son MB o segundos) |
| Carpetas de FileBird | 🔲 Usar FileBird Pro para ordenar lo que sube la app (fase 6) |
| Avada One | 🔲 Fase 6. Ojo: `avada.com` describe Avada One, que es otro producto; nuestra documentación está en `classic.avada.com` |

---

## Decisiones de producto aún abiertas

*Vienen de `ALCANCE_WEB_NUEVA.md`, que pasa a histórico. Las decide Hna C. 🔲 Alguna puede haberse resuelto al construir: confirmarlo.*

| Tema | Qué falta decidir o construir |
|---|---|
| Novedades | Contrastar el carrusel grande con un boceto y revisar su altura |
| Dios te habla | Qué se ve si hoy no se ha subido nada |
| Elige tu santo | Dónde vive |
| Seminarios | Panel «Más información» con 2 vídeos, página con todos los vídeos y rediseño de carteles. Qué hacer con las dos listas de fechas (ficha y eventos) |
| Ejército de Intercesores | Estudio de la página; si se mantiene la «Canción del Ejército» |
| Oraciones | Una entrada por tipo o plantilla única |
| Biblioteca | Registrar cómo se cargan los libros; qué pasa con la app antigua de libros |
| Próximos eventos | Si las tarjetas llevan texto. Autor de los eventos creados desde la app |
| Zonas nuevas de la app | **Papa León ya está resuelto y publicado** (entrada de `hombres_de_dios`, tarjeta propia, v2-15). Quedan **otras zonas**: tipo de contenido y quién las edita |
| Criterio general | Cuándo una sección es una página y cuándo varias entradas |

**Principio que se mantiene:** cada pieza puede tener su estilo, pero dentro de una sección la forma de presentarlo es la misma.

---

## Pendientes técnicos anteriores al lanzamiento

🔲 Sin confirmar si siguen abiertos:
- CSS maestro: variables con un solo guion, selector de Conecta fuera del archivo (guardar la v3 y la v2 en el repositorio) y que el archivo y lo pegado en Avada sean iguales (`AVADA_BASE.md` §6.3).
- Tipografía: variables con nombre en español (`AVADA_BASE.md` §5.7).
- Aviso del importador de música «iba a retirar 22 de 64 fichas».
- Audio del Salmo en iPhone y Safari.
- Subidas sin tope de tamaño y peticiones sin límite (el control de tipos y el límite de intentos ya están: `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.1).

---

## Cómo empezar, según quién seas

| Si eres | Lee |
|---|---|
| Nuevo en el equipo | Este README y `EQUIPO_Y_PROYECTOS_CLAUDE.md` |
| Editor o Hna MF | Solo la sección 1 de `RENDIMIENTO_Y_CACHE.md`: publicar textos, audios y contenido del día no cambia nada; fotos de 1920 píxeles como máximo y vídeos ligeros |
| Hno A, construir o corregir | `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md` y `RENDIMIENTO_Y_CACHE.md` |
| Hno A, la app | `TIRITAITO_FOR_CREATORS_VERSIONS.md` |
| Hna C | La tabla de decisiones abiertas y `CHULETA_CARLOTA.md` |
| Carlitos | `LANZAMIENTO_WEB_NUEVA.md` §8 y §11 y la tabla de pendientes de arriba |

---

## Próximos pasos y preguntas abiertas

**Próximos pasos:** subir a GitHub los documentos y el changelog actualizados (incluidas las entradas v2-12 a v2-15); repegar las instrucciones de **todas** las cuentas de Claude en claude.ai y pulsar «Sync now»; revisar las chuletas; guardar `RENDIMIENTO_Y_CACHE.md`, `tt-cache-api.php` y el selector de Conecta; tocar las frases de `LANZAMIENTO_WEB_NUEVA.md` §4.8 y §4.10 y de `AVADA_BASE.md` §6.4 que aún dan por hecho que LiteSpeed Cache no está instalado o que Critical CSS va «tras una semana estable».

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Se archiva `METODOLOGIA_CONSTRUCCION.md`? |
| 2 | ¿En qué carpeta vive `PLAN_RENDIMIENTO_WEB.md`? |
| 3 | ¿Se aprueba la regla 6 de Proyecto 11 (CSS que oculta o reserva espacio, dentro del Code Block)? |
| 4 | ¿Está `tt-cache-api.php` ya en `apps/V2/PHP/`? |
| 5 | ¿La app vive en `/Creators/` o en `/creators/`? |

---

*Para la mayor gloria de Dios · tiritaito.com*
