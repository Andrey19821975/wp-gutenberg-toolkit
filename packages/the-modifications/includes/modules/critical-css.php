<?php
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['content-visibility'] ) ) {
	return;
}

if ( ! function_exists( 'the_modifications_critical_css_inline_limit' ) ) {
	function the_modifications_critical_css_inline_limit() : bool {
		return PHP_INT_MAX;
	}
}

add_filter( 'styles_inline_size_limit', 'the_modifications_critical_css_inline_limit', 1000 );

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['critical-css'] ) ) {
	return;
}

if ( ! function_exists( 'the_modifications_critical_css_add_script' ) ) {
	function the_modifications_critical_css_add_script( array $js_variables ) : array {
		$js_variables['isCriticalCssEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_critical_css_add_script' );

if ( ! function_exists( 'the_modification_critical_css_registration_rest_routes' ) ) {
	function the_modification_critical_css_registration_rest_routes() : void {
		register_rest_route(
			'the-modifications/v1',
			'critical-css/(?P<postId>\d+)',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static function ( WP_REST_Request $request ) : WP_REST_Response {
					$post_id = $request->get_param( 'postId' );
					update_post_meta(
						$post_id,
						'_the_modifications_critical_css',
						wp_slash(
							array(
								'critical'  => $request->get_param( 'critical' ),
								'lazy'      => $request->get_param( 'lazy' ),
								'lazyMedia' => $request->get_param( 'lazyMedia' ),
								'handles'   => $request->get_param( 'handles' ),
							)
						)
					);

					$css = get_post_meta(
						$post_id,
						'_the_modifications_critical_css',
						true
					);

					$upload_dir = wp_upload_dir();
					$path       = $upload_dir['basedir'] . '/the-modifications/critical-css/' . $post_id . '.css';

					wp_mkdir_p( $upload_dir['basedir'] . '/the-modifications/critical-css/' );
					the_modifications_get_file_system()->put_contents( $path, $css['lazy'] );

					if ( ! empty( $css['lazyMedia'] ) ) {
						foreach ( $css['lazyMedia'] as $media => $rules ) {
							$name = sanitize_file_name( $post_id . '-' . $media );
							$path = $upload_dir['basedir'] . '/the-modifications/critical-css/' . $name . '.css';

							the_modifications_get_file_system()->put_contents( $path, $rules );
						}
					}

					return new WP_REST_Response( array( 'message' => 'Saved.' ) );
				},
				'permission_callback' => static function ( WP_REST_Request $request ) : string {
					return current_user_can( 'edit_post', $request->get_param( 'postId' ) );
				},
				'args'                => array(
					'critical'  => array(
						'type'     => 'string',
						'required' => true,
					),
					'lazy'      => array(
						'type'     => 'string',
						'required' => true,
					),
					'lazyMedia' => array(
						'type'     => 'object',
						'required' => true,
					),
					'handles'   => array(
						'type'     => 'array',
						'required' => true,
					),
				),
			)
		);

		register_rest_route(
			'the-modifications/v1',
			'public-posts',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => static function () : WP_REST_Response {
					$excluded   = array( 'attachment' );
					$post_types = get_post_types(
						array(
							'public' => true,
						)
					);

					$posts_query = new WP_Query(
						array(
							'post_type'      => array_diff( $post_types, $excluded ),
							'post_status'    => 'publish',
							'posts_per_page' => -1,
							'no_found_rows'  => true,
							'post__not_in'   => array( get_option( 'page_for_posts', 0 ) ),
						)
					);

					$posts = array();
					foreach ( $posts_query->posts as $post_object ) {
						$posts[ $post_object->ID ] = array(
							'id'        => $post_object->ID,
							'title'     => $post_object->post_title,
							'type'      => $post_object->post_type,
							'permalink' => get_permalink( $post_object ),
						);
					}

					return new WP_REST_Response(
						array(
							'success' => true,
							'data'    => $posts,
							'total'   => count( $posts ),
						)
					);
				},
				'permission_callback' => static function () : bool {
					return current_user_can( 'manage_options' );
				},
			)
		);
	}
}

add_action( 'rest_api_init', 'the_modification_critical_css_registration_rest_routes' );

