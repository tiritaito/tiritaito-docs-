# TIRITAITO.COM — Lanzamiento de la Web Nueva (Local → Raiola)
**Plan oficial: cómo se pasa la web nueva de Local a producción en una sola jornada, con qué decisiones, qué comprobar antes, el día D, la vuelta atrás y lo que se vigila después**
*Documento oficial nuevo · versión 1 · 1 de diciembre de 2026 · Recoge toda la investigación de `02-metodologia/investigaciones/INVESTIGACION_MIGRACION_LANZAMIENTO.md` (20 nov, revisada con búsqueda web; plan cerrado el 26 nov) y las respuestas de Carlitos · **Borrador pendiente de aprobación de Carlitos***
*Desde el 2 de diciembre de 2026 absorbe también la decisión de contenido de `MIGRACION_CONTENIDO.md` (Sección 4.15), que desaparece como documento.*
*Carpeta: `02-metodologia/`. El informe de investigación se queda en `investigaciones/` como constancia de cómo se llegó a las decisiones; **este documento es el que se edita y se sigue.***

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

Ábrelo cuando prepares el lanzamiento, el día D y los días siguientes. Es el único sitio donde vive el plan completo.

| Si necesitas… | Abre… |
|---|---|
| **El plan del lanzamiento, sus decisiones y su checklist** | **Este documento** |
| Qué contenido de la web vieja se migra | Este documento, Sección 4.15 |
| URLs, constantes y diferencias Local / producción | `04_ENTORNO_LOCAL.md` |
| Licencia de Avada, Code Blocks, caché y LiteSpeed (lo que toca a Avada) | `AVADA_BASE.md` §6 y §7 |
| Casillas, importadores y tareas programadas de cada sistema | `SISTEMAS_ACF.md` (§8 recoge lo que cruza sistemas antes de lanzar) |
| Quién es quién y cómo se actualizan las cuentas de Claude después | `EQUIPO_Y_PROYECTOS_CLAUDE.md` |

**Leyenda de estados:** ✅ confirmado (repositorio, fuente oficial consultada o cierto por construcción) · ⚠️ inferido de conocimiento general, sin comprobar · 🔲 sin comprobar o depende de un dato que falta · ❌ descartado.
**Prioridad:** 🟥 puede romper el lanzamiento o dejar la web caída, vacía o inaccesible · 🟨 se nota pero se arregla · ⬜ opcional.

**Glosario mínimo** (cada término, una vez):

| Término | En una frase |
|---|---|
| Producción | La web pública real (`www.tiritaito.com`) |
| Staging (ensayo) | Copia de la web nueva en un subdominio privado (`staging.tiritaito.com`) para ensayar sin tocar la web real |
| Search-replace | Cambiar en toda la base de datos una dirección por otra (`tiritaito-real.local` → `www.tiritaito.com`) |
| Base64 | Forma de escribir texto con otros caracteres; Avada guarda así el contenido de los Code Blocks |
| 301 | Redirección permanente: avisa a Google y a los navegadores de que una dirección vieja ahora vive en otra |
| WP-CLI | Herramienta de línea de comandos de WordPress; solo sirve si el hosting da acceso por SSH |
| WP-Cron | Reloj interno de WordPress; se despierta cuando alguien visita la web |
| Cron real | Tarea programada del servidor que llama al reloj de WordPress a su hora, sin depender de visitas |
| JetBackup | Sistema de copias de seguridad de Raiola (dentro del servidor) |
| Rollback (vuelta atrás) | Dejar la web como estaba antes del lanzamiento |
| Jornada única | Ensayo y lanzamiento el mismo día; si el ensayo sale bien, se pasa a oficial ese día |

---

## 1. El plan en una página

**Por qué una jornada única:** el disco de Raiola (30 GB) está casi lleno con otras cosas que no se pueden sacar y la web vieja ocupa unos 11-12 GB. **No caben dos webs a la vez.** No se amplía el disco (decisión de Carlitos) y se aceptan las horas de caída. Por eso el *swap* (dejar la vieja y montar la nueva al lado) queda descartado.

**La idea:** un solo día elegido por el equipo (un sábado, por ejemplo). Se retira la web vieja del servidor **con copias fuera**, se ensaya en `staging.tiritaito.com` y, **si el ensayo sale bien, se pasa a oficial ese mismo día**. Si sale mal, se restaura la web vieja y se elige otro día. El dominio es el mismo en todo momento: **no hay cambio de DNS** ni propagación que esperar (✅).

```
ANTES (la web vieja sigue abierta)
  Local preparado y auditado ──► dos SQL (staging. y www.) + wp-content empaquetado
  Copias de la web vieja descargadas y comprobadas en Local · rastreo Screaming Frog
  cPanel: subdominio staging. con contraseña · bases de datos · PHP · espacio medido

DÍA D
  A. RETIRADA   mantenimiento en la raíz → copia fresca → la web vieja sale del servidor
  B. ENSAYO     web nueva en staging.tiritaito.com → importar SQL → pruebas → tiempos
        │
   PUNTO DE DECISIÓN (hora límite)
        │ GO                                   │ NO-GO
  C. PROMOCIÓN                           R. VUELTA ATRÁS
     staging → raíz · SQL de www.           borrar staging → restaurar la vieja
     token · clave · 301 · pruebas          (JetBackup o copia propia) → reabrir
     fin del mantenimiento                  → corregir y elegir otro día
        ▼
DESPUÉS: vigilar primer día y noche · V1 retirada · copias de la vieja 45 días
```

| Cuándo | Qué pasa | Quién |
|---|---|---|
| **Antes (sin caída)** | Local preparado y auditado; dos SQL generados; copias de la web vieja descargadas y comprobadas en Local; rastreo con Screaming Frog; cPanel preparado; claves y tokens; tabla de 301; avisos a los editores | Álvaro (Local), Carlitos (cPanel y copias), Carlota (avisos) |
| **Día D, fase A — Retirada** | Mantenimiento en la raíz, copia fresca, la web vieja sale del servidor | Carlitos |
| **Día D, fase B — Ensayo** | La web nueva se sube a `staging.`, se importa el SQL y se prueba todo | Carlitos y Álvaro |
| **Punto de decisión** | A la hora límite: GO o NO-GO | Carlitos |
| **Día D, fase C — Promoción (si GO)** | La web nueva pasa a la raíz con su base de datos de producción; token, clave y 301; fin del mantenimiento | Carlitos y Álvaro |
| **Día D, fase R — Vuelta atrás (si NO-GO)** | Se borra `staging.`, se restaura la web vieja y se reabre | Carlitos |
| **Después** | Vigilar el primer día y la primera noche; copias de la vieja guardadas 45 días | Equipo |

**Riesgos que se aceptan, dichos claros:**
1. **Hay horas con la web pública en mantenimiento** (toda la jornada).
2. **La promoción (de `staging.` a `www.`) no se ensaya aparte.** Se reduce usando el mismo procedimiento con otra dirección y una lista de pruebas rápidas.
3. **El reloj** (tareas de las 00:05, 04:30 y 05:15) solo se verá bien la primera noche tras el lanzamiento.
4. **Después del lanzamiento, volver atrás es restaurar la web vieja** y se pierde lo escrito en la nueva; solo es razonable dentro de las primeras 48 horas.

---

## 2. Datos de partida (respuestas de Carlitos, noviembre 2026)

