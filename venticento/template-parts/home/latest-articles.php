<?php
/**
 * Home — Latest articles section.
 *
 * @package Venticento
 */

$vc_per_page = 6;
$vc_offset   = 1;

$vc_query = new WP_Query(
	array(
		'post_type'      => 'interview',
		'posts_per_page' => $vc_per_page,
		'offset'         => $vc_offset,
	)
);

if ( ! $vc_query->have_posts() ) {
	return;
}

$vc_total    = (int) $vc_query->found_posts;
$vc_has_more = $vc_total > $vc_per_page;
?>
<section class="vc-section vc-latest">
	<div class="vc-container">

		<header class="vc-section__head vc-section__head--split">
			<h2 class="vc-h2"><?php esc_html_e( 'Latest articles', 'venticento' ); ?></h2>
			<p class="vc-body vc-section__subtitle vc-section__subtitle--narrow"><?php esc_html_e( 'Discover the freshest articles written by the students of Brera Academy', 'venticento' ); ?></p>
		</header>

		<div class="vc-latest__grid" id="vc-latest-grid"
			data-per-page="<?php echo esc_attr( $vc_per_page ); ?>"
			data-offset="<?php echo esc_attr( $vc_offset ); ?>">
			<?php
			while ( $vc_query->have_posts() ) {
				$vc_query->the_post();
				get_template_part( 'template-parts/cards/card-vertical-big' );
			}
			wp_reset_postdata();
			?>
		</div>

		<?php if ( $vc_has_more ) : ?>
			<div class="vc-section__foot">
				<button type="button" class="vc-btn vc-btn--secondary vc-load-more" id="vc-load-more" data-page="1">
					<?php esc_html_e( 'Load more', 'venticento' ); ?>
				</button>
			</div>
		<?php endif; ?>

	</div>
</section>
