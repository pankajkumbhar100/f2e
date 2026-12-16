<?php
/**
 * One-off DOM + copy fix for Contact Us page 313. Run from wp root: php .figma-elementor/contact-us-figma/fix-c313.php
 */
require __DIR__ . '/../../wp-load.php';

$post_id = 313;
$p4_id   = 113;

$data = json_decode( get_post_meta( $post_id, '_elementor_data', true ), true );
$p4   = json_decode( get_post_meta( $p4_id, '_elementor_data', true ), true );
if ( ! $data || ! $p4 ) {
	fwrite( STDERR, "Missing elementor data\n" );
	exit( 1 );
}

function &find_by_id( &$els, $id ) {
	foreach ( $els as &$e ) {
		if ( ( $e['id'] ?? '' ) === $id ) {
			return $e;
		}
		if ( ! empty( $e['elements'] ) ) {
			$f = &find_by_id( $e['elements'], $id );
			if ( $f ) {
				return $f;
			}
		}
	}
	$null = null;
	return $null;
}

function deep_clone( $node ) {
	return json_decode( json_encode( $node ), true );
}

function remove_by_id( &$els, $id ) {
	foreach ( $els as $k => &$e ) {
		if ( ( $e['id'] ?? '' ) === $id ) {
			unset( $els[ $k ] );
			$els = array_values( $els );
			return true;
		}
		if ( ! empty( $e['elements'] ) && remove_by_id( $e['elements'], $id ) ) {
			return true;
		}
	}
	return false;
}

function detach_by_id( &$els, $id ) {
	foreach ( $els as $k => &$e ) {
		if ( ( $e['id'] ?? '' ) === $id ) {
			$out = $e;
			unset( $els[ $k ] );
			$els = array_values( $els );
			return $out;
		}
		if ( ! empty( $e['elements'] ) ) {
			$got = detach_by_id( $e['elements'], $id );
			if ( $got ) {
				return $got;
			}
		}
	}
	return null;
}

// --- Replace header + members from p4 ---
$root = &$data[0];
foreach ( $root['elements'] as $ki => &$section ) {
	if ( ( $section['id'] ?? '' ) === '1967715e' ) {
		$section = deep_clone( find_by_id( $p4, '1967715e' ) );
	}
	if ( ( $section['id'] ?? '' ) === '9e0cbd73' ) {
		$section = deep_clone( find_by_id( $p4, '9e0cbd73' ) );
	}
}

// --- Intro: left column = eye, title, paragraph, contact rows; right = form ---
$intro_inner = &find_by_id( $data, '68443624' );
$intro_left  = &find_by_id( $data, '40bca629' );
if ( $intro_inner && $intro_left ) {
	$rows = detach_by_id( $intro_inner['elements'], 'f8fce685' );
	$form = detach_by_id( $intro_inner['elements'], '366e7d90' );

	$p4_p_block = deep_clone( find_by_id( $p4, 'd052cf94' ) );
	if ( $p4_p_block ) {
		$p4_p_block['elements'] = array_values( array_filter(
			$p4_p_block['elements'],
			static fn( $c ) => ( $c['id'] ?? '' ) === 'fd06ac3e'
		) );
		$p1 = &find_by_id( $p4_p_block['elements'], 'fd06ac3e' );
		if ( $p1 ) {
			$p1['settings']['paragraph'] = [
				'$$type' => 'escaped-html',
				'value'  => 'Schedule your visit now for personalized care in a comfortable environment. Your journey to a brighter, healthier smile begins here.',
			];
			$p1['editor_settings'] = [ 'title' => 'intro-p1' ];
		}
		remove_by_id( $intro_left['elements'], 'd052cf94' );
	}

	$new_left = [];
	foreach ( [ 'f8749395', '4395f99b' ] as $cid ) {
		$node = detach_by_id( $intro_left['elements'], $cid );
		if ( $node ) {
			$new_left[] = $node;
		}
	}
	if ( $p4_p_block ) {
		$new_left[] = $p4_p_block;
	}
	if ( $rows ) {
		$new_left[] = $rows;
	}
	$intro_left['elements'] = $new_left;

	$intro_inner['elements'] = [ $intro_left ];
	if ( $form ) {
		$intro_inner['elements'][] = $form;
	}
}

// Remove extra community items.
remove_by_id( $data, '8e3f9034' );
remove_by_id( $data, '554292ae' );

$comm = [
	'Shannon Forest',
	'Wolf Creek Acres',
	'Windmere',
	'Williamsburg',
	'Monroeton',
	'Womack Courts',
	'Woodland Park',
	'Wentworth',
];

