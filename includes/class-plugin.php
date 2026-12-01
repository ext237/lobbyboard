<?php
/**
 * Plugin bootstrap.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-settings.php';
require_once __DIR__ . '/class-capabilities.php';
require_once __DIR__ . '/class-contacts.php';
require_once __DIR__ . '/class-post-types.php';
require_once __DIR__ . '/class-installer.php';
require_once __DIR__ . '/class-rest-access.php';

/**
 * Registers the plugin hooks and runs the lifecycle routines.
 *
 * @since 0.1.0
 */
final class Plugin {

	/**
	 * Registers the hooks that the plugin needs on each request.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( Post_Types::class, 'register' ) );
		add_action( 'init', array( Installer::class, 'maybe_upgrade' ) );
		add_filter( 'rest_request_before_callbacks', array( Rest_Access::class, 'restrict' ), 10, 3 );
	}

	/**
	 * Runs the install routine for the current site when the plugin is activated.
	 *
	 * On a network activation, WordPress runs this hook only for the main site.
	 * The other sites run the install routine on their first request, through maybe_upgrade().
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function activate() {
		Installer::install();
	}
}
