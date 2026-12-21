<?php
if ( ! function_exists( 'the_modification_add_is_sticky_has_block' ) ) {
	function the_modification_add_is_sticky_has_block( string $name, ?true $has_block = null ) : bool {
		static $_has_block = array(
			'header' => false,
			'group'  => false,
		);

		if ( null !== $has_block ) {
			$_has_block[ $name ] = $has_block;
		}

		return $_has_block[ $name ];
	}
}

if ( ! function_exists( 'the_modification_add_is_sticky_assets' ) ) {
	function the_modification_add_is_sticky_assets() : void {
		if ( the_modification_add_is_sticky_has_block( 'header' ) ) {
			$path = THE_MODIFICATIONS_PATH . 'build/modules/sticky-header.asset.php';
			if ( the_modifications_get_file_system()->is_file( $path ) ) {
				$data = require $path;

				wp_enqueue_script_module(
					'@the-modifications/sticky',
					plugins_url( 'build/modules/sticky-header.js', THE_MODIFICATIONS_FILE ),
					$data['dependencies'],
					$data['version']
				);
			}
		}
		if ( the_modification_add_is_sticky_has_block( 'group' ) ) {
			$path = THE_MODIFICATIONS_PATH . 'build/modules/sticky-groups.asset.php';
			if ( the_modifications_get_file_system()->is_file( $path ) ) {
				$data = include $path;

				wp_enqueue_script_module(
					'@the-modifications/sticky-group',
					plugins_url( 'build/modules/sticky-groups.js', THE_MODIFICATIONS_FILE ),
					$data['dependencies'],
					$data['version'],
				);
			}
		}
	}
}

if ( ! function_exists( 'the_modification_add_is_sticky_header' ) ) {
	function the_modification_add_is_sticky_header( string $block_content, array $block ) : string {
		if ( 'header' === $block['attrs']['slug'] ) {
			the_modification_add_is_sticky_has_block( 'header', true );

			remove_filter( 'render_block_core/template-part', 'the_modification_add_is_sticky_header' );

			$tags = new WP_HTML_Tag_Processor( $block_content );

			// On one of the projects, <body>, because of this, it was decided to look for <header>.
			$tags->next_tag( 'HEADER' );
			$tags->set_attribute( 'data-wp-interactive', 'the-modifications/sticky' );
			$tags->set_attribute( 'data-wp-class--is-sticky', 'context.isSticky' );
			$tags->set_attribute( 'data-wp-init', 'callbacks.init' );
			$tags->set_attribute(
				'data-wp-context',
				wp_json_encode(
					array(
						'isSticky' => false,
						'isHeader' => true,
					),
					JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
				)
			);

			return $tags->get_updated_html();
		}

		return $block_content;
	}
}

if ( ! function_exists( 'the_modification_add_is_sticky_groups' ) ) {
	function the_modification_add_is_sticky_groups( string $block_content, array $block ) : string {
		$class = $block['attrs']['className'] ?? '';
		if ( $class && ( str_contains( $class, 'is-sticky-scroll-padding' ) || str_contains( $class, 'is-position-sticky' ) ) ) {
			the_modification_add_is_sticky_has_block( 'group', true );
			remove_filter( 'render_block_core/group', 'the_modification_add_is_sticky_groups' );
		}

		return $block_content;
	}
}

if ( ! is_admin() ) {
	add_action( 'wp_enqueue_scripts', 'the_modification_add_is_sticky_assets' );
	add_filter( 'render_block_core/template-part', 'the_modification_add_is_sticky_header', 10, 2 );
	add_filter( 'render_block_core/group', 'the_modification_add_is_sticky_groups', 10, 2 );
}
