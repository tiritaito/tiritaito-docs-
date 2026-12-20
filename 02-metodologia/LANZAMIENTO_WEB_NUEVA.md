# TIRITAITO.COM — Lanzamiento de la web nueva (registro)
**Qué ocurrió el 9 de diciembre de 2026, cómo quedó y qué falta**
*Versión 3 · 18 de diciembre de 2026 · §1, §4.3, §4.5, §4.8, §4.9, §4.10, §4.13, §4.16 (nueva), §8, §9 y §11 actualizadas tras la app v2-15 y la optimización de rendimiento · Versión 2 del 9 de diciembre · Antes era el plan del lanzamiento; ahora es su registro. El plan original se puede ver en el historial de git.*
*Carpeta: `02-metodologia/`. La investigación previa sigue en `investigaciones/INVESTIGACION_MIGRACION_LANZAMIENTO.md`.*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Cómo usarlo

**La web nueva está publicada.** Este documento sirve para saber qué se hizo, entender por qué algo está como está y seguir lo pendiente. Los números de sección se mantienen casi como en el plan, para que las referencias de otros documentos sigan valiendo.

**Marcas:** ✅ hecho o confirmado · 🔲 pendiente o sin confirmar · ⚠️ deducido, conviene comprobarlo.

| Palabra | Qué significa |
|---|---|
| Producción | La web pública real, `www.tiritaito.com` |
| Staging (ensayo) | La copia de prueba en `staging.tiritaito.com` (ya cerrada) |
| `.htaccess` | Archivo del servidor que decide redirecciones y versión de PHP |
| `wp-config.php` | Archivo con la conexión a la base de datos y las claves de WordPress |
| PWA | Web que se puede instalar en el móvil como una app |
| JetBackup | El sistema de copias de Raiola |
| LiteSpeed Cache | El plugin que guarda una copia ya montada de cada página para servirla más rápido |
| Critical CSS | Los estilos mínimos para pintar lo primero que se ve (la «foto» de la parte de arriba de cada página) |

---

## 1. Qué pasó, en una página

✅ El **9 de diciembre de 2026** la web nueva pasó de Local a Raiola en **una sola jornada**. El ensayo en `staging.` se dio por bueno y la web se puso en la raíz del dominio. No hizo falta volver atrás.

```
Antes (4-8 dic)   cPanel preparado · staging. y dos bases de datos · wp-config y .htaccess listos
Día D (9 dic)     Ensayo en staging.  ──►  GO  ──►  Paso a producción (C1 a C10)
10-14 dic         App Creators en /Creators/ · v2-12 a v2-14
15-18 dic         Optimización de rendimiento (§4.16) · app v2-15 publicada
Hoy               Web publicada y optimizada · quedan comprobaciones (Sección 8)
```

| Resultado | Estado |
|---|---|
| Web nueva en `www.tiritaito.com` | ✅ |
| Web vieja (carpeta `blog`) retirada del servidor | ✅ El disco bajó unos 10 GB |
| Los 3 fallos aceptados al abrir | ✅ Arreglados (causas no anotadas) |
| App Tiritaito for Creators | ✅ Hoy en la **v2-15** (con Papa León), en `/Creators/` |
| Caché de páginas y Critical CSS | ✅ Configurados el 16 a 18 dic (§4.10 y §4.16) |
| Vista previa del enlace en WhatsApp y Telegram | 🔲 No se ve |
| Tiempos reales de subida, extracción e importación | No se apuntaron |

**Los 3 fallos aceptados y ya arreglados:**
1. El generador de citas no cargaba (error 403 en `wp-content/uploads/citas/citas-biblicas-cee.json`).
2. «Conecta cada día» no abría desde el menú.
3. «Volver a seminarios» daba error 404 (página no encontrada).

---

## 2. Datos de partida (7 de diciembre)

| Dato | Valor |
|---|---|
| Disco de Raiola | 27,66 GB usados de 30 (92 %) |
| `public_html` / `blog` | 18 GB / 10 GB |
| PHP | WordPress decía 8.4.28; el selector de cPanel mostraba 7.4 (mandaba la línea del `.htaccess`) |
| Límites de PHP | `max_execution_time` 30 · `memory_limit` 512 · subida y envío 128 MB |
| JetBackup | Copias diarias; retención anotada de una semana |

