<?php
if ( ! function_exists( 'the_modification_fonts_load_get_inline_script_data' ) ) {
	function the_modification_fonts_load_get_inline_script_data(): array {
		static $data = null;

		if ( null !== $data ) {
			return $data;
		}

		$data['fonts'] = array();

		$fonts = WP_Font_Face_Resolver::get_fonts_from_theme_json();

		if ( $fonts ) {
			ob_start();
			wp_print_font_faces();
			$styles = ob_get_clean();

			preg_match_all( '/@font-face{([^}]+)}/m', $styles, $matches );

			foreach ( $matches[1] as $match ) {
				$font_data      = array( '', '', array() );
				$raw_fonts_data = array_filter( explode( ';', $match ) );
				foreach ( $raw_fonts_data as $raw_font_data ) {
					[$key, $value] = explode( ':', $raw_font_data, 2 );
					if ( 'font-family' === $key ) {
						$font_data[0] = trim( $value, '"\'' );
					} elseif ( 'src' === $key ) {
						$font_data[1] = $value;
					} elseif ( $key ) {
						$key = str_replace( 'font-', '', $key );
						if ( 'style' === $key && 'regular' === $value ) {
							$value = 'normal';
						}

						$font_data[2][ $key ] = $value;
					}
				}

				$data['fonts'][] = $font_data;
			}
		}

		return $data;
	}
}

