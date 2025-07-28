<!-- <pre><?php /* var_dump($component) */ ?></pre> -->

<div class="c-text u-gap-v">
  <div class="c-row">
    <section>

      <?php if ($component["text_headline"]): ?>
        <<?php echo ($component["text_h1"]? 'h1' : 'h2') ?> class="u-font4 u-center u-gap-b">
          <?php echo $component["text_headline"] ?>
        <?php echo ($component["text_h1"]? '</h1>' : '</h2>') ?>
      <?php endif; ?>

      <?php if ($component["text_summary"]): ?>
        <p class="u-measure u-center">
          <?php echo $component["text_summary"] ?>
        </p>
      <?php endif; ?>

      <?php if ($component["text_editor"]): ?>
        <?php echo $component["text_editor"] ?>
      <?php endif; ?>

    </section>
  </div>
</div>
