<?php

function timeliner_default_options() {
	return array(
		'site_logo' => '',
		'site_header' => 'text',
			'site_header_inner' => 'main',
			'header_layout_variant' => 'classic',
		'site_favicon' => '',
		'footer_copyrights' => '',
		'seo_keywords' => '',
		'seo_description' => '',
		'mail_chimp_api' => '',
		'mail_chimp_list_id' => '',
		'header_bg_image' => '',
		'header_bg_color' => '#666666',
			'title_font' => 'Roboto+Slab',
			'text_font' => 'Roboto+Slab',
			'title_font_size' => '72',
			'frontpage_title_font_size' => '72',
			'post_title_font_size' => '72',
			'page_title_font_size' => '72',
			'frontpage_subtitle_font_size' => '16',
			'frontpage_title_font_size_tablet' => '56',
			'post_title_font_size_tablet' => '56',
			'page_title_font_size_tablet' => '56',
			'frontpage_subtitle_font_size_tablet' => '15',
			'frontpage_title_font_size_mobile' => '42',
			'post_title_font_size_mobile' => '42',
			'page_title_font_size_mobile' => '42',
			'frontpage_subtitle_font_size_mobile' => '14',
			'headline_font_size' => '38',
			'body_font_size' => '16',
			'headline_font_size_tablet' => '34',
			'body_font_size_tablet' => '15',
			'headline_font_size_mobile' => '30',
			'body_font_size_mobile' => '14',
			'title_font_color' => '#E74C3C',
			'headline_font_color' => '#454545',
			'body_font_color' => '#717171',
			'body_bg_image' => '',
			'body_bg_color' => '#555555',
		'main_color' => '#E74C3C',
		'maincolor_btn_font_clr' => '#FFFFFF',
		'navigation_overlay_opacity' => '45',
		'navigation_blur_px' => '8',
		'contact_form_email' => '',
		'contact_phone' => '',
		'contact_email' => '',
		'contact_address' => '',
		'contact_location_label' => '',
		'contact_map_embed_url' => '',
		'contact_show_info' => '1',
		'contact_show_social' => '1',
		'contact_show_map' => '1',
		'social_facebook' => '',
		'social_x' => '',
		'social_linkedin' => '',
		'social_instagram' => '',
		'social_youtube' => '',
		'social_github' => '',
		'social_mastodon' => '',
		'social_activitypub' => '',
		'social_bluesky' => '',
		'seo_enable_social_meta' => '1',
		'seo_og_type' => 'website',
		'seo_twitter_card' => 'summary_large_image',
		'seo_social_image' => '',
		'seo_enable_schema_jsonld' => '1',
		'schema_org_type' => 'Organization',
		'schema_org_name' => '',
		'schema_org_logo' => '',
		'schema_org_description' => '',
		'schema_enable_search_action' => '1',
		'schema_inherit_social_profiles' => '1',
		'schema_enable_article_schema' => '1',
		'schema_enable_breadcrumb_schema' => '1',
		'schema_custom_sameas' => '',
		'footer_show_social' => '0',
		'performance_disable_google_fonts' => '0',
		'performance_disable_modernizr' => '0',
		'performance_disable_preloader' => '0',
		'hero_reveal_animation' => 'curtain',
		'performance_privacy_mode_profile' => 'off',
		'performance_optimize_asset_loading' => '1',
		'performance_disable_gallery_assets' => '0',
		'performance_disable_slider_assets' => '0',
		'performance_preload_key_images' => '0',
		'popup_slidein_enable' => '0',
		'popup_slidein_delay_seconds' => '12',
		'popup_slidein_dismiss_days' => '30',
		'popup_slidein_content_version' => 'v1',
		'popup_slidein_device_target' => 'both',
		'popup_slidein_trigger_mode' => 'delay',
		'popup_slidein_scroll_percent' => '45',
		'popup_slidein_exit_intent_sensitivity' => '24',
		'popup_slidein_show_dont_show_checkbox' => '1',
		'popup_slidein_desktop_width' => '360',
		'popup_slidein_bg_color' => '#000000',
		'popup_slidein_border_color' => '#ffffff',
		'popup_slidein_text_color' => '#ffffff',
		'image_loading_mode' => 'lazy',
		'image_decoding_mode' => 'async',
			'image_fetchpriority_mode' => 'high_first',
			'image_skip_lazy_first_count' => '1',
			'timeline_navigation_mode' => 'load_more',
			'timeline_enable_year_filter' => '0',
			'related_enable_on_single' => '1',
			'related_mode' => 'taxonomy',
			'related_posts_count' => '3',
			'related_heading' => '',
		);
	}

function timeliner_defaults( $id ) {
	$defaults = timeliner_default_options();

	if ( isset( $defaults[ $id ] ) ) {
		return $defaults[ $id ];
	}

	return '';
}

