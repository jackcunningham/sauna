<?php get_header(); ?>

<?php
if (have_posts()) :
    while (have_posts()) : the_post();

        // Get the ACF fields for the current page
        $acf_fields = get_fields();
        if ($acf_fields) {
            $componentsArray = $acf_fields['components'];
        }

    endwhile;
endif;

include get_parent_theme_file_path('components/components.php');
?>

<?php get_footer(); ?>
