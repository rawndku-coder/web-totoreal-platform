export function initLanguageExamples() {
  document.querySelectorAll('[data-copy]').forEach(button => {
    button.addEventListener('click', async () => {
      const code = document.getElementById(button.dataset.copy);
      if (!code) return;

      const original = button.innerHTML;
      try {
        await navigator.clipboard.writeText(code.textContent);
        button.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Copied';
      } catch {
        button.textContent = 'Select code to copy';
      }
      window.setTimeout(() => { button.innerHTML = original; }, 1800);
    });
  });

  const showMessage = document.querySelector('#showMessage');
  const message = document.querySelector('#message');
  showMessage?.addEventListener('click', () => {
    if (message) message.textContent = 'Nice work — JavaScript updated this page.';
  });

  const helloButton = document.querySelector('#hello');
  const helloOutput = document.querySelector('#hello-output');
  helloButton?.addEventListener('click', () => {
    if (helloOutput) helloOutput.textContent = 'Button clicked!';
  });
}