if ( ! function_exists( 'the_modification_critical_css_the_styles' ) ) {
	function the_modification_critical_css_the_styles() : void {
		if ( ! is_singular() ) {
			return;
		}

		$post_id = get_the_ID();
		$css     = get_post_meta( $post_id, '_the_modifications_critical_css', true );
		if ( $css ) {
			$upload_dir = wp_upload_dir();

			wp_mkdir_p( $upload_dir['basedir'] . '/the-modifications/critical-css/' );

			$path = $upload_dir['basedir'] . '/the-modifications/critical-css/' . $post_id . '.css';
			$url  = $upload_dir['baseurl'] . '/the-modifications/critical-css/' . $post_id . '.css';
			if ( ! the_modifications_get_file_system()->exists( $path ) ) {
				the_modifications_get_file_system()->put_contents( $path, $css['lazy'] );
			}

			wp_register_style( 'the-modifications-critical-css', false, array(), '1' );
			wp_add_inline_style( 'the-modifications-critical-css', $css['critical'] );
			wp_enqueue_style( 'the-modifications-critical-css' );
			wp_enqueue_style( 'the-modifications-critical-lazy', $url, array(), filesize( $path ) );

			if ( ! empty( $css['lazyMedia'] ) ) {
				foreach ( $css['lazyMedia'] as $media => $rules ) {
					$name = sanitize_file_name( $post_id . '-' . $media );
					$path = $upload_dir['basedir'] . '/the-modifications/critical-css/' . $name . '.css';
					$url  = $upload_dir['baseurl'] . '/the-modifications/critical-css/' . $name . '.css';

					if ( ! the_modifications_get_file_system()->exists( $path ) ) {
						the_modifications_get_file_system()->put_contents( $path, $rules );
					}

					wp_enqueue_style(
						'the-modifications-critical-' . $name,
						$url,
						array(),
						filesize( $path ),
						$media
					);
				}
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_critical_css_the_styles' );

if ( ! function_exists( 'the_modification_critical_css_lazy_styles' ) ) {
	function the_modification_critical_css_lazy_styles( string $tag, string $handle ) : string {
		static $handles = null;

		if ( str_starts_with( $handle, 'the-modifications-critical-' ) ) {
			if ( null === $handles ) {
				$post_id = get_the_ID();
				$css     = get_post_meta( $post_id, '_the_modifications_critical_css', true );
				$handles = array(
					'the-modifications-critical-lazy' => true,
				);

				if ( ! empty( $css['lazyMedia'] ) ) {
					foreach ( $css['lazyMedia'] as $media => $rules ) {
						$name = sanitize_file_name( $post_id . '-' . $media );
						$handles[ 'the-modifications-critical-' . $name ] = true;
					}
				}
			}

			if ( isset( $handles[ $handle ] ) ) {
				$html = new WP_HTML_Tag_Processor( $tag );
				$html->next_tag( 'LINK' );
				$html->set_attribute( 'onload', "this.media='" . $html->get_attribute( 'media' ) . "'" );
				$html->set_attribute( 'media', 'print' );

				$noscript = new WP_HTML_Tag_Processor( $tag );
				$noscript->next_tag( 'LINK' );
				$noscript->remove_attribute( 'id' );

				return sprintf(
					'%s<noscript>%s</noscript>',
					$html->get_updated_html(),
					$noscript->get_updated_html()
				);
			}
		}

		return $tag;
	}
}

add_filter( 'style_loader_tag', 'the_modification_critical_css_lazy_styles', 10, 2 );

if ( ! function_exists( 'the_modification_critical_css_dequeue_styles' ) ) {
	function the_modification_critical_css_dequeue_styles() : void {
		if ( ! is_singular() ) {
			return;
		}

		$css = get_post_meta( get_the_ID(), '_the_modifications_critical_css', true );
		if ( $css ) {
			foreach ( $css['handles'] as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	}
}

add_action( 'wp_print_styles', 'the_modification_critical_css_dequeue_styles' );

if ( ! function_exists( 'the_modification_critical_css_preload' ) ) {
	function the_modification_critical_css_preload(): void {
		if ( $_SERVER['REQUEST_METHOD'] !== 'GET' || ! is_singular() ) {
			return;
		}

		$post_id = get_the_ID();
		$css     = get_post_meta( $post_id, '_the_modifications_critical_css', true );
		if ( $css ) {
			$upload_dir = wp_upload_dir();
			$path       = $upload_dir['basedir'] . '/the-modifications/critical-css/' . $post_id . '.css';
			$url        = $upload_dir['baseurl'] . '/the-modifications/critical-css/' . $post_id . '.css';
			if ( ! the_modifications_get_file_system()->exists( $path ) ) {
				wp_mkdir_p( $upload_dir['basedir'] . '/the-modifications/critical-css/' );
				the_modifications_get_file_system()->put_contents( $path, $css['lazy'] );
			}

			header(
				sprintf(
					'Link: <%s>; rel=preload; as=style;',
					sanitize_url( add_query_arg( 'ver', filesize( $path ), $url ) )
				),
				false
			);
		}
	}
}

add_action( 'send_headers', 'the_modification_critical_css_preload', 11 );
