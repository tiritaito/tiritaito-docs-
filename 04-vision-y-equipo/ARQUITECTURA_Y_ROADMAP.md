# TIRITAITO.COM — Arquitectura y Roadmap
**Visión de conjunto: FODA, política sobre la web vieja, hoja de ruta por fases, glosario del equipo**
*Fusiona: INFORME_ESTRATEGICO_2026_1.md (Resumen ejecutivo, Parte 4, 7, 8, 9, Glosario) — sin duplicar el detalle de Avada ya cubierto en `AVADA_BASE.md` ni el diagnóstico técnico ya cubierto en `METODOLOGIA_CONSTRUCCION.md`*
*Audiencia: Carlitos (visión de conjunto) · útil también para Hna MF y editores (glosario incluido)*
*Ampliado con enlace al mecanismo de dos ordenadores — 31 julio 2026 · **Actualizado el 1 de diciembre de 2026:** plan de lanzamiento en jornada única (`LANZAMIENTO_WEB_NUEVA.md`), referencias repuntadas a los documentos nuevos (`AVADA_BASE.md`, `AVADA_ELEMENTOS_Y_PATRONES.md`, `SISTEMAS_ACF.md`, `EQUIPO_Y_PROYECTOS_CLAUDE.md`), Avada 7.16.4 y fases 3-5 reescritas***

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 0. Qué es este documento

Responde: **¿por qué se está haciendo la web nueva, cuáles son los riesgos y oportunidades reales, y en qué orden general se ejecuta?** Es la visión de conjunto — no el detalle técnico de cómo se construye cada pieza.

| Si necesitas... | Ve a este documento en su lugar |
|---|---|
| Cómo funciona Avada / Local técnicamente | `AVADA_BASE.md` |
| Qué elemento de Avada resuelve una necesidad | `AVADA_ELEMENTOS_Y_PATRONES.md` |
| El nombre exacto de una casilla o cómo está montado un sistema | `SISTEMAS_ACF.md` |
| Dónde construir una pieza de contenido decidida | `METODOLOGIA_CONSTRUCCION.md` |
| Qué migrar de la web vieja | `MIGRACION_CONTENIDO.md` |
| **Cómo se lanza la web nueva (plan del día D, vuelta atrás, checklist)** | `LANZAMIENTO_WEB_NUEVA.md` |
| Quién hace qué, cuentas de Claude, GitHub | `EQUIPO_Y_PROYECTOS_CLAUDE.md` |
| Qué secciones tiene la web y en qué orden construirlas | `ALCANCE_WEB_NUEVA.md` |
| **Por qué este plan, FODA, fases generales, glosario** | **Este documento** |

---

## 1. Resumen ejecutivo

**Situación:** Tiritaito.com operaba sobre una base técnica con deuda acumulada — CSS huérfano, arquitectura de Avada no aprovechada, y un entorno de producción que era simultáneamente el único laboratorio de desarrollo. Diagnóstico completo en `METODOLOGIA_CONSTRUCCION.md`.

**Decisión estratégica adoptada:** construir una web nueva desde cero en Local by Flywheel, con Avada como sistema base, mientras la web actual sobrevive en mantenimiento mínimo.

**Veredicto:** correcta. Los riesgos son gestionables (Sección 2). Las oportunidades son mayores que los riesgos si se ejecuta con disciplina.

**Cómo se llega al lanzamiento (decidido el 26 de noviembre de 2026):** en una **jornada única**. El disco de Raiola no admite dos webs a la vez, así que ese día se retira la web vieja del servidor con copias fuera, se ensaya la nueva en `staging.tiritaito.com` y, si el ensayo sale bien, se pasa a oficial el mismo día; si sale mal, se restaura la vieja y se elige otro día. Detalle en `LANZAMIENTO_WEB_NUEVA.md`.

---

## 2. FODA

### 2.1 Fortalezas

