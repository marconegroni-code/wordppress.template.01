<?php
/**
 * The main template file (fallback).
 *
 * @package Venticento
 */

get_header();
?>

<div class="vc-section">
	<div class="vc-container">

		<?php if ( have_posts() ) : ?>

			<header class="vc-page-head">
				<h1 class="vc-h1">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest', 'venticento' );
					}
					?>
				</h1>
			</header>

			<div class="vc-grid vc-grid--4">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'interview' === get_post_type() ) {
						get_template_part( 'template-parts/cards/card-vertical-small' );
					} else {
						?>
						<article <?php post_class( 'vc-card-vertical vc-card-vertical--small' ); ?>>
							<a href="<?php the_permalink(); ?>" class="vc-card-vertical__media">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'vc-thumb', array( 'class' => 'vc-card-vertical__img' ) );
								} else {
									echo '<span class="vc-card__placeholder" aria-hidden="true"></span>';
								}
								?>
							</a>
							<h3 class="vc-h3 vc-card-vertical__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="vc-body vc-card-vertical__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						</article>
						<?php
					}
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

			<header class="vc-page-head">
				<h1 class="vc-h1"><?php esc_html_e( 'Nothing here', 'venticento' ); ?></h1>
			</header>
			<p class="vc-body"><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'venticento' ); ?></p>

		<?php endif; ?>

	</div>
</div>

<?php
get_footer();
