<?php include get_parent_theme_file_path('header-min.php'); ?>

<?php
// Ensure you are in the WordPress Loop to get the current page's data
if (have_posts()) :
    while (have_posts()) : the_post();

        // Get the ACF fields for the current page
        $acf_fields = get_fields();
        if ($acf_fields) {
            $componentsArray = $acf_fields['components'];
        }

    endwhile;
endif;

// Expects $componentsArray
include get_parent_theme_file_path('components/components.php');

?>

<!-- <pre><php var_dump($componentsArray) /></pre> -->
        <br/>
        <br/>
    </section>
  </div>
    
</div><!-- Close page wrapper -->

<?php wp_footer(); ?>
</body>
</html>

