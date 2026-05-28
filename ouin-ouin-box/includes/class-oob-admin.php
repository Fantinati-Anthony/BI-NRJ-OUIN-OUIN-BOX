<?php
/**
 * Page de réglages (Réglages → Ouin-Ouin Box) pour saisir le token Replicate.
 *
 * @package OuinOuinBox
 */

defined( 'ABSPATH' ) || exit;

class OOB_Admin {

	const OPTION = 'oob_replicate_token';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'settings' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( OOB_FILE ), array( __CLASS__, 'action_links' ) );
	}

	public static function menu() {
		add_options_page(
			'Ouin-Ouin Box',
			'🍌 Ouin-Ouin Box',
			'manage_options',
			'ouin-ouin-box',
			array( __CLASS__, 'page' )
		);
	}

	public static function settings() {
		register_setting( 'oob_group', self::OPTION, array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		) );
		add_settings_section( 'oob_main', '', '__return_false', 'ouin-ouin-box' );
		add_settings_field( 'oob_token', 'Token Replicate', array( __CLASS__, 'field_token' ), 'ouin-ouin-box', 'oob_main' );
	}

	public static function field_token() {
		if ( defined( 'OOB_REPLICATE_TOKEN' ) && OOB_REPLICATE_TOKEN ) {
			echo '<p><em>Défini via la constante <code>OOB_REPLICATE_TOKEN</code> dans wp-config.php (recommandé). Ce champ est ignoré.</em></p>';
			return;
		}
		printf(
			'<input type="password" name="%s" value="%s" class="regular-text" autocomplete="off" placeholder="r8_..." />',
			esc_attr( self::OPTION ),
			esc_attr( get_option( self::OPTION, '' ) )
		);
		echo '<p class="description">Crée un token sur <a href="https://replicate.com/account/api-tokens" target="_blank" rel="noopener">replicate.com/account/api-tokens</a>. Encore mieux : définis <code>OOB_REPLICATE_TOKEN</code> dans wp-config.php.</p>';
	}

	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>🍌 Ouin-Ouin Box</h1>
			<p>Place le widget n'importe où avec le shortcode&nbsp;: <code>[ouin_ouin_box]</code></p>
			<p>Le mode <strong>Instantané</strong> fonctionne sans rien configurer. Le mode <strong>IA Replicate</strong> nécessite un token ci-dessous.</p>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'oob_group' );
				do_settings_sections( 'ouin-ouin-box' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=ouin-ouin-box' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">Réglages</a>' );
		return $links;
	}
}
