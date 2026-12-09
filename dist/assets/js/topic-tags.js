// Topic tags: each tag drifts slowly toward the mouse cursor and its line follows it to the stage's bottom centre.
// Required hooks: .js-topic-tags (stage and positioning context), .js-topic-tag (each tag),
// .js-topic-line (one SVG line per tag, same order). Tags hidden by CSS (zero size) are skipped.
// Touch and reduced motion keep the static markup layout.
(() => {
  const root = document.querySelector('.js-topic-tags');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!root || reducedMotion.matches) return;

  const REACH       = 48;   // Max drift in px for the deepest tag.
  const FALLOFF     = 400;  // Cursor distance in px where drift reaches ~63% of its max.
  const EASE        = 2.5;  // Higher follows faster.
  const REST_OFFSET = 0.05;

  const lines = Array.from(root.querySelectorAll('.js-topic-line'));
  const tags = Array.from(root.querySelectorAll('.js-topic-tag')).map((element, index) => ({
    element,
    line:    lines[index],
    depth:   0.6 + ((index * 37) % 10) / 25, // Varied but stable per tag: 0.6–0.96.
    homeX:   0,
    homeY:   0,
    x:       0,
    y:       0,
    targetX: 0,
    targetY: 0,
    shown:   false,
  }));
  if (!tags.length) return;

  let anchor = { x: 0, y: 0 };
  let pointer = null;
  let frame = 0;
  let lastTime = 0;
  let visible = true;

  // Tags are centred on their left/top position by a CSS translate, so offsetLeft/Top is the centre.
  const measure = () => {
    anchor = { x: root.clientWidth / 2, y: root.clientHeight };
    tags.forEach((tag) => {
      tag.shown = tag.element.offsetWidth > 0;
      tag.homeX = tag.element.offsetLeft;
      tag.homeY = tag.element.offsetTop;
    });
  };

  const updateTargets = () => {
    const rect = root.getBoundingClientRect();
    tags.forEach((tag) => {
      if (!pointer) {
        tag.targetX = 0;
        tag.targetY = 0;
        return;
      }
      const dx = pointer.x - rect.left - tag.homeX;
      const dy = pointer.y - rect.top - tag.homeY;
      const distance = Math.hypot(dx, dy) || 1;
      const reach = REACH * tag.depth * (1 - Math.exp(-distance / FALLOFF));
      tag.targetX = (dx / distance) * reach;
      tag.targetY = (dy / distance) * reach;
    });
  };

  const render = () => {
    tags.forEach((tag) => {
      if (!tag.shown) return;
      tag.element.style.transform = `translate3d(${tag.x}px, ${tag.y}px, 0)`;
      if (!tag.line) return;
      tag.line.setAttribute('x1', tag.homeX + tag.x);
      tag.line.setAttribute('y1', tag.homeY + tag.y);
      tag.line.setAttribute('x2', anchor.x);
      tag.line.setAttribute('y2', anchor.y);
    });
  };

  const tick = (time) => {
    frame = 0;
    const delta = Math.min(0.05, (time - (lastTime || time)) / 1000);
    const blend = 1 - Math.exp(-delta * EASE);
    lastTime = time;

    let moving = false;
    tags.forEach((tag) => {
      tag.x += (tag.targetX - tag.x) * blend;
      tag.y += (tag.targetY - tag.y) * blend;
      if (Math.abs(tag.targetX - tag.x) > REST_OFFSET || Math.abs(tag.targetY - tag.y) > REST_OFFSET) {
        moving = true;
      }
    });

    render();
    if (moving) wake();
    else lastTime = 0;
  };

  function wake() {
    if (frame || !visible || document.hidden) return;
    frame = requestAnimationFrame(tick);
  }

  const sleep = () => {
    cancelAnimationFrame(frame);
    frame = 0;
    lastTime = 0;
  };

  const refresh = () => {
    updateTargets();
    wake();
  };

  // Pointer tracking -------------------------------------------------------

  window.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse') return;
    pointer = { x: event.clientX, y: event.clientY };
    if (visible) refresh();
  }, { passive: true });

  document.documentElement.addEventListener('mouseleave', () => {
    pointer = null;
    refresh();
  });

  // Lifecycle --------------------------------------------------------------

  new ResizeObserver(() => {
    measure();
    updateTargets();
    render();
  }).observe(root);

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) refresh();
    else sleep();
  }).observe(root);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) sleep();
    else refresh();
  });

  // Scrolling moves the stage under a still cursor, so retarget on scroll too.
  window.addEventListener('scroll', () => {
    if (visible && pointer) refresh();
  }, { passive: true });
})();
