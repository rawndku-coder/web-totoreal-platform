<?php
/** Home page */
$pt_home_courses = array();
if ( is_user_logged_in() ) {
  foreach ( pt_paid_courses() as $course_slug => $course ) {
    if ( pt_user_has_paid_course_access( $course_slug ) ) {
      $pt_home_courses[ $course_slug ] = $course;
    }
  }
}
get_header();
?>
<main>
<?php
$pt_home_sections = array();
ob_start();
?>
<!-- HERO -->
<section class="hero" data-home-section="hero">
  <div class="container hero-grid" data-home-layout="hero-layout">
    <div class="hero-text" data-home-item="copy" data-home-layout="hero-copy">
      <span class="pill" data-home-item="pill"><i class="fa-solid fa-rocket" aria-hidden="true"></i> Learn &bull; Practice &bull; Build</span>
      <h1 data-home-item="title">Programming <span class="g">Tutorials</span><br>Learn Programming.<br><span class="g">Build Your Future.</span></h1>
      <p data-home-item="description">Step-by-step tutorials, practical examples, and modern courses to help you master programming languages.</p>
      <div class="cta" data-home-item="actions" data-home-layout="hero-actions">
        <a data-home-item="start" href="<?php echo esc_url( pt_url('tutorials') ); ?>" class="btn btn-solid lg"><i class="fa-solid fa-play"></i> Start Learning <i class="fa-solid fa-arrow-right"></i></a>
        <a data-home-item="explore" href="#languages" class="btn btn-ghost lg"><i class="fa-solid fa-book-open"></i> Explore Courses</a>
      </div>
    </div>
    <div class="hero-visual" data-home-item="visual" aria-hidden="true">
      <span class="float f-html"><i class="fa-brands fa-html5"></i></span>
      <span class="float f-css"><i class="fa-brands fa-css3-alt"></i></span>
      <span class="float f-js"><i class="fa-brands fa-js"></i></span>
      <span class="float f-py"><i class="fa-brands fa-python"></i></span>
      <div class="learning-scene">
        <div class="scene-orbit orbit-one"></div><div class="scene-orbit orbit-two"></div>
        <div class="scene-core"><span class="core-glow"></span><i class="fa-solid fa-code"></i><b>CREATE</b><small>your next idea</small></div>
        <div class="scene-node node-learn"><span class="node-icon"><i class="fa-solid fa-book-open"></i></span><span><b>Learn</b><small>Start with the basics</small></span><em>01</em></div>
        <div class="scene-node node-build"><span class="node-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></span><span><b>Build</b><small>Make it yours</small></span><em>02</em></div>
        <div class="scene-node node-share"><span class="node-icon"><i class="fa-solid fa-rocket"></i></span><span><b>Launch</b><small>Share what you made</small></span><em>03</em></div>
        <span class="scene-spark spark-one"></span><span class="scene-spark spark-two"></span><span class="scene-spark spark-three"></span>
      </div>
    </div>
  </div>
</section>
<?php
$pt_home_sections['hero'] = ob_get_clean();
ob_start();
?>
<!-- LANGUAGES -->
<section class="section" id="languages" data-home-section="languages">
  <div class="container" data-home-layout="language-content">
    <h2 class="title" data-home-item="title">Explore Programming Languages</h2>
    <div class="lang-grid" data-home-item="cards" data-home-layout="language-cards">
      <a data-home-item="html" href="<?php echo esc_url( pt_url('tutorials/html') ); ?>" class="lang"><i class="fa-brands fa-html5 c-html"></i><div><b>HTML</b><small>Learn HTML <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a data-home-item="css" href="<?php echo esc_url( pt_url('tutorials/css') ); ?>" class="lang"><i class="fa-brands fa-css3-alt c-css"></i><div><b>CSS</b><small>Learn CSS <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a data-home-item="javascript" href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>" class="lang"><i class="fa-brands fa-js c-js"></i><div><b>JavaScript</b><small>Learn JavaScript <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a data-home-item="python" href="<?php echo esc_url( pt_url('tutorials/python') ); ?>" class="lang"><i class="fa-brands fa-python c-py"></i><div><b>Python</b><small>Learn Python <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a data-home-item="php" href="<?php echo esc_url( pt_url('tutorials/php') ); ?>" class="lang"><i class="fa-brands fa-php c-php"></i><div><b>PHP</b><small>Learn PHP <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a data-home-item="mysql" href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>" class="lang"><i class="fa-solid fa-database c-sql"></i><div><b>MySQL</b><small>Learn MySQL <i class="fa-solid fa-arrow-right"></i></small></div></a>
    </div>
  </div>
