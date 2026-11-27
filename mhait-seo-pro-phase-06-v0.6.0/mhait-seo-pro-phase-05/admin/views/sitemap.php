<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$settings = \MHAIT\SEOPro\Modules\SitemapModule::get_settings();
$post_types = get_post_types( array( 'public' => true ), 'objects' );
unset( $post_types['attachment'] );
$taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
$sitemap_url = home_url( '/mhait-sitemap.xml' );
?>
<div class="wrap mhait-seo-wrap">
	<h1><?php esc_html_e( 'XML Sitemap', 'mhait-seo-pro' ); ?></h1>
	<p><?php esc_html_e( 'Help search engines discover your public, indexable content.', 'mhait-seo-pro' ); ?></p>
	<?php if ( isset( $_GET['sitemap-updated'] ) ) : ?><div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Sitemap settings saved.', 'mhait-seo-pro' ); ?></p></div><?php endif; ?>
	<div class="mhait-seo-card">
		<h2><?php esc_html_e( 'Your Sitemap', 'mhait-seo-pro' ); ?></h2>
		<p><a href="<?php echo esc_url( $sitemap_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $sitemap_url ); ?></a></p>
		<p class="description"><?php esc_html_e( 'Open the sitemap in a new tab to verify its XML output. The Sitemap directive is also added to the virtual robots.txt when your site is public.', 'mhait-seo-pro' ); ?></p>
	</div>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mhait_seo_pro_save_sitemap">
		<?php wp_nonce_field( 'mhait_seo_pro_save_sitemap', 'mhait_seo_pro_sitemap_nonce' ); ?>
		<div class="mhait-seo-card">
			<h2><?php esc_html_e( 'General Settings', 'mhait-seo-pro' ); ?></h2>
			<label><input type="checkbox" name="mhait_sitemap[enabled]" value="1" <?php checked( $settings['enabled'] ); ?>> <?php esc_html_e( 'Enable XML Sitemap', 'mhait-seo-pro' ); ?></label><br>
			<label><input type="checkbox" name="mhait_sitemap[include_lastmod]" value="1" <?php checked( $settings['include_lastmod'] ); ?>> <?php esc_html_e( 'Include last modified date for content URLs', 'mhait-seo-pro' ); ?></label>
		</div>
		<div class="mhait-seo-card">
			<h2><?php esc_html_e( 'Content Types', 'mhait-seo-pro' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Choose which public post types should appear in the sitemap.', 'mhait-seo-pro' ); ?></p>
			<?php foreach ( $post_types as $name => $object ) : ?>
				<label class="mhait-seo-sitemap-option"><input type="checkbox" name="mhait_sitemap[post_types][]" value="<?php echo esc_attr( $name ); ?>" <?php checked( in_array( $name, (array) $settings['post_types'], true ) ); ?>> <?php echo esc_html( $object->labels->name ); ?> <code><?php echo esc_html( $name ); ?></code></label><br>
			<?php endforeach; ?>
		</div>
		<div class="mhait-seo-card">
			<h2><?php esc_html_e( 'Taxonomies', 'mhait-seo-pro' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Only public taxonomies with non-empty terms are included.', 'mhait-seo-pro' ); ?></p>
			<?php foreach ( $taxonomies as $name => $object ) : ?>
				<label class="mhait-seo-sitemap-option"><input type="checkbox" name="mhait_sitemap[taxonomies][]" value="<?php echo esc_attr( $name ); ?>" <?php checked( in_array( $name, (array) $settings['taxonomies'], true ) ); ?>> <?php echo esc_html( $object->labels->name ); ?> <code><?php echo esc_html( $name ); ?></code></label><br>
			<?php endforeach; ?>
		</div>
		<div class="mhait-seo-card">
			<h2><?php esc_html_e( 'Exclude Content', 'mhait-seo-pro' ); ?></h2>
			<label for="mhait-sitemap-excluded"><?php esc_html_e( 'Post / Page / Product IDs to exclude (comma-separated)', 'mhait-seo-pro' ); ?></label>
			<input id="mhait-sitemap-excluded" class="regular-text" type="text" name="mhait_sitemap[excluded_ids]" value="<?php echo esc_attr( $settings['excluded_ids'] ); ?>" placeholder="12, 34, 56">
			<p class="description"><?php esc_html_e( 'Content marked Noindex in the MHAIT SEO editor is automatically excluded.', 'mhait-seo-pro' ); ?></p>
		</div>
		<?php submit_button( __( 'Save Sitemap Settings', 'mhait-seo-pro' ) ); ?>
	</form>
</div>
