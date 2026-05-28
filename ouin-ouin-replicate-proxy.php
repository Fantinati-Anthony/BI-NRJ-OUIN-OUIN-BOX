<?php
/**
 * =====================================================================
 *  🍌 OUIN-OUIN BOX — Proxy Replicate (snippet PHP COMPANION)
 *  ---------------------------------------------------------------
 *  Ce snippet, LUI, commence bien par <?php.
 *  Colle-le dans un snippet de type PHP :
 *    • "Code Snippets"  -> type "Function (PHP)" / "Run everywhere"
 *    • "WPCode"         -> type "PHP Snippet"
 *    • ou dans functions.php d'un thème enfant / un mini-plugin.
 *
 *  Il garde ta clé Replicate côté SERVEUR (jamais dans la page) et
 *  expose 2 routes que le widget front-end appelle :
 *    POST /wp-json/oob/v1/generate   (envoi du fichier + lancement)
 *    GET  /wp-json/oob/v1/status?id= (suivi jusqu'au résultat)
 *
 *  >>> METS TA CLÉ ICI (ou, mieux, dans wp-config.php) :
 *      define('OOB_REPLICATE_TOKEN', 'r8_xxxxxxxxxxxxxxxxx');
 * =====================================================================
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Version du modèle zsxkib/realistic-voice-cloning (chanson -> cover Minion).
if ( ! defined( 'OOB_REPLICATE_VERSION' ) ) {
	define( 'OOB_REPLICATE_VERSION', '0a9c7c558af4c0f20667c1bd1260ce32a2879944a0b9e44e1398660c077b1550' );
}

/** Récupère le token : constante (recommandé) puis option WP en repli. */
function oob_get_token() {
	if ( defined( 'OOB_REPLICATE_TOKEN' ) && OOB_REPLICATE_TOKEN ) {
		return OOB_REPLICATE_TOKEN;
	}
	$opt = get_option( 'oob_replicate_token' );
	return $opt ? $opt : '';
}

/**
 * Limiteur de débit simple par IP (anti-abus / anti-explosion de facture).
 * 5 lancements / minute / IP. Sert de permission_callback à /generate.
 */
function oob_rate_limit_check() {
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key  = 'oob_rl_' . md5( $ip );
	$hits = (int) get_transient( $key );
	if ( $hits >= 5 ) {
		return new WP_Error( 'oob_rate_limited', 'Trop de requêtes. Réessaie dans une minute.', array( 'status' => 429 ) );
	}
	set_transient( $key, $hits + 1, MINUTE_IN_SECONDS );
	return true;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'oob/v1', '/generate', array(
		'methods'             => 'POST',
		'callback'            => 'oob_generate',
		// Public mais throttlé par IP (voir oob_rate_limit_check). Pour verrouiller
		// davantage, renvoie is_user_logged_in() ou vérifie un nonce X-WP-Nonce.
		'permission_callback' => 'oob_rate_limit_check',
	) );
	register_rest_route( 'oob/v1', '/status', array(
		'methods'             => 'GET',
		'callback'            => 'oob_status',
		'permission_callback' => '__return_true',
		'args'                => array(
			'id' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
		),
	) );
} );

