<?php
/**
 * CSS selector generation for DOM nodes.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds a reasonably specific CSS selector for a DOM element.
 */
class BLD_Selector {

	/**
	 * Generate selector for a DOMElement.
	 *
	 * @param DOMElement $element Element.
	 * @param DOMDocument $document Document (for uniqueness context).
	 * @return string
	 */
	public static function for_element( DOMElement $element, DOMDocument $document ) {
		if ( $element->hasAttribute( 'id' ) ) {
			$id = $element->getAttribute( 'id' );
			if ( $id !== '' && preg_match( '/^[a-zA-Z][\\w\\-.:]*$/', $id ) ) {
				return '#' . self::css_escape( $id );
			}
		}

		$path = array();
		$node = $element;

		while ( $node instanceof DOMElement && $node->parentNode instanceof DOMElement ) {
			$segment = strtolower( $node->tagName );

			$class = $node->getAttribute( 'class' );
			if ( $class !== '' ) {
				$classes = preg_split( '/\\s+/', trim( $class ) );
				$classes = array_slice( array_filter( $classes ), 0, 2 );
				foreach ( $classes as $cls ) {
					if ( preg_match( '/^[a-zA-Z_][\\w-]*$/', $cls ) ) {
						$segment .= '.' . self::css_escape( $cls );
					}
				}
			}

			$parent = $node->parentNode;
			$index  = 1;
			foreach ( $parent->childNodes as $sibling ) {
				if ( ! ( $sibling instanceof DOMElement ) ) {
					continue;
				}
				if ( $sibling->isSameNode( $node ) ) {
					$segment .= ':nth-of-type(' . $index . ')';
					break;
				}
				if ( strtolower( $sibling->tagName ) === strtolower( $node->tagName ) ) {
					$index++;
				}
			}

			$path[] = $segment;
			if ( count( $path ) >= 6 ) {
				break;
			}
			$node = $parent;
		}

		$path = array_reverse( $path );
		return implode( ' > ', $path );
	}

	/**
	 * Escape identifier for CSS selector (simplified).
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	private static function css_escape( $value ) {
		return preg_replace( '/([^a-zA-Z0-9_-])/', '\\\\$1', $value );
	}

	/**
	 * Elementor-facing selector hint.
	 *
	 * @param string $widget_type Widget type slug.
	 * @param string $element_id  Elementor element id.
	 * @param string $attribute   Attribute name.
	 * @return string
	 */
	public static function for_elementor_widget( $widget_type, $element_id, $attribute ) {
		$type = sanitize_html_class( $widget_type );
		$id   = preg_replace( '/[^a-z0-9]/i', '', $element_id );
		return sprintf(
			'.elementor-widget-%s[data-id="%s"] [%s]',
			$type,
			$id,
			$attribute
		);
	}
}