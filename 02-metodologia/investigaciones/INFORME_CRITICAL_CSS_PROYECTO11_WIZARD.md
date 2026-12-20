# Critical CSS: extenderlo, mantenerlo, programar para él y Performance Wizard
*17 de diciembre de 2026 · Ad maiorem Dei gloriam et Mariae Virginis honorem*

**Marcas:** ✅ confirmado (documentación oficial o visto) · ⚠️ deducido, conviene probarlo · 🔲 sin saber

## 0. Conclusiones

| Pregunta | Respuesta |
|---|---|
| ¿Cómo ha quedado? | Bien. En móvil, con Critical CSS: Inicio de 81 a 88 (lo principal de 4,5 a 3,7 s) y Conecta de 85 a 91 (de 2,6 a 1,5 s). Una sola pasada cada una |
| ¿Se puede en toda la web? | Sí, tras una semana sin fallos: páginas y también cada tipo de contenido (episodio, seminario, novenas…) ✅ |
| ¿Cambia el trabajo diario? | Para editores, no. Al cambiar el diseño o actualizar Avada, hay que regenerar |
| ¿Qué cambia en Proyecto 11? | Reglas nuevas (§3). El base64, solo como excepción y generado con herramienta |
| ¿Merece la pena Performance Wizard? | No por ahora (§4) |

**Critical CSS** son los estilos mínimos para pintar lo primero que se ve. Avada los pone al principio de la página y deja el resto para el final ✅.

---

## 1. Extenderlo a toda la web

### 1.1 Qué se puede generar ✅

El desplegable de Avada (visto el 18 de diciembre) ofrece (los *Global Single* de tipos propios llegaron con la 7.17.3 del 16 de diciembre ✅): *Homepage*, *All Pages*, *Specific Pages & Posts* y un *Global Single* por cada tipo de contenido. La primera versión de este informe decía que los tipos propios probablemente no aparecerían: era un error.

| Contenido | Cómo |
|---|---|
| Páginas | *All Pages* o *Specific Pages* |
| Entradas normales | *Global Single Entrada*: un estilo común para todas |
| Tipos propios | Un *Global Single* por tipo (Episodio, Temporada, Seminario, Hombre de Dios, Vía Crucis, Evento, las cuatro novenas…): un solo Critical CSS vale para todas las fichas de ese tipo. Interesan los que tengan página propia que se visite. **Episodio:** esperar a que Hno A termine su arreglo, generarlo y mirar un episodio con vídeo y otro sin vídeo ⚠️ |

### 1.2 Plan

1. Hasta el 24 de diciembre: usar la web y revisar las 18 páginas en el móvil.
2. Si no hay fallos: generar el resto de páginas y, de uno en uno, los tipos con página propia.
3. Medir de dos formas: PageSpeed de laboratorio (baila unos ±7 puntos) y, hacia el 14 de enero, los **datos de usuarios reales** de PageSpeed, que resumen los últimos 28 días.

**Marcha atrás:** borrar en la lista (Acciones en lote) o poner Critical CSS en Off. Después, purgar LiteSpeed.

### 1.3 Caché para móviles ✅

Está activada y la web funciona bien (confirmado por Carlitos el 18 de diciembre). La prueba que proponía la primera versión de este informe ya no hace falta.

Se propuso activarla sin avisar de que esa opción **escribe reglas en `.htaccess`** ✅. Carlitos tiene acceso a cPanel, así que el archivo se puede restaurar si hiciera falta. Antes de tocar otro ajuste que escriba ahí (caché del navegador, compresión Gzip), copiar el `.htaccess` desde cPanel → Administrador de archivos.

### 1.4 La letra que cambia al cargar

A veces se ve unos milisegundos una letra que no es la buena y luego cambia. Es el comportamiento del ajuste *Font Face Rendering* en modo *swap*: Avada enseña una letra provisional hasta que llega la tuya ✅.

