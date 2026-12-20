# Informe a Carlitos: rendimiento de «Conecta cada día»
*17 de diciembre de 2026 · Ad maiorem Dei gloriam*

**Marcas:** ✅ visto o medido · ⚠️ deducido, sin probar del todo · 🔲 sin saber

## 1. Resumen

Se hicieron 3 cambios en la web publicada (más uno anterior de Avada). El CLS está resuelto y el LCP en móvil ha bajado de 4,7 s a 2,6 s. Falta una décima para el objetivo (≤ 2,5 s). Lo que queda lo frena el CSS de Avada, que está previsto para Critical CSS hacia el 23 de diciembre.

| Medida (PageSpeed, laboratorio) | 16 dic (antes) | 17 dic (ahora) | Objetivo |
|---|---|---|---|
| Móvil · nota | 50 | **85 · 86 · 85** | – |
| Móvil · LCP | 4,7 s | **2,6 s** (3 pasadas iguales) | ≤ 2,5 s |
| Móvil · CLS | – | **0,037** ✅ | ≤ 0,1 |
| Móvil · FCP | – | 2,3 s | – |
| Móvil · TBT | – | 20 · 40 · 60 ms ✅ | – |
| Móvil · Speed Index | 8,8 s | 13,6 · 9,6 · 12,5 s ❌ (muy variable) | – |
| Ordenador · nota | 78 | **91** | – |
| Ordenador · LCP | – | **0,5 – 0,8 s** ✅ | – |
| Ordenador · CLS | 0,264 | **0,058** ✅ | ≤ 0,1 |

Paso intermedio (tras selector y vídeo, antes de la imagen): móvil nota 74-75, LCP 4,2-4,4 s.
Ruido habitual de PageSpeed: unos ±7 puntos.

## 2. Qué se cambió y cómo volver atrás

| # | Cambio | Valor anterior | Marcha atrás |
|---|---|---|---|
| 1 | Avada → Global Options → **Video Preloading** | Auto | Poner Auto otra vez |
| 2 | **Code Block del selector** (pestañas Brisa, Virgen, Misa, Ejército, Salmo, Lenguas): versión v3 | v2 (base64 original, guardado) | Pegar el base64 v2 |
| 3 | Elemento **Imagen de Brisa** → Skip Lazy Loading | No | Poner No |
| 4 | Elemento **Imagen de Brisa** → Fetch Priority | Auto | Poner Auto |

**Qué hace la v3 del selector (solo dos retoques sobre la v2):**
- El `<style>` que crea el script ya no oculta Brisa (`ids.slice(1).map`), solo Virgen, Misa, Ejército, Salmo y Lenguas.
- En `activate` se oculta o muestra Brisa a mano cuando se elige otra pestaña.
- Resto del código idéntico (comprobado con `diff`). Cabecera con línea «v3 · 16/12/2026».

## 3. Qué se descubrió

**Confirmado (✅)**
- **Vídeo de Lenguas:** MP4 de 23 MB (4 min 41 s). Con *Preloading = Default* mandaba el valor global (Auto) y el móvil lo bajaba entero: era el 96 % de los 24 MB de la página.
- **Saltos (CLS):** los causaba la fila del pie de página (`fusion-builder-row-10`), con tres saltos (0,140 + 0,089 + 0,037 = 0,266). Motivo: el script ocultaba también Brisa hasta `DOMContentLoaded`, así que el contenido aparecía de golpe y empujaba el pie.
- **LCP:** el elemento es la imagen `brisa.webp`. Antes tardaba 7,9 s en pedirse, porque la cargaba el lazy load de Avada. Ahora lleva `fetchpriority="high"` y `disable-lazyload` en el HTML.
- Los 7 bloques de «Intenciones de hoy» son los 7 días de la semana.
- El servidor responde bien (TTFB 40-80 ms, HTML de 45,9 kB).

**Importante para el equipo (✅)**
- Con la codificación de Code Block activa (*Disable Code Block Encoding* en off), **el código nuevo hay que pegarlo en base64**. Pegar el código normal rompe las pestañas (se ven todos los apartados y los botones sin estilo). Esto pasó el 16 dic a las 22:00 y se recuperó pegando la v3 en base64.

## 4. Pendiente

1. **Critical CSS (hacia el 23 dic).** El FCP es 2,3 s y el LCP no puede bajar de ahí. Lo frena `fusion-styles` (205 KiB, ~1.050 ms bloqueando en móvil; 188 KiB sin usar). Es núcleo de Avada y global. No activar antes, ni la optimización de CSS/JS de LiteSpeed.
2. **Opcional, v4 del selector (⚠️):** quitar la animación `ctFade` (0,35 s) de Brisa en la primera carga. El retraso de renderizado es de ~300 ms, parecido, pero es una hipótesis. Hay que pegarla en base64.
3. **Peso total de la página 🔲:** no se ha confirmado todavía con captura. Si el aviso «Evita cargas útiles de red de gran tamaño» ya no sale en móvil, el vídeo ya no se descarga.
4. **Desglose del LCP 🔲:** en las pasadas de hoy PageSpeed da «retraso de carga de recursos» de 5.150 y 7.140 ms, que no cuadra con un LCP de 2,6 s en la misma pasada. ⚠️ Posiblemente son tiempos observados frente a simulados. Fiarse de la métrica. Conviene mirar los **datos de campo** (usuarios reales), si PageSpeed los muestra, y confirmar con ellos.
5. **Speed Index móvil (7,7 a 13,6 s):** demasiado ruido para decidir nada.
6. **Episodio de Charlas de la Biblia** (CLS 0,121; LCP móvil 4,1 s): sin tocar. Mismo método: ver qué elemento se mueve y qué es el LCP. Solo se quita el lazy load de la imagen principal de esa página.
7. **Imágenes** (`misa.webp`, `brisa.webp`, `Diseno-sin-titulo-2.webp`): pesos y medidas sin medir. `brisa.webp` pesa 40 KiB.
8. «Your Content Goes Here» en Misa: sin confirmar si se ve en pantalla.
9. Ejército: se cargan los 7 días aunque solo se vea uno. No es prioridad (miniaturas ligeras).

## 5. Avisos

- **Video Preloading = None es global:** afecta a cualquier vídeo propio de la web. Al pulsar play puede tardar un poco más en arrancar y no se ve la duración hasta entonces.
- **No poner Skip Lazy Loading ni Fetch Priority = High en global.** Solo en la imagen principal de cada página. En global se descargarían todas las imágenes a la vez.
- Entrando con un enlace tipo `/conecta-cada-dia/#tab-salmo`, Brisa se ve un instante y luego pasa a Salmo. Es solo para quien entra con ese enlace.
- Entre las dos medidas, los archivos de Avada pasaron de `ver=3.17.2` a `3.17.3` (actualización o regeneración de caché). No cambia las conclusiones, pero conviene saberlo.
- Cualquier cambio de código va por Proyecto 11; PHP o servidor, por Carlitos. Un cambio cada vez, y después Reset Avada Caches y ventana privada.

*Para la mayor gloria de Dios · tiritaito.com*
