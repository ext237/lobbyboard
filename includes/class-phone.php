<?php
/**
 * Phone number links and display.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Builds tel: links and display text from a phone number as the editor typed it.
 *
 * The stored value never changes. These functions only read it.
 *
 * @since 0.1.0
 */
final class Phone {

	/**
	 * Returns a tel: URI for the phone number, or an empty string when it has no digits.
	 *
	 * @since 0.1.0
	 *
	 * @param string $phone Phone number as entered.
	 * @param string $ext   Extension as entered.
	 * @return string URI, such as "tel:+13615551234,12".
	 */
	public static function get_tel_uri( string $phone, string $ext = '' ): string {
		$phone  = trim( $phone );
		$digits = self::digits( $phone );

		if ( '' === $digits ) {
			return '';
		}

		$number = self::get_international_number( $phone, $digits );
		$ext    = self::digits( $ext );

		if ( '' !== $ext ) {
			$number .= ',' . $ext;
		}

		return 'tel:' . $number;
	}

	/**
	 * Returns the display text for the phone number and extension.
	 *
	 * @since 0.1.0
	 *
	 * @param string $phone Phone number as entered.
	 * @param string $ext   Extension as entered.
	 * @return string Display text. The caller must escape it.
	 */
	public static function get_display( string $phone, string $ext = '' ): string {
		$phone   = trim( $phone );
		$ext     = trim( $ext );
		$mode    = Settings::get_all()['phone_display'];
		$display = 'north_american' === $mode ? self::format_north_american( $phone ) : $phone;

		if ( '' !== $ext && '' !== $display ) {
			$display .= ' x' . $ext;
		}

		/**
		 * Filters the display text of a phone number.
		 *
		 * @since 0.1.0
		 *
		 * @param string $display Display text, with the extension when there is one.
		 * @param string $phone   Phone number as entered.
		 * @param string $ext     Extension as entered.
		 * @param string $mode    Phone display setting: 'as_entered' or 'north_american'.
		 */
		$filtered = apply_filters( 'lobbyboard_format_phone', $display, $phone, $ext, $mode );

		return is_string( $filtered ) ? $filtered : $display;
	}

	/**
	 * Returns a phone number without punctuation or spaces, and the extension separately.
	 *
	 * The import uses this function. A leading "+" stays. An extension at the end,
	 * such as "x12" or "ext. 12", moves to the extension when the extension is empty.
	 * A value with no digits, such as "Call the front desk", stays as it is.
	 *
	 * @since 0.1.0
	 *
	 * @param string $phone Phone number.
	 * @param string $ext   Extension.
	 * @return string[] Two values: the phone number and the extension.
	 */
	public static function normalize_for_storage( string $phone, string $ext = '' ): array {
		$phone = trim( $phone );
		$ext   = trim( $ext );

		if ( preg_match( '/^(.*?)\s*(?<![a-z])(?:x|ext\.?|extension)\s*[:#.]?\s*(\d+)\s*$/i', $phone, $matches ) && '' !== self::digits( $matches[1] ) ) {
			$phone = $matches[1];
			$ext   = '' === $ext ? $matches[2] : $ext;
		}

		$digits = self::digits( $phone );

		if ( '' === $digits ) {
			return array( $phone, $ext );
		}

		$prefix     = str_starts_with( $phone, '+' ) ? '+' : '';
		$ext_digits = self::digits( $ext );

		// Keep an extension that has no digits as it was entered.
		return array( $prefix . $digits, '' === $ext_digits ? $ext : $ext_digits );
	}

	/**
	 * Returns the number in "+{country}{digits}" form, or digits only when no country code applies.
	 *
	 * @since 0.1.0
	 *
	 * @param string $phone  Trimmed phone number as entered.
	 * @param string $digits Digits of the phone number.
	 * @return string
	 */
	private static function get_international_number( string $phone, string $digits ): string {
		if ( str_starts_with( $phone, '+' ) ) {
			return '+' . $digits;
		}

		// "00" is the international call prefix in many countries. It means the same as "+".
		if ( str_starts_with( $digits, '00' ) ) {
			return '+' . substr( $digits, 2 );
		}

		$country_code = Settings::get_all()['country_code'];

		if ( '' === $country_code ) {
			return $digits;
		}

		// A North American number with its leading 1 already contains the country code.
		if ( '1' === $country_code && 11 === strlen( $digits ) && str_starts_with( $digits, '1' ) ) {
			return '+' . $digits;
		}

		return '+' . $country_code . $digits;
	}

	/**
	 * Returns "(361) 555-1234" for a 10-digit number, or 11 digits that start with 1.
	 *
	 * @since 0.1.0
	 *
	 * @param string $phone Phone number as entered.
	 * @return string Formatted number, or the value as entered for other numbers.
	 */
	private static function format_north_american( string $phone ): string {
		$digits = self::digits( $phone );

		if ( 11 === strlen( $digits ) && str_starts_with( $digits, '1' ) ) {
			$digits = substr( $digits, 1 );
		}

		if ( 10 !== strlen( $digits ) ) {
			return $phone;
		}

		return sprintf( '(%s) %s-%s', substr( $digits, 0, 3 ), substr( $digits, 3, 3 ), substr( $digits, 6 ) );
	}

	/**
	 * Returns only the digits of a value.
	 *
	 * @since 0.1.0
	 *
	 * @param string $value Value.
	 * @return string
	 */
	private static function digits( string $value ): string {
		return (string) preg_replace( '/\D+/', '', $value );
	}
}
