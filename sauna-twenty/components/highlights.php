<!-- <pre><?php /* var_dump($component) */ ?></pre> -->

<div class="c-row">
  <section>
    <div class="c-highlights" x-data="{ openHighlight: 0 }">
      <?php
      foreach ($component["highlights"] as $key=>$highlight) {
        include get_parent_theme_file_path( 'components/highlight.php' );
      }
      ?>
    </div>
  </section>
</div>

