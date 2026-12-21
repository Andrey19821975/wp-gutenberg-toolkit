<?php
if ( ! function_exists( 'the_modification_add_fetchpriority_low_in_modules' ) ) {
	function the_modification_add_fetchpriority_low_in_modules( array $attributes ) : array {
		if ( 'module' === ( $attributes['type'] ?? '' ) ) {
			if ( empty( $attributes['async'] ) && empty( $attributes['defer'] ) ) {
				$attributes['defer'] = true;
			}
			if ( empty( $attributes['fetchpriority'] ) ) {
				$attributes['fetchpriority'] = 'low';
			}
		}

		return $attributes;
	}
}

add_filter( 'wp_script_attributes', 'the_modification_add_fetchpriority_low_in_modules' );
