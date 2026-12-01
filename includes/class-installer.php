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
	const DB_VERSION = '1';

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
	 * On a later run, it keeps the role choices that the site owner made in Settings.
	 * The function never overwrites stored settings.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function install() {
		$is_new_install = false === get_option( self::VERSION_OPTION );

		if ( $is_new_install ) {
			Capabilities::grant_to_default_roles();
		}

		// The front end reads the settings on directory pages, so keep the default autoload behavior.
		add_option( Settings::OPTION, Settings::get_defaults() );

		// maybe_upgrade() reads this option on each request, so it autoloads.
		update_option( self::VERSION_OPTION, self::DB_VERSION );
	}
}
