<?php
/**
 * Data removal on uninstall.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deletes all plugin data from each site where the site owner chose data deletion.
 *
 * @since 0.1.0
 */
final class Uninstaller {

	/**
	 * Number of records to read in one query.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const BATCH_SIZE = 100;

	/**
	 * Runs the uninstall routine on each site.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function run() {
		if ( ! is_multisite() ) {
			self::uninstall_site();
			return;
		}

		$offset = 0;

		do {
			$site_ids = get_sites(
				array(
					'fields' => 'ids',
					'number' => self::BATCH_SIZE,
					'offset' => $offset,
				)
			);

			foreach ( $site_ids as $site_id ) {
				switch_to_blog( $site_id );
				self::uninstall_site();
				restore_current_blog();
			}

			$offset    += self::BATCH_SIZE;
			$batch_size = count( $site_ids );
		} while ( self::BATCH_SIZE === $batch_size );
	}

	/**
	 * Deletes all plugin data from the current site if its delete setting is on.
	 *
	 * If the setting is off, the function makes no changes.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function uninstall_site() {
		if ( ! Settings::should_delete_data_on_uninstall() ) {
			return;
		}

		// The plugin is not loaded during uninstall. Register the types so core APIs can delete their data.
		Post_Types::register_company_post_type();
		Post_Types::register_section_taxonomy();

		self::delete_companies();
		self::delete_sections();
		Capabilities::remove_from_all_roles();

		delete_option( Settings::OPTION );
		delete_option( Installer::VERSION_OPTION );
		self::delete_import_transients();
	}

	/**
	 * Deletes the import state transients of all users.
	 *
	 * Each user has a transient named lobbyboard_import_{user ID}. With a persistent
	 * object cache, the transients are not in the options table and expire after one hour.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function delete_import_transients() {
		global $wpdb;

		// No core API deletes transients by name pattern.
		$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time cleanup during uninstall.
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_lobbyboard_import_' ) . '%',
				$wpdb->esc_like( '_transient_timeout_lobbyboard_import_' ) . '%'
			)
		);
	}

	/**
	 * Permanently deletes all companies with their meta and section links.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function delete_companies() {
		do {
			$company_ids = get_posts(
				array(
					'post_type'        => Post_Types::COMPANY,
					'post_status'      => array_keys( get_post_stati() ),
					'fields'           => 'ids',
					'posts_per_page'   => self::BATCH_SIZE,
					'no_found_rows'    => true,
					'suppress_filters' => true,
				)
			);

			$deleted_count = 0;

			foreach ( $company_ids as $company_id ) {
				if ( wp_delete_post( $company_id, true ) ) {
					++$deleted_count;
				}
			}

			// If a full batch deletes nothing, stop. The next query would return the same IDs.
		} while ( $deleted_count > 0 );
	}

	/**
	 * Deletes all sections.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function delete_sections() {
		$section_ids = get_terms(
			array(
				'taxonomy'   => Post_Types::SECTION,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		if ( is_wp_error( $section_ids ) ) {
			return;
		}

		foreach ( $section_ids as $section_id ) {
			wp_delete_term( $section_id, Post_Types::SECTION );
		}
	}
}
