# TIRITAITO.COM — Migración y lanzamiento de la Web Nueva (Local → Raiola)
**Cómo llevar la web nueva de Local by Flywheel a producción sin romper nada: hallazgos, opciones, plan de ensayo, checklist de lanzamiento y vuelta atrás**
*Investigación de Proyecto 2 (Hno C) — Fase 3a de la revisión del repositorio · 20 de noviembre de 2026 · revisada con búsqueda web el mismo día · **plan cerrado el 26 de noviembre de 2026 (ver «PLAN CERRADO», justo debajo)** · Destino propuesto: `02-metodologia/investigaciones/INVESTIGACION_MIGRACION_LANZAMIENTO.md`*
*Sustituye en la práctica el hueco que dejó el aviso del 14 nov 2026 de `MIGRACION_CONTENIDO.md` (falta el plan de despliegue). **No modifica ningún documento oficial**: la Sección 8 solo propone cambios.*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

> **Nota (29 nov 2026):** los documentos `GUIA_AVADA_LOCAL`, `TIPOGRAFIA_AVADA`, `CATALOGO_ELEMENTOS_AVADA`, `PODCAST_ESTRUCTURA`, `VIDEOS_ESTRUCTURA`, `ORACIONES_ESTRUCTURA`, `conecta_estructura` y otros que cita este informe pasan a `historico/`; sus contenidos vigentes están en `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md` y `SISTEMAS_ACF.md`. Las citas de este informe se dejan como están (apuntan a su versión histórica). Este informe es **temporal**: pasa a `historico/` tras el lanzamiento.

---

## PLAN CERRADO — el lanzamiento en una jornada (decidido el 26 de noviembre de 2026)

*Esta sección manda sobre el resto del informe: donde otra hable de «swap», de «45 días con las dos webs en el servidor» o de un ensayo en un día aparte, vale lo de aquí.*

**Por qué:** el disco de Raiola (30 GB) está casi lleno con otras cosas que no se pueden sacar, y la web vieja ocupa unos 11-12 GB. **No caben dos webs a la vez.** No se amplía el disco y se aceptan las horas de caída.

**La idea:** un solo día elegido por el equipo (un sábado, por ejemplo). Se retira la web vieja del servidor con copias fuera, se hace el ensayo en `staging.tiritaito.com` y **si el ensayo sale bien se pasa directamente a oficial ese mismo día**. Si sale mal, se vuelve a poner la web vieja y se elige otro día.

| Cuándo | Qué pasa | Quién |
|---|---|---|
| **Antes (sin caída)** | Local preparado y auditado; dos SQL generados (uno para `staging.` y otro para `www.`); copias de la web vieja descargadas y comprobadas en Local; rastreo con Screaming Frog; cPanel preparado (subdominio con contraseña, bases de datos, PHP); claves y tokens; tabla de 301; avisos a los editores | Álvaro (Local), Carlitos (cPanel y copias), Carlota (avisos) |
| **Día D, fase A — Retirada** | Mantenimiento en la raíz, copia fresca, la web vieja sale del servidor | Carlitos |
| **Día D, fase B — Ensayo** | La web nueva se sube a `staging.`, se importa el SQL y se prueba todo | Carlitos y Álvaro |
| **Punto de decisión** | A la hora límite: **GO** si se cumplen los criterios, **NO-GO** si no | Carlitos |
| **Día D, fase C — Promoción (si GO)** | La web nueva pasa a la raíz con su base de datos de producción; token, clave y 301; fin del mantenimiento | Carlitos y Álvaro |
| **Día D, fase R — Vuelta atrás (si NO-GO)** | Se borra `staging.`, se restaura la web vieja y se reabre | Carlitos |
| **Después** | Vigilar el primer día y la primera noche; copias de la web vieja guardadas 45 días | Equipo |

**Riesgos que se aceptan, dichos claros:**
1. **Hay horas con la web pública en mantenimiento** (toda la jornada).
2. **La promoción (cambiar de `staging.` a `www.`) no se ensaya aparte.** Se reduce usando el mismo procedimiento con otra dirección y una lista de pruebas rápidas.
3. **El reloj** (tareas de las 00:05, 04:30 y 05:15) solo se verá bien la primera noche tras el lanzamiento.
4. **Después del lanzamiento, volver atrás es restaurar la web vieja** y se pierde lo que se haya escrito en la nueva; solo es razonable dentro de las primeras 48 horas.

---

## 0. Cómo leer este informe

### 0.1 Estado de las fuentes (revisado con búsqueda web el 20 de noviembre de 2026)

La primera versión de este informe se escribió **sin búsqueda web**. Esta revisión sí la usó. Qué cambió:

- Lo marcado ✅ ahora se apoya en una **fuente consultada** (Sección 10) o en el repositorio `[R]`.
- **Sigue sin comprobar (🔲) todo lo específico de tu plan de Raiola:** si bloquea `wp-cron.php`, límites de PHP y de importación, copias, segunda base de datos, si permite cambiar la carpeta de la web. Raiola publica poco sobre esto y depende del plan que tengas (dato 2).
- **Datos de tu plan (aportados por ti el 20 nov):** vienen de tu investigación, no de una página de Raiola, salvo lo que cita la Sección 10 (hosting compartido sin SSH, WP-CLI solo en Elástico, ajustes de PHP desde el selector de cPanel). Van en ⚠️ hasta que los confirmes en tu área de clientes.
- **Documentos añadidos después de la primera versión:** `VIDEOS_ESTRUCTURA.md` y `conecta_estructura.md`. El segundo suma tres programas y dos tareas programadas más que la primera versión no contaba (§3.6, §3.8 y §3.9).
- **Sigue en ⚠️:** el comportamiento de plugins de terceros (All-in-One, Better Search Replace, Duplicator…), lo que ocurre al registrar un segundo sitio de staging en Avada, Jetpack, y cifras concretas (por ejemplo el límite del plugin gratuito de All-in-One, que una guía de WP Engine fijaba en unos 300 MB).
- No he podido buscar nada dentro de tu servidor: lo que depende de lo que *hay* en producción lo sigue marcando el §0.4.

### 0.2 Leyenda

| Prioridad | Significa |
|---|---|
| 🟥 | Crítico: puede romper el lanzamiento o dejar la web caída, vacía o sin poder entrar |
| 🟨 | Importante: se nota, pero se arregla sin drama |
| ⬜ | Opcional |

| Estado | Significa |
|---|---|
| ✅ | Confirmado (en el repositorio `[R]`, o cierto por construcción) |
| ⚠️ | Inferido de conocimiento general, sin comprobar hoy |
| 🔲 | Sin comprobar / depende de un dato que no tengo |
| ❌ | Descartado |

### 0.3 Glosario mínimo (cada término, una vez)

| Término | En una frase |
|---|---|
| Producción | La web pública real (`www.tiritaito.com`) |
| Ensayo (staging) | Una copia de la web nueva en un subdominio privado, para ensayar el lanzamiento sin tocar la web real |
| Search-replace | Cambiar en toda la base de datos una dirección por otra (`tiritaito-real.local` → `www.tiritaito.com`) |
| Base64 | Una forma de escribir texto con otros caracteres; Avada guarda así el contenido de los Code Blocks |
| 301 | Una redirección permanente: avisa a Google y a los navegadores de que una dirección vieja ahora vive en otra |
| WP-CLI | Una herramienta de línea de comandos de WordPress; solo sirve si el hosting da acceso por SSH |
| WP-Cron | El reloj interno de WordPress; se despierta cuando alguien visita la web |
| Cron real | Una tarea programada del servidor que llama al reloj de WordPress a su hora, sin depender de visitas |
| Rollback | Volver atrás: dejar la web como estaba antes del lanzamiento |
| Congelación de contenido | Un periodo corto en el que nadie edita nada, para que la copia migrada sea la definitiva |

### 0.4 Datos que necesito de Carlitos (todos juntos, para no frenar)

Respóndelos como puedas; el informe sigue con lo que hay y marca dónde cambiaría la respuesta.

| # | Dato | Cambia… |
|---|---|---|
| 1 | **¿Qué hay hoy en la raíz de `www.tiritaito.com`?** (¿otra web, una página, una redirección a `/blog/`, nada?) Y en la web vieja: *Ajustes → Generales*, las dos direcciones («Dirección de WordPress» y «Dirección del sitio») | Todo el §3.3 (raíz o `/blog/`) |
| 2 | Tu plan exacto de Raiola (parece SSD Pro 1.0: confírmalo en el área de clientes). El resto (panel, SSH, bases de datos, PHP, copias) ya está en tu investigación; solo faltan las preguntas de la §9.2 | §3.1, §3.10, §6 |
| 3 | Versiones en producción: WordPress, Avada (+ Avada Core y Builder), PHP, lista de plugins | §3.5, §3.8 |
| 4 | Tamaño aproximado de producción (carpeta `uploads` y base de datos) | §3.1, tiempos del ensayo |
| 5 | Search Console: ¿propiedad de «dominio» o de «prefijo de URL»? ¿quién tiene acceso al DNS del dominio? | §3.11 |
| 6 | ¿Hay enlaces o QR ya repartidos que apunten a la web vieja (por ejemplo `?mp_play=` de Tiritaito Music, o páginas del Ejército)? | §3.4 |
| 7 | Prefijo de las tablas de la base de datos de producción (si se ve en `wp-config.php`: `$table_prefix`) | §3.1 |

### 0.5 Respuestas de Carlitos a los datos de §0.4 (noviembre 2026)

| # | Respuesta | Consecuencia |
|---|---|---|
| 1 | La raíz de `tiritaito.com` es solo una **redirección automática a `/blog`**. Las dos direcciones de *Ajustes → Generales* son la misma: `https://www.tiritaito.com/blog` ✅ | No hay nada que perder en la raíz: la opción B (web nueva en la raíz) es viable (§3.3). La API actual de la web vieja es `…/blog/wp-json` |
| 2 | Plan SSD Pro 1.0. Prefiere mirar todo en cPanel antes de preguntar a soporte | Lista única de lo que se mira en §9.2 |
| 3 | WordPress 7.1.5, Avada **7.16.4** (también en Local), plugins actualizados. PHP: por mirar. Plugins de la web vieja: Adapta RGPD, Administrador de archivos WP, Avada Builder y Core, Code Snippets, Broken Links AIOSEO, Jetpack, Limit Login Attempts Reloaded, LiteSpeed Cache, WPMobile.app | §3.1-bis (qué plugins se quedan) y §3.5 |
| 4 | La web vieja ocupa unos **11-12 GB** (aclarado el 26 nov: es el total de la web, no solo la base de datos). El disco de 30 GB está casi lleno con **otras cosas que no se pueden sacar** | **No caben dos webs a la vez**: es la razón del Plan cerrado (retirar la vieja el día del ensayo) |
| 5 | **No hay ninguna propiedad registrada en Search Console** | No hay histórico de páginas que posicionan (§3.4, §3.11) |
| 6 | Los enlaces antiguos repartidos no importan | Se descartan los 301 «por si acaso» de enlaces compartidos |
| 7 | No sabe qué es el prefijo de tablas | **No hace falta**: la base de datos nueva se crea al importar el SQL de Local y usa su prefijo |


---

## 1. Resumen — lo que de verdad puede romper el lanzamiento

1. 🟥 **No caben dos webs a la vez en el disco** (30 GB casi llenos con otras cosas; la vieja ocupa 11-12 GB). Por eso la web vieja se **retira del servidor al empezar la jornada** (con copias fuera) y la nueva se monta en el hueco: ver «PLAN CERRADO». Al retirarla se pierde lo que solo vive en producción (usuarios, ajustes de LiteSpeed, Jetpack, Limit Login, WPMobile.app, el Devocional de hoy): se anota **antes** (§3.1).
2. 🟥 **El token de escritura de Local viaja dentro del snippet del endpoint** (vive en un `define()`, `04_ENTORNO_LOCAL.md` §3 `[R]`). Si se migra el sitio entero, ese token y el PIN `1234` llegan a producción. Hay que cambiarlos **antes** de activar nada (§3.7).
3. 🟥 **«Disuadir a los buscadores» (`blog_public`)**: si Local lo tiene marcado, la web llegaría a producción diciendo a Google que no la indexe. Y al revés: el ensayo **debe** llevarlo marcado (⚠️, §3.11).
4. 🟥 **Tu hipótesis sobre Base64 es correcta en lo esencial:** un search-replace de dominio **no puede** tocar el interior de un Code Block, porque en Base64 el dominio no aparece escrito tal cual (✅ por construcción, §3.2). Lo que falta saber es **si algún Code Block lleva el dominio de Local dentro**; se mide en minutos antes de migrar.
5. 🟥 **Raíz o `/blog/`:** no se puede recomendar sin saber qué hay hoy en la raíz (§3.3). Si el sitio se queda en `/blog/`, **los enlaces que empiezan por `/` sin más (por ejemplo `/oraciones`) se romperán**, porque en Local no existe `/blog/`. Hay que auditarlos (§3.3).
6. 🟥 **Los importadores se despiertan solos en producción** (WP-Cron migra con la base de datos, ⚠️). Sin la clave de YouTube de producción darán error (sin borrar nada, por diseño), y con la de Local en producción rompes tu propia regla de claves separadas (§3.6).
7. 🟨 **Prefijos de URL de los tipos propios (`episodio`, `temporada`, taxonomías de vídeo):** hay que decidirlos **antes** de que existan enlaces compartidos. Hoy es gratis; después, no (§3.4).
8. 🟨 **Avada:** la licencia solo admite **un** sitio de staging y Local ya lo ocupa; el subdominio de ensayo debe llamarse `staging.`, `dev.` o `test.` (cualquier otro nombre contaría como sitio vivo y podría bloquear la licencia). Y la versión del tema, Avada Core y Builder debe ser la misma que en Local (§3.5).

