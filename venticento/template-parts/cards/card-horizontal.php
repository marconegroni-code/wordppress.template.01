<?php
/**
 * Horizontal card (Curated themes — stacked list items).
 *
 * @package Venticento
 */

$vc_id       = get_the_ID();
$vc_category = venticento_get_category_label( $vc_id );
?>
<article class="vc-card-horizontal">
	<a href="<?php the_permalink(); ?>" class="vc-card-horizontal__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'vc-thumb', array( 'class' => 'vc-card-horizontal__img', 'alt' => get_the_title() ) );
		} else {
			echo '<span class="vc-card__placeholder" aria-hidden="true"></span>';
		}
		?>
	</a>

	<div class="vc-card-horizontal__body">
		<div>
			<div class="vc-tags">
				<?php
				venticento_render_tag( __( 'Artist', 'venticento' ) );
				venticento_render_tag( $vc_category );
				?>
			</div>
			<h3 class="vc-h3 vc-card-horizontal__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="vc-body vc-card-horizontal__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>

		<div class="vc-card-horizontal__bottom">
			<?php get_template_part( 'template-parts/components/article-meta', null, array( 'post_id' => $vc_id ) ); ?>
			<a href="<?php the_permalink(); ?>" class="vc-link-arrow">
				<?php esc_html_e( 'Read now', 'venticento' ); ?>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M2 7H12M12 7L8 3M12 7L8 11" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</a>
		</div>
	</div>
</article>
