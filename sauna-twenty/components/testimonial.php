<blockquote class="c-testimonial swiper-slide">
  <div class="c-testimonial-stars"></div>
  <div class="u-measure u-center u-centre">“<?php echo ($testimonial["testimonial"] ?: '') ?>”</div>
  <cite class="u-measure u-center u-centre">
    <?php 
      echo ($testimonial["testimonial_citation"] ?: ''); 
      echo ($testimonial["testimonial_organisation"] ? ', ' . $testimonial["testimonial_organisation"] : '');
    ?>
  </cite>
</blockquote>
