<?php
if ( is_admin() ) {
	return;
}

/**
 * Interactivity API breaks with HTML attributes like onkeydown
 * To do this, we replace them with data-on-replaced-*
 * And later we restore them using JS.
 */
if ( ! function_exists( 'the_modifications_gravity_forms_fix_on_attr_for_interactivity' ) ) {
	function the_modifications_gravity_forms_fix_on_attr_for_interactivity( $html ) : string {
		$html              = new WP_HTML_Tag_Processor( $html );
		$has_on_attributes = false;

		while ( $html->next_tag( 'FORM' ) ) {
			while ( $html->next_tag( 'INPUT' ) ) {
				$on_attrs = $html->get_attribute_names_with_prefix( 'on' );
				if ( $on_attrs ) {
					foreach ( $on_attrs as $on_attr ) {
						$on_value = $html->get_attribute( $on_attr );
						if ( $on_value ) {
							$html->remove_attribute( $on_attr );
							$html->set_attribute( 'data-on-replaced-' . $on_attr, $on_value );
							$html->set_attribute( 'data-on-replaced', '' );
							$has_on_attributes = true;
						}
					}
				}
			}
		}

		if ( $has_on_attributes && ! wp_script_is( 'on-replaced' ) ) {
			wp_register_script( 'on-replaced', '', array(), 1, true );
			wp_enqueue_script( 'on-replaced' );
			wp_add_inline_script(
				'on-replaced',
				<<<'JS'
					document.addEventListener( 'DOMContentLoaded', function () {
						setTimeout( () => {
							document.querySelectorAll( '[data-on-replaced]' ).forEach( replaced );

							function replaced( element ) {
								element.getAttributeNames().forEach( ( attribute ) => {
									if ( attribute.startsWith( 'data-on-replaced' ) ) {
										const onValue = element.getAttribute( attribute );
										if ( onValue ) {
											const onName = attribute.replace( 'data-on-replaced-', '' );
											element.setAttribute( onName, onValue );
										}
										element.removeAttribute( attribute );
									}
								} );
							}

							const observer = new MutationObserver( ( mutationsList ) => {
								for ( const mutation of mutationsList ) {
									if ( mutation.type === 'childList' ) {
										mutation.addedNodes.forEach( ( node ) => {
											if ( node.nodeType === Node.ELEMENT_NODE ) {
												if ( node.hasAttribute( 'data-on-replaced' ) ) {
													replaced( node );
												}

												node.querySelectorAll(
													'[data-on-replaced]'
												).forEach( ( element ) => {
													replaced( element );
												} );
											}
										} );
									}
								}
							} );

							observer.observe( document.body, {
								childList: true,
								subtree: true
							} );
						}, 1000 );
					} );
				JS
			);
		}

		return $html->get_updated_html();
	}
}

add_filter( 'gform_get_form_filter', 'the_modifications_gravity_forms_fix_on_attr_for_interactivity' );
