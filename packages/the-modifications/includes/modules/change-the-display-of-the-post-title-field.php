<?php
if ( ! function_exists( 'the_modifications_add_change_post_title_script' ) ) {
	function the_modifications_add_change_post_title_script( array $js_variables ) : array {
		$js_variables['isChangePostTitle'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_change_post_title_script' );
