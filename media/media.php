<?php 
$image_size = 'post-thumbnail';
if( is_home() ){
	$image_size = 'box-item';
}	
$post_meta = get_post_custom();
$iframe_standard = timeliner_get_smeta( 'iframe_standard', $post_meta, '' );
if( !empty( $iframe_standard ) ){
	?>
	<div class="embed-responsive embed-responsive-16by9">
		<iframe src="<?php echo esc_url( $iframe_standard ) ?>" class="embed-responsive-item"></iframe>
	</div>
	<?php
}
else{
	the_post_thumbnail( $image_size );
}
?>