# TIRITAITO.COM — Rendimiento y caché: guía para todo el equipo
**La web ya está optimizada: qué hay, qué hay que tener en cuenta al publicar, construir y actualizar, y qué hacer si algo falla**
*Documento nuevo · versión 1 · 18 de diciembre de 2026 · Carpeta propuesta: `03-guias-practicas/` · Parte de `GUIA_SENCILLA_RENDIMIENTO.md`*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. La idea en tres frases

La web va más rápida gracias a tres cosas que ya están puestas y funcionan solas:

1. **La caché:** el servidor guarda una copia de cada página durante 1 hora, para no tener que montarla cada vez.
2. **Critical CSS:** Avada guarda «una foto del aspecto de la parte de arriba» de cada página, para pintarla enseguida.
3. **Imágenes y vídeos más ligeros.**

Casi todo sigue igual que antes. Solo hay que acordarse de unas pocas cosas.

| Si eres… | Lee |
|---|---|
| Editor o Hna MF (solo publicas contenido) | §1 y §6 |
| Hno A o Hna C (construyes o dibujas) | §2 y §5 |
| Quien actualiza Avada, WordPress o un plugin | §3 |
| Hno C (coordinación) | Todo, y `AVADA_BASE.md` §4 |

**Marcas:** ✅ confirmado · ⚠️ deducido, conviene comprobarlo · 🔲 sin confirmar.

---

## 1. Si solo publicas contenido (editores)

- **Textos, audios, contenido del día y fotos:** como siempre. No hay que hacer nada más.
- **Lo que publicas desde la app** se ve al instante.
- **Si editas una página desde WordPress** y no ves el cambio, es la caché: mira en una **ventana privada** o espera unos minutos. Si sigue igual, avisa.
- **Fotos:** de 1920 píxeles de ancho como máximo.
- **Vídeos:** cuanto menos pesen, mejor. El de Lenguas pesaba 23 MB y se notaba (era el 96 % del peso de la página de Conecta).
- **Si una página se ve un instante «desarmada» o descolocada**, avisa con una captura.

---

## 2. Si construyes o cambias páginas (Álvaro y Carlota)

**La regla de oro:** Critical CSS es una foto del aspecto de la parte de arriba. Si cambias ese aspecto, hay que sacar la foto otra vez («regenerar»).

| Qué haces | ¿Regenerar? |
|---|---|
| Cambiar textos, enlaces, audios o poner otra foto | **No** |
| Cambiar la imagen principal de arriba, si lleva *Skip Lazy Loading* | **Sí**, esa página |
| Añadir, quitar o mover algo de la primera pantalla, o cambiar sus colores, tamaños o fondos | **Sí**, esa página |
| Cambiar el *Layout* de un tipo (episodio, seminario…) | **Sí**, ese tipo |
| CSS propio nuevo o cambiado | **Sí**, donde se use ⚠️ |
| Tocar cabecera, menú, pie, colores, letras, botones o el CSS general | **Sí**, todas |
| Actualizar Avada | **Sí**, todas |
| Página nueva o duplicada | Al terminarla, generarla. Mientras tanto funciona igual que siempre |

**Cómo se regenera:**
1. Avada → Maintenance → **Critical CSS**.
2. Busca la página y pulsa **Regenerate** (o marca varias y regénéralas a la vez con *Acciones en lote*).
3. Espera **sin cerrar la pestaña**.
4. LiteSpeed → **Purgar todo**. Mira el resultado en ventana privada y en el móvil.

**Quién:** quien cambie el aspecto, al terminar. **Red de seguridad (propuesta, pendiente de OK):** regenerar todas el primer lunes de cada mes y tras cada actualización.

**Avada no lo hace solo:** se trabaja como si no regenerara al guardar. Regenerar de más no hace daño.

**Si te olvidas:** lo normal es que lo nuevo se vea un instante sin estilo o dé un pequeño salto. No se rompe nada; se arregla regenerando.

