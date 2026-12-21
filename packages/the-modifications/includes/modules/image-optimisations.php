<?php /** @noinspection HtmlUnknownTarget */
if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['disabled-image-optimisations'] ) ) {
	return;
}

global $the_modifications_has_sizes_ids;

$the_modifications_has_sizes_ids = array();

if ( ! function_exists( 'the_modifications_add_image_optimisations_eager' ) ) {
	function the_modifications_add_image_optimisations_eager( ?array $image = null ) : array {
		static $images = array();

		if ( $image ) {
			$images[] = $image;
		}

		return $images;
	}
}

if ( ! function_exists( 'the_modifications_add_image_optimisations_the_links' ) ) {
	function the_modifications_add_image_optimisations_the_links() : void {
		foreach ( the_modifications_add_image_optimisations_eager() as $image ) {
			if ( isset( $image['imagesrcset'], $image['imagesizes'] ) ) {
				printf(
					'<link rel="preload" as="image" fetchpriority="high" imagesrcset="%s" imagesizes="%s">' . "\r",
					esc_attr( $image['imagesrcset'] ),
					esc_attr( $image['imagesizes'] )
				);
			} elseif ( isset( $image['src'], $image['media'] ) ) {
				printf(
					'<link rel="preload" as="image" fetchpriority="high" href="%s" media="%s">' . "\r",
					esc_url( $image['src'] ),
					esc_attr( $image['media'] )
				);
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_add_image_optimisations_the_links', -1 );

if ( ! function_exists( 'the_modifications_add_image_optimisations_script' ) ) {
	function the_modifications_add_image_optimisations_script( array $js_variables ) : array {
		$js_variables['isImageOptimisationsEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_image_optimisations_script' );

if ( ! function_exists( 'the_modifications_add_image_optimisations_get_sizes' ) ) {
	function the_modifications_add_image_optimisations_get_sizes( $attrs ) : array {
		$srcset = array();

		if ( empty( $attrs['srcsetAttribute'] ) || empty( $attrs['id'] ) ) {
			return $srcset;
		}

		$image_id  = $attrs['id'];
		$full_path = get_attached_file( $image_id );
		if ( ! $full_path || ! file_exists( $full_path ) ) {
			return $srcset;
		}

		$image_data = wp_get_attachment_metadata( $image_id );
		if ( false === $image_data || empty( $image_data['width'] ) || empty( $image_data['height'] ) ) {
			if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
				require_once ABSPATH . 'wp-admin/includes/image.php';
			}

			$image_data = wp_generate_attachment_metadata( $image_id, $full_path );
		}

		if ( empty( $image_data['width'] ) || empty( $image_data['height'] ) ) {
			return $srcset;
		}

		$full_width  = $image_data['width'];
		$full_height = $image_data['height'];
		$new_widths  = array();

		$image_quality = false;
		if ( ! empty( $attrs['quality'] ) ) {
			$image_quality = (int) $attrs['quality'];
		}

		usort(
			$attrs['srcsetAttribute'],
			static function ( $a, $b ) {
				return $a['width'] <=> $b['width'];
			}
		);

		foreach ( $attrs['srcsetAttribute'] as $size ) {
			if ( empty( $size['width'] ) && empty( $size['height'] ) ) {
				continue;
			}

			$width  = (int) ( $size['width'] ?? '0' );
			$height = empty( $size['height'] ) ? 'auto' : (int) $size['height'];
			$crop   = 'on' === ( $size['crop'] ?? 'off' );
			$widths = array();

			if ( $width ) {
				$widths[] = $width;
				if ( $width <= 600 ) {
					$widths[] = $width * 2;
				}
			} else {
				foreach ( the_modifications_get_image_endpoints() as $new_width ) {
					$widths[] = $new_width;
					if ( $new_width <= 600 ) {
						$widths[] = $new_width * 2;
					}
				}
			}

			$widths = array_unique( $widths );
			sort( $widths );

			foreach ( $widths as $new_width ) {
				if ( isset( $new_widths[ $new_width ] ) ) {
					continue;
				}

				$new_widths[ $new_width ] = true;

				$ratio = $full_width / $new_width;
				if ( 'auto' === $height ) {
					$new_height = (int) ( $crop ? $full_height : round( $full_height / $ratio, 0, PHP_ROUND_HALF_DOWN ) );
				} else {
					$new_height = (int) ( $crop ? $height : round( $full_height / $ratio, 0, PHP_ROUND_HALF_DOWN ) );
				}

				if ( $new_width > $full_width || $new_height > $full_height ) {
					break;
				}

				if ( empty( $image_data['sizes'] ) ) {
					$image_data['sizes'] = array();
				}

				$size_name = $new_width . 'x' . $new_height;
				if ( $image_quality ) {
					$size_name .= '-q' . $image_quality;
				}

				if ( isset( $image_data['sizes'][ $size_name ] ) ) {
					$srcset[] = wp_get_attachment_image_url( $image_id, $size_name ) . ' ' . $new_width . 'w';
					continue;
				}

				$mime_type = null;
				if ( function_exists( 'webp_uploads_filter_image_editor_output_format' ) ) {
					$mime_type = get_post_mime_type( $image_id );
					$mime_type = webp_uploads_filter_image_editor_output_format( array(), $full_path, $mime_type )[ $mime_type ] ?? null;
				}

				$mime_type   = apply_filters( 'the_modifications_image_optimisations_set_mime_type', $mime_type, $image_id );
				$set_quality = static function ( int $quality, string $mime_type ) use ( $image_id, $image_quality ) {
					return apply_filters( 'the_modifications_image_optimisations_set_quality', $image_quality ?: $quality, $image_id, $mime_type );
				};
				$allow_identical_dimensions = static fn() => true;

				add_filter( 'wp_editor_set_quality', $set_quality, 1000, 2 );
				add_filter( 'wp_image_resize_identical_dimensions', $allow_identical_dimensions );

				/** @var WP_Image_Editor_GD|WP_Error $editor */
				$editor = wp_get_image_editor( $full_path );
				$errors = new WP_Error();
				if ( ! is_wp_error( $editor ) ) {
					$resized = $editor->resize( $new_width, $new_height, $crop );
					if ( ! is_wp_error( $resized ) ) {
						$filename = null;
						if ( $image_quality ) {
							// I'm very unsure about this solution, but we need a prefix for different qualities.
							// But prefixes in WP fall under the regular rules /-(?:\d+x\d+|scaled|rotated)/
							$filename = $editor->generate_filename( $new_width * $image_quality . 'x' . $new_height * $image_quality );
						}

						$size_meta = $editor->save( $filename, $mime_type );
						if ( ! is_wp_error( $size_meta ) ) {
							$srcset[] = str_replace( WP_CONTENT_DIR, WP_CONTENT_URL, $size_meta['path'] ) . ' ' . $new_width . 'w';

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

				remove_filter( 'wp_editor_set_quality', $set_quality, 1000 );
				remove_filter( 'wp_image_resize_identical_dimensions', $allow_identical_dimensions );

				if ( 'production' !== wp_get_environment_type() && $errors->has_errors() ) {
					/** @noinspection PhpUnhandledExceptionInspection */
					wp_trigger_error(
						__FUNCTION__,
						sprintf( 'Failed to resize the image for %s. Error: %s', $full_path, $errors->get_error_message() ),
						E_USER_WARNING
					);
				}
			}
		}

		if ( $srcset ) {
			$slug_data = wp_get_attachment_image_src( $image_id, $attrs['sizeSlug'] );
			if ( $slug_data && ! empty( $slug_data[0] ) && ! empty( $slug_data[1] ) ) {
				$srcset[] = $slug_data[0] . ' ' . $slug_data[1] . 'w';
			}

			usort(
				$srcset,
				static function ( $a, $b ) {
					$get_w = static function ( $str ) {
						if ( preg_match( '/(\d+)w$/', $str, $matches ) ) {
							return (int) $matches[1];
						}

						return 0;
					};

					return $get_w( $a ) - $get_w( $b );
				}
			);
		}

		return $srcset;
	}
}

if ( ! function_exists( 'the_modifications_add_image_optimisations_attributes' ) ) {
	function the_modifications_add_image_optimisations_attributes( string $block_content, array $block ) : string {
		global $the_modifications_has_sizes_ids;

		$is_loading = isset( $block['attrs']['loadingAttribute'] ) && 'auto' !== $block['attrs']['loadingAttribute'];
		$is_srcset  = ! empty( $block['attrs']['srcsetAttribute'] );
		$is_sizes   = ! empty( $block['attrs']['sizesAttribute'] );
		$is_eager   = false;

		$tags  = new WP_HTML_Tag_Processor( $block_content );
		$tm_io = array();

		if ( $tags->next_tag( 'IMG' ) ) {
			if ( $is_loading || $is_srcset || $is_sizes ) {
				$attrs = $block['attrs'];
				if ( $is_loading ) {
					if ( 'lazy' === $attrs['loadingAttribute'] ) {
						$tm_io[] = 'lazy';
						$tags->set_attribute( 'loading', 'lazy' );
						$tags->set_attribute( 'fetchpriority', 'low' );
					} else {
						$tm_io[] = 'eager';
						$tags->set_attribute( 'loading', 'eager' );
						$tags->set_attribute( 'fetchpriority', 'high' );
						$tags->set_attribute( 'decoding', 'sync' );

						$is_eager = true;
					}
				}

				if ( $is_srcset ) {
					if ( empty( $attrs['sizeSlug'] ) ) {
						$attrs['sizeSlug'] = 'full';
					}
					if ( empty( $attrs['id'] ) ) {
						if ( empty( $attrs['url'] ) ) {
							$attrs['url'] = $tags->get_attribute( 'src' );
						}

						$original_url = preg_replace( '/-\d+x\d+\.(jpe?g|png|gif|webp|avif)$/i', '.$1', $attrs['url'] );
						$attrs['id']  = attachment_url_to_postid( $original_url );
					}
					$srcset = the_modifications_add_image_optimisations_get_sizes( $attrs );
					if ( $srcset ) {
						$tm_io[] = 'srcset';
						$tags->set_attribute( 'srcset', implode( ', ', $srcset ) );
						if ( ! $is_sizes ) {
							$tm_io[]   = 'auto-sizes';
							$slug_data = wp_get_attachment_image_src( $attrs['id'], $attrs['sizeSlug'] );
							$tags->set_attribute( 'sizes', sprintf( 'auto, (max-width: %1$dpx) 100vw, %1$dpx', $slug_data[1] ) );
						}
					}
				}

				if ( $is_sizes ) {
					$tm_io[] = 'sizes';
					$the_modifications_has_sizes_ids[ $attrs['id'] ] = true;

					$tags->set_attribute( 'sizes', $attrs['sizesAttribute'] );
				}

				if ( $is_eager ) {
					$srcset = $tags->get_attribute( 'srcset' );
					$sizes  = $tags->get_attribute( 'sizes' );
					if ( $srcset && $sizes ) {
						the_modifications_add_image_optimisations_eager(
							array(
								'imagesrcset' => $srcset,
								'imagesizes'  => $sizes,
							)
						);

						do_action( 'the_modifications_image_optimisations_eager', $attrs, $tags );
					}
				}
			}

			$loading = $tags->get_attribute( 'loading' );
			if ( empty( $loading ) ) {
				$tm_io[] = 'auto-lazy';
				$tags->set_attribute( 'loading', 'lazy' );
				$tags->set_attribute( 'fetchpriority', 'low' );
			}

			$loading = $tags->get_attribute( 'loading' );
			if ( 'lazy' !== $loading && 'async' === $tags->get_attribute( 'decoding' ) ) {
				$tm_io[] = 'decoding-sync';
				$tags->set_attribute( 'decoding', 'sync' );
			}

			$loading = $tags->get_attribute( 'loading' );
			$sizes   = $tags->get_attribute( 'sizes' );
			if ( $sizes && 'lazy' === $loading && ! wp_sizes_attribute_includes_valid_auto( $sizes ) ) {
				$tm_io[] = 'auto-sizes-auto';
				$tags->set_attribute( 'sizes',  'auto, ' . $sizes );
			}

			if ( $tm_io ) {
				$tags->set_attribute( 'data-tm-io', implode( ',', $tm_io ) );
			}

			$block_content = $tags->get_updated_html();
		}

		return $block_content;
	}
}

if ( ! function_exists( 'the_modifications_add_image_optimisations_remove_auto_sizes' ) ) {
	function the_modifications_add_image_optimisations_remove_auto_sizes( string $filtered_image, $context, int $attachment_id ) : string {
		global $the_modifications_has_sizes_ids;

		if ( isset( $the_modifications_has_sizes_ids[ $attachment_id ] ) ) {
			return str_replace( 'auto, ', '', $filtered_image );
		}

		return $filtered_image;
	}
}

if ( ! function_exists( 'the_modifications_add_image_optimisations_lazy_post_image' ) ) {
	function the_modifications_add_image_optimisations_lazy_post_image( array $attr ) : array {
		if ( ! str_contains( $attr['class'] ?? '', 'wp-post-image' ) ) {
			return $attr;
		}

		if ( isset( $attr['loading'] ) || isset( $attr['fetchpriority'] ) ) {
			return $attr;
		}

		if ( is_singular() && get_the_ID() === get_queried_object_id() ) {
			return $attr;
		}

		$attr['loading'] = 'lazy';

		return $attr;
	}
}

if ( ! is_admin() ) {
	add_filter( 'wp_content_img_tag', 'the_modifications_add_image_optimisations_remove_auto_sizes', 10, 3 );
	add_filter( 'wp_get_attachment_image_attributes', 'the_modifications_add_image_optimisations_lazy_post_image', 20 );
	add_filter( 'render_block_core/image', 'the_modifications_add_image_optimisations_attributes', 10, 2 );
	add_filter( 'render_block_core/cover', 'the_modifications_add_image_optimisations_attributes', 10, 2 );
	add_filter( 'render_block_core/site-logo', 'the_modifications_add_image_optimisations_attributes', 10, 2 );
}
