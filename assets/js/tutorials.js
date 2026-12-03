const PT = window.PT || { guides: {}, lesson: '/lesson/' };
const guideUrl = lesson => `${PT.guides[lesson.guide] || '#'}#${lesson.concept}`;
export const lessons = [
  { slug: 'html-first-page', guide: 'html', concept: 'basics', title: 'Build Your First HTML Page', lang: 'html', label: 'HTML', level: 'Beginner', minutes: 12, popularity: 98, date: '2026-11-14', icon: 'fa-brands fa-html5', theme: 'html', summary: 'Create a real page with headings, paragraphs, links, and images.', outline: ['Set up a clean HTML document', 'Add semantic page content', 'Connect links and images'], example: '<!doctype html>\n<html lang="en">\n  <head>\n    <meta charset="utf-8">\n    <title>My first page</title>\n  </head>\n  <body>\n    <h1>Hello, world!</h1>\n    <p>I am learning HTML.</p>\n  </body>\n</html>' },
  { slug: 'semantic-html', guide: 'html', concept: 'structure', title: 'Semantic HTML That Makes Sense', lang: 'html', label: 'HTML', level: 'Intermediate', minutes: 18, popularity: 79, date: '2026-11-09', icon: 'fa-brands fa-html5', theme: 'html', summary: 'Use meaningful elements to make pages easier to navigate and maintain.', outline: ['Choose the right semantic elements', 'Structure a page with landmarks', 'Check your document outline'], example: '<header><h1>Field Notes</h1></header>\n<nav aria-label="Main navigation">...</nav>\n<main>\n  <article>\n    <h2>Learning the web</h2>\n    <p>One useful idea at a time.</p>\n  </article>\n</main>\n<footer>Made for curious minds.</footer>' },
  { slug: 'css-flexbox', guide: 'css', concept: 'layout', title: 'CSS Flexbox, Made Simple', lang: 'css', label: 'CSS', level: 'Beginner', minutes: 15, popularity: 96, date: '2026-11-18', icon: 'fa-brands fa-css3-alt', theme: 'css', summary: 'Align, space, and wrap content with a flexible one-dimensional layout.', outline: ['Set up a flex container', 'Align and distribute items', 'Build a responsive navigation row'], example: '.navigation {\n  display: flex;\n  align-items: center;\n  justify-content: space-between;\n  gap: 1rem;\n  flex-wrap: wrap;\n}' },
  { slug: 'responsive-css-grid', guide: 'css', concept: 'responsive-design', title: 'Responsive Cards with CSS Grid', lang: 'css', label: 'CSS', level: 'Intermediate', minutes: 22, popularity: 86, date: '2026-11-12', icon: 'fa-brands fa-css3-alt', theme: 'css', summary: 'Build a card layout that adjusts smoothly to different screen sizes.', outline: ['Define grid columns', 'Add responsive breakpoints', 'Keep card heights consistent'], example: '.card-grid {\n  display: grid;\n  grid-template-columns: repeat(\n    auto-fit, minmax(min(100%, 240px), 1fr)\n  );\n  gap: 1rem;\n}' },
  { slug: 'javascript-dom', guide: 'javascript', concept: 'dom-events', title: 'JavaScript: Select and Update the DOM', lang: 'javascript', label: 'JavaScript', level: 'Beginner', minutes: 20, popularity: 94, date: '2026-11-20', icon: 'fa-brands fa-js', theme: 'javascript', summary: 'Select page elements and update text, classes, and attributes.', outline: ['Find elements with querySelector', 'Update text and classes', 'Keep changes accessible'], example: 'const heading = document.querySelector("h1");\nconst button = document.querySelector("button");\n\nbutton.addEventListener("click", () => {\n  heading.textContent = "You clicked the button!";\n});' },
  { slug: 'javascript-events', guide: 'javascript', concept: 'dom-events', title: 'Handle Clicks and Form Events', lang: 'javascript', label: 'JavaScript', level: 'Intermediate', minutes: 24, popularity: 89, date: '2026-11-16', icon: 'fa-brands fa-js', theme: 'javascript', summary: 'Respond to clicks and form submissions without reloading the page.', outline: ['Listen for user events', 'Read form values safely', 'Show useful validation feedback'], example: 'const form = document.querySelector("form");\n\nform.addEventListener("submit", event => {\n  event.preventDefault();\n  const data = new FormData(form);\n  console.log(data.get("email"));\n});' },
  { slug: 'python-types', guide: 'python', concept: 'basics', title: 'Python Variables and Data Types', lang: 'python', label: 'Python', level: 'Beginner', minutes: 14, popularity: 92, date: '2026-11-17', icon: 'fa-brands fa-python', theme: 'python', summary: 'Store values and work with strings, numbers, and booleans.', outline: ['Create and name variables', 'Use common built-in types', 'Convert values when needed'], example: 'name = "Sam"\nage = 18\nis_learning = True\n\nprint(f"{name} is {age}")\nprint(type(is_learning).__name__)' },
  { slug: 'python-loops-lists', guide: 'python', concept: 'collections', title: 'Loops and Lists in Python', lang: 'python', label: 'Python', level: 'Intermediate', minutes: 19, popularity: 83, date: '2026-11-11', icon: 'fa-brands fa-python', theme: 'python', summary: 'Repeat useful work and process collections of data cleanly.', outline: ['Build and update a list', 'Loop through each item', 'Use conditions inside a loop'], example: 'languages = ["HTML", "CSS", "Python"]\n\nfor language in languages:\n    if len(language) > 3:\n        print(f"Keep learning {language}!")' },
  { slug: 'php-contact-form', guide: 'php', concept: 'forms', title: 'Create a PHP Contact Form', lang: 'php', label: 'PHP', level: 'Beginner', minutes: 21, popularity: 74, date: '2026-11-08', icon: 'fa-brands fa-php', theme: 'php', summary: 'Read submitted form values and validate them on the server.', outline: ['Receive POST form data', 'Validate required fields', 'Escape output before displaying it'], example: '<?php\n$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);\n\nif (!$email) {\n    http_response_code(400);\n    echo "Enter a valid email address.";\n    exit;\n}\n\necho "Thanks for getting in touch.";\n?>' },
  { slug: 'php-arrays', guide: 'php', concept: 'arrays', title: 'PHP Arrays and Useful Loops', lang: 'php', label: 'PHP', level: 'Intermediate', minutes: 17, popularity: 68, date: '2026-11-05', icon: 'fa-brands fa-php', theme: 'php', summary: 'Organize related values and render them with a clear loop.', outline: ['Create indexed and associative arrays', 'Choose a loop for the task', 'Render array content safely'], example: '<?php\n$course = ["name" => "CSS", "minutes" => 15];\n\nforeach ($course as $label => $value) {\n    echo htmlspecialchars($label . ": " . $value);\n    echo "<br>";\n}\n?>' },
  { slug: 'mysql-select-where', guide: 'mysql', concept: 'basics', title: 'SQL SELECT and WHERE Basics', lang: 'mysql', label: 'MySQL', level: 'Beginner', minutes: 16, popularity: 90, date: '2026-11-19', icon: 'fa-solid fa-database', theme: 'mysql', summary: 'Read records from a table and narrow results with conditions.', outline: ['Choose columns with SELECT', 'Filter records with WHERE', 'Sort the results you return'], example: 'SELECT title, level\nFROM tutorials\nWHERE level = \'Beginner\'\nORDER BY title ASC;'},
  { slug: 'mysql-joins', guide: 'mysql', concept: 'relationships', title: 'JOIN Tables in MySQL', lang: 'mysql', label: 'MySQL', level: 'Advanced', minutes: 26, popularity: 77, date: '2026-11-07', icon: 'fa-solid fa-database', theme: 'mysql', summary: 'Combine related records from multiple tables using a shared key.', outline: ['Identify the relationship key', 'Write an INNER JOIN', 'Compare INNER and LEFT JOIN results'], example: 'SELECT learners.name, courses.title\nFROM learners\nINNER JOIN enrollments\n  ON learners.id = enrollments.learner_id\nINNER JOIN courses\n  ON enrollments.course_id = courses.id;'}
];

