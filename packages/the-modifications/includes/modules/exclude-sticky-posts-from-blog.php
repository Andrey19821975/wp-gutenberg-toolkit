<?php
if ( ! function_exists( 'the_modifications_exclude_sticky_posts_from_blog' ) ) {
	function the_modifications_exclude_sticky_posts_from_blog( WP_Query $wp_query ) : void {
		if ( $wp_query->is_main_query() && ( $wp_query->is_home() || $wp_query->is_archive() ) ) {
			$wp_query->set( 'post__not_in', get_option( 'sticky_posts' ) );
		}
	}
}

add_filter( 'pre_get_posts', 'the_modifications_exclude_sticky_posts_from_blog' );
