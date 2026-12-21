<?php
if ( ! function_exists( 'the_modifications_inline_svg' ) ) {
	function the_modifications_inline_svg( string $block_content, array $block ) : string {
		if ( str_contains( $block_content, '.svg' ) ) {
			$block_content = preg_replace_callback(
				'~(?P<link><a\b[^>]*>\s*)?<img[^>]*src=(?P<quote>[\'"])(?P<src>[^\'"]+\.svg)(?P=quote)[^>]*/?>(?(<link>)\s*</a>)~',
				static function ( $matches ) use ( $block ) {
					$inline_svg = wp_cache_get( $matches[0], 'the_modifications_inline_svg' );
					if ( false === $inline_svg ) {
						// todo: attachment_url_to_postid Need to caching.
						$attachment_id = attachment_url_to_postid( $matches['src'] );
						if ( $attachment_id ) {
							$file_system = the_modifications_get_file_system();
							$svg         = $file_system->get_contents( get_attached_file( $attachment_id ) );
							if ( $svg ) {
								$img = new WP_HTML_Tag_Processor( $matches[0] );
								$img->next_tag( 'IMG' );

								$width  = (int) $img->get_attribute( 'width' );
								$height = (int) $img->get_attribute( 'height' );

								$link_open  = $matches['link'] ?? '';
								if ( $link_open ) {
									$alt = $img->get_attribute( 'alt' );
									if ( $alt ) {
										$svg = $link_open . $svg . '</a>';
									}
								}

								$tags = new WP_HTML_Tag_Processor( $svg );

								if ( isset( $alt ) ) {
									if ( $tags->next_tag( 'A' ) && empty( $tags->get_attribute('aria-label') ) ) {
										$tags->set_attribute( 'aria-label', $alt );
									}
								}

								$tags->next_tag( 'SVG' );

								if ( ! $width || ! $height ) {
									$width  = (int) $tags->get_attribute( 'width' );
									$height = (int) $tags->get_attribute( 'height' );
								}

								if ( $width && $height ) {
									$ratio = $height / $width;
									preg_match( '/width:\s*(\d+)px/', $matches[0], $width_matches );
									if ( isset( $width_matches[1] ) && $width_matches[1] !== $width ) {
										$tags->set_attribute( 'width', $width_matches[1] );
										$tags->set_attribute( 'height', $width_matches[1] * $ratio );
									} else {
										$tags->set_attribute( 'width', $width );
										$tags->set_attribute( 'height', $height );
									}
								}

								if ( ! $tags->get_attribute( 'aria-hidden' ) ) {
									$tags->set_attribute( 'aria-hidden', 'true' );
								}

								if ( ! $tags->get_attribute( 'focusable' ) ) {
									$tags->set_attribute( 'focusable', 'false' );
								}

								$inline_svg = $tags->get_updated_html();

								wp_cache_set( $matches[0], $inline_svg, 'the_modifications_inline_svg' );

								return $inline_svg;
							}
						}

						return $matches[0];
					}

					if ( str_contains( $inline_svg, 'id="' ) ) {
						$inline_svg = preg_replace_callback(
							'/id="([^"]+)"/',
							static function ( $matches ) {
								return 'id="' . the_modifications_id_map( $matches[1], true ) . '"';
							},
							$inline_svg
						);

						$inline_svg = preg_replace_callback(
							'/url\(#([^)]+)\)/',
							static function ( $matches ) {
								return 'url(#' . the_modifications_id_map( $matches[1] ) . ')';
							},
							$inline_svg
						);
					}

					if ( 'core/site-logo' === $block['blockName'] ) {
						$inline_svg .= '<span class="screen-reader-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
					}

					return $inline_svg;
				},
				$block_content
			);
		}

		return $block_content;
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block', 'the_modifications_inline_svg', 100, 2 );
}
