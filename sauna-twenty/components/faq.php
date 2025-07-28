<div class="c-faq-wrapper" :class="open === <?php echo $key ?> ? 'open' : ''">
  <dt @click="open = ( open === <?php echo $key ?> ? -1 : <?php echo $key ?>)"><?php echo ($faq["faq_question"] ?: '') ?></dt>
  <dd><?php echo ($faq["faq_answer"] ?: '') ?></dd>
</div>
