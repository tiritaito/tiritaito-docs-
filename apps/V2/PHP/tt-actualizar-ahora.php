/**
 * TT — Actualizar ahora · v1.0 · 23 diciembre 2026
 *
 * QUÉ HACE
 *   Deja que la app Creators lance los importadores sin esperar a la tarea programada.
 *   GET  /tiritaito/v1/actualizar         → lista de pasos
 *   POST /tiritaito/v1/actualizar {paso}  → ejecuta UN paso (así ninguna petición se alarga demasiado)
 *   Pasos: «podcast:ID» (un canal) · «videos:AREA» · «visitas» · «finalizar» (purga la caché).
 *
 * NECESITA
 *   Endpoint central de la app activo (de él toma la clave y el límite de intentos).
 *   Importadores de podcast y de vídeos, y el de visitas: si falta alguno, se omiten sus pasos.
 *
 * REGLAS
 *   No modifica ningún importador. Nunca fuerza el freno de retiradas.
 *
 * INSTALAR (Code Snippets): tipo PHP · «Run snippet everywhere» · pegar SIN la etiqueta <?php.
 * VOLVER ATRÁS: desactivar este snippet.
 */
if ( ! function_exists( 'tt_act_permiso' ) ) {

/**
 * Usa el mismo permiso que GET /tiritaito/v1/medios (clave, límite por IP y PUK).
 * Si ese permiso no se encuentra, o deja pasar una petición SIN clave, se cierra la puerta.
 */
function tt_act_permiso( $req ) {
	$cerrado = new WP_Error( 'tt_sin_permiso', 'No se pudo comprobar la clave. Avisa al equipo técnico.', array( 'status' => 503 ) );
	$rutas   = rest_get_server()->get_routes();
	if ( empty( $rutas['/tiritaito/v1/medios'] ) ) {
		return $cerrado;
	}
	foreach ( $rutas['/tiritaito/v1/medios'] as $h ) {
		if ( empty( $h['methods']['GET'] ) || empty( $h['permission_callback'] ) || ! is_callable( $h['permission_callback'] ) ) {
			continue;
		}
		$sin_clave = new WP_REST_Request( 'GET', '/tiritaito/v1/medios' );
		if ( true === call_user_func( $h['permission_callback'], $sin_clave ) ) {
			return $cerrado;
		}
		return call_user_func( $h['permission_callback'], $req );
	}
	return $cerrado;
}

function tt_act_pasos() {
	$pasos = array();
	$faltan = array();

	if ( function_exists( 'tt_pod_sync_todo' ) && function_exists( 'tt_pod_descubrir_canales' ) ) {
		foreach ( tt_pod_descubrir_canales() as $c ) {
			$pasos[] = array( 'paso' => 'podcast:' . (int) $c['id'], 'grupo' => 'podcast', 'nombre' => tt_act_texto( $c['titulo'] ) );
		}
	} else {
		$faltan[] = 'podcast';
	}

	if ( function_exists( 'tt_vid_sync_todo' ) && function_exists( 'tt_vid_filas_activas' ) ) {
		$areas = array();
		foreach ( tt_vid_filas_activas() as $f ) {
			if ( '' !== $f['area'] ) {
				$areas[ $f['area'] ] = true;
			}
		}
		foreach ( array_keys( $areas ) as $a ) {
			$pasos[] = array( 'paso' => 'videos:' . $a, 'grupo' => 'videos', 'nombre' => tt_act_nombre_area( $a ) );
		}
		if ( function_exists( 'tt_vistas_actualizar' ) && isset( $areas['musica'] ) ) {
			$pasos[] = array( 'paso' => 'visitas', 'grupo' => 'videos', 'nombre' => 'Canciones más escuchadas' );
		}
	} else {
		$faltan[] = 'videos';
	}

	return array( 'pasos' => $pasos, 'faltan' => $faltan );
}

function tt_act_texto( $t ) {
	return html_entity_decode( wp_strip_all_tags( (string) $t ), ENT_QUOTES, 'UTF-8' );
}

function tt_act_nombre_area( $a ) {
	$n = array( 'musica' => 'Música', 'viacrucis' => 'Vía Crucis', 'seminarios' => 'Vídeos de seminarios', 'lenguas' => 'Lenguas' );
	return isset( $n[ $a ] ) ? $n[ $a ] : ucfirst( $a );
}

function tt_act_resultado( $paso, $estado, $extra = array() ) {
	return array_merge( array(
		'paso' => $paso, 'estado' => $estado, 'creados' => 0, 'actualizados' => 0, 'retirados' => 0, 'mensaje' => '',
	), $extra );
}

function tt_act_podcast( $paso, $id ) {
	$r = tt_pod_sync_todo( 'app', $id );
	$mensaje = (string) $r['mensaje'];
	foreach ( $r['canales'] as $c ) {
		if ( '' !== $c['mensaje'] ) {
			$mensaje = $c['mensaje'];
		}
	}
	return tt_act_resultado( $paso, $r['estado'], array(
		'creados' => (int) $r['creados'], 'actualizados' => (int) $r['actualizados'], 'mensaje' => $mensaje,
	) );
}

function tt_act_videos( $paso, $area ) {
	$r = tt_vid_sync_todo( 'app', array( 'solo_area' => $area ) ); // nunca «forzar_area»
	$estado   = $r['estado'];
	$mensajes = array();
	if ( '' !== (string) $r['mensaje'] ) {
		$mensajes[] = $r['mensaje'];
	}
	if ( isset( $r['areas'][ $area ] ) ) {
		$a = $r['areas'][ $area ];
		foreach ( $a['filas'] as $f ) {
			if ( empty( $f['ok'] ) && '' !== $f['mensaje'] ) {
				$mensajes[] = $f['nombre'] . ': ' . $f['mensaje'];
			}
		}
		if ( ! empty( $a['freno'] ) ) {
			$estado     = 'frenado';
			$mensajes[] = 'El importador ha frenado: iba a retirar ' . (int) $a['freno']['cantidad'] . ' de '
				. (int) $a['freno']['total'] . ' fichas. No se ha retirado ninguna. Avisa al equipo técnico.';
		}
	}
	return tt_act_resultado( $paso, $estado, array(
		'creados' => (int) $r['creadas'], 'actualizados' => (int) $r['actualizadas'],
		'retirados' => (int) $r['retiradas'], 'mensaje' => implode( ' ', array_unique( $mensajes ) ),
	) );
}

function tt_act_ejecutar( $req ) {
	$paso = sanitize_text_field( (string) $req->get_param( 'paso' ) );
	try {
		if ( 'finalizar' === $paso ) {
			do_action( 'litespeed_purge_all' );
			return tt_act_responder( tt_act_resultado( $paso, 'ok' ) );
		}
		$validos = wp_list_pluck( tt_act_pasos()['pasos'], 'paso' );
		if ( ! in_array( $paso, $validos, true ) ) {
			return new WP_Error( 'tt_paso', 'Paso no válido. Vuelve a abrir la app e inténtalo.', array( 'status' => 400 ) );
		}
		if ( 'visitas' === $paso ) {
			$msg = tt_vistas_actualizar();
			$log = get_option( 'tt_vistas_log' );
			return tt_act_responder( tt_act_resultado( $paso, ! empty( $log['ok'] ) ? 'ok' : 'error', array( 'mensaje' => (string) $msg ) ) );
		}
		list( $grupo, $que ) = explode( ':', $paso, 2 );
		return tt_act_responder( 'podcast' === $grupo ? tt_act_podcast( $paso, (int) $que ) : tt_act_videos( $paso, $que ) );
	} catch ( \Throwable $e ) {
		return tt_act_responder( tt_act_resultado( $paso, 'error', array( 'mensaje' => 'Fallo inesperado: ' . $e->getMessage() ) ) );
	}
}

function tt_act_responder( $datos ) {
	$r = new WP_REST_Response( $datos, 200 );
	$r->header( 'Cache-Control', 'no-store' );
	return $r;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'tiritaito/v1', '/actualizar', array(
		array(
			'methods'             => 'GET',
			'callback'            => function () { return tt_act_responder( tt_act_pasos() ); },
			'permission_callback' => 'tt_act_permiso',
		),
		array(
			'methods'             => 'POST',
			'callback'            => 'tt_act_ejecutar',
			'permission_callback' => 'tt_act_permiso',
		),
	) );
} );

} // fin del bloque tt_act_permiso
