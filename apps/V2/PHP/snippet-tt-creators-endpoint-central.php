/* ============================================================
   TT Creators + Biblioteca — Endpoint central
   Entorno: Local (tiritaito-real.local) — NUNCA producción
   Token de escritura: X-TT-Token, comparado contra TT_WRITE_TOKEN
   Última actualización: 3 diciembre 2026 (Dios te habla — casillas en la página de Inicio)
   Cambios del 3 diciembre 2026 (Novedades pasa al modelo hero):
   - La home pinta el CPT `novedad_hero` (creado desde ACF Pro, casillas nvh_*).
     Las rutas /tiritaito/v1/novedades LEEN y ESCRIBEN ahora ese tipo. El tipo
     viejo `novedades` ya NO se registra aquí: desaparece el menú «Novedades» de
     wp-admin (las entradas viejas quedan en la base de datos, sin borrarse)
   - Correspondencia: titulo→nvh_titulo (y título de la entrada) · texto→nvh_texto
     · enlace→nvh_enlace · media_url→nvh_imagen_url · boton→nvh_boton (opcional,
     «Ver más» por defecto) · fecha→FECHA DE PUBLICACIÓN de la entrada (el
     carrusel se ordena de más reciente a más antigua) · activo:false→borrador
   - Solo imagen: tipo «video» da 400. Sin imagen da 400. Una fecha futura o mal
     escrita da 400 (una fecha futura programaría la entrada y desaparecería)
   - molde y categoria YA NO EXISTEN. Puente temporal para la app v2-08, que
     todavía los pide: /novedades/opciones devuelve un único molde «hero» y
     ninguna categoría; POST/PUT aceptan y IGNORAN molde y categoria.
     QUITAR el puente cuando la app v2-09 (sin molde ni categoría, con «Texto del
     botón» y solo imágenes) esté repartida
   - Si falta el tipo `novedad_hero` o alguna casilla nvh_*: 500 claro y no se
     escribe nada (nunca se guarda por nombre: Avada no vería el valor)
   Cambios del 3 diciembre 2026 (Dios te habla pasa de la Options Page a la
   página de Inicio):
   - Motivo: las condiciones de Avada (Conditional Rendering) NO leen las
     Options Pages; sí leen las casillas de una página (prueba de Álvaro, 2 dic)
   - Las 3 claves (tt_dgh_tipo, tt_dgh_imagen, tt_dgh_fecha) se leen y se
     escriben ahora en las casillas dgh_tipo, dgh_imagen y dgh_fecha de la
     PÁGINA DE INICIO. El CONTRATO CON LA APP NO CAMBIA: misma ruta
     (/datos), mismas claves, mismos 400 y mismos mensajes
   - La página de Inicio se resuelve EN TIEMPO DE EJECUCIÓN con
     show_on_front + page_on_front (su ID cambia entre Local y producción).
     Si no hay página de Inicio estática, o falta alguna casilla, POST
     responde 500 con un mensaje claro y NO escribe nada. GET no falla:
     devuelve las 3 claves vacías
   - La CLAVE de campo (field_...) se busca por nombre entre los grupos de
     ESA página (nunca entre los de la Options Page, que aún puede tener
     campos con el mismo nombre) y se guarda con update_field(clave, valor, id)
   - Las 3 claves ya no están en tt_mapa_campos_devocional(): Devocional
     vuelve a ser solo 7 claves en la Options Page
   - ⚠️ En ACF hay que BORRAR dgh_tipo, dgh_imagen y dgh_fecha del grupo de la
     Options Page «Devocional — Contenido Diario»: el PHP ya no los lee ni los
     escribe y, si alguien los rellena allí, no se verá nada
   Cambios del 12 noviembre 2026 (Dios te habla, columna Tip / Promesa):
   - 3 claves nuevas en ACF Options Page: tt_dgh_tipo ('tip' | 'promesa' | ''),
     tt_dgh_imagen (URL) y tt_dgh_fecha (YYYY-MM-DD). Un solo «interruptor»
     (tipo) + una sola imagen: así nunca se ven Tip y Promesa a la vez
   - Validación con 400 ANTES de escribir nada (tipo no válido, falta imagen)
   - Se guardan por CLAVE de campo (ACF guarda así la referencia que Avada
     Dynamic Content necesita) y se purga la caché al guardar
   - Endurecido: cuerpo no JSON en POST /datos ya no genera aviso de PHP
   - Ojo: esto REINTRODUCE el «Tip del día» (eliminado el 26 julio) dentro de
     Dios te habla; tt_tip_1/tt_tip_2 siguen sin existir
   Cambios del 4 noviembre 2026 (Novedades):
   - Ocultar de verdad: activo=false pasa la entrada a borrador; la lectura
     pública solo devuelve publicadas, con X-TT-Token también las ocultas
   - Campos nuevos molde y categoria (Select de ACF), con sus opciones leídas
     de ACF; ruta nueva GET /novedades/opciones; validación con 400
   - Corregido: cuerpo no JSON ya no provoca error fatal (tt_novedades_body)
   - Los Select de ACF se leen siempre como valor (tt_novedades_valor_select)
   Cambios del 26 julio 2026:
   - Devocional migrado a ACF Options Page
   - Tip del día ELIMINADO por completo (no existe en la web nueva)
   - virgen_fecha y brisa_autor separados en campos propios (antes
     iban pegados dentro del texto de tt_virgen/tt_brisa) — para que
     Avada pueda darles estilo visual distinto vía Dynamic Content
   ============================================================ */

