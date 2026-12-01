<?php
/**
 * Alphabetical sorting.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sorts sections and companies by name, case-insensitive and locale-aware where possible.
 *
 * @since 0.1.0
 */
final class Sorter {

	/**
	 * Sorts items in place by the name that the callback returns.
	 *
	 * @since 0.1.0
	 *
	 * @param array    $items    Items to sort.
	 * @param callable $get_name Returns the name of an item.
	 * @param string   $context  'section' or 'company'. The lobbyboard_sort_key filter receives it.
	 * @return array Sorted items, with keys reset.
	 */
	public static function sort_by_name( array $items, callable $get_name, string $context ): array {
		$keyed = array();

		foreach ( $items as $item ) {
			$keyed[] = array(
				'key'  => self::get_sort_key( (string) $get_name( $item ), $context ),
				'item' => $item,
			);
		}

		$collator = self::get_collator();

		usort(
			$keyed,
			static function ( $a, $b ) use ( $collator ) {
				if ( null !== $collator ) {
					return $collator->compare( $a['key'], $b['key'] );
				}

				return strnatcasecmp( $a['key'], $b['key'] );
			}
		);

		return array_column( $keyed, 'item' );
	}

	/**
	 * Returns the sort key for a name.
	 *
	 * @since 0.1.0
	 *
	 * @param string $name    Section or company name.
	 * @param string $context 'section' or 'company'.
	 * @return string
	 */
	public static function get_sort_key( string $name, string $context ): string {
		$key = function_exists( 'mb_strtolower' ) ? mb_strtolower( $name ) : strtolower( $name );

		// The intl collator handles accents. Without it, remove them for a useful order.
		if ( ! class_exists( 'Collator' ) ) {
			$key = remove_accents( $key );
		}

		/**
		 * Filters the key that sorts a section or company name.
		 *
		 * For example, remove a leading "the " so that "The Example Co" sorts under E.
		 *
		 * @since 0.1.0
		 *
		 * @param string $key     Sort key. Lowercase name by default.
		 * @param string $name    Original name.
		 * @param string $context 'section' or 'company'.
		 */
		$filtered = apply_filters( 'lobbyboard_sort_key', $key, $name, $context );

		return is_string( $filtered ) ? $filtered : $key;
	}

	/**
	 * Returns a collator for the site locale, or null when the intl extension is missing.
	 *
	 * @since 0.1.0
	 *
	 * @return \Collator|null
	 */
	private static function get_collator() {
		if ( ! class_exists( 'Collator' ) ) {
			return null;
		}

		$collator = new \Collator( determine_locale() );
		$collator->setAttribute( \Collator::NUMERIC_COLLATION, \Collator::ON );

		return $collator;
	}
}
