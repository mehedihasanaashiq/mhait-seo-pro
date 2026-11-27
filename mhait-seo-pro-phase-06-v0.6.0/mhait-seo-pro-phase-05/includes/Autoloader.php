<?php
/** Lightweight PSR-4 autoloader for MHAIT SEO Pro. */
namespace MHAIT\SEOPro;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class Autoloader {
    public static function register() { spl_autoload_register( array( __CLASS__, 'autoload' ) ); }
    public static function autoload( $class ) {
        $prefix = __NAMESPACE__ . '\\';
        if ( 0 !== strpos( $class, $prefix ) ) { return; }
        $relative = substr( $class, strlen( $prefix ) );
        $file = MHAIT_SEO_PRO_PATH . 'includes/' . str_replace( '\\', '/', $relative ) . '.php';
        if ( is_readable( $file ) ) { require_once $file; }
    }
}
