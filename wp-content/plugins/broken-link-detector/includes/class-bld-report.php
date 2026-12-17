<?php
/**
 * Excel report generation and parsing.
 *
 * @package Broken_Link_Detector
 */

defined( 'ABSPATH' ) || exit;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * XLSX report helper.
 */
class BLD_Report {

	const COL_PAGE      = 'A';
	const COL_SELECTOR  = 'B';
	const COL_URL       = 'C';
	const COL_LINK_TEXT     = 'D';
	const COL_LINK_LOCATION = 'E';
	const COL_STATUS        = 'F';
	const COL_REPLACE       = 'G';
	const COL_META_ID       = 'H';
	const COL_POST_ID       = 'I';
	const COL_POST_TYPE     = 'J';
	const COL_STORAGE       = 'K';
	const COL_JSON_PATH     = 'L';
	const COL_ATTRIBUTE     = 'M';
	const COL_DOM_INDEX     = 'N';

	/**
	 * Generate XLSX from link rows.
	 *
	 * @param array<int, array<string, mixed>> $links Links.
	 * @param string                           $scan_id Scan id.
	 * @return string|false File basename on success.
	 */
	public static function generate( array $links, $scan_id ) {
		BLD_Plugin::ensure_reports_dir();

		$links = BLD_URL_Extractor::deduplicate_records( $links );
		$links = self::filter_export_links( $links );

		$spreadsheet = new Spreadsheet();
		$spreadsheet->removeSheetByIndex( 0 );

		$by_type = array();
		foreach ( $links as $link ) {
			$type = $link['post_type'] ?: 'unknown';
			if ( ! isset( $by_type[ $type ] ) ) {
				$by_type[ $type ] = array();
			}
			$by_type[ $type ][] = $link;
		}

		if ( empty( $by_type ) ) {
			$by_type['empty'] = array();
		}

		$sheet_index = 0;
		foreach ( $by_type as $post_type => $rows ) {
			$title = self::sheet_title( $post_type );
			$sheet = new Worksheet( $spreadsheet, $title );
			$spreadsheet->addSheet( $sheet, $sheet_index );
			self::write_sheet_header( $sheet );
			$row_num = 2;
			foreach ( $rows as $row ) {
				self::write_link_row( $sheet, $row_num, $row );
				$row_num++;
			}
			self::hide_metadata_columns( $sheet );
			$sheet_index++;
		}

		$spreadsheet->setActiveSheetIndex( 0 );

		$filename = 'broken-link-report-' . $scan_id . '.xlsx';
		$path     = trailingslashit( BLD_Plugin::reports_dir() ) . $filename;

		try {
			$writer = new Xlsx( $spreadsheet );
			$writer->save( $path );
		} catch ( Exception $e ) {
			return false;
		}

		return $filename;
	}

	/**
	 * Remove working HTTP 200 links from the downloadable report.
	 *
	 * @param array<int, array<string, mixed>> $links Links.
	 * @return array<int, array<string, mixed>>
	 */
	public static function filter_export_links( array $links ) {
		return array_values(
			array_filter(
				$links,
				static function ( $link ) {
					return ! self::is_http_200_link( $link );
				}
			)
		);
	}

	/**
	 * Whether the link resolved to HTTP 200 (excluded from export).
	 *
	 * @param array<string, mixed> $link Link row.
	 * @return bool
	 */
	public static function is_http_200_link( array $link ) {
		if ( ! empty( $link['is_empty_url'] ) || ! empty( $link['is_hash_url'] ) ) {
			return false;
		}
		$code = isset( $link['status_code'] ) ? trim( (string) $link['status_code'] ) : '';
		return $code === '200' || (int) $code === 200;
	}

	/**
	 * Sanitize worksheet title.
	 *
	 * @param string $post_type Post type.
	 * @return string
	 */
	private static function sheet_title( $post_type ) {
		$obj = get_post_type_object( $post_type );
		$label = $obj && ! empty( $obj->labels->name ) ? $obj->labels->name : $post_type;
		$title = preg_replace( '/[\\\\\\/*?:\\[\\]]/', '-', $label );
		$title = mb_substr( $title, 0, 31 );
		return $title ?: 'Sheet';
	}

	/**
	 * Header row.
	 *
	 * @param Worksheet $sheet Sheet.
	 */
	private static function write_sheet_header( Worksheet $sheet ) {
		$headers = array(
			self::COL_PAGE      => __( 'Page Name', 'broken-link-detector' ),
			self::COL_SELECTOR  => __( 'Selector', 'broken-link-detector' ),
			self::COL_URL       => __( 'Link / URL', 'broken-link-detector' ),
			self::COL_LINK_TEXT     => __( 'Link Text', 'broken-link-detector' ),
			self::COL_LINK_LOCATION => __( 'Location', 'broken-link-detector' ),
			self::COL_STATUS        => __( 'Status Code', 'broken-link-detector' ),
			self::COL_REPLACE   => __( 'Replace With', 'broken-link-detector' ),
			self::COL_META_ID   => 'Location ID',
			self::COL_POST_ID   => 'Post ID',
			self::COL_POST_TYPE => 'Post Type',
			self::COL_STORAGE   => 'Storage',
			self::COL_JSON_PATH => 'Element Path',
			self::COL_ATTRIBUTE => 'Attribute',
			self::COL_DOM_INDEX => 'DOM Index',
		);
		foreach ( $headers as $col => $label ) {
			$sheet->setCellValue( $col . '1', $label );
		}
	}

