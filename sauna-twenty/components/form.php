<?php 
$request_quote_prehead = get_field('request_quote_prehead', 'option'); 
$request_quote_headline = get_field('request_quote_headline', 'option'); 
$request_quote_summary = get_field('request_quote_summary', 'option'); 
?>


<div class="c-row u-pad-v  <?php echo (isset($component["form_background"]) && $component["form_background"] ? 'u-bg-' . $component["form_background"] : '') ?>" id="request-a-quote">
    <section>
        <div class="c-form">

        <h3 class="u-center u-font1"><?php echo $request_quote_prehead; ?></h3>
        <h2 class="u-center u-measure u-font4  u-nudge-v"><?php echo $request_quote_headline; ?></h2>
        <p class="u-center u-measure"><?php echo $request_quote_summary; ?></p>

        <?php echo do_shortcode('[gravityform id="2" title="true"]'); ?>
            
        </div>
    </section>
</div>
