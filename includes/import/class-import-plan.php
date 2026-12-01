<?php
/**
 * Import column mapping and dry-run plan.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Converts mapped rows into a plan of sections, companies, and contacts.
 *
 * The plan merges duplicates and matches existing data by normalized name,
 * so a second run of the same import creates no duplicates. Building a plan
 * changes no data.
 *
 * @since 0.1.0
 */
final class Import_Plan {

	/**
	 * Returns the import fields and their labels.
	 *
	 * @since 0.1.0
	 *
	 * @param bool $include_section True to include the section field. Only CSV imports map it.
	 * @return array<string, string>
	 */
	public static function get_fields( bool $include_section ): array {
		$fields = array(
			''          => __( 'Do not import', 'lobbyboard' ),
			'section'   => __( 'Section', 'lobbyboard' ),
			'company'   => __( 'Company', 'lobbyboard' ),
			'suite'     => __( 'Suite', 'lobbyboard' ),
			'contact'   => __( 'Contact name', 'lobbyboard' ),
			'phone'     => __( 'Phone', 'lobbyboard' ),
			'phone_ext' => __( 'Extension', 'lobbyboard' ),
			'email'     => __( 'Email', 'lobbyboard' ),
		);

		if ( ! $include_section ) {
			unset( $fields['section'] );
		}

		return $fields;
	}

	/**
	 * Returns a guessed field for each header cell.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $header          Header row.
	 * @param bool     $include_section True when the section field is available.
	 * @return string[] Field for each column. An empty string means "do not import".
	 */
	public static function guess_mapping( array $header, bool $include_section ): array {
		// Order matters. Check specific words first: "Phone ext" is an extension, "Contact name" is a contact.
		$patterns = array(
			'email'     => '/\b(e-?mail|mail)\b/',
			'phone_ext' => '/\b(ext|extension)\b/',
			'phone'     => '/\b(phone|telephone|tel|number)\b/',
			'suite'     => '/\b(suite|unit|room)\b/',
			'section'   => '/\b(section|category|categories|group)\b/',
			'contact'   => '/\b(contacts?|person|people)\b/',
			'company'   => '/\b(company|name|business|organi[sz]ation|tenant|firm)\b/',
		);

		if ( ! $include_section ) {
			unset( $patterns['section'] );
		}

		$mapping = array();
		$used    = array();

		foreach ( $header as $index => $cell ) {
			$label             = Names::normalize( self::clean_cell( (string) $cell ) );
			$mapping[ $index ] = '';

			foreach ( $patterns as $field => $pattern ) {
				if ( ! isset( $used[ $field ] ) && preg_match( $pattern, $label ) ) {
					$mapping[ $index ] = $field;
					$used[ $field ]    = true;
					break;
				}
			}
		}

		return $mapping;
	}

	/**
	 * Builds the plan for tables and their column mappings.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $tables   Tables from Import_Source. Each table can have its own mapping.
	 * @param array[] $mappings Column mapping for each table, in the same order.
	 * @return array {
	 *     Plan.
	 *
	 *     @type array[]  $sections  Sections keyed by normalized name: name, description, term_id.
	 *     @type array[]  $companies Companies keyed by normalized name.
	 *     @type string[] $warnings  Warnings for the preview.
	 * }
	 */
	public static function build( array $tables, array $mappings ): array {
		$plan = array(
			'sections'  => array(),
			'companies' => array(),
			'warnings'  => array(),
		);

		foreach ( $tables as $index => $table ) {
			$plan = self::add_table( $plan, $table, $mappings[ $index ] ?? array() );
		}

		return self::match_existing( $plan );
	}