/** POST /generate : upload du fichier puis création de la prédiction. */
function oob_generate( WP_REST_Request $request ) {
	$token = oob_get_token();
	if ( ! $token ) {
		return new WP_REST_Response( array( 'error' => 'Token Replicate absent (define OOB_REPLICATE_TOKEN).' ), 500 );
	}

	$files = $request->get_file_params();
	if ( empty( $files['audio'] ) || empty( $files['audio']['tmp_name'] ) || ! is_uploaded_file( $files['audio']['tmp_name'] ) ) {
		return new WP_REST_Response( array( 'error' => 'Aucun fichier audio reçu.' ), 400 );
	}
	$audio = $files['audio'];

	// Garde-fou taille (50 Mo).
	if ( $audio['size'] > 50 * 1024 * 1024 ) {
		return new WP_REST_Response( array( 'error' => 'Fichier trop gros (max 50 Mo).' ), 400 );
	}

	// Garde-fou type : valide l'extension contre une liste audio (le MIME client n'est pas fiable).
	$check = wp_check_filetype( $audio['name'], array(
		'mp3'  => 'audio/mpeg',
		'wav'  => 'audio/wav',
		'ogg'  => 'audio/ogg',
		'm4a'  => 'audio/mp4',
		'flac' => 'audio/flac',
		'aac'  => 'audio/aac',
	) );
	if ( empty( $check['ext'] ) ) {
		return new WP_REST_Response( array( 'error' => 'Format audio non supporté (mp3, wav, ogg, m4a, flac, aac).' ), 400 );
	}

	// Pitch : numérique et borné (-12..+14 demi-tons).
	$pitch_raw = $request->get_param( 'pitch' );
	$pitch = is_numeric( $pitch_raw ) ? (float) $pitch_raw : 10;
	if ( $pitch < -12 ) { $pitch = -12; }
	if ( $pitch > 14 ) { $pitch = 14; }
	$voice = sanitize_text_field( (string) $request->get_param( 'voice' ) );
	$allowed_voices = array( 'Squidward', 'Plankton', 'MrKrabs', 'Drake', 'Vader', 'Trump', 'Obama' );
	if ( ! in_array( $voice, $allowed_voices, true ) ) { $voice = 'Squidward'; }

	// 1) Téléverser le fichier vers l'API Files de Replicate -> on récupère une URL.
	$file_url = oob_upload_file_to_replicate(
		$audio['tmp_name'],
		$audio['name'] ? $audio['name'] : 'song.mp3',
		$check['type'] ? $check['type'] : 'audio/mpeg',
		$token
	);
	if ( is_wp_error( $file_url ) ) {
		return new WP_REST_Response( array( 'error' => 'Upload échoué : ' . $file_url->get_error_message() ), 502 );
	}

	// 2) Créer la prédiction (modèle communautaire => endpoint /predictions avec version).
	$body = wp_json_encode( array(
		'version' => OOB_REPLICATE_VERSION,
		'input'   => array(
			'song_input'      => $file_url,
			'rvc_model'       => $voice,
			'pitch_change'    => 'male-to-female', // éclaircit le timbre
			'pitch_change_all'=> $pitch,           // pousse tout dans l'aigu (Minion)
			'output_format'   => 'mp3',
		),
	) );

	$resp = wp_remote_post( 'https://api.replicate.com/v1/predictions', array(
		'headers' => array(
			'Authorization' => 'Bearer ' . $token,
			'Content-Type'  => 'application/json',
		),
		'body'    => $body,
		'timeout' => 30,
	) );

	if ( is_wp_error( $resp ) ) {
		return new WP_REST_Response( array( 'error' => $resp->get_error_message() ), 502 );
	}
	$code = wp_remote_retrieve_response_code( $resp );
	$data = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( ! is_array( $data ) ) {
		return new WP_REST_Response( array( 'error' => 'Réponse Replicate invalide (JSON).' ), 502 );
	}
	if ( $code >= 300 || empty( $data['id'] ) ) {
		$msg = isset( $data['detail'] ) ? $data['detail'] : ( 'Replicate HTTP ' . $code );
		return new WP_REST_Response( array( 'error' => $msg ), 502 );
	}

	return new WP_REST_Response( array( 'id' => $data['id'], 'status' => $data['status'] ), 200 );
}

/** GET /status : interroge l'état de la prédiction. */
function oob_status( WP_REST_Request $request ) {
	$token = oob_get_token();
	if ( ! $token ) {
		return new WP_REST_Response( array( 'error' => 'Token Replicate absent.' ), 500 );
	}
	$id = sanitize_text_field( $request->get_param( 'id' ) );
	if ( ! $id ) {
		return new WP_REST_Response( array( 'error' => 'id manquant.' ), 400 );
	}

	$resp = wp_remote_get( 'https://api.replicate.com/v1/predictions/' . rawurlencode( $id ), array(
		'headers' => array( 'Authorization' => 'Bearer ' . $token ),
		'timeout' => 20,
	) );
	if ( is_wp_error( $resp ) ) {
		return new WP_REST_Response( array( 'error' => $resp->get_error_message() ), 502 );
	}
	$data = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( ! is_array( $data ) || empty( $data['status'] ) ) {
		return new WP_REST_Response( array( 'error' => 'Réponse invalide.' ), 502 );
	}

	return new WP_REST_Response( array(
		'status' => $data['status'],
		'output' => isset( $data['output'] ) ? $data['output'] : null,
		'error'  => isset( $data['error'] ) ? $data['error'] : null,
	), 200 );
}

/** Upload multipart d'un fichier vers https://api.replicate.com/v1/files. */
function oob_upload_file_to_replicate( $tmp_path, $filename, $mime, $token ) {
	$contents = file_get_contents( $tmp_path );
	if ( false === $contents ) {
		return new WP_Error( 'read', 'Lecture du fichier impossible.' );
	}
	$boundary = wp_generate_password( 24, false );
	$eol      = "\r\n";

	$payload  = '--' . $boundary . $eol;
	$payload .= 'Content-Disposition: form-data; name="content"; filename="' . $filename . '"' . $eol;
	$payload .= 'Content-Type: ' . $mime . $eol . $eol;
	$payload .= $contents . $eol;
	$payload .= '--' . $boundary . '--' . $eol;

	$resp = wp_remote_post( 'https://api.replicate.com/v1/files', array(
		'headers' => array(
			'Authorization' => 'Bearer ' . $token,
			'Content-Type'  => 'multipart/form-data; boundary=' . $boundary,
		),
		'body'    => $payload,
		'timeout' => 60,
	) );

	if ( is_wp_error( $resp ) ) {
		return $resp;
	}
	$code = wp_remote_retrieve_response_code( $resp );
	$data = json_decode( wp_remote_retrieve_body( $resp ), true );
	if ( $code >= 300 || ! is_array( $data ) ) {
		return new WP_Error( 'http', 'Files API HTTP ' . $code );
	}
	// L'URL servie est dans urls.get.
	if ( ! empty( $data['urls']['get'] ) ) {
		return $data['urls']['get'];
	}
	return new WP_Error( 'nourl', 'URL du fichier introuvable dans la réponse.' );
}
