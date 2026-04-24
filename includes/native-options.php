<?php

function timeliner_default_options() {
	return array(
		'site_logo' => '',
		'site_header' => 'text',
		'site_header_inner' => 'main',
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
		'body_bg_image' => '',
		'body_bg_color' => '#555555',
		'main_color' => '#E74C3C',
		'maincolor_btn_font_clr' => '#FFFFFF',
		'contact_form_email' => '',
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

	return wp_parse_args( $saved, $defaults );
}

function timeliner_sanitize_options( $input ) {
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$defaults = timeliner_default_options();
	$output = timeliner_get_options();

	foreach ( $defaults as $key => $default_value ) {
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
			case 'header_bg_color':
			case 'body_bg_color':
			case 'main_color':
			case 'maincolor_btn_font_clr':
				$sanitized_color = sanitize_hex_color( $value );
				$output[ $key ] = $sanitized_color ? $sanitized_color : $default_value;
				break;
			case 'contact_form_email':
				$output[ $key ] = sanitize_email( $value );
				break;
			case 'site_logo':
			case 'site_favicon':
			case 'header_bg_image':
			case 'body_bg_image':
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

function timeliner_render_option_field( $id, $label, $type = 'text', $args = array() ) {
	$options = timeliner_get_options();
	$value = isset( $options[ $id ] ) ? $options[ $id ] : '';
	$name = 'timeliner[' . $id . ']';

	echo '<tr>';
	echo '<th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th>';
	echo '<td>';

	if ( 'select' === $type ) {
		echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( (array) $args['options'] as $option_value => $option_label ) {
			echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( $value, $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
		}
		echo '</select>';
	} elseif ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="3" cols="60">' . esc_textarea( $value ) . '</textarea>';
	} else {
		$input_type = in_array( $type, array( 'text', 'email', 'url' ), true ) ? $type : 'text';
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

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Timeliner Settings', 'timeliner' ) . '</h1>';
	echo '<form method="post" action="options.php">';

	settings_fields( 'timeliner_options_group' );
	echo '<table class="form-table" role="presentation">';

	timeliner_render_option_field( 'site_logo', __( 'Site Logo URL', 'timeliner' ), 'url' );
	timeliner_render_option_field(
		'site_header',
		__( 'Header Info', 'timeliner' ),
		'select',
		array(
			'options' => array(
				'text' => __( 'Only Text', 'timeliner' ),
				'logo' => __( 'Only Logo', 'timeliner' ),
				'logo_text' => __( 'Logo And Text', 'timeliner' ),
			),
		)
	);
	timeliner_render_option_field(
		'site_header_inner',
		__( 'Inner Header', 'timeliner' ),
		'select',
		array(
			'options' => array(
				'main' => __( 'Main Image', 'timeliner' ),
				'featured' => __( 'Featured Image', 'timeliner' ),
			),
		)
	);
	timeliner_render_option_field( 'site_favicon', __( 'Favicon URL', 'timeliner' ), 'url' );
	timeliner_render_option_field( 'seo_keywords', __( 'SEO Keywords', 'timeliner' ), 'text' );
	timeliner_render_option_field( 'seo_description', __( 'SEO Description', 'timeliner' ), 'textarea' );
	timeliner_render_option_field( 'mail_chimp_api', __( 'Mailchimp API Key', 'timeliner' ), 'text' );
	timeliner_render_option_field( 'mail_chimp_list_id', __( 'Mailchimp List ID', 'timeliner' ), 'text' );
	timeliner_render_option_field( 'header_bg_image', __( 'Header Background Image URL', 'timeliner' ), 'url' );
	timeliner_render_option_field( 'header_bg_color', __( 'Header Background Color', 'timeliner' ), 'text', array( 'description' => '#RRGGBB' ) );
	timeliner_render_option_field( 'title_font', __( 'Title Font', 'timeliner' ), 'select', array( 'options' => timeliner_all_google_fonts() ) );
	timeliner_render_option_field( 'text_font', __( 'Text Font', 'timeliner' ), 'select', array( 'options' => timeliner_all_google_fonts() ) );
	timeliner_render_option_field( 'body_bg_image', __( 'Body Background Image URL', 'timeliner' ), 'url' );
	timeliner_render_option_field( 'body_bg_color', __( 'Body Background Color', 'timeliner' ), 'text', array( 'description' => '#RRGGBB' ) );
	timeliner_render_option_field( 'main_color', __( 'Main Color', 'timeliner' ), 'text', array( 'description' => '#RRGGBB' ) );
	timeliner_render_option_field( 'maincolor_btn_font_clr', __( 'Main Color Button Font', 'timeliner' ), 'text', array( 'description' => '#RRGGBB' ) );
	timeliner_render_option_field( 'contact_form_email', __( 'Contact Form Email', 'timeliner' ), 'email' );

	echo '</table>';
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
