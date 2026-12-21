<?php
function the_modifications_change_srcset_and_sizes_for_theme_images_get_json() : array|false {
	static $heme_images_json = null;
	if ( null === $heme_images_json ) {
		$images_json_path = get_theme_file_path( 'images.json' );
		if ( the_modifications_get_file_system()->is_file( $images_json_path ) ) {
			$heme_images_json = wp_json_file_decode( $images_json_path, array( 'associative' => true ) );
		} else {
			$heme_images_json = false;
		}
	}

	return $heme_images_json;
}


function the_modifications_change_srcset_and_sizes_for_theme_images( string $block_content ) : string {
	// We install a counter so that if there are too many images on a page at a time, only some of them will be processed.
	// Otherwise the server may crash. :(
	static $count = 0;

	if ( str_contains( $block_content, '<img' ) ) {
		$images = the_modifications_change_srcset_and_sizes_for_theme_images_get_json();
		if ( $images ) {
			$block_tags = new WP_HTML_Tag_Processor( $block_content );
			$block_tags->next_token();
			$block_tags->set_bookmark( 'start' );
			$defaults = array(
				'breadcrumbs'    => array(),
				'sizes'          => array(
					'width'  => array(),
					'height' => 'auto',
					'crop'   => false,
				),
				'sizesAttribute' => '',
				'useStyleWidth'  => false,
			);

			foreach ( $images as $raw_image ) {
				$image = array_merge( $defaults, $raw_image );

				foreach ( (array) $image['breadcrumbs'] as $image_breadcrumbs ) {
					$breadcrumbs = array();
					foreach ( explode( ' > ', $image_breadcrumbs ) as $breadcrumb ) {
						$tag_classes                    = explode( '.', $breadcrumb, 2 );
						$breadcrumbs[ $tag_classes[0] ] = isset( $tag_classes[1] ) ? explode( '.', $tag_classes[1] ) : array();
					}

					while ( the_modifications_find_element_by_theme_image( $block_tags, $breadcrumbs, true ) ) {
						if ( $block_tags->get_attribute( 'data-tm-srcset-and-sizes' ) ) {
							continue;
						}

						$block_tags->set_attribute( 'data-tm-srcset-and-sizes', 'done' );

						$image_src = $block_tags->get_attribute( 'src' );

						if ( preg_match( '/(.*?)(-\d+x\d+)?.(avif|png|jpe?g|webp)$/', $image_src, $matches ) ) {
							$image_src = $matches[1] . '.' . $matches[3];
							$image_id  = preg_match( '/(?:^|\s)wp-image-(\d+)(?:\s|$)/', $block_tags->get_attribute( 'class' ), $matches ) ? $matches[1] : 0;
							$full_data = wp_get_attachment_image_src( $image_id, 'full' );

							if ( ! $full_data ) {
								$full_src  = preg_replace( '/-\d+x\d+(?=\.(avif|png|jpe?g|webp)$)/i', '', $image_src );
								// todo: attachment_url_to_postid Need to caching.
								$image_id  = attachment_url_to_postid( $full_src );
								$full_data = wp_get_attachment_image_src( $image_id, 'full' );
							}

							if ( ! $full_data ) {
								continue;
							}

							$full_path  = get_attached_file( $image_id );
							$image_data = wp_get_attachment_metadata( $image_id );
							if ( false === $image_data ) {
								$image_data = wp_generate_attachment_metadata( $image_id, $full_path );
							}

							[, $full_width, $full_height ] = $full_data;
							$new_srcset                    = array();

							if ( $image['useStyleWidth'] ) {
								$style_attr = $block_tags->get_attribute( 'style' );
								if ( $style_attr ) {
									$width_style = preg_match( '/(?:^|;)width:\s*(\d+)px/', $style_attr, $matches ) ? $matches[1] : 0;
									if ( $width_style ) {
										$width = (int) $width_style;
										if ( ! in_array( $width, $image['sizes'], true ) ) {
											/** @noinspection UnsupportedStringOffsetOperationsInspection */
											$image['sizes'][] = array(
												'width' => array( $width ),
											);
										}
									}
								}
							}

							foreach ( $image['sizes'] as $size ) {
								$new_widths = $size['width'] ?? the_modifications_get_image_endpoints();
								$height     = $size['height'] ?? 'auto';
								$crop       = $size['crop'] ?? false;
								$x2_widths  = array_filter(
									array_map( static fn( $width ) => 2 * $width, $new_widths ),
									// Here the maximum number should be taken from the big_image_size_threshold filter, but I decided not to add an extra filter.
									static fn( $width ) => $width <= 4096
								);
								$new_widths = array_unique(
									array_merge(
										$new_widths,
										$x2_widths,
									)
								);

								sort( $new_widths );

								foreach ( $new_widths as $new_width ) {
									$ratio = $full_width / $new_width;
									if ( 'auto' === $height ) {
										$new_height = $crop ? $full_height : (int) round( $full_height / $ratio );
									} else {
										$new_height = $crop ? $height : (int) round( $full_height / $ratio );
									}

									if ( $new_width > $full_width || $new_height > $full_height ) {
										break;
									}

									if ( empty( $image_data['sizes'] ) ) {
										$image_data['sizes'] = array();
									}

									$size_name = $new_width . 'x' . $new_height;
									if ( isset( $image_data['sizes'][ $size_name ] ) ) {
										$new_srcset[] = wp_get_attachment_image_url( $image_id, $size_name ) . ' ' . $new_width . 'w';
										continue;
									}

									$mime_type = null;
									if ( function_exists( 'webp_uploads_filter_image_editor_output_format' ) ) {
										$mime_type = get_post_mime_type( $image_id );
										$mime_type = webp_uploads_filter_image_editor_output_format( array(), $full_path, $mime_type )[ $mime_type ] ?? null;
									}

									/** @var WP_Image_Editor_GD|WP_Error $editor */
									$editor = wp_get_image_editor( $full_path );
									$errors = new WP_Error();
									if ( ! is_wp_error( $editor ) ) {
										$resized = $editor->resize( $new_width, $new_height, $crop );
										if ( ! is_wp_error( $resized ) ) {
											$size_meta = $editor->save( null, $mime_type );
											if ( ! is_wp_error( $size_meta ) ) {
												++$count;

												$new_srcset[] = str_replace( WP_CONTENT_DIR, WP_CONTENT_URL, $size_meta['path'] ) . ' ' . $new_width . 'w';

												/** @var array $image_data */
												$image_data['sizes'][ $size_name ] = $size_meta;
												wp_update_attachment_metadata( $image_id, $image_data );
											} else {
												$errors->merge_from( $size_meta );
											}
										} else {
											$errors->merge_from( $resized );
										}
									} else {
										$errors->merge_from( $editor );
									}

									if ( 'production' !== wp_get_environment_type() && $errors->has_errors() ) {
										/** @noinspection PhpUnhandledExceptionInspection */
										wp_trigger_error(
											__FUNCTION__,
											sprintf( 'Failed to resize the image for %s. Error: %s', $full_path, $errors->get_error_message() ),
											E_USER_WARNING
										);
									}

									if ( $count >= 30 ) {
										remove_filter( 'render_block', 'the_modifications_change_srcset_and_sizes_for_theme_images' );

										break 2;
									}
								}
							}

							if ( $image['sizesAttribute'] ) {
								$block_tags->set_attribute( 'data-tm-sizes', $image['sizesAttribute'] );
							}

							if ( $new_srcset ) {
								$block_tags->set_attribute( 'srcset', implode( ', ', $new_srcset ) );
							}
						}

						reset( $breadcrumbs );
					}

					$block_tags->seek( 'start' );
				}
			}

			return $block_tags->get_updated_html();
		}
	}

	return $block_content;
}