// ⚠️ Debe coincidir EXACTAMENTE con el valor del HTML de la app.
// Si se cambia aquí, hay que cambiarlo también en tiritaito-creators-v2-XX.html
// y redistribuir el archivo — no hay rotación automática.
if (!defined('TT_WRITE_TOKEN')) {
    define('TT_WRITE_TOKEN', '36374494995SFGJKF453534');
}


/* ============================================================
   1. VERIFICACIÓN DE TOKEN — usada como permission_callback
   ============================================================ */
function tt_verificar_token($request) {
    $token_recibido = $request->get_header('X-TT-Token');
    if (empty($token_recibido) || $token_recibido !== TT_WRITE_TOKEN) {
        return new WP_Error(
            'tt_no_autorizado',
            'Token inválido o ausente.',
            ['status' => 401]
        );
    }
    return true;
}


/* ============================================================
   2. CORS — necesario porque la app se sirve desde un Code Block
      de Avada pero llama al REST API por fetch/XHR
   ============================================================ */
add_action('init', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-TT-Token');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        status_header(200);
        exit();
    }
}, 15); // priority 15, ya estandarizado en el proyecto


/* ============================================================
   3. [ELIMINADA — 26 julio 2026]
      Antes vivía aquí tt_opciones_permitidas(), la whitelist de
      12 claves que usaban tt_datos_leer/tt_datos_guardar.
      Se elimina porque queda SIN USO: el Devocional ahora se sirve
      desde ACF Options Page (Sección 6), y las claves que siguen en
      wp_options plano tienen su propia lista en
      tt_opciones_wp_pendientes(), también en la Sección 6.
   ============================================================ */


/* ============================================================
   4. CPT DE NOVEDADES
   ------------------------------------------------------------
   Desde el 3 dic 2026 este snippet YA NO registra ningún CPT de novedades.
   `novedad_hero` se creó desde ACF Pro (ACF → Post Types) y vive en la base de
   datos: viaja con ella al migrar. El tipo viejo `novedades` se retiró.
   ============================================================ */


/* ============================================================
   5. RUTAS REST — tiritaito/v1/*
   ============================================================ */
add_action('rest_api_init', function () {

    /* ---------- Base — Devocional (ACF) + Recursos (wp_options) ---------- */

    register_rest_route('tiritaito/v1', '/datos', [
        'methods'             => 'GET',
        'callback'            => 'tt_datos_leer',
        'permission_callback' => '__return_true', // lectura pública
    ]);

    register_rest_route('tiritaito/v1', '/datos', [
        'methods'             => 'POST',
        'callback'            => 'tt_datos_guardar',
        'permission_callback' => 'tt_verificar_token',
    ]);

    /* ---------- Base — subida de archivos a Biblioteca de Medios ---------- */

    register_rest_route('tiritaito/v1', '/subir', [
        'methods'             => 'POST',
        'callback'            => 'tt_subir_archivo',
        'permission_callback' => 'tt_verificar_token',
    ]);

    /* ---------- Base — listado y borrado de Biblioteca de Medios ---------- */

    register_rest_route('tiritaito/v1', '/medios', [
        'methods'             => 'GET',
        'callback'            => 'tt_medios_listar',
        'permission_callback' => 'tt_verificar_token',
    ]);

    register_rest_route('tiritaito/v1', '/medio/(?P<id>\d+)', [
        'methods'             => 'DELETE',
        'callback'            => 'tt_medio_borrar',
        'permission_callback' => 'tt_verificar_token',
        'args'                => [
            'id' => ['validate_callback' => function ($p) { return is_numeric($p); }],
        ],
    ]);

    /* ---------- Novedades — CPT propio ---------- */

    register_rest_route('tiritaito/v1', '/novedades/opciones', [
        'methods'             => 'GET',
        'callback'            => 'tt_novedades_opciones_listar',
        'permission_callback' => '__return_true', // PUENTE para la app v2-08; sin datos sensibles
    ]);

    register_rest_route('tiritaito/v1', '/novedades', [
        'methods'             => 'GET',
        'callback'            => 'tt_novedades_listar',
        'permission_callback' => '__return_true', // lectura pública, igual que /datos
    ]);

    register_rest_route('tiritaito/v1', '/novedades', [
        'methods'             => 'POST',
        'callback'            => 'tt_novedades_crear',
        'permission_callback' => 'tt_verificar_token',
    ]);

    register_rest_route('tiritaito/v1', '/novedades/(?P<id>\d+)', [
        'methods'             => 'PUT',
        'callback'            => 'tt_novedades_editar',
        'permission_callback' => 'tt_verificar_token',
        'args'                => [
            'id' => ['validate_callback' => function ($p) { return is_numeric($p); }],
        ],
    ]);

    register_rest_route('tiritaito/v1', '/novedades/(?P<id>\d+)', [
        'methods'             => 'DELETE',
        'callback'            => 'tt_novedades_borrar',
        'permission_callback' => 'tt_verificar_token',
        'args'                => [
            'id' => ['validate_callback' => function ($p) { return is_numeric($p); }],
        ],
    ]);
});


