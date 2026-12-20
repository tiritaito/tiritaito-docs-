# TIRITAITO.COM — Rendimiento de la web (registro)
**Qué se planeó el 11 de diciembre, qué se hizo del 15 al 18 de diciembre, con qué resultado y qué se aplazó**
*Versión 2 · 18 de diciembre de 2026 · Antes era el plan y la guía en sencillo; ahora es su registro. El plan original se puede ver en el historial de git. Destino: `02-metodologia/` (🔲 confirmar la ruta actual) · Une y simplifica `INVESTIGACION_LITESPEED_CACHE.md`, `INVESTIGACION_FILEBIRD_PRO.md` e `INVESTIGACION_CACHE_E_IMAGENES.md`*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

**Marcas:** ✅ confirmado · ⚠️ deducido, conviene comprobarlo · 🔲 sin saber o sin hacer.

**Dónde está cada cosa hoy:** valores y marcha atrás de cada ajuste → `AVADA_BASE.md` §4 y `00_CORE.md` §1 · cómo se trabaja a diario → `RENDIMIENTO_Y_CACHE.md` · reglas para las cuentas de IA → `EQUIPO_Y_PROYECTOS_CLAUDE.md`.

---

## 1. Resumen: cómo terminó

| Tema | Conclusión del plan (11 dic) | Cómo quedó (18 dic) |
|---|---|---|
| **LiteSpeed Cache** | Sí, solo la caché de páginas | ✅ Instalado y configurado el 16 dic (7.9.5); caché móvil el 18 dic |
| **Avada** | Se encarga de estilos, imágenes y letra | ✅ Ajustes de la fase 4 aplicados. **Critical CSS activo en toda la web** (17-18 dic) |
| **Imágenes** | De ~20 copias por foto a ~5 | ⚠️ **Hecho en parte:** quitados los 9 tamaños marcados (L) y umbral de 2560 a 1920. Lo demás, aplazado |
| **FileBird Pro** | Dejarlo hasta la limpieza y decidir | 🔲 Sin decidir (fase 6) |
| **Performance Wizard** | Opcional, al final, solo algunos pasos | ❌ **Descartado** |
| **Avada One** | Pendiente | 🔲 Pendiente (fase 6) |

**Resultado medido** (PageSpeed, móvil, laboratorio, una pasada, ruido de ±7): Inicio 81 → 88 y Conecta 50 → 91. Cuadro completo en §5.

---

## 2. Decisiones del plan: cómo quedaron

| # | Decisión | Cómo quedó |
|---|---|---|
| 1 | La caché se vacía sola y al momento cuando algo cambia; una hora de caducidad como red de seguridad | ✅ TTL de 1 hora. Purga automática a las 00:30 de `/` y `/conecta-cada-dia/`; lo publicado desde la app se ve al instante (✅ probado) |
| 2 | Pasar de ~20 a ~5 copias por imagen | ⚠️ **Solo parcial:** 9 tamaños marcados (L) quitados y umbral de 1920. No consta que se redujera a 3 tamaños de Avada (400, 800, 1200) ni que se quitaran los de WordPress |
| 3 | Decidir FileBird tras la limpieza | 🔲 La limpieza no se completó; pasa a la fase 6 |
| 4 | Avada One pendiente hasta medir | ✅ Pendiente; se revisa con los datos de usuarios reales (hacia el 14 de enero de 2027) |

**Decisiones nuevas, tomadas por el camino:**
- **Critical CSS se adelantó:** el plan decía «tras una semana estable (desde el 16 de dic)»; se activó el 17 dic y se aplicó a toda la web el 18 dic. 🔲 No se anotó el motivo.
- **Se trabaja como si Avada no regenerara Critical CSS sola** al guardar (Carlitos). Reglas de regeneración en `AVADA_BASE.md` §4.3.
- **Performance Wizard no se usa** (nunca el paso «Elements»); tampoco «Run Element Scan».
- **No hacer nada más con el aviso `fetchpriority`** de PageSpeed por ahora (Carlitos, 18 dic): se revisa hacia el 14 de enero.
- **El código para la web se entrega en claro** y se pega en el campo del Code Block; el base64 solo como excepción y generado con código.
- **Regla 6 de Proyecto 11 aprobada** (18 dic): el CSS que oculta o reserva espacio en el primer pintado va en un `<style>` dentro del Code Block.
- **Cron de cPanel aplazado:** solo se retoma si el salmo o las lecturas no cambian solos tras medianoche.

---

## 3. Cronología de lo hecho

