<?php
$image_size = 'post-thumbnail';
if( is_home() ){
	$image_size = 'box-item';
}
$post_meta = get_post_custom();
$video_url = timeliner_get_smeta( 'video', $post_meta, '' );
$video_type = timeliner_get_smeta( 'video_type', $post_meta, '' );
if( !empty( $video_url ) ){
	if( $video_type == 'self'){
		?>
		<div class="embed-responsive embed-responsive-16by9">
			<video controls class="embed-responsive-item">
				<source src="<?php echo esc_url( $video_url ); ?>" type="video/ogg">
				<?php _e( 'Your browser does not support the video tag.', 'timeliner' ) ?>;
			</video>
		</div>
		<?php
	}
	else{
		?>
		<div class="embed-responsive embed-responsive-16by9">
			<iframe src="<?php echo esc_url( $video_url ); ?>" class="embed-responsive-item"></iframe>
		</div>
		<?php
	}
}
else{
	the_post_thumbnail( $image_size );
}
?>