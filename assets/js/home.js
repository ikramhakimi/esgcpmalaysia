// Homepage behavior. Uses the navbar disclosure, exam date controls, enquiry dialog, and back-to-top link.
(() => {
  const mobileMenu = document.querySelector('.js-component-home-navbar');
  const mobileToggle = mobileMenu?.querySelector('summary');
  const dates = document.querySelectorAll('.js-component-home-dates [data-value]');
  const examDate = document.getElementById('exam-date');
  const topic = document.getElementById('enquiry-topic');
  const whatsapp = document.querySelector('.js-component-home-whatsapp');
  const backToTop = document.querySelector('.js-component-home-top');
  const whatsappUrl = whatsapp ? new URL(whatsapp.href) : null;

  const dateFormat = new Intl.DateTimeFormat('en-GB', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'UTC',
  });

  function updateMessage() {
    if (!topic || !whatsappUrl) return;

    const subject = topic.value === 'examination' && examDate
      ? 'the ESGCP examination on ' + dateFormat.format(new Date(examDate.dateTime))
      : 'the ESGCP ' + topic.value;
    whatsappUrl.searchParams.set(
      'text',
      'Hello, I’d like to enquire about ' + subject + '. Could you share the details and registration process?',
    );
    whatsapp.href = whatsappUrl.href;
  }

  dates.forEach((button) => {
    button.addEventListener('click', () => {
      if (!examDate) return;

      dates.forEach((date) => date.setAttribute('aria-pressed', String(date === button)));
      examDate.dateTime = button.dataset.value;
      examDate.textContent = dateFormat.format(new Date(button.dataset.value));
      updateMessage();
    });
  });
  topic?.addEventListener('change', updateMessage);

  document.querySelectorAll('.js-component-modal-open[aria-controls="enquiry-dialog"]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      if (!topic) return;

      topic.value = trigger.closest('#examination') ? 'examination' : topic.options[0].value;
      updateMessage();
    });
  });

  mobileMenu?.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (link && !link.matches('.js-component-modal-open')) mobileMenu.open = false;
  });
  mobileMenu?.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !mobileMenu.open) return;
    mobileMenu.open = false;
    mobileToggle?.focus();
  });

  if (backToTop) {
    const updateBackToTop = () => {
      backToTop.hidden = window.scrollY <= 700;
    };
    window.addEventListener('scroll', updateBackToTop, { passive: true });
    updateBackToTop();
  }
})();
