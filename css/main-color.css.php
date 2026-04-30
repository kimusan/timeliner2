<?php
	/* HEADER */
	$header_bg_image = timeliner_get_option( 'header_bg_image' );
	$header_bg_color = timeliner_get_option( 'header_bg_color' );//#666666
	
	/* MAINCOLOR */
	$main_color = timeliner_get_option( 'main_color' ); //#E74C3C
	$maincolor_btn_font_clr = timeliner_get_option( 'maincolor_btn_font_clr' ); //#FFFFFF
	$navigation_overlay_opacity = max( 0, min( 100, absint( timeliner_get_option( 'navigation_overlay_opacity' ) ) ) );
	$navigation_blur_px = max( 0, min( 30, absint( timeliner_get_option( 'navigation_blur_px' ) ) ) );
	
	/* BODY BACKGROUND */
	
	$body_bg_color = timeliner_get_option( 'body_bg_color' );//#555555
	
	/* TITLE FONT */
	$title_font = timeliner_get_option( 'title_font' );//Roboto Slab
	
	/* TEXT FONT */
	$text_font = timeliner_get_option( 'text_font' );//Roboto Slab
	$title_font_size = max( 24, min( 120, absint( timeliner_get_option( 'title_font_size' ) ) ) );
	$frontpage_title_font_size = max( 24, min( 140, absint( timeliner_get_option( 'frontpage_title_font_size' ) ) ) );
	$post_title_font_size = max( 24, min( 140, absint( timeliner_get_option( 'post_title_font_size' ) ) ) );
	$page_title_font_size = max( 24, min( 140, absint( timeliner_get_option( 'page_title_font_size' ) ) ) );
	$frontpage_subtitle_font_size = max( 10, min( 60, absint( timeliner_get_option( 'frontpage_subtitle_font_size' ) ) ) );
	$frontpage_title_font_size_tablet = max( 24, min( 140, absint( timeliner_get_option( 'frontpage_title_font_size_tablet' ) ) ) );
	$post_title_font_size_tablet = max( 24, min( 140, absint( timeliner_get_option( 'post_title_font_size_tablet' ) ) ) );
	$page_title_font_size_tablet = max( 24, min( 140, absint( timeliner_get_option( 'page_title_font_size_tablet' ) ) ) );
	$frontpage_subtitle_font_size_tablet = max( 10, min( 60, absint( timeliner_get_option( 'frontpage_subtitle_font_size_tablet' ) ) ) );
	$frontpage_title_font_size_mobile = max( 24, min( 140, absint( timeliner_get_option( 'frontpage_title_font_size_mobile' ) ) ) );
	$post_title_font_size_mobile = max( 24, min( 140, absint( timeliner_get_option( 'post_title_font_size_mobile' ) ) ) );
	$page_title_font_size_mobile = max( 24, min( 140, absint( timeliner_get_option( 'page_title_font_size_mobile' ) ) ) );
	$frontpage_subtitle_font_size_mobile = max( 10, min( 60, absint( timeliner_get_option( 'frontpage_subtitle_font_size_mobile' ) ) ) );
	$headline_font_size = max( 16, min( 72, absint( timeliner_get_option( 'headline_font_size' ) ) ) );
	$body_font_size = max( 12, min( 28, absint( timeliner_get_option( 'body_font_size' ) ) ) );
	$headline_font_size_tablet = max( 16, min( 72, absint( timeliner_get_option( 'headline_font_size_tablet' ) ) ) );
	$body_font_size_tablet = max( 12, min( 28, absint( timeliner_get_option( 'body_font_size_tablet' ) ) ) );
	$headline_font_size_mobile = max( 16, min( 72, absint( timeliner_get_option( 'headline_font_size_mobile' ) ) ) );
	$body_font_size_mobile = max( 12, min( 28, absint( timeliner_get_option( 'body_font_size_mobile' ) ) ) );
	$title_font_color = sanitize_hex_color( timeliner_get_option( 'title_font_color' ) );
	$headline_font_color = sanitize_hex_color( timeliner_get_option( 'headline_font_color' ) );
	$body_font_color = sanitize_hex_color( timeliner_get_option( 'body_font_color' ) );
	if ( empty( $title_font_color ) ) {
		$title_font_color = '#E74C3C';
	}
	if ( empty( $headline_font_color ) ) {
		$headline_font_color = '#454545';
	}
	if ( empty( $body_font_color ) ) {
		$body_font_color = '#717171';
	}

	?>

