<?php
/**
 * Core post and page SEO metadata.
 *
 * @package MHAIT\SEOPro\Modules
 */
namespace MHAIT\SEOPro\Modules;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ContentSEOModule implements ModuleInterface {
	const META_TITLE       = '_mhait_seo_title';
	const META_DESCRIPTION = '_mhait_seo_description';
	const META_FOCUS       = '_mhait_seo_focus_keyword';
	const META_CANONICAL   = '_mhait_seo_canonical';
	const META_ROBOTS      = '_mhait_seo_robots';
	const META_OG_TITLE    = '_mhait_seo_og_title';
	const META_OG_DESC     = '_mhait_seo_og_description';
	const META_OG_IMAGE    = '_mhait_seo_og_image';

	/** @var array */
	private $supported_fields = array(
		self::META_TITLE, self::META_DESCRIPTION, self::META_FOCUS,
		self::META_CANONICAL, self::META_ROBOTS, self::META_OG_TITLE,
		self::META_OG_DESC, self::META_OG_IMAGE,
	);

	public function get_id() {
		return 'content-seo';
	}

	public function register() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_post' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'output_metadata' ), 1 );
		add_filter( 'pre_get_document_title', array( $this, 'filter_document_title' ), 20 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Avoid emitting duplicate metadata when another SEO plugin is active.
	 *
	 * @return bool
	 */
	public static function should_output_metadata() {
		$conflicts = array(
			'WPSEO_Options', // Yoast SEO.
			'RankMath',      // Rank Math.
			'AIOSEO\\Plugin\\AIOSEO', // All in One SEO.
			'SEOPress',      // SEOPress.
		);
		$detected = false;
		foreach ( $conflicts as $class ) {
			if ( class_exists( $class ) ) {
				$detected = true;
				break;
			}
		}
		return (bool) apply_filters( 'mhait_seo_pro/output_metadata', ! $detected, $detected );
	}

	public function add_meta_boxes() {
		$post_types = get_post_types( array( 'public' => true ), 'names' );
		unset( $post_types['attachment'] );
		foreach ( $post_types as $post_type ) {
			add_meta_box(
				'mhait-seo-pro-content',
				__( 'MHAIT SEO Pro — Content SEO', 'mhait-seo-pro' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'normal',
				'high'
			);
		}
	}

	public function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
			return;
		}
		wp_enqueue_style( 'mhait-seo-pro-content', MHAIT_SEO_PRO_URL . 'admin/css/content-seo.css', array(), MHAIT_SEO_PRO_VERSION );
		wp_enqueue_script( 'mhait-seo-pro-content', MHAIT_SEO_PRO_URL . 'admin/js/content-seo.js', array(), MHAIT_SEO_PRO_VERSION, true );
	}

