<?php get_header(); ?>
<?php 
    $title = single_cat_title('', false);
    $current_category_object = get_queried_object();
    $current_category = $current_category_object->slug ?? ''; 



    $heater_controls = get_terms(array(
        'taxonomy' => 'heater-control',
        'hide_empty' => false,
    ));

    $heater_types = get_terms(array(
        'taxonomy' => 'heater-type',
        'hide_empty' => false,
    ));

    // get the current category products
    $loop = new WP_Query(array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $title
            )
        )
    ));
?>



<div class="c-row u-pad-v u-bg-glow">
    <section>
        <h1><?php echo $title; ?></h1>
        <p>Exclusive to Sauna People</p>

        <nav class="c-pills">
        <?php
            foreach ($heater_controls as $heater_control) {
                if ($heater_control->name === $title) {
                    echo '<div class="c-pill">' . $heater_control->name . '</div>';
                } else {
                    echo '<a class="c-pill" href="' . get_term_link($heater_control) . '">' . $heater_control->name . '</a>';
                }
            }
            foreach ($heater_types as $heater_type) {
                if ($heater_type->name === $title) {
                    echo '<div class="c-pill">' . $heater_type->name . '</div>';
                } else {
                    echo '<a class="c-pill" href="' . get_term_link($heater_type) . '">' . $heater_type->name . '</a>';
                }
            }
        ?>
        </nav>




        <?php include get_parent_theme_file_path('components/products.php'); ?>
    </section>
</div>

<?php get_footer(); ?>
