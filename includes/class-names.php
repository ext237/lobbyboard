<?php
/**
 * Name matching helpers.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Compares and finds sections and companies by name.
 *
 * @since 0.1.0
 */
final class Names {

	/**
	 * Returns a name for comparison: entities decoded, whitespace collapsed, lowercase.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name Name.
	 * @return string
	 */
	public static function normalize( string $name ): string {
		$name = (string) preg_replace( '/\s+/u', ' ', self::decode( $name ) );

		return trim( function_exists( 'mb_strtolower' ) ? mb_strtolower( $name ) : strtolower( $name ) );
	}

	/**
	 * Returns plain text for a stored name.
	 *
	 * WordPress stores "&" as "&amp;" in titles for users without the unfiltered_html
	 * capability. Names are plain text and every output escapes them.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name Stored name.
	 * @return string
	 */
	public static function decode( string $name ): string {
		return html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}

	/**
	 * Returns the section with the same normalized name, or null.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name Section name.
	 * @return \WP_Term|null
	 */
	public static function find_section( string $name ) {
		$sections = self::get_sections_by_name();
		$key      = self::normalize( $name );

		return $sections[ $key ] ?? null;
	}

	/**
	 * Returns all sections keyed by normalized name.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, \WP_Term>
	 */
	public static function get_sections_by_name(): array {
		$terms = get_terms(
			array(
				'taxonomy'   => Post_Types::SECTION,
				'hide_empty' => false,
				'number'     => 1000,
			)
		);

		$sections = array();

		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$sections[ self::normalize( $term->name ) ] = $term;
		}

		return $sections;
	}

	/**
	 * Returns the IDs of companies that are not in the Trash, keyed by normalized name.
	 *
	 * If two companies have the same normalized name, the older company wins.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, int>
	 */
	public static function get_company_ids_by_name(): array {
		$posts = get_posts(
			array(
				'post_type'      => Post_Types::COMPANY,
				'post_status'    => REST_Controller::GRID_STATUSES,
				'posts_per_page' => Directory::MAX_COMPANIES,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		$companies = array();

		foreach ( $posts as $post ) {
			$key = self::normalize( $post->post_title );

			if ( ! isset( $companies[ $key ] ) ) {
				$companies[ $key ] = $post->ID;
			}
		}

		return $companies;
	}
}
