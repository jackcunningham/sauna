<!-- <pre><php var_dump($range); ></pre> -->

<div class="c-range swiper-slide">

  <?php if ($range["range_link"]): ?>
  <a href="<?php echo $range["range_link"] ?>" />
  <?php endif; ?>

  <div class="c-range-image">
    <?php if ($range["range_image"]): ?>
    <img src="<?php echo $range["range_image"] ?>" />
    <?php endif; ?>
  </div>

  <div class="c-range-content">

    <?php if ($range["range_name"]): ?>
      <h2 class="u-font1 u-but-b">
        <?php echo $range["range_name"] ?>
      </h2>
    <?php endif; ?>

    <?php if ($range["range_summary"]): ?>
      <p class="u-but-v">
        <?php echo $range["range_summary"] ?>
      </p>
    <?php endif; ?>

    <?php if ($range["range_price"]): ?>
      <p>
        <strong><?php echo $range["range_price"] ?></strong>
      </p>
    <?php endif; ?>

    <div class="c-button c-button--keyline c-button--configure">
    Configure
    </div>

  </div>

  <?php if ($range["range_link"]): ?>
  </a>
  <?php endif; ?>

  <a href="/contact/" class="c-button c-button--keyline u-nudge-h c-button--enquire">
    Enquire 
  </a>


</div>