| Dato | Respuesta | Consecuencia |
|---|---|---|
| Qué hay en la raíz | Solo una redirección automática a `/blog`; las dos direcciones de *Ajustes → Generales* son `https://www.tiritaito.com/blog` ✅ | No hay nada que perder en la raíz: la web nueva puede ir en la raíz |
| Plan de Raiola | SSD Pro 1.0 (🔲 confirmar en el área de clientes). Prefiere mirar todo en cPanel antes de preguntar a soporte | Lista única de la Sección 10 |
| Versiones | WordPress 7.1.5; Avada **7.16.4** (también en Local); plugins actualizados; PHP por mirar | `AVADA_BASE.md` §7 |
| Peso de la web vieja | 11-12 GB (es el total de la web, no solo la base de datos); disco de 30 GB casi lleno con otras cosas | No caben dos webs: razón del plan cerrado |
| Search Console | No hay ninguna propiedad registrada | No hay histórico de páginas que posicionan |
| Enlaces antiguos repartidos | No importan | Se descartan los 301 «por si acaso» |
| Prefijo de tablas | No lo sabe | **No hace falta**: la base de datos nueva se crea al importar el SQL de Local y usa su prefijo |

---

## 3. Decisiones tomadas

| # | Decisión | Estado |
|---|---|---|
| D1 | **Raíz o `/blog/`:** la web nueva va en la **raíz** (Local = producción para siempre). Cuesta 301 de todo `/blog/…` que siga existiendo, cambiar `WP_BASE` (la app V2 nunca ha usado producción) y la exclusión de caché a `/wp-json/tiritaito/`. Se confirma al mirar la redirección de la raíz (Sección 10, fila 1) | ✅ propuesta firme; 🔲 confirmar la redirección |
| D2 | **Cómo se hace el cambio:** retirada y restauración (no *swap*) | ✅ |
| D3 | **Prefijos de URL de los tipos propios:** aprobada la propuesta del nombre del tipo en singular y sin tildes (`/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`); aplicar **antes** de lanzar y guardar los enlaces permanentes (`SISTEMAS_ACF.md` §8). Después, cambiarlos obliga a 301 de por vida | ✅ |
| D4 | **Prefijos de taxonomías:** `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/` (con guion, en vez de `/categoria_musica/`) | ✅ |
| D5 | **Episodios y temporadas indexables** por defecto; las fichas de vídeo siguen `noindex`. Se revisa tras unas semanas de Search Console | ✅ |
| D6 | **Token y PIN:** token de escritura **nuevo**; **PIN sin cambios** (es una barrera de pantalla, no seguridad real: la protección real es el token); token de lectura **sin renovar** (los datos que da son públicos y renovarlo no añade seguridad) | ✅ |
| D7 | **Congelación de contenido:** toda la jornada, con los editores avisados con antelación | ✅ |
| D8 | **Periodo de seguridad de la web vieja:** 45 días con la copia fuera del servidor (copia propia en dos sitios más JetBackup mientras exista); el Proyecto 1 se archiva o elimina con ella | ✅ |
| D9 | **Medios de la web vieja:** no se migra su biblioteca (asunción heredada de la decisión de contenido de julio 2026, Sección 4.15; sin confirmar); al salir del servidor dejan de estar disponibles | ⚠️ |
| D10 | **Qué significa «listo»:** lanzar cuando se cumplan los requisitos de la Sección 5, sin fecha obligatoria | ✅ criterio propuesto |
| D11 | **Search Console:** crearla **después** de lanzar, con el archivo HTML | ✅ |
| D12 | **¿Subir de plan a uno con SSH (Hosting Elástico)?** No por ahora: con el método A (SQL ya preparado desde Local) no hace falta SSH. Reconsiderar solo si importar por phpMyAdmin resulta inviable | ✅ |
| D13 | **Disco:** no se amplía; se aceptan las horas de caída | ✅ |
| D14 | **Ensayo y lanzamiento en la misma jornada**, el día que elija el equipo | ✅ |

---

## 4. Hallazgos técnicos por punto

### 4.1 Método para llevar WordPress de Local a Raiola — 🟥

| Método | Cómo es | Veredicto |
|---|---|---|
| **A. Exportar de Local y restaurar a mano** | `wp-content` por Administrador de archivos/SFTP + base de datos importada por phpMyAdmin (✅ guía de Local). Repetible igual en ensayo y día D; no deja plugins instalados | ✅ **Elegido** |
| B. Plugin de migración (All-in-One, Duplicator, WPvivid…) | Asistente de empaquetado y restauración; límites de subida y de tiempo; el gratuito de All-in-One tenía un tope de unos 300 MB (⚠️ cifra a verificar); **no decodifica Base64**; deja un plugin más | ⚠️ De reserva |
| C. WP-CLI por SSH | Lo más rápido, pero Raiola no da SSH en hosting compartido tradicional (✅ su blog); sí en Hosting Elástico | ❌ en tu plan |
| D. «Local Connect» | Solo conecta con Flywheel y WP Engine (✅ localwp.com) | ❌ no sirve para Raiola |

**Truco que evita hacer el search-replace en el servidor:** desde Local («Open Site Shell» trae WP-CLI) se ejecuta el search-replace con la opción de **exportar a un archivo SQL** (✅ manual de WP-CLI: escribe el resultado sin modificar la base de datos de Local). Salen **dos SQL** que ya llevan las direcciones de destino (uno para `staging.tiritaito.com` y otro para `www.tiritaito.com`) y solo hay que importarlos por phpMyAdmin. Límite: el tamaño de importación depende de `upload_max_filesize` y `post_max_size`, que se suben en «Seleccionar versión PHP» de cPanel (✅ ayuda de Raiola); si el SQL fuera demasiado grande, comprimirlo o pedir a soporte que lo importen (⚠️). Herramientas útiles de WP-CLI: `--dry-run`, `--export`, `--skip-columns=guid`, `--precise` (✅).

**Qué NO copiar de Local (⚠️, norma general):** `wp-config.php` (credenciales de cada sitio), el `.htaccess` de producción, archivos de caché del servidor (`advanced-cache.php`, `object-cache.php`, restos de `debug.log`) y todo lo exclusivo de Local.

🔲 **Idea abierta:** si la web vieja está instalada con Installatron (que según Raiola gestiona copias y entornos), se podría clonar a un subdominio antes del día D como copia viva extra. Por confirmar con su soporte.

### 4.2 Copias y qué se pierde al retirar la web vieja — 🟥

**Copias obligatorias antes del día D:** (1) comprobar en JetBackup que hay una copia reciente; (2) copia propia de archivos y base de datos **descargada en dos sitios** (Local y un pendrive o disco externo); (3) **abrirla en Local**: es lo que demuestra que se puede restaurar; (4) **cronometrar la descarga**: estima cuánto tardaría subirla de nuevo. JetBackup restaura dentro del servidor, pero no restaura los usuarios de la base de datos y toda restauración sobrescribe (⚠️); para restaurar hay que haber borrado antes `staging.` para que quepa.

**Qué se pierde al retirarla y se anota antes (⚠️):** lista de usuarios y roles (los 4 editores y `makecom`); ajustes de LiteSpeed Cache (se exportan desde el propio plugin); ajustes de Limit Login Attempts y de WPMobile.app; versiones de WordPress, Avada y PHP; el contenido del día del Devocional. El prefijo de tablas de producción puede no ser `wp_`, pero no importa: la base de datos nueva usa el del SQL de Local.

### 4.3 Plugins: qué se queda y qué se va — 🟨

*(ACF Pro no está en producción: la web nueva lo trae, incluido con la licencia de Avada.)*

