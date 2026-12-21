<?php

/**
 * Theme Configurator CSS Parser
 *
 * Parses CSS variables from Theme Configurator block and converts them to structured array.
 * Follows WordPress coding standards and best practices.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class The_Theme_Configurator_CSS_To_Schemes {

	/**
	 * Extract the Theme Configurator CSS block from file content.
	 *
	 * @param string $content The file content to search in.
	 *
	 * @return string|null The CSS block content or null if not found.
	 */
	private static function extract_theme_configurator_block( string $content ) : ?string {
		if ( preg_match( '/\/\*\* The Theme Configurator Start \*\/(.*?)\/\*\* The Theme Configurator End \*\//s', $content, $matches ) ) {
			return $matches[1];
		}

		return null;
	}

	/**
	 * Parse CSS variables from the Theme Configurator block.
	 *
	 * @param string $css_block The CSS block content.
	 *
	 * @return array Structured array of schemes and their properties.
	 */
	private static function parse_css_variables( string $css_block ) : array {
		$schemes = array();

		if ( ! preg_match_all( '/:root\s+{([^}]+)}/', $css_block, $roots, PREG_SET_ORDER ) ) {
			return $schemes;
		}

		foreach ( $roots as $root ) {
			if ( ! preg_match_all( '/--wp--custom--color--([a-zA-Z0-9-]+)\s*:\s*([^;]+)/', $root[1], $matches, PREG_SET_ORDER ) ) {
				continue;
			}

			$scheme_key = 'root';

			foreach ( $matches as $match ) {
				$property = $match[1];
				if ( str_starts_with( $property, 'default' ) ) {
					continue;
				}

				$value               = trim( $match[2] );
				$camel_case_property = self::convert_to_camel_case( $property );

				$schemes[ $scheme_key ][ $camel_case_property ] = $value;
			}
		}

		if ( ! preg_match_all( '/.is-style-([^{]+){([^}]+)}/', $css_block, $sections, PREG_SET_ORDER ) ) {
			return $schemes;
		}

		foreach ( $sections as $section ) {
			if ( ! preg_match_all( '/--wp--custom--color--([a-zA-Z0-9-]+)\s*:\s*([^;]+)/', $section[2], $matches, PREG_SET_ORDER ) ) {
				continue;
			}

			$scheme_key = self::determine_scheme_key( $section[1] );

			foreach ( $matches as $match ) {
				$property = $match[1];
				$value    = trim( $match[2] );
				if ( str_starts_with( $value, 'var(--wp--custom--color--default--' ) ) {
					continue;
				}

				$camel_case_property = self::convert_to_camel_case( $property );

				$schemes[ $scheme_key ][ $camel_case_property ] = $value;
			}
		}

		return $schemes;
	}

	/**
	 * Determine the scheme key based on the CSS variable value.
	 *
	 * @param string $value The CSS variable value.
	 *
	 * @return string The scheme key (root, section1, etc.).
	 */
	private static function determine_scheme_key( string $value ) : string {
		if ( preg_match( '/section-(\d+)/', $value, $section_match ) ) {
			return 'section' . $section_match[1];
		}

		return 'root';
	}

	/**
	 * Convert kebab-case property name to camelCase.
	 *
	 * @param string $property The property name in kebab-case.
	 *
	 * @return string The property name in camelCase.
	 */
	private static function convert_to_camel_case( string $property ) : string {
		if ( ! str_contains( $property, '-' ) ) {
			return $property;
		}

		return preg_replace_callback(
			'/-+([a-z0-9])/',
			static function ( $matches ) {
				return strtoupper( $matches[1] );
			},
			$property
		);
	}

	/**
	 * Parse Theme Configurator CSS from string and return structured data.
	 *
	 * @param string $css_string CSS string.
	 *
	 * @return array|null Structured schemes data or null on failure.
	 **/
	public static function parse_css( string $css_string ) : ?array {
		$css_block = self::extract_theme_configurator_block( $css_string );
		if ( $css_block === null ) {
			return null;
		}

		return self::parse_css_variables( $css_block );
	}
}