| Fecha | Fase | Qué | Marcha atrás |
|---|---|---|---|
| 15-16 dic | 0 a 2, imágenes | Quitados los 9 tamaños marcados (L); umbral de imagen grande de 2560 a 1920 | Restaurar el valor anterior en Avada |
| 16 dic | **3, LiteSpeed Cache 7.9.5** | Caché activada; sin caché para usuarios con sesión, REST API y móvil; TTL 3600; excluidas `/conecta-cada-dia/` y `/wp-json/tiritaito/`; resto apagado; snippet `tt-cache-api.php`; purga a las 00:30; ajustes exportados fuera del repositorio. Verificado: `/medios` sin clave da 401; `/datos` no entra en caché; lo publicado desde la app aparece al instante | Caja de herramientas → Debug → «Disable All Features», o desactivar el plugin |
| 16 dic | **4, Avada** | Block Styles Off; Preload Key Fonts ninguna; límite de revisiones 10; Google Maps, Avada Slider y FAQs Off. Se quedan Forms, Off-Canvas y Studio; jQuery en el pie se deja | Restaurar el valor y *Reset Avada Caches* |
| 16-17 dic | **Conecta (Hno A)** | Video Preloading de Auto a None (global); selector de pestañas v3; imagen de Brisa con *Skip Lazy Loading* y *Fetch Priority High* | Poner Auto; pegar el v2 guardado; poner No y Auto |
| 17 dic | **Critical CSS** | Activado (Global Options → Performance → Dynamic CSS & JS); generado para Inicio, Conecta y 18 páginas | Borrar lo generado o ponerlo en Off, y purgar LiteSpeed |
| 18 dic | Caché móvil | Activada en LiteSpeed; funciona. Escribe en el `.htaccess` | Ponerla en Off |
| 18 dic | **Critical CSS en toda la web** | Páginas y tipos de contenido; sin fallos según Carlitos. 🔲 Episodio y Temporada: regenerar cuando Hno A termine su arreglo | Borrar lo generado o Off, y purgar |

### 3.1 Qué se descubrió (✅ salvo marca)

- **Conecta, causas:** el MP4 de Lenguas pesaba 23 MB y el móvil lo descargaba entero (96 % de los 24 MB de la página); la fila del pie saltaba porque el script del selector ocultaba Brisa hasta `DOMContentLoaded`; el elemento principal (`brisa.webp`) llegaba tarde por el lazy load.
- **Code Blocks:** con la codificación activa, pegar código normal en el shortcode en modo texto rompió las pestañas (16 dic, 22:00). Se recuperó pegando la v3 en base64; después se fijó la regla de pegar en claro en el campo del elemento. ⚠️ Dónde se pegó exactamente: sin confirmar.
- **Avada 7.17.3:** la web ya no estaba en la 7.16.4. Trae Critical CSS para *Global Single* de tipos propios, y corrigió un Critical CSS que rompía la página. 🔲 Quién y cuándo actualizó.
- **Documentación:** `avada.com` describe ya Avada One (otro producto); la de Classic está en `classic.avada.com`.
- **cPanel:** Carlitos sí tiene acceso (los documentos anteriores decían lo contrario por error).
- **Letra provisional:** se ve unos milisegundos antes de la buena (modo *swap*); «Preload Key Fonts» no sirve para archivos propios.
- **Formularios de Avada Forms:** funcionan (envío real probado, 18 dic).

---

## 4. Lo planeado que no se hizo (aplazado, sin cambios)

| Tema | Estado |
|---|---|
| Avada Image Sizes: de 14 a 3 (`fusion-400`, `fusion-800`, `fusion-1200`) | ⚠️ Solo quitados los 9 marcados (L). 🔲 ¿Siguen marcados 200 y 600? |
| Quitar tamaños de WordPress (snippet de `intermediate_image_sizes_advanced`) y regenerar miniaturas | Aplazado. **Nunca «Redimensionar imágenes existentes».** El snippet nunca se probó |
| 4 imágenes pesadas de la galería «¿Qué hacemos?» | Aplazado |
| Comprimir antes de subir desde la app | Aplazado. Mientras tanto: fotos de 1920 px y vídeos ligeros |
| jQuery en el pie | Se deja |
| Cron de cPanel (cada 5 minutos) | Aplazado (§2) |
| Precarga de letras (Yeah Papa y Poppins 400 en «Space before `</head>`») | 🔲 Recomendada, sin confirmar que se aplicó |
| Letra de reserva sin serifas para los títulos | Opcional; pregunta abierta |
| Imagen de fondo de la novedad de Inicio y página del episodio | Hno A |
| Avada One y FileBird | Fase 6 |

---

