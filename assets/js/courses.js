export function initCourses() {
  const dropdown = document.querySelector('.dropdown');
  const toggle = document.querySelector('.dd-toggle');
  if (!dropdown || !toggle) return;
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
    if (!dropdown.contains(event.relatedTarget)) toggle.setAttribute('aria-expanded', 'false');
  });

  document.addEventListener('click', event => {
    if (!dropdown.contains(event.target)) {
      dropdown.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });
}
