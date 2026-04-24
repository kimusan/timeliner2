<?php
	$image_size = 'post-thumbnail';
	if( is_home() ){
		$image_size = 'box-item';
	}
	$post_meta = get_post_custom();
	$iframe_audio = timeliner_get_smeta( 'iframe_audio', $post_meta, '' );
	$audio_type = timeliner_get_smeta( 'audio_type', $post_meta, '' );
	if( !empty( $iframe_audio ) ){
		if( $audio_type == 'embed' ){
			?>
			<div class="embed-responsive embed-responsive-16by9">
				<iframe src="<?php echo esc_url( $iframe_audio ) ?>" class="embed-responsive-item"></iframe>
			</div>
			<?php
		}
		else{
			if( has_post_thumbnail() ){
				?>
				<div class="relative">
					<?php
					the_post_thumbnail( $image_size );
					?>
					<div class="post-audio-absolute">
						<?php echo do_shortcode( '[audio mp3="' . esc_url( $iframe_audio ) . '"]' ); ?>
					</div>
				</div>
				<?php
			}
			else{
			?>
				<div class="post-audio">
					<?php echo do_shortcode( '[audio mp3="' . esc_url( $iframe_audio ) . '"]' ); ?>
				</div>			
			<?php
			}
		}
	}
	else{
		the_post_thumbnail( $image_size );
	}
?>
