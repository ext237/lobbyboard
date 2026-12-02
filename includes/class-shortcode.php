<?php
/**
 * The [lobbyboard] shortcode and front-end assets.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the directory and loads its assets only where the shortcode is used.
 *
 * @since 0.1.0
 */
final class Shortcode {

	/**
	 * Shortcode tag.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const TAG = 'lobbyboard';

	/**
	 * Script and style handle.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const HANDLE = 'lobbyboard';

	/**
	 * Number of directories rendered on the current page. Element IDs use it.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	private static $instance_count = 0;

	/**
	 * Registers the shortcode.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register() {
		add_shortcode( self::TAG, array( self::class, 'render' ) );
	}

	/**
	 * Registers the assets, and enqueues them early when the current post contains the shortcode.
	 *
	 * Early enqueue puts the stylesheet in the page head. render() enqueues the assets
	 * as a fallback when a widget or template outputs the shortcode.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_assets() {
		wp_register_style( self::HANDLE, LOBBYBOARD_URL . 'assets/css/lobbyboard.css', array(), LOBBYBOARD_VERSION );
		wp_register_script(
			self::HANDLE,
			LOBBYBOARD_URL . 'assets/js/lobbyboard.js',
			array( 'wp-i18n' ),
			LOBBYBOARD_VERSION,
			array( 'strategy' => 'defer' )
		);
		wp_set_script_translations( self::HANDLE, 'lobbyboard' );

		$post = get_post();

		if ( is_singular() && $post instanceof \WP_Post && has_shortcode( $post->post_content, self::TAG ) ) {
			self::enqueue_assets();
		}
	}

	/**
	 * Returns the directory HTML for the shortcode.
	 *
	 * @since 0.1.0
	 *
	 * @param array|string $atts Shortcode attributes. WordPress passes an empty string when there are none.
	 * @return string
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'filter'   => '',
				'sections' => '',
			),
			is_array( $atts ) ? $atts : array(),
			self::TAG
		);

		self::enqueue_assets();
		++self::$instance_count;

		$view = array(
			'id_prefix'   => 'lobbyboard-' . self::$instance_count,
			'show_filter' => self::should_show_filter( (string) $atts['filter'] ),
			'sections'    => Directory::get_sections( self::parse_section_slugs( (string) $atts['sections'] ) ),
		);

		ob_start();
		include LOBBYBOARD_DIR . 'templates/directory.php';

		return self::remove_line_breaks( (string) ob_get_clean() );
	}

	/**
	 * Returns the HTML with each line break, and the white space around it, replaced by one space.
	 *
	 * Some themes and page builders run wpautop() on content after shortcodes run.
	 * wpautop() makes a blank line into an empty paragraph, and a line break into <br>.
	 * The directory text values contain no line breaks, so only formatting white space changes.
	 *
	 * @since 0.1.0
	 *
	 * @param string $html Template output.
	 * @return string
	 */
	private static function remove_line_breaks( string $html ): string {
		return trim( (string) preg_replace( '/\s*\R\s*/', ' ', $html ) );
	}

	/**
	 * Enqueues the front-end style and script.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function enqueue_assets() {
		wp_enqueue_style( self::HANDLE );
		wp_enqueue_script( self::HANDLE );
	}

	/**
	 * Returns true when the directory shows the search box.
	 *
	 * @since 0.1.0
	 *
	 * @param string $filter_attribute The filter attribute: "yes", "no", or empty for the setting.
	 * @return bool
	 */
	private static function should_show_filter( string $filter_attribute ): bool {
		$filter_attribute = strtolower( trim( $filter_attribute ) );

		if ( in_array( $filter_attribute, array( 'yes', 'true', '1' ), true ) ) {
			return true;
		}

		if ( in_array( $filter_attribute, array( 'no', 'false', '0' ), true ) ) {
			return false;
		}

		return (bool) Settings::get_all()['show_search'];
	}

	/**
	 * Returns the sanitized section slugs from the sections attribute.
	 *
	 * @since 0.1.0
	 *
	 * @param string $sections_attribute Comma-separated section slugs.
	 * @return string[]
	 */
	private static function parse_section_slugs( string $sections_attribute ): array {
		$slugs = array_map( 'sanitize_title', explode( ',', $sections_attribute ) );

		return array_values( array_filter( $slugs ) );
	}
}