**Otras cosas al construir:**
- **Imagen grande de arriba:** márcala con *Skip Lazy Loading* (que no se cargue «cuando haga falta», sino ya) y, si es el elemento Imagen, *Fetch Priority: High*. Si es el fondo de un Container o una Columna, *Skip Lazy Loading* y después regenerar. **Solo una o dos por página, nunca todas ni en global.** Para un tipo de contenido (episodio, seminario…) se ajusta una vez, en su *Layout*.
- **Tamaño reservado:** dale hueco (ancho y alto, o proporción) a imágenes y vídeos para que la página no salte al cargar.
- **Arriba, ligero:** sin vídeos pesados, sin letras nuevas y sin animaciones de entrada en el elemento principal.
- **Vídeos propios:** el ajuste global *Video Preloading* está en *None*; cualquier vídeo propio tarda algo más en arrancar al pulsar play. Fotos de 1920 píxeles como máximo.
- **Código:** lo prepara Proyecto 11. **Se pega en claro, en el campo propio del elemento Code Block**, nunca dentro del shortcode en modo texto (eso rompió las pestañas de Conecta el 16 dic). Antes de sustituir un código publicado, guarda una copia del que había: es la marcha atrás.
- **Contenido que depende de la fecha** en una página con caché: pide a Proyecto 11 que lo calcule en el navegador, o que se excluya la página de la caché.
- **Siempre:** anota cómo volver atrás.

**Carlota (bocetos):** una sola imagen principal arriba, sin animación de entrada y sin letras nuevas. Lo demás lo aplica Álvaro al construir.

---

## 3. Si se actualiza algo (Avada, WordPress o un plugin)

1. **Antes:**
   - Avisa al equipo. Actualiza **una sola persona**; sin actualizaciones automáticas.
   - Anota la versión actual (hoy, Avada **7.17.3**).
   - Guarda un export de las Global Options **saneado** (nunca pegado en un chat) y una copia de la web (JetBackup).
2. **Después:**
   - Mira si **Avada ha apagado Critical CSS** (sale un aviso en su pantalla; a veces ocurre en una actualización grande).
   - **Regenera todas** con *Acciones en lote*, reactívalo si se apagó y purga LiteSpeed.
   - **Revisa** con calma: Conecta y sus pestañas, el menú, las ventanas emergentes, las novenas, los Toggles (la 7.17 trae radio de esquina propio), las flechas del carrusel de novenas, el visor que amplía imágenes, el botón vídeo/audio del episodio, Elige tu santo, Habla por la palabra, el título deslizante, los filtros de Biblioteca y **un envío real de un formulario**.
3. **Ojo con la documentación:** `avada.com` ya explica **Avada One**, que es otro producto y que no usamos. La nuestra está en **`classic.avada.com`**.

---

## 4. Qué no hay que tocar

- **Performance Wizard** (el asistente de optimización de Avada): no se usa. Su paso «Elements» apaga elementos del constructor en toda la web. Tampoco «Run Element Scan».
- **Los ajustes de rendimiento** de Avada y de LiteSpeed. Si hay que cambiar uno: un cambio cada vez, con el valor anterior anotado y un export saneado antes.
- **Cualquier ajuste que escriba en el archivo `.htaccess`** del servidor (caché móvil, caché del navegador, compresión Gzip) sin guardar antes una copia de ese archivo (cPanel → Administrador de archivos, con «mostrar archivos ocultos»). Si fallara, se restaura la copia. Carlitos tiene acceso a cPanel.
- **Las letras:** son parte de la imagen de marca. No se cargan letras ni pesos nuevos.

---

## 5. Cómo funcionan las cachés (y cuál vaciar)

*Hay varias «cachés». Cada una es una copia guardada para ir más rápido. Cuando algo no se ve actualizado, el orden de abajo las cubre todas.*

| Caché | Quién la guarda | Cómo se vacía |
|---|---|---|
| **Avada** | Avada (sus estilos y scripts ya preparados) | *Reset Avada Caches* (menú Avada de la barra negra, o Avada → Options → Performance). No cambia vuestros ajustes |
| **Páginas** | LiteSpeed Cache | *Purgar todo* (icono de LiteSpeed en la barra negra) |
| **Navegador** | Tu navegador | Ventana privada, o *Ctrl+Shift+R* |
| **Servidor** | Raiola | No se toca |

**Orden, cuando cambies algo de Avada** (Global Options, cabecera, pie, menú, CSS maestro o una actualización):
1. **Reset Avada Caches.**
2. **Purgar todo** en LiteSpeed.
3. Mirar la web en una **ventana privada**.

**Por qué en ese orden:** si no, LiteSpeed puede seguir enseñando páginas que apuntan a estilos que acaban de borrarse, y la web se ve rota.

**¿Cada cambio tarda una hora en verse?** No. Una hora es el límite máximo y solo si algo falla:

