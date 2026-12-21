<?php

if ( ! function_exists( 'the_modification_fixed_hidden_elements' ) ) {
	function the_modification_fixed_hidden_elements( $output ) {
		add_filter(
			'posts_results',
			static function ( array $posts, WP_Query $query ) {
				if ( ! empty( $posts[0] ) && 'od_url_metrics' === $query->get( 'post_type' ) ) {
					/** @noinspection JsonEncodingApiUsageInspection */
					$items = json_decode( $posts[0]->post_content );
					foreach ( $items as $item ) {
						$reorder = false;
						foreach ( $item->elements as $i => $element ) {
							// phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
							$react = $element->boundingClientRect;

							// Here we remove items that have no dimensions and have problems with them.
							if ( $react && 0 === $react->width && 0 === $react->height ) {
								unset( $item->elements[ $i ] );
								$reorder = true;
							}
						}
						if ( $reorder ) {
							$item->elements = array_values( $item->elements );
						}
					}
					$posts[0]->post_content = wp_json_encode( $items );
				}

				return $posts;
			},
			10,
			2
		);

		return $output;
	}
}

add_filter(	'od_template_output_buffer', 'the_modification_fixed_hidden_elements' );

if ( ! function_exists( 'the_modification_set_breakpoint_max_widths' ) ) {
	function the_modification_set_breakpoint_max_widths() : array {
		// I've left just one breakpoint here so that we can create a minimum of checks.
		// This means that we need two checks, one before this value and the second after.
		// 412 and 1350 - PageSpeed Mobile & Desktop.
		return array( 500 );
	}
}

add_filter(	'od_breakpoint_max_widths', 'the_modification_set_breakpoint_max_widths' );

if ( ! function_exists( 'the_modification_set_metric_freshness_ttl' ) ) {
	function the_modification_set_metric_freshness_ttl() : int {
		return MONTH_IN_SECONDS;
	}
}

add_filter(	'od_url_metric_freshness_ttl', 'the_modification_set_metric_freshness_ttl' );

if ( ! function_exists( 'the_modification_set_breakpoint_sample_size' ) ) {
	function the_modification_set_breakpoint_sample_size() : int {
		return 1;
	}
}

add_filter(	'od_url_metrics_breakpoint_sample_size', 'the_modification_set_breakpoint_sample_size' );