/* ============================================================
   6. FUNCIONES — Devocional (ACF Options Page) + Recursos (wp_options)
      Híbrido: 7 claves viven en ACF (incluye ya virgen_fecha y
      brisa_autor), 5 claves se quedan en wp_options plano tal cual
      estaban. Tip (tt_tip_1/tt_tip_2) NO aparece en ninguna lista —
      se elimina del todo, no se lee ni se escribe en ningún sitio.
   ============================================================ */

// Las 7 claves de Devocional, hoy en ACF Options Page
// Nombre de campo ACF = clave de la app sin el prefijo tt_
function tt_mapa_campos_devocional() {
    return [
        'tt_virgen'        => 'virgen',
        'tt_virgen_fecha'  => 'virgen_fecha',
        'tt_brisa'         => 'brisa',
        'tt_brisa_autor'   => 'brisa_autor',
        'tt_homilia_audio' => 'homilia_audio',
        'tt_homilia_texto' => 'homilia_texto',
        'tt_lenguas_url'   => 'lenguas_url',
    ];
}

// Dios te habla — columna derecha (Tip / Promesa). Desde el 3 dic 2026 viven en
// casillas de la PÁGINA DE INICIO, no en la Options Page.
// Clave de la app => nombre de la casilla ACF.
function tt_dgh_mapa() {
    return [
        'tt_dgh_tipo'   => 'dgh_tipo',
        'tt_dgh_imagen' => 'dgh_imagen',
        'tt_dgh_fecha'  => 'dgh_fecha',
    ];
}

// Los 3 campos de «Dios te habla». Se tratan aparte (validación, guardado por
// clave y purga de caché).
function tt_dgh_campos() {
    return array_values(tt_dgh_mapa());
}

// Valores permitidos de dgh_tipo. '' = «hoy no hay nada» (se ocultan los dos bloques).
function tt_dgh_tipos_validos() {
    return ['', 'tip', 'promesa'];
}

// ID de la página de Inicio, resuelto EN TIEMPO DE EJECUCIÓN: cambia entre
// Local y producción, así que nunca se escribe a mano. Devuelve 0 si Ajustes →
// Lectura no tiene una página estática de inicio o si esa página no existe.
function tt_dgh_pagina_inicio() {
    if (get_option('show_on_front') !== 'page') return 0;
    $id = (int) get_option('page_on_front');
    if ($id <= 0) return 0;
    $p = get_post($id);
    return ($p && $p->post_type === 'page' && $p->post_status !== 'trash') ? $id : 0;
}

// Definición de una casilla ACF de «Dios te habla», buscada POR NOMBRE entre los
// grupos que se aplican a la página de Inicio (sin claves field_... escritas a
// mano: cambian entre Local y producción). Solo mira los grupos de ESA página:
// la Options Page puede tener (hasta que se borren) campos con el mismo nombre.
function tt_dgh_campo_acf($nombre, $id_home) {
    static $cache = [];
    $k = $id_home . ':' . $nombre;
    if (array_key_exists($k, $cache)) return $cache[$k];

    $encontrado = null;
    if (function_exists('acf_get_field_groups') && function_exists('acf_get_fields')) {
        foreach (acf_get_field_groups(['post_id' => $id_home]) as $grupo) {
            $campos = acf_get_fields($grupo['key']);
            if (!is_array($campos)) continue;
            foreach ($campos as $campo) {
                if (isset($campo['name']) && $campo['name'] === $nombre) {
                    $encontrado = $campo;
                    break 2;
                }
            }
        }
    }

    // Respaldo: pedirlo a través de la propia página (solo funciona si la casilla
    // ya se guardó alguna vez en ella y existe su referencia interna).
    if (!$encontrado && function_exists('get_field_object')) {
        $obj = get_field_object($nombre, $id_home);
        if (is_array($obj) && !empty($obj['key'])) $encontrado = $obj;
    }

    $cache[$k] = $encontrado;
    return $encontrado;
}

// Guarda una casilla de la página de Inicio usando su CLAVE (field_...), buscada
// por nombre en el momento. Así ACF guarda también la referencia interna y Avada
// Dynamic Content / Conditional Rendering pueden leerla. Devuelve false si no
// encuentra la casilla (tt_datos_guardar lo comprueba ANTES de escribir nada).
function tt_dgh_guardar_campo($nombre, $valor, $id_home) {
    $campo = tt_dgh_campo_acf($nombre, $id_home);
    if (!$campo || empty($campo['key'])) return false;
    update_field($campo['key'], $valor, $id_home);
    return true;
}