**El plan, en una frase:** un solo día: se retira la web vieja (copias fuera), se hace el ensayo en `staging.tiritaito.com` con un SQL preparado desde Local y, **si sale bien, se pasa a oficial ese mismo día**; si sale mal, se restaura la vieja y se elige otro día.

---

## 2. Visión general del recorrido

```
ANTES (la web vieja sigue abierta)
  Local preparado y auditado ──► dos SQL (staging. y www.) + wp-content empaquetado
  Copias de la web vieja descargadas y comprobadas en Local · rastreo Screaming Frog
  cPanel: subdominio staging. con contraseña · bases de datos · PHP · espacio libre medido

DÍA D
  A. RETIRADA   mantenimiento en la raíz → copia fresca → la web vieja sale del servidor
  B. ENSAYO     web nueva en staging.tiritaito.com → importar SQL → pruebas → medir tiempos
        │
   PUNTO DE DECISIÓN (hora límite)
        │ GO                                   │ NO-GO
  C. PROMOCIÓN                           R. VUELTA ATRÁS
     staging → raíz · SQL de www.           borrar staging → restaurar la web vieja
     token · clave · 301 · pruebas          (JetBackup o copia propia) → reabrir
     fin del mantenimiento                  → corregir y elegir otro día
        ▼
DESPUÉS: vigilar primer día y noche · V1 retirada · copias de la vieja 45 días
```

## 3. Hallazgos por punto

### 3.1 Métodos para llevar WordPress de Local a Raiola — 🟥

| Método | Cómo es | Ventajas | Riesgos / límites | Estado |
|---|---|---|---|---|
| **A. Exportar de Local y restaurar a mano** | Local exporta el sitio en un zip con archivos y base de datos (✅ documentación de WP Engine sobre Local). Para hostings con cPanel/SFTP, la guía de Local describe esta vía: mover `wp-content`, exportar la base de datos con Adminer, importarla en el servidor y, si hace falta, ajustar el prefijo de tablas en el `wp-config.php` del servidor (✅). Después, search-replace | Máximo control; **repetible igual en el ensayo y el día D**; no queda ningún plugin instalado | Pide acceso a archivos (FTP/SFTP o Administrador de archivos de cPanel) y a la base de datos (phpMyAdmin o SSH). **No hay sincronización**: todo es manual y hay que repetirlo entero (✅). phpMyAdmin suele limitar el tamaño de importación (⚠️) | ✅ |
| **B. Plugin de migración** (All-in-One WP Migration, Duplicator, WPvivid…) | Empaqueta el sitio y lo restaura con un asistente. Local y WP Engine citan All-in-One WP Migration como vía válida para hostings sin Connect (✅) | No hace falta SSH; hace el search-replace respetando serializados (⚠️) | Límites de subida y de tiempo del hosting; la versión gratuita de All-in-One tenía un tope de unos 300 MB según una guía de WP Engine (⚠️ cifra a verificar hoy); **no decodifica Base64** (§3.2); deja un plugin más. Algunos plugins (como Migrate Guru) necesitan que el sitio de origen sea visible desde internet: Local no lo es salvo Live Link (⚠️) | ⚠️ |
| **C. WP-CLI por SSH** | Exportar e importar la base de datos y hacer el search-replace por comandos | Lo más rápido y fiable | **En tu plan no:** Raiola dice que el hosting compartido tradicional no ofrece SSH (✅ su blog); lo ofrece en Hosting Elástico y en el hosting para desarrolladores, con WP-CLI incluido (✅). Tu plan parece el SSD Pro 1.0 (🔲 confirmar) | ❌ en tu plan (salvo subir de plan) |
| **D. «Local Connect»** | La conexión directa de Local con hostings | — | Solo conecta con **Flywheel y WP Engine** (✅ localwp.com): **no sirve para Raiola** | ❌ ✅ |

**Recomendación con tu plan (sin SSH): método A, con un truco que evita hacer el search-replace en el servidor.** Desde Local («Open Site Shell» trae WP-CLI, `04_ENTORNO_LOCAL.md` §4 `[R]`) se ejecuta el search-replace con la opción de **exportar a un archivo SQL** (✅ manual de WP-CLI: escribe el resultado en un fichero sin modificar la base de datos de Local). Se obtiene un SQL que ya lleva las direcciones de producción y que solo hay que importar por phpMyAdmin. Ventajas: Local no se toca, no hace falta SSH ni plugin en producción, y es el mismo procedimiento en el ensayo y el día D (solo cambia la dirección de destino). Límite: el tamaño de importación de phpMyAdmin depende de `upload_max_filesize` y `post_max_size`, que se pueden subir en «Seleccionar versión PHP» de cPanel (✅ ayuda de Raiola para productos con cPanel); si el SQL fuera demasiado grande, comprimirlo o pedir a soporte que lo importen (⚠️). B (plugin) queda de reserva; C solo si algún día se sube a Hosting Elástico. Lo importante no es el método, sino **usar el mismo en el ensayo y en el lanzamiento**.

**Lo que Raiola publica (✅ 20 nov, blog y ayuda de Raiola):** trabaja con cPanel y Installatron como autoinstalador, que según Raiola gestiona copias de seguridad y entornos de desarrollo y producción. 🔲 Si la web vieja está instalada con Installatron, se podría **clonarla a un subdominio** antes del día D y tener así una copia viva de seguridad, además de la descarga fuera del servidor. Por confirmar con su soporte.

**Qué NO copiar de Local a producción (⚠️, norma general):** `wp-config.php` (tiene las credenciales de la base de datos de cada sitio), `.htaccess` de producción (lleva reglas de LiteSpeed y de seguridad), los archivos de caché del servidor (`advanced-cache.php`, `object-cache.php`, restos de `debug.log`) y todo lo que sea exclusivo de Local.

**El problema del disco y cómo se resuelve (actualizado el 26 nov):** el disco de 30 GB está casi lleno con otras cosas que no se pueden sacar y la web vieja ocupa 11-12 GB, así que **no caben las dos webs a la vez**. Por eso el *swap* (dejar la vieja en el servidor mientras se monta la nueva) queda **descartado**.

| Opción | Qué hace | Riesgo | Vuelta atrás |
|---|---|---|---|
| Ampliar el disco | Más espacio, las dos webs a la vez | Coste | Rápida — **descartada por decisión de Carlitos** |
| Sustituir sin más | Restaurar Local encima de la web vieja | Pierde usuarios, ajustes y el Devocional de hoy sin red de seguridad | Solo desde copia: lenta |
| **Retirar la vieja con copias fuera y ensayar en el hueco** ✅ elegida | La web vieja sale del servidor al empezar la jornada; la nueva se ensaya en `staging.`; si sale bien, se promociona | Horas de caída; la promoción no se ensaya aparte | **Restaurar la vieja**: JetBackup (dentro del servidor, más rápido) o copia propia subida desde fuera (horas) |

**Qué se pierde al retirar la web vieja, y por tanto se anota antes** (⚠️): lista de usuarios y roles (incluidos los 4 editores y `makecom`, `00_CORE` §2 `[R]`); ajustes de LiteSpeed Cache (exportarlos desde el propio plugin); ajustes de Limit Login Attempts y de WPMobile.app; el contenido del día del Devocional. La base de datos vieja es pequeña y puede quedarse en el servidor si hay espacio; **se descarga una copia de todos modos**.

**Copias de la web vieja (obligatorias antes del día D):** (1) comprobar en JetBackup (fila 7 de §9.2) que hay una copia reciente; (2) una copia propia de archivos y base de datos descargada **en dos sitios** (Local y un pendrive o disco externo); (3) **abrirla en Local** para comprobar que funciona: eso es lo que demuestra que se puede restaurar; (4) **cronometrar la descarga**: da una idea de cuánto tardaría subirla de nuevo. JetBackup restaura solo y dentro del servidor, pero no restaura los usuarios de la base de datos y toda restauración sobrescribe (⚠️ tu investigación); para restaurar hay que haber borrado antes `staging.` para que quepa.

**Qué anotar de producción antes de cualquier cambio** (⚠️ conviene hacerlo en cualquiera de las dos opciones): lista de usuarios y roles (incluidos los 4 editores y el usuario `makecom`, `00_CORE` §2 `[R]`); exportación de los ajustes de LiteSpeed Cache (el plugin trae «importar/exportar ajustes» ⚠️); ajustes de Limit Login Attempts y de WPMobile.app; versiones de WordPress, Avada y PHP. **Prefijo de las tablas:** el de producción puede no ser `wp_`; el `wp-config.php` de producción manda y la base de datos restaurada debe usar el mismo prefijo (🟨, dato 7).

**Plugins que no coinciden entre Local y producción** (`00_CORE` §1 `[R]` y Local): producción tiene WPMobile.app, Jetpack, Limit Login Attempts, Administrador Archivos WP y LiteSpeed Cache; Local tiene Avada, sus plugins (Core y Builder), ACF Pro y Code Snippets. ⚠️ Antes de lanzar hay que decidir qué plugins viven en la web nueva y llevarlos al ensayo para probar que no chocan.

### 3.1-bis Plugins de la web vieja: qué se queda y qué se va — 🟨

Propuesta a partir del dato 3; todo se prueba en el ensayo. (ACF Pro **no** está en la lista de producción: la web nueva lo trae y viene con la licencia de Avada, `00_CORE.md` §1 `[R]`.)

| Plugin | Propuesta | Por qué |
|---|---|---|
| Avada Builder y Avada Core | Se quedan (con la web nueva) | Imprescindibles; ambos en 7.16.4 ✅ |
| ACF Pro | Entra | La web nueva depende de él |
| Code Snippets | Se queda | Importadores, endpoint central y programas de Misa y Salmo |
| LiteSpeed Cache | Se queda | Caché; los ajustes se afinan después del lanzamiento (§3.8) |
| Limit Login Attempts Reloaded | Se queda | Protege la entrada al panel |
| WPMobile.app | Se queda; se activa solo al cambiar de web | Decisión de Carlitos |
| **Adapta RGPD** | **Decidir** | Es el aviso de cookies de la web vieja; la web nueva no tiene ninguno (el módulo de privacidad de Avada está apagado, `TIRITAITO_MUSIC_WEB_NUEVA.md` §13.3 A2 `[R]`). No soy abogado, pero con vídeos de YouTube y cualquier estadística conviene que lo valore quien lleve lo legal antes de lanzar |
| Administrador de archivos WP | Fuera | cPanel ya trae su Administrador de archivos; los plugins de este tipo son una puerta de entrada frecuente para ataques (⚠️ norma general) |
| Broken Links AIOSEO | Fuera | Es un revisor de enlaces rotos; consume recursos y Screaming Frog ya hace esa comprobación cuando se necesita (⚠️ por el nombre, parece el «Broken Link Checker» de AIOSEO) |
| Jetpack | **Decidir según el uso real** | Captura del 25 nov: activos Estadísticas, Formularios, Newsletter, Blaze, Jetpack AI, Protección contra fuerza bruta, Registro de actividad, CDN de recursos, Verificación de sitio, Bloques, API JSON y Avisos. Carlitos quiere usarlo para estadísticas. Si se queda: instalarlo y **reconectarlo** en la web nueva (la conexión se pierde con *swap*) y **apagar lo que no se use**, sobre todo el CDN de recursos (puede chocar con LiteSpeed y Avada), Blaze, AI, API JSON y Protección (ya lo hace Limit Login). Antes de decidir: mirar si **Newsletter** tiene suscriptores y **Formularios** mensajes guardados (al retirar la web vieja no viajan, ⚠️) y qué hay en **Verificación de sitio → Configurar** (puede guardar un código de Google) |

