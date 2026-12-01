<?php
/**
 * Company post type, section taxonomy, and company meta.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the directory data model.
 *
 * @since 0.1.0
 */
final class Post_Types {

	/**
	 * Company post type key.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const COMPANY = 'lobbyboard_company';

	/**
	 * Section taxonomy key.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const SECTION = 'lobbyboard_section';

	/**
	 * Meta key for the company suite.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const META_SUITE = '_lobbyboard_suite';

	/**
	 * Meta key for the company contacts.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const META_CONTACTS = '_lobbyboard_contacts';

	/**
	 * Meta key for the company website.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const META_WEBSITE = '_lobbyboard_website';

	/**
	 * Maximum length of the suite value, in characters.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_SUITE_LENGTH = 50;

	/**
	 * Registers the post type, the taxonomy, and the company meta.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register() {
		self::register_company_post_type();
		self::register_section_taxonomy();
		self::register_company_meta();
	}

	/**
	 * Registers the company post type.
	 *
	 * Every primitive capability maps to lobbyboard_manage. A role with that capability can
	 * create, publish, edit, and delete companies, and gets no publish rights for other content.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_company_post_type() {
		register_post_type(
			self::COMPANY,
			array(
				'labels'              => self::get_company_labels(),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				// The LobbyBoard menu replaces the core post list. See Admin_Menu.
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => true,
				'rest_base'           => 'lobbyboard-companies',
				'supports'            => array( 'title', 'custom-fields' ),
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'capability_type'     => array( 'lobbyboard_company', 'lobbyboard_companies' ),
				'map_meta_cap'        => true,
				'capabilities'        => self::get_company_capabilities(),
			)
		);
	}

	/**
	 * Registers the section taxonomy for companies.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_section_taxonomy() {
		register_taxonomy(
			self::SECTION,
			self::COMPANY,
			array(
				'labels'             => self::get_section_labels(),
				'hierarchical'       => false,
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => false,
				'show_tagcloud'      => false,
				'show_in_quick_edit' => true,
				'show_admin_column'  => true,
				'show_in_rest'       => true,
				'rest_base'          => 'lobbyboard-sections',
				'rewrite'            => false,
				'query_var'          => false,
				'capabilities'       => array(
					'manage_terms' => Capabilities::MANAGE,
					'edit_terms'   => Capabilities::MANAGE,
					'delete_terms' => Capabilities::MANAGE,
					'assign_terms' => Capabilities::MANAGE,
				),
			)
		);
	}

	/**
	 * Registers the suite and contacts meta on the company post type.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_company_meta() {
		register_post_meta(
			self::COMPANY,
			self::META_SUITE,
			array(
				'type'              => 'string',
				'description'       => __( 'Suite number, such as 110 or 200B.', 'lobbyboard' ),
				'single'            => true,
				'default'           => '',
				'sanitize_callback' => array( self::class, 'sanitize_suite' ),
				'auth_callback'     => array( self::class, 'can_edit_company_meta' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'      => 'string',
						'maxLength' => self::MAX_SUITE_LENGTH,
					),
				),
			)
		);

		register_post_meta(
			self::COMPANY,
			self::META_WEBSITE,
			array(
				'type'              => 'string',
				'description'       => __( 'Company website URL.', 'lobbyboard' ),
				'single'            => true,
				'default'           => '',
				'sanitize_callback' => array( self::class, 'sanitize_website' ),
				'auth_callback'     => array( self::class, 'can_edit_company_meta' ),
				'show_in_rest'      => array(
					'schema' => array(
						'type'      => 'string',
						'maxLength' => 200,
					),
				),
			)
		);

		register_post_meta(
			self::COMPANY,
			self::META_CONTACTS,
			array(
				'type'              => 'array',
				'description'       => __( 'Ordered list of company contacts.', 'lobbyboard' ),
				'single'            => true,
				'default'           => array(),
				'sanitize_callback' => array( Contacts::class, 'sanitize' ),
				'auth_callback'     => array( self::class, 'can_edit_company_meta' ),
				'show_in_rest'      => array(
					'schema' => Contacts::get_schema(),
				),
			)
		);
	}

	/**
	 * Returns a sanitized suite value.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Raw suite value.
	 * @return string Suite value. An empty string when the value is not a scalar.
	 */
	public static function sanitize_suite( $value ): string {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return mb_substr( sanitize_text_field( (string) $value ), 0, self::MAX_SUITE_LENGTH );
	}

	/**
	 * Returns a website URL with an http or https scheme, or an empty string.
	 *
	 * A value without a scheme, such as "example.com", gets "https://".
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Website value.
	 * @return string
	 */
	public static function sanitize_website( $value ): string {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		if ( '' === $value ) {
			return '';
		}

		if ( ! preg_match( '#^https?://#i', $value ) ) {
			$value = 'https://' . $value;
		}

		return mb_substr( esc_url_raw( $value, array( 'http', 'https' ) ), 0, 200 );
	}

