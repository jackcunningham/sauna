

<div class="c-row">
  <section>
    <div class="c-header">

      <div class="c-header-content">

        <?php if ($component["header_headline"]): ?>
          <h1 class="u-font3 u-line3 u-nudge-v">
            <?php echo $component["header_headline"] ?>
          </h1>
        <?php endif; ?>

        <?php if ($component["header_content"]): ?>
          <div>
            <?php echo $component["header_content"] ?>
        </div>
        <?php endif; ?>

        <?php if ($component["header_call_to_action"]): ?>
          <p class="c-header-cta">
            <?php echo $component["header_call_to_action"] ?>
          </p>
        <?php endif; ?>

        <?php if ($component["header_link"]): ?>
          <a 
            class="c-button u-nudge-v"
            href="<?php echo ($component["header_link"]["url"] ?: '/') ?>" />
            <?php echo ($component["header_link"]["title"] ?: 'no label') ?>
          </a>
        <?php endif; ?>


      </div>

      <?php if ($component["header_image"]): ?>
        <img 
          class="c-header-image"
          src="<?php echo $component["header_image"] ?>" />
      <?php endif; ?>

    </div>
  </section>
</div>
