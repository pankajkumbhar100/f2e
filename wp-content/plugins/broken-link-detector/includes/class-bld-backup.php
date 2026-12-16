<?php
/**
 * Content backup before replacement.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores pre-replacement snapshots.
 */
class BLD_Backup {

	const META_KEY = '_bld_replacement_backup';

	/**
	 * Backup post content and elementor meta.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function backup_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return;
		}

		$existing = get_post_meta( $post_id, self::META_KEY, true );
		if ( is_array( $existing ) && ! empty( $existing['backed_up_at'] ) ) {
			return;
		}

		$data = array(
			'backed_up_at' => time(),
			'post_content' => $post->post_content,
		);
		if ( defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) {
			$data['elementor_data'] = get_post_meta( $post_id, '_elementor_data', true );
		}

		update_post_meta( $post_id, self::META_KEY, $data );
	}
}