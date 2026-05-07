<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="keywords" content="<?php echo esc_attr( timeliner_get_option( 'seo_keywords' ) ) ?>"/>
    <meta name="description" content="<?php echo esc_attr( timeliner_get_option( 'seo_description' ) ) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <!-- Favicon -->
	<?php 
		$favicon = timeliner_get_option( 'site_favicon' );
		if( !empty( $favicon ) ):
	?>
		<link rel="shortcut icon" type="image/x-icon" href="<?php echo esc_url( $favicon ); ?>">
	<?php
		endif;
	?>
	<?php
	$html5_shim_url = '';
	$respond_shim_url = '';
	if ( timeliner_privacy_mode_is_mirror() ) {
		$html5_shim_url = timeliner_mirrored_legacy_shim_url( 'html5shiv.min.js' );
		$respond_shim_url = timeliner_mirrored_legacy_shim_url( 'respond.min.js' );
	} elseif ( ! timeliner_privacy_mode_is_strict() ) {
		$html5_shim_url = 'https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js';
		$respond_shim_url = 'https://cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js';
	}
	?>
	<?php if ( ! empty( $html5_shim_url ) && ! empty( $respond_shim_url ) ) : ?>
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
		<script src="<?php echo esc_url( $html5_shim_url ); ?>"></script>
		<script src="<?php echo esc_url( $respond_shim_url ); ?>"></script>
	<![endif]-->
	<?php endif; ?>
	
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$hero_reveal_animation = timeliner_get_option( 'hero_reveal_animation' );
if ( ! in_array( $hero_reveal_animation, array( 'curtain', 'fade', 'slide_up', 'instant' ), true ) ) {
	$hero_reveal_animation = 'curtain';
}
$show_frontpage_reveal = ( is_front_page() || is_home() ) && 'instant' !== $hero_reveal_animation;
$show_preloader = ! timeliner_option_enabled( 'performance_disable_preloader' ) || $show_frontpage_reveal;
?>
<?php if ( $show_preloader ) : ?>
<div class="spinner-wrap">
	<div class="leftside"></div>
	<div class="rightside"></div>
	<div class="spinner">
		<div class="rect1"></div>
		<div class="rect2"></div>
		<div class="rect3"></div>
		<div class="rect4"></div>
		<div class="rect5"></div>
	</div>	
</div>
<?php endif; ?>
<!-- ==================================================================================================================================
TOP BAR
======================================================================================================================================= -->

<?php
$site_header_inner = timeliner_get_option( 'site_header_inner' );
$header_layout_variant = 'classic';
$site_description = get_bloginfo( 'description', 'display' );
$style = '';
if( $site_header_inner == 'featured' ){
	if( is_page() || is_single() && has_post_thumbnail() ){
		$image_data = wp_get_attachment_image_src( get_post_thumbnail_id( get_the_ID() ), 'full' ); 
		$style = 'background-image: url( '.$image_data[0].' )';
	}
}
?>

<section class="top-bar top-bar-layout-<?php echo esc_attr( $header_layout_variant ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
					<div id="navigation" class="header-layout-<?php echo esc_attr( $header_layout_variant ); ?>">
					<button class="navbar-toggle button-white menu" data-toggle="collapse" data-target=".navbar-collapse">
						<span class="sr-only"><?php _e( 'Toggle navigation', 'timeliner' ) ?></span>
						<i class="fa fa-bars fa-3x"></i>
					</button>
					<div class="navbar navbar-default" role="navigation">
						<div class="collapse navbar-collapse">
							<button class="timeliner-mobile-menu-close" type="button" data-toggle="collapse" data-target=".navbar-collapse" aria-label="<?php echo esc_attr__( 'Close menu', 'timeliner' ); ?>">
								<span class="sr-only"><?php esc_html_e( 'Close menu', 'timeliner' ); ?></span>
								<i class="fa fa-times fa-2x" aria-hidden="true"></i>
							</button>
							<?php
							if ( ( $locations = get_nav_menu_locations() ) && isset( $locations[ 'top-navigation' ] ) ) {
								wp_nav_menu( array(
									'theme_location'  	=> 'top-navigation',
									'menu_class'        => 'nav navbar-nav',
									'container'			=> false,
									'echo'          	=> true,
									'items_wrap'        => '<ul class="%2$s">%3$s</ul>',
									'walker' 			=> new timeliner_walker
								) );
							}
							if ( is_active_sidebar( 'top-menu-right' ) ) {
								echo '<div class="timeliner-top-menu-widget timeliner-top-menu-widget-mobile">';
								dynamic_sidebar( 'top-menu-right' );
								echo '</div>';
							}
							?>
							</div>
						</div>
						<?php
						if ( is_active_sidebar( 'top-menu-right' ) ) {
							echo '<div class="timeliner-top-menu-widget timeliner-top-menu-widget-desktop">';
							dynamic_sidebar( 'top-menu-right' );
							echo '</div>';
						}
						?>
					</div>
				</div>			
			</div>	
		<div class="row">
			<div class="col-sm-12">
	
			</div>
		</div>
	</div>

	<div class="blog-title">			
			<?php
			$site_header = timeliner_get_option( 'site_header' );
			if( $site_header == 'logo' || $site_header == 'logo_text' ){
				$site_logo = timeliner_get_option( 'site_logo' );
				if( !empty( $site_logo ) ){
					$site_logo_attrs = timeliner_get_manual_image_attrs( true );
					?>
					<a href="<?php echo home_url('/'); ?>">
						<img src="<?php  echo esc_url($site_logo); ?>" alt="site_logo" <?php echo $site_logo_attrs; ?>>
					</a>
					<?php
				}
			}
			if( $site_header == 'text' || $site_header == 'logo_text' ):
			?>	
			<h1>
				<?php 
					if ( is_category() ){
						echo __('Category: ', 'timeliner');
						single_cat_title();
					}
					else if( is_404() ){
						_e( '404 Page Not Found', 'timeliner' );
					}
					else if( is_tag() ){
						echo __('Search by tag: ', 'timeliner'). get_query_var('tag'); 
					}
					else if( is_author() ){
						echo __('Posts written by ', 'timeliner'). get_the_author_meta( 'display_name' ); 
					}
					else if( is_archive() ){
						echo __('Archive for ', 'timeliner'). single_month_title(' ',false); 
					}
					else if( is_search() ){ 
						echo __('Search results for: ', 'timeliner').' '. get_search_query();
					}
					else if( is_home() ){
						echo get_bloginfo( 'name' );
					}
					else{
						the_title();
					}
					?>						
			</h1>
			<small>
				<?php 
					if( is_home() ){ 
						echo $site_description; 
					} 
					else if( is_404() ){
						_e( 'Sorry but we could not find what you are looking for', 'timeliner' );
					}
				?>
			</small>
		<?php endif; ?>
	</div>		
</section>


<?php 
$body_bg_image = timeliner_get_option( 'body_bg_image' ); 
if( !empty( $body_bg_image ) ):
?>
<div class="main-listing-bg" style="background-image:url(<?php echo esc_url( $body_bg_image ) ?>)">
</div>
<?php endif; ?>