### 3.2 Base64 y el cambio de dominio — 🟥 (tu hipótesis, juzgada)

**Veredicto: confirmada (con fuentes oficiales de Avada y de WP-CLI), abierta en la parte práctica.**

| Pregunta | Respuesta | Estado |
|---|---|---|
| ¿Un search-replace de dominio entra en un Code Block de Avada? | **No.** Avada convierte el contenido del Code Block en una cadena Base64 por defecto y la decodifica al pintar la página (✅ documentación oficial de Avada, elemento Code Block y opción «Code Block Encoding»). En Base64 el texto `tiritaito-real.local` no aparece escrito tal cual. WP-CLI trata de forma inteligente los datos serializados de PHP (✅ manual de WP-CLI), pero su documentación no menciona decodificar Base64, así que no los toca | ✅ |
| ¿Importa? | **Solo si algún Code Block lleva una dirección absoluta de Local dentro.** Si no la lleva, el problema no existe | 🔲 se mide en la auditoría |
| ¿Qué más no se arregla solo? | (1) Direcciones con barras escapadas (`https:\/\/…`), que aparecen en datos tipo JSON: hay que correr el search-replace también con esa variante (⚠️). (2) Direcciones con `http://` frente a `https://` (⚠️). (3) Los archivos de estilo que Avada genera (hay que regenerarlos, ⚠️). (4) **Claves de arrays serializados:** por defecto el search-replace recorre los valores pero **no las claves** (hay una propuesta abierta en el repositorio de WP-CLI para añadirlo, ✅): un ajuste cuyo *nombre* contenga el dominio no se cambiaría. Poco probable aquí; se detecta buscando el dominio de Local en la base de datos después | ✅ (4) · ⚠️ resto |
| ¿Y lo que **sí** se arregla solo? | Las opciones de Avada (`fusion_options`), el Custom CSS y los datos de ACF están guardados como texto con estructura («serializado»), y WP-CLI lo maneja (✅). Herramientas útiles de WP-CLI (✅ manual): simulación (`--dry-run`), exportar el resultado a un archivo SQL sin tocar la base de datos, saltarse la columna `guid`, y un modo `--precise` para serializados complejos. **Ojo:** el catálogo dice que el CSS maestro tiene «URLs de relleno y del entorno Local en Tabs» (`CATALOGO_ELEMENTOS_AVADA.md` §5 ter `[R]`): quedarán cubiertas si están en el Custom CSS de Avada, pero conviene limpiarlas en el archivo maestro | ✅ |
| Code Block Encoding: ojo con el nombre | La opción se llama **«Disable Code Block Encoding»** (*Avada → Opciones → Avanzado → Características*) y debe estar **sin marcar**: con la codificación activada el contenido va en Base64 y se pinta tal cual. **Marcada** (codificación desactivada), el Code Block pasa a comportarse como un Text Block y WordPress puede insertar etiquetas y saltos de línea que rompen el JavaScript; Avada dice que el elemento solo funciona con la codificación activada (✅ documentación de Avada). ⚠️ El export del 14 nov tiene `disable_code_block_encoding: 1` (desactivada): comprobar en Local el valor actual. `audit-code-blocks.php` indica de cada bloque si está «en Base64» o «sin codificar» y avisa si hay mezcla | ✅ doc · ⚠️ valor actual |

**Qué hacer (sin escribir código):**
1. **Auditoría en Local (Álvaro, ~15 min):** localizar todas las páginas, Layouts, Off-Canvas y moldes con un elemento «Code Block»; abrir cada uno; mirar si lleva `tiritaito-real.local`, `tiritaito.local`, `localhost` o cualquier dirección absoluta. Alternativa más completa: una consulta a la base de datos que decodifique los bloques y busque el dominio (la redacto si lo confirmas; sería trabajo de Proyecto 2/11 según las reglas).
2. **Si hay alguno:** corregirlo **en origen** para que no dependa del dominio. Principio: ninguna dirección absoluta a mano; la dirección se toma de la propia página o de WordPress. Si requiere código nuevo, sigue el circuito de siempre (CSS/HTML pequeño → Proyecto 11; PHP o servidor → Proyecto 2).
3. **Si no hay ninguno:** anotarlo en el Cuaderno del Constructor como regla («los Code Blocks no llevan dominios absolutos») para que se mantenga así.
4. **Después de migrar:** repetir la búsqueda del dominio de Local en la base de datos de destino. El resultado esperado es «cero coincidencias» (en texto y en la variante con barras).

### 3.3 Raíz o `/blog/` en producción — 🟥

**No recomiendo sin el dato 1 (qué hay hoy en la raíz).** Lo que sí está claro:

| | A. Se queda en `/blog/` | B. Pasa a la raíz | C. Archivos en `/blog/`, dirección en la raíz (WordPress en su propia carpeta) |
|---|---|---|---|
| **URLs públicas** | `www.tiritaito.com/blog/…` | `www.tiritaito.com/…` | Raíz |
| **Qué cambia en Local ≠ producción** | **Se queda la diferencia** (Local en raíz, producción en `/blog/`): cada prueba futura vive con esa discrepancia | **Desaparece**: Local = producción | Parcial |
| **Enlaces escritos como `/algo`** | 🟥 **Se rompen** (apuntan a la raíz del dominio, no a `/blog/algo`). Hay que auditarlos en menús, botones y moldes | No se rompen | No se rompen |
| **301** | Solo los que cambian de dirección | **Todo lo que hoy está en `/blog/…` y siga existiendo** necesita redirección | Igual que B |
| **`WP_BASE` de la app y endpoints** | **Sin cambios** (`…/blog/wp-json`) | Cambia a `…/wp-json`: app V2, V1, exclusión de LiteSpeed (`/blog/wp-json/tiritaito/` → `/wp-json/tiritaito/`), cualquier documento | Cambia |
| **Lo que hay hoy en la raíz** | Sigue como está (hay que decidir si enlaza a la web nueva) | **Queda sustituido**: ¿hay algo que perder o que posicione en Google? | Igual que B |
| **Riesgo** | Bajo para el SEO (ya están indexadas las direcciones con `/blog/`); medio por los enlaces `/…` | Medio-alto por los 301 y por tocar la raíz | Alto: es la configuración más delicada (⚠️) |
| **Lectura limpia de la web** | Mala para quien la vea («/blog/» no es un blog) | Buena | Buena |

**Preguntas que decide el dato 1:**
- Si la raíz **no tiene nada que importe** (redirige a `/blog/` o está vacía): B es la opción limpia, pero cuesta más trabajo (301, `WP_BASE`, exclusión de caché). A cuesta casi nada y se puede cambiar a B más adelante con un plan de 301.
- Si la raíz **tiene otra web con tráfico** o contenido propio: A es la opción segura; B obligaría a decidir qué se hace con eso.
- El dominio es el mismo en todas las opciones: **no hay cambio de DNS**, lo cual simplifica mucho el lanzamiento y la vuelta atrás (§6).

**Auditoría de enlaces en Local (Álvaro, 🟥 si se elige A):** buscar en menús, Off-Canvas, botones, tarjetas y moldes todo enlace que empiece por `/` sin dominio. Se corrigen para usar enlaces completos con el dominio (que el search-replace sí cambia) o con rutas que respeten la carpeta. ⚠️ También conviene mirar el enlace de «volver» de la ficha de Música y el botón «‹ Todas las canciones» (`TIRITAITO_MUSIC_WEB_NUEVA.md` §17.4 `[R]`).

**Recomendación actualizada (con tus respuestas): opción B, la raíz.** La raíz es solo una redirección, Search Console no tiene datos que conservar y los enlaces repartidos no importan: no hay nada que perder y se gana que Local y producción tengan la misma estructura para siempre. El cambio de `WP_BASE` de la app V2 hay que hacerlo igual (V2 nunca ha usado producción), así que B no cuesta más ahí. **Lo que cuesta:** que todas las direcciones de `/blog/…` cambian de prefijo y necesitan 301 (§3.4). **Pendiente de mirar (§9.2, fila 1):** cómo está hecha la redirección de la raíz.

**Cómo sería con la opción B (plan cerrado):** hoy la web vieja vive en `public_html/blog` y un `.htaccess` de `public_html` redirige la raíz a `/blog`. El día D se retira `blog` del servidor (con copias fuera), se sustituye la redirección de la raíz por una **página de mantenimiento** mientras dura la jornada y, al promocionar, la web nueva ocupa `public_html` con su propio `.htaccess` de WordPress. Los 301 de `/blog/…` hacia las direcciones nuevas se cargan en la web nueva. **Antes de tocar nada hay que guardar una copia del `.htaccess` de la raíz y del de `blog`.** ⚠️ Es mi lectura de cómo está montado; se confirma con la fila 1 de §9.2.

### 3.4 Redirecciones 301 — 🟥/🟨

| Tema | Hallazgo | Estado |
|---|---|---|
| **Inventario de URLs viejas** | (1) Search Console → Rendimiento → Páginas: **la interfaz exporta como máximo 1.000 filas**; la API llega a 50.000 por día, sitio y tipo de búsqueda (✅ blog de Google Search Central, oct 2022). (2) El mapa de páginas de la web vieja (`/wp-sitemap.xml` o el de Jetpack, ⚠️). (3) Un rastreo de la web vieja con una herramienta gratuita (por ejemplo Screaming Frog, ⚠️ límite gratuito de 500 URLs a comprobar). Cruzar las tres: lo que posiciona **y** lo que existe | ✅ (1) · ⚠️ resto |
| **Sin datos de Search Console** | Dato 5: no hay ninguna propiedad registrada, así que **no existe lista de páginas que posicionan**. Se parte del rastreo con Screaming Frog (exportar: pestaña *Internal* → filtro *HTML* → *Export*; uso habitual de la herramienta) y del mapa de la web vieja (probar en el navegador `…/blog/wp-sitemap.xml` y `…/blog/sitemap.xml`, ⚠️). Con la opción B **todas** las direcciones `/blog/…` cambian de prefijo: una regla general `/blog/algo` → `/algo` cubre las que mantengan su nombre, y las demás se escriben una a una | ⚠️ |
| **Plugin Redirection: ¿solo para la migración?** | No: las redirecciones hay que mantenerlas al menos un año (✅ Google), así que el plugin (o las mismas líneas en `.htaccess`) se queda ese tiempo y después se puede quitar. Su ventaja es que registra los 404 y admite una regla general con patrón (⚠️). Se prueba en la fase B del día D antes de decidir | ⚠️ |
| **Método** | **Plugin «Redirection»** (⚠️; importa CSV, registra los 404, admite reglas con patrón); **`.htaccess`** (rápido, a nivel de servidor, pero un error afecta a toda la web); **snippet PHP** con una lista corta (válido hasta unas pocas decenas). Con LiteSpeed, `.htaccess` funciona (⚠️). **Recomiendo el plugin si hay más de ~30 URLs, y un snippet si son pocas** | ⚠️ |
| **Qué se redirige** | Solo lo que **cambie de dirección y tenga valor** (posiciona o tiene enlaces). No hace falta redirigir todo | ✅ (decisión de alcance, `MIGRACION_CONTENIDO.md` §2.A) |
| **Duración** | Google recomienda mantener las redirecciones **el mayor tiempo posible y, en general, al menos un año** (✅ guía de Google «mover un sitio con cambios de URL», citada por la prensa especializada). Mejor evitar cadenas de redirecciones (A→B→C) y apuntar siempre al destino final | ✅ |
| **Prefijos de los tipos propios (decisión pendiente «antes de lanzar»)** | `episodio` y `temporada` tienen el prefijo apagado (`PODCAST_ESTRUCTURA.md` §3.1 y §9 nº 4 `[R]`): una ficha vive en `/titulo-del-episodio/`. Una página y un episodio con el mismo título **compiten por la misma dirección** y una de las dos puede quedar inalcanzable (⚠️: WordPress da prioridad a las reglas de las páginas). Lo mismo puede pasar con `cancion`, `viacrucis` y `video_seminario` si se importan con la raíz libre (⚠️, no lo he comprobado) | 🟨 ⚠️ |
| **Prefijo de las taxonomías** | Hoy `/categoria_musica/…`; el propio informe dice «quizá `/musica/`» y que cambiarlo después rompe enlaces (`TIRITAITO_MUSIC_WEB_NUEVA.md` §17.5 nº 5 `[R]`) | 🟨 ✅ el dato |
| **Enlaces ya compartidos** | Los que apuntan a la web vieja se salvan **solo si** hay 301. Los de la web nueva aún no existen en público: **cambiar prefijos hoy es gratis**. Tras el lanzamiento, un cambio exige 301 de por vida | ✅ lógica |
| **Enlaces `?mp_play=` de Tiritaito Music** | El módulo viejo los usaba y **desaparecen** (`TIRITAITO_MUSIC_WEB_NUEVA.md` §9.2 `[R]`: se sustituyen por la dirección de cada ficha). Si hay QR o enlaces repartidos, llevarán a la portada de Música, no a la canción (los parámetros de consulta se pueden redirigir con regla, ⚠️, pero no a la canción concreta sin una tabla de equivalencias) | 🔲 dato 6 |

