<?php
/** Setup wizard and global SEO configuration module. */
namespace MHAIT\SEOPro\Modules;
use MHAIT\SEOPro\Security\Capability;
if ( ! defined( 'ABSPATH' ) ) { exit; }
final class SetupWizardModule implements ModuleInterface {
    const OPTION = 'mhait_seo_pro_settings';
    public function get_id() { return 'setup-wizard'; }
    public function register() { add_action( 'admin_post_mhait_seo_pro_save_setup', array( $this, 'save_setup' ) ); }
    public static function defaults() {
        return array(
            'site_type' => 'organization', 'site_name' => get_bloginfo( 'name' ),
            'alternate_name' => '', 'logo_url' => '', 'organization_name' => get_bloginfo( 'name' ),
            'homepage_title' => '', 'homepage_description' => get_bloginfo( 'description' ),
            'title_template' => '%title% %sep% %sitename%', 'separator' => '-',
            'canonical_enabled' => 1, 'robots_index' => 1, 'robots_follow' => 1,
            'og_enabled' => 1, 'twitter_card' => 'summary_large_image', 'setup_completed' => 0,
        );
    }
    public static function get_settings() {
        $saved = get_option( self::OPTION, array() );
        return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
    }
    public function save_setup() {
        if ( ! current_user_can( Capability::manage() ) ) { wp_die( esc_html__( 'You do not have permission to change these settings.', 'mhait-seo-pro' ) ); }
        check_admin_referer( 'mhait_seo_pro_save_setup', 'mhait_seo_pro_nonce' );
        $input = isset( $_POST['mhait_seo'] ) && is_array( $_POST['mhait_seo'] ) ? wp_unslash( $_POST['mhait_seo'] ) : array();
        $old = self::get_settings();
        $clean = $old;
        $clean['site_type'] = isset( $input['site_type'] ) && in_array( $input['site_type'], array( 'organization', 'person', 'online_store', 'news', 'blog', 'other' ), true ) ? sanitize_key( $input['site_type'] ) : 'organization';
        foreach ( array( 'site_name', 'alternate_name', 'organization_name', 'homepage_title', 'separator' ) as $key ) { $clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : ''; }
        $clean['homepage_description'] = isset( $input['homepage_description'] ) ? sanitize_textarea_field( $input['homepage_description'] ) : '';
        $clean['title_template'] = isset( $input['title_template'] ) ? sanitize_text_field( $input['title_template'] ) : '%title% %sep% %sitename%';
        $clean['logo_url'] = isset( $input['logo_url'] ) ? esc_url_raw( $input['logo_url'] ) : '';
        foreach ( array( 'canonical_enabled', 'robots_index', 'robots_follow', 'og_enabled' ) as $key ) { $clean[ $key ] = isset( $input[ $key ] ) ? 1 : 0; }
        $clean['twitter_card'] = isset( $input['twitter_card'] ) && in_array( $input['twitter_card'], array( 'summary', 'summary_large_image' ), true ) ? $input['twitter_card'] : 'summary_large_image';
        $clean['setup_completed'] = 1;
        update_option( self::OPTION, $clean, false );
        $redirect = isset( $input['return_page'] ) && 'general' === $input['return_page'] ? 'mhait-seo-general' : 'mhait-seo-setup';
        wp_safe_redirect( add_query_arg( 'settings-updated', '1', admin_url( 'admin.php?page=' . $redirect ) ) );
        exit;
    }
}
