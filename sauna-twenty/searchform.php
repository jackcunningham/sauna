<form role="search" method="get" id="searchform" class="searchform" action="<?php echo home_url( '/search' ); ?>">
    <input type="text" placeholder="Search sauna and steam" value="<?php echo get_search_query(); ?>" name="s" id="s" />
    <input type="submit" id="searchsubmit" value="<?php echo esc_attr__('Search'); ?>" />
    <div @click="searchOpen = false" class="c-search-close">+</div>
</form>