if ( ! function_exists( 'the_modification_fonts_load_preload_add_script' ) ) {
	function the_modification_fonts_load_preload_add_script( array $js_variables ) : array {
		$data = the_modification_fonts_load_get_inline_script_data();

		if ( $data['fonts'] ) {
			$js_variables['isPreloadFontsEnabled'] = true;
			$js_variables['preloadFonts']          = $data['fonts'];
		}

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modification_fonts_load_preload_add_script' );

if ( is_admin() ) {
	return;
}

if ( ! function_exists( 'the_modification_fonts_load_get_script_data' ) ) {
	function the_modification_fonts_load_get_script_data() : array {
		static $data = null;

		if ( null !== $data ) {
			return $data;
		}

		$asset_data_path = THE_MODIFICATIONS_PATH . 'build/scripts/fonts-load.asset.php';
		if ( the_modifications_get_file_system()->is_file( $asset_data_path ) ) {
			$data        = require $asset_data_path;
			$data['id']  = 'the-modifications-fonts-load';
			$data['src'] = plugins_url( 'build/scripts/fonts-load.js', THE_MODIFICATIONS_FILE );
		} else {
			$data = array();
		}

		return $data;
	}
}

if ( ! function_exists( 'the_modification_fonts_load_enqueue_js' ) ) {
	function the_modification_fonts_load_enqueue_js() : void {
		$fonts_load_build_data = the_modification_fonts_load_get_script_data();
		if ( empty( $fonts_load_build_data ) ) {
			return;
		}

		wp_enqueue_script(
			$fonts_load_build_data['id'],
			$fonts_load_build_data['src'],
			$fonts_load_build_data['dependencies'],
			$fonts_load_build_data['version'],
			array(
				'strategy'      => 'async',
				'fetchpriority' => 'high',
			)
		);

		$json_encode_flags = JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS;
		if ( ! is_utf8_charset() ) {
			$json_encode_flags = JSON_HEX_TAG | JSON_UNESCAPED_SLASHES;
		}

		wp_print_inline_script_tag(
			wp_json_encode(
				the_modification_fonts_load_get_inline_script_data(),
				$json_encode_flags
			),
			array(
				'type' => 'application/json',
				'id'   => 'wp-script-data-' . $fonts_load_build_data['id'],
			)
		);

		wp_scripts()->do_items( array( $fonts_load_build_data['id'] ) );
	}
}

add_action( 'wp_head', 'the_modification_fonts_load_enqueue_js', 0 );

/*
 * How to add a font to the fallback registry
 * ==========================================
 *
 * The numbers below are properties of the font pair (web font against a local,
 * metric-compatible fallback), not of a site, so they are measured once and
 * reused by every project that loads the same font build.
 *
 * 1. Pick the local fallback of the SAME weight. A local regular file is not
 *    emboldened inside @font-face, so bold needs `local('Arial Bold')` (or the
 *    macOS/Linux alias of the real bold face), otherwise weight 700 silently
 *    renders with the regular advances.
 *
 * 2. Measure in the browser of a page where the web font is already loaded.
 *    Canvas TextMetrics gives the widths and the vertical metrics, a probe
 *    element with `line-height: normal` gives the line box. Paste this into
 *    the console and put the printed values into the registry entry:
 *
 *    ( async () => {
 *        const WEB   = 'Inter';
 *        const FACES = [
 *            { weight: '100 400', probe: 400, local: 'Arial' },
 *            { weight: '401 500', probe: 500, local: 'Arial' },
 *            { weight: '501 900', probe: 700, local: 'Arial Bold' },
 *        ];
 *        const SAMPLES = [
 *            'Typography sets the rhythm of a page long before anyone reads a word.',
 *            'A good fallback font keeps the layout steady while the web font loads.',
 *            'Measure twice, ship once: metrics matter for cumulative layout shift.',
 *            'The quick brown fox jumps over the lazy dog',
 *            'Pack my box with five dozen liquor jugs',
 *            'How vexingly quick daft zebras jump',
 *            '0123456789 ABCDEFGHIJKLMNOPQRSTUVWXYZ abcdefghijklmnopqrstuvwxyz',
 *        ];
 *        await document.fonts.ready;
 *        const c = document.createElement( 'canvas' ).getContext( '2d' );
 *        const width = ( family, weight, text ) => { c.font = `${ weight } 100px ${ family }`; return c.measureText( text ).width; };
 *        const metrics = ( family, weight ) => { c.font = `${ weight } 100px ${ family }`; const m = c.measureText( 'Hxgjpqy' ); return { a: m.fontBoundingBoxAscent, d: m.fontBoundingBoxDescent }; };
 *        const lineBox = ( family, weight ) => {
 *            const el = document.createElement( 'div' );
 *            el.textContent = 'Hxgjpqy';
 *            el.style.cssText = `position:absolute;visibility:hidden;white-space:nowrap;font:${ weight } 100px ${ family };line-height:normal`;
 *            document.body.append( el );
 *            const height = el.getBoundingClientRect().height;
 *            el.remove();
 *            return height;
 *        };
 *        for ( const face of FACES ) {
 *            const web      = SAMPLES.reduce( ( sum, text ) => sum + width( WEB, face.probe, text ), 0 );
 *            const fallback = SAMPLES.reduce( ( sum, text ) => sum + width( face.local, face.probe, text ), 0 );
 *            const scale    = web / fallback;
 *            const ascent   = metrics( WEB, face.probe ).a;
 *            const descent  = metrics( WEB, face.probe ).d;
 *            const gap      = Math.max( 0, lineBox( WEB, face.probe ) - ascent - descent );
 *            console.log( face.weight, face.local, {
 *                size_adjust: +( scale * 100 ).toFixed( 2 ),
 *                ascent: +( ascent / scale ).toFixed( 2 ),
 *                descent: +( descent / scale ).toFixed( 2 ),
 *                line_gap: +( gap / scale ).toFixed( 2 ),
 *            } );
 *        }
 *    } )();
 *
 * 3. Formula behind the numbers, for a fallback scaled by `size_adjust`:
 *    size-adjust      = Σ width( web font ) / Σ width( local fallback );
 *    ascent-override  = web font ascent  / size-adjust;
 *    descent-override = web font descent / size-adjust;
 *    line-gap-override = web font line gap / size-adjust (negative gap becomes 0).
 *
 * Notes. Use the sum of widths over many samples, not a single string: the
 * per-string ratio spreads by about 3 %. Measure every weight range of a
 * variable font separately. Re-measure when the web font build changes. After
 * adding an entry, verify that the generated face reproduces the web font:
 * the width of the sample set and the `line-height: normal` box must match
 * within ~0.3 %, and the real font must still reach the `loaded` status.
 * Never gate this CSS on the loader's state class: a face that nothing
 * references is never loaded, so the class never appears and the fallback
 * sticks forever.
 *
 * Case matters. The ratio depends on the characters actually rendered, so
 * measure the text as it appears on the page. Agdasima on uppercase headings
 * is 60 % of Arial, on mixed case it is 70 % — a 70 % entry leaves the
 * uppercase headline one line off. The sample list above must therefore
 * repeat the texts in the case the theme uses.
 */

if ( ! function_exists( 'the_modification_fonts_load_get_fallback_fonts' ) ) {
	/**
	 * Fonts that need a metric-compatible fallback while the web font loads.
	 *
	 * A web font registered by script does not exist for the browser during the
	 * first paint, so the next family of the stack is used. Different advance
	 * widths change line breaks, and different vertical metrics change the line
	 * box, so every block reflows when the real font arrives. The overrides below
	 * scale a local fallback to the metrics of the web font: `size-adjust` matches
	 * the advance widths, the ascent/descent/line-gap overrides match the line box.
	 *
	 * The real family stays first in the resulting stack, so it is still requested
	 * and still loads; the scaled fallback only covers the time until the face is
	 * ready. A class gate must not be used here: an unused face never loads, so the
	 * state class of the loader would never appear and the fallback would stick.
	 *
	 * Values are measured once per font with the Canvas TextMetrics API
	 * (fontBoundingBoxAscent/Descent and the width of a text sample):
	 * size-adjust = web font width / fallback width,
	 * ascent-override = web font ascent / size-adjust,
	 * descent-override = web font descent / size-adjust,
	 * line-gap-override = web font line gap / size-adjust.
	 *
	 * @return array<string,array{stack:string[],faces:array<int,array{weight:string,sources:string[],size_adjust:float,ascent:float,descent:float,line_gap:float}>}>
	 */
	function the_modification_fonts_load_get_fallback_fonts() : array {
		$fonts = array(
			'Inter' => array(
				// Metric-compatible with Arial: ArialMT on macOS, Liberation Sans on Linux.
				'stack' => array( 'Arial', 'ArialMT', 'Liberation Sans' ),
				// Inter is variable, so every weight range needs its own ratio.
				'faces' => array(
					array(
						'weight'      => '100 400',
						'sources'     => array( 'Arial', 'ArialMT', 'Liberation Sans' ),
						'size_adjust' => 106.92,
						'ascent'      => 90.72,
						'descent'     => 22.44,
						'line_gap'    => 0,
					),
					array(
						'weight'      => '401 500',
						'sources'     => array( 'Arial', 'ArialMT', 'Liberation Sans' ),
						'size_adjust' => 108.19,
						'ascent'      => 89.66,
						'descent'     => 22.18,
						'line_gap'    => 0,
					),
					array(
						// A local regular file is not emboldened inside @font-face,
						// so the bold faces are referenced explicitly.
						'weight'      => '501 900',
						'sources'     => array( 'Arial Bold', 'Arial-BoldMT', 'Liberation Sans Bold' ),
						'size_adjust' => 102.38,
						'ascent'      => 94.75,
						'descent'     => 23.44,
						'line_gap'    => 0,
					),
				),
			),
			'Agdasima' => array(
				'stack' => array( 'Arial', 'ArialMT', 'Liberation Sans' ),
				// Static faces, measured on uppercase samples: the theme renders every
				// heading with text-transform, and Agdasima is much narrower there
				// (60 % against Arial) than on mixed case (70 %).
				'faces' => array(
					array(
						'weight'      => '400',
						'sources'     => array( 'Arial', 'ArialMT', 'Liberation Sans' ),
						'size_adjust' => 60.04,
						'ascent'      => 153.23,
						'descent'     => 33.31,
						'line_gap'    => 10.66,
					),
					array(
						'weight'      => '700',
						'sources'     => array( 'Arial Bold', 'Arial-BoldMT', 'Liberation Sans Bold' ),
						'size_adjust' => 65.20,
						'ascent'      => 148.77,
						'descent'     => 30.67,
						'line_gap'    => 4.60,
					),
				),
			),
		);

		return (array) apply_filters( 'the_modifications_fonts_load_fallback_fonts', $fonts );
	}
}

if ( ! function_exists( 'the_modification_fonts_load_get_local_src' ) ) {
	/**
	 * Build a local() source for a font face.
	 */
	function the_modification_fonts_load_get_local_src( string $name ) : string {
		return "local('" . trim( $name, '"\'' ) . "')";
	}
}

if ( ! function_exists( 'the_modification_fonts_load_get_font_family_slug' ) ) {
	/**
	 * Resolve the theme.json slug of a font family, which names its preset variable.
	 */
	function the_modification_fonts_load_get_font_family_slug( string $family ) : string {
		$font_families = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );

		if ( is_array( $font_families ) ) {
			foreach ( $font_families as $font_family ) {
				if ( ! is_array( $font_family ) || empty( $font_family['slug'] ) ) {
					continue;
				}

				$name = isset( $font_family['name'] ) ? (string) $font_family['name'] : '';

				if ( 0 === strcasecmp( $name, $family ) ) {
					return (string) $font_family['slug'];
				}
			}
		}

		return sanitize_title( $family );
	}
}

if ( ! function_exists( 'the_modification_fonts_load_get_fallback_css' ) ) {
	/**
	 * Build the fallback CSS for every registered font the theme actually loads.
	 *
	 * The fallback is prepended to the family inside its preset variable, so the
	 * stack is used by every rule that relies on the preset: the real family first
	 * (it keeps loading), then the metric-matched local face.
	 */
	function the_modification_fonts_load_get_fallback_css() : string {
		$data = the_modification_fonts_load_get_inline_script_data();

		if ( empty( $data['fonts'] ) ) {
			return '';
		}

		$fallback_fonts = the_modification_fonts_load_get_fallback_fonts();

		if ( empty( $fallback_fonts ) ) {
			return '';
		}

		$families = array();

		foreach ( $data['fonts'] as $font ) {
			$family = isset( $font[0] ) ? trim( (string) $font[0], '"\'' ) : '';

			if ( '' !== $family ) {
				$families[ strtolower( $family ) ] = $family;
			}
		}

		$css = '';

		foreach ( $families as $key => $family ) {
			$config = null;

			foreach ( $fallback_fonts as $fallback_family => $fallback_config ) {
				if ( strtolower( (string) $fallback_family ) === $key ) {
					$config = $fallback_config;
					break;
				}
			}

			if ( null === $config || empty( $config['faces'] ) ) {
				continue;
			}

			$fallback_family = $family . ' Fallback';

			foreach ( (array) $config['faces'] as $face ) {
				$css .= sprintf(
					'@font-face{font-family:\'%1$s\';src:%2$s;font-weight:%3$s;size-adjust:%4$s%%;ascent-override:%5$s%%;descent-override:%6$s%%;line-gap-override:%7$s%%}',
					$fallback_family,
					implode( ',', array_map( 'the_modification_fonts_load_get_local_src', (array) $face['sources'] ) ),
					$face['weight'],
					$face['size_adjust'],
					$face['ascent'],
					$face['descent'],
					$face['line_gap']
				);
			}

			$stack = array( "'" . $family . "'", "'" . $fallback_family . "'" );

			foreach ( (array) ( $config['stack'] ?? array() ) as $stack_family ) {
				$stack[] = "'" . trim( (string) $stack_family, '"\'' ) . "'";
			}

			$stack[] = 'sans-serif';

			$css .= sprintf(
				'html:root{--wp--preset--font-family--%1$s:%2$s}',
				the_modification_fonts_load_get_font_family_slug( $family ),
				implode( ',', $stack )
			);
		}

		return $css;
	}
}

if ( ! function_exists( 'the_modification_fonts_load_print_fallback_css' ) ) {
	/**
	 * Print the fallback CSS before any stylesheet so the first paint already has
	 * the final metrics.
	 */
	function the_modification_fonts_load_print_fallback_css() : void {
		$css = the_modification_fonts_load_get_fallback_css();

		if ( '' === $css ) {
			return;
		}

		echo '<style id="the-modifications-font-fallback">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS is built from the registered font data above.
	}
}

add_action( 'wp_head', 'the_modification_fonts_load_print_fallback_css', 1 );

if ( ! function_exists( 'the_modification_fonts_load_add_fetchpriority_high' ) ) {
	function the_modification_fonts_load_add_fetchpriority_high( array $attributes ): array {
		$id = $attributes['id'] ?? '';
		if ( str_starts_with( $id, 'the-modifications-fonts-load' ) ) {
			$attributes['fetchpriority'] = 'high';
		}

		return $attributes;
	}
}

add_filter( 'wp_script_attributes', 'the_modification_fonts_load_add_fetchpriority_high' );

if ( ! function_exists( 'the_modification_fonts_load_send_headers' ) ) {
	function the_modification_fonts_load_send_headers() : void {
		if ( $_SERVER['REQUEST_METHOD'] !== 'GET' || THE_MODIFICATIONS_IS_IFRAME ) {
			return;
		}

		if ( is_page() ) {
			$fonts_load_build_data = the_modification_fonts_load_get_script_data();
			if ( $fonts_load_build_data ) {
				header(
					sprintf(
						'Link: <%s>; rel=preload; as=script;',
						sanitize_url( add_query_arg( 'ver', $fonts_load_build_data['version'], $fonts_load_build_data['src'] ) )
					),
					false
				);
			}

			$fonts = get_post_meta( get_the_ID(), '_the_modifications_preload_fonts', true );
			if ( $fonts ) {
				foreach ( $fonts as $font ) {
					header(
						sprintf(
							'Link: <%s>; rel=preload; as=font; type=%s; crossorigin;',
							sanitize_url( $font['src'] ),
							esc_attr( $font['type'] )
						),
						false
					);
				}
			}
		}
	}
}

add_action( 'send_headers', 'the_modification_fonts_load_send_headers' );

if ( ! function_exists( 'the_modification_fonts_load_registration_rest_routes' ) ) {
	function the_modification_fonts_load_registration_rest_routes() : void {
		register_rest_route(
			'the-modifications/v1',
			'fonts-preloader/(?P<post_id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => static function ( WP_REST_Request $request ) : WP_REST_Response {
					$fonts      = $request->get_param( 'fonts' );
					$site_host  = wp_parse_url( get_site_url(), PHP_URL_HOST );
					$font_names = array();
					foreach ( $request['fonts'] as $index => $font ) {
						if ( isset( $font_names[ $font['src'] ] ) ) {
							unset( $fonts[ $index ] );
							continue;
						}

						$src_host = wp_parse_url( $font['src'], PHP_URL_HOST );
						if ( $src_host !== $site_host ) {
							unset( $fonts[ $index ] );
							continue;
						}

						$font_names[ $font['src'] ] = true;
					}

					if ( empty( $fonts ) ) {
						return new WP_REST_Response( 'Empty fonts.', 400 );
					}

					update_post_meta( $request['post_id'], '_the_modifications_preload_fonts', $fonts );

					return new WP_REST_Response( 'Saved' );
				},
				'permission_callback' => static fn() => ! is_user_logged_in(),
				'args'                => array(
					'fonts' => array(
						'type'     => 'array',
						'items'    => array(
							'type'       => 'object',
							'properties' => array(
								'src'  => array(
									'type'      => 'string',
									'format'    => 'uri',
									'maxLength' => 200,
								),
								'type' => array(
									'type' => 'string',
									'enum' => array(
										'font/woff2',
										'font/ttf',
										'font/woff',
										'font/otf',
										'image/svg+xml',
										'application/vnd.ms-fontobject',
									),
								),
							),
						),
						'required' => true,
						'minItems' => 1,
						'maxItems' => 30,
					),
				),
			)
		);
	}
}

add_action( 'rest_api_init', 'the_modification_fonts_load_registration_rest_routes' );

if ( ! function_exists( 'the_modification_fonts_load_remove_inline_imports_css' ) ) {
	function the_modification_fonts_load_remove_inline_imports_css() : void {
		remove_action( 'wp_head', 'wp_print_font_faces', has_action( 'wp_head', 'wp_print_font_faces' ) );
	}
}

add_action( 'wp_head', 'the_modification_fonts_load_remove_inline_imports_css' );
