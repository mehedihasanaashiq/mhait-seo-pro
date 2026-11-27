<?php
/**
 * URL helpers.
 *
 * @package MHAIT\SEOPro\Helpers
 */

namespace MHAIT\SEOPro\Helpers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Url {

	/**
	 * Get the canonical home URL for the current site.
	 *
	 * @return string
	 */
	public static function home() {
		return esc_url_raw( home_url( '/' ) );
	}

	/**
	 * Check whether a URL uses HTTPS.
	 *
	 * @param string $url URL to inspect.
	 * @return bool
	 */
	public static function uses_https( $url ) {
		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
		return 'https' === strtolower( (string) $scheme );
	}
}
