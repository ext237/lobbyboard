<?php
/**
 * Runs when a site owner deletes the plugin.
 *
 * Data is kept unless the site owner turned on "Delete all LobbyBoard data on uninstall".
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-capabilities.php';
require_once __DIR__ . '/includes/class-contacts.php';
require_once __DIR__ . '/includes/class-post-types.php';
require_once __DIR__ . '/includes/class-installer.php';
require_once __DIR__ . '/includes/class-uninstaller.php';

LobbyBoard\Uninstaller::run();
