<?php
/**
 * AJAX handlers.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-url-extractor.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-link-checker.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-report.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-replacement.php';

/**
 * Admin AJAX endpoints.
 */
class BLD_Ajax {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$actions = array(
			'bld_scan_start',
			'bld_scan_batch',
			'bld_scan_verify',
			'bld_scan_finish',
			'bld_replace_upload',
			'bld_replace_batch',
			'bld_download_report',
		);

		foreach ( $actions as $action ) {
			add_action( 'wp_ajax_' . $action, array( $this, str_replace( 'bld_', 'handle_', $action ) ) );
		}
	}

	/**
	 * Capability and nonce check.
	 */
	private function authorize() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'broken-link-detector' ) ), 403 );
		}
		check_ajax_referer( 'bld_admin', 'nonce' );
	}

	/**
	 * Start scan.
	 */
	public function handle_scan_start() {
		$this->authorize();

		@set_time_limit( 120 );

		$post_ids   = BLD_Scan_Manager::collect_post_ids();
		$session_id = BLD_Scan_Storage::create_session();

		$state = BLD_Scan_Manager::default_scan_state();
		$state['status']            = 'scanning';
		$state['session_id']        = $session_id;
		$state['post_ids']          = $post_ids;
		$state['post_index']        = 0;
		$state['entries_total']     = count( $post_ids );
		$state['posts_scanned']     = 0;
		$state['links_count']       = 0;
		$state['url_seen']          = array();
		$state['url_queue_count']   = 0;
		$state['url_check_index']   = 0;
		$state['started_at']        = time();
		$state['report_file']       = '';
		$state['message']           = '';

		BLD_Scan_Manager::save_scan_state( $state );

		wp_send_json_success(
			array(
				'postsTotal'   => count( $post_ids ),
				'entriesTotal' => count( $post_ids ),
				'status'       => 'scanning',
				'progress'     => 0,
			)
		);
	}

	/**
	 * Scan posts batch.
	 */
	public function handle_scan_batch() {
		$this->authorize();

		@set_time_limit( 120 );

		$state = BLD_Scan_Manager::get_scan_state();
		if ( $state['status'] !== 'scanning' || empty( $state['session_id'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No active scan.', 'broken-link-detector' ) ) );
		}

		$batch    = BLD_Scan_Manager::posts_per_batch();
		$end      = min( $state['post_index'] + $batch, count( $state['post_ids'] ) );
		$batch_records = array();

		for ( $i = $state['post_index']; $i < $end; $i++ ) {
			$post_id = (int) $state['post_ids'][ $i ];
			$found   = BLD_URL_Extractor::from_post( $post_id );
			foreach ( $found as $record ) {
				$batch_records[] = $record;
				if ( ! BLD_URL_Extractor::should_verify_url( $record ) ) {
					continue;
				}
				if ( empty( $state['url_seen'][ $record['url'] ] ) ) {
					$state['url_seen'][ $record['url'] ] = 1;
				}
			}
			$state['posts_scanned']++;
		}

		if ( ! empty( $batch_records ) ) {
			BLD_Scan_Storage::append_links( $state['session_id'], $batch_records );
			$state['links_count'] += count( $batch_records );
		}

		$state['post_index'] = $end;

		if ( $state['post_index'] >= count( $state['post_ids'] ) ) {
			$url_queue = array_keys( $state['url_seen'] );
			BLD_Scan_Storage::write_url_queue( $state['session_id'], $url_queue );
			$state['url_queue_count'] = count( $url_queue );
			$state['url_seen']        = array();
			$state['status']          = 'verifying';
			$state['url_check_index'] = 0;
		}

		BLD_Scan_Manager::save_scan_state( $state );

		wp_send_json_success( $this->public_scan_payload( $state ) );
	}

	/**
	 * Verify URL batch.
	 */
	public function handle_scan_verify() {
		$this->authorize();

		@set_time_limit( 120 );

		$state = BLD_Scan_Manager::get_scan_state();
		if ( $state['status'] !== 'verifying' || empty( $state['session_id'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Scan is not in verification phase.', 'broken-link-detector' ) ) );
		}

		$url_queue = BLD_Scan_Storage::read_url_queue( $state['session_id'] );
		if ( empty( $url_queue ) ) {
			$state['status'] = 'reporting';
			BLD_Scan_Manager::save_scan_state( $state );
			wp_send_json_success( $this->public_scan_payload( $state ) );
		}

		$cache   = BLD_Scan_Storage::load_url_cache( $state['session_id'] );
		$batch   = BLD_Scan_Manager::urls_per_batch();
		$end     = min( $state['url_check_index'] + $batch, count( $url_queue ) );
		$new_cache = array();

		for ( $i = $state['url_check_index']; $i < $end; $i++ ) {
			$url = $url_queue[ $i ];
			if ( isset( $cache[ $url ] ) ) {
				continue;
			}
			$new_cache[ $url ] = BLD_Link_Checker::check_url( $url );
		}

		if ( ! empty( $new_cache ) ) {
			BLD_Scan_Storage::merge_url_cache( $state['session_id'], $new_cache );
		}

		$state['url_check_index'] = $end;
		$state['url_queue_count'] = count( $url_queue );

		if ( $state['url_check_index'] >= count( $url_queue ) ) {
			$state['status'] = 'reporting';
		}

		BLD_Scan_Manager::save_scan_state( $state );

		wp_send_json_success( $this->public_scan_payload( $state ) );
	}

	/**
	 * Generate report and complete scan.
	 */
	public function handle_scan_finish() {
		$this->authorize();

		@set_time_limit( 300 );

		$state = BLD_Scan_Manager::get_scan_state();
		if ( ! in_array( $state['status'], array( 'reporting', 'verifying' ), true ) || empty( $state['session_id'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Scan is not ready for report generation.', 'broken-link-detector' ) ) );
		}

		$links = BLD_Scan_Storage::read_links( $state['session_id'] );
		$cache = BLD_Scan_Storage::load_url_cache( $state['session_id'] );

		$applied        = BLD_Link_Checker::apply_cache_to_links( $links, $cache );
		$state['stats'] = $applied['stats'];

		$scan_id = gmdate( 'Y-m-d-His' );
		$file    = BLD_Report::generate( $applied['links'], $scan_id );

		if ( ! $file ) {
			wp_send_json_error( array( 'message' => __( 'Failed to generate Excel report.', 'broken-link-detector' ) ) );
		}

		$state['status']         = 'completed';
		$state['report_file']    = $file;
		$state['report_scan_id'] = $scan_id;
		$state['finished_at']    = time();
		$state['message']        = __( 'Scan completed successfully.', 'broken-link-detector' );
		$state['links_count']    = count( $applied['links'] );

		BLD_Scan_Manager::save_scan_state( $state );

		$admin = new BLD_Admin();
		wp_send_json_success(
			array_merge(
				$this->public_scan_payload( $state ),
				array(
					'downloadUrl' => $admin->download_url( $file ),
					'message'     => $state['message'],
				)
			)
		);
	}

	/**
	 * Upload replacement workbook.
	 */
	public function handle_replace_upload() {
		$this->authorize();

		if ( empty( $_FILES['report'] ) || ! is_array( $_FILES['report'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No file uploaded.', 'broken-link-detector' ) ) );
		}

		$file = $_FILES['report']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		if ( ! empty( $file['error'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Upload error.', 'broken-link-detector' ) ) );
		}

		$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array( 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' ) );
		if ( empty( $checked['ext'] ) || $checked['ext'] !== 'xlsx' ) {
			wp_send_json_error( array( 'message' => __( 'Invalid file type. Please upload an .xlsx file.', 'broken-link-detector' ) ) );
		}

		BLD_Plugin::ensure_reports_dir();
		$dest_name = 'replacement-upload-' . gmdate( 'Y-m-d-His' ) . '.xlsx';
		$dest_path = trailingslashit( BLD_Plugin::reports_dir() ) . $dest_name;

		if ( ! move_uploaded_file( $file['tmp_name'], $dest_path ) ) {
			wp_send_json_error( array( 'message' => __( 'Could not store uploaded file.', 'broken-link-detector' ) ) );
		}

		$parsed = BLD_Report::read_replacements( $dest_path );

		$replace_state = array(
			'status'   => 'ready',
			'file'     => $dest_path,
			'rows'     => $parsed['rows'],
			'index'    => 0,
			'success'  => 0,
			'failed'   => 0,
			'skipped'  => 0,
			'log'      => $parsed['errors'],
			'finished' => false,
		);

		update_option( BLD_Scan_Manager::OPTION_REPLACE, $replace_state, false );

		wp_send_json_success(
			array(
				'total'   => count( $parsed['rows'] ),
				'errors'  => $parsed['errors'],
				'message' => __( 'File validated. Starting replacements…', 'broken-link-detector' ),
			)
		);
	}

	/**
	 * Process replacement batch.
	 */
	public function handle_replace_batch() {
		$this->authorize();

		$state = get_option( BLD_Scan_Manager::OPTION_REPLACE, array() );
		if ( empty( $state['rows'] ) || ! is_array( $state['rows'] ) ) {
			wp_send_json_error( array( 'message' => __( 'No replacement job found. Upload a file first.', 'broken-link-detector' ) ) );
		}

		$batch = BLD_Scan_Manager::replace_per_batch();
		$end   = min( (int) $state['index'] + $batch, count( $state['rows'] ) );

		for ( $i = (int) $state['index']; $i < $end; $i++ ) {
			$row    = $state['rows'][ $i ];
			$result = BLD_Replacement::process_row( $row );
			$line   = sprintf(
				'[%s] Sheet %s row %s — %s',
				$result['status'],
				$row['sheet'],
				$row['row'],
				$result['message']
			);
			$state['log'][] = $line;

			if ( $result['status'] === 'success' ) {
				$state['success']++;
			} elseif ( $result['status'] === 'failed' ) {
				$state['failed']++;
			} else {
				$state['skipped']++;
			}
		}

		$state['index'] = $end;
		$done           = $state['index'] >= count( $state['rows'] );
		if ( $done ) {
			$state['status']   = 'completed';
			$state['finished'] = true;
		}

		update_option( BLD_Scan_Manager::OPTION_REPLACE, $state, false );

		wp_send_json_success(
			array(
				'total'     => count( $state['rows'] ),
				'processed' => (int) $state['index'],
				'success'   => (int) $state['success'],
				'failed'    => (int) $state['failed'],
				'skipped'   => (int) $state['skipped'],
				'done'      => $done,
				'log'       => array_slice( $state['log'], -20 ),
			)
		);
	}

	/**
	 * Download report file.
	 */
	public function handle_download_report() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'broken-link-detector' ), 403 );
		}

		$raw_file = isset( $_GET['file'] ) ? wp_unslash( $_GET['file'] ) : '';
		$filename = basename( sanitize_file_name( urldecode( (string) $raw_file ) ) );

		if ( $filename === '' || ! preg_match( '/^broken-link-report-[a-zA-Z0-9._-]+\\.xlsx$/', $filename ) ) {
			wp_die( esc_html__( 'Invalid file.', 'broken-link-detector' ), 400 );
		}

		check_admin_referer( 'bld_download_' . $filename, 'bld_nonce' );

		$reports_dir = BLD_Plugin::reports_dir();
		$path        = trailingslashit( $reports_dir ) . $filename;
		$real_file   = realpath( $path );
		$real_dir    = realpath( $reports_dir );

		if ( ! $real_file || ! $real_dir || strpos( $real_file, $real_dir ) !== 0 || ! is_readable( $real_file ) ) {
			wp_die( esc_html__( 'File not found.', 'broken-link-detector' ), 404 );
		}

		header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Content-Length: ' . filesize( $real_file ) );
		readfile( $real_file );
		exit;
	}

	/**
	 * JSON payload for UI.
	 *
	 * @param array<string, mixed> $state State.
	 * @return array<string, mixed>
	 */
	private function public_scan_payload( array $state ) {
		$posts_total  = count( $state['post_ids'] );
		$links_total  = isset( $state['links_count'] ) ? (int) $state['links_count'] : 0;
		$verify_total = isset( $state['url_queue_count'] ) ? (int) $state['url_queue_count'] : 0;
		$verify_done  = (int) $state['url_check_index'];
		$progress     = 0;

		if ( $posts_total > 0 ) {
			if ( $state['status'] === 'scanning' ) {
				$progress = ( $state['posts_scanned'] / $posts_total ) * 55;
			} elseif ( $state['status'] === 'verifying' ) {
				$q        = max( 1, $verify_total );
				$progress = 55 + ( $verify_done / $q ) * 40;
			} elseif ( in_array( $state['status'], array( 'reporting', 'completed' ), true ) ) {
				$progress = $state['status'] === 'completed' ? 100 : 95;
			}
		} elseif ( in_array( $state['status'], array( 'reporting', 'completed' ), true ) ) {
			$progress = 100;
		}

		$stats = isset( $state['stats'] ) && is_array( $state['stats'] ) ? $state['stats'] : array();

		return array(
			'status'       => $state['status'],
			'entriesTotal' => (int) $state['entries_total'],
			'postsScanned' => (int) $state['posts_scanned'],
			'postsTotal'   => $posts_total,
			'stats'        => array(
				'links_total'      => $links_total,
				'links_working'    => isset( $stats['links_working'] ) ? (int) $stats['links_working'] : 0,
				'links_broken'     => isset( $stats['links_broken'] ) ? (int) $stats['links_broken'] : 0,
				'links_unverified' => isset( $stats['links_unverified'] ) ? (int) $stats['links_unverified'] : 0,
			),
			'progress'     => min( 100, round( $progress, 1 ) ),
			'verifyTotal'  => $verify_total,
			'verifyDone'   => $verify_done,
		);
	}
}