</section>
<?php
$pt_home_sections['languages'] = ob_get_clean();
ob_start();
?>
<!-- TUTORIALS -->
<section class="section" id="tutorials" data-home-section="tutorials">
  <div class="container" data-home-layout="tutorial-content">
    <h2 class="title" data-home-item="title">Popular Tutorials</h2>
    <div class="card-grid" id="tutorialGrid" data-home-item="cards" data-home-layout="tutorial-cards">
      <article class="card" data-home-item="html" data-title="Introduction to HTML">
        <div class="thumb t-html"><i class="fa-solid fa-code"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>Introduction to HTML</h3><p>Learn the basics of HTML and create your first webpage.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 10 min</span><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>#basics" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-home-item="css" data-title="CSS Flexbox Guide">
        <div class="thumb t-css"><i class="fa-brands fa-css3-alt"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>CSS Flexbox Guide</h3><p>Master Flexbox for modern responsive layouts.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 15 min</span><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>#layout" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-home-item="javascript" data-title="JavaScript DOM">
        <div class="thumb t-js"><i class="fa-brands fa-js"></i><span class="badge gold">Intermediate</span></div>
        <div class="card-body"><h3>JavaScript DOM</h3><p>Manipulate the HTML using JavaScript.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 20 min</span><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>#dom-events" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-home-item="python" data-title="Python Basics">
        <div class="thumb t-py"><i class="fa-brands fa-python"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>Python Basics</h3><p>Start coding with Python from scratch.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 12 min</span><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>#basics" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
    </div>
    <p class="no-result" id="noResult" data-home-item="empty" hidden>No tutorials match your search. Try another keyword.</p>
  </div>
</section>
<?php
$pt_home_sections['tutorials'] = ob_get_clean();
ob_start();
?>
<!-- ADVANCED COURSES -->
<section class="section" data-home-section="courses">
  <div class="container" data-home-layout="courses-content">
    <?php if ( $pt_home_courses ) : ?>
      <h2 class="title" data-home-item="title">Your Advanced Courses</h2>
      <div class="premium-course-grid" data-home-item="cards" data-home-layout="premium-course-cards">
        <?php foreach ( $pt_home_courses as $course_slug => $course ) : ?>
          <article class="premium-course-card" data-home-item="<?php echo esc_attr( 'course-' . $course_slug ); ?>">
            <span class="premium-course-icon"><i class="<?php echo esc_attr( $course['icon'] ); ?>" aria-hidden="true"></i></span>
            <h2><?php echo esc_html( $course['title'] ); ?></h2>
            <p><?php echo esc_html( $course['description'] ); ?></p>
            <div class="premium-course-footer">
              <span class="premium-price">Access active</span>
              <a class="btn btn-solid xs" href="<?php echo esc_url( pt_url( 'advanced-courses/' . $course_slug ) ); ?>">
                Open course <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="premium-callout" data-home-item="callout" data-home-layout="course-callout">
        <div data-home-item="intro">
          <p class="premium-kicker"><i class="fa-solid fa-crown" aria-hidden="true"></i> Premium learning</p>
          <h2>Ready to go advanced?</h2>
          <p>Build deeper skills with focused courses in HTML, CSS, JavaScript, Python, PHP, MySQL, Git &amp; GitHub, and React.</p>
        </div>
        <div class="premium-callout-offers" data-home-item="offers">
          <span><b>$9</b> per course, lifetime access</span>
          <span><b>$19.99</b> monthly, all courses</span>
          <a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>" class="btn btn-solid sm">Explore Advanced Courses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php
