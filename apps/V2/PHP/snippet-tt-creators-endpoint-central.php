/* ============================================================
   TT Creators + Biblioteca — Endpoint central
   Mismo código en Local y en la web publicada: lo único que cambia son
   las DOS constantes de la Sección 0 (clave de escritura y PUK).
   Token de escritura: X-TT-Token, comparado contra TT_WRITE_TOKEN
   Última actualización: 11 diciembre 2026 (Fase 1 — acceso y archivos)
   Cambios del 11 diciembre 2026 (Fase 1):
   - Sección 0 (nueva): TT_WRITE_TOKEN y TT_PUK. En el REPOSITORIO van con el
     valor de relleno; los valores reales solo existen en el snippet activo.
     Si una constante vale el relleno (o está vacía), el endpoint RECHAZA todo
     (antes usaba una clave de reserva escrita en el archivo)
   - Límite de intentos por IP: 10 claves incorrectas en una hora bloquean esa
     IP durante 24 h (HTTP 429, código tt_bloqueado, con retry_after en
     segundos). Solo cuentan las claves NO vacías e incorrectas. Un bloqueo
     afecta también a la clave buena. Un acierto pone el contador a cero
   - Ruta nueva POST /tiritaito/v1/desbloquear {puk}: levanta el bloqueo de esa
     IP. Es pública, con su propio límite (3 fallos en una hora = 24 h). El PUK
     solo desbloquea: la clave sigue haciendo falta
   - GET /novedades con X-TT-Token ya NO permite probar claves sin que cuenten:
     una clave errónea cuenta como fallo y, con la IP bloqueada, se trata como
     si no hubiera clave
   - Comparación de la clave con hash_equals()
   - Subidas: solo extensiones permitidas (imágenes jpg/jpeg/png/webp/gif,
     audio mp3/m4a/wav, vídeo mp4/mov y pdf). Otra cosa: 415. Sin tope de tamaño
     (el límite de PHP del servidor manda). Cada archivo subido por la app lleva
     la marca _tt_app
   - Sección 7b (nueva): marcas de archivo y CUARENTENA. Al sustituir o quitar el
     valor de una casilla con política (diaria: homilia_audio, lenguas_url,
     dgh_imagen · permanente: imagen de fondo de la novedad), el archivo anterior
     pasa a cuarentena (48 h la diaria, 7 días la permanente) SOLO si lo subió la
     app y lo marcó esa misma casilla. Nunca se tocan archivos sin marca
     (p. ej. imágenes subidas desde wp-admin). Una tarea diaria (03:30, Madrid)
     borra lo vencido, comprobando antes que ninguna otra casilla ni contenido
     lo use (si sigue en uso aplaza 24 h, hasta 3 veces). Máximo 50 por pasada;
     registro en la opción tt_limpieza_log
   - Borrar una novedad pone su imagen en cuarentena (si está marcada)
   - Endurecido: valores no escalares en /datos se rechazan sin avisos de PHP
   - La purga de caché sigue llamando a LiteSpeed, que hoy NO está instalado:
     no hace nada (ver investigación aparte de caché)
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


/* ============================================================
   0. CLAVES — SOLO ESTAS DOS LÍNEAS CAMBIAN ENTRE SITIOS
   ------------------------------------------------------------
   ⚠️ En el repositorio llevan el valor de RELLENO. En el snippet activo de
   la web publicada (y en el de Local) se sustituyen por valores reales:
     · TT_WRITE_TOKEN: la clave que escriben los editores en la app. 32 o más
       caracteres, solo letras y números, sin tildes ni ñ.
     · TT_PUK: código de desbloqueo, más de 30 caracteres al azar, DISTINTO de
       la clave. Solo lo conocen Carlitos y una persona de reserva.
   Nunca se escriben en documentos, chats ni en el repositorio.
   Si una de las dos vale el relleno (o está vacía), esa función queda
   desactivada: sin clave, el endpoint rechaza TODO; sin PUK, no hay desbloqueo.
   ============================================================ */
if (!defined('TT_WRITE_TOKEN')) {
    define('TT_WRITE_TOKEN', 'CAMBIAR-POR-LA-CLAVE-DE-ESCRITURA');
}
if (!defined('TT_PUK')) {
    define('TT_PUK', 'CAMBIAR-POR-EL-PUK');
}

