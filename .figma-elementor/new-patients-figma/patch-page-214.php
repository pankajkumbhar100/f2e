<?php
/**
 * Phase B patch: insert cards section, media, Manrope font keys.
 * Run: php .figma-elementor/new-patients-figma/patch-page-214.php
 */
require __DIR__ . '/../../wp-load.php';

function regen_ids( array &$els ): void {
	foreach ( $els as &$el ) {
		$el['id'] = substr( bin2hex( random_bytes( 4 ) ), 0, 8 );
		if ( ! empty( $el['elements'] ) ) {
			regen_ids( $el['elements'] );
		}
	}
}

function deep_replace_font( array &$el ): void {
	$j = wp_json_encode( $el );
	if ( false === $j ) {
		return;
	}
	$j       = str_replace( '"Avenir"', '"Manrope"', $j );
	$j       = str_replace( '"Avenir Next"', '"Manrope"', $j );
	$decoded = json_decode( $j, true );
	if ( is_array( $decoded ) ) {
		$el = $decoded;
	}
}

function sideload_theme_file( string $basename ): int {
	$path = get_template_directory() . '/assets/images/' . $basename;
	if ( ! file_exists( $path ) ) {
		throw new RuntimeException( "Missing theme file: $basename" );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp  = wp_tempnam( $basename );
	copy( $path, $tmp );
	$file = [
		'name'     => $basename,
		'tmp_name' => $tmp,
	];
	$id = media_handle_sideload( $file, 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		throw new RuntimeException( $id->get_error_message() );
	}
	return (int) $id;
}

function find_in_tree( array $els, string $id ): ?array {
	foreach ( $els as $el ) {
		if ( ( $el['id'] ?? '' ) === $id ) {
			return $el;
		}
		if ( ! empty( $el['elements'] ) ) {
			$r = find_in_tree( $el['elements'], $id );
			if ( $r ) {
				return $r;
			}
		}
	}
	return null;
}

function &find_by_id_ref( array &$els, string $id ) {
	foreach ( $els as &$el ) {
		if ( ( $el['id'] ?? '' ) === $id ) {
			return $el;
		}
		if ( ! empty( $el['elements'] ) ) {
			$r = &find_by_id_ref( $el['elements'], $id );
			if ( $r !== null ) {
				return $r;
			}
		}
	}
	$null = null;
	return $null;
}

$post_id = 214;
$p4      = json_decode( get_post_meta( 113, '_elementor_data', true ), true );
$page    = json_decode( get_post_meta( $post_id, '_elementor_data', true ), true );
if ( ! $p4 || ! $page ) {
	fwrite( STDERR, "Bad elementor JSON\n" );
	exit( 1 );
}

// Skip if cards section already inserted.
foreach ( $page[0]['elements'] as $sec ) {
	if ( ( $sec['editor_settings']['title'] ?? '' ) === 'cards' ) {
		echo "Cards section already present.\n";
		exit( 0 );
	}
}

$cards_src = find_in_tree( $p4[0]['elements'], '647ab78a' );
if ( ! $cards_src ) {
	fwrite( STDERR, "cards row not found in p4\n" );
	exit( 1 );
}
$cards = json_decode( wp_json_encode( $cards_src ), true );
$cards_wrap = [ &$cards ];
regen_ids( $cards_wrap );
deep_replace_font( $cards );

function npf_set_card_titles( array &$els, array $titles ): void {
	$map = [ 'card-a-title' => 0, 'card-b-title' => 1, 'card-c-title' => 2 ];
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $map[ $name ] ) ) {
			$idx = $map[ $name ];
			if ( isset( $el['settings']['title']['value'] ) ) {
				$el['settings']['title']['value'] = $titles[ $idx ];
			} elseif ( isset( $el['settings']['paragraph']['value'] ) ) {
				$el['settings']['paragraph']['value'] = $titles[ $idx ];
			}
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_set_card_titles( $el['elements'], $titles );
		}
	}
}
$titles = [ 'INSURANCE & BILLING', 'FINANCING OPTIONS', 'NEW PATIENT SPECIALS' ];
npf_set_card_titles( $cards, $titles );

