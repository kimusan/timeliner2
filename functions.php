<?php

	/**********************************************************************
	***********************************************************************
	TIMELINER FUNCTIONS
	**********************************************************************/


require_once( locate_template( 'includes/widgets.php' ) );
require_once( locate_template( 'includes/fonts.php' ) );
require_once( locate_template( 'includes/gallery.php' ) );
require_once( locate_template( 'includes/block-patterns.php' ) );
require_once( locate_template( 'includes/native-options.php' ) );
require_once( locate_template( 'includes/customizer.php' ) );
require_once( locate_template( 'includes/native-post-meta.php' ) );

function timeliner_register_optional_component_status( $component_key, $loaded, $reason = '' ) {
	global $timeliner_optional_components;
	if ( ! isset( $timeliner_optional_components ) || ! is_array( $timeliner_optional_components ) ) {
		$timeliner_optional_components = array();
	}

	$timeliner_optional_components[ $component_key ] = array(
		'loaded' => (bool) $loaded,
		'reason' => (string) $reason,
	);
}

function timeliner_bootstrap_optional_components() {
	if ( ! is_admin() ) {
		return;
	}

	$demo_importer_init = locate_template( 'includes/radium-one-click-demo-install/init.php', false, false );
	$demo_importer_core = locate_template( 'includes/radium-one-click-demo-install/importer/radium-importer.php', false, false );

	if ( empty( $demo_importer_init ) || ! file_exists( $demo_importer_init ) || empty( $demo_importer_core ) || ! file_exists( $demo_importer_core ) ) {
		timeliner_register_optional_component_status(
			'demo_importer',
			false,
			__( 'One-click demo importer is disabled because required importer files are missing.', 'timeliner' )
		);
		return;
	}

	require_once $demo_importer_init;
	timeliner_register_optional_component_status( 'demo_importer', true );
}
add_action( 'after_setup_theme', 'timeliner_bootstrap_optional_components', 20 );

function timeliner_optional_components_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $timeliner_optional_components;
	if ( empty( $timeliner_optional_components ) || ! is_array( $timeliner_optional_components ) ) {
		return;
	}

	$messages = array();
	foreach ( $timeliner_optional_components as $component ) {
		if ( empty( $component['loaded'] ) && ! empty( $component['reason'] ) ) {
			$messages[] = $component['reason'];
		}
	}

	if ( empty( $messages ) ) {
		return;
	}

	echo '<div class="notice notice-warning is-dismissible"><p>';
	echo esc_html( implode( ' ', $messages ) );
	echo '</p></div>';
}
add_action( 'admin_notices', 'timeliner_optional_components_admin_notice' );

if ( ! isset( $content_width ) ) {
	$content_width = 1920;
}

/* do shortcodes in the excerpt */
add_filter('the_excerpt', 'do_shortcode');
	
/* include custom made widgets */
function timeliner_widgets_init(){

	register_sidebar(array(
		'name' => __('Blog Sidebar', 'timeliner') ,
		'id' => 'blog',
		'before_widget' => '<div class="widget white-block %2$s" >',
		'after_widget' => '</div>',
		'before_title' => '<div class="widget-title-wrap"><h6 class="widget-title">',
		'after_title' => '</h6></div>',
		'description' => __('Appears on the right side of the blog single page.', 'timeliner')
	));	

	register_sidebar(array(
		'name' => __('Page Left Sidebar', 'timeliner') ,
		'id' => 'left',
		'before_widget' => '<div class="widget white-block %2$s" >',
		'after_widget' => '</div>',
		'before_title' => '<div class="widget-title-wrap"><h6 class="widget-title">',
		'after_title' => '</h6></div>',
		'description' => __('Appears on the left side of the page.', 'timeliner')
	));	
	
	register_sidebar(array(
		'name' => __('Page Right Sidebar', 'timeliner') ,
		'id' => 'right',
		'before_widget' => '<div class="widget white-block %2$s" >',
		'after_widget' => '</div>',
		'before_title' => '<div class="widget-title-wrap"><h6 class="widget-title">',
		'after_title' => '</h6></div>',
		'description' => __('Appears on the right side of the page.', 'timeliner')
	));

	register_sidebar(array(
		'name' => __('Top Menu Right', 'timeliner') ,
		'id' => 'top-menu-right',
		'before_widget' => '<div class="top-menu-widget-item %2$s" >',
		'after_widget' => '</div>',
		'before_title' => '<span class="screen-reader-text">',
		'after_title' => '</span>',
		'description' => __('Appears on the right side of the top menu bar.', 'timeliner')
	));

	register_sidebar(array(
		'name' => __('Slide-in Popup', 'timeliner') ,
		'id' => 'slide-in-popup',
		'before_widget' => '<section id="%1$s" class="timeliner-slidein-popup-widget widget %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h6 class="timeliner-slidein-popup-title">',
		'after_title' => '</h6>',
		'description' => __('Widget area shown in the front-page slide-in popup.', 'timeliner'),
		'show_in_rest' => true,
	));			
}

add_action('widgets_init', 'timeliner_widgets_init');

	/* setup neccessary theme support, add image sizes */
function timeliner_setup(){
	load_theme_textdomain('timeliner', get_template_directory() . '/languages');
	add_theme_support('automatic-feed-links');
	add_theme_support('title-tag');
	add_theme_support('html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script'
	));
	register_nav_menu('top-navigation', __('Top Navigation', 'timeliner'));
	
	add_theme_support('post-thumbnails');
	add_theme_support('post-formats',array( 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio' ));
	add_theme_support('editor-styles');
	
	set_post_thumbnail_size(800, 450, true);
	if (function_exists('add_image_size')){
		add_image_size( 'box-item', 515 );
		add_image_size( 'gallery-box-item', 515, 289, true );
		add_image_size( 'full-width', 1100 );
		add_image_size( 'widget-thumbnail', 200, 150, true );
	}
	add_editor_style( 'style.css' );
}
add_action('after_setup_theme', 'timeliner_setup');

function timeliner_asset_version( $relative_path ) {
	$file_path = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	if ( file_exists( $file_path ) ) {
		return (string) filemtime( $file_path );
	}

	return null;
}

function timeliner_google_font_url( $family ) {
	$family = trim( (string) $family );
	if ( '' === $family ) {
		return '';
	}

	return add_query_arg(
		array(
			'family'  => $family . ':300,400,700',
			'display' => 'swap',
		),
		'https://fonts.googleapis.com/css'
	);
}

function timeliner_option_enabled( $option_key ) {
	return '1' === timeliner_get_option( $option_key );
}

function timeliner_consume_high_fetchpriority_slot() {
	static $used = false;
	if ( $used ) {
		return false;
	}

	$used = true;
	return true;
}

function timeliner_filter_attachment_image_attributes( $attr, $attachment, $size ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $attr;
	}

	$loading_mode = timeliner_get_option( 'image_loading_mode' );
	$decoding_mode = timeliner_get_option( 'image_decoding_mode' );
	$fetchpriority_mode = timeliner_get_option( 'image_fetchpriority_mode' );
	$skip_lazy_count = max( 0, min( 5, absint( timeliner_get_option( 'image_skip_lazy_first_count' ) ) ) );

	if ( in_array( $loading_mode, array( 'lazy', 'eager' ), true ) ) {
		$attr['loading'] = $loading_mode;
	}

	static $image_index = 0;
	$image_index++;
	if ( $image_index <= $skip_lazy_count ) {
		$attr['loading'] = 'eager';
	}

	if ( in_array( $decoding_mode, array( 'async', 'sync' ), true ) ) {
		$attr['decoding'] = $decoding_mode;
	}

	if ( 'high_first' === $fetchpriority_mode && timeliner_consume_high_fetchpriority_slot() ) {
		$attr['fetchpriority'] = 'high';
		$attr['loading'] = 'eager';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'timeliner_filter_attachment_image_attributes', 20, 3 );

function timeliner_filter_img_tag_loading_attr( $value, $image, $context ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}

	$loading_mode = timeliner_get_option( 'image_loading_mode' );
	$skip_lazy_count = max( 0, min( 5, absint( timeliner_get_option( 'image_skip_lazy_first_count' ) ) ) );
	static $img_tag_index = 0;
	$img_tag_index++;
	if ( $img_tag_index <= $skip_lazy_count ) {
		return 'eager';
	}

	if ( in_array( $loading_mode, array( 'lazy', 'eager' ), true ) ) {
		return $loading_mode;
	}

	return $value;
}
add_filter( 'wp_img_tag_add_loading_attr', 'timeliner_filter_img_tag_loading_attr', 20, 3 );

function timeliner_filter_img_tag_decoding_attr( $value, $image, $context ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}

	$decoding_mode = timeliner_get_option( 'image_decoding_mode' );
	if ( in_array( $decoding_mode, array( 'async', 'sync' ), true ) ) {
		return $decoding_mode;
	}

	return $value;
}
add_filter( 'wp_img_tag_add_decoding_attr', 'timeliner_filter_img_tag_decoding_attr', 20, 3 );

function timeliner_filter_img_tag_fetchpriority_attr( $value, $image, $context ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}

	if ( 'high_first' === timeliner_get_option( 'image_fetchpriority_mode' ) && timeliner_consume_high_fetchpriority_slot() ) {
		return 'high';
	}

	return $value;
}
add_filter( 'wp_img_tag_add_fetchpriority_attr', 'timeliner_filter_img_tag_fetchpriority_attr', 20, 3 );

function timeliner_get_manual_image_attrs( $is_critical = false ) {
	$attrs = array();
	$loading_mode = timeliner_get_option( 'image_loading_mode' );
	$decoding_mode = timeliner_get_option( 'image_decoding_mode' );
	$fetchpriority_mode = timeliner_get_option( 'image_fetchpriority_mode' );

	if ( $is_critical ) {
		$attrs['loading'] = 'eager';
		if ( 'high_first' === $fetchpriority_mode && timeliner_consume_high_fetchpriority_slot() ) {
			$attrs['fetchpriority'] = 'high';
		}
	} elseif ( in_array( $loading_mode, array( 'lazy', 'eager' ), true ) ) {
		$attrs['loading'] = $loading_mode;
	}

	if ( in_array( $decoding_mode, array( 'async', 'sync' ), true ) ) {
		$attrs['decoding'] = $decoding_mode;
	}

	$parts = array();
	foreach ( $attrs as $key => $val ) {
		$parts[] = $key . '="' . esc_attr( $val ) . '"';
	}

	return implode( ' ', $parts );
}

