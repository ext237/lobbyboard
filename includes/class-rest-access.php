<?php
/**
 * REST access restriction.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Blocks every core REST request for directory data from users without lobbyboard_manage.
 *
 * Core REST routes let any visitor read published posts and terms. The directory
 * data is available only to directory managers through REST. Visitors see it on
 * the page that contains the shortcode.
 *
 * @since 0.1.0
 */
final class Rest_Access {

	/**
	 * Returns the core REST route prefixes for the directory data.
	 *
	 * @since 0.1.0
	 *
	 * @return string[]
	 */
	public static function get_protected_route_prefixes(): array {
		return array(
			'/wp/v2/lobbyboard-companies',
			'/wp/v2/lobbyboard-sections',
		);
	}

	/**
	 * Returns an error for a protected route when the current user cannot manage the directory.
	 *
	 * Callback for the rest_request_before_callbacks filter.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed            $response Response so far. A WP_Error stops the request.
	 * @param array            $handler  Route handler. Not used.
	 * @param \WP_REST_Request $request  Current request.
	 * @return mixed The received response, or a WP_Error when access is denied.
	 */
	public static function restrict( $response, $handler, $request ) {
		if ( is_wp_error( $response ) || ! $request instanceof \WP_REST_Request ) {
			return $response;
		}

		if ( ! self::is_protected_route( $request->get_route() ) ) {
			return $response;
		}

		if ( current_user_can( Capabilities::MANAGE ) ) {
			return $response;
		}

		return new \WP_Error(
			'rest_forbidden',
			__( 'Sorry, you are not allowed to access the directory data.', 'lobbyboard' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}

	/**
	 * Returns true when the route is a protected directory route.
	 *
	 * The function compares whole path segments, so "/wp/v2/lobbyboard-companies-x" does not match.
	 *
	 * @since 0.1.0
	 *
	 * @param string $route REST route, such as "/wp/v2/lobbyboard-companies/12".
	 * @return bool
	 */
	private static function is_protected_route( string $route ): bool {
		$route = untrailingslashit( strtolower( $route ) );

		foreach ( self::get_protected_route_prefixes() as $prefix ) {
			if ( $route === $prefix || str_starts_with( $route, $prefix . '/' ) ) {
				return true;
			}
		}

		return false;
	}
}
