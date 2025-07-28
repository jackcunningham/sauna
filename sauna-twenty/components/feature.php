

<div class="u-interval-b <?php 
  echo $component["feature_background"] === 'White'
    ? 'u-bg-white'
    : ($component["feature_background"] === 'Glow'
      ? 'u-bg-glow'
      : '');
  echo ' ';
  echo ($component["feature_alternative_layout"]
    ? 'c-feature--alt'
    : ''); ?> c-row c-feature-outer">
  <section>

    <div class="c-feature-wrapper">
      <div class="c-feature">

        <?php if ($component["feature_image"]): ?>  
          <div class="c-feature-image">
              <?php if ($component["feature_link_one"] && $component["feature_link_one"]["url"]): ?>
              <a href="<?php echo $component["feature_link_one"]["url"]; ?>" />
              <?php endif; ?>
                <img src="<?php echo $component["feature_image"] ?>" />
              <?php if ($component["feature_link_one"] && $component["feature_link_one"]["url"]): ?>
              </a>
              <?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="c-feature-content">
          <div class="c-feature-layout">

            <div>

              <?php if ($component["feature_prehead"]): ?>
                <h2 class="u-prehead">
                  <?php echo $component["feature_prehead"] ?>
                </h2>
              <?php endif; ?>

              <?php if ($component["feature_headline"]): ?>
                <h2 class="u-headline u-font3">
                  <?php echo $component["feature_headline"] ?>
                </h2>
              <?php endif; ?>
              
            </div>
            <div>

              <?php if ($component["feature_content"]): ?>
                <p class="u-measure">
                  <?php echo $component["feature_content"] ?>
                </p>
              <?php endif; ?>

              <div>
                <?php if ($component["feature_link_one"]): ?>
                  <a 
                    class="c-button"
                    href="<?php echo ($component["feature_link_one"]["url"] ?: '/') ?>" />
                    <?php echo ($component["feature_link_one"]["title"] ?: 'no label') ?>
                  </a>
                <?php endif; ?>

                <?php if ($component["feature_link_two"]): ?>
                  <a 
                    class="c-button"
                    href="<?php echo ($component["feature_link_two"]["url"] ?: '/') ?>" />
                    <?php echo ($component["feature_link_two"]["title"] ?: 'no label') ?>
                  </a>
                <?php endif; ?>

                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>

  </section>
</div>