function timeliner_privacy_mode_profile() {
	$profile = timeliner_get_option( 'performance_privacy_mode_profile' );
	if ( in_array( $profile, array( 'off', 'strict', 'mirror' ), true ) ) {
		return $profile;
	}

	// Backward compatibility for older privacy checkbox key.
	if ( timeliner_option_enabled( 'performance_privacy_mode' ) ) {
		return 'strict';
	}

	return 'off';
}

function timeliner_privacy_mode_enabled() {
	return 'off' !== timeliner_privacy_mode_profile();
}

function timeliner_privacy_mode_is_strict() {
	return 'strict' === timeliner_privacy_mode_profile();
}

function timeliner_privacy_mode_is_mirror() {
	return 'mirror' === timeliner_privacy_mode_profile();
}

function timeliner_post_uses_gallery_features( $post ) {
	if ( ! ( $post instanceof WP_Post ) ) {
		return false;
	}

	$content = (string) $post->post_content;
	$post_format = get_post_format( $post );
	if ( in_array( $post_format, array( 'gallery', 'image' ), true ) ) {
		return true;
	}

	if ( false !== strpos( $content, 'gallery-slider' ) || false !== strpos( $content, 'post-slider' ) || false !== strpos( $content, 'class="gallery"' ) ) {
		return true;
	}

	if ( has_shortcode( $content, 'gallery' ) ) {
		return true;
	}

	if ( function_exists( 'has_block' ) && has_block( 'core/gallery', $post ) ) {
		return true;
	}

	return false;
}

function timeliner_collection_uses_gallery_features( $posts ) {
	if ( ! is_array( $posts ) || empty( $posts ) ) {
		return false;
	}

	foreach ( $posts as $post ) {
		if ( timeliner_post_uses_gallery_features( $post ) ) {
			return true;
		}
	}

	return false;
}

function timeliner_local_mirror_dir_path() {
	return trailingslashit( get_template_directory() ) . 'assets/local-mirror/';
}

function timeliner_local_mirror_dir_url() {
	return trailingslashit( get_template_directory_uri() ) . 'assets/local-mirror/';
}

function timeliner_local_mirror_ensure_directory( $relative_dir = '' ) {
	$base_dir = timeliner_local_mirror_dir_path();
	if ( ! wp_mkdir_p( $base_dir ) ) {
		return false;
	}
	if ( '' === $relative_dir ) {
		return true;
	}
	return wp_mkdir_p( trailingslashit( $base_dir ) . ltrim( $relative_dir, '/' ) );
}

function timeliner_local_mirror_write_file( $relative_path, $content ) {
	$directory = dirname( $relative_path );
	if ( '.' !== $directory && ! timeliner_local_mirror_ensure_directory( $directory ) ) {
		return false;
	}

	$file_path = timeliner_local_mirror_dir_path() . ltrim( $relative_path, '/' );
	return false !== file_put_contents( $file_path, $content );
}

function timeliner_mirror_fetch_url_body( $url ) {
	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout'    => 20,
			'user-agent' => 'timeliner2-local-mirror/1.0',
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'timeliner_mirror_http', $response->get_error_message() );
	}

	$code = wp_remote_retrieve_response_code( $response );
	if ( 200 !== (int) $code ) {
		return new WP_Error( 'timeliner_mirror_http_code', sprintf( 'Unexpected HTTP status: %d', (int) $code ) );
	}

	return (string) wp_remote_retrieve_body( $response );
}

function timeliner_mirror_google_font_family( $family ) {
	$family = trim( (string) $family );
	if ( '' === $family ) {
		return true;
	}

	$css_url = timeliner_google_font_url( $family );
	$css_body = timeliner_mirror_fetch_url_body( $css_url );
	if ( is_wp_error( $css_body ) ) {
		return $css_body;
	}

	if ( ! timeliner_local_mirror_ensure_directory( 'fonts' ) ) {
		return new WP_Error( 'timeliner_mirror_write', 'Unable to create local mirror font directory.' );
	}

	$font_index = 0;
	$rewritten_css = preg_replace_callback(
		'/url\\(([^)]+)\\)/i',
		function ( $matches ) use ( &$font_index ) {
			$raw_url = trim( $matches[1], "\"' " );
			if ( ! preg_match( '#^https?://#i', $raw_url ) ) {
				return $matches[0];
			}

			$font_body = timeliner_mirror_fetch_url_body( $raw_url );
			if ( is_wp_error( $font_body ) ) {
				return $matches[0];
			}

			$path = wp_parse_url( $raw_url, PHP_URL_PATH );
			$extension = pathinfo( (string) $path, PATHINFO_EXTENSION );
			if ( '' === $extension ) {
				$extension = 'woff2';
			}

			$font_index++;
			$local_file = 'fonts/font-' . $font_index . '-' . md5( $raw_url ) . '.' . $extension;
			if ( ! timeliner_local_mirror_write_file( $local_file, $font_body ) ) {
				return $matches[0];
			}

			return 'url("../' . $local_file . '")';
		},
		$css_body
	);

	if ( null === $rewritten_css ) {
		return new WP_Error( 'timeliner_mirror_css', 'Unable to rewrite Google Fonts CSS.' );
	}

	$css_filename = 'google-fonts-' . md5( strtolower( $family ) ) . '.css';
	if ( ! timeliner_local_mirror_write_file( 'css/' . $css_filename, $rewritten_css ) ) {
		return new WP_Error( 'timeliner_mirror_write_css', 'Unable to write mirrored Google Fonts CSS.' );
	}

	return true;
}

function timeliner_mirrored_google_font_css_url( $family ) {
	$family = trim( (string) $family );
	if ( '' === $family ) {
		return '';
	}

	$css_filename = 'google-fonts-' . md5( strtolower( $family ) ) . '.css';
	$css_path = timeliner_local_mirror_dir_path() . 'css/' . $css_filename;
	if ( ! file_exists( $css_path ) ) {
		return '';
	}

	return timeliner_local_mirror_dir_url() . 'css/' . $css_filename;
}

function timeliner_mirrored_legacy_shim_url( $filename ) {
	$filename = sanitize_file_name( $filename );
	if ( '' === $filename ) {
		return '';
	}

	$path = timeliner_local_mirror_dir_path() . 'js/' . $filename;
	if ( ! file_exists( $path ) ) {
		return '';
	}

	return timeliner_local_mirror_dir_url() . 'js/' . $filename;
}

function timeliner_mirror_legacy_shims() {
	if ( ! timeliner_local_mirror_ensure_directory( 'js' ) ) {
		return new WP_Error( 'timeliner_mirror_write', 'Unable to create local mirror JS directory.' );
	}

	$shim_assets = array(
		'html5shiv.min.js' => 'https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js',
		'respond.min.js'   => 'https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js',
	);

	foreach ( $shim_assets as $filename => $url ) {
		$body = timeliner_mirror_fetch_url_body( $url );
		if ( is_wp_error( $body ) ) {
			return $body;
		}
		if ( ! timeliner_local_mirror_write_file( 'js/' . $filename, $body ) ) {
			return new WP_Error( 'timeliner_mirror_write', 'Unable to write mirrored shim asset.' );
		}
	}

	return true;
}

function timeliner_refresh_local_mirror_assets() {
	$result = timeliner_mirror_legacy_shims();
	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$fonts = array(
		timeliner_get_option( 'title_font' ),
		timeliner_get_option( 'text_font' ),
	);

	foreach ( array_unique( array_filter( $fonts ) ) as $font_family ) {
		$font_result = timeliner_mirror_google_font_family( $font_family );
		if ( is_wp_error( $font_result ) ) {
			return $font_result;
		}
	}

	return true;
}

function timeliner_handle_refresh_local_mirror() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}
	check_admin_referer( 'timeliner_refresh_local_mirror' );

	$result = timeliner_refresh_local_mirror_assets();
	$status = is_wp_error( $result ) ? 'error' : 'ok';

	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'timeliner_theme_options',
				'timeliner_mirror_status' => $status,
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_timeliner_refresh_local_mirror', 'timeliner_handle_refresh_local_mirror' );

function timeliner_current_view_uses_gallery_features() {
	if ( is_singular() ) {
		$post = get_post();
		return timeliner_post_uses_gallery_features( $post );
	}

	global $wp_query;
	if ( isset( $wp_query ) && $wp_query instanceof WP_Query && isset( $wp_query->posts ) ) {
		return timeliner_collection_uses_gallery_features( $wp_query->posts );
	}

	// If we cannot inspect queried posts reliably, keep feature assets enabled as fallback.
	return true;
}

function timeliner_current_view_uses_slider_features() {
	return timeliner_current_view_uses_gallery_features();
}