foreach ( [ 'Union(2).svg', 'Union.svg', 'Union(1).svg' ] as $f ) {
	try {
		$icon_ids[] = sideload_theme_file( $f );
	} catch ( Exception $e ) {
		$icon_ids[] = 0;
		fwrite( STDERR, "Icon sideload failed $f: " . $e->getMessage() . "\n" );
	}
}
function npf_apply_card_icons( array &$els, array $icon_map, array $icon_ids ): void {
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $icon_map[ $name ] ) && ( $el['widgetType'] ?? '' ) === 'e-svg' ) {
			$aid = $icon_ids[ $icon_map[ $name ] ] ?? 0;
			if ( $aid ) {
				$el['settings']['svg'] = [
					'$$type' => 'image',
					'value'  => [
						'id' => [ '$$type' => 'number', 'value' => $aid ],
					],
				];
			}
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_apply_card_icons( $el['elements'], $icon_map, $icon_ids );
		}
	}
}
$icon_map = [ 'card-a-icon' => 0, 'card-b-icon' => 1, 'card-c-icon' => 2 ];
npf_apply_card_icons( $cards, $icon_map, $icon_ids );

$cards_section = [
	'id'              => substr( bin2hex( random_bytes( 4 ) ), 0, 8 ),
	'elType'          => 'e-div-block',
	'settings'        => [
		'classes' => [ 'npf-cards-overlap', 'npf-cards-section' ],
	],
	'elements'        => [
		[
			'id'              => substr( bin2hex( random_bytes( 4 ) ), 0, 8 ),
			'elType'          => 'e-flexbox',
			'settings'        => [ 'classes' => [ 'npf-inner', 'npf-cards-row' ] ],
			'elements'        => [ $cards ],
			'editor_settings' => [ 'title' => 'cards-inner' ],
			'version'         => '0.0',
		],
	],
	'editor_settings' => [ 'title' => 'cards' ],
	'version'         => '0.0',
];

$root = &$page[0];
$out  = [];
foreach ( $root['elements'] as $sec ) {
	$out[] = $sec;
	if ( ( $sec['id'] ?? '' ) === '1f6d27b0' ) {
		$out[] = $cards_section;
	}
}
$root['elements'] = $out;

try {
	$hero_id = sideload_theme_file( 'new_patient_bg.webp' );
} catch ( Exception $e ) {
	$hero_id = 215;
}
$hero = &find_by_id_ref( $root['elements'], '206b6243' );
if ( $hero ) {
	$hero['settings']['background_image'] = [
		'id'  => $hero_id,
		'url' => wp_get_attachment_url( $hero_id ),
	];
}

$logo_map = [
	'logo-society' => 323,
	'logo-aap'     => 326,
	'logo-nc'      => 324,
	'logo-agd'     => 325,
	'logo-ada'     => 324,
];
function npf_fix_member_logos( array &$els, array $logo_map ): void {
	foreach ( $els as &$el ) {
		$name = $el['editor_settings']['title'] ?? '';
		if ( isset( $logo_map[ $name ] ) && ( $el['widgetType'] ?? '' ) === 'e-image' ) {
			$aid = $logo_map[ $name ];
			if ( isset( $el['settings']['image']['value']['src']['value']['id'] ) ) {
				$el['settings']['image']['value']['src']['value']['id']['value'] = $aid;
			}
		}
		if ( ! empty( $el['elements'] ) ) {
			npf_fix_member_logos( $el['elements'], $logo_map );
		}
	}
}
npf_fix_member_logos( $root['elements'], $logo_map );

$photo = &find_by_id_ref( $root['elements'], '9aad9979' );
if ( $photo ) {
	$photo['settings']['classes'] = [ 'npf-photo-overlap' ];
}

deep_replace_font( $root );

update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $page ) ) );
delete_post_meta( $post_id, '_elementor_css' );
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "OK post $post_id hero=$hero_id icons=" . implode( ',', $icon_ids ) . "\n";