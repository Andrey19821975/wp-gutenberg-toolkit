<?php
/**
 * Jetpack Boost styles optimisation: extract inline styles into real CSS files,
 * prune unused section styles, and restore what Critical CSS drops.
 *
 * @package The_Modifications
 */

if ( ! defined( 'THE_MODIFICATIONS_BOOST_INLINE_DIR' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_INLINE_DIR', 'boost-inline-css' );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_COLLAPSED_DIR' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_COLLAPSED_DIR', 'boost-collapsed' );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_EXTRACT_PRIO' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_EXTRACT_PRIO', 9999 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_PRUNE_PRIO' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_PRUNE_PRIO', 100 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_VARIABLES_CAPTURE_PRIO' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_VARIABLES_CAPTURE_PRIO', 101 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_VARIABLES_PRINT_PRIO' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_VARIABLES_PRINT_PRIO', 6 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_COLLAPSE_PRIO' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_COLLAPSE_PRIO', 10000 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_VERSION_LENGTH' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_VERSION_LENGTH', 12 );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_KEY' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_KEY', 'the_modifications_boost_used_sections' );
}
if ( ! defined( 'THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_TTL' ) ) {
	define( 'THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_TTL', 900 );
}

if ( ! function_exists( 'the_modifications_boost_extract_inline_styles' ) ) {
	/**
	 * Extract inline styles of every enqueued handle into a real CSS file.
	 *
	 * Runs late on wp_enqueue_scripts, after core, theme and plugins have
	 * registered and enqueued their styles, but before wp_head prints them.
	 */
	function the_modifications_boost_extract_inline_styles() : void {
		static $done = false;

		if ( $done ) {
			return;
		}
		$done = true;

		if ( ! function_exists( 'wp_styles' ) ) {
			return;
		}

		$wp_styles = wp_styles();

		if ( empty( $wp_styles->registered ) || empty( $wp_styles->queue ) ) {
			return;
		}

		$queued = array_flip( (array) $wp_styles->queue );

		foreach ( $wp_styles->registered as $handle => $style ) {
			if ( ! isset( $queued[ $handle ] ) || ! is_object( $style ) ) {
				continue;
			}

			$extra = isset( $style->extra ) && is_array( $style->extra ) ? $style->extra : array();

			// Conditional styles (IE comments) are never concatenated.
			if ( ! empty( $extra['conditional'] ) ) {
				continue;
			}

			$inline = array();

			if ( ! empty( $extra['before'] ) ) {
				$inline = array_merge( $inline, (array) $extra['before'] );
			}

			if ( ! empty( $extra['after'] ) ) {
				$inline = array_merge( $inline, (array) $extra['after'] );
			}

			$css = the_modifications_boost_normalize_css( implode( "\n", array_filter( array_map( 'strval', $inline ) ) ) );

			if ( '' === $css ) {
				continue;
			}

			$written = the_modifications_boost_write_css_file( $css );

			if ( null === $written ) {
				continue;
			}

			unset( $style->extra['before'], $style->extra['after'] );

			// No file: point the handle straight at the extracted file.
			if ( empty( $style->src ) ) {
				$style->src = $written['url'];
				$style->ver = $written['ver'];
				continue;
			}

			// A handle with a file of its own gets a companion handle that depends
			// on it, so the extracted CSS keeps its original cascade position.
			$companion = $handle . '-inline-extracted';

			if ( isset( $wp_styles->registered[ $companion ] ) ) {
				continue;
			}

			$media = isset( $style->args ) && is_string( $style->args ) && '' !== $style->args ? $style->args : 'all';

			wp_register_style( $companion, $written['url'], array( $handle ), $written['ver'], $media );
			wp_enqueue_style( $companion );
		}
	}
}

if ( ! function_exists( 'the_modifications_boost_prune_global_section_styles' ) ) {
	/**
	 * Remove section styles that no entity on the current request uses.
	 */
	function the_modifications_boost_prune_global_section_styles() : void {
		if ( is_admin() ) {
			return;
		}

		$wp_styles = wp_styles();

		if ( empty( $wp_styles->registered['global-styles'] ) ) {
			return;
		}

		$style = $wp_styles->registered['global-styles'];

		if ( empty( $style->extra['after'] ) || ! is_array( $style->extra['after'] ) ) {
			return;
		}

		$used = the_modifications_boost_get_used_sections();

		// Never prune when the used set could not be determined.
		if ( empty( $used ) ) {
			return;
		}

		$used_set = array_flip( $used );

		foreach ( $style->extra['after'] as $index => $css ) {
			if ( ! is_string( $css ) || '' === $css ) {
				continue;
			}

			if ( ! preg_match_all( '/\.is-style-section-(\d+)\b/', $css, $matches ) ) {
				continue;
			}

			$unused = array();

			foreach ( array_unique( array_map( 'intval', $matches[1] ) ) as $number ) {
				if ( ! isset( $used_set[ $number ] ) ) {
					$unused[] = $number;
				}
			}

			if ( empty( $unused ) ) {
				continue;
			}

			$style->extra['after'][ $index ] = the_modifications_boost_strip_unused_sections( $css, $unused );
		}
	}
}

if ( ! function_exists( 'the_modifications_boost_critical_variables' ) ) {
	/**
	 * Hold the custom properties captured from global styles.
	 */
	function the_modifications_boost_critical_variables( ?string $set = null ) : string {
		static $value = '';

		if ( null !== $set ) {
			$value = $set;
		}

		return $value;
	}
}

if ( ! function_exists( 'the_modifications_boost_get_rule_body' ) ) {
	/**
	 * Read the body of a CSS rule, keeping nested rules inside it.
	 *
	 * @param string $css  Stylesheet.
	 * @param int    $open Index of the opening brace.
	 *
	 * @return array{body:string,next:int} Body without its own braces and the index right after the closing brace.
	 */
	function the_modifications_boost_get_rule_body( string $css, int $open ) : array {
		$length = strlen( $css );
		$depth  = 0;
		$body   = '';

		for ( $i = $open; $i < $length; $i++ ) {
			$char = $css[ $i ];

			if ( '{' === $char ) {
				++$depth;

				if ( 1 === $depth ) {
					continue;
				}
			} elseif ( '}' === $char ) {
				--$depth;

				if ( 0 === $depth ) {
					return array(
						'body' => $body,
						'next' => $i + 1,
					);
				}
			}

			$body .= $char;
		}

		return array(
			'body' => $body,
			'next' => $length,
		);
	}
}

if ( ! function_exists( 'the_modifications_boost_add_declaration' ) ) {
	/**
	 * Add a custom property declaration to the captured list.
	 *
	 * @param array<string,string> $declarations Captured declarations.
	 * @param string               $buffer       Raw declaration text.
	 *
	 * @return array<string,string>
	 */
	function the_modifications_boost_add_declaration( array $declarations, string $buffer ) : array {
		if ( ! preg_match( '/^\s*(--[a-z0-9_-]+)\s*:\s*(.+?)\s*$/is', $buffer, $matched ) ) {
			return $declarations;
		}

		// The first declaration wins, matching the cascade of the source stylesheet.
		if ( ! isset( $declarations[ $matched[1] ] ) ) {
			$declarations[ $matched[1] ] = $matched[2];
		}

		return $declarations;
	}
}

if ( ! function_exists( 'the_modifications_boost_get_rule_declarations' ) ) {
	/**
	 * Split a rule body into declarations, skipping nested rules.
	 *
	 * @return array<string,string>
	 */
	function the_modifications_boost_get_rule_declarations( string $body ) : array {
		$declarations = array();
		$length       = strlen( $body );
		$buffer       = '';

		for ( $i = 0; $i < $length; $i++ ) {
			$char = $body[ $i ];

			if ( '{' === $char ) {
				$depth = 1;

				for ( ++$i; $i < $length && $depth > 0; $i++ ) {
					if ( '{' === $body[ $i ] ) {
						++$depth;
					} elseif ( '}' === $body[ $i ] ) {
						--$depth;
					}
				}

				--$i;
				$buffer = '';
				continue;
			}

			if ( ';' === $char ) {
				$declarations = the_modifications_boost_add_declaration( $declarations, $buffer );
				$buffer       = '';
				continue;
			}

			$buffer .= $char;
		}

		return the_modifications_boost_add_declaration( $declarations, $buffer );
	}
}

if ( ! function_exists( 'the_modifications_boost_capture_critical_variables' ) ) {
	/**
	 * Capture the global style variables that Critical CSS drops.
	 *
	 * Critical CSS generation prunes variables that are not referenced from CSS
	 * files. Variables used only in inline style attributes are therefore missing
	 * from the generated critical CSS, which breaks the layout.
	 *
	 * The generator also drops every declaration whose value holds a clamp() with
	 * a bare math expression, and WordPress generates fluid values exactly that
	 * way. Fluid font sizes and the heading line-height/letter-spacing tokens
	 * therefore disappear, while their var() consumers stay in place: an
	 * unresolvable var() makes the property invalid at computed-value time, so
	 * line-height and letter-spacing fall back to `normal` and the layout shifts.
	 */
	function the_modifications_boost_capture_critical_variables() : void {
		$wp_styles = wp_styles();

		if ( empty( $wp_styles->registered['global-styles'] ) ) {
			return;
		}

		$style = $wp_styles->registered['global-styles'];

		if ( empty( $style->extra['after'] ) || ! is_array( $style->extra['after'] ) ) {
			return;
		}

		$css = implode( "\n", array_map( 'strval', $style->extra['after'] ) );

		$out = array();

		if ( preg_match_all( '/(--wp--(?:preset|custom)--spacing--[a-z0-9\-]+)\s*:\s*([^;}]+);/', $css, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $match ) {
				if ( ! isset( $out[ $match[1] ] ) ) {
					$out[ $match[1] ] = trim( $match[2] );
				}
			}
		}

		$length = strlen( $css );
		$offset = 0;

		while ( false !== ( $start = strpos( $css, ':root', $offset ) ) ) {
			$offset = $start + 5;

			$before = $start - 1;

			while ( $before >= 0 && ctype_space( $css[ $before ] ) ) {
				--$before;
			}

			// A :root inside an at-rule block belongs to that query only and must
			// not be hoisted to the document root.
			if ( $before >= 0 && '{' === $css[ $before ] ) {
				continue;
			}

			$open = strpos( $css, '{', $offset );

			if ( false === $open ) {
				break;
			}

			$rule   = the_modifications_boost_get_rule_body( $css, $open );
			$offset = $rule['next'];

			foreach ( the_modifications_boost_get_rule_declarations( $rule['body'] ) as $name => $value ) {
				// Only the clamp()-based values are at risk; fixed ones survive Critical CSS.
				if ( isset( $out[ $name ] ) || ! preg_match( '/clamp\(/i', $value ) ) {
					continue;
				}

				$out[ $name ] = $value;
			}
		}

		if ( empty( $out ) ) {
			return;
		}

		$declarations = array();

		foreach ( $out as $name => $value ) {
			$declarations[] = $name . ':' . $value;
		}

		the_modifications_boost_critical_variables( implode( ';', $declarations ) . ';' );
	}
}

if ( ! function_exists( 'the_modifications_boost_cookieyes_critical_css' ) ) {
	/**
	 * CookieYes injects the banner markup before its own stylesheet arrives, so
	 * the chevron icons briefly match the user-agent italic style of <i> and the
	 * browser starts downloading the italic font face for nothing.
	 */
	function the_modifications_boost_cookieyes_critical_css() : string {
		if ( ! defined( 'CLI_VERSION' ) ) {
			return '';
		}

		return ':root .cky-accordion .cky-accordion-chevron .cky-chevron-right{font-style:normal}';
	}
}

if ( ! function_exists( 'the_modifications_boost_print_cookieyes_critical_css' ) ) {
	/**
	 * Printed before CookieYes prints its script (`wp_head` priority 1), so the
	 * rule is already in effect when the banner markup is inserted.
	 */
	function the_modifications_boost_print_cookieyes_critical_css() : void {
		$css = the_modifications_boost_cookieyes_critical_css();

		if ( '' === $css ) {
			return;
		}

		echo '<style id="the-modifications-critical-cookieyes">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static CSS built above.
	}
}

if ( ! function_exists( 'the_modifications_boost_print_critical_variables' ) ) {
	/**
	 * Print variables and layout rules that Critical CSS drops.
	 */
	function the_modifications_boost_print_critical_variables() : void {
		$declarations = the_modifications_boost_critical_variables();
		$css          = '';

		if ( '' !== $declarations ) {
			$css .= ':root{' . $declarations . '}';
		}

		// Critical CSS strips pointer-events from every rule, which turns the
		// navigation overlay pseudo-element into a full-page click blocker.
		$css .= ':is(.is-root-container,.wp-site-blocks) .wp-block-navigation:has(.wp-block-navigation__responsive-container):before{pointer-events:none}';

		echo '<style id="the-modifications-critical-patch">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS is built from escaped sources above.
	}
}

if ( ! function_exists( 'the_modifications_boost_get_global_sections' ) ) {
	/**
	 * Collect section numbers used by global entities: templates, template parts,
	 * navigation menus and reusable blocks.
	 *
	 * @return int[]
	 */
	function the_modifications_boost_get_global_sections() : array {
		$cached = get_transient( THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_KEY );

		if ( is_array( $cached ) ) {
			return $cached;
		}

		$sections = array();

		$ids = get_posts(
			array(
				'post_type'        => array( 'wp_template', 'wp_template_part', 'wp_navigation', 'wp_block' ),
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
			)
		);

		foreach ( $ids as $id ) {
			$sections = array_merge( $sections, the_modifications_boost_extract_sections( (string) get_post_field( 'post_content', $id ) ) );
		}

		// Themes ship templates and parts as files in the stylesheet. Those are not
		// stored in the database, but their pattern files can reference section
		// styles of their own (e.g. `patterns/parts/archive-top.php` uses
		// `is-style-section-8` on the blog archive), so they must be scanned too,
		// otherwise the prune drops the section CSS that the front end still needs.
		if ( function_exists( 'get_block_templates' ) ) {
			$file_templates = get_block_templates( array(), 'wp_template' );
			$file_parts     = get_block_templates( array(), 'wp_template_part' );

			foreach ( array_merge( $file_templates, $file_parts ) as $template ) {
				if ( 'theme' !== ( $template->source ?? '' ) ) {
					continue;
				}

				$sections = array_merge( $sections, the_modifications_boost_extract_sections( (string) ( $template->content ?? '' ) ) );

				// Pattern files referenced by `theme/*` slugs are not part of the
				// template content itself. Resolve the registered patterns so their
				// block markup is scanned as well.
				if ( preg_match_all( '/<!--\s*wp:pattern\s+\{"slug":"([^"]+)"\}/', (string) ( $template->content ?? '' ), $pattern_slugs ) ) {
					foreach ( $pattern_slugs[1] as $slug ) {
						if ( ! function_exists( 'register_block_pattern' ) ) {
							break;
						}

						$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );

						if ( $pattern && ! empty( $pattern['content'] ) ) {
							$sections = array_merge( $sections, the_modifications_boost_extract_sections( (string) $pattern['content'] ) );
						}
					}
				}
			}
		}

		$sections = array_values( array_unique( $sections ) );

		set_transient( THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_KEY, $sections, THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_TTL );

		return $sections;
	}
}

