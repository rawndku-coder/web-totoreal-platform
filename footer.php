<?php
/** Site footer (full footer on home/tutorials, slim footer on lessons & guides) */
$slim = is_page( 'lesson' ) || pt_is_guide();
$home = is_front_page();
?>
<?php if ( $slim ) : ?>
<footer class="lesson-footer"><div class="container"><a href="<?php echo esc_url( pt_url( '' ) ); ?>"><?php bloginfo( 'name' ); ?></a><span>Keep learning. Keep building.</span></div></footer>
<?php else : ?>
<footer class="site-footer">
  <div class="container foot-grid">
    <div><a href="<?php echo esc_url( pt_url( '' ) ); ?>" class="logo" aria-label="<?php esc_attr_e( 'Programming Tutorials home', 'programming-tutorials' ); ?>"><svg class="logo-mark" viewBox="0 0 64 64" aria-hidden="true"><path class="mark-badge" d="M32 3 57 17.5v29L32 61 7 46.5v-29L32 3Z"/><path class="mark-inner" d="M32 9 52 20.5v23L32 55 12 43.5v-23L32 9Z"/><path class="mark-code" d="m24 22-9.5 10L24 42m16-20 9.5 10L40 42"/><path class="mark-slash" d="m35.5 20-7 24"/><circle class="mark-spark" cx="47" cy="14" r="1.6"/></svg><span>Programming<br><b>Tutorials</b></span></a><p class="muted">Learn Today. Lead Tomorrow.</p></div>
    <div><h4>Quick Links</h4><ul>
      <li><a href="<?php echo esc_url( pt_url( '' ) ); ?>"><i class="fa-solid fa-house"></i> Home</a></li>
      <li><a href="<?php echo esc_url( pt_url( '' ) ); ?>#languages"><i class="fa-solid fa-book-open"></i> Courses</a></li>
      <li><a href="<?php echo esc_url( pt_url( 'tutorials' ) ); ?>"><i class="fa-solid fa-play"></i> Tutorials</a></li>
      <li><a href="<?php echo esc_url( pt_url( '' ) ); ?>#team"><i class="fa-solid fa-user-group"></i> Our Team</a></li>
    </ul></div>
    <?php if ( $home ) : ?>
    <div><h4>Learning Resources</h4><ul>
      <li><a href="<?php echo esc_url( pt_url( 'tutorials' ) ); ?>"><i class="fa-solid fa-play" aria-hidden="true"></i> All tutorials</a></li>
      <li><a href="<?php echo esc_url( pt_url( 'tutorials/html' ) ); ?>"><i class="fa-brands fa-html5" aria-hidden="true"></i> HTML guide</a></li>
      <li><a href="<?php echo esc_url( pt_url( 'tutorials/css' ) ); ?>"><i class="fa-brands fa-css3-alt" aria-hidden="true"></i> CSS guide</a></li>
      <li><a href="<?php echo esc_url( pt_url( 'tutorials/javascript' ) ); ?>"><i class="fa-brands fa-js" aria-hidden="true"></i> JavaScript guide</a></li>
    </ul></div>
    <div class="community"><i class="fa-solid fa-graduation-cap"></i><p>Together,<br>Let's Build a Better<br>Programming Community! <i class="fa-solid fa-heart"></i></p></div>
    <?php else : ?>
    <div><h4>Resources</h4><ul>
      <li><a href="#"><i class="fa-regular fa-file-lines"></i> FAQs</a></li>
      <li><a href="#"><i class="fa-solid fa-headset"></i> Contact Us</a></li>
      <li><a href="#"><i class="fa-solid fa-shield-halved"></i> Privacy Policy</a></li>
      <li><a href="#"><i class="fa-regular fa-file-lines"></i> Terms of Service</a></li>
    </ul></div>
    <div><h4>Follow Us</h4><div class="follow">
      <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
      <a href="#" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
      <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
      <a href="#" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
    </div></div>
    <div class="community"><i class="fa-solid fa-graduation-cap"></i><p>Together,<br>Let's Build a Better<br>Programming Community!</p></div>
    <?php endif; ?>
  </div>
  <div class="container copy"><span>&copy; <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <b><?php bloginfo( 'name' ); ?></b>. All Rights Reserved.</span><span>Designed with <i class="fa-solid fa-heart"></i> by Our Team</span></div>
</footer>
<?php endif; ?>

<?php if ( $home ) : ?>
<button class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-chevron-up"></i></button>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
