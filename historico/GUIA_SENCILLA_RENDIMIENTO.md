# La web ya está optimizada: qué hay que tener en cuenta
*Guía sencilla para todo el equipo · 18 de diciembre de 2026 · Ad maiorem Dei gloriam et Mariae Virginis honorem*

## La idea en tres frases

La web va más rápida gracias a tres cosas que ya están puestas y funcionan solas:

1. **La caché:** el servidor guarda una copia de cada página durante 1 hora, para no tener que montarla cada vez.
2. **Critical CSS:** Avada guarda «una foto del aspecto de la parte de arriba» de cada página, para pintarla enseguida.
3. **Imágenes y vídeos más ligeros.**

Casi todo sigue igual que antes. Solo hay que acordarse de unas pocas cosas.

---

## 1. Si solo publicas contenido (editores)

- **Textos, audios, contenido del día y fotos:** como siempre. No hay que hacer nada más.
- **Lo que publicas desde la app** se ve al instante.
- **Si editas una página desde WordPress** y no ves el cambio, es la caché: mira en una ventana privada o espera unos minutos. Si sigue igual, avisa.
- **Fotos:** de 1920 píxeles de ancho como máximo.
- **Vídeos:** cuanto menos pesen, mejor. El de Lenguas pesaba 23 MB y se notaba.
- **Si una página se ve un instante «desarmada» o descolocada**, avisa.

---

## 2. Si construyes o cambias páginas (Álvaro y Carlota)

**La regla de oro:** Critical CSS es una foto del aspecto de la parte de arriba. Si cambias ese aspecto, hay que sacar la foto otra vez («regenerar»).

| Qué haces | ¿Regenerar? |
|---|---|
| Cambiar textos, enlaces, audios o poner otra foto | **No** |
| Añadir, quitar o mover algo de la primera pantalla, o cambiar sus colores, tamaños o fondos | **Sí**, esa página |
| Cambiar el *Layout* de un tipo (episodio, seminario…) | **Sí**, ese tipo |
| Tocar cabecera, menú, pie, colores, letras, botones o el CSS general | **Sí**, todas |
| Actualizar Avada | **Sí**, todas |
| Página nueva o duplicada | Al terminarla, generarla. Mientras tanto funciona igual que siempre |

**Cómo se regenera:**
1. Avada → Maintenance → **Critical CSS**.
2. Busca la página y pulsa **Regenerate** (o marca varias y regénéralas a la vez).
3. Espera sin cerrar la pestaña.
4. LiteSpeed → **Purgar todo**. Mira el resultado en ventana privada y en el móvil.

**Avada no lo hace solo:** hay que regenerar a mano (regenerar de más no hace daño).

**Si te olvidas:** lo normal es que lo nuevo se vea un instante sin estilo. No se rompe nada; se arregla regenerando.

**Otras cosas al construir:**
- **Imagen grande de arriba:** márcala con *Skip Lazy Loading* (que no se cargue «cuando haga falta», sino ya). Solo una o dos por página, nunca todas.
- **Tamaño reservado:** dale hueco a imágenes y vídeos para que la página no salte al cargar.
- **Arriba, ligero:** sin vídeos pesados, sin letras nuevas y sin animaciones de entrada.
- **Código:** lo prepara Proyecto 11. Se pega tal cual en el campo del elemento Code Block, y antes se guarda una copia del que había.
- **Siempre:** anota cómo volver atrás.

---

## 3. Si se actualiza algo (Avada, WordPress o un plugin)

1. **Antes:** avisa al equipo, anota la versión y guarda un export de las Global Options (nunca pegado en un chat).
2. **Después:**
   - Mira si Avada ha apagado Critical CSS (sale un aviso en su pantalla).
   - Regenera todas y purga LiteSpeed.
   - Revisa unas pocas cosas: Conecta y sus pestañas, el menú, las ventanas emergentes, las novenas y un formulario.

**Ojo con la documentación:** `avada.com` ya explica Avada One, que es otro producto. La nuestra está en `classic.avada.com`.

---

## 4. Qué no hay que tocar

- **Performance Wizard** (el asistente de optimización de Avada): no se usa.
- **Los ajustes de rendimiento** de Avada y de LiteSpeed.
- **Cualquier ajuste que escriba en el archivo `.htaccess`** del servidor, sin guardar antes una copia de ese archivo (cPanel → Administrador de archivos). Si fallara, se restaura la copia.
- **Las letras:** son parte de la imagen de marca.

---

## 5. Si algo falla

1. Mira en una **ventana privada** (el navegador normal guarda cosas).
2. Avada → Options → Performance → **Reset Avada Caches**, y LiteSpeed → **Purgar todo**.
3. **Regenera** Critical CSS de esa página.
4. Si sigue mal, **deshaz el último cambio** que se hizo.
5. Si aun así sigue, **apaga Critical CSS** (Avada → Options → Performance → Critical CSS → Off) y purga. Es el interruptor de emergencia, y se vuelve a encender cuando se arregle.
6. Avisa con una captura y diciendo qué se cambió y cuándo.

---

## 6. Palabras que salen por ahí

| Palabra | Qué es |
|---|---|
| **Caché** | Una copia de la página ya montada, para servirla más rápido |
| **Purgar** | Tirar esas copias para que se vuelvan a hacer con lo último |
| **Critical CSS** | El aspecto mínimo de la parte de arriba, que se pinta primero |
| **Regenerar** | Sacar esa «foto» otra vez |
| **Lazy loading** | Cargar una imagen solo cuando el visitante se acerca a ella |
| **LCP** | Lo que tarda en verse lo principal de la página |
| **CLS** | Cuánto «salta» la página mientras carga |

---

## Próximos pasos y preguntas abiertas

**Próximos pasos:** guardar esta guía en el repositorio. Hacia el 14 de enero, mirar cómo lo notan los visitantes reales (datos de usuarios reales de PageSpeed).

**Preguntas abiertas:** ¿se aplica una letra de reserva a los títulos? (opcional).

*Para la mayor gloria de Dios · tiritaito.com*
