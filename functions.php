<?php
/**
 * Programming Tutorials theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Bump this when theme assets or generated WordPress pages change.
define( 'PT_VERSION', '1.0.30' );
// Bump each policy version when its corresponding policy text changes.
define( 'PT_TERMS_VERSION', '1' );
define( 'PT_PRIVACY_POLICY_VERSION', '1' );

/* ---------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------- */

/** Language guides: slug => label. */
function pt_guides() {
	return array(
		'html'       => 'HTML',
		'css'        => 'CSS',
		'javascript' => 'JavaScript',
		'python'     => 'Python',
		'php'        => 'PHP',
		'mysql'      => 'MySQL',
	);
}

/** Footer information pages: slug => title. */
function pt_resource_pages() {
	return array(
		'faqs'            => 'FAQs',
		'contact-us'      => 'Contact Us',
		'privacy-policy'  => 'Privacy Policy',
		'terms-of-service' => 'Terms of Service',
	);
}

/** Paid advanced courses: slug => course data. */
function pt_paid_courses() {
	static $courses = null;
	if ( null !== $courses ) { return $courses; }

	$courses = array(
		'html' => array(
			'title' => 'Advanced HTML',
			'icon' => 'fa-brands fa-html5',
			'description' => 'Build accessible, well-structured pages and forms with modern HTML.',
			'lessons' => array(
				array(
					'title' => 'Build accessible forms',
					'description' => 'Create a course-enrollment form that works with a keyboard and assistive technology. You will connect labels and fields, use native email validation, and understand why browser checks do not replace server-side validation.',
					'objectives' => array(
						'Associate each input with a visible label.',
						'Choose an input type that matches the information.',
						'Use required and autocomplete to guide visitors.',
						'Explain what must still be checked on the server.',
					),
					'example' => <<<'HTML'
<!-- Teaching example only: replace /enroll with a real, tested server endpoint. -->
<form action="/enroll" method="post">
  <fieldset>
    <legend>Enroll in a course</legend>
    <label for="full-name">Your name</label>
    <input id="full-name" name="name" autocomplete="name" required>

    <label for="email">Email address</label>
    <input id="email" name="email" type="email"
           autocomplete="email" required>

    <button type="submit">Request enrollment</button>
  </fieldset>
</form>
HTML,
					'preview' => <<<'HTML'
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body { margin: 0; padding: 1rem; color: #173125; font: 15px/1.5 system-ui, sans-serif; }
  fieldset { display: grid; gap: .65rem; border: 1px solid #c9d8ce; border-radius: 12px; padding: 1rem; }
  legend { padding: 0 .35rem; font-weight: 700; }
  input { box-sizing: border-box; width: 100%; padding: .6rem; border: 1px solid #9aada1; border-radius: 7px; }
  button { justify-self: start; padding: .65rem .9rem; border: 0; border-radius: 7px; background: #188452; color: white; font: inherit; }
</style>
<form>
  <fieldset>
    <legend>Enroll in a course</legend>
    <label for="full-name">Your name</label>
    <input id="full-name" autocomplete="name" required>
    <label for="email">Email address</label>
    <input id="email" type="email" autocomplete="email" required>
    <button type="button">Request enrollment</button>
  </fieldset>
</form>
</html>
HTML,
					'output_note' => 'Sandboxed preview only; this example does not submit a form.',
					'walkthrough' => array(
						array(
							'title' => 'Group related controls',
							'text' => 'The fieldset groups the enrollment fields, and its legend gives that group a name. This is especially helpful when a form has multiple sections.',
						),
						array(
							'title' => 'Make labels work',
							'text' => 'Each label for value matches an input id. Clicking the label focuses its field, and assistive technology can announce what information belongs there.',
						),
						array(
							'title' => 'Use browser validation as a first step',
							'text' => 'The email type and required attributes provide useful browser checks. A visitor can still bypass browser checks, so the server must validate the submitted name and email before using them. The /enroll action is a placeholder for a server route that you must build.',
						),
					),
					'practice' => 'Add an optional phone-number field and a required checkbox confirming the visitor agrees to be contacted about enrollment. Keep both controls clearly labeled.',
					'solution' => <<<'HTML'
<label for="phone">Phone number (optional)</label>
<input id="phone" name="phone" type="tel"
       autocomplete="tel">

<div>
  <input id="contact-consent" name="contact_consent"
         type="checkbox" required>
  <label for="contact-consent">
    I agree to be contacted about this enrollment.
  </label>
</div>
HTML
				),
				array(
					'title' => 'Present data with semantic tables',
					'description' => 'Use tables for information with row-and-column relationships, not for page layout. Add a caption and scope header cells so screen readers can associate each value with its heading.',
					'objectives' => array(
						'Identify when data has a meaningful row-and-column relationship.',
						'Label the table with a concise caption.',
						'Mark column and row headings with the correct scope.',
					),
					'example' => <<<'HTML'
<table>
  <caption>Course schedule</caption>
  <thead>
    <tr><th scope="col">Course</th><th scope="col">Level</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">HTML</th><td>Beginner</td></tr>
    <tr><th scope="row">CSS</th><td>Intermediate</td></tr>
  </tbody>
</table>
HTML,
					'walkthrough' => array(
						array(
							'title' => 'Describe the table',
							'text' => 'The caption names the schedule before someone explores its rows. Keep the caption short and specific.',
						),
						array(
							'title' => 'Connect values to their headers',
							'text' => 'Column headings use scope="col". Each course name is a row heading with scope="row", so assistive technology can announce the relevant heading with a cell.',
						),
					),
					'practice' => 'Add a Duration column and include one duration for each course. Make the column heading clear and keep the course names as row headings.',
					'solution' => <<<'HTML'
<table>
  <caption>Course schedule</caption>
  <thead>
    <tr>
      <th scope="col">Course</th>
      <th scope="col">Level</th>
      <th scope="col">Duration</th>
    </tr>
  </thead>
  <tbody>
    <tr><th scope="row">HTML</th><td>Beginner</td><td>4 weeks</td></tr>
    <tr><th scope="row">CSS</th><td>Intermediate</td><td>6 weeks</td></tr>
  </tbody>
</table>
HTML
				),
				array(
					'title' => 'Structure complex pages',
					'description' => 'Use landmarks such as header, nav, main, article, and footer to describe a page. Keep heading levels logical and use sectioning elements only when they represent a meaningful part of the content.',
					'objectives' => array(
						'Give the page one clear main landmark.',
						'Use article for content that can stand on its own.',
						'Use headings in a logical hierarchy.',
					),
					'example' => <<<'HTML'
<main>
  <article>
    <h1>Learning HTML</h1>
    <section aria-labelledby="tables-title">
      <h2 id="tables-title">Accessible tables</h2>
      <p>Use headers to explain the data relationships.</p>
    </section>
  </article>
</main>
HTML,
					'walkthrough' => array(
						array(
							'title' => 'Choose landmarks by purpose',
							'text' => 'The main element identifies the primary content. The article represents a complete learning page that could make sense on its own.',
						),
						array(
							'title' => 'Make sections understandable',
							'text' => 'The section has a heading, and aria-labelledby connects the section to that heading. Do not add a section element just to apply styling.',
						),
					),
					'practice' => 'Add a page header with a site name, a navigation landmark with two links, and a footer. Keep the lesson inside main.',
					'solution' => <<<'HTML'
<header>
  <a href="/">Programming Tutorials</a>
</header>
<nav aria-label="Course navigation">
  <a href="/courses/html">HTML</a>
  <a href="/courses/css">CSS</a>
</nav>
<main>
  <article>
    <h1>Learning HTML</h1>
    <section aria-labelledby="tables-title">
      <h2 id="tables-title">Accessible tables</h2>
      <p>Use headers to explain the data relationships.</p>
    </section>
  </article>
</main>
<footer>Course materials</footer>
HTML
				),
				array(
					'title' => 'Improve metadata and media',
					'description' => 'Write a useful page title and description, declare the document language, and provide image alternatives. Use picture and srcset when different image sources suit different screen sizes.',
					'objectives' => array(
						'Set the document language and a descriptive page title.',
						'Write alternative text that conveys an image purpose.',
						'Provide image dimensions and responsive sources.',
					),
					'example' => <<<'HTML'
<html lang="en">
  <head>
    <meta name="description" content="Practical HTML lessons">
    <title>HTML Learning Path</title>
  </head>
  <body>
    <img src="diagram.webp" alt="A diagram of page landmarks"
         width="800" height="450">
  </body>
</html>
HTML,
					'walkthrough' => array(
						array(
							'title' => 'Describe the page',
							'text' => 'The lang attribute helps screen readers choose pronunciation rules. The title and description summarize the page in browser tabs and search previews.',
						),
						array(
							'title' => 'Make images useful',
							'text' => 'Write alt text based on the information the image adds. Width and height reserve space while the image loads and reduce layout movement.',
						),
						array(
							'title' => 'Choose an image for the available space',
							'text' => 'Use srcset to offer appropriately sized image files. The browser can choose a source that fits the rendered size and screen density.',
						),
					),
					'practice' => 'Add a responsive course-banner image that offers two file sizes. The image should describe the course rather than repeat nearby text.',
					'solution' => <<<'HTML'
<img
  src="course-banner-800.webp"
  srcset="course-banner-400.webp 400w,
          course-banner-800.webp 800w"
  sizes="(max-width: 40rem) 100vw, 40rem"
  width="800"
  height="450"
  alt="A learner building a course page on a laptop">
HTML
				),
			),
		),
		'css' => array(
			'title' => 'Advanced CSS',
			'icon' => 'fa-brands fa-css3-alt',
			'description' => 'Create resilient interfaces with modern layouts, tokens, and responsive techniques.',
			'lessons' => array(
				array(
					'title' => 'Build layouts with Grid',
					'description' => 'Use Grid for two-dimensional layouts and minmax with auto-fit to create columns that adapt without a breakpoint for every screen width.',
					'objectives' => array(
						'Choose Grid when both rows and columns matter.',
						'Use minmax to set a flexible minimum and maximum track size.',
						'Use auto-fit to adapt the column count to available space.',
					),
					'example' => <<<'CSS'
.course-grid {
  display: grid;
  grid-template-columns: repeat(
    auto-fit, minmax(min(100%, 16rem), 1fr)
  );
  gap: 1rem;
}
CSS,
					'preview' => <<<'HTML'
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  * { box-sizing: border-box; }
  body { margin: 0; padding: 1rem; color: #173125; font: 14px/1.45 system-ui, sans-serif; }
  .course-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 16rem), 1fr));
    gap: 1rem;
  }
  article { min-width: 0; padding: 1rem; border: 1px solid #c9d8ce; border-radius: 12px; background: #f7fbf8; }
  article span { display: inline-block; margin-top: .5rem; color: #188452; font-size: .8rem; }
</style>
<div class="course-grid">
  <article><strong>Advanced HTML</strong><br><span>14 guided lessons</span></article>
  <article><strong>Advanced CSS</strong><br><span>14 guided lessons</span></article>
  <article><strong>Advanced JavaScript</strong><br><span>14 guided lessons</span></article>
</div>
</html>
HTML,
					'output_note' => 'Resize the preview to see the grid add or remove columns.',
					'walkthrough' => array(
						array(
							'title' => 'Define the grid tracks',
							'text' => 'repeat() creates a repeated track pattern. auto-fit places as many columns as fit in the container.',
						),
						array(
							'title' => 'Keep columns usable',
							'text' => 'minmax() keeps a card at least 16rem wide when possible. The min() expression prevents a single column from overflowing a very narrow container.',
						),
						array(
							'title' => 'Control spacing',
							'text' => 'The gap property adds consistent space between cards without needing margins on individual items.',
						),
					),
					'practice' => 'Make the cards a little wider on large screens and keep a consistent gap between rows and columns.',
					'solution' => <<<'CSS'
.course-grid {
  display: grid;
  grid-template-columns: repeat(
    auto-fit, minmax(min(100%, 18rem), 1fr)
  );
  gap: 1.25rem;
}
CSS
				),
				array(
					'title' => 'Create responsive components',
					'description' => 'Container queries let a component respond to the space its parent provides, making reusable cards and sidebars work in different parts of a page.',
					'objectives' => array(
						'Explain how container queries differ from viewport media queries.',
						'Declare an inline-size query container.',
						'Change a component layout at a useful container width.',
					),
					'example' => <<<'CSS'
.course-card-list {
  container-type: inline-size;
}

@container (min-width: 34rem) {
  .course-card {
    display: grid;
    grid-template-columns: 1fr 2fr;
  }
}
CSS,
					'walkthrough' => array(
						array(
							'title' => 'Create a query container',
							'text' => 'container-type: inline-size lets descendants query the available inline width of the card list.',
						),
						array(
							'title' => 'Adapt the component',
							'text' => 'Below 34rem the card uses its normal flow. At or above that width, the container query places the card content into two columns.',
						),
					),
					'practice' => 'Keep a course card stacked when its parent is narrow, then place its image and details side by side when there is room.',
					'solution' => <<<'CSS'
.course-card-list {
  container-type: inline-size;
}

.course-card {
  display: block;
}

@container (min-width: 34rem) {
  .course-card {
    display: grid;
    grid-template-columns: minmax(8rem, 1fr) 2fr;
    align-items: center;
    gap: 1.5rem;
  }
}
CSS
				),
				array(
					'title' => 'Use design tokens and themes',
					'description' => 'Store repeated colors, spacing, and typography in custom properties. A theme can override those tokens in one place instead of repeating values across selectors.',
					'objectives' => array(
						'Define reusable custom properties on a shared scope.',
						'Use tokens in component rules instead of repeating values.',
						'Override a small set of tokens to create a theme.',
					),
					'example' => <<<'CSS'
:root {
  color-scheme: light dark;
  --surface: #102b20;
  --text: #f2f7f3;
  --space-card: 1.25rem;
}

.card {
  padding: var(--space-card);
  color: var(--text);
  background: var(--surface);
}
CSS,
					'walkthrough' => array(
						array(
							'title' => 'Define the defaults',
							'text' => 'The :root selector makes the tokens available throughout the document. Names describe a role, such as surface or text, instead of a specific component.',
						),
						array(
							'title' => 'Consume tokens in components',
							'text' => 'The card reads its padding, text color, and background from the shared tokens. Updating a token changes all components that use it.',
						),
					),
					'practice' => 'Add a dark theme that changes the card background and text color without rewriting the .card rule.',
					'solution' => <<<'CSS'
:root {
  --surface: #ffffff;
  --text: #17231d;
  --space-card: 1.25rem;
}

[data-theme="dark"] {
  --surface: #102b20;
  --text: #f2f7f3;
}

.card {
  padding: var(--space-card);
  color: var(--text);
  background: var(--surface);
}
CSS
				),
				array(
					'title' => 'Make motion and states accessible',
					'description' => 'Keep keyboard focus visible, use hover and focus states together, and reduce non-essential animation when a visitor asks for less motion.',
					'objectives' => array(
						'Provide visible focus feedback for keyboard users.',
						'Do not rely on hover as the only way to reveal an action.',
						'Respect the prefers-reduced-motion setting.',
					),
					'example' => <<<'CSS'
.button:hover,
.button:focus-visible {
  outline: 2px solid currentColor;
  outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    scroll-behavior: auto !important;
    animation-duration: .01ms !important;
  }
}
CSS,
					'walkthrough' => array(
						array(
							'title' => 'Support keyboard focus',
							'text' => 'The :focus-visible selector gives keyboard users a clear outline without forcing the same treatment on every pointer click.',
						),
						array(
							'title' => 'Respect motion preferences',
							'text' => 'The media query detects a system preference for reduced motion. Keep important state changes understandable even when animation is removed.',
						),
					),
					'practice' => 'Add a subtle transition to a card and disable that transition when reduced motion is requested.',
					'solution' => <<<'CSS'
.course-card {
  transition: transform 160ms ease, box-shadow 160ms ease;
}

.course-card:hover,
.course-card:focus-within {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1.5rem rgb(0 0 0 / 15%);
}

@media (prefers-reduced-motion: reduce) {
  .course-card {
    transition: none;
  }
}
CSS
				),
			),
		),
		'javascript' => array(
			'title' => 'Advanced JavaScript',
			'icon' => 'fa-brands fa-js',
			'description' => 'Build maintainable browser applications with asynchronous code and modern APIs.',
			'lessons' => array(
				array(
					'title' => 'Organize code with modules',
					'description' => 'Split related behavior into modules with explicit exports and imports. This keeps files focused and makes dependencies easier to follow.',
					'objectives' => array(
						'Separate reusable behavior from application startup code.',
						'Export named functions from a module.',
						'Import only the values another module needs.',
					),
					'example' => <<<'JS'
// greeting.js
export function greet(name) {
  return `Hello, ${name}!`;
}

// app.js
import { greet } from "./greeting.js";
console.log(greet("Ada"));
JS,
					'output' => 'Hello, Ada!',
					'walkthrough' => array(
						array(
							'title' => 'Export a focused function',
							'text' => 'The export keyword makes greet available outside greeting.js without exposing unrelated implementation details.',
						),
						array(
							'title' => 'Import an explicit dependency',
							'text' => 'The named import documents that app.js depends on greet. A browser project must serve these files with module support.',
						),
					),
					'practice' => 'Create a formatter module that turns a number of minutes into a readable hours-and-minutes label, then use it from an application module.',
					'solution' => <<<'JS'
// duration.js
export function formatDuration(totalMinutes) {
  const hours = Math.floor(totalMinutes / 60);
  const minutes = totalMinutes % 60;
  return hours ? `${hours}h ${minutes}m` : `${minutes}m`;
}

// app.js
import { formatDuration } from "./duration.js";
console.log(formatDuration(95));
JS
				),
				array(
					'title' => 'Load data asynchronously',
					'description' => 'Use async and await to write promise-based code in a readable sequence. Check the response status before parsing data because fetch does not reject for HTTP error statuses.',
					'objectives' => array(
						'Await a fetch request without blocking the browser.',
						'Check response.ok before reading a successful payload.',
						'Propagate failures so the interface can display an error state.',
					),
					'example' => <<<'JS'
async function loadCourses(signal) {
  const response = await fetch("/api/courses", { signal });
  if (!response.ok) {
    throw new Error(`Request failed: ${response.status}`);
  }
  return response.json();
}
JS,
					'walkthrough' => array(
						array(
							'title' => 'Wait for the network response',
							'text' => 'await pauses this async function until fetch resolves, while the browser remains available for other work.',
						),
						array(
							'title' => 'Treat HTTP errors as failures',
							'text' => 'fetch resolves for responses such as 404. Checking response.ok lets the caller distinguish a successful response from an HTTP error.',
						),
						array(
							'title' => 'Return parsed data',
							'text' => 'response.json() also returns a promise, so returning it lets the caller await the parsed course list.',
						),
					),
					'practice' => 'Create a function that loads one course by ID, checks the response status, and accepts an AbortSignal.',
					'solution' => <<<'JS'
async function loadCourse(courseId, signal) {
  const safeId = encodeURIComponent(String(courseId));
  const response = await fetch(`/api/courses/${safeId}`, { signal });

  if (!response.ok) {
    throw new Error(`Request failed: ${response.status}`);
  }

  return response.json();
}
JS
				),
				array(
					'title' => 'Manage interface state and events',
					'description' => 'Treat the DOM as a view of application state. Delegate events from a stable parent when a list changes dynamically, and update the interface from the event target.',
					'objectives' => array(
						'Register one handler on a stable parent element.',
						'Use closest to find the control that triggered an event.',
						'Reflect a toggle state with the aria-pressed attribute.',
					),
					'example' => <<<'JS'
const list = document.querySelector("#courses");

list.addEventListener("click", (event) => {
  const button = event.target.closest("[data-course]");
  if (!button) return;

  const isPressed = button.getAttribute("aria-pressed") === "true";
  button.setAttribute("aria-pressed", String(!isPressed));
});
JS,
					'walkthrough' => array(
						array(
							'title' => 'Listen on a stable parent',
							'text' => 'The list receives clicks from its current and future child buttons, so a handler does not need to be attached after every list update.',
						),
						array(
							'title' => 'Find the intended control',
							'text' => 'closest walks from the event target up to the nearest course button. The guard ignores clicks elsewhere in the list.',
						),
						array(
							'title' => 'Keep state accessible',
							'text' => 'aria-pressed communicates whether a toggle button is active. The value is updated in the same handler as the visible interaction.',
						),
					),
					'practice' => 'Add a button with data-course="html" and aria-pressed="false". Confirm that each click alternates its pressed state.',
					'solution' => <<<'HTML'
<ul id="courses">
  <li>
    <button type="button" data-course="html" aria-pressed="false">
      Save HTML course
    </button>
  </li>
</ul>
HTML
				),
				array(
					'title' => 'Handle errors and clean up',
					'description' => 'Catch expected failures at the boundary where you can show a useful message. Abort obsolete requests when a view is removed or a newer request replaces them.',
					'objectives' => array(
						'Handle request failures where the interface can respond.',
						'Use AbortController to cancel work that is no longer needed.',
						'Ignore expected abort errors while reporting other failures.',
					),
					'example' => <<<'JS'
async function loadCourses(signal) {
  const response = await fetch("/api/courses", { signal });
  if (!response.ok) throw new Error("Could not load courses");
  return response.json();
}
JS,
					'walkthrough' => array(
						array(
							'title' => 'Create a cancellation signal',
							'text' => 'The controller signal is passed to fetch. Calling abort on the controller rejects the pending request with an AbortError.',
						),
						array(
							'title' => 'Separate cancellation from failure',
							'text' => 'An abort is an expected result when a view is replaced. Handle it at the interface boundary, and report other errors instead of silently treating them as success.',
						),
					),
					'practice' => 'Add a reload button that cancels the previous course request before starting a new one.',
					'solution' => <<<'JS'
let currentController;

async function reloadCourses() {
  currentController?.abort();
  currentController = new AbortController();

  try {
    const courses = await loadCourses(currentController.signal);
    renderCourses(courses);
  } catch (error) {
    if (error.name !== "AbortError") {
      showCourseError("Courses could not be loaded.");
      console.error(error);
    }
  }
}
JS
				),
			),
		),
		'python' => array(
			'title' => 'Advanced Python',
			'icon' => 'fa-brands fa-python',
			'description' => 'Move beyond the basics with reusable Python code and practical application patterns.',
			'lessons' => array(
				array(
					'title' => 'Work with comprehensions and generators',
					'description' => 'Comprehensions express simple transformations clearly. Generators produce values on demand, which can save memory when processing large inputs.',
					'objectives' => array(
						'Use a comprehension for a concise collection transformation.',
						'Use a generator when values can be processed one at a time.',
						'Explain why converting a generator to a list uses more memory.',
					),
					'example' => <<<'PYTHON'
course_data = [
    {"title": "HTML Foundations", "complete": True},
    {"title": "CSS Essentials", "complete": False},
    {"title": "Python for Data", "complete": True},
]

def completed_titles(courses):
    return (
        course["title"]
        for course in courses
        if course["complete"]
    )

for title in completed_titles(course_data):
    print(title)
PYTHON,
					'output' => "HTML Foundations\nPython for Data",
					'walkthrough' => array(
						array(
							'title' => 'Filter and transform records',
							'text' => 'The generator expression includes only completed courses and yields each title as it is requested.',
						),
						array(
							'title' => 'Consume values when needed',
							'text' => 'The for loop processes one title at a time. Converting the generator to a list would keep every result in memory.',
						),
					),
					'practice' => 'Create a generator that yields the titles of published courses only.',
					'solution' => <<<'PYTHON'
def published_titles(courses):
    for course in courses:
        if course["published"]:
            yield course["title"]

for title in published_titles(course_data):
    print(title)
PYTHON
				),
				array(
					'title' => 'Model behavior with classes and composition',
					'description' => 'Use classes when related state and behavior belong together. Prefer composing small objects over deep inheritance chains, and keep each object responsible for one clear role.',
					'objectives' => array(
						'Keep related course data and behavior in one class.',
						'Copy incoming collections when the object owns its list.',
						'Expose a derived value with a read-only property.',
					),
					'example' => <<<'PYTHON'
class Course:
    def __init__(self, title, lessons):
        self.title = title
        self.lessons = list(lessons)

    @property
    def lesson_count(self):
        return len(self.lessons)
PYTHON
					,
					'walkthrough' => array(
						array(
							'title' => 'Initialize valid state',
							'text' => 'The constructor stores the title and copies the lesson iterable into a list owned by this Course instance.',
						),
						array(
							'title' => 'Calculate values from state',
							'text' => 'lesson_count is computed from the current lesson list, so it cannot become stale after a lesson is added.',
						),
					),
					'practice' => 'Add an add_lesson method that rejects an empty title and appends a valid lesson.',
					'solution' => <<<'PYTHON'
class Course:
    def __init__(self, title, lessons=()):
        self.title = title
        self.lessons = list(lessons)

    @property
    def lesson_count(self):
        return len(self.lessons)

    def add_lesson(self, title):
        if not title.strip():
            raise ValueError("lesson title cannot be empty")
        self.lessons.append(title)
PYTHON
				),
				array(
					'title' => 'Handle files and expected errors',
					'description' => 'Use a context manager so files close even when an error occurs. Catch specific exceptions you can handle and let unexpected failures remain visible.',
					'objectives' => array(
						'Open text files with an explicit character encoding.',
						'Handle missing files and malformed JSON separately.',
						'Raise an informative error while preserving its cause.',
					),
					'example' => <<<'PYTHON'
import json

try:
    with open("courses.json", encoding="utf-8") as file:
        courses = json.load(file)
except FileNotFoundError:
    courses = []
except json.JSONDecodeError as error:
    raise ValueError("Course data is not valid JSON") from error
PYTHON
					,
					'walkthrough' => array(
						array(
							'title' => 'Manage the file lifetime',
							'text' => 'The with statement closes the file automatically after json.load finishes or raises an exception.',
						),
						array(
							'title' => 'Handle expected problems',
							'text' => 'A missing file can reasonably produce an empty course list. Invalid JSON is a different problem, so the code raises a clear ValueError and chains the original parsing error.',
						),
					),
					'practice' => 'After loading the file, require the top-level JSON value to be a list and reject other shapes.',
					'solution' => <<<'PYTHON'
import json

def load_courses(path):
    try:
        with open(path, encoding="utf-8") as file:
            courses = json.load(file)
    except FileNotFoundError:
        return []
    except json.JSONDecodeError as error:
        raise ValueError("Course data is not valid JSON") from error

    if not isinstance(courses, list):
        raise ValueError("Course data must be a list")
    return courses
PYTHON
				),
				array(
					'title' => 'Create reusable modules and tests',
					'description' => 'Keep reusable functions in importable modules and test behavior with focused assertions. Tests should cover normal cases and important edge cases.',
					'objectives' => array(
						'Write a function with a clear input and output.',
						'Reject invalid input with a specific exception.',
						'Test both a normal case and an edge case.',
					),
					'example' => <<<'PYTHON'
def average(scores):
    if not scores:
        raise ValueError("scores cannot be empty")
    return sum(scores) / len(scores)

def test_average():
    assert average([70, 90]) == 80
PYTHON
					,
					'walkthrough' => array(
						array(
							'title' => 'Define the function contract',
							'text' => 'average returns the arithmetic mean for a non-empty collection and raises ValueError when no score is provided.',
						),
						array(
							'title' => 'Test observable behavior',
							'text' => 'The assertion checks the result for a typical input. A second test should verify the documented empty-input error.',
						),
					),
					'practice' => 'Add a test that confirms average raises ValueError for an empty list.',
					'solution' => <<<'PYTHON'
import pytest

def average(scores):
    if not scores:
        raise ValueError("scores cannot be empty")
    return sum(scores) / len(scores)

def test_average_rejects_empty_scores():
    with pytest.raises(ValueError, match="scores cannot be empty"):
        average([])
PYTHON
				),
			),
		),
		'php' => array(
			'title' => 'Advanced PHP',
			'icon' => 'fa-brands fa-php',
			'description' => 'Organize server-side applications with safer database and request-handling patterns.',
			'lessons' => array(
				array(
					'title' => 'Organize code with classes and namespaces',
					'description' => 'Namespaces prevent class-name collisions as an application grows. Keep classes focused and inject collaborators rather than making hidden global dependencies.',
					'objectives' => array(
						'Declare a class inside a descriptive namespace.',
						'Keep an object responsible for one cohesive concept.',
						'Expose behavior through a small public interface.',
					),
					'example' => <<<'PHP'
<?php
namespace App\Courses;

final class Course
{
    private $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function title(): string
    {
        return $this->title;
    }
}
$course = new Course('Advanced PHP');
echo $course->title();
PHP,
					'output' => 'Advanced PHP',
					'walkthrough' => array(
						array(
							'title' => 'Give the class a namespace',
							'text' => 'App\\Courses groups this class with related application code and avoids collisions with classes from other packages.',
						),
						array(
							'title' => 'Protect internal state',
							'text' => 'The title is private and is set through the constructor. Callers use the title method rather than modifying the property directly.',
						),
					),
					'practice' => 'Add a method that returns a URL-safe slug for the course title, keeping the title itself unchanged.',
					'solution' => <<<'PHP'
<?php
namespace App\Courses;

final class Course
{
    private $title;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function slug(): string
    {
        $slug = strtolower(trim($this->title));
        return preg_replace('/[^a-z0-9]+/', '-', $slug);
    }
}
PHP
				),
				array(
					'title' => 'Query databases with prepared statements',
					'description' => 'Bind user-provided values as parameters instead of joining them into SQL. Prepared statements separate query structure from data and help prevent SQL injection.',
					'objectives' => array(
						'Keep SQL structure separate from user-provided values.',
						'Bind values through a prepared statement.',
						'Handle a missing row without assuming a result exists.',
					),
					'example' => <<<'PHP'
<?php
$statement = $pdo->prepare(
    'SELECT title FROM courses WHERE id = :id'
);
$statement->execute(['id' => $courseId]);
$course = $statement->fetch();
PHP,
					'walkthrough' => array(
						array(
							'title' => 'Prepare a fixed query',
							'text' => 'The SQL contains a named placeholder instead of inserting the course ID into the query string.',
						),
						array(
							'title' => 'Bind the value separately',
							'text' => 'execute receives the ID as data. The database driver handles it as a value rather than treating it as SQL syntax.',
						),
						array(
							'title' => 'Check the result',
							'text' => 'fetch can return false when no course matches. The calling code should handle that case before using course fields.',
						),
					),
					'practice' => 'Load a course by its slug using a prepared statement and return null when no row matches.',
					'solution' => <<<'PHP'
<?php
function findCourseBySlug(PDO $pdo, string $slug): ?array
{
    $query = $pdo->prepare(
        'SELECT id, title, slug FROM courses WHERE slug = :slug'
    );
    $query->execute(['slug' => $slug]);
    $course = $query->fetch(PDO::FETCH_ASSOC);

    return $course ?: null;
}
PHP
				),
				array(
					'title' => 'Validate forms and escape output',
					'description' => 'Validate request data on the server even when the browser has form constraints. Escape values for the output context, such as HTML text, and use CSRF protection for state-changing forms.',
					'objectives' => array(
						'Validate submitted values on the server.',
						'Return an error response for invalid input.',
						'Escape text at the point where it is rendered as HTML.',
					),
					'example' => <<<'PHP'
<?php
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
    http_response_code(400);
    exit('Enter a valid email address.');
}

echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
PHP,
					'walkthrough' => array(
						array(
							'title' => 'Validate before using input',
							'text' => 'filter_input checks the posted email on the server. Browser-side type and required attributes improve usability but can be bypassed.',
						),
						array(
							'title' => 'Fail clearly on invalid data',
							'text' => 'The example returns a 400 response instead of continuing with an invalid address. A full application can render a helpful form error.',
						),
						array(
							'title' => 'Escape for the output context',
							'text' => 'htmlspecialchars makes special characters safe for HTML text. Use context-appropriate escaping for attributes, URLs, JavaScript, or SQL.',
						),
					),
					'practice' => 'Validate a required course name with a maximum length of 120 characters, then escape it before placing it in an HTML heading.',
					'solution' => <<<'PHP'
<?php
$name = trim((string) filter_input(INPUT_POST, 'course_name'));

if ($name === '' || mb_strlen($name) > 120) {
    http_response_code(400);
    exit('Enter a course name up to 120 characters.');
}

echo '<h1>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</h1>';
PHP
				),
				array(
					'title' => 'Separate application responsibilities',
					'description' => 'Keep request handling, business rules, and persistence separate. Small functions with clear inputs and outputs are easier to test and reuse.',
					'objectives' => array(
						'Keep database access behind a small function.',
						'Use parameter and return types to clarify expectations.',
						'Return a clear not-found value to the caller.',
					),
					'example' => <<<'PHP'
<?php
function findCourse(PDO $pdo, int $id): ?array
{
    $query = $pdo->prepare(
        'SELECT id, title FROM courses WHERE id = ?'
    );
    $query->execute([$id]);
    $course = $query->fetch(PDO::FETCH_ASSOC);

    return $course ?: null;
}
PHP,
					'walkthrough' => array(
						array(
							'title' => 'Give persistence one responsibility',
							'text' => 'findCourse receives its database connection and ID, then performs one query. It does not read request globals or render HTML.',
						),
						array(
							'title' => 'Represent absence explicitly',
							'text' => 'The nullable return type says the function returns either an associative row or null. Callers can decide how to respond when the course is missing.',
						),
					),
					'practice' => 'Write a caller that shows a not-found response when findCourse returns null and displays the title when it finds a course.',
					'solution' => <<<'PHP'
<?php
$course = findCourse($pdo, $courseId);

if ($course === null) {
    http_response_code(404);
    echo 'Course not found.';
} else {
    echo htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8');
}
PHP
				),
			),
		),
		'mysql' => array(
			'title' => 'Advanced MySQL',
			'icon' => 'fa-solid fa-database',
			'description' => 'Design efficient relational data and improve query performance.',
			'lessons' => array(
				array(
					'title' => 'Combine related tables with joins',
					'description' => 'Join rows through keys that represent real relationships. Use clear aliases and select only the columns the application needs.',
					'objectives' => array(
						'Join tables through their primary-key and foreign-key relationship.',
						'Use table aliases to keep a query readable.',
						'Select only the fields needed by the result.',
					),
					'example' => <<<'SQL'
SELECT c.title, l.title AS lesson
FROM courses AS c
JOIN lessons AS l ON l.course_id = c.id
WHERE c.published = 1
ORDER BY c.title, l.position;
SQL,
					'output' => "Course title  | Lesson\nAdvanced HTML | Accessible forms\nAdvanced HTML | Semantic tables",
					'output_note' => 'Illustrative sample rows; real results depend on your database.',
					'walkthrough' => array(
						array(
							'title' => 'Match related rows',
							'text' => 'The join condition connects each lesson to the course_id it belongs to. Without that relationship, rows could be paired incorrectly.',
						),
						array(
							'title' => 'Filter and order deliberately',
							'text' => 'The WHERE clause keeps published courses, and ORDER BY gives a stable course and lesson sequence.',
						),
						array(
							'title' => 'Avoid unnecessary columns',
							'text' => 'Selecting the two required titles uses less data than returning every column from both tables.',
						),
					),
					'practice' => 'Show every published course and its number of lessons, including courses that do not have lessons yet.',
					'solution' => <<<'SQL'
SELECT c.id, c.title, COUNT(l.id) AS lesson_count
FROM courses AS c
LEFT JOIN lessons AS l ON l.course_id = c.id
WHERE c.published = 1
GROUP BY c.id, c.title
ORDER BY c.title;
SQL
				),
				array(
					'title' => 'Use indexes and inspect query plans',
					'description' => 'Indexes can speed up filters and joins but require storage and add work to writes. Use EXPLAIN to inspect how MySQL plans a query before deciding which index is useful.',
					'objectives' => array(
						'Use EXPLAIN to inspect a query plan before optimizing.',
						'Choose a composite index that matches filtering and ordering.',
						'Consider the storage and write cost of additional indexes.',
					),
					'example' => <<<'SQL'
CREATE INDEX idx_lessons_course_position
  ON lessons (course_id, position);

EXPLAIN
SELECT title
FROM lessons
WHERE course_id = 12
ORDER BY position;
SQL,
					'walkthrough' => array(
						array(
							'title' => 'Read the query pattern',
							'text' => 'The query filters by course_id and sorts by position, so those columns are candidates for a composite index in that order.',
						),
						array(
							'title' => 'Inspect before and after',
							'text' => 'EXPLAIN reports how MySQL plans the SELECT. Compare plans with representative data instead of assuming every index improves performance.',
						),
						array(
							'title' => 'Balance reads and writes',
							'text' => 'An index can reduce lookup work but it also takes space and must be maintained when rows change.',
						),
					),
					'practice' => 'Design an index for finding published lessons in one course ordered by position, then inspect the matching query plan.',
					'solution' => <<<'SQL'
CREATE INDEX idx_lessons_course_published_position
  ON lessons (course_id, published, position);

EXPLAIN
SELECT id, title, position
FROM lessons
WHERE course_id = 12 AND published = 1
ORDER BY position;
SQL
				),
				array(
					'title' => 'Protect related changes with transactions',
					'description' => 'Transactions group related writes so they can be committed together or rolled back on failure. Keep transactions short and handle errors in the application.',
					'objectives' => array(
						'Group related database changes in one transaction.',
						'Lock a row while checking a value that will be updated.',
						'Roll back the transaction when a required step fails.',
					),
					'example' => <<<'SQL'
START TRANSACTION;

UPDATE course_seats
SET available = available - 1
WHERE course_id = 12 AND available > 0;

INSERT INTO enrollments (course_id, user_id)
VALUES (12, 42);

COMMIT;
SQL,
					'walkthrough' => array(
						array(
							'title' => 'Begin the unit of work',
							'text' => 'START TRANSACTION makes the seat update and enrollment insert part of one unit of work.',
						),
						array(
							'title' => 'Check the business condition',
							'text' => 'The conditional update only reduces a positive seat count. The application must check that one row changed before inserting an enrollment.',
						),
						array(
							'title' => 'Commit or roll back',
							'text' => 'Commit only when every required step succeeds. If no seat was available or the insert failed, roll back so the seat count and enrollment remain consistent.',
						),
					),
					'practice' => 'Lock the seat row before checking availability, and show where the application should commit or roll back.',
					'solution' => <<<'SQL'
START TRANSACTION;

SELECT available
FROM course_seats
WHERE course_id = 12
FOR UPDATE;

-- The application checks that available is greater than zero.
UPDATE course_seats
SET available = available - 1
WHERE course_id = 12 AND available > 0;

-- Insert only if the update changed one row; otherwise ROLLBACK.
INSERT INTO enrollments (course_id, user_id)
VALUES (12, 42);

COMMIT;
SQL
				),
				array(
					'title' => 'Design schemas with data integrity',
					'description' => 'Choose appropriate types, primary keys, and foreign keys. Constraints express rules in the database so invalid relationships cannot be stored by mistake.',
					'objectives' => array(
						'Choose a primary key for each row.',
						'Require essential values with NOT NULL.',
						'Use a foreign key and unique constraint to enforce relationships.',
					),
					'example' => <<<'SQL'
CREATE TABLE lessons (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  course_id BIGINT NOT NULL,
  title VARCHAR(180) NOT NULL,
  position INT NOT NULL,
  UNIQUE (course_id, position),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
SQL,
					'walkthrough' => array(
						array(
							'title' => 'Identify each lesson',
							'text' => 'The auto-increment primary key gives each lesson a stable identifier.',
						),
						array(
							'title' => 'Require valid relationships',
							'text' => 'course_id is required and references an existing course. The foreign key prevents a lesson from pointing to a missing course.',
						),
						array(
							'title' => 'Prevent duplicate ordering',
							'text' => 'The unique constraint on course_id and position prevents two lessons in the same course from sharing a position.',
						),
					),
					'practice' => 'Add a required publication flag and ensure a course cannot have duplicate lesson positions.',
					'solution' => <<<'SQL'
CREATE TABLE lessons (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  course_id BIGINT NOT NULL,
  title VARCHAR(180) NOT NULL,
  position INT NOT NULL,
  published BOOLEAN NOT NULL DEFAULT FALSE,
  UNIQUE (course_id, position),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
SQL
				),
			),
		),
		'git-github' => array(
			'title' => 'Advanced Git & GitHub',
			'icon' => 'fa-brands fa-git-alt',
			'description' => 'Collaborate confidently with focused branches, clean reviews, and safe Git workflows.',
			'lessons' => array(
				array(
					'title' => 'Build a focused branch workflow',
					'description' => 'Start from an updated base branch, make a descriptive feature branch, and keep each commit focused on one change.',
					'objectives' => array(
						'Update a local branch without creating an accidental merge commit.',
						'Choose a clear branch name for one task.',
						'Commit only the files related to that task.',
					),
					'example' => <<<'GIT'
git switch main
git pull --ff-only origin main
git switch -c feature/course-search

# After making the change:
git add src/search.js
git commit -m "Add course search"
GIT,
					'output' => "Switched to branch 'main'\nAlready up to date.\nSwitched to a new branch 'feature/course-search'",
					'output_note' => 'Git messages vary with your repository state.',
					'walkthrough' => array(
						array(
							'title' => 'Start from the shared base',
							'text' => 'Switch to main and use --ff-only so the update stops rather than creating an unexpected merge commit if the local branch has diverged.',
						),
						array(
							'title' => 'Create a branch for one task',
							'text' => 'The feature/course-search name explains the work and keeps it separate from main while it is being developed.',
						),
						array(
							'title' => 'Commit only the intended file',
							'text' => 'Staging src/search.js explicitly avoids accidentally including unrelated working-tree changes. Review the staged diff before committing.',
						),
					),
					'practice' => 'Create a branch for adding a Python course filter. Stage only the filter module and make a descriptive commit.',
					'solution' => <<<'GIT'
git switch main
git pull --ff-only origin main
git switch -c feature/python-course-filter

# After editing the filter module:
git add src/course_filter.py
git diff --cached
git commit -m "Add Python course filter"
GIT
				),
				array(
					'title' => 'Inspect and prepare a reviewable change',
					'description' => 'Review the working tree and staged diff before committing. Small, intentional changes are easier to review and safer to merge.',
					'objectives' => array(
						'Check which files are modified.',
						'Catch whitespace errors before committing.',
						'Confirm the staged diff contains only intended changes.',
					),
					'example' => <<<'GIT'
git status --short
git diff --check
git diff -- src/search.js

git add src/search.js
git diff --cached
git commit -m "Add course search"
GIT,
					'walkthrough' => array(
						array(
							'title' => 'Check the working tree',
							'text' => 'git status --short lists changed files. git diff --check catches whitespace problems before they become part of a commit.',
						),
						array(
							'title' => 'Review unstaged changes',
							'text' => 'git diff -- src/search.js shows edits in the working tree that are not staged yet.',
						),
						array(
							'title' => 'Review exactly what will be committed',
							'text' => 'After staging the intended file, git diff --cached shows the commit contents. If an unrelated file was staged, unstage that specific file and review again.',
						),
					),
					'practice' => 'A documentation file was staged by mistake along with the search change. Keep the search module staged, unstage the documentation file, and inspect the final staged diff.',
					'solution' => <<<'GIT'
git status --short
git restore --staged docs/notes.md
git diff --cached --check
git diff --cached

# Commit only after confirming the staged diff is intentional.
git commit -m "Add course search"
GIT
				),
				array(
					'title' => 'Resolve merge conflicts deliberately',
					'description' => 'When branches change the same lines, inspect both versions and edit the file into the intended result. Do not keep a side merely because it is labeled ours or theirs.',
					'objectives' => array(
						'Update your feature branch with the latest main branch.',
						'Understand conflict markers in a file.',
						'Test the resolved result before completing the merge.',
					),
					'example' => <<<'GIT'
git fetch origin
git switch feature/course-search
git merge origin/main

# Edit each conflicted file and remove conflict markers.
git add src/search.js
git diff --cached
git commit
GIT,
					'walkthrough' => array(
						array(
							'title' => 'Understand why the conflict happened',
							'text' => 'Both branches edited overlapping lines. Git marks the competing versions with conflict markers instead of guessing which behavior is correct.',
						),
						array(
							'title' => 'Combine the intended behavior',
							'text' => 'Read both versions and edit the file to preserve the required behavior. Remove every conflict marker; do not choose a side without understanding its change.',
						),
						array(
							'title' => 'Verify before completing the merge',
							'text' => 'Run the relevant tests, inspect the resolved diff, and stage only after the result is correct. The merge commit records the completed resolution.',
						),
					),
					'practice' => 'One branch adds an empty-query guard while another adds case-insensitive matching. Resolve the example so both behaviors remain.',
					'solution' => <<<'GIT'
# Resolved src/search.js:
export function matchesCourse(course, query) {
  const normalizedQuery = query.trim().toLowerCase();
  if (!normalizedQuery) return true;

  return course.title.toLowerCase().includes(normalizedQuery);
}

# Verify and finish the merge:
git diff --check
git diff -- src/search.js
git add src/search.js
git commit
GIT
				),
				array(
					'title' => 'Share work with a pull request',
					'description' => 'Push a feature branch and open a pull request with a concise summary, test notes, and screenshots when they help reviewers understand the change.',
					'objectives' => array(
						'Publish a branch without changing the shared main branch.',
						'Explain the purpose and testing of a change.',
						'Review checks and feedback before merging.',
					),
					'example' => <<<'GIT'
git push --set-upstream origin feature/course-search

# Then open a pull request from the feature branch.
# Review the diff, run checks, and merge only when ready.
GIT,
					'walkthrough' => array(
						array(
							'title' => 'Publish only your feature branch',
							'text' => 'The upstream option connects the local feature branch to its remote counterpart. It does not merge work into main.',
						),
						array(
							'title' => 'Give reviewers useful context',
							'text' => 'Summarize what changed, why it changed, and how it was tested. Mention known limitations and attach screenshots only when they clarify a visual change.',
						),
						array(
							'title' => 'Respond to checks and feedback',
							'text' => 'Review the complete diff and automated checks. Make follow-up commits for requested changes, then merge through the repository’s normal review process.',
						),
					),
					'practice' => 'Write a concise pull request description for the course search feature, including its purpose and the test you ran.',
					'solution' => <<<'GIT'
## Summary
Add title search to the course list so learners can find a course quickly.

## Changes
- Normalize the query before matching titles.
- Keep the empty-query result behavior unchanged.

## Tests
- [x] Course search unit tests
- [x] Manual check with mixed-case input

## Notes
No database changes are required.
GIT
				),
			),
		),
		'react' => array(
			'title' => 'Advanced React',
			'icon' => 'fa-brands fa-react',
			'description' => 'Build reusable React interfaces with component composition, state, and reliable data loading.',
			'lessons' => array(
				array(
					'title' => 'Compose components with clear props',
					'description' => 'Keep components focused and pass the data and callbacks they need through props. Composition makes interfaces easier to reuse than components with hidden global dependencies.',
					'objectives' => array(
						'Separate a reusable course card from its parent list.',
						'Pass display data and event callbacks as props.',
						'Use semantic HTML for actions.',
					),
					'example' => <<<'JSX'
function CourseCard({ course, onOpen }) {
  return (
    <article>
      <h2>{course.title}</h2>
      <p>{course.minutes} minutes</p>
      <button type="button" onClick={() => onOpen(course.id)}>
        Open course
      </button>
    </article>
  );
}
JSX,
					'preview' => <<<'HTML'
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body { margin: 0; padding: 1rem; color: #173125; font: 15px/1.5 system-ui, sans-serif; }
  article { max-width: 22rem; padding: 1rem; border: 1px solid #c9d8ce; border-radius: 12px; background: #f7fbf8; }
  h2 { margin: 0 0 .3rem; font-size: 1.15rem; }
  p { margin: 0 0 1rem; color: #53665b; }
  button { padding: .6rem .8rem; border: 0; border-radius: 7px; background: #188452; color: white; font: inherit; }
</style>
<article>
  <h2>Advanced React</h2>
  <p>45 minutes</p>
  <button type="button">Open course</button>
</article>
</html>
HTML,
					'output_note' => 'Static DOM preview for course props: title “Advanced React”, minutes 45.',
					'walkthrough' => array(
						array(
							'title' => 'Keep the component focused',
							'text' => 'CourseCard renders one course. It does not fetch the course list or decide where navigation happens, so the component can be reused in different layouts.',
						),
						array(
							'title' => 'Pass data and behavior through props',
							'text' => 'The parent provides a course object and an onOpen callback. The button calls that callback with the course ID when it is activated.',
						),
						array(
							'title' => 'Use a real button for an action',
							'text' => 'A button is keyboard accessible by default and communicates that opening the course is an action. Use an anchor instead when the destination is a URL.',
						),
					),
					'practice' => 'Add the course level to the card and disable the open button when the course is unavailable.',
					'solution' => <<<'JSX'
function CourseCard({ course, onOpen }) {
  return (
    <article>
      <h2>{course.title}</h2>
      <p>{course.level} | {course.minutes} minutes</p>
      <button
        type="button"
        disabled={!course.available}
        onClick={() => onOpen(course.id)}
      >
        {course.available ? "Open course" : "Coming soon"}
      </button>
    </article>
  );
}
JSX
				),
				array(
					'title' => 'Manage form state with hooks',
					'description' => 'A controlled input gets its value from React state and updates that state in its change handler. This keeps validation and the displayed value in sync.',
					'objectives' => array(
						'Initialize local component state with useState.',
						'Keep an input value synchronized with state.',
						'Handle form submission without a page reload.',
					),
					'example' => <<<'JSX'
import { useState } from "react";

function CourseSearch({ onSearch }) {
  const [query, setQuery] = useState("");

  function submit(event) {
    event.preventDefault();
    onSearch(query.trim());
  }

  return (
    <form onSubmit={submit}>
      <label htmlFor="course-search">Search courses</label>
      <input
        id="course-search"
        value={query}
        onChange={event => setQuery(event.target.value)}
      />
      <button type="submit">Search</button>
    </form>
  );
}
JSX,
					'walkthrough' => array(
						array(
							'title' => 'Create local state',
							'text' => 'useState returns the current query and a setter. The empty string is the initial value shown in the input.',
						),
						array(
							'title' => 'Keep the input controlled',
							'text' => 'value reads from React state, and onChange updates that state for each edit. React then renders the latest value back into the field.',
						),
						array(
							'title' => 'Handle submission once',
							'text' => 'The form onSubmit handler prevents a full-page navigation and sends a trimmed query to the parent callback.',
						),
					),
					'practice' => 'Show a validation message instead of searching when the submitted query is empty.',
					'solution' => <<<'JSX'
import { useState } from "react";

function CourseSearch({ onSearch }) {
  const [query, setQuery] = useState("");
  const [message, setMessage] = useState("");

  function submit(event) {
    event.preventDefault();
    const normalizedQuery = query.trim();

    if (!normalizedQuery) {
      setMessage("Enter a course name to search.");
      return;
    }

    setMessage("");
    onSearch(normalizedQuery);
  }

  return (
    <form onSubmit={submit}>
      <label htmlFor="course-search">Search courses</label>
      <input
        id="course-search"
        value={query}
        onChange={event => setQuery(event.target.value)}
      />
      <button type="submit">Search</button>
      <p role="status">{message}</p>
    </form>
  );
}
JSX
				),
				array(
					'title' => 'Render lists with stable keys',
					'description' => 'Use a stable identifier as each list item key so React can match items when data changes. Derive filtered results from the source list instead of storing duplicate state.',
					'objectives' => array(
						'Render collections with map.',
						'Use a stable item ID as the key.',
						'Calculate filtered results from current inputs.',
					),
					'example' => <<<'JSX'
function CourseList({ courses, query }) {
  const normalizedQuery = query.toLowerCase();
  const visibleCourses = courses.filter(course =>
    course.title.toLowerCase().includes(normalizedQuery)
  );

  return (
    <ul>
      {visibleCourses.map(course => (
        <li key={course.id}>{course.title}</li>
      ))}
    </ul>
  );
}
JSX,
					'walkthrough' => array(
						array(
							'title' => 'Derive the visible list',
							'text' => 'filter creates the visible results from the source courses and current query. There is no second state variable to keep synchronized.',
						),
						array(
							'title' => 'Normalize text consistently',
							'text' => 'Lowercasing both the query and each title makes the match case-insensitive. Trimming the query prevents leading or trailing spaces from changing the search.',
						),
						array(
							'title' => 'Give each item a stable key',
							'text' => 'The course ID identifies the same item when the list is filtered or reordered. Array indexes are not reliable keys when collection contents change.',
						),
					),
					'practice' => 'Trim and normalize the query, show a friendly empty state when nothing matches, and display how many courses are visible.',
					'solution' => <<<'JSX'
function CourseList({ courses, query }) {
  const normalizedQuery = query.trim().toLowerCase();
  const visibleCourses = courses.filter(course =>
    course.title.toLowerCase().includes(normalizedQuery)
  );

  if (visibleCourses.length === 0) {
    return <p role="status">No matching courses found.</p>;
  }

  return (
    <section aria-label="Course search results">
      <p role="status">
        {visibleCourses.length} courses found
      </p>
      <ul>
        {visibleCourses.map(course => (
          <li key={course.id}>{course.title}</li>
        ))}
      </ul>
    </section>
  );
}
JSX
				),
				array(
					'title' => 'Load data with cleanup and error states',
					'description' => 'Use an effect to synchronize with an external API, check the HTTP response, and abort an obsolete request when the component unmounts.',
					'objectives' => array(
						'Represent loading, success, and error states.',
						'Check response.ok before using response data.',
						'Abort a request during effect cleanup.',
					),
					'example' => <<<'JSX'
import { useEffect, useState } from "react";

function useCourses() {
  const [state, setState] = useState({ status: "loading", data: [] });

  useEffect(() => {
    const controller = new AbortController();

    async function load() {
      try {
        const response = await fetch("/api/courses", {
          signal: controller.signal,
        });
        if (!response.ok) throw new Error("Course request failed");
        const data = await response.json();
        setState({ status: "ready", data });
      } catch (error) {
        if (error.name !== "AbortError") {
          console.error(error);
          setState({ status: "error", data: [] });
        }
      }
    }

    load();
    return () => controller.abort();
  }, []);

  return state;
}
JSX,
					'walkthrough' => array(
						array(
							'title' => 'Represent each request state',
							'text' => 'The hook stores a status alongside the data. The interface can distinguish a pending request, successful results, and a failure instead of showing an unexplained blank area.',
						),
						array(
							'title' => 'Check the response and parse data',
							'text' => 'fetch does not reject for HTTP error statuses, so response.ok is checked before reading the JSON payload.',
						),
						array(
							'title' => 'Cancel work during cleanup',
							'text' => 'When the component using this hook unmounts, the cleanup aborts its request. AbortError is expected; other failures update the error state and are logged for diagnosis.',
						),
					),
					'practice' => 'Render a loading message, a useful error message, or the course list based on the hook status.',
					'solution' => <<<'JSX'
function CoursePanel() {
  const state = useCourses();

  if (state.status === "loading") {
    return <p role="status">Loading courses...</p>;
  }

  if (state.status === "error") {
    return <p role="alert">Courses could not be loaded. Try again later.</p>;
  }

  if (state.data.length === 0) {
    return <p>No courses are available yet.</p>;
  }

  return (
    <ul>
      {state.data.map(course => (
        <li key={course.id}>{course.title}</li>
      ))}
    </ul>
  );
}
JSX
				),
			),
		),
	);

	$additional_lessons = require get_theme_file_path( 'premium-pages/additional-lessons.php' );
	foreach ( $additional_lessons as $course_slug => $lessons ) {
		if ( isset( $courses[ $course_slug ], $courses[ $course_slug ]['lessons'] ) && is_array( $lessons ) ) {
			$courses[ $course_slug ]['lessons'] = array_merge( $courses[ $course_slug ]['lessons'], $lessons );
		}
	}

	return $courses;
}

function pt_is_paid_course_page() {
	if ( ! is_page() ) { return false; }
	$post = get_queried_object();
	if ( ! $post || ! $post->post_parent ) { return false; }
	$parent = get_post( $post->post_parent );
	return $parent && 'advanced-courses' === $parent->post_name
		&& isset( pt_paid_courses()[ $post->post_name ] );
}

function pt_is_valid_access_date( $date ) {
	if ( ! is_string( $date ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) { return false; }
	$parts = explode( '-', $date );
	return checkdate( (int) $parts[1], (int) $parts[2], (int) $parts[0] );
}

function pt_user_has_paid_course_access( $course_slug, $user_id = 0 ) {
	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id || ! isset( pt_paid_courses()[ $course_slug ] ) ) { return false; }

	$all_access_until = get_user_meta( $user_id, 'pt_paid_all_access_until', true );
	if ( pt_is_valid_access_date( $all_access_until ) && $all_access_until >= current_time( 'Y-m-d' ) ) {
		return true;
	}

	$granted_courses = get_user_meta( $user_id, 'pt_paid_course_access', true );
	return is_array( $granted_courses ) && in_array( $course_slug, $granted_courses, true );
}

function pt_render_paid_access_fields( $user ) {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$granted_courses = get_user_meta( $user->ID, 'pt_paid_course_access', true );
	$granted_courses = is_array( $granted_courses ) ? $granted_courses : array();
	$all_access_until = get_user_meta( $user->ID, 'pt_paid_all_access_until', true );
	?>
	<h2><?php esc_html_e( 'Premium course access', 'programming-tutorials' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="pt-paid-all-access-until"><?php esc_html_e( 'Monthly all-access', 'programming-tutorials' ); ?></label></th>
			<td>
				<input type="date" id="pt-paid-all-access-until" name="pt_paid_all_access_until" value="<?php echo esc_attr( is_string( $all_access_until ) ? $all_access_until : '' ); ?>">
				<p class="description"><?php esc_html_e( 'Set the paid-through date for the $19.99 monthly plan. Clear the date to remove all-course access.', 'programming-tutorials' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Lifetime course access', 'programming-tutorials' ); ?></th>
			<td>
				<?php foreach ( pt_paid_courses() as $slug => $course ) : ?>
					<label class="pt-paid-course-option">
						<input type="checkbox" name="pt_paid_course_access[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $granted_courses, true ) ); ?>>
						<?php echo esc_html( $course['title'] ); ?>
					</label>
				<?php endforeach; ?>
				<p class="description"><?php esc_html_e( 'Selected courses remain available until you uncheck them.', 'programming-tutorials' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
	wp_nonce_field( 'pt_save_paid_access', 'pt_paid_access_nonce' );
}
add_action( 'show_user_profile', 'pt_render_paid_access_fields' );
add_action( 'edit_user_profile', 'pt_render_paid_access_fields' );

function pt_save_paid_access_fields( $user_id ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_user', $user_id ) ) { return; }
	$nonce = isset( $_POST['pt_paid_access_nonce'] ) && is_string( $_POST['pt_paid_access_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['pt_paid_access_nonce'] ) )
		: '';
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'pt_save_paid_access' ) ) { return; }

	$all_access_until = isset( $_POST['pt_paid_all_access_until'] ) && is_string( $_POST['pt_paid_all_access_until'] )
		? sanitize_text_field( wp_unslash( $_POST['pt_paid_all_access_until'] ) )
		: '';
	if ( '' !== $all_access_until && ! pt_is_valid_access_date( $all_access_until ) ) {
		wp_die( esc_html__( 'Enter a valid monthly access expiration date.', 'programming-tutorials' ), esc_html__( 'Invalid access date', 'programming-tutorials' ), array( 'back_link' => true ) );
	}

	$submitted_courses = isset( $_POST['pt_paid_course_access'] ) ? wp_unslash( $_POST['pt_paid_course_access'] ) : array();
	$submitted_courses = is_array( $submitted_courses ) ? array_filter( $submitted_courses, 'is_string' ) : array();
	$submitted_courses = array_map( 'sanitize_key', $submitted_courses );
	$granted_courses = array_values( array_intersect( array_keys( pt_paid_courses() ), $submitted_courses ) );
	update_user_meta( $user_id, 'pt_paid_course_access', $granted_courses );

	if ( '' === $all_access_until ) {
		delete_user_meta( $user_id, 'pt_paid_all_access_until' );
	} else {
		update_user_meta( $user_id, 'pt_paid_all_access_until', $all_access_until );
	}
}
add_action( 'personal_options_update', 'pt_save_paid_access_fields' );
add_action( 'edit_user_profile_update', 'pt_save_paid_access_fields' );

/** Pretty URL for a theme page, e.g. pt_url('tutorials/css'). '' = home. */
function pt_url( $path = '' ) {
	static $cache = array();
	$path = trim( $path, '/' );
	if ( '' === $path ) { return home_url( '/' ); }
	if ( ! isset( $cache[ $path ] ) ) {
		$page = get_page_by_path( $path );
		$cache[ $path ] = $page ? get_permalink( $page ) : home_url( '/' . $path . '/' );
	}
	return $cache[ $path ];
}

/** Render an optimized theme image. */
function pt_picture( $name, $alt = '', $width = '', $height = '', $loading = 'lazy' ) {
	$base = 'assets/img/' . $name;
	$jpg  = get_theme_file_uri( $base . '.jpg' );
	$size = '';
	if ( $width ) { $size .= ' width="' . esc_attr( $width ) . '"'; }
	if ( $height ) { $size .= ' height="' . esc_attr( $height ) . '"'; }
	return '<img class="member-image" src="' . esc_url( $jpg ) . '" alt="' . esc_attr( $alt ) . '"' . $size . ' loading="' . esc_attr( $loading ) . '" decoding="async">';
}

/** True on /tutorials/{language}/ pages. */
function pt_is_guide() {
	if ( ! is_page() ) { return false; }
	$post = get_queried_object();
	if ( ! $post || ! $post->post_parent ) { return false; }
	$parent = get_post( $post->post_parent );
	return $parent && 'tutorials' === $parent->post_name
		&& file_exists( get_theme_file_path( 'template-parts/guides/' . $post->post_name . '.php' ) );
}

/* ---------------------------------------------------------------
 * Theme setup + assets
 * ------------------------------------------------------------- */

function pt_home_section_labels() {
	return array(
		'hero'      => 'Hero',
		'languages' => 'Languages',
		'tutorials' => 'Popular Tutorials',
		'courses'   => 'Advanced Courses',
		'why'       => 'Why Choose Us',
		'team'      => 'Team',
	);
}

function pt_sanitize_container_layout( $layout ) {
	return in_array( $layout, array( 'full-width', 'contained' ), true ) ? $layout : 'full-width';
}

function pt_sanitize_container_width( $width ) {
	return min( 1800, max( 840, absint( $width ) ) );
}

function pt_sanitize_home_custom_pages( $pages ) {
	$pages    = is_array( $pages ) ? $pages : array();
	$sanitized = array();
	$seen_ids  = array();

	foreach ( array_slice( $pages, 0, 25 ) as $page ) {
		if ( ! is_array( $page ) ) {
			continue;
		}

		$id    = isset( $page['id'] ) && is_string( $page['id'] ) ? sanitize_key( $page['id'] ) : '';
		$title = isset( $page['title'] ) && is_string( $page['title'] ) ? sanitize_text_field( $page['title'] ) : '';
		$slug  = isset( $page['slug'] ) && is_string( $page['slug'] ) ? sanitize_title( $page['slug'] ) : '';
		if ( '' === $id || isset( $seen_ids[ $id ] ) ) {
			continue;
		}

		$seen_ids[ $id ] = true;
		$sanitized[] = array(
			'id'      => $id,
			'title'   => $title,
			'slug'    => $slug,
			'content' => isset( $page['content'] ) && is_string( $page['content'] ) ? wp_kses_post( $page['content'] ) : '',
			'page_id' => isset( $page['page_id'] ) ? absint( $page['page_id'] ) : 0,
		);
	}

	return $sanitized;
}

function pt_get_home_custom_pages() {
	$pages = pt_sanitize_home_custom_pages( get_theme_mod( 'pt_home_custom_pages', array() ) );

	foreach ( $pages as &$page ) {
		$posts = get_posts( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_pt_customizer_page_key',
			'meta_value'     => $page['id'],
			'posts_per_page' => 1,
		) );
		$post = $posts ? $posts[0] : null;
		if ( $post ) {
			$page['page_id'] = (int) $post->ID;
			$page['title']   = get_the_title( $post );
			$page['slug']    = $post->post_name;
		} else {
			$page['page_id'] = 0;
		}
		$page['url'] = pt_get_home_custom_page_url( $page );
		$page['current'] = ! empty( $page['page_id'] ) && is_page( $page['page_id'] );
	}
	unset( $page );

	return array_values( array_filter( $pages, function ( $page ) {
		return '' !== $page['title'] && '' !== $page['slug'];
	} ) );
}

function pt_get_home_custom_page_url( $page ) {
	if ( ! empty( $page['page_id'] ) ) {
		$url = get_permalink( $page['page_id'] );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( user_trailingslashit( $page['slug'] ) );
}

function pt_home_item_groups() {
	$course_items = array();
	foreach ( pt_paid_courses() as $slug => $course ) {
		$course_items[ 'course-' . $slug ] = $course['title'];
	}
	$custom_page_items = array();
	$custom_pages      = array();
	foreach ( pt_get_home_custom_pages() as $page ) {
		$custom_pages[ $page['id'] ] = $page;
	}
	global $wp_customize;
	if ( isset( $wp_customize ) && $wp_customize instanceof WP_Customize_Manager ) {
		$values = $wp_customize->unsanitized_post_values( array(
			'exclude_post_data' => true,
			'exclude_changeset' => false,
		) );
		if ( isset( $values['pt_home_custom_pages'] ) && is_array( $values['pt_home_custom_pages'] ) ) {
			foreach ( pt_sanitize_home_custom_pages( $values['pt_home_custom_pages'] ) as $page ) {
				$custom_pages[ $page['id'] ] = $page;
			}
		}
	}
	foreach ( $custom_pages as $page ) {
		$custom_page_items[ 'custom-page-' . $page['id'] ] = $page['title'];
	}

	return array(
		'header-brand' => array(
			'label' => 'Header logo',
			'items' => array(
				'mark' => 'Logo icon',
				'name' => 'Site name',
			),
		),
		'header-nav' => array(
			'label' => 'Header navigation',
			'items' => array_merge( array(
				'home'      => 'Home',
				'courses'   => 'Courses menu',
				'tutorials' => 'Tutorials',
				'about'     => 'About',
				'team'      => 'Our Team',
			), $custom_page_items ),
		),
		'header-auth' => array(
			'label' => 'Header account actions',
			'items' => array(
				'user'   => 'Signed-in user',
				'login'  => 'Login',
				'signup' => 'Sign Up',
				'logout' => 'Log out',
			),
		),
		'header-search' => array(
			'label' => 'Header search',
			'items' => array(
				'query'  => 'Search field',
				'submit' => 'Search button',
			),
		),
		'hero-layout' => array(
			'label' => 'Hero columns',
			'items' => array(
				'copy'   => 'Text and buttons',
				'visual' => 'Illustration',
			),
		),
		'hero-copy' => array(
			'label' => 'Hero content',
			'items' => array(
				'pill'        => 'Learning tagline',
				'title'       => 'Main heading',
				'description' => 'Description',
				'actions'     => 'Buttons',
			),
		),
		'hero-actions' => array(
			'label' => 'Hero buttons',
			'items' => array(
				'start'   => 'Start Learning',
				'explore' => 'Explore Courses',
			),
		),
		'language-content' => array(
			'label' => 'Languages section',
			'items' => array(
				'title' => 'Heading',
				'cards' => 'Language cards',
			),
		),
		'language-cards' => array(
			'label' => 'Language cards',
			'items' => array(
				'html'       => 'HTML',
				'css'        => 'CSS',
				'javascript' => 'JavaScript',
				'python'     => 'Python',
				'php'        => 'PHP',
				'mysql'      => 'MySQL',
			),
		),
		'tutorial-content' => array(
			'label' => 'Tutorials section',
			'items' => array(
				'title' => 'Heading',
				'cards' => 'Tutorial cards',
				'empty' => 'No-results message',
			),
		),
		'tutorial-cards' => array(
			'label' => 'Tutorial cards',
			'items' => array(
				'html'       => 'Introduction to HTML',
				'css'        => 'CSS Flexbox Guide',
				'javascript' => 'JavaScript DOM',
				'python'     => 'Python Basics',
			),
		),
		'courses-content' => array(
			'label' => 'Advanced courses section',
			'items' => array(
				'title'    => 'Section heading',
				'cards'    => 'Your course cards',
				'callout'  => 'Course promotion',
			),
		),
		'course-callout' => array(
			'label' => 'Course promotion content',
			'items' => array(
				'intro'  => 'Promotion text',
				'offers' => 'Prices and link',
			),
		),
		'premium-course-cards' => array(
			'label' => 'Your advanced course cards',
			'items' => $course_items,
		),
		'why-content' => array(
			'label' => 'Why Choose Us section',
			'items' => array(
				'title' => 'Heading',
				'cards' => 'Benefit cards',
			),
		),
		'why-cards' => array(
			'label' => 'Benefit cards',
			'items' => array(
				'beginner'   => 'Beginner Friendly',
				'lessons'    => 'Step-by-Step Lessons',
				'examples'   => 'Practical Examples',
				'resources'  => 'Free Resources',
			),
		),
		'team-content' => array(
			'label' => 'Team section',
			'items' => array(
				'heading' => 'Team introduction',
				'cards'   => 'Team member cards',
			),
		),
		'team-heading' => array(
			'label' => 'Team introduction',
			'items' => array(
				'kicker'      => 'Eyebrow',
				'title'       => 'Heading',
				'description' => 'Description',
			),
		),
		'team-cards' => array(
			'label' => 'Team member cards',
			'items' => array(
				'zaid'   => 'Zaid Ahmed',
				'rawand' => 'Rawand Abdulrahman',
				'ravand' => 'Ravand Yusif',
				'ayman'  => 'Ayman Abid',
			),
		),
		'footer-columns' => array(
			'label' => 'Footer columns',
			'items' => array(
				'brand'     => 'Brand',
				'quicklinks'=> 'Quick Links',
				'resources' => 'Resources',
				'community' => 'Community',
			),
		),
		'footer-brand' => array(
			'label' => 'Footer brand',
			'items' => array(
				'logo'    => 'Logo',
				'tagline' => 'Tagline',
			),
		),
		'footer-community' => array(
			'label' => 'Footer community',
			'items' => array(
				'icon'    => 'Icon',
				'message' => 'Community message',
			),
		),
		'footer-quick-links' => array(
			'label' => 'Footer quick links',
			'items' => array_merge( array(
				'home'      => 'Home',
				'courses'   => 'Courses',
				'tutorials' => 'Tutorials',
				'advanced'  => 'Advanced Courses',
				'team'      => 'Our Team',
			), $custom_page_items ),
		),
		'footer-resources' => array(
			'label' => 'Footer resources',
			'items' => array(
				'faqs'      => 'FAQs',
				'contact'   => 'Contact Us',
				'privacy'   => 'Privacy Policy',
				'terms'     => 'Terms of Service',
			),
		),
		'footer-bottom' => array(
			'label' => 'Footer credits',
			'items' => array(
				'copyright' => 'Copyright',
				'designed'  => 'Designed by',
			),
		),
	);
}

function pt_sanitize_home_section_order( $order ) {
	$sections = pt_home_section_labels();
	$order    = is_array( $order ) ? $order : array();
	$sanitized = array();

	foreach ( $order as $section ) {
		if ( is_string( $section ) && isset( $sections[ $section ] ) && ! in_array( $section, $sanitized, true ) ) {
			$sanitized[] = $section;
		}
	}

	return array_merge( $sanitized, array_values( array_diff( array_keys( $sections ), $sanitized ) ) );
}

function pt_sanitize_home_item_order( $orders ) {
	$groups    = pt_home_item_groups();
	$orders    = is_array( $orders ) ? $orders : array();
	$sanitized = array();

	foreach ( $groups as $group => $definition ) {
		$items = isset( $orders[ $group ] ) && is_array( $orders[ $group ] ) ? $orders[ $group ] : array();
		$valid = array();
		foreach ( $items as $item ) {
			if ( is_string( $item ) && isset( $definition['items'][ $item ] ) && ! in_array( $item, $valid, true ) ) {
				$valid[] = $item;
			}
		}
		$sanitized[ $group ] = array_merge( $valid, array_values( array_diff( array_keys( $definition['items'] ), $valid ) ) );
	}

	return $sanitized;
}

function pt_get_home_section_order() {
	return pt_sanitize_home_section_order( get_theme_mod( 'pt_home_section_order', array_keys( pt_home_section_labels() ) ) );
}

function pt_default_home_item_order() {
	$defaults = array();
	foreach ( pt_home_item_groups() as $group => $definition ) {
		$defaults[ $group ] = array_keys( $definition['items'] );
	}

	return $defaults;
}

function pt_get_home_item_order() {
	return pt_sanitize_home_item_order( get_theme_mod( 'pt_home_item_order', pt_default_home_item_order() ) );
}

function pt_sanitize_custom_blocks( $blocks, $allow_page_section = false ) {
	$blocks   = is_array( $blocks ) ? $blocks : array();
	$sections = array_keys( pt_home_section_labels() );
	$sanitized = array();
	$seen_ids  = array();

	foreach ( array_slice( $blocks, 0, 50 ) as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		$id   = isset( $block['id'] ) && is_string( $block['id'] ) ? sanitize_key( $block['id'] ) : '';
		$type = isset( $block['type'] ) && is_string( $block['type'] ) ? $block['type'] : '';
		if ( '' === $id || isset( $seen_ids[ $id ] ) || ! in_array( $type, array( 'text', 'button', 'image', 'html', 'video', 'gallery', 'callout', 'feature_cards', 'tutorial_card', 'advanced_course_card', 'divider' ), true ) ) {
			continue;
		}

		$section = isset( $block['section'] ) && is_string( $block['section'] ) ? $block['section'] : 'hero';
		$position = isset( $block['position'] ) && is_string( $block['position'] ) ? $block['position'] : 'after';
		$width = isset( $block['width'] ) && is_string( $block['width'] ) ? $block['width'] : 'contained';
		$background = isset( $block['background'] ) && is_string( $block['background'] ) ? $block['background'] : 'transparent';
		$spacing = isset( $block['spacing'] ) && is_string( $block['spacing'] ) ? $block['spacing'] : 'normal';
		$align = isset( $block['align'] ) && is_string( $block['align'] ) ? $block['align'] : 'center';
		$offset_x = isset( $block['offset_x'] ) && is_numeric( $block['offset_x'] ) ? (int) $block['offset_x'] : 0;
		$language = isset( $block['language'] ) && is_string( $block['language'] ) ? sanitize_key( $block['language'] ) : 'html';
		$level = isset( $block['level'] ) && is_string( $block['level'] ) ? sanitize_text_field( $block['level'] ) : 'Beginner';
		$minutes = isset( $block['minutes'] ) && is_numeric( $block['minutes'] ) ? absint( $block['minutes'] ) : 10;
		$icon = isset( $block['icon'] ) && is_string( $block['icon'] ) ? sanitize_text_field( $block['icon'] ) : 'fa-solid fa-code';
		if ( ! in_array( $language, array( 'html', 'css', 'javascript', 'python', 'php', 'mysql' ), true ) ) {
			$language = 'html';
		}
		if ( ! in_array( $level, array( 'Beginner', 'Intermediate', 'Advanced' ), true ) ) {
			$level = 'Beginner';
		}
		$minutes = min( 999, max( 1, $minutes ) );
		if ( ! in_array( $section, $sections, true ) && ( ! $allow_page_section || 'page' !== $section ) ) {
			$section = 'hero';
		}
		if ( ! in_array( $position, array( 'before', 'after' ), true ) ) {
			$position = 'after';
		}
		if ( ! in_array( $width, array( 'contained', 'full-width' ), true ) ) {
			$width = 'contained';
		}
		if ( ! in_array( $background, array( 'transparent', 'surface', 'primary' ), true ) ) {
			$background = 'transparent';
		}
		if ( ! in_array( $spacing, array( 'compact', 'normal', 'spacious' ), true ) ) {
			$spacing = 'normal';
		}
		if ( ! in_array( $align, array( 'left', 'center', 'right' ), true ) ) {
			$align = 'center';
		}
		$offset_x = min( 150, max( -150, $offset_x ) );

		$seen_ids[ $id ] = true;
		$sanitized[] = array(
			'id'       => $id,
			'type'     => $type,
			'title'    => isset( $block['title'] ) && is_string( $block['title'] ) ? sanitize_text_field( $block['title'] ) : '',
			'content'  => isset( $block['content'] ) && is_string( $block['content'] ) ? sanitize_textarea_field( $block['content'] ) : '',
			'html'     => isset( $block['html'] ) && is_string( $block['html'] ) ? wp_kses_post( $block['html'] ) : '',
			'label'    => isset( $block['label'] ) && is_string( $block['label'] ) ? sanitize_text_field( $block['label'] ) : '',
			'url'      => isset( $block['url'] ) && is_string( $block['url'] ) ? esc_url_raw( $block['url'], array( 'http', 'https', 'mailto' ) ) : '',
			'video_url' => isset( $block['video_url'] ) && is_string( $block['video_url'] ) ? esc_url_raw( $block['video_url'], array( 'http', 'https' ) ) : '',
			'image_url'=> isset( $block['image_url'] ) && is_string( $block['image_url'] ) ? esc_url_raw( $block['image_url'], array( 'http', 'https' ) ) : '',
			'images'   => isset( $block['images'] ) && is_array( $block['images'] ) ? array_values( array_filter( array_map( function ( $url ) {
				return is_string( $url ) ? esc_url_raw( trim( $url ), array( 'http', 'https' ) ) : '';
			}, array_slice( $block['images'], 0, 12 ) ) ) ) : array(),
			'alt'      => isset( $block['alt'] ) && is_string( $block['alt'] ) ? sanitize_text_field( $block['alt'] ) : '',
			'variant'  => isset( $block['variant'] ) && is_string( $block['variant'] ) && in_array( $block['variant'], array( 'line', 'space' ), true ) ? $block['variant'] : 'line',
			'section'  => $section,
			'position' => $position,
			'width'    => $width,
			'background' => $background,
			'spacing'  => $spacing,
			'align'    => $align,
			'offset_x' => $offset_x,
			'language' => $language,
			'level'    => $level,
			'minutes'  => $minutes,
			'icon'     => $icon,
			'price'    => isset( $block['price'] ) && is_string( $block['price'] ) ? sanitize_text_field( $block['price'] ) : '$9',
			'lessons'  => isset( $block['lessons'] ) && is_numeric( $block['lessons'] ) ? min( 999, max( 1, absint( $block['lessons'] ) ) ) : 14,
		);
	}

	return $sanitized;
}

function pt_sanitize_home_custom_blocks( $blocks ) {
	return pt_sanitize_custom_blocks( $blocks );
}

function pt_get_home_custom_blocks() {
	return pt_sanitize_home_custom_blocks( get_theme_mod( 'pt_home_custom_blocks', array() ) );
}

function pt_sanitize_page_custom_blocks( $blocks ) {
	$blocks = is_array( $blocks ) ? $blocks : array();
	foreach ( $blocks as &$block ) {
		if ( is_array( $block ) ) {
			$block['section'] = 'page';
		}
	}
	unset( $block );

	return pt_sanitize_custom_blocks( $blocks, true );
}

function pt_get_page_custom_blocks( $page_id ) {
	$page_id = absint( $page_id );
	if ( ! $page_id ) {
		return array();
	}

	return pt_sanitize_page_custom_blocks( get_theme_mod( 'pt_page_custom_blocks_' . $page_id, array() ) );
}

function pt_sanitize_page_element_edits( $edits ) {
	if ( ! is_array( $edits ) ) {
		return array( 'elements' => array(), 'orders' => array() );
	}

	$elements = array();
	$raw_elements = isset( $edits['elements'] ) && is_array( $edits['elements'] ) ? $edits['elements'] : array();
	foreach ( array_slice( $raw_elements, 0, 1000, true ) as $id => $edit ) {
		$id = is_string( $id ) ? sanitize_key( $id ) : '';
		if ( '' === $id || ! is_array( $edit ) ) {
			continue;
		}

		$element = array();
		if ( isset( $edit['text'] ) && is_array( $edit['text'] ) ) {
			foreach ( array_slice( $edit['text'], 0, 100, true ) as $text_id => $text ) {
				if ( is_string( $text_id ) && is_string( $text ) ) {
					$element['text'][ sanitize_key( $text_id ) ] = sanitize_textarea_field( $text );
				}
			}
		}
		foreach ( array( 'href', 'src' ) as $url_key ) {
			if ( isset( $edit[ $url_key ] ) && is_string( $edit[ $url_key ] ) ) {
				$element[ $url_key ] = esc_url_raw( $edit[ $url_key ], array( 'http', 'https', 'mailto', 'tel' ) );
			}
		}
		foreach ( array( 'alt', 'title', 'placeholder', 'value', 'aria-label' ) as $text_key ) {
			if ( isset( $edit[ $text_key ] ) && is_string( $edit[ $text_key ] ) ) {
				$element[ $text_key ] = sanitize_text_field( $edit[ $text_key ] );
			}
		}
		if ( isset( $edit['hidden'] ) ) {
			$element['hidden'] = (bool) $edit['hidden'];
		}
		if ( isset( $edit['removed'] ) ) {
			$element['removed'] = (bool) $edit['removed'];
		}
		if ( isset( $edit['style'] ) && is_array( $edit['style'] ) ) {
			$style = array();
			foreach ( array( 'color', 'background' ) as $color_key ) {
				if ( isset( $edit['style'][ $color_key ] ) && is_string( $edit['style'][ $color_key ] ) && sanitize_hex_color( $edit['style'][ $color_key ] ) ) {
					$style[ $color_key ] = sanitize_hex_color( $edit['style'][ $color_key ] );
				}
			}
			foreach ( array( 'font_size' => 96, 'padding' => 120, 'radius' => 100 ) as $number_key => $maximum ) {
				if ( isset( $edit['style'][ $number_key ] ) && is_numeric( $edit['style'][ $number_key ] ) ) {
					$style[ $number_key ] = min( $maximum, max( 0, (int) $edit['style'][ $number_key ] ) );
				}
			}
			if ( $style ) {
				$element['style'] = $style;
			}
		}
		if ( $element ) {
			$elements[ $id ] = $element;
		}
	}

	$orders = array();
	$raw_orders = isset( $edits['orders'] ) && is_array( $edits['orders'] ) ? $edits['orders'] : array();
	foreach ( array_slice( $raw_orders, 0, 500, true ) as $parent_id => $order ) {
		$parent_id = is_string( $parent_id ) ? sanitize_key( $parent_id ) : '';
		if ( '' === $parent_id || ! is_array( $order ) ) {
			continue;
		}
		$items = array();
		foreach ( array_slice( $order, 0, 500 ) as $child_id ) {
			if ( is_string( $child_id ) ) {
				$child_id = sanitize_key( $child_id );
				if ( '' !== $child_id && ! in_array( $child_id, $items, true ) ) {
					$items[] = $child_id;
				}
			}
		}
		if ( $items ) {
			$orders[ $parent_id ] = $items;
		}
	}

	return array( 'elements' => $elements, 'orders' => $orders );
}

function pt_get_page_element_edits( $page_id ) {
	$page_id = absint( $page_id );
	if ( ! $page_id ) {
		return array( 'elements' => array(), 'orders' => array() );
	}

	return pt_sanitize_page_element_edits( get_theme_mod( 'pt_page_element_edits_' . $page_id, array() ) );
}

function pt_sanitize_home_hidden_sections( $hidden_sections ) {
	$sections = array_keys( pt_home_section_labels() );
	if ( ! is_array( $hidden_sections ) ) {
		return array();
	}

	$sanitized = array();
	foreach ( $hidden_sections as $section ) {
		if ( is_string( $section ) ) {
			$section = sanitize_key( $section );
			if ( in_array( $section, $sections, true ) ) {
				$sanitized[] = $section;
			}
		}
	}

	return array_values( array_unique( $sanitized ) );
}

function pt_get_home_hidden_sections() {
	return pt_sanitize_home_hidden_sections( get_theme_mod( 'pt_home_hidden_sections', array() ) );
}

function pt_sanitize_home_widgets_section( $section ) {
	$sections = array_keys( pt_home_section_labels() );
	return is_string( $section ) && in_array( $section, $sections, true ) ? $section : 'tutorials';
}

function pt_sanitize_home_widgets_position( $position ) {
	return is_string( $position ) && in_array( $position, array( 'before', 'after' ), true ) ? $position : 'after';
}

function pt_sanitize_home_widgets_width( $width ) {
	return is_string( $width ) && in_array( $width, array( 'contained', 'full-width' ), true ) ? $width : 'contained';
}

function pt_sanitize_home_widgets_background( $background ) {
	if ( ! is_string( $background ) ) {
		return '#06130F';
	}

	return sanitize_hex_color( $background ) ? sanitize_hex_color( $background ) : '#06130F';
}

function pt_sanitize_home_widgets_padding( $padding ) {
	return min( 120, max( 0, absint( $padding ) ) );
}

function pt_render_home_widget_container( $section, $position ) {
	if ( ! is_active_sidebar( 'pt-home-widgets' ) ) {
		return;
	}

	$widget_section = pt_sanitize_home_widgets_section( get_theme_mod( 'pt_home_widgets_section', 'tutorials' ) );
	$widget_position = pt_sanitize_home_widgets_position( get_theme_mod( 'pt_home_widgets_position', 'after' ) );
	if ( $section !== $widget_section || $position !== $widget_position ) {
		return;
	}

	$width      = pt_sanitize_home_widgets_width( get_theme_mod( 'pt_home_widgets_width', 'contained' ) );
	$background = pt_sanitize_home_widgets_background( get_theme_mod( 'pt_home_widgets_background', '#06130F' ) );
	$padding    = pt_sanitize_home_widgets_padding( get_theme_mod( 'pt_home_widgets_padding', 24 ) );
	$style      = 'padding-block:' . $padding . 'px;background-color:' . $background;
	?>
	<section class="section pt-home-widgets" aria-label="<?php esc_attr_e( 'Homepage widgets', 'programming-tutorials' ); ?>">
		<div class="pt-home-widget-container pt-home-widget-container--<?php echo esc_attr( $width ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="pt-home-widget-grid">
				<?php dynamic_sidebar( 'pt-home-widgets' ); ?>
			</div>
		</div>
	</section>
	<?php
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'pt_site_builder', array(
		'title'       => 'Site Builder',
		'description' => 'Manage homepage content, widgets, layout, and theme colors in one place.',
		'priority'    => 34,
	) );

	$wp_customize->add_section( 'pt_homepage_layout', array(
		'title'    => 'Homepage Layout',
		'panel'    => 'pt_site_builder',
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'pt_home_section_order', array(
		'default'           => array_keys( pt_home_section_labels() ),
		'sanitize_callback' => 'pt_sanitize_home_section_order',
		'transport'         => 'postMessage',
	) );

	$wp_customize->add_control( new class( $wp_customize, 'pt_home_section_order', array(
		'label'    => 'Homepage section order',
		'section'  => 'pt_homepage_layout',
		'settings' => 'pt_home_section_order',
	) ) extends WP_Customize_Control {
		public $type = 'pt_home_section_order';

		public function render_content() {
			$sections = pt_home_section_labels();
			$order    = pt_sanitize_home_section_order( $this->value() );
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<p>Drag sections to change their order, or use the move buttons.</p>
			<ol class="pt-home-section-order">
				<?php foreach ( $order as $section ) : ?>
					<li class="pt-home-section-order-item" data-section-key="<?php echo esc_attr( $section ); ?>">
						<button type="button" class="pt-home-section-drag" aria-label="Drag to move <?php echo esc_attr( $sections[ $section ] ); ?>">Move</button>
						<span><?php echo esc_html( $sections[ $section ] ); ?></span>
						<span class="pt-home-section-order-actions">
							<button type="button" class="pt-home-section-move" data-direction="up" aria-label="Move <?php echo esc_attr( $sections[ $section ] ); ?> up">&uarr;</button>
							<button type="button" class="pt-home-section-move" data-direction="down" aria-label="Move <?php echo esc_attr( $sections[ $section ] ); ?> down">&darr;</button>
						</span>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php
		}
	} );

	$wp_customize->add_setting( 'pt_home_hidden_sections', array(
		'default'           => array(),
		'sanitize_callback' => 'pt_sanitize_home_hidden_sections',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new class( $wp_customize, 'pt_home_hidden_sections', array(
		'label'    => 'Show or hide homepage sections',
		'section'  => 'pt_homepage_layout',
		'settings' => 'pt_home_hidden_sections',
	) ) extends WP_Customize_Control {
		public $type = 'pt_home_hidden_sections';

		public function render_content() {
			$sections = pt_home_section_labels();
			$hidden   = pt_sanitize_home_hidden_sections( $this->value() );
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<p>Uncheck a section to hide it on the homepage. You can turn it back on any time.</p>
			<div class="pt-home-section-visibility">
				<?php foreach ( $sections as $key => $label ) : ?>
					<label>
						<input type="checkbox" data-section-visibility="<?php echo esc_attr( $key ); ?>" <?php checked( ! in_array( $key, $hidden, true ) ); ?>>
						<?php echo esc_html( $label ); ?>
					</label>
				<?php endforeach; ?>
			</div>
			<?php
		}
	} );

	$wp_customize->add_setting( 'pt_home_item_order', array(
		'default'           => pt_default_home_item_order(),
		'sanitize_callback' => 'pt_sanitize_home_item_order',
		'transport'         => 'postMessage',
	) );

	$wp_customize->add_control( new class( $wp_customize, 'pt_home_item_order', array(
		'label'    => 'Homepage item order',
		'section'  => 'pt_homepage_layout',
		'settings' => 'pt_home_item_order',
	) ) extends WP_Customize_Control {
		public $type = 'pt_home_item_order';

		public function render_content() {
			$groups = pt_home_item_groups();
			$orders = pt_sanitize_home_item_order( $this->value() );
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<p>Arrange blocks and cards within their groups. The page layout remains responsive.</p>
			<?php foreach ( $groups as $group => $definition ) : ?>
				<details class="pt-home-layout-group">
					<summary><?php echo esc_html( $definition['label'] ); ?></summary>
					<ol class="pt-home-layout-sortable" data-layout-group="<?php echo esc_attr( $group ); ?>">
						<?php foreach ( $orders[ $group ] as $item ) : ?>
							<li class="pt-home-layout-item" data-item-key="<?php echo esc_attr( $item ); ?>">
								<button type="button" class="pt-home-layout-drag" aria-label="Drag to move <?php echo esc_attr( $definition['items'][ $item ] ); ?>">Move</button>
								<span><?php echo esc_html( $definition['items'][ $item ] ); ?></span>
								<span class="pt-home-layout-actions">
									<button type="button" class="pt-home-layout-move" data-direction="up" aria-label="Move <?php echo esc_attr( $definition['items'][ $item ] ); ?> up">&uarr;</button>
									<button type="button" class="pt-home-layout-move" data-direction="down" aria-label="Move <?php echo esc_attr( $definition['items'][ $item ] ); ?> down">&darr;</button>
								</span>
							</li>
						<?php endforeach; ?>
					</ol>
				</details>
			<?php endforeach; ?>
			<?php
		}
	} );

	$wp_customize->add_setting( 'pt_home_custom_blocks', array(
		'default'           => array(),
		'sanitize_callback' => 'pt_sanitize_home_custom_blocks',
		'transport'         => 'postMessage',
	) );

	$wp_customize->add_control( new class( $wp_customize, 'pt_home_custom_blocks', array(
		'label'    => 'Add homepage blocks',
		'section'  => 'pt_homepage_layout',
		'settings' => 'pt_home_custom_blocks',
	) ) extends WP_Customize_Control {
		public $type = 'pt_home_custom_blocks';

		public function render_content() {
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<p>Add content widgets before or after a homepage section. Drag blocks or use the arrow buttons to reorder them. Paste a page URL into a button link field. Click Publish to save.</p>
			<div class="pt-home-custom-block-control">
				<div class="pt-home-custom-block-add">
					<button type="button" class="button" data-add-block="text">Add text</button>
					<button type="button" class="button" data-add-block="button">Add button</button>
					<button type="button" class="button" data-add-block="image">Add image</button>
					<button type="button" class="button" data-add-block="html">Add HTML</button>
					<button type="button" class="button" data-add-block="video">Add video</button>
					<button type="button" class="button" data-add-block="gallery">Add gallery</button>
					<button type="button" class="button" data-add-block="callout">Add callout</button>
					<button type="button" class="button" data-add-block="feature_cards">Add feature cards</button>
					<button type="button" class="button" data-add-block="tutorial_card">Add tutorial card</button>
					<button type="button" class="button" data-add-block="divider">Add divider / spacer</button>
				</div>
				<ol class="pt-home-custom-block-list"></ol>
				<div class="pt-home-widget-shortcuts">
					<p><strong>WordPress widgets and containers</strong><br>Open a widget area to add standard WordPress widgets. Position and style the homepage container in the controls below.</p>
					<button type="button" class="button" data-open-widget-area="pt-home-widgets">Homepage widgets</button>
					<button type="button" class="button" data-open-widget-area="pt-page-sidebar">Page sidebar widgets</button>
					<button type="button" class="button" data-open-widget-area="pt-footer-widgets">Footer widgets</button>
					<p class="pt-home-widget-shortcuts-error" role="status" hidden></p>
				</div>
			</div>
			<?php
		}
	} );

	$wp_customize->add_panel( 'pt_page_builder', array(
		'title'       => 'Page Builder',
		'description' => 'Add custom content blocks to individual pages.',
		'priority'    => 36,
	) );
	$posts_page_id = absint( get_option( 'page_for_posts' ) );
	foreach ( get_pages( array(
		'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ),
		'sort_column' => 'menu_order,post_title',
	) ) as $page ) {
		$page_id = absint( $page->ID );
		if ( ! $page_id || $page_id === $posts_page_id ) {
			continue;
		}

		$setting_id = 'pt_page_custom_blocks_' . $page_id;
		$element_setting_id = 'pt_page_element_edits_' . $page_id;
		$section_id = 'pt_page_builder_' . $page_id;
		$wp_customize->add_section( $section_id, array(
			'title'    => sprintf( 'Edit: %s', get_the_title( $page ) ),
			'panel'    => 'pt_page_builder',
			'priority' => 10,
		) );
		$wp_customize->add_setting( $setting_id, array(
			'default'           => pt_get_page_custom_blocks( $page_id ),
			'sanitize_callback' => 'pt_sanitize_page_custom_blocks',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_setting( $element_setting_id, array(
			'default'           => pt_get_page_element_edits( $page_id ),
			'sanitize_callback' => 'pt_sanitize_page_element_edits',
			'transport'         => 'postMessage',
		) );
		$wp_customize->add_control( new class( $wp_customize, $setting_id, array(
			'label'           => 'Add content blocks',
			'section'         => $section_id,
			'settings'        => $setting_id,
			'element_setting' => $element_setting_id,
			'page_id'          => $page_id,
			'page_url'         => get_preview_post_link( $page_id ),
		) ) extends WP_Customize_Control {
			public $type = 'pt_page_custom_blocks';
			public $element_setting = '';
			public $page_id = 0;
			public $page_url = '';

			public function render_content() {
				?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<p>The preview opens this page automatically. Add, edit, reorder, or remove its content blocks here. Drag blocks or use the arrow buttons to reorder them. Paste a page URL into a button link field. Click Publish to save.</p>
				<div class="pt-home-custom-block-control" data-block-setting="<?php echo esc_attr( $this->id ); ?>" data-element-setting="<?php echo esc_attr( $this->element_setting ); ?>" data-page-id="<?php echo esc_attr( $this->page_id ); ?>" data-page-url="<?php echo esc_url( $this->page_url ); ?>" data-page-builder="true">
					<div class="pt-page-existing-editor">
						<p>Edit existing elements too. Start selection, then click text, links, images, cards, or sections in the header, page content, or footer preview.</p>
						<button type="button" class="button" data-page-edit-open>Edit this page</button>
						<button type="button" class="button" data-page-edit-start>Start selecting</button>
						<button type="button" class="button" data-page-edit-stop disabled>Stop selecting</button>
						<p class="description" data-page-edit-status role="status">Navigate the preview to this page first.</p>
						<fieldset data-page-edit-fields hidden>
							<legend data-page-edit-title>Selected element</legend>
							<div data-page-edit-text></div>
							<div data-page-edit-attributes></div>
							<div data-page-edit-style></div>
							<label class="pt-home-custom-block-field"><input type="checkbox" data-page-edit-hidden> Hide this element</label>
							<div class="pt-home-custom-block-actions">
								<button type="button" class="button button-small" data-page-edit-move="up">Move up</button>
								<button type="button" class="button button-small" data-page-edit-move="down">Move down</button>
								<button type="button" class="button button-small button-link-delete" data-page-edit-remove>Remove element</button>
							</div>
						</fieldset>
						<button type="button" class="button button-small" data-page-edit-restore hidden>Restore removed elements</button>
					</div>
					<div class="pt-home-custom-block-add">
						<button type="button" class="button" data-add-block="text">Add text</button>
						<button type="button" class="button" data-add-block="button">Add button</button>
						<button type="button" class="button" data-add-block="image">Add image</button>
						<button type="button" class="button" data-add-block="html">Add HTML</button>
						<button type="button" class="button" data-add-block="video">Add video</button>
						<button type="button" class="button" data-add-block="gallery">Add gallery</button>
						<button type="button" class="button" data-add-block="callout">Add callout</button>
						<button type="button" class="button" data-add-block="feature_cards">Add feature cards</button>
						<button type="button" class="button" data-add-block="tutorial_card">Add tutorial card</button>
						<button type="button" class="button" data-add-block="advanced_course_card">Add advanced course card</button>
						<button type="button" class="button" data-add-block="divider">Add divider / spacer</button>
					</div>
					<ol class="pt-home-custom-block-list"></ol>
				</div>
				<?php
			}
		} );
	}

	foreach ( array(
		'pt_home_widgets_section' => array(
			'default'           => 'tutorials',
			'sanitize_callback' => 'pt_sanitize_home_widgets_section',
			'label'             => 'Place homepage widgets next to',
			'type'              => 'select',
			'choices'           => pt_home_section_labels(),
		),
		'pt_home_widgets_position' => array(
			'default'           => 'after',
			'sanitize_callback' => 'pt_sanitize_home_widgets_position',
			'label'             => 'Widget position',
			'type'              => 'select',
			'choices'           => array(
				'before' => 'Before section',
				'after'  => 'After section',
			),
		),
		'pt_home_widgets_width' => array(
			'default'           => 'contained',
			'sanitize_callback' => 'pt_sanitize_home_widgets_width',
			'label'             => 'Widget container width',
			'type'              => 'select',
			'choices'           => array(
				'contained'  => 'Contained',
				'full-width' => 'Full width',
			),
		),
	) as $setting_id => $setting ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $setting['default'],
			'sanitize_callback' => $setting['sanitize_callback'],
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $setting_id, array(
			'label'   => $setting['label'],
			'section' => 'pt_homepage_layout',
			'type'    => $setting['type'],
			'choices' => $setting['choices'],
		) );
	}

	$wp_customize->add_setting( 'pt_home_widgets_background', array(
		'default'           => '#06130F',
		'sanitize_callback' => 'pt_sanitize_home_widgets_background',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control(
		$wp_customize,
		'pt_home_widgets_background',
		array(
			'label'   => 'Widget container background',
			'section' => 'pt_homepage_layout',
		)
	) );

	$wp_customize->add_setting( 'pt_home_widgets_padding', array(
		'default'           => 24,
		'sanitize_callback' => 'pt_sanitize_home_widgets_padding',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'pt_home_widgets_padding', array(
		'label'       => 'Widget container spacing (px)',
		'section'     => 'pt_homepage_layout',
		'type'        => 'number',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 120,
			'step' => 4,
		),
	) );

	$wp_customize->add_setting( 'pt_home_custom_pages', array(
		'default'           => array(),
		'sanitize_callback' => 'pt_sanitize_home_custom_pages',
		'transport'         => 'postMessage',
	) );

	$wp_customize->add_control( new class( $wp_customize, 'pt_home_custom_pages', array(
		'label'    => 'Create pages',
		'section'  => 'pt_homepage_layout',
		'settings' => 'pt_home_custom_pages',
	) ) extends WP_Customize_Control {
		public $type = 'pt_home_custom_pages';

		public function render_content() {
			$edit_links = array();
			foreach ( pt_sanitize_home_custom_pages( $this->value() ) as $page ) {
				if ( ! empty( $page['page_id'] ) ) {
					$edit_links[ $page['id'] ] = get_edit_post_link( $page['page_id'], 'raw' );
				}
			}
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<p>Create real WordPress pages. They appear in the header and footer, where you can reorder them. Click Publish to create new pages.</p>
			<div class="pt-home-custom-pages-control" data-edit-links="<?php echo esc_attr( wp_json_encode( $edit_links ) ); ?>">
				<button type="button" class="button" data-add-custom-page>Add page</button>
				<div class="pt-home-custom-pages-list"></div>
				<p class="pt-home-custom-pages-error" role="alert" hidden></p>
			</div>
			<?php
		}
	} );

	$wp_customize->add_section( 'pt_theme_appearance', array(
		'title'    => 'Theme Appearance',
		'panel'    => 'pt_site_builder',
		'priority' => 36,
	) );

	$wp_customize->add_setting( 'pt_container_layout', array(
		'default'           => 'full-width',
		'sanitize_callback' => 'pt_sanitize_container_layout',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'pt_container_layout', array(
		'label'   => 'Container layout',
		'section' => 'pt_theme_appearance',
		'type'    => 'select',
		'choices' => array(
			'full-width' => 'Full width',
			'contained'  => 'Contained',
		),
	) );

	$wp_customize->add_setting( 'pt_container_width', array(
		'default'           => 1200,
		'sanitize_callback' => 'pt_sanitize_container_width',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'pt_container_width', array(
		'label'       => 'Content width (px)',
		'section'     => 'pt_theme_appearance',
		'type'        => 'number',
		'input_attrs' => array(
			'min'  => 840,
			'max'  => 1800,
			'step' => 10,
		),
	) );

	foreach ( array(
		'pt_color_primary' => array( 'Primary color', '#28B879' ),
		'pt_color_accent'  => array( 'Accent color', '#7DE2A3' ),
	) as $setting_id => $color ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $color[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control(
			$wp_customize,
			$setting_id,
			array(
				'label'   => $color[0],
				'section' => 'pt_theme_appearance',
			)
		) );
	}
} );

add_action( 'customize_register', function ( $wp_customize ) {
	foreach ( array( 'pt-home-widgets', 'pt-page-sidebar', 'pt-footer-widgets' ) as $sidebar_id ) {
		$section = $wp_customize->get_section( 'sidebar-widgets-' . $sidebar_id );
		if ( $section ) {
			$section->panel = 'pt_site_builder';
		}
	}
}, 100 );

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'pt-layout-' . pt_sanitize_container_layout( get_theme_mod( 'pt_container_layout', 'full-width' ) );
	return $classes;
} );

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => 'Homepage Widgets',
		'id'            => 'pt-home-widgets',
		'description'   => 'Widgets shown in a customizable container on the homepage.',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
	register_sidebar( array(
		'name'          => 'Page Sidebar',
		'id'            => 'pt-page-sidebar',
		'description'   => 'Widgets shown beside standard pages and posts.',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
	register_sidebar( array(
		'name'          => 'Footer Widgets',
		'id'            => 'pt-footer-widgets',
		'description'   => 'Widgets shown above the footer links.',
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
} );

add_action( 'customize_save_after', function ( $wp_customize ) {
	$changeset_id = $wp_customize->changeset_post_id();
	if ( ! $changeset_id || 'publish' !== get_post_status( $changeset_id ) ) {
		return;
	}

	$pages  = pt_sanitize_home_custom_pages( get_theme_mod( 'pt_home_custom_pages', array() ) );
	$errors = array();
	foreach ( $pages as &$page ) {
		if ( '' === $page['title'] || '' === $page['slug'] ) {
			$errors[] = 'Each new page needs a title and URL slug.';
			continue;
		}

		$page_id = (int) $page['page_id'];
		$post    = $page_id ? get_post( $page_id ) : null;
		if ( $post && 'page' === $post->post_type && get_post_meta( $page_id, '_pt_customizer_page_key', true ) === $page['id'] ) {
			continue;
		}

		$existing = get_posts( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_pt_customizer_page_key',
			'meta_value'     => $page['id'],
			'posts_per_page' => 1,
			'fields'         => 'ids',
		) );
		if ( $existing ) {
			$page['page_id'] = (int) $existing[0];
			continue;
		}

		if ( ! current_user_can( 'edit_pages' ) || ! current_user_can( 'publish_pages' ) ) {
			$errors[] = sprintf( 'Could not create "%s": your account cannot publish pages.', $page['title'] );
			continue;
		}

		$page_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $page['title'],
			'post_name'    => wp_unique_post_slug( $page['slug'], 0, 'publish', 'page', 0 ),
			'post_content' => $page['content'],
			'post_author'  => get_current_user_id(),
		), true );

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			$message  = is_wp_error( $page_id ) ? $page_id->get_error_message() : 'WordPress did not return a page ID.';
			$errors[] = sprintf( 'Could not create "%s": %s', $page['title'], $message );
			continue;
		}

		$page['page_id'] = (int) $page_id;
		$page['slug']    = get_post_field( 'post_name', $page_id );
		update_post_meta( $page_id, '_pt_customizer_page_key', $page['id'] );
	}
	unset( $page );

	$pages = pt_sanitize_home_custom_pages( $pages );
	set_theme_mod( 'pt_home_custom_pages', $pages );

	$edit_links = array();
	foreach ( $pages as $page ) {
		if ( ! empty( $page['page_id'] ) ) {
			$edit_links[ $page['id'] ] = get_edit_post_link( $page['page_id'], 'raw' );
		}
	}
	$GLOBALS['pt_home_custom_pages_save_result'] = array(
		'pages'     => $pages,
		'edit_links'=> $edit_links,
		'errors'    => $errors,
	);
}, 10, 1 );

add_filter( 'customize_save_response', function ( $response ) {
	if ( isset( $GLOBALS['pt_home_custom_pages_save_result'] ) ) {
		$response['pt_home_custom_pages'] = $GLOBALS['pt_home_custom_pages_save_result'];
		unset( $GLOBALS['pt_home_custom_pages_save_result'] );
	}
	return $response;
} );

add_action( 'customize_controls_enqueue_scripts', function () {
	wp_enqueue_style(
		'pt-customizer-controls',
		get_theme_file_uri( 'assets/css/customizer-controls.css' ),
		array(),
		filemtime( get_theme_file_path( 'assets/css/customizer-controls.css' ) )
	);
	wp_enqueue_script(
		'pt-customizer-controls',
		get_theme_file_uri( 'assets/js/customizer-controls.js' ),
		array( 'jquery', 'jquery-ui-sortable', 'customize-controls' ),
		filemtime( get_theme_file_path( 'assets/js/customizer-controls.js' ) ),
		true
	);
} );

add_action( 'customize_preview_init', function () {
	wp_enqueue_script(
		'pt-customizer-preview',
		get_theme_file_uri( 'assets/js/customizer-preview.js' ),
		array( 'customize-preview', 'pt-home-layout' ),
		filemtime( get_theme_file_path( 'assets/js/customizer-preview.js' ) ),
		true
	);
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	load_theme_textdomain( 'programming-tutorials', get_template_directory() . '/languages' );
	register_nav_menus( array(
		'pt_header_menu' => __( 'Header Menu', 'programming-tutorials' ),
		'pt_footer_menu' => __( 'Footer Menu', 'programming-tutorials' ),
	) );
} );

add_filter( 'nav_menu_css_class', function ( $classes, $item, $args ) {
	if ( empty( $args->theme_location ) || 'pt_header_menu' !== $args->theme_location || empty( $item->url ) || false === strpos( $item->url, '#' ) ) {
		return $classes;
	}

	return array_diff( $classes, array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item', 'menu-item-home' ) );
}, 10, 3 );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	if ( ! empty( $args->theme_location ) && 'pt_header_menu' === $args->theme_location && ! empty( $item->url ) && false !== strpos( $item->url, '#' ) ) {
		unset( $atts['aria-current'] );
	}

	return $atts;
}, 10, 3 );

add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	if ( empty( $args->theme_location ) || 'pt_header_menu' !== $args->theme_location ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( 0 !== strcasecmp( trim( wp_strip_all_tags( $item->title ) ), 'Courses' ) ) {
			continue;
		}

		$item->classes[] = 'pt-courses-menu';
		$has_children = false;
		foreach ( $items as $existing_item ) {
			if ( (int) $existing_item->menu_item_parent === (int) $item->ID ) {
				$has_children = true;
				break;
			}
		}

		if ( $has_children ) {
			continue;
		}

		$course_data = pt_paid_courses();
		foreach ( pt_guides() as $slug => $label ) {
			$child = clone $item;
			$child->ID = -1 * ( 100000 + count( $items ) );
			$child->db_id = 0;
			$child->menu_item_parent = $item->ID;
			$icon = isset( $course_data[ $slug ]['icon'] ) ? $course_data[ $slug ]['icon'] : 'fa-solid fa-code';
			$child->title = '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i><span>' . esc_html( $label ) . '</span>';
			$child->url = pt_url( 'tutorials/' . $slug );
			$child->classes = array( 'menu-item', 'menu-item-type-custom', 'menu-item-object-custom' );
			$child->current = false;
			$child->current_item_ancestor = false;
			$child->current_item_parent = false;
			$items[] = $child;
		}

		break;
	}

	return $items;
}, 10, 2 );

function pt_ensure_default_navigation_menus() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();
	$menus     = array(
		'pt_header_menu' => array(
			'name'  => 'Header Menu',
			'items' => array(
				array( __( 'Home', 'programming-tutorials' ), pt_url( '' ) ),
				array( __( 'Courses', 'programming-tutorials' ), pt_url( '' ) . '#languages' ),
				array( __( 'Tutorials', 'programming-tutorials' ), pt_url( 'tutorials' ) ),
				array( __( 'Advanced Courses', 'programming-tutorials' ), pt_url( 'advanced-courses' ) ),
				array( __( 'About', 'programming-tutorials' ), pt_url( '' ) . '#why' ),
				array( __( 'Our Team', 'programming-tutorials' ), pt_url( '' ) . '#team' ),
			),
		),
		'pt_footer_menu' => array(
			'name'  => 'Footer Menu',
			'items' => array(
				array( __( 'Home', 'programming-tutorials' ), pt_url( '' ) ),
				array( __( 'Courses', 'programming-tutorials' ), pt_url( '' ) . '#languages' ),
				array( __( 'Tutorials', 'programming-tutorials' ), pt_url( 'tutorials' ) ),
				array( __( 'Advanced Courses', 'programming-tutorials' ), pt_url( 'advanced-courses' ) ),
				array( __( 'FAQs', 'programming-tutorials' ), pt_url( 'faqs' ) ),
				array( __( 'Contact Us', 'programming-tutorials' ), pt_url( 'contact-us' ) ),
				array( __( 'Privacy Policy', 'programming-tutorials' ), pt_url( 'privacy-policy' ) ),
				array( __( 'Terms of Service', 'programming-tutorials' ), pt_url( 'terms-of-service' ) ),
			),
		),
	);
	$changed   = false;

	foreach ( $menus as $location => $menu_config ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( absint( $locations[ $location ] ) ) ) {
			continue;
		}

		$menu = get_term_by( 'name', $menu_config['name'], 'nav_menu' );
		$created = false;
		if ( $menu && ! is_wp_error( $menu ) ) {
			$menu_id = (int) $menu->term_id;
		} else {
			$menu_id = wp_create_nav_menu( $menu_config['name'] );
			if ( is_wp_error( $menu_id ) ) {
				$GLOBALS['pt_default_menu_errors'][] = $menu_id->get_error_message();
				continue;
			}
			$created = true;
		}

		if ( $created ) {
			foreach ( $menu_config['items'] as $item ) {
				$item_id = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'  => $item[0],
					'menu-item-url'    => $item[1],
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
				) );
				if ( is_wp_error( $item_id ) ) {
					$GLOBALS['pt_default_menu_errors'][] = $item_id->get_error_message();
				}
			}
		}

		$locations[ $location ] = $menu_id;
		$changed                = true;
	}

	if ( $changed ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
add_action( 'admin_init', 'pt_ensure_default_navigation_menus' );

add_action( 'admin_notices', function () {
	if ( empty( $GLOBALS['pt_default_menu_errors'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p>' . esc_html__( 'The theme could not create its default navigation menus:', 'programming-tutorials' ) . ' ' . esc_html( implode( ' ', $GLOBALS['pt_default_menu_errors'] ) ) . '</p></div>';
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'pt-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap', array(), null );
	wp_enqueue_style( 'pt-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
	$main_css = get_theme_file_path( 'assets/css/main.css' );
	wp_enqueue_style( 'pt-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'pt-fonts', 'pt-fontawesome' ), PT_VERSION . '.' . filemtime( $main_css ) );
	$primary_color = sanitize_hex_color( get_theme_mod( 'pt_color_primary', '#28B879' ) );
	$accent_color  = sanitize_hex_color( get_theme_mod( 'pt_color_accent', '#7DE2A3' ) );
	wp_add_inline_style(
		'pt-main',
		':root{--pt-container-width:' . pt_sanitize_container_width( get_theme_mod( 'pt_container_width', 1200 ) ) . 'px;--emerald:' . ( $primary_color ? $primary_color : '#28B879' ) . ';--light:' . ( $accent_color ? $accent_color : '#7DE2A3' ) . ';}'
	);

	// main.js is an ES module that imports its sibling files.
	wp_enqueue_script( 'pt-main', get_theme_file_uri( 'assets/js/main.js' ), array(), PT_VERSION, true );

	wp_enqueue_script(
		'pt-home-layout',
		get_theme_file_uri( 'assets/js/home-layout.js' ),
		array(),
		filemtime( get_theme_file_path( 'assets/js/home-layout.js' ) ),
		true
	);
	$pt_layout_page_id = is_page() ? absint( get_queried_object_id() ) : 0;
	$pt_layout_is_home = is_front_page();
	$pt_page_blocks = pt_get_page_custom_blocks( $pt_layout_page_id );
	wp_add_inline_script(
		'pt-home-layout',
		'window.PT_HOME_LAYOUT = ' . wp_json_encode( array(
			'sections' => pt_get_home_section_order(),
			'items'    => pt_get_home_item_order(),
			'blocks'   => array_merge( $pt_layout_is_home ? pt_get_home_custom_blocks() : array(), $pt_page_blocks ),
			'pageBlocksSetting' => $pt_layout_page_id ? 'pt_page_custom_blocks_' . $pt_layout_page_id : '',
			'pageElementEdits' => pt_get_page_element_edits( $pt_layout_page_id ),
			'pageElementSetting' => $pt_layout_page_id ? 'pt_page_element_edits_' . $pt_layout_page_id : '',
			'pageId' => $pt_layout_page_id,
			'isFrontPage' => $pt_layout_is_home,
			'hiddenSections' => $pt_layout_is_home ? pt_get_home_hidden_sections() : array(),
			'pages'    => pt_get_home_custom_pages(),
		) ) . ';',
		'before'
	);

	// Data the scripts need (loaded before the module runs).
	wp_add_inline_script(
		'pt-main',
		'window.PT = ' . wp_json_encode( array(
			'home'      => pt_url( '' ),
			'tutorials' => pt_url( 'tutorials' ),
			'lesson'    => pt_url( 'lesson' ),
			'guides'    => array_combine( array_keys( pt_guides() ), array_map( function ( $g ) { return pt_url( 'tutorials/' . $g ); }, array_keys( pt_guides() ) ) ),
			'ajax'      => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'pt_auth' ),
		) ) . ';',
		'before'
	);
} );

// Print the script as type="module".
add_filter( 'script_loader_tag', function ( $tag, $handle, $src ) {
	if ( 'pt-main' !== $handle ) { return $tag; }
	$inline_before = '';
	if ( preg_match( '#(<script[^>]*id=[\'"]pt-main-js-before[\'"][^>]*>.*?</script>)#s', $tag, $m ) ) {
		$inline_before = $m[1];
	}
	return $inline_before . '<script type="module" src="' . esc_url( $src ) . '" id="pt-main-js"></script>' . "\n";
}, 10, 3 );

// Preconnect hints for the font host.
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* ---------------------------------------------------------------
 * Language guide pages: /tutorials/{html|css|…}/
 * ------------------------------------------------------------- */

add_filter( 'template_include', function ( $template ) {
	if ( pt_is_guide() ) {
		$guide = locate_template( 'guide.php' );
		if ( $guide ) { return $guide; }
	}
	if ( is_page( array_keys( pt_resource_pages() ) ) ) {
		$resource = locate_template( 'resource-page.php' );
		if ( $resource ) { return $resource; }
	}
	$is_paid_course = pt_is_paid_course_page();
	if ( is_page( 'advanced-courses' ) || $is_paid_course ) {
		$course_slug = get_post_field( 'post_name', get_queried_object_id() );
		$course_templates = array(
			'html'       => 'premium-pages/advanced-html.php',
			'css'        => 'premium-pages/advanced-css.php',
			'javascript' => 'premium-pages/advanced-javascript.php',
			'python'     => 'premium-pages/advanced-python.php',
			'php'        => 'premium-pages/advanced-php.php',
			'mysql'      => 'premium-pages/advanced-mysql.php',
		);
		$paid_template = $is_paid_course && isset( $course_templates[ $course_slug ] )
			? $course_templates[ $course_slug ]
			: 'premium-pages/paid-courses.php';
		$paid_courses = locate_template( $paid_template );
		if ( $paid_courses ) { return $paid_courses; }
	}
	return $template;
} );

// The login/sign-up screens replace the WordPress login for visitors.
add_filter( 'login_url', function ( $login_url, $redirect ) {
	$url = pt_url( 'login' );
	return $redirect ? add_query_arg( 'redirect_to', rawurlencode( $redirect ), $url ) : $url;
}, 10, 2 );

add_filter( 'register_url', function () { return pt_url( 'signup' ); } );

// Subscribers don't need the admin toolbar.
add_filter( 'show_admin_bar', function ( $show ) {
	return current_user_can( 'edit_posts' ) ? $show : false;
} );

/* ---------------------------------------------------------------
 * Create the pages on activation
 * ------------------------------------------------------------- */

function pt_setup_pages() {
	$make = function ( $title, $slug, $parent = 0 ) {
		$existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug );
		if ( $existing ) { return $existing->ID; }
		return wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_parent'  => $parent,
			'post_content' => '',
		) );
	};

	$home      = $make( 'Home', 'home' );
	$tutorials = $make( 'Tutorials', 'tutorials' );
	$make( 'Lesson', 'lesson' );
	$make( 'Login', 'login' );
	$make( 'Sign Up', 'signup' );
	foreach ( pt_guides() as $slug => $label ) {
		$make( $label . ' Tutorial', $slug, $tutorials );
	}
	foreach ( pt_resource_pages() as $slug => $title ) {
		$resource_page = $make( $title, $slug );
		if ( $resource_page && 'draft' === get_post_status( $resource_page ) ) {
			wp_update_post( array(
				'ID'          => $resource_page,
				'post_status' => 'publish',
			) );
		}
	}

	$paid_courses_page = $make( 'Advanced Courses', 'advanced-courses' );
	if ( $paid_courses_page && 'draft' === get_post_status( $paid_courses_page ) ) {
		wp_update_post( array( 'ID' => $paid_courses_page, 'post_status' => 'publish' ) );
	}
	foreach ( pt_paid_courses() as $slug => $course ) {
		$course_page = $make( $course['title'], $slug, $paid_courses_page );
		if ( $course_page && 'draft' === get_post_status( $course_page ) ) {
			wp_update_post( array( 'ID' => $course_page, 'post_status' => 'publish' ) );
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	// Pretty permalinks are required for /tutorials/html/ style URLs.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'pt_pages_ready', PT_VERSION );
}
add_action( 'after_switch_theme', 'pt_setup_pages' );
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && get_option( 'pt_pages_ready' ) !== PT_VERSION ) { pt_setup_pages(); }
} );

/* ---------------------------------------------------------------
 * Login + registration (AJAX, uses real WordPress accounts)
 * ------------------------------------------------------------- */

function pt_auth_check() {
	if ( ! check_ajax_referer( 'pt_auth', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Your session expired. Reload the page and try again.' ), 403 );
	}
}

function pt_safe_redirect() {
	$to = isset( $_POST['redirect_to'] ) ? wp_unslash( $_POST['redirect_to'] ) : '';
	return $to ? wp_validate_redirect( $to, home_url( '/' ) ) : home_url( '/' );
}

add_action( 'wp_ajax_nopriv_pt_login', 'pt_ajax_login' );
add_action( 'wp_ajax_pt_login', 'pt_ajax_login' );
function pt_ajax_login() {
	pt_auth_check();
	$email    = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';

	$user = wp_signon( array(
		'user_login'    => $email,
		'user_password' => $password,
		'remember'      => ! empty( $_POST['remember'] ),
	), is_ssl() );

	if ( is_wp_error( $user ) ) {
		// Same message for unknown user and wrong password.
		wp_send_json_error( array( 'message' => 'Incorrect email or password.' ), 401 );
	}
	wp_send_json_success( array( 'message' => 'Welcome back! Redirecting…', 'redirect' => pt_safe_redirect() ) );
}

add_action( 'wp_ajax_nopriv_pt_register', 'pt_ajax_register' );
add_action( 'wp_ajax_pt_register', 'pt_ajax_register' );
function pt_ajax_register() {
	pt_auth_check();

	if ( ! get_option( 'users_can_register' ) ) {
		wp_send_json_error( array( 'message' => 'Registration is currently closed.' ), 403 );
	}

	$name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : '';
	$terms    = isset( $_POST['terms'] ) ? wp_unslash( $_POST['terms'] ) : '';

	if ( ! is_string( $terms ) || '1' !== $terms ) {
		wp_send_json_error( array( 'message' => 'You must agree to the Terms of Service and Privacy Policy.' ), 422 );
	}

	if ( '' === $name ) {
		wp_send_json_error( array( 'message' => 'Enter your full name.' ), 422 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Enter a valid email address.' ), 422 );
	}
	if (
		strlen( $password ) < 8
		|| ! preg_match( '/[a-z]/', $password )
		|| ! preg_match( '/[A-Z]/', $password )
		|| ! preg_match( '/\d/', $password )
		|| ! preg_match( '/[^A-Za-z0-9]/', $password )
	) {
		wp_send_json_error( array( 'message' => 'Use 8+ characters with uppercase and lowercase letters, a number, and a symbol.' ), 422 );
	}
	if ( email_exists( $email ) || username_exists( $email ) ) {
		wp_send_json_error( array( 'message' => 'An account with this email already exists. Try logging in.' ), 409 );
	}

	$parts       = preg_split( '/\s+/', $name, 2 );
	$accepted_at = current_time( 'mysql', true );
	$user_id     = wp_insert_user( array(
		'user_login'   => $email,
		'user_email'   => $email,
		'user_pass'    => $password,
		'display_name' => $name,
		'nickname'     => $name,
		'first_name'   => $parts[0],
		'last_name'    => isset( $parts[1] ) ? $parts[1] : '',
		'role'         => 'subscriber',
		'meta_input'   => array(
			'pt_terms_accepted_version'          => PT_TERMS_VERSION,
			'pt_privacy_policy_accepted_version' => PT_PRIVACY_POLICY_VERSION,
			'pt_policies_accepted_at_gmt'        => $accepted_at,
		),
	) );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => 'We could not create your account. Please try again.' ), 500 );
	}

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );
	wp_send_json_success( array( 'message' => 'Account created. Opening your tutorials…', 'redirect' => home_url( '/' ) ) );
}
