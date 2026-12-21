<?php
if ( ! function_exists( 'the_modifications_add_gravity_forms_disable_css_script' ) ) {
	function the_modifications_add_gravity_forms_disable_css_script( array $js_variables ) : array {
		$js_variables['isGravityFormsDisableCss'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_gravity_forms_disable_css_script' );

if ( ! function_exists( 'the_modifications_gravity_forms_disable_css' ) ) {
	function the_modifications_gravity_forms_disable_css() : bool {
		return true;
	}
}

add_filter( 'gform_disable_css', 'the_modifications_gravity_forms_disable_css' );

if ( ! function_exists( 'the_modifications_gravity_forms_disable_css_variables' ) ) {
	function the_modifications_gravity_forms_disable_css_variables( string $html ) : string {
		return preg_replace( '~<style[^<]+</style>~', '', $html );
	}
}

add_filter( 'gform_form_after_open', 'the_modifications_gravity_forms_disable_css_variables', 9999 );

add_filter(
	'gform_form_post_get_meta',
	static function ( $form ) {
		if ( isset( $form['fields'] ) && is_array( $form['fields'] ) ) {
			foreach ( $form['fields'] as $field ) {
				if ( empty( $field->placeholder ) ) {
					$field->placeholder = ' ';
				}
			}
		}

		return $form;
	}
);
