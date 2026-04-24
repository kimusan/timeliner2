<?php

function timeliner_smeta_images( $meta_key, $post_id, $default ) {
	if ( class_exists( 'SM_Frontend' ) ) {
		global $sm;
		return $sm->sm_get_meta( $meta_key, $post_id );
	}

	$images = get_post_meta( $post_id, $meta_key, true );
	if ( is_string( $images ) ) {
		$images = array_filter( array_map( 'absint', array_map( 'trim', explode( ',', $images ) ) ) );
	}
	if ( ! is_array( $images ) ) {
		$images = get_post_meta( $post_id, $meta_key, false );
	}
	$images = array_filter( array_map( 'absint', (array) $images ) );
	if ( ! empty( $images ) ) {
		return $images;
	}

	return $default;
}

function timeliner_get_smeta( $meta_key, $post_data = '', $default = '' ) {
	if ( is_array( $post_data ) && ! empty( $post_data[ $meta_key ] ) ) {
		return $post_data[ $meta_key ][0];
	}

	$meta_value = get_post_meta( get_the_ID(), $meta_key, true );
	if ( '' !== $meta_value && null !== $meta_value ) {
		return $meta_value;
	}

	return $default;
}

function timeliner_register_post_meta_fields() {
	$fields = array(
		'iframe_standard',
		'iframe_audio',
		'audio_type',
		'video',
		'video_type',
		'blockquote',
		'cite',
		'link',
	);

	foreach ( $fields as $field ) {
		register_post_meta(
			'post',
			$field,
			array(
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback' => function() {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	register_post_meta(
		'post',
		'gallery_images',
		array(
			'type' => 'array',
			'single' => true,
			'show_in_rest' => array(
				'schema' => array(
					'type' => 'array',
					'items' => array(
						'type' => 'integer',
					),
				),
			),
			'sanitize_callback' => function( $value ) {
				if ( is_string( $value ) ) {
					$value = explode( ',', $value );
				}
				return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
			},
			'auth_callback' => function() {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'timeliner_register_post_meta_fields' );

function timeliner_add_native_meta_box() {
	add_meta_box(
		'timeliner-native-meta',
		__( 'Timeliner Post Format Data', 'timeliner' ),
		'timeliner_render_native_meta_box',
		'post',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'timeliner_add_native_meta_box' );

function timeliner_render_native_meta_box( $post ) {
	wp_nonce_field( 'timeliner_save_post_meta', 'timeliner_post_meta_nonce' );

	$field_labels = array(
		'iframe_standard' => __( 'Standard Embed URL', 'timeliner' ),
		'iframe_audio' => __( 'Audio URL', 'timeliner' ),
		'audio_type' => __( 'Audio Type', 'timeliner' ),
		'video' => __( 'Video URL', 'timeliner' ),
		'video_type' => __( 'Video Type', 'timeliner' ),
		'blockquote' => __( 'Quote Text', 'timeliner' ),
		'cite' => __( 'Quote Author', 'timeliner' ),
		'link' => __( 'Link URL', 'timeliner' ),
		'gallery_images' => __( 'Gallery Image IDs', 'timeliner' ),
	);

	foreach ( $field_labels as $field => $label ) {
		$value = get_post_meta( $post->ID, $field, true );
		if ( 'gallery_images' === $field ) {
			$value = implode( ',', array_filter( array_map( 'absint', (array) $value ) ) );
		}

		echo '<p>';
		echo '<label for="' . esc_attr( $field ) . '"><strong>' . esc_html( $label ) . '</strong></label><br />';

		if ( 'blockquote' === $field ) {
			echo '<textarea class="widefat" rows="4" id="' . esc_attr( $field ) . '" name="' . esc_attr( $field ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'audio_type' === $field ) {
			echo '<select id="audio_type" name="audio_type">';
			echo '<option value="embed" ' . selected( $value, 'embed', false ) . '>' . esc_html__( 'Embed', 'timeliner' ) . '</option>';
			echo '<option value="direct" ' . selected( $value, 'direct', false ) . '>' . esc_html__( 'Direct Link', 'timeliner' ) . '</option>';
			echo '</select>';
		} elseif ( 'video_type' === $field ) {
			echo '<select id="video_type" name="video_type">';
			echo '<option value="remote" ' . selected( $value, 'remote', false ) . '>' . esc_html__( 'Embed', 'timeliner' ) . '</option>';
			echo '<option value="self" ' . selected( $value, 'self', false ) . '>' . esc_html__( 'Self Hosted', 'timeliner' ) . '</option>';
			echo '</select>';
		} else {
			echo '<input type="text" class="widefat" id="' . esc_attr( $field ) . '" name="' . esc_attr( $field ) . '" value="' . esc_attr( $value ) . '" />';
		}

		if ( 'gallery_images' === $field ) {
			echo '<small>' . esc_html__( 'Comma-separated attachment IDs.', 'timeliner' ) . '</small>';
		}
		echo '</p>';
	}
}

function timeliner_save_native_post_meta( $post_id ) {
	if ( ! isset( $_POST['timeliner_post_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['timeliner_post_meta_nonce'] ) ), 'timeliner_save_post_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'iframe_standard' => 'url',
		'iframe_audio' => 'url',
		'audio_type' => 'select_audio',
		'video' => 'url',
		'video_type' => 'select_video',
		'blockquote' => 'textarea',
		'cite' => 'text',
		'link' => 'url',
		'gallery_images' => 'ids',
	);

	foreach ( $fields as $field => $type ) {
		if ( ! isset( $_POST[ $field ] ) ) {
			delete_post_meta( $post_id, $field );
			continue;
		}

		$raw = wp_unslash( $_POST[ $field ] );

		switch ( $type ) {
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'select_audio':
				$value = in_array( $raw, array( 'embed', 'direct' ), true ) ? $raw : 'embed';
				break;
			case 'select_video':
				$value = in_array( $raw, array( 'remote', 'self' ), true ) ? $raw : 'remote';
				break;
			case 'ids':
				$value = array_values( array_filter( array_map( 'absint', array_map( 'trim', explode( ',', (string) $raw ) ) ) ) );
				break;
			default:
				$value = sanitize_text_field( $raw );
				break;
		}

		if ( empty( $value ) ) {
			delete_post_meta( $post_id, $field );
		} else {
			update_post_meta( $post_id, $field, $value );
		}
	}
}
add_action( 'save_post', 'timeliner_save_native_post_meta' );
