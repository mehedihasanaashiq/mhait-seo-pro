<?php
/**
 * Plugin Name: MHAIT SEO Pro
 * Plugin URI:  https://mhait.com/
 * Description: A modular, fully open-source SEO toolkit for WordPress.
 * Version:     0.6.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author:      MHAIT
 * Author URI:  https://mhait.com/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: mhait-seo-pro
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MHAIT_SEO_PRO_VERSION', '0.6.0' );
define( 'MHAIT_SEO_PRO_FILE', __FILE__ );
define( 'MHAIT_SEO_PRO_PATH', plugin_dir_path( __FILE__ ) );
define( 'MHAIT_SEO_PRO_URL', plugin_dir_url( __FILE__ ) );
define( 'MHAIT_SEO_PRO_BASENAME', plugin_basename( __FILE__ ) );

require_once MHAIT_SEO_PRO_PATH . 'includes/Autoloader.php';

\MHAIT\SEOPro\Autoloader::register();

register_activation_hook(
	__FILE__,
	array( '\MHAIT\SEOPro\Core\Activator', 'activate' )
);

register_deactivation_hook(
	__FILE__,
	array( '\MHAIT\SEOPro\Core\Deactivator', 'deactivate' )
);

add_action(
	'plugins_loaded',
	static function () {
		\MHAIT\SEOPro\Core\Plugin::instance()->boot();
	},
	10
);
