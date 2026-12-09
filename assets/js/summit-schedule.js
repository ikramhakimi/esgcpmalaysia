(() => {
  /**
   * Switches the schedule's day panels. The links and all three days remain available without JavaScript.
   * Hooks: .js-component-summit-schedule, with day links and panels nested inside it.
   */
  const summitSchedule = document.querySelector('.js-component-summit-schedule');

  if (summitSchedule) {
    const dayLinks = summitSchedule.querySelector('.js-component-summit-day-links');
    const tabs     = Array.from(dayLinks.querySelectorAll('.js-component-summit-day-link'));
    const panels   = Array.from(summitSchedule.querySelectorAll('.js-component-summit-day'));

    const selectDay = (activeIndex) => {
      tabs.forEach((tab, index) => {
        const selected = index === activeIndex;
        tab.setAttribute('aria-selected', String(selected));
        tab.tabIndex = selected ? 0 : -1;
        panels[index].hidden = !selected;
      });
    };

    dayLinks.setAttribute('role', 'tablist');
    tabs.forEach((tab, index) => {
      const panel = panels[index];

      tab.setAttribute('role', 'tab');
      tab.setAttribute('aria-controls', panel.id);
      panel.setAttribute('role', 'tabpanel');
      panel.setAttribute('aria-labelledby', tab.id);
      panel.tabIndex = 0;

      tab.addEventListener('click', (event) => {
        event.preventDefault();
        selectDay(index);
      });

      tab.addEventListener('keydown', (event) => {
        const next = {
          ' ':        index,
          Enter:      index,
          ArrowLeft:  (index - 1 + tabs.length) % tabs.length,
          ArrowUp:    (index - 1 + tabs.length) % tabs.length,
          ArrowRight: (index + 1) % tabs.length,
          ArrowDown:  (index + 1) % tabs.length,
          Home:       0,
          End:        tabs.length - 1,
        }[event.key];

        if (typeof next !== 'number') return;

        event.preventDefault();
        selectDay(next);
        tabs[next].focus();
      });
    });

    const selectHash = () => {
      const linkedDay = panels.findIndex((panel) => '#' + panel.id === window.location.hash);
      if (linkedDay !== -1) selectDay(linkedDay);
    };

    selectDay(0);
    selectHash();
    window.addEventListener('hashchange', selectHash);
  }
})();
