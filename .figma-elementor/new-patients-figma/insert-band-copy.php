<?php
/**
 * Clone first-visit copy (overlay + two-column text/checklist) into band on post 214.
 * Source: p4 post 113 — excludes cards row (cards live in cards-wrap section).
 */
require __DIR__ . '/../../wp-load.php';

function npf_regen_ids( array &$els ): void {
	foreach ( $els as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) ) {
			npf_regen_ids( $el['elements'] );
		}
	}
}

function &npf_find_by_title( array &$els, string $title ) {
	foreach ( $els as &$el ) {
		if ( ( $el['editor_settings']['title'] ?? '' ) === $title ) {
			return $el;
		}
		if ( ! empty( $el['elements'] ) ) {
			$r = &npf_find_by_title( $el['elements'], $title );
			if ( $r !== null ) {
				return $r;
			}
		}
	}
	$null = null;
	return $null;
}

function &npf_find_by_id( array &$els, string $id ) {
	foreach ( $els as &$el ) {
		if ( ( $el['id'] ?? '' ) === $id ) {
			return $el;
		}
		if ( ! empty( $el['elements'] ) ) {
			$r = &npf_find_by_id( $el['elements'], $id );
			if ( $r !== null ) {
				return $r;
			}
		}
	}
	$null = null;
	return $null;
}

$p4   = json_decode( get_post_meta( 113, '_elementor_data', true ), true );
$page = json_decode( get_post_meta( 214, '_elementor_data', true ), true );

$overlay_src = npf_find_by_id( $p4[0]['elements'], '13954a7b' );
$inner_src   = npf_find_by_id( $p4[0]['elements'], 'b9f67d8e' );

if ( ! $overlay_src || ! $inner_src ) {
	fwrite( STDERR, "p4 visit nodes not found\n" );
	exit( 1 );
}

$overlay = json_decode( wp_json_encode( $overlay_src ), true );
$inner   = json_decode( wp_json_encode( $inner_src ), true );

// visit-inner holds visit-cols + cards — keep cols only.
$inner['elements'] = array_values(
	array_filter(
		$inner['elements'],
		static function ( $child ) {
			$title = $child['editor_settings']['title'] ?? '';
			return $title === 'visit-cols';
		}
	)
);

$tree = [ &$overlay, &$inner ];
npf_regen_ids( $tree );

$band = &npf_find_by_title( $page[0]['elements'], 'band' );
if ( ! $band ) {
	fwrite( STDERR, "band section not found\n" );
	exit( 1 );
}

$band['elements'] = [ $overlay, $inner ];

update_post_meta( 214, '_elementor_data', wp_slash( wp_json_encode( $page ) ) );
update_post_meta( 228, '_elementor_data', get_post_meta( 214, '_elementor_data', true ) );
delete_post_meta( 214, '_elementor_css' );
\Elementor\Plugin::$instance->files_manager->clear_cache();

$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( 214 );
$ok   = str_contains( $html, 'FIRST VISIT' ) || str_contains( $html, 'First Visit' );
$ok   = $ok && str_contains( $html, 'Comprehensive' );
echo $ok ? "Band copy render OK\n" : "Band copy missing in HTML\n";