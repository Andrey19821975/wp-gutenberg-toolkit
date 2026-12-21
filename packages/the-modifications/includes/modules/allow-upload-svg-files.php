<?php
if ( ! function_exists( 'the_modifications_add_svg_get_sizes' ) ) {
	function the_modifications_add_svg_get_sizes( $attachment_id ) : array|bool {
		if ( 'image/svg+xml' === get_post_mime_type( $attachment_id ) ) {
			$path = get_attached_file( $attachment_id );
			if ( file_exists( $path ) ) {
				/** @var WP_Filesystem_Base $wp_filesystem */
				global $wp_filesystem;

				if ( null === $wp_filesystem ) {
					if ( ! function_exists( 'WP_Filesystem' ) ) {
						/** @noinspection PhpIncludeInspection, RedundantSuppression */
						require_once ABSPATH . 'wp-admin/includes/file.php';
					}

					WP_Filesystem();
				}

				try {
					/**
					 * @todo: Receive dimensions at the time of upload and save them in the database.
					 * @todo: Using WP_HTML_Processor to parse SVG.
					 * @todo: When uploading, if it was not possible to obtain the dimensions, interrupt the upload and use wp_admin_notice() instead of wp_trigger_error().
					 */
					$svg        = new SimpleXMLElement( $wp_filesystem->get_contents( $path ) );
					$width      = 0;
					$height     = 0;
					$attributes = $svg->attributes();
					$view_box   = $attributes?->viewBox; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase

					if ( isset( $attributes->width, $attributes->height ) ) {
						$width  = $attributes?->width;
						$height = $attributes?->height;
					} elseif ( $view_box ) {
						$sizes = explode( ' ', $view_box );
						if ( isset( $sizes[2], $sizes[3] ) ) {
							[ , , $width, $height ] = $sizes;
						}
					}

					return array(
						'width'  => (int) $width,
						'height' => (int) $height,
					);
				} catch ( Exception $e ) {
					/** @noinspection PhpUnhandledExceptionInspection */
					wp_trigger_error(
						__FUNCTION__,
						sprintf( 'Could not get dimensions for %s. Error: %s', $path, $e->getMessage() ),
						E_USER_WARNING
					);
				}
			}
		}

		return false;
	}
}

if ( ! function_exists( 'the_modifications_add_svg_in_allowed_mime_types' ) ) {
	function the_modifications_add_svg_in_allowed_mime_types( array $mimes ) : array {
		if ( ! isset( $mimes['svg'] ) ) {
			$mimes['svg'] = 'image/svg+xml';
		}

		return $mimes;
	}
}

add_filter( 'upload_mimes', 'the_modifications_add_svg_in_allowed_mime_types' );

if ( ! function_exists( 'the_modifications_add_svg_in_check_filetype_and_ext' ) ) {
	function the_modifications_add_svg_in_check_filetype_and_ext( array $data, $file, $filename, $mimes, string $real_mime ) : array {
		$svg_types = array(
			'image/svg'     => true,
			'image/svg+xml' => true,
		);
		if ( isset( $svg_types[ $real_mime ] ) ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}

		return $data;
	}
}

add_filter( 'wp_check_filetype_and_ext', 'the_modifications_add_svg_in_check_filetype_and_ext', 10, 5 );

if ( ! function_exists( 'the_modifications_add_svg_sizes_in_prepare_attachment_for_js' ) ) {
	function the_modifications_add_svg_sizes_in_prepare_attachment_for_js( array $response ) : array {
		if ( isset( $response['mime'] ) && 'image/svg+xml' === $response['mime'] ) {
			$response['sizes'] = array(
				'full' => array(
					'url' => $response['url'],
				),
			);
		}

		return $response;
	}
}

add_filter( 'wp_prepare_attachment_for_js', 'the_modifications_add_svg_sizes_in_prepare_attachment_for_js' );

if ( ! function_exists( 'the_modifications_add_svg_sizes_in_attachment_image_src' ) ) {
	function the_modifications_add_svg_sizes_in_attachment_image_src( $image, $attachment_id ) {
		$sizes = the_modifications_add_svg_get_sizes( $attachment_id );
		if ( $sizes ) {
			$image[1] = $sizes['width'];
			$image[2] = $sizes['height'];
		}

		return $image;
	}
}

add_filter( 'wp_get_attachment_image_src', 'the_modifications_add_svg_sizes_in_attachment_image_src', 10, 2 );

if ( ! function_exists( 'the_modifications_add_svg_allow_download_svg' ) ) {
	function the_modifications_add_svg_allow_download_svg( array $allowed_extensions ) : array {
		if ( ! in_array( 'svg', $allowed_extensions, true ) ) {
			$allowed_extensions[] = 'svg';
		}

		return $allowed_extensions;
	}
}

add_filter( 'image_sideload_extensions', 'the_modifications_add_svg_allow_download_svg' );

if ( ! function_exists( 'the_modifications_add_svg_set_sizes_in_metadata' ) ) {
	function the_modifications_add_svg_set_sizes_in_metadata( $data, $attachment_id ) : array {
		if ( ! isset( $data['width'] ) ) {
			$sizes = the_modifications_add_svg_get_sizes( $attachment_id );
			if ( $sizes ) {
				$data['width']  = $sizes['width'];
				$data['height'] = $sizes['height'];
			}
		}

		return $data;
	}
}

add_filter( 'wp_get_attachment_metadata', 'the_modifications_add_svg_set_sizes_in_metadata', 10, 2 );