	/**
	 * Adds the rows of one table to the plan.
	 *
	 * @since 0.1.0
	 *
	 * @param array $plan    Plan so far.
	 * @param array $table   Table.
	 * @param array $mapping Field for each column.
	 * @return array Plan.
	 */
	private static function add_table( array $plan, array $table, array $mapping ): array {
		$table_section = self::clean_cell( (string) $table['name'] );
		$last_company  = '';
		$row_count     = 0;

		if ( '' !== $table_section ) {
			$plan = self::add_section( $plan, $table_section, self::clean_cell( (string) $table['description'] ) );
		}

		foreach ( array_slice( $table['rows'], 1 ) as $offset => $row ) {
			$record      = self::map_row( $row, $mapping );
			$line_number = $offset + 2;
			$section     = '' !== $table_section ? $table_section : $record['section'];

			if ( self::is_empty_record( $record ) ) {
				continue;
			}

			if ( '' === $record['company'] ) {
				if ( '' === $last_company ) {
					/* translators: 1: Table or file name. 2: Row number. */
					$plan['warnings'][] = sprintf( __( '%1$s, row %2$d: no company name. The row was skipped.', 'lobbyboard' ), self::source_label( $table ), $line_number );
					continue;
				}

				// A row with contact data and no company name continues the company above it.
				$record['company'] = $last_company;
				/* translators: 1: Table or file name. 2: Row number. 3: Company name. */
				$plan['warnings'][] = sprintf( __( '%1$s, row %2$d: no company name. The contact was added to %3$s, from the row above.', 'lobbyboard' ), self::source_label( $table ), $line_number, $last_company );
			}

			if ( '' === $section ) {
				/* translators: 1: Table or file name. 2: Row number. */
				$plan['warnings'][] = sprintf( __( '%1$s, row %2$d: no section. The company will not show in the directory until you add a section.', 'lobbyboard' ), self::source_label( $table ), $line_number );
			} else {
				$plan = self::add_section( $plan, $section, '' );
			}

			$plan         = self::add_record( $plan, $record, $section, self::source_label( $table ), $line_number );
			$last_company = $record['company'];
			++$row_count;
		}

		if ( 0 === $row_count && '' !== $table_section ) {
			/* translators: %s: Table name. */
			$plan['warnings'][] = sprintf( __( '%s: the table has no company rows. The section will stay empty and hidden.', 'lobbyboard' ), $table_section );
		}

		return $plan;
	}

	/**
	 * Adds a section to the plan when the plan does not have it.
	 *
	 * @since 0.1.0
	 *
	 * @param array  $plan        Plan.
	 * @param string $name        Section name.
	 * @param string $description Section description.
	 * @return array Plan.
	 */
	private static function add_section( array $plan, string $name, string $description ): array {
		$key = Names::normalize( $name );

		if ( ! isset( $plan['sections'][ $key ] ) ) {
			$plan['sections'][ $key ] = array(
				'name'        => $name,
				'description' => $description,
				'term_id'     => 0,
			);
		}

		return $plan;
	}

	/**
	 * Adds one mapped record to the plan and merges it with a company of the same name.
	 *
	 * @since 0.1.0
	 *
	 * @param array  $plan        Plan.
	 * @param array  $record      Mapped record.
	 * @param string $section     Section name, or an empty string.
	 * @param string $source      Table or file label for warnings.
	 * @param int    $line_number Row number for warnings.
	 * @return array Plan.
	 */
	private static function add_record( array $plan, array $record, string $section, string $source, int $line_number ): array {
		$key = Names::normalize( $record['company'] );

		if ( ! isset( $plan['companies'][ $key ] ) ) {
			$plan['companies'][ $key ] = array(
				'name'       => $record['company'],
				'suite'      => $record['suite'],
				'sections'   => array(),
				'contacts'   => array(),
				'rows'       => 0,
				'company_id' => 0,
			);
		}

		$company = $plan['companies'][ $key ];
		++$company['rows'];

		if ( '' !== $section && ! in_array( Names::normalize( $section ), $company['sections'], true ) ) {
			$company['sections'][] = Names::normalize( $section );
		}

		if ( '' === $company['suite'] ) {
			$company['suite'] = $record['suite'];
		} elseif ( '' !== $record['suite'] && Names::normalize( $record['suite'] ) !== Names::normalize( $company['suite'] ) ) {
			/* translators: 1: Table or file name. 2: Row number. 3: Company name. 4: Suite kept. 5: Suite ignored. */
			$plan['warnings'][] = sprintf( __( '%1$s, row %2$d: %3$s has suite %4$s in an earlier row. Suite %5$s was ignored.', 'lobbyboard' ), $source, $line_number, $company['name'], $company['suite'], $record['suite'] );
		}

		$plan['companies'][ $key ] = $company;

		return self::add_contact( $plan, $key, $record, $source, $line_number );
	}

	/**
	 * Adds the contact of a record to its company when the company does not have it.
	 *
	 * @since 0.1.0
	 *
	 * @param array  $plan        Plan.
	 * @param string $key         Normalized company name.
	 * @param array  $record      Mapped record.
	 * @param string $source      Table or file label for warnings.
	 * @param int    $line_number Row number for warnings.
	 * @return array Plan.
	 */
	private static function add_contact( array $plan, string $key, array $record, string $source, int $line_number ): array {
		$contact = Contacts::sanitize(
			array(
				array(
					'name'      => $record['contact'],
					'phone'     => $record['phone'],
					'phone_ext' => $record['phone_ext'],
					'email'     => $record['email'],
				),
			)
		)[0];

		if ( '' !== $record['email'] && ! is_email( $record['email'] ) ) {
			/* translators: 1: Table or file name. 2: Row number. 3: Email address. */
			$plan['warnings'][] = sprintf( __( '%1$s, row %2$d: "%3$s" is not a valid email address. The contact is imported without it.', 'lobbyboard' ), $source, $line_number, $record['email'] );
			$contact['email']   = '';
		}

		if ( '' === implode( '', $contact ) ) {
			return $plan;
		}

		$contact_key = self::contact_key( $contact );

		foreach ( $plan['companies'][ $key ]['contacts'] as $existing ) {
			if ( self::contact_key( $existing ) === $contact_key ) {
				return $plan;
			}
		}

		$plan['companies'][ $key ]['contacts'][] = $contact;

		return $plan;
	}