function timeliner_preload_key_images() {
	if ( ! timeliner_option_enabled( 'performance_preload_key_images' ) ) {
		return;
	}

	$urls = array();
	$site_logo = timeliner_get_option( 'site_logo' );
	$header_bg = timeliner_get_option( 'header_bg_image' );
	$body_bg = timeliner_get_option( 'body_bg_image' );

	if ( ! empty( $site_logo ) ) {
		$urls[] = $site_logo;
	}
	if ( ! empty( $header_bg ) ) {
		$urls[] = $header_bg;
	}
	if ( ! empty( $body_bg ) ) {
		$urls[] = $body_bg;
	}

	if ( 'featured' === timeliner_get_option( 'site_header_inner' ) && is_singular() && has_post_thumbnail() ) {
		$featured_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		if ( ! empty( $featured_url ) ) {
			$urls[] = $featured_url;
		}
	}

	$urls = array_unique( array_filter( $urls ) );
	foreach ( $urls as $url ) {
		echo '<link rel="preload" as="image" href="' . esc_url( $url ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'timeliner_preload_key_images', 6 );

function timeliner_get_social_links() {
	return array(
		array(
			'url' => timeliner_get_option( 'social_facebook' ),
			'icon' => 'fa-facebook',
			'label' => __( 'Facebook', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_x' ),
			'icon' => 'fa-twitter',
			'label' => __( 'X', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_linkedin' ),
			'icon' => 'fa-linkedin',
			'label' => __( 'LinkedIn', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_instagram' ),
			'icon' => 'fa-instagram',
			'label' => __( 'Instagram', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_youtube' ),
			'icon' => 'fa-youtube',
			'label' => __( 'YouTube', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_github' ),
			'icon' => 'fa-github',
			'label' => __( 'GitHub', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_mastodon' ),
			'icon' => 'fa-globe',
			'label' => __( 'Mastodon', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_activitypub' ),
			'icon' => 'fa-rss',
			'label' => __( 'ActivityPub', 'timeliner' ),
		),
		array(
			'url' => timeliner_get_option( 'social_bluesky' ),
			'icon' => 'fa-globe',
			'label' => __( 'Bluesky', 'timeliner' ),
		),
	);
}

function timeliner_parse_sameas_urls( $value ) {
	$value = (string) $value;
	if ( '' === trim( $value ) ) {
		return array();
	}

	$parts = preg_split( '/[\\r\\n,]+/', $value );
	if ( ! is_array( $parts ) ) {
		return array();
	}

	$urls = array();
	foreach ( $parts as $part ) {
		$url = esc_url_raw( trim( $part ) );
		if ( '' !== $url ) {
			$urls[] = $url;
		}
	}

	return array_values( array_unique( $urls ) );
}

function timeliner_collect_social_meta_context() {
	$site_name = get_bloginfo( 'name' );
	$site_description = get_bloginfo( 'description' );
	$default_description = trim( timeliner_get_option( 'seo_description' ) );
	$default_image = timeliner_get_option( 'seo_social_image' );
	$fallback_image = timeliner_get_option( 'site_logo' );

	if ( '' === $default_image && '' !== $fallback_image ) {
		$default_image = $fallback_image;
	}

	$meta = array(
		'title' => wp_get_document_title(),
		'description' => $default_description,
		'url' => home_url( '/' ),
		'image' => $default_image,
		'type' => 'website',
	);

	if ( is_front_page() || is_home() ) {
		if ( '' === trim( $meta['description'] ) ) {
			$meta['description'] = $site_description;
		}
	} elseif ( is_singular() ) {
		$post_id = get_queried_object_id();
		$meta['url'] = get_permalink( $post_id );
		$meta['title'] = single_post_title( '', false );
		$meta['type'] = 'article';

		$excerpt = trim( wp_strip_all_tags( get_the_excerpt( $post_id ) ) );
		if ( '' !== $excerpt ) {
			$meta['description'] = $excerpt;
		} else {
			$content = get_post_field( 'post_content', $post_id );
			$content = trim( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
			if ( '' !== $content ) {
				$meta['description'] = wp_trim_words( $content, 30, '...' );
			}
		}

		if ( has_post_thumbnail( $post_id ) ) {
			$thumb_url = get_the_post_thumbnail_url( $post_id, 'full' );
			if ( ! empty( $thumb_url ) ) {
				$meta['image'] = $thumb_url;
			}
		}
	} elseif ( is_search() ) {
		$meta['title'] = sprintf(
			/* translators: %s: search term */
			__( 'Search results for "%s"', 'timeliner' ),
			get_search_query()
		);
		$meta['description'] = sprintf(
			/* translators: %s: site name */
			__( 'Search results archive on %s.', 'timeliner' ),
			$site_name
		);
		$meta['url'] = get_search_link();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->name ) ) {
			$meta['title'] = $term->name;
		}
		$term_description = trim( wp_strip_all_tags( term_description() ) );
		if ( '' !== $term_description ) {
			$meta['description'] = $term_description;
		} else {
			$meta['description'] = sprintf(
				/* translators: %s: site name */
				__( 'Archive listing on %s.', 'timeliner' ),
				$site_name
			);
		}
		$term_link = get_term_link( $term );
		if ( ! is_wp_error( $term_link ) ) {
			$meta['url'] = $term_link;
		}
	} elseif ( is_author() ) {
		$author = get_queried_object();
		if ( $author && ! empty( $author->display_name ) ) {
			$meta['title'] = $author->display_name;
		}
		$meta['description'] = sprintf(
			/* translators: %s: site name */
			__( 'Author archive on %s.', 'timeliner' ),
			$site_name
		);
		$meta['url'] = get_author_posts_url( (int) get_query_var( 'author' ) );
	} elseif ( is_date() ) {
		$meta['description'] = sprintf(
			/* translators: %s: site name */
			__( 'Date-based archive on %s.', 'timeliner' ),
			$site_name
		);
	} elseif ( is_404() ) {
		$meta['title'] = __( 'Page not found', 'timeliner' );
		$meta['description'] = sprintf(
			/* translators: %s: site name */
			__( 'The requested page could not be found on %s.', 'timeliner' ),
			$site_name
		);
		$meta['url'] = home_url( '/' );
	}

	if ( '' === trim( $meta['description'] ) ) {
		$meta['description'] = $site_description;
	}

	return $meta;
}

function timeliner_build_schema_breadcrumb_items() {
	$items = array();
	$position = 1;

	$items[] = array(
		'@type' => 'ListItem',
		'position' => $position++,
		'name' => get_bloginfo( 'name' ),
		'item' => home_url( '/' ),
	);

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( is_singular( 'post' ) ) {
			$categories = get_the_category( $post_id );
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
				$primary_category = $categories[0];
				$category_parents = array_reverse( get_ancestors( $primary_category->term_id, 'category' ) );
				foreach ( $category_parents as $parent_id ) {
					$parent = get_term( $parent_id, 'category' );
					if ( $parent && ! is_wp_error( $parent ) ) {
						$items[] = array(
							'@type' => 'ListItem',
							'position' => $position++,
							'name' => $parent->name,
							'item' => get_term_link( $parent ),
						);
					}
				}

				$items[] = array(
					'@type' => 'ListItem',
					'position' => $position++,
					'name' => $primary_category->name,
					'item' => get_term_link( $primary_category ),
				);
			}
		} elseif ( is_page() ) {
			$ancestors = array_reverse( get_post_ancestors( $post_id ) );
			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'@type' => 'ListItem',
					'position' => $position++,
					'name' => get_the_title( $ancestor_id ),
					'item' => get_permalink( $ancestor_id ),
				);
			}
		}

		$items[] = array(
			'@type' => 'ListItem',
			'position' => $position++,
			'name' => get_the_title( $post_id ),
			'item' => get_permalink( $post_id ),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$taxonomy = get_taxonomy( $term->taxonomy );
			if ( $taxonomy && ! empty( $taxonomy->labels->name ) ) {
				$items[] = array(
					'@type' => 'ListItem',
					'position' => $position++,
					'name' => $taxonomy->labels->name,
					'item' => get_post_type_archive_link( 'post' ),
				);
			}
			$items[] = array(
				'@type' => 'ListItem',
				'position' => $position++,
				'name' => $term->name,
				'item' => get_term_link( $term ),
			);
		}
	} elseif ( is_home() || is_front_page() ) {
		$items[] = array(
			'@type' => 'ListItem',
			'position' => $position++,
			'name' => __( 'Blog', 'timeliner' ),
			'item' => home_url( '/' ),
		);
	}

	$items = array_values(
		array_filter(
			$items,
			static function( $item ) {
				return ! empty( $item['name'] ) && ! empty( $item['item'] ) && ! is_wp_error( $item['item'] );
			}
		)
	);

	foreach ( $items as $index => $item ) {
		$items[ $index ]['position'] = $index + 1;
	}

	return $items;
}

function timeliner_output_schema_jsonld() {
	if ( ! timeliner_option_enabled( 'seo_enable_schema_jsonld' ) ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$home_url = home_url( '/' );
	$entity_type = timeliner_get_option( 'schema_org_type' );
	if ( ! in_array( $entity_type, array( 'Organization', 'Person' ), true ) ) {
		$entity_type = 'Organization';
	}

	$entity_name = trim( timeliner_get_option( 'schema_org_name' ) );
	if ( '' === $entity_name ) {
		$entity_name = $site_name;
	}

	$entity_description = trim( timeliner_get_option( 'schema_org_description' ) );
	if ( '' === $entity_description ) {
		$entity_description = trim( timeliner_get_option( 'seo_description' ) );
	}

	$entity_logo = timeliner_get_option( 'schema_org_logo' );
	if ( '' === $entity_logo ) {
		$entity_logo = timeliner_get_option( 'site_logo' );
	}

	$same_as = array();
	if ( timeliner_option_enabled( 'schema_inherit_social_profiles' ) ) {
		foreach ( timeliner_get_social_links() as $social_link ) {
			if ( ! empty( $social_link['url'] ) ) {
				$same_as[] = esc_url_raw( $social_link['url'] );
			}
		}
	}
	$same_as = array_merge( $same_as, timeliner_parse_sameas_urls( timeliner_get_option( 'schema_custom_sameas' ) ) );
	$same_as = array_values( array_unique( array_filter( $same_as ) ) );

	$entity_id = trailingslashit( $home_url ) . '#entity';
	$website_id = trailingslashit( $home_url ) . '#website';

	$entity = array(
		'@type' => $entity_type,
		'@id'   => $entity_id,
		'name'  => $entity_name,
		'url'   => $home_url,
	);
	if ( '' !== $entity_description ) {
		$entity['description'] = $entity_description;
	}
	if ( '' !== $entity_logo ) {
		$entity['logo'] = $entity_logo;
	}
	if ( ! empty( $same_as ) ) {
		$entity['sameAs'] = $same_as;
	}

	$website = array(
		'@type'     => 'WebSite',
		'@id'       => $website_id,
		'url'       => $home_url,
		'name'      => $site_name,
		'publisher' => array(
			'@id' => $entity_id,
		),
	);
	if ( timeliner_option_enabled( 'schema_enable_search_action' ) ) {
		$website['potentialAction'] = array(
			'@type'       => 'SearchAction',
			'target'      => esc_url_raw( add_query_arg( 's', '{search_term_string}', home_url( '/' ) ) ),
			'query-input' => 'required name=search_term_string',
		);
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array( $entity, $website ),
	);

	if ( timeliner_option_enabled( 'schema_enable_article_schema' ) && is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		$article = array(
			'@type' => 'Article',
			'mainEntityOfPage' => get_permalink( $post_id ),
			'headline' => get_the_title( $post_id ),
			'datePublished' => get_post_time( 'c', false, $post_id ),
			'dateModified' => get_post_modified_time( 'c', false, $post_id ),
			'author' => array(
				'@type' => 'Person',
				'name' => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
			),
			'publisher' => array(
				'@id' => $entity_id,
			),
		);

		$article_excerpt = trim( wp_strip_all_tags( get_the_excerpt( $post_id ) ) );
		if ( '' !== $article_excerpt ) {
			$article['description'] = $article_excerpt;
		}

		if ( has_post_thumbnail( $post_id ) ) {
			$image_url = get_the_post_thumbnail_url( $post_id, 'full' );
			if ( ! empty( $image_url ) ) {
				$article['image'] = array(
					'@type' => 'ImageObject',
					'url' => $image_url,
				);
			}
		}

		$graph['@graph'][] = $article;
	}

	if ( timeliner_option_enabled( 'schema_enable_breadcrumb_schema' ) ) {
		$breadcrumb_items = timeliner_build_schema_breadcrumb_items();
		if ( ! empty( $breadcrumb_items ) ) {
			$graph['@graph'][] = array(
				'@type' => 'BreadcrumbList',
				'itemListElement' => $breadcrumb_items,
			);
		}
	}

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'timeliner_output_schema_jsonld', 7 );

function timeliner_output_social_meta() {
	if ( ! timeliner_option_enabled( 'seo_enable_social_meta' ) ) {
		return;
	}

	$context_meta = timeliner_collect_social_meta_context();
	$type = in_array( $context_meta['type'], array( 'website', 'article' ), true ) ? $context_meta['type'] : timeliner_get_option( 'seo_og_type' );
	if ( ! in_array( $type, array( 'website', 'article' ), true ) ) {
		$type = 'website';
	}
	$title = $context_meta['title'];
	$description = $context_meta['description'];
	$url = $context_meta['url'];
	$image = $context_meta['image'];

	$twitter_card = timeliner_get_option( 'seo_twitter_card' );
	if ( ! in_array( $twitter_card, array( 'summary', 'summary_large_image' ), true ) ) {
		$twitter_card = 'summary_large_image';
	}

	echo "\n" . '<meta property="og:type" content="' . esc_attr( $type ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '" />' . "\n";
	if ( ! empty( $image ) ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
	echo '<meta name="twitter:card" content="' . esc_attr( $twitter_card ) . '" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
	if ( ! empty( $image ) ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'timeliner_output_social_meta', 5 );

function timeliner_verify_ajax_nonce() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'timeliner_ajax' ) ) {
		wp_send_json(
			array(
				'error' => __( 'Security check failed. Please refresh and try again.', 'timeliner' ),
			)
		);
	}
}

function timeliner_build_contact_mail_headers( $reply_to_email = '', $reply_to_name = '' ) {
	$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$from_email = get_option( 'admin_email' );
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . $site_name . ' <' . $from_email . '>',
	);

	if ( is_email( $reply_to_email ) ) {
		$reply_to_name = sanitize_text_field( $reply_to_name );
		if ( '' === $reply_to_name ) {
			$reply_to_name = $reply_to_email;
		}
		$headers[] = 'Reply-To: ' . $reply_to_name . ' <' . $reply_to_email . '>';
	}

	return $headers;
}

function timeliner_log_mail_failure( $wp_error ) {
	if ( ! ( $wp_error instanceof WP_Error ) ) {
		return;
	}
	if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
		return;
	}

	$error_payload = array(
		'code' => $wp_error->get_error_code(),
		'message' => $wp_error->get_error_message(),
		'data' => $wp_error->get_error_data(),
	);

	error_log( 'timeliner mail failure: ' . wp_json_encode( $error_payload ) );
}
add_action( 'wp_mail_failed', 'timeliner_log_mail_failure' );


/* setup neccessary styles and scripts */
function timeliner_scripts_styles(){
	$optimize_assets = timeliner_option_enabled( 'performance_optimize_asset_loading' );
	$load_gallery_assets = ! timeliner_option_enabled( 'performance_disable_gallery_assets' );
	$load_slider_assets = ! timeliner_option_enabled( 'performance_disable_slider_assets' );

	if ( $optimize_assets ) {
		$load_gallery_assets = $load_gallery_assets && timeliner_current_view_uses_gallery_features();
		$load_slider_assets = $load_slider_assets && timeliner_current_view_uses_slider_features();
	}

	wp_enqueue_style(
		'timeliner-bootstrap',
		get_template_directory_uri() . '/css/bootstrap.min.css',
		array(),
		timeliner_asset_version( 'css/bootstrap.min.css' )
	);
	wp_enqueue_style(
		'timeliner-awesome',
		get_template_directory_uri() . '/css/font-awesome.min.css',
		array(),
		timeliner_asset_version( 'css/font-awesome.min.css' )
	);
	if ( $load_gallery_assets ) {
		wp_enqueue_style(
			'timeliner-magnific-css',
			get_template_directory_uri() . '/css/magnific-popup.css',
			array(),
			timeliner_asset_version( 'css/magnific-popup.css' )
		);
	}

	if ( ! timeliner_option_enabled( 'performance_disable_google_fonts' ) && ! timeliner_privacy_mode_is_strict() ) {
		/*load selecte fonts*/
		$title_font_url = timeliner_google_font_url( timeliner_get_option( 'title_font' ) );
		if ( timeliner_privacy_mode_is_mirror() ) {
			$mirrored_title_font = timeliner_mirrored_google_font_css_url( timeliner_get_option( 'title_font' ) );
			if ( '' !== $mirrored_title_font ) {
				$title_font_url = $mirrored_title_font;
			} else {
				$title_font_url = '';
			}
		}
		if ( ! empty( $title_font_url ) ) {
			wp_enqueue_style( 'timeliner-title-font', $title_font_url, array(), null );
		}

		$text_font_url = timeliner_google_font_url( timeliner_get_option( 'text_font' ) );
		if ( timeliner_privacy_mode_is_mirror() ) {
			$mirrored_text_font = timeliner_mirrored_google_font_css_url( timeliner_get_option( 'text_font' ) );
			if ( '' !== $mirrored_text_font ) {
				$text_font_url = $mirrored_text_font;
			} else {
				$text_font_url = '';
			}
		}
		if ( ! empty( $text_font_url ) ) {
			wp_enqueue_style( 'timeliner-text-font', $text_font_url, array(), null );
		}
	}
	
	
	if (is_singular() && comments_open() && get_option('thread_comments')){
		wp_enqueue_script('comment-reply');
	}

	/* bootstrap */
	wp_enqueue_script(
		'timeliner-bootstrap',
		get_template_directory_uri() . '/js/bootstrap.min.js',
		array( 'jquery' ),
		timeliner_asset_version( 'js/bootstrap.min.js' ),
		true
	);
	/* responsiveslides */
	if ( $load_slider_assets ) {
		wp_enqueue_script(
			'timeliner-responsiveslides',
			get_template_directory_uri() . '/js/responsiveslides.min.js',
			array( 'jquery' ),
			timeliner_asset_version( 'js/responsiveslides.min.js' ),
			true
		);
	}
	if ( ! timeliner_option_enabled( 'performance_disable_modernizr' ) ) {
		wp_enqueue_script(
			'timeliner-modernizr',
			get_template_directory_uri() . '/js/modernizr.js',
			array(),
			timeliner_asset_version( 'js/modernizr.js' ),
			false
		);
	}

	/* custom */
	if ( $load_gallery_assets ) {
		wp_enqueue_script(
			'timeliner-magnific',
			get_template_directory_uri() . '/js/jquery.magnific-popup.min.js',
			array( 'jquery' ),
			timeliner_asset_version( 'js/jquery.magnific-popup.min.js' ),
			true
		);
	}

	$custom_deps = array( 'jquery', 'timeliner-bootstrap' );
	if ( wp_script_is( 'timeliner-responsiveslides', 'registered' ) ) {
		$custom_deps[] = 'timeliner-responsiveslides';
	}
	if ( wp_script_is( 'timeliner-magnific', 'registered' ) ) {
		$custom_deps[] = 'timeliner-magnific';
	}
	wp_enqueue_script(
		'timeliner-custom',
		get_template_directory_uri() . '/js/custom.js',
		$custom_deps,
		timeliner_asset_version( 'js/custom.js' ),
		true
	);
	wp_localize_script(
		'timeliner-custom',
		'timelinerData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'timeliner_ajax' ),
			'heroRevealAnimation' => timeliner_get_option( 'hero_reveal_animation' ),
			'liveSearch' => array(
				'noResults' => __( 'No results found.', 'timeliner' ),
				'typeMore' => __( 'Type at least %d characters to search.', 'timeliner' ),
				'error' => __( 'Search is temporarily unavailable. Please try again.', 'timeliner' ),
			),
			'slideInPopup' => array(
				'enabled' => timeliner_option_enabled( 'popup_slidein_enable' ) ? '1' : '0',
				'delaySeconds' => max( 1, min( 120, absint( timeliner_get_option( 'popup_slidein_delay_seconds' ) ) ) ),
				'dismissDays' => max( 1, min( 365, absint( timeliner_get_option( 'popup_slidein_dismiss_days' ) ) ) ),
				'version' => sanitize_key( (string) timeliner_get_option( 'popup_slidein_content_version' ) ),
				'deviceTarget' => in_array( timeliner_get_option( 'popup_slidein_device_target' ), array( 'both', 'desktop', 'mobile' ), true ) ? timeliner_get_option( 'popup_slidein_device_target' ) : 'both',
				'triggerMode' => in_array( timeliner_get_option( 'popup_slidein_trigger_mode' ), array( 'delay', 'scroll', 'exit_intent' ), true ) ? timeliner_get_option( 'popup_slidein_trigger_mode' ) : 'delay',
				'scrollPercent' => max( 10, min( 95, absint( timeliner_get_option( 'popup_slidein_scroll_percent' ) ) ) ),
				'exitIntentSensitivity' => max( 0, min( 80, absint( timeliner_get_option( 'popup_slidein_exit_intent_sensitivity' ) ) ) ),
				'desktopWidth' => max( 260, min( 720, absint( timeliner_get_option( 'popup_slidein_desktop_width' ) ) ) ),
				'bgColor' => sanitize_hex_color( (string) timeliner_get_option( 'popup_slidein_bg_color' ) ),
				'borderColor' => sanitize_hex_color( (string) timeliner_get_option( 'popup_slidein_border_color' ) ),
				'textColor' => sanitize_hex_color( (string) timeliner_get_option( 'popup_slidein_text_color' ) ),
			),
		)
	);

}
add_action('wp_enqueue_scripts', 'timeliner_scripts_styles', 2);

function timeliner_render_slidein_popup() {
	if ( ! timeliner_option_enabled( 'popup_slidein_enable' ) ) {
		return;
	}

	if ( ! is_front_page() && ! is_home() ) {
		return;
	}

	if ( ! is_active_sidebar( 'slide-in-popup' ) ) {
		return;
	}
	?>
	<div id="timeliner-slidein-popup" class="timeliner-slidein-popup" aria-hidden="true" hidden>
		<button type="button" class="timeliner-slidein-popup-close" aria-label="<?php echo esc_attr__( 'Close popup', 'timeliner' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
		<div class="timeliner-slidein-popup-inner">
			<?php dynamic_sidebar( 'slide-in-popup' ); ?>
			<?php if ( timeliner_option_enabled( 'popup_slidein_show_dont_show_checkbox' ) ) : ?>
				<label class="timeliner-slidein-popup-optout">
					<input type="checkbox" class="timeliner-slidein-popup-optout-input" value="1" />
					<span><?php echo esc_html__( 'Do not show this again', 'timeliner' ); ?></span>
				</label>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'timeliner_render_slidein_popup', 25 );

function timeliner_add_main_style(){
	wp_enqueue_style(
		'timeliner-style',
		get_stylesheet_uri(),
		array( 'timeliner-bootstrap', 'timeliner-awesome' ),
		timeliner_asset_version( 'style.css' )
	);
	ob_start();
	include( locate_template( 'css/main-color.css.php' ) );
	$custom_css = ob_get_contents();
	ob_end_clean();
	wp_add_inline_style( 'timeliner-style', $custom_css );	
}
add_action('wp_enqueue_scripts', 'timeliner_add_main_style', 4);

/* add main css dynamically so it can support changing collors */
function dynaminc_css() {
  require(get_template_directory().'/css/main-color.css.php');
  exit;
}
add_action('wp_ajax_dynamic_css', 'dynaminc_css');
add_action('wp_ajax_nopriv_dynamic_css', 'dynaminc_css');


/* get data of the attached image */
function timeliner_get_attachment( $attachment_id, $size ){
	$attachment = get_post( $attachment_id );
	if( !empty( $attachment ) ){
	$att_data_thumb = wp_get_attachment_image_src( $attachment_id, $size );
		return array(
			'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
			'caption' => $attachment->post_excerpt,
			'description' => $attachment->post_content,
			'href' => $attachment->guid,
			'src' => $att_data_thumb[0],
			'title' => $attachment->post_title
		);
	}
	else{
		return array(
			'alt' => '',
			'caption' => '',
			'description' => '',
			'href' => '',
			'src' => '',
			'title' => '',
		);
	}
}

class timeliner_walker extends Walker_Nav_Menu {
  
	/**
	* @see Walker::start_lvl()
	* @since 3.0.0
	*
	* @param string $output Passed by reference. Used to append additional content.
	* @param int $depth Depth of page. Used for padding.
	*/
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul role=\"menu\" class=\" dropdown-menu\">\n";
	}

	/**
	* @see Walker::start_el()
	* @since 3.0.0
	*
	* @param string $output Passed by reference. Used to append additional content.
	* @param object $item Menu item data object.
	* @param int $depth Depth of menu item. Used for padding.
	* @param int $current_page Menu item ID.
	* @param object $args
	*/
	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		/**
		* Dividers, Headers or Disabled
		* =============================
		* Determine whether the item is a Divider, Header, Disabled or regular
		* menu item. To prevent errors we use the strcasecmp() function to so a
		* comparison that is not case sensitive. The strcasecmp() function returns
		* a 0 if the strings are equal.
		*/
		if ( strcasecmp( $item->attr_title, 'divider' ) == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="divider">';
		} 
		else if ( strcasecmp( $item->title, 'divider') == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="divider">';
		} 
		else if ( strcasecmp( $item->attr_title, 'dropdown-header') == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="dropdown-header">' . esc_attr( $item->title );
		} 
		else if ( strcasecmp($item->attr_title, 'disabled' ) == 0 ) {
			$output .= $indent . '<li role="presentation" class="disabled"><a href="#">' . esc_attr( $item->title ) . '</a>';
		} 
		else {
			$class_names = $value = '';
			$classes = empty( $item->classes ) ? array() : (array) $item->classes;
			$classes[] = 'menu-item-' . $item->ID;
			$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
			
			if ( $args->has_children ){
				$class_names .= ' dropdown';
			}
			
			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';
			$id = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args );
			$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

			$output .= $indent . '<li' . $id . $value . $class_names .'>';

			$atts = array();
			$atts['title'] = ! empty( $item->title )	? $item->title	: '';
			$atts['target'] = ! empty( $item->target )	? $item->target	: '';
			$atts['rel'] = ! empty( $item->xfn )	? $item->xfn	: '';

			// If item has_children add atts to a.
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			if ( $args->has_children ) {
				$atts['data-toggle']	= 'dropdown';
				$atts['class']	= 'dropdown-toggle';
				$atts['data-hover']	= 'dropdown';
				$atts['aria-haspopup']	= 'true';
			} 

			$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$item_output = $args->before;

			/*
			* Glyphicons
			* ===========
			* Since the the menu item is NOT a Divider or Header we check the see
			* if there is a value in the attr_title property. If the attr_title
			* property is NOT null we apply it as the class name for the glyphicon.
			*/
			$subcaret = '';
			if( $depth > 0 && strpos( $class_names, 'current' ) !== false ){
				$subcaret = '<span class="fa fa-caret-right fa-2x current-caret"></span>';
			}			
			
			if ( ! empty( $item->attr_title ) ){
				$item_output .= '<a'. $attributes .'><span class="glyphicon ' . esc_attr( $item->attr_title ) . '"></span>&nbsp;';
			}
			else{
				$item_output .= '<a'. $attributes .'>'.$subcaret;
			}

			$item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
			if( $args->has_children && 0 === $depth ){
				$item_output .= ' <i class="fa fa-angle-down"></i>';
			}
			$item_output .= '</a>';
			$item_output .= $args->after;
			
			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}
	}

	/**
	* Traverse elements to create list from elements.
	*
	* Display one element if the element doesn't have any children otherwise,
	* display the element and its children. Will only traverse up to the max
	* depth and no ignore elements under that depth.
	*
	* This method shouldn't be called directly, use the walk() method instead.
	*
	* @see Walker::start_el()
	* @since 2.5.0
	*
	* @param object $element Data object
	* @param array $children_elements List of elements to continue traversing.
	* @param int $max_depth Max depth to traverse.
	* @param int $depth Depth of current element.
	* @param array $args
	* @param string $output Passed by reference. Used to append additional content.
	* @return null Null on failure with no changes to parameters.
	*/
	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
		if ( ! $element )
			return;

		$id_field = $this->db_fields['id'];

		// Display this element.
		if ( is_object( $args[0] ) ){
		   $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
		}

		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}

	/**
	* Menu Fallback
	* =============
	* If this function is assigned to the wp_nav_menu's fallback_cb variable
	* and a manu has not been assigned to the theme location in the WordPress
	* menu manager the function with display nothing to a non-logged in user,
	* and will add a link to the WordPress menu manager if logged in as an admin.
	*
	* @param array $args passed from the wp_nav_menu function.
	*
	*/
	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) {

			extract( $args );

			$fb_output = null;

			if ( $container ) {
				$fb_output = '<' . $container;

				if ( $container_id ){
					$fb_output .= ' id="' . $container_id . '"';
				}

				if ( $container_class ){
					$fb_output .= ' class="' . $container_class . '"';
				}

				$fb_output .= '>';
			}

			$fb_output .= '<ul';

			if ( $menu_id ){
				$fb_output .= ' id="' . $menu_id . '"';
			}

			if ( $menu_class ){
				$fb_output .= ' class="' . $menu_class . '"';
			}

			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $container ){
				$fb_output .= '</' . $container . '>';
			}

			echo $fb_output;
		}
	}
}

