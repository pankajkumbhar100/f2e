<?php
/**
 * URL replacement in content and Elementor data.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

require_once BLD_PLUGIN_DIR . 'includes/class-bld-backup.php';
require_once BLD_PLUGIN_DIR . 'includes/class-bld-url-extractor.php';

/**
 * Applies replacement instructions.
 */
class BLD_Replacement {

	/**
	 * Process a single replacement row.
	 *
	 * @param array<string, string> $row Row from report.
	 * @return array{status: string, message: string}
	 */
	public static function process_row( array $row ) {
		$post_id = (int) $row['post_id'];
		if ( $post_id <= 0 || ! get_post( $post_id ) ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Post not found.', 'broken-link-detector' ),
			);
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Insufficient permission to edit this post.', 'broken-link-detector' ),
			);
		}

		$original_url = $row['url'];
		$new_url      = esc_url_raw( $row['replace_with'] );
		if ( ! $new_url || ! wp_http_validate_url( $new_url ) ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Invalid replacement URL.', 'broken-link-detector' ),
			);
		}

		$located = self::locate_record( $post_id, $row );
		if ( null === $located ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Could not verify link location on this post.', 'broken-link-detector' ),
			);
		}
		$original_is_placeholder = BLD_URL_Extractor::is_non_http_placeholder_url( $original_url );
		$located_is_placeholder  = ! empty( $located['is_empty_url'] )
			|| ! empty( $located['is_hash_url'] )
			|| BLD_URL_Extractor::is_non_http_placeholder_url( $located['url'] ?? '' );

		if ( $original_is_placeholder xor $located_is_placeholder ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Original URL does not match current content.', 'broken-link-detector' ),
			);
		}
		if ( ! $original_is_placeholder && $located['url'] !== $original_url && rawurldecode( $located['url'] ) !== rawurldecode( $original_url ) ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Original URL does not match current content.', 'broken-link-detector' ),
			);
		}
		$row = array_merge( $row, $located );

		BLD_Backup::backup_post( $post_id );

		if ( $row['storage'] === 'elementor_meta' ) {
			if ( ! ( defined( 'BLD_ELEMENTOR_ENABLED' ) && BLD_ELEMENTOR_ENABLED ) ) {
				return array(
					'status'  => 'skipped',
					'message' => __( 'Elementor replacement is disabled.', 'broken-link-detector' ),
				);
			}
			return self::replace_in_elementor( $post_id, $row, $original_url, $new_url );
		}

		return self::replace_in_post_content( $post_id, $row, $original_url, $new_url );
	}

	/**
	 * Replace URL in post_content HTML.
	 *
	 * @param int                   $post_id Post ID.
	 * @param array<string, string> $row Row.
	 * @param string                $original_url Original.
	 * @param string                $new_url New.
	 * @return array{status: string, message: string}
	 */
	private static function replace_in_post_content( $post_id, array $row, $original_url, $new_url ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Post not found.', 'broken-link-detector' ),
			);
		}

		$html = $post->post_content;
		$updated = self::replace_html_occurrence( $html, $row, $original_url, $new_url );

		if ( ! $updated['success'] ) {
			return array(
				'status'  => 'skipped',
				'message' => $updated['message'],
			);
		}

		$result = wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => $updated['html'],
			),
			true
		);

		if ( is_wp_error( $result ) ) {
			return array(
				'status'  => 'failed',
				'message' => $result->get_error_message(),
			);
		}

		return array(
			'status'  => 'success',
			'message' => __( 'Updated post content.', 'broken-link-detector' ),
		);
	}

	/**
	 * Replace one targeted occurrence in HTML.
	 *
	 * @param string                $html HTML.
	 * @param array<string, string> $row Row meta.
	 * @param string                $original_url Original URL.
	 * @param string                $new_url New URL.
	 * @return array{success: bool, html: string, message: string}
	 */
	private static function replace_html_occurrence( $html, array $row, $original_url, $new_url ) {
		libxml_use_internal_errors( true );
		$document = new DOMDocument();
		$document->loadHTML( '<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
		libxml_clear_errors();

		$xpath    = new DOMXPath( $document );
		$attr     = $row['attribute'] ?: 'href';
		$dom_index = -1;
		$current   = 0;
		$target    = null;

		$kind          = isset( $row['element_kind'] ) ? $row['element_kind'] : '';
		$match_empty   = BLD_URL_Extractor::is_empty_placeholder( $original_url );
		$match_hash    = BLD_URL_Extractor::is_hash_placeholder( $original_url );

		if ( in_array( $attr, array( 'href', 'src', 'srcset', 'data-link', 'formaction' ), true ) ) {
			if ( in_array( $kind, array( 'anchor', 'button' ), true ) && $attr === 'href' ) {
				$query = '//a';
			} elseif ( $kind === 'button' && in_array( $attr, array( 'data-link', 'formaction' ), true ) ) {
				$query = '//button[@' . $attr . '] | //input[@' . $attr . ']';
			} elseif ( $kind === 'image' && $attr === 'src' ) {
				$query = '//img | //picture//source';
			} elseif ( $kind === 'image' ) {
				$query = '//img[@srcset] | //source[@srcset] | //source[@src]';
			} else {
				$query = '//*[@' . $attr . ']';
			}
			$nodes = $xpath->query( $query );
			if ( $nodes ) {
				foreach ( $nodes as $node ) {
					if ( ! ( $node instanceof DOMElement ) ) {
						continue;
					}
					$has_attr = $node->hasAttribute( $attr );
					$value    = $has_attr ? $node->getAttribute( $attr ) : '';
					if ( $attr === 'srcset' ) {
						if ( ! self::srcset_contains_url( $value, $original_url ) ) {
							continue;
						}
					} elseif ( $match_empty ) {
						if ( ! BLD_URL_Extractor::is_empty_attribute_value( $value, $has_attr ) ) {
							continue;
						}
					} elseif ( $match_hash ) {
						if ( ! BLD_URL_Extractor::is_hash_placeholder( $value ) ) {
							continue;
						}
					} elseif ( trim( $value ) !== trim( $original_url ) && rawurldecode( $value ) !== rawurldecode( $original_url ) ) {
						continue;
					}
					$expected_index = isset( $row['dom_index'] ) && $row['dom_index'] !== '' ? (int) $row['dom_index'] : -1;
					if ( $expected_index < 0 ) {
						$target = $node;
						break;
					}
					if ( $current === $expected_index ) {
						$target = $node;
						break;
					}
					$current++;
				}
			}
		}

		if ( ! $target instanceof DOMElement && $attr === 'style' ) {
			$nodes = $xpath->query( '//*[@style]' );
			if ( $nodes ) {
				foreach ( $nodes as $node ) {
					if ( ! ( $node instanceof DOMElement ) ) {
						continue;
					}
					$style = $node->getAttribute( 'style' );
					if ( str_contains( $style, $original_url ) ) {
						$target = $node;
						break;
					}
				}
			}
		}

		if ( ! $target instanceof DOMElement ) {
			return array(
				'success' => false,
				'html'    => $html,
				'message' => __( 'Could not locate the HTML element for this URL.', 'broken-link-detector' ),
			);
		}

		if ( $attr === 'style' ) {
			$style = $target->getAttribute( 'style' );
			$style = str_replace( $original_url, $new_url, $style );
			$target->setAttribute( 'style', $style );
		} elseif ( $attr === 'srcset' ) {
			$srcset = $target->getAttribute( 'srcset' );
			$target->setAttribute( 'srcset', str_replace( $original_url, $new_url, $srcset ) );
		} else {
			$target->setAttribute( $attr, $new_url );
		}

		$new_html = $document->saveHTML();
		return array(
			'success' => true,
			'html'    => $new_html,
			'message' => '',
		);
	}

	/**
	 * Whether srcset contains URL.
	 *
	 * @param string $srcset Srcset.
	 * @param string $url URL.
	 * @return bool
	 */
	private static function srcset_contains_url( $srcset, $url ) {
		foreach ( BLD_URL_Extractor::parse_srcset( $srcset ) as $part ) {
			if ( trim( $part ) === trim( $url ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Replace in Elementor JSON by path.
	 *
	 * @param int                   $post_id Post ID.
	 * @param array<string, string> $row Row.
	 * @param string                $original_url Original.
	 * @param string                $new_url New.
	 * @return array{status: string, message: string}
	 */
	private static function replace_in_elementor( $post_id, array $row, $original_url, $new_url ) {
		$json = get_post_meta( $post_id, '_elementor_data', true );
		if ( ! is_string( $json ) || $json === '' ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Elementor data not found.', 'broken-link-detector' ),
			);
		}

		$data = json_decode( $json, true );
		if ( ! is_array( $data ) ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Invalid Elementor JSON.', 'broken-link-detector' ),
			);
		}

		$path = $row['json_path'];
		if ( $path === '' ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Missing element path for Elementor entry.', 'broken-link-detector' ),
			);
		}

		$current_value = self::get_by_path( $data, $path );
		if ( $current_value === null ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Element path not found in Elementor data.', 'broken-link-detector' ),
			);
		}

		if ( trim( (string) $current_value ) !== trim( $original_url ) && rawurldecode( (string) $current_value ) !== rawurldecode( $original_url ) ) {
			return array(
				'status'  => 'skipped',
				'message' => __( 'Original URL no longer matches Elementor data.', 'broken-link-detector' ),
			);
		}

		$updated = self::set_by_path( $data, $path, $new_url );
		if ( ! $updated ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Could not update Elementor path.', 'broken-link-detector' ),
			);
		}

		$new_json = wp_json_encode( $data );
		if ( ! $new_json ) {
			return array(
				'status'  => 'failed',
				'message' => __( 'Failed encoding Elementor JSON.', 'broken-link-detector' ),
			);
		}

		update_post_meta( $post_id, '_elementor_data', wp_slash( $new_json ) );

		if ( class_exists( '\Elementor\Plugin' ) ) {
			delete_post_meta( $post_id, '_elementor_css' );
		}

		return array(
			'status'  => 'success',
			'message' => __( 'Updated Elementor data.', 'broken-link-detector' ),
		);
	}

	/**
	 * Get value by dot/bracket path (e.g. elements[0].settings.link.url).
	 *
	 * @param array<string, mixed> $data Data.
	 * @param string               $path Path.
	 * @return mixed
	 */
	public static function get_by_path( array $data, $path ) {
		$segments = self::parse_path( $path );
		if ( isset( $segments[0] ) && $segments[0] === 'elements' ) {
			array_shift( $segments );
		}
		$cursor   = $data;
		foreach ( $segments as $segment ) {
			if ( ! is_array( $cursor ) || ! array_key_exists( $segment, $cursor ) ) {
				return null;
			}
			$cursor = $cursor[ $segment ];
		}
		return $cursor;
	}

	/**
	 * Set value by path.
	 *
	 * @param array<string, mixed> $data Data (by reference).
	 * @param string               $path Path.
	 * @param mixed                $value Value.
	 * @return bool
	 */
	public static function set_by_path( array &$data, $path, $value ) {
		$segments = self::parse_path( $path );
		if ( isset( $segments[0] ) && $segments[0] === 'elements' ) {
			array_shift( $segments );
		}
		if ( empty( $segments ) ) {
			return false;
		}
		$cursor = &$data;
		$last   = array_pop( $segments );
		foreach ( $segments as $segment ) {
			if ( ! is_array( $cursor ) || ! array_key_exists( $segment, $cursor ) ) {
				return false;
			}
			$cursor = &$cursor[ $segment ];
		}
		if ( ! is_array( $cursor ) || ! array_key_exists( $last, $cursor ) ) {
			return false;
		}
		$cursor[ $last ] = $value;
		return true;
	}

	/**
	 * Find live record by location metadata.
	 *
	 * @param int                   $post_id Post ID.
	 * @param array<string, string> $row Row.
	 * @return array<string, mixed>|null
	 */
	private static function locate_record( $post_id, array $row ) {
		$records = BLD_URL_Extractor::from_post( $post_id );
		foreach ( $records as $record ) {
			if ( ! empty( $row['location_id'] ) && $record['location_id'] === $row['location_id'] ) {
				return $record;
			}
		}
		foreach ( $records as $record ) {
			if ( $record['url'] === $row['url'] && $record['storage'] === $row['storage'] && $record['json_path'] === $row['json_path'] ) {
				return $record;
			}
		}
		return null;
	}

	/**
	 * Parse path segments.
	 *
	 * @param string $path Path.
	 * @return array<int, string|int>
	 */
	private static function parse_path( $path ) {
		$path    = preg_replace( '/^elements/', 'elements', $path );
		$tokens  = preg_split( '/\\.(?![^\\[]*\\])/', $path );
		$segments = array();
		foreach ( $tokens as $token ) {
			if ( preg_match_all( '/([^\\[\\]]+)|\\[(\\d+)\\]/', $token, $matches, PREG_SET_ORDER ) ) {
				foreach ( $matches as $match ) {
					if ( $match[1] !== '' ) {
						$segments[] = $match[1];
					} elseif ( isset( $match[2] ) ) {
						$segments[] = (int) $match[2];
					}
				}
			}
		}
		return $segments;
	}
}