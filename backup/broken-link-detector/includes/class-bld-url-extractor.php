<?php
/**
 * Extract URLs from post content and Elementor meta.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-selector.php';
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

		$records = array();

		if ( ! empty( $post->post_content ) ) {
			$records = array_merge( $records, self::from_html( $post->post_content, $post ) );
		}

		return $records;
	}

	/**
	 * Parse HTML content.
	 *
	 * @param string  $html HTML.
	 * @param WP_Post $post Post object.
	 * @return array<int, array<string, mixed>>
	 */
	public static function from_html( $html, WP_Post $post ) {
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
				$kind     = self::looks_like_button( $node ) ? 'button' : 'anchor';
				$has_href = $node->hasAttribute( 'href' );
				$url      = $has_href ? $node->getAttribute( 'href' ) : '';

				if ( self::is_empty_attribute_value( $url, $has_href ) ) {
					$records[] = self::make_empty_record(
						$post,
						$selector,
						'href',
						'post_content',
						$kind,
						array(
							'dom_index' => $link_index,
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
						'dom_index' => $link_index,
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
					$selector = BLD_Selector::for_element( $node, $document );
					$url      = $node->getAttribute( $btn_attr );
					if ( self::is_empty_attribute_value( $url, true ) ) {
						$records[] = self::make_empty_record(
							$post,
							$selector,
							$btn_attr,
							'post_content',
							'button',
							array(
								'dom_index' => $button_index,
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
							'dom_index' => $button_index,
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
		$widget_id = isset( $extra['widget_id'] ) ? (string) $extra['widget_id'] : '';
		$widget_type = isset( $extra['widget_type'] ) ? (string) $extra['widget_type'] : '';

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
	 * Whether a report/check URL is the empty placeholder.
	 *
	 * @param string $url URL value from report.
	 * @return bool
	 */
	public static function is_empty_placeholder( $url ) {
		return trim( (string) $url ) === self::EMPTY_URL_PLACEHOLDER;
	}

	/**
	 * Whether this record should be checked over HTTP.
	 *
	 * @param array<string, mixed> $record Link record.
	 * @return bool
	 */
	public static function should_verify_url( array $record ) {
		if ( ! empty( $record['is_empty_url'] ) ) {
			return false;
		}
		return ! self::is_empty_placeholder( $record['url'] ?? '' );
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