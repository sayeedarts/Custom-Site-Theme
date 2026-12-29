<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package SiteTheme
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function sitetheme_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'sitetheme_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function sitetheme_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'sitetheme_pingback_header' );




// ELEMENTOR HEADER AND FOOTER START HERE

function custom_global_header() {
    $header_id = get_theme_mod('custom_header_template'); // Fetch header ID from Customizer

    if ($header_id) {
        echo '<header class="custom-global-header">';
        echo \Elementor\Plugin::instance()->frontend->get_builder_content($header_id);
        echo '</header>';
    }
}
add_action('wp_body_open', 'custom_global_header'); // Load header before content

function custom_global_footer() {
    $footer_id = get_theme_mod('custom_footer_template'); // Fetch footer ID from Customizer

    if ($footer_id) {
        echo '<footer class="custom-global-footer">';
        echo \Elementor\Plugin::instance()->frontend->get_builder_content($footer_id);
        echo '</footer>';
    }
}
add_action('wp_footer', 'custom_global_footer'); // Load footer at the bottom


// ELEMENTOR HEADER AND FOOTER ENDS HERE



// Add meta box
function add_title_description_meta_box() {
    add_meta_box(
        'title_description_meta_box', // ID
        __('Title Description', 'text-domain'), // Title
        'display_title_description_meta_box', // Callback function
        'page', // Post type
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'add_title_description_meta_box');

// Display the meta box content
function display_title_description_meta_box($post) {
    // Retrieve current title description value
    $title_description = get_post_meta($post->ID, '_title_description', true);
    ?>
    <label for="title_description"><?php _e('Enter a title description:', 'text-domain'); ?></label>
    <textarea id="title_description" name="title_description" rows="4" style="width:100%;"><?php echo esc_textarea($title_description); ?></textarea>
    <?php
}


// Save title description
function save_title_description_meta_box_data($post_id) {
    // Check if our nonce is set.
    if (!isset($_POST['title_description'])) {
        return;
    }

    // Sanitize the input and update the meta field
    $title_description = sanitize_textarea_field($_POST['title_description']);
    update_post_meta($post_id, '_title_description', $title_description);
}
add_action('save_post', 'save_title_description_meta_box_data');




// INNER HEADER IMAGE

// Add the meta box for image upload
function add_image_upload_meta_box() {
    add_meta_box(
        'image_upload_meta_box', // ID
        __('Custom Header Image', 'text-domain'), // Title
        'display_image_upload_meta_box', // Callback function
        ['post', 'page'], // Post types
        'side', // Context
        'default' // Priority
    );
}
add_action('add_meta_boxes', 'add_image_upload_meta_box');


// Display the meta box content
function display_image_upload_meta_box($post) {
    // Retrieve the current image URL
    $image_url = get_post_meta($post->ID, '_custom_image', true);
    wp_nonce_field('save_image_upload_meta_box', 'image_upload_nonce');
    ?>
    <div>
        <label for="custom_image"><?php _e('Upload an image:', 'text-domain'); ?></label>
        <input type="text" id="custom_image" name="custom_image" value="<?php echo esc_attr($image_url); ?>" style="width:100%;" />
        <button type="button" class="button upload-image-button"><?php _e('Upload Image', 'text-domain'); ?></button>
        <div style="margin-top:10px;">
            <?php if ($image_url): ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="" style="max-width:100%;" />
            <?php endif; ?>
        </div>
    </div>
    <script>
        (function($) {
            $(document).ready(function() {
                $('.upload-image-button').click(function(e) {
                    e.preventDefault();
                    var button = $(this);
                    var customUploader = wp.media({
                        title: '<?php _e('Select Image', 'text-domain'); ?>',
                        button: { text: '<?php _e('Use this image', 'text-domain'); ?>' },
                        multiple: false
                    }).on('select', function() {
                        var attachment = customUploader.state().get('selection').first().toJSON();
                        button.prev('input').val(attachment.url);
                        button.next('div').html('<img src="' + attachment.url + '" style="max-width:100%;" />');
                    }).open();
                });
            });
        })(jQuery);
    </script>
    <?php
}




// Save the meta box data
function save_image_upload_meta_box($post_id) {
    if (!isset($_POST['image_upload_nonce']) || !wp_verify_nonce($_POST['image_upload_nonce'], 'save_image_upload_meta_box')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['custom_image'])) {
        update_post_meta($post_id, '_custom_image', sanitize_text_field($_POST['custom_image']));
    }
}
add_action('save_post', 'save_image_upload_meta_box');



// POST CUSTOM FIELD


function add_custom_meta_boxes() {
    add_meta_box(
        'custom_fields',           // Unique ID
        'Custom Fields',           // Box title
        'render_custom_fields',     // Content callback, must be of type callable
        'post',                     // Post type
        'normal',                   // Context (use 'normal' to display below the editor)
        'default'                   // Priority
    );
}
add_action('add_meta_boxes', 'add_custom_meta_boxes');


function render_custom_fields($post) {
    $custom_date = get_post_meta($post->ID, '_custom_date', true);
    $custom_url = get_post_meta($post->ID, '_custom_url', true);
    $publisher_name = get_post_meta($post->ID, '_publisher_name', true);
    ?>
    <label for="custom_date">Custom Date:</label>
    <input type="date" name="custom_date" value="<?php echo esc_attr($custom_date); ?>" />

    <label for="custom_url">Custom URL:</label>
    <input type="url" name="custom_url" value="<?php echo esc_url($custom_url); ?>" />

    <label for="publisher_name">Publisher Name:</label>
    <input type="text" name="publisher_name" value="<?php echo esc_attr($publisher_name); ?>" />
    <?php
}

function save_custom_fields($post_id) {
    if (isset($_POST['custom_date'])) {
        update_post_meta($post_id, '_custom_date', sanitize_text_field($_POST['custom_date']));
    }
    if (isset($_POST['custom_url'])) {
        update_post_meta($post_id, '_custom_url', esc_url_raw($_POST['custom_url']));
    }
    if (isset($_POST['publisher_name'])) {
        update_post_meta($post_id, '_publisher_name', sanitize_text_field($_POST['publisher_name']));
    }
}
add_action('save_post', 'save_custom_fields');



// SVG UPLOAD

function display_svg_in_media_library($response, $attachment, $meta) {
    if ($response['type'] === 'image' && $response['subtype'] === 'svg+xml') {
        $svg_path = get_attached_file($attachment->ID);
        if (file_exists($svg_path)) {
            $response['image'] = [
                'src' => wp_get_attachment_url($attachment->ID),
            ];
            $response['thumb'] = wp_get_attachment_url($attachment->ID);
        }
    }
    return $response;
}
add_filter('wp_prepare_attachment_for_js', 'display_svg_in_media_library', 10, 3);

add_filter('wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {
    $filetype = wp_check_filetype($filename, $mimes);
    if ($filetype['ext'] === 'svg') {
        $data['ext'] = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}, 10, 4);



