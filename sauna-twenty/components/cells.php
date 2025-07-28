
<div class="c-row">
  <section>
    <div class="c-cells">
      <?php
        foreach ($component["cells_cell"] as $cell) {
          include get_parent_theme_file_path( 'components/cell.php' );
        }
      ?>
    </div>
  </section>
</div>

