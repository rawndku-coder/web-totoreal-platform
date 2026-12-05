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
<!-- HERO -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-text">
      <span class="pill"><i class="fa-solid fa-rocket" aria-hidden="true"></i> Learn &bull; Practice &bull; Build</span>
      <h1>Programming <span class="g">Tutorials</span><br>Learn Programming.<br><span class="g">Build Your Future.</span></h1>
      <p>Step-by-step tutorials, practical examples, and modern courses to help you master programming languages.</p>
      <div class="cta">
        <a href="<?php echo esc_url( pt_url('tutorials') ); ?>" class="btn btn-solid lg"><i class="fa-solid fa-play"></i> Start Learning <i class="fa-solid fa-arrow-right"></i></a>
        <a href="#languages" class="btn btn-ghost lg"><i class="fa-solid fa-book-open"></i> Explore Courses</a>
      </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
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

<!-- LANGUAGES -->
<section class="section" id="languages">
  <div class="container">
    <h2 class="title">Explore Programming Languages</h2>
    <div class="lang-grid">
      <a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>" class="lang"><i class="fa-brands fa-html5 c-html"></i><div><b>HTML</b><small>Learn HTML <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>" class="lang"><i class="fa-brands fa-css3-alt c-css"></i><div><b>CSS</b><small>Learn CSS <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>" class="lang"><i class="fa-brands fa-js c-js"></i><div><b>JavaScript</b><small>Learn JavaScript <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>" class="lang"><i class="fa-brands fa-python c-py"></i><div><b>Python</b><small>Learn Python <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>" class="lang"><i class="fa-brands fa-php c-php"></i><div><b>PHP</b><small>Learn PHP <i class="fa-solid fa-arrow-right"></i></small></div></a>
      <a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>" class="lang"><i class="fa-solid fa-database c-sql"></i><div><b>MySQL</b><small>Learn MySQL <i class="fa-solid fa-arrow-right"></i></small></div></a>
    </div>
  </div>
</section>

<!-- TUTORIALS -->
<section class="section" id="tutorials">
  <div class="container">
    <h2 class="title">Popular Tutorials</h2>
    <div class="card-grid" id="tutorialGrid">
      <article class="card" data-title="Introduction to HTML">
        <div class="thumb t-html"><i class="fa-solid fa-code"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>Introduction to HTML</h3><p>Learn the basics of HTML and create your first webpage.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 10 min</span><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>#basics" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-title="CSS Flexbox Guide">
        <div class="thumb t-css"><i class="fa-brands fa-css3-alt"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>CSS Flexbox Guide</h3><p>Master Flexbox for modern responsive layouts.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 15 min</span><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>#layout" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-title="JavaScript DOM">
        <div class="thumb t-js"><i class="fa-brands fa-js"></i><span class="badge gold">Intermediate</span></div>
        <div class="card-body"><h3>JavaScript DOM</h3><p>Manipulate the HTML using JavaScript.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 20 min</span><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>#dom-events" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
      <article class="card" data-title="Python Basics">
        <div class="thumb t-py"><i class="fa-brands fa-python"></i><span class="badge">Beginner</span></div>
        <div class="card-body"><h3>Python Basics</h3><p>Start coding with Python from scratch.</p>
        <div class="card-foot"><span><i class="fa-regular fa-clock"></i> 12 min</span><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>#basics" class="btn btn-solid xs">View Tutorial <i class="fa-solid fa-arrow-right"></i></a></div></div>
      </article>
    </div>
    <p class="no-result" id="noResult" hidden>No tutorials match your search. Try another keyword.</p>
  </div>
</section>

<!-- ADVANCED COURSES -->
<section class="section">
  <div class="container">
    <?php if ( $pt_home_courses ) : ?>
      <h2 class="title">Your Advanced Courses</h2>
      <div class="premium-course-grid">
        <?php foreach ( $pt_home_courses as $course_slug => $course ) : ?>
          <article class="premium-course-card">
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
      <div class="premium-callout">
        <div>
          <p class="premium-kicker"><i class="fa-solid fa-crown" aria-hidden="true"></i> Premium learning</p>
          <h2>Ready to go advanced?</h2>
          <p>Build deeper skills with focused courses in HTML, CSS, JavaScript, Python, PHP, MySQL, Git &amp; GitHub, and React.</p>
        </div>
        <div class="premium-callout-offers">
          <span><b>$9</b> per course, lifetime access</span>
          <span><b>$19.99</b> monthly, all courses</span>
          <a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>" class="btn btn-solid sm">Explore Advanced Courses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- WHY -->
<section class="section" id="why">
  <div class="container">
    <h2 class="title">Why Choose Us?</h2>
    <div class="why">
      <div><i class="fa-solid fa-graduation-cap"></i><p><b>Beginner Friendly</b>Easy explanations for everyone.</p></div>
      <div><i class="fa-solid fa-code"></i><p><b>Step-by-Step Lessons</b>Clear and organized content.</p></div>
      <div><i class="fa-solid fa-rocket"></i><p><b>Practical Examples</b>Real-world projects &amp; code.</p></div>
      <div><i class="fa-solid fa-gift"></i><p><b>Free Resources</b>Learn for free, anytime.</p></div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="section" id="team">
  <div class="container">
    <div class="team-heading">
      <p class="team-kicker">Our Development Team</p>
      <h2>Meet Our <span>Team</span></h2>
      <p class="team-intro">Four passionate developers, working together to build the best programming tutorials for you.</p>
    </div>
    <div class="team">
      <article class="member"><?php echo pt_picture( 'team-zaid', 'Illustrated portrait of Zaid Ahmed', 320, 405 ); ?><div class="member-info"><h3>Zaid <span>Ahmed</span></h3><p><i class="fa-solid fa-display" aria-hidden="true"></i> Full Stack Developer</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/zaidy4' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Zaid Ahmed on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/zaidkurd1' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Zaid Ahmed on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member"><?php echo pt_picture( 'team-rawand', 'Illustrated portrait of Rawand Abdullah', 320, 390 ); ?><div class="member-info"><h3>Rawand <span>Abdulrahman</span></h3><p><i class="fa-solid fa-code" aria-hidden="true"></i> UI Developer</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/rawandx1' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Rawand Abdulrahman on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/rawndku-coder' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Rawand Abdulrahman on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member"><?php echo pt_picture( 'team-ravand', 'Illustrated portrait of Ravand Shafiq', 320, 390 ); ?><div class="member-info"><h3>Ravand <span>Yusif</span></h3><p><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Data Scientist</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/Baty05' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ravand Yusif on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/Baty05' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ravand Yusif on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
      <article class="member"><?php echo pt_picture( 'team-ayman', 'Illustrated portrait of Ayman Mohammed', 330, 405 ); ?><div class="member-info"><h3>Ayman <span>Abid</span></h3><p><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> AI Tools User</p><div class="social"><a href="<?php echo esc_url( 'https://t.me/ayman7583' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ayman Abid on Telegram"><i class="fa-brands fa-telegram" aria-hidden="true"></i></a><a href="<?php echo esc_url( 'https://github.com/ayman2413' ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Ayman Abid on GitHub"><i class="fa-brands fa-github" aria-hidden="true"></i></a></div></div></article>
    </div>
  </div>
</section>
</main>
<?php get_footer();
