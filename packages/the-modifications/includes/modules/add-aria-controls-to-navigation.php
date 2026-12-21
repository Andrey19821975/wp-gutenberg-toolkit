<?php
/**
 * Adds `aria-controls` to every navigation submenu toggle button and `id`
 * to its corresponding submenu container (`<ul class="wp-block-navigation__submenu-container">`)
 * in one pass over the whole navigation block.
 *
 * This lets assistive technologies associate each toggle button with the
 * submenu panel it controls. It works regardless of which block rendered
 * the submenu markup — core submenus, mega-menus, or any plugin that
 * outputs the standard `wp-block-navigation-submenu__toggle` button and
 * `wp-block-navigation__submenu-container` list.
 *
 * @package the-modifications
 */

if ( ! function_exists( 'the_modifications_add_aria_controls_to_navigation' ) ) {
	/**
	 * Adds `aria-controls` / `id` to submenu toggles and containers
	 * across the whole navigation block.
	 *
	 * @param string   $block_content The block content.
	 * @param array    $block         The full block, including name and attrs.
	 * @return string
	 */
	function the_modifications_add_aria_controls_to_navigation( string $block_content, array $block ) : string {
		if ( 'core/navigation' !== ( $block['blockName'] ?? '' ) || empty( $block_content ) ) {
			return $block_content;
		}

		// Fast bail: no submenu markup at all.
		if ( ! str_contains( $block_content, 'wp-block-navigation-submenu__toggle' ) ) {
			return $block_content;
		}

		$tags       = new WP_HTML_Tag_Processor( $block_content );
		$unique_id  = wp_unique_id( 'nav-submenu-' );
		$changed    = false;
		$has_toggle = false;

		while ( $tags->next_tag() ) {
			$tag_name = $tags->get_tag();

			if ( 'BUTTON' === $tag_name && $tags->has_class( 'wp-block-navigation-submenu__toggle' ) ) {
				$has_toggle = true;
				$tags->set_attribute( 'aria-controls', $unique_id );
				$changed = true;
				continue;
			}

			if ( 'UL' === $tag_name && $tags->has_class( 'wp-block-navigation__submenu-container' ) && $has_toggle ) {
				$tags->set_attribute( 'id', $unique_id );
				$unique_id = wp_unique_id( 'nav-submenu-' );
				$has_toggle = false;
				$changed = true;
			}
		}

		return $changed ? $tags->get_updated_html() : $block_content;
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block_core/navigation', 'the_modifications_add_aria_controls_to_navigation', 10, 2 );
}