| # | Fortaleza | Detalle |
|---|---|---|
| F1 | Entorno local profesional (Local by Flywheel) | Blueprints, múltiples sitios en paralelo, SSL local idéntico a producción — detalle completo en `AVADA_BASE.md` Sección 2. Live Link sirve para enseñar la estructura, no para revisar diseño |
| F2 | Equipo complementario | Los roles se complementan bien (ver `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 1) — Hna C hace de puente entre criterio de producto y capacidad técnica, sin que ninguno de los dos falte |
| F3 | Base técnica existente | El sistema REST API, los importadores (podcast y vídeos), el sistema `--tt-*`, el contrato de `wp_options`/ACF — código probado que se migra limpio, no se reinventa |
| F4 | Avada es maduro | 7.16.4 en Local y en producción (confirmado por Carlitos, 28 nov 2026), con los plugins actualizados |
| F5 | Decisión de no heredar deuda | Empezar desde cero en local, sin presión de producción, permite hacerlo bien — es raro y valioso |

### 2.2 Debilidades

| # | Debilidad | Detalle |
|---|---|---|
| D1 | Curva de aprendizaje de Avada | Demasiadas opciones sin un mapa claro de qué ignorar — mitigado por `AVADA_BASE.md` y `AVADA_ELEMENTOS_Y_PATRONES.md` |
| D2 | Riesgo de replicar los mismos errores | Si no se formaliza la arquitectura antes de construir, la web nueva acumulará la misma deuda, solo que más rápido |
| D3 | La web vieja necesita mantenimiento mínimo | Durante el desarrollo de la nueva, la vieja puede empeorar si no se define bien qué no se toca (Sección 3) |
| D4 | Migración y despliegue | Decisión de contenido cerrada (julio 2026): solo SEO 301 + reconectar Creators; el resto se recrea (`MIGRACION_CONTENIDO.md`). **Plan de despliegue ya documentado (1 dic 2026): jornada única, `LANZAMIENTO_WEB_NUEVA.md`.** Falta cumplir sus requisitos y ejecutarlo |
| D5 | WPMobile.app — terreno casi inexplorado | Licencia comprada, poco más — ver `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 8 |
| D6 | El entorno Local puede perderse por completo | Ya ocurrió una vez (26 julio 2026) — sin causa documentada. Ver `AVADA_BASE.md` Sección 2.2 (Blueprint como red de seguridad) |
| D7 | Trabajar con dos ordenadores multiplica el riesgo de D2/D6 | Local no sincroniza nada entre ordenadores por sí solo — sin el procedimiento acordado (`AVADA_BASE.md` Sección 2.3), es fácil terminar con un WordPress vacío en el segundo ordenador, o perder trabajo real al no poder fusionar dos copias divergentes |
| D8 | El disco de Raiola está casi lleno | 30 GB casi llenos con otras cosas que no se pueden sacar; la web vieja ocupa 11-12 GB. No caben dos webs a la vez: de ahí la jornada única con horas de caída (`LANZAMIENTO_WEB_NUEVA.md` Sección 1) |

### 2.3 Riesgos

| # | Riesgo | Mitigación |
|---|---|---|
| R1 | Scope creep (riesgo alto) | "Ya que estamos, hagamos también X, Y, Z" — el riesgo más peligroso. Hna C define el alcance, congelado en `ALCANCE_WEB_NUEVA.md`; lo que no está ahí no entra hasta v2 |
| R2 | La web vieja se degrada mientras tanto (riesgo medio) | Lista de "solo esto se toca" — correcciones de bugs críticos únicamente (Sección 3) |
| R3 | Avada Lock-in (riesgo bajo pero real) | Conocido y aceptado — Avada es maduro, con empresa detrás; la alternativa (Gutenberg, Elementor, Bricks) tiene sus propios lock-ins |
| R4 | Fragmentación de Claude Projects (riesgo medio) | Resuelto con `EQUIPO_Y_PROYECTOS_CLAUDE.md` — una cuenta por proyecto, GitHub como fuente única |
| R5 | WPMobile.app vs PWA Creators (confusión de herramientas) | Son herramientas distintas para públicos distintos — definido en `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 8 |
| R6 | Reinventar en código lo que Avada+ACF ya resuelve nativo (riesgo medio, ya materializado una vez) | Un shortcode `[tt_novedades]` llegó a construirse por error el 26/07/2026 replicando el patrón antiguo, antes de corregirse a Post Cards+Dynamic Content. Mitigación: principio de "mínimo código posible" en `AVADA_BASE.md` Sección 1 y en `AVADA_ELEMENTOS_Y_PATRONES.md` Sección 1 |
| R7 | Trabajo perdido por divergencia entre dos ordenadores (riesgo medio, ya materializado una vez como confusión — 31/07/2026) | El segundo ordenador apareció con un WordPress vacío por no partir de un backup del principal. Mitigación: procedimiento de `AVADA_BASE.md` Sección 2.3 — el ordenador principal gana siempre, backup previo obligatorio, tabla de registro de cambios como red de seguridad |
| R8 | Fallos silenciosos del importador del podcast (feed caído, relaciones vacías) | Pantalla de estado con registro por canal; no borra nada solo; un feed vacío no toca nada (`SISTEMAS_ACF.md` Sección 4) |
| R9 | El día del lanzamiento sale mal (riesgo medio) | Hay horas con la web pública en mantenimiento y la promoción no se ensaya aparte. Mitigación: copias de la web vieja comprobadas en Local, hora límite de decisión, criterios GO / NO-GO y vuelta atrás (`LANZAMIENTO_WEB_NUEVA.md` Secciones 5 a 9) |

### 2.4 Oportunidades

| # | Oportunidad | Detalle |
|---|---|---|
| O1 | Header Builder elimina el problema del header | El hack CSS de ocultar el header desaparece — es un objeto visual que Hna C puede modificar sin código |
| O2 | Layouts eliminan el Global Element manual | El equipo editorial publica sin preocuparse de si el menú aparece |
| O3 | Paleta formal de colores en Avada | Hna C puede experimentar con tono desde Global Options sin arriesgar producción ni pedir ayuda técnica |
| O4 | Velocidad desde cero | Una web bien configurada puede cargar entre 2 y 4 veces más rápido — la deuda de velocidad no se hereda |
| O5 | Blueprint de Local como activo reutilizable | Una vez configurada correctamente, se guarda como Blueprint — base limpia para cualquier sitio futuro |
| O6 | WPMobile.app integrado desde el principio | Si la arquitectura se piensa con la app en mente desde ahora, la integración futura será mucho más limpia (`EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 8) |
| O7 | ACF Pro + elementos nativos reducen el mantenimiento a largo plazo | Novedades y Devocional (confirmados 26/07/2026) demuestran que Hna C y los editores pueden gestionar contenido dinámico desde wp-admin sin depender de código nuevo cada vez |
| O8 | Local Cloud Backups habilita trabajo puntual en dos ordenadores sin depender de USB ni de compartir carpetas manualmente | Confirmado y en uso (31/07/2026) — ver `AVADA_BASE.md` Sección 2.3. No es sincronización en tiempo real, pero resuelve de forma razonable el caso de sesiones puntuales |
| O9 | Importador de feeds | Los episodios entran solos desde Spotify y la web nueva no depende de teclearlos; el mismo patrón sirve ya a Seminarios, Música y Vía Crucis (importador de vídeos de YouTube) |
| O10 | Contenido diario automatizado | Misa (lecturas) y Salmo del día se actualizan solos desde Evangelizo y el podcast Salmos; el equipo solo sube lo que de verdad es suyo (`SISTEMAS_ACF.md` Sección 7) |

