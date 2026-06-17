<?php
/**
 * Home — Curated themes section.
 *
 * @package Venticento
 */

$vc_query = new WP_Query(
	array(
		'post_type'      => 'interview',
		'posts_per_page' => 4,
		'offset'         => 1,
	)
);

if ( ! $vc_query->have_posts() ) {
	return;
}

$vc_interviews_link = get_post_type_archive_link( 'interview' );
$vc_interviews_link = $vc_interviews_link ? $vc_interviews_link : home_url( '/interviews/' );
$vc_index = 0;
?>
<section class="vc-section vc-curated">
	<div class="vc-container">

		<header class="vc-section__head vc-section__head--center">
			<h2 class="vc-h2"><?php esc_html_e( 'Curated themes', 'venticento' ); ?></h2>
			<p class="vc-medium vc-section__subtitle"><?php esc_html_e( 'Discover the articles written and curated by the students of Brera Academy', 'venticento' ); ?></p>
		</header>

		<div class="vc-curated__grid">
			<div class="vc-curated__featured">
				<?php
				$vc_query->the_post();
				get_template_part( 'template-parts/cards/card-featured' );
				$vc_index++;
				?>
			</div>

			<div class="vc-curated__list">
				<?php
				while ( $vc_query->have_posts() ) {
					$vc_query->the_post();
					get_template_part( 'template-parts/cards/card-horizontal' );
				}
				?>
			</div>
		</div>

		<div class="vc-section__foot">
			<a href="<?php echo esc_url( $vc_interviews_link ); ?>" class="vc-link-arrow">
				<?php esc_html_e( 'Show all interviews', 'venticento' ); ?>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M2 7H12M12 7L8 3M12 7L8 11" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</a>
		</div>

	</div>
</section>
<?php
wp_reset_postdata();
