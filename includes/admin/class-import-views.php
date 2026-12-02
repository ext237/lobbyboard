<?php
/**
 * Import screen views.
 *
 * @package LobbyBoard
 * @since   0.1.0
 */

namespace LobbyBoard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the forms and tables of each import step.
 *
 * @since 0.1.0
 */
final class Import_Views {

	/**
	 * Maximum number of warnings that the preview lists.
	 *
	 * @since 0.1.0
	 * @var int
	 */
	const MAX_WARNINGS = 200;

	/**
	 * Renders the source step: TablePress tables and the CSV upload.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $tables TablePress table summaries.
	 * @return void
	 */
	public static function render_source( array $tables ) {
		?>
		<p><?php esc_html_e( 'The import shows a preview before it changes anything. It never changes or deletes the source data. You can run the same import again without creating duplicates.', 'lobbyboard' ); ?></p>

		<?php if ( ! empty( $tables ) ) : ?>
			<h2><?php esc_html_e( 'From TablePress', 'lobbyboard' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'lobbyboard_import_source' ); ?>
				<input type="hidden" name="action" value="lobbyboard_import_source">
				<input type="hidden" name="source" value="tablepress">
				<fieldset>
					<legend><?php esc_html_e( 'Select the tables to import. Each table becomes one section.', 'lobbyboard' ); ?></legend>
					<label class="lobbyboard-import-choice lobbyboard-select-all" hidden>
						<input type="checkbox" id="lobbyboard-select-all-tables">
						<strong><?php esc_html_e( 'Select all tables', 'lobbyboard' ); ?></strong>
					</label>
					<?php foreach ( $tables as $table ) : ?>
						<label class="lobbyboard-import-choice">
							<input type="checkbox" class="lobbyboard-table-choice" name="tables[]" value="<?php echo esc_attr( (string) $table['post_id'] ); ?>">
							<?php
							$label = '' !== $table['table_id']
								/* translators: 1: Table name. 2: TablePress table ID. 3: Number of rows. */
								? sprintf( __( '%1$s (ID %2$s, %3$d rows)', 'lobbyboard' ), $table['name'], $table['table_id'], $table['rows'] )
								/* translators: 1: Table name. 2: Number of rows. */
								: sprintf( __( '%1$s (%2$d rows)', 'lobbyboard' ), $table['name'], $table['rows'] );
							echo esc_html( $label );
							?>
						</label>
					<?php endforeach; ?>
				</fieldset>
				<?php submit_button( __( 'Next: map columns', 'lobbyboard' ), 'primary', 'submit', true ); ?>
			</form>
		<?php endif; ?>

		<h2><?php esc_html_e( 'From a CSV file', 'lobbyboard' ); ?></h2>
		<p>
			<?php esc_html_e( 'Use the columns section, company, suite, contact, phone, ext, and email. Use one row for each contact.', 'lobbyboard' ); ?>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lobbyboard_import_sample' ), 'lobbyboard_import_sample' ) ); ?>"><?php esc_html_e( 'Download a sample CSV file', 'lobbyboard' ); ?></a>
		</p>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'lobbyboard_import_source' ); ?>
			<input type="hidden" name="action" value="lobbyboard_import_source">
			<input type="hidden" name="source" value="csv">
			<label for="lobbyboard-csv"><?php esc_html_e( 'CSV file (2 MB maximum)', 'lobbyboard' ); ?></label>
			<input type="file" id="lobbyboard-csv" name="lobbyboard_csv" accept=".csv,text/csv" required>
			<?php submit_button( __( 'Next: map columns', 'lobbyboard' ), 'primary', 'submit', true ); ?>
		</form>
		<?php
	}

	/**
	 * Renders the mapping step: one field selector for each column.
	 *
	 * One mapping applies to all selected tables, because the tables use the same column order.
	 *
	 * @since 0.1.0
	 *
	 * @param array $state Import state.
	 * @return void
	 */
	public static function render_mapping( array $state ) {
		$fields = Import_Plan::get_fields( $state['include_section'] );
		$count  = count( $state['tables'] );
		?>
		<p>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %d: Number of tables or files. */
					_n( 'Check the field for each column. The mapping applies to %d table.', 'Check the field for each column. The mapping applies to all %d tables.', $count, 'lobbyboard' ),
					$count
				)
			);
			?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'lobbyboard_import_map' ); ?>
			<input type="hidden" name="action" value="lobbyboard_import_map">
			<p class="description"><?php esc_html_e( 'If the first row of a table is a header row, such as "Company, Contact, Phone", the import skips it. The preview lists each skipped header row.', 'lobbyboard' ); ?></p>
			<table class="widefat striped lobbyboard-import-table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Column', 'lobbyboard' ); ?></th>
						<th scope="col"><?php /* translators: %s: Table name. */ echo esc_html( sprintf( __( 'Example from %s', 'lobbyboard' ), self::table_label( $state['tables'][0] ) ) ); ?></th>
						<th scope="col"><?php esc_html_e( 'Import as', 'lobbyboard' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					for ( $column = 0; $column < $state['column_count']; $column++ ) {
						self::render_mapping_row( $state, $column, $fields );
					}
					?>
				</tbody>
			</table>
			<p class="submit">
				<?php submit_button( __( 'Next: preview', 'lobbyboard' ), 'primary', 'submit', false ); ?>
				<a class="button" href="<?php echo esc_url( Import_Page::step_url( 'source' ) ); ?>"><?php esc_html_e( 'Start over', 'lobbyboard' ); ?></a>
			</p>
		</form>
		<?php
	}

	/**
	 * Renders the mapping row of one column, with an example value from the first table.
	 *
	 * @since 0.1.0
	 *
	 * @param array                 $state  Import state.
	 * @param int                   $column Column index.
	 * @param array<string, string> $fields Field values and labels.
	 * @return void
	 */
	private static function render_mapping_row( array $state, int $column, array $fields ) {
		$rows      = $state['tables'][0]['rows'];
		$data_row  = $state['has_header'] ? ( $rows[1] ?? array() ) : ( $rows[0] ?? array() );
		$select_id = 'lobbyboard-map-' . $column;
		$example   = implode( ' / ', array_filter( Import_Row::split_lines( (string) ( $data_row[ $column ] ?? '' ), false ) ) );

		if ( $state['has_header'] ) {
			/* translators: 1: Header text. 2: Value from the first data row. */
			$example = sprintf( __( '%1$s (for example: %2$s)', 'lobbyboard' ), Import_Plan::clean_cell( (string) ( $rows[0][ $column ] ?? '' ) ), $example );
		}
		?>
		<tr>
			<th scope="row">
				<label for="<?php echo esc_attr( $select_id ); ?>"><?php /* translators: %d: Column number, starting at 1. */ echo esc_html( sprintf( __( 'Column %d', 'lobbyboard' ), $column + 1 ) ); ?></label>
			</th>
			<td><?php echo esc_html( $example ); ?></td>
			<td>
				<select id="<?php echo esc_attr( $select_id ); ?>" name="<?php echo esc_attr( 'mapping[' . $column . ']' ); ?>">
					<?php foreach ( $fields as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $state['mapping'][ $column ] ?? '', $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<?php
	}

	/**
	 * Returns a label for a table.
	 *
	 * @since 0.1.0
	 *
	 * @param array $table Table.
	 * @return string
	 */
	private static function table_label( array $table ): string {
		return '' !== $table['name'] ? Import_Plan::clean_cell( $table['name'] ) : __( 'the CSV file', 'lobbyboard' );
	}

	/**
	 * Renders the preview step. The preview changes no data.
	 *
	 * @since 0.1.0
	 *
	 * @param array $plan Plan from Import_Plan::build().
	 * @return void
	 */
	public static function render_preview( array $plan ) {
		$is_new        = static fn( $id ) => 0 === (int) $id;
		$new_sections  = count( array_filter( array_column( $plan['sections'], 'term_id' ), $is_new ) );
		$new_companies = count( array_filter( array_column( $plan['companies'], 'company_id' ), $is_new ) );
		$contacts      = array_sum( array_map( 'count', array_column( $plan['companies'], 'contacts' ) ) );
		?>
		<h2><?php esc_html_e( 'Preview', 'lobbyboard' ); ?></h2>
		<p><?php esc_html_e( 'Nothing has changed yet. Check the preview, then select "Run import".', 'lobbyboard' ); ?></p>
		<ul class="lobbyboard-import-summary">
			<li><?php /* translators: 1: Number of new sections. 2: Number of existing sections. */ echo esc_html( sprintf( __( 'Sections: %1$d new, %2$d existing', 'lobbyboard' ), $new_sections, count( $plan['sections'] ) - $new_sections ) ); ?></li>
			<li><?php /* translators: 1: Number of new companies. 2: Number of existing companies. */ echo esc_html( sprintf( __( 'Companies: %1$d new, %2$d existing', 'lobbyboard' ), $new_companies, count( $plan['companies'] ) - $new_companies ) ); ?></li>
			<li><?php /* translators: %d: Number of contacts. */ echo esc_html( sprintf( __( 'Contacts in the import: %d', 'lobbyboard' ), $contacts ) ); ?></li>
			<li><?php /* translators: %d: Number of warnings. */ echo esc_html( sprintf( __( 'Warnings: %d', 'lobbyboard' ), count( $plan['warnings'] ) ) ); ?></li>
		</ul>

		<?php if ( ! empty( $plan['warnings'] ) ) : ?>
			<h3><?php esc_html_e( 'Check these items', 'lobbyboard' ); ?></h3>
			<?php self::render_warnings( $plan['warnings'] ); ?>
		<?php endif; ?>
		<?php if ( ! empty( $plan['notes'] ) ) : ?>
			<h3><?php esc_html_e( 'For your information', 'lobbyboard' ); ?></h3>
			<?php self::render_warnings( $plan['notes'], 'notice-info' ); ?>
		<?php endif; ?>
		<?php self::render_plan_sections( $plan['sections'] ); ?>
		<?php self::render_plan_companies( $plan ); ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'lobbyboard_import_run' ); ?>
			<input type="hidden" name="action" value="lobbyboard_import_run">
			<p class="submit">
				<?php submit_button( __( 'Run import', 'lobbyboard' ), 'primary', 'submit', false ); ?>
				<a class="button" href="<?php echo esc_url( Import_Page::step_url( 'map' ) ); ?>"><?php esc_html_e( 'Back to column mapping', 'lobbyboard' ); ?></a>
			</p>
		</form>
		<?php
	}

	/**
	 * Renders the import report.
	 *
	 * @since 0.1.0
	 *
	 * @param array $report Report from Import_Runner::run().
	 * @return void
	 */
	public static function render_report( array $report ) {
		$notice_class = empty( $report['errors'] ) ? 'notice-success' : 'notice-warning';
		?>
		<div class="notice <?php echo esc_attr( $notice_class ); ?>">
			<p><?php esc_html_e( 'The import is complete.', 'lobbyboard' ); ?></p>
		</div>
		<ul class="lobbyboard-import-summary">
			<li><?php /* translators: %d: Number. */ echo esc_html( sprintf( __( 'Sections created: %d', 'lobbyboard' ), $report['sections_created'] ) ); ?></li>
			<li><?php /* translators: %d: Number. */ echo esc_html( sprintf( __( 'Companies created: %d', 'lobbyboard' ), $report['companies_created'] ) ); ?></li>
			<li><?php /* translators: %d: Number. */ echo esc_html( sprintf( __( 'Existing companies updated: %d', 'lobbyboard' ), $report['companies_updated'] ) ); ?></li>
			<li><?php /* translators: %d: Number. */ echo esc_html( sprintf( __( 'Contacts added: %d', 'lobbyboard' ), $report['contacts_added'] ) ); ?></li>
		</ul>
		<?php self::render_warnings( $report['errors'] ); ?>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=' . Admin_Menu::SLUG ) ); ?>"><?php esc_html_e( 'Go to Companies', 'lobbyboard' ); ?></a>
			<a class="button" href="<?php echo esc_url( Import_Page::step_url( 'source' ) ); ?>"><?php esc_html_e( 'Import more', 'lobbyboard' ); ?></a>
		</p>
		<?php
	}

	/**
	 * Renders a list of warnings or errors.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $messages     Messages.
	 * @param string   $notice_class Notice class. Default notice-warning.
	 * @return void
	 */
	private static function render_warnings( array $messages, string $notice_class = 'notice-warning' ) {
		if ( empty( $messages ) ) {
			return;
		}
		?>
		<div class="notice <?php echo esc_attr( $notice_class ); ?> inline">
			<ul class="lobbyboard-import-warnings">
				<?php foreach ( array_slice( $messages, 0, self::MAX_WARNINGS ) as $message ) : ?>
					<li><?php echo esc_html( $message ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( count( $messages ) > self::MAX_WARNINGS ) : ?>
				<p><?php /* translators: %d: Number of messages not shown. */ echo esc_html( sprintf( __( '%d more messages are not shown.', 'lobbyboard' ), count( $messages ) - self::MAX_WARNINGS ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Renders the planned sections.
	 *
	 * @since 0.1.0
	 *
	 * @param array[] $sections Planned sections.
	 * @return void
	 */
	private static function render_plan_sections( array $sections ) {
		?>
		<h3><?php esc_html_e( 'Sections', 'lobbyboard' ); ?></h3>
		<table class="widefat striped lobbyboard-import-table">
			<thead><tr><th scope="col"><?php esc_html_e( 'Section', 'lobbyboard' ); ?></th><th scope="col"><?php esc_html_e( 'Result', 'lobbyboard' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $sections as $section ) : ?>
					<tr>
						<td><?php echo esc_html( $section['name'] ); ?></td>
						<td><?php echo esc_html( $section['term_id'] ? __( 'Exists', 'lobbyboard' ) : __( 'New', 'lobbyboard' ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Renders the planned companies.
	 *
	 * @since 0.1.0
	 *
	 * @param array $plan Plan.
	 * @return void
	 */
	private static function render_plan_companies( array $plan ) {
		?>
		<h3><?php esc_html_e( 'Companies', 'lobbyboard' ); ?></h3>
		<table class="widefat striped lobbyboard-import-table">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Company', 'lobbyboard' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Suite', 'lobbyboard' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Sections', 'lobbyboard' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Contacts', 'lobbyboard' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Result', 'lobbyboard' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $plan['companies'] as $company ) : ?>
					<?php
					$section_names = array();
					foreach ( $company['sections'] as $section_key ) {
						$section_names[] = $plan['sections'][ $section_key ]['name'] ?? $section_key;
					}
					$result = $company['company_id'] ? __( 'Exists: adds new sections and contacts only', 'lobbyboard' ) : __( 'New', 'lobbyboard' );
					if ( ! empty( $company['hidden'] ) && ! $company['company_id'] ) {
						/* translators: %s: Result. */
						$result = sprintf( __( '%s, hidden', 'lobbyboard' ), $result );
					}
					if ( $company['rows'] > 1 ) {
						/* translators: 1: Result. 2: Number of rows merged. */
						$result = sprintf( __( '%1$s (merged from %2$d rows)', 'lobbyboard' ), $result, $company['rows'] );
					}
					?>
					<tr>
						<td><?php echo esc_html( $company['name'] ); ?></td>
						<td><?php echo esc_html( $company['suite'] ); ?></td>
						<td><?php echo esc_html( implode( ', ', $section_names ) ); ?></td>
						<td><?php echo esc_html( number_format_i18n( count( $company['contacts'] ) ) ); ?></td>
						<td><?php echo esc_html( $result ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}
}
