export function initCourses() {
  const dropdowns = [
    {
      dropdown: document.querySelector('.dropdown'),
      toggle: document.querySelector('.dd-toggle'),
      menu: document.querySelector('.dropdown .dd-menu')
    },
    {
      dropdown: document.querySelector('.pt-courses-menu'),
      toggle: document.querySelector('.pt-courses-menu > a'),
      menu: document.querySelector('.pt-courses-menu > .sub-menu')
    }
  ].filter(item => item.dropdown && item.toggle && item.menu);

  if (!dropdowns.length) return;

  dropdowns.forEach(({ dropdown, toggle, menu }, index) => {
    if (!menu.id) menu.id = `courses-menu-${index + 1}`;
    toggle.setAttribute('aria-controls', menu.id);
    toggle.setAttribute('aria-haspopup', 'true');
    toggle.setAttribute('aria-expanded', 'false');

    toggle.addEventListener('click', event => {
      if (window.innerWidth > 1040) return;
      event.preventDefault();
      const isOpen = dropdown.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });

    dropdown.addEventListener('mouseenter', () => {
      if (window.innerWidth > 1040) toggle.setAttribute('aria-expanded', 'true');
    });
    dropdown.addEventListener('mouseleave', () => {
      if (window.innerWidth > 1040) toggle.setAttribute('aria-expanded', 'false');
    });
    dropdown.addEventListener('focusin', () => toggle.setAttribute('aria-expanded', 'true'));
    dropdown.addEventListener('focusout', event => {
      if (!dropdown.contains(event.relatedTarget)) {
        dropdown.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  });

  document.addEventListener('click', event => {
    dropdowns.forEach(({ dropdown, toggle }) => {
      if (dropdown.contains(event.target)) return;
      dropdown.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  });

  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    dropdowns.forEach(({ dropdown, toggle }) => {
      if (!dropdown.classList.contains('open')) return;
      dropdown.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.focus();
    });
  });
}
