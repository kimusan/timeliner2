<?php
$footer_text = timeliner_get_option( 'footer_copyrights' );
$show_footer_social = timeliner_option_enabled( 'footer_show_social' );
$social_links = timeliner_get_social_links();
$has_footer_social = false;
foreach ( $social_links as $social_link ) {
	if ( ! empty( $social_link['url'] ) ) {
		$has_footer_social = true;
		break;
	}
}
?>
<?php if ( ! empty( $footer_text ) || ( $show_footer_social && $has_footer_social ) ) : ?>
<section class="footer-meta">
	<div class="container">
		<div class="row">
			<div class="col-sm-8">
				<?php if ( ! empty( $footer_text ) ) : ?>
					<div class="footer-text"><?php echo wp_kses_post( wpautop( $footer_text ) ); ?></div>
				<?php endif; ?>
			</div>
			<?php if ( $show_footer_social && $has_footer_social ) : ?>
				<div class="col-sm-4">
					<ul class="list-inline footer-social">
						<?php foreach ( $social_links as $social_link ) : ?>
							<?php if ( empty( $social_link['url'] ) ) { continue; } ?>
							<li>
								<a href="<?php echo esc_url( $social_link['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $social_link['label'] ); ?>">
									<i class="fa <?php echo esc_attr( $social_link['icon'] ); ?>"></i>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>
<a href="javascript:;" class="to_top btn">
	<span class="fa fa-caret-up fa-2x"></span>
</a>

<?php
wp_footer();
?>
