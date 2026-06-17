<?php
/**
 * Tag / label component.
 *
 * @package Venticento
 *
 * @var array $args {
 *     @type string $label Tag text.
 *     @type bool   $big   Use the big variant.
 * }
 */

$vc_label = isset( $args['label'] ) ? $args['label'] : '';
$vc_big   = ! empty( $args['big'] );

if ( '' === $vc_label ) {
	return;
}
?>
<span class="vc-tag<?php echo $vc_big ? ' vc-tag--big' : ''; ?>"><?php echo esc_html( $vc_label ); ?></span>
