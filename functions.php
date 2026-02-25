<?php
// Enqueue theme styles and scripts
function eatwellplate_enqueue_scripts() {
    wp_enqueue_style('eatwellplate-style', get_stylesheet_uri());
    // You can enqueue more styles/scripts here
}
add_action('wp_enqueue_scripts', 'eatwellplate_enqueue_scripts');
// Register a custom navigation menu
function eatwellplate_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'eatwellplate'),
        'footer'  => __('Footer Menu', 'eatwellplate'),
    ));
}
add_action('after_setup_theme', 'eatwellplate_register_menus');
// Add theme support for post thumbnails
function eatwellplate_setup() {
    add_theme_support('post-thumbnails');   
    // You can add more theme support features here
}
add_action('after_setup_theme', 'eatwellplate_setup');
// Custom function to display a welcome message
function eatwellplate_welcome_message() {
    echo '<div class="welcome-message">';
    echo '<h1>Welcome to Eat Well Plate!</h1>';
    echo '<p>Enjoy our delicious recipes and healthy eating tips.</p>';
    echo '</div>';
}
// Hook the welcome message to the wp_footer action
add_action('wp_footer', 'eatwellplate_welcome_message');
// Stop editing here
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_filter('use_block_editor_for_post', '__return_false', 10);
// Register a widget area
if ( ! function_exists( 'eatwellplate_widgets_init' ) ) :
    function eatwellplate_widgets_init() {
        register_sidebar( array(
            'name'          => __( 'Sidebar', 'theeatwellplate' ),
            'id'            => 'sidebar-1',
            'description'   => __( 'Widgets in this area will be shown on the sidebar.', 'theeatwellplate' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        ) );
    }
    
endif;
function themename_custom_logo_setup() {
	$defaults = array(
		'height'               => 100,
		'width'                => 400,
		'flex-height'          => true,
		'flex-width'           => true,
		'header-text'          => array( 'site-title', 'site-description' ),
		'unlink-homepage-logo' => true, 
	);
	add_theme_support( 'custom-logo', $defaults );
}
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );

add_action( 'widgets_init', 'eatwellplate_widgets_init' );
// Add support for custom logo
function eatwellplate_custom_logo_setup() {
    $defaults = array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array( 'site-title', 'site-description' ),
    );
    add_theme_support( 'custom-logo', $defaults );
}
add_theme_support( 'custom-logo' );
// Add support for post formats
function eatwellplate_post_formats_setup() {
    add_theme_support( 'post-formats', array(
        'aside',
        'gallery',
        'link',
        'image',
        'quote',
        'status',
        'video',
        'audio',
        'chat',
    ) );
}
add_action( 'after_setup_theme', 'eatwellplate_post_formats_setup' );
// Load all posts on archive and home pages
function load_all_posts_on_archives( $query ) {
    if ( !is_admin() && $query->is_main_query() && ( $query->is_archive() || $query->is_home() ) ) {
        $query->set( 'posts_per_page', -1 ); // Load ALL posts
    }
}
add_action( 'pre_get_posts', 'load_all_posts_on_archives' );

add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
});

add_action('wp', function () {
  if (is_product()) {
    remove_action('get_sidebar', 'your_sidebar_function_name');
  }
});

// Remove default Woo single product elements
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);

// Remove default add to cart button on single product
remove_action(
  'woocommerce_single_product_summary',
  'woocommerce_template_single_add_to_cart',
  30
);

add_action('woocommerce_single_product_summary', function () {
  global $product;

  if (!$product) return;

  $cart_url = wc_get_cart_url() . '?add-to-cart=' . $product->get_id();

  ?>
  
 <a href="<?php echo esc_url($cart_url); ?>"
   class="inline-block bg-teal-700 hover:bg-teal-800 !text-white px-10 py-4 rounded-full text-lg font-medium transition-all duration-300 shadow-lg hover:shadow-xl">
   Buy Now
</a>


  <?php
}, 30);
// Remove Woo default content wrappers
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