// todo: Reduce the number of calls to this function.
// At the moment, we are processing each block that contains an image.
// But I think it’s not right that we call it so many times, most likely we should call it once for all content.
// And this will be possible soon, so we wait and will need to redo it.
// Additionally, we are now using the wp_content_img_tag filter below to override sizes attribute.
// If we can process the entire page, then we won't need a second pass.
if ( ! is_admin() ) {
	add_filter( 'render_block', 'the_modifications_change_srcset_and_sizes_for_theme_images', 100 );
}

function the_modifications_find_element_by_theme_image( WP_HTML_Tag_Processor $html, array &$breadcrumbs, bool $start = false ) : bool {
	$tag         = key( $breadcrumbs );
	$class_names = current( $breadcrumbs );

	// Turn off error output for aging in the WP function.
	// PHP Deprecated: strpos(): Passing null to parameter #3 ($offset) of type int is deprecated in wp-includes/html-api/class-wp-html-tag-processor.php on line 1532
	// phpcs:disabled WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting, WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_error_reporting
	$error_reporting = error_reporting();
	error_reporting( $error_reporting & ~E_DEPRECATED );
	$next = $start ? $html->next_tag( array( 'tag_name' => $tag ) ) : $html->next_tag();

	if ( $next && $tag && $tag === $html->get_tag() ) {
		if ( $class_names ) {
			$has_class_names = true;
			foreach ( $class_names as $class_name ) {
				if ( ! $html->has_class( $class_name ) ) {
					$has_class_names = false;
					break;
				}
			}

			if ( $has_class_names ) {
				if ( false !== next( $breadcrumbs ) ) {
					return the_modifications_find_element_by_theme_image( $html, $breadcrumbs );
				}

				return true;
			}

			return the_modifications_find_element_by_theme_image( $html, $breadcrumbs );
		}

		$q = false !== next( $breadcrumbs );
		if ( $q ) {
			return the_modifications_find_element_by_theme_image( $html, $breadcrumbs );
		}

		return true;
	}
	// Restore error reporting, deprecation was disabled above.
	error_reporting( $error_reporting );
	// phpcs:enabled WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting, WordPress.PHP.DiscouragedPHPFunctions.runtime_configuration_error_reporting

	return false;
}

if ( ! function_exists( 'the_modifications_replace_sizes' ) ) {
	function the_modifications_replace_sizes( string $block_content ): string {
		$processor = new WP_HTML_Tag_Processor( $block_content );
		// data-needs-sizes-update set up the "Enhanced Responsive Images" plugin
		// It sets its size and we need to set ours after it.
		if ( $processor->next_tag( array( 'tag_name' => array( 'tag_name' => 'img' ) ) ) && null === $processor->get_attribute( 'data-needs-sizes-update' ) ) {
			$sizes = $processor->get_attribute( 'data-tm-sizes' );
			if ( $sizes ) {
				$processor->remove_attribute( 'data-tm-sizes' );
				$processor->set_attribute( 'sizes', $sizes );

				return $processor->get_updated_html();
			}
		}

		return $block_content;
	}
}

add_filter( 'wp_content_img_tag', 'the_modifications_replace_sizes', 100 );
