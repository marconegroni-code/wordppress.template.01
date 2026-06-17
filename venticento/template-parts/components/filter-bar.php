<?php
/**
 * Filter bar for the interview archive.
 *
 * Implemented as simple dropdowns that point to query-var links.
 *
 * @package Venticento
 */

$vc_base = get_post_type_archive_link( 'interview' );
$vc_base = $vc_base ? $vc_base : home_url( '/interviews/' );

$vc_categories = get_terms(
	array(
		'taxonomy'   => 'art_category',
		'hide_empty' => true,
	)
);

// Build a unique list of editor author names from ACF meta.
global $wpdb;
$vc_authors = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->prepare(
		"SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value != '' ORDER BY meta_value ASC",
		'vc_author_name'
	)
);

// Build a list of years.
$vc_years = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->prepare(
		"SELECT DISTINCT YEAR(post_date) FROM {$wpdb->posts} WHERE post_type = %s AND post_status = 'publish' ORDER BY post_date DESC",
		'interview'
	)
);
?>
<div class="vc-filter-bar">

	<div class="vc-filter">
		<button type="button" class="vc-filter__toggle" aria-expanded="false"><?php esc_html_e( 'Categories', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
		<div class="vc-filter__menu">
			<a href="<?php echo esc_url( $vc_base ); ?>"><?php esc_html_e( 'All categories', 'venticento' ); ?></a>
			<?php
			if ( $vc_categories && ! is_wp_error( $vc_categories ) ) {
				foreach ( $vc_categories as $vc_cat ) {
					printf( '<a href="%s">%s</a>', esc_url( get_term_link( $vc_cat ) ), esc_html( $vc_cat->name ) );
				}
			}
			?>
		</div>
	</div>

	<div class="vc-filter">
		<button type="button" class="vc-filter__toggle" aria-expanded="false"><?php esc_html_e( 'Author', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
		<div class="vc-filter__menu">
			<a href="<?php echo esc_url( $vc_base ); ?>"><?php esc_html_e( 'All authors', 'venticento' ); ?></a>
			<?php
			foreach ( (array) $vc_authors as $vc_author ) {
				printf(
					'<a href="%s">%s</a>',
					esc_url( add_query_arg( 'vc_author', rawurlencode( $vc_author ), $vc_base ) ),
					esc_html( $vc_author )
				);
			}
			?>
		</div>
	</div>

	<div class="vc-filter">
		<button type="button" class="vc-filter__toggle" aria-expanded="false"><?php esc_html_e( 'Year', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
		<div class="vc-filter__menu">
			<a href="<?php echo esc_url( $vc_base ); ?>"><?php esc_html_e( 'All years', 'venticento' ); ?></a>
			<?php
			foreach ( (array) $vc_years as $vc_year ) {
				printf(
					'<a href="%s">%s</a>',
					esc_url( add_query_arg( 'vc_year', absint( $vc_year ), $vc_base ) ),
					esc_html( $vc_year )
				);
			}
			?>
		</div>
	</div>

	<div class="vc-filter">
		<button type="button" class="vc-filter__toggle" aria-expanded="false"><?php esc_html_e( 'Latest', 'venticento' ); ?> <span aria-hidden="true">▾</span></button>
		<div class="vc-filter__menu">
			<a href="<?php echo esc_url( add_query_arg( 'vc_order', 'latest', $vc_base ) ); ?>"><?php esc_html_e( 'Latest first', 'venticento' ); ?></a>
			<a href="<?php echo esc_url( add_query_arg( 'vc_order', 'oldest', $vc_base ) ); ?>"><?php esc_html_e( 'Oldest first', 'venticento' ); ?></a>
		</div>
	</div>

</div>
