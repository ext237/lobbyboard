<?php
/**
 * Directory data for the front end.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads published companies and groups them into sorted sections.
 *
 * @since 0.1.0
 */
final class Directory {

	/**
	 * Maximum number of companies that one query reads.
	 *
	 * The directory has no pagination. This limit bounds the query for very large sites.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_COMPANIES = 2000;

	/**
	 * Returns the sections that have published companies, sorted, with their sorted companies.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $section_slugs Optional. Limit the result to these section slugs. Empty for all.
	 * @return array[] {
	 *     Sections.
	 *
	 *     @type \WP_Term $term      Section term.
	 *     @type array[]  $companies Companies. Each has the keys from get_company_data().
	 * }
	 */
	public static function get_sections( array $section_slugs = array() ): array {
		$sections = array();

		foreach ( self::get_published_companies() as $post ) {
			$terms = get_the_terms( $post, Post_Types::SECTION );

			if ( ! is_array( $terms ) ) {
				continue;
			}

			$company = self::get_company_data( $post );

			foreach ( $terms as $term ) {
				if ( ! empty( $section_slugs ) && ! in_array( $term->slug, $section_slugs, true ) ) {
					continue;
				}

				if ( ! isset( $sections[ $term->term_id ] ) ) {
					$sections[ $term->term_id ] = array(
						'term'      => $term,
						'companies' => array(),
					);
				}

				$sections[ $term->term_id ]['companies'][] = $company;
			}
		}

		return self::sort_sections( $sections );
	}

	/**
	 * Returns the display data for one company.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_Post $post Company post.
	 * @return array {
	 *     Company data.
	 *
	 *     @type int     $id       Post ID.
	 *     @type string  $name     Company name.
	 *     @type string  $suite    Suite.
	 *     @type string  $website  Website URL, or an empty string.
	 *     @type array[] $contacts Contacts sorted by last name. See Contacts::sanitize().
	 * }
	 */
	public static function get_company_data( \WP_Post $post ): array {
		return array(
			'id'       => $post->ID,
			'name'     => Names::decode( $post->post_title ),
			'suite'    => Post_Types::sanitize_suite( get_post_meta( $post->ID, Post_Types::META_SUITE, true ) ),
			'website'  => Post_Types::sanitize_website( get_post_meta( $post->ID, Post_Types::META_WEBSITE, true ) ),
			'contacts' => Contacts::sort_by_last_name( Contacts::sanitize( get_post_meta( $post->ID, Post_Types::META_CONTACTS, true ) ) ),
		);
	}

	/**
	 * Returns the published companies. The query also primes the meta and term caches.
	 *
	 * @since 0.1.0
	 *
	 * @return \WP_Post[]
	 */
	private static function get_published_companies(): array {
		return get_posts(
			array(
				'post_type'              => Post_Types::COMPANY,
				'post_status'            => 'publish',
				'posts_per_page'         => self::MAX_COMPANIES,
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_meta_cache' => true,
				'update_post_term_cache' => true,
			)
		);
	}

	/**
	 * Sorts the sections and the companies in each section by name.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $sections Sections keyed by term ID.
	 * @return array[] Sorted sections.
	 */
	private static function sort_sections( array $sections ): array {
		$sections = Sorter::sort_by_name(
			$sections,
			static function ( $section ) {
				return Names::decode( $section['term']->name );
			},
			'section'
		);

		foreach ( $sections as $index => $section ) {
			$sections[ $index ]['companies'] = Sorter::sort_by_name(
				$section['companies'],
				static function ( $company ) {
					return $company['name'];
				},
				'company'
			);
		}

		return $sections;
	}
}
