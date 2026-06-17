<?php
/**
 * Archive template for the interview CPT.
 *
 * @package Venticento
 */

get_header();
?>

<section class="vc-section vc-archive">
	<div class="vc-container">

		<header class="vc-archive__head">
			<h1 class="vc-archive__title"><?php esc_html_e( 'Discover the artists in Milan, Italy', 'venticento' ); ?></h1>
		</header>

		<?php get_template_part( 'template-parts/components/filter-bar' ); ?>

		<?php if ( have_posts() ) : ?>

			<div class="vc-grid vc-grid--4">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/card-vertical-small' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( '← Prev', 'venticento' ),
					'next_text' => __( 'Next →', 'venticento' ),
				)
			);
			?>

		<?php else : ?>

			<p class="vc-body vc-archive__empty"><?php esc_html_e( 'No interviews found.', 'venticento' ); ?></p>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