/*generate random password*/
function timeliner_random_string( $length = 10 ) {
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$random = '';
	for ($i = 0; $i < $length; $i++) {
		$random .= $characters[ wp_rand( 0, strlen( $characters ) - 1 ) ];
	}
	return $random;
}

/* format wp_link_pages so it has the right css applied to it */
function timeliner_link_pages( $post_pages ){
	/* format pages that are not current ones */
	$post_pages = str_replace( '<a', '<a class="btn btn-default "', $post_pages );
	$post_pages = str_replace( '</span></a>', '</a>', $post_pages );
	$post_pages = str_replace( '><span>', '>', $post_pages );
	
	/* format current page */
	$post_pages = str_replace( '<span>', '<a href="javascript:;" class="btn btn-default active">', $post_pages );
	$post_pages = str_replace( '</span>', '</a>', $post_pages );
	
	return $post_pages;
	
}
/* create tags list */
function timeliner_the_tags(){
	$tags = get_the_tags();
	$list = array();
	if( !empty( $tags ) ){
		foreach( $tags as $tag ){
			$list[] = '<a href="'.esc_url( get_tag_link( $tag->term_id ) ).'" class="btn">'.$tag->name.'</a>';
		}
	}
	
	return join( " ", $list );
}

function timeliner_cloud_sizes($args) {
	$args['smallest'] = 14;
	$args['largest'] = 14;
	$args['unit'] = 'px';
	return $args; 
}
add_filter('widget_tag_cloud_args','timeliner_cloud_sizes');