| Qué cambia | Cuándo se ve |
|---|---|
| Guardas una página o entrada en WordPress o Avada | Al momento (LiteSpeed tira sola esa copia) |
| Publicas desde la app Creators | Al momento (✅ probado el 16 dic) |
| Cambias Global Options, menús, cabecera, pie o CSS | Al momento, con el orden de arriba |
| Algo que cambia solo con la hora (Salmo, lecturas) | Purga programada a las 00:30 |
| Un vaciado que no llegó a hacerse | Como mucho 1 hora |

**Tú, con la sesión iniciada, ves siempre la web al momento:** la caché no se usa con usuarios identificados.

**Qué no se guarda nunca en caché:** «Conecta cada día» y las rutas de la app (`/wp-json/tiritaito/`). Las protege además un snippet (`tt-cache-api.php`). No tocar sin avisar.

**Páginas en caché una hora:** lo que dependa de la fecha o del azar se calcula en el navegador, no en el servidor.

---

## 6. Si algo falla

1. Mira en una **ventana privada** (el navegador normal guarda cosas).
2. Avada → Options → Performance → **Reset Avada Caches**, y LiteSpeed → **Purgar todo**.
3. **Regenera** Critical CSS de esa página.
4. Si sigue mal, **deshaz el último cambio** que se hizo (cada ajuste tiene su valor anterior anotado en `AVADA_BASE.md` §4.1).
5. Si aun así sigue, **apaga Critical CSS** (Avada → Options → Performance → Dynamic CSS & JS → Critical CSS → Off) y purga. Es el interruptor de emergencia: se vuelve a encender cuando se arregle.
6. Si el problema parece la caché de páginas: LiteSpeed → Caja de herramientas → Debug → «Disable All Features», o desactivar el plugin.
7. Avisa con una captura y diciendo **qué se cambió y cuándo**.

---

## 7. Cómo medir

*Para comprobar si un cambio ayuda: PageSpeed Insights (pagespeed.web.dev).*

1. **Mismas páginas** antes y después: Inicio, «Conecta cada día», una de Seminarios, un episodio y una novena.
2. **Móvil**, que es lo que más pesa.
3. **Tres pasadas** por página y quedarse con la del medio. El ruido normal es de unos ±7 puntos.
4. Visitar la página **una vez antes** de medir (tras vaciar la caché la primera visita va lenta).
5. Apuntar fecha y hora.

| Indicador | Qué mide | Bien si es |
|---|---|---|
| **LCP** | Cuánto tarda en verse lo principal | 2,5 s o menos |
| **INP** | Cuánto tarda en reaccionar a un toque | 200 ms o menos |
| **CLS** | Cuánto salta el contenido al cargar | 0,1 o menos |

⚠️ Los «datos de usuarios reales» resumen 28 días: el efecto completo de la optimización se verá **hacia el 14 de enero de 2027**.

**Referencia (16 al 18 dic, móvil):** Inicio 81 → 88 · Conecta 50 → 91 (saltos 0,264 → 0,037) · Seminarios 84 · Episodio 81 (saltos 0,121, pendiente) · Novena Espíritu Santo 85. Cuadro completo en `00_CORE.md` §1.4.

---

## 8. Palabras que salen por ahí

| Palabra | Qué es |
|---|---|
| **Caché** | Una copia de la página ya montada, para servirla más rápido |
| **Purgar** | Tirar esas copias para que se vuelvan a hacer con lo último |
| **Critical CSS** | El aspecto mínimo de la parte de arriba, que se pinta primero |
| **Regenerar** | Sacar esa «foto» otra vez |
| **Lazy loading** | Cargar una imagen solo cuando el visitante se acerca a ella |
| **LCP** | Lo que tarda en verse lo principal de la página |
| **CLS** | Cuánto «salta» la página mientras carga |
| **`.htaccess`** | Archivo del servidor que decide redirecciones y algunos ajustes |
| **Ventana privada** | Ventana del navegador sin copias guardadas |

---

## 9. Próximos pasos y preguntas abiertas

**Próximos pasos:** guardar esta guía en el repositorio y enlazarla desde el README. Hacia el 14 de enero, mirar cómo lo notan los visitantes reales (datos de usuarios reales de PageSpeed). Decidir la red de seguridad mensual (primer lunes de cada mes).

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Se aprueba regenerar todas el primer lunes de cada mes y tras cada actualización? |
| 2 | ¿Se aplica una letra de reserva a los títulos? (opcional; la decide Carlitos con Hna C) |
| 3 | ¿Se aplicó la precarga de las dos letras (Yeah Papa y Poppins 400)? |

*Para la mayor gloria de Dios · tiritaito.com*
