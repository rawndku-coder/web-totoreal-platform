<?php
$courses = pt_paid_courses();
$is_catalog = is_page( 'advanced-courses' );
$is_admin = current_user_can( 'manage_options' );
$course_slug = sanitize_key( get_post_field( 'post_name', get_queried_object_id() ) );
$course = $is_catalog || ! isset( $courses[ $course_slug ] ) ? null : $courses[ $course_slug ];
$preview_requested = isset( $_GET['pt_course_preview'] )
  && is_string( $_GET['pt_course_preview'] )
  && '1' === wp_unslash( $_GET['pt_course_preview'] );
$is_admin_preview = $course && $is_admin && $preview_requested;
$has_access = $course && ( pt_user_has_paid_course_access( $course_slug ) || $is_admin_preview );

nocache_headers();
if ( ! $is_catalog && ( ! $course || ! $has_access ) ) {
  wp_safe_redirect( pt_url( 'advanced-courses' ), 302 );
  exit;
}

get_header();
?>
<main class="paid-courses-page">
  <section class="page-hero">
    <div class="container">
      <?php if ( ! $is_catalog ) : ?>
        <nav class="premium-breadcrumb" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>">Advanced Courses</a>
          <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
          <span aria-current="page"><?php echo esc_html( $course['title'] ); ?></span>
        </nav>
      <?php endif; ?>
      <p class="page-kicker"><i class="fa-solid fa-crown" aria-hidden="true"></i> Premium learning</p>
      <?php if ( $is_catalog ) : ?>
        <h1>Advanced Courses</h1>
        <p class="lead">Focused learning paths for taking your programming skills further.</p>
      <?php else : ?>
        <h1><?php echo esc_html( $course['title'] ); ?></h1>
        <p class="lead"><?php echo esc_html( $course['description'] ); ?></p>
      <?php endif; ?>
      <?php if ( ! $is_catalog ) : ?>
        <div class="premium-course-stats" aria-label="Course features">
          <span><i class="fa-solid fa-list-check" aria-hidden="true"></i> <?php echo esc_html( number_format_i18n( count( $course['lessons'] ) ) ); ?> guided lessons</span>
          <span><i class="fa-solid fa-code" aria-hidden="true"></i> Practical examples</span>
          <span><i class="fa-solid fa-laptop-code" aria-hidden="true"></i> Practice with solutions</span>
        </div>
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
            <p>Access all <?php echo esc_html( number_format_i18n( count( $courses ) ) ); ?> Advanced courses while your monthly access is active.</p>
          </article>
        </div>
        <p class="premium-payment-note">Payments are arranged outside this site for now. After payment, create an account or sign in, then contact us with your account email. An administrator will verify payment and grant access manually.</p>
        <div class="premium-course-grid">
          <?php if ( empty( $courses ) ) : ?>
            <p>No advanced courses are available right now.</p>
          <?php endif; ?>
          <?php foreach ( $courses as $slug => $course_item ) : ?>
            <?php $course_has_access = pt_user_has_paid_course_access( $slug ); ?>
            <?php $course_url = pt_url( 'advanced-courses/' . $slug ); ?>
            <?php if ( ! $course_has_access && $is_admin ) : ?>
              <?php $course_url = add_query_arg( 'pt_course_preview', '1', $course_url ); ?>
            <?php elseif ( ! $course_has_access ) : ?>
              <?php $course_url = pt_url( 'contact-us' ); ?>
            <?php endif; ?>
            <article class="premium-course-card">
              <span class="premium-course-icon"><i class="<?php echo esc_attr( $course_item['icon'] ); ?>" aria-hidden="true"></i></span>
              <h2><?php echo esc_html( $course_item['title'] ); ?></h2>
              <p><?php echo esc_html( $course_item['description'] ); ?></p>
              <div class="premium-course-footer">
                <span class="premium-price">$9 <small>lifetime &middot; <?php echo esc_html( number_format_i18n( count( $course_item['lessons'] ) ) ); ?> lessons</small></span>
                <a class="btn btn-solid xs" href="<?php echo esc_url( $course_url ); ?>">
                  <?php echo $course_has_access ? esc_html__( 'Open course', 'programming-tutorials' ) : ( $is_admin ? esc_html__( 'Preview course', 'programming-tutorials' ) : esc_html__( 'Ask about enrollment', 'programming-tutorials' ) ); ?>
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
        <article class="premium-course-content">
          <?php if ( $is_admin_preview ) : ?>
            <p class="course-access-status"><i class="fa-solid fa-eye" aria-hidden="true"></i> Admin preview - learners still need course access</p>
          <?php else : ?>
            <p class="course-access-status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Your access is active</p>
          <?php endif; ?>
          <h2>Course lessons</h2>
          <p class="premium-outline-note">Work through these <?php echo esc_html( number_format_i18n( count( $course['lessons'] ) ) ); ?> practical lessons to build advanced skills step by step.</p>
          <div class="premium-lessons">
            <?php foreach ( $course['lessons'] as $lesson_number => $lesson ) : ?>
              <?php $lesson_id = 'lesson-' . ( (int) $lesson_number + 1 ); ?>
              <article class="premium-lesson" aria-labelledby="<?php echo esc_attr( $lesson_id ); ?>">
                <p class="premium-lesson-number">Lesson <?php echo esc_html( str_pad( (string) ( $lesson_number + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
                <h3 id="<?php echo esc_attr( $lesson_id ); ?>"><?php echo esc_html( $lesson['title'] ); ?></h3>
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
                <?php $has_output = ! empty( $lesson['preview'] ) || ! empty( $lesson['output'] ); ?>
                <div class="premium-lesson-example-grid<?php echo $has_output ? ' has-output' : ''; ?>">
                  <section class="premium-lesson-code">
                    <h4><i class="fa-solid fa-code" aria-hidden="true"></i> Example code</h4>
                    <pre><code><?php echo esc_html( $lesson['example'] ); ?></code></pre>
                  </section>
                  <?php if ( $has_output ) : ?>
                    <section class="premium-lesson-output">
                      <?php if ( ! empty( $lesson['preview'] ) ) : ?>
                        <h4><i class="fa-solid fa-display" aria-hidden="true"></i> Browser preview</h4>
                        <iframe
                          sandbox=""
                          loading="lazy"
                          referrerpolicy="no-referrer"
                          title="<?php echo esc_attr( 'Browser preview for ' . $lesson['title'] ); ?>"
                          srcdoc="<?php echo esc_attr( $lesson['preview'] ); ?>"></iframe>
                      <?php else : ?>
                        <h4><i class="fa-solid fa-terminal" aria-hidden="true"></i> Example output</h4>
                        <pre><code><?php echo esc_html( $lesson['output'] ); ?></code></pre>
                      <?php endif; ?>
                      <?php if ( ! empty( $lesson['output_note'] ) ) : ?>
                        <p class="premium-output-note"><?php echo esc_html( $lesson['output_note'] ); ?></p>
                      <?php endif; ?>
                    </section>
                  <?php endif; ?>
                </div>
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
        <p class="premium-back-link"><a href="<?php echo esc_url( pt_url( 'advanced-courses' ) ); ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Browse all Advanced courses</a></p>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
