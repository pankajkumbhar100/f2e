<?php
/**
 * Admin UI.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers admin menu and renders the plugin page.
 */
class BLD_Admin {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register top-level menu.
	 */
	public function register_menu() {
		add_menu_page(
			__( 'Broken Link Detector', 'broken-link-detector' ),
			__( 'Broken Link Detector', 'broken-link-detector' ),
			'manage_options',
			'broken-link-detector',
			array( $this, 'render_page' ),
			'dashicons-admin-links',
			58
		);
	}

	/**
	 * Enqueue admin scripts.
	 *
	 * @param string $hook Hook suffix.
	 */
	public function enqueue_assets( $hook ) {
		if ( $hook !== 'toplevel_page_broken-link-detector' ) {
			return;
		}

		BLD_Scan_Manager::reset_admin_workspace();

		wp_enqueue_style(
			'bld-admin',
			BLD_PLUGIN_URL . 'assets/admin.css',
			array(),
			BLD_VERSION
		);

		wp_enqueue_script(
			'bld-admin',
			BLD_PLUGIN_URL . 'assets/admin.js',
			array( 'jquery' ),
			BLD_VERSION,
			true
		);

		$state = BLD_Scan_Manager::get_scan_state();

		wp_localize_script(
			'bld-admin',
			'bldAdmin',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'bld_admin' ),
				'initial'   => array(
					'status'          => $state['status'],
					'entriesTotal'    => (int) $state['entries_total'],
					'postsScanned'    => (int) $state['posts_scanned'],
					'postsTotal'      => count( $state['post_ids'] ),
					'stats'           => array_merge(
						array(
							'links_total' => isset( $state['links_count'] ) ? (int) $state['links_count'] : 0,
						),
						is_array( $state['stats'] ) ? $state['stats'] : array()
					),
					'reportFile'      => $state['report_file'],
					'message'         => $state['message'],
				),
				'strings'   => array(
					'collecting'     => __( 'Preparing content list…', 'broken-link-detector' ),
					'scanning'       => __( 'Scanning content', 'broken-link-detector' ),
					'verifying'      => __( 'Checking link status', 'broken-link-detector' ),
					'reporting'      => __( 'Generating report…', 'broken-link-detector' ),
					'scanComplete'   => __( 'Scan completed.', 'broken-link-detector' ),
					'replaceRunning' => __( 'Applying replacements…', 'broken-link-detector' ),
					'replaceDone'    => __( 'Replacement process finished.', 'broken-link-detector' ),
					'errorGeneric'   => __( 'Something went wrong. Please try again.', 'broken-link-detector' ),
				),
			)
		);
	}

	/**
	 * Render admin page.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'broken-link-detector' ) );
		}

		?>
		<div class="wrap bld-wrap">
			<h1><?php esc_html_e( 'Broken Link Detector', 'broken-link-detector' ); ?></h1>

			<div class="bld-panel">
				<h2><?php esc_html_e( 'Website Link Scanner', 'broken-link-detector' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Scans pages, posts, and custom post types for anchor, button, and image URLs in post content and Elementor page data. The Excel report lists every issue except links that returned HTTP 200, with Link Text and Location (header, footer, or content section) so placeholder # links are easy to tell apart.', 'broken-link-detector' ); ?>
				</p>

				<p>
					<button type="button" class="button button-primary" id="bld-start-scan">
						<?php esc_html_e( 'Start Scan', 'broken-link-detector' ); ?>
					</button>
					<span class="spinner bld-spinner" id="bld-scan-spinner"></span>
				</p>

				<div class="bld-progress-wrap" id="bld-scan-progress-wrap" hidden>
					<div class="bld-progress-bar"><span id="bld-scan-progress-bar"></span></div>
					<p id="bld-scan-phase" class="bld-phase"></p>
				</div>

				<table class="widefat striped bld-stats" id="bld-scan-stats">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Content entries', 'broken-link-detector' ); ?></th>
							<td id="bld-stat-entries">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Posts scanned', 'broken-link-detector' ); ?></th>
							<td><span id="bld-stat-posts-scanned">0</span> / <span id="bld-stat-posts-total">0</span></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Links discovered', 'broken-link-detector' ); ?></th>
							<td id="bld-stat-links-total">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Working links', 'broken-link-detector' ); ?></th>
							<td id="bld-stat-links-working">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Broken links', 'broken-link-detector' ); ?></th>
							<td id="bld-stat-links-broken">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Links requiring verification', 'broken-link-detector' ); ?></th>
							<td id="bld-stat-links-unverified">0</td>
						</tr>
					</tbody>
				</table>

				<div id="bld-scan-notice" class="notice inline bld-notice" hidden></div>

				<p id="bld-download-wrap" hidden>
					<a class="button button-secondary" id="bld-download-report" href="#">
						<?php esc_html_e( 'Download Report', 'broken-link-detector' ); ?>
					</a>
				</p>
			</div>

			<div class="bld-panel" id="bld-replace-panel" hidden>
				<h2><?php esc_html_e( 'Bulk URL Replacement', 'broken-link-detector' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Download the report, fill in the Replace With column, save the .xlsx file, and upload it here.', 'broken-link-detector' ); ?>
				</p>

				<form id="bld-replace-form" enctype="multipart/form-data">
					<input type="file" name="report" id="bld-replace-file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" />
					<p>
						<button type="submit" class="button button-primary" id="bld-start-replace">
							<?php esc_html_e( 'Update URLs', 'broken-link-detector' ); ?>
						</button>
						<span class="spinner bld-spinner" id="bld-replace-spinner"></span>
					</p>
				</form>

				<div class="bld-progress-wrap" id="bld-replace-progress-wrap" hidden>
					<div class="bld-progress-bar"><span id="bld-replace-progress-bar"></span></div>
				</div>

				<table class="widefat striped bld-stats" id="bld-replace-stats" hidden>
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Replacement entries', 'broken-link-detector' ); ?></th>
							<td id="bld-replace-total">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Successfully updated', 'broken-link-detector' ); ?></th>
							<td id="bld-replace-success">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Failed', 'broken-link-detector' ); ?></th>
							<td id="bld-replace-failed">0</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Skipped', 'broken-link-detector' ); ?></th>
							<td id="bld-replace-skipped">0</td>
						</tr>
					</tbody>
				</table>

				<div id="bld-replace-log" class="bld-log" hidden></div>
			</div>
		</div>
		<?php
	}

	/**
	 * Secure download URL.
	 *
	 * @param string $filename Basename.
	 * @return string
	 */
	public function download_url( $filename ) {
		$filename = basename( sanitize_file_name( (string) $filename ) );
		if ( $filename === '' ) {
			return '';
		}

		return add_query_arg(
			array(
				'action'    => 'bld_download_report',
				'file'      => $filename,
				'bld_nonce' => wp_create_nonce( 'bld_download_' . $filename ),
			),
			admin_url( 'admin-ajax.php' )
		);
	}
}