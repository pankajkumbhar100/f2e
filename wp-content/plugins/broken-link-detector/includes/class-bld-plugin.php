<?php
/**
 * Plugin bootstrap.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-scan-storage.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-scan-manager.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-admin.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-ajax.php';

/**
 * Main plugin class.
 */
final class BLD_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var BLD_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return BLD_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		register_activation_hook( BLD_PLUGIN_FILE, array( $this, 'activate' ) );

		if ( is_admin() ) {
			new BLD_Admin();
			new BLD_Ajax();
		}
	}

	/**
	 * Activation: ensure upload directory exists.
	 */
	public function activate() {
		self::ensure_reports_dir();
	}

	/**
	 * Create reports directory if missing (safe to call anytime).
	 */
	public static function ensure_reports_dir() {
		$dir = self::reports_dir();
		if ( ! wp_mkdir_p( $dir ) ) {
			return;
		}
		$index = $dir . 'index.php';
		if ( ! file_exists( $index ) ) {
			file_put_contents( $index, "<?php\n// Silence is golden.\n" );
		}
	}

	/**
	 * Reports directory path.
	 *
	 * @return string
	 */
	public static function reports_dir() {
		$upload = wp_upload_dir();
		if ( ! empty( $upload['error'] ) ) {
			return trailingslashit( WP_CONTENT_DIR ) . 'uploads/' . BLD_UPLOAD_SUBDIR;
		}
		return trailingslashit( $upload['basedir'] ) . BLD_UPLOAD_SUBDIR;
	}

	/**
	 * Reports directory URL (not used for public downloads; admin-only handler).
	 *
	 * @return string
	 */
	public static function reports_url() {
		$upload = wp_upload_dir();
		if ( ! empty( $upload['error'] ) ) {
			return '';
		}
		return trailingslashit( $upload['baseurl'] ) . BLD_UPLOAD_SUBDIR;
	}
}