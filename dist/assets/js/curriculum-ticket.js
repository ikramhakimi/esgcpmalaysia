// Load the YouTube embed on open and unload it when the ticket video dialog closes.
// Required hooks: .js-component-ticket-video on the dialog and data-src on its iframe.
(() => {
  const dialog = document.querySelector('.js-component-ticket-video');
  const player = dialog?.querySelector('iframe[data-src]');
  if (!player) return;

  const observer = new MutationObserver(() => {
    if (dialog.open) {
      player.src = player.dataset.src;
    } else {
      player.removeAttribute('src');
    }
  });

  observer.observe(dialog, { attributes: true, attributeFilter: ['open'] });
})();
