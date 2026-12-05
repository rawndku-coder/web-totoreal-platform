<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a><i class="fa-solid fa-chevron-right small"></i><a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a><i class="fa-solid fa-chevron-right small"></i><span>HTML</span></p><p class="guide-label"><i class="fa-brands fa-html5"></i> Complete learning path</p><h1>HTML from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Start with your first document, learn how to structure real content, then build accessible forms and pages that search engines can understand. Follow the lessons in order.</p><div class="guide-meta"><span><i class="fa-solid fa-layer-group"></i> 12 concepts</span><span><i class="fa-solid fa-signal"></i> Beginner to advanced</span><span><i class="fa-solid fa-eye"></i> Examples with output</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 <i class="fa-solid fa-arrow-down"></i></a></div></section>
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
<article class="concept-card" id="text-semantics"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Beginner · Text meaning</p><h2>Write clear, meaningful text</h2></div></div><p class="concept-copy">Choose an element for meaning before appearance. Use headings for document structure, paragraphs for prose, lists for collections, and emphasis elements when the text itself has emphasis or importance.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-text">Copy</button></div><pre><code id="html-text">&lt;h2&gt;Study schedule&lt;/h2&gt;
&lt;p&gt;HTML is &lt;strong&gt;essential&lt;/strong&gt; for
  the structure of every web page.&lt;/p&gt;

&lt;ul&gt;
  &lt;li&gt;Practice with a small page&lt;/li&gt;
  &lt;li&gt;Validate the markup&lt;/li&gt;
&lt;/ul&gt;

&lt;time datetime="2026-12-04"&gt;December 4&lt;/time&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Rendered text</span><span class="output-live">Meaningful</span></div><div class="rendered-output"><h3>Study schedule</h3><p>HTML is <strong>essential</strong> for the structure of every web page.</p><ul><li>Practice with a small page</li><li>Validate the markup</li></ul><p><time datetime="2026-12-04">December 4</time></p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Use <code>&lt;strong&gt;</code> for importance and <code>&lt;em&gt;</code> for emphasis; avoid semantic elements only to make text bold or italic.</span></p></article>
<article class="concept-card" id="lists-navigation"><div class="concept-heading"><span class="concept-index">07</span><div><p class="guide-label">Intermediate · Lists and navigation</p><h2>Organize links and related items</h2></div></div><p class="concept-copy">Lists communicate relationships, so use <code>ul</code> for unordered items, <code>ol</code> for ranked or ordered items, and <code>dl</code> for terms and descriptions. Wrap site navigation in a <code>nav</code> landmark with clear link text.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-lists">Copy</button></div><pre><code id="html-lists">&lt;nav aria-label="Guide sections"&gt;
  &lt;ol&gt;
    &lt;li&gt;&lt;a href="#basics"&gt;Basics&lt;/a&gt;&lt;/li&gt;
    &lt;li&gt;&lt;a href="#forms"&gt;Forms&lt;/a&gt;&lt;/li&gt;
  &lt;/ol&gt;
&lt;/nav&gt;

&lt;dl&gt;
  &lt;dt&gt;HTML&lt;/dt&gt;
  &lt;dd&gt;Defines page structure and meaning.&lt;/dd&gt;
&lt;/dl&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Navigation result</span><span class="output-live">Organized</span></div><div class="rendered-output"><ol style="margin:.25rem 0 .8rem;padding-left:1.25rem;"><li><a href="#basics">Basics</a></li><li><a href="#forms-accessibility">Forms</a></li></ol><p><b>HTML</b><br>Defines page structure and meaning.</p></div></div></div></article>
<article class="concept-card" id="embedding"><div class="concept-heading"><span class="concept-index">08</span><div><p class="guide-label">Advanced · Embedded and interactive content</p><h2>Embed media and native controls safely</h2></div></div><p class="concept-copy">Use native controls when possible: the <code>button</code>, <code>details</code>, and <code>dialog</code> elements provide useful behavior and keyboard support. Add captions and transcripts to video or audio, and provide a title for embedded documents.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-embed">Copy</button></div><pre><code id="html-embed">&lt;details&gt;
  &lt;summary&gt;What is semantic HTML?&lt;/summary&gt;
  &lt;p&gt;HTML elements describe the meaning of content.&lt;/p&gt;
&lt;/details&gt;

&lt;video controls width="640"&gt;
  &lt;source src="lesson.mp4" type="video/mp4"&gt;
  &lt;track kind="captions" src="lesson.vtt"
         srclang="en" label="English" default&gt;
&lt;/video&gt;

&lt;iframe src="/map" title="Location map"&gt;&lt;/iframe&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Native interaction</span><span class="output-live">Accessible</span></div><div class="rendered-output"><details open><summary>What is semantic HTML?</summary><p>HTML elements describe the meaning of content.</p></details><p>Video: use captions and controls.</p><p>Embedded page: provide a descriptive title.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Native HTML behavior is usually easier to maintain and more accessible than recreating controls with JavaScript and generic elements.</span></p></article>
<article class="concept-card" id="metadata"><div class="concept-heading"><span class="concept-index">09</span><div><p class="guide-label">Advanced · Search and sharing</p><h2>Write useful page metadata</h2></div></div><p class="concept-copy">Metadata describes a page to browsers and search engines. Give every page a unique title, a concise description, and a meaningful language declaration. Metadata does not replace clear page content.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML head</span><button class="copy-code" type="button" data-copy="html-meta">Copy</button></div><pre><code id="html-meta">&lt;html lang="en"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport"
        content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;HTML Basics | Learn Web&lt;/title&gt;
  &lt;meta name="description"
        content="Learn HTML with examples."&gt;