**Mi recomendación sobre los prefijos (decisión tuya, ver §4):** poner un prefijo corto y propio a cada tipo antes del lanzamiento (por ejemplo uno para episodios y otro para canciones; los nombres los decides tú). Cuesta una vez, elimina las colisiones y facilita las reglas de caché y de SEO. Tras cambiarlo, guardar de nuevo los enlaces permanentes (*Ajustes → Enlaces permanentes → Guardar*, ⚠️) y volver a comprobar.

### 3.5 Licencia y versión de Avada — 🟨

| Tema | Hallazgo | Estado |
|---|---|---|
| **Cómo está hoy** | ✅ FAQ de Avada (5 feb 2026): con cada código de compra se registra **un sitio** y **un sitio de staging** de ese dominio. Local (`.local`) califica como staging por patrón (`GUIA_AVADA_LOCAL.md` §1 `[R]` y FAQ) | ✅ |
| **¿La web vieja se ve afectada?** | ✅ El registro liga el dominio al código de compra. Si la web nueva se lanza **en el mismo dominio**, sigue siendo el mismo sitio vivo. Para liberar o mover un registro se usa la cuenta My Avada → Licencias, con el icono de desvincular (✅ FAQ y respuestas de su soporte). **Riesgo real:** usar la misma licencia en dos sitios vivos la **bloquea** (✅ FAQ): por eso el ensayo debe ser un subdominio que cuente como staging, **nunca** uno con otro nombre. La FAQ no menciona si importa la ruta (`/blog/`): 🔲 | ✅ · 🔲 ruta |
| **Subdominio de ensayo** | ✅ Cuentan como staging los subdominios que empiezan por `dev.`, `local.`, `staging.`, `stage.`, `test.`, `wpdev.`, `webdev.` o `devsite.` (FAQ de Avada). **Pero solo hay un cupo de staging por licencia** (✅) y Local ya lo ocupa. Qué ocurre al registrar un segundo es ⚠️ 🔲 (puede rechazarlo o pedir liberar el de Local). Tres salidas: (a) desvincular Local en My Avada mientras dure el ensayo y volver a registrarlo después; (b) abrir un ticket al soporte de Avada contando el caso; (c) ensayar sin registrar: la FAQ dice que el registro desbloquea Live Builder, Layout Builder y otras funciones (✅), así que probablemente se vería pobre al editar (⚠️) | ✅ cupo · 🔲 comportamiento |
| **Qué viaja con la base de datos** | El estado del registro vive en la base de datos (⚠️); al restaurarla en otro dominio, Avada puede mostrar «sin registrar» y pedir reactivar. Previsto en el ensayo | ⚠️ |
| **Versión de Avada y de PHP** | ✅ Carlitos (nov): producción y Local están en **Avada 7.16.4** con los plugins actualizados (corrige el 7.16.3 de `04_ENTORNO_LOCAL.md`, que habrá que actualizar). PHP: mirar la versión de producción en cPanel y la de Local (en la app Local, resumen del sitio) y poner en el subdominio y en la web nueva **la misma que Local** | ✅ Avada · 🔲 PHP |
| **Licencia: salida elegida** | ✅ Carlitos: **desvincular Local en My Avada mientras dure el ensayo** y volver a registrarlo después. La ruta hoy es `/blog/`; si pasa a la raíz, la FAQ no dice si importa (🔲): en el peor caso se reactiva desde My Avada | ✅ |
| **PHP** | Comprobar que Raiola usa una versión de PHP compatible con Avada 7.16.3 y con ACF Pro; que sea la **misma o más reciente** que la de Local (⚠️) | 🔲 dato 2 |

### 3.6 Importadores en producción (cron, claves, cuota, 30 días) — 🟥

| Tema | Hallazgo | Estado |
|---|---|---|
| **WP-Cron en Raiola** | Raiola trabaja con cPanel (✅ su blog), que incluye «Tareas cron» para crear un cron real. El patrón habitual es crear **primero** el cron de servidor que llame a `wp-cron.php` y **después** desactivar WP-Cron en `wp-config.php` (✅ guías de Kinsta y de otros hostings con cPanel; coincide con la norma del repo). Que Raiola **bloquee** `wp-cron.php` sigue sin respuesta: no hay documentación suya localizada (`PODCAST_ESTRUCTURA.md` §13.2 `[R]`). Sabemos que `/wp-admin/` está bloqueado para el público y `admin-ajax.php` para usuarios no registrados (`00_CORE` §1 `[R]`) | ✅ cPanel · 🔲 bloqueo |
| **Cómo comprobarlo (sin esperar a producción)** | En el **ensayo** (mismo servidor, mismas reglas): (1) *Herramientas → Salud del sitio*: mira el resultado de «petición de bucle invertido» y de «eventos programados» (⚠️); (2) un plugin de inspección de cron (WP Crontrol): programar un evento de prueba para dentro de 5 minutos y ver si se ejecuta (`PODCAST_ESTRUCTURA.md` §13.2 `[R]`); (3) comprobar a mano que `…/wp-cron.php` responde | ⚠️ |
| **Cron real** | Escalón 2a (recomendado en el repo): dejar WP-Cron y añadir un «despertador» que llame a `wp-cron.php` cada pocos minutos. Escalón 2b: desactivar WP-Cron en `wp-config.php` y dejar solo el cron real. **No desactivar WP-Cron hasta tener el cron real confirmado** (`PODCAST_ESTRUCTURA.md` §13.2 `[R]`). Si el sitio está en `/blog/`, la ruta es `/blog/wp-cron.php` | ✅ `[R]` |
| **Eventos programados que migran con la base de datos** | Las tareas del podcast (04:30) y de vídeos (05:15) están guardadas en la base de datos y **migrarían con ella** (⚠️). Al primer visitante empezarían a ejecutarse. Por eso: **instalar la clave de YouTube y revisar el estado de los importadores antes de abrir el sitio**, y probar con el botón «Simular» (✅ existe, `TIRITAITO_MUSIC_WEB_NUEVA.md` §6.8) | ⚠️ |
| **Clave de YouTube de producción** | Constante `TT_YT_API_KEY` en `wp-config.php`, **distinta de la de Local**, restringida solo a «YouTube Data API v3», sin restricción de aplicación, en un proyecto de Google Cloud propio (`TIRITAITO_MUSIC_WEB_NUEVA.md` §4.3–4.4 `[R]`). **Nunca** copiar la de producción a Local ni a copias de Local. Pregunta pendiente heredada: si Raiola permite editar `wp-config.php` (la A8 del repo). El plugin «Administrador Archivos WP» de producción puede servir (⚠️) | ✅ `[R]` · 🔲 permisos |
| **Salida a internet** | Que el servidor pueda llamar a `googleapis.com` y a los feeds de `anchor.fm` (prueba A8, aún pendiente: «la hace Carlitos con la web vieja», `TIRITAITO_MUSIC_WEB_NUEVA.md` §13.3 `[R]`). **El ensayo permite hacerla ya, en el mismo servidor** | 🔲 |
| **Salida a internet (ampliada)** | Además de `googleapis.com` y `anchor.fm`, hace falta salida hacia **Evangelizo** (lecturas y número del salmo). Añadirlo a la prueba A8 y a la pregunta a Raiola. **Pendiente de Carlitos:** confirmar con Evangelizo que el uso está permitido (`conecta_estructura.md` §3.3 `[R]`) | 🔲 |
| **Límite de tiempo de PHP** | Según tu investigación, `max_execution_time` es de 30 s por defecto y `max_input_time` de 60 s (⚠️ cifras no publicadas por Raiola). **Los importadores trabajan con un presupuesto de 25 s por pasada** (`PODCAST_ESTRUCTURA.md` §5 y `TIRITAITO_MUSIC_WEB_NUEVA.md` §6.8 `[R]`): con un límite de 30 s el margen es de solo 5 s y una descarga lenta del feed podría cortar el proceso a medias. Raiola recomienda 300 s para uso normal y dice que se ajusta desde «Seleccionar versión PHP» en los productos con cPanel (✅ ayuda de Raiola). **Subirlo en producción** y probarlo en el ensayo. Con 1024 MB de RAM, 80 % de una CPU y 200 IOPS (⚠️ tu investigación), medir en el ensayo el tiempo real de la importación | 🟨 ✅ el ajuste |
| **Tareas programadas: ahora son cuatro** | Podcast (04:30), vídeos (05:15), lecturas de Misa (cada hora) y Salmo del día (cada hora y a las 00:05 hora de Madrid) (`conecta_estructura.md` §3.3, §3.4 y §5.2 `[R]`). Todas dependen de WP-Cron, que despierta con visitas. Con cPanel (✅ Raiola) se puede crear un cron real que llame a `wp-cron.php` y a la dirección `/wp-json/tiritaito/v1/salmo/sync` (⚠️). **Zona horaria:** las lecturas comparan la fecha en hora de Madrid; comprobar *Ajustes → Generales* (zona `Europe/Madrid`; viaja con la base de datos, pero verificarlo) y a qué zona está el reloj del cron del servidor (⚠️) | 🟨 ⚠️ |
| **Decisión sobre el reloj** | ✅ Carlitos: **dejar WP-Cron como está** y no crear un cron real por anticipado. Se prueba en el ensayo (Salud del sitio y un evento de prueba); solo si las tareas no salen a su hora, o tras el lanzamiento el semáforo o el Salmo van tarde, se añade un cron de cPanel. El motivo de fondo (⚠️): con caché de página, muchas visitas se sirven sin pasar por WordPress y no despiertan el reloj | ✅ |
| **Cuota** | ≈ 15–20 unidades al día de 10.000 (≈ 0,2 %) (`TIRITAITO_MUSIC_WEB_NUEVA.md` §4.2 `[R]`). Un subdominio de ensayo que también sincronice **gasta cuota de la misma clave**: con una clave compartida no es problema (1.700 unidades aunque se pulsara 100 veces al día, `[R]`) | ✅ `[R]` |
| **Regla de los 30 días** | El importador refresca a diario, vacía las retiradas a los 25 días y avisa a 10 (amarillo) y 20 (rojo) (`00_CORE` §3.6 `[R]`). **Efecto del lanzamiento:** los `vid_comprobado` que viajan desde Local pueden ser antiguos si Local no sincroniza en las semanas previas. **Hacer una sincronización manual en Local en los días antes de exportar**, y otra en producción en cuanto esté la clave. Las fichas en borrador (retiradas) cuyo vídeo no se pueda confirmar se vaciarán a los 25 días, como está previsto | ⚠️ |
| **Feeds del podcast** | Pendiente heredado: cargar los feeds de los canales que faltan (`PODCAST_ESTRUCTURA.md` §14). Los de Santa Teresita y Novenas aún no han sido leídos. No bloquean el lanzamiento, pero decide si se lanza con 1 canal con feed (San Serafín) o con los que haya | 🔲 |
| **San Serafín** | ✅ Confirmado por Carlitos: su feed ya está en la entrada real (resuelve `PODCAST_ESTRUCTURA.md` §9 nº 5). Comprobar en Local que el importador del podcast muestra 36 / 36 episodios y ningún duplicado antes de exportar | ✅ |

### 3.7 Tokens, PIN, `WP_BASE` y CORS — 🟥

