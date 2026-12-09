export function initSearch() {
  const input = document.querySelector('#searchInput');
  const grid = document.querySelector('#tutorialGrid');
  const courseGrid = document.querySelector('#languages .lang-grid');
  if (!input || (!grid && !courseGrid)) return;

  const tutorialCards = grid ? [...grid.querySelectorAll('.card')] : [];
  const courseCards = courseGrid ? [...courseGrid.querySelectorAll('.lang')] : [];
  const cards = [...courseCards, ...tutorialCards];
  const resultGrids = [courseGrid, grid].filter(Boolean);
  const noResult = document.querySelector('#noResult');
  const reservedGridHeights = new Map();
  let searchScrollPosition = null;
  let scrollRestoreFrame = 0;
  const results = document.createElement('div');
  results.className = 'search-results';
  results.id = 'searchResults';
  results.setAttribute('role', 'listbox');
  results.setAttribute('aria-label', 'Search results');
  results.hidden = true;
  input.setAttribute('aria-controls', results.id);
  input.setAttribute('aria-autocomplete', 'list');
  input.form?.append(results);

  const restoreSearchScrollPosition = () => {
    if (searchScrollPosition === null) searchScrollPosition = window.scrollY;
    const scrollPosition = searchScrollPosition;
    cancelAnimationFrame(scrollRestoreFrame);
    scrollRestoreFrame = requestAnimationFrame(() => {
      scrollRestoreFrame = 0;
      if (window.scrollY === scrollPosition) return;
      const previousBehavior = document.documentElement.style.scrollBehavior;
      document.documentElement.style.scrollBehavior = 'auto';
      window.scrollTo(0, scrollPosition);
      document.documentElement.style.scrollBehavior = previousBehavior;
    });
  };

  input.addEventListener('pointerdown', () => { searchScrollPosition = window.scrollY; });
  input.addEventListener('focus', () => {
    if (searchScrollPosition === null) searchScrollPosition = window.scrollY;
  });
  input.addEventListener('blur', () => {
    searchScrollPosition = null;
    cancelAnimationFrame(scrollRestoreFrame);
    scrollRestoreFrame = 0;
  });

  const restoreFocusedSearchScrollPosition = () => {
    if (searchScrollPosition !== null) restoreSearchScrollPosition();
  };
  window.addEventListener('resize', restoreFocusedSearchScrollPosition, { passive: true });
  window.visualViewport?.addEventListener('resize', restoreFocusedSearchScrollPosition, { passive: true });

  // Filtering at the bottom of the page can shrink the document and make the
  // browser clamp scrollY upward. Hold the old grid height until the user
  // returns to the top, where releasing it cannot move their reading position.
  window.addEventListener('scroll', () => {
    if (window.scrollY > 0 || !reservedGridHeights.size) return;
    resultGrids.forEach(resultGrid => { resultGrid.style.minHeight = ''; });
    reservedGridHeights.clear();
  }, { passive: true });

  input.form?.addEventListener('submit', event => event.preventDefault());

  input.addEventListener('input', () => {
    const query = input.value.trim().toLowerCase();
    const keepScrollPosition = window.scrollY > 0;
    const previousGridHeights = new Map(
      resultGrids.map(resultGrid => [resultGrid, resultGrid.getBoundingClientRect().height])
    );
    resultGrids.forEach(resultGrid => {
      resultGrid.style.overflowAnchor = query ? 'none' : '';
    });
    let visibleCount = 0;

    const matches = [];
    cards.forEach(card => {
      const searchableText = `${card.dataset.title || ''} ${card.textContent}`.toLowerCase();
      const isMatch = searchableText.includes(query);
      card.hidden = Boolean(query) && !isMatch;
      if (isMatch) {
        visibleCount++;
        if (query) matches.push(card);
      }
    });

    if (noResult) noResult.hidden = visibleCount !== 0;
    results.replaceChildren();
    results.hidden = !query;

    if (query && matches.length) {
      matches.slice(0, 8).forEach(card => {
        const link = card.matches('a[href]') ? card : card.querySelector('a[href]');
        if (!link) return;

        const item = document.createElement('a');
        item.className = 'search-result';
        item.href = link.href;
        item.setAttribute('role', 'option');

        const title = document.createElement('strong');
        title.textContent = card.querySelector('h3, b')?.textContent.trim()
          || card.dataset.title
          || card.textContent.trim();
        item.append(title);

        const detail = document.createElement('span');
        detail.textContent = card.querySelector('.card-body p, small')?.textContent.trim()
          || 'Explore this course';
        item.append(detail);
        results.append(item);
      });
    }

    if (query && !results.children.length) {
      const empty = document.createElement('p');
      empty.className = 'search-results-empty';
      empty.textContent = 'No matching courses or tutorials.';
      results.append(empty);
    }

    if (keepScrollPosition) {
      resultGrids.forEach(resultGrid => {
        const hasHiddenCards = [...resultGrid.children].some(card => card.hidden);
        if (!hasHiddenCards) return;

        const reservedHeight = Math.max(
          reservedGridHeights.get(resultGrid) || 0,
          previousGridHeights.get(resultGrid) || 0
        );
        reservedGridHeights.set(resultGrid, reservedHeight);
        resultGrid.style.minHeight = `${reservedHeight}px`;
      });
    } else {
      reservedGridHeights.clear();
      resultGrids.forEach(resultGrid => { resultGrid.style.minHeight = ''; });
    }

    restoreSearchScrollPosition();
  });
}
