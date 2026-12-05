<?php
/**
 * Programming Tutorials theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Bump this when theme assets or generated WordPress pages change.
define( 'PT_VERSION', '1.0.19' );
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
		$courses[ $course_slug ]['lessons'] = array_merge( $courses[ $course_slug ]['lessons'], $lessons );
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

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	load_theme_textdomain( 'programming-tutorials', get_template_directory() . '/languages' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'pt-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap', array(), null );
	wp_enqueue_style( 'pt-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
	$main_css = get_theme_file_path( 'assets/css/main.css' );
	wp_enqueue_style( 'pt-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'pt-fonts', 'pt-fontawesome' ), PT_VERSION . '.' . filemtime( $main_css ) );

	// main.js is an ES module that imports its sibling files.
	wp_enqueue_script( 'pt-main', get_theme_file_uri( 'assets/js/main.js' ), array(), PT_VERSION, true );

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
	if ( strlen( $password ) < 8 ) {
		wp_send_json_error( array( 'message' => 'Use a password with at least 8 characters.' ), 422 );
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
