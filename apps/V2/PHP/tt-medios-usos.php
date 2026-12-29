/**
 * TT Biblioteca — ¿Dónde se usa cada archivo? · v1.1 · 29 diciembre 2026
 * v1.1: se protege también el logo del reproductor y cualquier archivo cuyo nombre empiece por «logo».
 *
 * QUÉ HACE: para cada archivo de la Biblioteca de Medios dice si se usa y dónde.
 *   Solo LEE: no escribe ni borra nada. Única excepción de comportamiento:
 *   impide borrar desde la app los archivos protegidos (logos y letra).
 * DÓNDE SE VE: Herramientas → «Biblioteca — Dónde se usa» (solo administradores).
 * PARA LA APP: GET /tiritaito/v1/usos  ·  GET /tiritaito/v1/usos/{id}  (con X-TT-Token).
 * INSTALAR (Code Snippets): tipo PHP · «Run snippet everywhere» · pegar SIN <?php.
 * VOLVER ATRÁS: desactivar este snippet.
 *
 * NO PUEDE VER: enlaces puestos fuera de la web (WhatsApp, otras webs) ni direcciones
 * que un script compone al vuelo. Por eso se dice «no se ha encontrado ningún uso».
 */
if ( ! function_exists( 'tt_usos_calcular' ) ) {

/** Archivos que nunca se borran desde la app: ruta dentro de uploads => qué es. */
function tt_usos_protegidos() {
	return apply_filters( 'tt_usos_protegidos', array(
		'2026/12/IMAGE-2026-06-19-10-47-20_resultado.webp' => 'Logo (app Creators)',
		'2026/12/Logoreproductor.webp'                     => 'Logo del reproductor',
		'2026/07/YeahPapa-Yeah-Papa-2.woff2'               => 'Letra Yeah Papa (app Creators)',
	) );
}

/** Motivo por el que un archivo está protegido, o '' si no lo está. Un logo nuevo basta con llamarlo «logo…». */
function tt_usos_motivo_proteccion( $ruta ) {
	$lista = tt_usos_protegidos();
	if ( isset( $lista[ $ruta ] ) ) {
		return $lista[ $ruta ];
	}
	return 0 === stripos( wp_basename( $ruta ), 'logo' ) ? 'Logo' : '';
}

/** Consulta que NO se calla los errores: un fallo nunca puede parecer «sin uso». */
function tt_usos_q( $sql ) {
	global $wpdb;
	$r = $wpdb->get_results( $sql );
	if ( '' !== $wpdb->last_error ) {
		throw new RuntimeException( $wpdb->last_error );
	}
	return $r;
}

/** Direcciones de uploads que aparecen en un texto, incluidas las de los Code Blocks de Avada. */
function tt_usos_rutas_en_texto( $t ) {
	$t = (string) $t;
	if ( false !== strpos( $t, '[fusion_' ) ) {
		preg_match_all( '#\[fusion_(?:code|syntax_highlighter)\b[^\]]*+\]\s*+([A-Za-z0-9+/=]++)\s*+\[/fusion_#', $t, $m );
		if ( PREG_NO_ERROR !== preg_last_error() ) {
			throw new RuntimeException( 'No se pudo leer un Code Block.' );
		}
		foreach ( $m[1] as $codificado ) {
			$claro = base64_decode( $codificado, true );
			if ( false !== $claro ) {
				$t .= "\n" . $claro;
			}
		}
	}
	$t = str_replace( '\\/', '/', $t );
	if ( false === strpos( $t, 'uploads/' ) ) {
		return array();
	}
	preg_match_all( '#uploads/([^"\'\s<>()\[\]{}?\#|,;:&\\\\]++)#', $t, $m );
	if ( PREG_NO_ERROR !== preg_last_error() ) {
		throw new RuntimeException( 'No se pudo leer un texto largo.' );
	}
	return array_unique( array_map( function ( $r ) {
		return rawurldecode( rtrim( $r, '.' ) );
	}, $m[1] ) );
}

function tt_usos_tipo_campo( $clave ) {
	static $cache = array();
	if ( ! isset( $cache[ $clave ] ) ) {
		$f = function_exists( 'acf_get_field' ) ? acf_get_field( $clave ) : false;
		$cache[ $clave ] = $f ? array( 'tipo' => $f['type'], 'etiqueta' => $f['label'] ) : array( 'tipo' => '', 'etiqueta' => '' );
	}
	return $cache[ $clave ];
}

/** Devuelve array( id del archivo => array( clave => referencia ) ). Una sola pasada por toda la web. */
function tt_usos_calcular() {
	global $wpdb;

	// 1) Todos los nombres con los que puede aparecer cada archivo (original y tamaños).
	$datos = array();
	foreach ( tt_usos_q( "SELECT p.ID, m.meta_key, m.meta_value FROM {$wpdb->posts} p
		JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key IN ('_wp_attached_file','_wp_attachment_metadata','_wp_attachment_backup_sizes')
		WHERE p.post_type = 'attachment'" ) as $f ) {
		$datos[ (int) $f->ID ][ $f->meta_key ] = maybe_unserialize( $f->meta_value );
	}
	$mapa = array();
	$ids  = array();
	foreach ( $datos as $id => $d ) {
		$ids[ $id ] = true;
		if ( empty( $d['_wp_attached_file'] ) ) {
			continue;
		}
		$ruta = $d['_wp_attached_file'];
		$dir  = '.' === dirname( $ruta ) ? '' : dirname( $ruta ) . '/';
		$meta = isset( $d['_wp_attachment_metadata'] ) && is_array( $d['_wp_attachment_metadata'] ) ? $d['_wp_attachment_metadata'] : array();
		$mapa[ $ruta ][ $id ] = true;
		if ( ! empty( $meta['original_image'] ) ) {
			$mapa[ $dir . $meta['original_image'] ][ $id ] = true;
		}
		$tamanos = isset( $meta['sizes'] ) ? (array) $meta['sizes'] : array();
		if ( isset( $d['_wp_attachment_backup_sizes'] ) && is_array( $d['_wp_attachment_backup_sizes'] ) ) {
			$tamanos = array_merge( $tamanos, array_values( $d['_wp_attachment_backup_sizes'] ) );
		}
		foreach ( $tamanos as $s ) {
			if ( ! empty( $s['file'] ) ) {
				$mapa[ $dir . $s['file'] ][ $id ] = true;
			}
		}
	}

	$usos = array();
	$anota  = function ( $id, $ref ) use ( &$usos, $ids ) {
		$id = (int) $id;
		if ( isset( $ids[ $id ] ) ) {
			$usos[ $id ][ implode( '|', $ref ) ] = $ref;
		}
	};
	$txt = function ( $texto, $ref ) use ( $mapa, $anota ) {
		foreach ( tt_usos_rutas_en_texto( $texto ) as $ruta ) {
			if ( ! isset( $mapa[ $ruta ] ) ) { // tamaño que ya no figura en la ficha del archivo
				$ruta = preg_replace( '/(-\d+x\d+|-scaled)(\.[A-Za-z0-9]+)$/', '$2', $ruta );
			}
			if ( isset( $mapa[ $ruta ] ) ) {
				foreach ( $mapa[ $ruta ] as $id => $x ) {
					$anota( $id, $ref );
				}
			}
		}
	};
	// Casillas ACF que guardan el número del archivo en vez de la dirección.
	$acf = function ( $valor, $campo, $ref ) use ( $anota ) {
		if ( ! $campo || ! in_array( tt_usos_tipo_campo( $campo )['tipo'], array( 'image', 'file', 'gallery', 'post_object', 'relationship' ), true ) ) {
			return;
		}
		if ( is_serialized( $valor ) ) {
			$valor = unserialize( $valor, array( 'allowed_classes' => false ) );
		}
		foreach ( (array) $valor as $v ) {
			if ( is_numeric( $v ) ) {
				$anota( $v, $ref );
			}
		}
	};
	$fuera = "('attachment','revision')"; // las revisiones son copias antiguas: no cuentan como uso

	// 2) Contenido de páginas, entradas, fichas, diseños de Avada, ventanas emergentes…
	$ultimo = 0;
	do {
		$filas = tt_usos_q( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts}
			WHERE ID > {$ultimo} AND post_type NOT IN {$fuera} AND post_status <> 'auto-draft' ORDER BY ID LIMIT 200" );
		foreach ( $filas as $f ) {
			$ultimo = (int) $f->ID;
			$ref    = array( 'post', $ultimo, '', '' );
			$t      = $f->post_content . "\n" . $f->post_excerpt;
			$txt( $t, $ref );
			preg_match_all( '#image_id="(\d+)#', $t, $m );
			foreach ( $m[1] as $v ) {
				$anota( $v, $ref );
			}
			preg_match_all( '#\[(?:gallery|playlist)\b[^\]]*?\bids="([\d,\s]+)"#', $t, $m );
			foreach ( $m[1] as $lista ) {
				foreach ( explode( ',', $lista ) as $v ) {
					$anota( trim( $v ), $ref );
				}
			}
		}
	} while ( $filas );

	// 3) Casillas, imagen destacada y opciones de página.
	// Primero se anota qué casillas son de ACF (sin cruzar la tabla consigo misma, que puede ser muy lento).
	$campos = array();
	foreach ( tt_usos_q( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE 'field\\_%'" ) as $f ) {
		$campos[ (int) $f->post_id ][ substr( $f->meta_key, 1 ) ] = $f->meta_value;
	}
	$ultimo = 0;
	do {
		$filas = tt_usos_q( "SELECT m.meta_id, m.post_id, m.meta_key, m.meta_value
			FROM {$wpdb->postmeta} m
			JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_type NOT IN {$fuera} AND p.post_status <> 'auto-draft'
			WHERE m.meta_id > {$ultimo} ORDER BY m.meta_id LIMIT 2000" );
		foreach ( $filas as $f ) {
			$ultimo = (int) $f->meta_id;
			$campo  = isset( $campos[ (int) $f->post_id ][ $f->meta_key ] ) ? $campos[ (int) $f->post_id ][ $f->meta_key ] : '';
			$ref    = array( 'post', (int) $f->post_id, $f->meta_key, $campo );
			$txt( $f->meta_value, $ref );
			if ( '_thumbnail_id' === $f->meta_key ) {
				$anota( $f->meta_value, $ref );
			}
			$acf( $f->meta_value, $campo, $ref );
		}
	} while ( $filas );

	// 4) Páginas de opciones (Conecta) y ajustes generales (Avada, icono, widgets…).
	foreach ( tt_usos_q( "SELECT o.option_name, o.option_value, r.option_value AS campo FROM {$wpdb->options} o
		LEFT JOIN {$wpdb->options} r ON r.option_name = CONCAT('_', o.option_name) AND r.option_value LIKE 'field\\_%'
		WHERE o.option_name NOT LIKE '\\_transient%' AND o.option_name NOT LIKE '\\_site\\_transient%'
		AND o.option_name NOT IN ('cron','tt_limpieza_log')" ) as $f ) {
		$ref = array( 'option', 0, $f->option_name, (string) $f->campo );
		$txt( $f->option_value, $ref );
		if ( 'site_icon' === $f->option_name ) {
			$anota( $f->option_value, $ref );
		}
		$acf( $f->option_value, $f->campo, $ref );
	}

	// 5) Categorías.
	foreach ( tt_usos_q( "SELECT m.term_id, m.meta_key, m.meta_value, r.meta_value AS campo FROM {$wpdb->termmeta} m
		LEFT JOIN {$wpdb->termmeta} r ON r.term_id = m.term_id AND r.meta_key = CONCAT('_', m.meta_key) AND r.meta_value LIKE 'field\\_%'" ) as $f ) {
		$ref = array( 'term', (int) $f->term_id, $f->meta_key, (string) $f->campo );
		$txt( $f->meta_value, $ref );
		$acf( $f->meta_value, $f->campo, $ref );
	}
	foreach ( tt_usos_q( "SELECT term_id, description FROM {$wpdb->term_taxonomy} WHERE description <> ''" ) as $f ) {
		$txt( $f->description, array( 'term', (int) $f->term_id, 'description', '' ) );
	}

	// 6) Code Snippets (activos o no).
	$tabla = $wpdb->prefix . 'snippets';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $tabla ) ) ) ) {
		foreach ( tt_usos_q( "SELECT name, code, active FROM {$tabla}" ) as $f ) {
			$txt( $f->code, array( 'snippet', (int) $f->active, $f->name, '' ) );
		}
	}

	// 7) Protegidos.
	foreach ( $datos as $id => $d ) {
		$que = empty( $d['_wp_attached_file'] ) ? '' : tt_usos_motivo_proteccion( $d['_wp_attached_file'] );
		if ( '' !== $que ) {
			$anota( $id, array( 'app', 0, $que, '' ) );
		}
	}
	return $usos;
}

/** Convierte una referencia en una frase para un editor, con enlace a la web si lo hay. */
function tt_usos_frase( $ref ) {
	list( $clase, $n, $clave, $campo ) = $ref;
	$conecta = home_url( '/conecta-cada-dia/' );
	$r       = function ( $e, $url = null ) {
		return array( 'etiqueta' => html_entity_decode( $e, ENT_QUOTES, 'UTF-8' ), 'enlace' => $url );
	};

	if ( 'app' === $clase ) {
		return $r( $clave );
	}
	if ( 'snippet' === $clase ) {
		return $r( 'Código (Code Snippets): ' . $clave . ( 1 === $n ? '' : ' (desactivado)' ) );
	}
	if ( 'term' === $clase ) {
		$t = get_term( $n );
		return $r( 'Categoría: ' . ( $t && ! is_wp_error( $t ) ? $t->name : $n ) );
	}
	if ( 'option' === $clase ) {
		$conocidas = array(
			'options_homilia_audio'   => 'Conecta > Homilía (audio)',
			'options_lenguas_url'     => 'Conecta > Lenguas de hoy',
			'options_imagen_cabecera' => 'Conecta > Foto de la cabecera',
			'options_imagen_misa'     => 'Conecta > Foto de Misa',
			'options_imagen_brisa'    => 'Conecta > Foto de la Hora de la brisa',
			'options_imagen_virgen'   => 'Conecta > Foto del Mensaje de la Virgen',
		);
		if ( isset( $conocidas[ $clave ] ) ) {
			return $r( $conocidas[ $clave ], $conecta );
		}
		if ( 'site_icon' === $clave ) {
			return $r( 'Icono de la web' );
		}
		if ( 'fusion_options' === $clave ) {
			return $r( 'Ajustes generales de Avada' );
		}
		return $r( $campo ? 'Página de opciones > ' . tt_usos_tipo_campo( $campo )['etiqueta'] : 'Ajustes de la web (' . $clave . ')' );
	}

	$p = get_post( $n );
	if ( ! $p ) {
		return $r( 'Contenido ' . $n );
	}
	if ( 'cd_homilia_audio' === $clave ) {
		return $r( 'Conecta > Homilía (copia en la página)', $conecta );
	}
	if ( 'dgh_imagen' === $clave ) {
		return $r( 'Inicio > Dios te habla', home_url( '/' ) );
	}
	$nombres = array(
		'novedad_hero'      => 'Novedad',
		'tribe_events'      => 'Evento',
		'page'              => 'Página',
		'post'              => 'Entrada',
		'episodio'          => 'Episodio',
		'temporada'         => 'Temporada',
		'hombres_de_dios'   => 'Santo',
		'seminario'         => 'Seminario',
		'fusion_tb_section' => 'Diseño de Avada',
		'fusion_element'    => 'Elemento global de Avada',
		'awb_off_canvas'    => 'Ventana emergente',
		'custom_css'        => 'CSS de la web',
		'nav_menu_item'     => 'Menú',
	);
	$obj  = get_post_type_object( $p->post_type );
	$tipo = isset( $nombres[ $p->post_type ] ) ? $nombres[ $p->post_type ] : ( $obj ? $obj->labels->singular_name : $p->post_type );
	$e    = $tipo . ': ' . ( '' !== $p->post_title ? $p->post_title : '(sin título)' );
	if ( (int) get_option( 'page_on_front' ) === (int) $p->ID ) {
		$e = 'Página de inicio';
	}

	if ( 'hdd_apartado_imagen' === $clave ) {
		$e .= ' > Apartado 1';
	} elseif ( 'hdd_apartado_imagen_2' === $clave ) {
		$e .= ' > Apartado 2';
	} elseif ( 'nvh_imagen_url' === $clave ) {
		$e .= ' > imagen de fondo';
	} elseif ( '_thumbnail_id' === $clave ) {
		$e .= ' > imagen destacada';
	} elseif ( '' === $clave ) {
		$e .= ' > en el contenido';
	} elseif ( $campo && '' !== tt_usos_tipo_campo( $campo )['etiqueta'] ) {
		$e .= ' > ' . tt_usos_tipo_campo( $campo )['etiqueta'];
	} else {
		$e .= ' > en sus ajustes';
	}

	$estados = array( 'draft' => ' (oculto)', 'pending' => ' (oculto)', 'private' => ' (oculto)', 'trash' => ' (en la papelera)', 'future' => ' (programado)' );
	$url     = null;
	if ( isset( $estados[ $p->post_status ] ) ) {
		$e .= $estados[ $p->post_status ];
	} elseif ( 'novedad_hero' === $p->post_type ) {
		$url = home_url( '/' );
	} elseif ( is_post_type_viewable( $p->post_type ) ) {
		$url = get_permalink( $p );
	}
	return $r( $e, $url );
}

/** Ficha de un archivo, con el mismo formato que GET /medios más «usos». */
function tt_usos_ficha( $id, $refs ) {
	// Primero Conecta y ajustes; los episodios (pueden ser cientos con la misma carátula), al final.
	$peso = function ( $ref ) {
		if ( 'post' !== $ref[0] ) {
			return 0;
		}
		return in_array( get_post_type( $ref[1] ), array( 'episodio', 'temporada' ), true ) ? 2 : 1;
	};
	$refs = array_values( $refs );
	usort( $refs, function ( $a, $b ) use ( $peso ) {
		return $peso( $a ) <=> $peso( $b );
	} );
	$frases    = array();
	$protegido = false;
	foreach ( $refs as $ref ) {
		$protegido = $protegido || 'app' === $ref[0];
	}
	foreach ( array_slice( $refs, 0, 6 ) as $ref ) {
		$f                        = tt_usos_frase( $ref );
		$frases[ $f['etiqueta'] ] = $f;
	}
	$meta = wp_get_attachment_metadata( $id );
	return array(
		'id'            => $id,
		'title'         => array( 'rendered' => get_the_title( $id ) ),
		'media_type'    => explode( '/', (string) get_post_mime_type( $id ) )[0],
		'source_url'    => wp_get_attachment_url( $id ),
		'date'          => get_post_field( 'post_date', $id ),
		'media_details' => array( 'sizes' => isset( $meta['sizes']['thumbnail'] ) ? array( 'thumbnail' => array( 'source_url' => wp_get_attachment_image_url( $id, 'thumbnail' ) ) ) : array() ),
		'usos'          => array_values( $frases ),
		'total_usos'    => count( $refs ),
		'protegido'     => $protegido,
	);
}

function tt_usos_todos_los_ids() {
	return array_map( 'intval', get_posts( array(
		'post_type' => 'attachment', 'post_status' => 'any', 'posts_per_page' => -1,
		'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids',
	) ) );
}

/* ---------- Para la app ---------- */

function tt_usos_permiso( $request ) {
	if ( ! function_exists( 'tt_verificar_token' ) ) {
		return new WP_Error( 'tt_sin_permiso', 'El endpoint central no está activo.', array( 'status' => 503 ) );
	}
	return tt_verificar_token( $request );
}

function tt_usos_rest( $request ) {
	$id = (int) $request['id'];
	if ( $id && 'attachment' !== get_post_type( $id ) ) {
		return new WP_REST_Response( array( 'error' => 'Archivo no encontrado' ), 404 );
	}
	try {
		@set_time_limit( 60 );
		$usos = tt_usos_calcular();
		if ( $id ) {
			$datos = tt_usos_ficha( $id, isset( $usos[ $id ] ) ? $usos[ $id ] : array() );
		} else {
			$todos = tt_usos_todos_los_ids();
			_prime_post_caches( $todos, false, true );
			$datos = array( 'archivos' => array() );
			foreach ( $todos as $i ) {
				$datos['archivos'][] = tt_usos_ficha( $i, isset( $usos[ $i ] ) ? $usos[ $i ] : array() );
			}
		}
		$datos['calculado'] = wp_date( 'c' );
		$respuesta          = new WP_REST_Response( $datos, 200 );
	} catch ( \Throwable $e ) {
		error_log( 'tt-medios-usos: ' . $e->getMessage() );
		$respuesta = new WP_REST_Response( array( 'error' => 'No se ha podido comprobar dónde se usa. Avisa al equipo técnico.' ), 500 );
	}
	$respuesta->header( 'Cache-Control', 'no-store' );
	return $respuesta;
}

add_action( 'rest_api_init', function () {
	foreach ( array( '/usos', '/usos/(?P<id>\d+)' ) as $ruta ) {
		register_rest_route( 'tiritaito/v1', $ruta, array(
			'methods' => 'GET', 'callback' => 'tt_usos_rest', 'permission_callback' => 'tt_usos_permiso',
		) );
	}
} );

// Los protegidos no se borran desde la app. Se ejecuta DESPUÉS de comprobar la clave.
add_filter( 'rest_dispatch_request', function ( $resultado, $request ) {
	if ( null === $resultado && 'DELETE' === $request->get_method()
		&& preg_match( '#^/tiritaito/v1/medio/(\d+)$#', $request->get_route(), $m ) ) {
		$ruta = (string) get_post_meta( (int) $m[1], '_wp_attached_file', true );
		if ( '' !== tt_usos_motivo_proteccion( $ruta ) ) {
			return new WP_REST_Response( array( 'error' => 'Este archivo está protegido y no se puede borrar desde la app.' ), 403 );
		}
	}
	return $resultado;
}, 10, 2 );

/* ---------- Pantalla en el escritorio ---------- */

add_action( 'admin_menu', function () {
	add_management_page( 'Biblioteca — Dónde se usa', 'Biblioteca — Dónde se usa', 'manage_options', 'tt-medios-usos', 'tt_usos_pagina' );
} );

function tt_usos_pagina() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	@set_time_limit( 60 );
	echo '<div class="wrap"><h1>Biblioteca — Dónde se usa</h1>';
	$t0 = microtime( true );
	try {
		$usos = tt_usos_calcular();
	} catch ( \Throwable $e ) {
		echo '<div class="notice notice-error"><p>No se ha podido comprobar: ' . esc_html( $e->getMessage() ) . '</p></div></div>';
		return;
	}
	$segundos = microtime( true ) - $t0;
	$todos    = tt_usos_todos_los_ids();
	_prime_post_caches( $todos, false, true );
	$sin  = array_filter( $todos, function ( $id ) use ( $usos ) {
		return empty( $usos[ $id ] );
	} );
	$solo = isset( $_GET['solo'] ) && 'sin_uso' === sanitize_key( wp_unslash( $_GET['solo'] ) );
	$base = admin_url( 'tools.php?page=tt-medios-usos' );

	printf( '<p>%d archivos · %d sin ningún uso encontrado · calculado en %s s.</p>', count( $todos ), count( $sin ), esc_html( number_format_i18n( $segundos, 2 ) ) );
	echo '<p><a class="button' . ( $solo ? '' : ' button-primary' ) . '" href="' . esc_url( $base ) . '">Todos</a> ';
	echo '<a class="button' . ( $solo ? ' button-primary' : '' ) . '" href="' . esc_url( $base . '&solo=sin_uso' ) . '">Sin uso encontrado</a></p>';
	foreach ( tt_usos_protegidos() as $ruta => $que ) {
		if ( ! get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'fields' => 'ids', 'meta_key' => '_wp_attached_file', 'meta_value' => $ruta ) ) ) {
			echo '<p>⚠️ Protegido que no está en la Biblioteca: ' . esc_html( $que . ' (' . $ruta . ')' ) . '</p>';
		}
	}

	echo '<table class="widefat striped"><thead><tr><th>Archivo</th><th>Dónde se usa</th></tr></thead><tbody>';
	foreach ( $solo ? $sin : $todos as $id ) {
		$f = tt_usos_ficha( $id, isset( $usos[ $id ] ) ? $usos[ $id ] : array() );
		echo '<tr><td style="width:40%">' . wp_get_attachment_image( $id, array( 60, 60 ), true, array( 'style' => 'float:left;margin-right:10px;object-fit:cover' ) );
		echo '<a href="' . esc_url( $f['source_url'] ) . '" target="_blank" rel="noopener">' . esc_html( wp_basename( (string) get_attached_file( $id ) ) ) . '</a><br><small>' . esc_html( mysql2date( 'd/m/Y', $f['date'] ) ) . '</small></td><td>';
		if ( ! $f['usos'] ) {
			echo '<em>No se ha encontrado ningún uso</em>';
		}
		foreach ( $f['usos'] as $u ) {
			echo $u['enlace']
				? '<a href="' . esc_url( $u['enlace'] ) . '" target="_blank" rel="noopener">' . esc_html( $u['etiqueta'] ) . '</a><br>'
				: esc_html( $u['etiqueta'] ) . '<br>';
		}
		if ( $f['total_usos'] > 6 ) {
			echo '<small>… y ' . (int) ( $f['total_usos'] - 6 ) . ' usos más</small>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

} // fin del bloque tt_usos_calcular