// Texto de un valor que llega del cuerpo JSON; null si no es un escalar
// (un array o un objeto no se convierten a texto: darían un aviso de PHP).
function tt_dgh_texto($valor) {
    return is_scalar($valor) ? (string) $valor : null;
}

// Las claves que HOY se quedan en wp_options plano, sin tocar —
// pendientes de decisión de arquitectura (ver nota para Hno C)
function tt_opciones_wp_pendientes() {
    return [
        'tt_docx_lectura_url',
        'tt_youtube_json_url',
        'tt_seminarios_json_url',
        'tt_viacrucis_json_url',
        'tt_fiesta_dias',
    ];
}

// Sanitizado por tipo de campo ACF — cada campo se limpia según lo
// que realmente contiene, en vez de un if/else binario texto/URL que
// aplicaría esc_url_raw() a un nombre de persona o a una fecha
// (podría alterar acentos, p.ej. en "José María", al tratarlos como URL)
function tt_sanitizar_campo_devocional($campo_acf, $valor) {
    $texto_largo = ['virgen', 'brisa', 'homilia_texto'];
    $urls        = ['homilia_audio', 'lenguas_url', 'dgh_imagen'];

    if (in_array($campo_acf, $texto_largo, true)) {
        return sanitize_textarea_field($valor);
    }
    if (in_array($campo_acf, $urls, true)) {
        return esc_url_raw($valor);
    }
    if ($campo_acf === 'dgh_tipo') {
        // Lista blanca: cualquier otra cosa se descarta (la validación con 400
        // ya se hizo antes en tt_datos_guardar; esto es el cinturón y los tirantes)
        $t = sanitize_text_field((string) $valor);
        return in_array($t, tt_dgh_tipos_validos(), true) ? $t : '';
    }
    if ($campo_acf === 'virgen_fecha' || $campo_acf === 'dgh_fecha') {
        // Espera 'YYYY-MM-DD' del <input type="date"> de la app.
        // Si no coincide con el patrón, se descarta en vez de guardar basura.
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) ? sanitize_text_field($valor) : '';
    }
    // brisa_autor y cualquier otro campo corto de texto simple
    return sanitize_text_field($valor);
}

function tt_datos_leer($request) {
    $resultado = [];

    // Devocional — de ACF Options Page
    foreach (tt_mapa_campos_devocional() as $clave_app => $campo_acf) {
        // 'option' le dice a ACF que lea de la Options Page, no de un post
        $v = get_field($campo_acf, 'option');
        // Si un Select de ACF devolviera «Matriz», se normaliza al valor
        if (is_array($v)) {
            $v = isset($v['value']) ? $v['value'] : (reset($v) ?: '');
        }
        $resultado[$clave_app] = is_scalar($v) ? (string) $v : '';
    }

    // Dios te habla — de la PÁGINA DE INICIO. Las 3 claves salen siempre, como
    // texto (vacío si no hay valor). Si no hay página de Inicio estática, GET no
    // falla (rompería también el Devocional): devuelve las 3 vacías.
    $id_home = tt_dgh_pagina_inicio();
    foreach (tt_dgh_mapa() as $clave_app => $campo_acf) {
        $v = $id_home ? get_field($campo_acf, $id_home) : '';
        // Select de ACF con retorno «Matriz»: se normaliza al valor
        if (is_array($v)) {
            $v = isset($v['value']) ? $v['value'] : (reset($v) ?: '');
        }
        $resultado[$clave_app] = is_scalar($v) ? (string) $v : '';
    }

    // Recursos — de wp_options plano, sin cambios
    foreach (tt_opciones_wp_pendientes() as $clave) {
        $resultado[$clave] = get_option($clave, '');
    }

    return new WP_REST_Response($resultado, 200);
}

