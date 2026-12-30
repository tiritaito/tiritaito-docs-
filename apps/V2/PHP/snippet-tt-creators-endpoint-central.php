/* ============================================================
   TT Creators + Biblioteca — Endpoint central
   Mismo código en Local y en la web publicada: lo único que cambia son
   las DOS constantes de la Sección 0 (clave de escritura y PUK).
   Token de escritura: X-TT-Token, comparado contra TT_WRITE_TOKEN
      Última actualización: 17 diciembre 2026 (Fase 1 + Conecta, Seminarios, orden de novedades, Eventos, imagen interior y Papa León)
   Cambios del 17 diciembre 2026 (v2-15 — Papa León, todo en este mismo archivo, Sección 11):
   - Rutas nuevas GET y PUT /tiritaito/v1/papa sobre UNA entrada del tipo
     `hombres_de_dios` (la de Papa León). Edita sus dos «apartados»: imagen,
     título, texto y enlace de cada uno (casillas hdd_apartado_*, 8 en total)
   - La entrada se localiza EN TIEMPO DE EJECUCIÓN: por la constante opcional
     TT_PAPA_SLUG o, si está vacía, la única entrada de `hombres_de_dios` cuyo
     título contiene «León». Si no hay una sola candidata: 500 claro y no se
     escribe nada
   - PUT solo toca lo que llega: vacío = se quita, ausente = no se toca. Se
     valida TODO antes de escribir. No crea ni borra entradas ni toca otras casillas
   - Las dos imágenes son campos Imagen de ACF (guardan el NÚMERO del archivo): la
     app manda y recibe una dirección. Archivos PERMANENTES de la app (7 días de
     cuarentena al sustituir o quitar). Lo subido desde wp-admin no se toca nunca
   - Título libre (máx. 200), texto con saltos de línea (máx. 3000), enlace solo
     http/https. Se guarda con update_field() por clave de campo
   Cambios del 12 diciembre 2026 (tercera tanda — v2-14, todo en este mismo archivo):
   - EVENTOS (The Events Calendar, tipo `tribe_events`). Rutas nuevas bajo
     /tiritaito/v1/eventos: GET (lista), GET /opciones, GET /diagnostico, POST
     (crear), PUT /{id} (editar), DELETE /{id} (a la PAPELERA, reversible) y
     POST /papelera {ids} (manda a la papelera los ya terminados)
   - Se crean y editan con la API propia del plugin (tribe_events()->set_args()->
     create() y ->where('id',..)->set()->save()), no escribiendo metadatos a mano.
     Las categorías se asignan aparte con wp_set_object_terms (la API del plugin
     exige permisos de usuario de WordPress y nuestra clave no es un usuario)
   - La app solo edita: título, imagen destacada, tipo (+ tipo libre), horario
     (+ horario libre), inicio y fin (día y hora), categorías y visibilidad
     (estado: «publish» visible / «draft» oculto; por defecto visible). El resto de campos
     del evento NO se toca al editar; al crear se aplican los valores fijos de
     tt_eventos_fijos() (mapa y enlace al mapa activados, nada más)
   - Las casillas ACF de «TT — Evento — Ficha» se localizan por su ETIQUETA
     (Tipo, Tipo libre, Horario, Horario libre) y las opciones de los desplegables
     se leen de ACF: ni este archivo ni la app llevan las listas escritas.
     GET /eventos/diagnostico dice si todo se ha encontrado, sin escribir nada
   - Tipo y tipo libre son excluyentes (igual horario y horario libre): si llega
     uno relleno, el otro se vacía; si llegan los dos rellenos, 400
   - La imagen destacada es un archivo PERMANENTE de la app (7 días de cuarentena
     al cambiarla o quitarla). Varios eventos pueden compartir imagen: el borrado
     comprueba antes que ningún otro la use. Un evento enviado a la papelera
     conserva su imagen
   - NOVEDADES: imagen interior opcional. La casilla (tipo Imagen de ACF, dentro
     de «TT — Novedad Hero») se detecta por su TIPO: tiene que haber UNA sola. Si
     hubiera varias, definir TT_NVH_IMAGEN_INTERIOR con el nombre de la casilla.
     GET devuelve `imagen_interior` (dirección); POST/PUT la aceptan: con valor =
     se pone, vacía = se quita, ausente = NO SE TOCA (así la app antigua no borra
     la que se puso desde wp-admin). Permanente (7 días de cuarentena)
   Cambios del 11 diciembre 2026 (segunda tanda — zonas nuevas, todo en este mismo archivo):
   - Conecta cada día, parte «más duradera» (Options Page Devocional). Claves nuevas
     en /datos: tt_imagen_misa, tt_imagen_brisa, tt_imagen_virgen (direcciones),
     tt_imagen_cabecera (casilla ACF de tipo IMAGEN: el servidor guarda el número del
     archivo; GET devuelve su dirección; POST admite la dirección que devuelve /subir)
     y tt_intro_lenguas (texto de varias líneas). Las cuatro imágenes son archivos
     PERMANENTES de la app: al sustituirlas o quitarlas, 7 días de cuarentena
   - Las 5 casillas nuevas se escriben por su CLAVE de campo (buscada por nombre),
     porque son nuevas y puede no existir aún su referencia interna en la Options Page
   - Seminarios: GET /tiritaito/v1/seminarios y PUT /tiritaito/v1/seminarios/{id} sobre
     el CPT `seminario` (casillas sem_fechas y sem_descripcion). Las fechas se editan
     como líneas de texto; si el texto actual lleva formato (negrita, enlaces…), el PUT
     responde 409 hasta que la app mande confirmar_formato:true. Solo se tocan las
     casillas que llegan. No crea ni borra seminarios
   - Novedades: orden manual con menu_order. GET ordena por menu_order y después por
     fecha; cada novedad lleva `orden`. Las nuevas nacen la primera. Ruta nueva
     PUT /tiritaito/v1/novedades/orden {ids:[...]} (la lista completa, en el orden
     elegido; 409 si la lista ya no coincide). Al activar este código se numeran UNA
     VEZ las novedades existentes según su fecha (la más reciente, la primera)
   - ⚠️ Antes de repartir la app con el orden: Álvaro cambia el «Order By» de las Post
     Cards de Novedades a «Menu Order», ascendente (si no, la web seguirá por fecha)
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

// Zona horaria de los eventos (la de The Events Calendar en el sitio)
if (!defined('TT_EVENTOS_ZONA')) define('TT_EVENTOS_ZONA', 'Europe/Madrid');
// Nombre de la casilla de la imagen interior de las novedades. Vacío = se detecta
// sola (la única casilla de tipo Imagen del grupo «TT — Novedad Hero»)
if (!defined('TT_NVH_IMAGEN_INTERIOR')) define('TT_NVH_IMAGEN_INTERIOR', '');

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

    // Orden manual de las novedades (la ruta no choca con /novedades/{id}: ese solo admite números)
    register_rest_route('tiritaito/v1', '/novedades/orden', [
        'methods'             => 'PUT',
        'callback'            => 'tt_novedades_ordenar',
        'permission_callback' => 'tt_verificar_token',
    ]);

    /* ---------- Eventos — The Events Calendar (tribe_events) ---------- */

    register_rest_route('tiritaito/v1', '/eventos/opciones', [
        'methods'             => 'GET',
        'callback'            => 'tt_eventos_opciones',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/eventos/diagnostico', [
        'methods'             => 'GET',
        'callback'            => 'tt_eventos_diagnostico',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/eventos/papelera', [
        'methods'             => 'POST',
        'callback'            => 'tt_eventos_papelera_lote',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/eventos', [
        'methods'             => 'GET',
        'callback'            => 'tt_eventos_listar',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/eventos', [
        'methods'             => 'POST',
        'callback'            => 'tt_eventos_crear',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/eventos/(?P<id>\d+)', [
        'methods'             => 'PUT',
        'callback'            => 'tt_eventos_editar',
        'permission_callback' => 'tt_verificar_token',
        'args'                => [
            'id' => ['validate_callback' => function ($p) { return is_numeric($p); }],
        ],
    ]);
    register_rest_route('tiritaito/v1', '/eventos/(?P<id>\d+)', [
        'methods'             => 'DELETE',
        'callback'            => 'tt_eventos_borrar',
        'permission_callback' => 'tt_verificar_token',
        'args'                => [
            'id' => ['validate_callback' => function ($p) { return is_numeric($p); }],
        ],
    ]);

    /* ---------- Seminarios — fichas del CPT `seminario` ---------- */

    register_rest_route('tiritaito/v1', '/seminarios', [
        'methods'             => 'GET',
        'callback'            => 'tt_seminarios_listar',
        'permission_callback' => 'tt_verificar_token',
    ]);

    register_rest_route('tiritaito/v1', '/seminarios/(?P<id>\d+)', [
        'methods'             => 'PUT',
        'callback'            => 'tt_seminarios_editar',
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

// Las claves de la Options Page «Devocional — Contenido Diario»: las 7 del contenido
// diario y las 5 de Conecta («más duradero»)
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
        // Conecta cada día — parte más duradera
        'tt_imagen_misa'     => 'imagen_misa',
        'tt_imagen_brisa'    => 'imagen_brisa',
        'tt_imagen_virgen'   => 'imagen_virgen',
        'tt_imagen_lenguas'  => 'imagen_lenguas',
        'tt_imagen_cabecera' => 'imagen_cabecera',
        'tt_intro_lenguas'   => 'intro_lenguas',
    ];
}

