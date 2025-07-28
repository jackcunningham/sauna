
<div class="u-bg-glow">
  <div class="c-row">
    <section>

      <div class="u-center">
      <?php echo $component["tiles_prehead"] || $component["tiles_headline"] ? '<br/>' : ''; ?>
      <?php echo $component["tiles_prehead"] && !empty($component["tiles_prehead"]) ? '<h2 class="u-font1 u-pad-t">' . $component["tiles_prehead"] . '</h2>' : ''; ?>
      <?php echo $component["tiles_headline"] && !empty($component["tiles_headline"]) ? '<h2 class="u-font3 u-nudge-t">' . $component["tiles_headline"] . '</h2>' : ''; ?>
      <?php echo $component["tiles_summary"] && !empty($component["tiles_summary"]) ? '<p>' . $component["tiles_summary"] . '</p>' : ''; ?>
      </div>
      <div class="c-tiles">
        <?php
        foreach ($component["tiles_listing"] as $tile) {
          include get_parent_theme_file_path( 'components/tile.php' );
        }
        ?>
      </div>
    </section>
  </div>
</div>

