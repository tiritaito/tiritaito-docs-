# TIRITAITO.COM — Hoja de ruta del lanzamiento
**Miércoles 9 de diciembre de 2026 · Paso a paso, de uno en uno**
*Versión del 8 de diciembre de 2026 · Resumen práctico de `LANZAMIENTO_WEB_NUEVA.md`, ajustado con los datos reales de los dos `.htaccess`*

---

## 0. Cómo se usa

- Dices **"paso X hecho"** y Claude te da el siguiente y qué debes ver.
- 🟥 = **no tiene vuelta atrás**. Claude avisa y espera tu **OK** antes.
- Si lo que ves **no** es lo que pone en **Debes ver**: **para** y cuéntalo (texto exacto o captura, sin contraseñas).
- **Nunca** pases contraseñas, tokens ni claves por el chat. Las pones tú donde toque.

| | Hora |
|---|---|
| **Inicio (T0)** | ______ |
| **Límite GO / NO-GO (T0 + 6 h)** | ______ |

---

## 1. El día de un vistazo

```
A. RETIRADA ──► B. ENSAYO (staging) ──► ¿GO o NO-GO? ──GO──► C. PROMOCIÓN ──► DESPUÉS
 la vieja sale     web nueva en            a T0 + 6 h              staging → public_html
 con copias        staging. con                │
 fuera             contraseña               NO-GO
                                               ▼
                                       R. VUELTA ATRÁS
                                       (restaurar la vieja)
```

---

## 2. Cambios respecto a tu plan (léelos antes de empezar)

Salen de leer los dos `.htaccess` reales.

| # | Qué | Por qué |
|---|---|---|
| 1 | **El `.htaccess` de `public_html` redirige 4 dominios a `/blog/`**: `tiritaito.com`, `tiritaito.net`, `tiritaito.org` y `laparroquia.es`. | Tu plan solo hablaba de la raíz. Ver A3 y C4. |
| 2 | **En C, el `.htaccess` (abrir la web) pasa al final** (ahora es C4). Antes van `wp-config` (C2) e importar (C3). | Si se abre antes, la web se vería a medias y WordPress podría mandar a los visitantes a `staging.` (⚠️ creo que lo hace; sin comprobar). Mientras tanto sigue el cartel. |
| 3 | **`DISABLE_WP_CRON` se queda en `true` hasta que Álvaro termine** (C6), no se borra en el `wp-config`. | Es lo que dice el plan oficial (secciones 4.8 y C5): el reloj no debe arrancar antes de tener la clave y los importadores revisados. |
| 4 | **La redirección `/blog/algo → /algo` NO incluye `/blog/` a secas.** | Quien ya entró a la web puede tener guardada la redirección vieja "raíz → `/blog/`". Si `/blog/` volviera a la raíz, vería un error de "demasiadas redirecciones" (conocimiento general, no probado aquí). |
| 5 | **Ninguno de los dos `.htaccess` protege `/wp-admin/`.** Lo único que nombra `wp-admin` en el de `blog` es una regla de LiteSpeed para `admin-ajax.php`. | No hay nada que copiar a mano: esa regla la vuelve a escribir el plugin. Si algo protege el panel, será Raiola en el servidor (⚠️ sin confirmar). Ver preguntas abiertas. |

**Los números de C son los de este documento.** Si prefieres el orden de tu plan original, dilo antes de C1.

---

## 3. Antes de empezar (marca todo)

**Archivos listos**
- [ ] `tiritaito-staging.sql.zip` y `tiritaito-www.sql.zip`
- [ ] `sitio-completo-limpio.zip`
- [ ] `mantenimiento.html` y las 4 líneas de mantenimiento 503
- [ ] `wp-config-staging.php` y `wp-config-produccion.php`, con claves de seguridad y datos de BD puestos por ti
- [ ] `htaccess-produccion.txt`

**cPanel**
- [ ] `staging.tiritaito.com` creado, con candado (SSL) (y con contraseña de carpeta, si decidiste ponerla)
- [ ] Base de datos de **ensayo** y de **producción** creadas, cada una con su usuario
- [ ] En JetBackup hay una copia **reciente** (mira la fecha)

