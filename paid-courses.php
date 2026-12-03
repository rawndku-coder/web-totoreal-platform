<?php
$courses = pt_paid_courses();
$is_catalog = is_page( 'advanced-courses' );
$course_slug = get_post_field( 'post_name', get_queried_object_id() );
$course = $is_catalog || ! isset( $courses[ $course_slug ] ) ? null : $courses[ $course_slug ];
$has_access = $course && pt_user_has_paid_course_access( $course_slug );

get_header();
?>
<main class="paid-courses-page">
  <section class="page-hero">
    <div class="container">
      <p class="page-kicker"><i class="fa-solid fa-crown" aria-hidden="true"></i> Premium learning</p>
      <?php if ( $is_catalog ) : ?>
        <h1>Advanced Courses</h1>
        <p class="lead">Focused learning paths for taking your programming skills further.</p>
      <?php else : ?>
        <h1><?php echo esc_html( $course['title'] ); ?></h1>
        <p class="lead"><?php echo esc_html( $course['description'] ); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <?php if ( $is_catalog ) : ?>
    <section class="section">
      <div class="container">
        <div class="premium-plans">
          <article class="premium-plan">
            <p class="premium-kicker"><i class="fa-solid fa-book-open" aria-hidden="true"></i> Single course</p>
            <h2>$9 <span>one time</span></h2>
            <p>Lifetime access to one Advanced course.</p>
          </article>
          <article class="premium-plan premium-plan-featured">
            <p class="premium-kicker"><i class="fa-solid fa-crown" aria-hidden="true"></i> All-access</p>
            <h2>$19.99 <span>per month</span></h2>
            <p>Access all six Advanced courses while your monthly access is active.</p>
          </article>
        </div>
        <p class="premium-payment-note">Payments are arranged outside this site for now. After payment, create an account or sign in, then contact us with your account email. An administrator will verify payment and grant access manually.</p>
        <div class="premium-course-grid">
          <?php foreach ( $courses as $slug => $course_item ) : ?>
            <?php $course_has_access = pt_user_has_paid_course_access( $slug ); ?>
            <article class="premium-course-card">
              <span class="premium-course-icon"><i class="<?php echo esc_attr( $course_item['icon'] ); ?>" aria-hidden="true"></i></span>
              <h2><?php echo esc_html( $course_item['title'] ); ?></h2>
              <p><?php echo esc_html( $course_item['description'] ); ?></p>
              <div class="premium-course-footer">
                <span class="premium-price">$9 <small>lifetime</small></span>
                <a class="btn btn-solid xs" href="<?php echo esc_url( pt_url( 'advanced-courses/' . $slug ) ); ?>">
                  <?php echo $course_has_access ? esc_html__( 'Open course', 'programming-tutorials' ) : esc_html__( 'Course details', 'programming-tutorials' ); ?>
                  <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="premium-contact-link"><a href="<?php echo esc_url( pt_url( 'contact-us' ) ); ?>">Questions about payment or access? Contact us.</a></p>
      </div>
    </section>
  <?php elseif ( $course ) : ?>
    <section class="section">
      <div class="container premium-detail">
        <?php if ( $has_access ) : ?>
          <article class="premium-course-content">
            <p class="course-access-status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Your access is active</p>
            <h2>Course lessons</h2>
            <p class="premium-outline-note">Work through these practical lessons to build advanced skills step by step.</p>
            <div class="premium-lessons">
              <?php foreach ( $course['lessons'] as $lesson_number => $lesson ) : ?>
                <article class="premium-lesson">
                  <p class="premium-lesson-number">Lesson <?php echo esc_html( str_pad( (string) ( $lesson_number + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
                  <h3><?php echo esc_html( $lesson['title'] ); ?></h3>
                  <p><?php echo esc_html( $lesson['description'] ); ?></p>
                  <?php if ( ! empty( $lesson['objectives'] ) ) : ?>
                    <div class="premium-lesson-objectives">
                      <h4>What you'll learn</h4>
                      <ul>
                        <?php foreach ( $lesson['objectives'] as $objective ) : ?>
                          <li><?php echo esc_html( $objective ); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>
                  <pre><code><?php echo esc_html( $lesson['example'] ); ?></code></pre>
                  <?php if ( ! empty( $lesson['walkthrough'] ) ) : ?>
                    <div class="premium-lesson-walkthrough">
                      <h4>How it works</h4>
                      <?php foreach ( $lesson['walkthrough'] as $step ) : ?>
                        <section>
                          <h5><?php echo esc_html( $step['title'] ); ?></h5>
                          <p><?php echo esc_html( $step['text'] ); ?></p>
                        </section>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                  <?php if ( ! empty( $lesson['practice'] ) && ! empty( $lesson['solution'] ) ) : ?>
                    <section class="premium-lesson-practice">
                      <h4>Practice challenge</h4>
                      <p><?php echo esc_html( $lesson['practice'] ); ?></p>
                      <details class="premium-lesson-solution">
                        <summary>Show one possible solution</summary>
                        <pre><code><?php echo esc_html( $lesson['solution'] ); ?></code></pre>
                      </details>
                    </section>
                  <?php endif; ?>
                </article>
              <?php endforeach; ?>
            </div>
          </article>
        <?php else : ?>
          <article class="premium-locked">
            <span class="premium-lock-icon"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
            <h2>This course is for paid members</h2>
            <p>Choose lifetime access for this course for <b>$9</b>, or get all six Advanced courses for <b>$19.99 per month</b>.</p>
            <p>After payment, sign in with your account and contact us. We’ll verify your payment and enable access.</p>
            <div class="premium-actions">
              <a class="btn btn-solid sm" href="<?php echo esc_url( pt_url( 'contact-us' ) ); ?>">Ask about enrollment</a>
              <?php if ( ! is_user_logged_in() ) : ?>
                <a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url( 'login' ) ); ?>">Log in</a>
                <a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url( 'signup' ) ); ?>">Create account</a>
              <?php endif; ?>
            </div>
          </article>
          <article class="premium-course-content premium-curriculum-preview">
            <h2>What's included in this course</h2>
            <ol>
              <?php foreach ( $course['lessons'] as $lesson_number => $lesson ) : ?>
                <li><span><?php echo esc_html( str_pad( (string) ( $lesson_number + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $lesson['title'] ); ?></li>
              <?php endforeach; ?>
            </ol>
          </article>
        <?php endif; ?>
        <p class="premium-back-link"><a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Browse all Advanced courses</a></p>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
