# tiritaito-docs
**Documentación de Tiritaito.com**

*Ad maiorem Dei gloriam et Mariae Virginis honorem*
*Actualizado el 9 de diciembre de 2026: **la web nueva está publicada.** Empieza una fase distinta: cuidar lo que hay y completar lo que falta.*

---

## Qué ha cambiado

- La web nueva está en `www.tiritaito.com`. La web vieja se retiró del servidor; quedan copias.
- Tiritaito for Creators está en `https://www.tiritaito.com/Creators/`. La V1 ya no existe.
- `OPERACION_WEB.md` se descartó: por ahora no se usa.
- No se ha decidido usar Local como sitio de pruebas.

**Reglas del repositorio:** se edita el documento que existe (sin copias `_v2` o `_final`); lo sustituido se mueve a `historico/` con `git mv` y se actualiza este README en el mismo cambio. Nunca se escriben contraseñas ni claves.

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
│       │   ├── tiritaito-creators-v2-01.html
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

La copia del repositorio y el snippet activo en la web deben ser iguales. Subir un archivo a GitHub **no** lo cambia en la web.

🔲 La lista de `PHP/` es la que citan los documentos: comprobar que están todos. El script `tt-habla-js` va en un Code Block, no en Code Snippets: falta decidir dónde se guarda.

---

## Índice

| Documento | Para qué |
|---|---|
| `00_CORE.md` | Datos, rutas y normas de código. |
| `02_REF_PODCAST.md` | Podcast de la web vieja |
| `04_ENTORNO_LOCAL.md` | La copia de Local |
| `TIRITAITO_FOR_CREATORS_VERSIONS.md` | La app (lo mantiene el Proyecto 5). Solo existe la V2 |
| `LANZAMIENTO_WEB_NUEVA.md` | Qué pasó al lanzar y qué quedó pendiente |
| `METODOLOGIA_CONSTRUCCION.md` | Dónde vive cada pieza. 🔲 Decidir si se archiva |
| `AVADA_BASE.md` | Cómo funciona Avada aquí |
| `AVADA_ELEMENTOS_Y_PATRONES.md` | Qué elemento resuelve cada necesidad |
| `SISTEMAS_ACF.md` | Casillas y piezas de cada sistema |
| Chuletas | Resumen para las cuentas de Claude |
| `EQUIPO_Y_PROYECTOS_CLAUDE.md` | Quién hace qué e instrucciones de cada cuenta |

---

## Pendiente tras el lanzamiento

El detalle está en `LANZAMIENTO_WEB_NUEVA.md` §8 y §11.

| Área | Pendiente |
|---|---|
| Código | Buscar direcciones `/blog/` (ya no existen) en snippets, app y PWAs |
| Seguridad | Probar que ni la clave vieja ni una inventada entran o escriben · contraseña de administración · protección de `/wp-admin/` |
| Funcionamiento | Primera noche de tareas automáticas · `DISABLE_WP_CRON` borrado · exclusiones de LiteSpeed |
| App | Probar en iPhone · caché y `noindex` de `/Creators/` |
| Visibilidad | Vista previa en WhatsApp y Telegram · Search Console y mapa del sitio · página 404 amable |
| Rendimiento | PageSpeed de referencia · tras una semana estable, Performance Wizard y Critical CSS |
| Servidor | Borrar `tt-salmo-verificar-episodios.php` de `public_html` |
| Web vieja | Guardar copias hasta ~23 de enero de 2027 · decidir qué audios, imágenes y PWAs rescatar · archivar el Proyecto 1 |

---

## Decisiones de producto aún abiertas

*Vienen de `ALCANCE_WEB_NUEVA.md`, que pasa a histórico. Las decide Hna C. 🔲 Alguna puede haberse resuelto al construir: confirmarlo.*

| Tema | Qué falta decidir o construir |
|---|---|
| Novedades | Contrastar el carrusel grande con un boceto y revisar su altura |
| Dios te habla | Qué se ve si hoy no se ha subido nada |
| Elige tu santo | Dónde vive |
| Seminarios | Panel «Más información» con 2 vídeos, página con todos los vídeos y rediseño de carteles |
| Ejército de Intercesores | Estudio de la página; si se mantiene la «Canción del Ejército» |
| Oraciones | Una entrada por tipo o plantilla única |
| Biblioteca | Registrar cómo se cargan los libros; qué pasa con la app antigua de libros |
| Próximos eventos | Si las tarjetas llevan texto |
| Criterio general | Cuándo una sección es una página y cuándo varias entradas |

**Principio que se mantiene:** cada pieza puede tener su estilo, pero dentro de una sección la forma de presentarlo es la misma.

---

## Pendientes técnicos anteriores al lanzamiento

🔲 Sin confirmar si siguen abiertos:
- CSS maestro: variables con un solo guion, selector de Conecta fuera del archivo y que el archivo y lo pegado en Avada sean iguales (`AVADA_BASE.md` §6.3).
- Tipografía: variables con nombre en español (`AVADA_BASE.md` §5.7).
- Aviso del importador de música «iba a retirar 22 de 64 fichas».
- Audio del Salmo en iPhone y Safari.
- Endpoint sin límite de peticiones ni control de archivos subidos (`TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.1).

---

## Cómo empezar, según quién seas

| Si eres | Lee |
|---|---|
| Nuevo en el equipo | Este README y `EQUIPO_Y_PROYECTOS_CLAUDE.md` |
| Hno A, construir o corregir | `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md` |
| Hno A, la app | `TIRITAITO_FOR_CREATORS_VERSIONS.md` |
| Hna C | La tabla de decisiones abiertas y `CHULETA_CARLOTA.md` |
| Carlitos | `LANZAMIENTO_WEB_NUEVA.md` §8 y §11 |

---

## Próximos pasos y preguntas abiertas

**Próximos pasos:** buscar direcciones `/blog/` en el código; repegar las instrucciones en claude.ai y pulsar «Sync now»; revisar las chuletas.

**Preguntas abiertas:** ¿se archiva `METODOLOGIA_CONSTRUCCION.md`?

---

*Para la mayor gloria de Dios · tiritaito.com*
