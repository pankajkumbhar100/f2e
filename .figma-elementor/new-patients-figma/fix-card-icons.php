<?php
require __DIR__ . '/../../wp-load.php';
wp_set_current_user( 1 );
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

// SVG sideload blocked in this environment; PNG rasterized from supplied Union*.svg (added alongside originals).
$files = [ 'Union(2)-npf.png', 'Union-npf.png', 'Union(1)-npf.png' ];
$ids   = [];
foreach ( $files as $f ) {
	$path = get_template_directory() . '/assets/images/' . $f;
	$tmp  = wp_tempnam( $f );
	copy( $path, $tmp );
	$id = media_handle_sideload(
		[
			'name'     => $f,
			'tmp_name' => $tmp,
		],
		0
	);
	if ( is_wp_error( $id ) ) {
		fwrite( STDERR, "$f: " . $id->get_error_message() . "\n" );
		$ids[] = 0;
		continue;
	}
	$ids[] = (int) $id;
	echo "$f => $id\n";
}

$data     = json_decode( get_post_meta( 214, '_elementor_data', true ), true );
$icon_map = [ 'card-a-icon' => 0, 'card-b-icon' => 1, 'card-c-icon' => 2 ];

function npf_wire_icons( array &$els, array $icon_map, array $ids ): void {
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $icon_map[ $name ] ) ) {
			$aid = $ids[ $icon_map[ $name ] ] ?? 0;
			if ( $aid && ( $el['widgetType'] ?? '' ) === 'e-image' ) {
				$el['settings']['image'] = [
					'$$type' => 'image',
					'value'  => [
						'src'  => [
							'$$type'  => 'image-src',
							'value' => [
								'id' => [
									'$$type' => 'image-attachment-id',
									'value' => $aid,
								],
							],
						],
						'size' => [ '$$type' => 'string', 'value' => 'full' ],
					],
				];
			}
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_wire_icons( $el['elements'], $icon_map, $ids );
		}
	}
}
npf_wire_icons( $data[0]['elements'], $icon_map, $ids );

update_post_meta( 214, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
delete_post_meta( 214, '_elementor_css' );
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "Icons wired.\n";