---

## 3. Qué hacer con la web vieja — modo supervivencia

**Política:** la web vieja solo se toca para correcciones de bugs que impidan su funcionamiento básico. No se añaden features. No se experimenta.

**Lista de "no tocar":**
- No actualizar Avada hasta que la nueva esté lista
- No añadir snippets PHP nuevos
- No experimentar con LiteSpeed Cache
- No cambiar estructura de páginas existentes

**Mantenimiento mínimo permitido:**
- Corrección de errores en snippets activos
- Subida de contenido por los editores
- Actualización del endpoint REST si es crítico (comunicando al equipo)
- Actualización de WordPress core (seguridad) — siempre con backup previo

**Respecto a Tiritaito for Creators:** tiene dos versiones — V1 (web vieja, solo mantenimiento, se retira con ella) y V2 (web nueva, desarrollo activo). Ver `TIRITAITO_FOR_CREATORS_VERSIONS.md` §1.

⚠️ **Fecha de caducidad conocida (decisión de Carlitos, 26 julio 2026), concretada el 26 de noviembre de 2026: la web vieja (V1) desaparece del servidor el día del lanzamiento**, que es una jornada única (`LANZAMIENTO_WEB_NUEVA.md`). Ese día se retira también el HTML de V1 y se reparte V2 con token y dirección nuevos. Sin fecha exacta todavía: se elige cuando se cumplan los requisitos del plan. Desde ese día la web vieja solo existe en copias, que se guardan **45 días**; el Proyecto 1 se archiva o elimina con ellas (`EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 2).

---

## 4. Hoja de ruta

### Fase 0 — Aprender antes de construir

- [ ] Ver documentación oficial de Avada: Header Builder, Footer Builder, Layouts, Global Options, Off Canvas Builder (`AVADA_BASE.md`)
- [ ] En el Local, ejercicios sin presión: crear un header visual, configurar un Layout, probar la paleta de colores
- [ ] Search Console: no hay ninguna propiedad registrada; **se crea después del lanzamiento** (decisión del 26 nov, `LANZAMIENTO_WEB_NUEVA.md` Sección 4.13) y Hna MF recibe entonces los datos reales (`EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 9)

