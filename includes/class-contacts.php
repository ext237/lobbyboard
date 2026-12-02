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
	 * Returns the contacts sorted by last name. Contacts with no name go last, in their stored order.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $contacts Sanitized contacts.
	 * @return array[]
	 */
	public static function sort_by_last_name( array $contacts ): array {
		$named   = array();
		$unnamed = array();

		foreach ( $contacts as $contact ) {
			if ( '' === trim( $contact['name'] ) ) {
				$unnamed[] = $contact;
			} else {
				$named[] = $contact;
			}
		}

		$named = Sorter::sort_by_name(
			$named,
			static function ( $contact ) {
				return self::get_last_name_key( $contact['name'] );
			},
			'contact'
		);

		return array_merge( $named, $unnamed );
	}

	/**
	 * Returns a sort key that starts with the last name, such as "stanfield kim stanfield, m.a., lpc".
	 *
	 * The function ignores text after the first comma, and credentials and suffixes at the end,
	 * such as "LPC", "PhD", or "Jr.". It keeps the full name at the end of the key to sort equal last names.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name Contact name.
	 * @return string
	 */
	public static function get_last_name_key( string $name ): string {
		$main        = trim( explode( ',', $name )[0] );
		$tokens      = preg_split( '/\s+/', $main );
		$tokens      = is_array( $tokens ) ? array_values( array_filter( $tokens ) ) : array();
		$is_all_caps = strtoupper( $main ) === $main;

		$token_count = count( $tokens );

		while ( $token_count > 1 && self::is_name_suffix( (string) end( $tokens ), $is_all_caps ) ) {
			array_pop( $tokens );
			--$token_count;
		}

		$last = empty( $tokens ) ? $name : (string) end( $tokens );

		return $last . ' ' . $name;
	}

	/**
	 * Returns true when a word at the end of a name is a credential or suffix.
	 *
	 * @since 0.1.0
	 *
	 * @param string $word        Last word of the name.
	 * @param bool   $is_all_caps True when the whole name is in capital letters.
	 * @return bool
	 */
	private static function is_name_suffix( string $word, bool $is_all_caps ): bool {
		$plain = strtolower( trim( $word, '.' ) );

		if ( in_array( $plain, array( 'jr', 'sr', 'ii', 'iii', 'iv', 'phd', 'md', 'dds', 'dc', 'esq', 'cpa' ), true ) ) {
			return true;
		}

		// A word in capital letters, such as "LPC" or "M.A.", is a credential, unless the whole name is in capitals.
		return ! $is_all_caps && (bool) preg_match( '/^[A-Z][A-Z.\-]+$/', $word );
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

			$clean_value = 'email' === $field ? sanitize_email( $raw_value ) : sanitize_text_field( $raw_value );

			$contact[ $field ] = mb_substr( $clean_value, 0, self::MAX_FIELD_LENGTH );
		}

		return $contact;
	}
}
