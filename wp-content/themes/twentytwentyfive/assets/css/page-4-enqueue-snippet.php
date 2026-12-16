<?php
/**
 * Loads the page stylesheet for: page-4
 * Paste into the (child) theme's functions.php, or save as
 * wp-content/mu-plugins/page-4-styles.php
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_page( 'page-4' ) ) {
		return;
	}
	$rel  = '/assets/css/page-4.css';
	$path = get_template_directory() . $rel;
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_style(
		'page-4-page-styles',
		get_template_directory_uri() . $rel,
		array( 'elementor-frontend' ),
		filemtime( $path )
	);
}, 99 );