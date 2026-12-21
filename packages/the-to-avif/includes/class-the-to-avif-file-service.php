<?php /** @noinspection SqlResolve, SqlNoDataSourceInspection */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class The_To_Avif_File_Service {

	public static function get_scaled_avif_attachments( int $paged, int $per_page ) : array {
		global $wpdb;

		$paged    = max( 1, $paged );
		$per_page = max( 1, $per_page );
		$offset   = ( $paged - 1 ) * $per_page;

		$total = (int) $wpdb->get_var(
			$wpdb->prepare(
				"
					SELECT COUNT(1)
					FROM %i p
					INNER JOIN %i m ON p.ID = m.post_id
					WHERE p.post_type = 'attachment'
						AND m.meta_key = '_wp_attached_file'
						AND m.meta_value LIKE '%%-scaled.avif'
				",
				$wpdb->posts,
				$wpdb->postmeta
			)
		);

		$items = array();

		if ( 0 === $total ) {
			return array(
				'items'      => $items,
				'total'      => 0,
				'total_size' => 0,
			);
		}

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"
					SELECT p.ID, p.post_date, m.meta_value AS attached_file
					FROM %i p
					INNER JOIN %i m ON p.ID = m.post_id
					WHERE p.post_type = 'attachment'
						AND m.meta_key = '_wp_attached_file'
						AND m.meta_value LIKE '%%-scaled.avif'
					ORDER BY p.ID
					LIMIT %d OFFSET %d
				",
				$wpdb->posts,
				$wpdb->postmeta,
				$per_page,
				$offset
			),
			ARRAY_A
		);

		$uploads     = wp_get_upload_dir();
		$base_dir    = trailingslashit( $uploads['basedir'] );
		$total_size  = 0;
		$attachments = array();

		foreach ( $rows as $row ) {
			$relative_path = ltrim( (string) $row['attached_file'], '/' );
			$absolute_path = $base_dir . $relative_path;
			$file_size     = file_exists( $absolute_path ) ? (int) filesize( $absolute_path ) : 0;

			$total_size += $file_size;

			$attachments[] = array(
				'id'            => (int) $row['ID'],
				'original_name' => self::original_name_from_scaled( basename( $relative_path ) ),
				'date'          => (string) $row['post_date'],
				'relative_path' => $relative_path,
				'absolute_path' => $absolute_path,
				'file_size'     => $file_size,
			);
		}

		return array(
			'items'      => $attachments,
			'total'      => $total,
			'total_size' => $total_size,
		);
	}

	public static function original_name_from_scaled( string $filename ) : string {
		$pos = stripos( $filename, '-scaled.avif' );
		if ( false === $pos ) {
			return $filename;
		}
		return substr( $filename, 0, $pos ) . '.avif';
	}

	/**
	 * Get WEBP attachments registered in Media Library.
	 *
	 * @param int $paged Page number.
	 * @param int $per_page Items per page.
	 *
	 * @return array{items: array<int, array<string, mixed>>, total: int, total_size: int}
	 */
	public static function get_registered_webp_attachments( int $paged, int $per_page ) : array {
		global $wpdb;

		$paged    = max( 1, $paged );
		$per_page = max( 1, $per_page );
		$offset   = ( $paged - 1 ) * $per_page;

		$total = (int) $wpdb->get_var(
			$wpdb->prepare(
				"
					SELECT COUNT(1)
					FROM %i p
					WHERE p.post_type = 'attachment' AND p.guid LIKE '%.webp'
				",
				$wpdb->posts
			)
		);

		$items = array();

		if ( 0 === $total ) {
			return array(
				'items'      => $items,
				'total'      => 0,
				'total_size' => 0,
			);
		}

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"
					SELECT p.ID, p.post_title, p.post_date, p.guid AS attached_file
					FROM %i p
					WHERE p.post_type = 'attachment' AND p.guid LIKE '%.webp'
					ORDER BY p.ID
					LIMIT %d OFFSET %d
				",
				$wpdb->posts,
				$per_page,
				$offset
			),
			ARRAY_A
		);

		$uploads     = wp_get_upload_dir();
		$base_dir    = trailingslashit( $uploads['basedir'] );
		$base_url    = trailingslashit( $uploads['baseurl'] );
		$attachments = array();

		foreach ( $rows as $row ) {
			$relative_path = ltrim( str_replace( $base_url, '', $row['attached_file'] ), '/' );
			$absolute_path = $base_dir . $relative_path;
			$file_size     = file_exists( $absolute_path ) ? (int) filesize( $absolute_path ) : 0;

			$attachments[] = array(
				'id'            => (int) $row['ID'],
				'title'         => $row['post_title'],
				'date'          => $row['post_date'],
				'relative_path' => $relative_path,
				'absolute_path' => $absolute_path,
				'file_size'     => $file_size,
				'url'           => $row['attached_file'],
			);
		}

		return array(
			'items'      => $attachments,
			'total'      => $total,
		);
	}

	/**
	 * Get list of all WEBP files registered in Media Library.
	 *
	 * @return array<int, string> Relative paths from uploads root.
	 */
	public static function get_all_registered_webp_paths() : array {
		global $wpdb;

		$paths = array();

		$attached_rows = $wpdb->get_results(
			$wpdb->prepare(
				"
				SELECT meta_value
				FROM %i
				WHERE meta_key = '_wp_attached_file' AND meta_value LIKE '%.webp'
				",
				$wpdb->postmeta
			),
			ARRAY_A
		);

		foreach ( $attached_rows as $row ) {
			$relative_path           = ltrim( (string) $row['meta_value'], '/' );
			$paths[ $relative_path ] = true;
		}

		$meta_rows = $wpdb->get_results(
			$wpdb->prepare(
				"
				SELECT meta_value
				FROM %i
				WHERE meta_key = '_wp_attachment_metadata'
				",
				$wpdb->postmeta
			),
			ARRAY_A
		);

		foreach ( $meta_rows as $row ) {
			$metadata = maybe_unserialize( $row['meta_value'] );

			if ( ! is_array( $metadata ) ) {
				continue;
			}

			if ( ! empty( $metadata['file'] ) && is_string( $metadata['file'] ) ) {
				$file = ltrim( $metadata['file'], '/' );
				if ( self::is_webp_path( $file ) ) {
					$paths[ $file ] = true;
				}
			}

			if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
				foreach ( $metadata['sizes'] as $size_data ) {
					if ( empty( $size_data['file'] ) || ! is_string( $size_data['file'] ) ) {
						continue;
					}

					$file = ltrim( $size_data['file'], '/' );

					if ( self::is_webp_path( $file ) ) {
						$paths[ $file ] = true;
					}
				}
			}
		}

		return array_keys( $paths );
	}

	/**
	 * Get all WEBP files found in uploads directory.
	 *
	 * @return array<int, array<string, mixed>> List of files with metadata.
	 */
	public static function get_all_webp_files_in_uploads() : array {
		$uploads = wp_get_upload_dir();

		if ( empty( $uploads['basedir'] ) || ! is_dir( $uploads['basedir'] ) ) {
			return array();
		}

		$base_dir = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );
		$files    = array();

		$directory_iterator = new RecursiveDirectoryIterator(
			$base_dir,
			FilesystemIterator::SKIP_DOTS
		);

		$iterator = new RecursiveIteratorIterator(
			$directory_iterator,
			RecursiveIteratorIterator::SELF_FIRST
		);

		foreach ( $iterator as $file ) {
			if ( ! $file->isFile() ) {
				continue;
			}

			$path = $file->getPathname();

			if ( ! self::is_webp_path( $path ) ) {
				continue;
			}

			$relative_path = ltrim( str_replace( $base_dir, '', wp_normalize_path( $path ) ), '/' );

			$files[] = array(
				'relative_path' => wp_normalize_path( $relative_path ),
				'absolute_path' => $path,
				'file_size'     => (int) $file->getSize(),
				'modified_at'   => (int) $file->getMTime(),
				'url'           => $uploads['baseurl'] . '/' . $relative_path,
			);
		}

		return $files;
	}

	/**
	 * Get unregistered WEBP files (files in uploads that are not present in Media Library metadata).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_unregistered_webp_files() : array {
		$uploads_files = self::get_all_webp_files_in_uploads();
		$registered    = self::get_all_registered_webp_paths();

		$registered_map = array();

		foreach ( $registered as $path ) {
			$registered_map[ $path ] = true;
		}

		$unregistered = array();

		foreach ( $uploads_files as $file ) {
			if ( empty( $file['relative_path'] ) || ! is_string( $file['relative_path'] ) ) {
				continue;
			}

			$relative_path = ltrim( $file['relative_path'], '/' );

			if ( isset( $registered_map[ $relative_path ] ) ) {
				continue;
			}

			$unregistered[] = $file;
		}

		return $unregistered;
	}

	/**
	 * Delete a single WEBP file from uploads if it is safe to delete.
	 *
	 * @param string $absolute_path Absolute path to file.
	 *
	 * @return bool
	 */
	public static function delete_webp_file( string $absolute_path ) : bool {
		$uploads = wp_get_upload_dir();

		if ( empty( $uploads['basedir'] ) || ! is_dir( $uploads['basedir'] ) ) {
			return false;
		}

		$base_dir = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );
		$real     = wp_normalize_path( realpath( $absolute_path ) );

		if ( ! str_starts_with( $real, $base_dir ) ) {
			return false;
		}

		if ( ! self::is_webp_path( $real ) ) {
			return false;
		}

		if ( ! file_exists( $real ) ) {
			return false;
		}

		wp_delete_file( $real );

		return ! file_exists( $real );
	}

	/**
	 * Check if given path points to WEBP file.
	 *
	 * @param string $path File path.
	 *
	 * @return bool
	 */
	private static function is_webp_path( string $path ) : bool {
		$extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );

		return 'webp' === $extension;
	}

	/**
	 * Find original images in Media Library where either side is greater than given maximum.
	 *
	 * @param int $max_side Maximum allowed side length.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function find_large_original_images( int $max_side ) : array {
		global $wpdb;

		$max_side = max( 1, $max_side );

		$attachment_ids = $wpdb->get_col(
			$wpdb->prepare(
				"
				SELECT ID
				FROM %i
				WHERE post_type = 'attachment' AND post_mime_type LIKE 'image/%'
				",
				$wpdb->posts
			)
		);

		if ( empty( $attachment_ids ) ) {
			return array();
		}

		$uploads = wp_get_upload_dir();
		$basedir = trailingslashit( $uploads['basedir'] );
		$baseurl = trailingslashit( $uploads['baseurl'] );
		$results = array();

		foreach ( $attachment_ids as $attachment_id ) {
			$attachment_id = (int) $attachment_id;
			if ( $attachment_id <= 0 ) {
				continue;
			}

			$absolute_path = wp_get_original_image_path( $attachment_id );
			if ( ! file_exists( $absolute_path ) ) {
				continue;
			}

			$before_size = @getimagesize( $absolute_path );
			$width       = (int) $before_size[0];
			$height      = (int) $before_size[1];

			if ( $width <= 0 || $height <= 0 ) {
				continue;
			}

			$largest_side = max( $width, $height );
			if ( $largest_side <= $max_side ) {
				continue;
			}

			$relative_path = ltrim( str_replace( $basedir, '', $absolute_path ), '/' );

			$results[] = array(
				'id'            => $attachment_id,
				'title'         => get_the_title( $attachment_id ),
				'width'         => $width,
				'height'        => $height,
				'relative_path' => $relative_path,
				'absolute_path' => $absolute_path,
				'url'           => $baseurl . $relative_path,
			);
		}

		return $results;
	}

	/**
	 * Resize original image so that the largest side equals given maximum.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @param int $max_side Maximum side length.
	 *
	 * @return bool
	 */
	public static function resize_original_image( int $attachment_id, int $max_side ) : bool {
		$max_side = max( 1, $max_side );

		if ( $attachment_id <= 0 ) {
			return false;
		}

		$absolute_path = wp_get_original_image_path( $attachment_id );
		if ( ! file_exists( $absolute_path ) ) {
			$absolute_path2 = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $absolute_path );
			if ( file_exists( $absolute_path2 ) ) {
				$editor = wp_get_image_editor( $absolute_path2 );
				if ( is_wp_error( $editor ) ) {
					return false;
				}

				$filetype = wp_check_filetype( $absolute_path );
				$mime     = ! empty( $filetype['type'] ) ? $filetype['type'] : get_post_mime_type( $attachment_id );

				remove_all_filters( 'image_editor_output_format' );

				$save_result = $editor->save( $absolute_path, $mime );
				if ( is_wp_error( $save_result ) ) {
					return false;
				}
			} else {
				return false;
			}
		}

		$before_size = @getimagesize( $absolute_path );
		$width       = (int) $before_size[0];
		$height      = (int) $before_size[1];

		if ( $width <= 0 || $height <= 0 ) {
			return false;
		}

		$largest_side = max( $width, $height );
		if ( $largest_side <= $max_side ) {
			return false;
		}

		$uploads = wp_get_upload_dir();

		if ( empty( $uploads['basedir'] ) || ! is_string( $uploads['basedir'] ) ) {
			return false;
		}

		// Determine mime type based on original file extension, fallback to post_mime_type.
		$filetype = wp_check_filetype( $absolute_path );
		$mime     = '';

		if ( ! empty( $filetype['type'] ) && is_string( $filetype['type'] ) ) {
			$mime = $filetype['type'];
		}

		if ( '' === $mime ) {
			$mime = (string) get_post_mime_type( $attachment_id );
		}

		$editor = wp_get_image_editor( $absolute_path );

		if ( is_wp_error( $editor ) ) {
			return false;
		}

		$scale = $max_side / $largest_side;

		$new_width  = (int) floor( $width * $scale );
		$new_height = (int) floor( $height * $scale );

		if ( $new_width <= 0 || $new_height <= 0 ) {
			return false;
		}

		$resize_result = $editor->resize( $new_width, $new_height );

		if ( is_wp_error( $resize_result ) ) {
			return false;
		}

		remove_all_filters( 'image_editor_output_format' );

		$save_result = $editor->save( $absolute_path, $mime );

		if ( is_wp_error( $save_result ) ) {
			return false;
		}

		$final_size = $editor->get_size();

		$metadata = get_post_meta( $attachment_id, '_wp_attachment_metadata', true );
		if ( empty( $metadata ) ) {
			$metadata = wp_generate_attachment_metadata( $attachment_id, get_attached_file( $attachment_id ) );
		}

		if ( is_array( $final_size ) && ! empty( $final_size['width'] ) && ! empty( $final_size['height'] ) ) {
			$metadata['width']  = $final_size['width'];
			$metadata['height'] = $final_size['height'];
		} else {
			$metadata['width']  = $new_width;
			$metadata['height'] = $new_height;
		}

		update_post_meta( $attachment_id, '_wp_attachment_metadata', $metadata );

		return true;
	}

	/**
	 * Resize original image and return debug information.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @param int $max_side Maximum side length.
	 *
	 * @return array{ok: bool, debug: array<string, mixed>}
	 */
	public static function resize_original_image_with_debug( int $attachment_id, int $max_side ) : array {
		$debug = array(
			'attachmentId' => $attachment_id,
			'maxSide'      => $max_side,
		);

		$max_side = max( 1, $max_side );

		if ( $attachment_id <= 0 ) {
			$debug['error'] = 'invalid_attachment_id';
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$debug['postMimeType'] = get_post_mime_type( $attachment_id );
		$debug['attachedFile'] = get_attached_file( $attachment_id );

		$absolute_path               = wp_get_original_image_path( $attachment_id );
		$debug['originalImagePath']  = $absolute_path;
		$debug['originalFileExists'] = file_exists( $absolute_path );

		if ( ! $debug['originalFileExists'] ) {
			$debug['error'] = 'original_file_missing';
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$debug['pathExtension']   = strtolower( (string) pathinfo( $absolute_path, PATHINFO_EXTENSION ) );
		$debug['filesizeBefore']  = (int) filesize( $absolute_path );
		$before_size              = @getimagesize( $absolute_path );
		$debug['imageSizeBefore'] = is_array( $before_size ) ? array(
			'width'  => $before_size[0],
			'height' => $before_size[1],
		) : null;

		$metadata = get_post_meta( $attachment_id, '_wp_attachment_metadata', true );

		if ( ! is_array( $metadata ) ) {
			$metadata = maybe_unserialize( $metadata );
		}

		$debug['metadataType'] = is_array( $metadata ) ? 'array' : gettype( $metadata );

		if ( ! is_array( $metadata ) || empty( $metadata['width'] ) || empty( $metadata['height'] ) ) {
			$debug['error'] = 'missing_metadata_dimensions';
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$width        = (int) $before_size[0];
		$height       = (int) $before_size[1];
		$largest_side = max( $width, $height );

		$debug['metadataWidth']  = $width;
		$debug['metadataHeight'] = $height;
		$debug['largestSide']    = $largest_side;

		if ( $largest_side <= $max_side ) {
			$debug['skipped'] = 'already_small_enough';
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		// Determine mime based on original file extension, fallback to post mime.
		$filetype = wp_check_filetype( $absolute_path );
		$mime     = '';

		if ( ! empty( $filetype['type'] ) && is_string( $filetype['type'] ) ) {
			$mime = $filetype['type'];
		}

		if ( '' === $mime ) {
			$mime = (string) $debug['postMimeType'];
		}

		$debug['resolvedMime'] = $mime;

		$editor = wp_get_image_editor( $absolute_path );

		if ( is_wp_error( $editor ) ) {
			$debug['error']   = 'image_editor_error';
			$debug['wpError'] = array(
				'code'    => $editor->get_error_code(),
				'message' => $editor->get_error_message(),
			);
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$debug['editorClass'] = get_class( $editor );

		$scale = $max_side / $largest_side;

		$new_width  = (int) floor( $width * $scale );
		$new_height = (int) floor( $height * $scale );

		$debug['targetWidth']  = $new_width;
		$debug['targetHeight'] = $new_height;

		if ( $new_width <= 0 || $new_height <= 0 ) {
			$debug['error'] = 'invalid_target_dimensions';
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$resize_result = $editor->resize( $new_width, $new_height );

		if ( is_wp_error( $resize_result ) ) {
			$debug['error']   = 'resize_failed';
			$debug['wpError'] = array(
				'code'    => $resize_result->get_error_code(),
				'message' => $resize_result->get_error_message(),
			);
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		remove_all_filters( 'image_editor_output_format' );

		$save_result = $editor->save( $absolute_path, $mime );

		if ( is_wp_error( $save_result ) ) {
			$debug['error']   = 'save_failed';
			$debug['wpError'] = array(
				'code'    => $save_result->get_error_code(),
				'message' => $save_result->get_error_message(),
			);
			return array(
				'ok'    => false,
				'debug' => $debug,
			);
		}

		$debug['saveResult'] = $save_result;
		$debug['samePath']   = isset( $save_result['path'] ) && $save_result['path'] === $absolute_path;

		if ( ! $debug['samePath'] ) {
			$debug['warning'] = 'save_path_differs_from_original';
		}

		$final_size = $editor->get_size();

		if ( is_array( $final_size ) && ! empty( $final_size['width'] ) && ! empty( $final_size['height'] ) ) {
			$metadata['width']  = $final_size['width'];
			$metadata['height'] = $final_size['height'];
		} else {
			$metadata['width']  = $new_width;
			$metadata['height'] = $new_height;
		}

		update_post_meta( $attachment_id, '_wp_attachment_metadata', $metadata );

		$debug['filesizeAfter']  = file_exists( $absolute_path ) ? (int) filesize( $absolute_path ) : null;
		$after_size              = @getimagesize( $absolute_path );
		$debug['imageSizeAfter'] = is_array( $after_size ) ? array(
			'width'  => $after_size[0],
			'height' => $after_size[1],
		) : null;

		return array(
			'ok'    => true,
			'debug' => $debug,
		);
	}

	/**
	 * Get all image files in uploads for a whitelist of extensions.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_all_image_files_in_uploads() : array {
		$uploads = wp_get_upload_dir();

		if ( empty( $uploads['basedir'] ) || ! is_dir( $uploads['basedir'] ) ) {
			return array();
		}

		$allowed  = self::get_allowed_image_extensions();
		$base_dir = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );
		$base_url = trailingslashit( $uploads['baseurl'] );
		$files    = array();

		foreach ( glob( $base_dir . '*', GLOB_ONLYDIR ) as $dir ) {
			if ( ! preg_match( '~/\d{4}$~', $dir ) ) {
				continue;
			}

			$recursive_directory = new RecursiveDirectoryIterator( $dir );
			$iterator            = new RecursiveIteratorIterator( $recursive_directory, RecursiveIteratorIterator::LEAVES_ONLY );

			foreach ( $iterator as $file ) {
				if ( ! $file->isFile() ) {
					continue;
				}

				$path      = wp_normalize_path( $file->getPathname() );
				$extension = strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) );

				if ( ! in_array( $extension, $allowed, true ) ) {
					continue;
				}

				$relative_path = ltrim( str_replace( $base_dir, '', $path ), '/' );

				$files[] = array(
					'relative_path' => $relative_path,
					'absolute_path' => $path,
					'file_size'     => (int) $file->getSize(),
					'modified_at'   => (int) $file->getMTime(),
					'url'           => $base_url . $relative_path,
				);
			}
		}

		return $files;
	}

	/**
	 * Get all registered image paths from Media Library for a whitelist of extensions.
	 *
	 * @return array<int, string>
	 */
	public static function get_all_registered_image_paths() : array {
		global $wpdb;

		$allowed = self::get_allowed_image_extensions();
		$paths   = array();

		// Collect originals from _wp_attached_file.
		$attached_rows = $wpdb->get_results(
			$wpdb->prepare(
				"
				SELECT pm.meta_value
				FROM %i pm
				INNER JOIN %i p ON p.ID = pm.post_id
				WHERE pm.meta_key = '_wp_attached_file' AND p.post_type = 'attachment'
				",
				$wpdb->postmeta,
				$wpdb->posts
			),
			ARRAY_A
		);

		foreach ( $attached_rows as $row ) {
			$file = ltrim( (string) $row['meta_value'], '/' );
			$ext  = strtolower( (string) pathinfo( $file, PATHINFO_EXTENSION ) );
			if ( in_array( $ext, $allowed, true ) ) {
				$paths[ wp_normalize_path( $file ) ] = true;
			}
		}

		// Collect generated sizes from _wp_attachment_metadata.
		$meta_rows = $wpdb->get_results(
			$wpdb->prepare(
				"
				SELECT meta_value
				FROM %i
				WHERE meta_key = '_wp_attachment_metadata'
				",
				$wpdb->postmeta
			),
			ARRAY_A
		);

		foreach ( $meta_rows as $row ) {
			$metadata = maybe_unserialize( $row['meta_value'] );
			if ( ! is_array( $metadata ) ) {
				continue;
			}

			$dir = '';
			if ( ! empty( $metadata['file'] ) && is_string( $metadata['file'] ) ) {
				$dir = dirname( $metadata['file'] );
				$ext = strtolower( (string) pathinfo( $metadata['file'], PATHINFO_EXTENSION ) );
				if ( in_array( $ext, $allowed, true ) ) {
					$paths[ wp_normalize_path( ltrim( $metadata['file'], '/' ) ) ] = true;
				}
			}

			if ( ! empty( $metadata['original_image'] ) && is_string( $metadata['original_image'] ) ) {
				$ext = strtolower( (string) pathinfo( $metadata['original_image'], PATHINFO_EXTENSION ) );
				if ( in_array( $ext, $allowed, true ) ) {
					$file = $metadata['original_image'];
					$full = $dir ? $dir . '/' . $file : $file;
					$paths[ wp_normalize_path( ltrim( $full, '/' ) ) ] = true;
				}
			}

			if ( ! empty( $metadata['sizes'] ) && is_array( $metadata['sizes'] ) ) {
				foreach ( $metadata['sizes'] as $size_data ) {
					if ( empty( $size_data['file'] ) || ! is_string( $size_data['file'] ) ) {
						continue;
					}
					$file = $size_data['file'];
					$ext  = strtolower( (string) pathinfo( $file, PATHINFO_EXTENSION ) );
					if ( ! in_array( $ext, $allowed, true ) ) {
						continue;
					}
					$full = $dir ? $dir . '/' . $file : $file;
					$paths[ wp_normalize_path( ltrim( $full, '/' ) ) ] = true;
				}
			}
		}

		return $paths;
	}

	/**
	 * Get unregistered images in uploads (not present in Media Library originals or sizes).
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public static function get_unregistered_image_files() : array {
		$uploads_files = self::get_all_image_files_in_uploads();
		$registered    = self::get_all_registered_image_paths();
		$unregistered  = array();

		foreach ( $uploads_files as $file ) {
			if ( empty( $file['relative_path'] ) || ! is_string( $file['relative_path'] ) ) {
				continue;
			}

			$relative_path = ltrim( wp_normalize_path( $file['relative_path'] ), '/' );

			if ( isset( $registered[ $relative_path ] ) ) {
				continue;
			}

			$unregistered[] = $file;
		}

		return $unregistered;
	}

	/**
	 * Delete a single image from uploads with safety checks and return a report.
	 *
	 * @param string $absolute_path Absolute path to file.
	 *
	 * @return array{ok: bool, error: string|null}
	 */
	public static function delete_lost_image_file( string $absolute_path ) : array {
		$uploads = wp_get_upload_dir();

		if ( empty( $uploads['basedir'] ) || ! is_dir( $uploads['basedir'] ) ) {
			return array(
				'ok'    => false,
				'error' => 'uploads_unavailable',
			);
		}

		$base_dir = wp_normalize_path( trailingslashit( $uploads['basedir'] ) );
		$real     = realpath( $absolute_path );

		if ( false === $real ) {
			return array(
				'ok'    => false,
				'error' => 'realpath_failed',
			);
		}

		$real = wp_normalize_path( $real );

		if ( ! str_starts_with( $real, $base_dir ) ) {
			return array(
				'ok'    => false,
				'error' => 'outside_uploads',
			);
		}

		$ext = strtolower( (string) pathinfo( $real, PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, self::get_allowed_image_extensions(), true ) ) {
			return array(
				'ok'    => false,
				'error' => 'disallowed_extension',
			);
		}

		if ( ! file_exists( $real ) ) {
			return array(
				'ok'    => false,
				'error' => 'file_missing',
			);
		}

		// Extra guard: ensure file is not currently registered (race condition).
		$relative   = ltrim( str_replace( $base_dir, '', $real ), '/' );
		$registered = self::get_all_registered_image_paths();
		if ( isset( $registered[ $relative ] ) ) {
			return array(
				'ok'    => false,
				'error' => 'now_registered',
			);
		}

		// Use WP core deletion wrapper (respects hooks).
		wp_delete_file( $real );

		$exists = file_exists( $real );

		return array(
			'ok'    => ! $exists,
			'error' => $exists ? 'delete_failed' : null,
		);
	}

	/**
	 * Whitelist of image extensions for lost file detection.
	 *
	 * @return array<int, string>
	 */
	private static function get_allowed_image_extensions() : array {
		return array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg' );
	}
}
