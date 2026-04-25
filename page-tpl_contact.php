<?php
/*
	Template Name: Page Contact
*/
get_header();
the_post();

$contact_phone = timeliner_get_option( 'contact_phone' );
$contact_email = timeliner_get_option( 'contact_email' );
$contact_address = timeliner_get_option( 'contact_address' );
$contact_location_label = timeliner_get_option( 'contact_location_label' );
$contact_map_embed_url = timeliner_get_option( 'contact_map_embed_url' );

$social_links = array(
	array(
		'url' => timeliner_get_option( 'social_facebook' ),
		'icon' => 'fa-facebook',
		'label' => __( 'Facebook', 'timeliner' ),
	),
	array(
		'url' => timeliner_get_option( 'social_twitter' ),
		'icon' => 'fa-twitter',
		'label' => __( 'Twitter/X', 'timeliner' ),
	),
	array(
		'url' => timeliner_get_option( 'social_linkedin' ),
		'icon' => 'fa-linkedin',
		'label' => __( 'LinkedIn', 'timeliner' ),
	),
	array(
		'url' => timeliner_get_option( 'social_instagram' ),
		'icon' => 'fa-instagram',
		'label' => __( 'Instagram', 'timeliner' ),
	),
	array(
		'url' => timeliner_get_option( 'social_youtube' ),
		'icon' => 'fa-youtube',
		'label' => __( 'YouTube', 'timeliner' ),
	),
	array(
		'url' => timeliner_get_option( 'social_github' ),
		'icon' => 'fa-github',
		'label' => __( 'GitHub', 'timeliner' ),
	),
);
?>

<section class="main-listing">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="white-block">
					<?php if( has_post_thumbnail() ): ?>
						<?php  the_post_thumbnail( 'post-thumbnail' ); ?>
					<?php endif; ?>
					<div class="post-inner">
						<div class="post-header">
							<h1 class="post-title"><?php the_title() ?></h1>
						</div>
						
						<div class="row">
							<div class="col-md-6">
						
								<form id="comment-form" class="comment-form contact-form">								
									<div class="form-group has-feedback">
										<input type="text" class="form-control name" id="name" name="name" placeholder="<?php esc_attr_e( 'Your name', 'timeliner' ) ?>" />
									</div>
									<div class="form-group has-feedback">
										<input type="text" class="form-control email" id="email" name="email" placeholder="<?php esc_attr_e( 'Your email', 'timeliner' ) ?>" />
									</div>
									<div class="form-group has-feedback">
										<input type="text" class="form-control subject" id="subject" name="subject" placeholder="<?php esc_attr_e( 'Message subject', 'timeliner' ) ?>" />
									</div>
									<div class="form-group has-feedback">
										<textarea rows="10" cols="100" class="form-control message" id="message" name="message" placeholder="<?php esc_attr_e( 'Your message', 'timeliner' ) ?>"></textarea>															
									</div>
									<p class="form-submit">
										<a href="javascript:;" class="send-contact btn"><?php _e( 'Send Message', 'timeliner' ) ?> </a>
									</p>
									<div class="send_result"></div>
								</form>	
								
							</div>						
							<div class="col-md-6">
								<div class="post-content">
									<?php the_content(); ?>
								</div>

								<?php if ( ! empty( $contact_phone ) || ! empty( $contact_email ) || ! empty( $contact_address ) || ! empty( $contact_location_label ) ) : ?>
									<div class="contact-meta white-block">
										<h5><?php _e( 'Contact information', 'timeliner' ); ?></h5>
										<ul class="list-unstyled">
											<?php if ( ! empty( $contact_phone ) ) : ?>
												<li><strong><?php _e( 'Phone', 'timeliner' ); ?>:</strong> <?php echo esc_html( $contact_phone ); ?></li>
											<?php endif; ?>
											<?php if ( ! empty( $contact_email ) ) : ?>
												<li><strong><?php _e( 'Email', 'timeliner' ); ?>:</strong> <a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>"><?php echo esc_html( antispambot( $contact_email ) ); ?></a></li>
											<?php endif; ?>
											<?php if ( ! empty( $contact_address ) ) : ?>
												<li><strong><?php _e( 'Address', 'timeliner' ); ?>:</strong> <?php echo nl2br( esc_html( $contact_address ) ); ?></li>
											<?php endif; ?>
											<?php if ( ! empty( $contact_location_label ) ) : ?>
												<li><strong><?php _e( 'Location', 'timeliner' ); ?>:</strong> <?php echo esc_html( $contact_location_label ); ?></li>
											<?php endif; ?>
										</ul>
									</div>
								<?php endif; ?>

								<?php
								$has_social_links = false;
								foreach ( $social_links as $social_link ) {
									if ( ! empty( $social_link['url'] ) ) {
										$has_social_links = true;
										break;
									}
								}
								?>
								<?php if ( $has_social_links ) : ?>
									<div class="contact-social white-block">
										<h5><?php _e( 'Follow us', 'timeliner' ); ?></h5>
										<ul class="list-inline">
											<?php foreach ( $social_links as $social_link ) : ?>
												<?php if ( empty( $social_link['url'] ) ) { continue; } ?>
												<li>
													<a href="<?php echo esc_url( $social_link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
														<i class="fa <?php echo esc_attr( $social_link['icon'] ); ?>"></i>
														<span><?php echo esc_html( $social_link['label'] ); ?></span>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $contact_map_embed_url ) ) : ?>
									<div class="contact-map white-block">
										<h5><?php _e( 'Map', 'timeliner' ); ?></h5>
										<div class="embed-responsive embed-responsive-16by9">
											<iframe class="embed-responsive-item" title="<?php esc_attr_e( 'Map preview', 'timeliner' ); ?>" src="<?php echo esc_url( $contact_map_embed_url ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
										</div>
									</div>
								<?php endif; ?>
								</div>
								<div class="clearfix"></div>
							</div>
						</div>
					</div>					
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
