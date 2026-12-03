import { lessons } from './tutorials.js';

const PT = window.PT || { tutorials: '/tutorials/', lesson: '/lesson/' };
const progressKey = 'programming-tutorials.completed-lessons';

function readCompleted() {
  try {
    const value = JSON.parse(localStorage.getItem(progressKey) || '[]');
    return Array.isArray(value) ? value : [];
  } catch {
    return [];
  }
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
  page.querySelector('#lessonOutline').innerHTML = lesson.outline.map((step, index) => `<li><span>${String(index + 1).padStart(2, '0')}</span><p>${step}</p></li>`).join('');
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

  let completed = readCompleted().includes(lesson.slug);
  setCompleted(completed);
  completeButton.addEventListener('click', () => {
    completed = !completed;
    const saved = new Set(readCompleted());
    if (completed) saved.add(lesson.slug);
    else saved.delete(lesson.slug);
    try {
      localStorage.setItem(progressKey, JSON.stringify([...saved]));
      setCompleted(completed);
    } catch {
      completed = false;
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