**Equipo**
- [ ] Editores avisados: **hoy nadie edita** y los datos del día (Virgen, Brisa, Homilía, Lenguas) se recargan al final
- [ ] Álvaro tiene listos: token de escritura **nuevo**, clave de YouTube de **producción** y el HTML de la app V2 con la dirección de producción
- [ ] Licencia de Avada libre (ya comprobado)

---

## 4. FASE A — Retirada de la web vieja

| # | Paso | Debes ver |
|---|---|---|
| **A1** | phpMyAdmin → BD de la web **vieja** → **Exportar** → método **Rápido** → formato **SQL**. Guarda el `.sql` en **dos sitios** (ordenador + pendrive o disco). | Un `.sql` de más de 0 KB. |
| **A2** | Subir `mantenimiento.html` a `public_html`. | Aparece en la lista de archivos. |
| **A3** | `.htaccess` de `public_html` → **primero guarda una copia del original** (`htaccess-original`). Luego añade tus 4 líneas de mantenimiento **justo debajo de `# END RN PHP_VERSION` y antes de `RewriteEngine on`**. No toques el bloque de PHP 8.4. Guarda también una copia ya editada (`htaccess-con-mantenimiento`). | El archivo guarda sin error. |
| **A4** | Ventana privada: abre `tiritaito.com`, `www.tiritaito.com` y `tiritaito.net`. | **El cartel de mantenimiento** en los tres. Si te lleva a `/blog/`, las líneas están en el sitio equivocado (deben ir antes de `RewriteEngine on`). |
| **A5** 🟥 | **Borrar la carpeta `blog`** (omitir papelera). | Claude te lo pregunta antes. Ver aviso abajo. |
| **A6** | cPanel → Uso de disco. | **~12 GB libres.** Si hay menos, **para**. |
| **A7** | Mirar qué más hay en `public_html`. **No borres nada.** | Una lista de carpetas y archivos para apuntar. |

**Antes de A5 (te lo recordará Claude):**
1. El `.sql` de A1 está en dos sitios.
2. La copia propia abre en Local (ya comprobado).
3. JetBackup tiene una copia reciente.
4. **Desde este momento la web vieja solo existe en copias.** Sus imágenes y audios desaparecen del servidor: no se migran (decisión D9, ⚠️ sin confirmar). Si quieres conservar algo, es **ahora**.

---

## 5. FASE B — Ensayo en `staging.tiritaito.com`

*(Staging está fuera de `public_html`.)* Apunta cuánto tarda cada paso (subida, extracción, importación): sirve para la promoción.

| # | Paso | Debes ver |
|---|---|---|
| **B1** | Para `staging.tiritaito.com`: **PHP 8.4** y `max_execution_time` = **300** (cPanel → Seleccionar versión de PHP). | Los valores guardados. |
| **B2** | Subir `sitio-completo-limpio.zip` a la carpeta de staging y **extraerlo**. | Las carpetas de WordPress (`wp-content`, etc.). Si el zip trae un `wp-config.php` o un `.htaccess`, **para y avisa**. |
| **B3** | **NO tocar el `.htaccess` de staging** (si le pusiste contraseña de carpeta, está ahí). | Ventana privada en `https://staging.tiritaito.com`: si pusiste contraseña, **la pide**. Si no, entra directo (por eso B7 «Disuadir» es importante). |
| **B4** | Poner el `wp-config-staging.php` en la carpeta de staging, renombrado a **`wp-config.php`** (prefijo `wp_`, `DISABLE_WP_CRON` en `true`). | No queda ningún `>>> RELLENAR <<<` (salvo la clave de YouTube, comentada). |
| **B5** | phpMyAdmin → elige la BD de **ensayo** (¡no la de producción ni la vieja!) → Importar `tiritaito-staging.sql.zip`. | Mensaje verde de éxito y tablas `wp_…`. Si dice "archivo demasiado grande": **para** (se arregla subiendo `upload_max_filesize` y `post_max_size` en el selector de PHP). |
| **B6** | Entrar a `https://staging.tiritaito.com/wp-admin`. | El panel de WordPress. |
| **B7** | Ajustes → Lectura → **marcar «Disuadir a los buscadores»** → guardar. | Casilla marcada y guardada. |
| **B8** | Ajustes → Enlaces permanentes → **Guardar** (sin cambiar nada). | Aviso de guardado. Abre una sección (no la home): no da error 404. |
| **B9** | Registrar **Avada como staging** (con tu código; no me lo pases) y **Reset Avada Caches**. | Avada aparece registrado. |
| **B10** | **Álvaro:** clave de YouTube (en el `wp-config`), **token nuevo**, importadores en el orden de `LANZAMIENTO_WEB_NUEVA.md` §4.11. **Siempre «Simular» antes de sincronizar.** **No activar WPMobile.app** en el ensayo. | Estado de importadores sin errores. |
| **B11** | Pruebas: home, secciones, **un santo**, **un episodio con audio**, **una canción**. Mira también que ningún enlace lleve a `tiritaito-real.local`. | Todo carga completo; audio suena; la canción abre y cierra. |

