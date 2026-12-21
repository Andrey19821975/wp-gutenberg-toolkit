<?php
if ( ! function_exists( 'the_modifications_set_missing_image_sizes' ) ) {
	function the_modifications_set_missing_image_sizes( string $block_content ) : string {
		$block_tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $block_tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
			if ( $block_tags->get_attribute( 'data-tm-missing-sizes' ) ) {
				continue;
			}

			$width_attr  = $block_tags->get_attribute( 'width' );
			$height_attr = $block_tags->get_attribute( 'height' );
			$result      = 'not-applied';

			if ( empty( $width_attr ) || empty( $height_attr ) ) {
				$image_id = attachment_url_to_postid( $block_tags->get_attribute( 'src' ) );
				if ( empty( $image_id ) ) {
					$block_tags->set_attribute( 'data-tm-missing-sizes', 'id-not-found' );

					continue;
				}

				$metadata   = wp_get_attachment_metadata( $image_id );
				$style_attr = $block_tags->get_attribute( 'style' );

				if ( $style_attr ) {
					$result = 'set';
					if ( empty( $width_attr ) ) {
						$width_style = preg_match( '/(?:^|;)width:\s*(\d+)px/', $style_attr, $matches ) ? $matches[1] : 0;
						if ( $width_style ) {
							$width = (int) $width_style;
						} elseif ( ! empty( $metadata['width'] ) ) {
							$width = (int) $metadata['width'];
						}

						if ( ! empty( $width ) ) {
							$result = '-w-' . $width;
							$block_tags->set_attribute( 'width', $width );
						}
					}

					if ( empty( $height_attr ) ) {
						$height       = 0;
						$height_style = preg_match( '/(?:^|;)height:\s*(\d+)px/', $style_attr, $matches ) ? $matches[1] : 0;
						if ( empty( $height_style ) ) {
							if ( ! empty( $width ) && ! empty( $metadata['width'] ) && ! empty( $metadata['height'] ) ) {
								$ratio  = $metadata['height'] / $metadata['width'];
								$height = $width * $ratio;
							}
						} else {
							$height = (int) $height_style;
						}

						if ( $height ) {
							$result .= '-h-' . $height;
							$block_tags->set_attribute( 'height', $height );
						}
					}
				} else {
					$result = 'set';

					if ( ! empty( $metadata['width'] ) ) {
						$width   = (int) $metadata['width'];
						$result .= '-w-' . $width;
						$block_tags->set_attribute( 'width', $width );
					}

					if ( ! empty( $metadata['height'] ) ) {
						$height  = (int) $metadata['height'];
						$result .= '-h-' . $height;
						$block_tags->set_attribute( 'height', $height );
					}
				}
			}

			$block_tags->set_attribute( 'data-tm-missing-sizes', $result );
		}

		return $block_tags->get_updated_html();
	}
}

if ( ! is_admin() ) {
	add_filter( 'wp_content_img_tag', 'the_modifications_set_missing_image_sizes' );
}