---

## 3. Decisiones: cómo quedaron

| # | Decisión del plan | Cómo quedó |
|---|---|---|
| D1 | Web nueva en la raíz | ✅ |
| D2 | Retirar la vieja y, si fallaba, restaurarla | ✅ Retirada; no hubo que restaurar |
| D3 | Direcciones `/episodio/`, `/temporada/`, `/cancion/`, `/viacrucis/`, `/video-seminario/` | 🔲 Sin confirmar que se aplicaran |
| D4 | Categorías con guion (`/categoria-musica/`…) | 🔲 Sin confirmar |
| D5 | Episodios y temporadas visibles en buscadores; fichas de vídeo no | 🔲 Sin comprobar |
| D6 | Clave de escritura nueva; PIN sin cambios; clave de lectura sin renovar | ✅ Clave renovada. **Cambió** la forma de repartirla (4.9). El PIN ya no existe (se quitó en la v2-10) |
| D7 | No publicar contenido durante la jornada | 🔲 Sin anotar |
| D8 | Guardar la web vieja 45 días | ✅ Copias en dos sitios · guardarlas hasta el **23 de enero de 2027** aprox. |
| D9 | No migrar las imágenes y audios de la web vieja | No se migraron. 🔲 La decisión nunca se confirmó (4.15) |
| D10 | Lanzar al cumplir los requisitos | ✅ Lanzada (no todos los pasos se hicieron como estaban escritos) |
| D11 | Search Console después de lanzar | 🔲 Pendiente |
| D12 | No cambiar de plan de hosting | ✅ No consta cambio |
| D13 | No ampliar el disco | ✅ No consta ampliación |
| D14 | Ensayo y lanzamiento el mismo día | ✅ |

**Decisiones nuevas, tomadas por el camino:**
- `staging.` **sin contraseña** de carpeta (4 dic). Sí tenía marcado «Disuadir a los buscadores».
- **No redirigir `/blog/` a secas** (4.6).
- La app **ya no lleva la clave dentro** (4.9).
- **Optimización de rendimiento tras el lanzamiento** (15 a 18 dic): caché de páginas, Critical CSS y ajustes de Avada (4.16). El Performance Wizard no se usa.

---

## 4. Cómo está montado, punto por punto

### 4.1 Método usado
Se preparó la web en `staging.` y después se **movieron sus archivos** a `public_html`. La base de datos de producción se importó desde `tiritaito-www.sql`.

⚠️ **Aviso para el futuro:** producción ya recibe contenido propio (editores e importadores). Importar encima la base de datos de Local borraría lo publicado.

### 4.2 Copias de la web vieja
| Qué | Estado |
|---|---|
| Base de datos `.sql` (descargada de JetBackup el 7 dic) | ✅ En dos sitios |
| `blog.zip` (archivos de la web vieja) | ✅ En dos sitios |
| Que las copias se abren bien | 🔲 Sin confirmar |
| Lista de usuarios de la web vieja (incluido `makecom`) | 🔲 Sin confirmar |

Las copias propias son las que cuentan: JetBackup, con una semana de retención, **ya habrá dejado de tener `blog`** ⚠️ (la carpeta se borró el 9 de diciembre). Por eso comprobar cuanto antes que las copias propias **se abren y están completas** sigue siendo lo más urgente de este punto.

### 4.3 Plugins
| Plugin | Estado |
|---|---|
| LiteSpeed Cache 7.9.5 | ✅ Instalado y configurado (16 dic; §4.10) |
| ACF Pro, FileBird Pro, The Events Calendar, Limit Login | ✅ Activos (los dos primeros y TEC, con la licencia de Avada) |
| Adapta RGPD (aviso de cookies), Jetpack, WPMobile.app | 🔲 No se ha anotado cómo quedaron |

### 4.4 Code Blocks y direcciones de Local
Avada guarda el contenido de los Code Blocks codificado, y el cambio masivo de direcciones no entra ahí. Si algo falla en un bloque con código, mirar primero si lleva dentro `tiritaito-real.local`. 🔲 Valor actual de «Disable Code Block Encoding» en producción (debe estar **sin marcar**).

