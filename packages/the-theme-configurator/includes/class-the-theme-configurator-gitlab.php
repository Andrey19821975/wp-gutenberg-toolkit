<?php
/**
 * GitLab API client — commits changed theme files after saving.
 *
 * Stores settings in wp_options under 'the_theme_configurator_gitlab'.
 * Option shape:
 *   {
 *     "url":    "https://gitlab.example.com",   // no trailing slash
 *     "token":  "glpat-xxxxxxxxxxxxxxxxxxxx",
 *     "project": "42",                           // numeric project ID or "namespace/repo"
 *     "branch": "main"
 *   }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class The_Theme_Configurator_GitLab {

	private const OPTION_KEY = 'the_theme_configurator_gitlab';

	// -------------------------------------------------------------------------
	// Settings helpers
	// -------------------------------------------------------------------------

	public static function get_settings(): array {
		$defaults = array(
			'url'     => '',
			'token'   => '',
			'project' => '',
			'branch'  => 'main',
		);

		$saved = get_option( self::OPTION_KEY, array() );

		return array_merge( $defaults, is_array( $saved ) ? $saved : array() );
	}

	public static function save_settings( array $settings ): void {
		$clean = array(
			'url'     => esc_url_raw( trim( $settings['url'] ?? '' ) ),
			'token'   => sanitize_text_field( trim( $settings['token'] ?? '' ) ),
			'project' => sanitize_text_field( trim( $settings['project'] ?? '' ) ),
			'branch'  => sanitize_text_field( trim( $settings['branch'] ?? 'main' ) ),
		);

		// Remove trailing slash from URL.
		$clean['url'] = rtrim( $clean['url'], '/' );

		update_option( self::OPTION_KEY, $clean, false );
	}

	public static function is_configured(): bool {
		$s = self::get_settings();
		return ! empty( $s['url'] ) && ! empty( $s['token'] ) && ! empty( $s['project'] );
	}

	// -------------------------------------------------------------------------
	// Core: commit files to GitLab
	// -------------------------------------------------------------------------

	/**
	 * Commit one or more files to GitLab via the Commits API.
	 *
	 * @param array  $files        Array of [ 'path' => string, 'content' => string ].
	 *                             'path' must be relative to the repository root.
	 * @param string $message      Commit message.
	 * @param string $author_name  Optional. Git author name (e.g. WP display name).
	 * @param string $author_email Optional. Git author email.
	 *
	 * @return true|WP_Error
	 */
	public static function commit_files( array $files, string $message = '', string $author_name = '', string $author_email = '' ): true|WP_Error {
		if ( ! self::is_configured() ) {
			return new WP_Error(
				'gitlab_not_configured',
				'GitLab integration is not configured.',
				array( 'status' => 500 )
			);
		}

		$s       = self::get_settings();
		$project = rawurlencode( $s['project'] );
		$url     = $s['url'] . '/api/v4/projects/' . $project . '/repository/commits';

		if ( empty( $message ) ) {
			$message = 'chore: update theme settings via Theme Configurator';
		}

		// Build actions array for the Commits API.
		$actions = array();
		foreach ( $files as $file ) {
			$actions[] = array(
				'action'   => 'update',  // 'create' falls back automatically via GitLab if file doesn't exist? No — we use 'update'. Use helper below.
				'file_path' => $file['path'],
				'content'  => $file['content'],
			);
		}

		// First, check which files already exist so we can use 'create' vs 'update'.
		$actions = self::resolve_actions( $s, $project, $actions );
		if ( is_wp_error( $actions ) ) {
			return $actions;
		}

		$payload = array(
			'branch'         => $s['branch'],
			'commit_message' => $message,
			'actions'        => $actions,
		);

		if ( '' !== $author_name ) {
			$payload['author_name'] = $author_name;
		}
		if ( '' !== $author_email ) {
			$payload['author_email'] = $author_email;
		}

		$body = wp_json_encode( $payload );

		$response = wp_remote_post(
			$url,
			array(
				'headers' => array(
					'PRIVATE-TOKEN' => $s['token'],
					'Content-Type'  => 'application/json',
				),
				'body'    => $body,
				'timeout' => 30,
			)
		);

		return self::parse_response( $response );
	}

	// -------------------------------------------------------------------------
	// Private helpers
	// -------------------------------------------------------------------------

	/**
	 * For each action, check if the file exists in the repo and set the correct action type.
	 *
	 * @param array  $settings Parsed settings.
	 * @param string $project  URL-encoded project ID / path.
	 * @param array  $actions  Actions to resolve.
	 *
	 * @return array|WP_Error
	 */
	private static function resolve_actions( array $settings, string $project, array $actions ): array|WP_Error {
		$branch   = rawurlencode( $settings['branch'] );
		$resolved = array();

		foreach ( $actions as $action ) {
			$file_path  = rawurlencode( $action['file_path'] );
			$check_url  = $settings['url'] . '/api/v4/projects/' . $project
				. '/repository/files/' . $file_path . '?ref=' . $branch;

			$response = wp_remote_get(
				$check_url,
				array(
					'headers' => array( 'PRIVATE-TOKEN' => $settings['token'] ),
					'timeout' => 15,
				)
			);

			if ( is_wp_error( $response ) ) {
				return $response;
			}

			$code = wp_remote_retrieve_response_code( $response );

			// 200 → file exists → update; 404 → new file → create.
			$action['action'] = ( 200 === (int) $code ) ? 'update' : 'create';
			$resolved[]       = $action;
		}

		return $resolved;
	}

	/**
	 * Parse a wp_remote_* response and return true or WP_Error.
	 */
	private static function parse_response( $response ): true|WP_Error {
		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 300 ) {
			$body    = wp_remote_retrieve_body( $response );
			$decoded = json_decode( $body, true );
			$message = $decoded['message'] ?? $body;

			return new WP_Error(
				'gitlab_api_error',
				sprintf( 'GitLab API error %d: %s', $code, $message ),
				array( 'status' => 500 )
			);
		}

		return true;
	}

	// -------------------------------------------------------------------------
	// Test connection
	// -------------------------------------------------------------------------

	/**
	 * Verify that the token can reach the project and the branch exists.
	 *
	 * @return true|WP_Error
	 */
	public static function test_connection(): true|WP_Error {
		if ( ! self::is_configured() ) {
			return new WP_Error(
				'gitlab_not_configured',
				'GitLab integration is not configured.',
				array( 'status' => 400 )
			);
		}

		$s       = self::get_settings();
		$project = rawurlencode( $s['project'] );
		$branch  = rawurlencode( $s['branch'] );
		$url     = $s['url'] . '/api/v4/projects/' . $project . '/repository/branches/' . $branch;

		$response = wp_remote_get(
			$url,
			array(
				'headers' => array( 'PRIVATE-TOKEN' => $s['token'] ),
				'timeout' => 15,
			)
		);

		return self::parse_response( $response );
	}
}