if ( ! function_exists( 'the_modifications_boost_get_used_sections' ) ) {
	/**
	 * Section numbers used on the current request.
	 *
	 * @return int[]
	 */
	function the_modifications_boost_get_used_sections() : array {
		$sections = the_modifications_boost_get_global_sections();

		if ( is_singular() ) {
			$post_id = get_queried_object_id();

			if ( $post_id ) {
				$sections = array_merge( $sections, the_modifications_boost_extract_sections( (string) get_post_field( 'post_content', $post_id ) ) );
			}
		}

		return array_values( array_unique( $sections ) );
	}
}

if ( ! function_exists( 'the_modifications_boost_extract_sections' ) ) {
	/**
	 * Extract section numbers from block markup.
	 *
	 * @return int[]
	 */
	function the_modifications_boost_extract_sections( string $content ) : array {
		if ( '' === $content ) {
			return array();
		}

		if ( ! preg_match_all( '/is-style-section-(\d+)/', $content, $matches ) ) {
			return array();
		}

		return array_map( 'intval', $matches[1] );
	}
}

if ( ! function_exists( 'the_modifications_boost_strip_unused_sections' ) ) {
	/**
	 * Drop rules whose selector targets a pruned section.
	 *
	 * Rules are matched at the flat level only. Selector lists and at-rule
	 * preludes are left untouched on purpose: keeping a rule is always safer
	 * than dropping a neighbour by mistake.
	 *
	 * @param int[] $unused Unused section numbers.
	 */
	function the_modifications_boost_strip_unused_sections( string $css, array $unused ) : string {
		if ( '' === $css || empty( $unused ) ) {
			return $css;
		}

		$unused_set = array_flip( array_map( 'intval', $unused ) );

		$result = preg_replace_callback(
			'/([^{}]+)\{([^{}]*)\}/s',
			static function ( array $matched ) use ( $unused_set ) : string {
				$selector = $matched[1];

				if ( '' === trim( $selector ) || '@' === substr( ltrim( $selector ), 0, 1 ) ) {
					return $matched[0];
				}

				if ( the_modifications_boost_has_top_level_comma( $selector ) ) {
					return $matched[0];
				}

				if ( preg_match( '/\.is-style-section-(\d+)\b/', $selector, $found ) && isset( $unused_set[ (int) $found[1] ] ) ) {
					return '';
				}

				return $matched[0];
			},
			$css
		);

		return is_string( $result ) ? $result : $css;
	}
}

