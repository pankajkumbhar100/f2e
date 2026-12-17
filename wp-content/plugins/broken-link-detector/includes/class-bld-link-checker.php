<?php
/**
 * HTTP link verification.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Checks remote URL status with caching.
 */
class BLD_Link_Checker {

	/**
	 * Classify HTTP or transport result.
	 *
	 * @param int|string $code Status code or error code.
	 * @param bool       $is_error Transport error flag.
	 * @return string working|broken|unverified
	 */
	public static function classify( $code, $is_error = false ) {
		if ( $is_error ) {
			$error_code = (string) $code;
			if ( in_array( $error_code, array( 'http_request_failed', 'timeout', 'ssl_verification_failed' ), true ) ) {
				return 'unverified';
			}
			return 'broken';
		}

		$code = (int) $code;
		if ( $code >= 200 && $code < 400 ) {
			return 'working';
		}
		if ( in_array( $code, array( 403, 405, 429, 999 ), true ) ) {
			return 'unverified';
		}
		if ( $code >= 400 ) {
			return 'broken';
		}
		return 'unverified';
	}

	/**
	 * Check a single URL.
	 *
	 * @param string $url URL.
	 * @return array{code: string|int, label: string, final_url: string}
	 */
	public static function check_url( $url ) {
		$timeout = BLD_Scan_Manager::http_timeout();
		$home    = wp_parse_url( home_url(), PHP_URL_HOST );
		$host    = wp_parse_url( $url, PHP_URL_HOST );
		if ( $home && $host && strtolower( (string) $home ) === strtolower( (string) $host ) ) {
			$timeout = BLD_Scan_Manager::internal_http_timeout();
		}

		$args = array(
			'timeout'     => $timeout,
			'redirection' => 5,
			'sslverify'   => true,
			'user-agent'  => 'BrokenLinkDetector/' . BLD_VERSION . '; ' . home_url( '/' ),
			'headers'     => array(
				'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
			),
		);

		$response = wp_remote_head( $url, $args );

		if ( is_wp_error( $response ) || (int) wp_remote_retrieve_response_code( $response ) === 405 ) {
			$args['method'] = 'GET';
			$response       = wp_remote_get( $url, $args );
		}

		if ( is_wp_error( $response ) ) {
			return array(
				'code'       => $response->get_error_code(),
				'label'      => self::classify( $response->get_error_code(), true ),
				'final_url'  => $url,
			);
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		return array(
			'code'      => $code,
			'label'     => self::classify( $code, false ),
			'final_url' => wp_remote_retrieve_header( $response, 'x-final-url' ) ?: $url,
		);
	}

	/**
	 * Apply cached results to link records and update stats.
	 *
	 * @param array<int, array<string, mixed>> $links Links.
	 * @param array<string, array<string, mixed>> $cache URL cache.
	 * @return array{links: array, stats: array}
	 */
	public static function apply_cache_to_links( array $links, array $cache ) {
		$stats = array(
			'links_total'      => count( $links ),
			'links_working'    => 0,
			'links_broken'     => 0,
			'links_unverified' => 0,
		);

		foreach ( $links as $i => $link ) {
			if ( ! empty( $link['is_hash_url'] ) ) {
				$links[ $i ]['status_code']  = '#';
				$links[ $i ]['status_label'] = 'broken';
			} elseif ( ! empty( $link['is_empty_url'] ) ) {
				$links[ $i ]['status_code']  = 'EMPTY';
				$links[ $i ]['status_label'] = 'broken';
			}

			$url = $link['url'];
			if ( empty( $link['is_empty_url'] ) && empty( $link['is_hash_url'] ) && isset( $cache[ $url ] ) ) {
				$links[ $i ]['status_code']  = (string) $cache[ $url ]['code'];
				$links[ $i ]['status_label'] = $cache[ $url ]['label'];
			}
			switch ( $links[ $i ]['status_label'] ) {
				case 'working':
					$stats['links_working']++;
					break;
				case 'broken':
					$stats['links_broken']++;
					break;
				default:
					$stats['links_unverified']++;
					break;
			}
		}

		return array(
			'links' => $links,
			'stats' => $stats,
		);
	}
}