// Umbrales del límite de intentos (por IP)
if (!defined('TT_MAX_FALLOS_CLAVE')) define('TT_MAX_FALLOS_CLAVE', 10);   // fallos de clave...
if (!defined('TT_VENTANA_FALLOS'))   define('TT_VENTANA_FALLOS', HOUR_IN_SECONDS); // ...en esta ventana
if (!defined('TT_BLOQUEO_SEGUNDOS')) define('TT_BLOQUEO_SEGUNDOS', DAY_IN_SECONDS); // ...bloquean tanto tiempo
if (!defined('TT_MAX_FALLOS_PUK'))   define('TT_MAX_FALLOS_PUK', 3);      // fallos de PUK (misma ventana y bloqueo)

function tt_secreto_configurado($valor, $relleno) {
    return is_string($valor) && $valor !== '' && $valor !== $relleno;
}
function tt_clave_configurada() {
    return tt_secreto_configurado(TT_WRITE_TOKEN, 'CAMBIAR-POR-LA-CLAVE-DE-ESCRITURA');
}
function tt_puk_configurado() {
    return tt_secreto_configurado(TT_PUK, 'CAMBIAR-POR-EL-PUK');
}


/* ============================================================
   1. VERIFICACIÓN DE TOKEN — usada como permission_callback
      + límite de intentos por IP
   ============================================================ */

