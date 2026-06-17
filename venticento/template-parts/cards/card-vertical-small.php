<?php
/**
 * Vertical small card (Archive / taxonomy grid).
 *
 * @package Venticento
 */

$vc_id        = get_the_ID();
$vc_category  = venticento_get_category_label( $vc_id );
$vc_read_time = venticento_get_field( 'vc_read_time', $vc_id );
?>
<article class="vc-card-vertical vc-card-vertical--small">
	<a href="<?php the_permalink(); ?>" class="vc-card-vertical__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'vc-thumb', array( 'class' => 'vc-card-vertical__img', 'alt' => get_the_title() ) );
		} else {
			echo '<span class="vc-card__placeholder" aria-hidden="true"></span>';
		}
		?>
	</a>

	<div class="vc-tags">
		<?php
		venticento_render_tag( __( 'Artist', 'venticento' ) );
		venticento_render_tag( $vc_category );
		venticento_render_tag( $vc_read_time );
		?>
	</div>

	<h3 class="vc-h3 vc-card-vertical__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

	<p class="vc-body vc-card-vertical__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

	<?php get_template_part( 'template-parts/components/article-meta', null, array( 'post_id' => $vc_id ) ); ?>
</article>
