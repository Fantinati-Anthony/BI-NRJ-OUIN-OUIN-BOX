<?php
/**
 * Proxy REST vers Replicate (garde le token côté serveur).
 *
 *   POST  /wp-json/oob/v1/generate   (multipart : audio, voice, pitch)
 *   GET   /wp-json/oob/v1/status?id=
 *
 * @package OuinOuinBox
 */

defined( 'ABSPATH' ) || exit;

class OOB_Rest {

	const NS = 'oob/v1';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/** Token : constante wp-config (recommandé) puis option WP en repli. */
	public static function get_token() {
		if ( defined( 'OOB_REPLICATE_TOKEN' ) && OOB_REPLICATE_TOKEN ) {
			return OOB_REPLICATE_TOKEN;
		}
		$opt = get_option( 'oob_replicate_token' );
		return $opt ? $opt : '';
	}

	public static function register_routes() {
		register_rest_route( self::NS, '/generate', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'generate' ),
			'permission_callback' => array( __CLASS__, 'permission_write' ),
		) );
		register_rest_route( self::NS, '/status', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'status' ),
			'permission_callback' => array( __CLASS__, 'permission_read' ),
			'args'                => array(
				'id' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			),
		) );
	}

	protected static function check_nonce( $request ) {
		$nonce = $request->get_header( 'X-WP-Nonce' );
		return ( $nonce && wp_verify_nonce( $nonce, 'wp_rest' ) );
	}

	public static function permission_read( $request ) {
		if ( ! self::check_nonce( $request ) ) {
			return new WP_Error( 'oob_bad_nonce', 'Nonce invalide.', array( 'status' => 403 ) );
		}
		return true;
	}

	public static function permission_write( $request ) {
		if ( ! self::check_nonce( $request ) ) {
			return new WP_Error( 'oob_bad_nonce', 'Nonce invalide.', array( 'status' => 403 ) );
		}
		// Throttle anti-abus : 5 lancements / minute / IP.
		$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$key  = 'oob_rl_' . md5( $ip );
		$hits = (int) get_transient( $key );
		if ( $hits >= 5 ) {
			return new WP_Error( 'oob_rate_limited', 'Trop de requêtes. Réessaie dans une minute.', array( 'status' => 429 ) );
		}
		set_transient( $key, $hits + 1, MINUTE_IN_SECONDS );
		return true;
	}

	/** POST /generate : upload du fichier puis création de la prédiction. */
	public static function generate( WP_REST_Request $request ) {
		$token = self::get_token();
		if ( ! $token ) {
			return new WP_REST_Response( array( 'error' => 'Token Replicate absent (Réglages → Ouin-Ouin Box).' ), 500 );
		}

		$files = $request->get_file_params();
		if ( empty( $files['audio'] ) || empty( $files['audio']['tmp_name'] ) || ! is_uploaded_file( $files['audio']['tmp_name'] ) ) {
			return new WP_REST_Response( array( 'error' => 'Aucun fichier audio reçu.' ), 400 );
		}
		$audio = $files['audio'];

		if ( $audio['size'] > 50 * 1024 * 1024 ) {
			return new WP_REST_Response( array( 'error' => 'Fichier trop gros (max 50 Mo).' ), 400 );
		}

		// Le MIME envoyé par le client n'est pas fiable : on valide l'extension.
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

		$pitch_raw = $request->get_param( 'pitch' );
		$pitch     = is_numeric( $pitch_raw ) ? (float) $pitch_raw : 10;
		if ( $pitch < -12 ) { $pitch = -12; }
		if ( $pitch > 14 ) { $pitch = 14; }

		$voice          = sanitize_text_field( (string) $request->get_param( 'voice' ) );
		$allowed_voices = array( 'Squidward', 'Plankton', 'MrKrabs', 'Drake', 'Vader', 'Trump', 'Obama' );
		if ( ! in_array( $voice, $allowed_voices, true ) ) {
			$voice = 'Squidward';
		}

		// 1) Upload du fichier vers l'API Files de Replicate -> URL.
		$file_url = self::upload_file(
			$audio['tmp_name'],
			$audio['name'] ? $audio['name'] : 'song.mp3',
			$check['type'] ? $check['type'] : 'audio/mpeg',
			$token
		);
		if ( is_wp_error( $file_url ) ) {
			return new WP_REST_Response( array( 'error' => 'Upload échoué : ' . $file_url->get_error_message() ), 502 );
		}

		// 2) Création de la prédiction (modèle communautaire -> /predictions + version).
		$body = wp_json_encode( array(
			'version' => OOB_REPLICATE_VERSION,
			'input'   => array(
				'song_input'       => $file_url,
				'rvc_model'        => $voice,
				'pitch_change'     => 'male-to-female', // éclaircit le timbre
				'pitch_change_all' => $pitch,           // pousse tout dans l'aigu (Minion)
				'output_format'    => 'mp3',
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
			$detail = isset( $data['detail'] ) ? $data['detail'] : ( 'Replicate HTTP ' . $code );
			error_log( '[Ouin-Ouin Box] generate: ' . $detail );
			// On ne divulgue le détail Replicate qu'aux admins ; message générique sinon.
			$msg = current_user_can( 'manage_options' ) ? $detail : 'La conversion a échoué. Réessaie plus tard.';
			return new WP_REST_Response( array( 'error' => $msg ), 502 );
		}

		return new WP_REST_Response( array( 'id' => $data['id'], 'status' => $data['status'] ), 200 );
	}

	/** GET /status : état de la prédiction. */
	public static function status( WP_REST_Request $request ) {
		$token = self::get_token();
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

	/** Upload multipart vers https://api.replicate.com/v1/files. */
	protected static function upload_file( $tmp_path, $filename, $mime, $token ) {
		$contents = file_get_contents( $tmp_path );
		if ( false === $contents ) {
			return new WP_Error( 'read', 'Lecture du fichier impossible.' );
		}
		// Nettoie le nom de fichier (anti-injection d'en-tête multipart : CRLF, guillemets, chemins).
		$filename = str_replace( array( "\r", "\n", '"' ), '', basename( (string) $filename ) );
		if ( '' === $filename ) { $filename = 'song.mp3'; }
		$boundary = wp_generate_password( 24, false ); // alphanumérique seul -> boundary RFC-safe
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
		if ( ! empty( $data['urls']['get'] ) ) {
			return $data['urls']['get'];
		}
		return new WP_Error( 'nourl', 'URL du fichier introuvable dans la réponse.' );
	}
}
