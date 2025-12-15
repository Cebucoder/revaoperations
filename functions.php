<?php
/**
 * Twenty Sixteen functions and definitions
 *
 * Set up the theme and provides some helper functions, which are used in the
 * theme as custom template tags. Others are attached to action and filter
 * hooks in WordPress to change core functionality.
 *
 * When using a child theme you can override certain functions (those wrapped
 * in a function_exists() call) by defining them first in your child theme's
 * functions.php file. The child theme's functions.php file is included before
 * the parent theme's file, so the child theme functions would be used.
 *
 * @link https://codex.wordpress.org/Theme_Development
 * @link https://codex.wordpress.org/Child_Themes
 *
 * Functions that are not pluggable (not wrapped in function_exists()) are
 * instead attached to a filter or action hook.
 *
 * For more information on hooks, actions, and filters,
 * {@link https://codex.wordpress.org/Plugin_API}
 *
 * @package WordPress
 * @subpackage Twenty_Sixteen
 * @since Twenty Sixteen 1.0
 */

/**
 * Twenty Sixteen only works in WordPress 4.4 or later.
 */
/** Start of WordPress Team Used Functions **/
function get_includes( $name = null ) {
	do_action( 'get_includes', $name );

	$templates = array();
	$name = (string) $name;
	$templates[] = "includes/{$name}.php";

	// Backward compat code will be removed in a future release
	if ('' == locate_template($templates, true))
		load_template( ABSPATH . WPINC . '/theme-compat/sidebar.php');
}


/**
 * Handles JavaScript detection.
 *
 * Adds a `js` class to the root `<html>` element when JavaScript is detected.
 *
 * @since Twenty Sixteen 1.0
 */
function twentysixteen_javascript_detection() {
	echo "<script>(function(html){html.className = html.className.replace(/\bno-js\b/,'js')})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'twentysixteen_javascript_detection', 0 );




// This theme uses wp_nav_menu() in two locations.
register_nav_menus( array(
    'primary' => __( 'Primary Menu', 'twentysixteen' ),
    'secondary' => __( 'Secondary Navigation', 'twentysixteen' ),
    'third' => __( 'Third Navigation', 'twentysixteen' ),
    'fourth' => __( 'Fourth Navigation', 'twentysixteen' ),
    'fifth' => __( 'Fifth Navigation', 'twentysixteen' ),
) );




// function getcontenturl( $atts ) {
//     $return = '';
//     switch($atts['type']){
//         case 'templateurl':
//             $return = get_template_directory_uri();
//         break;
//         case 'siteurl':
//             $return = site_url($atts['page']);
//         break;
//         default:
//             $return = home_url();
//         break;
//     }
//     return $return;
// }
// add_shortcode( 'contenturl', 'getcontenturl' );

// function check_pages_live(){
//     if(get_page_by_title( 'Home' ) == NULL) {
//             create_pages_fly('Home');
//     }
// if(get_page_by_title( 'sitemap' ) == NULL) {
// create_pages_fly('Sitemap');
// }
// }
// add_action('init','check_pages_live');
// function create_pages_fly($pageName) {
// $createPage = array(
// 'post_title'    => $pageName,
// 'post_content'  => '',
// 'post_status'   => 'publish',
// 'post_author'   => 1,
// 'post_type'     => 'page',
// 'post_name'     => $pageName
// );

// // Insert the post into the database
// wp_insert_post( $createPage );
// }


// ADD feaured Image to chaneg banner image on Non-Home pages


add_theme_support('post-thumbnails');


function register_theme_menus() {
    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'your-theme-textdomain' ),
        'secondary' => __( 'Secondary Footer Menu', 'your-theme-textdomain' ),
    ) );
}
add_action( 'init', 'register_theme_menus' );




// function check_pages_live(){
// 	if(get_page_by_title( 'Home' ) == NULL) {
// 			create_pages_fly('Home');
// 	}
// if(get_page_by_title( 'sitemap' ) == NULL) {
// create_pages_fly('Sitemap');
// }
// }


// Ensure the default WordPress sitemap is enabled
// add_filter( 'wp_sitemaps_enabled', '__return_true' );


/**
 * Registers a widget area.
 *
 * @link https://developer.wordpress.org/reference/functions/register_sidebar/
 *
 * @since Twenty Sixteen 1.0
 */
