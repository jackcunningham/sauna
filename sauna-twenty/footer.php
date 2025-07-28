  <div class="c-row u-bg-glow3">
    <section>
      <footer class="c-footer u-pad-v">

        <div class="c-footer-brand">
          <img class="c-footer-logo" src="<?php echo get_template_directory_uri(); ?>/images/sauna-people.jpg" alt="Sauna People" />

          <p>
            Stay up to date on the latest heat therapy research, product updates and special offers.
          </p>
          
          <div class="c-form c-form--newsletter">
            <?php echo do_shortcode('[gravityform id="3" title="true"]'); ?>
          </div>

          <p>
            By subscribing, you agree to our Privacy Policy and consent to receive updates from our company.
          </p>

        </div>
        <div>
          <nav class="c-footer-navigation">
            <ul>
              <?php
                if ( has_nav_menu( 'secondary' ) ) {
                  wp_nav_menu( array(
                      'theme_location' => 'secondary',
                      'container' => false, // Remove the container wrapper
                      'items_wrap' => '%3$s', // Only print <a> elements, without <ul> or <li>
                      'link_before' => '', // Before each link
                      'link_after' => '', // After each link
                      'before' => '', // Before each <a> tag
                      'after' => '', // After each <a> tag
                      'fallback_cb' => false // Disable fallback menu
                  ));
                }
              ?>
            </ul>
          </nav>
        </div>
        <div>
          <ul class="c-footer-socials">
            <li><a href="https://www.facebook.com/sauna.co.nz"><img src="<?php echo get_template_directory_uri(); ?>/images/icon-facebook-96.png" />Facebook</a></li>
            <li><a href="https://www.instagram.com/sauna_people/"><img src="<?php echo get_template_directory_uri(); ?>/images/icon-instagram-96.png" />Instagram</a></li>
            <li><a href=""><img src="<?php echo get_template_directory_uri(); ?>/images/icon-linkedin-96.png" />LinkedIn</a></li>
            <li><a href="https://www.youtube.com/@SAWOSauna"><img src="<?php echo get_template_directory_uri(); ?>/images/icon-youtube-96.png" />YouTube</a></li>
          </ul>
        </div>

      </footer>

      <div class="c-footer-legals u-font-1">
        <div>
          <p class="u-but-t"> 
            &copy; <?php echo date('Y'); ?> Sauna People. All rights reserved.<br/>
            Made with love by <a href="https://www.twenty.co.nz">Twenty CX</a>
          </p>
        </div>
        <div>
          <ul>
            <li><a href="/privacy-policy/">Privacy policy</a></li>
          </ul>
        </div>
        <br/>
      </div>

      
    </section>
  </div>
    
</div><!-- Close page wrapper -->

<?php wp_footer(); ?>
</body>
</html>