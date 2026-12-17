<?php
/**
 * Extract URLs from post content and Elementor meta.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-selector.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-link-location.php';
if ( defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) {
	require_once BLD_PLUGIN_DIR . 'includes/class-bld-elementor-parser.php';
}

/**
 * URL extraction from WordPress posts.
 */
class BLD_URL_Extractor {

	/**
	 * Placeholder shown in reports for missing/empty URL attribute values.
	 */
	const EMPTY_URL_PLACEHOLDER = '(empty)';

	/**
	 * Extract all link records from a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array<int, array<string, mixed>>
	 */
	public static function from_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return array();
		}

		$records        = array();
		$location_index = array(
			'by_element_id' => array(),
			'by_cssid'      => array(),
		);
		$elementor_json   = '';

		if ( defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) {
			$elementor_json = get_post_meta( $post_id, '_elementor_data', true );
			if ( is_string( $elementor_json ) && $elementor_json !== '' ) {
				$location_index = BLD_Link_Location::build_index_from_json( $elementor_json );
			}
		}

		if ( ! empty( $post->post_content ) ) {
			$records = array_merge( $records, self::from_html( $post->post_content, $post, $location_index ) );
		}

		$elementor_builder = get_post_meta( $post_id, '_elementor_edit_mode', true ) === 'builder';
		$has_content       = trim( (string) $post->post_content ) !== '';

		if ( $elementor_json !== '' && defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) {
			if ( $elementor_builder && $has_content ) {
				// Paragraph/button links are in post_content; container &lt;a&gt; flexboxes often are not.
				$records = array_merge(
					$records,
					BLD_Elementor_Parser::extract_container_links_from_json( $elementor_json, $post, $location_index )
				);
			} else {
				$records = array_merge(
					$records,
					BLD_Elementor_Parser::extract_from_json( $elementor_json, $post, $location_index )
				);
			}
		}

		return self::deduplicate_records( $records );
	}

	/**
	 * Collapse duplicate rows for the same page/link (e.g. repeated anchors, mirrored markup).
	 *
	 * @param array<int, array<string, mixed>> $records Link records.
	 * @return array<int, array<string, mixed>>
	 */
	public static function deduplicate_records( array $records ) {
		if ( count( $records ) < 2 ) {
			return $records;
		}

		$unique = array();

		foreach ( $records as $record ) {
			$key = self::dedupe_key( $record );
			if ( ! isset( $unique[ $key ] ) ) {
				$unique[ $key ] = $record;
				continue;
			}
			$unique[ $key ] = self::prefer_record( $unique[ $key ], $record );
		}

		return array_values( $unique );
	}

	/**
	 * Identity for "same" user-facing link on a page.
	 *
	 * @param array<string, mixed> $record Link record.
	 * @return string
	 */
	public static function dedupe_key( array $record ) {
		$post_id = (int) ( $record['post_id'] ?? 0 );
		$url     = (string) ( $record['url'] ?? '' );
		$text    = self::normalize_dedupe_link_text( $record );
		$area    = strtolower( trim( (string) ( $record['link_location'] ?? '' ) ) );
		$attr    = strtolower( trim( (string) ( $record['attribute'] ?? '' ) ) );

		$parts = array( (string) $post_id, $url, $text, $area );

		// Image / style URLs rarely have link text; keep distinct targets on the page.
		if ( $text === '' && in_array( $attr, array( 'src', 'srcset', 'style' ), true ) ) {
			$parts[] = $attr;
			$parts[] = (string) ( $record['selector'] ?? '' );
			$parts[] = (string) ( $record['dom_index'] ?? -1 );
		}

		return implode( "\x1e", $parts );
	}

	/**
	 * Normalize labels so "nav-about", "ABOUT", and "about" dedupe together.
	 *
	 * @param array<string, mixed> $record Link record.
	 * @return string
	 */
	public static function normalize_dedupe_link_text( array $record ) {
		$text = strtolower( self::normalize_link_text( (string) ( $record['link_text'] ?? '' ) ) );
		if ( preg_match( '/^nav-(.+)$/', $text, $matches ) ) {
			$text = $matches[1];
		}

		$aliases = array(
			'about-label'    => 'about',
			'services-label' => 'services',
			'book-label'     => 'book an appointment',
			'book-d-text'    => 'book an appointment',
		);
		if ( isset( $aliases[ $text ] ) ) {
			$text = $aliases[ $text ];
		}

		return $text;
	}

	/**
	 * Choose the record that is easiest to locate for replacements and reports.
	 *
	 * @param array<string, mixed> $a Candidate.
	 * @param array<string, mixed> $b Candidate.
	 * @return array<string, mixed>
	 */
	private static function prefer_record( array $a, array $b ) {
		$score = static function ( array $record ) {
			$points = 0;
			if ( ( $record['storage'] ?? '' ) === 'post_content' ) {
				$points += 20;
			}
			if ( ! empty( $record['selector'] ) ) {
				$points += 10;
			}
			if ( ! empty( $record['widget_id'] ) ) {
				$points += 5;
			}
			if ( isset( $record['dom_index'] ) && (int) $record['dom_index'] >= 0 ) {
				$points += 1;
			}
			return $points;
		};

		return $score( $a ) >= $score( $b ) ? $a : $b;
	}

	/**
	 * Parse HTML content.
	 *
	 * @param string  $html HTML.
	 * @param WP_Post $post Post object.
	 * @param array   $location_index Elementor location map from BLD_Link_Location::build_index_from_json().
	 * @return array<int, array<string, mixed>>
	 */
	public static function from_html( $html, WP_Post $post, array $location_index = array() ) {
		$records = array();

		if ( trim( $html ) === '' ) {
			return $records;
		}

		libxml_use_internal_errors( true );
		$document = new DOMDocument();
		$wrapped    = '<?xml encoding="utf-8" ?>' . $html;
		$document->loadHTML( $wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
		libxml_clear_errors();

		$xpath = new DOMXPath( $document );

		// Anchor tags (including empty or missing href).
		$anchors = $xpath->query( '//a' );
		if ( $anchors ) {
			$link_index = 0;
			foreach ( $anchors as $node ) {
				if ( ! ( $node instanceof DOMElement ) ) {
					continue;
				}
				$selector = BLD_Selector::for_element( $node, $document );
				$kind      = self::looks_like_button( $node ) ? 'button' : 'anchor';
				$has_href  = $node->hasAttribute( 'href' );
				$url       = $has_href ? $node->getAttribute( 'href' ) : '';
				$link_text     = self::link_text_from_node( $node, 'href' );
				$link_location = self::link_location_for_node( $node, $document, $location_index );

				if ( self::is_empty_attribute_value( $url, $has_href ) ) {
					$records[] = self::make_empty_record(
						$post,
						$selector,
						'href',
						'post_content',
						$kind,
						array(
							'dom_index'     => $link_index,
							'link_text'     => $link_text,
							'link_location' => $link_location,
						)
					);
					$link_index++;
					continue;
				}

				if ( self::is_hash_placeholder( $url ) ) {
					$records[] = self::make_hash_record(
						$post,
						$selector,
						'href',
						'post_content',
						$kind,
						array(
							'dom_index'     => $link_index,
							'link_text'     => $link_text,
							'link_location' => $link_location,
						)
					);
					$link_index++;
					continue;
				}

				$normalized = self::normalize_url( $url );
				if ( ! $normalized ) {
					$link_index++;
					continue;
				}
				$records[] = self::make_record(
					$post,
					$normalized,
					$selector,
					'href',
					'post_content',
					$kind,
					array(
						'dom_index'     => $link_index,
						'link_text'     => $link_text,
						'link_location' => $link_location,
					)
				);
				$link_index++;
			}
		}

		// Button / submit elements with link attributes (including empty).
		$buttons = $xpath->query( '//button | //input[@type="button" or @type="submit"]' );
		if ( $buttons ) {
			$button_index = 0;
			foreach ( $buttons as $node ) {
				if ( ! ( $node instanceof DOMElement ) ) {
					continue;
				}
				foreach ( array( 'formaction', 'data-link' ) as $btn_attr ) {
					if ( ! $node->hasAttribute( $btn_attr ) ) {
						continue;
					}
					$selector  = BLD_Selector::for_element( $node, $document );
					$url       = $node->getAttribute( $btn_attr );
					$link_text     = self::link_text_from_node( $node, $btn_attr );
					$link_location = self::link_location_for_node( $node, $document, $location_index );
					if ( self::is_empty_attribute_value( $url, true ) ) {
						$records[] = self::make_empty_record(
							$post,
							$selector,
							$btn_attr,
							'post_content',
							'button',
							array(
								'dom_index'     => $button_index,
								'link_text'     => $link_text,
								'link_location' => $link_location,
							)
						);
						continue;
					}
					if ( self::is_hash_placeholder( $url ) ) {
						$records[] = self::make_hash_record(
							$post,
							$selector,
							$btn_attr,
							'post_content',
							'button',
							array(
								'dom_index'     => $button_index,
								'link_text'     => $link_text,
								'link_location' => $link_location,
							)
						);
						continue;
					}
					$normalized = self::normalize_url( $url );
					if ( ! $normalized ) {
						continue;
					}
					$records[] = self::make_record(
						$post,
						$normalized,
						$selector,
						$btn_attr,
						'post_content',
						'button',
						array(
							'dom_index'     => $button_index,
							'link_text'     => $link_text,
							'link_location' => $link_location,
						)
					);
				}
				$button_index++;
			}
		}

		// Images (including empty or missing src).
		$images = $xpath->query( '//img' );
		if ( $images ) {
			$img_index = 0;
			foreach ( $images as $node ) {
				if ( ! ( $node instanceof DOMElement ) ) {
					continue;
				}
				$selector = BLD_Selector::for_element( $node, $document );
				$has_src  = $node->hasAttribute( 'src' );
				$src      = $has_src ? $node->getAttribute( 'src' ) : '';

				if ( self::is_empty_attribute_value( $src, $has_src ) ) {
					$records[] = self::make_empty_record(
						$post,
						$selector,
						'src',
						'post_content',
						'image',
						array(
							'dom_index' => $img_index,
						)
					);
				} elseif ( self::is_hash_placeholder( $src ) ) {
					$records[] = self::make_hash_record(
						$post,
						$selector,
						'src',
						'post_content',
						'image',
						array(
							'dom_index' => $img_index,
						)
					);
				} else {
					$normalized = self::normalize_url( $src );
					if ( $normalized ) {
						$records[] = self::make_record(
							$post,
							$normalized,
							$selector,
							'src',
							'post_content',
							'image',
							array(
								'dom_index' => $img_index,
							)
						);
					}
				}

				if ( $node->hasAttribute( 'srcset' ) ) {
					foreach ( self::parse_srcset( $node->getAttribute( 'srcset' ) ) as $srcset_url ) {
						$normalized = self::normalize_url( $srcset_url );
						if ( ! $normalized ) {
							continue;
						}
						$records[] = self::make_record(
							$post,
							$normalized,
							$selector,
							'srcset',
							'post_content',
							'image',
							array(
								'dom_index' => $img_index,
							)
						);
					}
				}
				$img_index++;
			}
		}

		// picture/source elements.
		$sources = $xpath->query( '//picture//source[@srcset or @src]' );
		if ( $sources ) {
			$source_index = 0;
			foreach ( $sources as $node ) {
				if ( ! ( $node instanceof DOMElement ) ) {
					continue;
				}
				$selector = BLD_Selector::for_element( $node, $document );
				if ( $node->hasAttribute( 'src' ) ) {
					$url = $node->getAttribute( 'src' );
					if ( self::is_empty_attribute_value( $url, true ) ) {
						$records[] = self::make_empty_record(
							$post,
							$selector,
							'src',
							'post_content',
							'image',
							array(
								'dom_index' => $source_index,
							)
						);
					} else {
						$normalized = self::normalize_url( $url );
						if ( $normalized ) {
							$records[] = self::make_record(
								$post,
								$normalized,
								$selector,
								'src',
								'post_content',
								'image',
								array(
									'dom_index' => $source_index,
								)
							);
						}
					}
				}
				$source_index++;
			}
		}

		// Inline background-image in style attributes.
		$styled = $xpath->query( '//*[@style]' );
		if ( $styled ) {
			foreach ( $styled as $node ) {
				if ( ! ( $node instanceof DOMElement ) ) {
					continue;
				}
				$style = $node->getAttribute( 'style' );
				if ( preg_match_all( '/background(?:-image)?\\s*:\\s*url\\([\'"]?([^\'")]+)[\'"]?\\)/i', $style, $matches ) ) {
					$selector = BLD_Selector::for_element( $node, $document );
					foreach ( $matches[1] as $bg_url ) {
						$normalized = self::normalize_url( $bg_url );
						if ( ! $normalized ) {
							continue;
						}
						$records[] = self::make_record(
							$post,
							$normalized,
							$selector,
							'style',
							'post_content',
							'background',
							array()
						);
					}
				}
			}
		}

		return $records;
	}

	/**
	 * Build a link record.
	 *
	 * @param WP_Post               $post Post.
	 * @param string                $url URL.
	 * @param string                $selector Selector.
	 * @param string                $attribute Attribute.
	 * @param string                $storage Storage key.
	 * @param string                $element_kind Kind.
	 * @param array<string, mixed>  $extra Extra meta.
	 * @return array<string, mixed>
	 */
	public static function make_record( WP_Post $post, $url, $selector, $attribute, $storage, $element_kind, array $extra = array() ) {
		$path = isset( $extra['json_path'] ) ? (string) $extra['json_path'] : '';
		$dom_index = isset( $extra['dom_index'] ) ? (int) $extra['dom_index'] : -1;
		$widget_id   = isset( $extra['widget_id'] ) ? (string) $extra['widget_id'] : '';
		$widget_type = isset( $extra['widget_type'] ) ? (string) $extra['widget_type'] : '';
		$link_text     = isset( $extra['link_text'] ) ? self::normalize_link_text( (string) $extra['link_text'] ) : '';
		$link_location = isset( $extra['link_location'] ) ? trim( (string) $extra['link_location'] ) : 'Content';

		$location_key = md5(
			implode(
				'|',
				array(
					$post->ID,
					$storage,
					$path,
					$selector,
					$attribute,
					$url,
					(string) $dom_index,
					$widget_id,
				)
			)
		);

		return array(
			'location_id'   => $location_key,
			'post_id'       => (int) $post->ID,
			'post_type'     => $post->post_type,
			'page_name'     => get_the_title( $post ),
			'url'           => $url,
			'link_text'     => $link_text,
			'link_location' => $link_location,
			'selector'      => $selector,
			'attribute'     => $attribute,
			'storage'       => $storage,
			'element_kind'  => $element_kind,
			'json_path'     => $path,
			'dom_index'     => $dom_index,
			'widget_id'     => $widget_id,
			'widget_type'   => $widget_type,
			'status_code'   => '',
			'status_label'  => 'pending',
			'is_empty_url'  => false,
			'is_hash_url'   => false,
		);
	}

	/**
	 * Record for an element with a missing or empty URL attribute.
	 *
	 * @param WP_Post              $post Post.
	 * @param string               $selector Selector.
	 * @param string               $attribute Attribute name.
	 * @param string               $storage Storage.
	 * @param string               $element_kind Kind.
	 * @param array<string, mixed> $extra Extra.
	 * @return array<string, mixed>
	 */
	public static function make_empty_record( WP_Post $post, $selector, $attribute, $storage, $element_kind, array $extra = array() ) {
		$record = self::make_record(
			$post,
			self::EMPTY_URL_PLACEHOLDER,
			$selector,
			$attribute,
			$storage,
			$element_kind,
			$extra
		);
		$record['is_empty_url']  = true;
		$record['status_code']   = 'EMPTY';
		$record['status_label']  = 'broken';
		return $record;
	}

	/**
	 * Record for a placeholder hash link (href="#").
	 *
	 * @param WP_Post              $post Post.
	 * @param string               $selector Selector.
	 * @param string               $attribute Attribute name.
	 * @param string               $storage Storage.
	 * @param string               $element_kind Kind.
	 * @param array<string, mixed> $extra Extra.
	 * @return array<string, mixed>
	 */
	public static function make_hash_record( WP_Post $post, $selector, $attribute, $storage, $element_kind, array $extra = array() ) {
		$record = self::make_record(
			$post,
			'#',
			$selector,
			$attribute,
			$storage,
			$element_kind,
			$extra
		);
		$record['is_hash_url']   = true;
		$record['status_code']   = '#';
		$record['status_label']  = 'broken';
		return $record;
	}

	/**
	 * Whether a report/check URL is the empty placeholder.
	 *
	 * @param string $url URL value from report.
	 * @return bool
	 */
	public static function is_empty_placeholder( $url ) {
		return trim( (string) $url ) === self::EMPTY_URL_PLACEHOLDER;
	}

	/**
	 * Whether the URL is a lone hash placeholder (#), not an in-page fragment (#section).
	 *
	 * @param string $url Raw or report URL.
	 * @return bool
	 */
	public static function is_hash_placeholder( $url ) {
		$url = trim( html_entity_decode( (string) $url, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		return $url === '#';
	}

	/**
	 * Empty or hash placeholder URLs that are reported as broken without HTTP checks.
	 *
	 * @param string $url URL from report or attribute.
	 * @return bool
	 */
	public static function is_non_http_placeholder_url( $url ) {
		return self::is_empty_placeholder( $url ) || self::is_hash_placeholder( $url );
	}

	/**
	 * Whether this record should be checked over HTTP.
	 *
	 * @param array<string, mixed> $record Link record.
	 * @return bool
	 */
	public static function should_verify_url( array $record ) {
		if ( ! empty( $record['is_empty_url'] ) || ! empty( $record['is_hash_url'] ) ) {
			return false;
		}
		return ! self::is_non_http_placeholder_url( $record['url'] ?? '' );
	}

	/**
	 * Whether an HTML attribute value counts as empty.
	 *
	 * @param string $value Attribute value.
	 * @param bool   $has_attribute Whether the attribute is present.
	 * @return bool
	 */
	public static function is_empty_attribute_value( $value, $has_attribute ) {
		if ( ! $has_attribute ) {
			return true;
		}
		return trim( (string) $value ) === '';
	}

	/**
	 * Visible label for an anchor/button (for reports).
	 *
	 * @param DOMElement $node Element.
	 * @param string     $attribute URL attribute being scanned.
	 * @return string
	 */
	public static function link_text_from_node( DOMElement $node, $attribute ) {
		if ( in_array( $attribute, array( 'src', 'srcset' ), true ) ) {
			$alt = trim( $node->getAttribute( 'alt' ) );
			return self::normalize_link_text( $alt );
		}

		$text = trim( preg_replace( '/\s+/u', ' ', $node->textContent ) );
		if ( $text !== '' ) {
			return self::normalize_link_text( $text );
		}

		foreach ( array( 'aria-label', 'title', 'id' ) as $attr ) {
			$value = trim( $node->getAttribute( $attr ) );
			if ( $value !== '' ) {
				return self::normalize_link_text( $value );
			}
		}

		if ( strtolower( $node->tagName ) === 'input' ) {
			return self::normalize_link_text( (string) $node->getAttribute( 'value' ) );
		}

		return '';
	}

	/**
	 * Resolve header/footer/content location for a DOM node.
	 *
	 * @param DOMElement  $node Node.
	 * @param DOMDocument $document Document.
	 * @param array       $location_index Location index.
	 * @return string
	 */
	public static function link_location_for_node( DOMElement $node, DOMDocument $document, array $location_index ) {
		if ( empty( $location_index['by_element_id'] ) && empty( $location_index['by_cssid'] ) ) {
			return 'Content';
		}
		return BLD_Link_Location::resolve_for_dom_node( $node, $location_index, $document );
	}

	/**
	 * Trim and cap link text for export.
	 *
	 * @param string $text Raw text.
	 * @return string
	 */
	public static function normalize_link_text( $text ) {
		$text = trim( wp_strip_all_tags( html_entity_decode( (string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
		if ( $text === '' ) {
			return '';
		}
		if ( mb_strlen( $text ) > 500 ) {
			return mb_substr( $text, 0, 497 ) . '...';
		}
		return $text;
	}

	/**
	 * Normalize and filter URLs.
	 *
	 * @param string $url Raw URL.
	 * @return string|false
	 */
	public static function normalize_url( $url ) {
		$url = trim( html_entity_decode( $url, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( $url === '' || $url === '#' ) {
			return false;
		}
		$lower = strtolower( $url );
		if ( str_starts_with( $lower, 'mailto:' ) || str_starts_with( $lower, 'tel:' ) || str_starts_with( $lower, 'javascript:' ) || str_starts_with( $lower, 'data:' ) ) {
			return false;
		}
		if ( preg_match( '#^//#', $url ) ) {
			$url = 'https:' . $url;
		}
		if ( ! preg_match( '#^https?://#i', $url ) ) {
			$url = self::resolve_relative( $url );
		}
		$url = esc_url_raw( $url );
		if ( ! $url || ! wp_http_validate_url( $url ) ) {
			return false;
		}
		return $url;
	}

	/**
	 * Resolve relative URL against home.
	 *
	 * @param string $url Relative URL.
	 * @return string
	 */
	private static function resolve_relative( $url ) {
		if ( str_starts_with( $url, '/' ) ) {
			return home_url( $url );
		}
		return home_url( '/' . ltrim( $url, '/' ) );
	}

	/**
	 * Parse srcset attribute values.
	 *
	 * @param string $srcset Srcset string.
	 * @return array<int, string>
	 */
	public static function parse_srcset( $srcset ) {
		$urls = array();
		$parts = explode( ',', $srcset );
		foreach ( $parts as $part ) {
			$part = trim( $part );
			if ( $part === '' ) {
				continue;
			}
			$tokens = preg_split( '/\\s+/', $part );
			if ( ! empty( $tokens[0] ) ) {
				$urls[] = $tokens[0];
			}
		}
		return $urls;
	}

	/**
	 * Heuristic: anchor styled as button.
	 *
	 * @param DOMElement $node Node.
	 * @return bool
	 */
	private static function looks_like_button( DOMElement $node ) {
		$class = strtolower( $node->getAttribute( 'class' ) );
		return str_contains( $class, 'button' ) || str_contains( $class, 'btn' ) || str_contains( $class, 'elementor-button' );
	}
}