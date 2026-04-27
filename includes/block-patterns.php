<?php

function timeliner_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'timeliner',
			array(
				'label' => __( 'Timeliner Patterns', 'timeliner' ),
			)
		);
	}

	$patterns = timeliner_block_patterns();
	foreach ( $patterns as $slug => $pattern ) {
		register_block_pattern(
			'timeliner/' . $slug,
			$pattern
		);
	}
}
add_action( 'init', 'timeliner_register_block_patterns' );

function timeliner_block_patterns() {
	$hero_content = sprintf(
		'<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"64px","right":"24px","bottom":"64px","left":"24px"}}},"layout":{"type":"constrained"}} -->\n'
		. '<div class="wp-block-group alignfull" style="padding-top:64px;padding-right:24px;padding-bottom:64px;padding-left:24px"><!-- wp:group {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"40px","right":"40px","bottom":"40px","left":"40px"}}},"layout":{"type":"constrained","contentSize":"860px"}} -->\n'
		. '<div class="wp-block-group has-background" style="background-color:#ffffff;padding-top:40px;padding-right:40px;padding-bottom:40px;padding-left:40px"><!-- wp:heading {"textAlign":"center","level":1} -->\n'
		. '<h1 class="wp-block-heading has-text-align-center">%1$s</h1>\n'
		. '<!-- /wp:heading -->\n\n<!-- wp:paragraph {"align":"center"} -->\n'
		. '<p class="has-text-align-center">%2$s</p>\n'
		. '<!-- /wp:paragraph -->\n\n<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
		. '<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"vivid-red","textColor":"white"} -->\n'
		. '<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-vivid-red-background-color has-text-color has-background wp-element-button" href="#">%3$s</a></div>\n'
		. '<!-- /wp:button -->\n\n<!-- wp:button {"className":"is-style-outline"} -->\n'
		. '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">%4$s</a></div>\n'
		. '<!-- /wp:button --></div>\n'
		. '<!-- /wp:buttons --></div>\n'
		. '<!-- /wp:group --></div>\n'
		. '<!-- /wp:group -->',
		esc_html__( 'Tell Your Story In Time', 'timeliner' ),
		esc_html__( 'Use this hero section to introduce your timeline and guide visitors to your latest stories.', 'timeliner' ),
		esc_html__( 'Read The Blog', 'timeliner' ),
		esc_html__( 'Contact Us', 'timeliner' )
	);

	$timeline_intro_content = sprintf(
		'<!-- wp:group {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"32px","right":"32px","bottom":"32px","left":"32px"}}},"layout":{"type":"constrained"}} -->\n'
		. '<div class="wp-block-group has-background" style="background-color:#ffffff;padding-top:32px;padding-right:32px;padding-bottom:32px;padding-left:32px"><!-- wp:heading {"level":2} -->\n'
		. '<h2 class="wp-block-heading">%1$s</h2>\n'
		. '<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n'
		. '<p>%2$s</p>\n'
		. '<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n'
		. '<ul><li><strong>2018</strong> - %3$s</li><li><strong>2021</strong> - %4$s</li><li><strong>2024</strong> - %5$s</li></ul>\n'
		. '<!-- /wp:list -->\n\n<!-- wp:buttons -->\n'
		. '<div class="wp-block-buttons"><!-- wp:button -->\n'
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">%6$s</a></div>\n'
		. '<!-- /wp:button --></div>\n'
		. '<!-- /wp:buttons --></div>\n'
		. '<!-- /wp:group -->',
		esc_html__( 'Timeline Introduction', 'timeliner' ),
		esc_html__( 'Summarize key milestones before readers dive into individual posts.', 'timeliner' ),
		esc_html__( 'Project founded and first entries published', 'timeliner' ),
		esc_html__( 'Expanded into new categories and guest authors', 'timeliner' ),
		esc_html__( 'Modernized theme and improved performance', 'timeliner' ),
		esc_html__( 'Explore Timeline', 'timeliner' )
	);

	$author_spotlight_content = sprintf(
		'<!-- wp:columns {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"28px","right":"28px","bottom":"28px","left":"28px"}}}} -->\n'
		. '<div class="wp-block-columns has-background" style="background-color:#ffffff;padding-top:28px;padding-right:28px;padding-bottom:28px;padding-left:28px"><!-- wp:column {"width":"35%%"} -->\n'
		. '<div class="wp-block-column" style="flex-basis:35%%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->\n'
		. '<figure class="wp-block-image size-large"><img src="%1$s" alt=""/></figure>\n'
		. '<!-- /wp:image --></div>\n'
		. '<!-- /wp:column -->\n\n<!-- wp:column {"width":"65%%"} -->\n'
		. '<div class="wp-block-column" style="flex-basis:65%%"><!-- wp:heading {"level":3} -->\n'
		. '<h3 class="wp-block-heading">%2$s</h3>\n'
		. '<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n'
		. '<p>%3$s</p>\n'
		. '<!-- /wp:paragraph -->\n\n<!-- wp:buttons -->\n'
		. '<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->\n'
		. '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#">%4$s</a></div>\n'
		. '<!-- /wp:button --></div>\n'
		. '<!-- /wp:buttons --></div>\n'
		. '<!-- /wp:column --></div>\n'
		. '<!-- /wp:columns -->',
		esc_url( get_template_directory_uri() . '/screenshot.png' ),
		esc_html__( 'Author Spotlight', 'timeliner' ),
		esc_html__( 'Introduce the author behind your timeline with a short bio and profile link.', 'timeliner' ),
		esc_html__( 'Read About The Author', 'timeliner' )
	);

	$contact_cta_content = sprintf(
		'<!-- wp:group {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"30px","right":"30px","bottom":"30px","left":"30px"}}},"layout":{"type":"constrained"}} -->\n'
		. '<div class="wp-block-group has-background" style="background-color:#ffffff;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px"><!-- wp:heading {"textAlign":"center","level":3} -->\n'
		. '<h3 class="wp-block-heading has-text-align-center">%1$s</h3>\n'
		. '<!-- /wp:heading -->\n\n<!-- wp:paragraph {"align":"center"} -->\n'
		. '<p class="has-text-align-center">%2$s</p>\n'
		. '<!-- /wp:paragraph -->\n\n<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
		. '<div class="wp-block-buttons"><!-- wp:button -->\n'
		. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">%3$s</a></div>\n'
		. '<!-- /wp:button --></div>\n'
		. '<!-- /wp:buttons --></div>\n'
		. '<!-- /wp:group -->',
		esc_html__( 'Have Something To Share?', 'timeliner' ),
		esc_html__( 'Invite your readers to get in touch directly from your content flow.', 'timeliner' ),
		esc_html__( 'Get In Touch', 'timeliner' )
	);

	$newsletter_cta_content = sprintf(
		'<!-- wp:group {"style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"30px","right":"30px","bottom":"30px","left":"30px"}}},"layout":{"type":"constrained"}} -->\n'
		. '<div class="wp-block-group has-background" style="background-color:#ffffff;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px"><!-- wp:heading {"textAlign":"center","level":3} -->\n'
		. '<h3 class="wp-block-heading has-text-align-center">%1$s</h3>\n'
		. '<!-- /wp:heading -->\n\n<!-- wp:paragraph {"align":"center"} -->\n'
		. '<p class="has-text-align-center">%2$s</p>\n'
		. '<!-- /wp:paragraph -->\n\n<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
		. '<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"vivid-red","textColor":"white"} -->\n'
		. '<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-vivid-red-background-color has-text-color has-background wp-element-button" href="#">%3$s</a></div>\n'
		. '<!-- /wp:button --></div>\n'
		. '<!-- /wp:buttons --></div>\n'
		. '<!-- /wp:group -->',
		esc_html__( 'Stay Updated', 'timeliner' ),
		esc_html__( 'Use your newsletter or subscribe page URL to keep readers connected with every new story.', 'timeliner' ),
		esc_html__( 'Subscribe', 'timeliner' )
	);

	return array(
		'hero-intro' => array(
			'title'       => __( 'Hero Intro', 'timeliner' ),
			'description' => __( 'A clean hero section for timeline and blog intros.', 'timeliner' ),
			'categories'  => array( 'timeliner' ),
			'content'     => $hero_content,
		),
		'timeline-intro' => array(
			'title'       => __( 'Timeline Intro', 'timeliner' ),
			'description' => __( 'An introduction block for key timeline milestones.', 'timeliner' ),
			'categories'  => array( 'timeliner' ),
			'content'     => $timeline_intro_content,
		),
		'author-spotlight' => array(
			'title'       => __( 'Author Spotlight', 'timeliner' ),
			'description' => __( 'Highlight an author profile with text and image.', 'timeliner' ),
			'categories'  => array( 'timeliner' ),
			'content'     => $author_spotlight_content,
		),
		'contact-cta' => array(
			'title'       => __( 'Contact Call To Action', 'timeliner' ),
			'description' => __( 'A compact contact section with a clear call to action button.', 'timeliner' ),
			'categories'  => array( 'timeliner' ),
			'content'     => $contact_cta_content,
		),
		'newsletter-cta' => array(
			'title'       => __( 'Newsletter Call To Action', 'timeliner' ),
			'description' => __( 'Invite visitors to subscribe with a simple CTA block.', 'timeliner' ),
			'categories'  => array( 'timeliner' ),
			'content'     => $newsletter_cta_content,
		),
	);
}