	/**
	 * Returns the website text to display: the URL without the scheme or the last slash.
	 *
	 * @since 0.1.0
	 *
	 * @param string $url Website URL.
	 * @return string
	 */
	public static function get_website_label( string $url ): string {
		return rtrim( (string) preg_replace( '#^https?://#i', '', $url ), '/' );
	}

	/**
	 * Returns true when the current user can edit the meta of the given company.
	 *
	 * WordPress passes the post ID as the third argument. The edit_post meta capability
	 * maps to lobbyboard_manage through the post type capabilities.
	 *
	 * @since 0.1.0
	 *
	 * @param bool   $allowed  Whether the user can edit the meta. Not used.
	 * @param string $meta_key Meta key. Not used.
	 * @param int    $post_id  Company post ID.
	 * @return bool
	 */
	public static function can_edit_company_meta( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', absint( $post_id ) );
	}

	/**
	 * Returns the primitive capability map for the company post type.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, string> Primitive capability name to required capability.
	 */
	private static function get_company_capabilities(): array {
		$primitive_caps = array(
			'edit_posts',
			'edit_others_posts',
			'edit_private_posts',
			'edit_published_posts',
			'publish_posts',
			'read_private_posts',
			'delete_posts',
			'delete_others_posts',
			'delete_private_posts',
			'delete_published_posts',
			'create_posts',
		);

		$capabilities         = array_fill_keys( $primitive_caps, Capabilities::MANAGE );
		$capabilities['read'] = 'read';

		return $capabilities;
	}

	/**
	 * Returns the admin labels for the company post type.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, string>
	 */
	private static function get_company_labels(): array {
		return array(
			'name'                  => __( 'Companies', 'lobbyboard' ),
			'singular_name'         => __( 'Company', 'lobbyboard' ),
			'menu_name'             => __( 'LobbyBoard', 'lobbyboard' ),
			'all_items'             => __( 'Companies', 'lobbyboard' ),
			'add_new'               => __( 'Add Company', 'lobbyboard' ),
			'add_new_item'          => __( 'Add Company', 'lobbyboard' ),
			'edit_item'             => __( 'Edit Company', 'lobbyboard' ),
			'new_item'              => __( 'New Company', 'lobbyboard' ),
			'view_item'             => __( 'View Company', 'lobbyboard' ),
			'search_items'          => __( 'Search Companies', 'lobbyboard' ),
			'not_found'             => __( 'No companies found.', 'lobbyboard' ),
			'not_found_in_trash'    => __( 'No companies found in Trash.', 'lobbyboard' ),
			'item_published'        => __( 'Company published.', 'lobbyboard' ),
			'item_updated'          => __( 'Company updated.', 'lobbyboard' ),
			'items_list'            => __( 'Companies list', 'lobbyboard' ),
			'items_list_navigation' => __( 'Companies list navigation', 'lobbyboard' ),
			'filter_items_list'     => __( 'Filter companies list', 'lobbyboard' ),
		);
	}

	/**
	 * Returns the admin labels for the section taxonomy.
	 *
	 * @since 0.1.0
	 *
	 * @return array<string, string>
	 */
	private static function get_section_labels(): array {
		return array(
			'name'                       => __( 'Sections', 'lobbyboard' ),
			'singular_name'              => __( 'Section', 'lobbyboard' ),
			'menu_name'                  => __( 'Sections', 'lobbyboard' ),
			'all_items'                  => __( 'All Sections', 'lobbyboard' ),
			'edit_item'                  => __( 'Edit Section', 'lobbyboard' ),
			'view_item'                  => __( 'View Section', 'lobbyboard' ),
			'update_item'                => __( 'Update Section', 'lobbyboard' ),
			'add_new_item'               => __( 'Add Section', 'lobbyboard' ),
			'new_item_name'              => __( 'New Section Name', 'lobbyboard' ),
			'search_items'               => __( 'Search Sections', 'lobbyboard' ),
			'popular_items'              => __( 'Popular Sections', 'lobbyboard' ),
			'separate_items_with_commas' => __( 'Separate sections with commas', 'lobbyboard' ),
			'add_or_remove_items'        => __( 'Add or remove sections', 'lobbyboard' ),
			'choose_from_most_used'      => __( 'Choose from the most used sections', 'lobbyboard' ),
			'not_found'                  => __( 'No sections found.', 'lobbyboard' ),
			'no_terms'                   => __( 'No sections', 'lobbyboard' ),
			'back_to_items'              => __( '&larr; Go to Sections', 'lobbyboard' ),
		);
	}
}
