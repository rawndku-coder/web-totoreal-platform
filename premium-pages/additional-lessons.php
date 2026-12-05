<?php
$lesson = function ( $title, $description, $objectives, $example, $practice, $solution ) {
	return array(
		'title'       => $title,
		'description' => $description,
		'objectives'  => $objectives,
		'example'     => $example,
		'practice'    => $practice,
		'solution'    => $solution,
	);
};

return array(
	'html' => array(
		$lesson(
			'Choose responsive images with picture',
			'Use picture for art direction when a narrow layout needs a differently cropped image. Keep img as the fallback and write alternative text for the image purpose.',
			array( 'Select a source based on viewport conditions.', 'Keep a usable fallback image.', 'Provide meaningful alternative text.' ),
			<<<'HTML'
<picture>
  <source
    media="(max-width: 40rem)"
    srcset="course-mobile.webp">
  <source
    type="image/avif"
    srcset="course-wide.avif">
  <img
    src="course-wide.webp"
    width="1200"
    height="675"
    alt="Learner reviewing a course project">
</picture>
HTML,
			'Provide a tightly cropped image on small screens and a wide image elsewhere.',
			<<<'HTML'
<picture>
  <source media="(max-width: 40rem)" srcset="course-mobile.webp">
  <img src="course-wide.webp" width="1200" height="675"
       alt="Learner reviewing a course project">
</picture>
HTML
		),
		$lesson(
			'Build accessible modal dialogs',
			'The native dialog element provides built-in modal behavior when opened with showModal. Give it a heading and a clear way to close it.',
			array( 'Open a modal dialog with JavaScript.', 'Label the dialog with its heading.', 'Close it with a form using method=dialog.' ),
			<<<'HTML'
<button type="button" id="open-dialog">View details</button>
<dialog id="course-dialog" aria-labelledby="dialog-title">
  <h2 id="dialog-title">Course details</h2>
  <p>Review the course outline before enrolling.</p>
  <form method="dialog">
    <button>Close</button>
  </form>
</dialog>
<script>
  document.querySelector("#open-dialog").addEventListener("click", () => {
    document.querySelector("#course-dialog").showModal();
  });
</script>
HTML,
			'Add a dialog that opens from a button and can be closed with Escape or its close button.',
			<<<'HTML'
<button type="button" id="open">View details</button>
<dialog id="details" aria-labelledby="details-title">
  <h2 id="details-title">Course details</h2>
  <p>Review the course outline before enrolling.</p>
  <form method="dialog"><button>Close</button></form>
</dialog>
<script>
  const dialog = document.querySelector("#details");
  document.querySelector("#open").addEventListener("click", () => {
    dialog.showModal();
  });
</script>
HTML
		),
		$lesson(
			'Create useful disclosure widgets',
			'Use details and summary for content that visitors can reveal on demand. The browser supplies keyboard interaction and an expanded state without custom scripting.',
			array( 'Use summary as the disclosure label.', 'Keep the hidden content relevant to that label.', 'Prefer native disclosure over custom toggles when it fits.' ),
			<<<'HTML'
<details>
  <summary>What is included in the course?</summary>
  <ul>
    <li>Fourteen guided lessons</li>
    <li>Practice tasks with sample solutions</li>
  </ul>
</details>
HTML,
			'Add a second disclosure for prerequisites without nesting one disclosure inside another.',
			<<<'HTML'
<details>
  <summary>What is included in the course?</summary>
  <ul><li>Guided lessons</li><li>Practice tasks</li></ul>
</details>
<details>
  <summary>What should I know first?</summary>
  <p>Comfort with basic HTML elements is helpful.</p>
</details>
HTML
		),
		$lesson(
			'Publish video with captions and fallback',
			'Captions make spoken content available to deaf and hard-of-hearing visitors and help anyone watching without sound. Include a transcript or fallback text as well.',
			array( 'Add a captions track with the correct language.', 'Use controls so visitors can operate playback.', 'Provide fallback text if media cannot load.' ),
			<<<'HTML'
<video controls width="720" poster="lesson-poster.webp">
  <source src="lesson.mp4" type="video/mp4">
  <track
    kind="captions"
    src="lesson-en.vtt"
    srclang="en"
    label="English"
    default>
  <p>Your browser cannot play this video.
    <a href="lesson-transcript.html">Read the transcript</a>.
  </p>
</video>
HTML,
			'Add English captions and a link to a transcript for a tutorial video.',
			<<<'HTML'
<video controls>
  <source src="tutorial.mp4" type="video/mp4">
  <track kind="captions" src="tutorial-en.vtt"
         srclang="en" label="English" default>
  <p><a href="tutorial-transcript.html">Read the tutorial transcript</a>.</p>
</video>
HTML
		),
		$lesson(
			'Label inline SVG graphics',
			'Inline SVG can be announced by assistive technology when it has a title and an accessible name. Mark purely decorative graphics as hidden from the accessibility tree.',
			array( 'Give informative SVG a title.', 'Connect the title with aria-labelledby.', 'Hide decorative SVG from assistive technology.' ),
			<<<'HTML'
<svg role="img" aria-labelledby="chart-title" viewBox="0 0 120 60">
  <title id="chart-title">Course completion rose this month</title>
  <path d="M5 50 35 38 65 42 100 10" fill="none" stroke="currentColor">
</svg>

<svg aria-hidden="true" viewBox="0 0 20 20">
  <path d="M2 10h16" stroke="currentColor">
</svg>
HTML,
			'Mark the first icon informative with a name and a second arrow icon decorative.',
			<<<'HTML'
<svg role="img" aria-labelledby="progress-title" viewBox="0 0 24 24">
  <title id="progress-title">Progress increased</title>
  <path d="m4 16 6-6 4 3 6-8" fill="none" stroke="currentColor">
</svg>
<svg aria-hidden="true" viewBox="0 0 24 24">
  <path d="M4 12h16m-6-6 6 6-6 6" fill="none" stroke="currentColor">
</svg>
HTML
		),
		$lesson(
			'Add metadata that describes a page',
			'Metadata helps browsers and sharing services identify a page. Keep the document title unique and include a concise description that matches its actual content.',
			array( 'Set the document character encoding and viewport.', 'Write a page-specific title and description.', 'Use a canonical URL only when it is the preferred public URL.' ),
			<<<'HTML'
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accessible HTML Tables | Programming Tutorials</title>
  <meta name="description"
        content="Learn captions, headers, and scope for accessible HTML tables.">
  <link rel="canonical" href="https://example.com/tutorials/html/tables">
</head>
HTML,
			'Write a unique title and description for a lesson about semantic forms.',
			<<<'HTML'
<title>Semantic Forms | Programming Tutorials</title>
<meta name="description"
      content="Build clear HTML forms with labels, fieldsets, and native validation.">
HTML
		),
		$lesson(
			'Use native form validation thoughtfully',
			'Input types and constraints provide helpful browser feedback, but they do not replace server-side validation. Explain required fields and error messages in text.',
			array( 'Choose a suitable input type.', 'Use min, max, and required where appropriate.', 'Validate submitted data on the server too.' ),
			<<<'HTML'
<label for="seats">Seats requested</label>
<input id="seats" name="seats" type="number"
       min="1" max="4" required>
<p id="seats-help">Choose between one and four seats.</p>
HTML,
			'Limit enrollment quantity to one through five and connect a help message to the field.',
			<<<'HTML'
<label for="quantity">Seats requested</label>
<input id="quantity" name="quantity" type="number"
       min="1" max="5" required aria-describedby="quantity-help">
<p id="quantity-help">Choose between one and five seats.</p>
HTML
		),
		$lesson(
			'Add progressive enhancement with data attributes',
			'Data attributes store small application-specific values on elements. Use them as enhancement hooks while keeping the content understandable if the script does not run.',
			array( 'Use data attributes for application metadata.', 'Keep essential content in HTML.', 'Read attributes through dataset.' ),
			<<<'HTML'
<button type="button" data-course-id="html-advanced">
  Save this course
</button>
<script>
  document.querySelectorAll("[data-course-id]").forEach(button => {
    button.addEventListener("click", () => {
      console.log("Save course:", button.dataset.courseId);
    });
  });
</script>
HTML,
			'Add a button that stores a lesson slug in a data attribute and reads it on click.',
			<<<'HTML'
<button type="button" data-lesson-slug="accessible-tables">
  Bookmark lesson
</button>
<script>
  const button = document.querySelector("[data-lesson-slug]");
  button.addEventListener("click", () => {
    console.log(button.dataset.lessonSlug);
  });
</script>
HTML
		),
		$lesson(
			'Choose links and buttons by purpose',
			'Use anchors to navigate to a destination and buttons to perform an action. This gives keyboard users and assistive technology the expected behavior.',
			array( 'Use an anchor for navigation.', 'Use a button for an action.', 'Describe the destination or action clearly.' ),
			<<<'HTML'
<a href="/courses/html/advanced">Read the advanced HTML course</a>
<button type="button" id="copy-link">Copy course link</button>
HTML,
			'Create a link to a lesson and a separate button that copies its URL.',
			<<<'HTML'
<a href="/tutorials/html/tables">Read the table lesson</a>
<button type="button" id="copy-link">Copy lesson link</button>
<script>
  document.querySelector("#copy-link").addEventListener("click", async () => {
    await navigator.clipboard.writeText(location.origin + "/tutorials/html/tables");
  });
</script>
HTML
		),
		$lesson(
			'Load scripts without blocking page parsing',
			'Use defer for classic scripts that need the parsed document, or type=module for module code. Avoid inline event-handler attributes so behavior stays separate from markup.',
			array( 'Choose a script loading strategy intentionally.', 'Keep scripts out of the parser-blocking path when possible.', 'Provide readable fallback content for essential information.' ),
			<<<'HTML'
<script defer src="/assets/course.js"></script>
<script type="module" src="/assets/course-app.js"></script>
<noscript>
  <p>Course outlines are available without JavaScript.</p>
</noscript>
HTML,
			'Load a module after parsing and keep a short helpful message for users without JavaScript.',
			<<<'HTML'
<script type="module" src="/assets/lesson-app.js"></script>
<noscript>
  <p>Read the lesson examples below; interactive previews need JavaScript.</p>
</noscript>
HTML
		),
	),
	'css' => array(
		$lesson(
			'Arrange interface pieces with Flexbox',
			'Flexbox is well suited to one-dimensional alignment such as navigation rows and card actions. Let items wrap when the available width is limited.',
			array( 'Choose Flexbox for a row or column of items.', 'Use gap for consistent spacing.', 'Allow wrapping at narrow widths.' ),
			<<<'CSS'
.course-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}
CSS,
			'Make a toolbar wrap naturally and keep a consistent gap between controls.',
			<<<'CSS'
.toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 1rem;
}
CSS
		),
		$lesson(
			'Use intrinsic sizing and clamp',
			'Intrinsic sizing lets content influence layout, while clamp sets a value with minimum and maximum bounds. These tools can reduce unnecessary breakpoint rules.',
			array( 'Use min and max constraints for flexible sizing.', 'Apply clamp to fluid type or spacing.', 'Keep text from becoming too small or too large.' ),
			<<<'CSS'
.page-title {
  font-size: clamp(1.8rem, 4vw + 1rem, 3.5rem);
}

.content {
  width: min(100% - 2rem, 72rem);
  margin-inline: auto;
}
CSS,
			'Create a centered reading column no wider than 68rem with fluid side padding.',
			<<<'CSS'
.reading-column {
  width: min(100% - 2rem, 68rem);
  margin-inline: auto;
  padding-inline: clamp(0rem, 2vw, 1.5rem);
}
CSS
		),
		$lesson(
			'Write direction-aware logical properties',
			'Logical properties describe the start and end of text flow instead of physical left and right. They make layouts easier to localize into right-to-left languages.',
			array( 'Use inline and block dimensions where appropriate.', 'Replace left/right spacing with start/end spacing.', 'Test layouts with different writing directions.' ),
			<<<'CSS'
.notice {
  padding-block: 1rem;
  padding-inline: 1.25rem;
  border-inline-start: 3px solid currentColor;
  margin-block-end: 1rem;
}
CSS,
			'Style a callout using logical padding and a border at the start of the text flow.',
			<<<'CSS'
.callout {
  padding-block: 1rem;
  padding-inline: 1.25rem;
  border-inline-start: 3px solid currentColor;
}
CSS
		),
		$lesson(
			'Control the cascade with layers',
			'Cascade layers let a project define precedence between groups of styles. A deliberate layer order is often easier to maintain than escalating selector specificity.',
			array( 'Declare layer order once.', 'Group reset, components, and utilities intentionally.', 'Keep selectors simple within each layer.' ),
			<<<'CSS'
@layer reset, components, utilities;

@layer components {
  .button { padding: 0.7rem 1rem; }
}

@layer utilities {
  .compact { padding: 0.4rem; }
}
CSS,
			'Add a base layer before components and put a reusable spacing utility last.',
			<<<'CSS'
@layer reset, base, components, utilities;

@layer base {
  body { margin: 0; }
}

@layer components {
  .card { padding: 1rem; }
}

@layer utilities {
  .gap-small { gap: 0.5rem; }
}
CSS
		),
		$lesson(
			'Keep selector specificity manageable',
			'The :where() pseudo-class contributes zero specificity. It is useful for default component styles that should be easy to override.',
			array( 'Recognize how specificity affects competing rules.', 'Use :where for low-specificity defaults.', 'Prefer component classes over long descendant chains.' ),
			<<<'CSS'
:where(.course-card h2) {
  margin-block: 0 0.5rem;
}

.course-card-title {
  color: var(--text);
}
CSS,
			'Style headings inside a card with an easy-to-override default.',
			<<<'CSS'
:where(.lesson-card h2) {
  font-size: 1.2rem;
  margin-block: 0 0.5rem;
}

.lesson-card-title {
  color: var(--heading-color);
}
CSS
		),
		$lesson(
			'Select elements by state and relationship',
			'Modern selectors such as :focus-visible, :checked, and :has can express UI states directly. Use them to improve clarity without adding unnecessary classes.',
			array( 'Style keyboard focus visibly.', 'Use state selectors for native controls.', 'Use :has only when the relationship is clear.' ),
			<<<'CSS'
.field:has(input:invalid) {
  border-color: #b42318;
}

button:focus-visible {
  outline: 3px solid currentColor;
  outline-offset: 3px;
}
CSS,
			'Highlight a form field when its required input is invalid and provide a clear focus ring.',
			<<<'CSS'
.field:has(input:invalid) {
  border-color: #b42318;
  background: #fff5f4;
}

input:focus-visible {
  outline: 3px solid #175cd3;
  outline-offset: 2px;
}
CSS
		),
		$lesson(
			'Align nested grids with subgrid',
			'Subgrid allows a nested grid to use the tracks of its parent. It helps repeated cards align titles, details, and actions across a row.',
			array( 'Define shared parent grid tracks.', 'Use subgrid on a nested grid item.', 'Check the layout at narrow and wide sizes.' ),
			<<<'CSS'
.course-list {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}

.course-card {
  display: grid;
  grid-row: span 3;
  grid-template-rows: subgrid;
}
CSS,
			'Create cards that share aligned heading, description, and action rows.',
			<<<'CSS'
.course-list {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 1rem;
}

.course-card {
  display: grid;
  grid-row: span 3;
  grid-template-rows: subgrid;
}
CSS
		),
		$lesson(
			'Create controlled horizontal scrolling',
			'Scroll snapping can make a horizontal gallery easier to browse on touch screens. Keep controls available and do not trap keyboard or wheel navigation.',
			array( 'Set a scroll container and snap behavior.', 'Choose a snap alignment for each item.', 'Keep scrolling optional and accessible.' ),
			<<<'CSS'
.lesson-gallery {
  display: grid;
  grid-auto-columns: minmax(80%, 24rem);
  grid-auto-flow: column;
  gap: 1rem;
  overflow-x: auto;
  scroll-snap-type: x proximity;
}

.lesson-gallery article {
  scroll-snap-align: start;
}
CSS,
			'Make a gallery scroll horizontally with a gentle snap at the start of each item.',
			<<<'CSS'
.gallery {
  display: grid;
  grid-auto-columns: minmax(80%, 24rem);
  grid-auto-flow: column;
  gap: 1rem;
  overflow-x: auto;
  scroll-snap-type: x proximity;
}

.gallery > * { scroll-snap-align: start; }
CSS
		),
		$lesson(
			'Respect contrast and forced color modes',
			'Do not rely on color alone to communicate status. Add text or icons and check that important borders and focus indicators remain visible in high-contrast settings.',
			array( 'Pair color with a text label or icon.', 'Avoid removing system outlines.', 'Test forced-colors mode.' ),
			<<<'CSS'
.status-error {
  color: #b42318;
  border-inline-start: 3px solid currentColor;
}

@media (forced-colors: active) {
  .status-error { border-color: CanvasText; }
}
CSS,
			'Keep an error state distinguishable with text and a border when forced colors are active.',
			<<<'CSS'
.error-message {
  color: #b42318;
  border-inline-start: 3px solid currentColor;
}

@media (forced-colors: active) {
  .error-message {
    color: CanvasText;
    border-color: CanvasText;
  }
}
CSS
		),
		$lesson(
			'Prepare a readable print stylesheet',
			'Print styles can remove navigation and decorative backgrounds while preserving the information people need on paper or in a saved PDF.',
			array( 'Hide nonessential interactive controls.', 'Preserve readable color and spacing.', 'Avoid breaking content across important sections.' ),
			<<<'CSS'
@media print {
  .site-nav,
  .cookie-banner,
  .interactive-controls {
    display: none !important;
  }

  article {
    break-inside: avoid;
    color: #000;
    background: #fff;
  }
}
CSS,
			'Hide site navigation in print and keep each short lesson heading with its content.',
			<<<'CSS'
@media print {
  header,
  nav,
  .interactive-controls {
    display: none !important;
  }

  .lesson {
    color: #000;
    background: #fff;
    break-inside: avoid;
  }
}
CSS
		),
	),
	'javascript' => array(
		$lesson(
			'Use closures to keep private state',
			'A closure retains access to variables from the scope where it was created. This can provide a small private state boundary without exposing mutable data globally.',
			array( 'Explain lexical scope.', 'Keep state inside a factory function.', 'Expose only the operations callers need.' ),
			<<<'JS'
function createCounter() {
  let count = 0;
  return {
    increment() { count += 1; },
    value() { return count; },
  };
}
JS,
			'Create a counter that can increment and read its value without exposing the count variable.',
			<<<'JS'
function createCounter(start = 0) {
  let count = start;
  return {
    increment() { count += 1; },
    value() { return count; },
  };
}

const counter = createCounter(2);
counter.increment();
console.log(counter.value());
JS
		),
		$lesson(
			'Transform arrays without mutating them',
			'Array methods such as map, filter, and reduce make data transformations explicit. Prefer creating a new result instead of changing shared input objects in place.',
			array( 'Use map to transform values.', 'Use filter to select values.', 'Return a new object when updating one record.' ),
			<<<'JS'
const updated = courses.map(course =>
  course.id === targetId
    ? { ...course, published: true }
    : course
);
JS,
			'Return a new array with one course marked complete while leaving the source array untouched.',
			<<<'JS'
const updated = courses.map(course =>
  course.id === targetId
    ? { ...course, complete: true }
    : course
);
JS
		),
		$lesson(
			'Build iterable sequences with generators',
			'Generator functions pause at yield and resume when the consumer asks for another value. They are useful for lazy sequences that should not be materialized all at once.',
			array( 'Declare a generator with function*.', 'Yield values on demand.', 'Consume an iterator with for...of.' ),
			<<<'JS'
function* completedCourseIds(courses) {
  for (const course of courses) {
    if (course.complete) yield course.id;
  }
}
JS,
			'Yield the titles of published courses one at a time.',
			<<<'JS'
function* publishedTitles(courses) {
  for (const course of courses) {
    if (course.published) yield course.title;
  }
}

for (const title of publishedTitles(courses)) {
  console.log(title);
}
JS
		),
		$lesson(
			'Coordinate concurrent promises',
			'Promise.all runs independent work concurrently and rejects when one promise rejects. Promise.allSettled waits for every task and reports each outcome separately.',
			array( 'Run independent requests concurrently.', 'Choose all or allSettled based on failure behavior.', 'Handle rejected results explicitly.' ),
			<<<'JS'
const results = await Promise.allSettled([
  fetch("/api/courses"),
  fetch("/api/profile"),
]);

for (const result of results) {
  if (result.status === "rejected") {
    console.error(result.reason);
  }
}
JS,
			'Load course and profile data together, then report which request failed without losing the successful result.',
			<<<'JS'
const [coursesResult, profileResult] = await Promise.allSettled([
  loadCourses(),
  loadProfile(),
]);

if (coursesResult.status === "fulfilled") {
  renderCourses(coursesResult.value);
} else {
  showCourseError();
}

if (profileResult.status === "fulfilled") {
  renderProfile(profileResult.value);
} else {
  showProfileError();
}
JS
		),
		$lesson(
			'Persist small preferences safely',
			'Web storage is synchronous and can be unavailable or contain invalid data. Store small, non-sensitive preferences and handle parse and access errors.',
			array( 'Store serializable values as JSON.', 'Handle malformed stored data.', 'Never store passwords or secrets in browser storage.' ),
			<<<'JS'
function readPreferences() {
  try {
    return JSON.parse(localStorage.getItem("preferences") || "{}");
  } catch (error) {
    console.warn("Preferences could not be read", error);
    return {};
  }
}
JS,
			'Save and load a non-sensitive theme preference while handling storage errors.',
			<<<'JS'
function saveTheme(theme) {
  try {
    localStorage.setItem("theme", theme);
  } catch (error) {
    console.warn("Theme preference could not be saved", error);
  }
}

function readTheme() {
  try {
    return localStorage.getItem("theme") || "system";
  } catch (error) {
    console.warn("Theme preference could not be read", error);
    return "system";
  }
}
JS
		),
		$lesson(
			'Communicate with custom events',
			'Custom events let independent parts of an interface communicate without importing each other. Keep event names and detail payloads documented and predictable.',
			array( 'Create a CustomEvent with a detail payload.', 'Dispatch it from a meaningful target.', 'Listen at the component boundary that owns the response.' ),
			<<<'JS'
const event = new CustomEvent("course:saved", {
  detail: { courseId: "html-advanced" },
});
document.dispatchEvent(event);
JS,
			'Dispatch a lesson-completed event with a lesson ID and respond to it.',
			<<<'JS'
document.addEventListener("lesson:completed", event => {
  showCompletionMessage(event.detail.lessonId);
});

document.dispatchEvent(new CustomEvent("lesson:completed", {
  detail: { lessonId: "accessible-tables" },
}));
JS
		),
		$lesson(
			'Process forms with FormData',
			'FormData reads successful controls from a form and avoids manually querying each field. Validate values before sending them to an endpoint.',
			array( 'Construct FormData from a form.', 'Read and normalize submitted values.', 'Check validity before processing.' ),
			<<<'JS'
const form = document.querySelector("#enrollment");
form.addEventListener("submit", event => {
  event.preventDefault();
  if (!form.reportValidity()) return;

  const data = new FormData(form);
  console.log(data.get("email"));
});
JS,
			'Read a validated email and course ID from a form submission.',
			<<<'JS'
const form = document.querySelector("#enrollment");

form.addEventListener("submit", event => {
  event.preventDefault();
  if (!form.reportValidity()) return;

  const data = new FormData(form);
  const email = String(data.get("email") || "").trim();
  const courseId = String(data.get("courseId") || "");
  submitEnrollment({ email, courseId });
});
JS
		),
		$lesson(
			'Debounce rapidly repeated input',
			'Debouncing waits until input has paused before running expensive work. Clear the previous timer each time a new event arrives.',
			array( 'Keep one timer between input events.', 'Cancel the previous timer before scheduling another.', 'Use a delay appropriate to the task.' ),
			<<<'JS'
let searchTimer;

function onSearchInput(query) {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => searchCourses(query), 250);
}
JS,
			'Debounce a search input and cancel its pending timer when the page is removed.',
			<<<'JS'
let searchTimer;

function onSearchInput(query) {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => searchCourses(query.trim()), 250);
}

