import { lessons } from './tutorials.js';

const PT = window.PT || { tutorials: '/tutorials/', lesson: '/lesson/' };
const progressKey = 'programming-tutorials.completed-lessons';

function readCompleted() {
  const stored = localStorage.getItem(progressKey);
  if (!stored) return [];

  const value = JSON.parse(stored);
  if (!Array.isArray(value) || !value.every(slug => typeof slug === 'string')) {
    throw new TypeError('Saved lesson progress has an unexpected format.');
  }
  return value;
}

export function initLesson() {
  const page = document.querySelector('#lessonPage');
  if (!page) return;

  const lesson = lessons.find(item => item.slug === new URLSearchParams(location.search).get('id'));
  const hero = page.querySelector('.lesson-hero');
  const layout = page.querySelector('.lesson-layout');
  const unavailable = page.querySelector('#lessonUnavailable');

  if (!lesson) {
    hero.hidden = true;
    layout.hidden = true;
    unavailable.hidden = false;
    document.title = 'Lesson not found | Programming Tutorials';
    return;
  }

  document.title = `${lesson.title} | Programming Tutorials`;
  page.querySelector('#lessonCrumb').textContent = lesson.title;
  page.querySelector('#lessonTopic').textContent = lesson.label;
  page.querySelector('#lessonLevel').textContent = lesson.level;
  page.querySelector('#lessonHeading').textContent = lesson.title;
  page.querySelector('#lessonSummary').textContent = lesson.summary;
  page.querySelector('#lessonMinutes').textContent = lesson.minutes;
  const outline = page.querySelector('#lessonOutline');
  const outlineItems = document.createDocumentFragment();
  lesson.outline.forEach((step, index) => {
    const item = document.createElement('li');
    const number = document.createElement('span');
    const description = document.createElement('p');
    number.textContent = String(index + 1).padStart(2, '0');
    description.textContent = step;
    item.style.setProperty('--step-index', index);
    item.append(number, description);
    outlineItems.append(item);
  });
  outline.replaceChildren(outlineItems);
  page.querySelector('#lessonStepCount').textContent = String(lesson.outline.length);
  page.querySelector('#lessonCode').textContent = lesson.example;

  const currentIndex = lessons.findIndex(item => item.slug === lesson.slug);
  const next = lessons[(currentIndex + 1) % lessons.length];
  const nextLink = page.querySelector('#nextLesson');
  const nextUrl = new URL(PT.lesson, location.href);
  nextUrl.searchParams.set('id', next.slug);
  nextLink.href = nextUrl.href;
  nextLink.setAttribute('aria-label', `Next lesson: ${next.title}`);

  const completeButton = page.querySelector('#completeLesson');
  const completionStatus = page.querySelector('#completionStatus');
  const setCompleted = isComplete => {
    completeButton.setAttribute('aria-pressed', String(isComplete));
    completeButton.classList.toggle('is-complete', isComplete);
    completeButton.innerHTML = isComplete
      ? '<i class="fa-solid fa-check-double" aria-hidden="true"></i> Completed'
      : '<i class="fa-solid fa-check" aria-hidden="true"></i> Mark complete';
    completionStatus.textContent = isComplete ? 'Progress saved on this device.' : '';
  };

  let completed = false;
  let canSaveProgress = true;
  let invalidProgress = false;
  let completedLessons = new Set();
  try {
    completedLessons = new Set(readCompleted());
    completed = completedLessons.has(lesson.slug);
  } catch (error) {
    if (error instanceof SyntaxError || error instanceof TypeError) {
      invalidProgress = true;
    } else {
      canSaveProgress = false;
      completeButton.disabled = true;
      completionStatus.textContent = 'Progress storage is unavailable in this browser.';
    }
  }
  setCompleted(completed);
  if (!canSaveProgress) {
    completionStatus.textContent = 'Progress storage is unavailable in this browser.';
  } else if (invalidProgress) {
    completionStatus.textContent = 'Saved progress could not be read. Saving will replace the invalid data.';
  }
  completeButton.addEventListener('click', () => {
    if (!canSaveProgress) return;

    const nextCompleted = !completed;
    const saved = new Set(completedLessons);
    if (nextCompleted) saved.add(lesson.slug);
    else saved.delete(lesson.slug);
    try {
      localStorage.setItem(progressKey, JSON.stringify([...saved]));
      completedLessons = saved;
      completed = nextCompleted;
      setCompleted(completed);
    } catch {
      completionStatus.textContent = 'Progress could not be saved in this browser.';
    }
  });

  const copyButton = page.querySelector('#copyCode');
  const copyStatus = page.querySelector('#copyStatus');
  copyButton.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(lesson.example);
      copyStatus.textContent = 'Code copied.';
    } catch {
      copyStatus.textContent = 'Copy is unavailable here. Select the code and copy it manually.';
    }
  });
}
