<?php
/**
 * Company contact list.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defines the schema and sanitization for the contacts stored on a company.
 *
 * @since 0.1.0
 */
final class Contacts {

	/**
	 * Maximum number of contacts on one company.
	 *
	 * This limit keeps the stored meta and REST payloads bounded.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_CONTACTS = 100;

	/**
	 * Maximum length of one contact field, in characters.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_FIELD_LENGTH = 200;

	/**
	 * Returns the contact field names in display order.
	 *
	 * @since 0.1.0
	 *
	 * @return string[]
	 */
	public static function get_fields(): array {
		return array( 'name', 'phone', 'phone_ext', 'email', 'website' );
	}

	/**
	 * Returns the JSON schema for the contacts array.
	 *
	 * Email values have no 'email' format here. A format rule rejects the empty string,
	 * and every contact field is optional.
	 *
	 * @since 0.1.0
	 *
	 * @return array JSON schema.
	 */
	public static function get_schema(): array {
		$properties = array();

		foreach ( self::get_fields() as $field ) {
			$properties[ $field ] = array(
				'type'      => 'string',
				'maxLength' => self::MAX_FIELD_LENGTH,
			);
		}

		return array(
			'type'     => 'array',
			'maxItems' => self::MAX_CONTACTS,
			'items'    => array(
				'type'                 => 'object',
				'properties'           => $properties,
				'additionalProperties' => false,
			),
		);
	}

	/**
	 * Returns a sanitized, ordered list of contacts.
	 *
	 * The function keeps the stored order and keeps contacts with all fields empty.
	 * It removes unknown keys and limits the list to MAX_CONTACTS items.
	 *
	 * @since 0.1.0
	 *
	 * @param mixed $value Raw contacts value.
	 * @return array[] Contacts. Each contact has the keys from get_fields(), with string values.
	 */
	public static function sanitize( $value ): array {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$contacts = array();

		foreach ( array_slice( array_values( $value ), 0, self::MAX_CONTACTS ) as $raw_contact ) {
			if ( is_array( $raw_contact ) ) {
				$contacts[] = self::sanitize_contact( $raw_contact );
			}
		}

		return $contacts;
	}

	/**
	 * Returns a website URL with an http or https scheme, or an empty string.
	 *
	 * A value without a scheme, such as "example.com", gets "https://".
	 *
	 * @since 0.1.0
	 *
	 * @param string $value Website value.
	 * @return string
	 */
	public static function sanitize_website( string $value ): string {
		$value = trim( $value );

		if ( '' === $value ) {
			return '';
		}

		if ( ! preg_match( '#^https?://#i', $value ) ) {
			$value = 'https://' . $value;
		}

		return esc_url_raw( $value, array( 'http', 'https' ) );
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
	 * Returns one sanitized contact with every field present.
	 *
	 * @since 0.1.0
	 *
	 * @param array $raw_contact Raw contact fields.
	 * @return array Contact with the keys from get_fields().
	 */
	private static function sanitize_contact( array $raw_contact ): array {
		$contact = array();

		foreach ( self::get_fields() as $field ) {
			$raw_value = isset( $raw_contact[ $field ] ) && is_scalar( $raw_contact[ $field ] )
				? (string) $raw_contact[ $field ]
				: '';

			if ( 'email' === $field ) {
				$clean_value = sanitize_email( $raw_value );
			} elseif ( 'website' === $field ) {
				$clean_value = self::sanitize_website( $raw_value );
			} else {
				$clean_value = sanitize_text_field( $raw_value );
			}

			$contact[ $field ] = mb_substr( $clean_value, 0, self::MAX_FIELD_LENGTH );
		}

		return $contact;
	}
}