$pt_home_sections['courses'] = ob_get_clean();
ob_start();
?>
<!-- WHY -->
<section class="section" id="why" data-home-section="why">
  <div class="container" data-home-layout="why-content">
    <h2 class="title" data-home-item="title">Why Choose Us?</h2>
    <div class="why" data-home-item="cards" data-home-layout="why-cards">
      <div data-home-item="beginner"><i class="fa-solid fa-graduation-cap"></i><p><b>Beginner Friendly</b>Easy explanations for everyone.</p></div>
      <div data-home-item="lessons"><i class="fa-solid fa-code"></i><p><b>Step-by-Step Lessons</b>Clear and organized content.</p></div>
      <div data-home-item="examples"><i class="fa-solid fa-rocket"></i><p><b>Practical Examples</b>Real-world projects &amp; code.</p></div>
      <div data-home-item="resources"><i class="fa-solid fa-gift"></i><p><b>Free Resources</b>Learn for free, anytime.</p></div>
    </div>
  </div>
</section>
<?php
$pt_home_sections['why'] = ob_get_clean();
ob_start();
?>
<!-- TEAM -->
<section class="section" id="team" data-home-section="team">
  <div class="container" data-home-layout="team-content">
    <div class="team-heading" data-home-item="heading" data-home-layout="team-heading">
      <p class="team-kicker" data-home-item="kicker">Our Development Team</p>
      <h2 data-home-item="title">Meet Our <span>Team</span></h2>
      <p class="team-intro" data-home-item="description">Four passionate developers, working together to build the best programming tutorials for you.</p>
    </div>
    <div class="team" data-home-item="cards" data-home-layout="team-cards">
      <article class="member" data-home-item="zaid"><?php echo pt_picture( 'team-zaid', 'Illustrated portrait of Zaid Ahmed', 320, 405 ); ?><div class="member-info"><h3>Zaid <span>Ahmed</span></h3><p><i class="fa-solid fa-display" aria-hidden="true"></i> Full Stack Developer</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/zaidy4' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Zaid Ahmed on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/zaidkurd1' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Zaid Ahmed on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member" data-home-item="rawand"><?php echo pt_picture( 'team-rawand', 'Illustrated portrait of Rawand Abdullah', 320, 390 ); ?><div class="member-info"><h3>Rawand <span>Abdulrahman</span></h3><p><i class="fa-solid fa-code" aria-hidden="true"></i> UI Developer</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/rawandx1' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Rawand Abdulrahman on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/rawndku-coder' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Rawand Abdulrahman on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member" data-home-item="ravand"><?php echo pt_picture( 'team-ravand', 'Illustrated portrait of Ravand Shafiq', 320, 390 ); ?><div class="member-info"><h3>Ravand <span>Yusif</span></h3><p><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Data Scientist</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/Baty05' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ravand Yusif on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/Baty05' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ravand Yusif on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member" data-home-item="ayman"><?php echo pt_picture( 'team-ayman', 'Illustrated portrait of Ayman Mohammed', 330, 405 ); ?><div class="member-info"><h3>Ayman <span>Abid</span></h3><p><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> AI Tools User</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/ayman7583' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ayman Abid on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/ayman2413' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ayman Abid on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
    </div>
  </div>
</section>
<?php
$pt_home_sections['team'] = ob_get_clean();

foreach ( pt_get_home_section_order() as $pt_home_section ) {
	pt_render_home_widget_container( $pt_home_section, 'before' );
	echo $pt_home_sections[ $pt_home_section ];
	pt_render_home_widget_container( $pt_home_section, 'after' );
}
?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<div class="pt-elementor-content">
	<?php the_content(); ?>
</div>
<?php endwhile; endif; ?>
</main>
<?php get_footer();
