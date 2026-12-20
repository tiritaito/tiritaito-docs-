# Ajuste de las instrucciones de las cuentas de IA
*18 de diciembre de 2026 · Ad maiorem Dei gloriam et Mariae Virginis honorem*

Son **bloques para añadir** al final de las instrucciones de cada cuenta. No sustituyen texto existente, porque `EQUIPO_Y_PROYECTOS_CLAUDE.md` no se ha podido consultar.

## Cómo aplicarlo

1. En GitHub, abrir `04-vision-y-equipo/EQUIPO_Y_PROYECTOS_CLAUDE.md`.
2. Pegar en cada cuenta el **bloque común** y, debajo, el bloque propio de esa cuenta, como secciones nuevas al final de sus instrucciones.
3. Repegar las instrucciones de esa cuenta en claude.ai y pulsar «Sync now». La sincronización con GitHub no actualiza las instrucciones sola.
4. Si alguna instrucción dice que Critical CSS va «tras una semana estable» o «hacia el 23 de diciembre», quitar esa frase.
5. La cuenta de «aplicación guiada» del rendimiento se puede cerrar cuando termine.

**Nota:** la regla 6 del bloque A cambia la norma de `AVADA_BASE.md` §6.1 (todo el CSS en el archivo maestro): actualizar §6.1 en el mismo cambio.

---

## BLOQUE COMÚN — todas las cuentas de IA

**Dónde:** sección nueva «Cómo funcionamos desde ahora (web optimizada)», al final de las instrucciones de cada cuenta. La fuente es `GUIA_SENCILLA_RENDIMIENTO.md`.

### Cómo funcionamos desde ahora (web optimizada)

- **Qué hay:** caché de páginas de 1 hora (Conecta no se guarda; se purga a las 00:30 y al publicar desde la app), Critical CSS y ajustes de rendimiento de Avada. No se deshacen ni se cambian por tu cuenta.
- **Regla de oro:** Critical CSS es una foto del aspecto de la parte de arriba de cada página. Cambiar contenido (textos, enlaces, audios, fotos) no obliga a regenerar. Cambiar el aspecto o la estructura de arriba obliga a regenerar esa página o ese tipo. Tocar cabecera, menú, pie, colores, letras, botones, CSS general o actualizar Avada obliga a regenerar todas.
- **Cómo se regenera:** Avada → Maintenance → Critical CSS → Regenerate → LiteSpeed «Purgar todo» → mirar en ventana privada y móvil.
- **Cada cambio que propongas** dice dónde se hace, cómo volver atrás y si hay que regenerar.
- **Actualizaciones (Avada, WordPress, plugins):** avisar al equipo. Antes, anotar la versión y guardar un export saneado de las Global Options. Después, regenerar todas, purgar y revisar Conecta, el menú, las ventanas emergentes, las novenas y un formulario.
- **No tocar:** Performance Wizard, los ajustes de rendimiento de Avada y LiteSpeed, los ajustes que escriben en `.htaccess` sin copiar antes ese archivo (cPanel → Administrador de archivos), y las letras (son marca).
- **Si algo falla:** ventana privada → Reset Avada Caches y Purgar todo → regenerar esa página → deshacer el último cambio → como último recurso, apagar Critical CSS.
- **Contenido:** fotos de 1920 píxeles de ancho como máximo y vídeos ligeros.
- **Documentación de Avada:** `classic.avada.com`. `avada.com` describe Avada One, que no usamos.
- **Seguridad:** nunca contraseñas ni claves; exports de Avada solo saneados.

---

## BLOQUE A — Proyecto 11 (CSS y HTML/JS pequeño)

**Dónde:** sección nueva «Rendimiento y Critical CSS», al final.

### Rendimiento y Critical CSS (web publicada: Avada Classic 7.17.x, LiteSpeed Cache, Critical CSS activo)

**Antes de escribir**
1. Si Avada lo hace de forma nativa, dilo y no escribas código.
2. Pide el código actual que vas a sustituir y consérvalo: es la marcha atrás.

**Entrega**
3. Entrega el código en claro, para pegarlo en el campo del elemento Code Block. Nunca en el shortcode en modo texto.
4. Nunca escribas base64 a mano. Solo si hay que editar el shortcode en modo texto: genéralo ejecutando el script de abajo, comprueba que al descodificarlo sale idéntico y entrégalo como archivo, junto a la versión legible.