.top-bar{
	background-color: <?php echo $header_bg_color ?>;
	background-image: url(<?php echo $header_bg_image ?>);
}

#navigation{
	background: rgba(0, 0, 0, <?php echo $navigation_overlay_opacity / 100; ?>);
	backdrop-filter: blur(<?php echo $navigation_blur_px; ?>px);
	-webkit-backdrop-filter: blur(<?php echo $navigation_blur_px; ?>px);
}

.main-listing{
	background-color: <?php echo $body_bg_color ?>;
}

body{
	font-family: "<?php echo str_replace( "+", " ", $text_font ); ?>", sans-serif;
	font-size: <?php echo $body_font_size; ?>px;
	color: <?php echo $body_font_color; ?>;
}

h1, h2, h3, h4, h5, h6{
	font-family: "<?php echo str_replace( "+", " ", $title_font ); ?>", sans-serif;
	color: <?php echo $headline_font_color; ?>;
}

h1{
	font-size: <?php echo $headline_font_size; ?>px;
}

h2{
	font-size: <?php echo max( 14, $headline_font_size - 4 ); ?>px;
}

h3{
	font-size: <?php echo max( 13, $headline_font_size - 8 ); ?>px;
}

h4{
	font-size: <?php echo max( 12, $headline_font_size - 14 ); ?>px;
}

h5{
	font-size: <?php echo max( 11, $headline_font_size - 18 ); ?>px;
}

h6{
	font-size: <?php echo max( 10, $headline_font_size - 20 ); ?>px;
}

p{
	font-size: <?php echo $body_font_size; ?>px;
}

.blog-title h1,
.blog-title small{
	color: <?php echo $title_font_color; ?>;
}

.blog-title h1{
	font-size: <?php echo $title_font_size; ?>px;
}

body.home .blog-title h1,
body.blog .blog-title h1{
	font-size: <?php echo $frontpage_title_font_size; ?>px;
}

body.home .blog-title small,
body.blog .blog-title small{
	font-size: <?php echo $frontpage_subtitle_font_size; ?>px;
}

body.single-post .blog-title h1{
	font-size: <?php echo $post_title_font_size; ?>px;
}

body.page .blog-title h1{
	font-size: <?php echo $page_title_font_size; ?>px;
}

@media only screen and (max-width: 1024px) {
	body,
	p{
		font-size: <?php echo $body_font_size_tablet; ?>px;
	}

	h1{
		font-size: <?php echo $headline_font_size_tablet; ?>px;
	}

	h2{
		font-size: <?php echo max( 14, $headline_font_size_tablet - 4 ); ?>px;
	}

	h3{
		font-size: <?php echo max( 13, $headline_font_size_tablet - 8 ); ?>px;
	}

	h4{
		font-size: <?php echo max( 12, $headline_font_size_tablet - 14 ); ?>px;
	}

	h5{
		font-size: <?php echo max( 11, $headline_font_size_tablet - 18 ); ?>px;
	}

	h6{
		font-size: <?php echo max( 10, $headline_font_size_tablet - 20 ); ?>px;
	}

	body.home .blog-title h1,
	body.blog .blog-title h1{
		font-size: <?php echo $frontpage_title_font_size_tablet; ?>px;
	}

	body.home .blog-title small,
	body.blog .blog-title small{
		font-size: <?php echo $frontpage_subtitle_font_size_tablet; ?>px;
	}

	body.single-post .blog-title h1{
		font-size: <?php echo $post_title_font_size_tablet; ?>px;
	}

	body.page .blog-title h1{
		font-size: <?php echo $page_title_font_size_tablet; ?>px;
	}
}

@media only screen and (max-width: 768px) {
	body,
	p{
		font-size: <?php echo $body_font_size_mobile; ?>px;
	}

	h1{
		font-size: <?php echo $headline_font_size_mobile; ?>px;
	}

	h2{
		font-size: <?php echo max( 14, $headline_font_size_mobile - 4 ); ?>px;
	}

	h3{
		font-size: <?php echo max( 13, $headline_font_size_mobile - 8 ); ?>px;
	}

	h4{
		font-size: <?php echo max( 12, $headline_font_size_mobile - 14 ); ?>px;
	}

	h5{
		font-size: <?php echo max( 11, $headline_font_size_mobile - 18 ); ?>px;
	}

	h6{
		font-size: <?php echo max( 10, $headline_font_size_mobile - 20 ); ?>px;
	}

	body.home .blog-title h1,
	body.blog .blog-title h1{
		font-size: <?php echo $frontpage_title_font_size_mobile; ?>px;
	}

	body.home .blog-title small,
	body.blog .blog-title small{
		font-size: <?php echo $frontpage_subtitle_font_size_mobile; ?>px;
	}

	body.single-post .blog-title h1{
		font-size: <?php echo $post_title_font_size_mobile; ?>px;
	}

	body.page .blog-title h1{
		font-size: <?php echo $page_title_font_size_mobile; ?>px;
	}
}

