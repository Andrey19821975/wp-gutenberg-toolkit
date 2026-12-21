<?php
/**
 * @var array $attributes
 * @var string $content
 * @var WP_Block $block
 */

require_once dirname( __DIR__, 2 ) . '/shared/button.php';

echo the_slider_render_button( $attributes, 'next' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
