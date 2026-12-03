<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › PHP</p><p class="guide-label"><i class="fa-brands fa-php"></i> Complete learning path</p><h1>PHP from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Learn server-side basics, process form input safely, and connect to a database with prepared statements.</p><div class="guide-meta"><span>7 concepts</span><span>Beginner to advanced</span><span>Sample server output</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · Syntax and output</p><h2>Write your first PHP script</h2></div></div><p class="concept-copy">PHP runs on the server. Place PHP between <code>&lt;?php</code> and <code>?&gt;</code>. Variables begin with <code>$</code>; strings and values can be combined with interpolation.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-beginner">Copy</button></div><pre><code id="php-beginner">&lt;?php
$name = "Sam";
$hours = 3;
echo "{$name} practiced {$hours} hours.";
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Server response</span><span class="output-live">Expected</span></div><pre class="expected-output">Sam practiced 3 hours.</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-info"></i><span>To run PHP, save the file as <code>.php</code> and serve it through PHP or a local development stack. Opening it directly as a file will not execute PHP.</span></p></article>
<article class="concept-card" id="forms"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Forms and validation</p><h2>Validate submitted data</h2></div></div><p class="concept-copy">Read input from the request, validate its format, then escape it before rendering in HTML. Never trust browser-side validation alone.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-form">Copy</button></div><pre><code id="php-form">&lt;?php
$email = filter_input(
    INPUT_POST,
    "email",
    FILTER_VALIDATE_EMAIL
);

if (!$email) {
    http_response_code(400);
    echo "Enter a valid email address.";
    exit;
}

echo "Thanks for getting in touch.";
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Response for valid email</span><span class="output-live">Sample</span></div><div class="rendered-output"><p>Thanks for getting in touch.</p></div></div></div></article>
<article class="concept-card" id="arrays"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Intermediate · Organize data</p><h2>Use associative arrays and loops</h2></div></div><p class="concept-copy">Arrays collect related values. Associative arrays use named keys, and <code>foreach</code> visits each key and value. Escape values when displaying them in HTML.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-arrays">Copy</button></div><pre><code id="php-arrays">&lt;?php
$course = ["name" =&gt; "CSS", "minutes" =&gt; 15];
foreach ($course as $label =&gt; $value) {
    echo htmlspecialchars($label . ": " . $value);
    echo "&lt;br&gt;";
}
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Browser output</span><span class="output-live">Expected</span></div><div class="rendered-output"><p><b>name:</b> CSS</p><p><b>minutes:</b> 15</p></div></div></div></article><article class="concept-card" id="database"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Database and security</p><h2>Use PDO prepared statements</h2></div></div><p class="concept-copy">Prepared statements separate SQL from user data and help prevent SQL injection. Keep credentials outside public source code, handle errors safely, and avoid showing internal exception details to visitors.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP + PDO</span><button class="copy-code" type="button" data-copy="php-pdo">Copy</button></div><pre><code id="php-pdo">&lt;?php
$statement = $pdo-&gt;prepare(
    "SELECT title FROM courses WHERE id = :id"
);
$statement-&gt;execute(["id" =&gt; $courseId]);
$course = $statement-&gt;fetch();

if ($course) {
    echo htmlspecialchars(
        $course["title"], ENT_QUOTES, "UTF-8"
    );
}
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Rendered result</span><span class="output-live">Sample data</span></div><div class="rendered-output"><p>HTML Foundations</p></div><p class="output-caption">The actual result depends on your database row.</p></div></div><p class="concept-tip"><i class="fa-solid fa-shield-halved"></i><span>Production checklist: validate on the server, escape output, parameterize queries, protect secrets, and use HTTPS.</span></p></article><article class="concept-card" id="sessions-security"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Advanced · Sessions and security</p><h2>Keep user state safely</h2></div></div><p class="concept-copy">Sessions keep server-side state between requests. Regenerate the session ID after login, use secure cookie settings, and protect state-changing forms with a CSRF token.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-session">Copy</button></div><pre><code id="php-session">&lt;?php
session_start();
$_SESSION["user_id"] = 42;

if (isset($_SESSION["user_id"])) {
    echo "Signed in";
}
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Response</span><span class="output-live">Expected</span></div><pre class="expected-output">Signed in</pre></div></div></article>
<article class="concept-card" id="functions-organization"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Intermediate · Reusable code</p><h2>Use functions and return types</h2></div></div><p class="concept-copy">Functions give a task one clear name and contract. Type declarations make expected inputs and outputs easier to understand and maintain.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-function">Copy</button></div><pre><code id="php-function">&lt;?php
declare(strict_types=1);

function formatCourse(string $name, int $minutes): string
{
    return "{$name}: {$minutes} minutes";
}

echo formatCourse("CSS", 15);
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Server response</span><span class="output-live">Expected</span></div><pre class="expected-output">CSS: 15 minutes</pre></div></div></article>
<article class="concept-card" id="errors-logging"><div class="concept-heading"><span class="concept-index">07</span><div><p class="guide-label">Advanced · Operations</p><h2>Handle failures without exposing secrets</h2></div></div><p class="concept-copy">Catch expected exceptions at a useful boundary, log diagnostic details privately, and show visitors a safe message. Never print database passwords or stack traces into the page.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>PHP</span><button class="copy-code" type="button" data-copy="php-errors">Copy</button></div><pre><code id="php-errors">&lt;?php
try {
    $course = loadCourse($courseId);
    echo htmlspecialchars($course["title"]);
} catch (Throwable $error) {
    error_log($error-&gt;getMessage());
    http_response_code(500);
    echo "We could not load this course.";
}
?&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Safe failure response</span><span class="output-live">Example</span></div><div class="rendered-output"><p>We could not load this course.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-shield-halved"></i><span>Use CSRF protection, secure cookies, prepared queries, output escaping, and private logs in production.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Previous: Python</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">Next: MySQL →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · PHP basics</a><a href="#forms">02 · Forms</a><a href="#database">03 · PDO &amp; security</a><a href="#sessions-security">05 · Sessions</a><a href="#functions-organization">06 · Functions</a><a href="#errors-logging">07 · Error handling</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