export function initTutorials() {
  const grid = document.querySelector('#tutGrid');
  if (!grid) return;

  const chips = [...document.querySelectorAll('#chips [data-lang]')];
  const search = document.querySelector('#tutSearch');
  search?.form?.addEventListener('submit', event => event.preventDefault());
  const level = document.querySelector('#level');
  const sort = document.querySelector('#sort');
  const count = document.querySelector('#count');
  const empty = document.querySelector('#empty');
  const reset = document.querySelector('#reset');
  const loadMore = document.querySelector('#loadMore');
  const dialog = document.querySelector('#lessonDialog');
  const dialogTitle = document.querySelector('#lessonTitle');
  const dialogDetails = document.querySelector('#lessonDetails');
  const fullLessonLink = document.querySelector('#fullLessonLink');
  const closeDialog = document.querySelector('#closeLesson');
  const pageSize = 8;
  let visibleLimit = pageSize;
  let reservedGridHeight = 0;

  // Filtering hides cards. Preserve the grid's current space while the user
  // is below it so the document cannot shrink and pull their scroll position up.
  window.addEventListener('scroll', () => {
    if (window.scrollY > 0 || !reservedGridHeight) return;
    grid.style.minHeight = '';
    reservedGridHeight = 0;
  }, { passive: true });

  const params = new URLSearchParams(window.location.search);
  let language = params.get('lang') || 'all';
  if (!chips.some(chip => chip.dataset.lang === language)) language = 'all';

  grid.innerHTML = lessons.map((lesson, index) => `
    <article class="card lesson-card" data-id="${index}" data-title="${lesson.title}" data-lang="${lesson.lang}" data-level="${lesson.level}" data-minutes="${lesson.minutes}" data-popularity="${lesson.popularity}" data-date="${lesson.date}">
      <div class="lesson-cover lesson-cover-${lesson.theme}">
        <span class="lesson-icon"><i class="${lesson.icon}" aria-hidden="true"></i></span>
        <span class="badge ${lesson.level === 'Advanced' ? 'gold' : ''}">${lesson.level}</span>
        <span class="lesson-code">${lesson.label}</span>
      </div>
      <div class="card-body">
        <div class="lesson-meta"><span>${lesson.label}</span><span><i class="fa-regular fa-clock" aria-hidden="true"></i> ${lesson.minutes} min</span></div>
        <h3>${lesson.title}</h3>
        <p>${lesson.summary}</p>
        <div class="lesson-foot"><span><i class="fa-solid fa-signal" aria-hidden="true"></i> ${lesson.level}</span><button type="button" class="lesson-preview" data-preview="${index}">Preview <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button><a class="lesson-guide" href="${guideUrl(lesson)}">Guide</a></div>
      </div>
    </article>`).join('');

  const applyFilters = () => {
    const keepScrollPosition = window.scrollY > 0;
    const previousGridHeight = grid.getBoundingClientRect().height;
    const query = search?.value.trim().toLowerCase() || '';
    const levelValue = level?.value || 'all';
    const sortValue = sort?.value || 'popular';
    const cards = [...grid.children];

    const matches = cards.filter(card => {
      const lesson = lessons[Number(card.dataset.id)];
      const searchable = `${lesson.title} ${lesson.summary} ${lesson.label}`.toLowerCase();
      return (language === 'all' || lesson.lang === language)
        && (levelValue === 'all' || lesson.level.toLowerCase() === levelValue.toLowerCase())
        && searchable.includes(query);
    });

    const sorters = {
      popular: (a, b) => lessons[Number(b.dataset.id)].popularity - lessons[Number(a.dataset.id)].popularity,
      new: (a, b) => lessons[Number(b.dataset.id)].date.localeCompare(lessons[Number(a.dataset.id)].date),
      short: (a, b) => lessons[Number(a.dataset.id)].minutes - lessons[Number(b.dataset.id)].minutes
    };
    matches.sort(sorters[sortValue] || sorters.popular);
    matches.forEach(card => grid.append(card));
    cards.forEach(card => { card.hidden = !matches.includes(card); });
    matches.forEach((card, index) => { card.hidden = index >= visibleLimit; });

    if (keepScrollPosition) {
      reservedGridHeight = Math.max(reservedGridHeight, previousGridHeight);
      grid.style.minHeight = `${reservedGridHeight}px`;
    } else {
      reservedGridHeight = 0;
      grid.style.minHeight = '';
    }

    if (count) count.textContent = `${matches.length} ${matches.length === 1 ? 'lesson' : 'lessons'}`;
    if (empty) empty.hidden = matches.length > 0;
    if (loadMore) loadMore.hidden = matches.length <= visibleLimit;
  };

  chips.forEach(chip => chip.addEventListener('click', () => {
    language = chip.dataset.lang;
    visibleLimit = pageSize;
    chips.forEach(item => {
      const active = item === chip;
      item.classList.toggle('active', active);
      item.setAttribute('aria-pressed', String(active));
    });
    applyFilters();
  }));
  search?.addEventListener('input', () => { visibleLimit = pageSize; applyFilters(); });
  level?.addEventListener('change', () => { visibleLimit = pageSize; applyFilters(); });
  sort?.addEventListener('change', applyFilters);

  reset?.addEventListener('click', () => {
    language = 'all';
    if (search) search.value = '';
    if (level) level.value = 'all';
    if (sort) sort.value = 'popular';
    visibleLimit = pageSize;
    chips.forEach(chip => {
      const active = chip.dataset.lang === 'all';
      chip.classList.toggle('active', active);
      chip.setAttribute('aria-pressed', String(active));
    });
    applyFilters();
  });
  loadMore?.addEventListener('click', () => { visibleLimit += pageSize; applyFilters(); });

  grid.addEventListener('click', event => {
    const button = event.target.closest('[data-preview]');
    if (!button || !dialog || !dialogTitle || !dialogDetails) return;
    const lesson = lessons[Number(button.dataset.preview)];
    if (!lesson) return;
    dialogTitle.textContent = lesson.title;
    if (fullLessonLink) fullLessonLink.href = guideUrl(lesson);
    dialogDetails.innerHTML = `<p class="lesson-dialog-summary">${lesson.summary}</p><div class="lesson-dialog-meta"><span><i class="fa-regular fa-clock" aria-hidden="true"></i> ${lesson.minutes} minutes</span><span><i class="fa-solid fa-signal" aria-hidden="true"></i> ${lesson.level}</span><span>${lesson.label}</span></div><h3>In this lesson</h3><ol>${lesson.outline.map(step => `<li>${step}</li>`).join('')}</ol><p class="lesson-note">Lesson outline preview</p>`;
    dialog.showModal();
  });
  closeDialog?.addEventListener('click', () => dialog?.close());
  dialog?.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });

  if (search) {
    document.addEventListener('keydown', event => {
      if (event.key !== '/' || event.target.matches('input, textarea, select')) return;
      event.preventDefault();
      search.focus();
    });
  }

  chips.forEach(chip => {
    const active = chip.dataset.lang === language;
    chip.classList.toggle('active', active);
    chip.setAttribute('aria-pressed', String(active));
  });
  applyFilters();
}