### Fase 1 — Configurar la base de Avada

La configuración de base (Layouts, Header y Footer Builder, Global Options, tipografía, paleta) y su estado de construcción están en `AVADA_BASE.md` Secciones 3 a 5; no se repiten aquí para no duplicar mantenimiento. Resumen: Global Options → Header/Footer Builder → Layouts → Blueprint → migrar snippets PHP base. Pendientes visibles de la base: retoques del header «Studio», diseño y prueba del menú móvil (Off-Canvas «Menu Movil») y un Blueprint «de base» de referencia (`AVADA_BASE.md` Sección 3).

### Fase 2 — Construir páginas principales

**Esta fase sigue el orden de prioridad de `ALCANCE_WEB_NUEVA.md`** — ese documento es la fuente de verdad de qué se construye primero, no este. Dónde vive cada pieza: `METODOLOGIA_CONSTRUCCION.md` y `SISTEMAS_ACF.md`.

### Fase 3 — Preparar el lanzamiento (sin caída)

Decisión de contenido cerrada en `MIGRACION_CONTENIDO.md` (julio 2026): solo se migran las redirecciones 301 y la conexión de Tiritaito for Creators; el resto se recrea. El despliegue está documentado en `LANZAMIENTO_WEB_NUEVA.md`. Lo que hay que hacer antes del día D (resumen; detalle en sus Secciones 5 y 6):