// Política de archivo de las casillas de la Options Page que guardan un archivo
// subido por la app. 'diaria' = el anterior se borra a las 48 h de ser sustituido.
// null = la casilla no guarda archivos (o no se gestiona).
function tt_medios_politica_datos($campo_acf) {
    $mapa = [
        'homilia_audio'   => 'diaria',
        'lenguas_url'     => 'diaria',
        'imagen_misa'     => 'permanente',
        'imagen_brisa'    => 'permanente',
        'imagen_virgen'   => 'permanente',
        'imagen_lenguas'  => 'permanente',
        'imagen_cabecera' => 'permanente',
    ];
    return isset($mapa[$campo_acf]) ? $mapa[$campo_acf] : null;
}

// Las casillas de la Options Page que son NUEVAS (11 dic 2026). Se escriben por su
// clave de campo, no por su nombre: si nunca se han guardado desde wp-admin, ACF no
// tiene aún la referencia interna y Avada Dynamic Content no vería el valor.
// Las 7 antiguas siguen como estaban (ya funcionan así).
function tt_campos_options_nuevos() {
    return ['imagen_misa', 'imagen_brisa', 'imagen_virgen', 'imagen_lenguas', 'imagen_cabecera', 'intro_lenguas'];
}

function tt_opcion_guardar($nombre, $valor) {
    $clave = $nombre;
    if (function_exists('acf_get_field')) {
        $campo = acf_get_field($nombre);
        if (is_array($campo) && !empty($campo['key'])) $clave = $campo['key'];
    }
    update_field($clave, $valor, 'option');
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
    $texto_largo = ['virgen', 'brisa', 'homilia_texto', 'intro_lenguas'];
    $urls        = ['homilia_audio', 'lenguas_url', 'dgh_imagen', 'imagen_misa', 'imagen_brisa', 'imagen_virgen', 'imagen_lenguas'];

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
        // La cabecera de Conecta es un campo Imagen de ACF: se devuelve su dirección
        // (sea cual sea el «Formato de retorno»: matriz, URL o ID)
        if ($campo_acf === 'imagen_cabecera') {
            $resultado[$clave_app] = tt_media_url($v);
            continue;
        }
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
            if ($campo_acf === 'imagen_cabecera') {
                // Campo Imagen de ACF: se guarda el NÚMERO del archivo. Llega su
                // dirección (la de /subir) o su número; vacío = quitar
                $texto = trim((string) $valor);
                if ($texto === '') {
                    $valor_limpio = '';
                } else {
                    $id_img = tt_media_id($texto);
                    if (!$id_img || !wp_attachment_is_image($id_img)) { $rechazadas[] = $clave_app; continue; }
                    $valor_limpio = $id_img;
                }
            } else {
                $valor_limpio = tt_sanitizar_campo_devocional($campo_acf, $valor);
            }
            $politica     = tt_medios_politica_datos($campo_acf);
            $viejo        = $politica ? get_field($campo_acf, 'option') : null;
            if (in_array($campo_acf, tt_campos_options_nuevos(), true)) {
                tt_opcion_guardar($campo_acf, $valor_limpio);
            } else {
                update_field($campo_acf, $valor_limpio, 'option');
            }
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

// Dirección de un archivo a partir de lo que devuelva una casilla (matriz de imagen,
// número o URL). '' si no hay.
function tt_media_url($valor) {
    if (is_array($valor)) {
        if (!empty($valor['url'])) return (string) $valor['url'];
        if (!empty($valor['ID']))  $valor = $valor['ID'];
        else return '';
    }
    if (!is_scalar($valor)) return '';
    $v = trim((string) $valor);
    if ($v === '') return '';
    if (ctype_digit($v)) {
        $u = wp_get_attachment_url((int) $v);
        return $u ? (string) $u : '';
    }
    return $v;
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

// ¿Lo usa algo? Usa el mismo buscador que la Biblioteca (snippet tt-medios-usos).
// Si no se puede comprobar, responde que sí: ante la duda no se borra.
function tt_media_en_uso($id) {
    static $usos = null; // la web se revisa una sola vez por pasada
    $id = (int) $id;
    if (!function_exists('tt_usos_calcular') || !get_post_meta($id, '_wp_attached_file', true)) return true;
    try {
        if ($usos === null) $usos = tt_usos_calcular();
    } catch (\Throwable $e) {
        error_log('tt_media_en_uso: ' . $e->getMessage());
        return true;
    }
    return !empty($usos[$id]);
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
function tt_novedades_comprobar_destino($necesita_interior = false) {
    if ($necesita_interior && !tt_novedades_campo_imagen_interior()) {
        return 'No encuentro la casilla de la imagen interior de «novedad_hero» (tiene que haber una única casilla de tipo Imagen en «TT — Novedad Hero»; si hay varias, define TT_NVH_IMAGEN_INTERIOR). No se guardó nada.';
    }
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

// La casilla de la imagen interior: la ÚNICA de tipo Imagen del grupo de novedades
// (o la que diga TT_NVH_IMAGEN_INTERIOR). null si no hay o hay varias.
function tt_novedades_campo_imagen_interior() {
    static $c = false;
    if ($c !== false) return $c;
    $c = null;
    if (defined('TT_NVH_IMAGEN_INTERIOR') && TT_NVH_IMAGEN_INTERIOR !== '') {
        $c = tt_acf_campo_en_tipo(TT_NVH_IMAGEN_INTERIOR, 'novedad_hero');
        return $c;
    }
    $candidatos = [];
    if (function_exists('acf_get_field_groups') && function_exists('acf_get_fields')) {
        foreach (acf_get_field_groups(['post_type' => 'novedad_hero']) as $grupo) {
            $campos = acf_get_fields($grupo['key']);
            if (!is_array($campos)) continue;
            foreach ($campos as $campo) {
                if (isset($campo['type']) && $campo['type'] === 'image') $candidatos[] = $campo;
            }
        }
    }
    $c = (count($candidatos) === 1) ? $candidatos[0] : null;
    return $c;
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

// ---- Orden manual (menu_order) ----

// Estados de las novedades que ocupan posición en la lista (publicadas y ocultas)
function tt_novedades_estados_orden() {
    return ['publish', 'draft'];
}

// Posición para una novedad nueva: la primera (un número menor que el menor actual)
function tt_novedades_orden_primera() {
    global $wpdb;
    $min = $wpdb->get_var("SELECT MIN(menu_order) FROM {$wpdb->posts} WHERE post_type = 'novedad_hero' AND post_status IN ('publish','draft')");
    return ($min === null || $min === false) ? 0 : ((int) $min - 1);
}

// Numera las novedades existentes de la más reciente (0) a la más antigua
function tt_novedades_normalizar_orden() {
    global $wpdb;
    $ids = get_posts([
        'post_type'      => 'novedad_hero',
        'post_status'    => tt_novedades_estados_orden(),
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    $i = 0;
    foreach ($ids as $id) {
        $wpdb->update($wpdb->posts, ['menu_order' => $i], ['ID' => (int) $id]);
        clean_post_cache((int) $id);
        $i++;
    }
}

// Una sola vez, al activar este código: las novedades que ya existen se numeran por
// su fecha, para que la web se vea igual cuando Álvaro cambie el «Order By» a Menu Order
add_action('init', function () {
    if (get_option('tt_novedades_orden_ok')) return;
    if (!post_type_exists('novedad_hero')) return; // se reintenta en la siguiente petición
    tt_novedades_normalizar_orden();
    update_option('tt_novedades_orden_ok', 1, false);
}, 25);

/* ---------- PUT /novedades/orden ----------
   Cuerpo: { ids: [id, id, …] } — TODAS las novedades (publicadas y ocultas), en el
   orden elegido. 400 si la lista no es válida; 409 si ya no coincide con las que existen. */
function tt_novedades_ordenar($request) {
    global $wpdb;
    $body = tt_novedades_body($request);
    if (!isset($body['ids']) || !is_array($body['ids'])) {
        return tt_novedades_error('Falta la lista de novedades.');
    }
    $ids = [];
    foreach ($body['ids'] as $x) $ids[] = is_scalar($x) ? (int) $x : 0;
    if (in_array(0, $ids, true) || count($ids) !== count(array_unique($ids))) {
        return tt_novedades_error('La lista de novedades no es válida.');
    }

    $actuales = get_posts([
        'post_type'      => 'novedad_hero',
        'post_status'    => tt_novedades_estados_orden(),
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ]);
    $a = array_map('intval', $actuales); sort($a);
    $b = $ids; sort($b);
    if ($a !== $b) {
        return tt_novedades_error('La lista de novedades ha cambiado. Recarga la pantalla e inténtalo de nuevo.', 409);
    }

    foreach ($ids as $pos => $id) {
        $wpdb->update($wpdb->posts, ['menu_order' => $pos], ['ID' => $id]);
        clean_post_cache($id);
    }

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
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

    // Imagen interior (opcional): con valor = se pone, vacía = se quita, ausente = no se toca
    $limpio['interior_enviada'] = array_key_exists('imagen_interior', $body);
    $limpio['imagen_interior']  = '';
    if ($limpio['interior_enviada']) {
        $t = tt_dgh_texto($body['imagen_interior']);
        if ($t === null) return tt_novedades_error('La imagen interior no es válida.');
        $t = trim($t);
        if ($t !== '') {
            $id_i = tt_media_id($t);
            if (!$id_i || !wp_attachment_is_image($id_i)) {
                return tt_novedades_error('La imagen interior no es válida: tiene que ser una imagen de la Biblioteca.');
            }
            $limpio['imagen_interior'] = $id_i;
        }
    }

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
        'orden'     => (int) $post->menu_order,
        'imagen_interior' => (($c = tt_novedades_campo_imagen_interior()) ? tt_media_url(get_field($c['name'], $id)) : ''),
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
        // Orden manual (menu_order); a igualdad, la más reciente primero
        'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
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

    $fallo = tt_novedades_comprobar_destino(!empty($d['interior_enviada']) && $d['imagen_interior'] !== '');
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
        'menu_order'    => tt_novedades_orden_primera(), // la nueva sale la primera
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

    // Imagen interior (opcional)
    if (!empty($d['interior_enviada']) && $d['imagen_interior'] !== '') {
        $ci = tt_novedades_campo_imagen_interior();
        update_field($ci['key'], $d['imagen_interior'], $post_id);
        tt_media_reemplazo('', $d['imagen_interior'], 'novedad:imagen_interior', 'permanente');
    }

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

    $fallo = tt_novedades_comprobar_destino(!empty($d['interior_enviada']));
    if ($fallo !== '') return tt_novedades_error($fallo, 500);

    // Imagen de fondo anterior, para saber si cambia
    $imagen_vieja = get_field('nvh_imagen_url', $id);
    $ci = tt_novedades_campo_imagen_interior();
    $interior_vieja = ($ci && !empty($d['interior_enviada'])) ? get_field($ci['name'], $id) : null;

    // Como siempre, el PUT es un objeto completo: lo que no se manda se borra
    // (imagen, texto, enlace y título). El botón y `activo` solo se tocan si llegan.
    tt_novedades_guardar_campo('nvh_imagen_url', $d['media_url'], $id);
    tt_novedades_guardar_campo('nvh_titulo',     $d['titulo'],    $id);
    tt_novedades_guardar_campo('nvh_texto',      $d['texto'],     $id);
    tt_novedades_guardar_campo('nvh_enlace',     $d['enlace'],    $id);
    if ($d['boton_enviado']) tt_novedades_guardar_campo('nvh_boton', $d['boton'], $id);

    tt_media_reemplazo($imagen_vieja, $d['media_url'], 'novedad:nvh_imagen_url', 'permanente');

    // Imagen interior: solo si llega (con valor = se pone; vacía = se quita)
    if (!empty($d['interior_enviada'])) {
        update_field($ci['key'], $d['imagen_interior'], $id);
        tt_media_reemplazo($interior_vieja, $d['imagen_interior'], 'novedad:imagen_interior', 'permanente');
    }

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

    // Las imágenes se anotan ANTES de borrar la entrada (después ya no se pueden leer)
    $imagen_vieja = get_field('nvh_imagen_url', $id);
    $ci = tt_novedades_campo_imagen_interior();
    $interior_vieja = $ci ? get_field($ci['name'], $id) : null;

    $borrado = wp_delete_post($id, true);
    if (!$borrado) {
        return tt_novedades_error('No se pudo borrar la novedad', 500);
    }

    // Su imagen pasa a cuarentena (solo si la subió la app y está marcada)
    if ($imagen_vieja) tt_media_a_cuarentena(tt_media_id($imagen_vieja), 'novedad:nvh_imagen_url');
    if ($interior_vieja) tt_media_a_cuarentena(tt_media_id($interior_vieja), 'novedad:imagen_interior');

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
}


/* ============================================================
   9. FUNCIONES — Seminarios (CPT `seminario`, grupo «TT — Seminario — Ficha»)
   ------------------------------------------------------------
   La app solo edita dos casillas de cada ficha: sem_fechas (editor WYSIWYG) y
   sem_descripcion (área de texto). Las fechas viajan como LÍNEAS de texto (una
   por línea) y se guardan igual: sin etiquetas, con saltos de línea sencillos,
   que el editor muestra como un renglón por fecha. El resto de casillas
   (vídeos, enlace «Ver más vídeos») no se tocan. No se crean ni se borran fichas.
   ============================================================ */

function tt_seminarios_campos() {
    return ['sem_fechas', 'sem_descripcion'];
}

// Definición de una casilla ACF de un tipo de contenido, buscada POR NOMBRE
// (sin claves field_... escritas a mano: cambian entre Local y producción).
function tt_acf_campo_en_tipo($nombre, $post_type) {
    static $cache = [];
    $k = $post_type . ':' . $nombre;
    if (array_key_exists($k, $cache)) return $cache[$k];

    $encontrado = null;
    if (function_exists('acf_get_field_groups') && function_exists('acf_get_fields')) {
        foreach (acf_get_field_groups(['post_type' => $post_type]) as $grupo) {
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
    $cache[$k] = $encontrado;
    return $encontrado;
}

function tt_seminarios_comprobar_destino() {
    if (!post_type_exists('seminario')) {
        return 'No existe el tipo de contenido «seminario». No se guardó nada.';
    }
    foreach (tt_seminarios_campos() as $nombre) {
        if (!tt_acf_campo_en_tipo($nombre, 'seminario')) {
            return 'No encuentro la casilla «' . $nombre . '» del tipo «seminario»: ¿existe el grupo «TT — Seminario — Ficha» con ubicación en ese tipo? No se guardó nada.';
        }
    }
    return '';
}

// Texto guardado (con etiquetas o sin ellas) → líneas de texto plano, una por renglón.
function tt_html_a_lineas($html) {
    $t = (string) $html;
    $t = str_replace(["\r\n", "\r"], "\n", $t);
    $t = preg_replace('#<br\s*/?>#i', "\n", $t);
    $t = preg_replace('#</p\s*>#i', "\n", $t);
    $t = strip_tags($t);
    $t = html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $t = str_replace("\xC2\xA0", ' ', $t);
    $lineas = [];
    foreach (explode("\n", $t) as $l) {
        $l = trim($l);
        if ($l !== '') $lineas[] = $l;
    }
    return implode("\n", $lineas);
}

// ¿Lleva etiquetas aparte de párrafos y saltos de línea (negrita, enlaces, listas…)?
function tt_html_tiene_formato($html) {
    return (bool) preg_match('#<(?!/?(?:p|br)\b)[a-z][^>]*>#i', (string) $html);
}

// Líneas que llegan de la app → texto para guardar: sin etiquetas, sin renglones vacíos.
function tt_lineas_a_texto($texto) {
    $t = str_replace(["\r\n", "\r"], "\n", (string) $texto);
    $lineas = [];
    foreach (explode("\n", $t) as $l) {
        $l = trim(sanitize_text_field($l));
        if ($l !== '') $lineas[] = $l;
    }
    return implode("\n", $lineas);
}

function tt_seminarios_item($post) {
    $id = $post->ID;
    $f  = get_field('sem_fechas', $id, false);        // sin formatear: lo guardado
    $d  = get_field('sem_descripcion', $id, false);
    return [
        'id'                   => $id,
        'titulo'               => (string) get_the_title($id),
        'fechas'               => tt_html_a_lineas($f),
        'fechas_tiene_formato' => tt_html_tiene_formato($f),
        'descripcion'          => tt_html_a_lineas($d),
    ];
}

/* ---------- GET /seminarios ---------- */
function tt_seminarios_listar($request) {
    $posts = get_posts([
        'post_type'      => 'seminario',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
    ]);
    $resultado = [];
    foreach ($posts as $post) $resultado[] = tt_seminarios_item($post);
    return new WP_REST_Response($resultado, 200);
}

/* ---------- PUT /seminarios/{id} ----------
   Cuerpo: { fechas?, descripcion?, confirmar_formato? }. Solo se toca lo que llega.
   409 {error, codigo:"formato"} si las fechas actuales llevan formato y no llega
   confirmar_formato:true. */
function tt_seminarios_editar($request) {
    $id   = (int) $request['id'];
    $post = get_post($id);
    if (!$post || $post->post_type !== 'seminario') {
        return new WP_REST_Response(['error' => 'Seminario no encontrado'], 404);
    }

    $body = $request->get_json_params();
    if (!is_array($body)) $body = [];

    $cambios = [];
    if (array_key_exists('fechas', $body)) {
        $t = tt_dgh_texto($body['fechas']);
        if ($t === null) return new WP_REST_Response(['error' => 'Las fechas no son válidas.'], 400);
        $t = tt_lineas_a_texto($t);
        if (strlen($t) > 3000) return new WP_REST_Response(['error' => 'Las fechas son demasiado largas (máximo 3000 caracteres).'], 400);
        $cambios['sem_fechas'] = $t;
    }
    if (array_key_exists('descripcion', $body)) {
        $t = tt_dgh_texto($body['descripcion']);
        if ($t === null) return new WP_REST_Response(['error' => 'La descripción no es válida.'], 400);
        $t = tt_lineas_a_texto($t);
        if (strlen($t) > 2000) return new WP_REST_Response(['error' => 'La descripción es demasiado larga (máximo 2000 caracteres).'], 400);
        $cambios['sem_descripcion'] = $t;
    }
    if (!$cambios) {
        return new WP_REST_Response(['error' => 'No hay nada que guardar.'], 400);
    }

    $fallo = tt_seminarios_comprobar_destino();
    if ($fallo !== '') return new WP_REST_Response(['error' => $fallo], 500);

    // Las fechas actuales llevan formato que se perdería: hay que confirmarlo
    if (isset($cambios['sem_fechas']) && empty($body['confirmar_formato'])) {
        if (tt_html_tiene_formato(get_field('sem_fechas', $id, false))) {
            return new WP_REST_Response([
                'error'  => 'Estas fechas llevan formato (negrita, enlaces…) que se perdería al guardar desde la app.',
                'codigo' => 'formato',
            ], 409);
        }
    }

    foreach ($cambios as $nombre => $valor) {
        $campo = tt_acf_campo_en_tipo($nombre, 'seminario');
        update_field($campo['key'], $valor, $id);   // por clave: Avada Dynamic Content lo ve
    }

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true, 'item' => tt_seminarios_item(get_post($id))], 200);
}


/* ============================================================
   10. FUNCIONES — Eventos (The Events Calendar · tipo `tribe_events`)
   ------------------------------------------------------------
   Qué edita la app: título, imagen destacada (= imagen de fondo), tipo (+ tipo
   libre), horario (+ horario libre), inicio y fin (día y hora) y categorías.
   Todo lo demás del evento (recinto, organizador, web, coste…) no se toca al
   editar; al crear se aplican tt_eventos_fijos().
   Fechas: 'AAAA-MM-DD HH:MM' en la zona TT_EVENTOS_ZONA (Madrid).
   ============================================================ */

function tt_eventos_taxonomia() { return 'tribe_events_cat'; }

// ¿Está la API (ORM) del plugin?
function tt_eventos_orm_disponible() {
    return function_exists('tribe_events');
}

// Valores fijos al CREAR un evento (los de las capturas: mapa y enlace al mapa
// activados; recinto, organizador, web y coste vacíos). Si algún día hay un
// recinto u organizador fijo, se añade aquí ('venue' => ID).
function tt_eventos_fijos() {
    return [
        'show_map'      => true,
        'show_map_link' => true,
    ];
}

// Casillas ACF del grupo «TT — Evento — Ficha»: rol => etiquetas admitidas.
// Se localizan por la ETIQUETA (sin distinguir mayúsculas). Si alguna no se
// encuentra, tt_eventos_nombres_forzados() permite fijar el NOMBRE a mano:
//   ['tipo' => 'nombre_de_la_casilla', …]
function tt_eventos_roles() {
    return [
        'tipo'          => ['tipo'],
        'tipo_libre'    => ['tipo libre'],
        'horario'       => ['horario'],
        'horario_libre' => ['horario libre'],
    ];
}
function tt_eventos_nombres_forzados() {
    return [];
}

// rol => definición de la casilla ACF (o null)
function tt_eventos_campos_acf() {
    static $c = null;
    if ($c !== null) return $c;
    $c = ['tipo' => null, 'tipo_libre' => null, 'horario' => null, 'horario_libre' => null];
    $todos = [];
    if (function_exists('acf_get_field_groups') && function_exists('acf_get_fields')) {
        foreach (acf_get_field_groups(['post_type' => 'tribe_events']) as $grupo) {
            $campos = acf_get_fields($grupo['key']);
            if (!is_array($campos)) continue;
            foreach ($campos as $campo) $todos[] = $campo;
        }
    }
    $forzados = tt_eventos_nombres_forzados();
    foreach (tt_eventos_roles() as $rol => $etiquetas) {
        foreach ($todos as $campo) {
            $nombre   = isset($campo['name']) ? (string) $campo['name'] : '';
            $etiqueta = isset($campo['label']) ? strtolower(trim((string) $campo['label'])) : '';
            if (isset($forzados[$rol])) {
                if ($nombre === $forzados[$rol]) { $c[$rol] = $campo; break; }
            } elseif ($etiqueta !== '' && in_array($etiqueta, $etiquetas, true)) {
                $c[$rol] = $campo;
                break;
            }
        }
    }
    return $c;
}

// Opciones de un desplegable de ACF: [['valor'=>..., 'etiqueta'=>...], …]
function tt_eventos_opciones_campo($campo) {
    $res = [];
    if (is_array($campo) && !empty($campo['choices']) && is_array($campo['choices'])) {
        foreach ($campo['choices'] as $valor => $etiqueta) {
            $res[] = ['valor' => (string) $valor, 'etiqueta' => (string) $etiqueta];
        }
    }
    return $res;
}

// Antes de escribir nada: '' si todo está o el mensaje de error (para un 500).
function tt_eventos_comprobar_destino() {
    if (!tt_eventos_orm_disponible()) {
        return 'No encuentro la API de The Events Calendar (¿está activo el plugin?). No se guardó nada.';
    }
    if (!post_type_exists('tribe_events')) {
        return 'No existe el tipo de contenido de eventos. No se guardó nada.';
    }
    $campos = tt_eventos_campos_acf();
    $faltan = [];
    foreach ($campos as $rol => $campo) if (!$campo) $faltan[] = $rol;
    if ($faltan) {
        return 'No encuentro en el grupo ACF de los eventos la(s) casilla(s): ' . implode(', ', $faltan) . '. No se guardó nada.';
    }
    return '';
}

function tt_eventos_error($mensaje, $estado = 400) {
    return new WP_REST_Response(['error' => $mensaje], $estado);
}

function tt_eventos_ahora() {
    $dt = new DateTime('now', new DateTimeZone(TT_EVENTOS_ZONA));
    return $dt->format('Y-m-d H:i:s');
}

// 'AAAA-MM-DD HH:MM' → 'AAAA-MM-DD HH:MM:00', o false si no es una fecha y hora reales
function tt_eventos_fecha_hora($txt) {
    $txt = trim((string) $txt);
    if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $txt)) return false;
    $dt  = DateTime::createFromFormat('!Y-m-d H:i', $txt);
    $err = DateTime::getLastErrors();
    if (!$dt || ($err && ($err['warning_count'] || $err['error_count'])) || $dt->format('Y-m-d H:i') !== $txt) return false;
    $anio = (int) $dt->format('Y');
    if ($anio < 2000 || $anio > 2100) return false;
    return $txt . ':00';
}

// Valor guardado de un Select de ACF → texto
function tt_eventos_valor_select($v) {
    if (is_array($v)) $v = isset($v['value']) ? $v['value'] : (reset($v) ?: '');
    return is_scalar($v) ? (string) $v : '';
}

// ¿Ha terminado ya el evento? (fin anterior a ahora, en hora de Madrid)
function tt_eventos_ha_terminado($id) {
    $fin = (string) get_post_meta($id, '_EventEndDate', true);
    return ($fin !== '' && $fin < tt_eventos_ahora());
}

function tt_eventos_item($post) {
    $id     = $post->ID;
    $campos = tt_eventos_campos_acf();
    $leer   = function ($rol) use ($campos, $id) {
        return isset($campos[$rol]) ? tt_eventos_valor_select(get_field($campos[$rol]['name'], $id, false)) : '';
    };
    $ini = (string) get_post_meta($id, '_EventStartDate', true);
    $fin = (string) get_post_meta($id, '_EventEndDate', true);
    $img = (int) get_post_thumbnail_id($id);
    $cats = wp_get_object_terms($id, tt_eventos_taxonomia(), ['fields' => 'ids']);
    return [
        'id'            => $id,
        'titulo'        => (string) get_the_title($id),
        'inicio'        => substr($ini, 0, 16),
        'fin'           => substr($fin, 0, 16),
        'pasado'        => ($fin !== '' && $fin < tt_eventos_ahora()),
        'estado'        => (string) $post->post_status,
        'imagen'        => $img ? (string) wp_get_attachment_url($img) : '',
        'tipo'          => $leer('tipo'),
        'tipo_libre'    => $leer('tipo_libre'),
        'horario'       => $leer('horario'),
        'horario_libre' => $leer('horario_libre'),
        'categorias'    => is_array($cats) ? array_map('intval', $cats) : [],
    ];
}

/* ---------- GET /eventos/opciones ---------- */
function tt_eventos_opciones($request) {
    $campos = tt_eventos_campos_acf();
    $cats   = [];
    if (taxonomy_exists(tt_eventos_taxonomia())) {
        $terms = get_terms(['taxonomy' => tt_eventos_taxonomia(), 'hide_empty' => false]);
        if (is_array($terms)) foreach ($terms as $t) $cats[] = ['id' => (int) $t->term_id, 'nombre' => (string) $t->name, 'slug' => (string) $t->slug];
    }
    return new WP_REST_Response([
        'tipo'       => tt_eventos_opciones_campo($campos['tipo']),
        'horario'    => tt_eventos_opciones_campo($campos['horario']),
        'categorias' => $cats,
        'zona'       => TT_EVENTOS_ZONA,
    ], 200);
}

/* ---------- GET /eventos/diagnostico — no escribe nada ---------- */
function tt_eventos_diagnostico($request) {
    $campos = tt_eventos_campos_acf();
    $versiones = [];
    if (class_exists('Tribe__Events__Main') && defined('Tribe__Events__Main::VERSION')) $versiones['tec'] = Tribe__Events__Main::VERSION;
    $dest = tt_eventos_comprobar_destino();
    $n = 0;
    $conteo = wp_count_posts('tribe_events');
    if (is_object($conteo) && isset($conteo->publish)) $n = (int) $conteo->publish;
    $nombres = [];
    foreach ($campos as $rol => $c) $nombres[$rol] = $c ? (string) $c['name'] : null;
    return new WP_REST_Response([
        'listo'            => ($dest === ''),
        'mensaje'          => $dest,
        'version_tec'      => isset($versiones['tec']) ? $versiones['tec'] : null,
        'orm'              => tt_eventos_orm_disponible(),
        'tipo_existe'      => (bool) post_type_exists('tribe_events'),
        'taxonomia_existe' => (bool) taxonomy_exists(tt_eventos_taxonomia()),
        'casillas'         => $nombres,
        'eventos_publicados' => $n,
        'zona'             => TT_EVENTOS_ZONA,
    ], 200);
}

/* ---------- GET /eventos?ambito=proximos|pasados|todos ---------- */
function tt_eventos_listar($request) {
    $ambito = (string) $request->get_param('ambito');
    if (!in_array($ambito, ['proximos', 'pasados', 'todos'], true)) $ambito = 'proximos';
    $args = [
        'post_type'      => 'tribe_events',
        'post_status'    => ['publish', 'draft'],
        'posts_per_page' => 200,
        'meta_key'       => '_EventStartDate',
        'orderby'        => 'meta_value',
        'order'          => ($ambito === 'pasados') ? 'DESC' : 'ASC',
    ];
    if ($ambito !== 'todos') {
        $args['meta_query'] = [[
            'key'     => '_EventEndDate',
            'value'   => tt_eventos_ahora(),
            'compare' => ($ambito === 'pasados') ? '<' : '>=',
            'type'    => 'DATETIME',
        ]];
    }
    $posts = get_posts($args);
    $res = [];
    foreach ($posts as $post) $res[] = tt_eventos_item($post);
    return new WP_REST_Response($res, 200);
}

// Valida y limpia el cuerpo de POST/PUT. $actual = ficha del evento al editar (para
// completar inicio/fin si solo llega uno). Devuelve el array limpio o un 400.
function tt_eventos_validar($body, $creando, $actual = null) {
    $campos = tt_eventos_campos_acf();
    $l = [];

    if (array_key_exists('titulo', $body) || $creando) {
        $t = tt_dgh_texto($body['titulo'] ?? '');
        $t = ($t === null) ? '' : sanitize_text_field($t);
        if ($t === '') return tt_eventos_error('Falta el título del evento.');
        if (strlen($t) > 200) return tt_eventos_error('El título es demasiado largo (máximo 200 caracteres).');
        $l['titulo'] = $t;
    }

    // Fechas: formato estricto; el fin no puede ser anterior al inicio
    $ini_txt = array_key_exists('inicio', $body) ? tt_dgh_texto($body['inicio']) : ($actual['inicio'] ?? null);
    $fin_txt = array_key_exists('fin', $body)    ? tt_dgh_texto($body['fin'])    : ($actual['fin'] ?? null);
    if ($creando || array_key_exists('inicio', $body) || array_key_exists('fin', $body)) {
        $ini = tt_eventos_fecha_hora($ini_txt);
        $fin = tt_eventos_fecha_hora($fin_txt);
        if ($ini === false) return tt_eventos_error('La fecha de inicio no es válida: usa AAAA-MM-DD HH:MM.');
        if ($fin === false) return tt_eventos_error('La fecha de fin no es válida: usa AAAA-MM-DD HH:MM.');
        if ($fin < $ini)    return tt_eventos_error('El fin no puede ser anterior al inicio.');
        $l['inicio'] = $ini;
        $l['fin']    = $fin;
    }

    // Visible en la web (publish) u oculto (draft)
    if (array_key_exists('estado', $body)) {
        $t = tt_dgh_texto($body['estado']);
        if ($t === null || !in_array(trim($t), ['publish', 'draft'], true)) {
            return tt_eventos_error('Estado no válido: «publish» (visible) o «draft» (oculto).');
        }
        $l['estado'] = trim($t);
    }

    // Imagen destacada: con valor = se pone, vacía = se quita, ausente = no se toca
    if (array_key_exists('imagen', $body)) {
        $t = tt_dgh_texto($body['imagen']);
        if ($t === null) return tt_eventos_error('La imagen no es válida.');
        $t = trim($t);
        if ($t === '') {
            $l['imagen'] = '';
        } else {
            $id_i = tt_media_id($t);
            if (!$id_i || !wp_attachment_is_image($id_i)) return tt_eventos_error('La imagen no es válida: tiene que ser una imagen de la Biblioteca.');
            $l['imagen'] = $id_i;
        }
    }

    // Tipo y horario (+ su casilla libre): excluyentes
    foreach (['tipo', 'horario'] as $rol) {
        $libre = $rol . '_libre';
        $envio_sel   = array_key_exists($rol, $body);
        $envio_libre = array_key_exists($libre, $body);
        $sel = '';
        $lib = '';
        if ($envio_sel) {
            $t = tt_dgh_texto($body[$rol]);
            if ($t === null) return tt_eventos_error('El valor de «' . $rol . '» no es válido.');
            $sel = trim($t);
            if ($sel !== '') {
                $validos = array_column(tt_eventos_opciones_campo($campos[$rol]), 'valor');
                if (!in_array($sel, $validos, true)) return tt_eventos_error('El valor de «' . $rol . '» no está entre las opciones.');
            }
        }
        if ($envio_libre) {
            $t = tt_dgh_texto($body[$libre]);
            if ($t === null) return tt_eventos_error('El valor de «' . $libre . '» no es válido.');
            $lib = sanitize_text_field($t);
            if (strlen($lib) > 120) return tt_eventos_error('El texto libre es demasiado largo (máximo 120 caracteres).');
        }
        if ($sel !== '' && $lib !== '') {
            return tt_eventos_error('Elige una opción de la lista o escribe una libre, no las dos.');
        }
        // Lo que llega RELLENO vacía a su pareja; vaciar uno solo no toca al otro
        if ($envio_sel && $envio_libre) {
            $l[$rol]   = $sel;
            $l[$libre] = $lib;
        } elseif ($envio_sel) {
            $l[$rol] = $sel;
            if ($sel !== '') $l[$libre] = '';
        } elseif ($envio_libre) {
            $l[$libre] = $lib;
            if ($lib !== '') $l[$rol] = '';
        }
    }

    // Categorías: lista de números de términos que existen
    if (array_key_exists('categorias', $body)) {
        if (!is_array($body['categorias'])) return tt_eventos_error('Las categorías no son válidas.');
        $ids = [];
        foreach ($body['categorias'] as $x) {
            $n = is_scalar($x) ? (int) $x : 0;
            if ($n <= 0 || !get_term($n, tt_eventos_taxonomia()) || is_wp_error(get_term($n, tt_eventos_taxonomia()))) {
                return tt_eventos_error('Alguna categoría no existe.');
            }
            $ids[] = $n;
        }
        $l['categorias'] = array_values(array_unique($ids));
    }
    return $l;
}

// Escribe en el evento lo que no hace la API del plugin: categorías, casillas ACF e imagen
function tt_eventos_guardar_extras($id, $l, $imagen_vieja = null) {
    if (array_key_exists('categorias', $l)) {
        wp_set_object_terms($id, $l['categorias'], tt_eventos_taxonomia());
    }
    $campos = tt_eventos_campos_acf();
    foreach (['tipo', 'tipo_libre', 'horario', 'horario_libre'] as $rol) {
        if (array_key_exists($rol, $l)) update_field($campos[$rol]['key'], $l[$rol], $id);
    }
    if (array_key_exists('imagen', $l)) {
        if ($l['imagen'] === '') delete_post_thumbnail($id);
        else set_post_thumbnail($id, (int) $l['imagen']);
        tt_media_reemplazo($imagen_vieja, $l['imagen'], 'evento:imagen', 'permanente');
    }
}

/* ---------- POST /eventos ---------- */
function tt_eventos_crear($request) {
    $body = $request->get_json_params();
    if (!is_array($body)) $body = [];

    $fallo = tt_eventos_comprobar_destino();
    if ($fallo !== '') return tt_eventos_error($fallo, 500);

    $l = tt_eventos_validar($body, true);
    if ($l instanceof WP_REST_Response) return $l;

    $args = array_merge([
        'title'      => $l['titulo'],
        'status'     => isset($l['estado']) ? $l['estado'] : 'publish',
        'start_date' => $l['inicio'],
        'end_date'   => $l['fin'],
        'timezone'   => TT_EVENTOS_ZONA,
    ], tt_eventos_fijos());

    try {
        $creado = tribe_events()->set_args($args)->create();
    } catch (\Throwable $e) {
        error_log('TT eventos: ' . $e->getMessage());
        return tt_eventos_error('No se pudo crear el evento.', 500);
    }
    $id = is_object($creado) ? (int) ($creado->ID ?? 0) : (int) $creado;
    if ($id <= 0) return tt_eventos_error('No se pudo crear el evento.', 500);

    tt_eventos_guardar_extras($id, $l, null);
    tt_novedades_purgar_cache();
    return new WP_REST_Response(['id' => $id], 200);
}

/* ---------- PUT /eventos/{id} — solo se toca lo que llega ---------- */
function tt_eventos_editar($request) {
    $id   = (int) $request['id'];
    $post = get_post($id);
    if (!$post || $post->post_type !== 'tribe_events') {
        return tt_eventos_error('Evento no encontrado', 404);
    }
    $body = $request->get_json_params();
    if (!is_array($body)) $body = [];

    $fallo = tt_eventos_comprobar_destino();
    if ($fallo !== '') return tt_eventos_error($fallo, 500);

    $actual = tt_eventos_item($post);
    $l = tt_eventos_validar($body, false, $actual);
    if ($l instanceof WP_REST_Response) return $l;
    if (!$l) return tt_eventos_error('No hay nada que guardar.');

    // Lo que hace la API del plugin: título y fechas
    $set = [];
    if (isset($l['titulo'])) $set['title'] = $l['titulo'];
    if (isset($l['inicio'])) { $set['start_date'] = $l['inicio']; $set['end_date'] = $l['fin']; $set['timezone'] = TT_EVENTOS_ZONA; }
    if ($set) {
        try {
            $repo = tribe_events()->where('id', $id);
            foreach ($set as $k => $v) $repo = $repo->set($k, $v);
            $ok = $repo->save();
        } catch (\Throwable $e) {
            error_log('TT eventos: ' . $e->getMessage());
            return tt_eventos_error('No se pudo guardar el evento.', 500);
        }
        if (!$ok) return tt_eventos_error('No se pudo guardar el evento.', 500);
    }

    if (isset($l['estado']) && $l['estado'] !== $post->post_status) {
        wp_update_post(['ID' => $id, 'post_status' => $l['estado']]);
    }

    $imagen_vieja = array_key_exists('imagen', $l) ? get_post_thumbnail_id($id) : null;
    tt_eventos_guardar_extras($id, $l, $imagen_vieja);
    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true, 'item' => tt_eventos_item(get_post($id))], 200);
}

/* ---------- DELETE /eventos/{id} — a la PAPELERA (reversible) ---------- */
function tt_eventos_borrar($request) {
    $id   = (int) $request['id'];
    $post = get_post($id);
    if (!$post || $post->post_type !== 'tribe_events') {
        return tt_eventos_error('Evento no encontrado', 404);
    }
    if (!wp_trash_post($id)) return tt_eventos_error('No se pudo enviar el evento a la papelera.', 500);
    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true], 200);
}

/* ---------- POST /eventos/papelera {ids} — manda a la papelera los YA TERMINADOS ---------- */
function tt_eventos_papelera_lote($request) {
    $body = $request->get_json_params();
    if (!is_array($body) || !isset($body['ids']) || !is_array($body['ids'])) {
        return tt_eventos_error('Falta la lista de eventos.');
    }
    $movidos = [];
    $omitidos = [];
    foreach ($body['ids'] as $x) {
        $id = is_scalar($x) ? (int) $x : 0;
        $post = $id ? get_post($id) : null;
        if (!$post || $post->post_type !== 'tribe_events' || !tt_eventos_ha_terminado($id)) { $omitidos[] = $id; continue; }
        if (wp_trash_post($id)) $movidos[] = $id; else $omitidos[] = $id;
    }
    if ($movidos) tt_novedades_purgar_cache();
    return new WP_REST_Response(['movidos' => $movidos, 'omitidos' => $omitidos], 200);
}


/* ============================================================
   11. FUNCIONES — Papa León (tipo `hombres_de_dios`, casillas hdd_apartado_*)
   ------------------------------------------------------------
   La app edita, en UNA entrada (la de Papa León), los dos «apartados»
   (imagen, título, fecha y enlace de cada uno) y la «Intención del mes»
   (imagen, texto y vídeo de YouTube). No crea ni borra entradas y no toca
   ninguna otra casilla de la ficha.
   v2-18 (30 diciembre 2026): sale el texto de los apartados, entra la fecha
   y se añade la intención.
   La entrada se localiza en tiempo de ejecución (su ID cambia entre Local y
   producción): por TT_PAPA_SLUG si está definida o, si no, la única entrada de
   `hombres_de_dios` cuyo título contiene «León».
   ============================================================ */

if (!defined('TT_PAPA_SLUG')) define('TT_PAPA_SLUG', '');

// NOMBRE TÉCNICO de las tres casillas de «Intención del mes», copiado tal cual
// de ACF (columna «Nombre»). Si se renombran en ACF, hay que cambiarlos aquí.
if (!defined('TT_PAPA_INT_IMAGEN')) define('TT_PAPA_INT_IMAGEN', 'hdd_apartado_imagen_intenciones');
if (!defined('TT_PAPA_INT_TEXTO'))  define('TT_PAPA_INT_TEXTO', 'hdd_apartado_texto_intenciones');
if (!defined('TT_PAPA_INT_VIDEO'))  define('TT_PAPA_INT_VIDEO', 'hdd_apartado_urlvideo_intenciones');

add_action('rest_api_init', function () {
    register_rest_route('tiritaito/v1', '/papa', [
        'methods'             => 'GET',
        'callback'            => 'tt_papa_leer',
        'permission_callback' => 'tt_verificar_token',
    ]);
    register_rest_route('tiritaito/v1', '/papa', [
        'methods'             => 'PUT',
        'callback'            => 'tt_papa_guardar',
        'permission_callback' => 'tt_verificar_token',
    ]);
});

// clave de la app => nombre de la casilla ACF
function tt_papa_mapa() {
    $mapa = [
        'imagen'   => 'hdd_apartado_imagen',
        'titulo'   => 'hdd_apartado_titulo',
        'fecha'    => 'hdd_apartado_fecha',
        'enlace'   => 'hdd_apartado_enlace',
        'imagen_2' => 'hdd_apartado_imagen_2',
        'titulo_2' => 'hdd_apartado_titulo_2',
        'fecha_2'  => 'hdd_apartado_fecha_2',
        'enlace_2' => 'hdd_apartado_enlace_2',
    ];
    $intencion = [
        'intencion_imagen' => TT_PAPA_INT_IMAGEN,
        'intencion_texto'  => TT_PAPA_INT_TEXTO,
        'intencion_video'  => TT_PAPA_INT_VIDEO,
    ];
    foreach ($intencion as $clave => $nombre) {
        if (trim($nombre) !== '') $mapa[$clave] = trim($nombre);
    }
    return $mapa;
}

// ¿Es la dirección de un vídeo de YouTube?
function tt_papa_es_youtube($url) {
    $p = wp_parse_url($url);
    if (empty($p['host']) || empty($p['scheme'])) return false;
    if (!in_array(strtolower($p['scheme']), ['http', 'https'], true)) return false;
    $host = preg_replace('/^(www\.|m\.)/', '', strtolower($p['host']));
    $ruta = isset($p['path']) ? $p['path'] : '';
    if ($host === 'youtu.be') return (bool) preg_match('#^/[A-Za-z0-9_-]{11}/?$#', $ruta);
    if ($host !== 'youtube.com') return false;
    if (preg_match('#^/(shorts|live|embed)/[A-Za-z0-9_-]{11}/?$#', $ruta)) return true;
    if ($ruta !== '/watch') return false;
    parse_str(isset($p['query']) ? $p['query'] : '', $q);
    return isset($q['v']) && is_string($q['v']) && preg_match('/^[A-Za-z0-9_-]{11}$/', $q['v']);
}

// ID de la entrada de Papa León, o 0 si no hay una única candidata
function tt_papa_entrada() {
    if (!post_type_exists('hombres_de_dios')) return 0;

    if (TT_PAPA_SLUG !== '') {
        $ids = get_posts([
            'post_type'   => 'hombres_de_dios',
            'name'        => TT_PAPA_SLUG,
            'post_status' => ['publish', 'draft', 'private'],
            'numberposts' => 1,
            'fields'      => 'ids',
        ]);
        return $ids ? (int) $ids[0] : 0;
    }

    $ids = get_posts([
        'post_type'   => 'hombres_de_dios',
        'post_status' => ['publish', 'draft', 'private'],
        'numberposts' => -1,
        'fields'      => 'ids',
    ]);
    $coinciden = [];
    foreach ($ids as $id) {
        $t = strtolower(remove_accents((string) get_the_title($id)));
        if (strpos($t, 'leon') !== false) $coinciden[] = (int) $id;
    }
    return (count($coinciden) === 1) ? $coinciden[0] : 0;
}

// '' si todo está; si no, el mensaje de error (para un 500). Rellena $id.
function tt_papa_comprobar_destino(&$id) {
    $id = tt_papa_entrada();
    if (!$id) {
        return 'No encuentro la entrada de Papa León en «hombres_de_dios» (o hay más de una con «León» en el título). Define TT_PAPA_SLUG en el snippet. No se guardó nada.';
    }
    foreach (tt_papa_mapa() as $nombre) {
        if (!tt_acf_campo_en_tipo($nombre, 'hombres_de_dios')) {
            return 'No encuentro la casilla «' . $nombre . '» del tipo «hombres_de_dios»: ¿está el grupo asignado a ese tipo? No se guardó nada.';
        }
    }
    return '';
}

function tt_papa_item($id) {
    $r = ['id' => (int) $id, 'entrada' => (string) get_the_title($id)];
    foreach (tt_papa_mapa() as $clave => $nombre) {
        $v = get_field($nombre, $id, false); // lo guardado, sin formatear
        if (strpos($clave, 'imagen') !== false) {
            $r[$clave] = tt_media_url($v);
        } else {
            $r[$clave] = is_scalar($v) ? (string) $v : '';
        }
    }
    return $r;
}

/* ---------- GET /papa ---------- */
function tt_papa_leer($request) {
    $id = 0;
    $fallo = tt_papa_comprobar_destino($id);
    if ($fallo !== '') return new WP_REST_Response(['error' => $fallo], 500);
    return new WP_REST_Response(tt_papa_item($id), 200);
}

/* ---------- PUT /papa — solo se toca lo que llega ----------
   Cuerpo: cualquiera de imagen, titulo, fecha, enlace, imagen_2, titulo_2,
   fecha_2, enlace_2, intencion_imagen, intencion_texto, intencion_video.
   Vacío = se quita; ausente = no se toca. */
function tt_papa_guardar($request) {
    $body = $request->get_json_params();
    if (!is_array($body)) $body = [];

    $id = 0;
    $fallo = tt_papa_comprobar_destino($id);
    if ($fallo !== '') return new WP_REST_Response(['error' => $fallo], 500);

    // Validar TODO antes de escribir nada
    $cambios = [];
    foreach (tt_papa_mapa() as $clave => $nombre) {
        if (!array_key_exists($clave, $body)) continue;
        $t = tt_dgh_texto($body[$clave]);
        if ($t === null) return new WP_REST_Response(['error' => 'El valor de «' . $clave . '» no es válido.'], 400);

        if (strpos($clave, 'imagen') !== false) {
            $t = trim($t);
            if ($t === '') { $cambios[$clave] = ''; continue; }
            $id_i = tt_media_id($t);
            if (!$id_i || !wp_attachment_is_image($id_i)) {
                return new WP_REST_Response(['error' => 'La imagen no es válida: tiene que ser una imagen de la Biblioteca.'], 400);
            }
            // Campo Imagen de ACF: se guarda el número; campo de texto o URL: la dirección
            $campo = tt_acf_campo_en_tipo($nombre, 'hombres_de_dios');
            $cambios[$clave] = ($campo['type'] === 'image') ? $id_i : tt_media_url($id_i);
        } elseif (strpos($clave, 'titulo') === 0) {
            $t = sanitize_text_field($t);
            if (mb_strlen($t) > 200) return new WP_REST_Response(['error' => 'El título es demasiado largo (máximo 200 caracteres).'], 400);
            $cambios[$clave] = $t;
        } elseif (strpos($clave, 'fecha') === 0) {
            $t = sanitize_text_field($t);
            if (mb_strlen($t) > 100) return new WP_REST_Response(['error' => 'La fecha es demasiado larga (máximo 100 caracteres).'], 400);
            $cambios[$clave] = $t;
        } elseif ($clave === 'intencion_texto') {
            $t = sanitize_textarea_field($t);
            if (mb_strlen($t) > 3000) return new WP_REST_Response(['error' => 'El texto es demasiado largo (máximo 3000 caracteres).'], 400);
            $cambios[$clave] = $t;
        } elseif ($clave === 'intencion_video') {
            $t = trim($t);
            if ($t !== '') {
                $t = esc_url_raw($t, ['http', 'https']);
                if (!tt_papa_es_youtube($t)) return new WP_REST_Response(['error' => 'El vídeo no es válido: pega el enlace de un vídeo de YouTube.'], 400);
            }
            $cambios[$clave] = $t;
        } else { // enlace
            $t = trim($t);
            if ($t !== '') {
                $u = esc_url_raw($t, ['http', 'https']);
                if ($u === '' || !filter_var($u, FILTER_VALIDATE_URL)) {
                    return new WP_REST_Response(['error' => 'El enlace no es válido: tiene que empezar por http:// o https://.'], 400);
                }
                $t = $u;
            }
            $cambios[$clave] = $t;
        }
    }
    if (!$cambios) return new WP_REST_Response(['error' => 'No hay nada que guardar.'], 400);

    $mapa = tt_papa_mapa();
    foreach ($cambios as $clave => $valor) {
        $nombre = $mapa[$clave];
        $campo  = tt_acf_campo_en_tipo($nombre, 'hombres_de_dios');
        $viejo  = (strpos($clave, 'imagen') !== false) ? get_field($nombre, $id, false) : null;
        update_field($campo['key'], $valor, $id); // por clave: Avada lo ve
        if (strpos($clave, 'imagen') !== false) {
            tt_media_reemplazo($viejo, $valor, 'papa:' . $nombre, 'permanente');
        }
    }

    tt_novedades_purgar_cache();
    return new WP_REST_Response(['ok' => true, 'item' => tt_papa_item($id)], 200);
}
