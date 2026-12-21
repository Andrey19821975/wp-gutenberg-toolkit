<?php
if ( ! function_exists( 'the_modifications_allow_incorrect_ssl_in_local_env' ) ) {
	function the_modifications_allow_incorrect_ssl_in_local_env( array $args ) : array {
		if ( 'local' === wp_get_environment_type() ) {
			$args['sslverify'] = false;
		}

		return $args;
	}
}

add_filter( 'http_request_args', 'the_modifications_allow_incorrect_ssl_in_local_env' );

if ( ! function_exists( 'the_modifications_images_allow_download_avif' ) ) {
	// I think that WP will soon add them to the allowed ones and this filter will need to be removed.
	function the_modifications_images_allow_download_avif( array $allowed_extensions ) : array {
		if ( ! in_array( 'avif', $allowed_extensions, true ) ) {
			$allowed_extensions[] = 'avif';
		}

		return $allowed_extensions;
	}
}

add_filter( 'image_sideload_extensions', 'the_modifications_images_allow_download_avif' );

if ( ! function_exists( 'the_modifications_get_theme_image_id_from_guid' ) ) {
	function the_modifications_get_theme_image_id_from_guid( $post_id, $url ) {
		global $wpdb;

		if ( ! $post_id && str_contains( $url, get_stylesheet_directory_uri() ) ) {
			/** @noinspection SqlNoDataSourceInspection */
			$post_id = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT ID FROM $wpdb->posts WHERE post_type='attachment' AND guid = %s",
					$url
				)
			);
		}

		return $post_id;
	}
}

add_filter( 'attachment_url_to_postid', 'the_modifications_get_theme_image_id_from_guid', 10, 2 );

if ( ! function_exists( 'the_modifications_enqueue_avif_script' ) ) {
	function the_modifications_enqueue_avif_script() : void {
		$avif_handle = 'the-modifications-avif';

		wp_register_script( $avif_handle, false, array(), 1, array( 'in_footer' => true ) );

		$path = wp_parse_url( plugins_url( 'includes/avif-service-worker.php', THE_MODIFICATIONS_FILE ), PHP_URL_PATH );
		wp_add_inline_script(
			$avif_handle,
			'const avifServerWorker=\'' . esc_js( $path ) . '\';'
		);

		wp_add_inline_script(
			$avif_handle,
			<<<JS
				if ( 'serviceWorker' in navigator ) {
					window.addEventListener( 'load', () => {
						function checkAvifSupport() {
							return new Promise( ( resolve ) => {
								const img = new Image();
								img.src = 'data:image/avif;base64,AAAAIGZ0eXBhdmlmAAAAAGF2aWZtaWYxbWlhZk1BMUIAAADybWV0YQAAAAAAAAAoaGRscgAAAAAAAAAAcGljdAAAAAAAAAAAAAAAAGxpYmF2aWYAAAAADnBpdG0AAAAAAAEAAAAeaWxvYwAAAABEAAABAAEAAAABAAABGgAAAB0AAAAoaWluZgAAAAAAAQAAABppbmZlAgAAAAABAABhdjAxQ29sb3IAAAAAamlwcnAAAABLaXBjbwAAABRpc3BlAAAAAAAAAAIAAAACAAAAEHBpeGkAAAAAAwgICAAAAAxhdjFDgQ0MAAAAABNjb2xybmNseAACAAIAAYAAAAAXaXBtYQAAAAAAAAABAAEEAQKDBAAAACVtZGF0EgAKCBgANogQEAwgMg8f8D///8WfhwB8+ErKgA%3D%3D';
								img.onload = () => resolve( true );
								img.onerror = () => resolve( false );
							} );
						}

						checkAvifSupport().then( isSupported => {
							if ( !isSupported ) {
								navigator
									.serviceWorker
									.register( avifServerWorker, { scope: '/' } )
									.then( ( registration ) => {
										if ( !registration.active ) {
											location.reload();
										}
									} );

								document.querySelectorAll( 'img[src$=".avif"][width][height]' ).forEach( ( img ) => {
									if ( !img.style.width ) {
										img.style.width = img.getAttribute( 'width' ) + 'px';
									}
									if ( !img.style.height ) {
										img.style.height = img.getAttribute( 'height' ) + 'px';
									}
									if ( !img.style.objectFit ) {
										img.style.objectFit = 'cover';
									}
								} );
							}
						} );
					} );
				}
			JS
		);
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_enqueue_avif_script', 9 );


if ( ! function_exists( 'the_modifications_disable_image_for_iframe' ) ) {
	function the_modifications_disable_image_for_iframe() : void {
		if ( ! THE_MODIFICATIONS_IS_IFRAME ) {
			return;
		}

		add_filter(
			'render_block',
			static function ( $block_content ) {
				if ( str_contains( $block_content, '<img' ) || str_contains( $block_content, '<video' ) ) {
					$tags = new WP_HTML_Tag_Processor( $block_content );

					$tags->next_token();

					$seek = $tags->set_bookmark( 'start' );
					if ( ! $seek ) {
						return $block_content;
					}

					while ( $tags->next_tag( 'IMG' ) ) {
						$tags->set_attribute( 'src', '' );
					}

					$tags->seek( 'start' );

					while ( $tags->next_tag( 'VIDEO' ) ) {
						$tags->remove_attribute( 'autoplay' );
						$tags->remove_attribute( 'loop' );
						$tags->set_attribute( 'muted', 'true' );
						$tags->set_attribute( 'preload', 'none' );
						$tags->set_attribute( 'src', 'data:video/webm;base64,GkXfo0AgQoaBAUL3gQFC8oEEQvOBCEKCQAR3ZWJtQoeBAkKFgQIYU4BnQI0VSalmQCgq17FAAw9CQE2AQAZ3aGFtbXlXQUAGd2hhbW15RIlACECPQAAAAAAAFlSua0AxrkAu14EBY8WBAZyBACK1nEADdW5khkAFVl9WUDglhohAA1ZQOIOBAeBABrCBCLqBCB9DtnVAIueBAKNAHIEAAIAwAQCdASoIAAgAAUAmJaQAA3AA/vz0AAA=' );
					}

					return str_replace(
						array( 'background-image:', 'src=""' ),
						array( 'background-image-disabled:', 'src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"' ),
						$tags->get_updated_html()
					);
				}

				return $block_content;
			}
		);
	}
}

add_action( 'template_redirect', 'the_modifications_disable_image_for_iframe' );