&lt;/head&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Search preview</span><span class="output-live">Example</span></div><div class="rendered-output"><h3>HTML Basics | Learn Web</h3><p>Learn HTML with examples.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Before publishing, validate markup, check keyboard navigation, compress images, and test on mobile.</span></p></article>
<article class="concept-card" id="form-controls"><div class="concept-heading"><span class="concept-index">10</span><div><p class="guide-label">Intermediate · Form controls</p><h2>Group choices and collect structured input</h2></div></div><p class="concept-copy">Use the control that matches the information: checkboxes allow multiple choices, radio buttons select one option from a group, and a select is useful for a compact list. Group related controls with <code>fieldset</code> and describe the group with <code>legend</code>.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-form-controls">Copy</button></div><pre><code id="html-form-controls">&lt;fieldset&gt;
  &lt;legend&gt;Choose your interests&lt;/legend&gt;
  &lt;label&gt;
    &lt;input type="checkbox" name="interest"
           value="design"&gt;
    Web design
  &lt;/label&gt;
  &lt;label&gt;
    &lt;input type="checkbox" name="interest"
           value="accessibility"&gt;
    Accessibility
  &lt;/label&gt;
&lt;/fieldset&gt;

&lt;label for="level"&gt;Experience level&lt;/label&gt;
&lt;select id="level" name="level"&gt;
  &lt;option value="beginner"&gt;Beginner&lt;/option&gt;
  &lt;option value="intermediate"&gt;Intermediate&lt;/option&gt;
&lt;/select&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Grouped choices</span><span class="output-live">Native HTML</span></div><div class="rendered-output"><fieldset style="border:1px solid #b8d9c5;border-radius:.5rem;padding:.7rem;"><legend>Choose your interests</legend><label><input type="checkbox"> Web design</label><br><label><input type="checkbox"> Accessibility</label></fieldset><p style="margin-top:.7rem;">Labels make each control's purpose clear.</p></div></div></div></article>
<article class="concept-card" id="accessibility-details"><div class="concept-heading"><span class="concept-index">11</span><div><p class="guide-label">Advanced · Accessibility details</p><h2>Make accessible names and instructions clear</h2></div></div><p class="concept-copy">Prefer native elements and visible labels. Use an accessible name that describes a control's purpose, associate extra instructions with <code>aria-describedby</code>, and reserve ARIA for cases where native HTML does not express the needed meaning.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>HTML</span><button class="copy-code" type="button" data-copy="html-accessibility">Copy</button></div><pre><code id="html-accessibility">&lt;label for="password"&gt;Password&lt;/label&gt;
&lt;p id="password-help"&gt;
  Use at least 12 characters.
&lt;/p&gt;
&lt;input id="password" name="password"
       type="password" minlength="12"
       autocomplete="new-password"
       aria-describedby="password-help"
       required&gt;

&lt;button type="button"
        aria-expanded="false"
        aria-controls="help-panel"&gt;
  Password help
&lt;/button&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Accessible instructions</span><span class="output-live">Described</span></div><div class="rendered-output"><p><b>Password</b></p><p>Use at least 12 characters.</p><input type="password" minlength="12" placeholder="Enter a password" aria-label="Password"><p>Instructions are associated with their input.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>ARIA adds semantics but does not add behavior. A disclosure button still needs JavaScript to update its expanded state and show or hide its panel.</span></p></article>
<article class="concept-card" id="validate-markup"><div class="concept-heading"><span class="concept-index">12</span><div><p class="guide-label">Professional · Validation and debugging</p><h2>Validate markup and fix common mistakes</h2></div></div><p class="concept-copy">Browsers try to recover from invalid HTML, which can hide structural errors. Validate pages during development, check that IDs are unique and links have destinations, and inspect keyboard navigation in a real browser.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>Markup checklist</span><button class="copy-code" type="button" data-copy="html-validation">Copy</button></div><pre><code id="html-validation">&lt;!-- Good: unique ID and matching label --&gt;
&lt;label for="course-name"&gt;Course name&lt;/label&gt;
&lt;input id="course-name" name="course-name"&gt;

&lt;!-- Avoid duplicate IDs and missing alt text --&gt;
&lt;img src="diagram.webp"
     alt="The three parts of an HTML element"&gt;

&lt;!-- Verify in browser and validator --&gt;
&lt;a href="/tutorials/html"&gt;HTML guide&lt;/a&gt;</code></pre></div><div class="output-panel"><div class="example-title"><span>Before publishing</span><span class="output-live">Check</span></div><div class="rendered-output"><p><b>Structure:</b> valid nesting and unique IDs</p><p><b>Links:</b> destinations work</p><p><b>Images:</b> useful alt text or empty alt when decorative</p><p><b>Keyboard:</b> controls work in a logical order</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Validation catches syntax problems; accessibility still needs keyboard and assistive-technology testing.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials') ); ?>">All tutorials</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">Next path: CSS <i class="fa-solid fa-arrow-right"></i></a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics"><span>01</span> First document</a><a href="#structure"><span>02</span> Page structure</a><a href="#forms-accessibility"><span>03</span> Accessible forms</a><a href="#images-media">04 · Images &amp; media</a><a href="#tables">05 · Data tables</a><a href="#text-semantics">06 · Text semantics</a><a href="#lists-navigation">07 · Lists &amp; navigation</a><a href="#embedding">08 · Embedded content</a><a href="#metadata">09 · Metadata</a><a href="#form-controls">10 · Form controls</a><a href="#accessibility-details">11 · Accessibility details</a><a href="#validate-markup">12 · Validate markup</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/css') ); ?>">CSS</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
