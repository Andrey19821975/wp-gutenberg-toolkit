<?php
/**
 * Plugin Name: The Theme Configurator
 * Description: Provides a settings panel in the editor to configure theme.json.
 * Version: 1.0.0
 * Requires PHP: 8.0
 * Author: Andrii Grebenshchikov
 * Author URI: https://github.com/Andrey19821975
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: the-theme-configurator
 * Update URI: false
 *
 * @noinspection JsonEncodingApiUsageInspection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THE_THEME_CONFIGURATOR_FILE', wp_normalize_path( __FILE__ ) );
define( 'THE_THEME_CONFIGURATOR_PATH', plugin_dir_path( THE_THEME_CONFIGURATOR_FILE ) );
define( 'THE_THEME_CONFIGURATOR_URL', plugin_dir_url( THE_THEME_CONFIGURATOR_FILE ) );

require_once THE_THEME_CONFIGURATOR_PATH . 'includes/class-the-theme-configurator-gitlab.php';

if ( ! function_exists( 'the_theme_configurator_settings_page' ) ) {
	function the_theme_configurator_settings_page() : void {
		add_theme_page(
			'The Theme Configurator',
			'Configurator',
			'edit_theme_options',
			'the-theme-configurator-settings',
			'the_theme_configurator_settings_page_html'
		);
	}
}

add_action( 'admin_menu', 'the_theme_configurator_settings_page' );

if ( ! function_exists( 'the_theme_configurator_settings_page_html' ) ) {
	function the_theme_configurator_settings_page_html() : void {
		printf(
			'<h1>%s</h1><div class="the-theme-configurator-settings wrap">%s</div>',
			'The Theme Configurator',
			'Loading…'
		);
	}
}

if ( ! function_exists( 'the_theme_configurator_settings_page_enqueue_assets' ) ) {
	function the_theme_configurator_settings_page_enqueue_assets( string $admin_page ) : void {
		if ( 'appearance_page_the-theme-configurator-settings' !== $admin_page ) {
			return;
		}

		require_once THE_THEME_CONFIGURATOR_PATH . 'includes/class-the-theme-configurator-css-to-schemes.php';

		$asset_file_path = THE_THEME_CONFIGURATOR_PATH . 'build/runtime.asset.php';
		if ( file_exists( $asset_file_path ) ) {
			$asset_file = include $asset_file_path;

			wp_enqueue_script(
				'the-theme-configurator-runtime',
				THE_THEME_CONFIGURATOR_URL . 'build/runtime.js',
				$asset_file['dependencies'],
				$asset_file['version'],
				array(
					'strategy' => 'defer',
				)
			);
		}

		$asset_file_path = plugin_dir_path( __FILE__ ) . 'build/index.asset.php';
		if ( file_exists( $asset_file_path ) ) {
			$asset_file = include $asset_file_path;

			wp_enqueue_script(
				'the-theme-configurator',
				plugin_dir_url( __FILE__ ) . 'build/index.js',
				$asset_file['dependencies'],
				$asset_file['version'],
				array(
					'strategy' => 'defer',
				)
			);

			$global_settings = wp_get_global_settings();
			$global_css      = wp_get_global_stylesheet( array( 'custom-css' ) );

			$settings = array(
				'palette' => array(
					'contrast' => '#000000',
					'base'     => '#FFFFFF',
					'base-2'   => '',
					'base-3'   => '',
					'base-4'   => '',
					'accent-1' => '',
					'accent-2' => '',
					'accent-3' => '',
					'accent-4' => '',
					'accent-5' => '',
					'accent-6' => '',
				),
				'colors'  => $global_settings['custom']['color'] ?? array(),
				'blocks'  => array(),
				'schemes' => The_Theme_Configurator_CSS_To_Schemes::parse_css( $global_css ),
				'css'     => $global_css,
			);

			$colors = $global_settings['color']['palette']['theme'] ?? array();
			if ( $colors ) {
				$palette = array_column( $colors, 'color', 'slug' );
				foreach ( $settings['palette'] as $color_key => $color_value ) {
					if ( isset( $palette[ $color_key ] ) ) {
						$settings['palette'][ $color_key ] = $palette[ $color_key ];
					} elseif ( 'accent-1' === $color_key && isset( $palette['accent'] ) ) {
						$settings['palette'][ $color_key ] = $palette['accent'];
					}
				}
			}

			$gitlab_settings = The_Theme_Configurator_GitLab::get_settings();
			// Never expose the full token to the frontend — send only whether it's set.
			$gitlab_settings['token'] = ! empty( $gitlab_settings['token'] ) ? '**saved**' : '';

			wp_add_inline_script(
				'the-theme-configurator',
				'var theThemeConfiguratorSettings = ' . wp_json_encode( $settings ) . ';' .
				'var theThemeConfiguratorGitLab = ' . wp_json_encode( $gitlab_settings ) . ';',
				'before'
			);
		}
	}
}

add_action( 'admin_enqueue_scripts', 'the_theme_configurator_settings_page_enqueue_assets' );

function the_theme_configurator_register_rest_route() : void {
	register_rest_route(
		'the-theme-configurator/v1',
		'/update-theme-settings',
		array(
			'methods'             => 'POST',
			'callback'            => static function ( WP_REST_Request $request ) : WP_REST_Response|WP_Error {
				require_once THE_THEME_CONFIGURATOR_PATH . 'includes/class-the-theme-configurator-theme-json.php';

				$palette       = $request->get_param( 'palette' );
				$colors        = $request->get_param( 'colors' );
				$schemes       = $request->get_param( 'schemes' );
				$changed_files = array(); // Tracks every file written, for GitLab commit.

				$theme                 = wp_get_theme();
				$theme_and_user_config = new WP_Theme_JSON();

				$theme_config = wp_json_file_decode( $theme->get_file_path( 'theme.json' ), array( 'associative' => true ) );
				$theme_and_user_config->merge( new The_Theme_Configurator_Theme_JSON( $theme_config ) );

				$user_cpt = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( $theme, true );
				if ( array_key_exists( 'post_content', $user_cpt ) ) {
					/** @noinspection JsonEncodingApiUsageInspection */
					$user_config = json_decode( $user_cpt['post_content'], true );
					if ( is_array( $user_config ) ) {
						$theme_and_user_config->merge( new The_Theme_Configurator_Theme_JSON( $user_config, 'custom' ) );
					}
				}

				$data = $theme_and_user_config->get_data();

				$id = $user_cpt['ID'] ?? null;
				if ( ! $id ) {
					return new WP_Error(
						'global_styles_post_id',
						'Global styles post ID not found.',
						array( 'status' => 500 )
					);
				}

				$global_styles_post = get_post( $id );
				if ( ! $global_styles_post ) {
					return new WP_Error(
						'global_styles_post_id',
						'Global styles post not found.',
						array( 'status' => 500 )
					);
				}

				$existing_config = json_decode( $global_styles_post->post_content, true );

				if ( empty( $existing_config['settings'] ) ) {
					$existing_config['settings'] = array();
				}
				if ( empty( $existing_config['settings']['color'] ) ) {
					$existing_config['settings']['color'] = array();
				}
				if ( empty( $existing_config['settings']['color']['palette'] ) ) {
					$existing_config['settings']['color']['palette'] = array();
				}
				if ( empty( $existing_config['settings']['color']['palette']['theme'] ) ) {
					$existing_config['settings']['color']['palette']['theme'] = array();
				}
				if ( empty( $existing_config['styles'] ) ) {
					$existing_config['styles'] = array();
				}
				if ( empty( $existing_config['styles']['css'] ) ) {
					$existing_config['styles']['css'] = trim( preg_replace( '~\R~', "\n", $theme_config['styles']['css'] ?? '' ) );
				}
				$new_config      = $existing_config;

				$theme_json_path = get_stylesheet_directory() . '/theme.json';
				$theme_data      = wp_json_file_decode( $theme_json_path ) ?? new stdClass();

				if ( ! isset( $theme_data->settings ) ) {
					$theme_data->settings = new stdClass();
				}
				if ( ! isset( $theme_data->settings->custom ) ) {
					$theme_data->settings->custom = new stdClass();
				}
				if ( ! isset( $theme_data->settings->custom->color ) ) {
					$theme_data->settings->custom->color = new stdClass();
				}

				// Palette
				$css_palette     = '';
				$css_fallback    = '';
				$css_root        = '';
				$css_schemes     = '';
				$fallback_colors = array();
				$new_palette     = array();
				$old_palette     = $existing_config['settings']['color']['palette']['theme'];
				$slugs           = array_column( $old_palette, 'slug' );
				foreach ( $palette as $color_key => $color_settings ) {
					while ( in_array( $color_key, $slugs, true ) ) {
						$index = array_search( $color_key, $slugs, true );
						unset( $old_palette[ $index ], $slugs[ $index ] );
					}

					if ( ! empty( $color_settings['color'] ) ) {
						$new_palette[] = array(
							'name'  => $color_settings['name'],
							'slug'  => $color_settings['slug'],
							'color' => $color_settings['color'],
						);
					} else {
						$parts    = explode( '-', $color_settings['slug'] );
						$number   = (int) end( $parts );
						$name     = '--wp--preset--color--' . $color_settings['slug'];
						$fallback = 'unset';

						if ( str_contains( $color_settings['slug'], 'base-' ) ) {
							if ( 2 === $number ) {
								$fallback = '--wp--preset--color--base';
							} else {
								$fallback = '--wp--preset--color--base-' . ( $number - 1 );
							}
						} elseif ( str_contains( $color_settings['slug'], 'accent-' ) ) {
							if ( 1 === $number ) {
								$fallback = '--wp--preset--color--contrast';
							} else {
								$fallback = '--wp--preset--color--accent-' . ( $number - 1 );
							}
						}

						$css_fallback .= "\t" . $name . ': var(' . $fallback . ');' . PHP_EOL;

						$fallback_colors[ $color_settings['slug'] ] = $fallback;
					}

					$css_palette .= '.has-' . $color_key . '-color{color:var(--wp--custom--color--' . $color_key . '-text)!important;}' . PHP_EOL;
					$css_palette .= '.has-' . $color_key . '-background-color:not(.wp-block-cover__background){background-color:var(--wp--custom--color--' . $color_key . '-background)!important;}' . PHP_EOL;
					$css_palette .= '.has-' . $color_key . '-border-color{border-color:var(--wp--custom--color--' . $color_key . '-border)!important;}' . PHP_EOL;
					$css_palette .= '.has-' . $color_key . '-background-color:not(.has-text-color){color:var(--wp--custom--color--' . $color_key . '-contrast)!important;}' . PHP_EOL;

					// todo: I don't think we need hover colors.
					//$css_palette .= "\t" . '.has-' . $color_key . '-background-color:not(.has-text-color) a:where(:hover,:focus){color:var(--wp--custom--color--' . $color_key . '-contrast-hover)!important;}' . PHP_EOL;
				}

				// Colors
				$new_colors   = array();
				$default_vars = array();
				$old_colors   = $theme_data->settings->custom->color;
				foreach ( $colors as $color_key => $color_settings ) {
					if ( isset( $old_colors->$color_key ) ) {
						unset( $old_colors->$color_key );
					}

					$new_colors[ $color_key ] = ! empty( $fallback_colors[ $color_key ] ) ? $fallback_colors[ $color_key ] : $color_settings['color'];
				}

				$theme_data->settings->custom->color = (object) array_merge( $new_colors, (array) $old_colors );

				// Schemes
				foreach ( $schemes as $key => $scheme ) {
					if ( 'root' === $key ) {
						foreach ( $scheme['colors'] as $color_key => $color_settings ) {
							$variable = '--wp--custom--color--' . the_theme_configurator_wp_to_kebab_case( $color_key );
							if ( 'var(' . $variable . ')' !== $color_settings['color'] ) {
								$css_root .= sprintf(
									"\t" . '%s: %s;' . PHP_EOL,
									$variable,
									$color_settings['color']
								);
							}
						}
					} else {
						$slug = the_theme_configurator_wp_to_kebab_case( $key );
						$file = preg_replace_callback(
							'/-(\d)$/',
							static fn( $matches ) => '-' . str_pad( $matches[1], 2, '0', STR_PAD_LEFT ),
							$slug
						);

						$json_path = get_stylesheet_directory() . '/styles/sections/' . $file . '.json';
						$has_json  = file_exists( $json_path );

						$parts  = explode( '-', $slug );
						$css_schemes .= '.is-style-' . $slug . ' {' . PHP_EOL;
						foreach ( $scheme['colors'] as $color_key => $color_settings ) {
							$variable = '--wp--custom--color--' . the_theme_configurator_wp_to_kebab_case( $color_key );
							if ( 'var(' . $variable . ')' === $color_settings['color'] ) {
								$default_vars[ $variable ] = str_replace( 'color--', 'color--default--', $variable );
								$css_schemes .= sprintf(
									"\t" . '%s: var(%s);' . PHP_EOL,
									$variable,
									$default_vars[ $variable ]
								);
							} else {
								$css_schemes .= sprintf(
									"\t" . '%s: %s;' . PHP_EOL,
									$variable,
									$color_settings['color']
								);
							}
						}
						$css_schemes .= "\t" . 'background-color: var(--wp--custom--color--background);' . PHP_EOL;
						$css_schemes .= "\t" . 'color: var(--wp--custom--color--text);' . PHP_EOL;
						$css_schemes .= '}' . PHP_EOL;

						$default_data = array(
							'blockTypes' => array(
								'core/group',
								'core/cover',
								'core/details',
								'core/accordion',
								'core/accordion-item',
								'core/accordion-heading',
								'core/accordion-panel',
								'core/columns',
								'core/column',
								'the-builder/slider',
								'the-builder/slide',
							),
							'styles'     => array(
								'css' => '', // This is necessary for the style to be considered not empty.
							),
						);

						$file_data = array(
							'$schema' => 'https://schemas.wp.org/wp/6.7/theme.json',
							'version' => 3,
							'slug'    => $slug,
							'title'   => $scheme['title'],
						);

						if ( $has_json ) {
							$file_data               = wp_json_file_decode( $json_path, array( 'associative' => true ) );
							$file_data['blockTypes'] = array_unique( array_merge( $default_data['blockTypes'], $file_data['blockTypes'] ) );
						} else {
							$file_data += $default_data;
						}

						$new_json_content = wp_json_encode( $file_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
						$new_json_content = preg_replace( '~(?:^|\G)\h{4}~m', "\t", $new_json_content );

						// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
						$write_result = file_put_contents( $json_path, $new_json_content );
						if ( false === $write_result ) {
							return new WP_Error(
								'write_error',
								'Could not write to ' . $json_path . '.',
								array( 'status' => 500 )
							);
						}
						$changed_files[] = $json_path;
					}
				}

				// Buttons
				$buttons = array(
					'accent-1',
					'accent-2',
					'accent-3',
					'accent-4',
					'accent-5',
					'accent-6',
				);

				foreach ( $buttons as $slug ) {
					$file = get_stylesheet_directory() . '/styles/blocks/button-02-' . $slug . '.json';
					if ( file_exists( $file ) ) {
						if ( ! isset( $palette[ $slug ] ) ) {
							// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
							unlink( $file );
						}
					} elseif ( isset( $palette[ $slug ] ) ) {
						$data = array(
							'$schema'    => 'https://schemas.wp.org/wp/6.7/theme.json',
							'version'    => 3,
							'slug'       => $slug,
							'title'      => $palette[ $slug ]['name'],
							'blockTypes' => array( 'core/button' ),
							'styles'     => array(
								'css' => '',
							),
						);
						$json  = wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
						$json  = preg_replace( '~(?:^|\G)\h{4}~m', "\t", $json );

						// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
						$write_result = file_put_contents( $file, $json );
						if ( false === $write_result ) {
							return new WP_Error(
								'write_error',
								'Could not write to ' . $file . '.',
								array( 'status' => 500 )
							);
						}
						$changed_files[] = $file;
					}
				}

				$css = '/** The Theme Configurator Start */' . PHP_EOL;
				$css .= ':root {' . PHP_EOL;
				if ( $css_fallback ) {
					$css .= "\t" . '/** Fallback colors - colors that are not in the palette, take the color of the previous color. */' . PHP_EOL;
					$css .= $css_fallback;
				}
				if ( $css_root ) {
					$css .= "\t" . '/** Default color scheme variables */' . PHP_EOL;
					$css .= $css_root;
				}

				if ( $default_vars ) {
					$css .= "\t" . '/** Default variables */' . PHP_EOL;
					foreach ( $default_vars as $variable_scheme => $variable_default ) {
						$css .= sprintf(
							"\t" . '%s: var(%s);' . PHP_EOL,
							$variable_default,
							$variable_scheme
						);
					}
				}
				$css .= '}' . PHP_EOL;
				$css .= '/** Applying scheme colors to hand-styled elements. */' . PHP_EOL;
				$css .= $css_palette . PHP_EOL;
				$css .= $css_schemes;

				// CSS
				$css_file_path = THE_THEME_CONFIGURATOR_PATH . 'styles.css';
				if ( file_exists( $css_file_path ) ) {
					// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					$css .= file_get_contents( $css_file_path );
				}

				$css .= '/** The Theme Configurator End */' . PHP_EOL;

				$existing_css = $existing_config['styles']['css'];

				if (
					str_contains( $existing_css, '/** The Theme Configurator Start */' ) &&
					str_contains( $existing_css, '/** The Theme Configurator End */' )
				) {
					$new_css = preg_replace(
						'~/\*\* The Theme Configurator Start \*/.+/\*\* The Theme Configurator End \*/~s',
						$css,
						$existing_css
					);
				} else {
					$new_css = $existing_css . "\n" . $css;
				}

				$sort = static function ( $item ) {
					$item = (array) $item;
					ksort( $item );
					return $item;
				};

				// Save database Global Styles
				$new_config['styles']['css'] = trim( preg_replace( '~\R~', "\n", $new_css ) );
				$new_config['settings']['color']['palette']['theme'] = array_map( $sort, array_merge( $new_palette, $old_palette ) );

				$global_styles_post->post_content = wp_json_encode( $new_config );

				$post_id = wp_update_post( wp_slash( (array) $global_styles_post ), true, false );

				if ( is_wp_error( $post_id ) ) {
					if ( 'db_update_error' === $post_id->get_error_code() ) {
						$post_id->add_data( array( 'status' => 500 ) );
					} else {
						$post_id->add_data( array( 'status' => 400 ) );
					}

					return $post_id;
				}

				// Save file theme.json
				$theme_data->settings->custom->color = array_map( $sort, array( $theme_data->settings->custom->color ) )[0];

				$new_json_content = wp_json_encode( $theme_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
				$new_json_content = preg_replace( '~(?:^|\G)\h{4}~m', "\t", $new_json_content );

				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
				$write_result = file_put_contents( $theme_json_path, $new_json_content );
				if ( false === $write_result ) {
					return new WP_Error(
						'write_error',
						'Could not write to theme.json. Check the file\'s write permissions.',
						array( 'status' => 500 )
					);
				}

				// sd( $new_json_content );

				// Track theme.json itself.
				$changed_files[] = $theme_json_path;

				// Notify GitLab integration about the files that were written.
				do_action( 'the_theme_configurator_after_save', $changed_files );

				return new WP_REST_Response(
					array(
						'success' => true,
						'message' => 'The file theme.json was successfully updated.',
					),
					200
				);
			},
			'permission_callback' => static fn() => current_user_can( 'edit_theme_options' ),
		)
	);
}

