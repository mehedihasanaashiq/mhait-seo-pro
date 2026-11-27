<?php
/** Deactivation routines. */
namespace MHAIT\SEOPro\Core;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Deactivator {
    public static function deactivate() {
        // Keep settings and user data on deactivation. No rewrite rules are registered yet.
        do_action( 'mhait_seo_pro/deactivated' );
    }
}
