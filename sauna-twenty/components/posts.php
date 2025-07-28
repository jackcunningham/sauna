
<?php
$category = get_category($component["posts_category"]);

$posts = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => -1,
    'category_name' => $category->name
));

?>

<div class="c-row u-bg-glow">
  <section>

    <div class="u-center">
      <?php echo $component["posts_prehead"] || $component["posts_headline"] ? '<br/>' : ''; ?>
      <?php echo $component["posts_prehead"] && !empty($component["posts_prehead"]) ? '<h2 class="u-font1 u-pad-t">' . $component["posts_prehead"] . '</h2>' : ''; ?>
      <?php echo $component["posts_headline"] && !empty($component["posts_headline"]) ? '<h2 class="u-font3 u-nudge-t">' . $component["posts_headline"] . '</h2>' : ''; ?>
      <?php echo $component["posts_summary"] && !empty($component["posts_summary"]) ? '<p>' . $component["posts_summary"] . '</p>' : ''; ?>
    </div>

    <?php if (have_posts()) : ?>
    <div class="c-posts">
        <?php foreach ($posts->posts as $post) : setup_postdata($post); ?>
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
        <?php endforeach; ?>
        
    </div>

    <?php else : ?>
        <p>No posts found.</p>
    <?php endif; ?>
    

  </section>
  <br/>
</div>