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

	$wp_customize->add_setting(
		'timeliner[header_bg_image]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'header_bg_image' ),
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'timeliner_header_bg_image_control',
			array(
				'label'    => __( 'Header Background Image', 'timeliner' ),
				'section'  => 'timeliner_live_design',
				'settings' => 'timeliner[header_bg_image]',
			)
		)
	);

	$wp_customize->add_setting(
		'timeliner[body_bg_image]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'body_bg_image' ),
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'timeliner_body_bg_image_control',
			array(
				'label'    => __( 'Body Background Image', 'timeliner' ),
				'section'  => 'timeliner_live_design',
				'settings' => 'timeliner[body_bg_image]',
			)
		)
	);

	$color_settings = array(
		'header_bg_color'        => __( 'Header Background Color', 'timeliner' ),
		'body_bg_color'          => __( 'Body Background Color', 'timeliner' ),
		'main_color'             => __( 'Main Color', 'timeliner' ),
		'maincolor_btn_font_clr' => __( 'Main Color Button Font', 'timeliner' ),
		'title_font_color'       => __( 'Site Title Color', 'timeliner' ),
		'headline_font_color'    => __( 'Headlines Color', 'timeliner' ),
		'body_font_color'        => __( 'Body Text Color', 'timeliner' ),
	);

	foreach ( $color_settings as $setting_key => $label ) {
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

	$wp_customize->add_setting(
		'timeliner[header_layout_variant]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'header_layout_variant' ),
			'sanitize_callback' => 'timeliner_customize_sanitize_select',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_header_layout_variant_control',
		array(
			'label'    => __( 'Header Layout Variant', 'timeliner' ),
			'section'  => 'timeliner_live_design',
			'settings' => 'timeliner[header_layout_variant]',
			'type'     => 'select',
			'choices'  => array(
				'classic' => __( 'Classic (Current Default)', 'timeliner' ),
				'split'   => __( 'Split Navigation', 'timeliner' ),
				'compact' => __( 'Compact Centered', 'timeliner' ),
			),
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

	$wp_customize->add_setting(
		'timeliner[navigation_overlay_opacity]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'navigation_overlay_opacity' ),
			'sanitize_callback' => 'timeliner_customize_sanitize_range_0_100',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_navigation_overlay_opacity_control',
		array(
			'label'       => __( 'Navigation Overlay Opacity', 'timeliner' ),
			'description' => __( '0 to 100', 'timeliner' ),
			'section'     => 'timeliner_live_design',
			'settings'    => 'timeliner[navigation_overlay_opacity]',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 100,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'timeliner[navigation_blur_px]',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => timeliner_defaults( 'navigation_blur_px' ),
			'sanitize_callback' => 'timeliner_customize_sanitize_range_0_30',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_navigation_blur_px_control',
		array(
			'label'       => __( 'Navigation Blur (px)', 'timeliner' ),
			'description' => __( '0 to 30', 'timeliner' ),
			'section'     => 'timeliner_live_design',
			'settings'    => 'timeliner[navigation_blur_px]',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 30,
				'step' => 1,
			),
			)
		);

	$size_settings = array(
		'title_font_size' => array(
			'label' => __( 'Site Title Size (px)', 'timeliner' ),
			'description' => __( '24 to 120', 'timeliner' ),
			'sanitize' => 'timeliner_customize_sanitize_range_24_120',
			'min' => 24,
			'max' => 120,
		),
		'headline_font_size' => array(
			'label' => __( 'Headlines Base Size (px)', 'timeliner' ),
			'description' => __( '16 to 72', 'timeliner' ),
			'sanitize' => 'timeliner_customize_sanitize_range_16_72',
			'min' => 16,
			'max' => 72,
		),
		'body_font_size' => array(
			'label' => __( 'Body Text Size (px)', 'timeliner' ),
			'description' => __( '12 to 28', 'timeliner' ),
			'sanitize' => 'timeliner_customize_sanitize_range_12_28',
			'min' => 12,
			'max' => 28,
		),
	);

	foreach ( $size_settings as $setting_key => $cfg ) {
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

	$wp_customize->add_section(
		'timeliner_login_branding',
		array(
			'title'       => __( 'Login Branding', 'timeliner' ),
			'priority'    => 35,
			'description' => __( 'Optional styling for the WordPress login page.', 'timeliner' ),
		)
	);

	$wp_customize->add_setting(
		'timeliner_login_branding_enable',
		array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '0',
			'sanitize_callback' => 'timeliner_customize_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_login_branding_enable_control',
		array(
			'label'    => __( 'Enable Login Branding', 'timeliner' ),
			'section'  => 'timeliner_login_branding',
			'settings' => 'timeliner_login_branding_enable',
			'type'     => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'timeliner_login_show_language_selector',
		array(
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'default'           => '1',
			'sanitize_callback' => 'timeliner_customize_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'timeliner_login_show_language_selector_control',
		array(
			'label'    => __( 'Show Language Selector', 'timeliner' ),
			'section'  => 'timeliner_login_branding',
			'settings' => 'timeliner_login_show_language_selector',
			'type'     => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'timeliner_login_logo',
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
			'timeliner_login_logo_control',
			array(
				'label'    => __( 'Login Logo', 'timeliner' ),
				'section'  => 'timeliner_login_branding',
				'settings' => 'timeliner_login_logo',
			)
		)
	);

	$wp_customize->add_setting(
		'timeliner_login_background_image',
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
			'timeliner_login_background_image_control',
			array(
				'label'    => __( 'Login Background Image', 'timeliner' ),
				'section'  => 'timeliner_login_branding',
				'settings' => 'timeliner_login_background_image',
			)
		)
	);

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

	$login_sizes = array(
		'timeliner_login_logo_width' => array(
			'label' => __( 'Login Logo Width (px)', 'timeliner' ),
			'description' => __( '120 to 420', 'timeliner' ),
			'default' => '320',
			'sanitize' => 'timeliner_customize_sanitize_range_120_420',
			'min' => 120,
			'max' => 420,
		),
		'timeliner_login_logo_height' => array(
			'label' => __( 'Login Logo Height (px)', 'timeliner' ),
			'description' => __( '40 to 200', 'timeliner' ),
			'default' => '90',
			'sanitize' => 'timeliner_customize_sanitize_range_40_200',
			'min' => 40,
			'max' => 200,
		),
		'timeliner_login_form_width' => array(
			'label' => __( 'Login Form Width (px)', 'timeliner' ),
			'description' => __( '240 to 520', 'timeliner' ),
			'default' => '360',
			'sanitize' => 'timeliner_customize_sanitize_range_240_520',
			'min' => 240,
			'max' => 520,
		),
		'timeliner_login_top_spacing' => array(
			'label' => __( 'Login Top Spacing (px)', 'timeliner' ),
			'description' => __( '10 to 120', 'timeliner' ),
			'default' => '60',
			'sanitize' => 'timeliner_customize_sanitize_range_10_120',
			'min' => 10,
			'max' => 120,
		),
	);

	foreach ( $login_sizes as $setting_id => $cfg ) {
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
