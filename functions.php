<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! function_exists( 'mobitide_setup' ) ) {
	// Theme defaults and registers support for various WordPress features.
	function mobitide_setup() {

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Add title tag for posts.
		add_theme_support( 'title-tag' );

		// Add post-formats support.
		add_theme_support(
			'post-formats',
			array(
				'link',
				'aside',
				'gallery',
				'image',
				'quote',
				'status',
				'video',
				'audio',
				'chat',
			)
		);

		// Add Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1200, 630 );

		// Add Navbar menus to the website.
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'mobitide' ),
				'footer'  => esc_html__( 'Secondary menu', 'mobitide' ),
				'brands'  => esc_html__( 'Brand menu', 'mobitide' ),
			)
		);

		// Add support for core custom logo.
		$logo_width  = 300;
		$logo_height = 100;

		add_theme_support(
			'custom-logo',
			array(
				'height'               => $logo_height,
				'width'                => $logo_width,
				'flex-width'           => true,
				'flex-height'          => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add custom editor font sizes.
		add_theme_support(
			'editor-font-sizes',
			array(
				array(
					'name'      => esc_html__( 'Extra small', 'mobitide' ),
					'shortName' => esc_html_x( 'XS', 'Font size', 'mobitide' ),
					'size'      => 16,
					'slug'      => 'extra-small',
				),
				array(
					'name'      => esc_html__( 'Small', 'mobitide' ),
					'shortName' => esc_html_x( 'S', 'Font size', 'mobitide' ),
					'size'      => 18,
					'slug'      => 'small',
				),
				array(
					'name'      => esc_html__( 'Normal', 'mobitide' ),
					'shortName' => esc_html_x( 'M', 'Font size', 'mobitide' ),
					'size'      => 20,
					'slug'      => 'normal',
				),
				array(
					'name'      => esc_html__( 'Large', 'mobitide' ),
					'shortName' => esc_html_x( 'L', 'Font size', 'mobitide' ),
					'size'      => 24,
					'slug'      => 'large',
				),
				array(
					'name'      => esc_html__( 'Extra large', 'mobitide' ),
					'shortName' => esc_html_x( 'XL', 'Font size', 'mobitide' ),
					'size'      => 40,
					'slug'      => 'extra-large',
				),
				array(
					'name'      => esc_html__( 'Huge', 'mobitide' ),
					'shortName' => esc_html_x( 'XXL', 'Font size', 'mobitide' ),
					'size'      => 96,
					'slug'      => 'huge',
				),
				array(
					'name'      => esc_html__( 'Gigantic', 'mobitide' ),
					'shortName' => esc_html_x( 'XXXL', 'Font size', 'mobitide' ),
					'size'      => 144,
					'slug'      => 'gigantic',
				),
			)
		);

		// Add Editor color palette.
		$black     = '#000000';
		$dark_gray = '#28303D';
		$gray      = '#39414D';
		$green     = '#D1E4DD';
		$blue      = '#D1DFE4';
		$purple    = '#D1D1E4';
		$red       = '#E4D1D1';
		$orange    = '#E4DAD1';
		$yellow    = '#EEEADD';
		$white     = '#FFFFFF';

		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => esc_html__( 'Black', 'mobitide' ),
					'slug'  => 'black',
					'color' => $black,
				),
				array(
					'name'  => esc_html__( 'Dark gray', 'mobitide' ),
					'slug'  => 'dark-gray',
					'color' => $dark_gray,
				),
				array(
					'name'  => esc_html__( 'Gray', 'mobitide' ),
					'slug'  => 'gray',
					'color' => $gray,
				),
				array(
					'name'  => esc_html__( 'Green', 'mobitide' ),
					'slug'  => 'green',
					'color' => $green,
				),
				array(
					'name'  => esc_html__( 'Blue', 'mobitide' ),
					'slug'  => 'blue',
					'color' => $blue,
				),
				array(
					'name'  => esc_html__( 'Purple', 'mobitide' ),
					'slug'  => 'purple',
					'color' => $purple,
				),
				array(
					'name'  => esc_html__( 'Red', 'mobitide' ),
					'slug'  => 'red',
					'color' => $red,
				),
				array(
					'name'  => esc_html__( 'Orange', 'mobitide' ),
					'slug'  => 'orange',
					'color' => $orange,
				),
				array(
					'name'  => esc_html__( 'Yellow', 'mobitide' ),
					'slug'  => 'yellow',
					'color' => $yellow,
				),
				array(
					'name'  => esc_html__( 'White', 'mobitide' ),
					'slug'  => 'white',
					'color' => $white,
				),
			)
		);

		// Add Editor color gradient palette.
		add_theme_support(
			'editor-gradient-presets',
			array(
				array(
					'name'     => esc_html__( 'Purple to yellow', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'purple-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to purple', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'yellow-to-purple',
				),
				array(
					'name'     => esc_html__( 'Green to yellow', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $green . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'green-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to green', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $green . ' 100%)',
					'slug'     => 'yellow-to-green',
				),
				array(
					'name'     => esc_html__( 'Red to yellow', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'red-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to red', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'yellow-to-red',
				),
				array(
					'name'     => esc_html__( 'Purple to red', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'purple-to-red',
				),
				array(
					'name'     => esc_html__( 'Red to purple', 'mobitide' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'red-to-purple',
				),
			)
		);

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Add support for custom line height controls.
		add_theme_support( 'custom-line-height' );

		// Add support for experimental link color control.
		add_theme_support( 'experimental-link-color' );

		// Add support for experimental cover block spacing.
		add_theme_support( 'custom-spacing' );

		// Add support for custom units.
		add_theme_support( 'custom-units' );
	}
}
add_action( 'after_setup_theme', 'mobitide_setup' );


// Enqueue scripts and styles.
function mobitide_scripts() {
	wp_enqueue_script('jquery-js', 'https://code.jquery.com/jquery-3.7.1.min.js',array(),'',true);
	wp_enqueue_script('bootstrap-js','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',array(),'',true);
	wp_enqueue_script('main-js',get_template_directory_uri() . '/assets/js/main.js',array(),'',true);

	wp_enqueue_style( 'mt-devicons', 'https://cdn.jsdelivr.net/gh/devicons/devicon@v2.15.1/devicon.min.css' , array());
	wp_enqueue_style( 'mt-cloudflare', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css', array());
	wp_enqueue_style( 'mt-jsdelivr', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css', array());

	wp_enqueue_style( 'mt-style', get_template_directory_uri() . '/assets/css/style.css', array());
	wp_enqueue_style('mt-bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array());
	
	wp_enqueue_style( 'mt-fonts', WP_CONTENT_URL . '/custom-fonts/custom-fonts.css', array());	
	
}
add_action( 'wp_enqueue_scripts', 'mobitide_scripts' );

//Breadcrumbs
function website_breadcrumbs(){
	global $wp, $post;
    $home_url = get_home_url();
    $breadcrumb = '<li style="font-size: 20px; margin-right:5px;">
        <a href="'.$home_url.'" class="text-crisp-white text-decoration-none">
            <i class="fas fa-home"></i> Home </a>
    </li>';
    if(is_category()){
    	$current_url = esc_url(home_url(add_query_arg(array(), $wp->request)));
        $category_url = $current_url;
        $category_page = single_cat_title('', false);
    	$breadcrumb .='<li style="margin-right:5px;"> <i style="font-size: 20px;" class="fas fa-angle-right text-crisp-white"></i> 
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.$category_page.'</span>
    </li>';
		}
    	 if(is_single()){
    	 $referer = wp_get_referer();
    	 $cat_name = "";
    	 $cat_url = "";
    	 $categories = get_the_category();
    	 if(str_contains($referer,"category")){
    	 
    	 	$url_parts = parse_url($referer);
    	 	$path_components = explode('/', trim($url_parts['path'], '/'));
    	 	$cat_name = ucfirst(end($path_components));
    	 	$cat_url = site_url('/category/'.end($path_components));
    	 
    	 $breadcrumb .= '<li style="margin-right:5px;"> <i style="font-size: 20px;" class="fas fa-angle-right text-crisp-white"></i> 
        <span style="font-size: 20px !important;"><a class="text-decoration-none" href="'.$cat_url.'">'.$cat_name.'</a></span>
	    </li><li class="text-crisp-white" style="margin-right:5px;"> <i style="font-size: 20px;" class="fas fa-angle-right text-crisp-white"></i> '
	        .get_the_title().' </li>';
    	}
   		else{
   			$breadcrumb .= ' <li style="font-size: 20px !important;margin-right:5px;" class="text-crisp-white"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i> '.get_the_title().'</li>';
   		}
  
    		
   
     }
   
    if(is_page() AND !is_front_page()){
    	$breadcrumb .= '<li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i> 
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.get_the_title().'</span>
    </li>';
    }
    if(is_tag()){
    	$breadcrumb .= '<li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i> 
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.single_tag_title('', false).'</span>
    </li>';
    }
    if (is_search()) {
    	$breadcrumb .= ' <li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i>
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.get_search_query().'</span>
    </li>';
    }
    if(is_archive() AND !is_author() AND !is_category() AND !is_tag() AND ! is_search()){
    	$breadcrumb .= ' <li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i>
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.get_the_archive_title().'</span>
    </li>';
    }
    if(is_author()){
    	$breadcrumb .= ' <li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i>
        <span style="font-size: 20px !important;" class="text-crisp-white"> '.get_the_author_meta('nickname').'</span>
    </li>';
    }
    if (is_404()) {
    	$breadcrumb .= ' <li style="margin-right:5px;"> <i style="font-size: 20px !important;" class="fas fa-angle-right text-crisp-white"></i>
        <span style="font-size: 20px !important;" class="text-crisp-white"> 404 Not Found</span>
    </li>';
    }
    

    return $breadcrumb;
}
// Remove the prefix "Mobile Brand: " from the archive title
function remove_prefix_from_archive_title($title) {
    $prefix = 'Mobile Brand: ';
    if (strpos($title, $prefix) === 0) {
        $title = substr($title, strlen($prefix));
    }
    return $title;
}
add_filter('get_the_archive_title', 'remove_prefix_from_archive_title');
// Post time display function

function time_display(){              
	date_default_timezone_set("Asia/Karachi");
	$post_date = get_the_date('Y-m-d H:i:s');
	$post_timestamp = strtotime($post_date);
	$current_timestamp = strtotime(date('Y-m-d H:i:s'));
	$time_difference = $current_timestamp - $post_timestamp;
	$minute = 60;
	$hour = 60 * $minute;
	$day = 24 * $hour;
	if ($time_difference < $minute) {
	    $date_phrase = 'Now';
	} elseif ($time_difference < $hour) {
	    $minutes = floor($time_difference / $minute);
	    $date_phrase = $minutes . ' Minute' . ($minutes != 1 ? 's' : '') . ' ago';
	} elseif ($time_difference < 12 * $hour) {
		$hours = floor($time_difference / $hour);
	    $date_phrase = $hours . ' Hour' . ($hours != 1 ? 's' : '') . ' ago';
	    
	} elseif ($time_difference < $day ) {
	    $date_phrase = 'Today';
	} elseif ($time_difference < 2 * $day ) {
	    $date_phrase = 'Yesterday';
	} else {
	    $date_phrase = date('M d, Y', $post_timestamp);
	}
	return $date_phrase;
	}

//RSS Feed Post Thumbail Addition
function rss_post_thumbnail($content) {
	global $post;
	if(has_post_thumbnail($post->ID)) {
	$content =  get_the_post_thumbnail($post->ID) . get_the_content();
	}
	return $content;
}
add_filter('the_excerpt_rss', 'rss_post_thumbnail');
add_filter('the_content_feed', 'rss_post_thumbnail');

add_action('init', 'create_mobiles');
function create_mobiles()
{
    register_taxonomy
    (
        'mobile-brand',
        array('mobile'),
        array
        (
            'hierarchical' => true,
            'labels' => array
            (
                'name' => _x('Mobile Brands', 'taxonomy general name'),
                'singular_name' => _x('Mobile Brand', 'taxonomy singular name'),
                'search_items' => __('Search Mobile Brands'),
                'all_items' => __('All Mobile Brands'),
                'parent_item' => __('Parent Mobile Brand'),
                'parent_item_colon' => __('Parent Mobile Brand:'),
                'edit_item' => __('Edit Mobile Brand'),
                'update_item' => __('Update Mobile Brand'),
                'add_new_item' => __('Add New Mobile Brand'),
                'new_item_name' => __('New Mobile Brand Name'),
                'menu_name' => __('Mobile Brands'),
            ),
            'show_ui' => true,
            'query_var' => 'mobile-brand',
            'rewrite' => array(
                'slug' => 'mobile-brand',
            ),
            'show_in_rest' => true
        )
    );

    register_post_type
    (
        'mobile',
        array
        (
            'labels' => array
            (
                'name' => _x('Mobiles', 'post type general name'),
                'singular_name' => _x('Mobile', 'post type singular name'),
                'menu_name' => __('Mobiles'),
                'name_admin_bar' => __('Mobile'),
                'add_new' => __('Add New'),
                'add_new_item' => __('Add New Mobile'),
                'new_item' => __('New Mobile'),
                'edit_item' => __('Edit Mobile'),
                'view_item' => __('View Mobile'),
                'all_items' => __('All Mobiles'),
                'search_items' => __('Search Mobiles'),
                'parent_item_colon' => __('Parent Mobiles:'),
                'not_found' => __('No mobiles found.'),
                'not_found_in_trash' => __('No mobiles found in Trash.'),
            ),
            'supports' => array('title', 'editor', 'thumbnail'),
            'public' => true,
             'exclude_from_search' => false,
            'rewrite' => array
            (
                'slug' => 'mobile-brand/%mobile-brand%',
                'with_front' => false
            ),
            'query_var' => 'mobile',
            'has_archive' => true,
            'taxonomies' => array('mobile-brand'),
            'menu_icon'  => 'dashicons-smartphone',
            'show_in_rest' => true
        )
    );
}

add_filter('post_type_link', 'mobile_permalink', 10, 4);
function mobile_permalink($post_link, $post, $leavename, $sample) {
    if ( false !== strpos($post_link, '%mobile-brand%') ) {
        $mobile_brand_terms = get_the_terms($post->ID, 'mobile-brand');
        
        if (!empty($mobile_brand_terms)) {
            // Loop through the terms to find a child term (sub-category)
            $child_term = null;
            foreach ($mobile_brand_terms as $term) {
                if ($term->parent != 0) {
                    $child_term = $term;
                    break;
                }
            }

            if ($child_term) {
                // Replace with the child term (sub-category) slug
                $post_link = str_replace('%mobile-brand%', $child_term->slug, $post_link);
            } else {
                // If no child term, use the first available term
                $post_link = str_replace('%mobile-brand%', array_pop($mobile_brand_terms)->slug, $post_link);
            }
        } else {
            $post_link = str_replace('%mobile-brand%', 'uncategorized', $post_link);
        }
    }
    return $post_link;
}

function customization_settings($wp_customize) {
    /* Carousel Settings Start */

    // Create a Customizer Section for the Carousel
    $wp_customize->add_section('carousel_section', array(
        'title' => __('Carousel', 'mobitide'),
        'priority' => 32,
    ));

    // Loop for creating 3 carousel items
    for ($i = 1; $i <= 3; $i++) { // Start from 1 to 3 for proper index display
        
        // Image Settings (Desktop Image)
        $wp_customize->add_setting("carousel_item_{$i}_image", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_image"
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "carousel_item_{$i}_image", array(
            'label' => sprintf(__('Carousel %d Image', 'mobitide'), $i),
            'section' => 'carousel_section',
        )));

        // Image Settings (Mobile Image)
        $wp_customize->add_setting("carousel_item_{$i}_mobileimage", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_mobileimage" 
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "carousel_item_{$i}_mobileimage", array(
            'label' => sprintf(__('Carousel %d Mobile Image', 'mobitide'), $i),
            'section' => 'carousel_section',
        )));

        // Heading Settings
        $wp_customize->add_setting("carousel_item_{$i}_heading", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_heading"
        ));

        $wp_customize->add_control("carousel_item_{$i}_heading", array(
            'label' => sprintf(__('Heading %d', 'mobitide'), $i),
            'section' => 'carousel_section',
            'type' => 'text',
        ));

        // Description Settings
        $wp_customize->add_setting("carousel_item_{$i}_description", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_description"
        ));

        $wp_customize->add_control("carousel_item_{$i}_description", array(
            'label' => sprintf(__('Description %d', 'mobitide'), $i),
            'section' => 'carousel_section',
            'type' => 'textarea',
        ));

        // Button Text Settings
        $wp_customize->add_setting("carousel_item_{$i}_button", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_button"
        ));

        $wp_customize->add_control("carousel_item_{$i}_button", array(
            'label' => sprintf(__('Button Text %d', 'mobitide'), $i),
            'section' => 'carousel_section',
            'type' => 'text',
        ));

        // Link Settings
        $wp_customize->add_setting("carousel_item_{$i}_link", array(
            'default' => '',
            'transport' => 'refresh',
            'settings' => "carousel_item_{$i}_link"
        ));

        $wp_customize->add_control("carousel_item_{$i}_link", array(
            'label' => sprintf(__('Link %d', 'mobitide'), $i),
            'section' => 'carousel_section',
            'type' => 'text',
        ));
    }

    /* Carousel Settings End */
}

add_action('customize_register', 'customization_settings');


function custom_search_query( $query ) {
	
    if ( $query->is_search && !is_admin() && $query->is_main_query()) {
        // Include custom post types in search
        $query->set( 'post_type', array( 'post', 'page', 'mobile' ) );
    }
}
add_action( 'pre_get_posts', 'custom_search_query' );

