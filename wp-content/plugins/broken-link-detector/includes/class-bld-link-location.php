<?php
/**
 * Map links to page areas (header, footer, content sections) for reports.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Location index from Elementor structure layer names and HTML context.
 */
class BLD_Link_Location {

	/**
	 * @var array{by_element_id: array<string, array{region: string, section: string}>, by_cssid: array<string, array{region: string, section: string}>}
	 */
	private static $empty_index = array(
		'by_element_id' => array(),
		'by_cssid'      => array(),
	);

	/**
	 * Build lookup tables from Elementor JSON.
	 *
	 * @param string $json Elementor document JSON.
	 * @return array{by_element_id: array<string, array{region: string, section: string}>, by_cssid: array<string, array{region: string, section: string}>}
	 */
	public static function build_index_from_json( $json ) {
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return self::$empty_index;
		}

		$index = self::$empty_index;

		self::walk_elements_for_index( $data, $index, 'Content', '' );

		return $index;
	}

	/**
	 * @param array<int, mixed> $elements Elements.
	 * @param array             $index Index (by ref).
	 * @param string            $region Current region.
	 * @param string            $section Current section label.
	 */
	private static function walk_elements_for_index( array $elements, array &$index, $region, $section ) {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$title = strtolower( trim( (string) ( $element['editor_settings']['title'] ?? '' ) ) );
			$tag   = self::element_html_tag( $element );

			$region  = self::resolve_region( $title, $tag, $region );
			$section = self::resolve_section( $title, $region, $section );

			$loc = array(
				'region'  => $region,
				'section' => $section,
			);

			$element_id = isset( $element['id'] ) ? (string) $element['id'] : '';
			if ( $element_id !== '' ) {
				$index['by_element_id'][ $element_id ] = $loc;
			}

			$cssid = self::element_css_id( $element );
			if ( $cssid !== '' ) {
				$index['by_cssid'][ $cssid ] = $loc;
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				self::walk_elements_for_index( $element['elements'], $index, $region, $section );
			}
		}
	}

	/**
	 * @param array<string, mixed> $element Element.
	 * @return string
	 */
	private static function element_html_tag( array $element ) {
		$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
		if ( ! isset( $settings['tag'] ) ) {
			return '';
		}
		$tag = $settings['tag'];
		if ( is_array( $tag ) && isset( $tag['value'] ) ) {
			return strtolower( trim( (string) $tag['value'] ) );
		}
		return strtolower( trim( (string) $tag ) );
	}

	/**
	 * @param array<string, mixed> $element Element.
	 * @return string
	 */
	private static function element_css_id( array $element ) {
		$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
		if ( ! isset( $settings['_cssid'] ) ) {
			return '';
		}
		$cssid = $settings['_cssid'];
		if ( is_array( $cssid ) && isset( $cssid['value'] ) ) {
			return trim( (string) $cssid['value'] );
		}
		return trim( (string) $cssid );
	}

	/**
	 * @param string $title Layer title.
	 * @param string $tag HTML tag.
	 * @param string $current Current region.
	 * @return string
	 */
	private static function resolve_region( $title, $tag, $current ) {
		if ( $tag === 'header' || $tag === 'nav' ) {
			return 'Header';
		}
		if ( $tag === 'footer' ) {
			return 'Footer';
		}

		if ( preg_match( '/^(site-header|header-d|header-m|topbar|navrow|mtop|mrow)\b/', $title ) ) {
			return 'Header';
		}
		if ( preg_match( '/^(site-footer|footer|footer-inner|foot-top|foot-mid|ft-brand|ft-hours|ft-pages|ft-quick|foot-)\b/', $title ) ) {
			return 'Footer';
		}
		if ( preg_match( '/^(hours|pages|quick|legal)\b/', $title ) && $current === 'Footer' ) {
			return 'Footer';
		}

		return $current;
	}

	/**
	 * @param string $title Layer title.
	 * @param string $region Region.
	 * @param string $current Current section.
	 * @return string
	 */
	private static function resolve_section( $title, $region, $current ) {
		$map = array(
			'nav'            => 'Navigation',
			'navrow'         => 'Navigation',
			'nav-inner'      => 'Navigation',
			'book-d'         => 'Book appointment',
			'book-btn'       => 'Book appointment',
			'hero'           => 'Hero',
			'crumb'          => 'Breadcrumb',
			'intro'          => 'Intro',
			'visit'          => 'First visit',
			'cards'          => 'Cards',
			'forms'          => 'Forms',
			'members'        => 'Members',
			'cta'            => 'CTA',
			'forms-btn'      => 'Forms',
			'cta-btn'        => 'CTA',
			'backtop'        => 'Back to top',
			'ft-top'         => 'Back to top',
			'ft-pages'       => 'Pages links',
			'pages'          => 'Pages links',
			'ft-quick'       => 'Quick links',
			'quick'          => 'Quick links',
			'site-header'    => 'Header',
			'site-footer'    => 'Footer',
			'footer-inner'   => 'Footer',
		);

		if ( isset( $map[ $title ] ) ) {
			return $map[ $title ];
		}

		if ( preg_match( '/^nav-/', $title ) ) {
			return 'Navigation';
		}
		if ( preg_match( '/^crumb/', $title ) ) {
			return 'Breadcrumb';
		}
		if ( preg_match( '/^(ft-p|p-home|p-services|p-patients|p-bill|p-contact)\b/', $title ) ) {
			return 'Pages links';
		}
		if ( preg_match( '/^(ft-q|q[1-4])\b/', $title ) ) {
			return 'Quick links';
		}
		if ( preg_match( '/book/', $title ) ) {
			return $region === 'Header' ? 'Book appointment' : 'CTA';
		}

		if ( $current !== '' ) {
			return $current;
		}

		if ( $region === 'Header' ) {
			return 'Navigation';
		}
		if ( $region === 'Footer' ) {
			return 'Footer';
		}

		return 'Content';
	}

	/**
	 * Format location for Excel export.
	 *
	 * @param array{region?: string, section?: string} $loc Location parts.
	 * @return string
	 */
	public static function format( array $loc ) {
		$region  = isset( $loc['region'] ) ? trim( (string) $loc['region'] ) : 'Content';
		$section = isset( $loc['section'] ) ? trim( (string) $loc['section'] ) : '';

		if ( $section === '' || $section === $region ) {
			return $region;
		}

		return $region . ' — ' . $section;
	}

	/**
	 * @param string $element_id Elementor element id.
	 * @param array  $index Location index.
	 * @return string
	 */
	public static function format_by_element_id( $element_id, array $index ) {
		$element_id = trim( (string) $element_id );
		if ( $element_id === '' || empty( $index['by_element_id'][ $element_id ] ) ) {
			return 'Content';
		}
		return self::format( $index['by_element_id'][ $element_id ] );
	}

	/**
	 * Resolve location for a DOM node using Elementor index and HTML context.
	 *
	 * @param DOMElement  $node Node.
	 * @param array       $index Location index.
	 * @param DOMDocument $document Document.
	 * @return string
	 */
	public static function resolve_for_dom_node( DOMElement $node, array $index, DOMDocument $document ) {
		$link_text = trim( wp_strip_all_tags( $node->textContent ) );

		for ( $current = $node; $current instanceof DOMElement; $current = $current->parentNode ) {
			if ( $current->hasAttribute( 'data-id' ) ) {
				$formatted = self::format_by_element_id( $current->getAttribute( 'data-id' ), $index );
				if ( $formatted !== 'Content' ) {
					return self::refine_anchor_location( $formatted, $link_text );
				}
			}
			if ( $current->hasAttribute( 'id' ) ) {
				$cssid = trim( $current->getAttribute( 'id' ) );
				if ( $cssid !== '' && ! empty( $index['by_cssid'][ $cssid ] ) ) {
					return self::refine_anchor_location( self::format( $index['by_cssid'][ $cssid ] ), $link_text );
				}
			}
		}

		$from_order = self::resolve_from_preceding_data_id( $node, $document, $index, $link_text );
		if ( $from_order !== '' ) {
			return $from_order;
		}

		return self::refine_anchor_location( 'Content', $link_text );
	}

	/**
	 * Use the nearest preceding data-id widget in flattened HTML (plain Elementor content).
	 *
	 * @param DOMElement  $node Anchor node.
	 * @param DOMDocument $document Document.
	 * @param array       $index Location index.
	 * @return string
	 */
	private static function resolve_from_preceding_data_id( DOMElement $node, DOMDocument $document, array $index, $link_text = '' ) {
		if ( empty( $index['by_element_id'] ) ) {
			return '';
		}

		$html      = $document->saveHTML();
		$node_html = $document->saveHTML( $node );
		if ( ! is_string( $html ) || ! is_string( $node_html ) || $node_html === '' ) {
			return '';
		}

		$pos = strpos( $html, $node_html );
		if ( $pos === false ) {
			return '';
		}

		$before = substr( $html, 0, $pos );
		if ( ! preg_match_all( '/data-id="([a-f0-9]{6,})"/', $before, $matches ) ) {
			if ( trim( $before ) !== '' && ! preg_match( '/data-id="/', $before ) ) {
				return self::refine_anchor_location( 'Header — Navigation', $link_text );
			}
			return '';
		}

		$last_id = end( $matches[1] );
		if ( ! is_string( $last_id ) ) {
			return '';
		}

		$formatted = self::format_by_element_id( $last_id, $index );

		return self::refine_anchor_location( $formatted, $link_text );
	}

	/**
	 * Adjust guesses using visible anchor text (plain post content lacks layer wrappers).
	 *
	 * @param string $location Formatted location.
	 * @param string $link_text Anchor text.
	 * @return string
	 */
	public static function refine_anchor_location( $location, $link_text ) {
		$text = strtolower( trim( wp_strip_all_tags( (string) $link_text ) ) );
		if ( $text === '' ) {
			return $location;
		}

		if ( str_contains( $location, 'Hero' ) && $text === 'home' ) {
			return 'Content — Breadcrumb';
		}

		if ( str_contains( $location, 'Header' ) && preg_match( '/^(book an appointment|book appointment)/', $text ) ) {
			return 'Header — Book appointment';
		}

		if ( $location === 'Footer' ) {
			if ( preg_match( '/(book an appointment|book appointment)/', $text ) ) {
				return 'Content — CTA';
			}
		}

		if ( $location === 'Footer' || str_starts_with( $location, 'Footer —' ) ) {
			if ( preg_match( '/^(home|services|new patients|pay your bill|contact)/', $text ) ) {
				return 'Footer — Pages links';
			}
			if ( preg_match( '/(insurance|financing|specials|reviews)/', $text ) ) {
				return 'Footer — Quick links';
			}
			if ( preg_match( '/back to top/', $text ) ) {
				return 'Footer — Back to top';
			}
		}

		if ( str_contains( $location, 'Forms' ) || preg_match( '/(patient forms|download)/', $text ) ) {
			return 'Content — Forms';
		}

		if ( preg_match( '/(book an appointment|transform your smile)/', $text ) ) {
			return 'Content — CTA';
		}

		return $location;
	}
}