⚠️ **Para pegar código nuevo** en un Code Block: en claro, en el campo propio del elemento; nunca dentro del shortcode en modo texto (rompió las pestañas de Conecta el 16 dic). Reglas en `AVADA_BASE.md` §6.1.

### 4.5 La raíz y el `.htaccess`

**El de antes:** mandaba `tiritaito.com`, `.net`, `.org` y `laparroquia.es` a `https://tiritaito.com/blog/` (sin www).

**El de ahora** (`htaccess-produccion-FINAL`):

| Qué hace | Estado |
|---|---|
| Usa PHP 8.4 | ✅ |
| Manda `.net`, `.org` y `laparroquia.es` a `www.tiritaito.com` | ✅ |
| Manda `tiritaito.com` sin www a www | ✅ |
| Deja que los otros dominios alojados en subcarpetas (`sagradafamilia.net`, `s2farquitectos.com` y otros) no pasen por WordPress | ✅ |
| Redirección de `/blog/algo` | Escrita pero comentada (apagada) · 🔲 no se sabe si se activó |
| Protección de `/wp-admin/` | No lleva |
| **Reglas de LiteSpeed Cache** (caché de páginas y caché para móviles) | ✅ Las añade el plugin al activarlas (16 y 18 dic) |

🔲 **Revisar la protección de `/wp-admin/`.** El registro del día D dice que ni el `.htaccess` original ni el de `blog` la tenían. Una nota del 7 de diciembre decía que el de `blog` sí tenía reglas de `wp-admin`, y `00_CORE.md` dice que Raiola bloquea `/wp-admin/` a quien no ha entrado. Para salir de dudas: mirar la copia del `.htaccess` viejo y probar `/wp-admin/` desde una ventana privada.

⚠️ **Antes de tocar cualquier ajuste que escriba en el `.htaccess`** (caché móvil, caché del navegador, compresión Gzip): **copiar el archivo** desde cPanel → Administrador de archivos (con «mostrar archivos ocultos»). Carlitos tiene acceso a cPanel (✅ confirmado el 18 dic; algún documento anterior decía lo contrario por error), así que el archivo se puede restaurar.

### 4.6 Redirecciones y `/blog`
- `tiritaito.com/blog` da **404**. Es a propósito: muchos navegadores recuerdan la antigua redirección de la raíz a `/blog/`, y redirigir `/blog/` de vuelta podía crear un bucle.
- 🔲 Mejora: una página 404 amable, con un enlace a la portada.
- 🔲 Comprobar qué hace una dirección vieja como `/blog/algo`. Si da 404, los enlaces antiguos y lo que Google tenga guardado no llegan a la web nueva.

### 4.7 Licencia de Avada
La licencia permite un sitio real y uno de pruebas. 🔲 Sin confirmar: que producción esté registrada y que Local se volviera a vincular en My Avada (C11). La web usa hoy **Avada 7.17.3** (antes del lanzamiento era la 7.16.4; 🔲 quién y cuándo la actualizó).

