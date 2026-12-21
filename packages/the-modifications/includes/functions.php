<?php
if ( ! function_exists( 'the_modifications_get_image_endpoints' ) ) {
	function the_modifications_get_image_endpoints() : array {
		/*
		 * Screen Resolution (Q3 2023 - Q2 2024)"
		 * 360,21.84%
		 * 375,5.72%
		 * 384-385,6.63%
		 * 390-393,17.02%
		 * 412-414,12.91%
		 * 428-430,4.89%
		 * "Other",31.03%
		 */
		return array(
			// Mobile, here I think we need to create all x2.
			360, // 720 - PageSpeed (721 - I think one pixel can be neglected)
			375, // 750
			385, // 770
			393, // 786 - Tablet
			414, // 828
			430, // 860

			// Desktop, here I think we don’t need x2.
			1024,
			1280,
			1350, // - PageSpeed Desktop
			1366,
			1440,
			1536,
			1600,
			1920,
			2048,
			2560,
			3440,
			3840,
			4096,
		);
	}
}

if ( ! function_exists( 'the_modifications_get_image_max_width' ) ) {
	function the_modifications_get_image_max_width() : int {
		static $max_width = null;
		if ( null === $max_width ) {
			$endpoints = the_modifications_get_image_endpoints();

			$max_width = end( $endpoints );
		}

		return $max_width;
	}
}

if ( ! function_exists( 'the_modifications_id_map' ) ) {
	function the_modifications_id_map( string $id, bool $increment = false ) : string {
		static $id_map = array();

		if ( ! isset( $id_map[ $id ] ) ) {
			$id_map[ $id ] = 0;
		}

		if ( $increment ) {
			$id_map[ $id ] = ++$id_map[ $id ];
		}

		return $id . '-' . $id_map[ $id ];
	}
}

if ( ! function_exists( 'the_modifications_get_video_providers' ) ) {
	function the_modifications_get_video_providers() : array {
		return array(
			'youtube'   => array(
				'pattern'   => '~^.*(?:(?:youtu\.be/|v/|vi/|u/\w/|shorts/|video/)|(?:(?:watch)?\?vi?=|&vi?=))([^#&?]*).*~',
				'video_url' => 'https://www.youtube.com/embed/%2$s/?rel=0',
			),
			'youtu.be'   => array(
				'pattern'   => '~^.*(?:(?:youtu\.be/|v/|vi/|u/\w/|shorts/|video/)|(?:(?:watch)?\?vi?=|&vi?=))([^#&?]*).*~',
				'video_url' => 'https://www.youtube.com/embed/%2$s/?rel=0',
			),
			'vimeo'     => array(
				'pattern'   => '~(?:http|https)?:?/?/?(?:www\.)?(?:player\.)?vimeo\.com/(?:channels/(?:\w+/)?|groups/[^/]*/videos/|video/|)([a-z-0-9]+)(?:/([a-z-0-9]+)?)?(?:|/\?)~',
				'video_url' => array(
					'2' => 'https://player.vimeo.com/video/%2$s/?title=0&byline=0',
					'3' => 'https://player.vimeo.com/video/%2$s/?title=0&byline=0&h=%3$s',
				),
			),
			'loom'      => array(
				'pattern'   => '~(?:http|https)?:?/?/?(?:www\.)?loom\.com/(share|video)/([a-z-0-9]+)(?:|/\?)~',
				'video_url' => 'https://www.loom.com/video/%2$s/',
			),
			'instagram' => array(
				'pattern'   => '~(?:http|https)?:?/?/?(?:www\.)?instagram\.com/.+/(\w+)/?~',
				'video_url' => 'https://www.instagram.com/reel/%2$s/embed/',
			),
			'webm'      => array(
				'pattern'   => '~(.+\.webm)$~',
				'video_url' => '%1$s',
			),
			'mp4'       => array(
				'pattern'   => '~(.+\.mp4)$~',
				'video_url' => '%1$s',
			),
		);
	}
}

if ( ! function_exists( 'the_modifications_match_video_provider' ) ) {
	/**
	 * Checks a URL against the known video provider patterns (shared between
	 * add-video-popup and add-link-to-cover so both modules agree on what
	 * counts as "a video link").
	 *
	 * @return array{provider:string,embed_url:string,matches:array}|null
	 */
	function the_modifications_match_video_provider( string $href ) : ?array {
		if ( '' === $href ) {
			return null;
		}

		$video_providers = the_modifications_get_video_providers();

		if ( ! preg_match( '/' . implode( '|', array_keys( $video_providers ) ) . '|youtu.be/', $href ) ) {
			return null;
		}

		foreach ( $video_providers as $provider_name => $provider_data ) {
			if ( 'youtube' === $provider_name ) {
				$has_provider = str_contains( $href, $provider_name ) || str_contains( $href, 'youtu.be' );
			} else {
				$has_provider = str_contains( $href, $provider_name );
			}

			if ( ! $has_provider || ! preg_match( $provider_data['pattern'], $href, $matches ) ) {
				continue;
			}

			if ( is_array( $provider_data['video_url'] ) ) {
				$filled_matches = array_filter(
					$matches,
					static fn( $m ) => null !== $m && '' !== $m
				);

				$index            = count( $filled_matches );
				$video_url_format = $provider_data['video_url'][ (string) $index ] ?? '';
			} else {
				$video_url_format = $provider_data['video_url'];
			}

			if ( '' === $video_url_format ) {
				continue;
			}

			return array(
				'provider'  => $provider_name,
				'embed_url' => vsprintf( $video_url_format, $matches ),
				'matches'   => $matches,
			);
		}

		return null;
	}
}

function the_modifications_is_rest_api_request() : bool {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}

	$rest_prefix = trailingslashit( rest_get_url_prefix() );

	return str_contains( $_SERVER['REQUEST_URI'], $rest_prefix );
}
