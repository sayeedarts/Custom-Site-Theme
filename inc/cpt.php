<?php

use Elementor\Core\Frontend\Performance;

/**
 * SiteTheme Custom Post Type
 * @package SiteTheme
 */


// Set custom excerpt length based on post type
function custom_post_type_excerpt_length($length) {
    if (is_admin()) {
        return $length; // Keep default length in the admin area
    }

    global $post;
    
    if ($post->post_type == 'cpt-services') {
        return 30; // Excerpt length for Services
    } elseif ($post->post_type == 'cpt-gallery') {
        return 15; // Excerpt length for Gallery
    } elseif ($post->post_type == 'cpt-projects') {
        return 25; // Excerpt length for Projects
    } elseif ($post->post_type == 'cpt-portfolio') {
        return 20; // Excerpt length for Portfolio
    }

    return $length; // Default excerpt length for other post types
}
add_filter('excerpt_length', 'custom_post_type_excerpt_length', 999);

// Customize the excerpt more text to display '...'
function custom_post_type_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'custom_post_type_excerpt_more');



// POST PER PAGES

function set_posts_per_page_for_posts($query) {
    if (is_admin() && $query->is_main_query() && $query->get('post_type') === 'post') {
        $query->set('posts_per_page', 50); // Set the desired number of posts per page
    }
}
add_action('pre_get_posts', 'set_posts_per_page_for_posts');


function set_posts_per_page_in_admin($query) {
    if (is_admin() && $query->is_main_query() && $query->get('post_type') === 'cpt-performance') {
        $query->set('posts_per_page', 50); // Set the desired number of posts per page
    }
}
add_action('pre_get_posts', 'set_posts_per_page_in_admin');






//  SLIDESHOW POST TYPE




//  SERVICES POST TYPE

function create_services_cpt() {
    $labels = [
        'name'               => _x('Services', 'Post Type General Name', 'text-domain'),
        'singular_name'      => _x('Service', 'Post Type Singular Name', 'text-domain'),
        'menu_name'          => __('Services', 'text-domain'),
        'all_items'          => __('All Services', 'text-domain'),
        'add_new_item'       => __('Add New Service', 'text-domain'),
        'edit_item'          => __('Edit Service', 'text-domain'),
        'new_item'           => __('New Service', 'text-domain'),
        'view_item'          => __('View Service', 'text-domain'),
        'search_items'       => __('Search Services', 'text-domain'),
        'not_found'          => __('No services found', 'text-domain'),
        'not_found_in_trash' => __('No services found in Trash', 'text-domain'),
    ];

    $args = [
        'label'               => __('Services', 'text-domain'),
        'description'         => __('Custom post type for services', 'text-domain'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'show_in_nav_menus'   => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'our-services'],
        'capability_type'     => 'post',
        'publicly_queryable'  => true,  // Enables frontend queries
        'show_in_rest'        => true,  // Enables support for Gutenberg & REST API
        // 'menu_icon'           => 'URL_TO_YOUR_CUSTOM_ICON',
        'menu_icon'           => get_template_directory_uri() . '/assets/images/icons/admin-service-icon.svg',
    ];

    register_post_type('cpt-services', $args);
}

add_action('init', 'create_services_cpt');


