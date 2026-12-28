/**
 * TT — Aviso «Nuevo episodio / Nueva canción» · v1.0 · 28 diciembre 2026
 *
 * QUÉ HACE: solo DECIDE qué es nuevo y lo apunta en la casilla `nuevo_destacado` de cada página.
 * Avada lo pinta. No toca los importadores ni escribe en episodios o canciones (solo una marca privada).
 *
 * CASILLAS (grupo ACF «TT — Nuevo»):
 *   nuevo_muestra   (Selección: nada | episodio | cancion)
 *   nuevo_dias      (Número; vacío = 14)
 *   nuevo_canal     (Objeto de entrada, opcional; vacío = esta misma página)
 *   nuevo_destacado (Relación; la rellena este snippet)
 *
 * REGLA: se muestra lo más reciente durante N días desde que la web lo destaca por primera vez,
 * siempre que su publicación (Spotify/YouTube) no tenga más de N + 3 días.
 *
 * INSTALAR: Code Snippets · tipo PHP · «Run snippet everywhere» · pegar SIN <?php.
 * Estado y botón: Herramientas → «Aviso nuevo episodio y canción».
 */
if ( ! function_exists( 'tt_nuevo_actualizar' ) ) {

function tt_nuevo_campos() {
	$m = array();
	if ( function_exists( 'acf_get_field_groups' ) && function_exists( 'acf_get_fields' ) ) {
		foreach ( (array) acf_get_field_groups() as $g ) {
			foreach ( (array) acf_get_fields( $g ) as $f ) {
				if ( isset( $f['name'] ) && 0 === strpos( $f['name'], 'nuevo_' ) ) {
					$m[ $f['name'] ] = $f;
				}
			}
		}
	}
	return $m;
}

/** Páginas o entradas que tienen guardada la casilla `nuevo_muestra`. */
function tt_nuevo_paginas() {
	$tipos = array_values( array_diff(
		get_post_types( array( 'show_ui' => true ), 'names' ),
		array( 'attachment', 'episodio', 'temporada', 'cancion' )
	) );
	return get_posts( array(
		'post_type'      => $tipos,
		'post_status'    => array( 'publish', 'private', 'draft' ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => array( array( 'key' => 'nuevo_muestra', 'compare' => 'EXISTS' ) ),
	) );
}

/** El episodio (de un canal) o la canción publicados más recientemente. 0 si no hay. */
function tt_nuevo_candidato( $tipo, $canal ) {
	$args = array(
		'post_type'      => $tipo,
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( 'episodio' === $tipo ) {
		$args['meta_query'] = array( array( 'key' => '_tt_pod_canal', 'value' => (string) $canal ) );
	}
	$ids = get_posts( $args );
	return $ids ? (int) $ids[0] : 0;
}

function tt_nuevo_vigente( $id, $dias, $guardar ) {
	$ahora = time();
	$pub   = (int) get_post_time( 'U', true, $id );
	if ( ! $pub || $ahora - $pub > ( $dias + 3 ) * DAY_IN_SECONDS ) {
		return false;
	}
	$desde = (int) get_post_meta( $id, '_tt_nuevo_desde', true );
	if ( ! $desde ) {
		$desde = $ahora;
		if ( $guardar ) {
			update_post_meta( $id, '_tt_nuevo_desde', $desde );
		}
	}
	return $ahora - $desde < $dias * DAY_IN_SECONDS;
}

function tt_nuevo_actualizar() {
	$campos  = tt_nuevo_campos();
	$informe = array();
	if ( ! function_exists( 'update_field' ) || empty( $campos['nuevo_destacado']['key'] ) ) {
		return $informe;
	}
	$cambios = false;
	foreach ( tt_nuevo_paginas() as $pid ) {
		$tipo  = (string) get_post_meta( $pid, 'nuevo_muestra', true );
		$dias  = (int) get_post_meta( $pid, 'nuevo_dias', true );
		$dias  = $dias > 0 ? $dias : 14;
		$canal = (int) get_post_meta( $pid, 'nuevo_canal', true );
		$canal = $canal ? $canal : (int) $pid;
		$nuevo = array();
		if ( 'episodio' === $tipo || 'cancion' === $tipo ) {
			$c = tt_nuevo_candidato( $tipo, $canal );
			// La marca de fecha solo se guarda desde páginas publicadas (una prueba privada no gasta plazo).
			if ( $c && tt_nuevo_vigente( $c, $dias, 'publish' === get_post_status( $pid ) ) ) {
				$nuevo = array( $c );
			}
		}
		$actual = array_values( array_filter( array_map( 'intval', (array) get_post_meta( $pid, 'nuevo_destacado', true ) ) ) );
		if ( $actual !== $nuevo ) {
			update_field( $campos['nuevo_destacado']['key'], $nuevo, $pid );
			$cambios = true;
		}
		$informe[ $pid ] = array( 'tipo' => $tipo, 'dias' => $dias, 'destacado' => $nuevo ? $nuevo[0] : 0 );
	}
	if ( $cambios ) {
		do_action( 'litespeed_purge_all' );
	}
	return $informe;
}

/* Cuándo se ejecuta: cada hora, justo después de los importadores y al guardar una página en wp-admin. */
function tt_nuevo_programar() {
	if ( ! wp_next_scheduled( 'tt_nuevo_tick' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'tt_nuevo_tick' );
	}
}
if ( did_action( 'init' ) ) {
	tt_nuevo_programar();
} else {
	add_action( 'init', 'tt_nuevo_programar' );
}
foreach ( array( 'tt_nuevo_tick', 'tt_pod_sync_diaria', 'tt_pod_sync_continuar', 'tt_vid_sync_diaria', 'tt_vid_sync_continuar' ) as $tt_nuevo_gancho ) {
	add_action( $tt_nuevo_gancho, 'tt_nuevo_actualizar', 20, 0 );
}
add_action( 'acf/save_post', function ( $post_id ) {
	if ( is_numeric( $post_id ) && metadata_exists( 'post', (int) $post_id, 'nuevo_muestra' ) ) {
		tt_nuevo_actualizar();
	}
}, 20 );

/* Pantalla de estado. */
add_action( 'admin_menu', function () {
	add_management_page( 'Aviso nuevo episodio y canción', 'Aviso nuevo episodio y canción', 'manage_options', 'tt-nuevo', 'tt_nuevo_pantalla' );
} );

function tt_nuevo_pantalla() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Aviso nuevo episodio y canción</h1>';
	$campos = tt_nuevo_campos();
	$tipos  = array( 'nuevo_muestra' => 'select', 'nuevo_dias' => 'number', 'nuevo_canal' => 'post_object', 'nuevo_destacado' => 'relationship' );
	echo '<ul>';
	foreach ( $tipos as $nombre => $tipo ) {
		$bien = isset( $campos[ $nombre ] ) && $campos[ $nombre ]['type'] === $tipo;
		echo '<li>' . ( $bien ? '✅ ' : '❌ ' ) . esc_html( $nombre . ' (' . $tipo . ')' ) . '</li>';
	}
	echo '</ul>';
	if ( isset( $_POST['tt_nuevo_ahora'] ) && check_admin_referer( 'tt_nuevo' ) ) {
		$informe = tt_nuevo_actualizar();
		echo '<table class="widefat striped"><thead><tr><th>Página</th><th>Muestra</th><th>Días</th><th>Destacado</th></tr></thead><tbody>';
		foreach ( $informe as $pid => $f ) {
			echo '<tr><td>' . esc_html( get_the_title( $pid ) ) . '</td><td>' . esc_html( $f['tipo'] ) . '</td><td>' . (int) $f['dias']
				. '</td><td>' . esc_html( $f['destacado'] ? get_the_title( $f['destacado'] ) : '— nada —' ) . '</td></tr>';
		}
		echo '</tbody></table>';
		if ( ! $informe ) {
			echo '<p>Ninguna página tiene guardada la casilla <code>nuevo_muestra</code>, o falta <code>nuevo_destacado</code>.</p>';
		}
	}
	echo '<form method="post">';
	wp_nonce_field( 'tt_nuevo' );
	submit_button( 'Actualizar ahora', 'primary', 'tt_nuevo_ahora' );
	echo '</form></div>';
}

} // fin