function cleanupSearch() {
  clearTimeout(searchTimer);
}
JS
		),
		$lesson(
			'Move CPU-heavy work to a web worker',
			'A web worker runs JavaScript away from the main UI thread. Send serializable messages and return results rather than trying to access the document from the worker.',
			array( 'Create a worker from a separate script.', 'Send data with postMessage.', 'Handle worker results and failures.' ),
			<<<'JS'
const worker = new Worker("/assets/count-worker.js");
worker.addEventListener("message", event => {
  renderCount(event.data);
});
worker.postMessage({ items: largeList });
JS,
			'Create a worker that counts a list of items and returns the count.',
			<<<'JS'
// count-worker.js
self.addEventListener("message", event => {
  const count = event.data.items.length;
  self.postMessage({ count });
});

// app.js
const worker = new Worker("/assets/count-worker.js");
worker.addEventListener("message", event => renderCount(event.data.count));
worker.postMessage({ items: largeList });
JS
		),
		$lesson(
			'Test pure functions with assertions',
			'Pure functions are easy to test because the same input produces the same output without network, DOM, or database setup. Cover normal and boundary cases.',
			array( 'Keep transformation logic independent of browser state.', 'Assert expected output.', 'Test edge cases and invalid input.' ),
			<<<'JS'
import assert from "node:assert/strict";

function normalizeQuery(value) {
  return value.trim().toLowerCase();
}

assert.equal(normalizeQuery("  HTML "), "html");
JS,
			'Test that an empty query normalizes to an empty string and mixed case becomes lowercase.',
			<<<'JS'
import assert from "node:assert/strict";

function normalizeQuery(value) {
  return value.trim().toLowerCase();
}

assert.equal(normalizeQuery("  HTML "), "html");
assert.equal(normalizeQuery(""), "");
JS
		),
	),
	'python' => array(
		$lesson(
			'Model records with dataclasses',
			'Dataclasses generate common methods for classes that primarily store data. Type annotations document the expected shape and make refactoring easier.',
			array( 'Declare a dataclass for a domain record.', 'Use immutable defaults safely.', 'Add derived behavior as methods or properties.' ),
			<<<'PYTHON'
from dataclasses import dataclass

@dataclass
class Course:
    title: str
    duration_minutes: int
    published: bool = False
PYTHON,
			'Add a property that reports whether a course has a positive duration.',
			<<<'PYTHON'
from dataclasses import dataclass

@dataclass
class Course:
    title: str
    duration_minutes: int
    published: bool = False

    @property
    def has_duration(self) -> bool:
        return self.duration_minutes > 0
PYTHON
		),
		$lesson(
			'Use type hints for reusable functions',
			'Type hints communicate the values a function accepts and returns. They do not enforce types at runtime, so validate untrusted input separately.',
			array( 'Annotate parameters and return values.', 'Use standard collection types.', 'Keep runtime validation where external input enters.' ),
			<<<'PYTHON'
def published_titles(courses: list[dict[str, object]]) -> list[str]:
    return [
        str(course["title"])
        for course in courses
        if course["published"]
    ]
PYTHON,
			'Annotate a function that returns the titles from a list of course dictionaries.',
			<<<'PYTHON'
def course_titles(courses: list[dict[str, str]]) -> list[str]:
    return [course["title"] for course in courses]
PYTHON
		),
		$lesson(
			'Implement an iterator protocol',
			'An iterator produces one value at a time and remembers where it is. Use iterables to make APIs work naturally with for loops.',
			array( 'Distinguish an iterable from an iterator.', 'Use iter and next when needed.', 'Prefer generators for simple lazy iteration.' ),
			<<<'PYTHON'
def course_titles(courses):
    for course in courses:
        yield course["title"]
PYTHON,
			'Write a generator that yields only titles from published courses.',
			<<<'PYTHON'
def published_course_titles(courses):
    for course in courses:
        if course["published"]:
            yield course["title"]
PYTHON
		),
		$lesson(
			'Create a context manager for cleanup',
			'Context managers ensure cleanup happens when a block exits, including when an exception is raised. Use the contextlib helper for simple setup and cleanup.',
			array( 'Use a context manager around a resource.', 'Guarantee cleanup in a finally block.', 'Keep exceptions visible unless they are handled.' ),
			<<<'PYTHON'
from contextlib import contextmanager

@contextmanager
def opened_course(path):
    file = open(path, encoding="utf-8")
    try:
        yield file
    finally:
        file.close()
PYTHON,
			'Create a context manager that opens a UTF-8 text file and closes it reliably.',
			<<<'PYTHON'
from contextlib import contextmanager

@contextmanager
def open_text(path):
    file = open(path, encoding="utf-8")
    try:
        yield file
    finally:
        file.close()
PYTHON
		),
		$lesson(
			'Build paths with pathlib',
			'pathlib represents filesystem paths with objects and joins path segments in a platform-aware way. Check existence and file type before reading.',
			array( 'Compose paths with the slash operator.', 'Check whether a path is a file.', 'Read text with an explicit encoding.' ),
			<<<'PYTHON'
from pathlib import Path

path = Path("data") / "courses.json"
if path.is_file():
    text = path.read_text(encoding="utf-8")
PYTHON,
			'Load a JSON file from a data directory and raise a clear error if it is missing.',
			<<<'PYTHON'
from pathlib import Path

path = Path("data") / "courses.json"
if not path.is_file():
    raise FileNotFoundError(f"Course file not found: {path}")

text = path.read_text(encoding="utf-8")
PYTHON
		),
		$lesson(
			'Use structured logging',
			'Logging records diagnostic events with levels and context. Configure it at the application boundary and avoid logging passwords, tokens, or other sensitive values.',
			array( 'Use the standard logging module.', 'Choose an appropriate severity level.', 'Include useful context without secrets.' ),
			<<<'PYTHON'
import logging

logger = logging.getLogger(__name__)
logger.info("Loaded %d courses", course_count)
PYTHON,
			'Log an error when course data cannot be parsed without including private user information.',
			<<<'PYTHON'
import logging

logger = logging.getLogger(__name__)

try:
    courses = load_courses("courses.json")
except ValueError:
    logger.exception("Could not load course catalog")
    raise
PYTHON
		),
		$lesson(
			'Read and write CSV files',
			'The csv module handles quoting and delimiters more reliably than splitting lines manually. Use newline="" when opening CSV files.',
			array( 'Use DictReader for named columns.', 'Open files with newline="".', 'Validate required columns before processing rows.' ),
			<<<'PYTHON'
import csv

with open("courses.csv", newline="", encoding="utf-8") as file:
    rows = csv.DictReader(file)
    for row in rows:
        print(row["title"])
PYTHON,
			'Write course titles and durations with a header row.',
			<<<'PYTHON'
import csv

with open("course-summary.csv", "w", newline="", encoding="utf-8") as file:
    writer = csv.DictWriter(file, fieldnames=["title", "minutes"])
    writer.writeheader()
    writer.writerow({"title": "Advanced Python", "minutes": 240})
PYTHON
		),
		$lesson(
			'Build command-line tools with argparse',
			'argparse provides help text, argument conversion, and validation for command-line programs. Parse arguments at the application entry point.',
			array( 'Declare named command-line options.', 'Choose a type and default for each option.', 'Keep parsing separate from reusable business logic.' ),
			<<<'PYTHON'
import argparse

parser = argparse.ArgumentParser()
parser.add_argument("--limit", type=int, default=10)
args = parser.parse_args()
print(args.limit)
PYTHON,
			'Add a required path argument and a numeric limit option.',
			<<<'PYTHON'
import argparse

parser = argparse.ArgumentParser(description="List course records")
parser.add_argument("path", help="Path to the course data file")
parser.add_argument("--limit", type=int, default=10)
args = parser.parse_args()

print(args.path, args.limit)
PYTHON
		),
		$lesson(
			'Define and raise domain exceptions',
			'Custom exceptions let callers distinguish expected domain failures from unrelated runtime errors. Catch them at the layer that can respond meaningfully.',
			array( 'Create an exception with a descriptive name.', 'Raise it when a domain rule is violated.', 'Catch only errors the caller can handle.' ),
			<<<'PYTHON'
class CourseNotFoundError(LookupError):
    pass

def require_course(courses, course_id):
    if course_id not in courses:
        raise CourseNotFoundError(course_id)
PYTHON,
			'Raise a specific exception when a course ID does not exist.',
			<<<'PYTHON'
class CourseNotFoundError(LookupError):
    pass

def require_course(courses, course_id):
    try:
        return courses[course_id]
    except KeyError as error:
        raise CourseNotFoundError(course_id) from error
PYTHON
		),
		$lesson(
			'Run independent tasks with asyncio',
			'asyncio is useful for concurrent I/O-bound work. Await tasks and handle their exceptions; it does not make CPU-heavy work faster by itself.',
			array( 'Declare asynchronous functions with async def.', 'Await asynchronous operations.', 'Gather independent tasks concurrently.' ),
			<<<'PYTHON'
import asyncio

async def load_catalog():
    return await fetch_catalog()

asyncio.run(load_catalog())
PYTHON,
			'Load a course list and profile concurrently using asyncio.gather.',
			<<<'PYTHON'
import asyncio

async def load_dashboard():
    courses, profile = await asyncio.gather(
        fetch_courses(),
        fetch_profile(),
    )
    return {"courses": courses, "profile": profile}

asyncio.run(load_dashboard())
PYTHON
		),
	),
	'php' => array(
		$lesson(
			'Organize classes with Composer autoloading',
			'Composer maps namespaces to source directories so application classes load without a chain of manual require statements.',
			array( 'Use a project namespace.', 'Map namespaces with PSR-4.', 'Regenerate the autoloader after configuration changes.' ),
			<<<'JSON'
{
  "autoload": {
    "psr-4": {
      "App\\": "src/"
    }
  }
}
JSON,
			'Place App\\Courses\\Course in src/Courses/Course.php and load the Composer autoloader.',
			<<<'PHP'
<?php
require __DIR__ . '/vendor/autoload.php';

use App\Courses\Course;

$course = new Course('Advanced PHP');
PHP
		),
		$lesson(
			'Handle exceptions at the right boundary',
			'Throw exceptions when a function cannot meet its contract, then catch a specific exception where the application can show a useful response.',
			array( 'Use a specific exception type.', 'Keep lower-level functions focused.', 'Avoid hiding unexpected failures.' ),
			<<<'PHP'
<?php
function requireCourse(array $courses, int $id): array
{
    if (!isset($courses[$id])) {
        throw new OutOfBoundsException('Course not found.');
    }
    return $courses[$id];
}
PHP,
			'Catch the missing-course exception at a request boundary and return a not-found response.',
			<<<'PHP'
<?php
try {
    $course = requireCourse($courses, $courseId);
} catch (OutOfBoundsException $error) {
    http_response_code(404);
    echo 'Course not found.';
    return;
}
PHP
		),
		$lesson(
			'Protect state-changing forms with CSRF tokens',
			'A CSRF token ties a form submission to a session the application issued. Compare tokens safely and reject the request before changing state if the token is missing or invalid.',
			array( 'Generate an unpredictable token for the session.', 'Include the token in the form.', 'Validate it before processing the request.' ),
			<<<'PHP'
<?php
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && (!is_string($_POST['csrf'] ?? null)
        || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403);
    exit('Invalid form token.');
}
PHP,
			'Add the session token as a hidden input and compare the submitted value before saving.',
			<<<'PHP'
<?php
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && (!is_string($_POST['csrf'] ?? null)
        || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403);
    exit('Invalid form token.');
}
?>
<form method="post">
  <input type="hidden" name="csrf"
         value="<?php echo htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8'); ?>">
  <button type="submit">Save course</button>