function timeliner_the_category(){
	$list = '';
	$categories = get_the_category();
	if( !empty( $categories ) ){
		foreach( $categories as $category ){
			$list .= '<a href="'.esc_url( get_category_link( $category->term_id ) ).'">'.$category->name.'</a> ';
		}
	}
	
	return $list;
}

/* check if the blog has any media */
function timeliner_has_media(){
	$post_format = get_post_format();
	switch( $post_format ){
		case 'aside' : 
			return has_post_thumbnail() ? true : false; break;
			
		case 'audio' :
			$post_meta = get_post_custom();
			$iframe_audio = timeliner_get_smeta( 'iframe_audio', $post_meta, '' );
			if( !empty( $iframe_audio ) ){
				return true;
			}
			else if( has_post_thumbnail() ){
				return true;
			}
			else{
				return false;
			}
			break;
			
		case 'chat' : 
			return has_post_thumbnail() ? true : false; break;
		
		case 'gallery' :
			$post_meta = get_post_custom();
			$gallery_images = timeliner_smeta_images( 'gallery_images', get_the_ID(), array() );		
			if( !empty( $gallery_images ) ){
				return true;
			}
			else if( has_post_thumbnail() ){
				return true;
			}			
			else{
				return false;
			}
			break;
			
		case 'image':
			return has_post_thumbnail() ? true : false; break;
			
		case 'link' :
			$post_meta = get_post_custom();
			$link = timeliner_get_smeta( 'link', $post_meta, '' );
			if( !empty( $link ) ){
				return true;
			}
			else{
				return false;
			}
			break;
			
		case 'quote' :
			$post_meta = get_post_custom();
			$blockquote = timeliner_get_smeta( 'blockquote', $post_meta, '' );
			$cite = timeliner_get_smeta( 'cite', $post_meta, '' );
			if( !empty( $blockquote ) || !empty( $cite ) ){
				return true;
			}
			else if( has_post_thumbnail() ){
				return true;
			}
			else{
				return false;
			}
			break;
		
		case 'status' :
			return has_post_thumbnail() ? true : false; break;
	
		case 'video' :
			$post_meta = get_post_custom();
			$video_url = timeliner_get_smeta( 'video', $post_meta, '' );
			if( !empty( $video_url ) ){
				return true;
			}
			else if( has_post_thumbnail() ){
				return true;
			}
			else{
				return false;
			}
			break;
			
		default: 
			$post_meta = get_post_custom();
			$iframe_standard = timeliner_get_smeta( 'iframe_standard', $post_meta, '' );		
			if( !empty( $iframe_standard ) ){
				return true;
			}
			else if( has_post_thumbnail() ){
				return true;
			}
			else{
				return false;
			}
			break;
	}	
}

