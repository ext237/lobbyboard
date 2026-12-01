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
			'phone_display'            => 'north_american',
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
	 * Returns sanitized settings for storage, and applies the submitted role access.
	 *
	 * The settings form sends the role checkboxes as "manager_roles" with a
	 * "manager_roles_submitted" marker. The function applies them to the roles and
	 * does not store them. The marker prevents a role change when WordPress calls
	 * this function a second time on the already sanitized value.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Submitted settings.
	 * @return array Sanitized settings. See get_defaults().
	 */
	public static function sanitize( $value ) {
		if ( ! is_array( $value ) ) {
			return self::get_all();
		}

		if ( isset( $value['manager_roles_submitted'] ) && current_user_can( 'manage_options' ) ) {
			$roles = isset( $value['manager_roles'] ) && is_array( $value['manager_roles'] ) ? $value['manager_roles'] : array();
			Capabilities::set_manager_roles( array_map( 'sanitize_key', array_filter( $roles, 'is_string' ) ) );
		}

		$phone_display = isset( $value['phone_display'] ) ? sanitize_key( $value['phone_display'] ) : '';
		$country_code  = isset( $value['country_code'] ) && is_scalar( $value['country_code'] ) ? (string) $value['country_code'] : '';

		return array(
			'phone_display'            => in_array( $phone_display, array( 'as_entered', 'north_american' ), true ) ? $phone_display : 'north_american',
			'country_code'             => substr( (string) preg_replace( '/\D+/', '', $country_code ), 0, 4 ),
			'show_search'              => ! empty( $value['show_search'] ),
			'delete_data_on_uninstall' => ! empty( $value['delete_data_on_uninstall'] ),
		);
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
