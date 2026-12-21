<?php
if ( ! function_exists( 'the_modifications_enable_100_revisions' ) ) {
	function the_modifications_enable_100_revisions( int $num, WP_Post $post ): int {
		if ( ! post_type_supports( $post->post_type, 'revisions' ) ) {
			return $num;
		}

		return 100;
	}
}

add_filter( 'wp_revisions_to_keep', 'the_modifications_enable_100_revisions', 10, 2 );
