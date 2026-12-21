<?php
if ( is_admin() ) {
	return;
}

if ( ! function_exists( 'the_modifications_gravity_forms_fix_conditional_logic_fouc' ) ) {
	function the_modifications_gravity_forms_fix_conditional_logic_fouc( string $form_string, int $form_id ) : string {
		$form = GFAPI::get_form( $form_id );
		if ( ! $form || !  GFFormDisplay::has_conditional_logic( $form ) ) {
			return $form_string;
		}

		the_modifications_gravity_forms_fix_conditional_logic_fouc_css();

		return $form_string . the_modifications_gravity_forms_fix_conditional_logic_fouc_js( $form_id );
	}
}

add_filter( 'gform_post_render_script', 'the_modifications_gravity_forms_fix_conditional_logic_fouc', 10, 2 );

if ( ! function_exists( 'the_modifications_gravity_forms_fix_conditional_logic_fouc_set_class' ) ) {
	function the_modifications_gravity_forms_fix_conditional_logic_fouc_set_class( string $form_string, array $form ) : string {
		if ( ! GFFormDisplay::has_conditional_logic( $form ) ) {
			return $form_string;
		}

		return str_replace(
			' gform_wrapper',
			' gform_wrapper gf-cl-pending',
			$form_string
		);
	}
}

add_filter( 'gform_get_form_filter', 'the_modifications_gravity_forms_fix_conditional_logic_fouc_set_class', 10, 2 );

if ( ! function_exists( 'the_modifications_gravity_forms_fix_conditional_logic_fouc_css' ) ) {
	function the_modifications_gravity_forms_fix_conditional_logic_fouc_css() : void {
		$handle = 'the-modifications-fix-conditional-logic-fouc';
		if ( wp_style_is( $handle, 'registered' ) ) {
			return;
		}

		$css = <<<'CSS'
			.gf-cl-pending {
				display: block !important;
				height: var(--wp--custom--form--initial-height, 400px);
			    position: relative;
			}

			.gf-cl-pending > * {
				visibility: hidden;
			}

			.gform_wrapper.gf-cl-pending::after {
				content: "";
				position: absolute;
				top: 40px;
				left: 50%;
				transform: translateX(-50%);
				width: 24px;
				height: 24px;
				border: 2px solid #e0e0e0;
				border-top-color: currentColor;
				border-radius: 50%;
				animation: gf-spin 0.6s linear infinite;
			}

			@keyframes gf-spin {
				to { transform: translateX(-50%) rotate(360deg); }
			}
			CSS;

		wp_register_style( $handle, false, array(), 1 );
		wp_add_inline_style( $handle, $css );
		wp_enqueue_style( $handle );
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_fix_conditional_logic_fouc_js' ) ) {
	function the_modifications_gravity_forms_fix_conditional_logic_fouc_js( int $form_id ) : string {
		return <<<JS
			( function ( $ ) {
				let fid = '$form_id', done = false, el;
				function getForm() {
					if ( ! el ) {
						el = document.getElementById( 'gform_wrapper_' + fid )
					}
					return el;
				}
				function reveal() {
					if ( getForm() ) {
						getForm().classList.remove( 'gf-cl-pending' );
					}
				}
				function fixChosen() {
					$( '.chosen-container-multi:visible', getForm() ).each( function () {
						const i = $( this ).find( '.chosen-search-input' );
						if ( i.hasClass( 'default' ) && i.val() === '' ) {
							$( '#' + this.id.replace( '_chosen', '' ) ).trigger(
								'chosen:updated'
							);
						}
					} );
				}
				function run() {
					if ( done ) {
						return;
					}
					done = true;
					reveal();
				}
				$( document ).on(
					'gform_post_conditional_logic',
					function ( e, formId, fields, isInit ) {
						if ( formId === fid ) {
							fixChosen();
							if ( isInit ) {
								setTimeout( run, 50 );
							}
						}
					}
				);
				$( document ).ready( function () {
					setTimeout( run, 3000 );
				} );
			} )( jQuery );
			JS;
	}
}
