<?php
/**
 * Input validation and sanitization helpers.
 *
 * @package MHAIT\SEOPro\Security
 */

namespace MHAIT\SEOPro\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Input {

	/**
	 * Sanitize a plain text value.
	 *
	 * @param mixed $value Input value.
	 * @return string
	 */
	public static function text( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return sanitize_text_field( (string) $value );
	}

	/**
	 * Sanitize a URL.
	 *
	 * @param mixed $value Input value.
	 * @return string
	 */
	public static function url( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return esc_url_raw( (string) $value );
	}

	/**
	 * Sanitize a key.
	 *
	 * @param mixed $value Input value.
	 * @return string
	 */
	public static function key( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return sanitize_key( (string) $value );
	}
}
