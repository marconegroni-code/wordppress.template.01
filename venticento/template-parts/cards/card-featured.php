<?php
/**
 * Featured card (Curated themes — large card with image background overlay).
 *
 * @package Venticento
 */

$vc_id        = get_the_ID();
$vc_category  = venticento_get_category_label( $vc_id );
$vc_read_time = venticento_get_field( 'vc_read_time', $vc_id );
$vc_bg        = has_post_thumbnail() ? get_the_post_thumbnail_url( $vc_id, 'vc-card' ) : '';
?>
<article class="vc-card-featured"<?php echo $vc_bg ? ' style="background-image:url(' . esc_url( $vc_bg ) . ')"' : ''; ?>>
	<a href="<?php the_permalink(); ?>" class="vc-card-featured__link" aria-label="<?php echo esc_attr( get_the_title() ); ?>"></a>

	<div class="vc-card-featured__body">
		<div class="vc-tags">
			<?php
			venticento_render_tag( __( 'Artist', 'venticento' ) );
			venticento_render_tag( $vc_category );
			venticento_render_tag( $vc_read_time );
			?>
		</div>

		<h2 class="vc-h1 vc-card-featured__title"><?php the_title(); ?></h2>

		<p class="vc-medium vc-card-featured__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

		<?php get_template_part( 'template-parts/components/article-meta', null, array( 'post_id' => $vc_id, 'light' => true ) ); ?>
	</div>

	<a href="<?php the_permalink(); ?>" class="vc-btn vc-btn--secondary vc-card-featured__btn"><?php esc_html_e( 'Read more', 'venticento' ); ?></a>
</article>
