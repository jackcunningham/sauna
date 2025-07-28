


<?php
function my_theme_enqueue_styles() {
	$base = get_template_directory_uri() . '/';

	// wp_enqueue_style('my-theme-style', get_stylesheet_uri());
	wp_enqueue_style('scss', $base . '/assets/scss/style.min.css', array(), filemtime(get_template_directory() . '/assets/scss/style.min.css'), false);
	wp_enqueue_style('css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
}

function my_theme_enqueue_scripts() {
    $base = get_template_directory_uri() . '/';

    wp_enqueue_script(
        'alpinejs',
        'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js',
        array(),
        null,
        true
    );
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        null,
        true
    );
    wp_enqueue_script(
        'scripts',
        $base . '/assets/js/scripts.js?v=1',
        array('swiper-js'), 
        null, 
        true
    );
}

function register_header_menu() {
    register_nav_menu('header-menu',__( 'Header menu' ));
}

function register_footer_menu() {
    register_nav_menu('secondary',__( 'Secondary' ));
}


function add_wc_theme_support() {
    add_theme_support('woocommerce');
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}


function add_featured_image_to_posts() {
    add_theme_support('post-thumbnails');
}

add_theme_support('woocommerce', array(
    'thumbnail_image_width' => 900,
    'single_image_width'    => 1200,
));

add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');
add_action('wp_enqueue_scripts', 'my_theme_enqueue_scripts');
add_action( 'init', 'register_footer_menu' );
add_action( 'init', 'register_header_menu' );
add_action('after_setup_theme', 'add_featured_image_to_posts');
add_action('after_setup_theme', 'add_wc_theme_support');
add_image_size('woocommerce_gallery_thumbnail', 900, 900, true);

// Overide the default product page template partials
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
// remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

remove_action( 'woocommerce_single_product_summary', array( 'WC_Structured_Data', 'generate_product_data' ), 60 );
add_action( 'woocommerce_single_product_custom_summary', function() {
    $structured_data = new WC_Structured_Data();
    $structured_data->generate_product_data();
}, 60 );


global $configureCategories;
$configureCategories = [ // Categories that don't get the buy button
    'medium-kitset-sauna-rooms',
	'kitset-saunas-modular'
];


function custom_search_rewrite_rule() {
    add_rewrite_rule('^search/?$', 'index.php?s=', 'top');
}
add_action('init', 'custom_search_rewrite_rule');



function wc_custom_radio_variation_attribute_options( $args = array() ) {
    $args = wp_parse_args(
        apply_filters( 'woocommerce_dropdown_variation_attribute_options_args', $args ),
        array(
            'options'          => false,
            'attribute'        => false,
            'product'          => false,
            'selected'         => false,
            'required'         => false,
            'name'             => '',
            'id'               => '',
            'class'            => '',
            'show_option_none' => __( 'Choose an option', 'woocommerce' ),
        )
    );

    // Get selected value.
    if ( false === $args['selected'] && $args['attribute'] && $args['product'] instanceof WC_Product ) {
        $selected_key = 'attribute_' . sanitize_title( $args['attribute'] );
        $args['selected'] = isset( $_REQUEST[ $selected_key ] ) ? wc_clean( wp_unslash( $_REQUEST[ $selected_key ] ) ) : $args['product']->get_variation_default_attribute( $args['attribute'] );
    }

    $options               = $args['options'];
    $product               = $args['product'];
    $attribute             = $args['attribute'];
    $name                  = $args['name'] ? $args['name'] : 'attribute_' . sanitize_title( $attribute );
    $id                    = $args['id'] ? $args['id'] : sanitize_title( $attribute );
    $class                 = $args['class'];
    $required              = (bool) $args['required'];
    $show_option_none      = (bool) $args['show_option_none'];
    $show_option_none_text = $args['show_option_none'] ? $args['show_option_none'] : __( 'Choose an option', 'woocommerce' ); // We'll do our best to hide the placeholder, but we'll need to show something when resetting options.

    if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
        $attributes = $product->get_variation_attributes();
        $options    = $attributes[ $attribute ];
    }

    $html  = '<fieldgroup id="' . esc_attr( $id ) . '" class="' . esc_attr( $class ) . '" name="' . esc_attr( $name ) . '" data-attribute_name="attribute_' . esc_attr( sanitize_title( $attribute ) ) . '" data-show_option_none="' . ( $show_option_none ? 'yes' : 'no' ) . '"' . ( $required ? ' required' : '' ) . '>';

    if ( ! empty( $options ) ) {
        if ( $product && taxonomy_exists( $attribute ) ) {
            // Get terms if this is a taxonomy - ordered. We need the names too.
            $terms = wc_get_product_terms(
                $product->get_id(),
                $attribute,
                array(
                    'fields' => 'all',
                )
            );

            foreach ( $terms as $term ) {
                if ( in_array( $term->slug, $options, true ) ) {
                    $html .= '<div><input id="' . esc_attr( $term->slug ) . '" type="radio" value="' . esc_attr( $term->slug ) . '" name="' . $attribute . '" ' . selected( sanitize_title( $args['selected'] ), $term->slug, false ) . '/>';
                    $html .= '<label for="' . esc_attr( $term->slug ) . '" type="radio">' . esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute, $product ) ) . '</label></div>';
                }
            }
        } 
    }

    $html .= '</fieldgroup>';

    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    echo apply_filters( 'woocommerce_dropdown_variation_attribute_options_html', $html, $args );
}













?>


