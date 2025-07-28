<?php

if (isset($componentsArray) && is_array($componentsArray)) {
    foreach ($componentsArray as $component) {
        if ($component["acf_fc_layout"] === 'hero') { include get_parent_theme_file_path('components/hero.php'); }
        if ($component["acf_fc_layout"] === 'header') { include get_parent_theme_file_path('components/header.php'); }
        if ($component["acf_fc_layout"] === 'tiles') { include get_parent_theme_file_path('components/tiles.php'); }
        if ($component["acf_fc_layout"] === 'text') { include get_parent_theme_file_path('components/text.php'); }
        if ($component["acf_fc_layout"] === 'testimonials') { include get_parent_theme_file_path('components/testimonials.php'); }
        if ($component["acf_fc_layout"] === 'feature') { include get_parent_theme_file_path('components/feature.php'); }
        if ($component["acf_fc_layout"] === 'faqs') { include get_parent_theme_file_path('components/faqs.php'); }
        if ($component["acf_fc_layout"] === 'cells') { include get_parent_theme_file_path('components/cells.php'); }
        if ($component["acf_fc_layout"] === 'highlights') { include get_parent_theme_file_path('components/highlights.php'); }
        if ($component["acf_fc_layout"] === 'products') { include get_parent_theme_file_path('components/products.php'); }
        if ($component["acf_fc_layout"] === 'ranges') { include get_parent_theme_file_path('components/ranges.php'); }
        if ($component["acf_fc_layout"] === 'gallery') { include get_parent_theme_file_path('components/gallery.php'); }
        if ($component["acf_fc_layout"] === 'form') { include get_parent_theme_file_path('components/form.php'); }
        if ($component["acf_fc_layout"] === 'posts') { include get_parent_theme_file_path('components/posts.php'); }
        if ($component["acf_fc_layout"] === 'inclusions') { include get_parent_theme_file_path('components/inclusions.php'); }
    }
}

?>