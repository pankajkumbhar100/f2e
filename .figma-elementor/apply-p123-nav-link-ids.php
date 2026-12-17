<?php
/**
 * Add anchor links (#) and dedicated HTML ids (_cssid) to menu + button links on p1, p2, p3.
 * Run: php .figma-elementor/apply-p123-nav-link-ids.php
 */
require __DIR__ . '/../wp-load.php';

$pages = [
	71  => [ 'slug' => 'p1', 'root' => '1ddcfbb2' ],
	88  => [ 'slug' => 'p2', 'root' => '1ebee40d' ],
	105 => [ 'slug' => 'p3', 'root' => '1ebee40d' ],
];

/** Layer title → id suffix (without page prefix). */
$title_to_suffix = [
	'nav-home'      => 'nav-home',
	'nav-patients'  => 'nav-patients',
	'nav-bill'      => 'nav-bill',
	'nav-contact'   => 'nav-contact',
	'nav-blog'      => 'nav-blog',
	'nav-about'     => 'nav-about',
	'nav-services'  => 'nav-services',
	'book-d'        => 'btn-book-appointment',
	'book-btn'      => 'btn-book-appointment',
	'forms-btn'     => 'btn-patient-forms',
	'cta-btn'       => 'btn-cta-appointment',
	'crumb-home'    => 'breadcrumb-home',
	'ft-top'        => 'back-to-top',
	'backtop'       => 'back-to-top',
	'ft-p1'         => 'footer-home',
	'p-home'        => 'footer-home',
	'ft-p2'         => 'footer-services',
	'p-services'    => 'footer-services',
	'ft-p3'         => 'footer-new-patients',
	'p-patients'    => 'footer-new-patients',
	'ft-p4'         => 'footer-pay-bill',
	'p-bill'        => 'footer-pay-bill',
	'ft-p5'         => 'footer-contact',
	'p-contact'     => 'footer-contact',
	'ft-q1'         => 'footer-quick-insurance',
	'q1'            => 'footer-quick-insurance',
	'ft-q2'         => 'footer-quick-financing',
	'q2'            => 'footer-quick-financing',
	'ft-q3'         => 'footer-quick-specials',
	'q3'            => 'footer-quick-specials',
	'ft-q4'         => 'footer-quick-reviews',
	'q4'            => 'footer-quick-reviews',
];

$flexbox_link_titles = [
	'nav-about',
	'nav-services',
	'book-d',
	'book-btn',
	'forms-btn',
	'cta-btn',
	'backtop',
];

function fe_make_link( string $destination ): array {
	return [
		'$$type' => 'link',
		'value'  => [
			'destination' => [
				'$$type' => 'url',
				'value'  => $destination,
			],
			'tag'       => [
				'$$type' => 'string',
				'value'  => 'a',
			],
			'isTargetBlank' => [
				'$$type'  => 'boolean',
				'value'   => false,
			],
		],
	];
}

function fe_make_cssid( string $id ): array {
	return [
		'$$type' => 'string',
		'value'  => $id,
	];
}

function fe_apply_link_ids( array &$elements, array $config, int &$count ): void {
	foreach ( $elements as &$el ) {
		$title = $el['editor_settings']['title'] ?? '';
		if ( $title && isset( $config['title_to_suffix'][ $title ] ) ) {
			$suffix  = $config['title_to_suffix'][ $title ];
			$css_id  = $config['prefix'] . '-' . $suffix;
			$dest    = ( 'back-to-top' === $suffix ) ? '#' . $config['root'] : '#';
			$is_flex = ( $el['elType'] ?? '' ) === 'e-flexbox'
				&& in_array( $title, $config['flexbox_link_titles'], true );

			if ( $is_flex || ( ( $el['widgetType'] ?? '' ) === 'e-paragraph' ) ) {
				$el['settings']['link']   = fe_make_link( $dest );
				$el['settings']['_cssid'] = fe_make_cssid( $css_id );
				if ( $is_flex ) {
					$el['settings']['tag'] = [
						'$$type' => 'string',
						'value'  => 'a',
					];
				}
				++$count;
			}
		}
		if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
			fe_apply_link_ids( $el['elements'], $config, $count );
		}
	}
}

foreach ( $pages as $post_id => $meta ) {
	$raw  = get_post_meta( $post_id, '_elementor_data', true );
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) || empty( $data ) ) {
		fwrite( STDERR, "Skip post $post_id: no elementor data\n" );
		continue;
	}

	$config = [
		'prefix'              => $meta['slug'],
		'root'                => $meta['root'],
		'title_to_suffix'     => $title_to_suffix,
		'flexbox_link_titles' => $flexbox_link_titles,
	];
	$count  = 0;
	fe_apply_link_ids( $data, $config, $count );

	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );

	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->db->save_plain_text( $post_id );
	}

	echo "Updated post {$meta['slug']} ($post_id): $count link/id targets\n";
}

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Done.\n";