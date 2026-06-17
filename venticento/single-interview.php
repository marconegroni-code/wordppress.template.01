<?php
/**
 * Single interview template.
 *
 * @package Venticento
 */

get_header();

while ( have_posts() ) :
	the_post();

	$vc_id         = get_the_ID();
	$vc_category   = venticento_get_category_label( $vc_id );
	$vc_read_time  = venticento_get_field( 'vc_read_time', $vc_id );
	$vc_author     = venticento_get_field( 'vc_author_name', $vc_id );
	$vc_hero_image = venticento_get_field( 'vc_hero_image', $vc_id );
	?>

	<!-- SEZIONE 1: HERO -->
	<section class="vc-single-hero">
		<div class="vc-container vc-single-hero__inner">

			<div class="vc-single-hero__text">
				<div class="vc-tags">
					<?php
					venticento_render_tag( __( 'Artist', 'venticento' ), true );
					venticento_render_tag( $vc_category, true );
					venticento_render_tag( $vc_read_time, true );
					?>
				</div>

				<h1 class="vc-h1 vc-single-hero__title"><?php the_title(); ?></h1>

				<p class="vc-excerpt vc-single-hero__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

				<?php get_template_part( 'template-parts/components/article-meta', null, array( 'post_id' => $vc_id ) ); ?>
			</div>

			<div class="vc-single-hero__media">
				<?php
				if ( is_array( $vc_hero_image ) && ! empty( $vc_hero_image['url'] ) ) {
					printf(
						'<img src="%s" alt="%s" class="vc-single-hero__img">',
						esc_url( $vc_hero_image['url'] ),
						esc_attr( ! empty( $vc_hero_image['alt'] ) ? $vc_hero_image['alt'] : get_the_title() )
					);
				} elseif ( has_post_thumbnail() ) {
					the_post_thumbnail( 'vc-hero', array( 'class' => 'vc-single-hero__img', 'alt' => get_the_title() ) );
				} else {
					echo '<span class="vc-card__placeholder vc-single-hero__img" aria-hidden="true"></span>';
				}
				?>
			</div>

		</div>
	</section>

	<!-- SEZIONE 2: CONTENT AREA -->
	<section class="vc-single-content">
		<div class="vc-container vc-single-content__inner">

			<div class="vc-single-article">
				<div class="vc-article-body">
					<?php the_content(); ?>
				</div>

				<div class="vc-article-foot">
					<?php if ( $vc_author ) : ?>
						<div class="vc-author-bio">
							<span class="vc-author-bio__avatar" aria-hidden="true"></span>
							<div class="vc-author-bio__info">
								<span class="vc-author-bio__name"><?php echo esc_html( $vc_author ); ?></span>
								<span class="vc-author-bio__role"><?php esc_html_e( 'Editor — Brera Academy', 'venticento' ); ?></span>
							</div>
						</div>
					<?php endif; ?>

					<nav class="vc-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'venticento' ); ?>">
						<?php
						$vc_prev = get_previous_post();
						$vc_next = get_next_post();

						if ( $vc_prev ) {
							printf(
								'<a class="vc-btn vc-btn--secondary vc-post-nav__prev" href="%s">%s</a>',
								esc_url( get_permalink( $vc_prev ) ),
								esc_html__( '← Previous', 'venticento' )
							);
						} else {
							echo '<span></span>';
						}

						if ( $vc_next ) {
							printf(
								'<a class="vc-btn vc-btn--secondary vc-post-nav__next" href="%s">%s</a>',
								esc_url( get_permalink( $vc_next ) ),
								esc_html__( 'Next →', 'venticento' )
							);
						} else {
							echo '<span></span>';
						}
						?>
					</nav>
				</div>
			</div>

			<aside class="vc-single-sidebar">
				<nav class="vc-toc" aria-label="<?php esc_attr_e( 'Table of contents', 'venticento' ); ?>">
					<ul class="vc-toc__list" id="vc-toc-list">
						<!-- Populated by main.js from the H2 headings in the content -->
					</ul>
				</nav>

				<?php if ( $vc_author ) : ?>
					<div class="vc-toc-author">
						<span class="vc-author-bio__avatar" aria-hidden="true"></span>
						<div class="vc-author-bio__info">
							<span class="vc-author-bio__name"><?php echo esc_html( $vc_author ); ?></span>
							<span class="vc-author-bio__role"><?php esc_html_e( 'Editor', 'venticento' ); ?></span>
						</div>
					</div>
				<?php endif; ?>
			</aside>

		</div>
	</section>

	<?php
endwhile;

get_footer();
