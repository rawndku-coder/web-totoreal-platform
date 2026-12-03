<?php
/** Single lesson (slug: lesson, uses ?id=lesson-slug) */
get_header();
?>
<main id="lessonPage">
    <section class="lesson-hero">
      <div class="container">
        <p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a><i class="fa-solid fa-chevron-right small" aria-hidden="true"></i><a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a><i class="fa-solid fa-chevron-right small" aria-hidden="true"></i><span id="lessonCrumb">Lesson</span></p>
        <div class="lesson-topic"><span id="lessonTopic">Programming lesson</span><span id="lessonLevel">Getting ready</span></div>
        <h1 id="lessonHeading">Loading lesson...</h1>
        <p class="lesson-intro" id="lessonSummary">Preparing your tutorial.</p>
        <div class="lesson-hero-meta"><span><i class="fa-regular fa-clock" aria-hidden="true"></i> <b id="lessonMinutes">—</b> min</span><span><i class="fa-solid fa-list-check" aria-hidden="true"></i> <b id="lessonStepCount">3</b> steps</span></div>
      </div>
    </section>

    <section class="section lesson-section">
      <div class="container lesson-layout">
        <article class="lesson-main-content">
          <section class="lesson-panel">
            <div class="lesson-panel-heading"><span class="lesson-step-number">01</span><div><p class="lesson-overline">Your learning path</p><h2>What you’ll learn</h2></div></div>
            <ol class="lesson-outline" id="lessonOutline"></ol>
          </section>
          <section class="lesson-panel code-panel">
            <div class="lesson-panel-heading"><span class="lesson-step-number">02</span><div><p class="lesson-overline">Learn by example</p><h2>Try the code</h2></div><button type="button" class="copy-code" id="copyCode"><i class="fa-regular fa-copy" aria-hidden="true"></i> Copy</button></div>
            <pre class="lesson-example"><code id="lessonCode"></code></pre>
            <p class="copy-status" id="copyStatus" role="status" aria-live="polite"></p>
          </section>
          <div class="lesson-navigation"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials') ); ?>"><i class="fa-solid fa-arrow-left"></i> All tutorials</a><a class="btn btn-solid sm" id="nextLesson" href="<?php echo esc_url( pt_url('tutorials') ); ?>">Next lesson <i class="fa-solid fa-arrow-right"></i></a></div>
        </article>

        <aside class="lesson-sidebar">
          <div class="progress-card">
            <span class="progress-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
            <p class="lesson-overline">Your progress</p>
            <h2>One step at a time.</h2>
            <p class="progress-copy">Mark this lesson complete to save your progress in this browser.</p>
            <button type="button" class="btn btn-solid sm complete-button" id="completeLesson"><i class="fa-solid fa-check"></i> Mark complete</button>
            <p class="completion-status" id="completionStatus" role="status" aria-live="polite"></p>
          </div>
          <a class="lesson-help" href="<?php echo esc_url( pt_url('tutorials') ); ?>"><i class="fa-solid fa-compass" aria-hidden="true"></i><span><b>Explore another topic</b><small>Browse all tutorials</small></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </aside>
      </div>
      <div class="container lesson-unavailable" id="lessonUnavailable" hidden><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><h1>Lesson not found</h1><p>Choose a lesson from the tutorials catalog to get started.</p><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials') ); ?>">Browse tutorials</a></div>
    </section>
  </main>
<?php get_footer();
