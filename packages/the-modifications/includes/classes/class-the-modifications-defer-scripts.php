<?php

final class The_Modifications_Defer_Scripts {
	public const SRC_SCHEME = 'data:text/javascript;base64,';

	private static array $handles       = array();
	private static array $after_scripts = array();

	public static function init() : void {
		if ( is_admin() ) {
			return;
		}

		add_action(
			'wp_print_scripts',
			array( self::class, 'remake_scripts' )
		);
		add_action(
			'wp_print_footer_scripts',
			array( self::class, 'remake_scripts' ),
			9
		);
		add_action(
			'script_loader_tag',
			array( self::class, 'insert' ),
			10,
			2
		);
	}

	public static function add( string $handle, ?callable $toggle_callback = null ) : void {
		if ( ! isset( self::$handles[ $handle ] ) ) {
			if ( is_callable( $toggle_callback ) ) {
				self::$handles[ $handle ] = $toggle_callback;
			} else {
				self::$handles[ $handle ] = true;
			}
		}
	}

	public static function remake_scripts() : void {
		foreach ( self::$handles as $handle => $noop ) {
			if ( is_callable( self::$handles[ $handle ] ) ) {
				if ( self::$handles[ $handle ]() ) {
					self::$handles[ $handle ] = true;
				} else {
					unset( self::$handles[ $handle ] );
				}
			}
		}

		if ( isset( self::$handles['jquery'] ) && ! isset( self::$handles['jquery-core'] ) ) {
			self::$handles['jquery-core'] = true;
		} elseif ( isset( self::$handles['jquery-core'] ) && ! isset( self::$handles['jquery'] ) ) {
			self::$handles['jquery'] = true;
		}

		self::set_dependents();
		self::set_inline_dependents();

		if ( doing_action( 'wp_head' ) ) {
			self::reposition_scripts();
		}
	}

	public static function insert( string $tag, string $handle ) : string {
		if ( isset( self::$handles[ $handle ] ) && self::$handles[ $handle ] ) {
			if ( ! str_contains( $tag, ' defer ' ) && ! str_contains( $tag, ' async ' ) ) {
				$tag = str_replace(
					array( ' src', home_url() . self::SRC_SCHEME ),
					array( ' defer src', self::SRC_SCHEME ),
					$tag
				);
			}

			if ( isset( self::$after_scripts[ $handle ] ) ) {
				$src      = self::$after_scripts[ $handle ][0];
				$original = '';
				if ( WP_DEBUG ) {
					$original = str_replace( '*/', '^/', self::$after_scripts[ $handle ][1] );
					$original = '/*' . "\r\n" . $original . "\r\n" . '*/';
				}
				$tag .= '<script id="' . $handle . '-after" src="' . $src . '" defer>' . $original . '</script>';
			}
		}

		return $tag;
	}

	private static function set_dependents() : void {
		$dependents_map = array();

		foreach ( wp_scripts()->registered as $registered_handle => $args ) {
			if ( ! isset( $dependents_map[ $registered_handle ] ) ) {
				$dependents_map[ $registered_handle ] = array();
			}

			foreach ( $args->deps as $dependency_handle ) {
				if ( ! isset( $dependents_map[ $dependency_handle ] ) ) {
					$dependents_map[ $dependency_handle ] = array();
				}

				$dependents_map[ $dependency_handle ][] = $registered_handle;
			}
		}

		$old_handles = self::$handles;

		do {
			$new_handles = array();
			foreach ( $old_handles as $handle => $noop ) {
				if ( empty( $dependents_map[ $handle ] ) ) {
					continue;
				}
				foreach ( $dependents_map[ $handle ] as $dependency_handle ) {
					if ( ! isset( self::$handles[ $dependency_handle ] ) ) {
						$new_handles[ $dependency_handle ]   = true;
						self::$handles[ $dependency_handle ] = true;
					}
				}
			}
			$old_handles = $new_handles;
		} while ( $new_handles );
	}

	private static function set_inline_dependents() : void {
		global $wp_scripts;
		foreach ( self::$handles as $handle => $noop ) {
			$after = $wp_scripts->get_inline_script_data( $handle );
			if ( $after ) {
				$after_to_src = self::inline_script_to_src( $after );
				$src          = $wp_scripts->registered[ $handle ]->src;
				if ( empty( $src ) ) {
					$wp_scripts->registered[ $handle ]->src = $after_to_src;
					$wp_scripts->registered[ $handle ]->ver = null;
				} elseif ( ! isset( self::$after_scripts[ $handle ] ) ) {
					self::$after_scripts[ $handle ] = array( $after_to_src, $after );

					if ( 'jquery' === $handle ) {
						self::$after_scripts['jquery-core'] = array( $after_to_src, $after );
					} elseif ( 'jquery-core' === $handle ) {
						self::$after_scripts['jquery'] = array( $after_to_src, $after );
					}
				}

				if ( isset( $wp_scripts->registered[$handle]->extra['after'] ) ) {
					unset( $wp_scripts->registered[$handle]->extra['after'] );
				}
			}
		}
	}

	private static function inline_script_to_src( string $inline_script ) : string {
		// base64_encode is needed, because we need to get the base64 for the SRC attribute of the script tag.
		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		return self::SRC_SCHEME . base64_encode( $inline_script );
	}

	private static function reposition_scripts() : void {
		global $wp_scripts;
		foreach ( self::$handles as $handle => $noop ) {
			$script = $wp_scripts->registered[ $handle ];
			if ( empty( $script->extra['strategy'] ) ) {
				$script->extra['strategy'] = 'defer';
				$script->args = null;
			}
		}
	}
}