- **No lo arregla el Performance Wizard:** su paso de letras usa estos mismos ajustes.
- **«Preload Key Fonts» no sirve aquí:** solo ofrece *All, Google Fonts, Icon Fonts* o *None* ✅, y Yeah Papa y Poppins son archivos propios.

**Paso 1 (recomendado): precargar las dos letras.** Pegar en Avada → Options → Advanced → Code Fields → «Space before </head>» (el nombre puede haber cambiado en la 7.17 ⚠️):

```html
<link rel="preload" href="https://www.tiritaito.com/wp-content/uploads/2026/07/YeahPapa-Yeah-Papa-2.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="https://www.tiritaito.com/wp-content/uploads/2026/11/Poppins-Regular.woff2" as="font" type="font/woff2" crossorigin>
```

- La dirección debe ser exactamente la que usa Avada para esas letras (las de sus opciones de tipografía). No precargar más pesos de Poppins.
- **Comprobar:** F12 → *Network* con la caché desactivada: las dos letras se piden al principio.
- **Marcha atrás:** borrar las dos líneas, *Reset Avada Caches* y purgar LiteSpeed.

**Paso 2: letra de reserva para los títulos.** Si la letra provisional de los títulos tiene serifas (tipo Times), es porque Yeah Papa no tiene letra de reserva ⚠️ (el campo está vacío en el export). Se puede poner una sin serifas (`Arial, Helvetica, sans-serif`) en Global Options → Typography. Decide Carlitos con Hna C. **Marcha atrás:** vaciar el campo.

**Paso 3: solo si sigue.** *Font Face Rendering* en *Block*: no sale la letra equivocada, pero el texto queda invisible hasta que llega la buena (hasta 3 s en el peor caso). Probar en móvil con red lenta antes de dejarlo.

### 1.5 LCP alto y el aviso «Se debe aplicar fetchpriority=high»

*(18 de diciembre.)* Es la **imagen principal de arriba**: el navegador la descubre tarde o con poca prioridad.

- **No hay un ajuste global en Avada, y no conviene:** la prioridad alta solo debe llevarla la imagen principal, una o dos por página. Si la llevan muchas, compiten entre sí ✅.
- **WordPress ya lo hace solo** con la primera imagen grande que genera él ✅. Las imágenes de Avada llevan su propio marcado y por eso Conecta necesitó el ajuste a mano ⚠️.
- **No hace falta ir ficha a ficha:** en un tipo de contenido la imagen de arriba está en su *Layout*. Se ajusta una vez y vale para todas las fichas ⚠️ (si la imagen es dinámica, comprobarlo en una ficha).

| El elemento principal es… | Qué se ajusta |
|---|---|
| Un elemento Imagen | *Skip Lazy Loading* y *Fetch Priority: High* |
| El fondo de un Container o una Columna | En *Background → Image*: *Skip Lazy Loading* (o *Preload*, según el elemento). Después, regenerar Critical CSS: Avada adelanta la descarga de la imagen marcada ✅ |
| Un título (texto) | No aplica; mirar la letra |
| La miniatura de un vídeo de YouTube | Caso del episodio (Hno A) |

- **Cómo saber cuál es en cada página:** PageSpeed → «Descubrimiento de solicitudes de LCP» → el elemento que aparece.
- **Inicio** ⚠️: el elemento principal es el fondo de la Columna del bloque «Adviento», una novedad que se edita desde la app. Marcarlo adelanta la descarga, pero si la novedad cambia hay que regenerar, y si la plantilla de tarjetas es compartida se marcarían todas las novedades. Decide Hno A.
- **Comprobar:** F12 → *Network* → columna *Priority*: la imagen principal sale *High*.
- **Marcha atrás:** quitar el ajuste y regenerar esa página.

---

## 2. Qué tener en cuenta

### 2.1 ¿Hay que regenerar?

