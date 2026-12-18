# tiritaito-docs
**Documentación de Tiritaito.com**

*Ad maiorem Dei gloriam et Mariae Virginis honorem*
*Actualizado el 18 de diciembre de 2026: la web está publicada y **la app Creators está en la v2-15** (Eventos, Seminarios, Conecta, orden de novedades y límite de intentos). Fase: cuidar lo que hay y completar lo que falta.*

---

## Qué ha cambiado

- La web nueva está en `www.tiritaito.com`. La web vieja se retiró del servidor; quedan copias.
- **Tiritaito for Creators** está en `https://www.tiritaito.com/Creators/`, versión **v2-15**. Ya no es una lista de pestañas: tiene una pantalla de inicio por secciones (Conecta cada día, Portada, Seminarios, Eventos, Papa León), Biblioteca y Ayuda. La V1 ya no existe.
- La app ya gestiona **Eventos** (The Events Calendar), las **fichas de Seminarios**, la **parte duradera de Conecta** (fotos e introducción de Lenguas) y el **orden de las novedades**.
- El servidor limita los intentos con clave incorrecta (por IP) y ofrece un **código de desbloqueo (PUK)**. Los archivos que sube la app se **retiran solos** de la Biblioteca al sustituirse (48 h los diarios, 7 días los permanentes).
- `OPERACION_WEB.md` se descartó: por ahora no se usa.
- No se ha decidido usar Local como sitio de pruebas.

**Reglas del repositorio:** se edita el documento que existe (sin copias `_v2` o `_final`); lo sustituido se mueve a `historico/` con `git mv` y se actualiza este README en el mismo cambio. **Nunca se escriben contraseñas ni claves.** El PHP del repositorio lleva valores de relleno en las dos constantes de clave; los reales solo existen en el snippet activo.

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
│   └── investigaciones/
├── 03-guias-practicas/
│   ├── AVADA_BASE.md · AVADA_ELEMENTOS_Y_PATRONES.md · SISTEMAS_ACF.md
│   ├── CHULETA_ALVARO.md · CHULETA_CARLOTA.md · CHULETA_CODIGO_AVADA.md
│   ├── avada-custom-css.css         (archivo maestro del CSS)
│   └── exports/
├── 04-vision-y-equipo/
│   └── EQUIPO_Y_PROYECTOS_CLAUDE.md
├── apps/
│   └── V2/
│       ├── Creators/                (todo lo de la app)
│       │   ├── index.html           (la app; se llama así también en el servidor)
│       │   ├── CHANGELOG-v2-web-nueva.md
│       │   └── sw.js · manifest.json        🔲 confirmar que están
│       └── PHP/                     (todos los snippets de Code Snippets)
│           ├── snippet-tt-creators-endpoint-central.php
│           ├── tt-podcast-importador.php
│           ├── tt-video-importador.php
│           ├── tt-sem-tipo-automatico.php
│           ├── tt-misa-lecturas.php
│           ├── tt-salmo-del-dia.php
│           └── tt-salmo-verificar-episodios.php   (solo comprueba, no cambia nada)
└── historico/
    ├── 01-producto/ALCANCE_WEB_NUEVA.md
    ├── 02-metodologia/MIGRACION_CONTENIDO.md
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

🔲 La lista de `PHP/` es la que citan los documentos: comprobar que están todos. El script `tt-habla-js` va en un Code Block, no en Code Snippets: falta decidir dónde se guarda.

---

## Índice

| Documento | Para qué |
|---|---|
| `00_CORE.md` | Datos, rutas y normas de código. |
| `02_REF_PODCAST.md` | Podcast de la web vieja |
| `04_ENTORNO_LOCAL.md` | La copia de Local |
| `TIRITAITO_FOR_CREATORS_VERSIONS.md` | La app y su contrato con el servidor (lo mantiene el Proyecto 5). Solo existe la V2 |
| `LANZAMIENTO_WEB_NUEVA.md` | Qué pasó al lanzar y qué quedó pendiente |
| `METODOLOGIA_CONSTRUCCION.md` | Dónde vive cada pieza. 🔲 Decidir si se archiva |
| `AVADA_BASE.md` | Cómo funciona Avada aquí |
| `AVADA_ELEMENTOS_Y_PATRONES.md` | Qué elemento resuelve cada necesidad |
| `SISTEMAS_ACF.md` | Casillas y piezas de cada sistema (Novedades, Seminarios, Eventos, Conecta…) |
| Chuletas | Resumen para las cuentas de Claude |
| `EQUIPO_Y_PROYECTOS_CLAUDE.md` | Quién hace qué e instrucciones de cada cuenta |

---

## Pendiente tras el lanzamiento

El detalle está en `LANZAMIENTO_WEB_NUEVA.md` §8 y §11, y en los «Próximos pasos» de cada documento.

