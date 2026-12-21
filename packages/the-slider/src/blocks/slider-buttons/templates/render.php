<?php
/**
 * @var array $attributes
 * @var string $content
 * @var WP_Block $block
 */

// Dynamic (not a static save()) so the offset custom property and the
// hide-below/hide-above visibility range can be scoped to this exact
// instance via a unique id, the same approach as slider-wrapper/render.php.

require_once dirname( __DIR__, 2 ) . '/shared/buttons-css.php';

$outside_offset = $attributes['outsideOffset'] ?? '';
$hide_below      = $attributes['hideBelow'] ?? '';
$hide_above      = $attributes['hideAbove'] ?? '';

$unique_id = wp_unique_id( 'the-slider-buttons-' );

$style_declarations = array();
if ( $outside_offset ) {
	$style_declarations[] = sprintf( '--the-slider-buttons-outside-offset:%s', esc_attr( $outside_offset ) );
}

$wrapper_extra_attributes = array( 'id' => $unique_id );
if ( $style_declarations ) {
	$wrapper_extra_attributes['style'] = implode( ';', $style_declarations );
}

$wrapper_attributes = get_block_wrapper_attributes( $wrapper_extra_attributes );

$css = the_slider_buttons_visibility_css( "#{$unique_id}", $hide_below, $hide_above );

$tag_name = $attributes['tagName'] ?? 'div';
$tag_name = tag_escape( $tag_name ) ?: 'div';

?>
<<?php echo $tag_name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</<?php echo $tag_name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
<?php if ( $css ) : ?>
	<?php /*
	 Deliberately NOT wrapped in `@layer the-slider-carousel` (unlike
	 slider-wrapper/render.php's carousel CSS). Per the CSS cascade, an
	 unlayered rule always beats a layered one regardless of selector
	 specificity — and the block's own `layout: { default: { type: 'flex' } }`
	 support emits its `display: flex` as a plain unlayered rule. Wrapping
	 this hide-below/hide-above override in a layer would make it silently
	 lose to that unlayered `display: flex` even though it's an ID selector. */ ?>
	<style><?php echo $css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></style>
<?php endif; ?>