$hours_card = [
	[ 'hours-d-1', 'hours-t-1', 'Monday', '8:00am - 5:00pm' ],
	[ 'hours-d-2', 'hours-t-2', 'Wednesday', '8:30am - 5:00pm' ],
	[ 'hours-d-3', 'hours-t-3', 'Thursday', '7:00am - 6:00pm' ],
	[ 'hours-d-4', 'hours-t-4', 'Friday', '8:00am - 2:00pm' ],
	[ 'hours-d-5', 'hours-t-5', 'Saturday', 'Closed' ],
	[ 'hours-d-6', 'hours-t-6', 'Sunday', 'Closed' ],
];

$row_html = static function ( $label, $value ) {
	return '<strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $value );
};

function walk( &$els, $cb ) {
	foreach ( $els as &$e ) {
		$cb( $e );
		if ( ! empty( $e['elements'] ) ) {
			walk( $e['elements'], $cb );
		}
	}
}

$id_titles = [
	'f8749395' => 'intro-eye',
	'4395f99b' => 'intro-title',
	'292b9b40' => 'row-phone-text',
	'1ad3b760' => 'row-mail-text',
	'31c6e387' => 'row-addr-text',
];

walk( $data, function ( &$e ) use ( $comm, $hours_card, $row_html, $id_titles ) {
	$t = $e['editor_settings']['title'] ?? $e['settings']['_title'] ?? '';
	if ( ! $t && isset( $id_titles[ $e['id'] ?? '' ] ) ) {
		$t = $id_titles[ $e['id'] ];
	}
	if ( preg_match( '/^comm-t-(\d+)$/', $t, $m ) ) {
		$i = (int) $m[1];
		if ( $i >= 1 && $i <= 8 ) {
			$e['settings']['paragraph'] = [
				'$$type' => 'escaped-html',
				'value'  => $comm[ $i - 1 ],
			];
		}
	}
	foreach ( $hours_card as [ $d, $tm, $day, $time ] ) {
		if ( $t === $d ) {
			$e['settings']['paragraph'] = [ '$$type' => 'escaped-html', 'value' => $day ];
		}
		if ( $t === $tm ) {
			$e['settings']['paragraph'] = [ '$$type' => 'escaped-html', 'value' => $time ];
		}
	}
	$copy = [
		'f8749395'     => 'Contact Us',
		'intro-eye'    => 'Contact Us',
		'4395f99b'     => 'Get In Touch',
		'intro-title'  => 'Get In Touch',
		'row-phone-text' => $row_html( 'Phone Number', '(336)-342-0889' ),
		'row-mail-text'  => $row_html( 'Email Address', 'info@caringmoderndentistry.com' ),
		'row-addr-text'  => $row_html( 'Our Address', '1109 S Park Dr. Reidsville, NC 27320' ),
		'b8b570ca'     => 'HOME',
		'nav-home'     => 'HOME',
		'd1c11e02'     => 'ABOUT',
		'about-label'  => 'ABOUT',
		'f52b79a2'     => 'SERVICES',
		'services-label' => 'SERVICES',
		'33988b4e'     => 'NEW PATIENTS',
		'nav-patients' => 'NEW PATIENTS',
		'2dddb67f'     => 'PAY YOUR BILL',
		'nav-bill'     => 'PAY YOUR BILL',
		'd31099eb'     => 'CONTACT US',
		'nav-contact'  => 'CONTACT US',
		'3320367a'     => 'BLOG',
		'nav-blog'     => 'BLOG',
		'4df13d7b'     => 'BOOK AN APPOINTMENT',
		'book-label'   => 'BOOK AN APPOINTMENT',
		'8c6322a'      => 'READY TO TRANSFORM YOUR SMILE WITH US?',
		'cta-title'    => 'READY TO TRANSFORM YOUR SMILE WITH US?',
		'46da6bba'     => 'BOOK AN APPOINTMENT',
		'cta-label'    => 'BOOK AN APPOINTMENT',
		'912bbccb'     => 'MEMBERS OF:',
		'members-label'=> 'MEMBERS OF:',
		'15f1d9dc'     => 'Contact Us',
		'hero-title'   => 'Contact Us',
		'e72cf816'     => 'SCROLL TO SEE MORE',
		'scroll-label' => 'SCROLL TO SEE MORE',
	];
	if ( isset( $copy[ $t ] ) ) {
		$val = $copy[ $t ];
		if ( ( $e['widgetType'] ?? '' ) === 'e-heading' ) {
			$e['settings']['title'] = [ '$$type' => 'escaped-html', 'value' => $val ];
		} else {
			$e['settings']['paragraph'] = [ '$$type' => 'escaped-html', 'value' => $val ];
		}
	}
	if ( in_array( $t, [ 'row-phone-text', 'row-mail-text', 'row-addr-text' ], true ) ) {
		$e['settings']['paragraph'] = [ '$$type' => 'escaped-html', 'value' => $copy[ $t ] ];
	}
	if ( $t === '4395f99b' || $t === 'intro-title' ) {
		$e['settings']['title'] = [ '$$type' => 'escaped-html', 'value' => 'Get In Touch' ];
	}
} );

update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "OK: page $post_id updated\n";