<?php
/**
 * Environment compatibility checks.
 *
 * @package MHAIT\SEOPro\Compatibility
 */

namespace MHAIT\SEOPro\Compatibility;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Environment {

	/**
	 * Check whether the runtime meets the declared PHP minimum.
	 *
	 * @return bool
	 */
	public static function has_supported_php() {
		return version_compare( PHP_VERSION, '7.4', '>=' );
	}

	/**
	 * Check whether WordPress is at least the declared minimum.
	 *
	 * @return bool
	 */
	public static function has_supported_wordpress() {
		global $wp_version;
		return isset( $wp_version ) && version_compare( $wp_version, '6.2', '>=' );
	}
}
