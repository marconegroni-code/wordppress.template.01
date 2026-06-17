<?php
/**
 * Home — About section.
 *
 * @package Venticento
 */

$vc_about_text  = venticento_get_field( 'vc_about_text', 'option' );
$vc_about_image = venticento_get_field( 'vc_about_image', 'option' );

// Default text fallback when ACF is empty.
if ( '' === $vc_about_text ) {
	$vc_about_text = '<p>' . esc_html__( 'VENTICENTO mira a indagare la scena artistica emergente di Milano, dando voce ai giovani artisti e raccontando il loro percorso, le loro idee e le loro opere.', 'venticento' ) . '</p>';
}

$vc_about_image_url = '';
if ( is_array( $vc_about_image ) && ! empty( $vc_about_image['url'] ) ) {
	$vc_about_image_url = $vc_about_image['url'];
}
?>
<section class="vc-section vc-about">
	<div class="vc-container vc-about__inner">

		<div class="vc-about__content">
			<span class="vc-about__icon" aria-hidden="true">
				<svg width="52" height="52" viewBox="0 0 52 52" fill="none"><path d="M36 8l8 8L20 40l-10 2 2-10L36 8z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
			</span>

			<div class="vc-about__text vc-excerpt">
				<?php echo wp_kses_post( $vc_about_text ); ?>
			</div>

			<p class="vc-body vc-about__subtitle"><?php esc_html_e( 'A project born inside Brera Academy to celebrate the young creative voices of the city.', 'venticento' ); ?></p>

			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="vc-btn vc-btn--primary"><?php esc_html_e( 'Read more about us', 'venticento' ); ?></a>
		</div>

		<div class="vc-about__media">
			<?php if ( $vc_about_image_url ) : ?>
				<img src="<?php echo esc_url( $vc_about_image_url ); ?>" alt="<?php echo esc_attr( is_array( $vc_about_image ) && ! empty( $vc_about_image['alt'] ) ? $vc_about_image['alt'] : '' ); ?>" class="vc-about__img">
			<?php else : ?>
				<span class="vc-card__placeholder vc-about__img" aria-hidden="true"></span>
			<?php endif; ?>
		</div>

	</div>
</section>
