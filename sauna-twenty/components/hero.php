
<div class="c-hero">

  <?php if ($component["hero_image"]): ?>
  <img 
    class="c-hero-image"
    src="<?php echo $component["hero_image"] ?>" />
  <?php endif; ?>

  <div class="c-hero-content">
    <div class="c-row c-row--fill">
      <section>


  

          <br/></br>

          <?php if ($component["hero_headline"]): ?>
            <<?php echo ($component["hero_h1"]? 'h1' : 'h2') ?> class="u-headline u-line4 u-nudge-v u-measure-s">
              <?php echo $component["hero_headline"] ?>
            <?php echo ($component["hero_h1"]? '</h1>' : '</h2>') ?>
          <?php endif; ?>

          <?php if ($component["hero_content"]): ?>
            <div class="u-measure">
              <?php echo $component["hero_content"] ?>
            </div>
          <?php endif; ?>

          <?php if ($component["hero_link_one"]): ?>
            <a 
              class="c-button u-nudge-v u-nudge-r"
              href="<?php echo ($component["hero_link_one"]["url"] ?: '/') ?>" />
              <?php echo ($component["hero_link_one"]["title"] ?: 'no label') ?>
            </a>
          <?php endif; ?>

          <?php if ($component["hero_link_two"]): ?>
            <a 
              class="c-button u-nudge-v"
              href="<?php echo ($component["hero_link_two"]["url"] ?: '/') ?>" />
              <?php echo ($component["hero_link_two"]["title"] ?: 'no label') ?>
            </a>
          <?php endif; ?>

          </br></br>
      </section>
    </div>
  </div>

</div>

  