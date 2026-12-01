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
require_once __DIR__ . '/class-names.php';
require_once __DIR__ . '/class-phone.php';
require_once __DIR__ . '/class-sorter.php';
require_once __DIR__ . '/class-directory.php';
require_once __DIR__ . '/class-shortcode.php';
require_once __DIR__ . '/class-rest-access.php';
require_once __DIR__ . '/class-rest-controller.php';
require_once __DIR__ . '/import/class-import-source.php';
require_once __DIR__ . '/import/class-import-row.php';
require_once __DIR__ . '/import/class-import-plan.php';
require_once __DIR__ . '/import/class-import-runner.php';
require_once __DIR__ . '/admin/class-admin-menu.php';
require_once __DIR__ . '/admin/class-settings-page.php';
require_once __DIR__ . '/admin/class-sections-screen.php';
require_once __DIR__ . '/admin/class-grid-page.php';
require_once __DIR__ . '/admin/class-import-page.php';
require_once __DIR__ . '/admin/class-import-views.php';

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
		add_action( 'init', array( Shortcode::class, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( Shortcode::class, 'register_assets' ) );
		add_action( 'rest_api_init', array( REST_Controller::class, 'register_routes' ) );
		add_filter( 'rest_request_before_callbacks', array( Rest_Access::class, 'restrict' ), 10, 3 );

		// The admin classes check the capability on each screen and action. is_admin() only limits loading.
		if ( is_admin() ) {
			Admin_Menu::register();
		}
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