### ⏱ GO / NO-GO (T0 + 6 h)

- **GO** si: la web carga entera, se entra al panel y los importadores no dan error.
- **NO-GO** si algo falla y no se arregla en el tiempo que queda → **Fase R**. No se promociona "a medias".

---

## 6. FASE C — Promoción (solo si GO)

*Mientras no llegue C4, la web pública sigue mostrando el cartel.*

| # | Paso | Debes ver |
|---|---|---|
| **C1** | En el Administrador de archivos (con **archivos ocultos visibles**): **mover** todo de staging a `public_html` **SIN el `.htaccess`**. Mover, no copiar. | Staging casi vacío; `public_html` con las carpetas de WordPress. Ventana privada: **sigue saliendo el cartel**. |
| **C2** | `wp-config.php` (el que acaba de llegar de staging): cambiar **solo los 3 datos de la BD de producción** (nombre, usuario, contraseña). **La línea `DISABLE_WP_CRON` se queda por ahora.** | Los 3 datos cambiados. Nada más. |
| **C3** | phpMyAdmin → BD de **producción** → Importar `tiritaito-www.sql.zip`. | Mensaje verde de éxito. Si avisa de que ya hay tablas: **para**. |
| **C4** | **Abrir la web:** `.htaccess` de `public_html` → sustituir todo por el contenido de `htaccess-produccion.txt` (quita mantenimiento, deja PHP 8.4, añade WordPress y los otros dominios apuntando a la web nueva). | Ventana privada: carga la **web nueva** en `www.tiritaito.com`. Si sale **error 500**: pon la copia `htaccess-con-mantenimiento` y avisa. |
| **C5** | Panel (`www.tiritaito.com/wp-admin`): **cambiar la contraseña de administración** (la de Local suele ser débil); *Ajustes → Lectura*: «Disuadir» **DESMARCADO**; Ajustes → Generales: direcciones `https://www.tiritaito.com` y zona `Europe/Madrid`; Enlaces permanentes → Guardar; **Reset Avada Caches**; **vaciar LiteSpeed**; registrar Avada (producción). | Todo guardado. Si LiteSpeed o Avada añaden sus bloques al `.htaccess`, es normal. |
| **C6** | **Álvaro:** token nuevo y clave de YouTube de producción, importadores en orden (**«Simular» primero**). **Solo después**, borrar la línea `DISABLE_WP_CRON` del `wp-config`. Activar WPMobile.app (solo aquí). | Importadores sin errores. |
| **C7** | *(Opcional, sin probar)* Redirección `/blog/algo → /algo`: quitar el `# C7:` de la línea del `.htaccess`. Probar 2 o 3 direcciones. Si algo se rompe, vuelve a ponerlo. | Una dirección vieja `/blog/algo` lleva a `/algo`. |
| **C8** | Pruebas: home, 5 secciones, un santo, un episodio con audio, una canción, Novedades, Devocional. Comprueba `https://tiritaito.com` (sin www) y `tiritaito.net`. Busca enlaces a `tiritaito-real.local`. | Sin errores; las direcciones de otros dominios acaban en `www.tiritaito.com`. |
| **C9** | Borrar staging (subdominio y carpeta; la BD de ensayo, con tu OK). **Revincular Local en My Avada.** | Staging ya no existe. |
| **C10** | **Álvaro:** HTML de la app V2 con `WP_BASE` = `https://www.tiritaito.com/wp-json`, repartirlo a los editores y **retirar V1**. Los editores recargan el contenido del día. Prueba con **una escritura real**. | La app escribe y el cambio aparece en la web. |