function tt_datos_guardar($request) {
    $body       = $request->get_json_params();
    if (!is_array($body)) $body = []; // cuerpo no JSON: no avisos de PHP
    $mapa_acf   = tt_mapa_campos_devocional();
    $mapa_dgh   = tt_dgh_mapa();
    $pendientes = tt_opciones_wp_pendientes();
    $guardadas  = [];
    $rechazadas = [];
    $dgh_tocado = false;
    $id_home    = 0;

    // ---- Dios te habla: validar y comprobar TODO antes de escribir nada
    //      (un 400 o un 500 no dejan nada a medias, ni siquiera lo del Devocional
    //       que viniera en el mismo cuerpo) ----
    if (array_intersect_key($body, $mapa_dgh)) {

        // 1) Tipo: solo «tip», «promesa» o vacío (no necesita la página de Inicio)
        $tipo_nuevo = null;
        if (array_key_exists('tt_dgh_tipo', $body)) {
            $tipo_nuevo = tt_dgh_texto($body['tt_dgh_tipo']);
            $tipo_nuevo = ($tipo_nuevo === null) ? null : sanitize_text_field($tipo_nuevo);
            if ($tipo_nuevo === null || !in_array($tipo_nuevo, tt_dgh_tipos_validos(), true)) {
                return new WP_REST_Response(['error' => 'Tipo no válido: solo «tip», «promesa» o vacío.'], 400);
            }
        }

        // 2) Página de Inicio y sus 3 casillas: si falta algo, 500 claro y NO se escribe nada
        $id_home = tt_dgh_pagina_inicio();
        if (!$id_home) {
            return new WP_REST_Response(['error' => 'No hay página de Inicio configurada (Ajustes → Lectura → «Una página estática»): no se guardó nada.'], 500);
        }
        foreach ($mapa_dgh as $campo_acf) {
            if (!tt_dgh_campo_acf($campo_acf, $id_home)) {
                return new WP_REST_Response(['error' => 'No encuentro la casilla «' . $campo_acf . '» en la página de Inicio: ¿existe el grupo «Dios te habla — Hoy» con ubicación en esa página? No se guardó nada.'], 500);
            }
        }

        // 3) Un tipo no vacío necesita imagen y fecha
        if ($tipo_nuevo !== null && $tipo_nuevo !== '') {
            // No se publica un Tip/Promesa sin imagen: saldría un panel vacío
            if (array_key_exists('tt_dgh_imagen', $body)) {
                $imagen_nueva = esc_url_raw((string) tt_dgh_texto($body['tt_dgh_imagen']));
            } else {
                $guardada = get_field('dgh_imagen', $id_home);
                $imagen_nueva = is_scalar($guardada) ? (string) $guardada : '';
            }
            if ($imagen_nueva === '') {
                return new WP_REST_Response(['error' => 'Falta la imagen del Tip o de la Promesa.'], 400);
            }
            // Si la app no manda fecha, se pone la de hoy
            if (!array_key_exists('tt_dgh_fecha', $body)) {
                $body['tt_dgh_fecha'] = current_time('Y-m-d');
            }
        }
    }

    foreach ($body as $clave_app => $valor) {

        // Caso 0: «Dios te habla» → casillas de la página de Inicio
        if (isset($mapa_dgh[$clave_app])) {
            $campo_acf    = $mapa_dgh[$clave_app];
            $valor_limpio = tt_sanitizar_campo_devocional($campo_acf, (string) tt_dgh_texto($valor));
            tt_dgh_guardar_campo($campo_acf, $valor_limpio, $id_home); // por clave
            $dgh_tocado   = true;
            $guardadas[]  = $clave_app;
            continue;
        }

        // Caso 1: es una de las 7 claves de Devocional → ACF Options Page
        if (isset($mapa_acf[$clave_app])) {
            $campo_acf    = $mapa_acf[$clave_app];
            $valor_limpio = tt_sanitizar_campo_devocional($campo_acf, $valor);
            update_field($campo_acf, $valor_limpio, 'option');
            $guardadas[] = $clave_app;
            continue;
        }

        // Caso 2: es una de las 5 claves que siguen en wp_options plano
        if (in_array($clave_app, $pendientes, true)) {
            // tt_fiesta_dias es una lista CSV de texto, no una URL
            $valor_limpio = ($clave_app === 'tt_fiesta_dias')
                ? sanitize_text_field($valor)
                : esc_url_raw($valor);

            update_option($clave_app, $valor_limpio);
            $guardadas[] = $clave_app;
            continue;
        }

        // Caso 3: cualquier otra clave (incluido tt_tip_1/tt_tip_2 si una
        // versión antigua de la app todavía los mandara) se rechaza
        $rechazadas[] = $clave_app;
    }

    // La home está cacheada: sin esto, el cambio de Tip/Promesa tardaría en verse
    // ⚠️ Sin probar con LiteSpeed (en Local no hay)
    if ($dgh_tocado) tt_novedades_purgar_cache();

    return new WP_REST_Response([
        'guardadas'  => $guardadas,
        'rechazadas' => $rechazadas, // la app ya sabe leer esto (ver guardarFiestaDias)
    ], 200);
}


/* ============================================================
   7. FUNCIONES — subida y gestión de Biblioteca de Medios
   ============================================================ */

