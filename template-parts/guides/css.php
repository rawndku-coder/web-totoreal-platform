<main class="language-page"><section class="guide-hero"><div class="container"><p class="crumbs"><a href="<?php echo esc_url( pt_url('') ); ?>">Home</a> › <a href="<?php echo esc_url( pt_url('tutorials') ); ?>">Tutorials</a> › CSS</p><p class="guide-label"><i class="fa-brands fa-css3-alt"></i> Complete learning path</p><h1>CSS from <span class="g">scratch to pro.</span></h1><p class="guide-intro">Learn to style a page, master modern layout, and build responsive interfaces with reusable design tokens.</p><div class="guide-meta"><span>12 concepts</span><span>Beginner to advanced</span><span>Live visual outputs</span></div><a class="btn btn-solid sm" href="#basics">Begin at lesson 1 ↓</a></div></section><section class="section"><div class="container guide-layout"><div class="guide-main">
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
.course-card__title { color: var(--brand); }</code></pre></div><div class="output-panel"><div class="example-title"><span>Reusable card</span><span class="output-live">Token based</span></div><div class="rendered-output"><h3 class="sample-brand-title">Course title</h3><p>Shared tokens keep related components consistent.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Professional CSS includes responsive tests, accessible contrast, predictable naming, and unused-style cleanup.</span></p></article>
<article class="concept-card" id="cascade"><div class="concept-heading"><span class="concept-index">07</span><div><p class="guide-label">Intermediate · Rule resolution</p><h2>Understand the cascade and specificity</h2></div></div><p class="concept-copy">The cascade resolves competing declarations using origin and importance, specificity, and source order. When specificity ties, the later declaration wins. Keep selectors shallow instead of relying on <code>!important</code>.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-cascade">Copy</button></div><pre><code id="css-cascade">/* Specificity: 0-1-1 */
.notice p { color: #40574b; }

/* Specificity: 0-2-0 */
.notice .warning { color: #9b6719; }

/* Use the cascade; avoid !important */
.button.primary { background: #167448; }</code></pre></div><div class="output-panel"><div class="example-title"><span>Specificity order</span><span class="output-live">Low to high</span></div><div class="rendered-output"><p><b>1.</b> Element: <code>p</code></p><p><b>2.</b> Class: <code>.warning</code></p><p><b>3.</b> ID: <code>#save</code></p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Use lower specificity, scoped component styles, and CSS layers to make large stylesheets predictable.</span></p></article>
<article class="concept-card" id="positioning"><div class="concept-heading"><span class="concept-index">08</span><div><p class="guide-label">Intermediate · Layered interfaces</p><h2>Position elements and control stacking</h2></div></div><p class="concept-copy"><code>position: relative</code> establishes an offset anchor, <code>absolute</code> removes an element from normal flow, and <code>fixed</code> anchors to the viewport. Sticky elements remain in flow until a scroll threshold is reached.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-positioning">Copy</button></div><pre><code id="css-positioning">.card { position: relative; }

.badge {
  position: absolute;
  top: .75rem;
  right: .75rem;
  z-index: 1;
}

.sticky-nav {
  position: sticky;
  top: 0;
  z-index: 20;
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Positioned badge</span><span class="output-live">Absolute</span></div><div class="rendered-output" style="position: relative;"><span style="position:absolute;top:.75rem;right:.75rem;padding:.25rem .5rem;border-radius:.5rem;background:#167448;color:white;font-size:.65rem;font-weight:700;">NEW</span><h3>Product card</h3><p>The badge is positioned relative to this card.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>A <code>z-index</code> works only on positioned elements or flex/grid items and is limited by its stacking context.</span></p></article>
<article class="concept-card" id="modern-css"><div class="concept-heading"><span class="concept-index">09</span><div><p class="guide-label">Advanced · Modern CSS</p><h2>Use fluid sizing and modern functions</h2></div></div><p class="concept-copy">Modern CSS functions make layouts adapt smoothly and containers calculate values. Combine <code>clamp()</code>, <code>min()</code>, <code>max()</code>, and relative units instead of adding many breakpoints.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-modern">Copy</button></div><pre><code id="css-modern">.article {
  width: min(100%, 68rem);
  margin-inline: auto;
  font-size: clamp(1rem, 1rem + 0.5vw, 1.25rem);
}

.card-grid {
  display: grid;
  grid-template-columns:
    repeat(auto-fit, minmax(min(100%, 16rem), 1fr));
  gap: clamp(.75rem, 2vw, 1.5rem);
}

@container (min-width: 36rem) {
  .card { grid-template-columns: 1fr 2fr; }
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Fluid result</span><span class="output-live">Clamp + container</span></div><div class="demo-interactive"><b>Fluid spacing</b><p>Text, width, and columns adapt to available space.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Container queries style descendants based on their container, which is useful for reusable components inside different layouts.</span></p></article>
<article class="concept-card" id="pseudo-elements"><div class="concept-heading"><span class="concept-index">10</span><div><p class="guide-label">Intermediate · Selectors</p><h2>Use pseudo-classes and pseudo-elements</h2></div></div><p class="concept-copy">Pseudo-classes select an element based on state or position, such as <code>:hover</code>, <code>:focus-visible</code>, <code>:first-child</code>, and <code>:not()</code>. Pseudo-elements create a style-only first or last child with <code>::before</code> and <code>::after</code>.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-pseudo">Copy</button></div><pre><code id="css-pseudo">.menu a[aria-current="page"] {
  border-bottom: 2px solid #36d887;
}

.menu li:not(:last-child)::after {
  content: "/";
  margin-inline: .6rem;
  color: #90a89d;
}

.required::after {
  content: " *";
  color: #b94d48;
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Menu sample</span><span class="output-live">Pseudo selector</span></div><div class="rendered-output"><p><b style="border-bottom:2px solid #36d887;">Courses</b><span style="color:#90a89d;"> / </span>Articles</p><p style="margin-top:.8rem;">Name <span style="color:#b94d48;font-weight:700;">*</span></p></div></div></div><p class="concept-tip"><i class="fa-solid fa-lightbulb"></i><span>Decorative <code>::before</code> and <code>::after</code> content should not communicate essential information that assistive technologies cannot access.</span></p></article>
<article class="concept-card" id="transforms"><div class="concept-heading"><span class="concept-index">11</span><div><p class="guide-label">Advanced · Visual effects</p><h2>Transform, clip, and filter elements</h2></div></div><p class="concept-copy">Transforms change an element visually without changing normal document layout. Apply filters sparingly, use clipping when intentional shapes are needed, and prefer transforming <code>opacity</code> and <code>transform</code> for smoother animation.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS</span><button class="copy-code" type="button" data-copy="css-transforms">Copy</button></div><pre><code id="css-transforms">.thumbnail {
  aspect-ratio: 16 / 9;
  object-fit: cover;
  clip-path: inset(0 round 1rem);
  filter: saturate(.9) contrast(1.05);
  transition: transform 180ms ease;
}

.thumbnail:hover {
  transform: scale(1.025);
}

.centered {
  transform: translate(-50%, -50%);
}</code></pre></div><div class="output-panel"><div class="example-title"><span>Visual effect</span><span class="output-live">Transform</span></div><div class="rendered-output"><div style="height:5.8rem;border-radius:1rem;background:linear-gradient(135deg,#36d887,#167448);clip-path:polygon(8% 0,100% 0,92% 100%,0 100%);transform:perspective(300px) rotateX(4deg);"></div><p style="margin-top:.7rem;">Clipping and transforms create a visual effect without changing content flow.</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>A transform can establish a stacking context and may change containing behavior, so test positioned descendants inside transformed parents.</span></p></article>
<article class="concept-card" id="debugging"><div class="concept-heading"><span class="concept-index">12</span><div><p class="guide-label">Professional · Quality and debugging</p><h2>Debug CSS and keep styles maintainable</h2></div></div><p class="concept-copy">Use browser DevTools to inspect the cascade, computed values, box dimensions, and failing responsive layouts. Add temporary outlines only while debugging, then remove them. Keep files modular and remove rules that no longer apply.</p><div class="guide-example-grid"><div class="example-panel"><div class="example-title"><span>CSS debugging checklist</span><button class="copy-code" type="button" data-copy="css-debug">Copy</button></div><pre><code id="css-debug">/* Temporary: find unexpected overflow */
* { outline: 1px solid red; }

/* Check the final computed value */
getComputedStyle(element).width

/* Useful responsive test widths */
320px, 375px, 768px, 1024px, 1440px

/* Before shipping */
/* 1. Validate HTML and CSS */
/* 2. Check keyboard focus */
/* 3. Test forced and reduced motion */
/* 4. Check text enlargement */</code></pre></div><div class="output-panel"><div class="example-title"><span>Production checklist</span><span class="output-live">Ship-ready</span></div><div class="rendered-output"><p><b>Layout:</b> no horizontal overflow</p><p><b>Content:</b> readable at 200% zoom</p><p><b>Interaction:</b> visible keyboard focus</p><p><b>Motion:</b> reduced-motion fallback</p></div></div></div><p class="concept-tip"><i class="fa-solid fa-circle-check"></i><span>Prefer browser or Lighthouse accessibility checks, but also test manually with a keyboard and a real narrow viewport.</span></p></article><div class="guide-next"><a class="btn btn-ghost sm" href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">Previous: HTML</a><a class="btn btn-solid sm" href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">Next: JavaScript →</a></div></div><aside class="guide-sidebar"><p class="guide-label">Learning path</p><a href="#basics">01 · CSS foundations</a><a href="#layout">02 · Flexbox &amp; Grid</a><a href="#responsive-design">03 · Responsive themes</a><a href="#type-and-color">04 · Typography</a><a href="#states-motion">05 · Interaction states</a><a href="#components">06 · Reusable components</a><a href="#cascade">07 · Cascade &amp; specificity</a><a href="#positioning">08 · Positioning &amp; stacking</a><a href="#modern-css">09 · Modern CSS functions</a><a href="#pseudo-elements">10 · Pseudo selectors</a><a href="#transforms">11 · Transforms &amp; effects</a><a href="#debugging">12 · Debugging CSS</a><hr><p class="guide-label">Other languages</p><a href="<?php echo esc_url( pt_url('tutorials/html') ); ?>">HTML</a><a href="<?php echo esc_url( pt_url('tutorials/javascript') ); ?>">JavaScript</a><a href="<?php echo esc_url( pt_url('tutorials/python') ); ?>">Python</a><a href="<?php echo esc_url( pt_url('tutorials/php') ); ?>">PHP</a><a href="<?php echo esc_url( pt_url('tutorials/mysql') ); ?>">MySQL</a></aside></div></section></main>