if ( ! function_exists( 'the_modifications_boost_has_top_level_comma' ) ) {
	/**
	 * Whether a selector contains a comma outside parentheses and brackets.
	 */
	function the_modifications_boost_has_top_level_comma( string $selector ) : bool {
		$depth  = 0;
		$length = strlen( $selector );

		for ( $i = 0; $i < $length; $i++ ) {
			$char = $selector[ $i ];

			if ( '(' === $char || '[' === $char ) {
				++$depth;
			} elseif ( ')' === $char || ']' === $char ) {
				--$depth;
			} elseif ( ',' === $char && 0 === $depth ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'the_modifications_boost_clear_sections_cache' ) ) {
	/**
	 * Invalidate the cached section list when global entities change.
	 */
	function the_modifications_boost_clear_sections_cache() : void {
		delete_transient( THE_MODIFICATIONS_BOOST_SECTIONS_CACHE_KEY );
	}
}

if ( ! function_exists( 'the_modifications_boost_normalize_css' ) ) {
	/**
	 * Normalize inline CSS before writing it to disk.
	 */
	function the_modifications_boost_normalize_css( string $css ) : string {
		$css = trim( $css );

		if ( '' === $css ) {
			return '';
		}

		// HTML comments mean this is not a plain stylesheet.
		if ( false !== strpos( $css, '<!--' ) ) {
			return '';
		}

		// Inline styles resolve url() against the document; the file would resolve
		// them against its own location, so make relative URLs absolute.
		$css = preg_replace_callback(
			'/url\(\s*([\'"]?)(?!data:|https?:|\/\/|\/|#)([^)\'"]+)\1\s*\)/i',
			static function ( array $matched ) : string {
				return 'url(' . $matched[1] . home_url( '/' . ltrim( $matched[2], '/' ) ) . $matched[1] . ')';
			},
			$css
		);

		return is_string( $css ) ? $css : '';
	}
}

if ( ! function_exists( 'the_modifications_boost_write_css_file' ) ) {
	/**
	 * Write CSS to a content-addressed file.
	 *
	 * @return array{url:string,ver:string}|null
	 */
	function the_modifications_boost_write_css_file( string $css ) : ?array {
		$dir = WP_CONTENT_DIR . '/uploads/' . THE_MODIFICATIONS_BOOST_INLINE_DIR;

		if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
			return null;
		}

		$hash = sha1( $css );
		$file = $dir . '/' . $hash . '.css';

		if ( ! file_exists( $file ) ) {
			$written = file_put_contents( $file, $css, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

			if ( false === $written ) {
				return null;
			}
		}

		return array(
			'url' => content_url( 'uploads/' . THE_MODIFICATIONS_BOOST_INLINE_DIR . '/' . $hash . '.css' ),
			'ver' => substr( $hash, 0, THE_MODIFICATIONS_BOOST_VERSION_LENGTH ),
		);
	}
}

if ( ! function_exists( 'the_modifications_boost_head_buffer_level' ) ) {
	/**
	 * Track the output buffer level used for wp_head rewriting.
	 */
	function the_modifications_boost_head_buffer_level( ?int $set = null ) : int {
		static $level = -1;

		if ( null !== $set ) {
			$level = $set;
		}

		return $level;
	}
}

if ( ! function_exists( 'the_modifications_boost_start_head_buffer' ) ) {
	/**
	 * Start buffering wp_head so Critical CSS rule order can be corrected.
	 */
	function the_modifications_boost_start_head_buffer() : void {
		the_modifications_boost_head_buffer_level( ob_get_level() );
		ob_start();
	}
}

if ( ! function_exists( 'the_modifications_boost_fix_critical_order' ) ) {
	/**
	 * Move layout reset rules to the top of Critical CSS.
	 *
	 * The Critical CSS generator reorders rules, so `:root :where(.is-layout-flex){gap:0}`
	 * can end up after the container rules that set an explicit gap. Both selectors have
	 * the same specificity, so the later reset wins and collapses every gap.
	 */
	function the_modifications_boost_fix_critical_order() : void {
		if ( the_modifications_boost_head_buffer_level() < 0 || ob_get_level() <= the_modifications_boost_head_buffer_level() ) {
			return;
		}

		$html = ob_get_clean();

		if ( ! is_string( $html ) || '' === $html ) {
			return;
		}

		$fixed = preg_replace_callback(
			'~(<style[^>]*id=["\']jetpack-boost-critical-css["\'][^>]*>)(.*?)(</style>)~s',
			static function ( array $matched ) : string {
				$css  = $matched[2];
				$move = array();

				$patterns = array(
					'~:root\s*:where\(\.is-layout-flex\)\s*\{\s*gap\s*:\s*0\s*;?\s*\}~',
					'~:root\s*:where\(\.is-layout-grid\)\s*\{\s*gap\s*:\s*0\s*;?\s*\}~',
				);

				foreach ( $patterns as $pattern ) {
					if ( preg_match( $pattern, $css, $found ) ) {
						$move[] = $found[0];
						$css    = preg_replace( $pattern, '', $css );
					}
				}

				if ( ! empty( $move ) ) {
					$css = implode( '', $move ) . $css;
				}

				return $matched[1] . $css . $matched[3];
			},
			$html
		);

		echo is_string( $fixed ) ? $fixed : $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The buffered wp_head markup is printed back unchanged except for the CSS rule order.
	}
}

if ( ! function_exists( 'the_modifications_boost_is_critical_generation_request' ) ) {
	/**
	 * Whether the current request is a Critical CSS generation request.
	 */
	function the_modifications_boost_is_critical_generation_request() : bool {
		return isset( $_GET['jb-disable-modules'] ) || isset( $_GET['jb-generate-critical-css'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check for the Jetpack Boost generator request.
	}
}

if ( ! function_exists( 'the_modifications_boost_src_to_local_path' ) ) {
	/**
	 * Map an asset URL to a local filesystem path.
	 */
	function the_modifications_boost_src_to_local_path( string $src ) : ?string {
		$path = wp_parse_url( $src, PHP_URL_PATH );

		if ( ! is_string( $path ) || '' === $path ) {
			return null;
		}

		// Jetpack Asset CDN: https://c0.wp.com/c/<version>/wp-includes/...
		if ( preg_match( '~^/c/[^/]+/(.+)$~', $path, $match ) ) {
			return ABSPATH . $match[1];
		}

		if ( str_starts_with( $path, '/wp-includes/' ) || str_starts_with( $path, '/wp-admin/' ) ) {
			return ABSPATH . ltrim( $path, '/' );
		}

		if ( str_starts_with( $path, '/wp-content/' ) ) {
			return WP_CONTENT_DIR . substr( $path, strlen( '/wp-content' ) );
		}

		return null;
	}
}

if ( ! function_exists( 'the_modifications_boost_collapse_styles_for_critical_css' ) ) {
	/**
	 * Collapse every enqueued stylesheet into one file per media type.
	 *
	 * Critical CSS generation fetches all stylesheets in parallel and stores them
	 * in completion order, which breaks the cascade for rules with equal
	 * specificity. A single file removes that race entirely.
	 */
	function the_modifications_boost_collapse_styles_for_critical_css() : void {
		if ( ! the_modifications_boost_is_critical_generation_request() ) {
			return;
		}

		$wp_styles = wp_styles();

		if ( empty( $wp_styles->queue ) || empty( $wp_styles->registered ) ) {
			return;
		}

		$wp_styles->all_deps( (array) $wp_styles->queue );

		if ( empty( $wp_styles->to_do ) ) {
			return;
		}

		$groups = array();

		foreach ( $wp_styles->to_do as $handle ) {
			if ( empty( $wp_styles->registered[ $handle ] ) ) {
				continue;
			}

			$style = $wp_styles->registered[ $handle ];
			$path  = the_modifications_boost_src_to_local_path( (string) $style->src );

			if ( null === $path || ! is_readable( $path ) ) {
				continue;
			}

			$css = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

			if ( false === $css || '' === $css ) {
				continue;
			}

			$media = isset( $style->args ) && is_string( $style->args ) && '' !== $style->args ? $style->args : 'all';

			$groups[ $media ][] = $css;
		}

		if ( empty( $groups ) ) {
			return;
		}

		$wp_styles->queue = array();
		$wp_styles->to_do = array();

		foreach ( $groups as $media => $chunks ) {
			$css  = implode( "\n", $chunks );
			$hash = sha1( $css );
			$dir  = WP_CONTENT_DIR . '/uploads/' . THE_MODIFICATIONS_BOOST_COLLAPSED_DIR;
			$file = $dir . '/' . $hash . '.css';

			if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
				continue;
			}

			if ( ! file_exists( $file ) ) {
				file_put_contents( $file, $css, LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			}

			$collapsed_handle = 'the-modifications-collapsed-' . sanitize_key( (string) $media );
			$collapsed_url    = set_url_scheme( content_url( 'uploads/' . THE_MODIFICATIONS_BOOST_COLLAPSED_DIR . '/' . $hash . '.css' ), 'https' );

			wp_register_style( $collapsed_handle, $collapsed_url, array(), substr( $hash, 0, THE_MODIFICATIONS_BOOST_VERSION_LENGTH ), (string) $media );
			wp_enqueue_style( $collapsed_handle );
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_boost_prune_global_section_styles', THE_MODIFICATIONS_BOOST_PRUNE_PRIO );
add_action( 'wp_enqueue_scripts', 'the_modifications_boost_capture_critical_variables', THE_MODIFICATIONS_BOOST_VARIABLES_CAPTURE_PRIO );
add_action( 'wp_enqueue_scripts', 'the_modifications_boost_extract_inline_styles', THE_MODIFICATIONS_BOOST_EXTRACT_PRIO );
add_action( 'wp_enqueue_scripts', 'the_modifications_boost_collapse_styles_for_critical_css', THE_MODIFICATIONS_BOOST_COLLAPSE_PRIO );

add_action( 'wp_head', 'the_modifications_boost_start_head_buffer', 0 );
add_action( 'wp_head', 'the_modifications_boost_print_cookieyes_critical_css', 0 );
add_action( 'wp_head', 'the_modifications_boost_print_critical_variables', THE_MODIFICATIONS_BOOST_VARIABLES_PRINT_PRIO );
add_action( 'wp_head', 'the_modifications_boost_fix_critical_order', 999 );

add_action( 'save_post', 'the_modifications_boost_clear_sections_cache' );
add_action( 'switch_theme', 'the_modifications_boost_clear_sections_cache' );
add_action( 'activated_plugin', 'the_modifications_boost_clear_sections_cache' );

// Jetpack Boost inlines every style file under the size limit; extracting inline
// styles into files only pays off when nothing is inlined back into the head.
add_filter( 'styles_inline_size_limit', '__return_zero' );
