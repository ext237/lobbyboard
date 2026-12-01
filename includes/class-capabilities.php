<?php
/**
 * Directory management capability.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Grants and removes the capability that controls the directory.
 *
 * @since 0.1.0
 */
final class Capabilities {

	/**
	 * Capability that permits management of companies and sections.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const MANAGE = 'lobbyboard_manage';

	/**
	 * Role that always has the capability.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const LOCKED_ROLE = 'administrator';

	/**
	 * Returns the roles that receive the capability on a new install.
	 *
	 * @since 0.1.0
	 *
	 * @return string[] Role names. Always includes the administrator role.
	 */
	public static function get_default_roles(): array {
		/**
		 * Filters the roles that receive the lobbyboard_manage capability on a new install.
		 *
		 * The administrator role always receives the capability, even if the filter removes it.
		 *
		 * @since 0.1.0
		 *
		 * @param string[] $roles Role names. Default administrator and editor.
		 */
		$roles = apply_filters( 'lobbyboard_default_roles', array( self::LOCKED_ROLE, 'editor' ) );

		if ( ! is_array( $roles ) ) {
			$roles = array();
		}

		$roles   = array_filter( $roles, 'is_string' );
		$roles   = array_map( 'sanitize_key', $roles );
		$roles[] = self::LOCKED_ROLE;

		return array_values( array_unique( $roles ) );
	}

	/**
	 * Adds the capability to each default role that exists on the site.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function grant_to_default_roles() {
		foreach ( self::get_default_roles() as $role_name ) {
			$role = get_role( $role_name );

			if ( null !== $role ) {
				$role->add_cap( self::MANAGE );
			}
		}
	}

	/**
	 * Removes the capability from every role on the current site.
	 *
	 * Only the uninstall routine calls this, when the site owner chose to delete all data.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function remove_from_all_roles() {
		foreach ( wp_roles()->role_objects as $role ) {
			$role->remove_cap( self::MANAGE );
		}
	}
}
