<?php
if ( ! function_exists( 'the_modifications_remove_comments_from_admin_bar' ) ) {
	function the_modifications_remove_comments_from_admin_bar( WP_Admin_Bar $wp_admin_bar ) : void {
		$wp_admin_bar->remove_menu( 'comments' );
	}
}

add_action( 'admin_bar_menu', 'the_modifications_remove_comments_from_admin_bar', 61 );

if ( ! function_exists( 'the_modifications_remove_comments_from_admin_menu' ) ) {
	function the_modifications_remove_comments_from_admin_menu() : void {
		remove_menu_page( 'edit-comments.php' );
	}
}

add_action( 'admin_menu', 'the_modifications_remove_comments_from_admin_menu' );

if ( ! function_exists( 'the_modifications_remove_comments_ban_on_creation' ) ) {
	function the_modifications_remove_comments_ban_on_creation( int|string|WP_Error $approved, array $comment_data ) : int|string|WP_Error {
		if ( ( isset( $comment_data['comment_type'] ) && 'review' === $comment_data['comment_type'] ) || current_user_can( 'manage_options' ) ) {
			return $approved;
		}

		return new WP_Error( 'comment_create_error', 'You can"t create comments' );
	}
}

add_action( 'pre_comment_approved', 'the_modifications_remove_comments_ban_on_creation', 10, 2 );
