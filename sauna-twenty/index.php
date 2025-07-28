<?php get_header(); ?>

<?php

$args = array(
  'posts_per_page' => -1,
  'post_type' => 'page'
);

$content = new WP_Query([
  'post_type' => 'page',
]);

$all_acf_data = [];

if ($content->have_posts()) :
    while ($content->have_posts()) : $content->the_post();
        $acf_fields = get_fields();
        if ($acf_fields) {
            $all_acf_data[get_the_ID()] = $acf_fields;
        }
    endwhile;
endif;

wp_reset_postdata();

$post_id = key($all_acf_data); 
$componentsArray = $all_acf_data[$post_id]['components'];

?>

<?php 

foreach ($componentsArray as $component) {
  if ($component["acf_fc_layout"] === 'hero') { include get_parent_theme_file_path( 'components/hero.php' );}
  if ($component["acf_fc_layout"] === 'header') { include get_parent_theme_file_path( 'components/header.php' );}
  if ($component["acf_fc_layout"] === 'tiles') { include get_parent_theme_file_path( 'components/tiles.php' );}
  if ($component["acf_fc_layout"] === 'text') { include get_parent_theme_file_path( 'components/text.php' );}
  if ($component["acf_fc_layout"] === 'feature') { include get_parent_theme_file_path( 'components/feature.php' );}
  if ($component["acf_fc_layout"] === 'faqs') { include get_parent_theme_file_path( 'components/faqs.php' );}
  if ($component["acf_fc_layout"] === 'cells') { include get_parent_theme_file_path( 'components/cells.php' );}
  if ($component["acf_fc_layout"] === 'highlights') { include get_parent_theme_file_path( 'components/highlights.php' );}
  if ($component["acf_fc_layout"] === 'products') { include get_parent_theme_file_path( 'components/products.php' );}
}

?>

<?php get_footer(); ?>
