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
        <h1 class="u-center"><?php echo $title; ?></h1>
        <p class="u-center">Exclusive to Sauna People</p>

        <nav class="c-pills">
        <?php
            if ($current_category === 'sauna-heaters') {
                foreach ($heater_controls as $heater_control) {
                    echo '<a class="c-pill" href="' . get_term_link($heater_control) . '">' . $heater_control->name . '</a><br>';
                }
                foreach ($heater_types as $heater_type) {
                    echo '<a class="c-pill" href="' . get_term_link($heater_type) . '">' . $heater_type->name . '</a><br>';
                }
            }
        ?>
        </nav>

        <?php include get_parent_theme_file_path('components/products.php'); ?>
    </section>
</div>

<?php get_footer(); ?>
