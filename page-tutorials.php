<?php
/** Tutorials catalogue (slug: tutorials) */
get_header();
?>
<main>
  <!-- Page header -->
  <section class="page-hero">
    <div class="container">
      <p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a><i class="fa-solid fa-chevron-right small" aria-hidden="true"></i><span>Tutorials</span></p>
      <p class="page-kicker"><i class="fa-solid fa-sparkles" aria-hidden="true"></i> Learn by building</p>
      <h1>Find your next <span class="g">tutorial.</span></h1>
      <p class="lead">Clear, practical lessons to help you learn a skill and put it to work.</p>
      <form class="page-search" role="search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" id="tutSearch" placeholder="Search tutorials, e.g. flexbox, loops, DOM" aria-label="Search tutorials">
        <kbd>/</kbd>
      </form>
      <div class="catalog-highlights"><span><i class="fa-solid fa-circle-check"></i> Beginner friendly</span><span><i class="fa-solid fa-clock"></i> Short lessons</span><span><i class="fa-solid fa-code"></i> Practical examples</span></div>
    </div>
  </section>

  <!-- Filters + results -->
  <section class="section">
    <div class="container">
      <div class="catalog-toolbar"><div class="filters">
        <div class="chips" id="chips" role="group" aria-label="Filter by language">
          <button type="button" class="chip active" data-lang="all">All topics</button>
          <button type="button" class="chip" data-lang="html"><i class="fa-brands fa-html5 c-html"></i> HTML</button>
          <button type="button" class="chip" data-lang="css"><i class="fa-brands fa-css3-alt c-css"></i> CSS</button>
          <button type="button" class="chip" data-lang="javascript"><i class="fa-brands fa-js c-js"></i> JavaScript</button>
          <button type="button" class="chip" data-lang="python"><i class="fa-brands fa-python c-py"></i> Python</button>
          <button type="button" class="chip" data-lang="php"><i class="fa-brands fa-php c-php"></i> PHP</button>
          <button type="button" class="chip" data-lang="mysql"><i class="fa-solid fa-database c-sql"></i> MySQL</button>
        </div>
        <div class="selects">
          <label><span>Level</span><select id="level"><option value="all">All levels</option><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></label>
          <label><span>Sort</span><select id="sort"><option value="popular">Most popular</option><option value="new">Newest</option><option value="short">Shortest first</option></select></label>
        </div>
      </div></div>

      <div class="results-heading"><p class="count" id="count" role="status" aria-live="polite"></p><span>Choose a lesson to see its outline</span></div>
      <div class="card-grid tut-grid" id="tutGrid" aria-live="polite"></div>
      <div class="empty" id="empty" hidden>
        <i class="fa-regular fa-face-frown"></i>
        <p>No tutorials match those filters.</p>
        <button type="button" class="btn btn-ghost sm" id="reset">Clear filters</button>
      </div>
      <div class="more"><button type="button" class="btn btn-ghost sm" id="loadMore">Show more tutorials <i class="fa-solid fa-arrow-down"></i></button></div>
    </div>
  </section>

  <section class="section">
    <div class="container"><div class="community wide"><i class="fa-solid fa-graduation-cap"></i><p><b>Not sure where to start?</b><br>Build a strong foundation with HTML, then bring your pages to life with CSS and JavaScript.</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>#basics" class="btn btn-solid sm">Start with HTML <i class="fa-solid fa-arrow-right"></i></a></div></div>
  </section>
</main>
<dialog class="lesson-dialog" id="lessonDialog" aria-labelledby="lessonTitle"><div class="lesson-dialog-head"><div><p class="page-kicker">Lesson preview</p><h2 id="lessonTitle"></h2></div><button type="button" class="dialog-close" id="closeLesson" aria-label="Close lesson preview"><i class="fa-solid fa-xmark"></i></button></div><div id="lessonDetails"></div><div class="lesson-dialog-actions"><a class="btn btn-solid sm" id="fullLessonLink" href="<?php echo esc_url( pt_url('lesson') ); ?>">Open full lesson <i class="fa-solid fa-arrow-right"></i></a></div></dialog>
<?php get_footer();