// IP de la conexión directa. NO se leen cabeceras como X-Forwarded-For: las
// puede inventar quien llama. ⚠️ Si el servidor estuviera detrás de un
// intermediario (CDN, proxy), aquí saldría SU IP: comprobarlo en las pruebas.
function tt_ip_cliente() {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

// Nombre de transient por IP. Solo se guarda una huella con sal del sitio,
// nunca la IP en claro. $tipo: kf (fallos de clave), kb (bloqueo de clave),
// pf (fallos de PUK), pb (bloqueo de PUK).
function tt_ip_clave($tipo) {
    return 'tt_' . $tipo . '_' . substr(hash_hmac('sha256', tt_ip_cliente(), wp_salt('auth')), 0, 32);
}

// Apunta un fallo. Ventana fija desde el primer fallo; al llegar al máximo se
// bloquea la IP. $tipo: 'k' (clave) o 'p' (PUK).
function tt_fallos_registrar($tipo, $max) {
    $kc     = tt_ip_clave($tipo . 'f');
    $kb     = tt_ip_clave($tipo . 'b');
    $ahora  = time();
    $ventana = (int) TT_VENTANA_FALLOS;
    $c = get_transient($kc);
    if (!is_array($c) || empty($c['t0']) || ($ahora - (int) $c['t0']) >= $ventana) {
        $c = ['n' => 0, 't0' => $ahora];
    }
    $c['n'] = (int) $c['n'] + 1;
    if ($c['n'] >= (int) $max) {
        set_transient($kb, $ahora + (int) TT_BLOQUEO_SEGUNDOS, (int) TT_BLOQUEO_SEGUNDOS);
        delete_transient($kc);
        return;
    }
    $resto = max(60, $ventana - ($ahora - (int) $c['t0']));
    set_transient($kc, $c, $resto);
}

// Segundos que le quedan al bloqueo de esta IP (0 = no está bloqueada).
function tt_bloqueo_restante($tipo) {
    $hasta = get_transient(tt_ip_clave($tipo . 'b'));
    if (!$hasta) return 0;
    $r = (int) $hasta - time();
    return ($r > 0) ? $r : 0;
}

function tt_fallos_borrar($tipo) {
    delete_transient(tt_ip_clave($tipo . 'f'));
}

function tt_error_bloqueo($espera) {
    return new WP_Error(
        'tt_bloqueado',
        'Demasiados intentos con una clave incorrecta. Escribe el código de desbloqueo o inténtalo de nuevo más tarde.',
        ['status' => 429, 'retry_after' => (int) $espera]
    );
}

function tt_verificar_token($request) {
    // IP bloqueada: ni la clave buena pasa (si no, se podría seguir probando)
    $espera = tt_bloqueo_restante('k');
    if ($espera > 0) return tt_error_bloqueo($espera);

    $recibido = (string) $request->get_header('X-TT-Token');

    if (!tt_clave_configurada() || $recibido === '' || !hash_equals((string) TT_WRITE_TOKEN, $recibido)) {
        // Solo cuenta una clave NO vacía e incorrecta (una petición sin clave
        // no es un intento de adivinar nada y no debe gastar los intentos de
        // un editor con una app mal arrancada)
        if ($recibido !== '' && tt_clave_configurada()) {
            tt_fallos_registrar('k', TT_MAX_FALLOS_CLAVE);
            // Si este fallo ha provocado el bloqueo, ya se avisa en esta respuesta
            $espera = tt_bloqueo_restante('k');
            if ($espera > 0) return tt_error_bloqueo($espera);
        }
        return new WP_Error(
            'tt_no_autorizado',
            'Token inválido o ausente.',
            ['status' => 401]
        );
    }

    tt_fallos_borrar('k');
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

    /* ---------- Acceso — desbloqueo con PUK (pública, con su propio límite) ---------- */

    register_rest_route('tiritaito/v1', '/desbloquear', [
        'methods'             => 'POST',
        'callback'            => 'tt_desbloquear',
        'permission_callback' => '__return_true',
    ]);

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
   5b. DESBLOQUEO CON PUK — POST /tiritaito/v1/desbloquear
       Cuerpo: {"puk":"..."}  ·  200 {ok:true} | 403 | 429 | 503
       El PUK solo levanta el bloqueo de ESTA IP; la clave sigue haciendo falta.
   ============================================================ */
function tt_desbloquear($request) {
    if (!tt_puk_configurado()) {
        return new WP_REST_Response(['error' => 'El desbloqueo no está disponible.'], 503);
    }

    $espera = tt_bloqueo_restante('p');
    if ($espera > 0) {
        return new WP_REST_Response([
            'error'       => 'Demasiados intentos con el código de desbloqueo. Inténtalo de nuevo más tarde.',
            'retry_after' => (int) $espera,
        ], 429);
    }

    $body = $request->get_json_params();
    if (!is_array($body)) $body = [];
    $puk = (isset($body['puk']) && is_scalar($body['puk'])) ? trim((string) $body['puk']) : '';

    if ($puk === '' || !hash_equals((string) TT_PUK, $puk)) {
        if ($puk !== '') tt_fallos_registrar('p', TT_MAX_FALLOS_PUK);
        return new WP_REST_Response(['error' => 'Código de desbloqueo incorrecto.'], 403);
    }

    delete_transient(tt_ip_clave('kb'));
    delete_transient(tt_ip_clave('kf'));
    delete_transient(tt_ip_clave('pf'));
    return new WP_REST_Response(['ok' => true], 200);
}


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

// Política de archivo de las casillas de la Options Page que guardan un archivo
// subido por la app. 'diaria' = el anterior se borra a las 48 h de ser sustituido.
// null = la casilla no guarda archivos (o no se gestiona).
function tt_medios_politica_datos($campo_acf) {
    $mapa = [
        'homilia_audio' => 'diaria',
        'lenguas_url'   => 'diaria',
    ];
    return isset($mapa[$campo_acf]) ? $mapa[$campo_acf] : null;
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
            // La imagen del día es un archivo gestionado: se anota el valor anterior
            $viejo = ($campo_acf === 'dgh_imagen') ? get_field('dgh_imagen', $id_home) : null;
            tt_dgh_guardar_campo($campo_acf, $valor_limpio, $id_home); // por clave
            if ($campo_acf === 'dgh_imagen') {
                tt_media_reemplazo($viejo, $valor_limpio, 'datos:dgh_imagen', 'diaria');
            }
            $dgh_tocado   = true;
            $guardadas[]  = $clave_app;
            continue;
        }

        // Caso 1: es una de las 7 claves de Devocional → ACF Options Page
        if (isset($mapa_acf[$clave_app])) {
            if (!is_scalar($valor)) { $rechazadas[] = $clave_app; continue; }
            $campo_acf    = $mapa_acf[$clave_app];
            $valor_limpio = tt_sanitizar_campo_devocional($campo_acf, $valor);
            $politica     = tt_medios_politica_datos($campo_acf);
            $viejo        = $politica ? get_field($campo_acf, 'option') : null;
            update_field($campo_acf, $valor_limpio, 'option');
            if ($politica) {
                tt_media_reemplazo($viejo, $valor_limpio, 'datos:' . $campo_acf, $politica);
            }
            $guardadas[] = $clave_app;
            continue;
        }

        // Caso 2: es una de las 5 claves que siguen en wp_options plano
        if (in_array($clave_app, $pendientes, true)) {
            if (!is_scalar($valor)) { $rechazadas[] = $clave_app; continue; }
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
    // ⚠️ Sin probar con LiteSpeed (en Local no hay; en la web publicada el plugin
    // tampoco está instalado, así que hoy no hace nada)
    if ($dgh_tocado) tt_novedades_purgar_cache();

    return new WP_REST_Response([
        'guardadas'  => $guardadas,
        'rechazadas' => $rechazadas, // la app ya sabe leer esto (ver guardarFiestaDias)
    ], 200);
}


/* ============================================================
   7. FUNCIONES — subida y gestión de Biblioteca de Medios
   ============================================================ */

// Extensiones que la app puede subir. El tamaño lo limita el PHP del servidor.
function tt_subida_extensiones_permitidas() {
    return ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp3', 'm4a', 'wav', 'mp4', 'mov', 'pdf'];
}

function tt_subir_archivo($request) {
    if (empty($_FILES['file'])) {
        return new WP_REST_Response(['error' => 'No se recibió ningún archivo'], 400);
    }

    // Tipo permitido (la validación fina del contenido la hace después WordPress)
    $nombre = isset($_FILES['file']['name']) ? (string) $_FILES['file']['name'] : '';
    $ext    = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
    if (!in_array($ext, tt_subida_extensiones_permitidas(), true)) {
        return new WP_REST_Response([
            'error' => 'Tipo de archivo no permitido. Admitidos: imágenes (JPG, PNG, WebP, GIF), audio (MP3, M4A, WAV), vídeo (MP4, MOV) y PDF.',
        ], 415);
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $attachment_id = media_handle_upload('file', 0);

    if (is_wp_error($attachment_id)) {
        return new WP_REST_Response(['error' => $attachment_id->get_error_message()], 500);
    }

    // Marca: este archivo lo subió la app. Solo estos pueden entrar en la
    // cuarentena (Sección 7b); lo subido desde wp-admin nunca se toca.
    update_post_meta($attachment_id, '_tt_app', time());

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
   7b. MARCAS DE ARCHIVO Y CUARENTENA (Fase 1)
   ------------------------------------------------------------
   Metadatos de un archivo de la Biblioteca (todos con guion bajo):
     _tt_app        la app lo subió (lo pone tt_subir_archivo)
     _tt_slot       casilla donde está publicado, p. ej. «datos:homilia_audio»
     _tt_politica   'diaria' (48 h) o 'permanente' (7 días)
     _tt_borrar_el  fecha (UNIX) a partir de la cual se puede borrar
     _tt_intentos   cuántas veces se aplazó el borrado porque seguía en uso
   Regla de oro: solo entra en cuarentena un archivo con _tt_app Y con
   _tt_slot igual a la casilla que lo suelta. Cualquier otro se deja como está.
   ============================================================ */

// ID de archivo a partir de lo que guarde una casilla: una URL, un número,
// o la «Matriz» de un campo Imagen de ACF. 0 si no es un archivo de la Biblioteca.
function tt_media_id($valor) {
    if (is_array($valor)) {
        if (!empty($valor['ID']))      $valor = $valor['ID'];
        elseif (!empty($valor['url'])) $valor = $valor['url'];
        else return 0;
    }
    if (!is_scalar($valor)) return 0;
    $v = trim((string) $valor);
    if ($v === '') return 0;
    if (ctype_digit($v)) {
        $id = (int) $v;
        return (get_post_type($id) === 'attachment') ? $id : 0;
    }
    $id = attachment_url_to_postid($v);
    return $id ? (int) $id : 0;
}

function tt_media_plazo($politica) {
    return ($politica === 'diaria') ? 2 * DAY_IN_SECONDS : 7 * DAY_IN_SECONDS;
}

// Anota que este archivo está ahora en la casilla $slot. Si estaba en
// cuarentena (se vuelve a publicar), se saca de ella.
function tt_media_marcar($id, $slot, $politica) {
    if (!$id || !get_post_meta($id, '_tt_app', true)) return false;
    update_post_meta($id, '_tt_slot', $slot);
    update_post_meta($id, '_tt_politica', $politica);
    delete_post_meta($id, '_tt_borrar_el');
    delete_post_meta($id, '_tt_intentos');
    return true;
}

// Manda un archivo a cuarentena. NO comprueba si está en uso: eso se mira
// justo antes de borrar (Sección 7b, tt_limpieza_medios_ejecutar), porque
// puede haber copias que se vacían solas en las horas siguientes.
function tt_media_a_cuarentena($id, $slot) {
    if (!$id || !get_post_meta($id, '_tt_app', true)) return false;
    if (get_post_meta($id, '_tt_slot', true) !== $slot) return false;
    $politica = get_post_meta($id, '_tt_politica', true);
    update_post_meta($id, '_tt_borrar_el', time() + tt_media_plazo($politica));
    delete_post_meta($id, '_tt_intentos');
    return true;
}

// Una casilla pasa de $viejo a $nuevo: se marca el nuevo y el viejo, si ya no
// es el mismo archivo, pasa a cuarentena. $nuevo vacío = «quitar».
function tt_media_reemplazo($viejo, $nuevo, $slot, $politica) {
    $id_nuevo = tt_media_id($nuevo);
    $id_viejo = tt_media_id($viejo);
    if ($id_nuevo) tt_media_marcar($id_nuevo, $slot, $politica);
    if ($id_viejo && $id_viejo !== $id_nuevo) tt_media_a_cuarentena($id_viejo, $slot);
}

// ¿Lo usa algo? Busca el archivo (por su ruta sin extensión, así también
// encuentra las versiones redimensionadas) en el contenido de entradas y
// páginas (Avada guarda ahí los fondos), en los metadatos y en las opciones
// (donde ACF guarda las Options Pages). Un falso «sí» solo retrasa un borrado;
// un falso «no» sería grave: por eso, ante la duda, se responde que sí.
function tt_media_en_uso($id) {
    global $wpdb;
    $id    = (int) $id;
    $ruta  = get_post_meta($id, '_wp_attached_file', true);
    if (!$ruta) return true; // sin ruta no se puede comprobar: se asume en uso

    $tallo = preg_replace('/\.[^.\/]+$/', '', (string) $ruta);   // 2026/12/foto
    $tallo = preg_replace('/-scaled$/', '', $tallo);
    if ($tallo === '' || $tallo === null) return true;
    $like  = '%' . $wpdb->esc_like($tallo) . '%';
    // Variante con barras escapadas (así aparecen las rutas dentro de un JSON)
    $like2 = '%' . $wpdb->esc_like(str_replace('/', '\\/', $tallo)) . '%';
    $id_s  = (string) $id;

    $n = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->posts}
          WHERE ID <> %d AND post_type NOT IN ('revision','attachment')
            AND (post_content LIKE %s OR post_content LIKE %s)",
        $id, $like, $like2
    ));
    if ($n > 0) return true;

    $n = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->postmeta}
          WHERE post_id <> %d AND (meta_value LIKE %s OR meta_value LIKE %s OR meta_value = %s)",
        $id, $like, $like2, $id_s
    ));
    if ($n > 0) return true;

    $n = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->options}
          WHERE option_name NOT LIKE %s AND option_name NOT LIKE %s AND option_name <> %s
            AND (option_value LIKE %s OR option_value LIKE %s OR option_value = %s)",
        $wpdb->esc_like('_transient_') . '%',
        $wpdb->esc_like('_site_transient_') . '%',
        'tt_limpieza_log',
        $like, $like2, $id_s
    ));
    return $n > 0;
}

