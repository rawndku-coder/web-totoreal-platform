<?php
/**
 * Programming Tutorials theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Bump this when theme assets change so browsers fetch the latest CSS and JS.
define( 'PT_VERSION', '1.0.16' );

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
	return array(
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
HTML
				),
				array(
					'title' => 'Structure complex pages',
					'description' => 'Use landmarks such as header, nav, main, article, and footer to describe a page. Keep heading levels logical and use sectioning elements only when they represent a meaningful part of the content.',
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
HTML
				),
				array(
					'title' => 'Improve metadata and media',
					'description' => 'Write a useful page title and description, declare the document language, and provide image alternatives. Use picture and srcset when different image sources suit different screen sizes.',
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
					'example' => <<<'CSS'
.course-grid {
  display: grid;
  grid-template-columns: repeat(
    auto-fit, minmax(min(100%, 16rem), 1fr)
  );
  gap: 1rem;
}
CSS
				),
				array(
					'title' => 'Create responsive components',
					'description' => 'Container queries let a component respond to the space its parent provides, making reusable cards and sidebars work in different parts of a page.',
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
CSS
				),
				array(
					'title' => 'Use design tokens and themes',
					'description' => 'Store repeated colors, spacing, and typography in custom properties. A theme can override those tokens in one place instead of repeating values across selectors.',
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
CSS
				),
				array(
					'title' => 'Make motion and states accessible',
					'description' => 'Keep keyboard focus visible, use hover and focus states together, and reduce non-essential animation when a visitor asks for less motion.',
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
					'example' => <<<'JS'
// greeting.js
export function greet(name) {
  return `Hello, ${name}!`;
}

// app.js
import { greet } from "./greeting.js";
console.log(greet("Ada"));
JS
				),
				array(
					'title' => 'Load data asynchronously',
					'description' => 'Use async and await to write promise-based code in a readable sequence. Check the response status before parsing data because fetch does not reject for HTTP error statuses.',
					'example' => <<<'JS'
async function loadCourses() {
  const response = await fetch("/api/courses");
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
					'example' => <<<'JS'
const list = document.querySelector("#courses");

list.addEventListener("click", (event) => {
  const button = event.target.closest("[data-course]");
  if (!button) return;

  button.setAttribute("aria-pressed", "true");
});
JS
				),
				array(
					'title' => 'Handle errors and clean up',
					'description' => 'Catch expected failures at the boundary where you can show a useful message. Abort obsolete requests when a view is removed or a newer request replaces them.',
					'example' => <<<'JS'
const controller = new AbortController();

try {
  const response = await fetch("/api/courses", {
    signal: controller.signal,
  });
  if (!response.ok) throw new Error("Could not load courses");
} catch (error) {
  if (error.name !== "AbortError") {
    console.error(error);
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
					'example' => <<<'PYTHON'
def completed_titles(courses):
    return (
        course["title"]
        for course in courses
        if course["complete"]
    )

titles = list(completed_titles(course_data))
PYTHON
				),
				array(
					'title' => 'Model behavior with classes and composition',
					'description' => 'Use classes when related state and behavior belong together. Prefer composing small objects over deep inheritance chains, and keep each object responsible for one clear role.',
					'example' => <<<'PYTHON'
class Course:
    def __init__(self, title, lessons):
        self.title = title
        self.lessons = list(lessons)

    @property
    def lesson_count(self):
        return len(self.lessons)
PYTHON
				),
				array(
					'title' => 'Handle files and expected errors',
					'description' => 'Use a context manager so files close even when an error occurs. Catch specific exceptions you can handle and let unexpected failures remain visible.',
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
				),
				array(
					'title' => 'Create reusable modules and tests',
					'description' => 'Keep reusable functions in importable modules and test behavior with focused assertions. Tests should cover normal cases and important edge cases.',
					'example' => <<<'PYTHON'
def average(scores):
    if not scores:
        raise ValueError("scores cannot be empty")
    return sum(scores) / len(scores)

def test_average():
    assert average([70, 90]) == 80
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
PHP
				),
				array(
					'title' => 'Query databases with prepared statements',
					'description' => 'Bind user-provided values as parameters instead of joining them into SQL. Prepared statements separate query structure from data and help prevent SQL injection.',
					'example' => <<<'PHP'
<?php
$statement = $pdo->prepare(
    'SELECT title FROM courses WHERE id = :id'
);
$statement->execute(['id' => $courseId]);
$course = $statement->fetch();
PHP
				),
				array(
					'title' => 'Validate forms and escape output',
					'description' => 'Validate request data on the server even when the browser has form constraints. Escape values for the output context, such as HTML text, and use CSRF protection for state-changing forms.',
					'example' => <<<'PHP'
<?php
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if (!$email) {
    http_response_code(400);
    exit('Enter a valid email address.');
}

echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
PHP
				),
				array(
					'title' => 'Separate application responsibilities',
					'description' => 'Keep request handling, business rules, and persistence separate. Small functions with clear inputs and outputs are easier to test and reuse.',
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
					'example' => <<<'SQL'
SELECT c.title, l.title AS lesson
FROM courses AS c
JOIN lessons AS l ON l.course_id = c.id
WHERE c.published = 1
ORDER BY c.title, l.position;
SQL
				),
				array(
					'title' => 'Use indexes and inspect query plans',
					'description' => 'Indexes can speed up filters and joins but require storage and add work to writes. Use EXPLAIN to inspect how MySQL plans a query before deciding which index is useful.',
					'example' => <<<'SQL'
CREATE INDEX idx_lessons_course_position
  ON lessons (course_id, position);

EXPLAIN
SELECT title
FROM lessons
WHERE course_id = 12
ORDER BY position;
SQL
				),
				array(
					'title' => 'Protect related changes with transactions',
					'description' => 'Transactions group related writes so they can be committed together or rolled back on failure. Keep transactions short and handle errors in the application.',
					'example' => <<<'SQL'
START TRANSACTION;

UPDATE course_seats
SET available = available - 1
WHERE course_id = 12 AND available > 0;

INSERT INTO enrollments (course_id, user_id)
VALUES (12, 42);

COMMIT;
SQL
				),
				array(
					'title' => 'Design schemas with data integrity',
					'description' => 'Choose appropriate types, primary keys, and foreign keys. Constraints express rules in the database so invalid relationships cannot be stored by mistake.',
					'example' => <<<'SQL'
CREATE TABLE lessons (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  course_id BIGINT NOT NULL,
  title VARCHAR(180) NOT NULL,
  position INT NOT NULL,
  UNIQUE (course_id, position),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);
SQL
				),
			),
		),
	);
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
	wp_enqueue_style( 'pt-main', get_theme_file_uri( 'assets/css/main.css' ), array( 'pt-fonts', 'pt-fontawesome' ), PT_VERSION );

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
	if ( is_page( 'advanced-courses' ) || pt_is_paid_course_page() ) {
		$paid_courses = locate_template( 'paid-courses.php' );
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

	$parts   = preg_split( '/\s+/', $name, 2 );
	$user_id = wp_insert_user( array(
		'user_login'   => $email,
		'user_email'   => $email,
		'user_pass'    => $password,
		'display_name' => $name,
		'nickname'     => $name,
		'first_name'   => $parts[0],
		'last_name'    => isset( $parts[1] ) ? $parts[1] : '',
		'role'         => get_option( 'default_role', 'subscriber' ),
	) );

	if ( is_wp_error( $user_id ) ) {
		wp_send_json_error( array( 'message' => 'We could not create your account. Please try again.' ), 500 );
	}

	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );
	wp_send_json_success( array( 'message' => 'Account created. Opening your tutorials…', 'redirect' => home_url( '/' ) ) );
}
