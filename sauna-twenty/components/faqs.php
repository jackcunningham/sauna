<?php 
$faqs_default_list = get_field('faqs_default_list', 'option'); 
$faqs_category = (isset($component["faqs_category"]) ? $component["faqs_category"] : 'Generic');

// Filter by category
$faq_filtered = array_filter($faqs_default_list, function($faq) use ($faqs_category) {
  return in_array($faqs_category, $faq["faq_category"]);
});

// Overide default list with local if they exist
if (isset($component["faqs_faqs"]) && is_array($component["faqs_faqs"]) && !empty($component["faqs_faqs"])) {
  $faq_filtered = $component["faqs_faqs"];
}

$headline = (!empty($component["faqs_headline"]) ? $component["faqs_headline"] : (get_field('faqs_headline', 'option') ?: 'FAQs'));
$summary = (!empty($component["faqs_summary"]) ? $component["faqs_summary"] : (get_field('faqs_summary', 'option') ?: 'Find answers to common questions'));
$cta_headline = (!empty(get_field('faqs_call-to-action-headline', 'option')) ? get_field('faqs_call-to-action-headline', 'option') : 'Need more help?');
$cta_summary = (!empty(get_field('faqs_call-to-action-summary', 'option')) ? get_field('faqs_call-to-action-summary', 'option') : 'Get in touch for further assistance.');

$filtered_array_count = count($faq_filtered);

$request_quote_headline = get_field('request_quote_headline', 'option'); 
$request_quote_summary = get_field('request_quote_summary', 'option'); 
?>

<div class="<?php echo (isset($component["faqs_background"]) && $component["faqs_background"] ? 'u-bg-glow' : ''); ?> u-pad-v "> <!--u-interval-v-->
  <div class="c-row">
    <div class="c-row-content">

    

      <h2 class="u-font4 u-center"><?php echo $headline ?></h2>
      
      <p class="u-center"><?php echo $summary ?></p><br/>

      <div class="c-faqs <?php echo ($filtered_array_count > 7) ? 'c-faqs--columns' : '' ?>" x-data="{ open: -1 }">
        <div>
          <dl>
            <?php
              foreach ($faq_filtered as $key=>$faq) { //$faqs_filtered // $component["faqs_faqs"]

                // echo 'needle ';
                // echo $faqs_category;

                // echo '<pre>haystack ';
                // var_dump($faq["faq_category"]);
                // echo '</pre>';

                // if ( in_array($faqs_category, $faq["faq_category"] )) {
                include get_parent_theme_file_path( 'components/faq.php' );
                // } 

                // echo '<br/><br/><br/>';

              }
            ?>
          </dl>
        </div>
      </div>
      <br/>

      <h3 class="u-font3 u-center"><?php echo $cta_headline ?></h3>
      <p class="u-center"><?php echo $cta_summary ?></p>
      <a href="/contact-us/" class="c-button u-centre">Get in touch</a>
      <br/>

    </div>
  </div>
</div>