function tt_limpieza_log_anadir($filas) {
    if (!$filas) return;
    $log = get_option('tt_limpieza_log', []);
    if (!is_array($log)) $log = [];
    foreach ($filas as $f) $log[] = $f;
    update_option('tt_limpieza_log', array_slice($log, -50), false);
}

// Tarea diaria: borra lo vencido. Máximo 50 por pasada.
function tt_limpieza_medios_ejecutar() {
    $ids = get_posts([
        'post_type'   => 'attachment',
        'post_status' => 'inherit',
        'numberposts' => 50,
        'fields'      => 'ids',
        'orderby'     => 'ID',
        'order'       => 'ASC',
        'meta_query'  => [[
            'key'     => '_tt_borrar_el',
            'value'   => time(),
            'compare' => '<=',
            'type'    => 'NUMERIC',
        ]],
    ]);

    $filas = [];
    $fecha = current_time('Y-m-d H:i');
    foreach ($ids as $id) {
        $id   = (int) $id;
        $ruta = (string) get_post_meta($id, '_wp_attached_file', true);

        // Si ya no cumple la regla de oro, se saca de la cuarentena y no se toca
        if (!get_post_meta($id, '_tt_app', true) || !get_post_meta($id, '_tt_slot', true)) {
            delete_post_meta($id, '_tt_borrar_el');
            $filas[] = "$fecha · $id · $ruta · sin marca: no se toca";
            continue;
        }

        // ¿Sigue en uso? Se aplaza 24 h, hasta 3 veces; después se deja en paz
        if (tt_media_en_uso($id)) {
            $intentos = (int) get_post_meta($id, '_tt_intentos', true);
            if ($intentos >= 3) {
                delete_post_meta($id, '_tt_borrar_el');
                delete_post_meta($id, '_tt_intentos');
                $filas[] = "$fecha · $id · $ruta · sigue en uso: se deja (revisar a mano)";
            } else {
                update_post_meta($id, '_tt_intentos', $intentos + 1);
                update_post_meta($id, '_tt_borrar_el', time() + DAY_IN_SECONDS);
                $filas[] = "$fecha · $id · $ruta · en uso: aplazado 24 h";
            }
            continue;
        }

        $ok = wp_delete_attachment($id, true);
        $filas[] = "$fecha · $id · $ruta · " . ($ok ? 'borrado' : 'FALLO al borrar');
    }
    tt_limpieza_log_anadir($filas);
}
add_action('tt_limpieza_medios', 'tt_limpieza_medios_ejecutar');

