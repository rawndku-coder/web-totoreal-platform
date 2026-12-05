<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › Python</p><p class="guide-label"><i class="fa-brands fa-python"></i> Complete learning path</p><h1>Python from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Begin with values and functions, process collections, then write robust object-oriented code that handles files and errors.</p><div class="guide-meta"><span>12 concepts</span><span>Beginner to advanced</span><span>Code with expected output</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · Variables and functions</p><h2>Work with values</h2></div></div><p class="concept-copy">Names refer to values. Python has strings, numbers, and booleans. Define a function with <code>def</code>, indent its body, and use <code>return</code> to send a result back.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-beginner">Copy</button></div><pre><code id="py-beginner">name = "Sam"
hours = 3

def welcome(person, time):
    return f"{person} practiced {time} hours."

print(welcome(name, hours))</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">Sam practiced 3 hours.</pre></div></div></article>
<article class="concept-card" id="collections"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Collections</p><h2>Loop through data and filter it</h2></div></div><p class="concept-copy">Lists keep ordered values; dictionaries map keys to values. A loop processes each item, while a condition selects which items need work.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-intermediate">Copy</button></div><pre><code id="py-intermediate">courses = ["HTML", "CSS", "Python"]
long_names = [name for name in courses if len(name) > 3]

for name in long_names:
    print(f"Keep learning {name}!")</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">Keep learning HTML!
Keep learning Python!</pre><p class="output-caption">CSS is filtered out because its name has only three characters.</p></div></div></article>
<article class="concept-card" id="robust-code"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Reliable programs</p><h2>Use classes and handle errors</h2></div></div><p class="concept-copy">Classes bundle related state and behavior. Use context managers to close files safely, and handle expected errors close to where they can occur.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-advanced">Copy</button></div><pre><code id="py-advanced">class Course:
    def __init__(self, title):
        self.title = title

try:
    with open("course.txt", encoding="utf-8") as file:
        course = Course(file.read().strip())
    print(course.title)
except FileNotFoundError:
    print("Create course.txt first.")</code></pre></div><div class="output-panel"><div class="example-title"><span>Example output</span><span class="output-live">Depends on file</span></div><pre class="expected-output">If file exists: its title
If missing: Create course.txt first.</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Pro-level habits: virtual environments, type hints, focused modules, tests, logging, and clear error messages.</span></p></article><article class="concept-card" id="modules-types"><div class="concept-heading"><span class="concept-index">04</span><div><p class="guide-label">Intermediate · Modules and types</p><h2>Organize code into modules</h2></div></div><p class="concept-copy">Modules keep related functions together. Type hints document expected values and help editors catch mistakes; Python does not enforce them automatically at runtime.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-modules">Copy</button></div><pre><code id="py-modules">def course_minutes(title: str, minutes: int) -&gt; str:
    return f"{title}: {minutes} minutes"

print(course_minutes("HTML", 20))</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">HTML: 20 minutes</pre></div></div></article>
<article class="concept-card" id="json-files"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Intermediate · Files and JSON</p><h2>Read and write structured data</h2></div></div><p class="concept-copy">The <code>json</code> module converts between Python values and JSON text. Use <code>with</code> so files close automatically, and handle invalid or missing data.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-json">Copy</button></div><pre><code id="py-json">import json

course = {"title": "HTML", "minutes": 20}
with open("course.json", "w", encoding="utf-8") as file:
    json.dump(course, file)
print(json.dumps(course))</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">{"title": "HTML", "minutes": 20}</pre></div></div></article>
<article class="concept-card" id="testing"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Advanced · Testing and quality</p><h2>Check behavior with a unit test</h2></div></div><p class="concept-copy">A small test verifies one behavior and makes future changes safer. Keep functions focused so they are easier to test, reuse, and explain.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-test">Copy</button></div><pre><code id="py-test">def total_minutes(values: list[int]) -&gt; int:
    return sum(values)


def test_total_minutes():
    assert total_minutes([10, 15]) == 25


test_total_minutes()
print("1 test passed")</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">1 test passed</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Use a virtual environment, install dependencies intentionally, format code consistently, and write tests around important behavior.</span></p></article>
<article class="concept-card" id="dictionaries-sets"><div class="concept-heading"><span class="concept-index">07</span><div><p class="guide-label">Beginner · Dictionaries and sets</p><h2>Choose the right collection</h2></div></div><p class="concept-copy">Dictionaries map unique keys to values for fast lookups. Sets keep unique values and support membership checks. Choose a collection based on how you need to access or compare the data.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-dictionaries">Copy</button></div><pre><code id="py-dictionaries">minutes = {"HTML": 20, "CSS": 25}
completed = {"HTML", "Python"}

for title, duration in minutes.items():
    if title not in completed:
        print(f"Try {title}: {duration} minutes")

