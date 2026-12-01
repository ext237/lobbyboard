<?php
/**
 * LobbyBoard admin menu.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the LobbyBoard menu and its submenus.
 *
 * @since 0.1.0
 */
final class Admin_Menu {

	/**
	 * Slug of the top-level menu and the Companies screen.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const SLUG = 'lobbyboard';

	/**
	 * Registers the admin hooks.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register() {
		add_action( 'admin_menu', array( self::class, 'add_menus' ) );
		add_filter( 'parent_file', array( self::class, 'highlight_sections_parent' ) );
		add_filter( 'submenu_file', array( self::class, 'highlight_sections_submenu' ) );
		add_action( 'admin_init', array( Settings_Page::class, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( Grid_Page::class, 'enqueue_assets' ) );
		add_action( 'admin_enqueue_scripts', array( Import_Page::class, 'enqueue_assets' ) );
		Sections_Screen::register();
		Import_Page::register_actions();
	}

	/**
	 * Adds the top-level menu and the submenus.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function add_menus() {
		Grid_Page::$hook_suffix = (string) add_menu_page(
			__( 'Companies', 'lobbyboard' ),
			__( 'LobbyBoard', 'lobbyboard' ),
			Capabilities::MANAGE,
			self::SLUG,
			array( Grid_Page::class, 'render' ),
			'dashicons-building',
			26
		);

		add_submenu_page( self::SLUG, __( 'Companies', 'lobbyboard' ), __( 'Companies', 'lobbyboard' ), Capabilities::MANAGE, self::SLUG, array( Grid_Page::class, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Sections', 'lobbyboard' ), __( 'Sections', 'lobbyboard' ), Capabilities::MANAGE, self::get_sections_url() );

		Import_Page::$hook_suffix = (string) add_submenu_page( self::SLUG, __( 'Import', 'lobbyboard' ), __( 'Import', 'lobbyboard' ), Capabilities::MANAGE, Import_Page::SLUG, array( Import_Page::class, 'render' ) );

		// Settings change role access and data deletion, so they need the site administrator capability.
		add_submenu_page( self::SLUG, __( 'LobbyBoard Settings', 'lobbyboard' ), __( 'Settings', 'lobbyboard' ), 'manage_options', Settings_Page::SLUG, array( Settings_Page::class, 'render' ) );
	}

	/**
	 * Returns the relative admin URL of the Sections screen.
	 *
	 * @since 0.1.0
	 *
	 * @return string
	 */
	public static function get_sections_url(): string {
		return 'edit-tags.php?taxonomy=' . Post_Types::SECTION . '&post_type=' . Post_Types::COMPANY;
	}

	/**
	 * Opens the LobbyBoard menu on the Sections screens.
	 *
	 * @since 0.1.0
	 *
	 * @param string $parent_file Parent menu file.
	 * @return string
	 */
	public static function highlight_sections_parent( $parent_file ) {
		return self::is_sections_screen() ? self::SLUG : $parent_file;
	}

	/**
	 * Highlights the Sections submenu on the Sections screens.
	 *
	 * @since 0.1.0
	 *
	 * @param string|null $submenu_file Submenu file.
	 * @return string|null
	 */
	public static function highlight_sections_submenu( $submenu_file ) {
		return self::is_sections_screen() ? self::get_sections_url() : $submenu_file;
	}

	/**
	 * Returns true on the section list and section edit screens.
	 *
	 * @since 0.1.0
	 *
	 * @return bool
	 */
	private static function is_sections_screen(): bool {
		$screen = get_current_screen();

		return null !== $screen && Post_Types::SECTION === $screen->taxonomy;
	}
}
