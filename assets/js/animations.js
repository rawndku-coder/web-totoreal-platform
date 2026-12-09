export function initAnimations() {
  const year = document.querySelector('#year');
  if (year) year.textContent = new Date().getFullYear();

  const readingProgress = document.querySelector('#readingProgress');
  if (readingProgress) {
    const progressBar = readingProgress.querySelector('span');
    let progressFrame = 0;
    const updateReadingProgress = () => {
      progressFrame = 0;
      const scrollable = document.documentElement.scrollHeight - window.innerHeight;
      const progress = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 1;
      progressBar.style.transform = `scaleX(${progress})`;
      readingProgress.setAttribute('aria-valuenow', String(Math.round(progress * 100)));
    };
    const queueReadingProgress = () => {
      if (progressFrame) return;
      progressFrame = requestAnimationFrame(updateReadingProgress);
    };
    window.addEventListener('scroll', queueReadingProgress, { passive: true });
    window.addEventListener('resize', queueReadingProgress, { passive: true });
    updateReadingProgress();
  }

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
    'main .card, main .lang, main .why > div, main .concept-card, main .lesson-panel, main .guide-sidebar, main .community, main .member, main .auth-card'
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

function initLogoMorph(reduceMotion) {
  if (reduceMotion) return;

  const logos = document.querySelectorAll('.logo-mark');
  if (!logos.length) return;

  Promise.all([
    import('https://cdn.jsdelivr.net/npm/animejs@4.2.2/dist/modules/animation/animation.js'),
    import('https://cdn.jsdelivr.net/npm/animejs@4.2.2/dist/modules/svg/morphto.js')
  ]).then(([{ animate }, { morphTo }]) => {
      logos.forEach(logo => {
        const trigger = logo.closest('.logo');
        const badge = logo.querySelector('.mark-badge');
        const morphTarget = logo.querySelector('.mark-morph-target');
        const originalShape = badge?.getAttribute('d');
        const hoverShape = morphTarget?.getAttribute('d');
        if (!trigger || !badge || !morphTarget || !originalShape || !hoverShape) return;

        let pointerActive = trigger.matches(':hover');
        let focusActive = trigger.matches(':focus');
        let isMorphed = false;
        let isAnimating = false;

        const updateMorph = () => {
          const shouldMorph = pointerActive || focusActive;
          if (isAnimating || shouldMorph === isMorphed) return;

          morphTarget.setAttribute('d', shouldMorph ? hoverShape : originalShape);
          isAnimating = true;
          animate(badge, {
            d: morphTo(morphTarget),
            duration: 460,
            ease: 'inOutCubic',
            onComplete: () => {
              isMorphed = shouldMorph;
              isAnimating = false;
              updateMorph();
            }
          });
        };

        trigger.addEventListener('pointerenter', () => {
          pointerActive = true;
          updateMorph();
        });
        trigger.addEventListener('pointerleave', () => {
          pointerActive = false;
          updateMorph();
        });
        trigger.addEventListener('focus', () => {
          focusActive = true;
          updateMorph();
        });
        trigger.addEventListener('blur', () => {
          focusActive = false;
          updateMorph();
        });
        updateMorph();
      });
    })
    .catch(error => {
      console.error('Anime.js failed to load; logo morph animation is disabled.', error);
    });
}