```mermaid
flowchart TD
    A["He cambiado algo"] --> B{"¿Qué?"}
    B -->|"Texto, audio o contenido del día"| C["Nada"]
    B -->|"Diseño o imagen de arriba de una página"| D["Regenerar esa página"]
    B -->|"Cabecera, menú, colores, letras o CSS general"| E["Regenerar todas"]
    B -->|"Actualizar Avada"| F["Mirar el aviso y regenerar todas"]
    D --> G["Purgar LiteSpeed y mirar en privado y móvil"]
    E --> G
    F --> G
```

### 2.2 ¿Hay que regenerar cada vez que se edita una página o entrada?

**No.** Critical CSS son estilos (el aspecto), no el contenido. Se regenera solo cuando cambia el aspecto o la estructura de la parte de arriba.

| Qué se ha hecho | ¿Regenerar? |
|---|---|
| Cambiar textos, enlaces, audios o el contenido del día; poner otra foto | **No** |
| Cambiar la imagen principal de arriba, si lleva *Skip Lazy Loading* | **Sí**, esa página: si no, se adelanta la descarga de la antigua ⚠️ |
| Añadir, quitar o mover un elemento o contenedor de la primera pantalla; cambiar sus colores, tamaños, fondos o márgenes | **Sí**, esa página o ese tipo |
| Cambiar el *Layout* de un tipo de contenido | **Sí**, ese tipo |
| Cabecera, menú, pie, colores, letras o botones globales, CSS general, actualizar Avada | **Sí**, todas |
| Página nueva o duplicada | Al terminarla, generarla |

**Cómo se hace:** Avada → Maintenance → Critical CSS → buscar la página → *Regenerate* (o marcar varias y regenerarlas a la vez) → esperar sin cerrar la pestaña → LiteSpeed: Purgar todo → mirar en ventana privada y móvil.

**Si alguien se olvida:** lo esperable es que lo nuevo se vea un instante sin estilo o dé un pequeño salto, y se arregla regenerando ⚠️. No rompe la página.

**Red de seguridad (propuesta):** regenerar todas el primer lunes de cada mes y tras cada actualización.

**Quién:** quien cambie el aspecto, al terminar. Los editores no tienen que hacer nada.

**Criterio:** se trabaja como si Avada no regenerara sola al guardar, que es lo que indica su documentación. Regenerar de más no hace daño.

### 2.2b Al construir o modificar

| Caso | Qué hacer |
|---|---|
| Página nueva o duplicada | Funciona sin Critical CSS. Cuando esté terminada, generarla |
| Cambiar la parte de arriba de una página | Regenerar esa página ✅ |
| Cabecera, menú, *Layout*, colores, letras, botones | Regenerar todas ⚠️ |
| CSS propio nuevo o cambiado | Regenerar donde se use; si no, puede quedar el estilo antiguo ⚠️ |
| Cambiar una imagen de arriba marcada con *Skip Lazy Loading* | Regenerar: si no, se adelanta la descarga de la antigua ⚠️ |
| Contenido que depende de la fecha, en una página con caché | Calcularlo en el navegador o excluir la página de la caché |

### 2.3 Actualizaciones

- **Quién:** una persona, avisando al resto. Sin actualizaciones automáticas.
- **Antes:** anotar la versión, export saneado de las Global Options y copia de la web.
- **Después de una actualización grande de Avada:** mirar el aviso del panel (Avada puede apagar Critical CSS) → regenerar todo con Acciones en lote → activarlo si se apagó → purgar LiteSpeed ✅.
- **Después de WordPress o de un parche:** revisar a ojo y regenerar si algo se descuadra.

### 2.4 La web ya está en 7.17.3: conviene revisar

