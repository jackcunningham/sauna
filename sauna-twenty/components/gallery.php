<!-- <pre><php var_dump($component) ></pre> -->

<div class="c-row">
  <section class="u-center">

    <?php if ($component["gallery_headline"]): ?>
    <h2 class="u-font4"><?php echo $component["gallery_headline"] ?></h2>
    <?php endif; ?>

    <?php if ($component["gallery_summary"]): ?>
    <p><?php echo $component["gallery_summary"] ?><br/><br/></p>
    <?php endif; ?>

    

    <div class="c-gallery">
      <?php
      foreach ($component["gallery_images"] as $image) {
        echo '<img src="' . $image . '" />';
      }
      ?>
    </div>
  </section>
</div>