/* format pagination so it has correct style applied to it */
function timeliner_format_pagination( $page_links ){
	$list = '';
	if( !empty( $page_links ) ){
		foreach( $page_links as $page_link ){
			$page_link = str_replace( "<span class='page-numbers current'>", '<a href="javascript:;" class="active">', $page_link );
			$page_link = str_replace( '</span>', '</a>', $page_link );
			$page_link = str_replace( array( 'class="', "class='" ), array( 'class="btn btn-default ', "class='btn btn-default " ), $page_link );
			$list .= $page_link." ";
		}
	}
	
	return $list;
}

function timeliner_get_archive_year_options() {
	global $wpdb;

	$results = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT YEAR(post_date) AS post_year
			FROM {$wpdb->posts}
			WHERE post_status = 'publish'
				AND post_type = %s
			ORDER BY post_year DESC",
			'post'
		)
	);

	if ( ! is_array( $results ) ) {
		return array();
	}

	return array_values(
		array_filter(
			array_map( 'absint', $results )
		)
	);
}

function timeliner_get_related_posts( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$count = absint( timeliner_get_option( 'related_posts_count' ) );
	if ( $count < 1 ) {
		$count = 3;
	}
	if ( $count > 6 ) {
		$count = 6;
	}

	$mode = timeliner_get_option( 'related_mode' );
	if ( ! in_array( $mode, array( 'taxonomy', 'random' ), true ) ) {
		$mode = 'taxonomy';
	}

	$base_args = array(
		'post_type' => 'post',
		'post_status' => 'publish',
		'post__not_in' => array( $post_id ),
		'posts_per_page' => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows' => true,
	);

	$posts = array();
	if ( 'taxonomy' === $mode ) {
		$category_ids = wp_get_post_categories( $post_id );
		if ( ! empty( $category_ids ) ) {
			$tax_query_args = $base_args;
			$tax_query_args['category__in'] = array_map( 'absint', $category_ids );
			$tax_query = new WP_Query( $tax_query_args );
			if ( ! empty( $tax_query->posts ) ) {
				$posts = $tax_query->posts;
			}
			wp_reset_postdata();
		}
	}

	if ( empty( $posts ) ) {
		$random_args = $base_args;
		$random_args['orderby'] = 'rand';
		$random_query = new WP_Query( $random_args );
		if ( ! empty( $random_query->posts ) ) {
			$posts = $random_query->posts;
		}
		wp_reset_postdata();
	}

	return is_array( $posts ) ? $posts : array();
}

function timeliner_get_string_length( $value ) {
	$value = (string) $value;
	if ( function_exists( 'mb_strlen' ) ) {
		return mb_strlen( $value );
	}
	return strlen( $value );
}

function timeliner_normalize_plain_text( $value ) {
	$value = wp_specialchars_decode( (string) $value, ENT_QUOTES );
	$value = html_entity_decode( $value, ENT_QUOTES, get_bloginfo( 'charset' ) );

	// Normalize typographic quotes/dashes for predictable widget output.
	$value = strtr(
		$value,
		array(
			"\xE2\x80\x9C" => '"',
			"\xE2\x80\x9D" => '"',
			"\xE2\x80\x98" => "'",
			"\xE2\x80\x99" => "'",
			"\xE2\x80\x93" => '-',
			"\xE2\x80\x94" => '-',
		)
	);

	return $value;
}

function timeliner_live_search_ajax() {
	timeliner_verify_ajax_nonce();

	$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';
	$query = trim( $query );
	$limit = isset( $_POST['limit'] ) ? absint( wp_unslash( $_POST['limit'] ) ) : 5;
	$min_chars = isset( $_POST['minChars'] ) ? absint( wp_unslash( $_POST['minChars'] ) ) : 2;
	$post_type = isset( $_POST['postType'] ) ? sanitize_key( wp_unslash( $_POST['postType'] ) ) : 'post';

	$limit = max( 1, min( 10, $limit ) );
	$min_chars = max( 1, min( 5, $min_chars ) );
	if ( ! in_array( $post_type, array( 'post', 'page', 'any' ), true ) ) {
		$post_type = 'post';
	}

	if ( timeliner_get_string_length( $query ) < $min_chars ) {
		wp_send_json(
			array(
				'results' => array(),
			)
		);
	}

	$args = array(
		's' => $query,
		'post_type' => 'any' === $post_type ? array( 'post', 'page' ) : $post_type,
		'post_status' => 'publish',
		'posts_per_page' => $limit,
		'no_found_rows' => true,
		'ignore_sticky_posts' => true,
		'suppress_filters' => false,
	);

	$search = new WP_Query( $args );
	$results = array();
	if ( ! empty( $search->posts ) ) {
		foreach ( $search->posts as $search_post ) {
			$post_id = (int) $search_post->ID;
			$excerpt = wp_strip_all_tags( get_the_excerpt( $post_id ) );
			if ( '' === $excerpt ) {
				$excerpt = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
			}
			$results[] = array(
				'id' => $post_id,
				'title' => timeliner_normalize_plain_text( get_the_title( $post_id ) ),
				'url' => get_permalink( $post_id ),
				'date' => get_the_date( '', $post_id ),
				'excerpt' => timeliner_normalize_plain_text( wp_trim_words( $excerpt, 14, '...' ) ),
			);
		}
	}
	wp_reset_postdata();

	wp_send_json(
		array(
			'results' => $results,
		)
	);
}
add_action( 'wp_ajax_timeliner_live_search', 'timeliner_live_search_ajax' );
add_action( 'wp_ajax_nopriv_timeliner_live_search', 'timeliner_live_search_ajax' );


/*======================CONTACT FUNCTIONS==============*/
function timeliner_send_contact(){
	timeliner_verify_ajax_nonce();

	$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if( empty( $name ) || empty( $subject ) || empty( $email ) || empty( $message ) ){
		wp_send_json(
			array(
				'error' => __( 'All fields are required.', 'timeliner' ),
			)
		);
	}
	else if( !filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
		wp_send_json(
			array(
				'error' => __( 'E-mail address is not valid.', 'timeliner' ),
			)
		);
	}
	else{
		$email_to = timeliner_get_option( 'contact_form_email' );
		if ( empty( $email_to ) || ! is_email( $email_to ) ) {
			$email_to = get_option( 'admin_email' );
		}

		$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$subject = '[' . $site_name . '] ' . $subject;

		$message = "
			".__( 'Name: ', 'timeliner' )." {$name} \n			
			".__( 'Email: ', 'timeliner' )." {$email} \n
			".__( 'Message: ', 'timeliner' )."\n {$message} \n
		";
		$headers = timeliner_build_contact_mail_headers( $email, $name );
		
		$info = wp_mail( $email_to, $subject, $message, $headers );
		if( $info ){
			wp_send_json(
				array(
					'success' => __( 'Your message was successfully submitted.', 'timeliner' ),
				)
			);
		}
		else{
			wp_send_json(
				array(
					'error' => __( 'Unexpected error while attempting to send e-mail.', 'timeliner' ),
				)
			);
		}
		
	}
}
add_action('wp_ajax_contact', 'timeliner_send_contact');
add_action('wp_ajax_nopriv_contact', 'timeliner_send_contact');