| Tema | Hallazgo | Estado |
|---|---|---|
| **Token de escritura** | Vive en un `define()` dentro del snippet del endpoint central (decisión de Carlitos, 26 julio 2026) (`04_ENTORNO_LOCAL.md` §3 `[R]`). **Si el sitio se migra entero, el token de Local llega a producción con el snippet.** Hay que **crear uno nuevo y distinto** y sustituirlo **antes** de activar el snippet en producción. Nunca se escribe en un documento ni en un chat | ✅ `[R]` |
| **Cómo se distribuye** | El token está en el HTML de la app V2 (riesgo operativo ya anotado, `00_CORE` §8 `[R]`). Cambiar el token implica **repartir un HTML nuevo a los editores** el día del lanzamiento. Es el momento natural de hacerlo: V1 se retira ese mismo día | ✅ `[R]` |
| **PIN** | Hoy `1234` (desarrollo). Es una barrera de pantalla en el navegador (`sessionStorage`, `00_CORE` §8 `[R]`), **no una seguridad real**: la protección real es el token. Cambiar el PIN antes de repartir la app, pero sin darle más importancia de la que tiene | 🟨 |
| **`WP_BASE` de la app V2** | Pasa de `https://tiritaito-real.local/wp-json` a la dirección real de producción (con o sin `/blog/`, §3.3). Se escribe en el HTML de la app antes de repartirla | ✅ `[R]` |
| **Token de lectura (GET)** | El token público de lectura de `/datos` aparece escrito en `00_CORE.md` §3.3. El repositorio es privado y es un token de lectura, pero conviene decidir si se **renueva** en producción, ya que está documentado (🔲 sin confirmar quién lo usa; está anotado en el propio documento como «probablemente `TT_READ_TOKEN`») | 🟨 |
| **Qué usa la app V1** | Mientras V1 viva, sigue usando el token y el endpoint de la web vieja. Si la web nueva se pone **en la misma dirección**, V1 empezará a hablar con el backend nuevo: Novedades ya es un CPT y Devocional vive en ACF. ⚠️ Puede escribir en claves antiguas o fallar. **V1 debe dejar de usarse el mismo día del cambio** (§3.10) | ⚠️ |
| **CORS** | El snippet central envía cabeceras CORS con prioridad 15 (`00_CORE` §3.3 `[R]`). Si la app se sirve **desde otro sitio** que la web (por ejemplo un archivo local o una página alojada fuera), el origen debe estar permitido. No he visto el PHP del snippet, así que no sé qué orígenes permite | 🔲 |
| **Ruta del semáforo** | `GET /tiritaito/v1/videos/estado` usa `TT_WRITE_TOKEN` si existe como constante; no verificado contra el snippet central (`00_CORE` §4 `[R]`) | 🔲 |
| **Datos del día** | Lo que hay hoy en producción (virgen, brisa, homilía, lenguas) **desaparece al retirar la web vieja** y no viaja a la nueva. Tras el lanzamiento, los editores cargan el contenido del día desde V2: avisar de la hora para minimizar el hueco (`MIGRACION_CONTENIDO.md` §2.B `[R]`) | ✅ `[R]` |

### 3.8 Caché LiteSpeed, Performance Wizard y Critical CSS — 🟨

| Tema | Hallazgo | Estado |
|---|---|---|
| **Exclusión del endpoint** | LiteSpeed Cache **cachea llamadas a la API REST** (✅ ficha del plugin), permite **excluir por dirección** (✅) y permite **exportar e importar sus ajustes** (✅). Producción excluye `/blog/wp-json/tiritaito/` (`00_CORE` §1 `[R]`). Con la opción B (raíz) la ruta pasa a ser **`/wp-json/tiritaito/`** (el borrador `AVADA_BASE.md` §6.4 aún cita la de `/blog/`). Con *overwrite*, los ajustes se pierden: exportarlos antes y reimportarlos | ✅ · ⚠️ |
| **Cabecera propia** | El endpoint ya envía `Cache-Control: no-store` (`00_CORE` §3.3 `[R]`), lo que ayuda pero no sustituye a la exclusión | ✅ `[R]` |
| **Purga al ocultar o mostrar una novedad** | El PHP intenta vaciar la caché al guardar; **sin probar con LiteSpeed real** (`GUIA_ANADIR_MOLDE_NOVEDADES.md` y `TIRITAITO_FOR_CREATORS_VERSIONS.md` §6 `[R]`). Se prueba en el ensayo: ocultar una novedad desde la app V2 y ver cuánto tarda en desaparecer | ⚠️ 🔲 |
| **Fichas y páginas con LiteSpeed** | El informe de Música ya avisa de que LiteSpeed puede guardar en caché las fichas (`TIRITAITO_MUSIC_WEB_NUEVA.md` §17.5 nº 12 `[R]`). Verificar que las páginas con contenido que cambia a diario (Conecta cada día, Novedades) se vacían a la hora o están excluidas | ⚠️ 🔲 |
| **Conecta cada día y la caché de página** | Las lecturas de Misa, el Salmo, la Virgen y la Brisa se pintan con contenido dinámico y cambian por tareas o por la app, **sin guardar la página**: la caché de página puede enseñar el día anterior (⚠️: no está comprobado que LiteSpeed purgue al guardar una página de ajustes de ACF ni tras una tarea programada). El propio documento ya lo anticipa (`conecta_estructura.md` §5.2 punto 8 `[R]`). **Propuesta:** excluir de la caché de página la entrada «Conecta cada Día» o darle un tiempo de vida corto, y excluir del minificado, combinado, aplazado y retraso de JavaScript los **cuatro** textos de los scripts de mejoras: `data-tt-sel` (selector de Conecta), `tt-ep-js` (vídeo/audio del episodio), `tt-marq-js` (títulos en marquesina) y `tt-santo-js` (Elige tu santo) (`AVADA_BASE.md` §6.4) | 🟨 ⚠️ |
| **Orden de optimización** | `[R]`: el Performance Wizard y el Critical CSS de Avada se reservan para el final (`GUIA_AVADA_LOCAL.md` §4.5, `ARQUITECTURA_Y_ROADMAP.md` Fase 4). **Orden propuesto:** (1) lanzar con los ajustes manuales que ya están decididos (§4.4 de la guía), **sin** Wizard ni Critical CSS; (2) una semana estable; (3) correr PageSpeed de referencia; (4) Performance Wizard; (5) Critical CSS; (6) comprobar. ⚠️ **No activar a la vez la optimización de CSS/JS de LiteSpeed y la de Avada**: se pisan y pueden romper el aspecto (⚠️ norma práctica general; probarlo en el ensayo) | ✅ `[R]` · ⚠️ |
| **Caché de Avada** | Tras el search-replace, hay que **regenerar los archivos de estilo y las cachés de Avada** y vaciar la caché de LiteSpeed y la de objetos (⚠️). Es un paso fijo de la checklist | ⚠️ |
| **Aviso heredado** | «JS Compiler is disabled…» apareció en Local; se probaba «Reset Avada Caches» (`GUIA_AVADA_LOCAL.md` §4.4 `[R]`). Revisarlo de nuevo en producción | 🔲 |

### 3.9 Orden de instalación de los snippets — 🟨

**Primero, qué hay que entender:** el importador de vídeos y el del podcast **no crean** tipos de contenido, taxonomías ni casillas (`PODCAST_ESTRUCTURA.md` §11 y `TIRITAITO_MUSIC_WEB_NUEVA.md` §6.3 `[R]`). Si el sitio se migra entero, todo eso (más los propios snippets, que se guardan en la base de datos de Code Snippets, ⚠️) llega ya montado. Si en cambio se montara un WordPress limpio en producción, habría que crear antes los tipos, la taxonomía y los grupos de casillas, y la pantalla de Estado diría qué falta.

**Orden propuesto (migración entera, en el ensayo y en el día D):**

| Paso | Qué | Por qué en este punto |
|---|---|---|
| 1 | Con el sitio **sin activar los importadores**: comprobar que los tipos, taxonomías, grupos de casillas y las Options Pages de ACF existen | Si falta algo, mejor verlo antes |
| 2 | Poner en `wp-config.php` la clave de YouTube de producción (`TT_YT_API_KEY`) | Los importadores la necesitan al arrancar |
| 3 | **Sustituir el token** en el snippet del endpoint central y activarlo | El endpoint de la app depende de él |
| 4 | Probar el endpoint con la app V2 (lectura y una escritura de prueba) | Antes de dejar que nada más escriba |
| 5 | Activar el importador del **podcast** y pulsar «Simular»; después «Sincronizar solo este» (un canal) | Es el que ya funciona; sirve de termómetro |
| 6 | Activar el importador de **vídeos**, «Simular», luego sincronizar. Revisar el Estado (semáforo) | Depende de la clave |
| 7 | Activar el snippet de **tipos de seminario** y ejecutar el relleno de una vez (`tt_sem_tipo_relleno=1`, `TIRITAITO_MUSIC_WEB_NUEVA.md` §17.2 `[R]`) | Necesita que las fichas de Seminarios ya existan |
| 8 | Activar **`tt-misa-lecturas.php`** y **`tt-salmo-del-dia.php`** (`conecta_estructura.md` §5.2 `[R]`). Con una migración de la base de datos entera, **el número de la entrada «Conecta cada Día» (3572 en Local) se conserva**: solo en un WordPress limpio habría que indicarlo en `tt_conecta_page_id`. Comprobar ese valor y que el grupo «Misa — Lecturas» está asignado a esa entrada | Dependen de esa entrada y de que el podcast **Salmos** ya esté importado |
| 9 | Pasar `tt-salmo-verificar-episodios.php` (solo lectura: dice si falta o sobra algún «Salmo N» del 1 al 150) y probar a mano `?tt_misa_ahora=1` y `/wp-json/tiritaito/v1/salmo/sync` | Antes de dejar actuar a las tareas programadas |
| 10 | Recién entonces comprobar el programador (próximas sincronizaciones) | Que no se ejecute antes de tiempo |

**Exportar e importar snippets sueltos:** Code Snippets (gratuito) exporta en **JSON** (para importarlo en otro sitio con el mismo plugin) o en **PHP** (✅ documentación de terceros que lo describe; verificar en la pantalla del plugin). Si no se migra la base de datos entera, es la vía; el código vive además en `apps/v2/` del repositorio, que es la copia de referencia (`README.md` `[R]`).

### 3.10 Retirada de V1 y vuelta atrás — 🟥/🟨

**La web vieja desaparece al lanzar la nueva** (decisión de Carlitos, 26 julio 2026, `ARQUITECTURA_Y_ROADMAP.md` §3 `[R]`). Con el plan cerrado, sale del servidor el **día D** y desde entonces solo existe en copias.

| Pieza | Qué hacer | Cuándo |
|---|---|---|
| **Web vieja (sitio)** | Sale del servidor en la fase A, con copias fuera comprobadas (§3.1). Se guardan **45 días** (copia propia en dos sitios más JetBackup mientras exista) | Día D |
| **App V1** | Retirar del reparto el HTML de V1 (`tiritaito-creators-v1-01.html`) **el mismo día** y repartir V2 con token, PIN y `WP_BASE` nuevos. Anotar V1 como retirada en `TIRITAITO_FOR_CREATORS_VERSIONS.md` §1 | Día D |
| **Proyecto 1 (claude.ai)** | Archivar o eliminar con la web vieja, **después** de los 45 días (`ORGANIZACION_EQUIPO_Y_HERRAMIENTAS.md` §2.1 `[R]`) | Después |
| **Medios de la web vieja** | Por defecto no se migran (`MIGRACION_CONTENIDO.md` §3 `[R]`). Al salir del servidor, las imágenes y audios viejos dejan de estar disponibles: si algún enlace externo apunta a ellos, se rompe (a Carlitos no le preocupan los enlaces antiguos) | Día D |

**Vuelta atrás (resumen; detalle en §6):**
- **Durante la jornada, antes de promocionar (NO-GO):** se borra `staging.`, se restaura la web vieja y se reabre. El tiempo depende de JetBackup o de la subida de la copia propia: se estima con la descarga cronometrada.
- **Después de lanzar:** solo dentro de las primeras 48 horas, y se pierde lo escrito en la nueva.
- Como el dominio no cambia, **no hay propagación de DNS** que esperar (✅).

### 3.11 SEO al lanzar — 🟥/🟨

| Tema | Hallazgo | Estado |
|---|---|---|
| **«Disuadir a los buscadores»** | 🟥 *Ajustes → Lectura*. **Local puede tenerlo marcado, y viajaría con la base de datos.** Comprobar en la web migrada **antes y después** de abrir. Lo contrario en el ensayo: marcado | ⚠️ |
| **Ensayo privado de verdad** | La casilla anterior es una petición, no un bloqueo. El ensayo debe llevar además **contraseña a nivel de servidor** (autenticación HTTP) y estar fuera del mapa de páginas | ⚠️ |
| **Mapa de páginas** | WordPress genera `/wp-sitemap.xml` por defecto (⚠️). Si en producción Jetpack ofrece su propio mapa, no mezclar los dos. **Las fichas de vídeo ya salen del mapa y llevan `noindex`** (importador v1.1/1.2, `[R]`); **los episodios y temporadas del podcast no se han decidido** (𝟏 decisión §4) | ⚠️ · 🔲 |
| **`robots.txt`** | WordPress genera uno virtual. En producción puede existir un archivo real que lo sustituya (🔲 dato). Comprobar que no bloquea la web nueva y que apunta al mapa correcto | 🔲 |
| **Search Console** | ✅ Hoy no hay ninguna propiedad registrada (dato 5): no hay histórico que conservar. **Después de lanzar**, crear una propiedad de «prefijo de URL» para `https://www.tiritaito.com/` y verificarla subiendo a la raíz el archivo HTML que entrega Google, con el Administrador de archivos de cPanel (no hace falta DNS). Sirve para ver qué páginas ve Google, los errores y qué búsquedas llegan. «Cambio de dirección» no aplica (✅) | ✅ |
| **Tras abrir** | Enviar el mapa nuevo; inspeccionar con «Inspección de URL» las páginas clave (home, Hombres de Dios, Seminarios, Oraciones); vigilar los informes de «Páginas» y de errores 404 las semanas siguientes; la alerta de 404 masivos ya estaba prevista (`MIGRACION_CONTENIDO.md` §2.A `[R]`) | ✅ `[R]` |
| **Vista previa al compartir (WhatsApp, Telegram)** | Pendiente heredado: solo se puede comprobar en producción (hay etiquetas `og:` duplicadas de Avada y del importador; `TIRITAITO_MUSIC_WEB_NUEVA.md` §17.3 hallazgo 2 `[R]`). **El ensayo protegido con contraseña no sirve para esta prueba** (los rastreadores de WhatsApp no pasarían la contraseña). Se comprueba el día D, en las primeras horas | 🔲 |
| **Páginas que no deben salir** | Que no se indexen páginas de prueba (por ejemplo «TT — Santo de prueba»): limpiar en Local **antes** de migrar | 🟨 |

