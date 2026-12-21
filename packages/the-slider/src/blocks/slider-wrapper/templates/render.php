<?php
/**
 * @var array $attributes
 * @var string $content
 * @var WP_Block $block
 */

// The Wrapper needs to be dynamic (not a static save()) because the carousel
// on/off state, and its per-breakpoint overrides, live on the ancestor
// Slider block and are only available here through block context — context
// isn't available inside a static save().
//
// Embla needs two nested DOM nodes to animate a scroll track inside a fixed
// clipping viewport (translate3d on the inner node would otherwise move the
// clip itself). So: the outer <div> is the Embla "root" (viewport, receives
// overflow control), and the inner element — which is the block's own
// wrapper (get_block_wrapper_attributes, carries every Group-style
// attribute: background, border, spacing, layout, etc.) — is Embla's
// "container" (the flex/grid track that holds the Slide blocks).
//
// If a the-slider/slider-buttons block is nested directly inside the
// Wrapper (allowed so authors can center Buttons precisely on the Wrapper's
// own footprint instead of the whole Slider), it must NOT be rendered as a
// descendant of the clipped viewport — an Outside-style Buttons overlay is
// designed to overflow past the slide edges, and a descendant can never
// escape an ancestor's overflow clip. Instead it's pulled out of the inner
// blocks and rendered as a sibling of the viewport, inside a shared,
// unclipped __stage wrapper — the Buttons box then sizes itself via plain
// CSS (position: absolute; inset: 0) against that stage, which is sized by
// its only in-flow child (the viewport), so it still matches the
// Wrapper's own height exactly.

$is_active = $block->context['the-slider/active'] ?? true;
/** @var array $breakpoints */
$breakpoints = $block->context['the-slider/breakpoints'] ?? array();
$axis        = $block->context['the-slider/axis'] ?? 'x';
$is_y_axis   = 'y' === $axis;

$slide_width_mode = $attributes['slideWidthMode'] ?? 'fill';
$slides_per_view  = (int) ( $attributes['slidesPerView'] ?? 1 );
$slide_min_width  = $attributes['slideMinWidth'] ?? '200px';
$slide_width      = $attributes['slideWidth'] ?? '280px';
$slide_gap        = $attributes['slideGap'] ?? '';

$unique_id = wp_unique_id( 'the-slider-wrapper-' );

require_once dirname( __DIR__, 2 ) . '/shared/wrapper-css.php';

// Split the inner blocks into the actual track content (Slides) and any
// nested slider-buttons block, which is rendered separately as a sibling of
// the clipped viewport instead of inside it (see the note above). Each
// inner block is re-rendered individually here rather than string-matching
// against $content, since $content is just their concatenated output —
// re-rendering is the reliable way to isolate one block's markup from the
// rest.
$track_content   = '';
$buttons_content = '';
foreach ( $block->inner_blocks as $inner_block ) {
	if ( 'the-slider/slider-buttons' === $inner_block->name ) {
		$buttons_content .= $inner_block->render();
	} else {
		$track_content .= $inner_block->render();
	}
}

$effective_slide_width = the_slider_wrapper_effective_slide_width( $slide_width_mode, $slide_width, $slides_per_view, $slide_min_width );

$style_declarations   = array();
$style_declarations[] = sprintf( '--the-slider-wrapper-slide-width:%s', esc_attr( $effective_slide_width ) );
if ( $slide_gap ) {
	$style_declarations[] = sprintf( '--the-slider-gap:%s', esc_attr( $slide_gap ) );
}

$wrapper_extra_attributes = array(
	'id'    => $unique_id,
	'class' => 'the-slider-wrapper__track',
);
if ( $style_declarations ) {
	$wrapper_extra_attributes['style'] = implode( ';', $style_declarations );
}

$inner_wrapper_attributes = get_block_wrapper_attributes( $wrapper_extra_attributes );

$selector_track    = "#{$unique_id}";
$selector_viewport = "#{$unique_id}-viewport";

$css_rules = array();

if ( $is_active ) {
	$css_rules[] = the_slider_wrapper_carousel_css( $selector_track, $selector_viewport, $is_y_axis );
}

foreach ( $breakpoints as $breakpoint ) {
	if ( empty( $breakpoint['mediaQuery'] ) ) {
		continue;
	}

	$media_query        = $breakpoint['mediaQuery'];
	$breakpoint_active  = $breakpoint['active'] ?? true;

	// A breakpoint override must actively switch the carousel on or off for
	// its range, not just skip emitting CSS — the base (unconditional)
	// carousel rule above would otherwise keep applying inside this range
	// whenever the Slider's own `active` default is true.
	$rules       = $breakpoint_active
		? the_slider_wrapper_carousel_css( $selector_track, $selector_viewport, $is_y_axis )
		: the_slider_wrapper_disabled_css( $selector_track, $selector_viewport, $is_y_axis );
	$css_rules[] = "@media {$media_query} { {$rules} }";
}

$css = implode( "\n", $css_rules );

?>
<div class="the-slider-wrapper__stage">
	<div id="<?php echo esc_attr( $unique_id ); ?>-viewport" class="the-slider-wrapper__viewport">
		<div <?php echo $inner_wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php echo $track_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
	<?php echo $buttons_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php if ( $css ) : ?>
	<style>@layer the-slider-carousel { <?php echo $css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> }</style>
<?php endif; ?>
