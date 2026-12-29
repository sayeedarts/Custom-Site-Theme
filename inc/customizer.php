<?php
/**
 * SiteTheme Theme Customizer
 *
 * @package SiteTheme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function sitetheme_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'sitetheme_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'sitetheme_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'sitetheme_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function sitetheme_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function sitetheme_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function sitetheme_customize_preview_js() {
	wp_enqueue_script( 'sitetheme-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'sitetheme_customize_preview_js' );


// CUSTOM CUSTOMIZER FUNCTION

function customizer_contact_info($wp_customize) {
    // Add a section for contact details
    $wp_customize->add_section('contact_details_section', array(
        'title' => __('Contact Details', 'your-textdomain'),
        'priority' => 30,
    ));

    // Address
    $wp_customize->add_setting('contact_address', array(
        'default' => '394 b shankar marg mandawali delhi - 110092',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_address', array(
        'label' => __('Address', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'text',
    ));

    // Email
    $wp_customize->add_setting('contact_email', array(
        'default' => 'needhelp@company.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('contact_email', array(
        'label' => __('Email Address', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'email',
    ));

    // Phone Number
    $wp_customize->add_setting('contact_phone', array(
        'default' => '+9156980036420',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_phone', array(
        'label' => __('Phone Number', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'text',
    ));

    // GOOGLEMAP IFRAME
    $wp_customize->add_setting('contact_map', array(
        'default' => '<iframe src="https://maps.google.com" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_map', array(
        'label' => __('Google Map', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));

    // GOOGLEMAP LINK

    $wp_customize->add_setting('contact_map_link', array(
        'default' => 'https://maps.google.com/',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_map_link', array(
        'label' => __('Google Map URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'text',
    ));

    // Social Links
    // Facebook
    $wp_customize->add_setting('contact_facebook', array(
        'default' => 'https://facebook.com/',
        'sanitize_callback' => 'esc_url',
    ));
    $wp_customize->add_control('contact_facebook', array(
        'label' => __('Facebook URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));

    // Twitter
    $wp_customize->add_setting('contact_twitter', array(
        'default' => 'https://twitter.com/',
        'sanitize_callback' => 'esc_url',
    ));
    $wp_customize->add_control('contact_twitter', array(
        'label' => __('Twitter URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));

    // Instagram
    $wp_customize->add_setting('contact_instagram', array(
        'default' => 'https://instagram.com/',
        'sanitize_callback' => 'esc_url',
    ));
    $wp_customize->add_control('contact_instagram', array(
        'label' => __('Instagram URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));


    // Facebook
    $wp_customize->add_setting('contact_linkedin', array(
        'default' => 'https://linkedin.com/',
        'sanitize_callback' => 'esc_url',
    ));
    $wp_customize->add_control('contact_linkedin', array(
        'label' => __('Linkedin URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));


    // YouTube
    $wp_customize->add_setting('contact_youtube', array(
        'default' => 'https://youtube.com/',
        'sanitize_callback' => 'esc_url',
    ));
    $wp_customize->add_control('contact_youtube', array(
        'label' => __('YouTube URL', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'url',
    ));


    // FOOTER

    $wp_customize->add_setting('footer_about_text', array(
        'default' => 'Dummy Text',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('footer_about_text', array(
        'label' => __('Footer About Text', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'textarea',
    ));

    $wp_customize->add_setting('copyright_text', array(
        'default' => '@ Copyright',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('copyright_text', array(
        'label' => __('Copyright', 'your-textdomain'),
        'section' => 'contact_details_section',
        'type' => 'text',
    ));

}

add_action('customize_register', 'customizer_contact_info');



function mytheme_customize_register( $wp_customize ) {
    // Add setting for dark logo
    $wp_customize->add_setting( 'dark_logo' , array(
        'default'     => '',
        'transport'   => 'refresh',
    ));

    // Add control for dark logo upload
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dark_logo', array(
        'label'      => __( ' Dark Logo', 'mytheme' ),
        'section'    => 'title_tagline', // Add to the Site Identity section
        'settings'   => 'dark_logo',
        'priority'   => 9, // Adjust as needed to control placement
    )));


    // Add setting for dark logo
    $wp_customize->add_setting( 'footer_logo' , array(
        'default'     => '',
        'transport'   => 'refresh',
    ));

    // Add control for dark logo upload
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'footer_logo', array(
        'label'      => __( ' Footer Logo', 'mytheme' ),
        'section'    => 'title_tagline', // Add to the Site Identity section
        'settings'   => 'footer_logo',
        'priority'   => 10, // Adjust as needed to control placement
    )));


    // Add a section for Post Settings
    $wp_customize->add_section( 'post_settings_section', array(
        'title'      => __( 'Post Settings', 'textdomain' ),
        'priority'   => 30,
    ) );

    // Add a setting for Posts Per Page
    $wp_customize->add_setting( 'posts_per_page', array(
        'default'           => '30',
        'sanitize_callback' => 'absint',
    ) );

    // Add a control for Posts Per Page
    $wp_customize->add_control( 'posts_per_page_control', array(
        'label'    => __( 'Posts Per Page', 'textdomain' ),
        'section'  => 'post_settings_section',
        'settings' => 'posts_per_page',
        'type'     => 'select',
        'choices'  => array(
            '30' => '30',
            '50' => '50',
            '100' => '100',
            '-1' => 'All',
        ),
    ) );
    
}

add_action( 'customize_register', 'mytheme_customize_register' );



function custom_global_header_footer_customizer($wp_customize) {
    // Header Template ID Setting
    $wp_customize->add_section('custom_header_footer', array(
        'title'    => __('Global Header & Footer', 'custom-theme'),
        'priority' => 30,
    ));

    // Header ID
    $wp_customize->add_setting('custom_header_template', array(
        'default'   => '',
        'sanitize_callback' => 'absint', // Ensures it's an integer
    ));

    $wp_customize->add_control('custom_header_template', array(
        'label'    => __('Header Template ID', 'custom-theme'),
        'section'  => 'custom_header_footer',
        'type'     => 'number',
    ));

    // Footer ID
    $wp_customize->add_setting('custom_footer_template', array(
        'default'   => '',
        'sanitize_callback' => 'absint',
    ));

    $wp_customize->add_control('custom_footer_template', array(
        'label'    => __('Footer Template ID', 'custom-theme'),
        'section'  => 'custom_header_footer',
        'type'     => 'number',
    ));
}
add_action('customize_register', 'custom_global_header_footer_customizer');


