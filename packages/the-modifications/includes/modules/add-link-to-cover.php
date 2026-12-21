<?php
/**
 * Adds a "Link" setting to the core/cover block. The link is inserted
 * inside the block (right after the inner-container) as visually-hidden
 * (`.screen-reader-text`) but accessible text — it is never used to wrap
 * the inner content. Clicking anywhere on the cover (except its own
 * interactive inner blocks) activates the link via a click-forwarding
 * script (src/scripts/modules/add-link-to-cover.ts), the same approach
 * `theme-card` (packages/project/theme-child) uses to make whole cards
 * clickable without wrapping their content in an <a>.
 */

if ( ! function_exists( 'the_modifications_add_link_to_cover_add_script' ) ) {
	function the_modifications_add_link_to_cover_add_script( array $js_variables ) : array {
		$js_variables['isAddLinkToCoverEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_link_to_cover_add_script' );

if ( ! function_exists( 'the_modifications_add_link_to_cover_get_default_text' ) ) {
	/**
	 * Resolves the accessible link text to use when the author hasn't set
	 * one explicitly. Priority:
	 * 1. Video link                -> "Watch video"
	 * 2. Popup link (#popup-...)   -> "Open Popup"
	 * 3. Image link                -> "Open Image"
	 * 4. First heading among the inner blocks -> "Read more {heading}"
	 * 5. Fallback                  -> "Read more"
	 */
	function the_modifications_add_link_to_cover_get_default_text( string $url, array $inner_blocks ) : string {
		if ( the_modifications_match_video_provider( $url ) ) {
			return esc_html__( 'Watch video', 'the-modifications' );
		}

		if ( preg_match( '~#popup-[^"\'\s]*~', $url ) ) {
			return esc_html__( 'Open Popup', 'the-modifications' );
		}

		if ( preg_match( '~\.(avif|webp|jpe?g|png)(?:[?#].*)?$~i', $url ) ) {
			return esc_html__( 'Open Image', 'the-modifications' );
		}

		foreach ( $inner_blocks as $inner_block ) {
			if ( 'core/heading' === $inner_block['blockName'] ) {
				$heading_text = trim( wp_strip_all_tags( render_block( $inner_block ) ) );
				if ( '' !== $heading_text ) {
					return sprintf(
						/* translators: %s: heading text */
						esc_html__( 'Read more %s', 'the-modifications' ),
						$heading_text
					);
				}

				break;
			}
		}

		return esc_html__( 'Read more', 'the-modifications' );
	}
}

if ( ! function_exists( 'the_modifications_add_link_to_cover' ) ) {
	function the_modifications_add_link_to_cover( string $block_content, array $parsed_block ) : string {
		$attrs = $parsed_block['attrs'] ?? array();
		$url   = trim( (string) ( $attrs['linkUrl'] ?? '' ) );

		if ( '' === $url ) {
			return $block_content;
		}

		$inner_container_start = '/<div\b[^>]+wp-block-cover__inner-container[\s"][^>]*>/U';
		if ( 1 !== preg_match( $inner_container_start, $block_content, $matches, PREG_OFFSET_CAPTURE ) ) {
			return $block_content;
		}

		// Find the end of the opening <div class="wp-block-cover__inner-container"> tag.
		$insert_pos = $matches[0][1] + strlen( $matches[0][0] );

		$video = the_modifications_match_video_provider( $url );

		$link_text = trim( (string) ( $attrs['linkText'] ?? '' ) );
		if ( '' === $link_text ) {
			$link_text = the_modifications_add_link_to_cover_get_default_text(
				$url,
				$parsed_block['innerBlocks'] ?? array()
			);
		}

		$link_tags = new WP_HTML_Tag_Processor( '<a></a>' );
		$link_tags->next_tag( 'A' );
		$link_tags->set_attribute( 'class', 'wp-block-cover__link screen-reader-text' );
		$link_tags->set_attribute( 'href', esc_url( $url ) );

		if ( $video && function_exists( 'the_modifications_add_video_popup_has_popup' ) ) {
			// Reuse the same interactive attributes the add-video-popup module
			// gives to any plain video link, so the cover link opens the video
			// the same way (in a modal) rather than navigating away.
			$link_tags->set_attribute( 'target', 'blank' );
			$link_tags->set_attribute( 'rel', 'noopener noreferrer' );
			$link_tags->set_attribute( 'role', 'button' );
			$link_tags->set_attribute( 'aria-haspopup', 'dialog' );
			$link_tags->set_attribute( 'aria-expanded', 'false' );
			$link_tags->set_attribute( 'data-embed-url', $video['embed_url'] );
			$link_tags->add_class( 'is-video-popup' );

			the_modifications_add_video_popup_has_popup( true );
		} else {
			if ( ! empty( $attrs['linkTarget'] ) ) {
				$link_tags->set_attribute( 'target', $attrs['linkTarget'] );
			}

			if ( ! empty( $attrs['linkRel'] ) ) {
				$link_tags->set_attribute( 'rel', $attrs['linkRel'] );
			}
		}

		$link_html = str_replace( '></a>', '>' . esc_html( $link_text ) . '</a>', $link_tags->get_updated_html() );

		// A cover whose link points to a video gets the "video" affordance,
		// but the icon belongs on the cover itself (so it's visible even
		// though the link text is visually hidden), not on the link.
		if ( $video ) {
			$block_tags = new WP_HTML_Tag_Processor( $block_content );
			if ( $block_tags->next_tag() ) {
				$block_tags->add_class( 'has-cover-link-video' );
			}
			$block_content = $block_tags->get_updated_html();

			// Re-locate the insertion point, since the HTML above may have
			// shifted attribute-quoting/whitespace lengths.
			if ( 1 !== preg_match( $inner_container_start, $block_content, $matches, PREG_OFFSET_CAPTURE ) ) {
				return $block_content;
			}
			$insert_pos = $matches[0][1] + strlen( $matches[0][0] );
		}

		return substr( $block_content, 0, $insert_pos ) . $link_html . substr( $block_content, $insert_pos );
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block_core/cover', 'the_modifications_add_link_to_cover', 20, 2 );
}

if ( ! function_exists( 'the_modifications_add_link_to_cover_styles' ) ) {
	function the_modifications_add_link_to_cover_styles() : void {
		$css = '
			.wp-block-cover:has(> .wp-block-cover__inner-container > .wp-block-cover__link:focus-visible) {
				@supports (outline: -webkit-focus-ring-color auto 5px) {
					outline: -webkit-focus-ring-color auto 5px;
				}
				@supports not (outline: -webkit-focus-ring-color auto 5px) {
					outline: Highlight auto 1px;
				}
			}
			.wp-block-cover.has-cover-link-video {
				position: relative;
			}
			.wp-block-cover.has-cover-link-video::after {
				content: "";
				position: absolute;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
				width: var(--wp--custom--video--icon-width, 60px);
				height: var(--wp--custom--video--icon-height, 40px);
				background: var(--wp--custom--video--icon-image, url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 68 48\'%3E%3Cpath fill=\'%23f00\' d=\'M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55c-2.93.78-4.63 3.26-5.42 6.19C.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z\'/%3E%3Cpath fill=\'white\' d=\'M45 24 27 14v20\'/%3E%3C/svg%3E")) top center no-repeat;
				background-size: contain;
				pointer-events: none;
				transition: transform 0.3s ease-out;
			}
			.wp-block-cover.has-cover-link-video:hover::after,
			.wp-block-cover.has-cover-link-video:has(.wp-block-cover__link:focus-visible)::after {
				transform: translate(-50%, -50%) scale(1.1);
			}
		';

		wp_register_style( 'the-modifications-add-link-to-cover', false, array(), THE_MODIFICATIONS_IS_IFRAME ? null : filemtime( __FILE__ ) );
		wp_add_inline_style( 'the-modifications-add-link-to-cover', $css );
		wp_enqueue_style( 'the-modifications-add-link-to-cover' );
	}
}

add_action( 'enqueue_block_assets', 'the_modifications_add_link_to_cover_styles' );

if ( ! function_exists( 'the_modifications_add_link_to_cover_assets' ) ) {
	function the_modifications_add_link_to_cover_assets( string $block_content, array $parsed_block ) : string {
		if ( empty( $parsed_block['attrs']['linkUrl'] ) ) {
			return $block_content;
		}

		$asset_path = THE_MODIFICATIONS_PATH . 'build/modules/add-link-to-cover.asset.php';
		if ( the_modifications_get_file_system()->is_file( $asset_path ) ) {
			$data = require $asset_path;

			wp_enqueue_script_module(
				'@the-modifications/add-link-to-cover',
				plugins_url( 'build/modules/add-link-to-cover.js', THE_MODIFICATIONS_FILE ),
				$data['dependencies'],
				$data['version']
			);
		}

		return $block_content;
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block_core/cover', 'the_modifications_add_link_to_cover_assets', 21, 2 );
}