| Plugin | Propuesta | Por qué |
|---|---|---|
| Avada Builder y Avada Core | Se quedan | Imprescindibles; ambos en 7.16.4 ✅ |
| ACF Pro | Entra | La web nueva depende de él |
| Code Snippets | Se queda | Importadores, endpoint central, Misa y Salmo |
| LiteSpeed Cache | Se queda | Los ajustes se afinan después del lanzamiento |
| Limit Login Attempts Reloaded | Se queda | Protege la entrada al panel |
| WPMobile.app | Se queda; se activa **solo** al cambiar de web | Licencia por sitio; **no activar en el ensayo** (pregunta de licencia sin contestar) |
| **Adapta RGPD** | **Decidir** | Es el aviso de cookies de la web vieja; la web nueva no tiene ninguno. No soy abogado, pero con vídeos de YouTube y estadísticas conviene que lo valore quien lleve lo legal antes de lanzar |
| Administrador de archivos WP | Fuera | cPanel ya trae el suyo; este tipo de plugin es puerta de entrada frecuente de ataques (⚠️) |
| Broken Links AIOSEO | Fuera | Consume recursos; Screaming Frog ya hace esa comprobación |
| Jetpack | **Decidir según el uso real** | Activos: Estadísticas, Formularios, Newsletter, Blaze, Jetpack AI, Protección contra fuerza bruta, Registro de actividad, CDN de recursos, Verificación de sitio, Bloques, API JSON y Avisos. Carlitos quiere usarlo para estadísticas. Si se queda: reconectarlo (la conexión se pierde) y apagar lo que no se use, sobre todo el CDN de recursos (puede chocar con LiteSpeed y Avada), Blaze, AI, API JSON y Protección (ya lo hace Limit Login). Antes de decidir: mirar si Newsletter tiene suscriptores, si Formularios guarda mensajes (no viajan al retirar la web vieja) y qué hay en Verificación de sitio |

### 4.4 Base64 y el cambio de dominio — 🟥

**Veredicto: la hipótesis es correcta (✅ documentación de Avada y de WP-CLI).** Avada guarda el contenido de los Code Blocks en Base64 y lo decodifica al pintar; en Base64 el texto `tiritaito-real.local` no aparece escrito tal cual, así que un search-replace **no puede** tocar el interior de un Code Block. Solo importa **si algún Code Block lleva una dirección absoluta de Local dentro** (🔲 se mide en minutos).

- Lo que **sí** se arregla solo: las opciones de Avada (`fusion_options`), el Custom CSS y los datos de ACF están serializados y WP-CLI los maneja (✅).
- Lo que **no** se arregla solo: direcciones con barras escapadas (`https:\/\/…`, hay que repetir el replace con esa variante), mezcla `http`/`https` (cubrir ambas), archivos de estilo generados por Avada (regenerarlos), y **claves** de arrays serializados (el replace recorre valores, no claves; propuesta abierta en WP-CLI). Poco probable aquí; se detecta buscando el dominio de Local después.
- «Code Block Encoding» debe estar activado para que el elemento funcione (✅ documentación de Avada). El ajuste se llama «Disable Code Block Encoding» y debe estar **sin marcar**; ⚠️ el export del 14 nov lo tenía marcado: comprobarlo en Local antes de migrar (`AVADA_BASE.md` §7.3).

**Qué hacer:** (1) auditoría en Local (Álvaro, ~15 min, o el script `audit-code-blocks.php`, de solo lectura): abrir cada página, Layout, Off-Canvas y molde con un Code Block y mirar si lleva `tiritaito-real.local`, `tiritaito.local`, `localhost` u otra dirección absoluta; (2) si hay alguno, corregirlo **en origen** (la dirección se toma de la página o de WordPress; si requiere código nuevo, circuito de siempre); (3) si no hay ninguno, anotarlo como regla («los Code Blocks no llevan dominios absolutos»); (4) tras migrar, repetir la búsqueda del dominio de Local en la base de datos de destino: **cero coincidencias**, en texto y con barras. El CSS maestro lleva además rutas con el dominio de Local en las imágenes de Tabs de Conecta (`AVADA_BASE.md` §6.3): el replace las cubre, pero conviene limpiarlas en origen.

### 4.5 Raíz o `/blog/` — 🟥 (decidido: raíz)

| | A. Se queda en `/blog/` | **B. Raíz (elegida)** |
|---|---|---|
| Local ≠ producción | Se queda la diferencia para siempre | Desaparece |
| Enlaces escritos como `/algo` | 🟥 Se rompen (en Local no existe `/blog/`) | No se rompen |
| 301 | Solo los que cambian | Todo `/blog/…` que siga existiendo |
| `WP_BASE` y exclusión de caché | Sin cambios | Pasan a `…/wp-json` y `/wp-json/tiritaito/` |
| Riesgo | Bajo para SEO; medio por enlaces `/…` | Medio por los 301 y por tocar la raíz |

La raíz es solo una redirección, Search Console no tiene datos que conservar y los enlaces repartidos no importan: no hay nada que perder y se gana que Local y producción tengan la misma estructura.

**Cómo queda (⚠️ lectura de cómo está montado; se confirma en la Sección 10, fila 1):** hoy la web vieja vive en `public_html/blog` y un `.htaccess` de `public_html` redirige la raíz a `/blog`. El día D se retira `blog` (con copias fuera), se sustituye la redirección por una página de mantenimiento y, al promocionar, la web nueva ocupa `public_html` con su propio `.htaccess` de WordPress. **Antes de tocar nada, guardar copia del `.htaccess` de la raíz y del de `blog`.**

### 4.6 Redirecciones 301 — 🟥/🟨

| Tema | Hallazgo |
|---|---|
| **Inventario de URLs viejas** | Sin Search Console no hay lista de páginas que posicionan. Se parte de un rastreo con **Screaming Frog** (pestaña *Internal* → filtro *HTML* → *Export*; límite gratuito de 500 URLs, ⚠️) y del mapa de la web vieja (`…/blog/wp-sitemap.xml` y `…/blog/sitemap.xml`, ⚠️). Con la opción B todas las direcciones `/blog/…` cambian de prefijo: una regla general `/blog/algo` → `/algo` cubre las que mantengan su nombre; las demás se escriben una a una |
| **Qué se redirige** | Solo lo que cambie de dirección y tenga valor (posiciona o tiene enlaces) ✅ (decisión de contenido, Sección 4.15) |
| **Método** | Plugin «Redirection» (importa CSV, registra los 404, admite patrón) si hay más de ~30 URLs; snippet PHP si son pocas; `.htaccess` es rápido pero un error afecta a toda la web. Se prueba en la fase B antes de decidir (⚠️) |
| **Duración** | Mantenerlas **al menos un año** y evitar cadenas A→B→C (✅ guía de Google «mover un sitio con cambios de URL»); el plugin (o las líneas de `.htaccess`) se queda ese tiempo |
| **Enlaces `?mp_play=` de Tiritaito Music** | Desaparecen (se sustituyen por la dirección de cada ficha). Los enlaces o QR repartidos, si los hubiera, llevarían a la portada de Música, no a la canción. Carlitos dice que los enlaces antiguos no importan |
| **Prefijos de tipos propios** | `episodio` y `temporada` tenían el prefijo apagado: una página y un episodio con el mismo título compiten por la misma dirección (⚠️). Resuelto con D3/D4; tras cambiarlos, guardar de nuevo los enlaces permanentes y volver a comprobar |

### 4.7 Licencia y versión de Avada — 🟨

- ✅ Cada código de compra registra **un sitio y un sitio de staging** de ese dominio (FAQ de Avada, 5 feb 2026). Local (`.local`) ocupa el cupo de staging.
- ✅ Si la web nueva se lanza en el mismo dominio, sigue siendo el mismo sitio vivo. Usar la misma licencia en dos sitios vivos la **bloquea**: el subdominio de ensayo debe llamarse `dev.`, `local.`, `staging.`, `stage.`, `test.`, `wpdev.`, `webdev.` o `devsite.`; con cualquier otro nombre contaría como sitio vivo.
- ✅ **Salida elegida:** desvincular Local en My Avada → Licencias **al empezar la jornada** (A0) y volver a vincularlo al terminar (C11 o R4).
- ⚠️ El estado del registro vive en la base de datos: al restaurarla en otro dominio, Avada puede mostrar «sin registrar» y pedir reactivar. Previsto en el ensayo. 🔲 La FAQ habla de dominio, no de ruta (`/blog/`): en el peor caso se reactiva desde My Avada.
- ✅ Avada **7.16.4** en Local y en producción, con plugins actualizados (Avada Core y Builder alineados). PHP: poner en `staging.` y en la web nueva **la misma versión que Local** (⚠️ misma o más reciente).

