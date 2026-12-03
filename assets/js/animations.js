export function initAnimations() {
  const year = document.querySelector('#year');
  if (year) year.textContent = new Date().getFullYear();

  const menuLinks = [...document.querySelectorAll('.menu > a, .dd-toggle')]
    .filter(link => link.hash);

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  initLogoMorph(reduceMotion);

  // Give the first screen one calm, coordinated entrance on every page.
  const entranceTargets = document.querySelectorAll(
    '.hero-text, .hero-visual, .page-hero .container, .guide-hero .container, .lesson-hero .container, .auth-card, .auth-side'
  );
  if (!reduceMotion) {
    requestAnimationFrame(() => {
      entranceTargets.forEach((target, index) => {
        target.style.setProperty('--arrival-delay', `${index * 90}ms`);
        target.classList.add('page-arrive');
      });
    });
  }

  // Reveal content in a measured, staggered rhythm as it enters the viewport.
  // Skip hidden controls, text-heavy lesson content, and anything opted out.
  const revealCandidates = document.querySelectorAll(
    'main section, main .card, main .lang, main .why > div, main .concept-card, main .lesson-panel, main .guide-sidebar, main .community, main .member, main .auth-card'
  );
  if (!reduceMotion && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('motion-visible');
        revealObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -48px 0px' });

    revealCandidates.forEach((element, index) => {
      if (element.matches('.hero, .hero-text, .hero-visual, .page-hero, .guide-hero, .lesson-hero')) return;
      element.classList.add('motion-reveal');
      element.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 70}ms`);
      revealObserver.observe(element);
    });
  } else {
    revealCandidates.forEach(element => element.classList.add('motion-visible'));
  }

  // Add a small pointer-following lift to prominent cards on fine pointers.
  if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('main .card, main .member, main .auth-card').forEach(card => {
      card.addEventListener('pointermove', event => {
        const bounds = card.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - 0.5;
        const y = (event.clientY - bounds.top) / bounds.height - 0.5;
        card.style.setProperty('--pointer-x', `${x * 5}px`);
        card.style.setProperty('--pointer-y', `${y * 5}px`);
      });
      card.addEventListener('pointerleave', () => {
        card.style.setProperty('--pointer-x', '0px');
        card.style.setProperty('--pointer-y', '0px');
      });
    });
  }

  if ('IntersectionObserver' in window) {
    const team = document.querySelector('.team');
    if (team) {
      const members = team.querySelectorAll('.member');
      team.classList.add('reveal-ready');
      const teamObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          teamObserver.unobserve(entry.target);
        });
      }, { threshold: 0.18, rootMargin: '0px 0px -35px 0px' });
      members.forEach(member => teamObserver.observe(member));
    }

    if (menuLinks.length) {
      const activeSectionObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          menuLinks.forEach(link => {
            link.classList.toggle('active', link.hash === `#${entry.target.id}`);
          });
        });
      }, { rootMargin: '-45% 0px -50% 0px' });

      document.querySelectorAll('main section[id]').forEach(section => activeSectionObserver.observe(section));
    }

  }
  const backToTop = document.querySelector('#toTop');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('show', window.scrollY > 600);
    }, { passive: true });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }
}

/** Morph the logo badge into its finished SVG mark on first paint. */
function initLogoMorph(reduceMotion) {
  if (reduceMotion) return;

  const logos = document.querySelectorAll('.logo-mark');
  if (!logos.length) return;

  const badgePath = [32, 3, 57, 17.5, 57, 46.5, 32, 61, 7, 46.5, 7, 17.5, 32, 3];
  const innerPath = [32, 9, 52, 20.5, 52, 43.5, 32, 55, 12, 43.5, 12, 20.5, 32, 9];
  const collapsedPath = [32, 32, 32, 32, 32, 32, 32, 32, 32, 32, 32, 32, 32, 32];
  const pathFromPoints = points => `M${points[0]} ${points[1]} ${points[2]} ${points[3]} ${points[4]} ${points[5]} ${points[6]} ${points[7]} ${points[8]} ${points[9]} ${points[10]} ${points[11]} ${points[12]} ${points[13]}Z`;

  const morph = (path, target, duration, delay = 0) => {
    path.setAttribute('d', pathFromPoints(collapsedPath));
    const start = performance.now() + delay;
    const frame = now => {
      const progress = Math.min(1, Math.max(0, (now - start) / duration));
      const eased = 1 - Math.pow(1 - progress, 3);
      const points = target.map((value, index) => collapsedPath[index] + (value - collapsedPath[index]) * eased);
      path.setAttribute('d', pathFromPoints(points));
      if (progress < 1) requestAnimationFrame(frame);
    };
    requestAnimationFrame(frame);
  };

  logos.forEach(logo => {
    const badge = logo.querySelector('.mark-badge');
    const inner = logo.querySelector('.mark-inner');
    if (!badge || !inner) return;

    const drawable = [...logo.querySelectorAll('.mark-code, .mark-slash')];
    drawable.forEach(path => {
      const length = path.getTotalLength();
      path.style.strokeDasharray = length;
      path.style.strokeDashoffset = length;
    });
    logo.querySelector('.mark-spark')?.classList.add('logo-spark-hidden');

    morph(badge, badgePath, 720);
    morph(inner, innerPath, 620, 100);
    setTimeout(() => {
      drawable.forEach(path => {
        path.style.strokeDashoffset = '0';
      });
      logo.querySelector('.mark-spark')?.classList.remove('logo-spark-hidden');
    }, 460);
  });
}