// Add Meta Box for Custom Icon
function add_services_meta_boxes() {
    add_meta_box(
        'services_meta',
        __('Service Details', 'textdomain'),
        'render_services_meta_box',
        'cpt-services',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_services_meta_boxes');

// Render the Meta Box
function render_services_meta_box($post) {
    // Retrieve existing value from the database
    $icon_image = get_post_meta($post->ID, '_icon_image', true);
    ?>
    <p>
        <label for="icon_image"><?php _e('Custom Icon Image:', 'textdomain'); ?></label>
        <input type="text" id="icon_image" name="icon_image" value="<?php echo esc_url($icon_image); ?>" style="width:100%;" />
        <button class="upload_image_button button"><?php _e('Upload Image', 'textdomain'); ?></button>
    </p>
    <div class="image-preview" style="margin-top: 10px;">
        <?php if ($icon_image) : ?>
            <img src="<?php echo esc_url($icon_image); ?>" style="max-width: 100%; height: auto;" />
        <?php endif; ?>
    </div>
    <script>
        jQuery(document).ready(function($) {
            var mediaUploader;

            $('.upload_image_button').click(function(e) {
                e.preventDefault();
                // If the uploader object has already been created, reopen the dialog.
                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }
                // Extend the wp.media object
                mediaUploader = wp.media({
                    title: '<?php _e('Upload Image', 'textdomain'); ?>',
                    button: {
                        text: '<?php _e('Use Image', 'textdomain'); ?>'
                    },
                    multiple: false // Set to true to allow multiple images to be selected
                });
                // When a file is selected, grab the URL and set it as the input value
                mediaUploader.on('select', function() {
                    var attachment = mediaUploader.state().get('selection').first().toJSON();
                    $('#icon_image').val(attachment.url);
                    $('.image-preview').html('<img src="' + attachment.url + '" style="max-width: 100%; height: auto;" />');
                });
                // Open the uploader dialog
                mediaUploader.open();
            });
        });
    </script>
    <?php
}

// Save the Meta Box Data
function save_services_meta($post_id) {
    if (array_key_exists('icon_image', $_POST)) {
        update_post_meta($post_id, '_icon_image', esc_url_raw($_POST['icon_image']));
    }
}
add_action('save_post', 'save_services_meta');





// OFFERING

function create_offerings_cpt() {
    $labels = [
        'name'               => _x('Offerings', 'Post Type General Name', 'text-domain'),
        'singular_name'      => _x('Offering', 'Post Type Singular Name', 'text-domain'),
        'menu_name'          => __('Offerings', 'text-domain'),
        'all_items'          => __('All Offerings', 'text-domain'),
        'add_new_item'       => __('Add New Offering', 'text-domain'),
        'edit_item'          => __('Edit Offering', 'text-domain'),
        'new_item'           => __('New Offering', 'text-domain'),
        'view_item'          => __('View Offering', 'text-domain'),
        'search_items'       => __('Search Offerings', 'text-domain'),
        'not_found'          => __('No Offerings found', 'text-domain'),
        'not_found_in_trash' => __('No Offerings found in Trash', 'text-domain'),
    ];

    $args = [
        'label'               => __('Offerings', 'text-domain'),
        'description'         => __('Custom post type for offerings', 'text-domain'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'show_in_nav_menus'   => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'our-offerings'],
        'capability_type'     => 'post',
        // 'menu_icon'           => 'URL_TO_YOUR_CUSTOM_ICON',
        'menu_icon'           => get_template_directory_uri() . '/assets/images/icons/admin-service-icon.svg',
    ];

    register_post_type('cpt-offerings', $args);
}

add_action('init', 'create_offerings_cpt');







//  TEAM POST TYPE

function create_teams_cpt() {
    $labels = [
        'name'               => _x('Team', 'Post Type General Name', 'text-domain'),
        'singular_name'      => _x('Team', 'Post Type Singular Name', 'text-domain'),
        'menu_name'          => __('Teams', 'text-domain'),
        'all_items'          => __('All Teams', 'text-domain'),
        'add_new_item'       => __('Add New Team', 'text-domain'),
        'edit_item'          => __('Edit Team', 'text-domain'),
        'new_item'           => __('New Team', 'text-domain'),
        'view_item'          => __('View Team', 'text-domain'),
        'search_items'       => __('Search Teams', 'text-domain'),
        'not_found'          => __('No teams found', 'text-domain'),
        'not_found_in_trash' => __('No teams found in Trash', 'text-domain'),
    ];

    $args = [
        'label'               => __('Team', 'text-domain'),
        'description'         => __('Custom post type for teams', 'text-domain'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'show_in_nav_menus'   => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'our-teams'],
        'capability_type'     => 'post',
        'publicly_queryable'  => true,  // Enables frontend queries
        'show_in_rest'        => true,  // Enables support for Gutenberg & REST API
        // 'menu_icon'           => 'URL_TO_YOUR_CUSTOM_ICON',
        'menu_icon'           => get_template_directory_uri() . '/assets/images/icons/admin-team-icon.svg',
    ];

    register_post_type('cpt-teams', $args);
}

add_action('init', 'create_teams_cpt');




//  TEAM POST TYPE

function create_advisors_cpt() {
    $labels = [
        'name'               => _x('Advisor', 'Post Type General Name', 'text-domain'),
        'singular_name'      => _x('Advisor', 'Post Type Singular Name', 'text-domain'),
        'menu_name'          => __('Advisors', 'text-domain'),
        'all_items'          => __('All Advisors', 'text-domain'),
        'add_new_item'       => __('Add New Advisor', 'text-domain'),
        'edit_item'          => __('Edit Advisor', 'text-domain'),
        'new_item'           => __('New Advisor', 'text-domain'),
        'view_item'          => __('View Advisor', 'text-domain'),
        'search_items'       => __('Search Advisors', 'text-domain'),
        'not_found'          => __('No advisors found', 'text-domain'),
        'not_found_in_trash' => __('No advisors found in Trash', 'text-domain'),
    ];

    $args = [
        'label'               => __('Advisors', 'text-domain'),
        'description'         => __('Custom post type for advisors', 'text-domain'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'show_in_nav_menus'   => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'our-advisors'],
        'capability_type'     => 'post',
        'publicly_queryable'  => true,  // Enables frontend queries
        'show_in_rest'        => true,  // Enables support for Gutenberg & REST API
        // 'menu_icon'           => 'URL_TO_YOUR_CUSTOM_ICON',
        'menu_icon'           => get_template_directory_uri() . '/assets/images/icons/admin-team-icon.svg',
    ];

    register_post_type('cpt-advisors', $args);
}

add_action('init', 'create_advisors_cpt');




//  TEAM POST TYPE

function create_clients_cpt() {
    $labels = [
        'name'               => _x('Client', 'Post Type General Name', 'text-domain'),
        'singular_name'      => _x('Client', 'Post Type Singular Name', 'text-domain'),
        'menu_name'          => __('Clients', 'text-domain'),
        'all_items'          => __('All Clients', 'text-domain'),
        'add_new_item'       => __('Add New Client', 'text-domain'),
        'edit_item'          => __('Edit Client', 'text-domain'),
        'new_item'           => __('New Client', 'text-domain'),
        'view_item'          => __('View Client', 'text-domain'),
        'search_items'       => __('Search Clients', 'text-domain'),
        'not_found'          => __('No clients found', 'text-domain'),
        'not_found_in_trash' => __('No clients found in Trash', 'text-domain'),
    ];

    $args = [
        'label'               => __('Client', 'text-domain'),
        'description'         => __('Custom post type for clients', 'text-domain'),
        'labels'              => $labels,
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 20,
        'show_in_nav_menus'   => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'our-clients'],
        'capability_type'     => 'post',
        'publicly_queryable'  => true,  // Enables frontend queries
        'show_in_rest'        => true,  // Enables support for Gutenberg & REST API
        // 'menu_icon'           => 'URL_TO_YOUR_CUSTOM_ICON',
        'menu_icon'           => get_template_directory_uri() . '/assets/images/icons/admin-client-icon.svg',
    ];

    register_post_type('cpt-clients', $args);
}

