# TIRITAITO.COM — Entorno Local
**La copia de la web que está en el ordenador, y en qué se diferencia de la publicada**
*Complementa a `00_CORE.md`. Actualizado el 9 de diciembre de 2026, día del lanzamiento.*
*Carpeta: `00-nucleo-tecnico/`*

*Ad maiorem Dei gloriam et Mariae Virginis honorem*

---

## 1. Para qué es este documento

La web nueva ya está publicada. **La copia de Local sigue existiendo, pero no se ha decidido usarla como sitio de pruebas.** Si algún día se decide, se anotará aquí.

Este documento guarda los datos propios de Local, para no confundirlos con los de la web publicada.

⚠️ **No importar la base de datos de Local sobre la web publicada.** La web publicada ya tiene contenido propio (editores e importadores) y se perdería.

🔲 Local es una foto anterior al lanzamiento: no recibe lo que se publica o se arregla después en la web.

**Marcas:** ✅ confirmado · 🔲 sin confirmar · ⚠️ aviso.

---

## 2. Cómo es el entorno

| Componente | Detalle |
|---|---|
| Programa | Local by Flywheel |
| Dirección | `tiritaito-real.local` (con guion). `tiritaito.local` no funciona |
| Dónde está WordPress | En la raíz, sin `/blog/` |
| Certificado SSL | Hay que pulsar «Trust» en la pestaña SSL; sin eso, `/wp-json` puede responder mal |
| Avada | 7.16.4. Registro como sitio de pruebas de la licencia: 🔲 se desvinculó para el lanzamiento y no se ha confirmado que se volviera a vincular |
| Importadores | «TT Podcast — Importador» y «TT Vídeos YouTube — Importador», con «Run snippet everywhere» |

⚠️ **No añadir `/blog/` en Ajustes → Generales:** provoca un bucle de redirecciones y la web pierde los estilos (pasó el 12 de julio de 2026). Si el panel se bloquea, desde «Open Site Shell»:

```
wp option update siteurl 'https://tiritaito-real.local'
wp option update home 'https://tiritaito-real.local'
wp rewrite flush --hard
```

---

## 3. Datos y claves de Local

```javascript
const WP_BASE = 'https://tiritaito-real.local/wp-json';
```

| Clave | Dónde vive | Regla |
|---|---|---|
| Clave de escritura (`TT_WRITE_TOKEN`) | En el snippet del endpoint central de Local | Distinta de la de la web publicada |
| Clave de YouTube (`TT_YT_API_KEY`) | En el `wp-config.php` de Local | Distinta de la de la web publicada |

**Ninguna se escribe en documentos, en el repositorio ni en chats.**

- La clave viaja en la cabecera `X-TT-Token`. No se usa Application Password.
- Desde la versión v2-10, la app **ya no lleva la clave dentro**: se escribe al entrar y se guarda en el dispositivo.
- 🔲 No se sabe si la app sigue usando PIN.
- Las rutas son las de `00_CORE.md` §4, con la dirección de Local.

---

## 4. Herramientas de Local

| Herramienta | Para qué | Dónde |
|---|---|---|
| Base de datos (Adminer) | Mirar `wp_options` y casillas ACF | Botón «Database» |
| WP-CLI | Pruebas rápidas y arreglar el panel si se bloquea | «Open Site Shell» |
| Live Link | Enseñar la estructura. No sirve para revisar el diseño | «Live Link» |
| Blueprint | Foto fija del sitio; sirve de copia | «Save as Blueprint» |
| Cloud Backups | Copia en Google Drive o Dropbox, para otro ordenador (`AVADA_BASE.md` §2.3) | Pestaña «Backups» |

---

## 5. Local y la web publicada

| | Local | Web publicada |
|---|---|---|
| Dirección | `tiritaito-real.local` | `www.tiritaito.com` |
| WordPress | Raíz | Raíz |
| Dirección de la API | `https://tiritaito-real.local/wp-json` | `https://www.tiritaito.com/wp-json` |
| Claves | Propias | Propias; la de escritura renovada ✅ |
| PHP | 🔲 | 8.4 (por el `.htaccess`) |
| Caché | Sin LiteSpeed | LiteSpeed · 🔲 exclusiones sin confirmar |
| Tareas automáticas | WP-Cron | WP-Cron · 🔲 comprobar la primera noche |
| Buscadores | No aplica | Abiertos ✅ |
| App Creators | No aplica | `https://www.tiritaito.com/Creators/` |
| Avada | 7.16.4 | 7.16.4 |

---

## 6. Si se vuelve a abrir Local

- [ ] La dirección sigue siendo `tiritaito-real.local` y el SSL está en «Trusted»
- [ ] Usar las claves de Local, nunca las de la web publicada
- [ ] Recordar que su contenido puede estar atrasado
- [ ] Si se recreó el sitio: comprobar el snippet del endpoint, los tipos de contenido (`novedad_hero`, `episodio`, `temporada`, vídeos) y las Options Pages
- [ ] `wp option get tt_conecta_page_id` apunta a una entrada que existe (5514 en Local)
- [ ] *Ajustes → Lectura* tiene la página de Inicio como página estática
- [ ] «Disable Code Block Encoding» sin marcar
- [ ] Con dos ordenadores: seguir `AVADA_BASE.md` §2.3

---

## 7. Próximos pasos y preguntas abiertas

**Próximos pasos:** ninguno obligatorio.

**Preguntas abiertas:**

| # | Pregunta |
|---|---|
| 1 | ¿Qué uso tendrá Local a partir de ahora? Sin decidir |
| 2 | ¿Se volvió a vincular Local en My Avada? |
| 3 | ¿La app sigue usando PIN? |

---

*Para la mayor gloria de Dios · tiritaito.com*
