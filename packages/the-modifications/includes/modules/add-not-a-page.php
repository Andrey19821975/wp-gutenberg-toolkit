<?php

if ( ! function_exists( 'the_modifications_add_not_a_page_is_enabled' ) ) {
	function the_modifications_add_not_a_page_is_enabled( int $post_id ) : bool {
		return filter_var( get_post_meta( $post_id, '_tm_nap_enabled', true ), FILTER_VALIDATE_BOOLEAN );
	}
}

if ( ! function_exists( 'the_modifications_add_not_a_page_get_url' ) ) {
	function the_modifications_add_not_a_page_get_url( WP_Post $post ) : string|bool {
		if ( ! the_modifications_add_not_a_page_is_enabled( $post->ID ) ) {
			return false;
		}

		$type = get_post_meta( $post->ID, '_tm_nap_type', true );
		if ( 'first_child' === $type ) {
			$children = get_pages(
				array(
					'child_of'    => $post->ID,
					'sort_column' => 'menu_order',
				)
			);
			if ( ! empty( $children ) ) {
				return get_permalink( $children[0]->ID );
			}
		} elseif ( 'url' === $type ) {
			$url = get_post_meta( $post->ID, '_tm_nap_url', true );
			if ( $url ) {
				return $url;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'the_modifications_add_not_a_page_register_meta' ) ) {
	function the_modifications_add_not_a_page_register_meta() : void {
		register_post_meta(
			'page',
			'_tm_nap_enabled',
			array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'boolean',
				'default'           => false,
				'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);

		register_post_meta(
			'page',
			'_tm_nap_type',
			array(
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
						'enum' => array( '', 'first_child', 'url' ),
					),
				),
				'single'            => true,
				'type'              => 'string',
				'default'           => '',
				'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		register_post_meta(
			'page',
			'_tm_nap_url',
			array(
				'show_in_rest'      => true,
				'single'            => true,
				'type'              => 'string',
				'default'           => '',
				'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				'sanitize_callback' => 'esc_url_raw',
			)
		);
	}
}

add_action( 'init', 'the_modifications_add_not_a_page_register_meta' );

if ( ! function_exists( 'the_modifications_add_not_a_page_enqueue_assets' ) ) {
	function the_modifications_add_not_a_page_enqueue_assets() : void {
		$screen = get_current_screen();
		if ( ! $screen || 'page' !== $screen->post_type ) {
			return;
		}

		$build_data_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/add-not-a-page.asset.php';

		if ( ! the_modifications_get_file_system()->is_file( $build_data_file_path ) ) {
			return;
		}

		$build_data = include $build_data_file_path;

		wp_enqueue_script(
			'the-modifications-add-not-a-page',
			plugins_url( 'build/scripts/add-not-a-page.js', THE_MODIFICATIONS_FILE ),
			$build_data['dependencies'],
			$build_data['version'],
			true
		);

		$css_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/add-not-a-page.css';
		if ( the_modifications_get_file_system()->is_file( $css_file_path ) ) {
			wp_enqueue_style(
				'the-modifications-add-not-a-page',
				plugins_url( 'build/scripts/add-not-a-page.css', THE_MODIFICATIONS_FILE ),
				array(),
				$build_data['version']
			);
		}
	}
}

add_action( 'enqueue_block_editor_assets', 'the_modifications_add_not_a_page_enqueue_assets' );

if ( ! function_exists( 'the_modifications_add_not_a_page_redirect' ) ) {
	function the_modifications_add_not_a_page_redirect() : void {
		if ( ! is_page() ) {
			return;
		}

		global $post;

		$url = the_modifications_add_not_a_page_get_url( $post );
		if ( $url ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
}

add_action( 'template_redirect', 'the_modifications_add_not_a_page_redirect' );

if ( ! function_exists( 'the_modifications_add_not_a_page_display_post_state' ) ) {
	function the_modifications_add_not_a_page_display_post_state( array $states, WP_Post $post ) : array {
		if ( the_modifications_add_not_a_page_is_enabled( $post->ID ) ) {
			$states[] = __( 'Not a Page', 'the-modifications' );
		}

		return $states;
	}
}

add_filter( 'display_post_states', 'the_modifications_add_not_a_page_display_post_state', 10, 2 );

if ( ! function_exists( 'the_modifications_add_not_a_page_change_page_link' ) ) {
	function the_modifications_add_not_a_page_change_page_link( string $link, int $post_id ) : string {
		$url = the_modifications_add_not_a_page_get_url( get_post( $post_id ) );
		if ( $url ) {
			return $url;
		}

		return $link;
	}
}

add_filter( 'page_link', 'the_modifications_add_not_a_page_change_page_link', 10, 2 );

if ( ! function_exists( 'the_modifications_remove_url_from_menu_links' ) ) {
	function the_modifications_remove_url_from_menu_links( string $block_content, array $parsed_block ) : string {
		$attributes = $parsed_block['attrs'];
		if ( ! empty( $attributes['id'] ) ) {
			$is_not_a_page = the_modifications_add_not_a_page_is_enabled( $attributes['id'] );
			if ( $is_not_a_page ) {
				$tags = new WP_HTML_Tag_Processor( $block_content );
				$tags->next_tag('A');
				$tags->remove_attribute('href');

				return $tags->get_updated_html();
			}
		}

		return $block_content;
	}
}

// We perform it early so that other filters receive the link without the URL
add_filter( 'render_block_core/navigation-link', 'the_modifications_remove_url_from_menu_links', 5, 2 );
add_filter( 'render_block_core/navigation-submenu', 'the_modifications_remove_url_from_menu_links', 5, 2 );

