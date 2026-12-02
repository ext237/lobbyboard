<?php
/**
 * Plugin Name:       LobbyBoard
 * Plugin URI:        https://github.com/ext237/lobbyboard
 * Description:       A searchable, mobile-friendly tenant directory for office buildings and other multi-tenant properties.
 * Version:           0.1.12
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            Joe Lippeatt
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lobbyboard
 *
 * @package LobbyBoard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LOBBYBOARD_VERSION', '0.1.12' );
define( 'LOBBYBOARD_FILE', __FILE__ );
define( 'LOBBYBOARD_DIR', plugin_dir_path( __FILE__ ) );
define( 'LOBBYBOARD_URL', plugin_dir_url( __FILE__ ) );

require_once LOBBYBOARD_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'LobbyBoard\Plugin', 'activate' ) );

add_action( 'plugins_loaded', array( 'LobbyBoard\Plugin', 'init' ) );
