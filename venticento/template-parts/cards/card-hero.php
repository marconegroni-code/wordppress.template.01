<?php
/**
 * Hero card (Home hero section).
 *
 * @package Venticento
 */

$vc_id        = get_the_ID();
$vc_category  = venticento_get_category_label( $vc_id );
$vc_read_time = venticento_get_field( 'vc_read_time', $vc_id );
?>
<article class="vc-card-hero">
	<a href="<?php the_permalink(); ?>" class="vc-card-hero__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'vc-card', array( 'class' => 'vc-card-hero__img', 'alt' => get_the_title() ) );
		} else {
			echo '<span class="vc-card__placeholder" aria-hidden="true"></span>';
		}
		?>
	</a>

	<div class="vc-card-hero__body">
		<div class="vc-tags">
			<?php
			venticento_render_tag( __( 'Artist', 'venticento' ) );
			venticento_render_tag( $vc_category );
			venticento_render_tag( $vc_read_time );
			?>
		</div>

		<h1 class="vc-h1 vc-card-hero__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>

		<p class="vc-excerpt vc-card-hero__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

		<?php get_template_part( 'template-parts/components/article-meta', null, array( 'post_id' => $vc_id ) ); ?>

		<a href="<?php the_permalink(); ?>" class="vc-btn vc-btn--secondary vc-card-hero__btn"><?php esc_html_e( 'Read more', 'venticento' ); ?></a>
	</div>
</article>
