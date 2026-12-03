<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › MySQL</p><p class="guide-label"><i class="fa-solid fa-database"></i> Complete learning path</p><h1>MySQL from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Start reading rows, connect related tables, then improve data quality and query performance with professional database concepts.</p><div class="guide-meta"><span>6 concepts</span><span>Beginner to advanced</span><span>Sample query results</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · Read data</p><h2>Select, filter, and sort rows</h2></div></div><p class="concept-copy">A table stores rows and columns. <code>SELECT</code> chooses columns, <code>WHERE</code> filters rows, and <code>ORDER BY</code> sorts the result. Start with explicit column names instead of <code>*</code>.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-beginner">Copy</button></div><pre><code id="sql-beginner">SELECT title, level
FROM courses
WHERE level = 'Beginner'
ORDER BY title ASC;</code></pre></div><div class="output-panel"><div class="example-title"><span>Query result</span><span class="output-live">Sample rows</span></div><div class="table-scroll"><table class="query-output"><thead><tr><th>title</th><th>level</th></tr></thead><tbody><tr><td>CSS Flexbox</td><td>Beginner</td></tr><tr><td>HTML Foundations</td><td>Beginner</td></tr></tbody></table></div></div></div></article>
<article class="concept-card" id="relationships"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Relational data</p><h2>Join related tables</h2></div></div><p class="concept-copy">Relational tables connect through keys. An <code>INNER JOIN</code> returns matching rows; a <code>LEFT JOIN</code> keeps every row from the left table, even when no match exists.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-intermediate">Copy</button></div><pre><code id="sql-intermediate">SELECT learners.name, courses.title
FROM learners
JOIN enrollments
  ON enrollments.learner_id = learners.id
JOIN courses
  ON courses.id = enrollments.course_id;</code></pre></div><div class="output-panel"><div class="example-title"><span>Joined rows</span><span class="output-live">Sample data</span></div><div class="table-scroll"><table class="query-output"><thead><tr><th>name</th><th>title</th></tr></thead><tbody><tr><td>Sam</td><td>HTML Foundations</td></tr><tr><td>Dina</td><td>CSS Flexbox</td></tr></tbody></table></div></div></div></article>
<article class="concept-card" id="quality-performance"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Data and performance</p><h2>Use constraints, transactions, and indexes</h2></div></div><p class="concept-copy">Constraints protect data rules. Transactions make a group of changes succeed or fail together. Indexes can speed up lookups, but add storage and slow writes, so inspect query plans before adding them.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-advanced">Copy</button></div><pre><code id="sql-advanced">CREATE INDEX idx_courses_level
  ON courses(level);

START TRANSACTION;
UPDATE enrollments
SET completed = 1
WHERE learner_id = 42 AND course_id = 7;
COMMIT;

EXPLAIN SELECT id, title
FROM courses
WHERE level = 'Beginner';</code></pre></div><div class="output-panel"><div class="example-title"><span>What to inspect</span><span class="output-live">Query plan</span></div><div class="rendered-output"><p><b>EXPLAIN</b> reports the chosen access path, possible keys, and estimated rows.</p><p>Always compare with realistic data.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Professional habits: choose primary and foreign keys, normalize repeated data, back up safely, and use parameterized queries in application code.</span></p></article><article class="concept-card" id="aggregates"><div class="concept-heading"><span class="concept-index">04</span><div><p class="guide-label">Intermediate · Summarize data</p><h2>Group rows and calculate totals</h2></div></div><p class="concept-copy">Aggregate functions summarize many rows. <code>GROUP BY</code> creates one result per group; <code>HAVING</code> filters groups after the totals are calculated.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-aggregate">Copy</button></div><pre><code id="sql-aggregate">SELECT level, COUNT(*) AS course_count
FROM courses
GROUP BY level
HAVING COUNT(*) &gt;= 2
ORDER BY course_count DESC;</code></pre></div><div class="output-panel"><div class="example-title"><span>Query result</span><span class="output-live">Sample rows</span></div><div class="table-scroll"><table class="query-output"><thead><tr><th>level</th><th>course_count</th></tr></thead><tbody><tr><td>Beginner</td><td>4</td></tr><tr><td>Intermediate</td><td>2</td></tr></tbody></table></div></div></div></article>
<article class="concept-card" id="schema-constraints"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Intermediate · Schema design</p><h2>Protect data with keys and constraints</h2></div></div><p class="concept-copy">A primary key identifies each row. A foreign key connects related tables. <code>NOT NULL</code> and <code>UNIQUE</code> constraints let the database enforce important rules consistently.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-schema">Copy</button></div><pre><code id="sql-schema">CREATE TABLE courses (
  id INT PRIMARY KEY AUTO_INCREMENT,
  slug VARCHAR(100) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL
);

CREATE TABLE enrollments (
  learner_id INT NOT NULL,
  course_id INT NOT NULL,
  PRIMARY KEY (learner_id, course_id),
  FOREIGN KEY (course_id) REFERENCES courses(id)
);</code></pre></div><div class="output-panel"><div class="example-title"><span>Resulting rules</span><span class="output-live">Enforced</span></div><div class="rendered-output"><p>Every course has a unique ID and URL slug.</p><p>An enrollment must refer to a real course.</p></div></div></div></article>
<article class="concept-card" id="transactions"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Advanced · Transactions</p><h2>Make related changes atomic</h2></div></div><p class="concept-copy">A transaction groups database changes. Commit when every operation succeeds; roll back if one step fails so the data does not remain half-updated.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>MySQL</span><button class="copy-code" type="button" data-copy="sql-transaction">Copy</button></div><pre><code id="sql-transaction">START TRANSACTION;

UPDATE accounts
SET balance = balance - 25
WHERE id = 1;
UPDATE accounts
SET balance = balance + 25
WHERE id = 2;

COMMIT;</code></pre></div><div class="output-panel"><div class="example-title"><span>Outcome</span><span class="output-live">Atomic change</span></div><div class="rendered-output"><p>Both balance updates are saved together when committed.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Use parameterized queries, least-privilege database accounts, backups, and EXPLAIN with realistic data when tuning performance.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">Previous: PHP</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">Start again: HTML →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · SELECT basics</a><a href="#relationships">02 · JOIN tables</a><a href="#quality-performance">03 · Performance &amp; safety</a><a href="#aggregates">04 · Aggregates</a><a href="#schema-constraints">05 · Schema design</a><a href="#transactions">06 · Transactions</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a></aside></div></section></main>