| Qué mirar | Por qué |
|---|---|
| Toggles (desplegables) | La 7.17 cambió el elemento ✅ y ya trae radio de esquina propio |
| Flechas del carrusel de novenas | Desde la 7.16.2 Avada las centra sobre las diapositivas ✅ y nuestro CSS las baja |
| Imágenes que se amplían | La 7.17 cambió el visor ✅ |
| Conecta, botón vídeo/audio, Elige tu santo, Habla por la palabra, título deslizante, filtros de Biblioteca | Dependen de nombres internos de Avada |
| Envío real de un formulario | Confirmado por Carlitos el 18 dic: funcionan. Repetir tras cada actualización |

No se han encontrado publicadas las notas de la 7.17.3. **Para consultar documentación:** `avada.com` ya describe Avada One, que es otro producto; la nuestra está en `classic.avada.com`.

### 2.5 Para Hna MF y editores

- Publicar textos, audios y el contenido del día: **como siempre**.
- Si una página se ve un momento «desarmada» o algo descolocado, avisad a Hno A.
- Vídeos cortos y ligeros. Fotos de 1920 píxeles de ancho como máximo.

---

## 3. Proyecto 11

**Sobre el base64** (el código convertido en una ristra de letras): Avada lo usa para guardar los *Code Blocks*. Al pegar en el campo del elemento, lo convierte él solo ⚠️. Pegar código normal dentro del *shortcode* en modo texto sí lo rompería: es la explicación probable de lo que pasó en Conecta. Un asistente que «escribe» base64 sin herramienta **no es fiable**: basta una letra mal.

**Antes de pegar las reglas:**
- La **regla 6** cambia una norma actual (`AVADA_BASE.md` §6.1: el CSS va en el archivo maestro). Necesita el OK de Carlitos.
- Esa cuenta necesita activada la ejecución de código en los ajustes de claude.ai, para el caso excepcional del base64.

### 3.1 Reglas para pegar en las instrucciones

```
WEB PUBLICADA: Avada Classic 7.17 · Critical CSS activo · LiteSpeed Cache.

ANTES DE ESCRIBIR
1. Si Avada lo hace de forma nativa, dilo y no escribas código.
2. Pide el código actual que vas a sustituir y consérvalo: es la marcha atrás.

ENTREGA
3. Entrega el código en claro, para pegarlo en el campo del elemento Code Block.
4. Nunca escribas base64 a mano. Solo si hay que editar el shortcode en modo
   texto: genéralo ejecutando el script, comprueba que al descodificarlo sale
   idéntico y entrégalo como archivo, junto a la versión legible.

PRIMER PINTADO (lo que se ve al abrir, sin bajar)
5. Lo principal se ve sin esperar a JavaScript. Nunca lo ocultes para
   mostrarlo después.
6. El CSS que oculta o reserva espacio va en un <style> del mismo Code Block,
   no creado por el script. Lo decorativo sigue en avada-custom-css.css.
7. Reserva hueco (ancho y alto, o aspect-ratio) a imágenes, vídeos y zonas
   que rellena el script.
8. Sin animación de entrada en el elemento principal.
9. Imagen principal: Skip Lazy Loading y Fetch Priority High (ajustes de
   Avada). Una por página; nunca en global.

SCRIPTS
10. IIFE, comprobar que el elemento existe, sin librerías externas ni jQuery.
11. No des por aplicados los estilos de Avada: para medir tamaños usa
    window 'load' o ResizeObserver. Lo que está muy abajo puede no estar
    dibujado todavía.
12. Hay páginas en caché 1 hora: lo que dependa de la fecha o del azar se
    calcula en el navegador.
13. Cada script lleva su marca tt-...-js, para excluirlo en LiteSpeed.

MEDIOS, ICONOS Y LETRAS
14. Audio y vídeo: preload "none" o "metadata". Sin autoplay.
15. Iconos en SVG dentro del código, no clases de Font Awesome.
16. No cargues letras ni pesos nuevos: ya están Yeah Papa y Poppins (se precargan desde el head).

SE MANTIENE
17. Clases tt- con BEM, nunca ID; colores var(--tt-*, valor); cortes 1024/768/480.

CIERRE DE CADA ENTREGA
18. Di dónde se pega, cómo volver atrás, qué páginas hay que regenerar en
    Critical CSS y que se purgue LiteSpeed.
19. Pide probar en ventana privada y móvil, y medir antes y después
    (saltos o CLS de 0,1 como máximo; lo principal no debe tardar más).
```