function tt_subir_archivo($request) {
    if (empty($_FILES['file'])) {
        return new WP_REST_Response(['error' => 'No se recibió ningún archivo'], 400);
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $attachment_id = media_handle_upload('file', 0);

    if (is_wp_error($attachment_id)) {
        return new WP_REST_Response(['error' => $attachment_id->get_error_message()], 500);
    }

    return new WP_REST_Response([
        'id'         => $attachment_id,
        'source_url' => wp_get_attachment_url($attachment_id),
    ], 200);
}

function tt_medios_listar($request) {
    $per_page = (int) ($request->get_param('per_page') ?: 24);
    $page     = (int) ($request->get_param('page') ?: 1);
    $tipo     = $request->get_param('media_type');
    $busqueda = $request->get_param('search');

    $args = [
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];
    if (!empty($tipo))     $args['post_mime_type'] = $tipo;
    if (!empty($busqueda)) $args['s'] = sanitize_text_field($busqueda);

    $query = new WP_Query($args);
    $resultado = [];

    foreach ($query->posts as $post) {
        $id = $post->ID;
        $resultado[] = [
            'id'            => $id,
            'title'         => ['rendered' => get_the_title($id)],
            'media_type'    => explode('/', get_post_mime_type($id))[0],
            'source_url'    => wp_get_attachment_url($id),
            'date'          => $post->post_date,
            'media_details' => ['sizes' => wp_get_attachment_metadata($id)['sizes'] ?? []],
        ];
    }

    $response = new WP_REST_Response($resultado, 200);
    $response->header('X-WP-TotalPages', (string) $query->max_num_pages);
    return $response;
}

function tt_medio_borrar($request) {
    $id = (int) $request['id'];
    if (!get_post($id) || get_post_type($id) !== 'attachment') {
        return new WP_REST_Response(['error' => 'Archivo no encontrado'], 404);
    }
    $borrado = wp_delete_attachment($id, true); // true = borrado permanente
    if (!$borrado) {
        return new WP_REST_Response(['error' => 'No se pudo borrar el archivo'], 500);
    }
    return new WP_REST_Response(['ok' => true], 200);
}


/* ============================================================
   8. FUNCIONES — Novedades (modelo hero: CPT `novedad_hero`)
   ============================================================ */

// Casillas del grupo ACF «TT — Novedad Hero»
function tt_novedades_campos_hero() {
    return ['nvh_imagen_url', 'nvh_titulo', 'nvh_texto', 'nvh_enlace', 'nvh_boton'];
}

// Cuerpo JSON de la petición, siempre como array.
// get_json_params() devuelve null si el cuerpo no es JSON válido; sin esto,
// array_key_exists() sobre null es un error fatal en PHP 8.
function tt_novedades_body($request) {
    $b = $request->get_json_params();
    return is_array($b) ? $b : [];
}

// ¿La petición trae el token de escritura correcto? (para decidir si se ven borradores)
function tt_novedades_token_valido($request) {
    $t = $request->get_header('X-TT-Token');
    return !empty($t) && hash_equals((string) TT_WRITE_TOKEN, (string) $t);
}

// Definición de una casilla ACF del hero, buscada POR NOMBRE.
// Sin claves field_... escritas a mano: cambian entre Local y producción.
function tt_novedades_campo_acf($nombre) {
    static $cache = [];
    if (array_key_exists($nombre, $cache)) return $cache[$nombre];

    $encontrado = null;
    if (function_exists('acf_get_field_groups') && function_exists('acf_get_fields')) {
        foreach (acf_get_field_groups(['post_type' => 'novedad_hero']) as $grupo) {
            $campos = acf_get_fields($grupo['key']);
            if (!is_array($campos)) continue;
            foreach ($campos as $campo) {
                if (isset($campo['name']) && $campo['name'] === $nombre) {
                    $encontrado = $campo;
                    break 2;
                }
            }
        }
    }

    // Respaldo: si la regla de ubicación del grupo no se resuelve por tipo de
    // entrada, pedirlo a través de cualquier novedad existente.
    if (!$encontrado && function_exists('get_field_object')) {
        $ids = get_posts([
            'post_type'   => 'novedad_hero',
            'post_status' => 'any',
            'numberposts' => 1,
            'fields'      => 'ids',
        ]);
        if ($ids) {
            $obj = get_field_object($nombre, $ids[0]);
            if (is_array($obj) && !empty($obj['key'])) $encontrado = $obj;
        }
    }

    $cache[$nombre] = $encontrado;
    return $encontrado;
}

// Antes de escribir nada: ¿existe el tipo y están las 5 casillas?
// Devuelve '' si todo está bien o el mensaje de error (para un 500).
function tt_novedades_comprobar_destino() {
    if (!post_type_exists('novedad_hero')) {
        return 'No existe el tipo de contenido «novedad_hero» (ACF → Post Types). No se guardó nada.';
    }
    foreach (tt_novedades_campos_hero() as $nombre) {
        if (!tt_novedades_campo_acf($nombre)) {
            return 'No encuentro la casilla «' . $nombre . '» del tipo «novedad_hero»: ¿existe el grupo «TT — Novedad Hero» con ubicación en ese tipo? No se guardó nada.';
        }
    }
    return '';
}

// Guarda una casilla usando su CLAVE (field_...), buscada por nombre en el momento.
// Así ACF guarda también la referencia interna y Avada Dynamic Content la ve.
function tt_novedades_guardar_campo($nombre, $valor, $post_id) {
    $campo = tt_novedades_campo_acf($nombre);
    if (!$campo || empty($campo['key'])) return false;
    update_field($campo['key'], $valor, $post_id);
    return true;
}

// Fecha de la novedad (AAAA-MM-DD, la de la app) → fecha de publicación de la entrada.
// Devuelve la fecha y hora locales 'Y-m-d H:i:s', o false si no es una fecha válida o
// es futura (una fecha futura programaría la entrada y desaparecería de la web).
// Hoy: la hora actual (así lo último subido sale primero). Otro día: las 12:00.
function tt_novedades_post_date($fecha_app) {
    if ($fecha_app === '') return current_time('Y-m-d H:i:s');
    $dt  = DateTime::createFromFormat('!Y-m-d', $fecha_app);
    $err = DateTime::getLastErrors();
    if (!$dt || ($err && ($err['warning_count'] || $err['error_count'])) || $dt->format('Y-m-d') !== $fecha_app) {
        return false;
    }
    $hoy = current_time('Y-m-d');
    if ($fecha_app > $hoy) return false;
    return ($fecha_app === $hoy) ? current_time('Y-m-d H:i:s') : ($fecha_app . ' 12:00:00');
}

// Si hay LiteSpeed Cache, vaciar la caché para que publicar/ocultar se note ya.
// ⚠️ Sin probar: en Local no hay LiteSpeed. Si el plugin no existe, no hace nada.
function tt_novedades_purgar_cache() {
    do_action('litespeed_purge_all');
}

function tt_novedades_error($mensaje, $estado = 400) {
    return new WP_REST_Response(['error' => $mensaje], $estado);
}

// Valida y limpia el cuerpo de POST/PUT. Devuelve el array limpio o un WP_REST_Response (400).
// `molde` y `categoria` se IGNORAN (puente para la app v2-08, ver la cabecera).
function tt_novedades_validar($body) {
    $limpio = [];

    // Solo imagen
    if (array_key_exists('tipo', $body)) {
        $tipo = tt_dgh_texto($body['tipo']);
        if ($tipo === null || !in_array(sanitize_text_field($tipo), ['', 'imagen'], true)) {
            return tt_novedades_error('Tipo no válido: las novedades solo admiten imagen.');
        }
    }

    // La imagen es obligatoria (la foto es el fondo de la tarjeta)
    $limpio['media_url'] = esc_url_raw((string) tt_dgh_texto($body['media_url'] ?? ''));
    if ($limpio['media_url'] === '') {
        return tt_novedades_error('Falta la imagen de la novedad.');
    }

    // Fecha: vacía (o ausente) = no se pide; mal escrita o futura = 400
    $limpio['fecha'] = sanitize_text_field((string) tt_dgh_texto($body['fecha'] ?? ''));
    if ($limpio['fecha'] !== '' && tt_novedades_post_date($limpio['fecha']) === false) {
        return tt_novedades_error('Fecha no válida: usa AAAA-MM-DD y no puede ser futura.');
    }

    $limpio['texto']  = sanitize_textarea_field((string) tt_dgh_texto($body['texto'] ?? ''));
    $limpio['enlace'] = esc_url_raw((string) tt_dgh_texto($body['enlace'] ?? ''));
    $limpio['titulo'] = sanitize_text_field((string) tt_dgh_texto($body['titulo'] ?? ''));

    // Botón: opcional. Vacío o ausente = «Ver más»
    $limpio['boton_enviado'] = array_key_exists('boton', $body);
    $boton = sanitize_text_field((string) tt_dgh_texto($body['boton'] ?? ''));
    $limpio['boton'] = ($boton !== '') ? $boton : 'Ver más';

    return $limpio;
}

/* ---------- GET /novedades/opciones — PUENTE para la app v2-08 ---------- */
// La app v2-08 pide molde y categoría y NO abre el formulario si no hay ningún
// molde. En el modelo hero no existen: se devuelve un único molde «hero» y
// ninguna categoría. Quitar cuando la app v2-09 esté repartida.
function tt_novedades_opciones_listar($request) {
    return new WP_REST_Response([
        'molde'         => [['valor' => 'hero', 'etiqueta' => 'Hero (carrusel de la home)']],
        'categoria'     => [],
        'molde_defecto' => 'hero',
    ], 200);
}

/* ---------- Una entrada → el objeto que espera la app ---------- */

function tt_novedades_item($post) {
    $id = $post->ID;
    return [
        'id'        => $id,
        'tipo'      => 'imagen',
        'media_url' => (string) get_field('nvh_imagen_url', $id),
        'texto'     => (string) get_field('nvh_texto', $id),
        'enlace'    => (string) get_field('nvh_enlace', $id),
        'fecha'     => substr((string) $post->post_date, 0, 10),
        // La verdad es el estado real de la entrada: así la app refleja siempre
        // lo que de verdad sale en la web.
        'activo'    => ($post->post_status === 'publish'),
        'titulo'    => (string) get_field('nvh_titulo', $id),
        'boton'     => (string) get_field('nvh_boton', $id),
        // Puente v2-08 (ya no existen):
        'categoria' => '',
        'molde'     => 'hero',
    ];
}

/* ---------- GET /novedades ---------- */

function tt_novedades_listar($request) {
    // Con token (la app): publicadas + ocultas, para poder volver a mostrarlas.
    // Sin token (lectura pública): solo lo publicado.
    $con_token = tt_novedades_token_valido($request);

    $posts = get_posts([
        'post_type'      => 'novedad_hero',
        'posts_per_page' => -1,
        'post_status'    => $con_token ? ['publish', 'draft'] : 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC', // la más reciente primero (= orden del carrusel)
    ]);

    $resultado = [];
    foreach ($posts as $post) $resultado[] = tt_novedades_item($post);
    return new WP_REST_Response($resultado, 200);
}

/* ---------- POST /novedades ---------- */

function tt_novedades_crear($request) {
    $body = tt_novedades_body($request);

    // Validar ANTES de crear nada (un 400 o un 500 no deben dejar una entrada a medias)
    $d = tt_novedades_validar($body);
    if ($d instanceof WP_REST_Response) return $d;

    $fallo = tt_novedades_comprobar_destino();
    if ($fallo !== '') return tt_novedades_error($fallo, 500);

    // Si la app no manda `activo`, la novedad nueva nace visible.
    $activo     = array_key_exists('activo', $body) ? !empty($body['activo']) : true;
    $fecha_hora = tt_novedades_post_date($d['fecha']);

    $post_id = wp_insert_post([
        'post_type'     => 'novedad_hero',
        'post_status'   => $activo ? 'publish' : 'draft',
        'post_title'    => $d['titulo'] !== '' ? $d['titulo'] : ('Novedad ' . current_time('Y-m-d H:i')),
        'post_date'     => $fecha_hora,
        'post_date_gmt' => get_gmt_from_date($fecha_hora),
    ]);

    if (is_wp_error($post_id) || !$post_id) {
        return tt_novedades_error('No se pudo crear la novedad', 500);
    }

    tt_novedades_guardar_campo('nvh_imagen_url', $d['media_url'], $post_id);
    tt_novedades_guardar_campo('nvh_titulo',     $d['titulo'],    $post_id);
    tt_novedades_guardar_campo('nvh_texto',      $d['texto'],     $post_id);
    tt_novedades_guardar_campo('nvh_enlace',     $d['enlace'],    $post_id);
    tt_novedades_guardar_campo('nvh_boton',      $d['boton'],     $post_id);

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['id' => $post_id], 200);
}

