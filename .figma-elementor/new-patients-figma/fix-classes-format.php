<?php
require __DIR__ . '/../../wp-load.php';

function npf_fix_classes_format( array &$els ): void {
	foreach ( $els as &$el ) {
		if ( isset( $el['settings']['classes'] ) && is_array( $el['settings']['classes'] ) && ! isset( $el['settings']['classes']['$$type'] ) ) {
			$vals = $el['settings']['classes'];
			$el['settings']['classes'] = [
				'$$type' => 'classes',
				'value'  => array_values( $vals ),
			];
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_fix_classes_format( $el['elements'] );
		}
	}
}

$data = json_decode( get_post_meta( 214, '_elementor_data', true ), true );
npf_fix_classes_format( $data );
update_post_meta( 214, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
delete_post_meta( 214, '_elementor_css' );
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "Classes format fixed.\n";