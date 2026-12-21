<?php
if ( is_admin() ) {
	return;
}

if ( ! function_exists( 'the_modifications_gravity_forms_fix_captcha_empty_label' ) ) {
	function the_modifications_gravity_forms_fix_captcha_empty_label( string $content, object $field ) : string {
		if ( $field->type !== 'captcha' ) {
			return $content;
		}

		return preg_replace( '/<label[^>]*>(.*?)<\/label>/i', '', $content );
	}
}

add_filter( 'gform_field_content', 'the_modifications_gravity_forms_fix_captcha_empty_label', 10, 2 );