### 4.8 Importadores, claves y reloj en producción — 🟥

| Tema | Hallazgo |
|---|---|
| **Eventos programados que migran con la base de datos** | Podcast (04:30) y vídeos (05:15) viajan con la base de datos y al primer visitante empezarían a ejecutarse (⚠️). Por eso: clave de YouTube y revisión de importadores **antes de abrir**, y «Simular» antes de sincronizar |
| **Clave de YouTube de producción** | `TT_YT_API_KEY` en `wp-config.php`, **distinta de la de Local**, restringida a «YouTube Data API v3», en un proyecto de Google Cloud propio. Nunca copiar la de producción a Local. Sin ella los importadores dan error, sin borrar nada (por diseño). 🔲 Que Raiola permita editar `wp-config.php` (el plugin de archivos de producción puede servir) |
| **Salida a internet** | El servidor debe poder llamar a `googleapis.com`, a los feeds de `anchor.fm` y a **Evangelizo** (lecturas y número del salmo). 🔲 Se prueba en el ensayo (misma máquina, mismas reglas). ✅ Uso de Evangelizo permitido (confirmado por Carlitos; el Reader es servicio público documentado) |
| **Límite de tiempo de PHP** | Según la investigación, `max_execution_time` 30 s por defecto y `max_input_time` 60 s (⚠️ no publicado por Raiola). Los importadores trabajan con un presupuesto de **25 s** por pasada: con 30 s el margen es de 5 s. Raiola recomienda 300 s y se ajusta en «Seleccionar versión PHP» (✅). **Subirlo a 300** y medir en el ensayo (⚠️ 1024 MB de RAM, 80 % de una CPU, 200 IOPS) |
| **Cuatro tareas programadas** | Podcast (04:30), vídeos (05:15), lecturas de Misa (cada hora) y Salmo del día (cada hora y a las 00:05 hora de Madrid). Todas dependen de WP-Cron. **Zona horaria:** comprobar *Ajustes → Generales* (`Europe/Madrid`; viaja con la base de datos, pero verificarlo) y la del reloj del cron del servidor |
| **WP-Cron en Raiola** | Raiola trabaja con cPanel, que incluye «Tareas cron» (✅). Que **bloquee** `wp-cron.php` no tiene respuesta documentada. Se comprueba en el ensayo: *Herramientas → Salud del sitio* (bucle invertido y eventos programados), un plugin de inspección de cron (WP Crontrol) con un evento de prueba a 5 minutos, y `…/wp-cron.php` a mano |
| **Decisión sobre el reloj** | ✅ **Dejar WP-Cron como está**, sin cron real por anticipado. Solo si las tareas no salen a su hora, o tras el lanzamiento el semáforo o el Salmo van tarde, se añade un cron de cPanel. Si algún día se desactiva WP-Cron en `wp-config.php`: **primero** crear el cron real y confirmarlo, **después** desactivar. Motivo de fondo (⚠️): con caché de página, muchas visitas no pasan por WordPress y no despiertan el reloj |
| **Cuota de YouTube** | ≈ 15–20 unidades al día de 10.000 (≈ 0,2 %). Un staging que también sincronice gasta cuota de la misma clave: no es problema |
| **Regla de los 30 días** | El importador refresca a diario, vacía las retiradas a los 25 días y avisa a 10 (amarillo) y 20 (rojo). Los `vid_comprobado` que viajan desde Local pueden ser antiguos: **sincronizar a mano en Local los días antes de exportar** y otra vez en producción en cuanto esté la clave |
| **Feeds del podcast** | Faltan feeds de casi todos los canales; no bloquea el lanzamiento, pero decide si se lanza con 1 canal con feed (San Serafín) o con los que haya. ✅ San Serafín ya está en su entrada real: comprobar 36/36 episodios y ningún duplicado antes de exportar |

### 4.9 Token, PIN, `WP_BASE` y CORS — 🟥

| Tema | Hallazgo |
|---|---|
| **Token de escritura** | Vive en un `define()` dentro del snippet del endpoint central (decisión del 26 julio). **Si el sitio se migra entero, el token de Local llega a producción con el snippet:** crear uno **nuevo y distinto** y sustituirlo **antes** de activar el snippet. Nunca en un documento ni en un chat ✅ |
| **Cómo se distribuye** | El token está en el HTML de la app V2: cambiarlo implica **repartir un HTML nuevo a los editores** el día D. Es el momento natural: V1 se retira ese mismo día ✅ |
| **PIN** | Sin cambios (D6): barrera de pantalla en el navegador (`sessionStorage`), no seguridad real |
| **`WP_BASE` de la app V2** | Pasa de `https://tiritaito-real.local/wp-json` a `https://www.tiritaito.com/wp-json` (raíz). Se escribe en el HTML antes de repartirlo ✅ |
| **Token de lectura (GET)** | Sin renovar (D6) |
| **App V1** | Si la web nueva se pone en la misma dirección, V1 hablaría con el backend nuevo (Novedades ya es CPT, Devocional vive en ACF) y puede escribir en claves antiguas o fallar: **V1 deja de usarse el mismo día del cambio** ⚠️ |
| **CORS** | ✅ Revisado el 3 dic en el PHP: el snippet central envía `Access-Control-Allow-Origin: *` (cualquier origen), con `Content-Type` y `X-TT-Token` permitidos; la protección es el token, no el origen |
| **Semáforo** | `GET /tiritaito/v1/videos/estado` usa `TT_WRITE_TOKEN` si existe como constante; 🔲 no verificado contra el snippet central |
| **Datos del día** | Lo de hoy en producción (virgen, brisa, homilía, lenguas) **desaparece** al retirar la web vieja y no viaja: tras el lanzamiento los editores cargan el contenido del día desde V2; avisar de la hora para minimizar el hueco |

### 4.10 Caché LiteSpeed, Performance Wizard y Critical CSS — 🟨

| Tema | Hallazgo |
|---|---|
| **Exclusión del endpoint** | LiteSpeed cachea llamadas a la API REST y permite excluir por dirección y exportar/importar ajustes (✅). Con la web en la raíz: excluir **`/wp-json/tiritaito/`** (la `/blog/wp-json/tiritaito/` era la de la web vieja). El endpoint ya envía `Cache-Control: no-store`, que ayuda pero no sustituye a la exclusión |
| **Conecta cada día y caché de página** | Misa, Salmo, Virgen y Brisa cambian por tareas o por la app **sin guardar la página**: la caché puede enseñar el día anterior (⚠️ no está comprobado que LiteSpeed purgue tras una tarea o al guardar una página de ajustes de ACF). **Propuesta:** excluir de la caché de página la entrada «Conecta cada Día» o darle un tiempo de vida corto, y excluir del minificado y aplazado de JavaScript el texto `data-tt-sel` (los demás scripts: `AVADA_BASE.md` §6.4) |
| **Purga al ocultar o mostrar una novedad** | El PHP intenta vaciar la caché al guardar; sin probar con LiteSpeed real: se prueba en el ensayo y se mide cuánto tarda en desaparecer |
| **Fichas y páginas con contenido diario** | LiteSpeed puede guardar fichas en caché (aviso del informe de Música): verificar que las páginas con contenido diario se vacían o están excluidas |
| **Orden de optimización** | (1) Lanzar con los ajustes manuales ya decididos, **sin** Performance Wizard ni Critical CSS; (2) una semana estable; (3) PageSpeed de referencia; (4) Performance Wizard; (5) Critical CSS; (6) comprobar. **No activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada** (se pisan; ⚠️ probarlo en el ensayo) |
| **Caché de Avada** | Tras el search-replace: regenerar archivos de estilo y cachés de Avada («Reset Avada Caches»), vaciar LiteSpeed y la caché de objetos. Paso fijo de la checklist |
| **Aviso heredado** | «JS Compiler is disabled…» apareció en Local: revisarlo de nuevo en producción |

