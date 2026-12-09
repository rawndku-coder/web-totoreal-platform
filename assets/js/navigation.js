export function initNavigation() {
  const nav = document.querySelector('.nav');
  const toggle = document.querySelector('.nav-toggle');
  if (!nav || !toggle) return;
  const main = document.querySelector('main');
  if (main) {
    if (!main.id) main.id = 'main-content';
    document.querySelector('.skip-link')?.setAttribute('href', '#' + main.id);
  }

  const closeNavigation = () => {
    nav.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open menu');
    const icon = toggle.querySelector('i');
    icon?.classList.remove('fa-xmark');
    icon?.classList.add('fa-bars');
    nav.querySelectorAll('.dropdown, .pt-courses-menu').forEach(dropdown => dropdown.classList.remove('open'));
    nav.querySelectorAll('.dd-toggle, .pt-courses-menu > a').forEach(link => link.setAttribute('aria-expanded', 'false'));
  };

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
    const icon = toggle.querySelector('i');
    icon?.classList.toggle('fa-bars', !isOpen);
    icon?.classList.toggle('fa-xmark', isOpen);
    if (!isOpen) {
      nav.querySelectorAll('.dropdown, .pt-courses-menu').forEach(dropdown => dropdown.classList.remove('open'));
      nav.querySelectorAll('.dd-toggle, .pt-courses-menu > a').forEach(link => link.setAttribute('aria-expanded', 'false'));
    }
  });

  nav.querySelectorAll('.menu a:not(.dd-toggle)').forEach(link => {
    if (!link.parentElement?.classList.contains('pt-courses-menu')) {
      link.addEventListener('click', closeNavigation);
    }
  });

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || !nav.classList.contains('open')) return;
    closeNavigation();
    toggle.focus();
  });

  document.addEventListener('click', event => {
    if (!nav.classList.contains('open') || nav.contains(event.target)) return;
    closeNavigation();
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1040) closeNavigation();
  });
}
