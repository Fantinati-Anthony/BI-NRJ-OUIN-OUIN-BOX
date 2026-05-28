<?php
/**
 * Shortcode [ouin_ouin_box] + chargement des assets.
 *
 * @package OuinOuinBox
 */

defined( 'ABSPATH' ) || exit;

class OOB_Shortcode {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
	}

	public static function register_shortcode() {
		add_shortcode( 'ouin_ouin_box', array( __CLASS__, 'render' ) );
	}

	/** Enregistre (sans charger) les assets ; ils ne seront chargés que si le shortcode est présent. */
	public static function register_assets() {
		wp_register_style( 'oob', OOB_URL . 'assets/oob.css', array(), OOB_VERSION );
		wp_register_script( 'oob', OOB_URL . 'assets/oob.js', array(), OOB_VERSION, true );
		wp_localize_script( 'oob', 'OOB_CONFIG', array(
			'restUrl'  => esc_url_raw( rest_url( OOB_Rest::NS . '/' ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'hasToken' => (bool) OOB_Rest::get_token(),
		) );
	}

	/** Rendu du shortcode : charge les assets puis renvoie le markup du widget. */
	public static function render( $atts ) {
		wp_enqueue_style( 'oob' );
		wp_enqueue_script( 'oob' );

		ob_start();
		include OOB_DIR . 'templates/widget.php';
		return ob_get_clean();
	}
}
