// Carousel: data-desktop-columns and data-tablet-columns set items per slide; fractions (1.5) show a partial item.
// Mobile uses native scrolling; optional data-gap/tablet-gap/desktop-gap use Tailwind spacing units.
// Optional data-fade-color and data-control-* colors configure the component palette at initialization.
// Required hooks: .js-component-carousel and its -track, -controls, -prev, -next, -status children.
(() => {
  document.querySelectorAll('.js-component-carousel').forEach((carousel) => {
    const track = carousel.querySelector('.js-component-carousel-track');
    const controls = carousel.querySelector('.js-component-carousel-controls');
    const previous = carousel.querySelector('.js-component-carousel-prev');
    const next = carousel.querySelector('.js-component-carousel-next');
    const status = carousel.querySelector('.js-component-carousel-status');

    if (!track || !controls || !previous || !next || !track.children.length) {
      return;
    }

    const cards = Array.from(track.children);
    const tablet = window.matchMedia('(min-width: 48rem)');
    const desktop = window.matchMedia('(min-width: 64rem)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const positiveNumber = (value, fallback) => {
      const number = Number(value);
      return Number.isFinite(number) && number > 0 ? number : fallback;
    };
    const desktopColumns = positiveNumber(carousel.dataset.desktopColumns, 4);
    const tabletColumns = positiveNumber(carousel.dataset.tabletColumns, 3);
    const nonNegativeNumber = (value, fallback) => {
      const number = Number(value);
      return value !== undefined && value.trim() !== '' && Number.isFinite(number) && number >= 0
        ? number
        : fallback;
    };
    const gap = nonNegativeNumber(carousel.dataset.gap, 2);
    const tabletGap = nonNegativeNumber(carousel.dataset.tabletGap, gap);
    const desktopGap = nonNegativeNumber(carousel.dataset.desktopGap, gap);

    // PHP provides these before initialization; data attributes also support standalone markup.
    carousel.style.setProperty('--carousel-desktop-columns', desktopColumns);
    carousel.style.setProperty('--carousel-tablet-columns', tabletColumns);
    carousel.style.setProperty('--carousel-gap', gap);
    carousel.style.setProperty('--carousel-tablet-gap', tabletGap);
    carousel.style.setProperty('--carousel-desktop-gap', desktopGap);
    const colors = {
      fadeColor: '--carousel-fade-color',
      controlBackground: '--carousel-control-background',
      controlColor: '--carousel-control-color',
      controlBorderColor: '--carousel-control-border-color',
      controlHoverBackground: '--carousel-control-hover-background',
    };
    Object.entries(colors).forEach(([attribute, property]) => {
      const value = carousel.dataset[attribute];
      if (value && CSS.supports('color', value)) {
        carousel.style.setProperty(property, value);
      }
    });

    let columns = desktopColumns;
    let maxPosition = Math.max(0, cards.length - columns);
    let position = 0;

    const render = (animate = false) => {
      columns = desktop.matches ? desktopColumns : tabletColumns;
      maxPosition = Math.max(0, cards.length - columns);
      position = Math.min(position, maxPosition);
      controls.hidden = !tablet.matches || cards.length <= columns;
      previous.disabled = position === 0;
      next.disabled = position === maxPosition;

      cards.forEach((card, index) => {
        // Partially visible items stay reachable so a fractional column count never hides focusable content.
        const active = !tablet.matches || (index + 1 > position && index < position + columns);
        card.inert = !active;
        card.setAttribute('aria-hidden', String(!active));
      });

      if (!tablet.matches) {
        track.style.removeProperty('transform');
        track.style.removeProperty('transition');
        track.removeAttribute('aria-roledescription');
        if (status) {
          status.textContent = '';
        }
        return;
      }

      const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      const step = cards[0].getBoundingClientRect().width + gap;
      track.style.transition = animate && !reducedMotion.matches ? '' : 'none';
      track.style.transform = `translateX(${-position * step}px)`;
      track.setAttribute('aria-roledescription', 'carousel');
      if (status) {
        const first = Math.floor(position) + 1;
        const last = Math.min(Math.ceil(position + columns), cards.length);
        status.textContent = `Showing items ${first} to ${last} of ${cards.length}`;
      }
    };

    const move = (direction) => {
      if (!tablet.matches) {
        return;
      }

      // Whole-item steps; a fractional maxPosition lets the last item sit flush with the right edge.
      const step = Math.max(1, Math.floor(columns));
      const target = direction > 0 ? Math.floor(position) + step : Math.ceil(position) - step;
      position = Math.max(0, Math.min(target, maxPosition));
      render(true);
    };

    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('keydown', (event) => {
      if (!tablet.matches || event.target !== track || !['ArrowLeft', 'ArrowRight'].includes(event.key)) {
        return;
      }

      event.preventDefault();
      move(event.key === 'ArrowLeft' ? -1 : 1);
    });
    tablet.addEventListener('change', () => {
      position = 0;
      // Clear native mobile scroll only when switching into the desktop layout.
      if (tablet.matches) {
        track.scrollLeft = 0;
      }
      render();
    });
    desktop.addEventListener('change', () => render());
    new ResizeObserver(() => render()).observe(track);
    render();
  });
})();

// Comparison reveal: the range hook lives inside .js-component-media-comparison.
// Native range handles touch, mouse and keyboard; keep the mask and accessible value in sync.
(() => {
  document.querySelectorAll('.js-component-media-comparison').forEach((comparison) => {
    const range = comparison.querySelector('.js-component-media-comparison-range');

    if (!range) {
      return;
    }

    const updateComparison = () => {
      const position = range.valueAsNumber;

      comparison.style.setProperty('--position', `${position}%`);
      const afterPosition = Number((100 - position).toFixed(1));
      range.setAttribute('aria-valuetext',
        `${position}% ${range.dataset.beforeLabel}, ${afterPosition}% ${range.dataset.afterLabel}`);
    };

    range.addEventListener('input', updateComparison);
    updateComparison();
  });
})();

// Manual testimonial carousel. Overlapping grid slides retain the tallest quote's space.
// Required hooks: .js-component-testimonial and its -slide/-dot/-count/-prev/-next children.
(() => {
  document.querySelectorAll('.js-component-testimonial').forEach((carousel) => {
    const slides = [...carousel.querySelectorAll('.js-component-testimonial-slide')];
    const dots = [...carousel.querySelectorAll('.js-component-testimonial-dot')];
    const count = carousel.querySelector('.js-component-testimonial-count');
    const previous = carousel.querySelector('.js-component-testimonial-prev');
    const next = carousel.querySelector('.js-component-testimonial-next');
    if (!slides.length || !count || !previous || !next) return;

    let position = 0;
    const showSlide = (index) => {
      position = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const active = slideIndex === position;
        slide.classList.toggle('invisible', !active);
        slide.inert = !active;
        slide.setAttribute('aria-hidden', String(!active));
      });
      dots.forEach((dot, dotIndex) => dot.setAttribute('aria-current', String(dotIndex === position)));
      count.textContent = `${String(position + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
    };

    previous.addEventListener('click', () => showSlide(position - 1));
    next.addEventListener('click', () => showSlide(position + 1));
    dots.forEach((dot, index) => dot.addEventListener('click', () => showSlide(index)));
  });
})();
