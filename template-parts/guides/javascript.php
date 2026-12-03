<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › JavaScript</p><p class="guide-label"><i class="fa-brands fa-js"></i> Complete learning path</p><h1>JavaScript from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Learn the language basics, connect code to the browser, then work with asynchronous data and handle failures cleanly.</p><div class="guide-meta"><span>6 concepts</span><span>Beginner to advanced</span><span>Interactive output</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · Values and functions</p><h2>Store values and write a function</h2></div></div><p class="concept-copy">Use <code>const</code> by default, and <code>let</code> when a variable must be reassigned. Functions package work into reusable steps. Template strings make readable text from values.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript</span><button class="copy-code" type="button" data-copy="js-beginner">Copy</button></div><pre><code id="js-beginner">const learner = "Sam";
const hours = 3;

function welcome(name, time) {
  return `${name} practiced ${time} hours.`;
}

console.log(welcome(learner, hours));</code></pre></div><div class="output-panel"><div class="example-title"><span>Console output</span><span class="output-live">Expected</span></div><pre class="expected-output">Sam practiced 3 hours.</pre></div></div></article>
<article class="concept-card" id="dom-events"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Browser interaction</p><h2>Respond to an event and update the DOM</h2></div></div><p class="concept-copy">The DOM represents the current page. Select an element and listen for user actions. Change text safely with <code>textContent</code> instead of inserting untrusted HTML.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript</span><button class="copy-code" type="button" data-copy="js-dom">Copy</button></div><pre><code id="js-dom">const button = document.querySelector("#hello");
const output = document.querySelector("#hello-output");

button.addEventListener("click", () => {
  output.textContent = "Button clicked!";
});</code></pre></div><div class="output-panel"><div class="example-title"><span>Try the example</span><span class="output-live">Interactive</span></div><div class="demo-interactive"><p id="hello-output">Click to update this message.</p><button type="button" class="btn btn-solid xs" id="hello">Run example</button></div></div></div></article>
<article class="concept-card" id="async"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Async and errors</p><h2>Load data with async/await</h2></div></div><p class="concept-copy">Network requests take time. <code>await</code> pauses inside an async function until a promise settles. Handle errors with <code>try/catch</code>, and check HTTP status before reading data.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript</span><button class="copy-code" type="button" data-copy="js-async">Copy</button></div><pre><code id="js-async">async function loadCourses() {
  try {
    const response = await fetch("/api/courses");
    if (!response.ok) throw new Error("Request failed");
    const courses = await response.json();
    return courses;
  } catch (error) {
    console.error("Could not load courses", error);
    return [];
  }
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Result handling</span><span class="output-live">Reliable</span></div><div class="rendered-output"><p><b>Success:</b> show returned course data.</p><p><b>Failure:</b> log the error and use an empty list.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Professional JavaScript also uses modules, input validation, accessible UI states, and tests for important behavior.</span></p></article>
<article class="concept-card" id="collections"><div class="concept-heading"><span class="concept-index">04</span><div><p class="guide-label">Beginner · Arrays and objects</p><h2>Group values into useful data</h2></div></div><p class="concept-copy">Arrays hold ordered items; objects group named properties. Use array methods such as <code>filter</code> and <code>map</code> to describe common transformations clearly.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript</span><button class="copy-code" type="button" data-copy="js-collections">Copy</button></div><pre><code id="js-collections">const courses = [
  { title: "HTML", minutes: 20 },
  { title: "JavaScript", minutes: 35 }
];
const longCourses = courses
  .filter(course =&gt; course.minutes &gt; 25)
  .map(course =&gt; course.title);
console.log(longCourses);</code></pre></div><div class="output-panel"><div class="example-title"><span>Console output</span><span class="output-live">Expected</span></div><pre class="expected-output">["JavaScript"]</pre></div></div></article>
<article class="concept-card" id="modules-storage"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Intermediate · Modules and storage</p><h2>Split code into modules</h2></div></div><p class="concept-copy">Modules let files expose only the values another file needs. Browser storage can keep small preferences between visits; do not store secrets in it.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript modules</span><button class="copy-code" type="button" data-copy="js-modules">Copy</button></div><pre><code id="js-modules">// courses.js
export const courseCount = 12;

// app.js
import { courseCount } from "./courses.js";
localStorage.setItem("last-course", "html");
const lastCourse = localStorage.getItem("last-course");
console.log(courseCount, lastCourse);</code></pre></div><div class="output-panel"><div class="example-title"><span>Console output</span><span class="output-live">Expected</span></div><pre class="expected-output">12 html</pre></div></div></article>
<article class="concept-card" id="forms-validation"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Advanced · Input validation</p><h2>Validate forms and show feedback</h2></div></div><p class="concept-copy">Check form values before submitting and provide a clear message. Keep server validation too: client-side checks improve usability but are not a security boundary.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>JavaScript</span><button class="copy-code" type="button" data-copy="js-validate">Copy</button></div><pre><code id="js-validate">const email = "learner@example.com";
const isValid = /^[^@]+@[^@]+\.[^@]+$/.test(email);
console.log(isValid ? "Ready to send" : "Check the email");</code></pre></div><div class="output-panel"><div class="example-title"><span>Validation output</span><span class="output-live">Example</span></div><pre class="expected-output">Ready to send</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Use semantic HTML, safe text APIs, loading/error states, and tests for critical interactions.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">Previous: CSS</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Next: Python →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · Values &amp; functions</a><a href="#dom-events">02 · DOM &amp; events</a><a href="#async">03 · Async data</a><a href="#collections">04 · Arrays &amp; objects</a><a href="#modules-storage">05 · Modules &amp; storage</a><a href="#forms-validation">06 · Form validation</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
