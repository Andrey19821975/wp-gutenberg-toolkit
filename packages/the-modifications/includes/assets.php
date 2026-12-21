<?php
if ( ! function_exists( 'the_modifications_enqueue_admin_assets' ) ) {
	function the_modifications_enqueue_admin_assets() : void {
		if ( ! is_admin() ) {
			return;
		}

		$build_data = require THE_MODIFICATIONS_PATH . 'build/scripts/index.asset.php';
		$handle     = 'the-modifications-index';
		wp_enqueue_script(
			$handle,
			plugins_url( 'build/scripts/index.js', THE_MODIFICATIONS_FILE ),
			$build_data['dependencies'],
			$build_data['version'],
			array(
				'in_footer' => false,
			)
		);

		$js_variables = apply_filters( 'the_modifications_js_variables', array( 'isLocal' => 'local' === wp_get_environment_type() ) );
		wp_add_inline_script(
			$handle,
			'var theModifications = ' . wp_json_encode( $js_variables ),
			'before'
		);
	}
}

add_action( 'enqueue_block_assets', 'the_modifications_enqueue_admin_assets' );