### 4.11 Orden de instalación de los snippets — 🟨

Los importadores **no crean** tipos de contenido, taxonomías ni casillas. En una migración entera de la base de datos todo eso (más los propios snippets, que viven en la base de datos de Code Snippets, ⚠️) llega ya montado; solo en un WordPress limpio habría que crearlo antes, y la pantalla de Estado diría qué falta.

| Paso | Qué | Por qué en este punto |
|---|---|---|
| 1 | Con el sitio **sin activar los importadores**: comprobar que existen los tipos, taxonomías, grupos de casillas y Options Pages de ACF | Si falta algo, mejor verlo antes |
| 2 | Poner en `wp-config.php` la clave de YouTube de producción (`TT_YT_API_KEY`) | Los importadores la necesitan al arrancar |
| 3 | **Sustituir el token** en el snippet del endpoint central y activarlo | La app depende de él |
| 4 | Probar el endpoint con la app V2 (lectura y una escritura de prueba, incluida una de «Dios te habla»: se guarda en la página de Inicio, así que antes hay que comprobar que *Ajustes → Lectura* tiene una página estática) | Antes de dejar que nada más escriba |
| 5 | Activar el importador del **podcast**, «Simular»; después «Sincronizar solo este» (un canal) | Es el que ya funciona; sirve de termómetro |
| 6 | Activar el importador de **vídeos**, «Simular», luego sincronizar; revisar el Estado (semáforo) | Depende de la clave |
| 7 | Activar el snippet de **tipos de seminario** y ejecutar el relleno una vez (`tt_sem_tipo_relleno=1`) | Necesita que las fichas de Seminarios existan |
| 8 | Activar **`tt-misa-lecturas.php`** y **`tt-salmo-del-dia.php`**. Con migración entera el número de la entrada «Conecta cada Día» (**5514 en Local**; la 3572 de antes ya no existe) **se conserva**; comprobar `tt_conecta_page_id` y que «Misa — Lecturas» y «Conecta — Homilía» siguen asignados a esa entrada | Dependen de esa entrada y de que el podcast **Salmos** ya esté importado |
| 9 | Pasar `tt-salmo-verificar-episodios.php` (solo lectura: falta o sobra algún «Salmo N» del 1 al 150) y probar a mano `?tt_misa_ahora=1` y `/wp-json/tiritaito/v1/salmo/sync` | Antes de dejar actuar a las tareas programadas |
| 10 | Solo entonces, comprobar el programador (próximas sincronizaciones) | Que no se ejecute antes de tiempo |

Snippets sueltos: Code Snippets exporta en **JSON** o **PHP** (⚠️ verificar en la pantalla del plugin); la copia de referencia vive en `apps/v2/` del repositorio.

### 4.12 Retirada de V1 y vuelta atrás — 🟥/🟨

| Pieza | Qué hacer | Cuándo |
|---|---|---|
| **Web vieja (sitio)** | Sale del servidor en la fase A con copias fuera comprobadas; se guardan **45 días** | Día D |
| **App V1** | Retirar del reparto `tiritaito-creators-v1-01.html` **el mismo día** y repartir V2 con token y `WP_BASE` nuevos; anotar V1 como retirada en `TIRITAITO_FOR_CREATORS_VERSIONS.md` §1 | Día D |
| **Proyecto 1 (claude.ai)** | Archivar o eliminar **después** de los 45 días (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §2) | Después |
| **Medios de la web vieja** | No se migran; los enlaces externos a esas imágenes y audios se rompen (a Carlitos no le preocupan) | Día D |

### 4.13 SEO al lanzar — 🟥/🟨

| Tema | Hallazgo |
|---|---|
| **«Disuadir a los buscadores»** (*Ajustes → Lectura*) | 🟥 Local puede tenerlo marcado y viajaría con la base de datos: comprobar en la web migrada **antes y después** de abrir. En el ensayo, al revés: marcado |
| **Ensayo privado de verdad** | La casilla es una petición, no un bloqueo: el ensayo lleva además **contraseña de servidor** (Privacidad de directorios) y queda fuera del mapa de páginas |
| **Mapa de páginas y `robots.txt`** | WordPress genera `/wp-sitemap.xml`; si Jetpack ofrece el suyo, no mezclar los dos. Las fichas de vídeo ya llevan `noindex`. 🔲 En producción puede existir un `robots.txt` real: comprobar que no bloquea la web nueva |
| **Search Console** | ✅ Crear **después de lanzar** una propiedad de «prefijo de URL» para `https://www.tiritaito.com/`, verificada subiendo a la raíz el archivo HTML de Google con el Administrador de archivos de cPanel (sin DNS). «Cambio de dirección» no aplica |
| **Tras abrir** | Enviar el mapa nuevo; inspeccionar home, Hombres de Dios, Seminarios y Oraciones; vigilar «Páginas» y los 404 las semanas siguientes |
| **Vista previa al compartir (WhatsApp, Telegram)** | Hay etiquetas `og:` duplicadas (Avada e importador). **El ensayo con contraseña no sirve** para probarla: se comprueba el día D en las primeras horas (C10) |
| **Páginas de prueba** | Limpiar en Local **antes** de migrar (por ejemplo «TT — Santo de prueba») |

### 4.14 Otros riesgos

| # | Riesgo | Decisión / mitigación |
|---|---|---|
| X1 | 🟥 **Usuarios y contraseñas** | Basta una cuenta de administración, pero **cambiar su contraseña nada más importar** (la de Local suele ser débil) y no usar el nombre «admin». Con Limit Login y el bloqueo de `/wp-admin/` de Raiola, un error puede dejarte fuera un rato |
| X2, X3 | 🟨 Contenido mixto `http`/`https`; Jetpack (pierde la conexión y puede avisar de «sitio duplicado») | Mismo cambio de direcciones con `http` y con `https`, lo hace Álvaro; reconectar Jetpack |
| X4 | 🟨 WPMobile.app | Solo se activa en la web nueva al cambiar |
| X5 | ⬜ Correo | La web no envía correos: descartado |
| X6 | 🟨 SSL del subdominio | Lo pone Raiola solo: basta mirar que sale el candado |
| X7 | 🟨 Límites de PHP | Sección 10, filas 5 y 6 |
| X8 | 🟨 Contenido de prueba y archivos sobrantes de Local | Limpiar Local antes de exportar |
| X9 | 🟨 Bloqueo de `/wp-admin/` y firewall | Si el bloqueo está en el `.htaccess` de la web vieja, una carpeta nueva **no lo tendrá** (el panel quedaría abierto): copiar la regla al `.htaccess` nuevo, **sin bloquear `admin-ajax.php`** y con tu IP permitida (Sección 10, fila 12). Imunify360 puede bloquear tu IP; Raiola tiene guía para desbloquearla |
| X10 | 🟨 JetBackup | Incremental diaria; retención sin confirmar (una reseña antigua habla de 15 copias). Se puede restaurar solo la base de datos, pero sobrescribe y no restaura los usuarios de la base de datos. No fiarse solo de ellas |

### 4.15 Qué contenido se migra y qué se recrea — 🟥
*(Absorbe la decisión de contenido de `MIGRACION_CONTENIDO.md` (julio 2026), que desaparece como documento el 2 de diciembre de 2026.)*