### 3.12 Otros riesgos que no pediste y que conviene tener presentes

| # | Riesgo | Por qué | Prioridad |
|---|---|---|---|
| X1 | **Usuarios y contraseñas** | Con *overwrite* los usuarios de producción desaparecen y quedan los de Local. Con cualquier opción hay que asegurar que **al menos una cuenta de administración tiene contraseña conocida** y que las cuentas de los editores existen. Con «Limit Login Attempts» y el bloqueo de `/wp-admin/` de Raiola, un error de contraseña puede dejarte fuera un rato | 🟥 |
| X2 | **Contenido mixto (`http`/`https`)** | Direcciones guardadas en `http://` provocan avisos de «no seguro». El search-replace debe cubrir `http://` y `https://` | 🟨 |
| X3 | **Jetpack** | La conexión con WordPress.com se pierde con *overwrite* y puede mostrar un aviso de «sitio duplicado» al cambiar la dirección (⚠️). Reconectar | 🟨 |
| X4 | **WPMobile.app** | La licencia es por sitio (`ORGANIZACION_EQUIPO_Y_HERRAMIENTAS.md` §7.3 `[R]`; política de staging sin preguntar al soporte). **No activarlo en el ensayo** hasta contestar esa pregunta | 🟨 |
| X5 | **Correo** | Si el sitio envía correos (formularios, avisos), comprobar remitente y entrega desde el servidor | ⬜ |
| X6 | **Subdominio con SSL** | Que Raiola emita certificado para el subdominio de ensayo (⚠️ lo hace automáticamente en muchos hostings; 🔲 comprobar) | 🟨 |
| X7 | **Límites de PHP** | Memoria, tiempo de ejecución y tamaño de subida: al restaurar un sitio grande pueden cortar el proceso a medias (⚠️) | 🟨 |
| X8 | **Contenido de prueba y archivos sobrantes de Local** | Entradas de prueba, copias de seguridad dentro de `wp-content`, archivos de registro | 🟨 |
| X9 | **Bloqueo de `/wp-admin/` y firewall** | Si el bloqueo del panel está en el `.htaccess` de la web vieja, una carpeta nueva **no lo tendrá** (el panel quedaría abierto) y restaurar archivos viejos lo traería de vuelta (⚠️). Copiar la regla al `.htaccess` nuevo, **sin bloquear `admin-ajax.php`** (se rompería el front) y con tu IP permitida. Imunify360 puede bloquear tu IP; Raiola tiene guía para desbloquearla (tu investigación) | 🟨 |
| X10 | **Copias de seguridad de Raiola (JetBackup)** | Incremental diaria; la retención exacta no está confirmada (una reseña de hace casi dos años habla de 15 copias). Se puede restaurar solo la base de datos, pero toda restauración sobrescribe y no restaura los usuarios de la base de datos (⚠️). No fiarse solo de ellas: copia manual descargada fuera del servidor | 🟨 |

**Decisiones de Carlitos sobre esta tabla:** X1 basta una cuenta de administración, pero **cambiar su contraseña nada más importar** (la de Local suele ser débil) y no usar el nombre «admin» · X2 y X3 se resuelven con el mismo cambio de direcciones hecho con `http` y con `https` (lo hace Álvaro) · X4 Jetpack y WPMobile.app solo se activan en la web nueva al cambiar · X5 la web no envía correos: se descarta · X6 el SSL del subdominio lo pone Raiola solo: basta mirar que sale el candado · X7 límites de PHP: §9.2, filas 5 y 6 · X8 limpiar Local antes de exportar · X9 y X10: §9.2, filas 7 y 12.

---

### 3.13 Cruce con los tres borradores de Avada (28 nov) — lo que choca o falta

*Los borradores `AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md` y `SISTEMAS_ACF.md` están pendientes de aprobación. No se archiva ni se borra nada hasta que Carlitos lo confirme. Esto es lo que habría que ajustar en ellos para que no contradigan el plan.*

| # | Dónde | Qué dice | Qué hace falta |
|---|---|---|---|
| 1 | `AVADA_BASE` §7.3 | El export del 14 nov tiene `disable_code_block_encoding: 1` | **Hallazgo nuevo (§3.2):** esa opción está *desactivando* la codificación. Con ella marcada, WordPress puede estropear el código de los Code Blocks. Comprobar en Local el valor actual y dejar bloques y opción coherentes **antes** de migrar. La auditoría ya distingue los dos modos |
| 2 | `AVADA_BASE` §6.4 | Excluir `/blog/wp-json/tiritaito/` | Con la opción B (raíz) es `/wp-json/tiritaito/`. Las cuatro exclusiones de JavaScript ya están en §3.8 |
| 3 | `AVADA_BASE` §7.1 | Versión de producción «sin comprobar» | **Confirmado por Carlitos:** producción y Local están en Avada 7.16.4, con plugins actualizados. Actualizar el borrador y `04_ENTORNO_LOCAL.md` (dice 7.16.3) |
| 4 | `AVADA_BASE` §6.3.2 y §7.4 | El CSS y el script del selector de Conecta no están en el archivo maestro | Al migrar la base de datos de Local, **viaja lo que esté pegado en Avada → Custom CSS**, no el archivo maestro. Antes de exportar hay que comprobar que lo pegado es lo bueno (idéntico al maestro, o el maestro actualizado con lo pegado). No hace falta «pegar el CSS maestro» en producción |
| 5 | `SISTEMAS_ACF` §7.2 y `conecta_estructura` §5.2 | «La entrada de Conecta tendrá otro ID en producción; indicarlo en `tt_conecta_page_id`» | **Con importación de la base de datos el ID (3572) se conserva.** Solo hay que **verificar** el valor y la asignación de los grupos «Misa — Lecturas» y «Conecta — Homilía» |
| 6 | `SISTEMAS_ACF` §8 | «ACF en producción: crear tipos, taxonomías y grupos» | Con la base de datos importada **llegan hechos**. Hay que comprobar que ACF Pro tiene la misma versión y guardar los enlaces permanentes. Solo habría que recrearlos en un WordPress limpio |
| 7 | `SISTEMAS_ACF` §8 y §4 | Limpiar «Santo de prueba» (contiene el feed de San Serafín); «mover San Serafín a su ficha real» | **Hecho:** el feed ya está en la entrada real (confirmado por Carlitos). Comprobar 36/36 episodios y borrar la entrada de prueba |
| 8 | `SISTEMAS_ACF` §4 y §8 | «Cron real en Raiola»; decidir `noindex` de episodios y temporadas | Decidido: dejar WP-Cron y probarlo en la fase B (§3.6); episodios y temporadas indexables (D5) |
| 9 | `AVADA_BASE` §7.9 | Limpiar relleno de Global Options | Pasa a requisito de salida (§5.0) y a la preparación de Local |


## 4. Decisiones que te tocan

| # | Decisión | Mi propuesta | Qué rehace si se cambia después |
|---|---|---|---|
| D1 | **Raíz o `/blog/`** | **B, la raíz** (propuesta firme tras tus respuestas; ver §3.3). Se confirma al mirar la redirección de la raíz (§9.2, fila 1) | Volver de B a A no hace falta; pasar de A a B más adelante costaría 301 y otro ensayo |
| D2 | **Cómo se hace el cambio** | ✅ **Retirada y restauración** (sustituye al *swap*, que no cabe en el disco): se retira la web vieja del servidor con copias fuera, se ensaya en `staging.` y, si sale bien, se promociona; si no, se restaura la vieja (§5 y §6) | — |
| D3 | **Prefijos de URL de los tipos propios** (episodio, temporada, canción, vía crucis, vídeo de seminario) | ✅ Carlitos: «sigo tus recomendaciones». **Propuesta concreta:** usar como prefijo el propio nombre del tipo, en singular y sin tildes: `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/`. No hay nada que inventar y no puede chocar con una página llamada «Rosario». Se aplica en los ajustes de enlaces permanentes de cada tipo en ACF (⚠️ nombre exacto del campo por comprobar en Local) y se guardan los enlaces permanentes | Después del lanzamiento: 301 de por vida por cada enlace compartido |
| D4 | **Prefijo de las taxonomías** (hoy `/categoria_musica/…`) | ✅ Misma regla, con guion en vez de guion bajo: `/categoria-musica/`, `/categoria-viacrucis/`, `/categoria-seminario/` | Igual que D3 |
| D5 | **Episodios y temporadas: ¿indexables?** | ✅ Por defecto, **sí a los dos** (no cuesta trabajo); las fichas de vídeo siguen `noindex`. Se revisa tras unas semanas de Search Console | Quitar o poner `noindex` es un ajuste |
| D6 | **Token y PIN** | ✅ Token de escritura **nuevo**; PIN sin cambios; token de lectura sin renovar (los datos que da son públicos y renovarlo no añade seguridad) | Renovar después obliga a repartir de nuevo la app |
| D7 | **Congelación de contenido** | ✅ **Toda la jornada**: la web pública está en mantenimiento desde la retirada hasta el final; los editores avisados con antelación | — |
| D8 | **Periodo de seguridad de la web vieja** | ✅ **45 días** con la copia fuera del servidor (copia propia en dos sitios más la de JetBackup mientras exista); el Proyecto 1 se archiva o elimina con ella. Ya no está «intacta en el servidor» por falta de espacio | — |
| D9 | **Medios de la web vieja** | Dejar los archivos en el disco; no migrar su biblioteca (asunción actual de `MIGRACION_CONTENIDO.md`, sin confirmar) | Reimportar después es posible |
| D10 | **Qué significa «listo»** («cuando Dios quiera» no es una fecha, pero sí se puede fijar un criterio de salida) | Proponerlo: lanzar cuando se cumpla la **lista de requisitos de salida** (§5.0), sin fecha obligatoria | Ninguno: es solo un criterio |
| D11 | **Propiedad de Search Console** | ✅ Crearla **después de lanzar**, con el archivo HTML (§3.11); antes no hay datos que aprovechar | — |
| D12 | **¿Subir de plan a uno con SSH (Hosting Elástico)?** | **No por ahora:** con el método A (SQL ya preparado desde Local) no hace falta SSH. Reconsiderar solo si el ensayo muestra que importar por phpMyAdmin es inviable. Comprobar antes el coste (tu investigación cita 29,95 € para el SSD Pro 2.0; el de Elástico, 🔲) | Cambiar de plan después no rehace nada, pero puede cambiar el servidor y sus ajustes |
| D13 | **Disco** | ✅ **No se amplía.** Se aceptan las horas de caída. La web vieja sale del servidor el día D | — |
| D14 | **Ensayo y lanzamiento en la misma jornada** | ✅ El día lo elige el equipo (un sábado, por ejemplo). Si el ensayo sale bien se promociona ese mismo día; si no, se vuelve a la web vieja y se elige otro | El único paso que no se ensaya es la promoción (cambio de `staging.` a `www.`): se reduce con el procedimiento idéntico y la lista de pruebas rápidas |

---

## 5. Checklist de lanzamiento (jornada única)

### 5.0 Requisitos para fijar el día (sin fecha; cuando se cumplan, el equipo elige día)

