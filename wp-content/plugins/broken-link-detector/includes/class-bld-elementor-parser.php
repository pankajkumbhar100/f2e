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
	public static function extract_from_json( $json, WP_Post $post ) {
		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return array();
		}
		$found = array();
		self::walk_elements( $data, $post, 'elements', $found );
		return $found;
	}

	/**
	 * Recursively walk elements.
	 *
	 * @param array<int, mixed>   $elements Elements.
	 * @param WP_Post             $post Post.
	 * @param string              $path_prefix Path prefix.
	 * @param array<int, mixed>   $found Output records.
	 */
	private static function walk_elements( array $elements, WP_Post $post, $path_prefix, array &$found ) {
		foreach ( $elements as $index => $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}
			$element_path = $path_prefix . '[' . $index . ']';
			$widget_type  = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : ( isset( $element['elType'] ) ? (string) $element['elType'] : 'section' );
			$element_id   = isset( $element['id'] ) ? (string) $element['id'] : '';

			if ( ! empty( $element['settings'] ) && is_array( $element['settings'] ) ) {
				self::walk_settings(
					$element['settings'],
					$post,
					$element_path . '.settings',
					$widget_type,
					$element_id,
					$found
				);
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				self::walk_elements( $element['elements'], $post, $element_path . '.elements', $found );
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
	 */
	private static function walk_settings( array $settings, WP_Post $post, $path, $widget_type, $element_id, array &$found ) {
		foreach ( $settings as $key => $value ) {
			$child_path = $path . '.' . $key;

			if ( is_array( $value ) ) {
				if ( isset( self::$link_objects[ $key ] ) && isset( $value['url'] ) && is_string( $value['url'] ) ) {
					self::push_url( $value['url'], $post, $child_path . '.url', $widget_type, $element_id, 'href', $found );
				} elseif ( $key === 'slides' && isset( $value[0] ) ) {
					foreach ( $value as $slide_index => $slide ) {
						if ( is_array( $slide ) ) {
							self::walk_settings( $slide, $post, $child_path . '[' . $slide_index . ']', $widget_type, $element_id, $found );
						}
					}
				} else {
					self::walk_settings( $value, $post, $child_path, $widget_type, $element_id, $found );
				}
				continue;
			}

			if ( ! is_string( $value ) ) {
				continue;
			}

			if ( isset( self::$url_keys[ $key ] ) ) {
				$attr = ( $key === 'href' ) ? 'href' : 'src';
				self::push_url( $value, $post, $child_path, $widget_type, $element_id, $attr, $found );
				continue;
			}

			if ( 'background_image' === $key || str_ends_with( $key, '_image' ) ) {
				continue;
			}

			if ( preg_match( '/url\\([\'"]?([^\'")]+)/i', $value, $m ) ) {
				self::push_url( $m[1], $post, $child_path, $widget_type, $element_id, 'style', $found );
			}
		}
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
	 */
	private static function push_url( $url, WP_Post $post, $json_path, $widget_type, $element_id, $attribute, array &$found ) {
		$normalized = BLD_URL_Extractor::normalize_url( $url );
		if ( ! $normalized ) {
			return;
		}
		$selector = BLD_Selector::for_elementor_widget( $widget_type, $element_id, $attribute );
		$kind     = 'elementor';
		if ( str_contains( $json_path, 'image' ) || $attribute === 'src' ) {
			$kind = 'image';
		} elseif ( str_contains( $json_path, 'link' ) || str_contains( $json_path, 'button' ) ) {
			$kind = 'button';
		}

		$found[] = BLD_URL_Extractor::make_record(
			$post,
			$normalized,
			$selector,
			$attribute,
			'elementor_meta',
			$kind,
			array(
				'json_path'   => $json_path,
				'widget_id'   => $element_id,
				'widget_type' => $widget_type,
			)
		);
	}
}