<?php
/**
 * Uninstall cleanup.
 *
 * @package Broken_Link_Detector
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'bld_scan_state' );
delete_option( 'bld_replace_state' );

$upload = wp_upload_dir();
if ( empty( $upload['error'] ) ) {
	$dir = trailingslashit( $upload['basedir'] ) . 'broken-link-detector';
	if ( is_dir( $dir ) ) {
		$files = glob( $dir . '/*' );
		if ( is_array( $files ) ) {
			foreach ( $files as $file ) {
				if ( is_file( $file ) ) {
					unlink( $file );
				}
			}
		}
	}
}