print("Completed:", len(completed))</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">Try CSS: 25 minutes
Completed: 2</pre></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Dictionary keys must be hashable. Use immutable values such as strings and numbers for common lookup keys.</span></p></article>
<article class="concept-card" id="function-parameters"><div class="concept-heading"><span class="concept-index">08</span><div><p class="guide-label">Intermediate · Function parameters</p><h2>Use defaults and keyword arguments carefully</h2></div></div><p class="concept-copy">Keyword arguments make calls easier to understand, and default values make optional behavior explicit. Avoid mutable defaults such as lists: Python creates a default object once when the function is defined.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-parameters">Copy</button></div><pre><code id="py-parameters">def add_topic(title: str, topics: list[str] | None = None):
    if topics is None:
        topics = []
    topics.append(title)
    return topics

first = add_topic("HTML")
second = add_topic("CSS", topics=first)
print(second)</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">['HTML', 'CSS']</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>The union type syntax shown here requires Python 3.10 or later; on older versions, use <code>Optional[list[str]]</code>.</span></p></article>
<article class="concept-card" id="comprehensions"><div class="concept-heading"><span class="concept-index">09</span><div><p class="guide-label">Intermediate · Comprehensions</p><h2>Transform data with readable comprehensions</h2></div></div><p class="concept-copy">List and dictionary comprehensions create collections from an iterable with a clear expression and optional condition. Keep them simple; use a regular loop when the transformation needs several steps.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-comprehensions">Copy</button></div><pre><code id="py-comprehensions">courses = [
    {"title": "HTML", "minutes": 20},
    {"title": "CSS", "minutes": 25},
    {"title": "Python", "minutes": 40},
]

long_courses = {
    course["title"]: course["minutes"]
    for course in courses
    if course["minutes"] &gt;= 25
}
print(long_courses)</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">{'CSS': 25, 'Python': 40}</pre></div></div></article>
<article class="concept-card" id="exceptions"><div class="concept-heading"><span class="concept-index">10</span><div><p class="guide-label">Advanced · Exceptions</p><h2>Raise and handle specific errors</h2></div></div><p class="concept-copy">Raise an exception when a function cannot meet its documented requirements. Catch only errors the current code can handle, and avoid hiding unexpected failures with a broad empty <code>except</code>.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-exceptions">Copy</button></div><pre><code id="py-exceptions">def course_minutes(value: int) -&gt; int:
    if value &lt;= 0:
        raise ValueError("Minutes must be positive")
    return value

try:
    print(course_minutes(0))
except ValueError as error:
    print(f"Invalid course: {error}")</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Handled</span></div><pre class="expected-output">Invalid course: Minutes must be positive</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Use <code>finally</code> for cleanup that must happen whether an operation succeeds or fails; prefer <code>with</code> for files and other context-managed resources.</span></p></article>
<article class="concept-card" id="generators"><div class="concept-heading"><span class="concept-index">11</span><div><p class="guide-label">Advanced · Iteration and generators</p><h2>Generate values on demand</h2></div></div><p class="concept-copy">A generator yields one value at a time instead of building a complete result list in memory. This is useful for large inputs and streams that can be processed incrementally.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-generators">Copy</button></div><pre><code id="py-generators">def even_numbers(limit: int):
    for number in range(limit):
        if number % 2 == 0:
            yield number

for number in even_numbers(6):
    print(number)</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">0
2
4</pre></div></div></article>
<article class="concept-card" id="dataclasses"><div class="concept-heading"><span class="concept-index">12</span><div><p class="guide-label">Advanced · Data modeling</p><h2>Represent structured records with dataclasses</h2></div></div><p class="concept-copy">A dataclass generates common methods such as initialization and readable representation for classes that primarily store data. Add type hints to make the record's expected shape clear.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Python</span><button class="copy-code" type="button" data-copy="py-dataclass">Copy</button></div><pre><code id="py-dataclass">from dataclasses import dataclass

@dataclass
class Course:
    title: str
    minutes: int

    def summary(self) -&gt; str:
        return f"{self.title}: {self.minutes} minutes"

course = Course("Python", 40)
print(course.summary())</code></pre></div><div class="output-panel"><div class="example-title"><span>Terminal output</span><span class="output-live">Expected</span></div><pre class="expected-output">Python: 40 minutes</pre></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Use a regular class when an object needs complex initialization, controlled mutation, or behavior beyond storing a few fields.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">Previous: JavaScript</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">Next: PHP →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · Values &amp; functions</a><a href="#collections">02 · Lists &amp; loops</a><a href="#robust-code">03 · Classes &amp; errors</a><a href="#modules-types">04 · Modules &amp; types</a><a href="#json-files">05 · Files &amp; JSON</a><a href="#testing">06 · Testing</a><a href="#dictionaries-sets">07 · Dictionaries &amp; sets</a><a href="#function-parameters">08 · Function parameters</a><a href="#comprehensions">09 · Comprehensions</a><a href="#exceptions">10 · Exceptions</a><a href="#generators">11 · Generators</a><a href="#dataclasses">12 · Dataclasses</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
