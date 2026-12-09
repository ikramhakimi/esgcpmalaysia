// Countdown: ticks a DD:HH:MM:SS value down to the element's datetime and stops at zero.
// Required hook: .js-countdown on a <time datetime="..."> element. The server renders the first value,
// so the text stays correct without JS. Keep the ticking element aria-hidden and give screen readers
// a static date beside it.
(() => {
  const pad = (value) => String(value).padStart(2, '0');

  document.querySelectorAll('.js-countdown').forEach((element) => {
    const target = new Date(element.getAttribute('datetime')).getTime();

    if (Number.isNaN(target)) {
      return;
    }

    const render = () => {
      const remaining = Math.max(0, Math.floor((target - Date.now()) / 1000));
      const parts     = [
        Math.floor(remaining / 86400),
        Math.floor((remaining % 86400) / 3600),
        Math.floor((remaining % 3600) / 60),
        remaining % 60,
      ];

      element.textContent = parts.map(pad).join(':');

      return remaining;
    };

    if (render() === 0) {
      return;
    }

    const timer = setInterval(() => {
      if (render() === 0) {
        clearInterval(timer);
      }
    }, 1000);
  });
})();