- [ ] **Copias de la web vieja:** JetBackup con copia reciente, copia propia (archivos y base de datos) en dos sitios y **abierta con éxito en Local**; descarga cronometrada
- [ ] Rastreo de Screaming Frog hecho y tabla de 301 preparada
- [ ] Local limpio; auditoría de Code Blocks sin `LOCAL !!`; plugins sobrantes fuera; contraseña de administrador cambiada
- [ ] **Los dos SQL (`staging.` y `www.`) generados**, con 0 coincidencias del dominio de Local, y `wp-content` empaquetado
- [ ] **Espacio:** medido el tamaño de la web nueva; tras retirar la vieja debe haber sitio para el zip y los archivos descomprimidos (el doble del tamaño de la web nueva)
- [ ] cPanel: PHP igual al de Local, `max_execution_time` en 300, `staging.` con SSL y contraseña, base de datos de ensayo y otra de producción creadas, `.htaccess` de la raíz y de `blog` guardados
- [ ] Clave de YouTube de producción creada; token de escritura nuevo; HTML de V2 listo con `WP_BASE` de producción
- [ ] Editores avisados de la fecha y de las horas de caída; página de mantenimiento preparada
- [ ] D3 y D4 (prefijos de URL) aplicados en Local; decidido Adapta RGPD y qué hacer con Jetpack
- [ ] «Disable Code Block Encoding» comprobado en Local y Code Blocks coherentes con él (lo muestra la auditoría)
- [ ] Decididas las fuentes de Google (`cdn` o Local) y el consentimiento de cookies (`AVADA_BASE.md` §4)
- [ ] Relleno de Global Options limpiado: mapa de Brooklyn, teléfono y email de ejemplo, copyright de Avada, slugs traducidos de Portfolio y FAQ, favicon
- [ ] CSS maestro: variables con `--` revisadas (traspaso a Proyecto 11) y lo pegado en Avada **idéntico** al archivo maestro, porque es lo que migra
- [ ] Valores en conflicto entre el catálogo antiguo y el export (Lightbox, búsqueda, compartir social, alto de la Page Title Bar, colores de breadcrumbs): decidido cuál es el buscado; migra lo que haya en Local
- [ ] Audio del Salmo comprobado en Safari de Mac y en un iPhone real; explicado el aviso «frenado: iba a retirar 22 de 64 fichas» del importador de música
- [x] Evangelizo: uso permitido (confirmado por Carlitos)

### 5.1 Antes del día (T–14 a T–1)

| # | Tarea | Quién |
|---|---|---|
| 1 | Diagnóstico de cPanel (§9.2): disco, tamaño de la base de datos, PHP, límites, JetBackup, bloqueo de `wp-admin` | Carlitos |
| 2 | Copias de la web vieja (§3.1) y **cronometrar la descarga** | Carlitos |
| 3 | Rastreo con Screaming Frog de la web vieja **mientras sigue abierta** | Carlitos |
| 4 | Anotar de producción: usuarios y roles, exportación de ajustes de LiteSpeed, Limit Login, WPMobile.app y versiones | Carlitos |
| 5 | Preparar Local con `PREPARAR_MIGRACION_LOCAL.md`; pasar `audit-code-blocks.php`; **generar los dos SQL** (`staging.tiritaito.com` y `www.tiritaito.com`) y empaquetar `wp-content` | Álvaro |
| 6 | Crear en cPanel: `staging.tiritaito.com` con SSL y contraseña, base de datos de ensayo y base de datos de producción | Carlitos |
| 7 | Crear la clave de YouTube de producción; generar el token de escritura nuevo; preparar el HTML de V2 | Álvaro + Proyecto 5 |
| 8 | Preparar la tabla de 301 y el método (Redirection o `.htaccess`) | Carlitos |
| 9 | Avisar a los editores y preparar la página de mantenimiento | Carlota |
| 10 | Blueprint y copia en la nube de Local el día antes (`GUIA_AVADA_LOCAL.md` §2 y §2.1 `[R]`) | Álvaro |

### 5.2 El día D

**T0 = hora de inicio** (sugerencia: a primera hora). **Hora límite de decisión: T0 + 6 h** (propuesta; ajustar con el tiempo real de la descarga y la subida medido antes).

**Fase A — Retirada**

| # | Paso | Quién | Si falla… |
|---|---|---|---|
| A0 | Desvincular Local en My Avada (para poder registrar `staging.`) | Carlitos | — |
| A1 | Avisar del inicio; nadie edita | Carlota | — |
| A2 | Copia fresca de la base de datos de la web vieja (y de lo que haya cambiado desde la copia de la víspera) | Carlitos | Parar |
| A3 | Poner la página de mantenimiento en la raíz (guardando el `.htaccess` original) | Carlitos | Parar |
| A4 | Comprobar que la copia propia es íntegra (tamaño, abre en Local) | Carlitos | Parar |
| A5 | Retirar la carpeta `blog` del servidor y comprobar el espacio libre | Carlitos | Si falta espacio: pasar a R |

**Fase B — Ensayo en `staging.tiritaito.com`** (pruebas detalladas en §7)

| # | Paso | Quién |
|---|---|---|
| B1 | Subir y descomprimir `wp-content`; crear el `wp-config.php` propio (con `DISABLE_WP_CRON` en `true`) | Carlitos |
| B2 | Importar el SQL de `staging.` por phpMyAdmin; guardar enlaces permanentes, regenerar Avada y vaciar cachés | Carlitos / Álvaro |
| B3 | Comprobar el acceso de administración, el registro de Avada (como staging) y que no queda el dominio de Local | Carlitos |
| B4 | Clave de YouTube, token y activación de snippets **en el orden de §3.9**, con «Simular» antes de sincronizar | Álvaro |
| B5 | Pruebas de contenido, de servidor y reloj, de V2, de caché, de 301 y de SEO (§7) | Álvaro + Carlota + Carlitos |
| B6 | **Apuntar todo cambio hecho en `staging.`** en una lista (se repetirá en la promoción) y los tiempos medidos | Álvaro |

**Punto de decisión (T0 + 6 h)**
- **GO** si: la web carga completa; el acceso de administración funciona; los importadores corren sin errores; V2 escribe y la caché no enseña datos viejos; los 301 de prueba redirigen; no queda ninguna dirección de Local.
- **NO-GO** si algo de lo anterior falla y no se resuelve en el tiempo que queda. No se promociona «a medias».

**Fase C — Promoción (solo si GO)**

| # | Paso | Quién | Si falla… |
|---|---|---|---|
| C1 | Mover el contenido de `staging.` a la raíz **dentro del mismo disco** (sin copiar) y crear el `wp-config.php` final con la base de datos de producción (con `DISABLE_WP_CRON` en `true`) | Carlitos | Pasar a R |
| C2 | Importar el SQL de `www.` en la base de datos de producción; aplicar la lista de cambios de B6; guardar enlaces permanentes; regenerar Avada; vaciar cachés | Carlitos / Álvaro | Pasar a R |
| C3 | **Cambiar la contraseña de administración** y comprobar `blog_public` (abierto); copiar al `.htaccess` la protección de `/wp-admin/` (sin bloquear `admin-ajax.php`) | Carlitos | **No abrir** |
| C4 | Registrar Avada en producción; poner el token de escritura nuevo y la clave de YouTube de producción | Carlitos | **No abrir** |
| C5 | Activar importadores en orden (§3.9) y **quitar `DISABLE_WP_CRON`** | Álvaro | Corregir |
| C6 | Cargar los 301; probar 10 direcciones viejas clave | Carlitos | — |
| C7 | Pruebas rápidas: home, 5 secciones, una ficha de santo, un episodio con audio, una canción con Lightbox, Novedades, Devocional; V2 con una escritura real | Álvaro + Carlota | Corregir o R |
| C8 | Quitar mantenimiento (dejar el `.htaccess` de WordPress); borrar `staging.` | Carlitos | — |
| C9 | Repartir V2 a los editores y **retirar V1**; recargar el contenido del día | Carlota / editores | — |
| C10 | Probar la vista previa de WhatsApp y Telegram con enlaces reales | Carlota | Anotar |
| C11 | Volver a vincular Local en My Avada; fin del mantenimiento y aviso a los editores | Carlitos | — |

**Fase R — Vuelta atrás (si NO-GO, o si algo grave aparece en C)**

| # | Paso | Quién |
|---|---|---|
| R1 | Borrar `staging.` (o la web nueva a medio promocionar) para liberar espacio | Carlitos |
| R2 | Restaurar la web vieja: **JetBackup** (carpeta y base de datos) o, si no sirve, subir la copia propia | Carlitos |
| R3 | Devolver el `.htaccess` original de la raíz (la redirección a `/blog`) y quitar el mantenimiento | Carlitos |
| R4 | Comprobar home, acceso y la app V1; vincular de nuevo Local en My Avada | Carlitos |
| R5 | Avisar a los editores; anotar qué falló y fijar otro día | Carlota / Carlitos |

### 5.3 Después

| Cuándo | Qué | Quién |
|---|---|---|
| T+1 h | Revisar errores del servidor y que ningún importador esté en rojo | Carlitos |
| **Primera noche** | Comprobar que el Salmo cambia tras la medianoche y que las tareas de las 04:30 y las 05:15 corren (es lo único que el día no pudo verificar) | Álvaro |
| T+1 día | Misa con la fecha de hoy; homilía; Ejército (y comprobar también el sábado); estado de importadores | Álvaro |
| T+1 día | Crear la propiedad de Search Console (prefijo de URL, archivo HTML) y enviar el mapa de páginas; mirar los 404 | Carlitos |
| T+3 días | Recorrido en móvil real de las páginas principales | Carlitos + Álvaro |
| T+7 días | Si todo está estable: PageSpeed de referencia, y **entonces** Performance Wizard y Critical CSS; afinar LiteSpeed (§3.8) | Álvaro |
| T+30 días | Revisar los 301 y los 404 que sigan apareciendo | Carlitos |
| T+45 días | Fin del periodo de seguridad: se pueden borrar las copias de la web vieja, **no antes**; archivar o eliminar el Proyecto 1 | Carlitos |

---

## 6. Plan de vuelta atrás

### 6.1 Antes de promocionar (en la jornada)
Es la **fase R** de §5.2. Los criterios de decisión son los del punto de decisión: si no se cumplen a la hora límite, se vuelve atrás sin discutir.

| Opción | Cuánto tarda | Notas |
|---|---|---|
| **JetBackup** (dentro del servidor) | Lo más rápido; ⚠️ depende de la retención y de que se pueda restaurar solo la carpeta y la base de datos | Hay que borrar `staging.` antes para que quepa; no restaura los usuarios de la base de datos |
| **Copia propia subida desde fuera** | Horas; **se estima con la descarga cronometrada** (la subida suele ser más lenta que la bajada, ⚠️) | Con miles de archivos pequeños es más lento que con pocos grandes |

### 6.2 Después de promocionar
- **Dentro de las primeras 48 horas:** se puede volver atrás **restaurando la web vieja** (se borra primero la nueva); se pierde lo escrito en la nueva. Criterios: la web no carga, no se puede iniciar sesión, V2 no puede escribir y no se arregla en una hora.
- **Pasadas 48 horas:** se corrige hacia delante; volver atrás ya no es razonable.
- Un importador en rojo o una sección secundaria caída **no** son motivo de volver atrás.

### 6.3 Qué se puede comprobar de antemano
La restauración completa no se puede ensayar sin retirar la web vieja. Lo que sí se hace antes: abrir la copia propia en Local (demuestra que es válida), cronometrar su descarga y mirar en JetBackup qué copias existen (fila 7 de §9.2).

---

## 7. Pruebas de la fase B (ensayo en `staging.`) y reparto

| Prueba | Quién | Resultado esperado |
|---|---|---|
| Subir y restaurar **cronometrando** cada paso | Carlitos | Tiempos anotados (sirven para la promoción) |
| Importar el SQL y comprobar que no queda el dominio de Local, ni en texto ni con barras escapadas | Carlitos | Cero coincidencias |
| Registro de Avada del subdominio (§3.5) | Carlitos | Registrado como staging |
| Recorrer cada sección en escritorio, tableta y móvil; buscar enlaces rotos y los escritos como `/…` | Álvaro + Carlota | Lista de fallos |
| Contenido dinámico: Novedades, Devocional, Hombres de Dios, Podcast, Música, Conecta cada día | Álvaro | Todo bien |
| Audio y vídeo: suenan; el Lightbox cierra y para | Álvaro | Bien |
| Servidor: salida a `googleapis.com`, `anchor.fm` y Evangelizo (pulsar «Sincronizar»); *Herramientas → Salud del sitio*; evento de prueba de cron | Carlitos | Todo sale |
| Clave de YouTube, token nuevo y snippets en orden (§3.9), con «Simular» antes de sincronizar | Álvaro | Estado verde |
| V2 apuntada a `staging.`: crear, editar, ocultar, mostrar y borrar una novedad; guardar Devocional; probar CORS | Álvaro + 1 editor | Todo funciona |
| Caché: ocultar una novedad y medir cuánto tarda; comprobar las exclusiones (Conecta cada Día y `/wp-json/tiritaito/`) | Álvaro | Tiempo anotado |
| 301: cargar la tabla y probar 10 direcciones viejas | Carlitos | Redirigen bien |
| SEO: `robots.txt`, mapa de páginas, `noindex` de fichas de vídeo | Álvaro | Como se espera |