</form>
PHP
		),
		$lesson(
			'Paginate query results safely',
			'Limit and offset let an application show a page of records at a time. Clamp user-provided values and bind them as integers.',
			array( 'Validate page size and page number.', 'Bind pagination values as integers.', 'Use a stable order for repeatable pages.' ),
			<<<'PHP'
<?php
$limit = min(max((int) $requestedLimit, 1), 50);
$page = max((int) $requestedPage, 1);
$offset = ($page - 1) * $limit;

$query = $pdo->prepare(
    'SELECT id, title FROM courses ORDER BY id LIMIT :limit OFFSET :offset'
);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->bindValue(':offset', $offset, PDO::PARAM_INT);
$query->execute();
PHP,
			'Clamp the page size to 25 and fetch the third page in ascending ID order.',
			<<<'PHP'
<?php
$limit = 25;
$page = max((int) $requestedPage, 1);
$offset = ($page - 1) * $limit;

$query = $pdo->prepare(
    'SELECT id, title FROM courses ORDER BY id LIMIT :limit OFFSET :offset'
);
$query->bindValue(':limit', $limit, PDO::PARAM_INT);
$query->bindValue(':offset', $offset, PDO::PARAM_INT);
$query->execute();
PHP
		),
		$lesson(
			'Return JSON with explicit error handling',
			'JSON APIs should set a content type and use JSON encoding that reports errors. Do not mix warning output or HTML into a JSON response.',
			array( 'Set the response content type.', 'Encode data with error reporting.', 'Return an appropriate status for failures.' ),
			<<<'PHP'
<?php
header('Content-Type: application/json; charset=utf-8');

try {
    echo json_encode($payload, JSON_THROW_ON_ERROR);
} catch (JsonException $error) {
    http_response_code(500);
    echo '{"error":"Response could not be encoded."}';
}
PHP,
			'Return a JSON object with a course list and handle encoding errors.',
			<<<'PHP'
<?php
header('Content-Type: application/json; charset=utf-8');

try {
    echo json_encode(
        ['courses' => $courses],
        JSON_THROW_ON_ERROR
    );
} catch (JsonException $error) {
    http_response_code(500);
    echo '{"error":"Response could not be encoded."}';
}
PHP
		),
		$lesson(
			'Hash passwords with the password API',
			'Passwords should be stored as one-way hashes, never as plain text or reversible encryption. Use PHP password_hash and password_verify.',
			array( 'Hash passwords before storage.', 'Verify a submitted password against the stored hash.', 'Use the API defaults so algorithms can be upgraded.' ),
			<<<'PHP'
<?php
$hash = password_hash($password, PASSWORD_DEFAULT);

if (password_verify($submittedPassword, $hash)) {
    echo 'Credentials accepted.';
}
PHP,
			'Create a password hash at registration and verify a later login attempt.',
			<<<'PHP'
<?php
function createPasswordHash(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function passwordMatches(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}
PHP
		),
		$lesson(
			'Configure secure session cookies',
			'Session cookies should be inaccessible to JavaScript, sent only over HTTPS, and protected against cross-site requests where compatible with the application.',
			array( 'Set cookie options before starting a session.', 'Enable Secure on HTTPS deployments.', 'Regenerate the session ID after authentication.' ),
			<<<'PHP'
<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Lax',
]);
session_start();
PHP,
			'Configure a production HTTPS session and regenerate its ID after successful login.',
			<<<'PHP'
