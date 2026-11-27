<?php
/**
 * Nonce helpers for future admin actions.
 *
 * @package MHAIT\SEOPro\Security
 */

namespace MHAIT\SEOPro\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Nonce {

	/**
	 * Create a nonce for an action.
	 *
	 * @param string $action Nonce action.
	 * @return string
	 */
	public static function create( $action ) {
		return wp_create_nonce( self::normalize_action( $action ) );
	}

	/**
	 * Verify a nonce.
	 *
	 * @param string $nonce Nonce value.
	 * @param string $action Nonce action.
	 * @return bool
	 */
	public static function verify( $nonce, $action ) {
		if ( ! is_string( $nonce ) || '' === $nonce ) {
			return false;
		}

		return false !== wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), self::normalize_action( $action ) );
	}

	/**
	 * Normalize an action name.
	 *
	 * @param string $action Raw action.
	 * @return string
	 */
	private static function normalize_action( $action ) {
		return 'mhait_seo_pro_' . sanitize_key( $action );
	}
}
