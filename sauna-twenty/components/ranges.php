<div>
  <section>
    <div class="c-ranges <?php echo ($component["ranges_background"] ? 'u-bg-glow u-pad-v u-but-t' : ''); echo ' c-ranges--' . ($component["ranges_call_to_action"] ? strtolower($component["ranges_call_to_action"]) : 'default' ); ?> ">

      <div class="c-row">
        <section>

          <?php if ($component["ranges_prehead"]): ?>
          <h2 class="u-font1"><?php echo $component["ranges_prehead"] ?></h2>
          <?php endif; ?>

          <?php if ($component["ranges_headline"]): ?>
          <h3 class="u-font4 u-nudge-v"><?php echo $component["ranges_headline"] ?></h3>
          <?php endif; ?>

          <?php if ($component["ranges_summary"]): ?>
          <p class="u-measure"><?php echo $component["ranges_summary"] ?></p>
          <?php endif; ?>
        </section>
      </div>

      <div class="c-row">
        <section>

          <!-- if more than 4 items -->
          <?php if (isset($component["ranges_listing"]) && !empty($component["ranges_listing"]) && count($component["ranges_listing"]) > 4): ?>

          <div class="swiper">
            <div class="swiper-wrapper">
              <?php
              foreach ($component["ranges_listing"] as $range) {
                include get_parent_theme_file_path( 'components/range.php' );
              }
              ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>
        </section>
      </div>

      <?php else : ?>

      <div class="c-row">
        <section>
          <div class="c-ranges-4up">
            <?php
              foreach ($component["ranges_listing"] as $range) {
                include get_parent_theme_file_path( 'components/range.php' );
              }
            ?>
          </div>
        </section>
      </div>
        
      <?php endif; ?>


    </div>
  </section>
</div>