- [ ] Copias de la web vieja descargadas y abiertas con éxito en Local; descarga cronometrada
- [ ] Rastreo con Screaming Frog de la web vieja y tabla de 301
- [ ] Local limpio y auditado (Code Blocks sin dominios de Local); **dos SQL** generados (`staging.` y `www.`) y `wp-content` empaquetado
- [ ] cPanel preparado: PHP igual al de Local, `max_execution_time` en 300, subdominio `staging.` con SSL y contraseña, bases de datos de ensayo y de producción
- [ ] Clave de YouTube de producción, token de escritura nuevo y HTML de V2 listo
- [ ] Prefijos de URL de los tipos propios aplicados (`SISTEMAS_ACF.md` Sección 8)
- [ ] Editores avisados de las horas de caída

### Fase 4 — QA y velocidad

- [ ] Test de velocidad (Google PageSpeed Insights) — correrlo en incógnito como referencia, en cuanto la web esté en producción
- [ ] Test en móvil real y revisión en las tres vistas (Desktop / Medium / Small). **No usar Live Link para el QA visual** (`AVADA_BASE.md` Sección 2.2): DevTools sobre `tiritaito-real.local` o un móvil real en la misma red
- [ ] LiteSpeed Cache configurado correctamente (exclusiones de `/wp-json/tiritaito/`, `data-tt-sel` y demás scripts; `AVADA_BASE.md` Sección 6.4)
- [ ] Verificar que todos los snippets funcionan (en el ensayo del día D, en el orden de `LANZAMIENTO_WEB_NUEVA.md` Sección 4.11)
- [ ] **Avada Performance Wizard y Critical CSS: una semana después del lanzamiento, con el sitio estable, no antes.** El propio fabricante advierte que hacerlo antes de que el sitio esté terminado puede desactivar funciones que luego hacen falta (`AVADA_BASE.md` Secciones 4 y 7)

### Fase 5 — Lanzamiento (jornada única)

Decisión de Carlitos y Hna C sobre el día; se elige cuando se cumplan los requisitos de `LANZAMIENTO_WEB_NUEVA.md` Sección 5. Ese día: retirada de la web vieja → ensayo en `staging.` → punto de decisión GO / NO-GO → promoción o vuelta atrás. **Es también el momento en el que la web vieja (V1) se retira por completo — ver Sección 3.** Después: vigilar el primer día y la primera noche, y mantener las copias de la web vieja 45 días.

---

## 5. Conclusiones y recomendaciones

**Recomendación 1 — No empezar a construir hasta terminar la Fase 0.** La tentación es abrir Avada y empezar a hacer páginas. El error que trajo la deuda técnica actual fue exactamente ese.

**Recomendación 2 — Hna C define el alcance antes de la Fase 1.** Esa pregunta tiene que tener respuesta escrita (`ALCANCE_WEB_NUEVA.md`) antes de instalar Avada en serio. Si no, el scope creep llegará.

**Recomendación 3 — Un solo desarrollador principal por sprint.** Dos personas tocando los mismos archivos de Avada en Local pueden crear conflictos. Decidir quién construye en cada sprint; el otro revisa. **Cuando de verdad hace falta trabajar con dos ordenadores a la vez, ver el procedimiento de `AVADA_BASE.md` Sección 2.3 — el ordenador principal gana siempre, lo hecho en el segundo se reaplica a mano.**

**Recomendación 4 — El Blueprint de Local como red de seguridad.** No termina nada «cuando parece bien»: termina cuando el Blueprint está guardado. **Reforzado tras la pérdida del entorno del 26 de julio de 2026** y, de nuevo, **el día antes del lanzamiento** (Blueprint y copia en la nube, `LANZAMIENTO_WEB_NUEVA.md` Sección 6).

**Recomendación 5 — WPMobile.app: definición antes de tocarlo.** Ver `EQUIPO_Y_PROYECTOS_CLAUDE.md` Sección 8 — hay preguntas de licencia y arquitectura que conviene resolver antes de construir, no durante. Se activa **solo** al cambiar de web, no en el ensayo.

