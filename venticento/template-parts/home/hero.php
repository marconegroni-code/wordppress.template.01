<?php
/**
 * Home — Hero section.
 *
 * @package Venticento
 */

// Get the featured interview (vc_is_featured = 1), fallback to most recent.
$vc_hero_posts = get_posts(
	array(
		'post_type'      => 'interview',
		'posts_per_page' => 1,
		'meta_key'       => 'vc_is_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);

if ( empty( $vc_hero_posts ) ) {
	$vc_hero_posts = get_posts(
		array(
			'post_type'      => 'interview',
			'posts_per_page' => 1,
		)
	);
}

if ( empty( $vc_hero_posts ) ) {
	return;
}
?>
<section class="vc-section vc-hero">
	<div class="vc-container vc-hero__inner">

		<aside class="vc-hero__info">
			<p><?php esc_html_e( 'Online magazine about young Artists in Milan, Italy', 'venticento' ); ?></p>
		</aside>

		<div class="vc-hero__card">
			<?php
			foreach ( $vc_hero_posts as $vc_post ) {
				setup_postdata( $GLOBALS['post'] = $vc_post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				get_template_part( 'template-parts/cards/card-hero' );
			}
			wp_reset_postdata();
			?>
		</div>

		<div class="vc-hero__arrows" aria-hidden="true">
			<button type="button" class="vc-hero__arrow" aria-label="<?php esc_attr_e( 'Previous', 'venticento' ); ?>">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M13 4L7 10L13 16" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
			<button type="button" class="vc-hero__arrow" aria-label="<?php esc_attr_e( 'Next', 'venticento' ); ?>">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M7 4L13 10L7 16" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</div>

	</div>
</section>
