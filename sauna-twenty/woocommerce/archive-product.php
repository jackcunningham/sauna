<?php get_header(); ?>
<?php 
    $title = single_cat_title('', false);
    $current_category_object = get_queried_object();
    $current_category = $current_category_object->slug ?? '';
    $current_category_id = $current_category_object->term_id ?? ''; 

    $child_categories = get_terms([
        'taxonomy'   => 'product_cat', 
        'parent'     => $current_category_id,
        'hide_empty' => false,
    ]);

    $category_ids = array_merge(
        [$current_category_id],
        wp_list_pluck($child_categories, 'term_id')
    );

    $loop = new WP_Query([
        'post_type' => 'product',
        'posts_per_page' => -1,
        'tax_query' => [
            [
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => $category_ids,
                'operator' => 'IN',
            ],
        ],
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
?>

<div class="c-row u-pad-v u-bg-glow">
    <section>

    <?php woocommerce_breadcrumb(); ?>

        <h1 class="u-center"><?php echo $title; ?></h1>
        <p class="u-center">Exclusive to Sauna People</p>

        
        <?php if ($current_category && $current_category === 'sauna-heaters'): ?>
        <nav class="c-pills">
            <?php
                $base_url = get_term_link($current_category_object, $current_category);
                foreach ($child_categories as $child_category) {
                    echo '<a class="c-pill" href="' . $child_category->slug . '">' . $child_category->name . '</a>';
                }
            ?>
        
        </nav>
        <br/>
        <?php endif; ?>

        <?php include get_parent_theme_file_path('components/products.php'); ?>
    </section>
</div>

<?php get_footer(); ?>
