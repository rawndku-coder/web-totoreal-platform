<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a><i class="fa-solid fa-chevron-right small"></i><a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a><i class="fa-solid fa-chevron-right small"></i><span>HTML</span></p><p class="guide-label"><i class="fa-brands fa-html5"></i> Complete learning path</p><h1>HTML from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Start with your first document, learn how to structure real content, then build accessible forms and pages that search engines can understand. Follow the lessons in order.</p><div class="guide-meta"><span><i class="fa-solid fa-layer-group"></i> 3 stages</span><span><i class="fa-solid fa-signal"></i> Beginner to advanced</span><span><i class="fa-solid fa-eye"></i> Examples with output</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 <i class="fa-solid fa-arrow-down"></i></a></div></section>
<section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · Your first document</p><h2>Write a complete HTML page</h2></div></div><p class="concept-copy">HTML uses elements to describe content. The browser reads the document from top to bottom: metadata belongs in <code>head</code>, visible content belongs in <code>body</code>. Most elements have an opening tag, content, and a closing tag.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-beginner">Copy</button></div><pre><code id="html-beginner">&lt;!doctype html&gt;
&lt;html lang="en"&gt;
  &lt;head&gt;
    &lt;meta charset="utf-8"&gt;
    &lt;title&gt;My first page&lt;/title&gt;
  &lt;/head&gt;
  &lt;body&gt;
    &lt;h1&gt;Hello, world!&lt;/h1&gt;
    &lt;p&gt;I am learning HTML.&lt;/p&gt;
  &lt;/body&gt;
&lt;/html&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Browser output</span><span class="output-live">Rendered</span></div><div class="rendered-output"><h3>Hello, world!</h3><p>I am learning HTML.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Try changing the heading text, save the file, and refresh your browser.</span></p></article>
<article class="concept-card" id="structure"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Page structure</p><h2>Use semantic elements and links</h2></div></div><p class="concept-copy">Semantic elements tell browsers and assistive technology what each region means. Use one main heading, meaningful section headings, descriptive links, and landmarks instead of generic containers everywhere.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-intermediate">Copy</button></div><pre><code id="html-intermediate">&lt;header&gt;&lt;h1&gt;Field Notes&lt;/h1&gt;&lt;/header&gt;
&lt;nav aria-label="Main navigation"&gt;
  &lt;a href="#article"&gt;Read the article&lt;/a&gt;
&lt;/nav&gt;
&lt;main&gt;
  &lt;article id="article"&gt;
    &lt;h2&gt;Learning the web&lt;/h2&gt;
    &lt;p&gt;One useful idea at a time.&lt;/p&gt;
  &lt;/article&gt;
&lt;/main&gt;
&lt;footer&gt;Made for curious minds.&lt;/footer&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Page outline</span><span class="output-live">Structure</span></div><div class="rendered-output semantic-output"><header><b>Field Notes</b></header><p>Read the article</p><article><h3>Learning the web</h3><p>One useful idea at a time.</p></article><footer>Made for curious minds.</footer></div></div></div></article>
<article class="concept-card" id="forms-accessibility"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Accessible forms</p><h2>Build a form people can use</h2></div></div><p class="concept-copy">Pair every input with a visible label. Choose the right input type, make required fields explicit, and group related controls. HTML validation helps users, but a server must validate submitted data too.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-advanced">Copy</button></div><pre><code id="html-advanced">&lt;form action="/subscribe" method="post"&gt;
  &lt;label for="email"&gt;Email address&lt;/label&gt;
  &lt;input id="email" name="email"
         type="email" autocomplete="email"
         required&gt;
  &lt;button type="submit"&gt;Subscribe&lt;/button&gt;
&lt;/form&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Form output</span><span class="output-live">Accessible</span></div><div class="rendered-output"><label>Email address<br><input type="email" placeholder="you@example.com"></label><p><button type="button">Subscribe</button></p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Professional checklist: meaningful landmarks, logical heading order, keyboard access, labels, useful alt text, and valid markup.</span></p></article>
<article class="concept-card" id="images-media"><div class="concept-heading"><span class="concept-index">04</span><div><p class="guide-label">Intermediate · Images and media</p><h2>Add images that adapt</h2></div></div><p class="concept-copy">Use descriptive alternative text for meaningful images. The <code>picture</code> element can offer different image files for different screen widths, while width and height help the browser reserve space.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-images">Copy</button></div><pre><code id="html-images">&lt;picture&gt;
  &lt;source media="(min-width: 800px)"
          srcset="wide-landscape.webp"&gt;
  &lt;img src="landscape.webp"
       alt="A lake below a mountain at sunrise"
       width="800" height="500"&gt;
&lt;/picture&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Browser output</span><span class="output-live">Responsive</span></div><div class="rendered-output"><p><b>Image:</b> landscape.webp</p><p>Text alternative: A lake below a mountain at sunrise</p></div></div></div></article>
<article class="concept-card" id="tables"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Intermediate · Structured data</p><h2>Present data with a table</h2></div></div><p class="concept-copy">Tables are for relationships between data, not page layout. Use a caption and header cells so readers understand each column and row.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-tables">Copy</button></div><pre><code id="html-tables">&lt;table&gt;
  &lt;caption&gt;Course durations&lt;/caption&gt;
  &lt;thead&gt;&lt;tr&gt;
    &lt;th scope="col"&gt;Course&lt;/th&gt;
    &lt;th scope="col"&gt;Minutes&lt;/th&gt;
  &lt;/tr&gt;&lt;/thead&gt;
  &lt;tbody&gt;&lt;tr&gt;
    &lt;td&gt;HTML basics&lt;/td&gt;&lt;td&gt;20&lt;/td&gt;
  &lt;/tr&gt;&lt;/tbody&gt;
&lt;/table&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Rendered table</span><span class="output-live">Example</span></div><div class="table-scroll"><table class="query-output"><caption>Course durations</caption><thead><tr><th>Course</th><th>Minutes</th></tr></thead><tbody><tr><td>HTML basics</td><td>20</td></tr></tbody></table></div></div></div></article>
<article class="concept-card" id="metadata"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Advanced · Search and sharing</p><h2>Write useful page metadata</h2></div></div><p class="concept-copy">Metadata describes a page to browsers and search engines. Give every page a unique title, a concise description, and a meaningful language declaration. Metadata does not replace clear page content.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML head</span><button class="copy-code" type="button" data-copy="html-meta">Copy</button></div><pre><code id="html-meta">&lt;html lang="en"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport"
        content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;HTML Basics | Learn Web&lt;/title&gt;
  &lt;meta name="description"
        content="Learn HTML with examples."&gt;
&lt;/head&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Search preview</span><span class="output-live">Example</span></div><div class="rendered-output"><h3>HTML Basics | Learn Web</h3><p>Learn HTML with examples.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Before publishing, validate markup, check keyboard navigation, compress images, and test on mobile.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials') ); ?>">All tutorials</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">Next path: CSS <i class="fa-solid fa-arrow-right"></i></a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics"><span>01</span> First document</a><a href="#structure"><span>02</span> Page structure</a><a href="#forms-accessibility"><span>03</span> Accessible forms</a><a href="#images-media">04 · Images &amp; media</a><a href="#tables">05 · Data tables</a><a href="#metadata">06 · Metadata</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
