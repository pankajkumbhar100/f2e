<?php
/**
 * Plugin Name:       Broken Link Detector
 * Description:       Scans the site for links in post content, checks HTTP status, exports an Excel report, and supports bulk URL replacement.
 * Version:           1.0.0
 * Requires at least: 5.9
 * Requires PHP:      7.4
 * Author:            Brainvire
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       broken-link-detector
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

define( 'BLD_VERSION', '1.0.0' );
define( 'BLD_PLUGIN_FILE', __FILE__ );
define( 'BLD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BLD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BLD_UPLOAD_SUBDIR', 'broken-link-detector' );
/** Set true to scan and replace URLs in Elementor JSON meta. */
define( 'BLD_ELEMENTOR_ENABLED', false );

$autoload = BLD_PLUGIN_DIR . 'vendor/autoload.php';
if ( ! file_exists( $autoload ) ) {
	add_action(
		'admin_notices',
		static function () {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}
			echo '<div class="notice notice-error"><p>';
			echo esc_html__(
				'Broken Link Detector: Run composer install in the plugin directory (vendor/autoload.php is missing).',
				'broken-link-detector'
			);
			echo '</p></div>';
		}
	);
	return;
}

require_once $autoload;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-plugin.php';

BLD_Plugin::instance();