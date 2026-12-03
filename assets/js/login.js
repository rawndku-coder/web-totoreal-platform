const PT = window.PT || {};

async function sendAuth(action, form, status, fields) {
  const button = form.querySelector('[type="submit"]');
  const body = new FormData();
  body.append('action', action);
  body.append('nonce', PT.nonce || '');
  const back = new URLSearchParams(window.location.search).get('redirect_to');
  if (back) body.append('redirect_to', back);
  Object.entries(fields).forEach(([key, value]) => body.append(key, value));
  if (button) button.disabled = true;
  status.textContent = 'Please wait…';
  try {
    const response = await fetch(PT.ajax, { method: 'POST', body, credentials: 'same-origin' });
    const result = await response.json();
    status.textContent = result?.data?.message || (result?.success ? 'Done.' : 'Something went wrong.');
    if (result?.success) {
      window.setTimeout(() => { window.location.href = result.data.redirect || PT.home || '/'; }, 500);
      return;
    }
  } catch {
    status.textContent = 'Could not reach the server. Please try again.';
  }
  if (button) button.disabled = false;
}

const passwordScore = value => [
  value.length >= 8,
  /[a-z]/.test(value) && /[A-Z]/.test(value),
  /\d/.test(value),
  /[^A-Za-z0-9]/.test(value)
].filter(Boolean).length;

function setFieldError(field, message) {
  const error = field.closest('.field')?.querySelector('.err');
  if (error) error.textContent = message;
  field.setAttribute('aria-invalid', String(Boolean(message)));
  return !message;
}

function initPasswordVisibility() {
  document.querySelectorAll('.eye').forEach(button => {
    button.addEventListener('click', () => {
      const field = button.closest('.input')?.querySelector('input');
      if (!field) return;
      const showing = field.type === 'password';
      field.type = showing ? 'text' : 'password';
      button.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
      button.innerHTML = `<i class="fa-regular ${showing ? 'fa-eye-slash' : 'fa-eye'}" aria-hidden="true"></i>`;
    });
  });
}

function initSignup() {
  const form = document.querySelector('#signupForm');
  if (!form) return;

  const name = form.querySelector('#name');
  const email = form.querySelector('#email');
  const password = form.querySelector('#password');
  const confirm = form.querySelector('#confirm');
  const terms = form.querySelector('#terms');
  const termsError = form.querySelector('#termsErr');
  const status = form.querySelector('.form-msg');
  const strengthText = form.querySelector('#strengthText');
  const meterBars = [...form.querySelectorAll('.meter i')];
  let submitted = false;

  const updateStrength = () => {
    const score = passwordScore(password.value);
    const labels = [
      'Use 8+ characters with upper and lowercase letters, a number, and a symbol.',
      'Too short or missing character types.',
      'Add more character types.',
      'Almost there—add a symbol.',
      'Strong password.'
    ];
    meterBars.forEach((bar, index) => {
      bar.style.background = index < score
        ? (score < 3 ? '#E8A36A' : score < 4 ? '#E8D29A' : '#7DE2A3')
        : '';
    });
    if (strengthText) strengthText.textContent = password.value ? labels[score] : labels[0];
  };

  const validate = () => {
    let valid = true;
    valid = setFieldError(name, name.value.trim() ? '' : 'Enter your full name.') && valid;
    valid = setFieldError(email, email.value.trim() && email.validity.valid ? '' : 'Enter a valid email address.') && valid;
    valid = setFieldError(password, passwordScore(password.value) === 4 ? '' : 'Use 8+ characters, uppercase and lowercase letters, a number, and a symbol.') && valid;
    valid = setFieldError(confirm, confirm.value && confirm.value === password.value ? '' : 'Passwords do not match.') && valid;
    termsError.textContent = terms.checked ? '' : 'Please agree to the terms to continue.';
    terms.setAttribute('aria-invalid', String(!terms.checked));
    return valid && terms.checked;
  };

  password.addEventListener('input', () => {
    updateStrength();
    if (submitted) validate();
  });
  [name, email, confirm].forEach(field => field.addEventListener('input', () => {
    if (submitted) validate();
  }));
  terms.addEventListener('change', () => { if (submitted) validate(); });
  form.addEventListener('submit', event => {
    event.preventDefault();
    submitted = true;
    status.textContent = '';
    if (!validate()) {
      form.querySelector('[aria-invalid="true"]')?.focus();
      return;
    }
    sendAuth('pt_register', form, status, {
      name: name.value.trim(), email: email.value.trim(),
      password: password.value
    });
  });

  updateStrength();
}

function initLoginForm() {
  const form = document.querySelector('#loginForm');
  if (!form) return;

  const email = form.querySelector('#email');
  const password = form.querySelector('#password');
  const status = form.querySelector('.form-msg');
  let submitted = false;

  const validate = () => {
    const emailValid = setFieldError(email, email.value.trim() && email.validity.valid ? '' : 'Enter a valid email address.');
    const passwordValid = setFieldError(password, password.value ? '' : 'Enter your password.');
    return emailValid && passwordValid;
  };

  [email, password].forEach(field => field.addEventListener('input', () => {
    if (submitted) validate();
  }));
  form.addEventListener('submit', event => {
    event.preventDefault();
    submitted = true;
    status.textContent = '';
    if (!validate()) {
      form.querySelector('[aria-invalid="true"]')?.focus();
      return;
    }
    sendAuth('pt_login', form, status, {
      email: email.value.trim(), password: password.value,
      remember: form.querySelector('[name="remember"]')?.checked ? '1' : ''
    });
  });

}

function initUnavailableAuthActions() {
  document.querySelectorAll('.auth-card').forEach(card => {
    const status = card.querySelector('.form-msg');
    card.querySelectorAll('.social-btns button').forEach(button => {
      button.addEventListener('click', () => {
        status.textContent = `${button.textContent.trim()} sign-in is not configured yet.`;
        status.focus();
      });
    });
    card.querySelectorAll('.policy-link').forEach(link => {
      link.addEventListener('click', event => {
        event.preventDefault();
        status.textContent = `${link.dataset.policy} page has not been added yet.`;
      });
    });
  });
}

export function initLogin() {
  initPasswordVisibility();
  initSignup();
  initLoginForm();
  initUnavailableAuthActions();
}
