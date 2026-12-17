<?php
/**
 * Add to child theme functions.php (inputs.md method a) — enqueue p6 page stylesheet.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_page( 'p6' ) ) {
			return;
		}
		$rel  = '/assets/css/p6.css';
		$path = get_template_directory() . $rel;
		if ( ! is_readable( $path ) ) {
			return;
		}
		wp_enqueue_style(
			'p6-page-styles',
			get_template_directory_uri() . $rel,
			[ 'elementor-frontend' ],
			(string) filemtime( $path )
		);
	},
	20
);