add_action( 'rest_api_init', 'the_theme_configurator_register_rest_route' );


function the_theme_configurator_wp_to_kebab_case( $input_string ) : string {
	// Ignore the camelCase names for variables so the names are the same as lodash so comparing and porting new changes is easier.
	// phpcs:disable WordPress.NamingConventions.ValidVariableName.VariableNotSnakeCase

	/*
	 * Some notable things we've removed compared to the lodash version are:
	 *
	 * - non-alphanumeric characters: rsAstralRange, rsEmoji, etc.
	 * - the groups that processed the apostrophe, as it's removed before passing the string to preg_match: rsApos, rsOptContrLower, and rsOptContrUpper
	 *
	 */

	/** Used to compose Unicode character classes. */
	$rsLowerRange       = 'a-z\\xdf-\\xf6\\xf8-\\xff';
	$rsNonCharRange     = '\\x00-\\x2f\\x3a-\\x40\\x5b-\\x60\\x7b-\\xbf';
	$rsPunctuationRange = '\\x{2000}-\\x{206f}';
	$rsSpaceRange       = ' \\t\\x0b\\f\\xa0\\x{feff}\\n\\r\\x{2028}\\x{2029}\\x{1680}\\x{180e}\\x{2000}\\x{2001}\\x{2002}\\x{2003}\\x{2004}\\x{2005}\\x{2006}\\x{2007}\\x{2008}\\x{2009}\\x{200a}\\x{202f}\\x{205f}\\x{3000}';
	$rsUpperRange       = 'A-Z\\xc0-\\xd6\\xd8-\\xde';
	$rsBreakRange       = $rsNonCharRange . $rsPunctuationRange . $rsSpaceRange;

	/** Used to compose unicode capture groups. */
	$rsBreak  = '[' . $rsBreakRange . ']';
	$rsDigits = '\\d+'; // The last lodash version in GitHub uses a single digit here and expands it when in use.
	$rsLower  = '[' . $rsLowerRange . ']';
	$rsMisc   = '[^' . $rsBreakRange . $rsDigits . $rsLowerRange . $rsUpperRange . ']';
	$rsUpper  = '[' . $rsUpperRange . ']';

	/** Used to compose unicode regexes. */
	$rsMiscLower = '(?:' . $rsLower . '|' . $rsMisc . ')';
	$rsMiscUpper = '(?:' . $rsUpper . '|' . $rsMisc . ')';
	$rsOrdLower  = '\\d*(?:1st|2nd|3rd|(?![123])\\dth)(?=\\b|[A-Z_])';
	$rsOrdUpper  = '\\d*(?:1ST|2ND|3RD|(?![123])\\dTH)(?=\\b|[a-z_])';

	$regexp = '/' . implode(
		'|',
		array(
			$rsUpper . '?' . $rsLower . '+' . '(?=' . implode( '|', array( $rsBreak, $rsUpper, '$' ) ) . ')',
			$rsMiscUpper . '+' . '(?=' . implode( '|', array( $rsBreak, $rsUpper . $rsMiscLower, '$' ) ) . ')',
			$rsUpper . '?' . $rsMiscLower . '+',
			$rsUpper . '+',
			$rsOrdUpper,
			$rsOrdLower,
			$rsDigits,
		)
	) . '/u';

	preg_match_all( $regexp, str_replace( "'", '', $input_string ), $matches );

	return strtolower( implode( '-', $matches[0] ) );
	// phpcs:enable WordPress.NamingConventions.ValidVariableName.VariableNotSnakeCase
}

