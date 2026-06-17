<?php
/**
 * Category card (Top categories grid).
 *
 * @package Venticento
 *
 * @var array $args {
 *     @type WP_Term $term The art_category term to render.
 * }
 */

$vc_term = isset( $args['term'] ) ? $args['term'] : null;
if ( ! $vc_term instanceof WP_Term ) {
	return;
}

$vc_image    = venticento_get_field( 'vc_category_image', 'art_category_' . $vc_term->term_id );
$vc_subtitle = venticento_get_field( 'vc_category_subtitle', 'art_category_' . $vc_term->term_id );
$vc_bg       = '';
if ( is_array( $vc_image ) && ! empty( $vc_image['url'] ) ) {
	$vc_bg = $vc_image['url'];
}
?>
<a href="<?php echo esc_url( get_term_link( $vc_term ) ); ?>" class="vc-card-category"<?php echo $vc_bg ? ' style="background-image:url(' . esc_url( $vc_bg ) . ')"' : ''; ?>>
	<div class="vc-card-category__body">
		<span class="vc-card-category__name"><?php echo esc_html( $vc_term->name ); ?></span>
		<?php if ( $vc_subtitle ) : ?>
			<span class="vc-card-category__subtitle"><?php echo esc_html( $vc_subtitle ); ?></span>
		<?php endif; ?>
	</div>
</a>
