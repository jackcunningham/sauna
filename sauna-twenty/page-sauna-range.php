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
            'terms' => 'kitset-saunas-modular'
        )
    )
);

$loop = new WP_Query($args);

?>

<div class="c-row u-pad-v u-bg-glow">
  <section>

    <h2 class="u-prehead">Experience the SAWO difference</h2>
    <h1 class="u-headline">Sauna range</h1>
    <p>Exclusive to Sauna People</p>

    <?php include get_parent_theme_file_path('components/products.php'); ?>
    
  </section>
</div>


<?php

// Reset query
wp_reset_postdata(); 

// Components
include get_parent_theme_file_path('components/components.php');

?>

<?php get_footer(); ?>
