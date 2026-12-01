<?php
/**
 * Directory template for the [lobbyboard] shortcode.
 *
 * Shortcode::render() supplies $view. Every value is escaped here, at output.
 *
 * @package LobbyBoard
 * @since   0.1.0
 *
 * @var array $view {
 *     @type string  $id_prefix   Unique prefix for element IDs in this directory.
 *     @type bool    $show_filter True to show the search box.
 *     @type array[] $sections    Sections from Directory::get_sections().
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lobbyboard_prefix = $view['id_prefix'];
?>
<div class="lobbyboard" id="<?php echo esc_attr( $lobbyboard_prefix ); ?>">
	<?php if ( $view['show_filter'] && ! empty( $view['sections'] ) ) : ?>
		<div class="lobbyboard-filter" hidden>
			<label for="<?php echo esc_attr( $lobbyboard_prefix . '-filter-input' ); ?>" class="lobbyboard-filter-label"><?php esc_html_e( 'Search the directory', 'lobbyboard' ); ?></label>
			<input id="<?php echo esc_attr( $lobbyboard_prefix . '-filter-input' ); ?>" class="lobbyboard-filter-input" type="search" autocomplete="off" placeholder="<?php esc_attr_e( 'Search by company, person, or category', 'lobbyboard' ); ?>">
			<p class="lobbyboard-filter-status" aria-live="polite"></p>
		</div>
	<?php endif; ?>

	<?php if ( empty( $view['sections'] ) ) : ?>
		<p class="lobbyboard-empty"><?php esc_html_e( 'The directory is empty.', 'lobbyboard' ); ?></p>
	<?php endif; ?>

	<?php foreach ( $view['sections'] as $lobbyboard_section ) : ?>
		<?php $lobbyboard_section_name = \LobbyBoard\Names::decode( $lobbyboard_section['term']->name ); ?>
		<section class="lobbyboard-section" data-lobbyboard-section="<?php echo esc_attr( $lobbyboard_section['term']->slug ); ?>" data-lobbyboard-name="<?php echo esc_attr( $lobbyboard_section_name ); ?>">
			<h2 class="lobbyboard-section-title"><?php echo esc_html( $lobbyboard_section_name ); ?></h2>
			<?php if ( '' !== trim( $lobbyboard_section['term']->description ) ) : ?>
				<p class="lobbyboard-section-desc"><?php echo esc_html( $lobbyboard_section['term']->description ); ?></p>
			<?php endif; ?>
			<ul class="lobbyboard-company-list">
				<?php foreach ( $lobbyboard_section['companies'] as $lobbyboard_company ) : ?>
					<?php
					$lobbyboard_contacts = array_filter( $lobbyboard_company['contacts'], 'array_filter' );
					$lobbyboard_list_id  = $lobbyboard_prefix . '-s' . $lobbyboard_section['term']->term_id . '-c' . $lobbyboard_company['id'];
					?>
					<li class="lobbyboard-company" data-lobbyboard-name="<?php echo esc_attr( $lobbyboard_company['name'] ); ?>">
						<div class="lobbyboard-company-row">
							<span class="lobbyboard-company-name"><?php echo esc_html( $lobbyboard_company['name'] ); ?></span>
							<?php if ( '' !== $lobbyboard_company['suite'] ) : ?>
								<span class="lobbyboard-suite">
									<?php
									/* translators: %s: Suite number, such as 110. */
									echo esc_html( sprintf( __( 'Suite %s', 'lobbyboard' ), $lobbyboard_company['suite'] ) );
									?>
								</span>
							<?php endif; ?>
							<?php if ( ! empty( $lobbyboard_contacts ) ) : ?>
								<button type="button" class="lobbyboard-toggle" aria-expanded="true" aria-controls="<?php echo esc_attr( $lobbyboard_list_id ); ?>" hidden>
									<span class="lobbyboard-toggle-text"><?php esc_html_e( 'More', 'lobbyboard' ); ?></span>
									<span class="screen-reader-text lobbyboard-screen-reader-text">
										<?php
										/* translators: %s: Company name. */
										echo esc_html( sprintf( __( 'contacts for %s', 'lobbyboard' ), $lobbyboard_company['name'] ) );
										?>
									</span>
									<span class="lobbyboard-toggle-caret" aria-hidden="true"></span>
								</button>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $lobbyboard_contacts ) ) : ?>
							<ul class="lobbyboard-contact-list" id="<?php echo esc_attr( $lobbyboard_list_id ); ?>">
								<?php foreach ( $lobbyboard_contacts as $lobbyboard_contact ) : ?>
									<?php
									$lobbyboard_tel   = \LobbyBoard\Phone::get_tel_uri( $lobbyboard_contact['phone'], $lobbyboard_contact['phone_ext'] );
									$lobbyboard_phone = \LobbyBoard\Phone::get_display( $lobbyboard_contact['phone'], $lobbyboard_contact['phone_ext'] );
									?>
									<li class="lobbyboard-contact-row" data-lobbyboard-name="<?php echo esc_attr( $lobbyboard_contact['name'] ); ?>">
										<span class="lobbyboard-contact-name"><?php echo esc_html( $lobbyboard_contact['name'] ); ?></span>
										<span class="lobbyboard-contact-phone">
											<?php if ( '' !== $lobbyboard_tel ) : ?>
												<a class="lobbyboard-phone" href="<?php echo esc_url( $lobbyboard_tel, array( 'tel' ) ); ?>"><?php echo esc_html( $lobbyboard_phone ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $lobbyboard_phone ); ?>
											<?php endif; ?>
										</span>
										<span class="lobbyboard-contact-email">
											<?php if ( '' !== $lobbyboard_contact['email'] && is_email( $lobbyboard_contact['email'] ) ) : ?>
												<a class="lobbyboard-email" href="<?php echo esc_url( 'mailto:' . $lobbyboard_contact['email'], array( 'mailto' ) ); ?>"><?php echo esc_html( $lobbyboard_contact['email'] ); ?></a>
											<?php endif; ?>
											<?php if ( '' !== $lobbyboard_contact['website'] ) : ?>
												<a class="lobbyboard-website" href="<?php echo esc_url( $lobbyboard_contact['website'], array( 'http', 'https' ) ); ?>"><?php echo esc_html( \LobbyBoard\Contacts::get_website_label( $lobbyboard_contact['website'] ) ); ?></a>
											<?php endif; ?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>

	<p class="lobbyboard-no-results" hidden><?php esc_html_e( 'No matches found.', 'lobbyboard' ); ?></p>
</div>