| Qué | Decisión | Estado |
|---|---|---|
| **La web nueva (contenido, diseño y ajustes)** | Viaja entera desde Local: base de datos (con los dos SQL) y `wp-content`. Nada de la web vieja se copia a la nueva: todo lo que hace falta se recreó en Local | ✅ |
| **Redirecciones 301** | Solo lo que cambia de dirección y tiene valor (posiciona o tiene enlaces); ver 4.6 | ✅ |
| **Conexión de Tiritaito for Creators** | V2 con token y `WP_BASE` nuevos; V1 se retira el mismo día; ver 4.9 y 4.12 | ✅ |
| **Biblioteca de medios de la web vieja** | No se migra; al salir del servidor dejan de estar disponibles (D9) | ⚠️ sin confirmar |
| **Datos del día de producción** (Virgen, Brisa, Homilía, Lenguas) | No viajan; los editores recargan el contenido del día desde V2 tras el lanzamiento; ver 4.9 | ✅ |
| **Usuarios y roles de la web vieja** | Se anotan antes de retirarla y se recrean (basta una cuenta de administración con contraseña nueva); ver 4.2 y 4.14 (X1) | ✅ |
| **PWA original de Libros** | Qué pasa con ella al lanzar sigue sin decidirse (`ALCANCE_WEB_NUEVA.md` §4.H) | 🔲 |

⚠️ **Lo que no he podido comprobar:** no tengo a mano el contenido completo de `MIGRACION_CONTENIDO.md`. Esta tabla recoge solo lo que otros documentos citan de él. Si tenía algo más (checklist por sección, otras decisiones), hay que traerlo aquí **antes** de moverlo a `historico/`.

---

## 5. Requisitos para fijar el día (sin fecha; cuando se cumplan, el equipo elige día)

- [ ] **Copias de la web vieja:** JetBackup con copia reciente; copia propia (archivos y base de datos) en dos sitios y **abierta con éxito en Local**; descarga cronometrada
- [ ] Rastreo de Screaming Frog hecho y tabla de 301 preparada
- [ ] **`tt_conecta_page_id` apunta a una entrada que existe** (5514 en Local) y *Ajustes → Lectura* tiene una página estática de Inicio (de ellas dependen Misa y «Dios te habla»); comprobado el valor de «Disable Code Block Encoding» (Misa, «Habla por la palabra», «Elige tu santo» y el selector de Conecta van en Code Block)
- [ ] Local limpio; auditoría de Code Blocks sin `LOCAL !!`; plugins sobrantes fuera; contraseña de administrador cambiada; sincronización manual de importadores en los días previos
- [ ] **Los dos SQL (`staging.` y `www.`) generados**, con 0 coincidencias del dominio de Local, y `wp-content` empaquetado
- [ ] **Espacio:** medido el tamaño de la web nueva; tras retirar la vieja debe haber sitio para el zip y los archivos descomprimidos (el doble del tamaño de la web nueva)
- [ ] cPanel: PHP igual al de Local, `max_execution_time` en 300, `staging.` con SSL y contraseña, base de datos de ensayo y otra de producción creadas, `.htaccess` de la raíz y de `blog` guardados
- [ ] Clave de YouTube de producción creada; token de escritura nuevo; HTML de V2 listo con `WP_BASE` de producción
- [ ] Editores avisados de la fecha y de las horas de caída; página de mantenimiento preparada
- [ ] D3 y D4 (prefijos de URL) aplicados en Local; decidido Adapta RGPD y qué hacer con Jetpack
- [ ] Audio del Salmo comprobado en Safari de Mac y en un iPhone real; explicado el aviso «frenado: iba a retirar 22 de 64 fichas» del importador de música
- [ ] Resuelto en el CSS maestro lo que señala `AVADA_BASE.md` §6.3 (variables con un guion, CSS y script del selector de Conecta fuera del archivo): **al migrar viaja lo pegado en Avada, no el archivo maestro**
- [x] Evangelizo: uso permitido (confirmado por Carlitos)

---

## 6. Antes del día (T–14 a T–1)

| # | Tarea | Quién |
|---|---|---|
| 1 | Diagnóstico de cPanel (Sección 10): disco, tamaño de la base de datos, PHP, límites, JetBackup, bloqueo de `wp-admin` | Carlitos |
| 2 | Copias de la web vieja (Sección 4.2) y **cronometrar la descarga** | Carlitos |
| 3 | Rastreo con Screaming Frog de la web vieja **mientras sigue abierta** | Carlitos |
| 4 | Anotar de producción: usuarios y roles, exportación de ajustes de LiteSpeed, Limit Login, WPMobile.app y versiones | Carlitos |
| 5 | Preparar Local con `PREPARAR_MIGRACION_LOCAL.md`; pasar `audit-code-blocks.php`; **generar los dos SQL** y empaquetar `wp-content` | Álvaro |
| 6 | Crear en cPanel: `staging.tiritaito.com` con SSL y contraseña, base de datos de ensayo y base de datos de producción | Carlitos |
| 7 | Crear la clave de YouTube de producción; generar el token de escritura nuevo; preparar el HTML de V2 | Álvaro + Proyecto 5 |
| 8 | Preparar la tabla de 301 y el método (Redirection o `.htaccess`) | Carlitos |
| 9 | Avisar a los editores y preparar la página de mantenimiento | Carlota |
| 10 | Blueprint y copia en la nube de Local el día antes (`AVADA_BASE.md` §2) | Álvaro |

---

## 7. El día D

**T0 = hora de inicio** (sugerencia: a primera hora). **Hora límite de decisión: T0 + 6 h** (propuesta; ajustar con el tiempo real de descarga y subida medido antes).

### Fase A — Retirada

| # | Paso | Quién | Si falla… |
|---|---|---|---|
| A0 | Desvincular Local en My Avada (para poder registrar `staging.`) | Carlitos | — |
| A1 | Avisar del inicio; nadie edita | Carlota | — |
| A2 | Copia fresca de la base de datos de la web vieja (y de lo cambiado desde la copia de la víspera) | Carlitos | Parar |
| A3 | Poner la página de mantenimiento en la raíz (guardando el `.htaccess` original) | Carlitos | Parar |
| A4 | Comprobar que la copia propia es íntegra (tamaño, abre en Local) | Carlitos | Parar |
| A5 | Retirar la carpeta `blog` del servidor y comprobar el espacio libre | Carlitos | Si falta espacio: pasar a R |

### Fase B — Ensayo en `staging.tiritaito.com`

| # | Paso | Quién |
|---|---|---|
| B1 | Subir y descomprimir `wp-content`; crear el `wp-config.php` propio (con `DISABLE_WP_CRON` en `true`) | Carlitos |
| B2 | Importar el SQL de `staging.` por phpMyAdmin; guardar enlaces permanentes, regenerar Avada y vaciar cachés | Carlitos / Álvaro |
| B3 | Comprobar acceso de administración, registro de Avada (como staging) y que no queda el dominio de Local | Carlitos |
| B4 | Clave de YouTube, token y activación de snippets **en el orden de la Sección 4.11**, con «Simular» antes de sincronizar | Álvaro |
| B5 | Pruebas de contenido, servidor y reloj, V2, caché, 301 y SEO (Sección 9) | Álvaro + Carlota + Carlitos |
| B6 | **Apuntar todo cambio hecho en `staging.`** en una lista (se repetirá en la promoción) y los tiempos medidos | Álvaro |

### Punto de decisión (T0 + 6 h)
- **GO** si: la web carga completa; el acceso de administración funciona; los importadores corren sin errores; V2 escribe y la caché no enseña datos viejos; los 301 de prueba redirigen; no queda ninguna dirección de Local.
- **NO-GO** si algo de lo anterior falla y no se resuelve en el tiempo que queda. No se promociona «a medias».

### Fase C — Promoción (solo si GO)

