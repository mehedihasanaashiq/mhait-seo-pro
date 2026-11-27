<?php
/**
 * Capability helpers.
 *
 * @package MHAIT\SEOPro\Security
 */

namespace MHAIT\SEOPro\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Capability {

	/**
	 * Capability required to manage plugin settings.
	 *
	 * @return string
	 */
	public static function manage() {
		/**
		 * Filter the capability required to manage MHAIT SEO Pro.
		 *
		 * @param string $capability WordPress capability.
		 */
		return apply_filters( 'mhait_seo_pro/manage_capability', 'manage_options' );
	}

	/**
	 * Check whether the current user can manage the plugin.
	 *
	 * @return bool
	 */
	public static function current_user_can_manage() {
		return current_user_can( self::manage() );
	}
}
