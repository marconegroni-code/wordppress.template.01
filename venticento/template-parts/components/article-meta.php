<?php
/**
 * Article meta: date (calendar icon) + author (pen icon).
 *
 * @package Venticento
 *
 * @var array $args {
 *     @type int  $post_id Post ID (defaults to current).
 *     @type bool $light   Use light text (for dark/overlay backgrounds).
 * }
 */

$vc_post_id = isset( $args['post_id'] ) ? $args['post_id'] : get_the_ID();
$vc_light   = ! empty( $args['light'] );
$vc_author  = venticento_get_field( 'vc_author_name', $vc_post_id );
?>
<div class="vc-meta<?php echo $vc_light ? ' vc-meta--light' : ''; ?>">
	<span class="vc-meta__date">
		<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><rect x="1.5" y="2.5" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.1"/><path d="M1.5 5h11M4 1v2M10 1v2" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/></svg>
		<?php echo esc_html( get_the_date( '', $vc_post_id ) ); ?>
	</span>

	<?php if ( $vc_author ) : ?>
		<span class="vc-meta__author">
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M9.5 2.5l2 2L5 11l-2.5.5L3 9l6.5-6.5z" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round"/></svg>
			<?php
			printf(
				/* translators: %s: author name */
				esc_html__( 'by %s', 'venticento' ),
				'<span class="vc-meta__author-name">' . esc_html( $vc_author ) . '</span>'
			);
			?>
		</span>
	<?php endif; ?>
</div>
