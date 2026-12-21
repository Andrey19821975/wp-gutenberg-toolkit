<?php
if ( ! function_exists( 'the_modifications_add_admin_bar_toggle' ) ) {
	function the_modifications_add_admin_bar_toggle() : void {
		/**
		 * @var WP_Admin_Bar $wp_admin_bar
		 */
		global $wp_admin_bar;

		if ( is_admin_bar_showing() && ! is_admin() ) {
			$wp_admin_bar->add_node(
				array(
					'id'    => 'toggle',
					'title' => '<button type="button" role="button" class="ab-item"><span class="ab-icon"></span></button>',
					'theme' => false,
					'meta'  => array(
						'title' => esc_html__( 'Toggle', 'theme' ),
					),
				)
			);
		}
	}
}

add_action( 'admin_bar_menu', 'the_modifications_add_admin_bar_toggle' );

if ( ! function_exists( 'the_modifications_add_admin_bar_toggle_script' ) ) {
	function the_modifications_add_admin_bar_toggle_script() : void {
		wp_add_inline_script(
			'admin-bar',
			/** @lang JavaScript */ <<<'JS'
				/* global jQuery */
				( function () {
					function init() {
						const wpBar = document.querySelector( '#wpadminbar' );

						if ( ! wpBar ) {
							return;
						}

						const qmBar = wpBar.querySelector( '#wp-admin-bar-query-monitor' );
						const button = wpBar.querySelector( '#wp-admin-bar-toggle' );

						function toggle( open ) {
							if ( typeof open === 'boolean' ) {
								wpBar.classList.toggle( 'close', open );
							} else {
								wpBar.classList.toggle( 'close' );
							}
						}

						function qmLoad() {
							setTimeout( () => {
								if (
									qmBar.querySelector( '#wp-admin-bar-query-monitor-db_queries' )
								) {
									if ( ! qmBar.classList.contains( 'qm-all-clear' ) ) {
										toggle( true );
									}
								} else {
									qmLoad();
								}
							}, 500 );
						}

						wpBar.classList.add( 'init', 'close' );

						if ( button ) {
							button.addEventListener( 'click', toggle );
						}

						if ( qmBar && typeof jQuery !== 'undefined' ) {
							qmLoad();

							jQuery( document ).on( 'ajaxSuccess', function ( event, response ) {
								const errors = response.getResponseHeader(
									'X-QM-php_errors-error-count'
								);
								if ( errors ) {
									toggle( true );
								}
							} );
						}
					}

					// The admin bar can be printed after this script (for example when an optimisation plugin moves it to the footer),
					// so wait for the document if the bar is not there yet.
					if ( document.querySelector( '#wpadminbar' ) ) {
						init();
					} else {
						document.addEventListener( 'DOMContentLoaded', init );
					}
				} )();
			JS
		);
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_add_admin_bar_toggle_script' );

if ( ! function_exists( 'the_modifications_add_admin_bar_toggle_style' ) ) {
	function the_modifications_add_admin_bar_toggle_style() : void {
		/** @noinspection CssUnusedSymbol, RedundantSuppression */
		wp_add_inline_style(
			'admin-bar',
			/** @lang CSS */ <<<'CSS'
				#wpadminbar:not(.init) {
					opacity:0;
				}

				#wpadminbar #wp-admin-bar-toggle button {
					background: transparent;
					border: 0;
					outline: 0;
					cursor: pointer;
				}

				#wpadminbar #wp-admin-bar-toggle > .ab-item .ab-icon:before {
					content: "\f333";
					top: 2px;
				}

				#wpadminbar.close {
					opacity: 0.1;
					width: 46px;
					min-width: 0;
					overflow: hidden;
				}

				#wpadminbar.close:hover {
					opacity: 0.7;
				}

				@media all and (max-width: 782px) {
					#wpadminbar {
						display: none !important;
					}
				}
			CSS
		);
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_add_admin_bar_toggle_style' );

if ( ! function_exists( 'the_modifications_add_admin_bar_toggle_remove_bump' ) ) {
	function the_modifications_add_admin_bar_toggle_remove_bump() : void {
		add_theme_support( 'admin-bar', array( 'callback' => '__return_false' ) );
	}
}

add_action( 'after_setup_theme', 'the_modifications_add_admin_bar_toggle_remove_bump' );
