<?php

/**
 * We're disabling this for all sites, since it was introduced in the core in version 7.
 * @see _block_template_add_skip_link()
**/
return;

if ( ! function_exists( 'the_modification_change_skip_link' ) ) {
	/**
	 * @param WP_Block_Template[] $query_result
	 *
	 * @return array
	 */
	function the_modification_change_skip_link( array $query_result ) : array {
		$link = "\r\n" . '<a class="skip-link screen-reader-text" href="#main-content">' . esc_html__( 'Skip to content', 'theme' ) . '</a>' . "\r\n";
		foreach ( $query_result as $template ) {
			if ( $template && str_contains( $template->content, '<main ' ) ) {
				$template->content = $link . str_replace( '<main ', '<main id="main-content" ', $template->content );
			}
		}

		return $query_result;
	}
}

if ( ! is_admin() && ! the_modifications_is_rest_api_request() ) {
	add_filter( 'get_block_templates', 'the_modification_change_skip_link' );
}

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' );