add_action('woocommerce_before_checkout_form', function () {
  echo '<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">';
}, 5);

add_action('woocommerce_after_checkout_form', function () {
  echo '</div>';
}, 50);

add_theme_support('title-tag');

function move_jquery_to_footer() {
    if (!is_admin()) {
        wp_scripts()->add_data('jquery', 'group', 1);
        wp_scripts()->add_data('jquery-core', 'group', 1);
        wp_scripts()->add_data('jquery-migrate', 'group', 1);
    }
}
add_action('wp_enqueue_scripts', 'move_jquery_to_footer');

function defer_js_scripts($tag, $handle) {
    if (is_admin()) return $tag;

    if (
        'jquery' === $handle ||
        'jquery-core' === $handle ||
        'jquery-migrate' === $handle
    ) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'defer_js_scripts', 10, 2);


function theme_async_css($html, $handle) {

    if ($handle === 'theme-style' || $handle === 'font-awesome') {
        return str_replace(
            "rel='stylesheet'",
            "rel='stylesheet' media='print' onload=\"this.media='all'\"",
            $html
        );
    }

    return $html;
}
add_filter('style_loader_tag', 'theme_async_css', 10, 2);

function conditional_woocommerce_styles($enqueue_styles) {

    if (is_cart() || is_checkout() || is_shop() || is_product()) {
        return $enqueue_styles; // keep Woo styles
    }

    return array(); // remove elsewhere
}

add_filter('woocommerce_enqueue_styles', 'conditional_woocommerce_styles');


function optimize_woocommerce_loading() {

    if (!is_woocommerce() && !is_cart() && !is_checkout()) {

        /* Remove Woo scripts */
        wp_dequeue_script('woocommerce');
        wp_dequeue_script('wc-cart-fragments');
        wp_dequeue_script('wc-add-to-cart');
        wp_dequeue_script('sourcebuster-js');
        wp_dequeue_script('order-attribution');

        /* Remove Woo styles */
        wp_dequeue_style('woocommerce-layout');
        wp_dequeue_style('woocommerce-general');
        wp_dequeue_style('woocommerce-smallscreen');
        wp_dequeue_style('wc-blocks-style');
    }
}
add_action('wp_enqueue_scripts', 'optimize_woocommerce_loading', 99);


function eatwellplate_cleanup_assets() {

    if (is_admin()) return;

    /* Remove Smush lazy load */
    //wp_dequeue_script('smush-lazy-load');
   // wp_deregister_script('smush-lazy-load');

    /* Remove JoinChat CSS */
    wp_dequeue_style('joinchat');
    wp_deregister_style('joinchat');

    /* Remove WooCommerce tracking scripts */
    wp_dequeue_script('sourcebuster-js');
    wp_dequeue_script('wc-order-attribution');

    /* Remove Woo blocks CSS */
    wp_dequeue_style('wc-blocks-style');

}
add_action('wp_enqueue_scripts', 'eatwellplate_cleanup_assets', 999);

function defer_smush_script($tag, $handle) {
    if ($handle === 'smush-lazy-load') {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'defer_smush_script', 10, 2);


function eatwellplate_enqueue_assets() {

    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
        [],
        '6.0'
    );

}
add_action('wp_enqueue_scripts', 'eatwellplate_enqueue_assets');


function remove_duplicate_fontawesome() {
    wp_dequeue_style('fontawesome');
    wp_dequeue_style('font-awesome');
    wp_dequeue_style('fa');
}
add_action('wp_enqueue_scripts', 'remove_duplicate_fontawesome', 20);

// Disable comments everywhere
add_action('admin_init', function () {
    remove_post_type_support('post', 'comments');
    remove_post_type_support('page', 'comments');
});

add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
add_filter('comments_array', '__return_empty_array', 10, 2);

add_filter( 'woocommerce_get_price_html', 'add_inclusive_tax_text_after_price', 100, 2 );

function add_inclusive_tax_text_after_price( $price, $product ) {
    $price .= ' <small class="inclusive-tax-text">(Inclusive of taxes)</small>';
    return $price;
}