---

## 7. FASE R — Si sale mal

**Cuándo:** NO-GO a la hora límite, o algo grave que no se arregla en una hora (la web no carga, no se puede entrar, V2 no puede escribir).

| # | Paso |
|---|---|
| **R1** 🟥 | Borrar lo subido (la carpeta de staging, o el contenido de la web nueva en `public_html` si ya se promocionó). Claude espera tu OK. |
| **R2** | Restaurar la web vieja: **JetBackup** (carpeta y base de datos) o, si no sirve, la **copia propia**. *(Hay que haber borrado antes lo nuevo para que quepa.)* |
| **R3** | Devolver el `.htaccess` original (`htaccess-original`, con la redirección a `/blog`) y quitar el mantenimiento. |
| **R4** | Comprobar home vieja, acceso al panel y la app V1. Revincular Local en My Avada. |
| **R5** | Avisar a los editores, apuntar qué falló y elegir otro día. |

**Ojo:** JetBackup no restaura los usuarios de la base de datos y toda restauración sobrescribe. La copia propia tarda horas (se estima con la descarga cronometrada).
**Después del lanzamiento:** volver atrás solo es razonable en las primeras 48 h, y se pierde lo escrito en la web nueva.

---

## 8. Después del lanzamiento

| Cuándo | Qué |
|---|---|
| **T+1 h** | Revisar errores del servidor e importadores. |
| **Primera noche** | El Salmo cambia tras medianoche; corren las tareas de las 04:30 y las 05:15. Es lo único que el día no pudo comprobar. |
| **Mañana siguiente** | Misa con la fecha de hoy, homilía, estado de importadores. Crear Search Console (archivo HTML) y enviar el mapa de páginas. |
| **T+3 días** | Recorrido en móvil real. |
| **T+7 días** | Si todo está estable: PageSpeed y luego Performance Wizard y Critical CSS. |
| **T+45 días** | Ya se pueden borrar las copias de la web vieja, no antes. |

---

## 9. Próximos pasos

1. **Hoy:** repasar la lista de la Sección 3 y apuntar la hora de inicio.
2. **Mañana:** decir "paso A1" cuando estés listo.
3. **Después de lanzar:** actualizar `LANZAMIENTO_WEB_NUEVA.md` con los cambios de la Sección 2.

## 10. Preguntas abiertas

| # | Pregunta | Cuándo se resuelve |
|---|---|---|
| 1 | ¿Qué protege `/wp-admin/` hoy? Ningún `.htaccess` lleva una protección propia (solo la regla de LiteSpeed). ¿Lo pone Raiola en el servidor? | C5 (al entrar al panel); si te bloquea tu IP, Raiola tiene guía de desbloqueo |
| 2 | ¿Qué más hay en `public_html` además de `blog`? | A7 |
| 3 | ¿Tus 4 líneas de mantenimiento dejan pasar `mantenimiento.html` y van antes de las redirecciones? | A4 |
| 4 | ¿Caben el SQL y el zip en los límites de importación de phpMyAdmin? | B5 |
| 5 | ¿`tiritaito.com` sin www acaba en `www`? | C8 |
| 6 | La redirección `/blog/algo` no está probada. | C7 |
| 7 | ¿Raiola bloquea `wp-cron.php`? Sin respuesta documentada. | Primera noche |
| 8 | La biblioteca de medios de la web vieja no se migra (D9, ⚠️ sin confirmar). | Antes de A5 |

---

*Para la mayor gloria de Dios · tiritaito.com*
