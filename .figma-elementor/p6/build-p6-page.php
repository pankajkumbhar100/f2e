<?php
/**
 * Clone draft p4 (113) Elementor tree onto p6: new IDs, page-p6 class, p6-* assets, empty links.
 * Run: php .figma-elementor/p6/build-p6-page.php
 */
require __DIR__ . '/../../wp-load.php';

$source_id = 113;
$target_id = 371;

function regenerate_elementor_ids( array &$elements ): void {
	foreach ( $elements as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			regenerate_elementor_ids( $el['elements'] );
		}
	}
}

function clear_links( array &$el ): void {
	if ( isset( $el['settings'] ) && is_array( $el['settings'] ) ) {
		foreach ( $el['settings'] as $key => &$val ) {
			if ( 'link' === $key && is_array( $val ) ) {
				$val['destination']   = '';
				$val['isTargetBlank'] = false;
			}
		}
	}
	if ( ! empty( $el['elements'] ) ) {
		foreach ( $el['elements'] as &$child ) {
			clear_links( $child );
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
$json = str_replace( 'page-p4', 'page-p6', $json );
$json = str_replace( 'p4-', 'p6-', $json );
$json = str_replace( 'p4_', 'p6_', $json );
$root = json_decode( $json, true );

$root['settings'] = $root['settings'] ?? [];
$classes          = $root['settings']['classes'] ?? null;
if ( is_array( $classes ) && isset( $classes['value'] ) && is_array( $classes['value'] ) ) {
	$vals = $classes['value'];
	if ( ! in_array( 'page-p6', $vals, true ) ) {
		$vals[] = 'page-p6';
	}
	$root['settings']['classes']['value'] = array_values( array_unique( $vals ) );
} else {
	$root['settings']['classes'] = [
		'$$type' => 'classes',
		'value'  => [ 'page-p6' ],
	];
}

clear_links( $root );

update_post_meta( $target_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $target_id, '_wp_page_template', 'elementor_header_footer' );
update_post_meta( $target_id, '_elementor_data', wp_slash( wp_json_encode( [ $root ] ) ) );
update_post_meta( $target_id, '_elementor_version', get_post_meta( $source_id, '_elementor_version', true ) );

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->db->save_plain_text( $target_id );
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

$post = get_post( $target_id );
if ( 'p6' !== $post->post_name ) {
	wp_update_post(
		[
			'ID'        => $target_id,
			'post_name' => 'p6',
		]
	);
}

echo "OK target_id={$target_id} slug=p6 status={$post->post_status}\n";