	/**
	 * Returns the key that identifies duplicate contacts: name and email, or the phone when both are empty.
	 *
	 * @since 0.1.0
	 *
	 * @param array $contact Contact.
	 * @return string
	 */
	public static function contact_key( array $contact ): string {
		$name  = Names::normalize( (string) ( $contact['name'] ?? '' ) );
		$email = strtolower( trim( (string) ( $contact['email'] ?? '' ) ) );

		if ( '' === $name && '' === $email ) {
			return 'phone:' . preg_replace( '/\D+/', '', (string) ( $contact['phone'] ?? '' ) ) . ',' . ( $contact['phone_ext'] ?? '' );
		}

		return $name . '|' . $email;
	}

	/**
	 * Adds the IDs of existing sections and companies with the same normalized names.
	 *
	 * @since 0.1.0
	 *
	 * @param array $plan Plan.
	 * @return array Plan.
	 */
	private static function match_existing( array $plan ): array {
		$sections  = Names::get_sections_by_name();
		$companies = Names::get_company_ids_by_name();

		foreach ( array_keys( $plan['sections'] ) as $key ) {
			$plan['sections'][ $key ]['term_id'] = isset( $sections[ $key ] ) ? $sections[ $key ]->term_id : 0;
		}

		foreach ( array_keys( $plan['companies'] ) as $key ) {
			$plan['companies'][ $key ]['company_id'] = $companies[ $key ] ?? 0;
		}

		return $plan;
	}

	/**
	 * Returns the mapped, cleaned values of one row.
	 *
	 * @since 0.1.0
	 *
	 * @param array $row     Row cells.
	 * @param array $mapping Field for each column.
	 * @return array<string, string> Values for section, company, suite, contact, phone, phone_ext, and email.
	 */
	private static function map_row( array $row, array $mapping ): array {
		$record = array_fill_keys( array( 'section', 'company', 'suite', 'contact', 'phone', 'phone_ext', 'email' ), '' );

		foreach ( $mapping as $index => $field ) {
			if ( '' === $field || ! isset( $record[ $field ] ) || '' !== $record[ $field ] ) {
				continue;
			}

			$cell             = isset( $row[ $index ] ) ? (string) $row[ $index ] : '';
			$record[ $field ] = 'email' === $field ? self::extract_email( $cell ) : self::clean_cell( $cell );
		}

		return $record;
	}

	/**
	 * Returns true when a record has no values.
	 *
	 * @since 0.1.0
	 *
	 * @param array $record Mapped record.
	 * @return bool
	 */
	private static function is_empty_record( array $record ): bool {
		unset( $record['section'] );

		return '' === implode( '', $record );
	}

	/**
	 * Returns plain text from a cell: HTML removed, entities decoded, whitespace collapsed.
	 *
	 * @since 0.1.0
	 *
	 * @param string $cell Cell value.
	 * @return string
	 */
	public static function clean_cell( string $cell ): string {
		$text = wp_strip_all_tags( str_ireplace( array( '<br>', '<br/>', '<br />' ), ' ', $cell ) );

		return trim( (string) preg_replace( '/\s+/u', ' ', Names::decode( $text ) ) );
	}

	/**
	 * Returns the email address from a cell, including a cell with a mailto: link.
	 *
	 * @since 0.1.0
	 *
	 * @param string $cell Cell value.
	 * @return string
	 */
	private static function extract_email( string $cell ): string {
		if ( preg_match( '/mailto:([^"\'?>\s]+)/i', $cell, $matches ) ) {
			return trim( rawurldecode( $matches[1] ) );
		}

		return self::clean_cell( $cell );
	}

	/**
	 * Returns a label for a table in warnings.
	 *
	 * @since 0.1.0
	 *
	 * @param array $table Table.
	 * @return string
	 */
	private static function source_label( array $table ): string {
		return '' !== $table['name'] ? self::clean_cell( (string) $table['name'] ) : __( 'CSV file', 'lobbyboard' );
	}
}