add_action('init', 'create_clients_cpt');




// // GALLERY POST TYPE


// function create_gallery_cpt() {
//     $labels = [
//         'name'               => _x('Gallery', 'Post Type General Name', 'text-domain'),
//         'singular_name'      => _x('Gallery Item', 'Post Type Singular Name', 'text-domain'),
//         'menu_name'          => __('Gallery', 'text-domain'),
//         'all_items'          => __('All Gallery Items', 'text-domain'),
//         'add_new_item'       => __('Add New Gallery Item', 'text-domain'),
//         'edit_item'          => __('Edit Gallery Item', 'text-domain'),
//         'new_item'           => __('New Gallery Item', 'text-domain'),
//         'view_item'          => __('View Gallery Item', 'text-domain'),
//         'search_items'       => __('Search Gallery Items', 'text-domain'),
//         'not_found'          => __('No gallery items found', 'text-domain'),
//         'not_found_in_trash' => __('No gallery items found in Trash', 'text-domain'),
//     ];

//     $args = [
//         'label'               => __('Gallery', 'text-domain'),
//         'description'         => __('Custom post type for gallery', 'text-domain'),
//         'labels'              => $labels,
//         'supports'            => ['title', 'editor', 'thumbnail'],
//         'public'              => true,
//         'show_ui'             => true,
//         'show_in_menu'        => true,
//         'menu_position'       => 20,
//         'show_in_nav_menus'   => true,
//         'has_archive'         => true,
//         'rewrite'             => ['slug' => 'cpt-gallery'],
//         'capability_type'     => 'post',
//     ];

//     register_post_type('cpt-gallery', $args);
// }

// add_action('init', 'create_gallery_cpt');


// // PROJECTS CUSTOM POST TYPE


