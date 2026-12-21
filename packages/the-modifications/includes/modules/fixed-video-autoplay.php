<?php
if ( ! function_exists( 'the_modifications_fixed_video_autoplay' ) ) {
	function the_modifications_fixed_video_autoplay( string $block_content ) : string {
		if ( str_contains( $block_content, ' autoplay ' ) ) {
			remove_filter( 'render_block_core/cover', 'the_modifications_fixed_video_autoplay' );

			add_action(
				'wp_footer',
				static function () {
					wp_print_inline_script_tag(
						<<<JS
					document.addEventListener( 'DOMContentLoaded', () => {
						document.querySelectorAll( 'video[data-od-added-data-original-autoplay]' ).forEach( ( video ) => {
							const observer = new MutationObserver( ( mutationsList, observer ) => {
								for ( const mutation of mutationsList ) {
					                if ( mutation.type === 'attributes' && mutation.attributeName === 'autoplay') {
					                    if ( video.hasAttribute( 'autoplay' ) ) {
					                        video.play();
					                        observer.disconnect();
					                    }
					                }
					            }
					        });

					        observer.observe( video, { attributes: true, attributeFilter: ['autoplay'] } );
						} );
					} );
					JS,
						array(
							'id'   => 'theme-fix-video-autoplay',
							'type' => 'module',
						)
					);
				}
			);
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/cover', 'the_modifications_fixed_video_autoplay' );