**Primer pintado (lo que se ve al abrir, sin bajar)**
5. Lo principal se ve sin esperar a JavaScript. Nunca lo ocultes para mostrarlo después.
6. El CSS que oculta o reserva espacio va en un `<style>` del mismo Code Block, no creado por el script. Lo decorativo sigue en `avada-custom-css.css`.
7. Reserva hueco (ancho y alto, o aspect-ratio) a imágenes, vídeos y zonas que rellena el script.
8. Sin animación de entrada en el elemento principal.
9. Imagen principal: en el elemento Imagen, Skip Lazy Loading y Fetch Priority High; si es el fondo de un Container o una Columna, Skip Lazy Loading y regenerar Critical CSS. Una o dos por página; nunca en global. Si la imagen es de un tipo de contenido, se ajusta una vez en su Layout.

**Scripts**
10. IIFE, comprobar que el elemento existe, sin librerías externas ni jQuery.
11. No des por aplicados los estilos de Avada: para medir tamaños usa `window` `load` o ResizeObserver. Lo que está muy abajo puede no estar dibujado todavía.
12. Hay páginas en caché 1 hora: lo que dependa de la fecha o del azar se calcula en el navegador.
13. Cada script lleva su marca `tt-...-js`, para excluirlo en LiteSpeed.

**Medios, iconos y letras**
14. Audio y vídeo: `preload` en `none` o `metadata`. Sin autoplay.
15. Iconos en SVG dentro del código, no clases de Font Awesome.
16. No cargues letras ni pesos nuevos: ya están Yeah Papa y Poppins (se precargan desde el head).

**Se mantiene**
17. Clases `tt-` con BEM, nunca ID; colores `var(--tt-*, valor)`; cortes 1024/768/480.

**Cierre de cada entrega**
18. Di dónde se pega, cómo volver atrás y qué páginas o tipos hay que regenerar en Critical CSS («Global Single Episodio», una página concreta…), y que se purgue LiteSpeed.
19. Pide probar en ventana privada y móvil, y medir antes y después (saltos o CLS de 0,1 como máximo; lo principal no debe tardar más).

**Script para el caso excepcional del base64** (requiere tener activada la ejecución de código en los ajustes de claude.ai)

```python
import base64
codigo = open("codigo.html", encoding="utf-8").read()
b64 = base64.b64encode(codigo.encode("utf-8")).decode("ascii")
assert base64.b64decode(b64).decode("utf-8") == codigo
open("codigo_base64.txt", "w").write(b64)
```

---

## BLOQUE B — Cuentas de construcción (Álvaro y Carlota, incluida Proyecto 9)

**Dónde:** sección nueva «Rendimiento y Critical CSS», al final.

### Rendimiento y Critical CSS (web publicada: Avada Classic 7.17.x, LiteSpeed Cache, Critical CSS activo)

**Qué hay**
- **Critical CSS** (los estilos mínimos para pintar lo primero que se ve) se genera por página y por tipo de contenido («Global Single Episodio», «Global Single Seminario»…), en Avada → Maintenance → Critical CSS. Lo que no está generado funciona como antes.
- **LiteSpeed Cache** guarda las páginas 1 hora (Conecta no). Se purga solo a las 00:30 y al publicar desde la app. La caché para móviles está activa.

**Cuándo regenerar Critical CSS**

Critical CSS son estilos (el aspecto), no el contenido. **No hace falta regenerar cada vez que se edita una página o entrada.**
- **No regenerar:** cambiar textos, enlaces, audios, el contenido del día o poner otra foto (salvo la imagen principal de arriba si lleva Skip Lazy Loading: esa sí).
- **Regenerar esa página o ese tipo:** añadir, quitar o mover un elemento o contenedor de la primera pantalla; cambiar su aspecto (colores, tamaños, fondos, márgenes); cambiar el Layout de un tipo de contenido; cambiar la imagen principal de arriba si lleva Skip Lazy Loading.
- **Regenerar todas:** cabecera, menú, pie, colores, letras o botones globales, CSS general, actualización de Avada.
- **Página nueva o duplicada:** al terminarla, generarla.

**Cómo:** Avada → Maintenance → Critical CSS → buscar la página → Regenerate (o marcar varias y regenerarlas a la vez) → esperar sin cerrar la pestaña → LiteSpeed: Purgar todo → mirar en ventana privada y móvil.

**Quién:** quien cambie el aspecto, al terminar. **Red de seguridad (propuesta):** regenerar todas el primer lunes de cada mes y tras cada actualización.