// function create_projects_cpt() {
//     $labels = [
//         'name'               => _x('Projects', 'Post Type General Name', 'text-domain'),
//         'singular_name'      => _x('Project', 'Post Type Singular Name', 'text-domain'),
//         'menu_name'          => __('Projects', 'text-domain'),
//         'all_items'          => __('All Projects', 'text-domain'),
//         'add_new_item'       => __('Add New Project', 'text-domain'),
//         'edit_item'          => __('Edit Project', 'text-domain'),
//         'new_item'           => __('New Project', 'text-domain'),
//         'view_item'          => __('View Project', 'text-domain'),
//         'search_items'       => __('Search Projects', 'text-domain'),
//         'not_found'          => __('No projects found', 'text-domain'),
//         'not_found_in_trash' => __('No projects found in Trash', 'text-domain'),
//     ];

//     $args = [
//         'label'               => __('Projects', 'text-domain'),
//         'description'         => __('Custom post type for projects', 'text-domain'),
//         'labels'              => $labels,
//         'supports'            => ['title', 'editor', 'thumbnail'],
//         'public'              => true,
//         'show_ui'             => true,
//         'show_in_menu'        => true,
//         'menu_position'       => 20,
//         'show_in_nav_menus'   => true,
//         'has_archive'         => true,
//         'rewrite'             => ['slug' => 'cpt-projects'],
//         'capability_type'     => 'post',
//     ];

//     register_post_type('cpt-projects', $args);
// }

// add_action('init', 'create_projects_cpt');





// // PORTFOLIO CUSTOM POST TYPE


// function create_portfolio_cpt() {
//     $labels = [
//         'name'               => _x('Portfolio', 'Post Type General Name', 'text-domain'),
//         'singular_name'      => _x('Portfolio Item', 'Post Type Singular Name', 'text-domain'),
//         'menu_name'          => __('Portfolio', 'text-domain'),
//         'all_items'          => __('All Portfolio Items', 'text-domain'),
//         'add_new_item'       => __('Add New Portfolio Item', 'text-domain'),
//         'edit_item'          => __('Edit Portfolio Item', 'text-domain'),
//         'new_item'           => __('New Portfolio Item', 'text-domain'),
//         'view_item'          => __('View Portfolio Item', 'text-domain'),
//         'search_items'       => __('Search Portfolio Items', 'text-domain'),
//         'not_found'          => __('No portfolio items found', 'text-domain'),
//         'not_found_in_trash' => __('No portfolio items found in Trash', 'text-domain'),
//     ];

//     $args = [
//         'label'               => __('Portfolio', 'text-domain'),
//         'description'         => __('Custom post type for portfolio', 'text-domain'),
//         'labels'              => $labels,
//         'supports'            => ['title', 'editor', 'thumbnail'],
//         'public'              => true,
//         'show_ui'             => true,
//         'show_in_menu'        => true,
//         'menu_position'       => 20,
//         'show_in_nav_menus'   => true,
//         'has_archive'         => true,
//         'rewrite'             => ['slug' => 'cpt-portfolio'],
//         'capability_type'     => 'post',
//     ];

//     register_post_type('cpt-portfolio', $args);
// }

// add_action('init', 'create_portfolio_cpt');





// // PORTFOLIO CUSTOM POST TYPE

// function create_performance_cpt() {
//     $labels = [
//         'name'               => _x('Performance', 'Post Type General Name', 'text-domain'),
//         'singular_name'      => _x('Performance Item', 'Post Type Singular Name', 'text-domain'),
//         'menu_name'          => __('Performance', 'text-domain'),
//         'all_items'          => __('All Performance Items', 'text-domain'),
//         'add_new_item'       => __('Add New Performance Item', 'text-domain'),
//         'edit_item'          => __('Edit Performance Item', 'text-domain'),
//         'new_item'           => __('New Performance Item', 'text-domain'),
//         'view_item'          => __('View Performance Item', 'text-domain'),
//         'search_items'       => __('Search Performance Items', 'text-domain'),
//         'not_found'          => __('No performance items found', 'text-domain'),
//         'not_found_in_trash' => __('No performance items found in Trash', 'text-domain'),
//     ];

//     $args = [
//         'label'               => __('Performance', 'text-domain'),
//         'description'         => __('Custom post type for performance', 'text-domain'),
//         'labels'              => $labels,
//         'supports'            => ['title', 'editor', 'thumbnail'],
//         'public'              => true,
//         'show_ui'             => true,
//         'show_in_menu'        => true,
//         'menu_position'       => 20,
//         'show_in_nav_menus'   => true,
//         'has_archive'         => true,
//         'rewrite'             => ['slug' => 'cpt-performance'],
//         'capability_type'     => 'post',
//     ];

//     register_post_type('cpt-performance', $args);
// }

// add_action('init', 'create_performance_cpt');