**Lo que esta fase NO puede comprobar:** la vista previa real al compartir (la contraseña bloquea a WhatsApp y Telegram), el comportamiento de Google con los 301, la carga real de visitantes y el reloj a las horas reales (00:05, 04:30, 05:15). Esas se vigilan en C10 y en §5.3.

---

## 8. Qué habría que actualizar en otros documentos — solo propuesta, nada aplicado

*(Regla 7 del Proyecto: te lo digo antes de seguir y te pregunto si lo aplico ahora. No he tocado ningún documento.)*

| # | Documento | Qué cambiar | Cuándo |
|---|---|---|---|
| 1 | `MIGRACION_CONTENIDO.md` | Sustituir el aviso anticuado por un resumen que apunte a este informe: **la decisión de alcance sigue vigente; el plan de despliegue vive en este informe** | Cuando confirmes D1 y D2 |
| 2 | `04_ENTORNO_LOCAL.md` §5 y §7 | Rellenar «Cron de WordPress», «Versión de Avada» y la pregunta 3 con lo que salga del ensayo; añadir la fila «Raíz o `/blog/` — decisión» | Tras el ensayo |
| 3 | `00_CORE.md` §3.3 y §4 | Si D1 elige la raíz: cambiar rutas `/blog/wp-json` y la exclusión de caché; si D6 renueva el token de lectura, actualizarlo (solo el nombre, nunca el valor) | Después de D1 y D6 |
| 4 | `PODCAST_ESTRUCTURA.md` §9 nº 4 y §13.2 | Cerrar la decisión del prefijo (D3) y anotar la respuesta de Raiola sobre cron (fase B) | Tras D3 y la fase B |
| 5 | `TIRITAITO_MUSIC_WEB_NUEVA.md` §17.5 nº 2 y 5 | Cerrar A8 y el prefijo de la taxonomía (D4) | Tras la fase B y D4 |
| 6 | `TIRITAITO_FOR_CREATORS_VERSIONS.md` §1 y §5 | Marcar V1 como retirada el día D; anotar el `WP_BASE` de producción | Día D |
| 7 | `ARQUITECTURA_Y_ROADMAP.md` §4 (Fase 3 y 5) | Sustituir «🔲 falta documentar el despliegue» por una referencia a este informe | Cuando lo apruebes |
| 8 | `ORGANIZACION_EQUIPO_Y_HERRAMIENTAS.md` §2.1 | Fijar la fecha de archivo del Proyecto 1 según D8 | Después del día D |
| 9 | `README.md` | Si este informe se pasa a histórico tras el lanzamiento, indicarlo | Después del lanzamiento |
| 10 | `CUADERNO_DEL_CONSTRUCTOR.md` | Nueva regla: «Los Code Blocks no llevan dominios absolutos» (§3.2) | Tras la auditoría |
| 11 | `conecta_estructura.md` §5.1 y §5.2 | Cambiar «Tareas programadas: sin comprobar» (Raiola trabaja con cPanel, que tiene cron); aclarar que con una migración de base de datos entera el número de la entrada se conserva; añadir la zona horaria y el aviso de caché de página | Tras D1 y D2 |
| 12 | `VIDEOS_ESTRUCTURA.md` §14 y `README.md` | §14 cita las decisiones D1–D11; ahora existe **D12** (plan de Raiola y método de migración). Añadir la fila del documento nuevo al `README.md` | Cuando lo apruebes |
| 13 | `AVADA_BASE.md` §7 y §6.4, `SISTEMAS_ACF.md` §7.2, §8 y §4, `conecta_estructura.md` §5 | Ver §3.13: ocho puntos que chocan con el plan de migración (ID de la entrada de Conecta, tipos de ACF que ya llegan con la base de datos, versión de Avada, exclusiones de caché, opción de codificación de Code Blocks…). **Nada se archiva hasta que Carlitos apruebe los tres borradores** | Cuando apruebe los borradores |

---

## 9. Próximos pasos y preguntas abiertas

### 9.1 Próximos pasos (solo los necesarios)

| # | Quién | Qué |
|---|---|---|
| 1 | Carlitos | Mirar de una vez la tabla de §9.2 (sobre todo disco, JetBackup y `.htaccess`) y pasarme el resultado |
| 2 | Carlitos | Hacer la copia propia de la web vieja, abrirla en Local y **cronometrar la descarga** |
| 3 | Carlitos | Contestar: Jetpack (Newsletter, Formularios, Verificación de sitio) y Adapta RGPD |
| 4 | Álvaro | Preparar Local con `PREPARAR_MIGRACION_LOCAL.md`, pasar la auditoría, medir el tamaño de la web nueva y generar los dos SQL |
| 5 | Equipo | Cuando se cumpla §5.0, elegir el día |

### 9.2 Qué mirar en cPanel (todo junto; sin preguntar a soporte)

*Si algo de esta lista no aparece o no funciona, entonces sí se pregunta a Raiola. La salida a internet y el reloj no se preguntan: se prueban en el ensayo (pulsar «Sincronizar» en los importadores y mirar *Herramientas → Salud del sitio*).*

| # | Qué mirar | Dónde | Qué buscar y para qué |
|---|---|---|---|
| 1 | Cómo está la redirección de la raíz y dónde vive la web vieja | Administrador de archivos → `public_html` (en Ajustes, activar «mostrar archivos ocultos») → carpeta `blog` y archivo `.htaccess`; también *Dominios* o *Redirecciones* | Copiar el texto del `.htaccess` a un archivo de reserva; anotar qué carpetas hay. Decide cómo se retira y se sustituye la redirección (§3.3) |
| 2 | Las dos direcciones de WordPress | **En WordPress** (no en cPanel): *Ajustes → Generales* de la web vieja | Anotar «Dirección de WordPress» y «Dirección del sitio» |
| 3 | Espacio en disco | Inicio de cPanel → *Uso de disco* | Usado y límite; peso de `public_html/blog`. La web vieja y la nueva conviven 45 días: tienen que caber |
| 4 | Tamaño real de la base de datos | *Bases de datos MySQL* (columna de tamaño) o *phpMyAdmin* | ¿10 GB o 10 MB? Aclara el dato 4 |
| 5 | Versión de PHP y límites | *Seleccionar versión de PHP* → pestaña *Opciones* | Anotar la versión actual y `max_execution_time`, `memory_limit`, `upload_max_filesize`, `post_max_size`, `max_input_vars`. **Poner `max_execution_time` en 300** y la versión igual a la de Local. Para saber qué pide Avada: *Avada → Estado del sistema* (marca en rojo lo que falta) |
| 6 | Tamaño máximo de importación | *phpMyAdmin* → pestaña *Importar* | Aparece «tamaño máximo de archivo»: el SQL de Local tiene que caber (se puede comprimir) |
| 7 | Copias de seguridad de Raiola | *JetBackup* → *Copias* | Cuántas fechas hay disponibles = retención real |
| 8 | Se puede crear otra base de datos y usuario | *Bases de datos MySQL* | Se crea la del ensayo (`…_ensayo`) con un usuario con todos los privilegios |
| 9 | Subdominio con SSL | *Dominios* | Crear `staging.tiritaito.com`; mirar su carpeta y que salga el candado (el SSL lo pone Raiola solo) |
| 10 | Contraseña de carpeta | *Privacidad de directorios* | Proteger la carpeta del subdominio |
| 11 | Existen las tareas cron | *Tareas cron* | Solo mirar que la sección existe (no se crea nada) |
| 12 | Regla que protege `/wp-admin/` | `.htaccess` de la carpeta `blog` (buscar «wp-admin»); icono *Imunify360* si aparece | Copiar las líneas al `.htaccess` de la web nueva, **sin bloquear `admin-ajax.php`**; ver si tu IP está permitida |
| 13 | Zona horaria | **En WordPress**: *Ajustes → Generales* | Que ponga `Europe/Madrid` |
| 14 | Qué usa Jetpack | **En WordPress**: *Jetpack* | Qué funciones están activas (decide si se quita) |

### 9.3 Preguntas abiertas del informe

| # | Pregunta | Bloquea a |
|---|---|---|
| 1 | ¿Qué hay hoy en la raíz de `www.tiritaito.com`? | D1 y todo el §3.3 |
| 2 | ~~¿Raiola permite *swap*?~~ **Ya no hace falta** (Plan cerrado): no hay dos webs a la vez | — |
| 3 | ¿Cómo se resuelve el único cupo de staging de la licencia (Local lo ocupa)? ✅ Resuelta: desvincular Local al empezar la jornada (A0) y volver a vincularlo al terminar (C11 o R4) | — |
| 4 | ¿Bloquea Raiola `wp-cron.php`? | Los importadores diarios |
| 5 | ¿Algún Code Block lleva el dominio de Local dentro? | §3.2 |
| 6 | ¿Qué enlaces escritos como `/…` hay en Local? | §3.3 si se queda en `/blog/` |
| 7 | ¿Existen QR o enlaces repartidos de la web vieja? | §3.4 |
| 8 | ¿Cuánto pesa producción y cuánto tarda restaurar? | Los tiempos del día D |
| 9 | ¿El token de lectura de `/datos` se renueva o no? | D6 |
| 10 | ¿La licencia de Avada distingue la ruta (`/blog/`) o solo el dominio? (la FAQ habla de dominio; la ruta no se menciona) | §3.5 |

---

## 10. Fuentes consultadas el 20 de noviembre de 2026

| Para… | Fuente (consultada) | Qué confirmó |
|---|---|---|
| search-replace y datos serializados | Manual de WP-CLI, `developer.wordpress.org/cli/commands/search-replace/`; repositorio `wp-cli/search-replace-command` | Maneja serializados; no cambia claves primarias; opciones `--dry-run`, `--export`, `--skip-columns=guid`, `--precise`; las claves de arrays serializados no se reemplazan por defecto (propuesta abierta `--replace-keys`) |
| Code Block de Avada | `avada.com/documentation/code-block-element/` y `…/code-block-encoding-vs-not-encoding-option/` | Base64 por defecto, decodificado al pintar; opción «Code Block Encoding» debe estar activa |
| Licencia y staging de Avada | `classic.avada.com/documentation/avada-registration-and-licensing-faq/` (5 feb 2026) | Un sitio + un staging por licencia; lista de prefijos de subdominio; licencia bloqueada si se usa en varios sitios vivos; desvincular dominio desde My Avada → Licencias |
| Local: exportar y Connect | `wpengine.com` (guías sobre Local); `localwp.com/connect/` | Export en zip con archivos y base de datos; Connect solo con Flywheel y WP Engine; vía manual con Adminer y SFTP/cPanel |
| Raiola | `raiolanetworks.com/blog/instalar-wordpress/`, `…/blog/wp-cli/`, `…/ayuda/sftp-que-puerto-utiliza/` | cPanel e Installatron (copias y entornos de desarrollo/producción); WP-CLI preinstalado en Elástico y VPS; SSH solo en algunos planes (puerto 11022 en Elástico y CODE) |
| Raiola: SSH y límites de PHP | `raiolanetworks.com/ayuda/composer-php/` y `…/ayuda/optimizar-vps/` | Hosting compartido tradicional sin SSH; Elástico con SSH y WP-CLI; ajustes de PHP (tiempo máximo, subida) desde el selector de PHP de cPanel; recomienda 300 s de tiempo de ejecución |
| Cron real en cPanel | Guías de Kinsta y de otros hostings con cPanel | Patrón: crear el cron de servidor y después `DISABLE_WP_CRON` |
| 301 y mudanzas de sitio | `developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes`; `support.google.com/webmasters/answer/9370220` (Cambio de dirección) | Mantener redirecciones el mayor tiempo posible, al menos un año; Cambio de dirección solo a nivel de dominio |
| Search Console | `support.google.com/webmasters/answer/34592`; blog de Google Search Central (oct 2022) | Propiedad de dominio solo por DNS; prefijo de URL = solo ese prefijo; exportación de 1.000 filas en la interfaz y 50.000/día por API |
| LiteSpeed Cache | Ficha del plugin en WordPress.org y su documentación | Cachea la API REST; exclusión por URI; importar/exportar ajustes |
| Code Snippets | Documentación de terceros que lo describe | Exportación en JSON o PHP |

**Lo que NO se pudo comprobar con búsqueda y sigue abierto:** documentación de Raiola sobre bloqueo de `wp-cron.php`, límites de PHP y de importación, copias de seguridad y segunda base de datos; qué pasa en Avada al registrar un segundo staging; la política exacta de Jetpack al cambiar de dirección; las herramientas de search-replace de terceros.

---

*Para la mayor gloria de Dios · tiritaito.com*
