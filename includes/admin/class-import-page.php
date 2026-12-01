<?php
/**
 * Import screen.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Runs the import steps: choose a source, map columns, preview, and import.
 *
 * The state between steps is kept in a transient for the current user for one hour.
 *
 * @since 0.1.0
 */
final class Import_Page {

	/**
	 * Admin page slug.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const SLUG = 'lobbyboard-import';

	/**
	 * Hook suffix of the screen, set when the menu is added.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public static $hook_suffix = '';

	/**
	 * Registers the admin-post actions.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_actions() {
		add_action( 'admin_post_lobbyboard_import_source', array( self::class, 'handle_source' ) );
		add_action( 'admin_post_lobbyboard_import_map', array( self::class, 'handle_map' ) );
		add_action( 'admin_post_lobbyboard_import_run', array( self::class, 'handle_run' ) );
		add_action( 'admin_post_lobbyboard_import_sample', array( self::class, 'handle_sample' ) );
	}

	/**
	 * Enqueues the import styles on the Import screen only.
	 *
	 * @since 0.1.0
	 *
	 * @param string $hook_suffix Current admin screen hook suffix.
	 * @return void
	 */
	public static function enqueue_assets( $hook_suffix ) {
		if ( '' !== self::$hook_suffix && self::$hook_suffix === $hook_suffix ) {
			wp_enqueue_style( 'lobbyboard-admin-import', LOBBYBOARD_URL . 'assets/css/admin-import.css', array(), LOBBYBOARD_VERSION );
		}
	}

