<?php
/**
 * @var array $attributes
 * @var string $content
 * @var WP_Block $block
 */

require_once dirname( __DIR__, 2 ) . '/shared/dots.php';

echo the_slider_render_dots( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$attributes,
	'button'
);
