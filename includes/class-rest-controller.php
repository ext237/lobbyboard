<?php
/**
 * LobbyBoard REST routes.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Provides the lobbyboard/v1 routes that the Companies screen uses.
 *
 * A plugin namespace keeps one response shape, one permission rule, and clear
 * error messages for the grid. Core wp/v2 routes are restricted by Rest_Access.
 * WordPress verifies the wp_rest nonce for cookie requests before these callbacks run.
 *
 * @since 0.1.0
 */
final class REST_Controller {

	/**
	 * REST namespace.
	 *
	 * @since 0.1.0
	 * @var string
	 */
	const ROUTE_NAMESPACE = 'lobbyboard/v1';

	/**
	 * Company statuses that the grid shows.
	 *
	 * @since 0.1.0
	 * @var string[]
	 */
	const GRID_STATUSES = array( 'publish', 'draft', 'pending', 'private', 'future' );

	/**
	 * Registers the routes.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	public static function register_routes() {
		$manage = array( self::class, 'can_manage' );

		register_rest_route(
			self::ROUTE_NAMESPACE,
			'/companies',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( self::class, 'get_companies' ),
					'permission_callback' => $manage,
				),
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( self::class, 'create_company' ),
					'permission_callback' => $manage,
					'args'                => self::get_company_args( true ),
				),
			)
		);

		register_rest_route(
			self::ROUTE_NAMESPACE,
			'/companies/(?P<id>\d+)',
			array(
				array(
					'methods'             => \WP_REST_Server::EDITABLE,
					'callback'            => array( self::class, 'update_company' ),
					'permission_callback' => $manage,
					'args'                => self::get_company_args( false ),
				),
				array(
					'methods'             => \WP_REST_Server::DELETABLE,
					'callback'            => array( self::class, 'delete_company' ),
					'permission_callback' => $manage,
				),
			)
		);

		self::register_section_routes();
	}

	/**
	 * Registers the section routes.
	 *
	 * @since 0.1.0
	 *
	 * @return void
	 */
	private static function register_section_routes() {
		$manage = array( self::class, 'can_manage' );

		register_rest_route(
			self::ROUTE_NAMESPACE,
			'/sections',
			array(
				array(
					'methods'             => \WP_REST_Server::READABLE,
					'callback'            => array( self::class, 'get_sections' ),
					'permission_callback' => $manage,
				),
				array(
					'methods'             => \WP_REST_Server::CREATABLE,
					'callback'            => array( self::class, 'create_section' ),
					'permission_callback' => $manage,
					'args'                => array(
						'name' => array(
							'type'              => 'string',
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
							'validate_callback' => array( self::class, 'validate_required_name' ),
						),
					),
				),
			)
		);
	}

	/**
	 * Returns true when the current user can manage the directory.
	 *
	 * @since 0.1.0
	 *
	 * @return bool
	 */
	public static function can_manage() {
		return current_user_can( Capabilities::MANAGE );
	}