### 4.8 Importadores y tareas automáticas
| Tarea | Cuándo | Estado |
|---|---|---|
| Podcast | 04:30 | 🔲 Comprobar la primera noche |
| Vídeos de YouTube | 05:15 | 🔲 Comprobar la primera noche |
| Lecturas de Misa | Cada hora | 🔲 Comprobar |
| Salmo del día | Cada hora y a las 00:05 | 🔲 Comprobar que cambia tras medianoche |
| Limpieza de archivos de la app | 03:30 | 🔲 Primera pasada real sin ver (`TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.4) |
| **Purga de la caché de LiteSpeed** | 00:30 (portada y «Conecta cada día») | ⚠️ Mirar un día que se ejecutó a esa hora |

`DISABLE_WP_CRON` (el freno de las tareas automáticas) se mantuvo activado hasta el paso C6; según Carlitos ya se quitó. 🔲 Comprobar que las tareas se ejecutan solas (Herramientas → Vídeos YouTube — Importador → Estado lo avisa si sigue activo). Con la caché, muchas visitas ya no llegan a WordPress y las tareas pueden retrasarse ⚠️: el **cron de cPanel** (cada 5 minutos llama a `wp-cron.php`) **se aplazó**; solo se retoma si el salmo o las lecturas no cambian solos tras medianoche. 🔲 Confirmar también la clave de YouTube propia de producción.

### 4.9 Tiritaito for Creators
*Sustituye lo que decía el plan sobre repartir un archivo HTML con la clave y la dirección dentro.*

| Tema | Cómo es ahora |
|---|---|
| Versión | ✅ **v2-15** (publicada el 18 dic; con Papa León y el PHP desplegado). Al lanzar eran la v2-10 y la v2-11 |
| Dónde está | `https://www.tiritaito.com/Creators/` (con **C mayúscula**). 🔲 Algún documento escribe `/creators/`: comprobar la ruta real en cPanel |
| Cómo se usa | Se instala como app (PWA) |
| La clave | Ya no va en el HTML. Cada editor la escribe al entrar y se guarda en su dispositivo. Es el valor de `TT_WRITE_TOKEN` del snippet. **El PIN ya no existe** |
| Si la IP se bloquea | 10 claves incorrectas en una hora bloquean esa IP 24 h; el código de desbloqueo (PUK) lo levanta (`TIRITAITO_FOR_CREATORS_VERSIONS.md` §7.3) |
| Actualizaciones | Sale un aviso de «Actualizar» (✅ comprobado) |
| Publicar una versión | El HTML se sube como `index.html` y también `sw.js` con `VERSION` cambiada |
| Módulo Recursos | Quitado |
| Caché | Las rutas `/wp-json/tiritaito/` **no se guardan nunca** en la caché de LiteSpeed; lo publicado desde la app se ve al instante (✅ probado el 16 dic) |

**Pendiente:**
- ✅ Clave de escritura renovada. Cada editor escribe la nueva al entrar.
- 🔲 Comprobar que la clave vieja ya no vale.
- 🔲 Comprobar que una clave inventada **no entra ni puede escribir** (y probar el bloqueo de IP y el PUK).
- 🔲 Probar en iPhone (instalación y selector de fecha y hora).
- 🔲 `.htaccess` en `/Creators/` para que `sw.js`, `index.html` y `manifest.json` no se guarden en caché (copiando antes el archivo).
- El HTML ya lleva `noindex, nofollow` (✅ visto en el código); 🔲 falta confirmar que no sale en buscadores.

La clave nunca se escribe en documentos ni en chats. El detalle de la app lo mantiene el Proyecto 5 en `TIRITAITO_FOR_CREATORS_VERSIONS.md`.

### 4.10 Caché (LiteSpeed)
✅ **Configurada el 16 de diciembre** (LiteSpeed Cache 7.9.5; caché para móviles el 18 dic). En resumen: caché de páginas de **1 hora**; sin caché para usuarios con sesión ni para la REST API; **excluidas** `/conecta-cada-dia/` y `/wp-json/tiritaito/` (esta, protegida además por el snippet `tt-cache-api.php`); el resto de funciones de LiteSpeed, apagadas; purga automática a las 00:30; ajustes exportados fuera del repositorio.

✅ Verificado: `/medios` sin clave da 401; `/datos` no entra en caché; lo publicado desde la app aparece al instante.

El **Critical CSS** está activo en toda la web desde el 17-18 dic. El **Performance Wizard no se usa**. Valores, marcha atrás y guía de uso: `00_CORE.md` §1.1 a §1.3 y `RENDIMIENTO_Y_CACHE.md`.

Orden cuando se cambie algo de Avada: *Reset Avada Caches* → *Purgar todo* en LiteSpeed → mirar en ventana privada.

### 4.11 Snippets: orden para reinstalar
Se guarda como referencia por si hubiera que montarlo otra vez:
1. Comprobar que existen los tipos de contenido y las casillas ACF.
2. Poner la clave de YouTube en `wp-config.php`.
3. Poner la clave de escritura en el endpoint central y activarlo. Probar con la app.
4. Importador del podcast: «Simular» y después sincronizar.
5. Importador de vídeos: igual. Después, tipos de seminario.
6. Misa y Salmo del día.
7. Snippet `tt-cache-api.php` (caché de la API).
8. Revisar las tareas programadas.

### 4.12 Retirada de la V1
🔲 La V1 se retira **con el OK de Carlitos**. Trabajaba contra la web vieja, que ya no está. El Proyecto 1 se archiva cuando venzan los 45 días.

### 4.13 Buscadores y enlaces compartidos
| Tema | Estado |
|---|---|
| «Disuadir a los buscadores» desmarcado en producción | ✅ Comprobado |
| Vista previa en WhatsApp y Telegram | 🔲 No se ve (solo el texto o enlace compartido) |
| Search Console (con el archivo HTML en la raíz) | 🔲 |
| Enviar el mapa del sitio | 🔲 |
| PageSpeed de referencia | ✅ Medido el 16 dic (partida) y de nuevo tras la optimización; cuadro en `00_CORE.md` §1.4. Los datos de usuarios reales se verán hacia el **14 de enero de 2027** |

### 4.14 Archivos del servidor

**Se movieron a `public_html`:** las 3 carpetas de WordPress, los archivos principales, `php.ini` y `.user.ini` (solo definen el registro de errores) y, **por error**, `tt-salmo-verificar-episodios.php`.

**No se movieron:** el `.htaccess` de staging, `.htaccess.avada-bak`, `.DS_Store`, `wp-config-sample.php`, `license.txt`, `readme.html` y el zip.

- 🔲 Borrar `tt-salmo-verificar-episodios.php` de `public_html` cuando Álvaro lo pase.
- ✅ Staging cerrado.

### 4.15 Contenido: qué viajó y qué no
| Qué | Qué pasó |
|---|---|
| Web nueva (contenido, diseño, ajustes) | Viajó desde Local |
| Entradas y páginas de la web vieja | No se migran: se rehicieron |
| Imágenes y audios de la web vieja | No se migraron. 🔲 `MIGRACION_CONTENIDO.md` dejaba abierto rescatar alguno (por ejemplo, audios de homilías): decidirlo **antes de borrar las copias** |
| Contenido del día (Virgen, Brisa, Homilía, Lenguas) | No viaja: lo cargan los editores |
| Otras PWAs de la web vieja | 🔲 Ver abajo |

**Otras PWAs.** La idea es servirlas desde carpetas de `public_html`. Falta saber la ruta antigua de cada una y su `manifest.json` (en concreto `start_url` y `scope`, que dicen dónde empieza la app y qué direcciones abarca). Las instaladas desde `tiritaito.com` sin www pueden verse afectadas por la redirección a www. ⚠️ Si alguna vivía dentro de `blog`, sus archivos solo estarán en las copias.

### 4.16 Optimización de rendimiento tras el lanzamiento (15 a 18 de diciembre)
*Resumen. El detalle está en `00_CORE.md` §1, `AVADA_BASE.md` §4 y `PLAN_RENDIMIENTO_WEB.md` (registro).*

| Fecha | Qué |
|---|---|
| 15-16 dic | Imágenes: quitados los 9 tamaños marcados (L) y umbral de imagen grande de 2560 a 1920 |
| 16 dic | **LiteSpeed Cache** instalado y configurado (§4.10). Avada: Block Styles Off, Preload Key Fonts ninguna, límite de 10 revisiones, Google Maps, Avada Slider y FAQs Off |
| 16-17 dic | **Conecta:** Video Preloading de Auto a None (global), selector de pestañas v3, imagen de Brisa con *Skip Lazy Loading* y *Fetch Priority High* |
| 17-18 dic | **Critical CSS** activado y generado en toda la web (🔲 Episodio y Temporada, pendientes de regenerar) |
| 18 dic | Caché para móviles de LiteSpeed activada |

Resultado (PageSpeed, móvil, laboratorio, una pasada, ruido de ±7): Inicio 81 → 88 y Conecta 50 → 91. Las causas principales en Conecta fueron un vídeo de 23 MB que el móvil descargaba entero, el script del selector que ocultaba Brisa tarde (saltos del pie) y la imagen principal cargada tarde.

**Cómo se trabaja desde ahora:** cambiar textos, audios, contenido del día o fotos no obliga a nada; cambiar el aspecto de la parte de arriba de una página, o tocar cabecera, menú, colores, letras o actualizar Avada, obliga a regenerar Critical CSS (`RENDIMIENTO_Y_CACHE.md`).

---

## 5. Lecciones

1. **Revisar los `wp-config.php` antes de subirlos.** El de staging tenía errores (una clave comentada con `//` y un `<<<` suelto) y daba pantalla en blanco.
2. **Usar siempre claves nuevas y aleatorias.** Staging y producción deben tener claves distintas.
3. **No pegar contraseñas ni claves en un chat.** Se pegaron por error la contraseña de la base de datos de ensayo y las claves de seguridad de staging. ✅ Staging ya está cerrado. Si esa contraseña se usara en otro sitio, hay que cambiarla allí también.
4. **Apuntar horas y tiempos.** No quedaron registrados.
5. **Anotar la causa al arreglar un fallo.** De los 3 fallos no la tenemos.
6. **Un cambio cada vez, con su marcha atrás anotada.** En la optimización se apuntó el valor anterior de cada ajuste de Avada y de LiteSpeed: así se pudo diagnosticar sin miedo.
7. **El código en un Code Block se pega en claro, en el campo del elemento.** Pegar código normal en el shortcode en modo texto rompió las pestañas de Conecta (16 dic).

---

## 6. Lo preparado antes del día

✅ Subdominio `staging.` con certificado SSL · dos bases de datos (ensayo y producción) · base de datos vieja descargada · `wp-config` de staging y de producción · `.htaccess` de producción.

---

## 7. El día D: orden real

**Ensayo en `staging.`**
- El paso B1 (PHP y tiempo máximo) **se saltó**. Aun así, staging usaba PHP 8.4.28 gracias a su propio `.htaccess` (bloque que traía cPanel, bloque `PHP_VERSION` de Raiola y bloque de WordPress).
- 🔲 `max_execution_time` no se subió a 300 (confirmar). Los importadores trabajan en tandas de 25 segundos y el límite anotado era 30.
- Resultado: **GO**.

**Paso a producción.** El cambio respecto al plan fue dejar el `.htaccess` para después.

| Paso | Qué se hizo |
|---|---|
| C1 | Mover los archivos de staging a `public_html`, sin `.htaccess` |
| C2 | Crear un `wp-config.php` nuevo de producción |
| C3 | Importar `tiritaito-www.sql` |
| C4 | Pegar el `.htaccess` definitivo (**esto abre la web**) |
| C5 | Ajustes en el panel de WordPress |
| C6 | Álvaro: clave, importadores y borrar `DISABLE_WP_CRON` |
| C7 | Redirección `/blog/algo` (opcional) · 🔲 |
| C8 | Pruebas |
| C9 | Cerrar staging · ✅ |
| C10 | App |

La carpeta `blog` se borró sin pasar por la papelera.

---

## 8. Después del lanzamiento

| Cuándo | Qué | Quién | Estado |
|---|---|---|---|
| **Ya** | Probar que ni la clave vieja ni una inventada entran o escriben (4.9); bloqueo de IP y PUK; iPhone | Álvaro | 🔲 |
| **Ya** | Comprobar la contraseña de administración y que `DISABLE_WP_CRON` se quitó | Carlitos y Álvaro | 🔲 (Carlitos dice que se quitó) |
| **Ya** | Abrir las copias de la web vieja y comprobar que están completas (4.2) | Carlitos | 🔲 |
| Primera noche (9 al 10 dic) | Salmo tras medianoche; tareas de 04:30 y 05:15 | Álvaro | 🔲 No consta el resultado |
| 10 dic | Misa del día | Álvaro | 🔲 No consta el resultado |
| ~~10 dic~~ | ~~PageSpeed de referencia~~ | Álvaro | ✅ Medido el 16 dic |
| Estos días | Search Console y mapa del sitio; mirar los 404 | Carlitos | 🔲 |
| **Hasta el 24 dic** | Revisar las 18 páginas con Critical CSS en el móvil; regenerar Episodio y Temporada cuando Hno A termine su arreglo | Carlitos y Álvaro | 🔲 |
| ~~Desde el 16 dic~~ | ~~Performance Wizard y Critical CSS~~ | — | ✅ Critical CSS hecho (17-18 dic). **Performance Wizard descartado** |
| Hacia el 8 de enero | Revisar los 404 que sigan | Carlitos | 🔲 |
| Hacia el **14 de enero** | Datos de usuarios reales de PageSpeed (efecto completo de la optimización) | Carlitos | 🔲 |
| Hacia el 23 de enero de 2027 | Fin de los 45 días: archivar el Proyecto 1 | Carlitos | 🔲 |

Para borrar las copias de la web vieja hace falta antes decidir sobre los audios e imágenes y las otras PWAs (4.15).

---

## 9. Si algo grave falla

- **Hasta el 11 de diciembre** (primeras 48 horas), el plan permitía volver a la web vieja si la web no cargaba, no se podía entrar o la app no podía escribir y no se arreglaba en una hora. **Esa ventana ya se cerró sin necesidad de usarla.**
- **Ahora**, se arregla sobre la web nueva. Para fallos de aspecto tras un cambio de rendimiento: ventana privada → *Reset Avada Caches* y *Purgar todo* → regenerar Critical CSS de esa página → deshacer el último cambio → como último recurso, apagar Critical CSS (`RENDIMIENTO_Y_CACHE.md`). Para la caché: LiteSpeed → Caja de herramientas → Debug → «Disable All Features», o desactivar el plugin.
- La web vieja solo existe en las copias propias (4.2): 🔲 antes de contar con ellas, comprobar que se abren.

---

## 10. Dónde mirar en cPanel

| Para | Dónde |
|---|---|
| Redirecciones y PHP | Administrador de archivos → `public_html` → `.htaccess` (mostrar archivos ocultos). **Copiarlo antes de tocar nada** |
| Espacio | Uso de disco |
| Límites de PHP | Seleccionar versión de PHP → Opciones |
| Copias | JetBackup |
| Bases de datos | Bases de datos MySQL y phpMyAdmin |
| Subdominios | Dominios |
| Tareas programadas (cron) | Cron Jobs (aplazado: §4.8) |

---

## 11. Próximos pasos y preguntas abiertas

**Próximos pasos (por orden):**
1. Abrir las copias de la web vieja y comprobar que están completas.
2. Probar que ni la clave vieja ni una inventada entran o escriben; probar el bloqueo de IP, el PUK y el iPhone.
3. Comprobar la contraseña de administración y que las tareas automáticas se ejecutan sin `DISABLE_WP_CRON`.
4. Revisar las 18 páginas con Critical CSS en el móvil (hasta el 24 dic) y regenerar Episodio y Temporada.
5. Search Console y mapa del sitio.
6. Hacia el 14 de enero: datos de usuarios reales de PageSpeed.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Se han abierto las copias para comprobar que están completas? |
| 2 | ¿Se volvió a vincular Local en My Avada? |
| 3 | ¿Está activa la redirección `/blog/algo`? |
| 4 | ¿Está protegido `/wp-admin/`? |
| 5 | ¿Se cambió la contraseña de administración? |
| 6 | ¿Se aplicaron las direcciones nuevas (D3 y D4)? |
| 7 | ¿Cómo quedaron Adapta RGPD, Jetpack y WPMobile.app? |
| 8 | ¿Cuál es la fecha de la última copia de JetBackup? |
| 9 | ¿Se anotaron los usuarios de la web vieja? |
| 10 | ¿Se quitaron los datos de ejemplo de Avada (dirección, teléfono, copyright)? |
| 11 | ¿Qué otras PWAs hay que recuperar y dónde vivían? |
| 12 | ¿Suena el audio del Salmo en iPhone y Safari? |
| 13 | ¿Se explicó el aviso del importador de música («iba a retirar 22 de 64 fichas»)? |
| 14 | ¿La app vive en `/Creators/` o en `/creators/`? |
| 15 | ¿Se ejecutó la purga de las 00:30 de LiteSpeed y cambian solos el salmo y las lecturas tras medianoche (si no, retomar el cron de cPanel)? |

---

## 12. Fuentes

Los hechos de este registro son los contados por el equipo; no se han comprobado en el servidor. Las fuentes técnicas consultadas para el plan están en la versión anterior (historial de git) y en `investigaciones/INVESTIGACION_MIGRACION_LANZAMIENTO.md`. Para la optimización posterior: `PLAN_RENDIMIENTO_WEB.md` y los informes de rendimiento del 16 y 17 de diciembre.

---

*Para la mayor gloria de Dios · tiritaito.com*