## 5. Mediciones (PageSpeed, móvil, laboratorio, una pasada, ruido de ±7)

| Página | 16 dic (partida) | Después | Lo principal se ve en |
|---|---|---|---|
| Inicio | 81 | **88** con Critical CSS | 4,5 s → 3,7 s |
| Conecta | 50 | 85 con los arreglos de Hno A; **91** con Critical CSS | 4,7 s → 2,6 s → 1,5 s |
| Seminarios | 84 | sin medir tras Critical CSS | 3,8 s |
| Episodio (Charlas de la Biblia, Moisés) | 81 | sin tocar; saltos (CLS) 0,121 | 4,1 s |
| Novena Espíritu Santo | 85 | sin medir tras Critical CSS | 3,8 s |

En ordenador: Inicio 99 y Conecta 91 (saltos 0,042; antes 0,264). Conecta en móvil tras los arreglos de Hno A: saltos 0,037 y TBT de 20 a 60 ms. Los datos de usuarios reales de PageSpeed resumen 28 días: el efecto completo se verá **hacia el 14 de enero de 2027**. El «Speed Index» de Conecta (8,6 s) sigue alto y no está explicado.

**LCP y `fetchpriority`:** lo único que queda, según Carlitos, es el LCP alto y el aviso «Se debe aplicar fetchpriority=high» en PageSpeed. Avada no tiene ajuste global y no conviene (solo la imagen principal de arriba, una o dos por página). No se hace nada más por ahora: el beneficio probable es pequeño y el trabajo es por plantilla.

---

## 6. Lecciones

1. **Un cambio cada vez, con el valor anterior anotado.** Es lo que permitió diagnosticar Conecta sin miedo.
2. **Medir antes y después**, con las mismas páginas, en móvil y con tres pasadas.
3. **El peso real venía de lo grande, no de lo pequeño:** un vídeo de 23 MB pesaba más que todo lo demás junto.
4. **El orden de las cachés importa:** *Reset Avada Caches* → *Purgar todo* → ventana privada.
5. **Critical CSS son estilos, no contenido:** regenerar solo cuando cambia el aspecto de la parte de arriba.
6. **Las cuentas de IA y las notas viejas se contradicen con la realidad si no se actualizan** (LiteSpeed «no instalado», Avada 7.16.4, cPanel sin acceso): documentar el estado real el mismo día.

---

## 7. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Revisar las 18 páginas con Critical CSS en el móvil (hasta el 24 dic) y regenerar Episodio y Temporada cuando Hno A termine su arreglo.
2. Hno A: precarga de letras, repaso tras la 7.17, imagen de fondo de la novedad de Inicio y página del episodio.
3. Hacia el **14 de enero de 2027**: mirar los datos de usuarios reales de PageSpeed y decidir si se retoma la limpieza de imágenes, FileBird, el Performance Wizard o Avada One.
4. Propuesta: regenerar todo Critical CSS el primer lunes de cada mes y tras cada actualización.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Siguen marcados los tamaños de Avada 200 y 600? ¿Se reduce a 400, 800 y 1200? |
| 2 | ¿Se aplicó la precarga de las letras? ¿Se pone letra de reserva a los títulos? |
| 3 | ¿Por qué se adelantó Critical CSS a antes de la semana estable? (motivo sin anotar) |
| 4 | ¿Dónde pegó Hno A el código de Conecta (campo del elemento o shortcode en modo texto)? |
| 5 | ¿Se retoma el cron de cPanel? (solo si el salmo o las lecturas no cambian solos tras medianoche) |
| 6 | ¿Cuántos archivos hay en la biblioteca y cuánto ocupan? ¿Quién abre la biblioteca además de Hno A? |
| 7 | ¿Se usan Blog, Portfolio o «Recientes» de Avada en alguna página? |
| 8 | ¿Por qué el «Speed Index» de Conecta sigue alto? |

---

## 8. Fuentes

Consultadas el 11 de diciembre de 2026 para el plan original: documentación de Avada (imágenes responsive, Speed & Performance, Performance Wizard, cachés, información de actualización, suscripciones y Avada One), y `INVESTIGACION_LITESPEED_CACHE.md`, `INVESTIGACION_FILEBIRD_PRO.md` e `INVESTIGACION_CACHE_E_IMAGENES.md`. ⚠️ Las URL de `avada.com/documentation` hoy remiten a Avada One: la documentación de nuestra versión está en `classic.avada.com`. Para la optimización: informes del 16 y 17 de diciembre y el informe de Critical CSS (Proyecto 11).

---

*Para la mayor gloria de Dios · tiritaito.com*
