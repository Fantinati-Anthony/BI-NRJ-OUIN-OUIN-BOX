<?php
/**
 * Plugin Name:       Ouin-Ouin Box
 * Plugin URI:        https://example.com/ouin-ouin-box
 * Description:       Transforme n'importe quelle chanson en chant de Minion « ouin-ouin » : effet instantané dans le navigateur (Web Audio) + conversion vocale IA optionnelle via Replicate. Shortcode [ouin_ouin_box].
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Anthony Fantinati
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ouin-ouin-box
 *
 * @package OuinOuinBox
 */

defined( 'ABSPATH' ) || exit;

define( 'OOB_VERSION', '1.0.0' );
define( 'OOB_FILE', __FILE__ );
define( 'OOB_DIR', plugin_dir_path( __FILE__ ) );
define( 'OOB_URL', plugin_dir_url( __FILE__ ) );

// Version du modèle Replicate « zsxkib/realistic-voice-cloning » (chanson -> cover Minion).
if ( ! defined( 'OOB_REPLICATE_VERSION' ) ) {
	define( 'OOB_REPLICATE_VERSION', '0a9c7c558af4c0f20667c1bd1260ce32a2879944a0b9e44e1398660c077b1550' );
}

require_once OOB_DIR . 'includes/class-oob-shortcode.php';
require_once OOB_DIR . 'includes/class-oob-rest.php';
require_once OOB_DIR . 'includes/class-oob-admin.php';

add_action( 'plugins_loaded', function () {
	OOB_Shortcode::init();
	OOB_Rest::init();
	if ( is_admin() ) {
		OOB_Admin::init();
	}
} );
