<?php
if ( ! function_exists( 'the_modifications_is_transparency_png' ) ) {
	function the_modifications_is_transparency_png( int $attachment_id ) : bool {
		$original_mime = get_post_mime_type( $attachment_id );
		if ( 'image/png' !== $original_mime ) {
			return false;
		}

		$file_path = wp_get_original_image_path( $attachment_id );
		if ( false === $file_path || ! file_exists( $file_path ) ) {
			return false;
		}

		$image  = imagecreatefrompng( $file_path );
		$width  = imagesx( $image );
		$height = imagesy( $image );

		for ( $y = 0; $y < $height; $y++ ) {
			for ( $x = 0; $x < $width; $x++ ) {
				$color = imagecolorat( $image, $x, $y );
				$alpha = ( $color >> 24 ) & 0x7F;
				if ( $alpha > 0 ) {
					imagedestroy( $image );
					return true;
				}
			}
		}
		imagedestroy( $image );

		return false;
	}
}

if ( ! function_exists( 'the_modifications_transparent_png_to_webp_create_full_size' ) ) {
	function the_modifications_transparent_png_to_webp_create_full_size( null|array|WP_Error $image, int $attachment_id, string $image_size, array $size_data ) : null|array|WP_Error {
		if ( 'full' !== $image_size || ! the_modifications_is_transparency_png( $attachment_id ) ) {
			return $image;
		}

		$original_path = wp_get_original_image_path( $attachment_id );
		$editor        = wp_get_image_editor( $original_path, array( 'mime_type' => 'image/webp' ) );
		if ( is_wp_error( $editor ) ) {
			return null;
		}

		$filename           = pathinfo( $original_path, PATHINFO_FILENAME );
		$original_directory = pathinfo( $original_path, PATHINFO_DIRNAME );
		$height             = isset( $size_data['height'] ) ? (int) $size_data['height'] : 0;
		$width              = isset( $size_data['width'] ) ? (int) $size_data['width'] : 0;
		$crop               = isset( $size_data['crop'] ) && $size_data['crop'];
		if ( $width <= 0 && $height <= 0 ) {
			return null;
		}

		$image_meta = wp_get_attachment_metadata( $attachment_id );
		if ( ! empty( $image_meta['image_meta'] ) ) {
			$editor->maybe_exif_rotate();
		}

		$webp_path = trailingslashit( $original_directory ) . $filename . '.webp';

		remove_filter( 'image_editor_output_format', 'webp_uploads_filter_image_editor_output_format' );
		$editor->resize( $width, $height, $crop );
		$image = $editor->save( $webp_path, 'image/webp' );
		add_filter( 'image_editor_output_format', 'webp_uploads_filter_image_editor_output_format', 10, 3 );

		if ( is_wp_error( $image ) || empty( $image['file'] ) ) {
			return null;
		}

		return array(
			'file'     => $image['file'],
			'filesize' => isset( $image['path'] ) ? wp_filesize( $image['path'] ) : 0,
		);
	}
}

add_filter( 'webp_uploads_pre_generate_additional_image_source', 'the_modifications_transparent_png_to_webp_create_full_size', 11, 4 );

if ( ! function_exists( 'the_modifications_transparent_png_to_webp_replace_sizes' ) ) {
	function the_modifications_transparent_png_to_webp_replace_sizes( array|false $image_meta, $attachment_id ) : array|false {
		if ( false === $image_meta || ! is_array( $image_meta['sizes'] ?? null ) || ! the_modifications_is_transparency_png( $attachment_id ) ) {
			return $image_meta;
		}

		$original_directory = pathinfo( wp_get_original_image_path( $attachment_id ), PATHINFO_DIRNAME );

		foreach ( $image_meta['sizes'] as $size_name => $properties ) {
			if ( 'image/webp' === $properties['mime-type'] ) {
				continue;
			}

			$source = webp_uploads_generate_image_size( $attachment_id, $size_name, 'image/webp' );
			if ( is_wp_error( $source ) ) {
				continue;
			}

			$original_path = path_join( $original_directory, $properties['file'] );
			wp_delete_file_from_directory( $original_path, $original_directory );

			if ( str_ends_with( $source['file'], '-png.webp' ) ) {
				$new_name = str_replace( '-png.webp', '.webp', $source['file'] );
				$old_path = path_join( $original_directory, $source['file'] );
				$new_path = path_join( $original_directory, $new_name );
				if ( the_modifications_get_file_system()->move( $old_path, $new_path ) ) {
					$source['file'] = $new_name;
				}
			}

			$properties['file']      = $source['file'];
			$properties['filesize']  = $source['filesize'];
			$properties['mime-type'] = $source['image/webp'];

			if ( isset( $properties['sources'] ) ) {
				unset( $properties['sources'] );
			}

			$image_meta['sizes'][ $size_name ] = $properties;
		}

		return $image_meta;
	}
}

add_filter( 'wp_generate_attachment_metadata', 'the_modifications_transparent_png_to_webp_replace_sizes', 10, 2 );