<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => true,
    'samesite' => 'Lax',
]);
session_start();

if ($authenticated) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}
PHP
		),
		$lesson(
			'Stream large files without loading them all',
			'Streams process files incrementally and avoid reading a large file fully into memory. Check file operations and surface failures rather than pretending they succeeded.',
			array( 'Open a file in a streaming mode.', 'Check for open and read failures.', 'Close resources when processing finishes.' ),
			<<<'PHP'
<?php
$handle = fopen($path, 'rb');
if ($handle === false) {
    throw new RuntimeException('Could not open course export.');
}

try {
    while (($line = fgets($handle)) !== false) {
        processLine($line);
    }
} finally {
    fclose($handle);
}
PHP,
			'Read a text export line by line and report an explicit error if it cannot be opened.',
			<<<'PHP'
<?php
$handle = fopen($path, 'rb');
if ($handle === false) {
    throw new RuntimeException('Could not open export.');
}

try {
    while (($line = fgets($handle)) !== false) {
        processLine($line);
    }
    if (!feof($handle)) {
        throw new RuntimeException('Could not read export.');
    }
} finally {
    fclose($handle);
}
PHP
		),
		$lesson(
			'Write focused tests with PHPUnit',
			'Unit tests verify behavior at a small boundary and make refactoring safer. Test both a typical result and important invalid input.',
			array( 'Test a function through its public behavior.', 'Cover normal and edge cases.', 'Keep each test focused on one expectation.' ),
			<<<'PHP'
<?php
use PHPUnit\Framework\TestCase;

final class SlugTest extends TestCase
{
    public function testCreatesUrlSafeSlug(): void
    {
        self::assertSame('advanced-php', slugify('Advanced PHP'));
    }
}
PHP,
			'Add a test that confirms blank course titles are rejected.',
			<<<'PHP'
<?php
use PHPUnit\Framework\TestCase;

final class SlugTest extends TestCase
{
    public function testRejectsBlankTitle(): void
    {
        $this->expectException(InvalidArgumentException::class);
        slugify('   ');
    }
}
PHP
		),
		$lesson(
			'Load configuration from the environment',
			'Environment variables keep deployment-specific settings out of source control. Validate required values at startup and do not silently substitute production secrets.',
			array( 'Read configuration from the environment.', 'Fail clearly when required values are missing.', 'Keep secrets out of logs and version control.' ),
			<<<'PHP'
<?php
$databaseHost = getenv('DB_HOST');
if ($databaseHost === false || $databaseHost === '') {
    throw new RuntimeException('DB_HOST must be configured.');
}
PHP,
			'Read the database name and fail with a clear startup error if it is missing.',
			<<<'PHP'
<?php
$databaseName = getenv('DB_NAME');
if ($databaseName === false || $databaseName === '') {
    throw new RuntimeException('DB_NAME must be configured.');
}

$dsn = 'mysql:host=' . $databaseHost . ';dbname=' . $databaseName . ';charset=utf8mb4';
PHP
		),
	),
	'mysql' => array(
		$lesson(
			'Summarize records with aggregates',
			'Aggregate functions summarize groups of rows. GROUP BY defines the groups, and HAVING filters the results after aggregation.',
			array( 'Group rows by a meaningful key.', 'Use COUNT or SUM to summarize each group.', 'Use HAVING for aggregate filters.' ),
			<<<'SQL'
SELECT course_id, COUNT(*) AS lesson_count
FROM lessons
WHERE published = 1
GROUP BY course_id
HAVING COUNT(*) >= 3
ORDER BY lesson_count DESC;
SQL,
			'Count published lessons for each course and show courses with at least two.',
			<<<'SQL'
SELECT course_id, COUNT(*) AS lesson_count
FROM lessons
WHERE published = 1
GROUP BY course_id
HAVING COUNT(*) >= 2
ORDER BY lesson_count DESC;
SQL
		),
		$lesson(
			'Break complex queries into common table expressions',
			'A common table expression names an intermediate result and can make a multi-step query easier to read. Keep each CTE focused and verify its row counts.',
			array( 'Declare a CTE with WITH.', 'Give intermediate values clear names.', 'Join the CTE to related records.' ),
			<<<'SQL'
WITH published_counts AS (
  SELECT course_id, COUNT(*) AS lesson_count
  FROM lessons
  WHERE published = 1
  GROUP BY course_id
)
SELECT c.title, p.lesson_count
FROM courses AS c
JOIN published_counts AS p ON p.course_id = c.id;
SQL,
			'List published courses and their published lesson counts using a CTE.',
			<<<'SQL'
WITH published_counts AS (
  SELECT course_id, COUNT(*) AS lesson_count
  FROM lessons
  WHERE published = 1
  GROUP BY course_id
)
SELECT c.id, c.title, p.lesson_count
FROM courses AS c
JOIN published_counts AS p ON p.course_id = c.id
WHERE c.published = 1
ORDER BY c.title;
SQL
		),
		$lesson(
			'Rank rows with window functions',
			'Window functions calculate values across related rows while keeping each row in the result. PARTITION BY resets the calculation for each group.',
			array( 'Use OVER to define a window.', 'Partition results by a group key.', 'Order rows for ranking or running totals.' ),
			<<<'SQL'
SELECT course_id, title, position,
       ROW_NUMBER() OVER (
         PARTITION BY course_id ORDER BY position
       ) AS lesson_number
FROM lessons;
SQL,
			'Number lessons within each course according to their position.',
			<<<'SQL'
SELECT course_id, title,
       ROW_NUMBER() OVER (
         PARTITION BY course_id
         ORDER BY position, id
       ) AS lesson_number
FROM lessons
WHERE published = 1;
SQL
		),
		$lesson(
			'Paginate large tables with keyset pagination',
			'Offset pagination can become expensive at large page numbers. Keyset pagination continues after the last seen unique key and works best with a supporting index.',
			array( 'Use a stable unique ordering.', 'Continue after the last returned key.', 'Index the cursor columns.' ),
			<<<'SQL'
SELECT id, title
FROM courses
WHERE id > :last_seen_id
ORDER BY id
LIMIT 20;
SQL,
			'Fetch the next ten courses after the last seen ID and explain why the primary key already supports this lookup.',
			<<<'SQL'
SELECT id, title
FROM courses
WHERE id > :last_seen_id
ORDER BY id
LIMIT 10;

-- The primary key on id already provides an index for this cursor.
SQL
		),
		$lesson(
			'Make concurrent updates safely',
			'Transactions and row locks help protect decisions based on current data. Keep transactions short, check affected rows, and roll back if a required condition fails.',
			array( 'Lock a row before making a dependent decision.', 'Check whether a conditional update succeeded.', 'Commit all related changes together.' ),
			<<<'SQL'
START TRANSACTION;

SELECT available
FROM course_seats
WHERE course_id = 12
FOR UPDATE;

UPDATE course_seats
SET available = available - 1
WHERE course_id = 12 AND available > 0;

COMMIT;
SQL,
			'Lock a seat row, decrement only when seats remain, and commit only if one row changed.',
			<<<'SQL'
START TRANSACTION;

SELECT available
FROM course_seats
WHERE course_id = 12
FOR UPDATE;

UPDATE course_seats
SET available = available - 1
WHERE course_id = 12 AND available > 0;

-- Application checks ROW_COUNT(); if it is not 1, issue ROLLBACK.
COMMIT;
SQL
		),
		$lesson(
			'Insert or update with an upsert',
			'An upsert handles a unique-key conflict with an update. Define the unique key that identifies the record and update only the fields that should change.',
			array( 'Use a unique constraint for record identity.', 'Use ON DUPLICATE KEY UPDATE for a conflict.', 'Avoid overwriting fields unintentionally.' ),
			<<<'SQL'
INSERT INTO course_progress (user_id, course_id, percent)
VALUES (42, 12, 25)
ON DUPLICATE KEY UPDATE
  percent = GREATEST(percent, VALUES(percent));
SQL,
			'Store progress per user and course and preserve the higher completed percentage.',
			<<<'SQL'
ALTER TABLE course_progress
  ADD UNIQUE KEY uq_progress_user_course (user_id, course_id);

INSERT INTO course_progress (user_id, course_id, percent)
VALUES (42, 12, 60)
ON DUPLICATE KEY UPDATE
  percent = GREATEST(percent, VALUES(percent));
SQL
		),
		$lesson(
			'Store and query dates consistently',
			'Choose DATE for calendar dates and DATETIME or TIMESTAMP for moments in time. Store and compare times consistently, commonly using UTC at application boundaries.',
			array( 'Choose a type that matches the data meaning.', 'Use explicit date ranges for filtering.', 'Avoid wrapping indexed columns in functions when possible.' ),
			<<<'SQL'
SELECT id, title, published_at
FROM courses
WHERE published_at >= '2026-01-01 00:00:00'
  AND published_at <  '2027-01-01 00:00:00'
ORDER BY published_at;
SQL,
			'Find courses published during one month with a half-open date interval.',
			<<<'SQL'
SELECT id, title, published_at
FROM courses
WHERE published_at >= '2026-05-01 00:00:00'
  AND published_at <  '2026-06-01 00:00:00'
ORDER BY published_at;
SQL
		),
		$lesson(
			'Query JSON fields selectively',
			'JSON columns are useful for flexible attributes, but frequently filtered values often belong in normal indexed columns. Validate JSON shape in the application.',
			array( 'Use JSON functions to extract a value.', 'Keep core relationships in relational columns.', 'Index frequently queried attributes appropriately.' ),
			<<<'SQL'
SELECT id, title,
       JSON_UNQUOTE(JSON_EXTRACT(metadata, '$.level')) AS level
FROM courses
WHERE JSON_UNQUOTE(JSON_EXTRACT(metadata, '$.level')) = 'advanced';
SQL,
			'Read the language field from course metadata for HTML courses.',
			<<<'SQL'
SELECT id, title
FROM courses
WHERE JSON_UNQUOTE(JSON_EXTRACT(metadata, '$.language')) = 'HTML';
SQL
		),
		$lesson(
			'Enforce domain rules with constraints',
			'Database constraints protect data even when multiple application paths write to the same table. Use NOT NULL, UNIQUE, foreign keys, and supported CHECK constraints.',
			array( 'Enforce required values in the schema.', 'Prevent invalid ranges with CHECK.', 'Keep related IDs protected by foreign keys.' ),
			<<<'SQL'
CREATE TABLE course_progress (
  user_id BIGINT NOT NULL,
  course_id BIGINT NOT NULL,
  percent TINYINT NOT NULL,
  CHECK (percent BETWEEN 0 AND 100),
  PRIMARY KEY (user_id, course_id),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
SQL,
			'Require progress to stay between zero and one hundred and allow only one record per user and course.',
			<<<'SQL'
CREATE TABLE course_progress (
  user_id BIGINT NOT NULL,
  course_id BIGINT NOT NULL,
  percent TINYINT NOT NULL DEFAULT 0,
  CHECK (percent BETWEEN 0 AND 100),
  PRIMARY KEY (user_id, course_id),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
SQL
		),
		$lesson(
			'Measure query performance with execution plans',
			'EXPLAIN shows how MySQL intends to execute a query. EXPLAIN ANALYZE runs the query and reports actual timing, so use it carefully with representative, safe queries.',
			array( 'Inspect access methods and chosen indexes.', 'Compare estimated and actual row counts.', 'Optimize based on measured workload.' ),
			<<<'SQL'
EXPLAIN
SELECT id, title
FROM lessons
WHERE course_id = 12 AND published = 1
ORDER BY position;
SQL,
			'Inspect the plan for published lessons in a course ordered by position.',
			<<<'SQL'
EXPLAIN ANALYZE
SELECT id, title
FROM lessons
WHERE course_id = 12 AND published = 1
ORDER BY position;
SQL
		),
	),
	'git-github' => array(
		$lesson(
			'Read history as a graph',
			'The log graph shows commits, branches, and merge points. Narrow history by path when tracking how a particular file changed.',
			array( 'Read commit IDs and branch labels.', 'Visualize merges with a graph.', 'Limit history to a relevant path.' ),
			<<<'GIT'
git log --oneline --graph --decorate --all
git log --oneline -- src/search.js
GIT,
			'Show a compact graph for all branches and then inspect history for one file.',
			<<<'GIT'
git log --oneline --graph --decorate --all
git log --oneline --follow -- src/course-search.js
GIT
		),
		$lesson(
			'Stage part of a file interactively',
			'Interactive staging lets a commit contain only selected hunks from a larger edit. Review the staged diff afterward to ensure the commit stays coherent.',
			array( 'Stage selected hunks with git add -p.', 'Review staged and unstaged changes separately.', 'Commit a focused unit of work.' ),
			<<<'GIT'
git add -p src/search.js
git diff --cached
git diff
GIT,
			'Stage only the validation change from a file that also includes an unrelated style edit.',
			<<<'GIT'
git add -p src/search.js
# Select only the validation hunk.
git diff --cached
git diff
git commit -m "Validate course search input"
GIT
		),
		$lesson(
			'Apply one commit with cherry-pick',
			'Cherry-pick copies the change introduced by a commit onto the current branch. Inspect the commit first and use it when the change is appropriate for both lines of work.',
			array( 'Inspect a commit before applying it.', 'Cherry-pick onto the intended branch.', 'Resolve conflicts and verify the resulting commit.' ),
			<<<'GIT'
git show --stat <commit-id>
git switch release
git cherry-pick <commit-id>
GIT,
			'Apply one reviewed bug fix commit to a release branch.',
			<<<'GIT'
git show --stat <fix-commit>
git switch release
git cherry-pick <fix-commit>
git show --stat HEAD
GIT
		),
		$lesson(
			'Undo a shared change with revert',
			'Revert creates a new commit that reverses an earlier change. It is generally safer than rewriting history when the commit has already been shared.',
			array( 'Identify the commit to undo.', 'Create a reversing commit with git revert.', 'Review and test the result before pushing.' ),
			<<<'GIT'
git show --stat <commit-id>
git revert <commit-id>
git show --stat HEAD
GIT,
			'Revert a reviewed commit that introduced a regression without removing shared history.',
			<<<'GIT'
git log --oneline -5
git revert <regression-commit>
git diff HEAD~1..HEAD
git push origin main
GIT
		),
		$lesson(
			'Rebase a private feature branch',
			'Rebasing replays your commits on a newer base and creates a linear history. Rebase only work that is private to you; coordinate before rewriting commits others use.',
			array( 'Fetch current remote references.', 'Rebase a private branch onto its base.', 'Continue or safely abort a conflicted rebase.' ),
			<<<'GIT'
git fetch origin
git switch feature/course-search
git rebase origin/main
GIT,
			'Update a private feature branch and know how to stop if a conflict is unclear.',
			<<<'GIT'
git fetch origin
git switch feature/course-search
git rebase origin/main

# After resolving and testing each conflict:
git add src/search.js
git rebase --continue

# If you need to stop and return to the pre-rebase state:
git rebase --abort
GIT
		),
		$lesson(
			'Save unfinished work with a stash',
			'A stash temporarily stores working-tree changes so you can switch tasks. Apply it when ready, inspect the restored changes, and remove the stash only after confirming the work is safe.',
			array( 'Save tracked and untracked changes intentionally.', 'Apply a stash to the intended branch.', 'Verify the restored work before cleanup.' ),
			<<<'GIT'
git stash push --include-untracked -m "WIP course search"
git switch main
GIT,
			'Save unfinished work, return to its branch later, and restore it without immediately deleting the stash.',
			<<<'GIT'
git stash push --include-untracked -m "WIP course search"
git switch feature/course-search
git stash list
git stash apply stash@{0}
git status --short
GIT
		),
		$lesson(
			'Find a regression with bisect',
			'Bisect performs a binary search through commit history to find the change that introduced a bug. Mark known-good and known-bad revisions, then test each candidate.',
			array( 'Choose a known-good and known-bad commit.', 'Test each candidate revision.', 'Finish the bisect session when a cause is found.' ),
			<<<'GIT'
git bisect start
git bisect bad HEAD
git bisect good <known-good-commit>
GIT,
			'Use bisect to locate when a failing search test first appeared.',
			<<<'GIT'
git bisect start
git bisect bad HEAD
git bisect good <last-known-good-commit>

# Run the search test at each selected revision and mark it:
git bisect good
# or:
git bisect bad

git bisect reset
GIT
		),
		$lesson(
			'Create and inspect release tags',
			'Annotated tags include metadata and are useful for releases. Verify the commit a tag points to before publishing it.',
			array( 'Create an annotated tag.', 'Inspect the tag and target commit.', 'Push a tag explicitly when ready.' ),
			<<<'GIT'
git tag -a v2.1.0 -m "Release 2.1.0"
git show v2.1.0
GIT,
			'Tag the tested release commit and publish only that tag.',
			<<<'GIT'
git tag -a v2.2.0 <tested-commit> -m "Release 2.2.0"
git show --no-patch v2.2.0
git push origin v2.2.0
GIT
		),
		$lesson(
			'Ignore generated files correctly',
			'Git ignore rules affect untracked files; they do not stop tracking files already committed. Keep generated output out of source control without deleting local copies.',
			array( 'Add generated paths to .gitignore.', 'Check whether a file is already tracked.', 'Remove tracked generated paths from the index when appropriate.' ),
			<<<'GIT'
# .gitignore
/build/
*.cache
GIT,
			'Ignore a build directory and stop tracking its generated files while keeping local files.',
			<<<'GIT'
# Add this rule to .gitignore:
/build/

# Remove existing build files from the index, not the working tree:
git rm -r --cached build/
git status --short
git commit -m "Ignore generated build output"
GIT
		),
		$lesson(
			'Recover a commit reference with reflog',
			'The reflog records recent movements of local branch references. Use it to find a commit and create a named rescue branch before continuing investigation.',
			array( 'Inspect recent local reference movements.', 'Identify the commit to recover.', 'Create a rescue branch before changing history.' ),
			<<<'GIT'
git reflog --date=relative
git branch rescue/course-search <commit-id>
GIT,
			'Find a recent commit that is no longer on the current branch and preserve it with a rescue branch.',
			<<<'GIT'
git reflog --date=relative
git show --stat <reflog-commit>
git branch rescue/course-search <reflog-commit>
git log --oneline rescue/course-search -3
GIT
		),
	),
	'react' => array(
		$lesson(
			'Keep effect dependencies complete',
			'Effects synchronize a component with external systems. Include every reactive value used by an effect so it runs with current data, and clean up subscriptions or requests.',
			array( 'Use effects for synchronization, not derived values.', 'Include values referenced by the effect.', 'Return cleanup for subscriptions and timers.' ),
			<<<'JSX'
useEffect(() => {
  const connection = connectToCourse(courseId);
  return () => connection.disconnect();
}, [courseId]);
JSX,
			'Subscribe to updates for the current course and disconnect when the course changes.',
			<<<'JSX'
useEffect(() => {
  const subscription = subscribeToCourse(courseId, updateCourse);
  return () => subscription.unsubscribe();
}, [courseId]);
JSX
		),
		$lesson(
			'Manage related state with a reducer',
			'useReducer centralizes transitions when several state values change together. Keep the reducer pure and return a new state object for each action.',
			array( 'Represent actions with clear types.', 'Keep reducers free of side effects.', 'Return a new state for each transition.' ),
			<<<'JSX'
function reducer(state, action) {
  switch (action.type) {
    case "loaded":
      return { status: "ready", courses: action.courses };
    case "failed":
      return { status: "error", courses: [] };
    default:
      return state;
  }
}
JSX,
			'Add a loading action that resets the status while preserving the empty course list.',
			<<<'JSX'
function reducer(state, action) {
  switch (action.type) {
    case "loading":
      return { status: "loading", courses: [] };
    case "loaded":
      return { status: "ready", courses: action.courses };
    case "failed":
      return { status: "error", courses: [] };
    default:
      return state;
  }
}
JSX
		),
		$lesson(
			'Share stable values with context',
			'Context passes a value through a component subtree without threading the same prop through every intermediate component. Keep providers close to the components that need them.',
			array( 'Create a context with a meaningful default.', 'Provide the value at the appropriate tree boundary.', 'Read context in the consuming component.' ),
			<<<'JSX'
import { createContext, useContext } from "react";

const ThemeContext = createContext("light");

function CourseTitle() {
  const theme = useContext(ThemeContext);
  return <h2 data-theme={theme}>Course catalog</h2>;
}
JSX,
			'Provide a dark theme to a course panel and read it in a nested heading.',
			<<<'JSX'
import { createContext, useContext } from "react";

const ThemeContext = createContext("light");

function CourseTitle() {
  const theme = useContext(ThemeContext);
  return <h2 data-theme={theme}>Advanced courses</h2>;
}

function App() {
  return (
    <ThemeContext.Provider value="dark">
      <CourseTitle />
    </ThemeContext.Provider>
  );
}
JSX
		),
		$lesson(
			'Extract reusable behavior into a custom hook',
			'Custom hooks share stateful behavior while each caller still gets its own hook state. Name hooks with use and call them only from components or other hooks.',
			array( 'Start custom hook names with use.', 'Keep hook calls at the top level.', 'Return a small interface for consumers.' ),
			<<<'JSX'
import { useState } from "react";

function useToggle(initialValue = false) {
  const [value, setValue] = useState(initialValue);
  const toggle = () => setValue(current => !current);
  return [value, toggle];
}
JSX,
			'Create a reusable hook for tracking whether a course outline is expanded.',
			<<<'JSX'
import { useState } from "react";

function useExpanded(initialValue = false) {
  const [expanded, setExpanded] = useState(initialValue);
  const toggleExpanded = () =>
    setExpanded(current => !current);

  return { expanded, toggleExpanded };
}
JSX
		),
		$lesson(
			'Memoize only measured expensive work',
			'useMemo can avoid repeating expensive calculations when dependencies are unchanged. It is an optimization, not a correctness requirement; measure before adding it.',
			array( 'Identify an expensive pure calculation.', 'List every input as a dependency.', 'Avoid memoizing trivial expressions without evidence.' ),
			<<<'JSX'
const visibleCourses = useMemo(
  () => filterCourses(courses, query),
  [courses, query]
);
JSX,
			'Memoize filtering a large course list by its source array and normalized query.',
			<<<'JSX'
const normalizedQuery = query.trim().toLowerCase();
const visibleCourses = useMemo(
  () => courses.filter(course =>
    course.title.toLowerCase().includes(normalizedQuery)
  ),
  [courses, normalizedQuery]
);
JSX
		),
		$lesson(
			'Validate forms with explicit state',
			'Keep form values controlled and associate validation messages with their fields. Validate at submission and use text to explain errors.',
			array( 'Control input values with state.', 'Associate help and error text with inputs.', 'Prevent invalid submissions and focus errors appropriately.' ),
			<<<'JSX'
<label htmlFor="email">Email</label>
<input
  id="email"
  type="email"
  value={email}
  onChange={event => setEmail(event.target.value)}
  aria-describedby="email-error"
  aria-invalid={Boolean(error)}
/>
<p id="email-error" role="status">{error}</p>
JSX,
			'Show a message when the email is missing and prevent submission until it is valid.',
			<<<'JSX'
const [email, setEmail] = useState("");
const [error, setError] = useState("");

function submit(event) {
  event.preventDefault();
  const value = email.trim();
  if (!value || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value)) {
    setError("Enter a valid email address.");
    return;
  }
  setError("");
  saveEmail(value);
}
JSX
		),
		$lesson(
			'Contain rendering failures with an error boundary',
			'An error boundary catches errors thrown while rendering its descendant tree and can show a recovery message. It does not catch event-handler or asynchronous errors.',
			array( 'Use a boundary around a failure-prone subtree.', 'Provide a clear fallback UI.', 'Report errors through an application logging service.' ),
			<<<'JSX'
class CourseErrorBoundary extends React.Component {
  state = { hasError: false };

  static getDerivedStateFromError() {
    return { hasError: true };
  }

  render() {
    if (this.state.hasError) return <p>Course view unavailable.</p>;
    return this.props.children;
  }
}
JSX,
			'Wrap a course preview in a boundary with a helpful retry link in its fallback.',
			<<<'JSX'
class CourseErrorBoundary extends React.Component {
  state = { hasError: false };

  static getDerivedStateFromError() {
    return { hasError: true };
  }

  render() {
    if (this.state.hasError) {
      return (
        <p role="alert">
          Course view unavailable. <a href="/courses">Browse courses</a>
        </p>
      );
    }
    return this.props.children;
  }
}
JSX
		),
		$lesson(
			'Build accessible controls and dialogs',
			'Prefer native buttons and links, provide labels, and keep focus behavior understandable. Native dialog provides modal keyboard behavior when used with showModal.',
			array( 'Use semantic controls for actions.', 'Give dialogs an accessible name.', 'Keep a visible way to close a dialog.' ),
			<<<'JSX'
function CourseDialog({ open, onClose }) {
  return (
    <dialog open={open} aria-labelledby="course-title">
      <h2 id="course-title">Course details</h2>
      <button type="button" onClick={onClose}>Close</button>
    </dialog>
  );
}
JSX,
			'Add a labeled dialog that can be closed using its button.',
			<<<'JSX'
function CourseDetails({ course, onClose }) {
  return (
    <dialog open aria-labelledby="course-title">
      <h2 id="course-title">{course.title}</h2>
      <p>{course.description}</p>
      <button type="button" onClick={onClose}>Close details</button>
    </dialog>
  );
}
JSX
		),
		$lesson(
			'Load a component only when needed',
			'Lazy loading can reduce initial JavaScript work for routes or panels that are not immediately needed. Provide a clear Suspense fallback while the module loads.',
			array( 'Create a lazy component with React.lazy.', 'Wrap it in Suspense.', 'Choose a useful loading fallback.' ),
			<<<'JSX'
import { lazy, Suspense } from "react";

const CourseReport = lazy(() => import("./CourseReport.jsx"));

function ReportsPage() {
  return (
    <Suspense fallback={<p role="status">Loading report...</p>}>
      <CourseReport />
    </Suspense>
  );
}
JSX,
			'Lazy-load the progress panel and show a status message while it loads.',
			<<<'JSX'
import { lazy, Suspense } from "react";

const ProgressPanel = lazy(() => import("./ProgressPanel.jsx"));

function CoursePage() {
  return (
    <Suspense fallback={<p role="status">Loading progress...</p>}>
      <ProgressPanel />
    </Suspense>
  );
}
JSX
		),
		$lesson(
			'Test user-visible component behavior',
			'Component tests should focus on what a learner can see and do rather than internal implementation details. Query by accessible role and name when possible.',
			array( 'Render a component with representative props.', 'Find controls by role and accessible name.', 'Assert the visible result of an interaction.' ),
			<<<'JSX'
render(<CourseCard course={course} onOpen={onOpen} />);
await user.click(screen.getByRole("button", { name: "Open course" }));
expect(onOpen).toHaveBeenCalledWith(course.id);
JSX,
			'Test that opening a course card calls its handler with the course ID.',
			<<<'JSX'
const onOpen = vi.fn();
render(<CourseCard course={course} onOpen={onOpen} />);
await user.click(screen.getByRole("button", { name: "Open course" }));
expect(onOpen).toHaveBeenCalledWith(course.id);
JSX
		),
	),
);
