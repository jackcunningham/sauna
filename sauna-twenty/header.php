<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title('|', true, 'right'); ?></title>
  <?php wp_head(); ?>
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/favicon.ico">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"></head>
<body <?php body_class(); ?> x-data="{ burgerOpen: false,  }">

<?php 
if ( class_exists( 'WooCommerce' ) ) {
  $cart_count = (WC()->cart->get_cart_contents_count() ?: 0 );
}
?>



<div class="c-wrapper" :class="burgerOpen ? 'locked' : ''">

  <div class="c-row">
    <section>
      <header class="c-navigation">

        <a href="/" class="c-navigation-brand">
          <img src="<?php echo get_template_directory_uri(); ?>/images/sauna-people.jpg" alt="Sauna People" />
        </a>
      
        <nav class="c-burger" :class="burgerOpen ? 'open' : ''">

          <div class="c-burger-menu">
            <ul>
            

              <?php
                if ( has_nav_menu( 'header-menu' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'header-menu',
                        'container' => false, // Remove the container wrapper
                        'items_wrap' => '%3$s', // Only print <a> elements, without <ul> or <li>
                        'link_before' => '', // Before each link
                        'link_after' => '', // After each link
                        'before' => '', // Before each <a> tag
                        'after' => '', // After each <a> tag
                        'fallback_cb' => false // Disable fallback menu
                    ) );
                }
              ?>

              <li class="c-search" x-data="{ searchOpen: false }">
                <div class="c-search-icon">
                  <img @click="searchOpen = true" src="<?php echo get_template_directory_uri(); ?>/assets/img/search.svg" width="24" height="24" />
                </div>
                <div class="c-search-form" x-show="searchOpen">
                  <?php get_search_form(); ?>
                </div>
              </li>

              <li class="c-minicart <?php echo ($cart_count > 0 ? '' : 'c-minicart--empty' ) ?>">
                <div class="c-minicart-icon">
                  <?php if ($cart_count > 0) : ?>
                    <a href="<?php echo wc_get_cart_url(); ?>">
                      <div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cart.svg" width="24" height="24" />
                        <span class="c-minicart-count"><?php echo $cart_count ?></span>
                      </div>
                    </a>
                  <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/cart.svg" width="24" height="24" />
                  <?php endif; ?>
                </div>
                <div class="c-minicart-cart">
                  <h2><a class="u-font2 u-left u-snug-h" href="/cart" >Your order</a></h2>
                <?php woocommerce_mini_cart(); ?>
              </li>

              <li>
                <a href="/contact/" class="c-button c-button--burger">Get in touch</a>
              </li>


            </ul>
          </div>

          <div class="c-burger-icon" @click="burgerOpen = !burgerOpen">
            <div></div>
            <div></div>
            <div></div>
          </div>

        </nav>
      </header>
    </section>
  </div>

