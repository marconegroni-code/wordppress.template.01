<?php
/**
 * Home — Top categories section.
 *
 * @package Venticento
 */

$vc_terms = get_terms(
	array(
		'taxonomy'   => 'art_category',
		'hide_empty' => false,
		'number'     => 4,
	)
);

if ( empty( $vc_terms ) || is_wp_error( $vc_terms ) ) {
	return;
}
?>
<section class="vc-section vc-top-categories">
	<div class="vc-container">

		<header class="vc-section__head vc-section__head--split">
			<h2 class="vc-h2"><?php esc_html_e( 'Top categories', 'venticento' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/categories/' ) ); ?>" class="vc-link-arrow">
				<?php esc_html_e( 'Show all categories', 'venticento' ); ?>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M2 7H12M12 7L8 3M12 7L8 11" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</a>
		</header>

		<div class="vc-top-categories__grid">
			<?php
			foreach ( $vc_terms as $vc_term ) {
				get_template_part( 'template-parts/cards/card-category', null, array( 'term' => $vc_term ) );
			}
			?>
		</div>

	</div>
</section>
