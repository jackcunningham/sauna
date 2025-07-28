
<div class="c-products swiper-wrapper">
  <?php

  if ($loop->have_posts()) :
    while ($loop->have_posts()) : $loop->the_post();
      global $product; 
      
      include get_parent_theme_file_path('components/product.php');

  ?>

  <?php endwhile;
    else :
      echo __('No products found');
    endif;


  ?>
</div>
<div class="swiper-pagination"></div>
<div class="swiper-button-prev"></div>
<div class="swiper-button-next"></div>
