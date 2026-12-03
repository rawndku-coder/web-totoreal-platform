<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › CSS</p><p class="guide-label"><i class="fa-brands fa-css3-alt"></i> Complete learning path</p><h1>CSS from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Learn to style a page, master modern layout, and build responsive interfaces with reusable design tokens.</p><div class="guide-meta"><span>6 concepts</span><span>Beginner to advanced</span><span>Live visual outputs</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
<article class="concept-card" id="basics"><div class="concept-heading"><span class="concept-index">01</span><div><p class="guide-label">Beginner · The cascade</p><h2>Selectors, colors, and the box model</h2></div></div><p class="concept-copy">A CSS rule selects elements and applies declarations. Every element is a box: content, padding, border, and margin. Set <code>box-sizing</code> once so sizing stays predictable.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-beginner">Copy</button></div><pre><code id="css-beginner">* { box-sizing: border-box; }
body { font-family: system-ui, sans-serif; }
.card {
  padding: 1.25rem;
  border: 1px solid #b8d9c5;
  border-radius: 1rem;
  background: #f4faf6;
  color: #173125;
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Styled output</span><span class="output-live">Live</span></div><div class="rendered-output"><h3>A styled card</h3><p>Padding gives this content room to breathe.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Use browser developer tools to inspect computed styles and test values.</span></p></article>
<article class="concept-card" id="layout"><div class="concept-heading"><span class="concept-index">02</span><div><p class="guide-label">Intermediate · Layout</p><h2>Choose Flexbox or Grid</h2></div></div><p class="concept-copy">Flexbox distributes items along one axis, ideal for toolbars and navigation. Grid controls rows and columns together, ideal for page sections and card collections.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS Grid</span><button class="copy-code" type="button" data-copy="css-intermediate">Copy</button></div><pre><code id="css-intermediate">.cards {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(220px, 1fr));
  gap: 1rem;
}
.toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Responsive cards</span><span class="output-live">Live</span></div><div class="demo-grid"><b>HTML</b><b>CSS</b><b>JavaScript</b></div><p class="output-caption">Cards automatically make columns that fit their container.</p></div></div></article>
<article class="concept-card" id="responsive-design"><div class="concept-heading"><span class="concept-index">03</span><div><p class="guide-label">Advanced · Production styling</p><h2>Build responsive themes with variables</h2></div></div><p class="concept-copy">Use custom properties for a small design system. Add breakpoints only when the layout needs them, keep focus states visible, and respect reduced-motion preferences.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-advanced">Copy</button></div><pre><code id="css-advanced">:root {
  --surface: #102b20;
  --accent: #36d887;
  --space: clamp(1rem, 3vw, 2rem);
}
.page { padding: var(--space); }
@media (max-width: 40rem) {
  .toolbar { align-items: stretch; }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    scroll-behavior: auto !important;
    animation-duration: .01ms !important;
  }
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Professional result</span><span class="output-live">Adaptable</span></div><div class="demo-interactive"><b>Design tokens</b><p>Consistent spacing, color, and motion for every screen size.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>The media query changes the toolbar layout when the viewport is 40rem wide or narrower.</span></p></article>
<article class="concept-card" id="type-and-color"><div class="concept-heading"><span class="concept-index">04</span><div><p class="guide-label">Beginner · Visual hierarchy</p><h2>Style readable text and color</h2></div></div><p class="concept-copy">Typography, line length, and contrast all affect readability. Use a small type scale and verify that text remains easy to read against its background.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-type">Copy</button></div><pre><code id="css-type">.article {
  color: #173125;
  font: 400 1rem/1.7 system-ui, sans-serif;
  max-width: 68ch;
}
.article h1 {
  color: #0b402b;
  font-size: clamp(2rem, 5vw, 3.5rem);
  line-height: 1.1;
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Type sample</span><span class="output-live">Readable</span></div><div class="rendered-output"><h3 class="sample-article-title">A clear heading</h3><p>Comfortable line height makes longer explanations easier to follow.</p></div></div></div></article>
<article class="concept-card" id="states-motion"><div class="concept-heading"><span class="concept-index">05</span><div><p class="guide-label">Intermediate · Interaction design</p><h2>Style focus, hover, and motion states</h2></div></div><p class="concept-copy">Interactive controls need visible hover and keyboard focus states. Keep transitions short and respect users who request less motion.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-states">Copy</button></div><pre><code id="css-states">.button {
  transition: transform 160ms ease,
              background-color 160ms ease;
}
.button:hover { transform: translateY(-2px); }
.button:focus-visible {
  outline: 3px solid #d8b66e;
  outline-offset: 3px;
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { transition-duration: 0.01ms; }
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Control states</span><span class="output-live">Accessible</span></div><div class="demo-interactive"><button class="btn btn-solid xs" type="button">Hover or focus me</button><p>Focus remains visible when using a keyboard.</p></div></div></div></article>
<article class="concept-card" id="components"><div class="concept-heading"><span class="concept-index">06</span><div><p class="guide-label">Advanced · Maintainable CSS</p><h2>Build reusable component styles</h2></div></div><p class="concept-copy">Use custom properties for shared design decisions. Keep selectors specific enough to be clear, but avoid long chains that are hard to override.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-components">Copy</button></div><pre><code id="css-components">:root {
  --brand: #167448;
  --surface: #f4faf6;
  --radius-card: 1rem;
}
.course-card {
  border-radius: var(--radius-card);
  background: var(--surface);
}
.course-card__title { color: var(--brand); }</code></pre></div><div class="output-panel"><div class="example-title"><span>Reusable card</span><span class="output-live">Token based</span></div><div class="rendered-output"><h3 class="sample-brand-title">Course title</h3><p>Shared tokens keep related components consistent.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Professional CSS includes responsive tests, accessible contrast, predictable naming, and unused-style cleanup.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">Previous: HTML</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">Next: JavaScript →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · CSS foundations</a><a href="#layout">02 · Flexbox &amp; Grid</a><a href="#responsive-design">03 · Responsive themes</a><a href="#type-and-color">04 · Typography</a><a href="#states-motion">05 · Interaction states</a><a href="#components">06 · Reusable components</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
