<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title('|', true, 'right'); ?></title>
  <?php wp_head(); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"></head>
<body <?php body_class(); ?> x-data="{ burgerOpen: false,  }">

<?php 
if ( class_exists( 'WooCommerce' ) ) {
  $cart_count = (WC()->cart->get_cart_contents_count() ?: 0 );
}
?>



<div>

  <div class="c-row">
    <section>
      <header class="c-navigation">

        <a href="/" class="c-navigation-brand">
          <img src="<?php echo get_template_directory_uri(); ?>/images/sauna-people.jpg" alt="Sauna People" />
        </a>
      
        <div class="u-center">
          <?php the_title( '<h1 class="u-font4 u-nudge-v">', '</h1>' ); ?>
        </div>

        <div></div>

  
      </header>
    </section>
  </div>


<style>
  .c-navigation {
    display: grid;
    grid-template-columns: 6rem 1fr 6rem;
    @media (min-width: 768px) {
      grid-template-columns: 9rem 1fr 9rem;
      gap: 2rem;
    }
  }
  .c-navigation-brand {
    display: block;
    text-align: center;
  } 

  
</style>
  

