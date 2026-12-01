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
		return array( 'name', 'phone', 'phone_ext', 'email' );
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

			$clean_value = 'email' === $field
				? sanitize_email( $raw_value )
				: sanitize_text_field( $raw_value );

			$contact[ $field ] = mb_substr( $clean_value, 0, self::MAX_FIELD_LENGTH );
		}

		return $contact;
	}
}
