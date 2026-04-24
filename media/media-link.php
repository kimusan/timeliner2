<?php
$post_meta = get_post_custom();
$link = timeliner_get_smeta( 'link', $post_meta, '' );
if( !empty( $link ) ){
	?>
	<a href="<?php echo esc_url( $link ); ?>">
		<h2 class="break-word"><?php echo esc_html( $link ); ?></h2>
	</a>
	<?php
}
?>
