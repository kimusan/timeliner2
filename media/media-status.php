<?php
$image_size = 'post-thumbnail';
if( is_home() ){
	$image_size = 'box-item';
}

the_post_thumbnail( $image_size );
?>