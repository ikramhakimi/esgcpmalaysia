// Set each Faculty intake card's WhatsApp link from its registration or session dropdown.
document.querySelectorAll('.js-component-faculty-intake').forEach((card) => {
  const field = card.querySelector('[data-intake-field]');
  if (!field) return;

  const select = field.querySelector('select');
  const action = card.querySelector('.js-component-faculty-intake-action');

  function updateEnquiry() {
    action.href = select.value;
  }

  select.addEventListener('change', updateEnquiry);
  updateEnquiry();
  field.hidden = false;
});
