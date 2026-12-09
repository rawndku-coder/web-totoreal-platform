<?php
/** Site footer (full footer on home/tutorials, slim footer on lessons & guides) */
$slim = is_page( 'lesson' ) || pt_is_guide();
$home = is_front_page();
$pt_menu_locations = get_nav_menu_locations();
$pt_footer_menu_id = isset( $pt_menu_locations['pt_footer_menu'] ) ? absint( $pt_menu_locations['pt_footer_menu'] ) : 0;
$pt_footer_menu_items = $pt_footer_menu_id ? wp_get_nav_menu_items( $pt_footer_menu_id ) : array();
$pt_has_footer_menu = is_array( $pt_footer_menu_items ) && ! empty( $pt_footer_menu_items );
?>
<?php if ( $slim ) : ?>
<?php if ( is_active_sidebar( 'pt-footer-widgets' ) ) : ?>
<aside class="container footer-widget-area" aria-label="<?php esc_attr_e( 'Footer widgets', 'programming-tutorials' ); ?>">
  <?php dynamic_sidebar( 'pt-footer-widgets' ); ?>
</aside>
<?php endif; ?>
<footer class="lesson-footer"><div class="container"><a href="<?php echo esc_url( pt_url( '' ) ); ?>"><?php bloginfo( 'name' ); ?></a><span>Keep learning. Keep building.</span><?php if ( $pt_has_footer_menu ) : ?><nav class="lesson-footer-nav" aria-label="<?php esc_attr_e( 'Footer Menu', 'programming-tutorials' ); ?>" data-native-menu="footer"><?php wp_nav_menu( array( 'menu' => $pt_footer_menu_id, 'container' => false, 'menu_class' => 'lesson-footer-menu', 'depth' => 0, 'fallback_cb' => false ) ); ?></nav><?php endif; ?></div></footer>
<?php else : ?>
<footer class="site-footer">
  <div class="container foot-grid" data-home-layout="footer-columns">
    <div data-home-item="brand" data-home-layout="footer-brand"><a href="<?php echo esc_url( pt_url( '' ) ); ?>" class="logo" data-home-item="logo" aria-label="<?php esc_attr_e( 'Programming Tutorials home', 'programming-tutorials' ); ?>"><svg class="logo-mark" viewBox="0 0 64 64" aria-hidden="true"><path class="mark-badge" d="M32 3 57 17.5v29L32 61 7 46.5v-29L32 3Z"/><path class="mark-morph-target" opacity="0" pointer-events="none" d="M32 4C47.46 4 60 16.54 60 32S47.46 60 32 60 4 47.46 4 32 16.54 4 32 4Z"/><path class="mark-inner" d="M32 9 52 20.5v23L32 55 12 43.5v-23L32 9Z"/><path class="mark-code" d="m24 22-9.5 10L24 42m16-20 9.5 10L40 42"/><path class="mark-slash" d="m35.5 20-7 24"/><circle class="mark-spark" cx="47" cy="14" r="1.6"/>    </svg>    <span>Programming<br><b>Tutorials</b></span></a><p class="muted" data-home-item="tagline">Learn Today. Lead Tomorrow.</p></div>
    <div data-home-item="quicklinks"><h4>Quick Links</h4><ul data-home-layout="footer-quick-links"<?php echo $pt_has_footer_menu ? ' data-native-menu="footer"' : ''; ?>>
      <?php if ( $pt_has_footer_menu ) : ?>
        <?php wp_nav_menu( array( 'menu' => $pt_footer_menu_id, 'container' => false, 'items_wrap' => '%3$s', 'depth' => 0, 'fallback_cb' => false ) ); ?>
      <?php else : ?>
      <li data-home-item="home"><a href="<?php echo esc_url( pt_url( '' ) ); ?>"><i class="fa-solid fa-house"></i> Home</a></li>
      <li data-home-item="courses"><a href="<?php echo esc_url( pt_url( '' ) ); ?>#languages"><i class="fa-solid fa-book-open"></i> Courses</a></li>
      <li data-home-item="tutorials"><a href="<?php echo esc_url( pt_url( 'tutorials' ) ); ?>"><i class="fa-solid fa-play"></i> Tutorials</a></li>
      <li data-home-item="advanced"><a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>"><i class="fa-solid fa-crown" aria-hidden="true"></i> Advanced Courses</a></li>
      <li data-home-item="team"><a href="<?php echo esc_url( pt_url( '' ) ); ?>#team"><i class="fa-solid fa-user-group"></i> Our Team</a></li>
      <?php foreach ( pt_get_home_custom_pages() as $pt_custom_page ) : ?>
        <li data-home-item="<?php echo esc_attr( 'custom-page-' . $pt_custom_page['id'] ); ?>"><a href="<?php echo esc_url( pt_get_home_custom_page_url( $pt_custom_page ) ); ?>"><?php echo esc_html( $pt_custom_page['title'] ); ?></a></li>
      <?php endforeach; ?>
      <?php endif; ?>
    </ul></div>
    <div data-home-item="resources"><h4>Resources</h4><ul data-home-layout="footer-resources">
      <li data-home-item="faqs"><a href="<?php echo esc_url( pt_url( 'faqs' ) ); ?>"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> FAQs</a></li>
      <li data-home-item="contact"><a href="<?php echo esc_url( pt_url( 'contact-us' ) ); ?>"><i class="fa-solid fa-headset" aria-hidden="true"></i> Contact Us</a></li>
      <li data-home-item="privacy"><a href="<?php echo esc_url( pt_url( 'privacy-policy' ) ); ?>"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Privacy Policy</a></li>
      <li data-home-item="terms"><a href="<?php echo esc_url( pt_url( 'terms-of-service' ) ); ?>"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Terms of Service</a></li>
    </ul></div>
    <?php if ( $home ) : ?>
    <div class="community" data-home-item="community" data-home-layout="footer-community"><i data-home-item="icon" class="fa-solid fa-graduation-cap"></i><p data-home-item="message">Together,<br>Let's Build a Better<br>Programming Community! <i class="fa-solid fa-heart"></i></p></div>
    <?php else : ?>
    <div class="community" data-home-item="community" data-home-layout="footer-community"><i data-home-item="icon" class="fa-solid fa-graduation-cap"></i><p data-home-item="message">Together,<br>Let's Build a Better<br>Programming Community!</p></div>
    <?php endif; ?>
  </div>
  <?php if ( is_active_sidebar( 'pt-footer-widgets' ) ) : ?>
  <aside class="container footer-widget-area" aria-label="<?php esc_attr_e( 'Footer widgets', 'programming-tutorials' ); ?>">
    <?php dynamic_sidebar( 'pt-footer-widgets' ); ?>
  </aside>
  <?php endif; ?>
  <div class="container copy" data-home-layout="footer-bottom"><span data-home-item="copyright">&copy; <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <b><?php bloginfo( 'name' ); ?></b>. All Rights Reserved.</span><span data-home-item="designed">Designed with <i class="fa-solid fa-heart"></i> by Our Team</span></div>
</footer>
<?php endif; ?>

<?php if ( $home ) : ?>
<button class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-chevron-up"></i></button>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
