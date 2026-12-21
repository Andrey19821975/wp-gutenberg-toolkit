<?php
if ( ! function_exists( 'the_modifications_gravity_forms_disabled_confirmation_anchor' ) ) {
	function the_modifications_gravity_forms_disabled_confirmation_anchor() : false {
		return false;
	}
}

add_filter( 'gform_confirmation_anchor', 'the_modifications_gravity_forms_disabled_confirmation_anchor' );
