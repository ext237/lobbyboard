<?php
/**
 * Import row parsing.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Converts one table row into a company record with a list of contacts.
 *
 * A cell can contain more than one value on separate lines. TablePress stores
 * these lines with line breaks and shows them with <br> tags. The parser pairs
 * the lines of the contact, phone, extension, and email cells by position.
 *
 * @since 0.1.0
 */
final class Import_Row {

	/**
	 * Import fields.
	 *
	 * @since 0.1.0
	 * @var string[]
	 */
	const FIELDS = array( 'section', 'company', 'suite', 'contact', 'phone', 'phone_ext', 'email' );

	/**
	 * Returns the record of one row.
	 *
	 * @since 0.1.0
	 *
	 * @param array    $row     Row cells.
	 * @param string[] $mapping Field for each column.
	 * @return array {
	 *     Record.
	 *
	 *     @type string   $section  Section name, or an empty string.
	 *     @type string   $company  Company name, or an empty string.
	 *     @type string[] $suites   Suites.
	 *     @type array[]  $contacts Raw contacts with name, phone, phone_ext, and email keys.
	 * }
	 */
	public static function parse( array $row, array $mapping ): array {
		$lines = array_fill_keys( self::FIELDS, array() );

		foreach ( $mapping as $index => $field ) {
			if ( '' === $field || ! isset( $lines[ $field ] ) || ! empty( $lines[ $field ] ) ) {
				continue;
			}

			$cell            = isset( $row[ $index ] ) ? (string) $row[ $index ] : '';
			$lines[ $field ] = self::split_lines( $cell, 'contact' === $field );
		}

		return array(
			'section'  => implode( ' ', array_filter( $lines['section'] ) ),
			'company'  => implode( ' ', array_filter( $lines['company'] ) ),
			'suites'   => array_values( array_filter( $lines['suite'] ) ),
			'contacts' => self::pair_contacts( $lines ),
		);
	}

	/**
	 * Returns true when the record has no company, suite, or contact data.
	 *
	 * @since 0.1.0
	 *
	 * @param array $record Record from parse().
	 * @return bool
	 */
	public static function is_empty( array $record ): bool {
		if ( '' !== $record['company'] || ! empty( $record['suites'] ) ) {
			return false;
		}

		foreach ( $record['contacts'] as $contact ) {
			if ( '' !== implode( '', $contact ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Returns the lines of a cell as plain text.
	 *
	 * Line breaks and <br> tags separate lines. In a contact name cell, three or
	 * more spaces also separate names. Empty lines at the end are removed. Other
	 * empty lines stay, so the positions still match the other cells.
	 *
	 * @since 0.1.0
	 *
	 * @param string $cell              Cell value.
	 * @param bool   $split_wide_spaces True to also split on three or more spaces.
	 * @return string[]
	 */
	public static function split_lines( string $cell, bool $split_wide_spaces ): array {
		$cell = (string) preg_replace( '/<br\s*\/?>\R?/i', "\n", $cell );

		// Replace a mailto: link with its address before the tags are removed.
		$cell = (string) preg_replace_callback(
			'/<a\s[^>]*href\s*=\s*["\']mailto:([^"\'?]+)[^>]*>.*?<\/a>/is',
			static function ( $matches ) {
				return rawurldecode( $matches[1] );
			},
			$cell
		);

		$parts = preg_split( $split_wide_spaces ? '/\R|\h{3,}/u' : '/\R/u', $cell );
		$lines = array_map( array( Import_Plan::class, 'clean_cell' ), is_array( $parts ) ? $parts : array( $cell ) );

		while ( ! empty( $lines ) && '' === end( $lines ) ) {
			array_pop( $lines );
		}

		return $lines;
	}

	/**
	 * Returns contacts made from the lines of the contact cells, paired by position.
	 *
	 * If two or more names share one phone line or one email line, each contact gets it.
	 * If one name has two or more phones, the extra phones become contacts with no name.
	 *
	 * @since 0.1.0
	 *
	 * @param array<string, string[]> $lines Lines of each field.
	 * @return array[] Contacts with name, phone, phone_ext, and email keys.
	 */
	private static function pair_contacts( array $lines ): array {
		$names       = $lines['contact'];
		$phones      = $lines['phone'];
		$exts        = $lines['phone_ext'];
		$emails      = $lines['email'];
		$count       = max( 1, count( $names ), count( $phones ), count( $emails ) );
		$share_phone = count( $names ) > 1 && 1 === count( $phones );
		$share_email = count( $names ) > 1 && 1 === count( $emails );
		$contacts    = array();

		for ( $index = 0; $index < $count; $index++ ) {
			$phone_index = $share_phone ? 0 : $index;
			$contacts[]  = array(
				'name'      => $names[ $index ] ?? '',
				'phone'     => $phones[ $phone_index ] ?? '',
				'phone_ext' => $exts[ $phone_index ] ?? '',
				'email'     => $emails[ $share_email ? 0 : $index ] ?? '',
			);
		}

		return $contacts;
	}

	/**
	 * Returns the email address or website in an email cell line.
	 *
	 * A value without "@" that looks like a domain, such as "example.com", is a website.
	 *
	 * @since 0.1.0
	 *
	 * @param string $value Email cell line.
	 * @return array{email: string, website: string, invalid: bool}
	 */
	public static function classify_email( string $value ): array {
		$value  = trim( $value );
		$result = array(
			'email'   => '',
			'website' => '',
			'invalid' => false,
		);

		if ( '' === $value ) {
			return $result;
		}

		if ( is_email( $value ) ) {
			$result['email'] = $value;
		} elseif ( preg_match( '#^(https?://)?([a-z0-9-]+\.)+[a-z]{2,}(/\S*)?$#i', $value ) ) {
			$result['website'] = $value;
		} else {
			$result['invalid'] = true;
		}

		return $result;
	}
}