// =============================================================================
// GitLab REST endpoints
// =============================================================================

add_action(
	'rest_api_init',
	function () : void {

		// GET /the-theme-configurator/v1/gitlab-settings
		register_rest_route(
			'the-theme-configurator/v1',
			'/gitlab-settings',
			array(
				'methods'             => 'GET',
				'callback'            => static function () : WP_REST_Response {
					$settings = The_Theme_Configurator_GitLab::get_settings();
					// Mask the token — only tell the client whether it's saved.
					$settings['token'] = ! empty( $settings['token'] ) ? '**saved**' : '';
					return new WP_REST_Response( $settings, 200 );
				},
				'permission_callback' => static fn() => current_user_can( 'edit_theme_options' ),
			)
		);

		// POST /the-theme-configurator/v1/gitlab-settings
		register_rest_route(
			'the-theme-configurator/v1',
			'/gitlab-settings',
			array(
				'methods'             => 'POST',
				'callback'            => static function ( WP_REST_Request $request ) : WP_REST_Response|WP_Error {
					$url     = $request->get_param( 'url' );
					$token   = $request->get_param( 'token' );
					$project = $request->get_param( 'project' );
					$branch  = $request->get_param( 'branch' );

					$current = The_Theme_Configurator_GitLab::get_settings();

					// '**saved**' means the client didn't change the token — keep existing.
					if ( '**saved**' === $token ) {
						$token = $current['token'];
					}

					The_Theme_Configurator_GitLab::save_settings(
						array(
							'url'     => $url,
							'token'   => $token,
							'project' => $project,
							'branch'  => $branch,
						)
					);

					return new WP_REST_Response( array( 'success' => true ), 200 );
				},
				'permission_callback' => static fn() => current_user_can( 'edit_theme_options' ),
			)
		);

		// POST /the-theme-configurator/v1/gitlab-test
		register_rest_route(
			'the-theme-configurator/v1',
			'/gitlab-test',
			array(
				'methods'             => 'POST',
				'callback'            => static function () : WP_REST_Response|WP_Error {
					$result = The_Theme_Configurator_GitLab::test_connection();
					if ( is_wp_error( $result ) ) {
						return $result;
					}
					return new WP_REST_Response( array( 'success' => true, 'message' => 'Connection successful.' ), 200 );
				},
				'permission_callback' => static fn() => current_user_can( 'edit_theme_options' ),
			)
		);
	}
);