**Recomendación 6 — Search Console, después de lanzar.** (Sustituye a la recomendación anterior de activarla ya.) Decisión del 26 de noviembre de 2026: no hay propiedad registrada y, mientras la web vieja siga siendo la que se retira, no hay histórico que aprovechar; se crea una propiedad de «prefijo de URL» tras el lanzamiento, con el archivo HTML (`LANZAMIENTO_WEB_NUEVA.md` Sección 4.13). Los datos que recoja pasan a ser el criterio objetivo para priorizar mejoras.

**Recomendación 7 — Código como último recurso, no como punto de partida (añadida 26 julio 2026).** El equipo ya tiene un ejemplo real de por qué: un shortcode se construyó por error el mismo día en que ACF+Post Cards resolvía lo mismo sin código. Antes de escribir un snippet nuevo, agotar primero la opción nativa de Avada + ACF (`AVADA_BASE.md` Sección 1).

**Recomendación 8 — No lanzar «a medias».** (Añadida 1 diciembre 2026.) El día D tiene hora límite y criterios GO / NO-GO escritos de antemano; si no se cumplen, se vuelve a la web vieja sin discutir y se elige otro día. Después del lanzamiento, volver atrás solo es razonable en las primeras 48 horas (`LANZAMIENTO_WEB_NUEVA.md` Sección 9).

---

## 6. Glosario para el equipo

*Explicaciones en una frase, pensadas para quien no tiene el vocabulario técnico de memoria.*

| Término | Qué es |
|---|---|
| Fusion Builder | El editor visual de páginas de Avada — el que se usa para maquetar páginas |
| Header Builder | Editor visual de cabeceras de Avada, separado del editor de páginas |
| Avada Layouts | Sistema de plantillas de Avada que define qué cabecera/pie usa cada tipo de página |
| Global Options | El panel de configuración global de Avada (colores, tipografía, rendimiento) |
| Global Element | Un bloque de Avada que se edita una vez y cambia en todos los sitios donde está — nunca admite contenido distinto por instancia |
| Saved Element (Guardado) | Un bloque de Avada guardado que se inserta como punto de partida — cada copia es independiente |
| ACF (Advanced Custom Fields) | Plugin, incluido gratis con la licencia de Avada, que permite crear campos de contenido personalizados (texto, fecha, imagen...) que Avada puede leer con Dynamic Content |
| Options Page (de ACF) | Un solo grupo de campos ACF que se sobrescribe — para contenido de "un solo valor" como el mensaje del día |
| CPT (Custom Post Type) | Un tipo de contenido de WordPress hecho a medida, además de las "Entradas" y "Páginas" normales — para contenido en lista, con altas y bajas independientes |
| Code Snippets (PHP) | Lógica de servidor: REST API, shortcodes, procesamiento de feeds |
| Code Snippets (HTML) | Módulos interactivos: reproductor de podcast, widgets devocionales |
| Local by Flywheel | Entorno de desarrollo local donde se construye la web nueva |
| Blueprint | Copia guardada de un sitio en Local — punto de partida reutilizable, también sirve de copia de seguridad. Es una foto fija en el momento de guardarlo, no queda sincronizada con el sitio original después |
| Cloud Backups | Función de Local (v10+) para respaldar un sitio a Google Drive o Dropbox, restaurable en otro ordenador conectado a la misma cuenta — el mecanismo que sostiene el trabajo con dos ordenadores (`AVADA_BASE.md` Sección 2.3) |
| Live Link | Función de Local que comparte el sitio local por URL pública temporal. Sirve para enseñar la estructura, no para revisar diseño |
| wp_options | Tabla de WordPress donde se guarda configuración del sitio (textos, URLs dinámicas) |
| REST API | Sistema de comunicación entre la PWA Creators y WordPress |
| PWA Creators | Tiritaito for Creators — herramienta interna para editores, independiente de la web |
| WPMobile.app | Herramienta para crear la app nativa para la comunidad de usuarios |
| Feed | La dirección técnica de la que Spotify publica un programa |
| Importador | Programa propio que lee los feeds o las listas de YouTube y crea en la web las fichas (episodios, temporadas, canciones, vídeos) |
| Canal, temporada y episodio (podcast) | Los tres niveles del podcast de la web nueva: un canal tiene temporadas y cada temporada tiene episodios |
| ACF Relationship | Casilla que enlaza una entrada con otras (por ejemplo, un canal con sus temporadas) |
| Novena de días | Novena de 9 días con un tipo de contenido propio, un molde de tarjeta y una portada con un carrusel de los 9 días |
| Molde de tarjeta | Diseño de una tarjeta de Post Cards, hecho una vez y repetido para todas las entradas |
| Staging (ensayo) | Copia de la web nueva en un subdominio privado (`staging.tiritaito.com`) para ensayar el lanzamiento sin tocar la web real |
| Jornada única | Ensayo y lanzamiento el mismo día: si el ensayo sale bien, se pasa a oficial ese día; si no, se vuelve a la web vieja |
| Redirección 301 | Una redirección permanente: avisa a Google y a los navegadores de que una dirección vieja ahora vive en otra |
| Search-replace | Cambiar en toda la base de datos una dirección por otra (la de Local por la de producción) |
| JetBackup | Sistema de copias de seguridad de Raiola, dentro del servidor |
| WP-Cron | El reloj interno de WordPress: lanza las tareas programadas (importadores, lecturas de Misa) cuando alguien visita la web |

