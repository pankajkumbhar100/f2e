<?php
require __DIR__ . '/../../wp-load.php';

function npf_regen_ids( array &$els ): void {
	foreach ( $els as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) ) {
			npf_regen_ids( $el['elements'] );
		}
	}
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

function npf_set_card_titles( array &$els, array $titles ): void {
	$map = [ 'card-a-title' => 0, 'card-b-title' => 1, 'card-c-title' => 2 ];
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $map[ $name ] ) && isset( $el['settings']['title']['value'] ) ) {
			$el['settings']['title']['value'] = $titles[ $map[ $name ] ];
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_set_card_titles( $el['elements'], $titles );
		}
	}
}

function npf_set_card_images( array &$els, array $ids ): void {
	$map = [ 'card-a-icon' => 0, 'card-b-icon' => 1, 'card-c-icon' => 2 ];
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $map[ $name ] ) && ( $el['widgetType'] ?? '' ) === 'e-image' ) {
			$aid = $ids[ $map[ $name ] ];
			$el['settings']['image']['value']['src']['value']['id']['value'] = $aid;
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_set_card_images( $el['elements'], $ids );
		}
	}
}

$p4   = json_decode( get_post_meta( 113, '_elementor_data', true ), true );
$page = json_decode( get_post_meta( 214, '_elementor_data', true ), true );

$cards_ref = &npf_find_by_id( $p4[0]['elements'], '647ab78a' );
$cards = json_decode( wp_json_encode( $cards_ref ), true );
$cards_tree = [ &$cards ];
npf_regen_ids( $cards_tree );

$titles = [ 'INSURANCE & BILLING', 'FINANCING OPTIONS', 'NEW PATIENT SPECIALS' ];
npf_set_card_titles( $cards_tree, $titles );
npf_set_card_images( $cards_tree, [ 359, 360, 361 ] );

// Stable ID so page CSS (a770cca6 / a323662f) keeps working after re-runs.
$wrapper = [
	'id'              => 'a770cca6',
	'elType'          => 'e-div-block',
	'settings'        => [ 'classes' => [ '$$type' => 'classes', 'value' => [] ] ],
	'elements'        => [ $cards ],
	'isInner'         => false,
	'editor_settings' => [ 'title' => 'cards-wrap' ],
	'version'         => '0.0',
];

$rebuilt = [];
foreach ( $page[0]['elements'] as $sec ) {
	$title = $sec['editor_settings']['title'] ?? '';
	if ( $title === 'cards' || $title === 'cards-wrap' ) {
		continue;
	}
	$rebuilt[] = $sec;
	if ( $title === 'band' ) {
		$rebuilt[] = $wrapper;
	}
}
$page[0]['elements'] = $rebuilt;

update_post_meta( 214, '_elementor_data', wp_slash( wp_json_encode( $page ) ) );
update_post_meta( 228, '_elementor_data', get_post_meta( 214, '_elementor_data', true ) );
delete_post_meta( 214, '_elementor_css' );
\Elementor\Plugin::$instance->files_manager->clear_cache();

$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( 214 );
echo str_contains( $html, 'INSURANCE' ) ? "Cards render OK\n" : "Cards still missing\n";