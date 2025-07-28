<?php 
$testimonials_listing = get_field('testimonials_listing', 'option'); 
$testimonials_category = (isset($component["testimonials_category"]) ? $component["testimonials_category"] : 'Generic');

// Filter by category
$testimonials_filtered = array_filter($testimonials_listing, function($testimonial) use ($testimonials_category) {
  return $testimonials_category === $testimonial["testimonial_category"];
});

// Overide default list with local if they exist
if (isset($component["testimonials_listing"]) && is_array($component["testimonials_listing"]) && !empty($component["testimonials_listing"])) {
  $testimonials_filtered = $component["testimonials_listing"];
}

$headline = (!empty($component["testimonials_headline"]) ? $component["testimonials_headline"] : (get_field('testimonials_headline', 'option') ?: 'testimonials'));
$summary = (!empty($component["testimonials_summary"]) ? $component["testimonials_summary"] : (get_field('testimonials_summary', 'option') ?: 'Find answers to common questions'));
$filtered_testimonials_count = count($testimonials_filtered);

?>

<div style="display: none;" class="<?php echo (isset($component["testimonials_background"]) && $component["testimonials_background"] ? 'u-bg-' . $component["testimonials_background"] : '') ?> u-pad-v "> <!--u-interval-v-->
  <div class="c-row">
    <div class="c-row-content">

      <?php if (!isset($component["testimonials_single"]) || !$component["testimonials_single"]) : ?>
      <h2 class="u-font4 u-center"><?php echo $headline ?></h2>
      <p class="u-center"><?php echo $summary ?></p><br/>
      <?php endif ?>
      

      <div class="c-testimonials <?php echo (isset($component["testimonials_single"]) && $component["testimonials_single"] ? 'c-testimonials--single' : '') ?>">
        <div class="<?php echo (isset($component["testimonials_single"]) && $component["testimonials_single"] ? 'testimonial-swiper' : 'testimonials-swiper') ?>">
          <div class="swiper-wrapper">
          
            <?php
              foreach ($testimonials_filtered as $key=>$testimonial) { //$testimonials_filtered // $component["testimonials_listing"]

                include get_parent_theme_file_path( 'components/testimonial.php' );

              }
            ?>
         
          </div>

          <div class="swiper-pagination"></div>

        </div>
      </div>
      <br/>

    </div>
  </div>
</div>

