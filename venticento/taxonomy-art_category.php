<?php
/**
 * Taxonomy archive for art_category.
 *
 * @package Venticento
 */

get_header();
?>

<section class="vc-section vc-archive">
	<div class="vc-container">

		<header class="vc-archive__head">
			<h1 class="vc-archive__title"><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
			<?php
			$vc_desc = term_description();
			if ( $vc_desc ) {
				echo '<div class="vc-medium vc-archive__desc">' . wp_kses_post( $vc_desc ) . '</div>';
			}
			?>
		</header>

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

			<p class="vc-body vc-archive__empty"><?php esc_html_e( 'No interviews found in this category.', 'venticento' ); ?></p>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