| # | Paso | Quién | Si falla… |
|---|---|---|---|
| C1 | Mover el contenido de `staging.` a la raíz **dentro del mismo disco** (sin copiar) y crear el `wp-config.php` final con la base de datos de producción (con `DISABLE_WP_CRON` en `true`) | Carlitos | Pasar a R |
| C2 | Importar el SQL de `www.` en la base de datos de producción; aplicar la lista de B6; guardar enlaces permanentes; regenerar Avada; vaciar cachés | Carlitos / Álvaro | Pasar a R |
| C3 | **Cambiar la contraseña de administración**; comprobar `blog_public` (abierto); copiar al `.htaccess` la protección de `/wp-admin/` (sin bloquear `admin-ajax.php`) | Carlitos | **No abrir** |
| C4 | Registrar Avada en producción; poner el token de escritura nuevo y la clave de YouTube de producción | Carlitos | **No abrir** |
| C5 | Activar importadores en orden (Sección 4.11) y **quitar `DISABLE_WP_CRON`** | Álvaro | Corregir |
| C6 | Cargar los 301; probar 10 direcciones viejas clave | Carlitos | — |
| C7 | Pruebas rápidas: home, 5 secciones, una ficha de santo, un episodio con audio, una canción con Lightbox, Novedades, Devocional; V2 con una escritura real | Álvaro + Carlota | Corregir o R |
| C8 | Quitar mantenimiento (dejar el `.htaccess` de WordPress); borrar `staging.` | Carlitos | — |
| C9 | Repartir V2 a los editores y **retirar V1**; recargar el contenido del día | Carlota / editores | — |
| C10 | Probar la vista previa de WhatsApp y Telegram con enlaces reales | Carlota | Anotar |
| C11 | Volver a vincular Local en My Avada; fin del mantenimiento y aviso a los editores | Carlitos | — |

### Fase R — Vuelta atrás (si NO-GO, o si algo grave aparece en C)

| # | Paso | Quién |
|---|---|---|
| R1 | Borrar `staging.` (o la web nueva a medio promocionar) para liberar espacio | Carlitos |
| R2 | Restaurar la web vieja: **JetBackup** (carpeta y base de datos) o, si no sirve, subir la copia propia | Carlitos |
| R3 | Devolver el `.htaccess` original de la raíz (la redirección a `/blog`) y quitar el mantenimiento | Carlitos |
| R4 | Comprobar home, acceso y la app V1; vincular de nuevo Local en My Avada | Carlitos |
| R5 | Avisar a los editores; anotar qué falló y fijar otro día | Carlota / Carlitos |

---

## 8. Después del lanzamiento

| Cuándo | Qué | Quién |
|---|---|---|
| T+1 h | Revisar errores del servidor y que ningún importador esté en rojo | Carlitos |
| **Primera noche** | Comprobar que el Salmo cambia tras medianoche y que corren las tareas de las 04:30 y las 05:15 (es lo único que el día no pudo verificar) | Álvaro |
| T+1 día | Misa con la fecha de hoy; homilía; Ejército (y comprobar también el sábado); estado de importadores | Álvaro |
| T+1 día | Crear la propiedad de Search Console y enviar el mapa de páginas; mirar los 404 | Carlitos |
| T+3 días | Recorrido en móvil real de las páginas principales | Carlitos + Álvaro |
| T+7 días | Si todo está estable: PageSpeed de referencia y **entonces** Performance Wizard y Critical CSS; afinar LiteSpeed | Álvaro |
| T+30 días | Revisar los 301 y los 404 que sigan apareciendo | Carlitos |
| T+45 días | Fin del periodo de seguridad: ya se pueden borrar las copias de la web vieja, **no antes**; archivar o eliminar el Proyecto 1 | Carlitos |
| Tras lanzar | Repegar en claude.ai las instrucciones afectadas y reconectar GitHub (`EQUIPO_Y_PROYECTOS_CLAUDE.md` §12) | Álvaro / Carlota |

---

## 9. Vuelta atrás y pruebas del ensayo

### 9.1 Plan de vuelta atrás

| Momento | Qué se hace |
|---|---|
| **Antes de promocionar** | Es la fase R. Si a la hora límite no se cumplen los criterios, se vuelve atrás sin discutir |
| **Dentro de las primeras 48 h tras lanzar** | Se puede **restaurar la web vieja** (se borra primero la nueva) y se pierde lo escrito en la nueva. Criterios: la web no carga, no se puede iniciar sesión, V2 no puede escribir y no se arregla en una hora |
| **Pasadas 48 h** | Se corrige hacia delante; volver atrás ya no es razonable |
| **No son motivo de volver atrás** | Un importador en rojo o una sección secundaria caída |

| Opción de restauración | Cuánto tarda |
|---|---|
| **JetBackup** (dentro del servidor) | Lo más rápido; ⚠️ depende de la retención y de poder restaurar solo carpeta y base de datos; hay que borrar `staging.` antes; no restaura los usuarios de la base de datos |
| **Copia propia subida desde fuera** | Horas; se estima con la descarga cronometrada (la subida suele ser más lenta, ⚠️); con miles de archivos pequeños es más lento |

La restauración completa **no se puede ensayar** sin retirar la web vieja. Lo que sí se hace antes: abrir la copia propia en Local, cronometrar su descarga y mirar en JetBackup qué copias existen.

### 9.2 Pruebas de la fase B (ensayo en `staging.`)

| Prueba | Quién | Resultado esperado |
|---|---|---|
| Subir y restaurar **cronometrando** cada paso | Carlitos | Tiempos anotados (sirven para la promoción) |
| Importar el SQL y comprobar que no queda el dominio de Local, ni en texto ni con barras escapadas | Carlitos | Cero coincidencias |
| Registro de Avada del subdominio | Carlitos | Registrado como staging |
| Recorrer cada sección en escritorio, tableta y móvil; buscar enlaces rotos y los escritos como `/…` | Álvaro + Carlota | Lista de fallos |
| Contenido dinámico: Novedades, Devocional, Hombres de Dios, Podcast, Música, Conecta cada día | Álvaro | Todo bien |
| Audio y vídeo: suenan; el Lightbox cierra y para | Álvaro | Bien |
| Servidor: salida a `googleapis.com`, `anchor.fm` y Evangelizo (pulsar «Sincronizar»); *Salud del sitio*; evento de prueba de cron | Carlitos | Todo sale |
| Clave de YouTube, token nuevo y snippets en orden, con «Simular» antes de sincronizar | Álvaro | Estado verde |
| V2 apuntada a `staging.`: crear, editar, ocultar, mostrar y borrar una novedad; guardar Devocional; probar CORS | Álvaro + 1 editor | Todo funciona |
| Caché: ocultar una novedad y medir cuánto tarda; comprobar exclusiones (Conecta cada Día y `/wp-json/tiritaito/`) | Álvaro | Tiempo anotado |
| 301: cargar la tabla y probar 10 direcciones viejas | Carlitos | Redirigen bien |
| SEO: `robots.txt`, mapa de páginas, `noindex` de fichas de vídeo | Álvaro | Como se espera |

**Lo que esta fase NO puede comprobar:** la vista previa real al compartir (la contraseña bloquea a WhatsApp y Telegram), el comportamiento de Google con los 301, la carga real de visitantes y el reloj a las horas reales (00:05, 04:30, 05:15). Se vigilan en C10 y en la Sección 8.

---

## 10. Qué mirar en cPanel (todo junto; sin preguntar a soporte)

*Si algo no aparece o no funciona, entonces sí se pregunta a Raiola. La salida a internet y el reloj no se preguntan: se prueban en el ensayo.*