| Área | Pendiente |
|---|---|
| Código | Buscar direcciones `/blog/` (ya no existen) en snippets, app y PWAs |
| Seguridad | Probar que ni la clave vieja ni una inventada entran o escriben · probar el bloqueo por IP y el PUK · contraseña de administración · protección de `/wp-admin/` · 🔲 comprobar que el servidor ve la IP real de los visitantes |
| Funcionamiento | `DISABLE_WP_CRON` ya se quitó (según Carlitos): comprobar la primera noche de tareas automáticas y la **primera pasada de la limpieza de archivos** (03:30) |
| App | Probar en iPhone (instalación y selector de fecha y hora) · caché y `.htaccess` de `/Creators/` · subir a GitHub `sw.js`, `manifest.json` y las entradas v2-12, v2-13 y v2-14 del changelog · actualizar las instrucciones del Proyecto 5 |
| Avada (Álvaro) | Poner *Order By = Menu Order* en las Post Cards de Novedades · conectar a Avada las fotos de Conecta y la introducción de Lenguas con Fallback · comprobar si el Page Title Bar de Conecta se comparte con otras páginas |
| Limpieza | **Borrar la Options Page «Seminarios — Fechas»** (se creó por error) · borrar `dgh_*` de la Options Page de Devocional · borrar el tipo antiguo `ejercito_dia` |
| Documentación | Apuntar el nombre de la casilla de la imagen interior de las novedades y las demás casillas de «TT — Evento — Ficha» · documentar los tipos de wp-admin que no aparecen (Batallas, Batallas de la semana, Vídeos del Ejército, Lenguas, Libros) |
| Visibilidad | Vista previa en WhatsApp y Telegram · Search Console y mapa del sitio · página 404 amable |
| Rendimiento | PageSpeed de referencia · tras una semana estable, Performance Wizard y Critical CSS |
| Servidor | Borrar `tt-salmo-verificar-episodios.php` de `public_html` |
| Web vieja | Guardar copias hasta ~23 de enero de 2027 · decidir qué audios, imágenes y PWAs rescatar · archivar el Proyecto 1 |

### Investigaciones aparte (anotadas por Carlitos, no se resuelven en las tareas de arriba)

| Tema | Qué se quiere saber |
|---|---|
| Caché y LiteSpeed | El plugin LiteSpeed Cache **no está instalado**. Qué caché hay de verdad y cuál conviene |
| Copias de imagen | Las copias de cada imagen que hacen WordPress y Avada, y su efecto en el espacio |
| Optimización | Configuración de Avada y LiteSpeed para optimizar la web |
| Límite de subida | Cómo subir el límite de subida de WordPress, que hoy está en 30 (aclarar si son MB o segundos) |
| Carpetas de FileBird | Usar FileBird Pro para ordenar lo que sube la app (se estudia junto a la optimización) |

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
| Zonas nuevas de la app | Papa León ya está decidido (entrada de hombres_de_dios, tarjeta propia, v2-15 en preparación). Quedan **otras zonas**: tipo de contenido y quién las edita |
| Criterio general | Cuándo una sección es una página y cuándo varias entradas |

**Principio que se mantiene:** cada pieza puede tener su estilo, pero dentro de una sección la forma de presentarlo es la misma.

---

## Pendientes técnicos anteriores al lanzamiento

🔲 Sin confirmar si siguen abiertos:
- CSS maestro: variables con un solo guion, selector de Conecta fuera del archivo y que el archivo y lo pegado en Avada sean iguales (`AVADA_BASE.md` §6.3).
- Tipografía: variables con nombre en español (`AVADA_BASE.md` §5.7).
- Aviso del importador de música «iba a retirar 22 de 64 fichas».
- Audio del Salmo en iPhone y Safari.
- Subidas sin tope de tamaño y peticiones sin límite (el control de tipos y el límite de intentos ya están: `TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.1).

---

## Cómo empezar, según quién seas

| Si eres | Lee |
|---|---|
| Nuevo en el equipo | Este README y `EQUIPO_Y_PROYECTOS_CLAUDE.md` |
| Hno A, construir o corregir | `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md` |
| Hno A, la app | `TIRITAITO_FOR_CREATORS_VERSIONS.md` |
| Hna C | La tabla de decisiones abiertas y `CHULETA_CARLOTA.md` |
| Carlitos | `LANZAMIENTO_WEB_NUEVA.md` §8 y §11 y la tabla de pendientes de arriba |

---

## Próximos pasos y preguntas abiertas

**Próximos pasos:** subir a GitHub los documentos y el changelog actualizados; repegar las instrucciones del Proyecto 5 en claude.ai y pulsar «Sync now»; revisar las chuletas; tocar las pocas frases de `LANZAMIENTO_WEB_NUEVA.md` §4.8 y §4.10 y de `AVADA_BASE.md` §6.4 que aún dan por hecho que LiteSpeed Cache está instalado.

**Preguntas abiertas:** ¿se archiva `METODOLOGIA_CONSTRUCCION.md`?

---

*Para la mayor gloria de Dios · tiritaito.com*