**Al construir**
- Imagen principal de arriba: en el elemento Imagen, Skip Lazy Loading y Fetch Priority High; si es el fondo de un Container o una Columna, Skip Lazy Loading y después regenerar Critical CSS. Una o dos por página; nunca en global. Si la imagen es de un tipo de contenido, se ajusta una vez en su Layout.
- Dar tamaño reservado a imágenes, vídeos y zonas dinámicas, para que no salte la página.
- Sin animación de entrada en el elemento principal.
- Vídeos propios: se deja Video Preloading en None (global) y los vídeos van ligeros. Fotos de 1920 píxeles de ancho como máximo.
- Código: lo entrega Proyecto 11. Se pega en claro en el campo del elemento Code Block, nunca en el shortcode en modo texto, y antes se guarda el contenido actual.
- Contenido que depende de la fecha en una página con caché: pedir a Proyecto 11 que lo calcule en el navegador, o excluir la página de la caché.

**No hacer**
- Performance Wizard (nunca el paso «Elements») y «Run Element Scan».
- Ajustes que escriben en `.htaccess` (caché del navegador, compresión Gzip…) sin copiar antes ese archivo desde cPanel.
- Cambiar otros ajustes de Performance sin export saneado y sin anotar el valor anterior.
- Cambiar letras.
- Actualizar Avada, WordPress o plugins sin avisar al equipo y sin seguir la guía de actualizaciones.

**Siempre:** decir cómo volver atrás. Documentación de Avada: `classic.avada.com`. `avada.com` describe Avada One, que no usamos.

**Bocetos (Carlota):** lo de arriba, ligero. Una imagen principal, sin animación de entrada y sin letras nuevas.

---

## BLOQUE C — Cuentas de PHP, servidor y app (Proyecto 2, Proyecto 5)

**Dónde:** sección nueva «Caché y rendimiento», al final.

### Caché y rendimiento (web publicada: LiteSpeed Cache 7.9.5)

- Las páginas se guardan en caché 1 hora. Las rutas `/wp-json/tiritaito/` no se guardan nunca (están excluidas y las protege el snippet `tt-cache-api.php`). No tocar sin avisar.
- Si un cambio de PHP altera lo que se ve en páginas con caché, purgar con el mecanismo que ya usa la app al publicar.
- No escribir en `.htaccess` ni en `wp-config.php` desde código o snippets, ni proponer ajustes que lo hagan, sin copia previa del archivo y sin decir cómo restaurarlo desde cPanel.
- Archivos que sube la app: imágenes de 1920 píxeles de ancho como máximo y vídeos ligeros (el de Lenguas pesaba 23 MB).
- Si la app cambia una imagen principal de arriba que lleva Skip Lazy Loading (por ejemplo, la de Brisa), avisar: hay que regenerar Critical CSS de esa página.
- Nunca escribir base64 a mano: si hace falta, generarlo con código y comprobar que se descodifica igual.

---

## BLOQUE D — Cuenta de investigación y documentación (esta)

**Dónde:** al final del bloque de reglas de trabajo, y traer el cambio a `EQUIPO_Y_PROYECTOS_CLAUDE.md` §11 como pide la instrucción de editar en claude.ai.

### Rendimiento y Critical CSS

16. Estado a 18 de diciembre: Avada Classic 7.17.3, LiteSpeed Cache 7.9.5 con caché móvil activa, Critical CSS activo en páginas y por tipo de contenido. Carlitos tiene acceso a cPanel.
17. Documentación de Avada: `classic.avada.com`. `avada.com` describe Avada One, que no usamos.
18. Al recomendar un cambio que afecte a la parte de arriba de una página, decir si hay que regenerar Critical CSS.
19. Al recomendar un ajuste que escriba en `.htaccess`, decir antes cómo copiar y restaurar ese archivo desde cPanel.
20. No recomendar el Performance Wizard ni «Run Element Scan».
21. Tras una actualización de Avada, recomendar revisar: Toggles, flechas del carrusel de novenas, visor de imágenes, Conecta, botón vídeo/audio, Elige tu santo, Habla por la palabra, título deslizante, filtros de Biblioteca y un formulario real; y regenerar Critical CSS.
22. Las reglas para código de Proyecto 11 viven en `EQUIPO_Y_PROYECTOS_CLAUDE.md`.

---

## Documentos que habrá que actualizar después

`00_CORE.md` · `README.md` · `AVADA_BASE.md` · `LANZAMIENTO_WEB_NUEVA.md` · `PLAN_RENDIMIENTO_WEB.md` · `EQUIPO_Y_PROYECTOS_CLAUDE.md` (para entregarlo completo hace falta tener el archivo).

*Para la mayor gloria de Dios · tiritaito.com*