	/**
	 * Write one data row.
	 *
	 * @param Worksheet             $sheet Sheet.
	 * @param int                   $row_num Row number.
	 * @param array<string, mixed>  $link Link data.
	 */
	private static function write_link_row( Worksheet $sheet, $row_num, array $link ) {
		$sheet->setCellValue( self::COL_PAGE . $row_num, $link['page_name'] );
		$sheet->setCellValue( self::COL_SELECTOR . $row_num, $link['selector'] );
		$sheet->setCellValue( self::COL_URL . $row_num, $link['url'] );
		$sheet->setCellValue(
			self::COL_LINK_TEXT . $row_num,
			isset( $link['link_text'] ) ? (string) $link['link_text'] : ''
		);
		$sheet->setCellValue(
			self::COL_LINK_LOCATION . $row_num,
			isset( $link['link_location'] ) ? (string) $link['link_location'] : 'Content'
		);
		$sheet->setCellValue( self::COL_STATUS . $row_num, $link['status_code'] );
		$sheet->setCellValue( self::COL_REPLACE . $row_num, '' );
		$sheet->setCellValue( self::COL_META_ID . $row_num, $link['location_id'] );
		$sheet->setCellValue( self::COL_POST_ID . $row_num, $link['post_id'] );
		$sheet->setCellValue( self::COL_POST_TYPE . $row_num, $link['post_type'] );
		$sheet->setCellValue( self::COL_STORAGE . $row_num, $link['storage'] );
		$sheet->setCellValue( self::COL_JSON_PATH . $row_num, $link['json_path'] );
		$sheet->setCellValue( self::COL_ATTRIBUTE . $row_num, $link['attribute'] );
		$sheet->setCellValue( self::COL_DOM_INDEX . $row_num, isset( $link['dom_index'] ) ? (string) $link['dom_index'] : '' );
	}

	/**
	 * Hide metadata columns.
	 *
	 * @param Worksheet $sheet Sheet.
	 */
	private static function hide_metadata_columns( Worksheet $sheet ) {
		foreach ( array( 'H', 'I', 'J', 'K', 'L', 'M', 'N' ) as $col ) {
			$sheet->getColumnDimension( $col )->setVisible( false );
		}
	}

	/**
	 * Read replacement rows from uploaded workbook.
	 *
	 * @param string $file_path Path.
	 * @return array{rows: array<int, array<string, string>>, errors: array<int, string>}
	 */
	public static function read_replacements( $file_path ) {
		$rows   = array();
		$errors = array();

		try {
			$spreadsheet = IOFactory::load( $file_path );
		} catch ( Exception $e ) {
			return array(
				'rows'   => array(),
				'errors' => array( __( 'Could not read the Excel file.', 'broken-link-detector' ) ),
			);
		}

		foreach ( $spreadsheet->getWorksheetIterator() as $worksheet ) {
			$highest = (int) $worksheet->getHighestRow();
			for ( $r = 2; $r <= $highest; $r++ ) {
				$replace_with = trim( (string) $worksheet->getCell( self::COL_REPLACE . $r )->getValue() );
				if ( $replace_with === '' ) {
					continue;
				}
				if ( ! wp_http_validate_url( $replace_with ) && ! preg_match( '#^/#', $replace_with ) ) {
					$normalized = BLD_URL_Extractor::normalize_url( $replace_with );
					if ( ! $normalized ) {
						$errors[] = sprintf(
							/* translators: 1: worksheet title, 2: row number */
							__( 'Invalid replacement URL on sheet "%1$s" row %2$d.', 'broken-link-detector' ),
							$worksheet->getTitle(),
							$r
						);
						continue;
					}
					$replace_with = $normalized;
				}

				$rows[] = array(
					'location_id'  => trim( (string) $worksheet->getCell( self::COL_META_ID . $r )->getValue() ),
					'post_id'      => trim( (string) $worksheet->getCell( self::COL_POST_ID . $r )->getValue() ),
					'post_type'    => trim( (string) $worksheet->getCell( self::COL_POST_TYPE . $r )->getValue() ),
					'storage'      => trim( (string) $worksheet->getCell( self::COL_STORAGE . $r )->getValue() ),
					'json_path'    => trim( (string) $worksheet->getCell( self::COL_JSON_PATH . $r )->getValue() ),
					'attribute'    => trim( (string) $worksheet->getCell( self::COL_ATTRIBUTE . $r )->getValue() ),
					'url'          => trim( (string) $worksheet->getCell( self::COL_URL . $r )->getValue() ),
					'selector'     => trim( (string) $worksheet->getCell( self::COL_SELECTOR . $r )->getValue() ),
					'dom_index'    => trim( (string) $worksheet->getCell( self::COL_DOM_INDEX . $r )->getValue() ),
					'replace_with' => $replace_with,
					'sheet'        => $worksheet->getTitle(),
					'row'          => (string) $r,
				);
			}
		}

		return array(
			'rows'   => $rows,
			'errors' => $errors,
		);
	}
}