	/**
	 * Returns all companies that the grid shows.
	 *
	 * @since 0.1.0
	 *
	 * @return \WP_REST_Response
	 */
	public static function get_companies() {
		$posts = get_posts(
			array(
				'post_type'      => Post_Types::COMPANY,
				'post_status'    => self::GRID_STATUSES,
				'posts_per_page' => Directory::MAX_COMPANIES,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		return rest_ensure_response( array_map( array( self::class, 'prepare_company' ), $posts ) );
	}

	/**
	 * Creates a published company.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function create_company( $request ) {
		$post_id = wp_insert_post(
			array(
				'post_type'   => Post_Types::COMPANY,
				'post_status' => false === $request['visible'] ? 'draft' : 'publish',
				'post_title'  => wp_slash( $request['name'] ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return self::error( 'lobbyboard_create_failed', __( 'The company could not be saved. Try again.', 'lobbyboard' ), 500 );
		}

		$saved = self::save_company_fields( $post_id, $request );

		if ( is_wp_error( $saved ) ) {
			return $saved;
		}

		$response = rest_ensure_response( self::prepare_company( get_post( $post_id ) ) );
		$response->set_status( 201 );

		return $response;
	}

	/**
	 * Updates the fields that the request contains.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function update_company( $request ) {
		$post = self::get_company_for( $request, 'edit_post' );

		if ( is_wp_error( $post ) ) {
			return $post;
		}

		$changes = array( 'ID' => $post->ID );

		if ( isset( $request['name'] ) ) {
			$changes['post_title'] = wp_slash( $request['name'] );
		}

		// A hidden company is a draft. The directory shows only published companies.
		if ( isset( $request['visible'] ) ) {
			$changes['post_status'] = $request['visible'] ? 'publish' : 'draft';
		}

		if ( count( $changes ) > 1 ) {
			$updated = wp_update_post( $changes, true );

			if ( is_wp_error( $updated ) ) {
				return self::error( 'lobbyboard_update_failed', __( 'The company could not be saved. Try again.', 'lobbyboard' ), 500 );
			}
		}

		$saved = self::save_company_fields( $post->ID, $request );

		if ( is_wp_error( $saved ) ) {
			return $saved;
		}

		return rest_ensure_response( self::prepare_company( get_post( $post->ID ) ) );
	}

	/**
	 * Moves a company to the Trash.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function delete_company( $request ) {
		$post = self::get_company_for( $request, 'delete_post' );

		if ( is_wp_error( $post ) ) {
			return $post;
		}

		if ( ! wp_trash_post( $post->ID ) ) {
			return self::error( 'lobbyboard_delete_failed', __( 'The company could not be moved to the Trash. Try again.', 'lobbyboard' ), 500 );
		}

		return rest_ensure_response(
			array(
				'id'      => $post->ID,
				'trashed' => true,
			)
		);
	}

	/**
	 * Returns all sections, including empty sections.
	 *
	 * @since 0.1.0
	 *
	 * @return \WP_REST_Response
	 */
	public static function get_sections() {
		$terms = get_terms(
			array(
				'taxonomy'   => Post_Types::SECTION,
				'hide_empty' => false,
				'number'     => 1000,
			)
		);

		$terms = is_array( $terms ) ? $terms : array();

		return rest_ensure_response( array_map( array( self::class, 'prepare_section' ), $terms ) );
	}

	/**
	 * Creates a section, or returns the existing section with the same name.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function create_section( $request ) {
		$name     = (string) $request['name'];
		$existing = Names::find_section( $name );

		if ( null !== $existing ) {
			return rest_ensure_response( self::prepare_section( $existing ) );
		}

		$result = wp_insert_term( wp_slash( $name ), Post_Types::SECTION );

		if ( is_wp_error( $result ) ) {
			return self::error( 'lobbyboard_section_failed', __( 'The section could not be created. Try again.', 'lobbyboard' ), 500 );
		}

		$response = rest_ensure_response( self::prepare_section( get_term( $result['term_id'], Post_Types::SECTION ) ) );
		$response->set_status( 201 );

		return $response;
	}

	/**
	 * Returns an error when a required name is empty after trimming.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Name.
	 * @return true|\WP_Error
	 */
	public static function validate_required_name( $value ) {
		if ( ! is_string( $value ) || '' === trim( sanitize_text_field( $value ) ) ) {
			return self::error( 'lobbyboard_name_required', __( 'Enter a name.', 'lobbyboard' ), 400 );
		}

		return true;
	}

	/**
	 * Returns an error when a contact list is not valid or contains a bad email address.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed            $value   Contacts.
	 * @param \WP_REST_Request $request Request. Not used.
	 * @param string           $param   Parameter name.
	 * @return true|\WP_Error
	 */
	public static function validate_contacts( $value, $request, $param ) {
		$valid = rest_validate_value_from_schema( $value, Contacts::get_schema(), $param );

		if ( is_wp_error( $valid ) ) {
			return $valid;
		}

		foreach ( array_values( $value ) as $index => $contact ) {
			$email = isset( $contact['email'] ) ? trim( $contact['email'] ) : '';

			if ( '' !== $email && ! is_email( $email ) ) {
				return new \WP_Error(
					'lobbyboard_invalid_email',
					/* translators: 1: Contact number, starting at 1. 2: Email address. */
					sprintf( __( 'Contact %1$d: "%2$s" is not a valid email address.', 'lobbyboard' ), $index + 1, $email ),
					array(
						'status'        => 400,
						'contact_index' => $index,
					)
				);
			}
		}

		return true;
	}

	/**
	 * Returns an error when a website is not empty and is not a domain or http(s) URL.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Website.
	 * @return true|\WP_Error
	 */
	public static function validate_website( $value ) {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $value || preg_match( '#^(https?://)?([a-z0-9-]+\.)+[a-z]{2,}(:\d+)?(/\S*)?$#i', $value ) ) {
			return true;
		}

		return self::error( 'lobbyboard_invalid_website', __( 'Enter a website such as example.com, or leave the field empty.', 'lobbyboard' ), 400 );
	}

	/**
	 * Returns an error when a section ID list contains an ID that is not a section.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed            $value   Section IDs.
	 * @param \WP_REST_Request $request Request. Not used.
	 * @param string           $param   Parameter name.
	 * @return true|\WP_Error
	 */
	public static function validate_sections( $value, $request, $param ) {
		$schema = array(
			'type'  => 'array',
			'items' => array( 'type' => 'integer' ),
		);
		$valid  = rest_validate_value_from_schema( $value, $schema, $param );

		if ( is_wp_error( $valid ) ) {
			return $valid;
		}

		foreach ( $value as $term_id ) {
			if ( ! term_exists( (int) $term_id, Post_Types::SECTION ) ) {
				return self::error( 'lobbyboard_invalid_section', __( 'A selected section no longer exists. Reload the page.', 'lobbyboard' ), 400 );
			}
		}

		return true;
	}

	/**
	 * Returns the company route arguments.
	 *
	 * @since 0.1.0
	 *
	 * @param bool $is_create True for the create route, where the name is required.
	 * @return array
	 */
	private static function get_company_args( bool $is_create ): array {
		return array(
			'name'     => array(
				'type'              => 'string',
				'required'          => $is_create,
				'sanitize_callback' => 'sanitize_text_field',
				'validate_callback' => array( self::class, 'validate_required_name' ),
			),
			'suite'    => array(
				'type'              => 'string',
				'sanitize_callback' => array( Post_Types::class, 'sanitize_suite' ),
			),
			'visible'  => array(
				'type' => 'boolean',
			),
			'website'  => array(
				'type'              => 'string',
				'validate_callback' => array( self::class, 'validate_website' ),
				'sanitize_callback' => array( Post_Types::class, 'sanitize_website' ),
			),
			'sections' => array(
				'type'              => 'array',
				'items'             => array( 'type' => 'integer' ),
				'validate_callback' => array( self::class, 'validate_sections' ),
			),
			'contacts' => array(
				'type'              => 'array',
				'validate_callback' => array( self::class, 'validate_contacts' ),
				'sanitize_callback' => array( Contacts::class, 'sanitize' ),
			),
		);
	}

	/**
	 * Saves the suite, sections, and contacts that the request contains.
	 *
	 * @since 0.1.0
	 *
	 * @param int              $post_id Company post ID.
	 * @param \WP_REST_Request $request Request.
	 * @return true|\WP_Error
	 */
	private static function save_company_fields( int $post_id, $request ) {
		if ( isset( $request['suite'] ) ) {
			update_post_meta( $post_id, Post_Types::META_SUITE, wp_slash( $request['suite'] ) );
		}

		if ( isset( $request['website'] ) ) {
			update_post_meta( $post_id, Post_Types::META_WEBSITE, wp_slash( $request['website'] ) );
		}

		if ( isset( $request['contacts'] ) ) {
			update_post_meta( $post_id, Post_Types::META_CONTACTS, wp_slash( self::normalize_phones( $request['contacts'] ) ) );
		}

		if ( isset( $request['sections'] ) ) {
			$result = wp_set_object_terms( $post_id, array_map( 'intval', $request['sections'] ), Post_Types::SECTION );

			if ( is_wp_error( $result ) ) {
				return self::error( 'lobbyboard_sections_failed', __( 'The sections could not be saved. Try again.', 'lobbyboard' ), 500 );
			}
		}

		return true;
	}

	/**
	 * Returns contacts with each phone stored as digits and the extension separate.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $contacts Sanitized contacts.
	 * @return array[]
	 */
	private static function normalize_phones( array $contacts ): array {
		foreach ( $contacts as $index => $contact ) {
			list( $contacts[ $index ]['phone'], $contacts[ $index ]['phone_ext'] ) = Phone::normalize_for_storage( $contact['phone'], $contact['phone_ext'] );
		}

		return $contacts;
	}

	/**
	 * Returns the company in the request when the current user has the meta capability for it.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_REST_Request $request    Request with an id parameter.
	 * @param string           $capability Meta capability: edit_post or delete_post.
	 * @return \WP_Post|\WP_Error
	 */
	private static function get_company_for( $request, string $capability ) {
		$post = get_post( absint( $request['id'] ) );

		if ( ! $post instanceof \WP_Post || Post_Types::COMPANY !== $post->post_type || 'trash' === $post->post_status ) {
			return self::error( 'lobbyboard_not_found', __( 'The company was not found. Another user may have deleted it. Reload the page.', 'lobbyboard' ), 404 );
		}

		if ( ! current_user_can( $capability, $post->ID ) ) {
			return self::error( 'lobbyboard_forbidden', __( 'You are not allowed to change this company.', 'lobbyboard' ), rest_authorization_required_code() );
		}

		return $post;
	}

	/**
	 * Returns the response data for one company.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_Post $post Company post.
	 * @return array
	 */
	private static function prepare_company( \WP_Post $post ): array {
		$data  = Directory::get_company_data( $post );
		$terms = get_the_terms( $post, Post_Types::SECTION );

		// Add display text for the Companies screen. The screen does not send these keys back.
		foreach ( $data['contacts'] as $index => $contact ) {
			$data['contacts'][ $index ]['phone_text']  = Phone::get_display( $contact['phone'], $contact['phone_ext'] );
			$data['contacts'][ $index ]['phone_input'] = Phone::get_display( $contact['phone'], '' );
		}

		$data['website_label'] = Post_Types::get_website_label( $data['website'] );
		$data['status']        = $post->post_status;
		$data['visible']       = 'publish' === $post->post_status;
		$data['sections']      = is_array( $terms ) ? array_map( array( self::class, 'prepare_section' ), $terms ) : array();

		return $data;
	}

	/**
	 * Returns the response data for one section.
	 *
	 * @since 0.1.0
	 *
	 * @param \WP_Term $term Section term.
	 * @return array
	 */
	private static function prepare_section( \WP_Term $term ): array {
		return array(
			'id'    => $term->term_id,
			'name'  => Names::decode( $term->name ),
			'slug'  => $term->slug,
			'count' => $term->count,
		);
	}

	/**
	 * Returns an error with an HTTP status.
	 *
	 * @since 0.1.0
	 *
	 * @param string $code    Error code.
	 * @param string $message Message that the grid shows.
	 * @param int    $status  HTTP status.
	 * @return \WP_Error
	 */
	private static function error( string $code, string $message, int $status ): \WP_Error {
		return new \WP_Error( $code, $message, array( 'status' => $status ) );
	}
}
