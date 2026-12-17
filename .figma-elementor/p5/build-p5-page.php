<?php
/**
 * Clone draft p4 (113) Elementor tree onto p5 (368): new IDs, page-p5 class, p5-patients-* assets, # links.
 * Run: php .figma-elementor/p5/build-p5-page.php
 */
require __DIR__ . '/../../wp-load.php';

$source_id = 113;
$target_id = 368;

function regenerate_elementor_ids( array &$elements ): void {
	foreach ( $elements as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			regenerate_elementor_ids( $el['elements'] );
		}
	}
}

function set_hash_links( array &$el ): void {
	if ( isset( $el['settings'] ) && is_array( $el['settings'] ) ) {
		foreach ( $el['settings'] as $key => &$val ) {
			if ( 'link' === $key && is_array( $val ) && isset( $val['destination'] ) ) {
				$val['destination'] = '#';
				$val['isTargetBlank'] = false;
			}
		}
	}
	if ( ! empty( $el['elements'] ) ) {
		foreach ( $el['elements'] as &$child ) {
			set_hash_links( $child );
		}
	}
}

$source = json_decode( get_post_meta( $source_id, '_elementor_data', true ), true );
if ( ! $source || empty( $source[0] ) ) {
	fwrite( STDERR, "Source elementor data missing\n" );
	exit( 1 );
}

$root = $source[0];
$tree = [ $root ];
regenerate_elementor_ids( $tree );
$root = $tree[0];

$json = wp_json_encode( $root );
$json = str_replace( 'page-p4', 'page-p5', $json );
$json = str_replace( 'p4-', 'p5-patients-', $json );
$json = str_replace( 'p4_', 'p5_patients_', $json );
$root = json_decode( $json, true );

// Ensure wrapper class includes page-p5.
$root['settings'] = $root['settings'] ?? [];
$classes = $root['settings']['classes'] ?? null;
if ( is_array( $classes ) && isset( $classes['value'] ) && is_array( $classes['value'] ) ) {
	$vals = $classes['value'];
	if ( ! in_array( 'page-p5', $vals, true ) ) {
		$vals[] = 'page-p5';
	}
	$root['settings']['classes']['value'] = array_values( array_unique( $vals ) );
} else {
	$root['settings']['classes'] = [
		'$$type' => 'classes',
		'value'  => [ 'page-p5' ],
	];
}

set_hash_links( $root );

update_post_meta( $target_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $target_id, '_wp_page_template', 'elementor_header_footer' );
update_post_meta( $target_id, '_elementor_data', wp_slash( wp_json_encode( [ $root ] ) ) );
update_post_meta( $target_id, '_elementor_version', get_post_meta( $source_id, '_elementor_version', true ) );

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->db->save_plain_text( $target_id );
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

$post = get_post( $target_id );
echo "OK target_id={$target_id} slug={$post->post_name} status={$post->post_status}\n";