	public function render_meta_box( $post ) {
		wp_nonce_field( 'mhait_seo_pro_save_content', 'mhait_seo_pro_content_nonce' );
		$title = get_post_meta( $post->ID, self::META_TITLE, true );
		$description = get_post_meta( $post->ID, self::META_DESCRIPTION, true );
		$focus = get_post_meta( $post->ID, self::META_FOCUS, true );
		$canonical = get_post_meta( $post->ID, self::META_CANONICAL, true );
		$robots = get_post_meta( $post->ID, self::META_ROBOTS, true );
		$og_title = get_post_meta( $post->ID, self::META_OG_TITLE, true );
		$og_desc = get_post_meta( $post->ID, self::META_OG_DESC, true );
		$og_image = get_post_meta( $post->ID, self::META_OG_IMAGE, true );
		$robots = is_array( $robots ) ? $robots : array();
		$defaults = SetupWizardModule::get_settings();
		?>
		<div class="mhait-seo-editor">
			<p class="description"><?php esc_html_e( 'These fields are saved with this content. Metadata output is automatically paused if a supported SEO plugin is detected, to prevent duplicate tags.', 'mhait-seo-pro' ); ?></p>
			<div class="mhait-seo-field">
				<label for="mhait-seo-title"><strong><?php esc_html_e( 'SEO Title', 'mhait-seo-pro' ); ?></strong></label>
				<input id="mhait-seo-title" class="widefat" type="text" name="mhait_seo[title]" maxlength="300" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>">
				<div class="mhait-seo-meter"><span data-count-for="mhait-seo-title"><?php echo esc_html( strlen( $title ) ); ?></span> / 60 <?php esc_html_e( 'characters (guideline)', 'mhait-seo-pro' ); ?></div>
			</div>
			<div class="mhait-seo-field">
				<label for="mhait-seo-description"><strong><?php esc_html_e( 'Meta Description', 'mhait-seo-pro' ); ?></strong></label>
				<textarea id="mhait-seo-description" class="widefat" rows="3" name="mhait_seo[description]" maxlength="500" placeholder="<?php echo esc_attr( wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
				<div class="mhait-seo-meter"><span data-count-for="mhait-seo-description"><?php echo esc_html( strlen( $description ) ); ?></span> / 160 <?php esc_html_e( 'characters (guideline)', 'mhait-seo-pro' ); ?></div>
			</div>
			<div class="mhait-seo-field">
				<label for="mhait-seo-focus"><strong><?php esc_html_e( 'Focus Keyphrase', 'mhait-seo-pro' ); ?></strong></label>
				<input id="mhait-seo-focus" class="widefat" type="text" name="mhait_seo[focus]" value="<?php echo esc_attr( $focus ); ?>">
			</div>
			<details class="mhait-seo-advanced">
				<summary><?php esc_html_e( 'Advanced SEO & Social Settings', 'mhait-seo-pro' ); ?></summary>
				<div class="mhait-seo-field">
					<label for="mhait-seo-canonical"><strong><?php esc_html_e( 'Canonical URL (optional)', 'mhait-seo-pro' ); ?></strong></label>
					<input id="mhait-seo-canonical" class="widefat" type="url" name="mhait_seo[canonical]" value="<?php echo esc_attr( $canonical ); ?>" placeholder="<?php echo esc_attr( get_permalink( $post ) ); ?>">
				</div>
				<div class="mhait-seo-field">
					<strong><?php esc_html_e( 'Robots', 'mhait-seo-pro' ); ?></strong>
					<label><input type="checkbox" name="mhait_seo[noindex]" value="1" <?php checked( in_array( 'noindex', $robots, true ) ); ?>> <?php esc_html_e( 'Noindex (do not show in search results)', 'mhait-seo-pro' ); ?></label>
					<label><input type="checkbox" name="mhait_seo[nofollow]" value="1" <?php checked( in_array( 'nofollow', $robots, true ) ); ?>> <?php esc_html_e( 'Nofollow (do not follow links)', 'mhait-seo-pro' ); ?></label>
				</div>
				<div class="mhait-seo-field">
					<label for="mhait-seo-og-title"><strong><?php esc_html_e( 'Social Title', 'mhait-seo-pro' ); ?></strong></label>
					<input id="mhait-seo-og-title" class="widefat" type="text" name="mhait_seo[og_title]" value="<?php echo esc_attr( $og_title ); ?>">
				</div>
				<div class="mhait-seo-field">
					<label for="mhait-seo-og-desc"><strong><?php esc_html_e( 'Social Description', 'mhait-seo-pro' ); ?></strong></label>
					<textarea id="mhait-seo-og-desc" class="widefat" rows="2" name="mhait_seo[og_description]"><?php echo esc_textarea( $og_desc ); ?></textarea>
				</div>
				<div class="mhait-seo-field">
					<label for="mhait-seo-og-image"><strong><?php esc_html_e( 'Social Image URL (optional)', 'mhait-seo-pro' ); ?></strong></label>
					<input id="mhait-seo-og-image" class="widefat" type="url" name="mhait_seo[og_image]" value="<?php echo esc_attr( $og_image ); ?>">
				</div>
			</details>
			<div class="mhait-seo-preview">
				<strong><?php esc_html_e( 'Search Preview', 'mhait-seo-pro' ); ?></strong>
				<div class="mhait-seo-preview-title" data-preview-title><?php echo esc_html( $title ? $title : get_the_title( $post ) ); ?></div>
				<div class="mhait-seo-preview-url"><?php echo esc_html( get_permalink( $post ) ? get_permalink( $post ) : home_url( '/' ) ); ?></div>
				<div class="mhait-seo-preview-description" data-preview-description><?php echo esc_html( $description ? $description : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ) ); ?></div>
			</div>
			<div class="mhait-seo-analysis" aria-live="polite">
				<strong><?php esc_html_e( 'Content Checks', 'mhait-seo-pro' ); ?></strong>
				<ul data-seo-checks><li><?php esc_html_e( 'Checks update as you edit the SEO fields.', 'mhait-seo-pro' ); ?></li></ul>
				<p class="description"><?php esc_html_e( 'These are basic writing suggestions, not a ranking score or guarantee.', 'mhait-seo-pro' ); ?></p>
			</div>
		</div>
		<?php
	}

	public function save_post( $post_id, $post ) {
		if ( ! $post instanceof \WP_Post || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		if ( ! isset( $_POST['mhait_seo_pro_content_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mhait_seo_pro_content_nonce'] ) ), 'mhait_seo_pro_save_content' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$input = isset( $_POST['mhait_seo'] ) && is_array( $_POST['mhait_seo'] ) ? wp_unslash( $_POST['mhait_seo'] ) : array();
		$text_fields = array(
			'title' => self::META_TITLE, 'description' => self::META_DESCRIPTION,
			'focus' => self::META_FOCUS, 'og_title' => self::META_OG_TITLE,
			'og_description' => self::META_OG_DESC,
		);
		foreach ( $text_fields as $key => $meta_key ) {
			$value = isset( $input[ $key ] ) ? ( 'description' === $key || 'og_description' === $key ? sanitize_textarea_field( $input[ $key ] ) : sanitize_text_field( $input[ $key ] ) ) : '';
			$this->update_or_delete_meta( $post_id, $meta_key, $value );
		}
		$canonical = isset( $input['canonical'] ) ? esc_url_raw( trim( $input['canonical'] ) ) : '';
		if ( $canonical && ! wp_http_validate_url( $canonical ) ) {
			$canonical = '';
		}
		$this->update_or_delete_meta( $post_id, self::META_CANONICAL, $canonical );
		$robots = array();
		if ( isset( $input['noindex'] ) ) { $robots[] = 'noindex'; }
		if ( isset( $input['nofollow'] ) ) { $robots[] = 'nofollow'; }
		$this->update_or_delete_meta( $post_id, self::META_ROBOTS, $robots );
		$image = isset( $input['og_image'] ) ? esc_url_raw( trim( $input['og_image'] ) ) : '';
		$this->update_or_delete_meta( $post_id, self::META_OG_IMAGE, $image );
	}

	private function update_or_delete_meta( $post_id, $key, $value ) {
		if ( '' === $value || ( is_array( $value ) && empty( $value ) ) ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}

	public function filter_document_title( $title ) {
		if ( is_admin() || ! is_singular() || ! self::should_output_metadata() ) {
			return $title;
		}
		$post_id = get_queried_object_id();
		$custom = get_post_meta( $post_id, self::META_TITLE, true );
		return $custom ? $custom : $title;
	}

	public function output_metadata() {
		if ( is_admin() || ! is_singular() || ! self::should_output_metadata() ) {
			return;
		}
		$post_id = get_queried_object_id();
		$post = get_post( $post_id );
		if ( ! $post ) { return; }

		$settings = SetupWizardModule::get_settings();
		$title = get_post_meta( $post_id, self::META_TITLE, true );
		$title = $title ? $title : get_the_title( $post_id );
		$description = get_post_meta( $post_id, self::META_DESCRIPTION, true );
		if ( ! $description ) {
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '' );
		}
		$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $description ) ) );
		$canonical = get_post_meta( $post_id, self::META_CANONICAL, true );
		if ( ! $canonical && ! empty( $settings['canonical_enabled'] ) ) {
			$canonical = get_permalink( $post_id );
		}
		// WordPress core prints its own canonical tag; suppress it when this module prints one.
		if ( $canonical ) {
			remove_action( 'wp_head', 'rel_canonical' );
		}
		$robots = get_post_meta( $post_id, self::META_ROBOTS, true );
		$robots = is_array( $robots ) ? $robots : array();
		$directives = array();
		if ( in_array( 'noindex', $robots, true ) ) { $directives[] = 'noindex'; }
		elseif ( ! empty( $settings['robots_index'] ) ) { $directives[] = 'index'; }
		if ( in_array( 'nofollow', $robots, true ) ) { $directives[] = 'nofollow'; }
		elseif ( ! empty( $settings['robots_follow'] ) ) { $directives[] = 'follow'; }
		$og_title = get_post_meta( $post_id, self::META_OG_TITLE, true );
		$og_title = $og_title ? $og_title : $title;
		$og_desc = get_post_meta( $post_id, self::META_OG_DESC, true );
		$og_desc = $og_desc ? $og_desc : $description;
		$image = get_post_meta( $post_id, self::META_OG_IMAGE, true );
		if ( ! $image && has_post_thumbnail( $post_id ) ) {
			$image = get_the_post_thumbnail_url( $post_id, 'full' );
		}
		if ( ! $image && ! empty( $settings['logo_url'] ) ) { $image = $settings['logo_url']; }

		if ( $description ) { echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n"; }
		if ( $canonical ) { echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n"; }
		if ( $directives ) { echo '<meta name="robots" content="' . esc_attr( implode( ', ', $directives ) ) . '">' . "\n"; }
		if ( ! empty( $settings['og_enabled'] ) ) {
			echo '<meta property="og:type" content="article">' . "\n";
			echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
			if ( $og_desc ) { echo '<meta property="og:description" content="' . esc_attr( $og_desc ) . '">' . "\n"; }
			if ( $canonical ) { echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n"; }
			if ( $image ) { echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n"; }
		}
		$twitter_card = isset( $settings['twitter_card'] ) ? $settings['twitter_card'] : 'summary_large_image';
		echo '<meta name="twitter:card" content="' . esc_attr( $twitter_card ) . '">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\n";
		if ( $og_desc ) { echo '<meta name="twitter:description" content="' . esc_attr( $og_desc ) . '">' . "\n"; }
		if ( $image ) { echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n"; }
	}
}
