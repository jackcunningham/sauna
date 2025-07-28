<?php get_header(); ?>

<?php
$blog_page = get_page_by_path('blog');

if ($blog_page) {
    $acf_fields = get_fields($blog_page->ID);
    if ($acf_fields) {
        $componentsArray = $acf_fields['components'];
    }
}

if (isset($componentsArray)) {
    include get_parent_theme_file_path('components/components.php');
}
?>

<div class="c-row">
  <main class="site-main" role="main">

      <?php if (have_posts()) : ?>
        <div class="c-posts">
          <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" class="c-post">

              <a href="<?php the_permalink(); ?>" class="c-post-image">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('full'); ?>
                <?php endif; ?>
              </a>

              <div class="c-post-content">

                <span class="c-tag">
                  <?php
                  $categories = get_the_category();
                  if (!empty($categories)) {
                    echo esc_html($categories[0]->name);
                  }
                  ?>
                </span>
                
                <h2 class="u-font2 u-sans u-weight-n u-nudge-v"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="c-post-excerpt"><?php the_excerpt();?></div>
                <a href="<?php the_permalink(); ?>" class="u-bold u-color-default">Read more</a>
              </div>
                
            </article>
          <?php endwhile; ?>
        </div>

        <div class="pagination">
          <?php the_posts_pagination(); ?>
        </div>
      <?php else : ?>
          <p><?php _e('No posts found.', 'your-theme-textdomain'); ?></p>
      <?php endif; ?>

  </main>
</div>

<div class="c-row u-bg-dark u-pad-v">
  <section>
    <div class="u-centre">
      <div class="c-form c-form--newsletter u-color-white">
        <h2 class="u-font3 u-center">Subscribe to our Living Well newsletter update</h2>
        <p class="u-center">Stay updated with sauna wellness research, hints, tips and news</p>
        <?php echo do_shortcode('[gravityform id="3" title="true"]'); ?>
      </div>
      <p class="u-font-1 u-center u-color-white">By clicking Sign Up, you agree to our Terms and Conditions</p>
      <br/>
    </div>
  </section>
</div>

<?php get_footer(); ?>