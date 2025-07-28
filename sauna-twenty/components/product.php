<!-- <pre><php var_dump($product) ></pre> -->



<div class="c-product swiper-slide">

  <div class="c-product-image">
    <a href="<?php the_permalink(); ?>">
      <?php the_post_thumbnail(); ?>
    </a>
  </div>

  <div class="c-product-content">
    <a href="<?php the_permalink(); ?>">

        <h2 class="u-font1 u-gap-v u-but-b">
        <?php the_title(); ?>
        </h2>

        <?php if ( $product->is_type( 'simple' ) ) : ?>
          <p class="u-but-t u-nudge-b"><?php echo $product->get_price_html(); ?></p>
        <?php endif; ?>

        <?php if ( !$product->is_type( 'simple' ) ) : ?>
          <div class="u-nudge-t c-button c-button--keyline">Configure</div>
        <?php elseif ( $product->is_type( 'simple' ) && !$product->is_in_stock() ) : ?>
          <div class="u-nudge-t c-button c-button--keyline">Enquire</div>
        <?php endif; ?>

    </a>
    <?php if ( $product->is_type( 'simple' ) && $product->is_in_stock() ) : ?>
      <?php woocommerce_template_loop_add_to_cart(); ?> 
    <?php endif; ?>
      
  </div>

</div>

