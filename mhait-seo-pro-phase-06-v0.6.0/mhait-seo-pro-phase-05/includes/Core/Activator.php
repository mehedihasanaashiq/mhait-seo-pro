<?php
/**
 * Activation routines.
 *
 * @package MHAIT\SEOPro\Core
 */

namespace MHAIT\SEOPro\Core;

use MHAIT\SEOPro\Database\Migrator;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Activator {

	/**
	 * Run on plugin activation.
	 *
	 * Keep activation lightweight and avoid network requests.
	 *
	 * @return void
	 */
	public static function activate() {
		add_option( 'mhait_seo_pro_version', MHAIT_SEO_PRO_VERSION, '', false );
		add_option( 'mhait_seo_pro_schema_version', '1', '', false );
		add_option( 'mhait_seo_pro_activated_at', time(), '', false );

		Migrator::run();

		do_action( 'mhait_seo_pro/activated' );
	}
}