	/**
	 * Saves the chosen source and redirects to the mapping step.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function handle_source() {
		self::verify_request( 'lobbyboard_import_source' );

		$source = isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verify_request() checks the nonce.
		$tables = 'csv' === $source ? self::read_uploaded_csv() : self::read_selected_tables();

		if ( is_wp_error( $tables ) ) {
			self::redirect( 'source', $tables->get_error_code() );
		}

		$include_section = 'csv' === $source;
		$mappings        = array();

		foreach ( $tables as $table ) {
			$mappings[] = Import_Plan::guess_mapping( $table['rows'][0] ?? array(), $include_section );
		}

		self::save_state(
			array(
				'source'          => $source,
				'include_section' => $include_section,
				'tables'          => $tables,
				'mappings'        => $mappings,
			)
		);
		self::redirect( 'map' );
	}

	/**
	 * Saves the column mappings and redirects to the preview.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function handle_map() {
		self::verify_request( 'lobbyboard_import_map' );
		$state = self::get_state();

		if ( null === $state ) {
			self::redirect( 'source', 'expired' );
		}

		$fields    = array_keys( Import_Plan::get_fields( $state['include_section'] ) );
		$submitted = isset( $_POST['mapping'] ) && is_array( $_POST['mapping'] ) ? wp_unslash( $_POST['mapping'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- verify_request() checks the nonce. Each value is checked against an allowlist below.

		foreach ( $state['tables'] as $table_index => $table ) {
			$mapping = array();

			foreach ( array_keys( $table['rows'][0] ?? array() ) as $column ) {
				$value              = isset( $submitted[ $table_index ][ $column ] ) ? sanitize_key( (string) $submitted[ $table_index ][ $column ] ) : '';
				$mapping[ $column ] = in_array( $value, $fields, true ) ? $value : '';
			}

			if ( ! in_array( 'company', $mapping, true ) ) {
				$state['mappings'][ $table_index ] = $mapping;
				self::save_state( $state );
				self::redirect( 'map', 'no_company' );
			}

			$state['mappings'][ $table_index ] = $mapping;
		}

		self::save_state( $state );
		self::redirect( 'preview' );
	}

	/**
	 * Runs the import and redirects to the report.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function handle_run() {
		self::verify_request( 'lobbyboard_import_run' );
		$state = self::get_state();

		if ( null === $state || empty( $state['tables'] ) ) {
			self::redirect( 'source', 'expired' );
		}

		$report = Import_Runner::run( Import_Plan::build( $state['tables'], $state['mappings'] ) );

		self::save_state( array( 'report' => $report ) );
		self::redirect( 'done' );
	}

	/**
	 * Sends the sample CSV file.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function handle_sample() {
		self::verify_request( 'lobbyboard_import_sample' );

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="lobbyboard-sample.csv"' );

		$rows = array(
			array( 'section', 'company', 'suite', 'contact', 'phone', 'ext', 'email' ),
			array( 'Accounting', 'Example Accounting LLC', '110', 'Janice Cook', '(361) 555-1234', '', 'janice@example.com' ),
			array( 'Accounting', 'Example Accounting LLC', '110', 'Main office', '(361) 555-1200', '12', '' ),
			array( 'Legal', 'Example Accounting LLC', '110', '', '', '', '' ),
			array( 'Legal', 'Sample Law Group', '200B', 'Sam Lee', '+44 20 7946 0958', '', 'sam@example.com' ),
		);

		$output = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Writes the CSV response body.

		foreach ( $rows as $row ) {
			fputcsv( $output, $row, ',', '"', '' );
		}

		fclose( $output ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closes the response stream.
		exit;
	}

	/**
	 * Renders the Import screen.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( Capabilities::MANAGE ) ) {
			return;
		}

		$step  = isset( $_GET['step'] ) ? sanitize_key( wp_unslash( $_GET['step'] ) ) : 'source'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only navigation.
		$error = isset( $_GET['lobbyboard_error'] ) ? sanitize_key( wp_unslash( $_GET['lobbyboard_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only message code.
		$state = self::get_state();

		echo '<div class="wrap lobbyboard-import">';
		echo '<h1>' . esc_html__( 'Import', 'lobbyboard' ) . '</h1>';
		self::render_error( $error );

		if ( 'map' === $step && null !== $state && ! empty( $state['tables'] ) ) {
			Import_Views::render_mapping( $state );
		} elseif ( 'preview' === $step && null !== $state && ! empty( $state['tables'] ) ) {
			Import_Views::render_preview( Import_Plan::build( $state['tables'], $state['mappings'] ) );
		} elseif ( 'done' === $step && null !== $state && isset( $state['report'] ) ) {
			Import_Views::render_report( $state['report'] );
		} else {
			Import_Views::render_source( Import_Source::get_tablepress_tables() );
		}

		echo '</div>';
	}

	/**
	 * Returns the admin URL of an import step.
	 *
	 * @since 0.1.0
	 *
	 * @param string $step Step: source, map, preview, or done.
	 * @return string
	 */
	public static function step_url( string $step ): string {
		return add_query_arg(
			array(
				'page' => self::SLUG,
				'step' => $step,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * Returns the tables that the user selected in the TablePress list.
	 *
	 * @since 0.1.0
	 *
	 * @return array[]|\WP_Error
	 */
	private static function read_selected_tables() {
		$post_ids = isset( $_POST['tables'] ) && is_array( $_POST['tables'] ) ? array_map( 'absint', wp_unslash( $_POST['tables'] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- handle_source() checks the nonce.
		$tables   = array();

		foreach ( array_unique( array_filter( $post_ids ) ) as $post_id ) {
			$table = Import_Source::read_tablepress_table( $post_id );

			if ( null !== $table && count( $table['rows'] ) > 0 ) {
				$tables[] = $table;
			}
		}

		return empty( $tables ) ? new \WP_Error( 'no_tables' ) : $tables;
	}

	/**
	 * Returns the uploaded CSV file as a one-table list.
	 *
	 * @since 0.1.0
	 *
	 * @return array[]|\WP_Error
	 */
	private static function read_uploaded_csv() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- handle_source() checks the nonce. The code validates each upload value below.
		$file = isset( $_FILES['lobbyboard_csv'] ) && is_array( $_FILES['lobbyboard_csv'] ) ? $_FILES['lobbyboard_csv'] : array();
		// phpcs:enable

		$error = isset( $file['error'] ) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
		$path  = isset( $file['tmp_name'] ) ? (string) $file['tmp_name'] : '';
		$name  = isset( $file['name'] ) ? sanitize_file_name( (string) $file['name'] ) : '';
		$size  = isset( $file['size'] ) ? (int) $file['size'] : 0;

		if ( UPLOAD_ERR_OK !== $error || '' === $path || ! is_uploaded_file( $path ) ) {
			return new \WP_Error( 'no_file' );
		}

		if ( $size > Import_Source::MAX_CSV_BYTES ) {
			return new \WP_Error( 'too_large' );
		}

		if ( ! preg_match( '/\.(csv|txt)$/i', $name ) ) {
			return new \WP_Error( 'not_csv' );
		}

		$table = Import_Source::read_csv( $path );

		return is_wp_error( $table ) ? new \WP_Error( 'unreadable' ) : array( $table );
	}

	/**
	 * Stops the request when the nonce or the capability check fails.
	 *
	 * @since 0.1.0
	 *
	 * @param string $action Nonce action.
	 * @return void
	 */
	private static function verify_request( string $action ) {
		if ( ! current_user_can( Capabilities::MANAGE ) ) {
			wp_die( esc_html__( 'You are not allowed to import directory data.', 'lobbyboard' ), 403 );
		}

		check_admin_referer( $action );
	}

	/**
	 * Redirects to an import step and stops.
	 *
	 * @since 0.1.0
	 *
	 * @param string $step       Step.
	 * @param string $error_code Optional error code to show.
	 * @return never
	 */
	private static function redirect( string $step, string $error_code = '' ) {
		$url = self::step_url( $step );

		if ( '' !== $error_code ) {
			$url = add_query_arg( 'lobbyboard_error', $error_code, $url );
		}

		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Shows the message for an error code.
	 *
	 * @since 0.1.0
	 *
	 * @param string $error_code Error code.
	 * @return void
	 */
	private static function render_error( string $error_code ) {
		$messages = array(
			'expired'    => __( 'The import session expired. Start again.', 'lobbyboard' ),
			'no_tables'  => __( 'Select at least one table that contains rows.', 'lobbyboard' ),
			'no_file'    => __( 'Choose a CSV file to upload.', 'lobbyboard' ),
			'too_large'  => __( 'The CSV file is larger than 2 MB.', 'lobbyboard' ),
			'not_csv'    => __( 'The file must have a .csv or .txt extension.', 'lobbyboard' ),
			'unreadable' => __( 'The CSV file could not be read, or it has no data rows.', 'lobbyboard' ),
			'no_company' => __( 'Map one column to Company in each table.', 'lobbyboard' ),
		);

		if ( isset( $messages[ $error_code ] ) ) {
			printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $messages[ $error_code ] ) );
		}
	}

	/**
	 * Returns the import state of the current user, or null.
	 *
	 * @since 0.1.0
	 *
	 * @return array|null
	 */
	private static function get_state() {
		$state = get_transient( self::state_key() );

		return is_array( $state ) ? $state : null;
	}

	/**
	 * Saves the import state of the current user for one hour.
	 *
	 * @since 0.1.0
	 *
	 * @param array $state State.
	 * @return void
	 */
	private static function save_state( array $state ) {
		set_transient( self::state_key(), $state, HOUR_IN_SECONDS );
	}

	/**
	 * Returns the transient name for the current user.
	 *
	 * @since 0.1.0
	 *
	 * @return string
	 */
	public static function state_key(): string {
		return 'lobbyboard_import_' . get_current_user_id();
	}
}
