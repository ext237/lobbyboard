<?php
/**
 * Import execution.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Writes an import plan to the directory.
 *
 * Existing companies receive new sections and contacts. Existing values stay.
 *
 * @since 0.1.0
 */
final class Import_Runner {

	/**
	 * Runs the plan and returns a report.
	 *
	 * The function matches existing sections and companies again before it writes,
	 * because other users can change the data after the preview.
	 *
	 * @since 0.1.0
	 *
	 * @param array $plan Plan from Import_Plan::build().
	 * @return array {
	 *     Report.
	 *
	 *     @type int      $sections_created  Number of new sections.
	 *     @type int      $companies_created Number of new companies.
	 *     @type int      $companies_updated Number of existing companies that changed.
	 *     @type int      $contacts_added    Number of contacts added.
	 *     @type string[] $errors            Errors.
	 * }
	 */
	public static function run( array $plan ): array {
		$report = array(
			'sections_created'  => 0,
			'companies_created' => 0,
			'companies_updated' => 0,
			'contacts_added'    => 0,
			'errors'            => array(),
		);

		$section_ids = self::create_sections( $plan['sections'], $report );
		$company_ids = Names::get_company_ids_by_name();

		foreach ( $plan['companies'] as $key => $company ) {
			$term_ids = array();

			foreach ( $company['sections'] as $section_key ) {
				if ( isset( $section_ids[ $section_key ] ) ) {
					$term_ids[] = $section_ids[ $section_key ];
				}
			}

			if ( isset( $company_ids[ $key ] ) ) {
				self::update_company( $company_ids[ $key ], $company, $term_ids, $report );
			} else {
				self::create_company( $company, $term_ids, $report );
			}
		}

		return $report;
	}

	/**
	 * Creates the sections that do not exist and returns all section IDs by normalized name.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $sections Planned sections.
	 * @param array   $report   Report. The function updates it.
	 * @return array<string, int>
	 */
	private static function create_sections( array $sections, array &$report ): array {
		$existing = Names::get_sections_by_name();
		$ids      = array();

		foreach ( $sections as $key => $section ) {
			if ( isset( $existing[ $key ] ) ) {
				$ids[ $key ] = $existing[ $key ]->term_id;
				continue;
			}

			$result = wp_insert_term( wp_slash( $section['name'] ), Post_Types::SECTION, array( 'description' => wp_slash( $section['description'] ) ) );

			if ( is_wp_error( $result ) ) {
				/* translators: %s: Section name. */
				$report['errors'][] = sprintf( __( 'Section %s could not be created.', 'lobbyboard' ), $section['name'] );
				continue;
			}

			$ids[ $key ] = (int) $result['term_id'];
			++$report['sections_created'];
		}

		return $ids;
	}

	/**
	 * Creates a published company.
	 *
	 * @since 0.1.0
	 *
	 * @param array $company  Planned company.
	 * @param int[] $term_ids Section term IDs.
	 * @param array $report   Report. The function updates it.
	 * @return void
	 */
	private static function create_company( array $company, array $term_ids, array &$report ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => Post_Types::COMPANY,
				'post_status' => empty( $company['hidden'] ) ? 'publish' : 'draft',
				'post_title'  => wp_slash( $company['name'] ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			/* translators: %s: Company name. */
			$report['errors'][] = sprintf( __( 'Company %s could not be created.', 'lobbyboard' ), $company['name'] );
			return;
		}

		update_post_meta( $post_id, Post_Types::META_SUITE, wp_slash( $company['suite'] ) );
		update_post_meta( $post_id, Post_Types::META_WEBSITE, wp_slash( $company['website'] ) );
		update_post_meta( $post_id, Post_Types::META_CONTACTS, wp_slash( $company['contacts'] ) );
		wp_set_object_terms( $post_id, $term_ids, Post_Types::SECTION );

		++$report['companies_created'];
		$report['contacts_added'] += count( $company['contacts'] );
	}

	/**
	 * Adds new sections and contacts to an existing company, and sets an empty suite or website.
	 *
	 * @since 0.1.0
	 *
	 * @param int   $post_id  Company post ID.
	 * @param array $company  Planned company.
	 * @param int[] $term_ids Section term IDs.
	 * @param array $report   Report. The function updates it.
	 * @return void
	 */
	private static function update_company( int $post_id, array $company, array $term_ids, array &$report ) {
		$changed  = false;
		$suite    = Post_Types::sanitize_suite( get_post_meta( $post_id, Post_Types::META_SUITE, true ) );
		$contacts = Contacts::sanitize( get_post_meta( $post_id, Post_Types::META_CONTACTS, true ) );
		$keys     = array_map( array( Import_Plan::class, 'contact_key' ), $contacts );
		$current  = wp_get_object_terms( $post_id, Post_Types::SECTION, array( 'fields' => 'ids' ) );
		$new_ids  = array_diff( $term_ids, is_array( $current ) ? array_map( 'intval', $current ) : array() );

		if ( '' === $suite && '' !== $company['suite'] ) {
			update_post_meta( $post_id, Post_Types::META_SUITE, wp_slash( $company['suite'] ) );
			$changed = true;
		}

		if ( '' !== $company['website'] && '' === Post_Types::sanitize_website( get_post_meta( $post_id, Post_Types::META_WEBSITE, true ) ) ) {
			update_post_meta( $post_id, Post_Types::META_WEBSITE, wp_slash( $company['website'] ) );
			$changed = true;
		}

		$added = 0;

		foreach ( $company['contacts'] as $contact ) {
			if ( ! in_array( Import_Plan::contact_key( $contact ), $keys, true ) && count( $contacts ) < Contacts::MAX_CONTACTS ) {
				$contacts[] = $contact;
				++$added;
			}
		}

		if ( $added > 0 ) {
			update_post_meta( $post_id, Post_Types::META_CONTACTS, wp_slash( $contacts ) );
			$report['contacts_added'] += $added;
			$changed                   = true;
		}

		if ( ! empty( $new_ids ) ) {
			wp_set_object_terms( $post_id, array_values( $new_ids ), Post_Types::SECTION, true );
			$changed = true;
		}

		if ( $changed ) {
			++$report['companies_updated'];
		}
	}
}
