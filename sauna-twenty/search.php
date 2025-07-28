<?php get_header(); ?>

<div class="c-row">
    <section>
        <div class="c-search">
            <div class="c-search-results">

                <div class="c-search-form u-gap-t">
                    <?php get_search_form(); ?>
                </div>

                <h1>Search results</h1>
                <?php if ( have_posts() ) : ?>
                    
                    <?php while ( have_posts() ) : the_post(); ?>
                        <div class="u-pad-v u-rule-b">
                            <a href="<?php the_permalink(); ?>" class="u-color-default u-nodecorate">
                                <h3 class="u-font1 u-but u-color-default"><?php the_title(); ?></h3>
                                <div class="u-color-default u-clip"><?php the_excerpt(); ?></div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                  
                    <?php the_posts_navigation(); ?>
                <?php else : ?>
                    <p>No results found for your search query.</p>
                <?php endif; ?>
            </div> 
        </div> 
    </section>
</div>
<br/>
<?php get_footer(); ?>