// Programación: cada día a las 03:30 de Madrid (las tareas de los importadores
// son a las 04:30 y 05:15).
add_action('init', function () {
    if (!wp_next_scheduled('tt_limpieza_medios')) {
        $tz = new DateTimeZone('Europe/Madrid');
        $dt = new DateTime('today 03:30', $tz);
        if ($dt->getTimestamp() <= time()) $dt->modify('+1 day');
        wp_schedule_event($dt->getTimestamp(), 'daily', 'tt_limpieza_medios');
    }
}, 20);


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
// Desde la Fase 1 una clave errónea cuenta como fallo (antes se podía probar
// claves aquí sin límite) y, con la IP bloqueada, se trata como «sin clave».
function tt_novedades_token_valido($request) {
    $t = (string) $request->get_header('X-TT-Token');
    if ($t === '' || !tt_clave_configurada()) return false;
    if (tt_bloqueo_restante('k') > 0) return false;
    if (hash_equals((string) TT_WRITE_TOKEN, $t)) return true;
    tt_fallos_registrar('k', TT_MAX_FALLOS_CLAVE);
    return false;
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
// ⚠️ Hoy el plugin NO está instalado (ni en Local ni en la web publicada): no
// hace nada. Si el plugin no existe, no hace nada.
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

    // La imagen de fondo es un archivo permanente de la app
    tt_media_reemplazo('', $d['media_url'], 'novedad:nvh_imagen_url', 'permanente');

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

    // Imagen de fondo anterior, para saber si cambia
    $imagen_vieja = get_field('nvh_imagen_url', $id);

    // Como siempre, el PUT es un objeto completo: lo que no se manda se borra
    // (imagen, texto, enlace y título). El botón y `activo` solo se tocan si llegan.
    tt_novedades_guardar_campo('nvh_imagen_url', $d['media_url'], $id);
    tt_novedades_guardar_campo('nvh_titulo',     $d['titulo'],    $id);
    tt_novedades_guardar_campo('nvh_texto',      $d['texto'],     $id);
    tt_novedades_guardar_campo('nvh_enlace',     $d['enlace'],    $id);
    if ($d['boton_enviado']) tt_novedades_guardar_campo('nvh_boton', $d['boton'], $id);

    tt_media_reemplazo($imagen_vieja, $d['media_url'], 'novedad:nvh_imagen_url', 'permanente');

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

    // La imagen se anota ANTES de borrar la entrada (después ya no se puede leer)
    $imagen_vieja = get_field('nvh_imagen_url', $id);

    $borrado = wp_delete_post($id, true);
    if (!$borrado) {
        return tt_novedades_error('No se pudo borrar la novedad', 500);
    }

    // Su imagen pasa a cuarentena (solo si la subió la app y está marcada)
    if ($imagen_vieja) tt_media_a_cuarentena(tt_media_id($imagen_vieja), 'novedad:nvh_imagen_url');

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
}
