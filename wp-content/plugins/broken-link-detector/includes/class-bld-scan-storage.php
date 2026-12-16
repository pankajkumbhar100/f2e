<?php
/**
 * File-backed scan data (avoids huge wp_options payloads).
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Session files under uploads/broken-link-detector/sessions/{id}/.
 */
class BLD_Scan_Storage {

	const LINKS_FILE = 'links.jsonl';
	const URLS_FILE  = 'urls.txt';
	const CACHE_FILE = 'url-cache.json';

	/**
	 * Session directory path.
	 *
	 * @param string $session_id Session id.
	 * @return string
	 */
	public static function session_dir( $session_id ) {
		$session_id = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $session_id );
		return trailingslashit( BLD_Plugin::reports_dir() ) . 'sessions/' . $session_id;
	}

	/**
	 * Create a new session directory.
	 *
	 * @return string Session id.
	 */
	public static function create_session() {
		BLD_Plugin::ensure_reports_dir();
		$session_id = gmdate( 'YmdHis' ) . '-' . wp_generate_password( 6, false, false );
		$dir        = self::session_dir( $session_id );
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
		return $session_id;
	}

	/**
	 * Append link records as JSON lines.
	 *
	 * @param string                    $session_id Session id.
	 * @param array<int, array<string, mixed>> $records Records.
	 */
	public static function append_links( $session_id, array $records ) {
		if ( empty( $records ) ) {
			return;
		}
		$path = self::session_dir( $session_id ) . '/' . self::LINKS_FILE;
		$buf  = '';
		foreach ( $records as $record ) {
			$line = wp_json_encode( $record );
			if ( $line ) {
				$buf .= $line . "\n";
			}
		}
		file_put_contents( $path, $buf, FILE_APPEND | LOCK_EX );
	}

	/**
	 * Load all link records (used when building the report).
	 *
	 * @param string $session_id Session id.
	 * @return array<int, array<string, mixed>>
	 */
	public static function read_links( $session_id ) {
		$path = self::session_dir( $session_id ) . '/' . self::LINKS_FILE;
		if ( ! is_readable( $path ) ) {
			return array();
		}

		$links = array();
		$fh    = fopen( $path, 'rb' );
		if ( ! $fh ) {
			return array();
		}
		while ( ( $line = fgets( $fh ) ) !== false ) {
			$line = trim( $line );
			if ( $line === '' ) {
				continue;
			}
			$row = json_decode( $line, true );
			if ( is_array( $row ) ) {
				$links[] = $row;
			}
		}
		fclose( $fh );
		return $links;
	}

	/**
	 * Write unique URL queue (one URL per line).
	 *
	 * @param string        $session_id Session id.
	 * @param array<string> $urls URLs.
	 */
	public static function write_url_queue( $session_id, array $urls ) {
		$path = self::session_dir( $session_id ) . '/' . self::URLS_FILE;
		file_put_contents( $path, implode( "\n", array_values( $urls ) ) . "\n", LOCK_EX );
	}

	/**
	 * Read full URL queue.
	 *
	 * @param string $session_id Session id.
	 * @return array<int, string>
	 */
	public static function read_url_queue( $session_id ) {
		$path = self::session_dir( $session_id ) . '/' . self::URLS_FILE;
		if ( ! is_readable( $path ) ) {
			return array();
		}
		$lines = file( $path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
		return is_array( $lines ) ? array_values( $lines ) : array();
	}

	/**
	 * Load URL status cache.
	 *
	 * @param string $session_id Session id.
	 * @return array<string, array<string, mixed>>
	 */
	public static function load_url_cache( $session_id ) {
		$path = self::session_dir( $session_id ) . '/' . self::CACHE_FILE;
		if ( ! is_readable( $path ) ) {
			return array();
		}
		$data = json_decode( (string) file_get_contents( $path ), true );
		return is_array( $data ) ? $data : array();
	}

	/**
	 * Merge and persist URL cache.
	 *
	 * @param string                              $session_id Session id.
	 * @param array<string, array<string, mixed>> $new_entries New entries.
	 */
	public static function merge_url_cache( $session_id, array $new_entries ) {
		if ( empty( $new_entries ) ) {
			return;
		}
		$cache = self::load_url_cache( $session_id );
		foreach ( $new_entries as $url => $entry ) {
			$cache[ $url ] = $entry;
		}
		$path = self::session_dir( $session_id ) . '/' . self::CACHE_FILE;
		file_put_contents( $path, wp_json_encode( $cache ), LOCK_EX );
	}
}