function timeliner_get_options() {
	$defaults = timeliner_default_options();
	$saved = get_option( 'timeliner', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$options = wp_parse_args( $saved, $defaults );

	// Backward compatibility for older saved option key.
	if ( empty( $options['social_x'] ) && ! empty( $saved['social_twitter'] ) ) {
		$options['social_x'] = esc_url_raw( $saved['social_twitter'] );
	}
	if ( ( ! isset( $saved['performance_privacy_mode_profile'] ) || '' === $saved['performance_privacy_mode_profile'] ) && ! empty( $saved['performance_privacy_mode'] ) ) {
		$options['performance_privacy_mode_profile'] = 'strict';
	}

	return $options;
}

function timeliner_sanitize_options( $input ) {
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$defaults = timeliner_default_options();
	$output = timeliner_get_options();
	$checkbox_keys = array(
		'contact_show_info',
		'contact_show_social',
		'contact_show_map',
		'seo_enable_social_meta',
		'seo_enable_schema_jsonld',
		'footer_show_social',
		'schema_enable_search_action',
		'schema_inherit_social_profiles',
		'schema_enable_article_schema',
		'schema_enable_breadcrumb_schema',
		'performance_disable_google_fonts',
		'performance_disable_modernizr',
		'performance_disable_preloader',
		'performance_optimize_asset_loading',
		'performance_disable_gallery_assets',
		'performance_disable_slider_assets',
			'performance_preload_key_images',
			'popup_slidein_enable',
			'popup_slidein_show_dont_show_checkbox',
			'timeline_enable_year_filter',
			'related_enable_on_single',
		);

	foreach ( $defaults as $key => $default_value ) {
		if ( in_array( $key, $checkbox_keys, true ) ) {
			$output[ $key ] = ( isset( $input[ $key ] ) && '1' === (string) $input[ $key ] ) ? '1' : '0';
			continue;
		}

		if ( ! array_key_exists( $key, $input ) ) {
			continue;
		}

		$value = $input[ $key ];
		switch ( $key ) {
			case 'site_header':
				$output[ $key ] = in_array( $value, array( 'text', 'logo', 'logo_text' ), true ) ? $value : 'text';
				break;
				case 'site_header_inner':
					$output[ $key ] = in_array( $value, array( 'main', 'featured' ), true ) ? $value : 'main';
					break;
			case 'performance_privacy_mode_profile':
				$output[ $key ] = in_array( $value, array( 'off', 'strict', 'mirror' ), true ) ? $value : 'off';
				break;
			case 'hero_reveal_animation':
				if ( 'fade' === $value ) {
					$value = 'slide_down';
				}
				$output[ $key ] = in_array( $value, array( 'curtain', 'slide_up', 'slide_down', 'instant' ), true ) ? $value : 'curtain';
				break;
			case 'image_loading_mode':
				$output[ $key ] = in_array( $value, array( 'lazy', 'eager', 'auto' ), true ) ? $value : 'lazy';
				break;
			case 'image_decoding_mode':
				$output[ $key ] = in_array( $value, array( 'async', 'sync', 'auto' ), true ) ? $value : 'async';
				break;
			case 'image_fetchpriority_mode':
				$output[ $key ] = in_array( $value, array( 'high_first', 'auto' ), true ) ? $value : 'high_first';
				break;
				case 'image_skip_lazy_first_count':
					$output[ $key ] = (string) max( 0, min( 5, absint( $value ) ) );
					break;
				case 'popup_slidein_delay_seconds':
					$output[ $key ] = (string) max( 1, min( 120, absint( $value ) ) );
					break;
				case 'popup_slidein_dismiss_days':
					$output[ $key ] = (string) max( 1, min( 365, absint( $value ) ) );
					break;
				case 'popup_slidein_content_version':
					$sanitized_version = sanitize_key( $value );
					$output[ $key ] = '' !== $sanitized_version ? $sanitized_version : 'v1';
					break;
				case 'popup_slidein_device_target':
					$output[ $key ] = in_array( $value, array( 'both', 'desktop', 'mobile' ), true ) ? $value : 'both';
					break;
				case 'popup_slidein_trigger_mode':
					$output[ $key ] = in_array( $value, array( 'delay', 'scroll', 'exit_intent' ), true ) ? $value : 'delay';
					break;
				case 'popup_slidein_scroll_percent':
					$output[ $key ] = (string) max( 10, min( 95, absint( $value ) ) );
					break;
				case 'popup_slidein_exit_intent_sensitivity':
					$output[ $key ] = (string) max( 0, min( 80, absint( $value ) ) );
					break;
				case 'popup_slidein_desktop_width':
					$output[ $key ] = (string) max( 260, min( 720, absint( $value ) ) );
					break;
				case 'popup_slidein_bg_color':
				case 'popup_slidein_border_color':
				case 'popup_slidein_text_color':
					$sanitized_popup_color = sanitize_hex_color( $value );
					$output[ $key ] = $sanitized_popup_color ? $sanitized_popup_color : $default_value;
					break;
				case 'timeline_navigation_mode':
					$output[ $key ] = in_array( $value, array( 'load_more', 'pagination' ), true ) ? $value : 'load_more';
					break;
				case 'related_mode':
					$output[ $key ] = in_array( $value, array( 'taxonomy', 'random' ), true ) ? $value : 'taxonomy';
					break;
				case 'related_posts_count':
					$output[ $key ] = (string) max( 1, min( 6, absint( $value ) ) );
					break;
				case 'seo_og_type':
					$output[ $key ] = in_array( $value, array( 'website', 'article' ), true ) ? $value : 'website';
					break;
			case 'schema_org_type':
				$output[ $key ] = in_array( $value, array( 'Organization', 'Person' ), true ) ? $value : 'Organization';
				break;
			case 'seo_twitter_card':
				$output[ $key ] = in_array( $value, array( 'summary', 'summary_large_image' ), true ) ? $value : 'summary_large_image';
				break;
				case 'header_bg_color':
				case 'body_bg_color':
				case 'main_color':
				case 'maincolor_btn_font_clr':
				case 'title_font_color':
				case 'headline_font_color':
				case 'body_font_color':
					$sanitized_color = sanitize_hex_color( $value );
					$output[ $key ] = $sanitized_color ? $sanitized_color : $default_value;
					break;
			case 'navigation_overlay_opacity':
				$output[ $key ] = (string) max( 0, min( 100, absint( $value ) ) );
				break;
				case 'navigation_blur_px':
					$output[ $key ] = (string) max( 0, min( 30, absint( $value ) ) );
					break;
				case 'title_font_size':
					$output[ $key ] = (string) max( 24, min( 120, absint( $value ) ) );
					break;
				case 'frontpage_title_font_size':
				case 'post_title_font_size':
				case 'page_title_font_size':
				case 'frontpage_title_font_size_tablet':
				case 'post_title_font_size_tablet':
				case 'page_title_font_size_tablet':
				case 'frontpage_title_font_size_mobile':
				case 'post_title_font_size_mobile':
				case 'page_title_font_size_mobile':
					$output[ $key ] = (string) max( 24, min( 140, absint( $value ) ) );
					break;
				case 'frontpage_subtitle_font_size':
				case 'frontpage_subtitle_font_size_tablet':
				case 'frontpage_subtitle_font_size_mobile':
					$output[ $key ] = (string) max( 10, min( 60, absint( $value ) ) );
					break;
				case 'headline_font_size':
				case 'headline_font_size_tablet':
				case 'headline_font_size_mobile':
					$output[ $key ] = (string) max( 16, min( 72, absint( $value ) ) );
					break;
				case 'body_font_size':
				case 'body_font_size_tablet':
				case 'body_font_size_mobile':
					$output[ $key ] = (string) max( 12, min( 28, absint( $value ) ) );
					break;
				case 'contact_form_email':
				case 'contact_email':
					$output[ $key ] = sanitize_email( $value );
				break;
			case 'seo_description':
			case 'footer_copyrights':
			case 'contact_address':
			case 'schema_org_description':
			case 'schema_custom_sameas':
				$output[ $key ] = sanitize_textarea_field( $value );
				break;
			case 'site_logo':
			case 'site_favicon':
			case 'header_bg_image':
			case 'body_bg_image':
			case 'contact_map_embed_url':
			case 'seo_social_image':
			case 'schema_org_logo':
			case 'social_facebook':
			case 'social_x':
			case 'social_linkedin':
			case 'social_instagram':
			case 'social_youtube':
			case 'social_github':
			case 'social_mastodon':
			case 'social_activitypub':
			case 'social_bluesky':
				$output[ $key ] = esc_url_raw( $value );
				break;
			case 'title_font':
			case 'text_font':
				$fonts = timeliner_all_google_fonts();
				$output[ $key ] = isset( $fonts[ $value ] ) ? $value : $default_value;
				break;
			default:
				$output[ $key ] = sanitize_text_field( $value );
				break;
		}
	}

	return $output;
}

function timeliner_register_native_settings() {
	register_setting( 'timeliner_options_group', 'timeliner', 'timeliner_sanitize_options' );
}
add_action( 'admin_init', 'timeliner_register_native_settings' );

function timeliner_add_options_page() {
	add_theme_page(
		__( 'Timeliner Settings', 'timeliner' ),
		__( 'Timeliner Settings', 'timeliner' ),
		'manage_options',
		'timeliner_theme_options',
		'timeliner_render_options_page'
	);
}
add_action( 'admin_menu', 'timeliner_add_options_page' );

function timeliner_option_tabs() {
	return array(
		'branding' => array(
			'title' => __( 'Branding', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'site_logo',
					'label' => __( 'Site Logo', 'timeliner' ),
					'type' => 'media',
					'description' => __( 'Used for the main site logo.', 'timeliner' ),
				),
				array(
					'id' => 'site_favicon',
					'label' => __( 'Favicon', 'timeliner' ),
					'type' => 'media',
					'description' => __( 'Upload or select a site icon image.', 'timeliner' ),
				),
				array(
					'id' => 'site_header',
					'label' => __( 'Header Info', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'text' => __( 'Only Text', 'timeliner' ),
						'logo' => __( 'Only Logo', 'timeliner' ),
						'logo_text' => __( 'Logo And Text', 'timeliner' ),
					),
				),
					array(
						'id' => 'site_header_inner',
						'label' => __( 'Inner Header', 'timeliner' ),
						'type' => 'select',
						'options' => array(
							'main' => __( 'Main Image', 'timeliner' ),
							'featured' => __( 'Featured Image', 'timeliner' ),
						),
					),
				),
			),
		'appearance' => array(
			'title' => __( 'Appearance', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'header_bg_image',
					'label' => __( 'Header Background Image', 'timeliner' ),
					'type' => 'media',
				),
				array(
					'id' => 'header_bg_color',
					'label' => __( 'Header Background Color', 'timeliner' ),
					'type' => 'color',
				),
				array(
					'id' => 'body_bg_image',
					'label' => __( 'Body Background Image', 'timeliner' ),
					'type' => 'media',
				),
				array(
					'id' => 'body_bg_color',
					'label' => __( 'Body Background Color', 'timeliner' ),
					'type' => 'color',
				),
				array(
					'id' => 'main_color',
					'label' => __( 'Main Color', 'timeliner' ),
					'type' => 'color',
				),
				array(
					'id' => 'maincolor_btn_font_clr',
					'label' => __( 'Main Color Button Font', 'timeliner' ),
					'type' => 'color',
				),
				array(
					'id' => 'navigation_overlay_opacity',
					'label' => __( 'Navigation Overlay Opacity', 'timeliner' ),
					'type' => 'number',
					'description' => __( '0 to 100', 'timeliner' ),
				),
				array(
					'id' => 'navigation_blur_px',
					'label' => __( 'Navigation Blur (px)', 'timeliner' ),
					'type' => 'number',
					'description' => __( '0 to 30', 'timeliner' ),
				),
			),
		),
			'typography' => array(
				'title' => __( 'Typography', 'timeliner' ),
				'fields' => array(
				array(
					'id' => 'title_font',
					'label' => __( 'Title Font', 'timeliner' ),
					'type' => 'select',
					'options' => timeliner_all_google_fonts(),
				),
					array(
						'id' => 'text_font',
						'label' => __( 'Text Font', 'timeliner' ),
						'type' => 'select',
						'options' => timeliner_all_google_fonts(),
					),
					array(
						'id' => 'typography_group_desktop',
						'label' => __( 'Desktop Typography', 'timeliner' ),
						'type' => 'info',
						'content' => __( 'Used for larger screens (default breakpoint).', 'timeliner' ),
					),
					array(
						'id' => 'title_font_size',
						'label' => __( 'Site Title Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 120', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_title_font_size',
						'label' => __( 'Front Page Title Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_subtitle_font_size',
						'label' => __( 'Front Page Subtitle Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '10 to 60', 'timeliner' ),
					),
					array(
						'id' => 'post_title_font_size',
						'label' => __( 'Post Title Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'page_title_font_size',
						'label' => __( 'Page Title Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'headline_font_size',
						'label' => __( 'Headlines Base Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '16 to 72', 'timeliner' ),
					),
					array(
						'id' => 'body_font_size',
						'label' => __( 'Body Text Size (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '12 to 28', 'timeliner' ),
					),
					array(
						'id' => 'typography_group_tablet',
						'label' => __( 'Tablet Typography', 'timeliner' ),
						'type' => 'info',
						'content' => __( 'Used for medium screens up to 1024px width.', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_title_font_size_tablet',
						'label' => __( 'Front Page Title Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_subtitle_font_size_tablet',
						'label' => __( 'Front Page Subtitle Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '10 to 60', 'timeliner' ),
					),
					array(
						'id' => 'post_title_font_size_tablet',
						'label' => __( 'Post Title Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'page_title_font_size_tablet',
						'label' => __( 'Page Title Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'headline_font_size_tablet',
						'label' => __( 'Headlines Base Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '16 to 72', 'timeliner' ),
					),
					array(
						'id' => 'body_font_size_tablet',
						'label' => __( 'Body Text Size (Tablet, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '12 to 28', 'timeliner' ),
					),
					array(
						'id' => 'typography_group_mobile',
						'label' => __( 'Mobile Typography', 'timeliner' ),
						'type' => 'info',
						'content' => __( 'Used for screens up to 768px width.', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_title_font_size_mobile',
						'label' => __( 'Front Page Title Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'frontpage_subtitle_font_size_mobile',
						'label' => __( 'Front Page Subtitle Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '10 to 60', 'timeliner' ),
					),
					array(
						'id' => 'post_title_font_size_mobile',
						'label' => __( 'Post Title Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'page_title_font_size_mobile',
						'label' => __( 'Page Title Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '24 to 140', 'timeliner' ),
					),
					array(
						'id' => 'headline_font_size_mobile',
						'label' => __( 'Headlines Base Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '16 to 72', 'timeliner' ),
					),
					array(
						'id' => 'body_font_size_mobile',
						'label' => __( 'Body Text Size (Mobile, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '12 to 28', 'timeliner' ),
					),
					array(
						'id' => 'title_font_color',
						'label' => __( 'Site Title Color', 'timeliner' ),
						'type' => 'color',
					),
					array(
						'id' => 'headline_font_color',
						'label' => __( 'Headlines Color', 'timeliner' ),
						'type' => 'color',
					),
					array(
						'id' => 'body_font_color',
						'label' => __( 'Body Text Color', 'timeliner' ),
						'type' => 'color',
					),
				),
			),
		'seo' => array(
			'title' => __( 'SEO', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'seo_keywords',
					'label' => __( 'SEO Keywords', 'timeliner' ),
					'type' => 'text',
				),
				array(
					'id' => 'seo_description',
					'label' => __( 'SEO Description', 'timeliner' ),
					'type' => 'textarea',
				),
				array(
					'id' => 'seo_enable_social_meta',
					'label' => __( 'Enable Open Graph / X Card Meta', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'seo_og_type',
					'label' => __( 'Open Graph Type', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'website' => __( 'Website', 'timeliner' ),
						'article' => __( 'Article', 'timeliner' ),
					),
				),
				array(
					'id' => 'seo_twitter_card',
					'label' => __( 'X Card Type', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'summary_large_image' => __( 'Summary Large Image', 'timeliner' ),
						'summary' => __( 'Summary', 'timeliner' ),
					),
				),
				array(
					'id' => 'seo_social_image',
					'label' => __( 'Default Social Share Image', 'timeliner' ),
					'type' => 'media',
				),
			),
		),
		'schema' => array(
			'title' => __( 'Schema', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'seo_enable_schema_jsonld',
					'label' => __( 'Enable JSON-LD Schema', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'schema_org_type',
					'label' => __( 'Entity Type', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'Organization' => __( 'Organization', 'timeliner' ),
						'Person' => __( 'Person', 'timeliner' ),
					),
				),
				array(
					'id' => 'schema_org_name',
					'label' => __( 'Entity Name', 'timeliner' ),
					'type' => 'text',
					'description' => __( 'Leave empty to use the site title.', 'timeliner' ),
				),
				array(
					'id' => 'schema_org_logo',
					'label' => __( 'Schema Logo Image', 'timeliner' ),
					'type' => 'media',
				),
				array(
					'id' => 'schema_org_description',
					'label' => __( 'Schema Description', 'timeliner' ),
					'type' => 'textarea',
					'description' => __( 'Leave empty to use SEO description.', 'timeliner' ),
				),
				array(
					'id' => 'schema_enable_search_action',
					'label' => __( 'Include SearchAction Schema', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'schema_enable_article_schema',
					'label' => __( 'Include Article Schema On Single Posts', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'schema_enable_breadcrumb_schema',
					'label' => __( 'Include BreadcrumbList Schema', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'schema_inherit_social_profiles',
					'label' => __( 'Use Social URLs As sameAs', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'schema_custom_sameas',
					'label' => __( 'Additional sameAs URLs', 'timeliner' ),
					'type' => 'textarea',
					'description' => __( 'One URL per line.', 'timeliner' ),
				),
				array(
					'id' => 'schema_validation_tips',
					'label' => __( 'Schema Validation Tips', 'timeliner' ),
					'type' => 'info',
					'content' => __( 'After saving, test your site with Google Rich Results Test and Schema.org Validator. Ensure logo URL is public and sameAs URLs are valid profile links.', 'timeliner' ),
				),
			),
		),
		'integrations' => array(
			'title' => __( 'Integrations', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'mail_chimp_api',
					'label' => __( 'Mailchimp API Key', 'timeliner' ),
					'type' => 'text',
				),
				array(
					'id' => 'mail_chimp_list_id',
					'label' => __( 'Mailchimp List ID', 'timeliner' ),
					'type' => 'text',
				),
			),
		),
		'contact' => array(
			'title' => __( 'Contact', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'contact_form_email',
					'label' => __( 'Contact Form Email', 'timeliner' ),
					'type' => 'email',
				),
				array(
					'id' => 'contact_phone',
					'label' => __( 'Contact Phone', 'timeliner' ),
					'type' => 'text',
				),
				array(
					'id' => 'contact_email',
					'label' => __( 'Public Contact Email', 'timeliner' ),
					'type' => 'email',
				),
				array(
					'id' => 'contact_address',
					'label' => __( 'Contact Address', 'timeliner' ),
					'type' => 'textarea',
				),
				array(
					'id' => 'contact_location_label',
					'label' => __( 'Location Label', 'timeliner' ),
					'type' => 'text',
					'description' => __( 'For example: Copenhagen, Denmark', 'timeliner' ),
				),
				array(
					'id' => 'contact_map_embed_url',
					'label' => __( 'Map Embed URL', 'timeliner' ),
					'type' => 'url',
					'description' => __( 'Paste a Google Maps embed URL to show a map on the contact page.', 'timeliner' ),
				),
				array(
					'id' => 'contact_show_info',
					'label' => __( 'Show Contact Information Block', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'contact_show_social',
					'label' => __( 'Show Social Links Block', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'contact_show_map',
					'label' => __( 'Show Map Block', 'timeliner' ),
					'type' => 'checkbox',
				),
			),
		),
		'social' => array(
			'title' => __( 'Social', 'timeliner' ),
			'fields' => array(
				array(
					'id' => 'social_facebook',
					'label' => __( 'Facebook URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_x',
					'label' => __( 'X URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_linkedin',
					'label' => __( 'LinkedIn URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_instagram',
					'label' => __( 'Instagram URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_youtube',
					'label' => __( 'YouTube URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_github',
					'label' => __( 'GitHub URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_mastodon',
					'label' => __( 'Mastodon URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_activitypub',
					'label' => __( 'ActivityPub URL', 'timeliner' ),
					'type' => 'url',
				),
				array(
					'id' => 'social_bluesky',
					'label' => __( 'Bluesky URL', 'timeliner' ),
					'type' => 'url',
				),
			),
		),
			'footer' => array(
				'title' => __( 'Footer', 'timeliner' ),
				'fields' => array(
				array(
					'id' => 'footer_copyrights',
					'label' => __( 'Footer Text', 'timeliner' ),
					'type' => 'textarea',
				),
				array(
					'id' => 'footer_show_social',
					'label' => __( 'Show Social Links In Footer', 'timeliner' ),
					'type' => 'checkbox',
					),
				),
			),
			'timeline' => array(
				'title' => __( 'Timeline', 'timeliner' ),
				'fields' => array(
					array(
						'id' => 'timeline_navigation_mode',
						'label' => __( 'Archive Navigation Mode', 'timeliner' ),
						'type' => 'select',
						'options' => array(
							'load_more' => __( 'Load More Button', 'timeliner' ),
							'pagination' => __( 'Numbered Pagination', 'timeliner' ),
						),
						'description' => __( 'How archive pages navigate between older entries.', 'timeliner' ),
					),
					array(
						'id' => 'timeline_enable_year_filter',
						'label' => __( 'Enable Year Filter On Archives', 'timeliner' ),
						'type' => 'checkbox',
					),
				),
			),
			'single' => array(
				'title' => __( 'Single', 'timeliner' ),
				'fields' => array(
					array(
						'id' => 'related_enable_on_single',
						'label' => __( 'Enable Related Posts Section', 'timeliner' ),
						'type' => 'checkbox',
					),
					array(
						'id' => 'related_mode',
						'label' => __( 'Related Posts Source', 'timeliner' ),
						'type' => 'select',
						'options' => array(
							'taxonomy' => __( 'Same Categories First', 'timeliner' ),
							'random' => __( 'Random Posts', 'timeliner' ),
						),
					),
					array(
						'id' => 'related_posts_count',
						'label' => __( 'Related Posts Count', 'timeliner' ),
						'type' => 'number',
						'description' => __( 'How many posts to show (1-6).', 'timeliner' ),
					),
					array(
						'id' => 'related_heading',
						'label' => __( 'Related Section Heading', 'timeliner' ),
						'type' => 'text',
						'description' => __( 'Leave empty to use default heading.', 'timeliner' ),
					),
				),
			),
			'popup' => array(
				'title' => __( 'Popup', 'timeliner' ),
				'fields' => array(
					array(
						'id' => 'popup_slidein_enable',
						'label' => __( 'Enable Front Page Slide-in Popup', 'timeliner' ),
						'type' => 'checkbox',
					),
					array(
						'id' => 'popup_slidein_delay_seconds',
						'label' => __( 'Popup Delay (seconds)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '1 to 120', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_device_target',
						'label' => __( 'Device Target', 'timeliner' ),
						'type' => 'select',
						'options' => array(
							'both' => __( 'Desktop and Mobile', 'timeliner' ),
							'desktop' => __( 'Desktop Only', 'timeliner' ),
							'mobile' => __( 'Mobile Only', 'timeliner' ),
						),
					),
					array(
						'id' => 'popup_slidein_trigger_mode',
						'label' => __( 'Trigger Mode', 'timeliner' ),
						'type' => 'select',
						'options' => array(
							'delay' => __( 'Time Delay', 'timeliner' ),
							'scroll' => __( 'Scroll Depth', 'timeliner' ),
							'exit_intent' => __( 'Exit Intent', 'timeliner' ),
						),
					),
					array(
						'id' => 'popup_slidein_scroll_percent',
						'label' => __( 'Scroll Trigger (%)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '10 to 95', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_exit_intent_sensitivity',
						'label' => __( 'Exit Intent Top Zone (px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '0 to 80', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_dismiss_days',
						'label' => __( 'Dismiss Timeout (days)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '1 to 365', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_desktop_width',
						'label' => __( 'Popup Width (Desktop, px)', 'timeliner' ),
						'type' => 'number',
						'description' => __( '260 to 720', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_bg_color',
						'label' => __( 'Popup Background Color', 'timeliner' ),
						'type' => 'color',
					),
					array(
						'id' => 'popup_slidein_border_color',
						'label' => __( 'Popup Border Color', 'timeliner' ),
						'type' => 'color',
					),
					array(
						'id' => 'popup_slidein_text_color',
						'label' => __( 'Popup Text Color', 'timeliner' ),
						'type' => 'color',
					),
					array(
						'id' => 'popup_slidein_content_version',
						'label' => __( 'Content Version Key', 'timeliner' ),
						'type' => 'text',
						'description' => __( 'Change this value when popup content changes to show it again immediately.', 'timeliner' ),
					),
					array(
						'id' => 'popup_widget_hint',
						'label' => __( 'Widget Area', 'timeliner' ),
						'type' => 'info',
						'content' => __( 'Add widgets under Appearance > Widgets in the \"Slide-in Popup\" area.', 'timeliner' ),
					),
					array(
						'id' => 'popup_slidein_show_dont_show_checkbox',
						'label' => __( 'Show \"Do not show again\" checkbox', 'timeliner' ),
						'type' => 'checkbox',
					),
				),
			),
			'images' => array(
				'title' => __( 'Images', 'timeliner' ),
				'fields' => array(
				array(
					'id' => 'image_loading_mode',
					'label' => __( 'Image Loading Mode', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'lazy' => __( 'Lazy', 'timeliner' ),
						'eager' => __( 'Eager', 'timeliner' ),
						'auto' => __( 'Browser Default', 'timeliner' ),
					),
				),
				array(
					'id' => 'image_decoding_mode',
					'label' => __( 'Image Decoding Mode', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'async' => __( 'Async', 'timeliner' ),
						'sync' => __( 'Sync', 'timeliner' ),
						'auto' => __( 'Browser Default', 'timeliner' ),
					),
				),
				array(
					'id' => 'image_fetchpriority_mode',
					'label' => __( 'Fetch Priority Mode', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'high_first' => __( 'High For First Meaningful Image', 'timeliner' ),
						'auto' => __( 'Browser Default', 'timeliner' ),
					),
				),
				array(
					'id' => 'image_skip_lazy_first_count',
					'label' => __( 'Eager Images At Top', 'timeliner' ),
					'type' => 'number',
					'description' => __( 'How many initial attachment images should skip lazy loading (0-5).', 'timeliner' ),
				),
			),
		),
			'performance' => array(
				'title' => __( 'Performance', 'timeliner' ),
				'fields' => array(
				array(
					'id' => 'performance_profile_action',
					'label' => __( 'Performance Profiles', 'timeliner' ),
					'type' => 'profile_action',
					'description' => __( 'Apply a predefined performance profile to quickly tune optimization behavior.', 'timeliner' ),
				),
				array(
					'id' => 'performance_privacy_mode_profile',
					'label' => __( 'Privacy Mode Profile', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'off' => __( 'Off', 'timeliner' ),
						'strict' => __( 'Strict Privacy (Block External Resources)', 'timeliner' ),
						'mirror' => __( 'Local Mirror (Use Locally Mirrored External Assets)', 'timeliner' ),
					),
					'description' => __( 'Strict blocks third-party assets. Local Mirror uses local cached copies for supported external assets.', 'timeliner' ),
				),
				array(
					'id' => 'performance_disable_google_fonts',
					'label' => __( 'Disable Google Fonts Loading', 'timeliner' ),
					'type' => 'checkbox',
					'description' => __( 'If Privacy Mode is set to Strict, external fonts stay blocked regardless of this toggle.', 'timeliner' ),
				),
				array(
					'id' => 'performance_disable_modernizr',
					'label' => __( 'Disable Modernizr Script', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'performance_disable_preloader',
					'label' => __( 'Disable Preloader Animation', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'hero_reveal_animation',
					'label' => __( 'Front Page Reveal Animation', 'timeliner' ),
					'type' => 'select',
					'options' => array(
						'curtain' => __( 'Curtain (Default)', 'timeliner' ),
						'slide_up' => __( 'Slide Up', 'timeliner' ),
						'slide_down' => __( 'Slide Down', 'timeliner' ),
						'instant' => __( 'Instant', 'timeliner' ),
					),
					'description' => __( 'Controls how the preloader reveals the front page hero section.', 'timeliner' ),
				),
				array(
					'id' => 'performance_optimize_asset_loading',
					'label' => __( 'Enable Conditional Asset Loading', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'performance_disable_gallery_assets',
					'label' => __( 'Disable Gallery Popup Assets', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'performance_disable_slider_assets',
					'label' => __( 'Disable Slider Assets', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'performance_preload_key_images',
					'label' => __( 'Preload Key Header Images', 'timeliner' ),
					'type' => 'checkbox',
				),
				array(
					'id' => 'performance_mirror_assets_action',
					'label' => __( 'Local Mirror Assets', 'timeliner' ),
					'type' => 'mirror_action',
					'description' => __( 'Fetch and store local copies of supported external assets used by this theme.', 'timeliner' ),
				),
				array(
					'id' => 'performance_diagnostics',
					'label' => __( 'Performance Diagnostics', 'timeliner' ),
					'type' => 'diagnostics',
					),
				),
			),
			'maintenance' => array(
				'title' => __( 'Maintenance', 'timeliner' ),
				'fields' => array(
					array(
						'id' => 'maintenance_export',
						'label' => __( 'Export Settings', 'timeliner' ),
						'type' => 'maintenance_export',
						'description' => __( 'Copy JSON or download a backup file before major changes.', 'timeliner' ),
					),
					array(
						'id' => 'maintenance_import',
						'label' => __( 'Import Settings', 'timeliner' ),
						'type' => 'maintenance_import',
						'description' => __( 'Paste a previously exported JSON payload and import it.', 'timeliner' ),
					),
					array(
						'id' => 'maintenance_reset_all',
						'label' => __( 'Reset All Settings', 'timeliner' ),
						'type' => 'maintenance_reset_all',
						'description' => __( 'Reset all theme settings back to defaults.', 'timeliner' ),
					),
					array(
						'id' => 'maintenance_reset_section',
						'label' => __( 'Reset Section', 'timeliner' ),
						'type' => 'maintenance_reset_section',
						'description' => __( 'Reset one settings tab to its defaults.', 'timeliner' ),
					),
					array(
						'id' => 'maintenance_help',
						'label' => __( 'Support Notes', 'timeliner' ),
						'type' => 'info',
						'content' => __( 'Tip: Export settings before using reset/import. If import fails, verify the JSON is complete and valid.', 'timeliner' ),
					),
					array(
						'id' => 'maintenance_system_report',
						'label' => __( 'System Report & Changelog', 'timeliner' ),
						'type' => 'maintenance_system_report',
					),
				),
			),
		);
	}

function timeliner_enqueue_options_assets( $hook_suffix ) {
	if ( 'appearance_page_timeliner_theme_options' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style(
		'timeliner-options-admin',
		get_template_directory_uri() . '/css/admin-options.css',
		array( 'wp-color-picker' ),
		timeliner_asset_version( 'css/admin-options.css' )
	);
	wp_enqueue_script(
		'timeliner-options-admin',
		get_template_directory_uri() . '/js/admin-options.js',
		array( 'jquery', 'wp-color-picker' ),
		timeliner_asset_version( 'js/admin-options.js' ),
		true
	);
	wp_localize_script(
			'timeliner-options-admin',
			'timelinerOptionsUi',
			array(
				'mediaTitle' => __( 'Select or Upload Image', 'timeliner' ),
				'mediaButton' => __( 'Use This Image', 'timeliner' ),
				'copySuccess' => __( 'Report copied to clipboard.', 'timeliner' ),
				'copyError' => __( 'Copy failed. Please copy the report manually.', 'timeliner' ),
				'resetAllConfirm' => __( 'Reset all theme settings to defaults? This cannot be undone.', 'timeliner' ),
			)
		);
}
add_action( 'admin_enqueue_scripts', 'timeliner_enqueue_options_assets' );

function timeliner_performance_profiles() {
	return array(
		'balanced' => array(
			'label' => __( 'Balanced (Recommended)', 'timeliner' ),
			'description' => __( 'Keeps the default visual experience with conditional loading enabled.', 'timeliner' ),
			'values' => array(
				'performance_privacy_mode_profile' => 'off',
				'performance_disable_google_fonts' => '0',
				'performance_disable_modernizr' => '0',
				'performance_disable_preloader' => '0',
				'performance_optimize_asset_loading' => '1',
				'performance_disable_gallery_assets' => '0',
				'performance_disable_slider_assets' => '0',
				'performance_preload_key_images' => '0',
			),
		),
		'fast' => array(
			'label' => __( 'Fast', 'timeliner' ),
			'description' => __( 'Reduces payload and effects while keeping core media features.', 'timeliner' ),
			'values' => array(
				'performance_privacy_mode_profile' => 'off',
				'performance_disable_google_fonts' => '1',
				'performance_disable_modernizr' => '1',
				'performance_disable_preloader' => '1',
				'performance_optimize_asset_loading' => '1',
				'performance_disable_gallery_assets' => '0',
				'performance_disable_slider_assets' => '0',
				'performance_preload_key_images' => '1',
			),
		),
		'privacy_first' => array(
			'label' => __( 'Privacy First', 'timeliner' ),
			'description' => __( 'Blocks external resources and keeps optimization enabled.', 'timeliner' ),
			'values' => array(
				'performance_privacy_mode_profile' => 'strict',
				'performance_disable_google_fonts' => '1',
				'performance_disable_modernizr' => '1',
				'performance_disable_preloader' => '1',
				'performance_optimize_asset_loading' => '1',
				'performance_disable_gallery_assets' => '0',
				'performance_disable_slider_assets' => '0',
				'performance_preload_key_images' => '0',
			),
		),
	);
}

function timeliner_apply_performance_profile( $profile_key ) {
	$profile_key = sanitize_key( $profile_key );
	$profiles = timeliner_performance_profiles();
	if ( ! isset( $profiles[ $profile_key ] ) ) {
		return false;
	}

	$options = timeliner_get_options();
	foreach ( $profiles[ $profile_key ]['values'] as $key => $value ) {
		$options[ $key ] = $value;
	}

	update_option( 'timeliner', $options );
	return true;
}

function timeliner_handle_apply_performance_profile() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}

	check_admin_referer( 'timeliner_apply_performance_profile' );
	$profile = isset( $_GET['profile'] ) ? sanitize_key( wp_unslash( $_GET['profile'] ) ) : '';
	$ok = timeliner_apply_performance_profile( $profile );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'timeliner_theme_options',
				'timeliner_profile_status' => $ok ? 'ok' : 'error',
				'timeliner_profile' => $profile,
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_timeliner_apply_performance_profile', 'timeliner_handle_apply_performance_profile' );

function timeliner_build_export_payload() {
	return array(
		'format' => 'timeliner-options-export-v1',
		'generated_at' => gmdate( 'c' ),
		'site_url' => home_url( '/' ),
		'options' => timeliner_get_options(),
	);
}

function timeliner_handle_export_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}

	check_admin_referer( 'timeliner_export_options' );
	$payload = timeliner_build_export_payload();
	$json = wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( false === $json ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page' => 'timeliner_theme_options',
					'timeliner_maintenance_status' => 'export_error',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	nocache_headers();
	header( 'Content-Type: application/json; charset=' . get_bloginfo( 'charset' ) );
	header( 'Content-Disposition: attachment; filename=timeliner-settings-' . gmdate( 'Ymd-His' ) . '.json' );
	echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'admin_post_timeliner_export_options', 'timeliner_handle_export_options' );

function timeliner_handle_import_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}

	check_admin_referer( 'timeliner_import_options', '_wpnonce_timeliner_import_options' );
	$raw = isset( $_POST['timeliner_import_payload'] ) ? wp_unslash( $_POST['timeliner_import_payload'] ) : '';
	$decoded = json_decode( (string) $raw, true );
	if ( ! is_array( $decoded ) ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page' => 'timeliner_theme_options',
					'timeliner_maintenance_status' => 'import_error',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	$import_options = array();
	if ( isset( $decoded['options'] ) && is_array( $decoded['options'] ) ) {
		$import_options = $decoded['options'];
	} else {
		$import_options = $decoded;
	}

	$sanitized = timeliner_sanitize_options( $import_options );
	$current = timeliner_get_options();
	$changes = array();
	foreach ( $sanitized as $key => $value ) {
		$current_value = isset( $current[ $key ] ) ? $current[ $key ] : '';
		if ( (string) $current_value !== (string) $value ) {
			$changes[] = $key;
		}
	}

	$mode = isset( $_POST['timeliner_import_mode'] ) ? sanitize_key( wp_unslash( $_POST['timeliner_import_mode'] ) ) : 'apply';
	if ( 'preview' === $mode ) {
		set_transient(
			'timeliner_import_preview_' . get_current_user_id(),
			array(
				'count' => count( $changes ),
				'keys' => array_slice( $changes, 0, 40 ),
			),
			5 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect(
			add_query_arg(
				array(
					'page' => 'timeliner_theme_options',
					'timeliner_maintenance_status' => 'import_preview',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	update_option( 'timeliner', $sanitized );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'timeliner_theme_options',
				'timeliner_maintenance_status' => 'import_ok',
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_timeliner_import_options', 'timeliner_handle_import_options' );

function timeliner_handle_reset_all_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}

	check_admin_referer( 'timeliner_reset_all_settings' );
	update_option( 'timeliner', timeliner_default_options() );
	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'timeliner_theme_options',
				'timeliner_maintenance_status' => 'reset_all_ok',
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_timeliner_reset_all_settings', 'timeliner_handle_reset_all_settings' );

function timeliner_handle_reset_section() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'timeliner' ) );
	}

	check_admin_referer( 'timeliner_reset_section' );
	$section = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : '';
	$tabs = timeliner_option_tabs();
	$defaults = timeliner_default_options();
	$options = timeliner_get_options();

	if ( empty( $section ) || ! isset( $tabs[ $section ] ) || 'maintenance' === $section ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'page' => 'timeliner_theme_options',
					'timeliner_maintenance_status' => 'reset_error',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	foreach ( $tabs[ $section ]['fields'] as $field ) {
		if ( empty( $field['id'] ) ) {
			continue;
		}
		$field_id = $field['id'];
		if ( isset( $defaults[ $field_id ] ) ) {
			$options[ $field_id ] = $defaults[ $field_id ];
		}
	}
	update_option( 'timeliner', $options );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page' => 'timeliner_theme_options',
				'timeliner_maintenance_status' => 'reset_ok',
				'timeliner_maintenance_section' => $section,
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_timeliner_reset_section', 'timeliner_handle_reset_section' );

function timeliner_collect_maintenance_report() {
	global $wp_version;

	$theme = wp_get_theme();
	$active_plugins = (array) get_option( 'active_plugins', array() );
	$memory_limit = ini_get( 'memory_limit' );
	$upload_max = ini_get( 'upload_max_filesize' );
	$post_max = ini_get( 'post_max_size' );

	$report = array(
		'generated_at' => gmdate( 'c' ),
		'site_url' => home_url( '/' ),
		'theme_name' => $theme->get( 'Name' ),
		'theme_version' => $theme->get( 'Version' ),
		'wordpress_version' => (string) $wp_version,
		'php_version' => PHP_VERSION,
		'locale' => get_locale(),
		'active_plugins_count' => count( $active_plugins ),
		'active_plugins' => array_values( $active_plugins ),
		'memory_limit' => $memory_limit ? $memory_limit : '',
		'upload_max_filesize' => $upload_max ? $upload_max : '',
		'post_max_size' => $post_max ? $post_max : '',
		'wp_debug' => defined( 'WP_DEBUG' ) ? (bool) WP_DEBUG : false,
		'wp_memory_limit' => defined( 'WP_MEMORY_LIMIT' ) ? (string) WP_MEMORY_LIMIT : '',
		'wp_max_memory_limit' => defined( 'WP_MAX_MEMORY_LIMIT' ) ? (string) WP_MAX_MEMORY_LIMIT : '',
		'privacy_profile' => timeliner_privacy_mode_profile(),
		'performance_diagnostics' => timeliner_collect_performance_diagnostics(),
	);

	return $report;
}

function timeliner_collect_performance_diagnostics() {
	$privacy_profile = timeliner_privacy_mode_profile();
	$mirror_base = timeliner_local_mirror_dir_path();
	$mirror_files = array();
	$mirror_size = 0;

	if ( is_dir( $mirror_base ) ) {
		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $mirror_base, FilesystemIterator::SKIP_DOTS )
		);
		foreach ( $iterator as $file_info ) {
			if ( $file_info->isFile() ) {
				$mirror_files[] = $file_info->getPathname();
				$mirror_size += (int) $file_info->getSize();
			}
		}
	}

	$title_font_mirror = timeliner_mirrored_google_font_css_url( timeliner_get_option( 'title_font' ) );
	$text_font_mirror = timeliner_mirrored_google_font_css_url( timeliner_get_option( 'text_font' ) );
	$shim_html5 = timeliner_mirrored_legacy_shim_url( 'html5shiv.min.js' );
	$shim_respond = timeliner_mirrored_legacy_shim_url( 'respond.min.js' );

	return array(
		'privacy_profile' => $privacy_profile,
		'conditional_assets' => timeliner_option_enabled( 'performance_optimize_asset_loading' ),
		'google_fonts_disabled' => timeliner_option_enabled( 'performance_disable_google_fonts' ),
		'modernizr_disabled' => timeliner_option_enabled( 'performance_disable_modernizr' ),
		'preloader_disabled' => timeliner_option_enabled( 'performance_disable_preloader' ),
		'gallery_assets_disabled' => timeliner_option_enabled( 'performance_disable_gallery_assets' ),
		'slider_assets_disabled' => timeliner_option_enabled( 'performance_disable_slider_assets' ),
		'preload_key_images' => timeliner_option_enabled( 'performance_preload_key_images' ),
		'mirror_file_count' => count( $mirror_files ),
		'mirror_total_size' => size_format( $mirror_size ),
		'title_font_mirror' => ! empty( $title_font_mirror ),
		'text_font_mirror' => ! empty( $text_font_mirror ),
		'shim_html5' => ! empty( $shim_html5 ),
		'shim_respond' => ! empty( $shim_respond ),
	);
}

function timeliner_render_option_field( $field ) {
	$options = timeliner_get_options();
	$id = $field['id'];
	$label = isset( $field['label'] ) ? $field['label'] : $id;
	$type = isset( $field['type'] ) ? $field['type'] : 'text';
	$args = is_array( $field ) ? $field : array();
	$value = isset( $options[ $id ] ) ? $options[ $id ] : '';
	$name = 'timeliner[' . $id . ']';

	echo '<tr>';
	echo '<th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th>';
	echo '<td>';

	if ( 'select' === $type ) {
		echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( (array) ( isset( $args['options'] ) ? $args['options'] : array() ) as $option_value => $option_label ) {
			echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( $value, $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
		}
		echo '</select>';
	} elseif ( 'media' === $type ) {
		$preview_style = '';
		if ( empty( $value ) ) {
			$preview_style = ' style="display:none;"';
		}
		echo '<div class="timeliner-media-field">';
		echo '<input type="url" class="regular-text timeliner-media-url" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
		echo '<button type="button" class="button timeliner-media-select">' . esc_html__( 'Select Image', 'timeliner' ) . '</button> ';
		echo '<button type="button" class="button timeliner-media-remove">' . esc_html__( 'Remove', 'timeliner' ) . '</button>';
		echo '<div class="timeliner-media-preview"' . $preview_style . '>';
		echo '<img src="' . esc_url( $value ) . '" alt="" />';
		echo '</div>';
		echo '</div>';
	} elseif ( 'color' === $type ) {
		echo '<input type="text" class="timeliner-color-field" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" data-default-color="' . esc_attr( timeliner_defaults( $id ) ) . '" />';
	} elseif ( 'checkbox' === $type ) {
		echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0" />';
		echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( $value, '1', false ) . ' /> ' . esc_html__( 'Enabled', 'timeliner' ) . '</label>';
	} elseif ( 'mirror_action' === $type ) {
		$mirror_url = wp_nonce_url(
			admin_url( 'admin-post.php?action=timeliner_refresh_local_mirror' ),
			'timeliner_refresh_local_mirror'
		);
		echo '<a class="button button-secondary" href="' . esc_url( $mirror_url ) . '">' . esc_html__( 'Refresh Local Mirror', 'timeliner' ) . '</a>';
		} elseif ( 'profile_action' === $type ) {
		$profiles = timeliner_performance_profiles();
		echo '<div class="timeliner-performance-profiles">';
		foreach ( $profiles as $profile_key => $profile ) {
			$profile_url = wp_nonce_url(
				add_query_arg(
					array(
						'action' => 'timeliner_apply_performance_profile',
						'profile' => $profile_key,
					),
					admin_url( 'admin-post.php' )
				),
				'timeliner_apply_performance_profile'
			);
			echo '<p><a class="button button-secondary" href="' . esc_url( $profile_url ) . '">' . esc_html( $profile['label'] ) . '</a> ';
			echo '<span class="description">' . esc_html( $profile['description'] ) . '</span></p>';
		}
			echo '</div>';
		} elseif ( 'maintenance_export' === $type ) {
			$payload = timeliner_build_export_payload();
			$json = wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
			$export_url = wp_nonce_url(
				admin_url( 'admin-post.php?action=timeliner_export_options' ),
				'timeliner_export_options'
			);
			echo '<textarea readonly rows="10" cols="80" class="large-text code">' . esc_textarea( (string) $json ) . '</textarea>';
			echo '<p><a class="button button-secondary" href="' . esc_url( $export_url ) . '">' . esc_html__( 'Download Export File', 'timeliner' ) . '</a></p>';
		} elseif ( 'maintenance_import' === $type ) {
			echo '<textarea name="timeliner_import_payload" rows="10" cols="80" class="large-text code" placeholder="' . esc_attr__( 'Paste exported JSON here...', 'timeliner' ) . '"></textarea>';
			wp_nonce_field( 'timeliner_import_options', '_wpnonce_timeliner_import_options' );
			echo '<p><button type="submit" class="button button-secondary" name="timeliner_import_mode" value="preview" formaction="' . esc_url( admin_url( 'admin-post.php?action=timeliner_import_options' ) ) . '" formmethod="post">' . esc_html__( 'Preview Import Changes', 'timeliner' ) . '</button> ';
			echo '<button type="submit" class="button button-primary" name="timeliner_import_mode" value="apply" formaction="' . esc_url( admin_url( 'admin-post.php?action=timeliner_import_options' ) ) . '" formmethod="post">' . esc_html__( 'Import Settings', 'timeliner' ) . '</button></p>';
			$preview = get_transient( 'timeliner_import_preview_' . get_current_user_id() );
			if ( is_array( $preview ) && isset( $preview['count'], $preview['keys'] ) ) {
				echo '<div class="timeliner-import-preview">';
				echo '<p><strong>' . sprintf( esc_html__( 'Preview: %d setting(s) would change.', 'timeliner' ), absint( $preview['count'] ) ) . '</strong></p>';
				if ( ! empty( $preview['keys'] ) ) {
					echo '<p class="description">' . esc_html( implode( ', ', array_map( 'sanitize_key', (array) $preview['keys'] ) ) ) . '</p>';
				}
				echo '</div>';
			}
		} elseif ( 'maintenance_reset_all' === $type ) {
			$reset_all_url = wp_nonce_url(
				admin_url( 'admin-post.php?action=timeliner_reset_all_settings' ),
				'timeliner_reset_all_settings'
			);
			echo '<p><a class="button button-secondary timeliner-reset-all-settings" href="' . esc_url( $reset_all_url ) . '">' . esc_html__( 'Reset All To Defaults', 'timeliner' ) . '</a></p>';
		} elseif ( 'maintenance_reset_section' === $type ) {
			$tabs = timeliner_option_tabs();
			echo '<div class="timeliner-maintenance-reset-grid">';
			foreach ( $tabs as $tab_id => $tab_config ) {
				if ( 'maintenance' === $tab_id ) {
					continue;
				}
				$reset_url = wp_nonce_url(
					add_query_arg(
						array(
							'action' => 'timeliner_reset_section',
							'section' => $tab_id,
						),
						admin_url( 'admin-post.php' )
					),
					'timeliner_reset_section'
				);
				echo '<p><a class="button button-secondary" href="' . esc_url( $reset_url ) . '">' . sprintf( esc_html__( 'Reset %s', 'timeliner' ), esc_html( $tab_config['title'] ) ) . '</a></p>';
			}
			echo '</div>';
		} elseif ( 'maintenance_system_report' === $type ) {
			$report = timeliner_collect_maintenance_report();
			$report_json = wp_json_encode( $report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
			echo '<div class="timeliner-maintenance-report">';
			echo '<p><strong>' . esc_html__( 'Theme', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['theme_name'] ) . ' ' . esc_html( (string) $report['theme_version'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'WordPress', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['wordpress_version'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'PHP', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['php_version'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'Active Plugins', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['active_plugins_count'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'WP Debug', 'timeliner' ) . ':</strong> ' . esc_html( $report['wp_debug'] ? __( 'Enabled', 'timeliner' ) : __( 'Disabled', 'timeliner' ) ) . '</p>';
			echo '<p><strong>' . esc_html__( 'WP Memory Limit', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['wp_memory_limit'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'WP Max Memory Limit', 'timeliner' ) . ':</strong> ' . esc_html( (string) $report['wp_max_memory_limit'] ) . '</p>';
			echo '<p><strong>' . esc_html__( 'Current Privacy Profile', 'timeliner' ) . ':</strong> ' . esc_html( ucfirst( (string) $report['privacy_profile'] ) ) . '</p>';
			echo '<details><summary>' . esc_html__( 'Active Plugin Slugs', 'timeliner' ) . '</summary><p class="description">' . esc_html( implode( ', ', array_map( 'sanitize_text_field', (array) $report['active_plugins'] ) ) ) . '</p></details>';
			echo '<details><summary>' . esc_html__( 'Recent Theme Changelog Highlights', 'timeliner' ) . '</summary>';
			echo '<ul>';
			echo '<li>' . esc_html__( 'Added maintenance tools (export/import and per-section reset).', 'timeliner' ) . '</li>';
			echo '<li>' . esc_html__( 'Added bundled AJAX live-search widget for instant results.', 'timeliner' ) . '</li>';
			echo '<li>' . esc_html__( 'Added related-posts controls and optional timeline filters/navigation modes.', 'timeliner' ) . '</li>';
			echo '<li>' . esc_html__( 'Expanded SEO/Schema, accessibility, privacy, and image delivery controls.', 'timeliner' ) . '</li>';
			echo '</ul>';
			echo '</details>';
			echo '<textarea readonly rows="14" cols="80" class="large-text code">' . esc_textarea( (string) $report_json ) . '</textarea>';
			echo '<p><button type="button" class="button button-secondary timeliner-copy-report">' . esc_html__( 'Copy Report', 'timeliner' ) . '</button> <span class="timeliner-copy-report-status" aria-live="polite"></span></p>';
			echo '<p class="description">' . esc_html__( 'Share this report when requesting support.', 'timeliner' ) . '</p>';
			echo '</div>';
		} elseif ( 'diagnostics' === $type ) {
		$diag = timeliner_collect_performance_diagnostics();
		$privacy_label_map = array(
			'off' => __( 'Off', 'timeliner' ),
			'strict' => __( 'Strict', 'timeliner' ),
			'mirror' => __( 'Local Mirror', 'timeliner' ),
		);
		$privacy_label = isset( $privacy_label_map[ $diag['privacy_profile'] ] ) ? $privacy_label_map[ $diag['privacy_profile'] ] : $diag['privacy_profile'];
		echo '<div class="timeliner-performance-diagnostics">';
		echo '<p><strong>' . esc_html__( 'Privacy Profile', 'timeliner' ) . ':</strong> ' . esc_html( $privacy_label ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Conditional Assets', 'timeliner' ) . ':</strong> ' . esc_html( $diag['conditional_assets'] ? __( 'Enabled', 'timeliner' ) : __( 'Disabled', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Google Fonts', 'timeliner' ) . ':</strong> ' . esc_html( $diag['google_fonts_disabled'] ? __( 'Disabled by setting', 'timeliner' ) : __( 'Allowed by setting', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Modernizr', 'timeliner' ) . ':</strong> ' . esc_html( $diag['modernizr_disabled'] ? __( 'Disabled', 'timeliner' ) : __( 'Enabled', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Preloader', 'timeliner' ) . ':</strong> ' . esc_html( $diag['preloader_disabled'] ? __( 'Disabled', 'timeliner' ) : __( 'Enabled', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Gallery Assets', 'timeliner' ) . ':</strong> ' . esc_html( $diag['gallery_assets_disabled'] ? __( 'Disabled by setting', 'timeliner' ) : __( 'Allowed by setting', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Slider Assets', 'timeliner' ) . ':</strong> ' . esc_html( $diag['slider_assets_disabled'] ? __( 'Disabled by setting', 'timeliner' ) : __( 'Allowed by setting', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Local Mirror Files', 'timeliner' ) . ':</strong> ' . esc_html( (string) $diag['mirror_file_count'] ) . ' (' . esc_html( $diag['mirror_total_size'] ) . ')</p>';
		echo '<p><strong>' . esc_html__( 'Mirrored Title Font CSS', 'timeliner' ) . ':</strong> ' . esc_html( $diag['title_font_mirror'] ? __( 'Present', 'timeliner' ) : __( 'Missing', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Mirrored Text Font CSS', 'timeliner' ) . ':</strong> ' . esc_html( $diag['text_font_mirror'] ? __( 'Present', 'timeliner' ) : __( 'Missing', 'timeliner' ) ) . '</p>';
		echo '<p><strong>' . esc_html__( 'Mirrored Legacy Shims', 'timeliner' ) . ':</strong> ' . esc_html( ( $diag['shim_html5'] && $diag['shim_respond'] ) ? __( 'Present', 'timeliner' ) : __( 'Missing', 'timeliner' ) ) . '</p>';
		echo '</div>';
	} elseif ( 'info' === $type ) {
		$content = isset( $args['content'] ) ? $args['content'] : '';
		echo '<div class="timeliner-option-info"><p class="description">' . esc_html( $content ) . '</p></div>';
	} elseif ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="3" cols="60">' . esc_textarea( $value ) . '</textarea>';
	} else {
		$input_type = in_array( $type, array( 'text', 'email', 'url', 'number' ), true ) ? $type : 'text';
		echo '<input type="' . esc_attr( $input_type ) . '" class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" />';
	}

	if ( ! empty( $args['description'] ) ) {
		echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
	}

	echo '</td>';
	echo '</tr>';
}

function timeliner_render_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs = timeliner_option_tabs();
	$tab_ids = array_keys( $tabs );
	$default_tab = reset( $tab_ids );

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Timeliner Settings', 'timeliner' ) . '</h1>';
	if ( isset( $_GET['timeliner_mirror_status'] ) ) {
		$status = sanitize_text_field( wp_unslash( $_GET['timeliner_mirror_status'] ) );
		if ( 'ok' === $status ) {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Local mirror assets refreshed successfully.', 'timeliner' ) . '</p></div>';
		} elseif ( 'error' === $status ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Local mirror refresh failed. Check write permissions and try again.', 'timeliner' ) . '</p></div>';
		}
	}
		if ( isset( $_GET['timeliner_profile_status'] ) ) {
		$status = sanitize_text_field( wp_unslash( $_GET['timeliner_profile_status'] ) );
		$profile = isset( $_GET['timeliner_profile'] ) ? sanitize_key( wp_unslash( $_GET['timeliner_profile'] ) ) : '';
		$profiles = timeliner_performance_profiles();
		$profile_label = isset( $profiles[ $profile ] ) ? $profiles[ $profile ]['label'] : $profile;

		if ( 'ok' === $status ) {
			echo '<div class="notice notice-success"><p>' . sprintf( esc_html__( 'Performance profile applied: %s', 'timeliner' ), esc_html( $profile_label ) ) . '</p></div>';
		} elseif ( 'error' === $status ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Failed to apply performance profile.', 'timeliner' ) . '</p></div>';
			}
		}
		if ( isset( $_GET['timeliner_maintenance_status'] ) ) {
			$status = sanitize_text_field( wp_unslash( $_GET['timeliner_maintenance_status'] ) );
				if ( 'import_ok' === $status ) {
					echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings import completed successfully.', 'timeliner' ) . '</p></div>';
				} elseif ( 'import_preview' === $status ) {
					echo '<div class="notice notice-info"><p>' . esc_html__( 'Import preview generated. Review the change summary below before applying.', 'timeliner' ) . '</p></div>';
				} elseif ( 'import_error' === $status ) {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'Settings import failed. Please verify JSON format and try again.', 'timeliner' ) . '</p></div>';
			} elseif ( 'reset_ok' === $status ) {
				$section = isset( $_GET['timeliner_maintenance_section'] ) ? sanitize_key( wp_unslash( $_GET['timeliner_maintenance_section'] ) ) : '';
				$tabs = timeliner_option_tabs();
				$section_label = isset( $tabs[ $section ] ) ? $tabs[ $section ]['title'] : $section;
				echo '<div class="notice notice-success"><p>' . sprintf( esc_html__( 'Section reset completed: %s', 'timeliner' ), esc_html( $section_label ) ) . '</p></div>';
			} elseif ( 'reset_error' === $status ) {
				echo '<div class="notice notice-error"><p>' . esc_html__( 'Section reset failed. Invalid section or permissions.', 'timeliner' ) . '</p></div>';
				} elseif ( 'export_error' === $status ) {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'Settings export failed. Please try again.', 'timeliner' ) . '</p></div>';
				} elseif ( 'reset_all_ok' === $status ) {
					echo '<div class="notice notice-success"><p>' . esc_html__( 'All settings were reset to defaults.', 'timeliner' ) . '</p></div>';
				}
			}
	echo '<form method="post" action="options.php">';

	settings_fields( 'timeliner_options_group' );
	echo '<h2 class="nav-tab-wrapper timeliner-options-tabs">';
	foreach ( $tabs as $tab_id => $tab_config ) {
		$tab_class = ( $tab_id === $default_tab ) ? ' nav-tab-active' : '';
		echo '<a href="#timeliner-tab-' . esc_attr( $tab_id ) . '" class="nav-tab' . esc_attr( $tab_class ) . '" data-tab="' . esc_attr( $tab_id ) . '">' . esc_html( $tab_config['title'] ) . '</a>';
	}
	echo '</h2>';

	echo '<div class="timeliner-options-panels">';
	foreach ( $tabs as $tab_id => $tab_config ) {
		$panel_style = ( $tab_id === $default_tab ) ? '' : ' style="display:none;"';
		echo '<div class="timeliner-options-panel" id="timeliner-tab-' . esc_attr( $tab_id ) . '" data-tab="' . esc_attr( $tab_id ) . '"' . $panel_style . '>';
		echo '<table class="form-table" role="presentation">';
		foreach ( $tab_config['fields'] as $field ) {
			timeliner_render_option_field( $field );
		}
		echo '</table>';
		echo '</div>';
	}
	echo '</div>';

	submit_button();
	echo '</form>';
	echo '</div>';
}

function timeliner_get_option( $id ) {
	$options = timeliner_get_options();
	if ( isset( $options[ $id ] ) ) {
		return $options[ $id ];
	}

	return timeliner_defaults( $id );
}
