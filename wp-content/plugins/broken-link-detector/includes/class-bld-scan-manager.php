<?php
/**
 * Scan and replacement state persistence.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Manages scan/replace transient state in the options table.
 */
class BLD_Scan_Manager {

	const OPTION_SCAN   = 'bld_scan_state';
	const OPTION_REPLACE = 'bld_replace_state';

	/**
	 * Default scan state shape.
	 *
	 * @return array<string, mixed>
	 */
	public static function default_scan_state() {
		return array(
			'status'           => 'idle',
			'post_ids'         => array(),
			'post_index'       => 0,
			'entries_total'    => 0,
			'posts_scanned'    => 0,
			'session_id'       => '',
			'links_count'      => 0,
			'url_seen'         => array(),
			'url_queue_count'  => 0,
			'url_check_index'  => 0,
			'stats'            => array(
				'links_total'     => 0,
				'links_working'   => 0,
				'links_broken'    => 0,
				'links_unverified' => 0,
			),
			'report_file'      => '',
			'report_scan_id'   => '',
			'started_at'       => 0,
			'finished_at'      => 0,
			'message'          => '',
		);
	}

	/**
	 * Get scan state.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_scan_state() {
		$state = get_option( self::OPTION_SCAN, array() );
		if ( ! is_array( $state ) ) {
			$state = array();
		}
		return array_merge( self::default_scan_state(), $state );
	}

	/**
	 * Save scan state.
	 *
	 * @param array<string, mixed> $state State.
	 */
	public static function save_scan_state( array $state ) {
		update_option( self::OPTION_SCAN, $state, false );
	}

	/**
	 * Reset scan state.
	 */
	public static function reset_scan() {
		delete_option( self::OPTION_SCAN );
	}

	/**
	 * Clear scan and bulk-replace UI state (e.g. on admin page load / refresh).
	 */
	public static function reset_admin_workspace() {
		self::reset_scan();
		delete_option( self::OPTION_REPLACE );
	}

	/**
	 * Collect post IDs to scan.
	 *
	 * @return array<int>
	 */
	public static function collect_post_ids() {
		$post_types = get_post_types(
			array(
				'public' => true,
			),
			'names'
		);

		/**
		 * Filter post types included in the scan.
		 *
		 * @param array<string> $post_types Post type names.
		 */
		$post_types = apply_filters( 'bld_scan_post_types', array_values( array_unique( $post_types ) ) );

		if ( ! ( defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) ) {
			$post_types = array_values(
				array_diff(
					$post_types,
					array( 'elementor_library', 'e-floating-buttons' )
				)
			);
		}

		$ids = array();

		$query = new WP_Query(
			array(
				'post_type'              => $post_types,
				'post_status'            => array( 'publish', 'draft', 'private', 'pending', 'future' ),
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'orderby'                => 'ID',
				'order'                  => 'ASC',
			)
		);

		foreach ( $query->posts as $post_id ) {
			$ids[] = (int) $post_id;
		}
		wp_reset_postdata();

		return array_values( array_unique( $ids ) );
	}

	/**
	 * HTTP request timeout in seconds.
	 *
	 * @return int
	 */
	public static function http_timeout() {
		$timeout = (int) apply_filters( 'bld_http_timeout', 8 );
		return max( 3, min( 30, $timeout ) );
	}

	/**
	 * Shorter timeout for same-site URL checks.
	 *
	 * @return int
	 */
	public static function internal_http_timeout() {
		$timeout = (int) apply_filters( 'bld_internal_http_timeout', 5 );
		return max( 2, min( 15, $timeout ) );
	}

	/**
	 * Posts processed per AJAX batch.
	 *
	 * @return int
	 */
	public static function posts_per_batch() {
		$n = (int) apply_filters( 'bld_posts_per_batch', 15 );
		return max( 1, min( 50, $n ) );
	}

	/**
	 * URLs verified per AJAX batch.
	 *
	 * @return int
	 */
	public static function urls_per_batch() {
		$n = (int) apply_filters( 'bld_urls_per_batch', 10 );
		return max( 1, min( 100, $n ) );
	}

	/**
	 * Replacement rows per batch.
	 *
	 * @return int
	 */
	public static function replace_per_batch() {
		$n = (int) apply_filters( 'bld_replace_per_batch', 10 );
		return max( 1, min( 50, $n ) );
	}
}