### 3.2 Script para el caso excepcional

```python
import base64
codigo = open("codigo.html", encoding="utf-8").read()
b64 = base64.b64encode(codigo.encode("utf-8")).decode("ascii")
assert base64.b64decode(b64).decode("utf-8") == codigo
open("codigo_base64.txt", "w").write(b64)
```

---

## 4. Performance Wizard

Es un asistente de Avada para optimizar, pensado para una web ya terminada ✅.

| Paso | Qué hace | Aquí | Veredicto |
|---|---|---|---|
| Features | Apaga funciones sin uso | Mapas, Slider y FAQ ya apagados; formularios y ventanas emergentes se usan | Hecho |
| Icons | Elige juegos de iconos | El navegador solo descarga la letra de iconos que usa | Ganancia mínima; riesgo de que falte algún icono |
| Fonts | Cómo se sirven las letras | Letras propias, sin precarga, cambio al llegar | Hecho |
| Elements | Apaga elementos del constructor | El único que podría recortar estilos sin usar (unos 190 KiB) | **No:** afecta a toda la web, y esos estilos ya van al final |
| Optimization | CSS, JS y Critical CSS | Ya puesto | Hecho |
| Finish | Vacía cachés | — | — |

**Veredicto:** no merece la pena. Volver a mirarlo solo si en enero los datos de usuarios reales siguen mal. Si alguien lo ejecuta, export saneado antes.

**Lo que sí puede aportar:**
- La imagen de fondo del bloque de novedad en Inicio (Hno A).
- La página del episodio (Hno A).
- La caché del navegador, para visitas repetidas, copiando antes el `.htaccess`.

---

## 5. Documentos que habrá que actualizar

`00_CORE.md` · `README.md` · `AVADA_BASE.md` · `LANZAMIENTO_WEB_NUEVA.md` · `PLAN_RENDIMIENTO_WEB.md` · `EQUIPO_Y_PROYECTOS_CLAUDE.md` (instrucciones de Proyecto 11; este archivo aún no se ha aportado). Y guardar en el repositorio el selector de Conecta (v3 y v2).

## 6. Próximos pasos

1. Carlitos: revisar las 18 páginas en el móvil, hasta el 24 de diciembre.
2. Hno A: precarga de letras (§1.4), repaso de §2.4, imagen de Inicio y episodio.
3. Carlitos: decidir la regla 6 y pegar las reglas en Proyecto 11.
4. Opcional: caché del navegador, copiando antes el `.htaccess`.
5. Actualizar los documentos.

## 7. Preguntas abiertas

1. ¿Dónde pegó Hno A el código de Conecta: en el campo del elemento o en modo texto?
2. ¿Quién actualizó Avada a la 7.17.3 y cuándo?
3. ¿La letra provisional de los títulos tiene serifas, y qué textos cambian?
4. ¿Qué tipos de contenido tienen página propia que se visite?

## Fuentes (consultadas el 17 de diciembre de 2026)

- https://avada.com/documentation/how-to-use-critical-css/
- https://classic.avada.com/wp-content/uploads/2023/03/changelog.txt
- https://avada.com/documentation/how-to-use-the-performance-wizard/ (los pasos de Classic; la página actual describe Avada One)
- https://avada.com/element/code-block
- https://classic.avada.com/documentation/avada-speed-performance/
- https://docs.litespeedtech.com/lscache/lscwp/cache/
- https://github.com/litespeedtech/lscache_wp/blob/master/src/htaccess.cls.php

*Para la mayor gloria de Dios · tiritaito.com*
