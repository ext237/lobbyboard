<?php
/**
 * Plugin settings storage.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads the plugin settings from one array option and supplies the defaults.
 *
 * The settings screen is a separate task. This class holds only storage and defaults.
 * Role access is not stored here. The roles' capabilities are the source of truth.
 *
 * @since 0.1.0
 */
final class Settings {

	/**
	 * Option name for the settings array.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const OPTION = 'lobbyboard_settings';

	/**
	 * Returns the default settings for a new install.
	 *
	 * @since 0.1.0
	 *
	 * @return array {
	 *     Default settings.
	 *
	 *     @type string $phone_display            Phone display mode: 'as_entered' or 'north_american'.
	 *     @type string $country_code             Default country calling code for tel: links, digits only.
	 *     @type bool   $show_search              True to show the search box by default.
	 *     @type bool   $delete_data_on_uninstall True to delete all plugin data on uninstall.
	 * }
	 */
	public static function get_defaults(): array {
		return array(
			'phone_display'            => 'as_entered',
			'country_code'             => '1',
			'show_search'              => true,
			'delete_data_on_uninstall' => false,
		);
	}

	/**
	 * Returns the stored settings merged over the defaults.
	 *
	 * @since 0.1.0
	 *
	 * @return array Settings with every default key present. See get_defaults().
	 */
	public static function get_all(): array {
		$stored = get_option( self::OPTION, array() );

		// Other code can change the option. Use the defaults if the value is not an array.
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return array_merge( self::get_defaults(), array_intersect_key( $stored, self::get_defaults() ) );
	}

	/**
	 * Returns true when the site owner chose to delete all data on uninstall.
	 *
	 * @since 0.1.0
	 *
	 * @return bool
	 */
	public static function should_delete_data_on_uninstall(): bool {
		return true === self::get_all()['delete_data_on_uninstall'];
	}
}