// function twentysixteen_widgets_init() {
//     register_sidebar( array(
//         'name' => __( 'Banner Info', 'twentyten' ),
//         'id' => 'header_info',
//         'description' => __( 'The primary widget area', 'twentyten' ),
//         'before_widget' => '<div class="widget-container %2$s">',
//         'after_widget' => '</div>',
//         'before_title' => '',
//         'after_title' => '',
//     ) );
// };


function custom_widgets_init() {
    register_sidebar( array(
        'name' => __( 'Banner Info', 'twentysixteen' ),
        'id'            => 'banner_info',
        'description' => __( 'The primary widget area', 'twentysixteen' ),
        'before_widget' => '<div class="widget-container %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '',
        'after_title'   => '',
    ) );

	register_sidebar( array(
		'name' => __( 'Company Information', 'twentysixteen' ),
		'id' => 'company_phone',
		'description' => __( 'The primary widget area', 'twentysixteen' ),
		'before_widget' => '<div class="widget-container %2$s">',
		'after_widget' => '</div>',
		'before_title' => '',
		'after_title' => '',
	) );	
	register_sidebar( array(
		'name' => __( 'Social Media Information', 'twentysixteen' ),
		'id' => 'social_media',
		'description' => __( 'The primary widget area', 'twentysixteen' ),
		'before_widget' => '<div class="widget-container %2$s">',
		'after_widget' => '</div>',
		'before_title' => '',
		'after_title' => '',
	) );
}
add_action( 'widgets_init', 'custom_widgets_init' );



// add the code below if the blue pen on widegt is noy showing
function custom_theme_setup() {
    add_theme_support('customize-selective-refresh-widgets'); // Enables blue pen icon
}
add_action('after_setup_theme', 'custom_theme_setup');


/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );

	/*
	 * Enable support for Post Formats.
	 *
	 * See: https://codex.wordpress.org/Post_Formats
	 */
	add_theme_support( 'post-formats', array(
		'aside',
		'image',
		'video',
		'quote',
		'link',
		'gallery',
		'status',
		'audio',
		'chat',
	) );



