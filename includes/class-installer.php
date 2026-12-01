<?php
/**
 * Install and upgrade routines.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up a site for the plugin and records the installed data schema version.
 *
 * @since 0.1.0
 */
final class Installer {

	/**
	 * Option name for the installed data schema version.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const VERSION_OPTION = 'lobbyboard_db_version';

	/**
	 * Current data schema version. Increase it when stored data needs an upgrade routine.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const DB_VERSION = '2';

	/**
	 * Runs the install routine when the stored schema version differs from the code.
	 *
	 * WordPress does not run the activation hook on plugin updates or on each site
	 * of a network activation. This check covers those cases.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		if ( self::DB_VERSION !== get_option( self::VERSION_OPTION ) ) {
			self::install();
		}
	}

	/**
	 * Sets up the current site and records the schema version.
	 *
	 * On a new install, the function grants the capability to the default roles.
	 * On an upgrade, it runs the data changes for each newer schema version.
	 * On a later run, it keeps the role choices that the site owner made in Settings.
	 * The function never overwrites stored settings.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function install() {
		$stored_version = get_option( self::VERSION_OPTION );

		if ( false === $stored_version ) {
			Capabilities::grant_to_default_roles();
		} elseif ( version_compare( (string) $stored_version, '2', '<' ) ) {
			self::move_contact_websites();
		}

		// The front end reads the settings on directory pages, so keep the default autoload behavior.
		add_option( Settings::OPTION, Settings::get_defaults() );

		// maybe_upgrade() reads this option on each request, so it autoloads.
		update_option( self::VERSION_OPTION, self::DB_VERSION );
	}

	/**
	 * Moves contact websites to their company. Schema version 2 stores the website on the company.
	 *
	 * The first contact website becomes the company website when the company has none.
	 * The contacts are saved again without the website field.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function move_contact_websites() {
		$company_ids = get_posts(
			array(
				'post_type'      => Post_Types::COMPANY,
				'post_status'    => 'any',
				'fields'         => 'ids',
				'posts_per_page' => Directory::MAX_COMPANIES,
				'no_found_rows'  => true,
			)
		);

		foreach ( $company_ids as $company_id ) {
			$raw_contacts = get_post_meta( $company_id, Post_Types::META_CONTACTS, true );

			if ( ! is_array( $raw_contacts ) ) {
				continue;
			}

			$websites = array_filter( array_column( $raw_contacts, 'website' ) );

			if ( ! empty( $websites ) && '' === (string) get_post_meta( $company_id, Post_Types::META_WEBSITE, true ) ) {
				update_post_meta( $company_id, Post_Types::META_WEBSITE, wp_slash( Post_Types::sanitize_website( reset( $websites ) ) ) );
			}

			update_post_meta( $company_id, Post_Types::META_CONTACTS, wp_slash( Contacts::sanitize( $raw_contacts ) ) );
		}
	}
}
