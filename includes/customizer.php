<?php

function timeliner_customize_sanitize_color( $value ) {
	$color = sanitize_hex_color( $value );
	return $color ? $color : '';
}

function timeliner_customize_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	if ( ! $control || empty( $control->choices ) ) {
		return $setting->default;
	}

	return array_key_exists( $value, $control->choices ) ? $value : $setting->default;
}

function timeliner_customize_sanitize_range_0_100( $value ) {
	return (string) max( 0, min( 100, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_0_30( $value ) {
	return (string) max( 0, min( 30, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_12_28( $value ) {
	return (string) max( 12, min( 28, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_16_72( $value ) {
	return (string) max( 16, min( 72, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_24_120( $value ) {
	return (string) max( 24, min( 120, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_24_140( $value ) {
	return (string) max( 24, min( 140, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_10_60( $value ) {
	return (string) max( 10, min( 60, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_120_420( $value ) {
	return (string) max( 120, min( 420, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_40_200( $value ) {
	return (string) max( 40, min( 200, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_240_520( $value ) {
	return (string) max( 240, min( 520, absint( $value ) ) );
}

function timeliner_customize_sanitize_range_10_120( $value ) {
	return (string) max( 10, min( 120, absint( $value ) ) );
}

function timeliner_customize_sanitize_checkbox( $value ) {
	return ! empty( $value ) ? '1' : '0';
}

function timeliner_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'timeliner_live_design',
		array(
			'title'       => __( 'Timeliner Live Design', 'timeliner' ),
			'priority'    => 30,
			'description' => __( 'Quick visual controls for live preview. Values are saved to Timeliner theme options.', 'timeliner' ),
		)
	);

	$wp_customize->add_setting(
		'timeliner[site_logo]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'site_logo' ),
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'timeliner_site_logo_control',
			array(
				'label'    => __( 'Site Logo', 'timeliner' ),
				'section'  => 'timeliner_live_design',
				'settings' => 'timeliner[site_logo]',
			)
		)
	);

	$wp_customize->add_setting(
		'timeliner[site_header]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'site_header' ),
			'sanitize_callback' => 'timeliner_customize_sanitize_select',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_site_header_control',
		array(
			'label'    => __( 'Header Display', 'timeliner' ),
			'section'  => 'timeliner_live_design',
			'settings' => 'timeliner[site_header]',
			'type'     => 'select',
			'choices'  => array(
				'text'      => __( 'Only Text', 'timeliner' ),
				'logo'      => __( 'Only Logo', 'timeliner' ),
				'logo_text' => __( 'Logo And Text', 'timeliner' ),
			),
		)
	);

	$live_design_images = array(
		'header_bg_image' => __( 'Header Background Image', 'timeliner' ),
		'body_bg_image'   => __( 'Body Background Image', 'timeliner' ),
	);
	foreach ( $live_design_images as $setting_key => $label ) {
		$setting_id = 'timeliner[' . $setting_key . ']';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => timeliner_defaults( $setting_key ),
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'timeliner_' . $setting_key . '_control',
				array(
					'label'    => $label,
					'section'  => 'timeliner_live_design',
					'settings' => $setting_id,
				)
			)
		);
	}

	$live_design_colors = array(
		'header_bg_color'        => __( 'Header Background Color', 'timeliner' ),
		'body_bg_color'          => __( 'Body Background Color', 'timeliner' ),
		'main_color'             => __( 'Main Color', 'timeliner' ),
		'maincolor_btn_font_clr' => __( 'Main Color Button Font', 'timeliner' ),
		'title_font_color'       => __( 'Site Title Color', 'timeliner' ),
		'headline_font_color'    => __( 'Headlines Color', 'timeliner' ),
		'body_font_color'        => __( 'Body Text Color', 'timeliner' ),
	);
	foreach ( $live_design_colors as $setting_key => $label ) {
		$setting_id = 'timeliner[' . $setting_key . ']';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => timeliner_defaults( $setting_key ),
				'sanitize_callback' => 'timeliner_customize_sanitize_color',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'timeliner_' . $setting_key . '_control',
				array(
					'label'    => $label,
					'section'  => 'timeliner_live_design',
					'settings' => $setting_id,
				)
			)
		);
	}

	$live_design_ranges = array(
		'navigation_overlay_opacity' => array(
			'label'       => __( 'Navigation Overlay Opacity', 'timeliner' ),
			'description' => __( '0 to 100', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_0_100',
			'min'         => 0,
			'max'         => 100,
		),
		'navigation_blur_px' => array(
			'label'       => __( 'Navigation Blur (px)', 'timeliner' ),
			'description' => __( '0 to 30', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_0_30',
			'min'         => 0,
			'max'         => 30,
		),
		'title_font_size' => array(
			'label'       => __( 'Site Title Size (px)', 'timeliner' ),
			'description' => __( '24 to 120', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_24_120',
			'min'         => 24,
			'max'         => 120,
		),
		'frontpage_title_font_size' => array(
			'label'       => __( 'Front Page Title Size (px)', 'timeliner' ),
			'description' => __( '24 to 140', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_24_140',
			'min'         => 24,
			'max'         => 140,
		),
		'frontpage_subtitle_font_size' => array(
			'label'       => __( 'Front Page Subtitle Size (px)', 'timeliner' ),
			'description' => __( '10 to 60', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_10_60',
			'min'         => 10,
			'max'         => 60,
		),
		'post_title_font_size' => array(
			'label'       => __( 'Post Title Size (px)', 'timeliner' ),
			'description' => __( '24 to 140', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_24_140',
			'min'         => 24,
			'max'         => 140,
		),
		'page_title_font_size' => array(
			'label'       => __( 'Page Title Size (px)', 'timeliner' ),
			'description' => __( '24 to 140', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_24_140',
			'min'         => 24,
			'max'         => 140,
		),
		'headline_font_size' => array(
			'label'       => __( 'Headlines Base Size (px)', 'timeliner' ),
			'description' => __( '16 to 72', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_16_72',
			'min'         => 16,
			'max'         => 72,
		),
		'body_font_size' => array(
			'label'       => __( 'Body Text Size (px)', 'timeliner' ),
			'description' => __( '12 to 28', 'timeliner' ),
			'sanitize'    => 'timeliner_customize_sanitize_range_12_28',
			'min'         => 12,
			'max'         => 28,
		),
	);
	foreach ( $live_design_ranges as $setting_key => $cfg ) {
		$setting_id = 'timeliner[' . $setting_key . ']';
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => timeliner_defaults( $setting_key ),
				'sanitize_callback' => $cfg['sanitize'],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'timeliner_' . $setting_key . '_control',
			array(
				'label'       => $cfg['label'],
				'description' => $cfg['description'],
				'section'     => 'timeliner_live_design',
				'settings'    => $setting_id,
				'type'        => 'range',
				'input_attrs' => array(
					'min'  => $cfg['min'],
					'max'  => $cfg['max'],
					'step' => 1,
				),
			)
		);
	}

	$wp_customize->add_setting(
		'timeliner[hero_reveal_animation]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'hero_reveal_animation' ),
			'sanitize_callback' => 'timeliner_customize_sanitize_select',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_hero_reveal_animation_control',
		array(
			'label'       => __( 'Front Page Reveal Animation', 'timeliner' ),
			'description' => __( 'Controls how the preloader reveals the front page hero section.', 'timeliner' ),
			'section'     => 'timeliner_live_design',
			'settings'    => 'timeliner[hero_reveal_animation]',
			'type'        => 'select',
			'choices'     => array(
				'curtain'  => __( 'Curtain (Default)', 'timeliner' ),
				'slide_up' => __( 'Slide Up', 'timeliner' ),
				'slide_down' => __( 'Slide Down', 'timeliner' ),
				'instant'  => __( 'Instant', 'timeliner' ),
			),
		)
	);

	$wp_customize->add_section(
		'timeliner_login_branding',
		array(
			'title'       => __( 'Login Branding', 'timeliner' ),
			'priority'    => 35,
			'description' => __( 'Optional styling for the WordPress login page.', 'timeliner' ),
		)
	);

	$login_toggles = array(
		'timeliner_login_branding_enable' => array(
			'label'   => __( 'Enable Login Branding', 'timeliner' ),
			'default' => '0',
		),
		'timeliner_login_show_language_selector' => array(
			'label'   => __( 'Show Language Selector', 'timeliner' ),
			'default' => '1',
		),
	);
	foreach ( $login_toggles as $setting_id => $cfg ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => $cfg['default'],
				'sanitize_callback' => 'timeliner_customize_sanitize_checkbox',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id . '_control',
			array(
				'label'    => $cfg['label'],
				'section'  => 'timeliner_login_branding',
				'settings' => $setting_id,
				'type'     => 'checkbox',
			)
		);
	}

	$login_images = array(
		'timeliner_login_logo'             => __( 'Login Logo', 'timeliner' ),
		'timeliner_login_background_image' => __( 'Login Background Image', 'timeliner' ),
	);
	foreach ( $login_images as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				$setting_id . '_control',
				array(
					'label'    => $label,
					'section'  => 'timeliner_login_branding',
					'settings' => $setting_id,
				)
			)
		);
	}

	$login_colors = array(
		'timeliner_login_background_color' => array(
			'label'   => __( 'Login Background Color', 'timeliner' ),
			'default' => '#f1f1f1',
		),
		'timeliner_login_form_background_color' => array(
			'label'   => __( 'Login Form Background', 'timeliner' ),
			'default' => '#ffffff',
		),
		'timeliner_login_button_color' => array(
			'label'   => __( 'Login Button Color', 'timeliner' ),
			'default' => '#E74C3C',
		),
		'timeliner_login_button_text_color' => array(
			'label'   => __( 'Login Button Text Color', 'timeliner' ),
			'default' => '#ffffff',
		),
		'timeliner_login_link_color' => array(
			'label'   => __( 'Login Link Color', 'timeliner' ),
			'default' => '#E74C3C',
		),
	);
	foreach ( $login_colors as $setting_id => $cfg ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => $cfg['default'],
				'sanitize_callback' => 'timeliner_customize_sanitize_color',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id . '_control',
				array(
					'label'    => $cfg['label'],
					'section'  => 'timeliner_login_branding',
					'settings' => $setting_id,
				)
			)
		);
	}

	$login_ranges = array(
		'timeliner_login_logo_width' => array(
			'label'       => __( 'Login Logo Width (px)', 'timeliner' ),
			'description' => __( '120 to 420', 'timeliner' ),
			'default'     => '320',
			'sanitize'    => 'timeliner_customize_sanitize_range_120_420',
			'min'         => 120,
			'max'         => 420,
		),
		'timeliner_login_logo_height' => array(
			'label'       => __( 'Login Logo Height (px)', 'timeliner' ),
			'description' => __( '40 to 200', 'timeliner' ),
			'default'     => '90',
			'sanitize'    => 'timeliner_customize_sanitize_range_40_200',
			'min'         => 40,
			'max'         => 200,
		),
		'timeliner_login_form_width' => array(
			'label'       => __( 'Login Form Width (px)', 'timeliner' ),
			'description' => __( '240 to 520', 'timeliner' ),
			'default'     => '420',
			'sanitize'    => 'timeliner_customize_sanitize_range_240_520',
			'min'         => 240,
			'max'         => 520,
		),
		'timeliner_login_top_spacing' => array(
			'label'       => __( 'Login Top Spacing (px)', 'timeliner' ),
			'description' => __( '10 to 120', 'timeliner' ),
			'default'     => '60',
			'sanitize'    => 'timeliner_customize_sanitize_range_10_120',
			'min'         => 10,
			'max'         => 120,
		),
	);
	foreach ( $login_ranges as $setting_id => $cfg ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'default'           => $cfg['default'],
				'sanitize_callback' => $cfg['sanitize'],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id . '_control',
			array(
				'label'       => $cfg['label'],
				'description' => $cfg['description'],
				'section'     => 'timeliner_login_branding',
				'settings'    => $setting_id,
				'type'        => 'range',
				'input_attrs' => array(
					'min'  => $cfg['min'],
					'max'  => $cfg['max'],
					'step' => 1,
				),
			)
		);
	}
}
add_action( 'customize_register', 'timeliner_customize_register' );
