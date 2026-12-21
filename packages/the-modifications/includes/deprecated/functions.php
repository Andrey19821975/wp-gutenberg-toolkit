<?php
if ( ! function_exists( 'the_modifications_replace_full_size' ) ) {
	/**
	 * @deprecated 1.2.0 Instead, use the Modern Image Formats plugin.
	 */
	function the_modifications_replace_full_size( string $block_content, string $new_type, string $from_type ) : string {
		$block_tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $block_tags->next_tag( array( 'tag_name' => 'img' ) ) ) {
			$data_key = 'data-tm-' . $from_type . '-to-' . $new_type;
			if ( $block_tags->get_attribute( $data_key ) ) {
				continue;
			}
			$block_tags->set_attribute( $data_key, 'done' );

			$current_url = $block_tags->get_attribute( 'src' );
			$pattern     = 'jpeg' === $from_type ? '/\.jpe?g$/' : '/\.png$/';

			if ( str_starts_with( $current_url, WP_CONTENT_URL ) && preg_match( $pattern, $current_url ) ) {
				$new_url      = preg_replace( $pattern, '.' . $new_type, $current_url );
				$new_file     = str_replace( WP_CONTENT_URL, WP_CONTENT_DIR, $new_url );
				$current_path = str_replace( WP_CONTENT_URL, WP_CONTENT_DIR, $current_url );

				if ( the_modifications_get_file_system()->is_file( $new_file ) ) {
					$block_tags->set_attribute( 'src', $new_url );
				} else {
					/** @var WP_Image_Editor_GD|WP_Error $editor */
					$editor = wp_get_image_editor( $current_path );
					$errors = new WP_Error();
					if ( ! is_wp_error( $editor ) ) {
						$new_metadata = $editor->save( $current_path, 'image/' . $new_type );
						if ( is_wp_error( $new_metadata ) ) {
							$errors->merge_from( $new_metadata );
						}
					} else {
						$errors->merge_from( $editor );
					}

					if ( 'production' !== wp_get_environment_type() && $errors->has_errors() ) {
						/** @noinspection ForgottenDebugOutputInspection */
						// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_dump
						var_dump( $errors );
					} else {
						$block_tags->set_attribute( 'src', $new_url );
					}
				}
			}
		}

		return $block_tags->get_updated_html();
	}
}

if ( ! function_exists( 'the_modifications_set_format' ) ) {
	/**
	 * @deprecated 1.2.0 Instead, use the Modern Image Formats plugin.
	 */
	function the_modifications_set_format( string $from, string $to, array $formats ) : array {
		$formats[ $from ] = $to;

		return $formats;
	}
}
