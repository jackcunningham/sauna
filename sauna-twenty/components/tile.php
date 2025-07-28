<div class="c-tile">

  <?php if ($tile["tile_image"]): ?>
    <div class="c-tile-image">
      <img src="<?php echo $tile["tile_image"] ?>" />
    </div>
  <?php endif; ?>

  <?php echo $tile["tile_icon"] && !empty($tile["tile_icon"] && $tile["tile_icon"] !== 'no-icon') ? '<div class="c-tile-icon icon-' . $tile["tile_icon"] . '"></div>' : ''; ?>

  <div class="c-tile-content">

    <?php if ($tile["tile_headline"]): ?>
      <h3>
        <?php echo $tile["tile_headline"] ?>
      </h3>
    <?php endif; ?>

    <?php if ($tile["tile_summary"]): ?>
      <p>
        <?php echo $tile["tile_summary"] ?>
      </p>
    <?php endif; ?>

    <?php if ($tile["tile_link"]): ?>
      <a class="c-button" href="<?php echo ($tile["tile_link"]["url"] ?: '/') ?>" />
        <?php echo ($tile["tile_link"]["title"] ?: 'Read more') ?>
      </a>
    <?php endif; ?>
  </div>

</div>