/* ---------- PUT /novedades/{id} ---------- */

function tt_novedades_editar($request) {
    $id = (int) $request['id'];

    $post = get_post($id);
    if (!$post || $post->post_type !== 'novedad_hero') {
        return tt_novedades_error('Novedad no encontrada', 404);
    }

    $body = tt_novedades_body($request);

    // Validar primero: si algo no vale, no se escribe nada.
    $d = tt_novedades_validar($body);
    if ($d instanceof WP_REST_Response) return $d;

    $fallo = tt_novedades_comprobar_destino();
    if ($fallo !== '') return tt_novedades_error($fallo, 500);

    // Como siempre, el PUT es un objeto completo: lo que no se manda se borra
    // (imagen, texto, enlace y título). El botón y `activo` solo se tocan si llegan.
    tt_novedades_guardar_campo('nvh_imagen_url', $d['media_url'], $id);
    tt_novedades_guardar_campo('nvh_titulo',     $d['titulo'],    $id);
    tt_novedades_guardar_campo('nvh_texto',      $d['texto'],     $id);
    tt_novedades_guardar_campo('nvh_enlace',     $d['enlace'],    $id);
    if ($d['boton_enviado']) tt_novedades_guardar_campo('nvh_boton', $d['boton'], $id);

    $cambios = ['ID' => $id];
    if (array_key_exists('activo', $body)) {
        $cambios['post_status'] = !empty($body['activo']) ? 'publish' : 'draft';
    }
    if ($d['titulo'] !== '') {
        $cambios['post_title'] = $d['titulo'];
    }
    // La fecha solo se cambia si es distinta de la actual (si no, cada edición
    // reharía la hora y cambiaría el orden del carrusel)
    if ($d['fecha'] !== '' && $d['fecha'] !== substr((string) $post->post_date, 0, 10)) {
        $fecha_hora = tt_novedades_post_date($d['fecha']);
        $cambios['post_date']     = $fecha_hora;
        $cambios['post_date_gmt'] = get_gmt_from_date($fecha_hora);
        $cambios['edit_date']     = true;
    }
    if (count($cambios) > 1) wp_update_post($cambios);

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
}

/* ---------- DELETE /novedades/{id} ---------- */

function tt_novedades_borrar($request) {
    $id = (int) $request['id'];

    $post = get_post($id);
    if (!$post || $post->post_type !== 'novedad_hero') {
        return tt_novedades_error('Novedad no encontrada', 404);
    }

    $borrado = wp_delete_post($id, true);
    if (!$borrado) {
        return tt_novedades_error('No se pudo borrar la novedad', 500);
    }

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
}
