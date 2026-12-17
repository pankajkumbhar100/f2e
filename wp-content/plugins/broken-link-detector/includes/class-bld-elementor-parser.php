<?php
/**
 * Elementor JSON URL extraction.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-url-extractor.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-selector.php';

/**
 * Walk Elementor element tree and collect URLs.
 */
class BLD_Elementor_Parser {

	/**
	 * URL-related setting keys (leaf name).
	 *
	 * @var array<string, bool>
	 */
	private static $url_keys = array(
		'url' => true,
		'href' => true,
	);

	/**
	 * Nested keys that contain a url field.
	 *
	 * @var array<string, bool>
	 */
	private static $link_objects = array(
		'link' => true,
		'image' => true,
		'background_image' => true,
		'background_overlay_image' => true,
		'background_hover_image' => true,
		'button_link' => true,
		'button_url' => true,
		'poster' => true,
		'media' => true,
	);

	/**
	 * Extract from Elementor JSON string.
	 *
	 * @param string  $json JSON.
	 * @param WP_Post $post Post.
	 * @return array<int, array<string, mixed>>
	 */
	public static function extract_from_json( $json, WP_Post $post, array $location_index = array() ) {
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return array();
		}
		$found = array();
		self::walk_elements( $data, $post, 'elements', $found, $location_index );
		return $found;
	}

	/**
	 * Links on flexbox/div/grid containers (tag &lt;a&gt;) that plain post_content often omits.
	 *
	 * @param string  $json JSON.
	 * @param WP_Post $post Post.
	 * @param array   $location_index Location map.
	 * @return array<int, array<string, mixed>>
	 */
	public static function extract_container_links_from_json( $json, WP_Post $post, array $location_index = array() ) {
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return array();
		}
		$found = array();
		self::walk_container_links( $data, $post, 'elements', $found, $location_index );
		return $found;
	}

	/**
	 * @param array<int, mixed> $elements Elements.
	 * @param WP_Post           $post Post.
	 * @param string            $path_prefix Path.
	 * @param array<int, mixed> $found Output.
	 * @param array             $location_index Location index.
	 */
	private static function walk_container_links( array $elements, WP_Post $post, $path_prefix, array &$found, array $location_index = array() ) {
		foreach ( $elements as $index => $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$element_path = $path_prefix . '[' . $index . ']';
			$el_type      = isset( $element['elType'] ) ? (string) $element['elType'] : '';
			$widget_type  = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : $el_type;
			$element_id   = isset( $element['id'] ) ? (string) $element['id'] : '';

			if ( in_array( $el_type, array( 'e-flexbox', 'e-div-block', 'e-grid' ), true ) ) {
				$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
				if ( isset( $settings['link'] ) && is_array( $settings['link'] ) ) {
					$url = self::unwrap_link_url( $settings['link'] );
					if ( null !== $url ) {
						$link_text     = self::link_text_from_element( $element );
						$link_location = BLD_Link_Location::format_by_element_id( $element_id, $location_index );
						self::push_url(
							$url,
							$post,
							$element_path . '.settings.link',
							$widget_type,
							$element_id,
							'href',
							$found,
							$link_text,
							$link_location
						);
					}
				}
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				self::walk_container_links( $element['elements'], $post, $element_path . '.elements', $found, $location_index );
			}
		}
	}

	/**
	 * Recursively walk elements.
	 *
	 * @param array<int, mixed>   $elements Elements.
	 * @param WP_Post             $post Post.
	 * @param string              $path_prefix Path prefix.
	 * @param array<int, mixed>   $found Output records.
	 */
	private static function walk_elements( array $elements, WP_Post $post, $path_prefix, array &$found, array $location_index = array() ) {
		foreach ( $elements as $index => $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}
			$element_path = $path_prefix . '[' . $index . ']';
			$widget_type  = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : ( isset( $element['elType'] ) ? (string) $element['elType'] : 'section' );
			$element_id   = isset( $element['id'] ) ? (string) $element['id'] : '';

			if ( ! empty( $element['settings'] ) && is_array( $element['settings'] ) ) {
				$link_text = self::link_text_from_element( $element );
				self::walk_settings(
					$element['settings'],
					$post,
					$element_path . '.settings',
					$widget_type,
					$element_id,
					$found,
					$link_text,
					$location_index
				);
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				self::walk_elements( $element['elements'], $post, $element_path . '.elements', $found, $location_index );
			}
		}
	}

	/**
	 * Walk settings array for URLs.
	 *
	 * @param array<string, mixed> $settings Settings.
	 * @param WP_Post              $post Post.
	 * @param string               $path Path.
	 * @param string               $widget_type Widget type.
	 * @param string               $element_id Element id.
	 * @param array<int, mixed>    $found Found records.
	 * @param string               $link_text Default label for URLs on this element.
	 */
	private static function walk_settings( array $settings, WP_Post $post, $path, $widget_type, $element_id, array &$found, $link_text = '', array $location_index = array() ) {
		$link_location = BLD_Link_Location::format_by_element_id( $element_id, $location_index );
		foreach ( $settings as $key => $value ) {
			$child_path = $path . '.' . $key;

			if ( is_array( $value ) ) {
				if ( $key === 'link' ) {
					$url = self::unwrap_link_url( $value );
					if ( $url !== null ) {
						self::push_url( $url, $post, $child_path, $widget_type, $element_id, 'href', $found, $link_text, $link_location );
					}
					continue;
				}
				if ( isset( self::$link_objects[ $key ] ) && isset( $value['url'] ) && is_string( $value['url'] ) ) {
					self::push_url( $value['url'], $post, $child_path . '.url', $widget_type, $element_id, 'href', $found, $link_text, $link_location );
				} elseif ( $key === 'slides' && isset( $value[0] ) ) {
					foreach ( $value as $slide_index => $slide ) {
						if ( is_array( $slide ) ) {
							self::walk_settings( $slide, $post, $child_path . '[' . $slide_index . ']', $widget_type, $element_id, $found, $link_text, $location_index );
						}
					}
				} else {
					self::walk_settings( $value, $post, $child_path, $widget_type, $element_id, $found, $link_text, $location_index );
				}
				continue;
			}

			if ( ! is_string( $value ) ) {
				continue;
			}

			if ( isset( self::$url_keys[ $key ] ) ) {
				$attr = ( $key === 'href' ) ? 'href' : 'src';
				self::push_url( $value, $post, $child_path, $widget_type, $element_id, $attr, $found, $link_text, $link_location );
				continue;
			}

			if ( 'background_image' === $key || str_ends_with( $key, '_image' ) ) {
				continue;
			}

			if ( preg_match( '/url\\([\'"]?([^\'")]+)/i', $value, $m ) ) {
				self::push_url( $m[1], $post, $child_path, $widget_type, $element_id, 'style', $found, $link_text, $link_location );
			}
		}
	}

	/**
	 * Label for an Elementor widget (paragraph, layer name, etc.).
	 *
	 * @param array<string, mixed> $element Element node.
	 * @return string
	 */
	private static function link_text_from_element( array $element ) {
		$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
		foreach ( array( 'paragraph', 'title', 'text', 'button_text', 'heading' ) as $key ) {
			if ( ! isset( $settings[ $key ] ) ) {
				continue;
			}
			$text = self::unwrap_setting_string( $settings[ $key ] );
			if ( $text !== '' ) {
				return BLD_URL_Extractor::normalize_link_text( $text );
			}
		}

		if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
			foreach ( $element['elements'] as $child ) {
				if ( ! is_array( $child ) ) {
					continue;
				}
				$child_text = self::link_text_from_element( $child );
				if ( $child_text !== '' ) {
					return $child_text;
				}
			}
		}

		if ( ! empty( $element['editor_settings']['title'] ) && is_string( $element['editor_settings']['title'] ) ) {
			$layer = strtolower( trim( $element['editor_settings']['title'] ) );
			if ( preg_match( '/^nav-(.+)$/', $layer, $matches ) ) {
				return BLD_URL_Extractor::normalize_link_text( $matches[1] );
			}
			$layer_labels = array(
				'about-label'    => 'about',
				'services-label' => 'services',
				'book-label'     => 'book an appointment',
				'book-d-text'    => 'book an appointment',
				'forms-btn-label' => 'patient forms',
				'cta-label'      => 'book an appointment',
			);
			if ( isset( $layer_labels[ $layer ] ) ) {
				return BLD_URL_Extractor::normalize_link_text( $layer_labels[ $layer ] );
			}
			return BLD_URL_Extractor::normalize_link_text( $element['editor_settings']['title'] );
		}
		return '';
	}

	/**
	 * Read plain text from Elementor typed setting values.
	 *
	 * @param mixed $value Setting value.
	 * @return string
	 */
	private static function unwrap_setting_string( $value ) {
		if ( is_string( $value ) ) {
			return trim( wp_strip_all_tags( $value ) );
		}
		if ( ! is_array( $value ) ) {
			return '';
		}
		if ( array_key_exists( 'value', $value ) ) {
			return self::unwrap_setting_string( $value['value'] );
		}
		return '';
	}

	/**
	 * Extract URL string from classic or atomic link props.
	 *
	 * @param array<string, mixed> $value Link setting array.
	 * @return string|null URL or null if not a link value.
	 */
	private static function unwrap_link_url( array $value ) {
		if ( isset( $value['url'] ) && is_string( $value['url'] ) ) {
			return $value['url'];
		}
		$inner = $value;
		if ( isset( $value['value'] ) && is_array( $value['value'] ) ) {
			$inner = $value['value'];
		}
		if ( isset( $inner['destination']['value'] ) && is_string( $inner['destination']['value'] ) ) {
			return $inner['destination']['value'];
		}
		if ( isset( $inner['destination'] ) && is_string( $inner['destination'] ) ) {
			return $inner['destination'];
		}
		return null;
	}

	/**
	 * Push a normalized record.
	 *
	 * @param string            $url URL.
	 * @param WP_Post           $post Post.
	 * @param string            $json_path Path.
	 * @param string            $widget_type Type.
	 * @param string            $element_id Element ID.
	 * @param string            $attribute Attribute.
	 * @param array<int, mixed> $found Found.
	 * @param string            $link_text Visible link label.
	 */
	private static function push_url( $url, WP_Post $post, $json_path, $widget_type, $element_id, $attribute, array &$found, $link_text = '', $link_location = 'Content' ) {
		$selector = BLD_Selector::for_elementor_widget( $widget_type, $element_id, $attribute );
		$kind     = 'elementor';
		if ( str_contains( $json_path, 'image' ) || $attribute === 'src' ) {
			$kind = 'image';
		} elseif ( str_contains( $json_path, 'link' ) || str_contains( $json_path, 'button' ) ) {
			$kind = 'button';
		}

		if ( BLD_URL_Extractor::is_hash_placeholder( $url ) ) {
			$found[] = BLD_URL_Extractor::make_hash_record(
				$post,
				$selector,
				$attribute,
				'elementor_meta',
				$kind,
				array(
					'json_path'   => $json_path,
					'widget_id'   => $element_id,
					'widget_type' => $widget_type,
					'link_text'     => $link_text,
					'link_location' => $link_location,
				)
			);
			return;
		}

		$normalized = BLD_URL_Extractor::normalize_url( $url );
		if ( ! $normalized ) {
			return;
		}

		$found[] = BLD_URL_Extractor::make_record(
			$post,
			$normalized,
			$selector,
			$attribute,
			'elementor_meta',
			$kind,
			array(
				'json_path'     => $json_path,
				'widget_id'     => $element_id,
				'widget_type'   => $widget_type,
				'link_text'     => $link_text,
				'link_location' => $link_location,
			)
		);
	}
}