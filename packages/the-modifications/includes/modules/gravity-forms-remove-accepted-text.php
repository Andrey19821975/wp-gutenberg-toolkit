<?php
if ( ! function_exists( 'the_modifications_gravity_forms_remove_accepted_text' ) ) {
	function the_modifications_gravity_forms_remove_accepted_text( $field_content, $field ) {
		if ( 'fileupload' === $field->type && $field->allowedExtensions ) {
			$field_content = str_replace( 'Accepted file types: ', '', $field_content );
		}

		return $field_content;
	}
}

add_filter( 'gform_field_content', 'the_modifications_gravity_forms_remove_accepted_text', 10, 2 );
