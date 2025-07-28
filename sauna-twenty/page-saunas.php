<?php get_header(); ?>

<?php
// Page components
if (have_posts()) :
    while (have_posts()) : the_post();
        $acf_fields = get_fields();
        if ($acf_fields) {
            $componentsArray = $acf_fields['components'];
        }
    endwhile;
endif;

// Products
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => 'home-sauna-rooms'
        )
    )
);

$loop = new WP_Query($args);

?>

<div class="u-pad-v u-bg-glow">
  <section>

    <br/>
    
    <div class="c-row">
        <section>
            <h2 class="u-prehead">Experience the SAWO difference</h2>
            <h1 class="u-headline">Explore the SAWO Sauna range</h1>
            <p>Exclusively from Sauna People</p>
        </section>
    </div>
   
    <div class="c-row">
        <section>
            <div class="product-swiper">
                <?php include get_parent_theme_file_path('components/products-slider.php'); ?>
            </div>
        </section>
    </div>
    
  </section>
</div>


<?php

// Reset query
wp_reset_postdata(); 

// Components
include get_parent_theme_file_path('components/components.php');

?>


<?php get_footer(); ?>