/* =======================================================SUBSCRIPTION FUNCTIONS */
function timeliner_send_subscription( $email = '' ){
	timeliner_verify_ajax_nonce();

	if ( empty( $email ) && isset( $_POST['email'] ) ) {
		$email = wp_unslash( $_POST['email'] );
	}
	$email = sanitize_email( $email );

	if( filter_var( $email, FILTER_VALIDATE_EMAIL ) ){
		$mailchimp_library = locate_template( 'includes/mailchimp.php', false, false );
		if ( empty( $mailchimp_library ) || ! file_exists( $mailchimp_library ) ) {
			wp_send_json(
				array(
					'error' => __( 'Newsletter subscription is currently unavailable.', 'timeliner' ),
				)
			);
		}

		require_once $mailchimp_library;
		if ( ! class_exists( 'MailChimp' ) ) {
			wp_send_json(
				array(
					'error' => __( 'Newsletter subscription is currently unavailable.', 'timeliner' ),
				)
			);
		}

		$chimp_api = timeliner_get_option("mail_chimp_api");
		$chimp_list_id = timeliner_get_option("mail_chimp_list_id");
		if( !empty( $chimp_api ) && !empty( $chimp_list_id ) ){
			$mc = new MailChimp( $chimp_api );
			$result = $mc->call('lists/subscribe', array(
				'id'                => $chimp_list_id,
				'email'             => array( 'email' => $email )
			));
			
			if( $result === false) {
				wp_send_json(
					array(
						'error' => __( 'There was an error contacting the API, please try again.', 'timeliner' ),
					)
				);
			}
			else if( isset($result['status']) && $result['status'] == 'error' ){
				wp_send_json(
					array(
						'error' => wp_json_encode( $result ),
					)
				);
			}
			else{
				wp_send_json(
					array(
						'success' => __( 'You have successuffly subscribed to the newsletter.', 'timeliner' ),
					)
				);
			}
			
		}
		else{
			wp_send_json(
				array(
					'error' => __( 'API data are not yet set.', 'timeliner' ),
				)
			);
		}
	}
	else{
		wp_send_json(
			array(
				'error' => __( 'Email is empty or invalid.', 'timeliner' ),
			)
		);
	}
}
add_action('wp_ajax_subscribe', 'timeliner_send_subscription');
add_action('wp_ajax_nopriv_subscribe', 'timeliner_send_subscription');

function timeliner_hex2rgb( $hex ){
	$hex = str_replace("#", "", $hex);

	$r = hexdec(substr($hex,0,2));
	$g = hexdec(substr($hex,2,2));
	$b = hexdec(substr($hex,4,2));
	return $r.", ".$g.", ".$b; 
}

function timeliner_get_avatar_url($get_avatar){
	$matches = array();
	preg_match("/src='(.*?)'/i", $get_avatar, $matches);
	if( empty( $matches[1] ) ){
		preg_match("/src=\"(.*?)\"/i", $get_avatar, $matches);
	}
	return isset( $matches[1] ) ? $matches[1] : '';
}

function timeliner_comments( $comment, $args, $depth ) {
	$GLOBALS['comment'] = $comment;
	$add_below = ''; 
	?>
	<!-- comment -->
	<div class="row comment-row <?php echo $comment->comment_parent != '0' ? 'comment-margin-left' : ''; ?> ">
		<!-- comment media -->
		<div class="col-md-2">
			<?php 
			$avatar = timeliner_get_avatar_url( get_avatar( $comment, 150 ) );
			if( !empty( $avatar ) ): ?>
				<img src="<?php echo esc_url( $avatar ); ?>" class="img-responsive" title="" alt="">
			<?php endif; ?>
		</div><!-- .comment media -->
		<!-- comment content -->
		<div class="col-md-10">
			<h6 class="comment-name">
				<?php comment_author(); ?><br/>
				<small><?php comment_time( 'F j, Y '.__('@','timeliner').' H:i' ); ?> </small>
			</h6>
			<?php 
			if ($comment->comment_approved != '0'){
			?>
				<?php comment_text(); ?>
			<?php 
			}
			else{ ?>
				<p><?php _e('Your comment is awaiting moderation.', 'timeliner'); ?></p>				
			<?php
			}
			?>
			<?php 
			comment_reply_link( 
				array_merge( 
					$args, 
					array( 
						'reply_text' => '<i class="fa fa-share"></i> <small>'.__( 'Reply', 'timeliner' ).'</small>', 
						'add_below' => $add_below, 
						'depth' => $depth, 
						'max_depth' => $args['max_depth'] 
					) 
				) 
			); ?>
			<div class="clearfix"></div>
		</div><!-- .comment content -->		
	</div><!-- .comment -->
	<?php  
}

function timeliner_end_comments(){
	return "";
}

function timeliner_embed_html( $html ) {
    return '<div class="video-container">' . $html . '</div>';
}
add_filter( 'embed_oembed_html', 'timeliner_embed_html', 10, 3 );
add_filter( 'video_embed_html', 'timeliner_embed_html' ); // Jetpack

/* add new column to the posts listing in the admin area*/
function timeliner_set_extra_columns( $columns ){
	$columns = array_slice($columns, 0, count($columns) - 1, true) + array("views" => __( 'Views', 'popularity' )) + array_slice($columns, count($columns) - 1, count($columns) - 1, true) ;	
	$columns = array_slice($columns, 0, count($columns) - 1, true) + array("likes" => __( 'Likes', 'popularity' )) + array_slice($columns, count($columns) - 1, count($columns) - 1, true) ;	
	return $columns;
}
add_filter( 'manage_edit-post_columns', 'timeliner_set_extra_columns' );

function bogismo_extra_columns( $column, $post_id ){
	switch ( $column ) {
		case 'views' :
			$views = get_post_meta( $post_id, 'views' );
			if( !empty( $views ) ){
				echo array_shift( $views );
			}
			else{
				echo '0';
			}
			break;
		case 'likes' :
			$likes = get_post_meta( $post_id, 'likes' );
			if( !empty( $likes ) ){
				echo array_shift( $likes );
			}
			else{
				echo '0';
			}
			break;			
	}
}
add_action( 'manage_post_posts_custom_column' , 'bogismo_extra_columns' , 10, 2 );

function timeliner_sorting_by_extra( $columns ){
	$custom = array(
		'views'	=> 'views',
		'likes'	=> 'likes',
	);
	return wp_parse_args($custom, $columns);
}
add_filter( 'manage_edit-post_sortable_columns', 'timeliner_sorting_by_extra' );

function timeliner_sort_by_extra( $query ){
	if( ! is_admin() ){
		return;	
	}

	$orderby = $query->get( 'orderby');
	if( $orderby == 'views' ){
		$query->set( 'meta_key', $orderby );
		$query->set( 'orderby', 'meta_value_num' );
	}
	else if( $orderby == 'likes'  ){
		$query->set( 'meta_key', $orderby );
		$query->set( 'orderby', 'meta_value_num' );		
	}
}
add_action( 'pre_get_posts', 'timeliner_sort_by_extra' );

/* get post views */
function timeliner_get_post_extra( $meta_key, $post_id = '' ){
	if( empty( $post_id ) ){
		$post_id = get_the_ID();
	}
	
	$extra_count = get_post_meta( $post_id, $meta_key );
	if( !empty( $extra_count ) ){
		return $extra_count[0];
	}
	else{
		return 0;
	}
}

function timeliner_password_form() {
	global $post;
	$label = 'pwbox-'.( empty( $post->ID ) ? rand() : $post->ID );
	$form = '<form class="protected-post-form" action="' . site_url() . '/wp-login.php?action=postpass" method="post">
				' . __( "This post is password protected. To view it please enter your password below:", "timeliner" ) . '
				<label for="' . $label . '">' . __( "Password:", "timeliner" ) . ' </label><div class="timeliner-form"><input name="post_password" class="form-control" id="' . $label . '" type="password" /><button type="submit" class="btn btn-default submit_form" aria-label="' . esc_attr__( "Password:", "timeliner" ) . '"><i class="fa fa-sign-in" aria-hidden="true"></i></button></div>
			</form>
	';
	return $form;
}
add_filter( 'the_password_form', 'timeliner_password_form' );

/* record post views */
function timeliner_count_post_extra( $meta_key = '', $post_id = '' ){
	$can_increment = true;
	$echo = false;
	/* if it is ajax it means that it is likes */
	if( empty( $meta_key ) ){
		timeliner_verify_ajax_nonce();

		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
		$meta_key = 'likes';
		$ip_address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$ip_hash = wp_hash( $ip_address );

		if ( empty( $post_id ) ) {
			wp_send_json(
				array(
					'error' => __( 'Invalid post.', 'timeliner' ),
				)
			);
		}

		$ip_meta = get_post_meta( $post_id, 'ip_likes', false );
		if( in_array( $ip_address, $ip_meta, true ) || in_array( $ip_hash, $ip_meta, true ) ){
			$can_increment = false;
		}
		else{
			$echo = true;
			add_post_meta( $post_id, 'ip_likes', $ip_hash, false );
		}
	}
	else if( empty( $post_id ) ){
		$post_id = get_the_ID();
	}
	if( $can_increment == true ){		
		$extra_count = get_post_meta( $post_id, $meta_key );
		if( !empty( $extra_count ) ){
			$extra_count = $extra_count[0] + 1;
		}
		else{
			$extra_count = 1;
		}
	
		update_post_meta( $post_id, $meta_key, $extra_count );
		
		if( $echo ){
			wp_send_json(
				array(
					"count" => $extra_count
				)
			);
		}
		else{
			return $extra_count;
		}
	}
	else{
		wp_send_json(
			array(
				"error" => __( 'You have already liked this post', 'timeliner' ),
			)
		);
	}
}
add_action('wp_ajax_likes', 'timeliner_count_post_extra');
add_action('wp_ajax_nopriv_likes', 'timeliner_count_post_extra');

function timeliner_increase_views(){
	$post_meta = get_post_meta( get_the_ID(), 'views' );
	$count = 1;
	if( !empty( $post_meta ) ){
		$count = $post_meta[0] + 1;
	}
	
	update_post_meta( get_the_ID(), 'views', $count );
}

function timeliner_login_branding_enabled() {
	return '1' === get_theme_mod( 'timeliner_login_branding_enable', '0' );
}