a, a:hover, a:focus, a:active, a:visited,
.post-meta a:hover,
.post-title:hover h2,
.nav.navbar-nav ul li.open > a,
.nav.navbar-nav ul li.open > a:hover,
.nav.navbar-nav ul li.open > a:focus,
.nav.navbar-nav ul li.open > a:active,
.nav.navbar-nav ul li.current > a,
.navbar-nav ul li.current-menu-parent > a, .navbar-nav ul li.current-menu-ancestor > a, .navbar-nav ul li.current-menu-item  > a,
.nav.navbar-nav ul li a:hover,
.navbar-toggle,
.fake-thumb-holder .post-format,
.comment-reply-link:hover,
.widget-small-link:hover,
.widget_custom_posts .nav-tabs li a:hover, .widget_custom_posts .nav-tabs li a:active, .widget_custom_posts .nav-tabs li a:focus{
	color: <?php echo $main_color; ?>;
}
@media only screen and (max-width: 768px) {
	.navbar-default .navbar-nav .open .dropdown-menu > li > a:hover, 
	.navbar-default .navbar-nav .open .dropdown-menu > li > a:focus,
	.navbar-default .navbar-nav .open .dropdown-menu > li > a:active
	.navbar-default .navbar-nav .open .dropdown-menu > li.current > a,
	.navbar-default .navbar-nav .open .dropdown-menu > li.current-menu-ancestor > a,
	.navbar-default .navbar-nav .open .dropdown-menu > li.current-menu-item > a,
	.navbar-default .navbar-nav .open .dropdown-menu > li.current-menu-parent > a{
		color: <?php echo $main_color; ?>;
	}	
}

blockquote,
.cd-timeline-content.sticky-post,
#navigation .nav.navbar-nav > li.open > a,
#navigation .nav.navbar-nav > li > a:hover,
#navigation .nav.navbar-nav > li > a:focus ,
#navigation .nav.navbar-nav > li > a:active,
#navigation .nav.navbar-nav > li.current > a,
#navigation .navbar-nav > li.current-menu-parent > a, #navigation  .navbar-nav > li.current-menu-ancestor > a, #navigation  .navbar-nav > li.current-menu-item  > a,
.widget-title,
.widget_custom_posts .nav-tabs li a:hover, .widget_custom_posts .nav-tabs li a:active, .widget_custom_posts .nav-tabs li a:focus{
	border-color: <?php echo $main_color; ?>;
}

table th,
.tagcloud a, .btn, a.btn,
.cd-timeline-img,
.rslides_nav,
.form-submit #submit,
.leftside,
.rightside,
.widget_custom_posts .nav-tabs li a:hover, .widget_custom_posts .nav-tabs li a:active, .widget_custom_posts .nav-tabs li a:focus{
	background: <?php echo $main_color; ?>;
}

table th,
.tagcloud a, .btn, a.btn,
.cd-timeline-img,
.rslides_nav,
.form-submit #submit,
.leftside,
.rightside,
.cd-timeline-img h2,
.cd-timeline-content .cd-read-more,
.overlay,
.content-bg blockquote h2, .content-bg a h2,
.overlay .post-meta, .overlay .post-meta a,
.rslides_nav .fa,
table th a, table th a:hover, table th a:focus, table th a:active,
.widget_custom_posts .nav-tabs li a:hover, .widget_custom_posts .nav-tabs li a:active, .widget_custom_posts .nav-tabs li a:focus,
.gallery-overlay{
	color: <?php echo $maincolor_btn_font_clr ?>;
}

.gallery-overlay,
.overlay{
	background: rgba( <?php echo timeliner_hex2rgb( $main_color ); ?>, 0.8  );
}

.spinner > div{
	background-color: <?php echo $maincolor_btn_font_clr ?>;
}
