<?php
/**
 * Companies grid screen.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the spreadsheet-style Companies screen. The admin-grid script fills the table.
 *
 * @since 0.1.0
 */
final class Grid_Page {

	/**
	 * Script and style handle.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const HANDLE = 'lobbyboard-admin-grid';

	/**
	 * Hook suffix of the screen, set when the menu is added.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	public static $hook_suffix = '';

	/**
	 * Enqueues the grid assets on the Companies screen only.
	 *
	 * @since 0.1.0
	 *
	 * @param string $hook_suffix Current admin screen hook suffix.
	 * @return void
	 */
	public static function enqueue_assets( $hook_suffix ) {
		if ( '' === self::$hook_suffix || self::$hook_suffix !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( self::HANDLE, LOBBYBOARD_URL . 'assets/css/admin-grid.css', array(), LOBBYBOARD_VERSION );
		wp_enqueue_script(
			self::HANDLE,
			LOBBYBOARD_URL . 'assets/js/admin-grid.js',
			array( 'wp-api-fetch', 'wp-i18n', 'wp-a11y' ),
			LOBBYBOARD_VERSION,
			array( 'strategy' => 'defer' )
		);
		wp_set_script_translations( self::HANDLE, 'lobbyboard' );
		wp_add_inline_script(
			self::HANDLE,
			'window.lobbyboardGrid = ' . wp_json_encode(
				array(
					'sectionsUrl' => admin_url( Admin_Menu::get_sections_url() ),
				)
			) . ';',
			'before'
		);
	}

	/**
	 * Renders the screen shell.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( Capabilities::MANAGE ) ) {
			return;
		}
		?>
		<div class="wrap lobbyboard-admin">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'Companies', 'lobbyboard' ); ?></h1>
			<button type="button" class="page-title-action" id="lobbyboard-add-company" disabled><?php esc_html_e( 'Add company', 'lobbyboard' ); ?></button>
			<hr class="wp-header-end">

			<div class="lobbyboard-usage">
				<span><?php esc_html_e( 'To show the directory, add this shortcode to a page:', 'lobbyboard' ); ?></span>
				<code id="lobbyboard-shortcode">[lobbyboard]</code>
				<button type="button" class="button button-small" id="lobbyboard-copy-shortcode"><?php esc_html_e( 'Copy', 'lobbyboard' ); ?></button>
				<span class="lobbyboard-copy-status" id="lobbyboard-copy-status" aria-live="polite"></span>
			</div>

			<div class="lobbyboard-grid-toolbar">
				<label for="lobbyboard-grid-search"><?php esc_html_e( 'Search companies', 'lobbyboard' ); ?></label>
				<input type="search" id="lobbyboard-grid-search" autocomplete="off">
				<label for="lobbyboard-grid-section"><?php esc_html_e( 'Section', 'lobbyboard' ); ?></label>
				<select id="lobbyboard-grid-section">
					<option value=""><?php esc_html_e( 'All sections', 'lobbyboard' ); ?></option>
				</select>
				<span class="lobbyboard-grid-count" id="lobbyboard-grid-count" aria-live="polite"></span>
			</div>

			<div id="lobbyboard-grid-notice" class="lobbyboard-grid-notice" role="alert" hidden></div>

			<div class="lobbyboard-grid-scroll">
			<table class="widefat lobbyboard-grid" aria-describedby="lobbyboard-grid-help">
				<caption class="screen-reader-text"><?php esc_html_e( 'Companies. Each change saves when you leave the field or press Enter.', 'lobbyboard' ); ?></caption>
				<thead>
					<tr>
						<th scope="col" class="lobbyboard-col-name"><?php esc_html_e( 'Company name', 'lobbyboard' ); ?></th>
						<th scope="col" class="lobbyboard-col-suite"><?php esc_html_e( 'Suite', 'lobbyboard' ); ?></th>
						<th scope="col" class="lobbyboard-col-sections"><?php esc_html_e( 'Sections', 'lobbyboard' ); ?></th>
						<th scope="col" class="lobbyboard-col-actions"><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'lobbyboard' ); ?></span></th>
					</tr>
				</thead>
				<tbody id="lobbyboard-grid-body">
					<tr class="lobbyboard-grid-loading"><td colspan="4"><?php esc_html_e( 'Loading companies…', 'lobbyboard' ); ?></td></tr>
				</tbody>
			</table>
			</div>
			<p class="description" id="lobbyboard-grid-help"><?php esc_html_e( 'Changes save when you leave a field or press Enter. Press Escape to undo the current field. A company shows in the directory only when it has at least one section.', 'lobbyboard' ); ?></p>
			<noscript><p><?php esc_html_e( 'The Companies screen needs JavaScript.', 'lobbyboard' ); ?></p></noscript>

			<?php self::render_section_dialog(); ?>
		</div>
		<?php
	}

	/**
	 * Renders the "Add new section" dialog.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function render_section_dialog() {
		?>
		<dialog id="lobbyboard-section-dialog" class="lobbyboard-dialog" aria-labelledby="lobbyboard-section-dialog-title">
			<form method="dialog" id="lobbyboard-section-form">
				<h2 id="lobbyboard-section-dialog-title"><?php esc_html_e( 'Add new section', 'lobbyboard' ); ?></h2>
				<label for="lobbyboard-new-section-name"><?php esc_html_e( 'Section name', 'lobbyboard' ); ?></label>
				<input type="text" id="lobbyboard-new-section-name" class="regular-text" autocomplete="off" required>
				<p class="lobbyboard-dialog-error" id="lobbyboard-section-dialog-error" role="alert" hidden></p>
				<div class="lobbyboard-dialog-actions">
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Submit', 'lobbyboard' ); ?></button>
					<button type="button" class="button" id="lobbyboard-section-dialog-cancel"><?php esc_html_e( 'Cancel', 'lobbyboard' ); ?></button>
				</div>
			</form>
		</dialog>
		<?php
	}
}
