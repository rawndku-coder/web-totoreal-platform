export function initNavigation() {
  const nav = document.querySelector('.nav');
  const toggle = document.querySelector('.nav-toggle');
  if (!nav || !toggle) return;

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  nav.querySelectorAll('.menu a:not(.dd-toggle)').forEach(link => {
    link.addEventListener('click', () => {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      const courseToggle = nav.querySelector('.dd-toggle');
      nav.querySelector('.dropdown')?.classList.remove('open');
      courseToggle?.setAttribute('aria-expanded', 'false');
    });
  });

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || !nav.classList.contains('open')) return;
    nav.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    nav.querySelector('.dropdown')?.classList.remove('open');
    nav.querySelector('.dd-toggle')?.setAttribute('aria-expanded', 'false');
    toggle.focus();
  });
}
