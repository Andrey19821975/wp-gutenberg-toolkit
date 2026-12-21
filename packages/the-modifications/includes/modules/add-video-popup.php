<?php

if ( ! function_exists( 'the_modifications_add_video_popup_has_popup' ) ) {
	function the_modifications_add_video_popup_has_popup( $has_video_popup = null ) : bool {
		static $_has_video_popup = false;

		if ( null !== $has_video_popup ) {
			$_has_video_popup = $has_video_popup;
		}

		return $_has_video_popup;
	}
}

if ( ! function_exists( 'the_modifications_add_video_popup_assets' ) ) {
	function the_modifications_add_video_popup_assets() : void {
		if ( the_modifications_add_video_popup_has_popup() ) {
			$video_popup_build_data_path = THE_MODIFICATIONS_PATH . 'build/modules/video-popup.asset.php';
			if ( the_modifications_get_file_system()->is_file( $video_popup_build_data_path ) ) {
				$video_popup_build_data = require $video_popup_build_data_path;

				wp_enqueue_script_module(
					'@the-modifications/video-popup',
					plugins_url( 'build/modules/video-popup.js', THE_MODIFICATIONS_FILE ),
					$video_popup_build_data['dependencies'],
					$video_popup_build_data['version']
				);

				add_filter(
					'script_module_data_@the-modifications/video-popup',
					static function ( array $data ): array {
						$data['providers'] = the_modifications_get_video_providers();
						$data['site']      = home_url();

						return $data;
					}
				);
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_add_video_popup_assets' );

if ( ! function_exists( 'the_modifications_add_video_popup_set_video_interactive' ) ) {
	function the_modifications_add_video_popup_set_video_interactive( WP_HTML_Tag_Processor $block_tags ) : void {
		$block_tags->seek( 'start' );
		while ( $block_tags->next_tag( 'A' ) ) {
			if ( $block_tags->get_attribute( 'data-wp-interactive' ) ) {
				continue;
			}

			$href  = (string) $block_tags->get_attribute( 'href' );
			$video = the_modifications_match_video_provider( $href );

			if ( ! $video ) {
				continue;
			}

			$block_tags->set_attribute( 'target', 'blank' );
			$block_tags->set_attribute( 'rel', 'noopener noreferrer' );
			$block_tags->set_attribute( 'role', 'button' );
			$block_tags->set_attribute( 'aria-label', esc_html__( 'Watch video', 'the-modifications' ) );
			$block_tags->set_attribute( 'aria-haspopup', 'dialog' );
			$block_tags->set_attribute( 'aria-expanded', 'false' );
			$block_tags->set_attribute( 'data-embed-url', $video['embed_url'] );
			$block_tags->add_class( 'is-video-popup' );

			the_modifications_add_video_popup_has_popup( true );
		}
	}
}

if ( ! function_exists( 'the_modifications_add_video_popup' ) ) {
	function the_modifications_add_video_popup( string $block_content ) : string {
		$video_providers    = the_modifications_get_video_providers();
		$has_video_provider = preg_match(
			'/' . implode( '|', array_keys( $video_providers ) ) . '|youtu.be/',
			$block_content
		);

		$block_tags = new WP_HTML_Tag_Processor( $block_content );

		$block_tags->next_token();
		$block_tags->set_bookmark( 'start' );

		if ( $has_video_provider ) {
			the_modifications_add_video_popup_set_video_interactive( $block_tags );
		}

		return $block_tags->get_updated_html();
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block', 'the_modifications_add_video_popup', 100 );
}
