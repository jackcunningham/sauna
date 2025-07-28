<?php get_header(); ?>

<?php 
$contact_prehead = get_field('contact_prehead', 'option'); 
$contact_headline = get_field('contact_headline', 'option'); 
$contact_summary = get_field('contact_summary', 'option'); 
$contact_email = get_field('contact_email', 'option'); 
$contact_phone = get_field('contact_phone', 'option'); 
$contact_tel = get_field('contact_tel', 'option'); 
$contact_map_embed = get_field('contact_map_embed', 'option'); 
$contact_locations = get_field('contact_locations', 'option'); 
?>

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

?>

<div class="c-row u-interval-b">
    <section>

        <div class="u-measure">
            <h2 class="u-prehead"><?php echo ($contact_prehead ?: '') ?></h2>
            <h1 class="u-headline"><?php echo ($contact_headline ?: '') ?></h1>
            <p><?php echo ($contact_summary ?: '') ?></p>
        </div>

        <div class="c-cells c-cells--sl u-gap-t">
            <div>

                <img width="28" src="<?php echo get_template_directory_uri(); ?>/assets/img/phone.svg" />
                <h2 class="u-font2 u-but-v u-line-l">Phone</h2>
                <p class="u-but-v u-line-l">
                    Call us for more information<br/>
                    <a class="u-color-default" href="tel:<?php echo ($contact_tel ?: '') ?>"><?php echo ($contact_phone ?: '') ?></a>
                    <br/><br/>
                </p>

                <img width="28" src="<?php echo get_template_directory_uri(); ?>/assets/img/envelope.svg" />
                <h2 class="u-font2 u-but-v u-line-l">Email</h2>
                <p class="u-but-v u-line-l">
                    Send us an email today<br/>
                    <a class="u-color-default" href="mailto:<?php echo ($contact_email ?: '') ?>"><?php echo ($contact_email ?: '') ?></a>
                    <br/><br/>
                </p>



                <img width="32" src="<?php echo get_template_directory_uri(); ?>/assets/img/map.svg" />

                <?php 
                if (isset($contact_locations) && count($contact_locations) > 0) {
                foreach( $contact_locations as $location ): 
                ?>

                <h2 class="u-font2 u-but-v u-line-l"><?php echo ($location["location_name"] ?: '') ?></h2>

                <p class="u-but-v u-line-l">
                    <?php echo ($location["location_address"] ?: '') ?><br/>
                    <a class="u-color-default" href="<?php echo ($location["location_maplink"] ?: '') ?>">Get directions</a>
                    <br/><br/>
                </p>


                <?php 
                endforeach; 
                }
                ?>



            </div>
            <div>
                <?php echo ($contact_map_embed ?: '') ?>
            </div>
        </div>
    </section>
</div>



<?php

// Expects $componentsArray
include get_parent_theme_file_path('components/components.php');

?>

<!-- <pre><php var_dump($componentsArray) /></pre> -->

<?php get_footer(); ?>
