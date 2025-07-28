
<div class="c-template">

  <?php if ($component["template_image"]): ?>
    <img 
      class="c-template-image"
      src="<?php echo $component["template_image"] ?>" />
  <?php endif; ?>

  <?php if ($component["template_title"]): ?>
    <h2 class="u-caps">
      <?php echo $component["template_title"] ?>
    </h2>
  <?php endif; ?>

</div>



<style lang="css">

.c-template {
  background-color: grey;
}

</style>