---

## 7. Próximos pasos y preguntas abiertas

**Próximos pasos:**
1. Carlitos + Hna C: cerrar la revisión de `ALCANCE_WEB_NUEVA.md` — desbloquea la Fase 2 de este Roadmap sin necesidad de tocar este documento
2. Hno A: continuar la construcción en Local (`METODOLOGIA_CONSTRUCCION.md` Sección 6) — no depende de lo anterior
3. Carlitos: mirar la lista de comprobaciones de cPanel y hacer la copia propia de la web vieja con descarga cronometrada (`LANZAMIENTO_WEB_NUEVA.md` Secciones 10 y 11)
4. Hno A: preparar Local para el lanzamiento (auditoría de Code Blocks, dos SQL, medir el tamaño) y resolver los problemas del CSS maestro (`AVADA_BASE.md` Sección 6.3)
5. Guardar un Blueprint actualizado de Local de vez en cuando (Recomendación 4) — sin periodicidad fijada, salvo el día antes del lanzamiento
6. Carlitos + Hno A: si se repite el trabajo con dos ordenadores, seguir `AVADA_BASE.md` Sección 2.3
7. Cuando se cumplan los requisitos de `LANZAMIENTO_WEB_NUEVA.md` Sección 5: elegir el día

**Preguntas abiertas:**

| # | Pregunta | Por qué importa |
|---|---|---|
| 1 | ¿Cuándo se cierra la revisión de `ALCANCE_WEB_NUEVA.md` con Hna C? | Es el único bloqueante real de la Fase 2 |
| 2 | ¿Quién es "un solo desarrollador principal por sprint" en la práctica — se rota o es fijo? | Recomendación 3 — sin definir todavía. Conecta con la pregunta de cuándo se activa el segundo ordenador |
| 3 | ~~¿Hay fecha aproximada de lanzamiento?~~ **Respondida en parte (26 nov 2026):** no hay fecha; el equipo elige un día (un sábado, por ejemplo) cuando se cumplan los requisitos de `LANZAMIENTO_WEB_NUEVA.md` Sección 5 | Determina cuándo se retira V1 y la web vieja (Sección 3) |
| 4 | ¿Se lanza con Adapta RGPD, con otro aviso de cookies o sin ninguno? ¿Qué se queda de Jetpack? | Requisito previo al lanzamiento (`LANZAMIENTO_WEB_NUEVA.md` Sección 4.3) |

---

*Para la mayor gloria de Dios · tiritaito.com*