function timeliner_login_branding_css() {
	if ( ! timeliner_login_branding_enabled() ) {
		return;
	}

	$logo = esc_url( (string) get_theme_mod( 'timeliner_login_logo', '' ) );
	$bg_image = esc_url( (string) get_theme_mod( 'timeliner_login_background_image', '' ) );
	$bg_color = sanitize_hex_color( (string) get_theme_mod( 'timeliner_login_background_color', '#f1f1f1' ) );
	$form_bg = sanitize_hex_color( (string) get_theme_mod( 'timeliner_login_form_background_color', '#ffffff' ) );
	$button_bg = sanitize_hex_color( (string) get_theme_mod( 'timeliner_login_button_color', '#E74C3C' ) );
	$button_text = sanitize_hex_color( (string) get_theme_mod( 'timeliner_login_button_text_color', '#ffffff' ) );
	$link_color = sanitize_hex_color( (string) get_theme_mod( 'timeliner_login_link_color', '#E74C3C' ) );
	$accent_color = sanitize_hex_color( (string) timeliner_get_option( 'main_color' ) );
	$logo_width = max( 120, min( 420, absint( get_theme_mod( 'timeliner_login_logo_width', '320' ) ) ) );
	$logo_height = max( 40, min( 200, absint( get_theme_mod( 'timeliner_login_logo_height', '90' ) ) ) );
	$form_width = max( 240, min( 520, absint( get_theme_mod( 'timeliner_login_form_width', '420' ) ) ) );
	$top_spacing = max( 10, min( 120, absint( get_theme_mod( 'timeliner_login_top_spacing', '60' ) ) ) );

	if ( empty( $bg_color ) ) {
		$bg_color = '#f1f1f1';
	}
	if ( empty( $form_bg ) ) {
		$form_bg = '#ffffff';
	}
	if ( empty( $button_bg ) ) {
		$button_bg = '#E74C3C';
	}
	if ( empty( $button_text ) ) {
		$button_text = '#ffffff';
	}
	if ( empty( $link_color ) ) {
		$link_color = '#E74C3C';
	}
	if ( empty( $accent_color ) ) {
		$accent_color = $button_bg;
	}

	echo '<style id="timeliner-login-branding">';
	echo 'body.login{background-color:' . esc_attr( $bg_color ) . ';';
	if ( ! empty( $bg_image ) ) {
		echo 'background-image:url("' . esc_url( $bg_image ) . '");background-size:cover;background-position:center center;background-repeat:no-repeat;';
	}
	echo '}';
	echo 'body.login{min-height:100vh;display:grid;place-items:center;padding:24px 16px;box-sizing:border-box;}';
	echo 'body.login #login{padding-top:0;margin:0 auto;box-sizing:border-box;display:block;}';
	echo 'body.login #login h1 a{';
	if ( ! empty( $logo ) ) {
		echo 'background-image:url("' . esc_url( $logo ) . '");background-size:contain;background-position:center center;width:' . esc_attr( (string) $logo_width ) . 'px;height:' . esc_attr( (string) $logo_height ) . 'px;';
	} else {
		echo 'display:none;';
	}
	echo '}';
	echo 'body.login #loginform,body.login #registerform,body.login #lostpasswordform{background:' . esc_attr( $form_bg ) . ';border:4px solid ' . esc_attr( $accent_color ) . ';border-radius:12px;padding:34px 36px;box-shadow:0 16px 32px rgba(0,0,0,.2);}';
	echo 'body.login .message,body.login #login_error,body.login .success{border-left:4px solid ' . esc_attr( $accent_color ) . ';border-radius:8px;}';
	echo 'body.login #login{width:min(' . esc_attr( (string) $form_width ) . 'px,calc(100vw - 32px));max-width:calc(100vw - 32px);}';
	echo 'body.login .button-primary{background:' . esc_attr( $button_bg ) . ';border-color:' . esc_attr( $button_bg ) . ';color:' . esc_attr( $button_text ) . ';box-shadow:none;text-shadow:none;}';
	echo 'body.login .button-primary:hover,body.login .button-primary:focus{background:' . esc_attr( $button_bg ) . ';border-color:' . esc_attr( $button_bg ) . ';opacity:.92;}';
	echo 'body.login #nav a,body.login #backtoblog a,body.login a{color:' . esc_attr( $link_color ) . ';}';
	echo '</style>';
}
add_action( 'login_enqueue_scripts', 'timeliner_login_branding_css' );

function timeliner_login_branding_header_url( $url ) {
	if ( timeliner_login_branding_enabled() ) {
		return home_url( '/' );
	}

	return $url;
}
add_filter( 'login_headerurl', 'timeliner_login_branding_header_url' );

function timeliner_login_branding_header_text( $text ) {
	if ( timeliner_login_branding_enabled() ) {
		return get_bloginfo( 'name' );
	}

	return $text;
}
add_filter( 'login_headertext', 'timeliner_login_branding_header_text' );

function timeliner_login_show_language_selector() {
	$show = get_theme_mod( 'timeliner_login_show_language_selector', '1' );
	return '1' === (string) $show;
}
add_filter( 'login_display_language_dropdown', 'timeliner_login_show_language_selector' );

function timeliner_register_inline_related_post_block() {
	$style_handle = 'timeliner-inline-related-post-block';
	$editor_script_handle = 'timeliner-inline-related-post-block-editor';

	wp_register_style(
		$style_handle,
		get_template_directory_uri() . '/css/inline-related-post-block.css',
		array(),
		timeliner_asset_version( 'css/inline-related-post-block.css' )
	);

	wp_register_script(
		$editor_script_handle,
		get_template_directory_uri() . '/js/inline-related-post-block.js',
		array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data' ),
		timeliner_asset_version( 'js/inline-related-post-block.js' ),
		true
	);
	if ( function_exists( 'wp_set_script_translations' ) ) {
		wp_set_script_translations( $editor_script_handle, 'timeliner', get_template_directory() . '/languages' );
	}

	register_block_type(
		'timeliner/inline-related-post',
		array(
			'api_version' => 2,
			'editor_script' => $editor_script_handle,
			'style' => $style_handle,
			'editor_style' => $style_handle,
			'render_callback' => 'timeliner_render_inline_related_post_block',
			'attributes' => array(
				'postId' => array(
					'type' => 'number',
					'default' => 0,
				),
				'postType' => array(
					'type' => 'string',
					'default' => 'post',
				),
				'categoryId' => array(
					'type' => 'number',
					'default' => 0,
				),
				'introText' => array(
					'type' => 'string',
					'default' => 'Did you see my post:',
				),
				'linkText' => array(
					'type' => 'string',
					'default' => '',
				),
				'showExcerpt' => array(
					'type' => 'boolean',
					'default' => false,
				),
				'showThumbnail' => array(
					'type' => 'boolean',
					'default' => false,
				),
				'thumbnailSize' => array(
					'type' => 'string',
					'default' => 'small',
				),
				'thumbnailPosition' => array(
					'type' => 'string',
					'default' => 'top',
				),
				'variant' => array(
					'type' => 'string',
					'default' => 'card',
				),
			),
		)
	);
}
add_action( 'init', 'timeliner_register_inline_related_post_block' );

function timeliner_render_inline_related_post_block( $attributes ) {
	$post_id = isset( $attributes['postId'] ) ? absint( $attributes['postId'] ) : 0;
	if ( $post_id <= 0 ) {
		return '';
	}

	$post = get_post( $post_id );
	if ( ! $post || 'publish' !== $post->post_status ) {
		return '';
	}

	$intro_text = isset( $attributes['introText'] ) ? sanitize_text_field( $attributes['introText'] ) : '';
	if ( '' === $intro_text ) {
		$intro_text = __( 'Did you see my post:', 'timeliner' );
	}

	$link_text = isset( $attributes['linkText'] ) ? sanitize_text_field( $attributes['linkText'] ) : '';
	if ( '' === $link_text ) {
		$link_text = get_the_title( $post );
	}

	$variant = isset( $attributes['variant'] ) ? sanitize_key( $attributes['variant'] ) : 'card';
	if ( ! in_array( $variant, array( 'card', 'minimal' ), true ) ) {
		$variant = 'card';
	}

	$show_excerpt = ! empty( $attributes['showExcerpt'] );
	$show_thumbnail = ! empty( $attributes['showThumbnail'] );
	$thumbnail_size = isset( $attributes['thumbnailSize'] ) && 'medium' === $attributes['thumbnailSize'] ? 'medium' : 'small';
	$thumbnail_position = isset( $attributes['thumbnailPosition'] ) && 'left' === $attributes['thumbnailPosition'] ? 'left' : 'top';
	$excerpt = '';
	if ( $show_excerpt ) {
		$excerpt_source = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
		$excerpt = wp_trim_words( wp_strip_all_tags( $excerpt_source ), 22, '…' );
	}
	$thumbnail_html = '';
	if ( $show_thumbnail && has_post_thumbnail( $post ) ) {
		$thumbnail_html = get_the_post_thumbnail(
			$post,
			'medium' === $thumbnail_size ? 'medium' : 'thumbnail',
			array(
				'class' => 'timeliner-inline-related-post__thumb timeliner-inline-related-post__thumb--' . $thumbnail_size,
				'alt'   => $link_text,
			)
		);
	}

	$post_url = get_permalink( $post );
	if ( ! $post_url ) {
		return '';
	}

	$classes = 'timeliner-inline-related-post timeliner-inline-related-post--' . $variant . ' timeliner-inline-related-post--thumb-size-' . $thumbnail_size . ' timeliner-inline-related-post--thumb-position-' . $thumbnail_position;

	ob_start();
	?>
	<div class="<?php echo esc_attr( $classes ); ?>">
		<?php if ( '' !== $thumbnail_html ) : ?>
			<?php echo wp_kses_post( $thumbnail_html ); ?>
		<?php endif; ?>
		<p class="timeliner-inline-related-post__intro"><?php echo esc_html( $intro_text ); ?></p>
		<a class="timeliner-inline-related-post__link" href="<?php echo esc_url( $post_url ); ?>"><?php echo esc_html( $link_text ); ?></a>
		<?php if ( '' !== $excerpt ) : ?>
			<p class="timeliner-inline-related-post__excerpt"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
	</div>
	<?php

	return (string) ob_get_clean();
}
?>
