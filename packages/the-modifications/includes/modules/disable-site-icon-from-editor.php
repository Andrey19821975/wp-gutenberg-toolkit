<?php
if ( ! function_exists( 'the_modifications_remove_site_icon_from_editor' ) ) {
	function the_modifications_remove_site_icon_from_editor( WP_REST_Response $response, WP_REST_Request $request ) : WP_REST_Response {
		$referrer = $request->get_header( 'Referer' );
		if ( $referrer && ( str_contains( $referrer, 'wp-admin/post.php' ) || str_contains( $referrer, 'wp-admin/site-editor.php' ) ) ) {
			$response_data = $response->get_data();
			if ( ! empty( $response_data['site_icon_url'] ) ) {
				$response_data['site_icon_url'] = '';
				$response->set_data( $response_data );
			}
		}

		return $response;
	}
}

add_filter( 'rest_index', 'the_modifications_remove_site_icon_from_editor', 10, 2 );
