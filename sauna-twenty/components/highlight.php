<!-- <pre><?php /* var_dump($highlight) */ ?></pre> -->

<div class="c-highlight">

    <?php if ($highlight["highlight_title"]): ?>
      <h3 class="highlight-headline u-font3 u-pad-r" @click="openHighlight = <?php echo $key ?>"><?php echo $highlight["highlight_title"] ?></h3>
    <?php endif; ?>

    <?php if ($highlight["highlight_summary"]): ?>
      <div class="highlight-summary" :class="openHighlight === <?php echo $key ?> ? 'open' : ''">
        <?php echo $highlight["highlight_summary"] ?>
      </div>
    <?php endif; ?>

</div>

