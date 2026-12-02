<?php
/**
 * Import sources: TablePress tables and CSV files.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads import data into tables of text cells. The source data is never changed.
 *
 * A table is an array with the keys "name", "description", and "rows".
 * The first row is the header row.
 *
 * @since 0.1.0
 */
final class Import_Source {

	/**
	 * TablePress post type for table data.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const TABLEPRESS_POST_TYPE = 'tablepress_table';

	/**
	 * Maximum number of rows that one import reads.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_ROWS = 5000;

	/**
	 * Maximum number of columns that one import reads.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_COLUMNS = 20;

	/**
	 * Maximum CSV file size, in bytes.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_CSV_BYTES = 2097152;

	/**
	 * Returns a summary of each TablePress table in the database.
	 *
	 * The function reads the posts directly, so it works when TablePress is inactive.
	 * TablePress 1.x through 3.x store each table as a tablepress_table post.
	 * The table name is post_title, the description is post_excerpt,
	 * and post_content is a JSON array of rows.
	 *
	 * @since 0.1.0
	 *
	 * @return array[] {
	 *     Tables.
	 *
	 *     @type int    $post_id  Post ID of the table.
	 *     @type string $table_id TablePress table ID, or an empty string when it is not known.
	 *     @type string $name     Table name.
	 *     @type int    $rows     Number of rows.
	 * }
	 */
	public static function get_tablepress_tables(): array {
		$posts = get_posts(
			array(
				'post_type'      => self::TABLEPRESS_POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'private', 'pending', 'future' ),
				'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Admin-only list. The user must see every table to choose the directory tables.
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		$table_ids = array_flip( self::get_tablepress_id_map() );
		$tables    = array();

		foreach ( $posts as $post ) {
			$rows     = self::decode_tablepress_rows( $post->post_content );
			$tables[] = array(
				'post_id'  => $post->ID,
				'table_id' => isset( $table_ids[ $post->ID ] ) ? (string) $table_ids[ $post->ID ] : '',
				'name'     => $post->post_title,
				'rows'     => count( $rows ),
			);
		}

		return $tables;
	}

	/**
	 * Returns one TablePress table, or null when the post is not a TablePress table.
	 *
	 * @since 0.1.0
	 *
	 * @param int $post_id Post ID of the table.
	 * @return array|null Table.
	 */
	public static function read_tablepress_table( int $post_id ) {
		$post = get_post( $post_id );

		if ( ! $post instanceof \WP_Post || self::TABLEPRESS_POST_TYPE !== $post->post_type ) {
			return null;
		}

		return array(
			'name'        => $post->post_title,
			'description' => $post->post_excerpt,
			'rows'        => self::limit_rows( self::decode_tablepress_rows( $post->post_content ) ),
			'hidden_rows' => self::get_tablepress_hidden_rows( $post->ID ),
		);
	}

	/**
	 * Returns the indexes of the rows that are hidden in TablePress, starting at 0.
	 *
	 * TablePress stores visibility in the _tablepress_table_visibility post meta as JSON,
	 * such as {"rows":[1,0,1],"columns":[1,1]}. A 0 means hidden.
	 *
	 * @since 0.1.0
	 *
	 * @param int $post_id Post ID of the table.
	 * @return int[]
	 */
	private static function get_tablepress_hidden_rows( int $post_id ): array {
		$meta = get_post_meta( $post_id, '_tablepress_table_visibility', true );
		$data = is_string( $meta ) ? json_decode( $meta, true ) : $meta;

		if ( ! is_array( $data ) || ! isset( $data['rows'] ) || ! is_array( $data['rows'] ) ) {
			return array();
		}

		$hidden = array();

		foreach ( array_values( $data['rows'] ) as $index => $is_visible ) {
			if ( 0 === (int) $is_visible ) {
				$hidden[] = $index;
			}
		}

		return $hidden;
	}

	/**
	 * Returns the rows of a CSV file as one table.
	 *
	 * @since 0.1.0
	 *
	 * @param string $path Path to the uploaded temporary file.
	 * @return array|\WP_Error Table, or an error when the file cannot be read.
	 */
	public static function read_csv( string $path ) {
		// The import reads the temporary upload once and does not keep it. wp_handle_upload() would store it in the media folder.
		$handle = fopen( $path, 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Read-only stream of a temporary upload.

		if ( false === $handle ) {
			return new \WP_Error( 'lobbyboard_csv_unreadable', __( 'The CSV file could not be read.', 'lobbyboard' ) );
		}

		$rows      = array();
		$row_count = 0;

		while ( $row_count < self::MAX_ROWS ) {
			// An empty escape character follows RFC 4180, as spreadsheet programs do.
			$row = fgetcsv( $handle, 0, ',', '"', '' );

			if ( false === $row ) {
				break;
			}

			$rows[] = array_map( 'strval', array_slice( $row, 0, self::MAX_COLUMNS ) );
			++$row_count;
		}

		fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closes the stream above.

		if ( isset( $rows[0][0] ) ) {
			// Remove a UTF-8 byte order mark from the first cell.
			$rows[0][0] = (string) preg_replace( '/^\xEF\xBB\xBF/', '', $rows[0][0] );
		}

		if ( count( $rows ) < 2 ) {
			return new \WP_Error( 'lobbyboard_csv_empty', __( 'The CSV file needs a header row and at least one data row.', 'lobbyboard' ) );
		}

		return array(
			'name'        => '',
			'description' => '',
			'rows'        => $rows,
		);
	}

	/**
	 * Returns the TablePress table ID to post ID map from the tablepress_tables option.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, int>
	 */
	private static function get_tablepress_id_map(): array {
		$option = get_option( 'tablepress_tables' );
		$data   = is_string( $option ) ? json_decode( $option, true ) : $option;

		if ( ! is_array( $data ) || ! isset( $data['table_post'] ) || ! is_array( $data['table_post'] ) ) {
			return array();
		}

		return array_map( 'intval', $data['table_post'] );
	}

	/**
	 * Returns the rows of TablePress JSON content as arrays of strings.
	 *
	 * @since 0.1.0
	 *
	 * @param string $content JSON content.
	 * @return array[] Rows. An empty array when the content is not valid.
	 */
	private static function decode_tablepress_rows( string $content ): array {
		$data = json_decode( $content, true );

		if ( ! is_array( $data ) ) {
			return array();
		}

		$rows = array();

		foreach ( $data as $row ) {
			if ( is_array( $row ) ) {
				$rows[] = array_map(
					static function ( $cell ) {
						return is_scalar( $cell ) ? (string) $cell : '';
					},
					array_slice( array_values( $row ), 0, self::MAX_COLUMNS )
				);
			}
		}

		return $rows;
	}

	/**
	 * Returns the first MAX_ROWS rows.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $rows Rows.
	 * @return array[]
	 */
	private static function limit_rows( array $rows ): array {
		return array_slice( $rows, 0, self::MAX_ROWS );
	}
}
