<?php
/**
 * Section list screen changes.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds a company count column and an explanation to the standard section screen.
 *
 * @since 0.1.0
 */
final class Sections_Screen {

	/**
	 * Column key for the company count.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const COLUMN = 'lobbyboard_companies';

	/**
	 * Registers the screen hooks.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register() {
		add_filter( 'manage_edit-' . Post_Types::SECTION . '_columns', array( self::class, 'filter_columns' ) );
		add_filter( 'manage_edit-' . Post_Types::SECTION . '_sortable_columns', array( self::class, 'filter_sortable_columns' ) );
		add_filter( 'manage_' . Post_Types::SECTION . '_custom_column', array( self::class, 'render_column' ), 10, 3 );
		add_action( 'after-' . Post_Types::SECTION . '-table', array( self::class, 'render_note' ) );
	}

	/**
	 * Replaces the core count column with a company count column.
	 *
	 * The core count column links to a post list filter that this private taxonomy does not support.
	 *
	 * @since 0.1.0
	 *
	 * @param array $columns Column keys and labels.
	 * @return array
	 */
	public static function filter_columns( $columns ) {
		if ( ! is_array( $columns ) ) {
			return $columns;
		}

		unset( $columns['posts'] );
		$columns[ self::COLUMN ] = __( 'Companies', 'lobbyboard' );

		return $columns;
	}

	/**
	 * Makes the company count column sortable by the term count.
	 *
	 * @since 0.1.0
	 *
	 * @param array $columns Sortable column keys and order fields.
	 * @return array
	 */
	public static function filter_sortable_columns( $columns ) {
		if ( is_array( $columns ) ) {
			$columns[ self::COLUMN ] = 'count';
		}

		return $columns;
	}

	/**
	 * Returns the number of published companies in the section.
	 *
	 * @since 0.1.0
	 *
	 * @param string $content Column content so far.
	 * @param string $column  Column key.
	 * @param int    $term_id Section term ID.
	 * @return string
	 */
	public static function render_column( $content, $column, $term_id ) {
		if ( self::COLUMN !== $column ) {
			return $content;
		}

		$term = get_term( absint( $term_id ), Post_Types::SECTION );

		return $term instanceof \WP_Term ? esc_html( number_format_i18n( $term->count ) ) : $content;
	}

	/**
	 * Shows an explanation under the section list.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function render_note() {
		?>
		<p class="description">
			<?php esc_html_e( 'The directory hides sections with no published companies. You do not need to delete an empty section. The slug identifies a section in the shortcode attribute sections="slug-a,slug-b".', 'lobbyboard' ); ?>
		</p>
		<?php
	}
}