// 404 search result function
function custom_live_search() {
	$search_query = sanitize_text_field($_POST['s']);
	
	$args = array(
		's' => $search_query,
		'posts_per_page' => 5,
	);

	$query = new WP_Query($args);

	if ($query->have_posts()) {
		echo '<ul>';
		while ($query->have_posts()) {
			$query->the_post();
			$excerpt = wp_trim_words(get_the_excerpt(), 20, '...'); // Get first 100 characters

			echo '<li>';
			
			// Display Thumbnail (Featured Image or Default Banner)
			if (has_post_thumbnail()) {
				echo '<a href="' . get_permalink() . '">';
				the_post_thumbnail('thumbnail');
				echo '</a>';
			} else {
				echo '<a href="' . get_permalink() . '">
						<img src="' . get_template_directory_uri() . '/images/banner.jpg" alt="Default Banner Image">
					</a>';
			}


			echo '<div class="page_search_title">';
			echo '<a href="' . get_permalink() . '"><strong>' . get_the_title() . '</strong></a>';
			
			// Get the excerpt (if available)
			$excerpt = get_the_excerpt();
			
			// Check if the page has content
			if (!empty($excerpt)) {
				echo '<p class="search-desc">' . esc_html($excerpt) . '</p>'; // Display the excerpt
			} else {
				echo '<p class="search-desc">We are excited to put content here soon.</p>'; // Default message for empty pages
			}
			
			echo '</div>';

			echo '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>No results found for "' . esc_html($search_query) . '". Try searching again? or <a class="four_bck_home" href="' . home_url() . '">Back to Home</a></p>';

	}

	wp_die();
}
add_action('wp_ajax_custom_live_search', 'custom_live_search');
add_action('wp_ajax_nopriv_custom_live_search', 'custom_live_search');



function remove_privacy_policy() {
	$page = get_page_by_title('Privacy Policy');
	if ($page) {
		wp_delete_post($page->ID, true); // Permanently delete
	}
}

function remove_test_page() {
	$page = get_page_by_title('Test Page');
	if ($page) {
		wp_delete_post($page->ID, true); // Permanently delete
	}
}

// Enable the one you want to remove by uncommenting:

// Remove Privacy Policy (Comment this when you're ready to keep it)
// add_action('admin_init', 'remove_privacy_policy');

// Remove Test Page (Comment this when you want to keep it)
// add_action('admin_init', 'remove_test_page');
	



function enqueue_blog_styles() {
    // Enqueue the custom blog styles
    wp_enqueue_style('blog-style', get_template_directory_uri() . '/css/blog.style.css', array(), '1.0', 'all');
}
add_action('wp_enqueue_scripts', 'enqueue_blog_styles');



// form short code
// function custom_contact_form_shortcode() {
//     ob_start(); // Start output buffering
//     include get_template_directory() . '/temp_form/contact-form.php';
//     return ob_get_clean(); // Return buffered content
// }
// add_shortcode('contact_form', 'custom_contact_form_shortcode');




// function send_footer_email() {
//     $name = sanitize_text_field($_POST['name']);
//     $email = sanitize_email($_POST['email']);
//     $message = sanitize_textarea_field($_POST['message']);

//     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//         echo "Invalid email address.";
//         wp_die();
//     }

//     $to = "templateventures@gmail.com"; // Change to your email
//     $subject = "New Contact Us Message";
//     $headers = "From: $name <$email>\r\n";
//     $body = "Message:\n\n" . $message;

//     if (wp_mail($to, $subject, $body, $headers)) {
//         echo "Message sent successfully!";
//     } else {
//         echo "Failed to send message.";
//     }
//     wp_die(); // Required to stop execution properly
// }

// add_action('wp_ajax_send_footer_email', 'send_footer_email'); 
// add_action('wp_ajax_nopriv_send_footer_email', 'send_footer_email'); // Allow non-logged-in users



function send_footer_email() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(["status" => "error", "message" => "Invalid request."]);
        wp_die();
    }

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $message = nl2br(sanitize_textarea_field($_POST['message']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email address."]);
        wp_die();
    }

    // 📩 Send message to your email
    $to_admin = "templateventures@gmail.com"; // Change to your email
    $subject_admin = "New Contact Us Message";
    $headers_admin = [
        // "From: $name <$email>",
        "From: $name <$email>",
        "Content-Type: text/html; charset=UTF-8"
    ];

    $body_admin = '
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #cccc; padding: 20px; font-size:18px;}
            .email-container { background: #ffffff; border:1px solid #ccc; padding: 20px; border-radius: 0px; max-width: 600px; margin: auto; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
            .email-header { font-size: 20px; font-weight: bold; padding-bottom: 10px; border-bottom: 2px solid #ddd; }
            .email-content { padding: 20px 0; }
            .email-content p { margin: 10px 0;  font-size:18px;}
			.message_con{padding:25xp 30px; font-size:18px;}
            .email-footer { text-align: center; font-size: 18px; color: #888; padding-top: 10px; border-top: 1px solid #ddd; }
            .email-footer a { color: #0073aa; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">New Contact Us Message</div>
            <div class="email-content">
                <p><strong>Name:</strong> ' . $name . '</p>
                <p><strong>Email:</strong> <a href="mailto:' . $email . '">' . $email . '</a></p>
                <p><strong>Comment or Message:</strong></p>
                <p>' . $message . '</p>
            </div>
            <div class="email-footer">Sent from <a href="' . get_site_url() . '">' . get_bloginfo("name") . '</a></div>
        </div>
    </body>
    </html>';

    wp_mail($to_admin, $subject_admin, $body_admin, $headers_admin);

    // 📩 Send Auto-Reply to User
    $subject_user = "Thank You for Contacting Us!";
    $headers_user = [
        "From: Template Ventures  <no-reply@templateventures@gmail.com>",
        "Content-Type: text/html; charset=UTF-8"
    ];

    $body_user = '
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #cccc; padding: 20px; font-size:18px;}
            .email-container { background: #ffffff; border:1px solid #ccc; padding: 20px; border-radius: 0px; max-width: 600px; margin: auto; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
            .email-header { font-size: 20px; font-weight: bold; padding-bottom: 10px; border-bottom: 2px solid #ddd; }
            .email-content { padding: 20px 0; }
            .email-content p { margin: 15px 0;  font-size:18px;}
			.message_con{padding:25xp 30px; font-size:18px;}
            .email-footer { text-align: center; font-size: 18px; color: #888; padding-top: 10px; border-top: 1px solid #ddd; }
            .email-footer a { color: #0073aa; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">Thank You for Contacting Us!</div>
            <div class="email-content">
                <p>Hello <strong>' . $name . '</strong>,</p>
                <p>Thank you for reaching out! We have received your message and will get back to you shortly.</p>
                <p>If you have any urgent inquiries, feel free to contact us directly.</p>
                <p>Best regards,<br>Template Ventures Support Team</p>
            </div>
            <div class="email-footer">© 2025 Template Ventures . All rights reserved.</div>
        </div>
    </body>
    </html>';

    wp_mail($email, $subject_user, $body_user, $headers_user);

    echo json_encode(["status" => "success", "message" => "Message sent successfully!"]);
    wp_die();
}

add_action('wp_ajax_send_footer_email', 'send_footer_email'); 
add_action('wp_ajax_nopriv_send_footer_email', 'send_footer_email'); // Allow non-logged-in users


function enqueue_footer_contact_script() {
    wp_enqueue_script('footer-contact-script', get_template_directory_uri() . '/js/footer-contact.js', array('jquery'), null, true);
    wp_localize_script('footer-contact-script', 'ajaxurl', array('url' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'enqueue_footer_contact_script');







// Register the shortcode
function career_temp2_application_form_shortcode() {
    ob_start(); 
    ?>
    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="send_career_application">

        <div class="input_box">
            <span>Name *</span>
            <input name="name" type="text" required>
        </div>

        <div class="input_box">
            <span>Email *</span>
            <input name="email" type="email" required>
        </div>

        <div class="input_box">
            <span>Address *</span>
            <input name="address" type="text" required>
        </div>

        <div class="input_box">
            <span>Position Applied *</span>
            <select name="position" required>
                <option value="" disabled selected>Select a position</option>
                <option value="Web Developer">Web Developer</option>
                <option value="Graphic Designer">Graphic Designer</option>
                <option value="Marketing Specialist">Marketing Specialist</option>
                <option value="Customer Support">Customer Support</option>
            </select>
        </div>

        <div class="input_box">
            <span>Employment Type *</span><br>
            <label><input type="radio" name="employment_type" value="Full-Time" required> Full-Time</label><br>
            <label><input type="radio" name="employment_type" value="Part-Time" required> Part-Time</label><br>
            <label><input type="radio" name="employment_type" value="Internship" required> Internship</label>
        </div>

        <div class="input_box">
            <span>Upload Resume (PDF, DOC) *</span>
            <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
        </div>

        <input class="sub_btn" type="submit" value="Submit Application">
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('career_temp2_application_form', 'career_temp2_application_form_shortcode');



function send_career_temp2_application() {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Sanitize inputs
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $address = sanitize_text_field($_POST['address']);
        $position = sanitize_text_field($_POST['position']);
        $employment_type = isset($_POST['employment_type']) ? sanitize_text_field($_POST['employment_type']) : 'Not specified';

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            wp_die("Invalid email address.");
        }

        // Handle file upload
        if (!empty($_FILES['resume']['name'])) {
            $uploaded_file = $_FILES['resume'];
            $upload_overrides = array('test_form' => false);
            $movefile = wp_handle_upload($uploaded_file, $upload_overrides);

            if ($movefile && !isset($movefile['error'])) {
                $attachment_path = $movefile['file'];
            } else {
                wp_die("File upload failed: " . $movefile['error']);
            }
        } else {
            wp_die("Please upload a resume.");
        }

        // Email setup
        $to2 = "templateventures@gmail.com";  // Change to your email
        $subject2 = "New Career Application - $position";
        $headers2 = [
            "From: $name <$email>",
            "Content-Type: text/html; charset=UTF-8"
        ];
        
        $message2 = "
            <h2>New Career Application</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Address:</strong> $address</p>
            <p><strong>Position Applied:</strong> $position</p>
            <p><strong>Employment Type:</strong> $employment_type</p>
            <p>Resume attached.</p>
        ";

        // Send email with attachment
        $sent = wp_mail($to2, $subject2, $message2, $headers2, $attachment_path);

        // Auto-reply to the applicant
        if ($sent) {
            $auto_reply_subject2 = "Application Received - $position";
            $auto_reply_message2 = "
                <p>Hello $name,</p>
                <p>Thank you for applying for the <strong>$position</strong> position ($employment_type). We have received your application and will review it shortly.</p>
                <p>Best regards,<br>Your Company Team</p>
                <p>© 2025 Your Company. All rights reserved.</p>
            ";

            wp_mail($email, $auto_reply_subject2, $auto_reply_message2, $headers2);
            wp_redirect(home_url('/contact-us'));
            exit;
        } else {
            wp_die("Failed to send email.");
        }
    }
}

add_action('admin_post_send_career_application', 'send_career_temp2_application');
add_action('admin_post_nopriv_send_career_application', 'send_career_temp2_application');



















