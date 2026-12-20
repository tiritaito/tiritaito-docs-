# Traspaso a Hno A: rendimiento de «Conecta cada día» (y CLS del episodio)
*16 de diciembre de 2026 · Ad maiorem Dei gloriam*

**Marcas:** ✅ visto o confirmado · ⚠️ deducido, hay que probarlo · 🔲 sin saber

## 1. El problema

| Página (medida 16 dic) | Dato | Objetivo |
|---|---|---|
| Conecta, móvil | Nota 50 · LCP 4,7 s · Speed Index 8,8 s | LCP ≤ 2,5 s |
| Conecta, escritorio | Nota 78 · CLS 0,264 | CLS ≤ 0,1 |
| Episodio (Charlas de la Biblia, Moisés) | CLS 0,121 (LCP móvil 4,1 s) | CLS ≤ 0,1 |

- **LCP:** segundos hasta que se ve el contenido principal. **CLS:** cuánto «salta» la página al cargar.
- Es una sola pasada de laboratorio, con un ruido de unos ±7 puntos.
- Conecta está excluida de la caché, a propósito.

## 2. Qué se ve en la página (leída el 16 dic, sin ejecutar scripts)

| # | Hallazgo | Posible efecto |
|---|---|---|
| 1 | ✅ Todos los apartados (Salmo, Lenguas, Misa, Virgen, Brisa, Ejército) llegan juntos en la página | ⚠️ Si el selector los oculta después de cargar, hay salto |
| 2 | ✅ Hay 7 bloques de «Intenciones de hoy», cada uno con su vídeo de YouTube | ⚠️ Peso de más si son los 7 días y solo se ve uno |
| 3 | ✅ Lenguas carga un MP4 propio (`1000027998.mp4`). El export antiguo tiene `video_preload: auto` | ⚠️ El móvil puede descargar el vídeo sin que nadie lo pulse. 🔲 Peso |
| 4 | ✅ `misa.webp`, `brisa.webp` y `Diseno-sin-titulo-2.webp` se piden sin tamaño reducido | ⚠️ Descarga mayor de la necesaria. 🔲 Peso y medidas |
| 5 | ✅ En Misa aparece «Your Content Goes Here» (texto de ejemplo) | 🔲 ¿Se ve en pantalla? No es de velocidad, pero hay que quitarlo |
| 6 | ⚠️ Las lecturas vienen ya en el HTML | La Misa parece pintarse en el servidor |

Además, el export antiguo tiene activado **Optimize Offscreen Rendering** (Avada no dibuja los Containers de abajo hasta que te acercas). ⚠️ Puede influir en los saltos. Se puede cambiar Container por Container, en su pestaña Extras, sin apagarlo en toda la web.

## 3. Cómo hacerlo

```mermaid
flowchart TD
  A[Copia y guardar el selector] --> B[Averiguar qué salta y qué tarda]
  B --> C[Arreglar los saltos]
  C --> D[Acelerar lo de arriba]
  D --> E[Quitar peso]
  E --> F[Medir otra vez]
```

**0. Antes de tocar**
- Copia reciente (JetBackup en cPanel) y export saneado de las Global Options.
- Guardar copia del CSS y del script del selector (`tt-selector`, `tt-panel`, `data-tt-sel`): no constaban en el CSS maestro (`AVADA_BASE.md` §6.3).

**1. Diagnosticar (sin cambiar nada)**
- En PageSpeed, móvil y escritorio, abrir el desglose del LCP («LCP breakdown») y las causas de los saltos («Layout shift culprits»).
- Anotar **qué elemento** es el LCP y **qué elementos** se mueven. Lo mismo en el episodio.
- Lo que salga aquí manda sobre las hipótesis de §2.

**2. Saltos (CLS)**
- Si es el selector: que los apartados no elegidos nazcan ocultos, sin esperar al script.
- Si son imágenes o vídeos: que tengan reservado su hueco (ancho y alto o proporción).
- Si son los Containers diferidos: excluir ese Container en Extras y medir.
- Si es la letra: revisar la precarga solo del peso que se vea arriba.

**3. Lo de arriba (LCP)**
- Si es una imagen: sin carga diferida («Skip Lazy Load») y con prioridad alta.
- Si es texto: valorar precargar solo esa letra.

**4. Peso**
- Vídeo de Lenguas: precarga en «metadata» o «none», y comprimir el archivo si es grande.
- Imágenes: que se sirvan en un tamaño acorde al hueco.
- Ejército: cargar solo el día de hoy, si Avada permite esa condición (🔲). Ocultar con CSS no ahorra la carga.

**5. Medir:** tres pasadas y quedarse con la del medio.

## 4. Reglas y marcha atrás

| Cambio | Cómo volver atrás |
|---|---|
| Ajuste de Avada | Anotar el valor anterior y restaurarlo |
| Contenido o Container de la página | Restaurar la revisión anterior |
| CSS o script | Volver a pegar la copia guardada en el paso 0 |

- Un cambio cada vez. Después: **Reset Avada Caches → Purge All → ventana privada y móvil**.
- El CSS pasa por Proyecto 11 y el PHP por la cuenta de investigación.
- No activar la optimización de CSS/JS de LiteSpeed. No importar la base de datos de Local.
- No activar Critical CSS todavía (hacia el 23 dic).

## 5. Próximos pasos
1. Hno A: pasos 0 y 1, y enviar capturas del LCP y de los saltos.
2. Con las capturas, decidir qué arreglos de los pasos 2 a 4 se aplican.
3. Medir y anotar.

## 6. Preguntas abiertas
1. ¿Qué elemento es el LCP de Conecta?
2. ¿Cómo oculta apartados el selector, y dónde está su código?
3. ¿Los 7 bloques son los días de la semana?
4. ¿Cuánto pesan el MP4 y las tres imágenes?
5. ¿El salto del episodio viene del botón vídeo/audio, del título deslizante, de la letra o de otra cosa?
6. Más adelante: ¿se podría cachear Conecta vaciándola cuando cambian Salmo y Misa?

## Fuentes
- https://www.tiritaito.com/conecta-cada-dia/
- https://classic.avada.com/documentation/avada-speed-performance/
- https://avada.com/blog/how-to-optimize-above-the-fold-content-for-website-performance/

*Para la mayor gloria de Dios · tiritaito.com*
