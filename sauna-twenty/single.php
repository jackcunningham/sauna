<?php get_header(); ?>

<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="main">

      <?php if (has_post_thumbnail()) : ?>
      <div class="c-row c-row--fill">
        <section>
          <header class="c-post-header">
            <?php the_post_thumbnail('full'); ?>
          </header>
        </section>
      </div>
      <?php endif; ?>


      <div class="c-row">
        <section>

          <div class="c-cells c-cells--ls">

            <div class=" u-but-h">
              <span class="c-tag"><?php the_category(', '); ?></span>
              <h1 class="u-font4 u-nudge-t" ><?php the_title(); ?></h1>
              <div class="entry-meta">
                  <span class="posted-on"><?php echo get_the_date(); ?></span>
                  <span class="byline"> by <?php the_author(); ?></span>
              </div>

              <div class="entry-content">
                  <?php the_content(); ?>
                  <br/><br/>
              </div>

              <!-- <footer class="entry-footer">
                  <div class="entry-categories">
                      <?php _e('Categories:', 'your-theme-textdomain'); ?> <?php the_category(', '); ?>
                  </div>
                  <div class="entry-tags">
                      <?php the_tags(__('Tags:', 'your-theme-textdomain') . ' ', ', '); ?>
                  </div>
              </footer> -->
        
            
              </div>
            </div>

        </section>
      </div>


    </article>
  <?php endwhile; ?>
<?php else : ?>
  <p><?php _e('No posts found.', 'your-theme-textdomain'); ?></p>
<?php endif; ?>



<style>

.c-hero-image {
  aspect-ratio: 16 / 9;
  overflow: hidden;
}

</style>


<!--php get_sidebar(); -->
<?php get_footer(); ?>