// =============================================================================
// GitLab commit hook — fires after update-theme-settings saves files
// =============================================================================

/**
 * Collect all theme files that were changed during a save request and commit them to GitLab.
 * Called at the end of the update-theme-settings REST callback via do_action().
 *
 * @param string[] $changed_files Absolute server paths of files that were written.
 */
function the_theme_configurator_gitlab_commit( array $changed_files ) : void {
	if ( ! The_Theme_Configurator_GitLab::is_configured() ) {
		return;
	}

	if ( empty( $changed_files ) ) {
		return;
	}

	$wp_user    = wp_get_current_user();
	$author_name  = $wp_user->display_name ?? '';
	$author_email = $wp_user->user_email   ?? '';

	// We need paths relative to the repository root.
	// Heuristic: strip everything up to and including /wp-content/.
	$files_payload = array();
	foreach ( $changed_files as $abs_path ) {
		$abs_path = wp_normalize_path( $abs_path );

		// Try to derive a repo-relative path from ABSPATH.
		$abspath_normalized = wp_normalize_path( ABSPATH );
		if ( str_starts_with( $abs_path, $abspath_normalized ) ) {
			$rel_path = ltrim( substr( $abs_path, strlen( $abspath_normalized ) ), '/' );
		} else {
			// Fallback: use the full path — may not work but is better than nothing.
			$rel_path = $abs_path;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$content = file_get_contents( $abs_path );
		if ( false === $content ) {
			continue;
		}

		$files_payload[] = array(
			'path'    => $rel_path,
			'content' => $content,
		);
	}

	if ( empty( $files_payload ) ) {
		return;
	}

	The_Theme_Configurator_GitLab::commit_files(
		$files_payload,
		'chore: update theme settings via Theme Configurator',
		$author_name,
		$author_email
	);
}

add_action( 'the_theme_configurator_after_save', 'the_theme_configurator_gitlab_commit' );