| # | Qué mirar | Dónde | Qué buscar y para qué |
|---|---|---|---|
| 1 | Cómo está la redirección de la raíz y dónde vive la web vieja | Administrador de archivos → `public_html` (activar «mostrar archivos ocultos») → carpeta `blog` y `.htaccess`; también *Dominios* o *Redirecciones* | Copiar el texto del `.htaccess` a un archivo de reserva; anotar qué carpetas hay |
| 2 | Las dos direcciones de WordPress | **En WordPress**: *Ajustes → Generales* de la web vieja | Anotar «Dirección de WordPress» y «Dirección del sitio» |
| 3 | Espacio en disco | Inicio de cPanel → *Uso de disco* | Usado y límite; peso de `public_html/blog`. ⚠️ **Corregido respecto al informe:** ya no conviven las dos webs; lo que importa es que, **tras retirar la vieja, quepan el zip y los archivos descomprimidos de la nueva** |
| 4 | Tamaño real de la base de datos | *Bases de datos MySQL* o *phpMyAdmin* | ¿10 GB o 10 MB? |
| 5 | Versión de PHP y límites | *Seleccionar versión de PHP* → *Opciones* | Anotar versión actual, `max_execution_time`, `memory_limit`, `upload_max_filesize`, `post_max_size`, `max_input_vars`. **Poner `max_execution_time` en 300** y la versión igual a la de Local. *Avada → Estado del sistema* marca en rojo lo que falta |
| 6 | Tamaño máximo de importación | *phpMyAdmin* → *Importar* | El SQL de Local tiene que caber (se puede comprimir) |
| 7 | Copias de seguridad de Raiola | *JetBackup* → *Copias* | Cuántas fechas hay = retención real |
| 8 | Se puede crear otra base de datos y usuario | *Bases de datos MySQL* | Crear la del ensayo (`…_ensayo`) con usuario con todos los privilegios |
| 9 | Subdominio con SSL | *Dominios* | Crear `staging.tiritaito.com`; mirar su carpeta y que salga el candado |
| 10 | Contraseña de carpeta | *Privacidad de directorios* | Proteger la carpeta del subdominio |
| 11 | Existen las tareas cron | *Tareas cron* | Solo mirar que la sección existe |
| 12 | Regla que protege `/wp-admin/` | `.htaccess` de `blog` (buscar «wp-admin»); icono *Imunify360* | Copiar las líneas al `.htaccess` de la web nueva, **sin bloquear `admin-ajax.php`**; ver si tu IP está permitida |
| 13 | Zona horaria | **En WordPress**: *Ajustes → Generales* | Que ponga `Europe/Madrid` |
| 14 | Qué usa Jetpack | **En WordPress**: *Jetpack* | Funciones activas (decide qué se quita) |

---

## 11. Próximos pasos y preguntas abiertas

**Próximos pasos:**

| # | Quién | Qué |
|---|---|---|
| 1 | Carlitos | Mirar de una vez la tabla de la Sección 10 (sobre todo disco, JetBackup y `.htaccess`) |
| 2 | Carlitos | Hacer la copia propia de la web vieja, abrirla en Local y **cronometrar la descarga** |
| 3 | Carlitos | Decidir Jetpack (Newsletter, Formularios, Verificación de sitio) y Adapta RGPD |
| 4 | Álvaro | Preparar Local con `PREPARAR_MIGRACION_LOCAL.md`, pasar la auditoría, medir el tamaño de la web nueva y generar los dos SQL |
| 5 | Álvaro | Resolver los problemas del CSS maestro (vigente: v024; los hallazgos de `AVADA_BASE.md` §6.3 son de la v022 y hay que comprobar cuáles siguen) antes de exportar |
| 6 | Equipo | Cuando se cumpla la Sección 5, elegir el día |

**Preguntas abiertas:**

| # | Pregunta | Bloquea a |
|---|---|---|
| 1 | ¿Cómo está hecha exactamente la redirección de la raíz? (Sección 10, fila 1) | Confirmar D1 y cómo se retira |
| 2 | ¿Bloquea Raiola `wp-cron.php`? Se responde en el ensayo | Puntualidad de los importadores |
| 3 | ¿Algún Code Block lleva el dominio de Local dentro? ¿Cuál es hoy el valor de «Disable Code Block Encoding»? | Sección 4.4 |
| 4 | ¿Cuánto pesa la web nueva y cuánto tarda restaurar la vieja? | Los tiempos del día D y la hora límite |
| 5 | ¿La licencia de Avada distingue la ruta (`/blog/`) o solo el dominio? | Sección 4.7 (en el peor caso, se reactiva en My Avada) |
| 6 | ¿Usa el semáforo del importador de vídeos `TT_WRITE_TOKEN` como constante? (el CORS ya está revisado: `*`) | Pruebas de V2 en el ensayo |
| 7 | ¿Dónde viven `PREPARAR_MIGRACION_LOCAL.md` y `audit-code-blocks.php`? No constan en el árbol del README | Que el equipo los encuentre el día de preparar Local |
| 8 | ¿Se lanza con Adapta RGPD, con otro aviso o sin ninguno? ¿Qué se queda de Jetpack? | Requisitos de la Sección 5 |
| 9 | ¿Raiola permite editar `wp-config.php` para poner la clave de YouTube? | Importadores |
| 10 | Política de licencia de WPMobile.app en staging | Solo importa si se quisiera probar en el ensayo (por defecto, no se activa) |

**No se pudo comprobar con búsqueda y sigue abierto:** documentación de Raiola sobre bloqueo de `wp-cron.php`, límites de PHP y de importación, copias de seguridad y segunda base de datos; qué pasa en Avada al registrar un segundo staging; política exacta de Jetpack al cambiar de dirección; herramientas de search-replace de terceros.

---

## 12. Fuentes consultadas (20 de noviembre de 2026)

| Para… | Fuente | Qué confirmó |
|---|---|---|
| search-replace y datos serializados | Manual de WP-CLI (`developer.wordpress.org/cli/commands/search-replace/`); repositorio `wp-cli/search-replace-command` | Maneja serializados; opciones `--dry-run`, `--export`, `--skip-columns=guid`, `--precise`; no reemplaza claves de arrays serializados por defecto |
| Code Block de Avada | `avada.com/documentation/code-block-element/` y `…/code-block-encoding-vs-not-encoding-option/` | Base64 por defecto, decodificado al pintar; la opción de codificación debe estar activa |
| Licencia y staging de Avada | `classic.avada.com/documentation/avada-registration-and-licensing-faq/` (5 feb 2026) | Un sitio + un staging por licencia; lista de prefijos de subdominio; bloqueo si se usa en varios sitios vivos; desvincular desde My Avada → Licencias |
| Local: exportar y Connect | `wpengine.com` (guías sobre Local); `localwp.com/connect/` | Export en zip; Connect solo con Flywheel y WP Engine; vía manual con Adminer y SFTP/cPanel |
| Raiola | `raiolanetworks.com/blog/instalar-wordpress/`, `…/blog/wp-cli/`, `…/ayuda/sftp-que-puerto-utiliza/` | cPanel e Installatron; WP-CLI en Elástico y VPS; SSH solo en algunos planes |
| Raiola: SSH y PHP | `raiolanetworks.com/ayuda/composer-php/` y `…/ayuda/optimizar-vps/` | Compartido sin SSH; ajustes de PHP desde cPanel; recomienda 300 s |
| Cron real en cPanel | Guías de Kinsta y otros hostings con cPanel | Crear el cron de servidor y después `DISABLE_WP_CRON` |
| 301 y mudanzas | `developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes`; `support.google.com/webmasters/answer/9370220` | Mantener redirecciones al menos un año; Cambio de dirección solo a nivel de dominio |
| Search Console | `support.google.com/webmasters/answer/34592`; blog de Google Search Central (oct 2022) | Propiedad de dominio solo por DNS; exportación de 1.000 filas en interfaz y 50.000/día por API |
| LiteSpeed Cache | Ficha del plugin en WordPress.org y su documentación | Cachea la API REST; exclusión por URI; importar/exportar ajustes |
| Code Snippets | Documentación de terceros | Exportación en JSON o PHP |

---

*Para la mayor gloria de Dios · tiritaito.com*
