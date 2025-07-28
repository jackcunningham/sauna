<?php 

defined( 'ABSPATH' ) || exit;

get_header( 'shop' ); 

if ( function_exists('get_field') ) {
  $default_description = get_field('default_description');
  $custom_tabs = get_field('custom_tabs');

}

?>

<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <div id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="main">

      <div class="c-row">
        <section>
          <p class="c-breadcrumb u-gap-t">
          <!--php
            $product_category = get_the_terms( get_the_ID(), 'product_cat' );
            if ( $product_category && ! is_wp_error( $product_category ) ) {
              $first_category = reset( $product_category );
              echo '<a href="' . esc_url( get_term_link( $first_category ) ) . '">' . $first_category->name . '</a>';
            }
          -->
          <a href="/">Home</a> / 
          <?php
            $product_category = get_the_terms( get_the_ID(), 'product_cat' );
            if ( $product_category && ! is_wp_error( $product_category ) ) {
              $first_category = reset( $product_category );
              echo $first_category->name . ' / ';
            }
          ?>
          <?php the_title(); ?>
          </p>

        </section>
      </div>

      <div class="c-row">
        <section>
          
          <div>
          <?php
          do_action( 'woocommerce_before_single_product_summary' );
          ?>
          </div>

          <div class="c-productpage">
            <div class="c-productpage-main">
              <h1 class="u-nudge-t">
                <?php woocommerce_template_single_title(); ?>
              </h1>
              <?php woocommerce_template_single_excerpt(); ?>
                            
              <div class="c-tabs" x-data="{ open: -2 }">
                <?php if ( isset($default_description) && !empty($default_description)) : ?>
                <h2 @click="open = -1" :class="{'c-tab-initial': open === -2, 'c-tab-active': open === -1 }">
                  Description
                </h2>
                <?php endif; ?>

                <?php if ( $custom_tabs ) : ?>
                  <?php foreach ($custom_tabs as $key=>$tab) : ?>
                    <h2 :class="open === <?php echo $key ?> ? 'c-tab-active' : ''" @click="open = <?php echo $key ?>"><?php echo $tab['tab_label'] ?? ''; ?></h2>                
                  <?php endforeach; ?>
                <?php endif; ?>

                <div :class="{'c-tab-initial': open === -2, 'c-tab-active': open === -1 }">
                  <?php echo $default_description ?? ''; ?>
                </div>
                <?php if ( $custom_tabs ) : ?>
                  <?php foreach ($custom_tabs as $key=>$tab) : ?>
                    <div :class="open === <?php echo $key ?> ? 'c-tab-active' : ''">
                      <?php echo $tab['tab_content']; ?>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>

            </div>
            <div class="c-productpage-config">
              
              <p class="u-bold u-font2"><?php /* From */ woocommerce_template_single_price(); ?></p>
              <?php woocommerce_template_single_add_to_cart(); ?>
              <div class="c-productpage-attributes">
                <php get_template_part( 'woocommerce/single-product/product-attributes' ); >
              </div>
              <php get_template_part( 'woocommerce/single-product/add-to-cart/simple' ); >
              <br/>
            </div>

          </div>

        </section>
      </div>

      <div class="c-row u-bg-glow u-interval-v">
        <section>
          
          <div class="c-productlist">
            <br/>
            <?php woocommerce_output_related_products(); ?>
          </div>
        </section>
      </div>
     
    </div>
  <?php endwhile; ?>
<?php endif; ?>

<div class="c-row u-interval-v">
  <section>
    <?php include get_parent_theme_file_path('components/faqs.php'); ?>
  </section>
</div>

<div class="c-row u-interval-v u-bg-glow">
  <section>
    <?php include get_parent_theme_file_path('components/testimonials.php'); ?>        
  </section>
</div>

<div class="c-row u-interval-v" id="enquire-form">
  <section>
    <?php include get_parent_theme_file_path('components/form.php' ); ?>
  </section>
</div>

<?php get_footer(); ?>
