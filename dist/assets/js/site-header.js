// Site header: hides on scroll down and reveals on scroll up.
// Toggles [data-hidden] on .js-site-header; Tailwind's data-hidden: variant handles the transform.
// Stays visible near the top of the page and while focus is inside the header.
(() => {
  const header = document.querySelector('.js-site-header');

  if (!header) {
    return;
  }

  const threshold = 8;
  let lastY       = window.scrollY;
  let ticking     = false;

  const setHidden = (hidden) => {
    header.toggleAttribute('data-hidden', hidden);
  };

  const update = () => {
    ticking = false;

    const currentY = window.scrollY;
    const delta    = currentY - lastY;

    if (Math.abs(delta) < threshold) {
      return;
    }

    lastY = currentY;

    if (currentY <= header.offsetHeight || header.contains(document.activeElement)) {
      setHidden(false);
      return;
    }

    setHidden(delta > 0);
  };

  window.addEventListener('scroll', () => {
    if (ticking) {
      return;
    }

    ticking = true;
    window.requestAnimationFrame(update);
  }, { passive: true });

  header.addEventListener('focusin', () => setHidden(false));
})();
