<?php
/**
 * Create draft Patient page from post 300 body sections only (no header/footer).
 * Run: php .figma-elementor/patient/build-patient-page.php
 */
require __DIR__ . '/../../wp-load.php';

$source_id = 300;
$skip_ids  = [ 'e67167ba', '72ba12ef' ]; // header, footer on source.

function regenerate_elementor_ids( array &$elements ): void {
	foreach ( $elements as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			regenerate_elementor_ids( $el['elements'] );
		}
	}
}

function replace_in_element( array &$el ): void {
	$json = wp_json_encode( $el );
	if ( false === $json ) {
		return;
	}
	$json = str_replace( 'patients-page', 'patient', $json );
	$json = str_replace( 'page-patients-page', 'page-patient', $json );
	$json = str_replace( 'page-p4', 'page-patient', $json );
	$decoded = json_decode( $json, true );
	if ( is_array( $decoded ) ) {
		$el = $decoded;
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
if ( ! $source || empty( $source[0]['elements'] ) ) {
	fwrite( STDERR, "Source elementor data missing\n" );
	exit( 1 );
}

$root       = $source[0];
$new_root   = $root;
$kept       = [];
foreach ( $root['elements'] as $section ) {
	$id = $section['id'] ?? '';
	if ( in_array( $id, $skip_ids, true ) ) {
		continue;
	}
	$kept[] = $section;
}
$new_root['elements'] = $kept;
$tree = [ $new_root ];
regenerate_elementor_ids( $tree );
$new_root = $tree[0];
replace_in_element( $new_root );
set_hash_links( $new_root );

// Root wrapper class on page-root flexbox.
if ( isset( $new_root['settings']['classes'] ) ) {
	$new_root['settings']['classes'] = [ 'page-patient' ];
} else {
	$new_root['settings'] = $new_root['settings'] ?? [];
	$new_root['settings']['classes'] = [ 'page-patient' ];
}
$new_root['editor_settings'] = array_merge( $new_root['editor_settings'] ?? [], [ 'title' => 'page-root' ] );

$post_id = wp_insert_post(
	[
		'post_title'  => 'Patient',
		'post_name'   => 'patient',
		'post_status' => 'draft',
		'post_type'   => 'page',
	],
	true
);
if ( is_wp_error( $post_id ) ) {
	fwrite( STDERR, $post_id->get_error_message() . "\n" );
	exit( 1 );
}

update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $post_id, '_wp_page_template', 'elementor_header_footer' );
update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( [ $new_root ] ) ) );
update_post_meta( $post_id, '_elementor_version', get_post_meta( $source_id, '_elementor_version', true ) );

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->db->save_plain_text( $post_id );
}

echo "OK post_id={$post_id} slug=" . get_post( $post_id )->post_name . " sections=" . count( $kept ) . "\n";