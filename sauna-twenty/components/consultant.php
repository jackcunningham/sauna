


<div class="c-consultant">

  <div class="c-consultant-image">
    <img src="<?php echo get_field('consultant_image') ?>" alt="<?php the_title(); ?>" />
  </div>

  <div class="c-consultant-content">

    <h1 class="u-font3"><?php the_title(); ?></h1>

    <?php if (get_field('job_title')): ?>
      <p class="u-font1">
        <strong>
          <?php echo get_field('job_title') ?>
        </strong>
      </p>
    <?php endif; ?>

    <?php if (the_field('consultant_bio')): ?>
      <div>
        <?php echo the_field('consultant_bio') ?>
      </div>
    <?php endif; ?>

  </div>

</div>

