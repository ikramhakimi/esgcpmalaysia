// Hero chips: drop topic chips into the hero after load, then let users drag and toss them.
// Each chip is a capsule (pill or circle) in a small rigid-body simulation; no dependencies.
// Required hooks: .js-hero-chips (bounds and positioning context), .js-hero-chip (each chip).
// Chips hidden by CSS (zero size, e.g. `hidden md:flex`) sit out until they become visible.
// Reduced motion keeps the static markup layout.
(() => {
  const root = document.querySelector('.js-hero-chips');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!root || reducedMotion.matches) return;

  const GRAVITY     = 2400;
  const STEP        = 1 / 120;
  const ITERATIONS  = 8;
  const RESTITUTION = 0.3;
  const BOUNCE_MIN  = 120;
  const FRICTION    = 0.6;
  const SLOP        = 0.5;
  const BIAS        = 0.2;
  const MAX_SPEED   = 3500;
  const MAX_SPIN    = 25;
  const DROP_DELAY  = 110;
  const DRAG_GAIN   = 0.35;
  const REST_STEPS  = 90;

  const bodies = Array.from(root.querySelectorAll('.js-hero-chip')).map((element) => ({
    element,
    x:          0,
    y:          0,
    angle:      0,
    vx:         0,
    vy:         0,
    spin:       0,
    width:      0,
    height:     0,
    radius:     0,
    half:       0,
    invMass:    0,
    invInertia: 0,
    shown:      false,
    active:     false,
  }));
  if (!bodies.length) return;

  let bounds = { width: 0, height: 0 };
  let drag = null;
  let frame = 0;
  let lastTime = 0;
  let accumulator = 0;
  let restSteps = 0;
  let visible = true;
  let layer = 1;
  let dropped = false;

  // Geometry ---------------------------------------------------------------

  const measure = (body) => {
    body.width  = body.element.offsetWidth;
    body.height = body.element.offsetHeight;
    body.shown  = body.width > 0 && body.height > 0;
    if (!body.shown) return;
    body.radius = Math.min(body.width, body.height) / 2;
    body.half   = Math.max(0, body.width - body.height) / 2;

    const mass = Math.max(1, body.width * body.height * 0.001);
    body.invMass    = 1 / mass;
    body.invInertia = 12 / (mass * (body.width ** 2 + body.height ** 2));
  };

  // Capsule core segment: [ax, ay, bx, by].
  const segment = (body) => {
    const dx = Math.cos(body.angle) * body.half;
    const dy = Math.sin(body.angle) * body.half;
    return [body.x - dx, body.y - dy, body.x + dx, body.y + dy];
  };

  const closestOnSegment = (px, py, [ax, ay, bx, by]) => {
    const dx = bx - ax;
    const dy = by - ay;
    const length = dx * dx + dy * dy;
    const t = length ? Math.min(1, Math.max(0, ((px - ax) * dx + (py - ay) * dy) / length)) : 0;
    return [ax + dx * t, ay + dy * t];
  };

  const segmentsCross = ([ax, ay, bx, by], [cx, cy, dx, dy]) => {
    const cross = (ox, oy, px, py, qx, qy) => (px - ox) * (qy - oy) - (py - oy) * (qx - ox);
    const d1 = cross(cx, cy, dx, dy, ax, ay);
    const d2 = cross(cx, cy, dx, dy, bx, by);
    const d3 = cross(ax, ay, bx, by, cx, cy);
    const d4 = cross(ax, ay, bx, by, dx, dy);
    return d1 * d2 < 0 && d3 * d4 < 0;
  };

  // Contacts ---------------------------------------------------------------

  // Contact normal points from body a to body b; b is null for walls.
  const addContact = (contacts, a, b, nx, ny, depth, cx, cy) => {
    contacts.push({ a, b, nx, ny, depth, cx, cy, normalImpulse: 0, tangentImpulse: 0 });
  };

  // In 2D, the closest points of two non-crossing segments always include an endpoint,
  // so four endpoint checks cover every case and give two contacts for stacked pills.
  const collideBodies = (a, b, contacts) => {
    const segmentA = segment(a);
    const segmentB = segment(b);
    const reach = a.radius + b.radius;
    const found = [];

    const test = (px, py, other, fromA) => {
      const [qx, qy] = closestOnSegment(px, py, other);
      const [ax, ay, bx, by] = fromA ? [px, py, qx, qy] : [qx, qy, px, py];
      const distance = Math.hypot(bx - ax, by - ay);
      if (distance >= reach || distance < 1e-6) return;

      const nx = (bx - ax) / distance;
      const ny = (by - ay) / distance;
      const offset = (a.radius + distance - b.radius) / 2;
      const cx = ax + nx * offset;
      const cy = ay + ny * offset;
      if (found.some((contact) => Math.hypot(contact.cx - cx, contact.cy - cy) < 2)) return;
      found.push({ nx, ny, depth: reach - distance, cx, cy });
    };

    test(segmentA[0], segmentA[1], segmentB, true);
    if (a.half) test(segmentA[2], segmentA[3], segmentB, true);
    test(segmentB[0], segmentB[1], segmentA, false);
    if (b.half) test(segmentB[2], segmentB[3], segmentA, false);

    if (!found.length && segmentsCross(segmentA, segmentB)) {
      const distance = Math.hypot(b.x - a.x, b.y - a.y) || 1;
      found.push({
        nx:    (b.x - a.x) / distance,
        ny:    (b.y - a.y) / distance,
        depth: reach,
        cx:    (a.x + b.x) / 2,
        cy:    (a.y + b.y) / 2,
      });
    }

    found
      .sort((first, second) => second.depth - first.depth)
      .slice(0, 2)
      .forEach(({ nx, ny, depth, cx, cy }) => addContact(contacts, a, b, nx, ny, depth, cx, cy));
  };

  // Floor and side walls; no ceiling so chips can fall in and be tossed up.
  const collideWalls = (body, contacts) => {
    const [ax, ay, bx, by] = segment(body);
    const ends = body.half ? [[ax, ay], [bx, by]] : [[ax, ay]];

    ends.forEach(([ex, ey]) => {
      const floor = ey + body.radius - bounds.height;
      const left = body.radius - ex;
      const right = ex + body.radius - bounds.width;

      if (floor > 0) addContact(contacts, body, null, 0, 1, floor, ex, ey + body.radius);
      if (left > 0) addContact(contacts, body, null, -1, 0, left, ex - body.radius, ey);
      if (right > 0) addContact(contacts, body, null, 1, 0, right, ex + body.radius, ey);
    });
  };

  // Solver -----------------------------------------------------------------

  const pointVelocity = (body, rx, ry) => (
    body ? [body.vx - body.spin * ry, body.vy + body.spin * rx] : [0, 0]
  );

  const applyImpulse = (body, rx, ry, jx, jy) => {
    if (!body) return;
    body.vx += jx * body.invMass;
    body.vy += jy * body.invMass;
    body.spin += (rx * jy - ry * jx) * body.invInertia;
  };

  const effectiveMass = (contact, dirX, dirY) => {
    const { a, b } = contact;
    const crossA = contact.rax * dirY - contact.ray * dirX;
    const crossB = b ? contact.rbx * dirY - contact.rby * dirX : 0;
    const k = a.invMass + a.invInertia * crossA ** 2 + (b ? b.invMass + b.invInertia * crossB ** 2 : 0);
    return k ? 1 / k : 0;
  };

  const relativeVelocity = (contact) => {
    const [avx, avy] = pointVelocity(contact.a, contact.rax, contact.ray);
    const [bvx, bvy] = pointVelocity(contact.b, contact.rbx, contact.rby);
    return [bvx - avx, bvy - avy];
  };

  const prepare = (contact) => {
    const { a, b, nx, ny } = contact;
    contact.rax = contact.cx - a.x;
    contact.ray = contact.cy - a.y;
    contact.rbx = b ? contact.cx - b.x : 0;
    contact.rby = b ? contact.cy - b.y : 0;
    contact.normalMass = effectiveMass(contact, nx, ny);
    contact.tangentMass = effectiveMass(contact, -ny, nx);

    const [rvx, rvy] = relativeVelocity(contact);
    const approach = rvx * nx + rvy * ny;
    const bounce = approach < -BOUNCE_MIN ? -RESTITUTION * approach : 0;
    const push = (BIAS / STEP) * Math.max(0, contact.depth - SLOP);
    contact.target = Math.max(bounce, push);
  };

  const solve = (contact) => {
    const { a, b, nx, ny } = contact;
    const tx = -ny;
    const ty = nx;

    let [rvx, rvy] = relativeVelocity(contact);
    const normalVelocity = rvx * nx + rvy * ny;
    const previousNormal = contact.normalImpulse;
    const nextNormal = previousNormal + contact.normalMass * (contact.target - normalVelocity);
    contact.normalImpulse = Math.max(0, nextNormal);
    const normalDelta = contact.normalImpulse - previousNormal;
    applyImpulse(a, contact.rax, contact.ray, -nx * normalDelta, -ny * normalDelta);
    applyImpulse(b, contact.rbx, contact.rby, nx * normalDelta, ny * normalDelta);

    [rvx, rvy] = relativeVelocity(contact);
    const limit = FRICTION * contact.normalImpulse;
    const previousTangent = contact.tangentImpulse;
    const tangentVelocity = rvx * tx + rvy * ty;
    const nextTangent = previousTangent - contact.tangentMass * tangentVelocity;
    contact.tangentImpulse = Math.min(limit, Math.max(-limit, nextTangent));
    const tangentDelta = contact.tangentImpulse - previousTangent;
    applyImpulse(a, contact.rax, contact.ray, -tx * tangentDelta, -ty * tangentDelta);
    applyImpulse(b, contact.rbx, contact.rby, tx * tangentDelta, ty * tangentDelta);
  };

  // Pulls the grabbed point toward the pointer with a soft point constraint.
  const applyDrag = () => {
    if (!drag) return;
    const { body, localX, localY } = drag;
    const cos = Math.cos(body.angle);
    const sin = Math.sin(body.angle);
    const rx = localX * cos - localY * sin;
    const ry = localX * sin + localY * cos;
    const [vx, vy] = pointVelocity(body, rx, ry);
    const desiredX = ((drag.targetX - (body.x + rx)) / STEP) * DRAG_GAIN - vx;
    const desiredY = ((drag.targetY - (body.y + ry)) / STEP) * DRAG_GAIN - vy;

    const k11 = body.invMass + body.invInertia * ry * ry;
    const k12 = -body.invInertia * rx * ry;
    const k22 = body.invMass + body.invInertia * rx * rx;
    const determinant = k11 * k22 - k12 * k12;
    if (!determinant) return;

    const jx = (k22 * desiredX - k12 * desiredY) / determinant;
    const jy = (k11 * desiredY - k12 * desiredX) / determinant;
    applyImpulse(body, rx, ry, jx, jy);
    body.spin *= 0.98;
  };

  const clampVelocity = (body) => {
    const speed = Math.hypot(body.vx, body.vy);
    if (speed > MAX_SPEED) {
      body.vx *= MAX_SPEED / speed;
      body.vy *= MAX_SPEED / speed;
    }
    body.spin = Math.max(-MAX_SPIN, Math.min(MAX_SPIN, body.spin));
  };

  const step = () => {
    const active = bodies.filter((body) => body.active);
    const contacts = [];

    active.forEach((body) => { body.vy += GRAVITY * STEP; });
    applyDrag();

    active.forEach((body, index) => {
      collideWalls(body, contacts);
      active.slice(index + 1).forEach((other) => collideBodies(body, other, contacts));
    });

    contacts.forEach(prepare);
    for (let iteration = 0; iteration < ITERATIONS; iteration += 1) contacts.forEach(solve);

    active.forEach((body) => {
      body.vx *= 0.999;
      body.vy *= 0.999;
      body.spin *= 0.995;
      clampVelocity(body);
      body.x += body.vx * STEP;
      body.y += body.vy * STEP;
      body.angle += body.spin * STEP;
      if (body.y > bounds.height + body.width || body.x < -body.width || body.x > bounds.width + body.width) {
        spawn(body);
      }
    });

    const settled = !drag && bodies.every((body) => body.active || !body.shown) &&
      active.every((body) => Math.hypot(body.vx, body.vy) < 8 && Math.abs(body.spin) < 0.05);
    restSteps = settled ? restSteps + 1 : 0;
  };

  // Rendering and loop -------------------------------------------------------

  const render = () => {
    bodies.forEach((body) => {
      const x = body.x - body.width / 2;
      const y = body.y - body.height / 2;
      body.element.style.transform = `translate3d(${x}px, ${y}px, 0) rotate(${body.angle}rad)`;
    });
  };

  const tick = (time) => {
    frame = 0;
    accumulator += Math.min(0.05, (time - (lastTime || time)) / 1000);
    lastTime = time;
    while (accumulator >= STEP) {
      step();
      accumulator -= STEP;
    }
    render();
    if (restSteps < REST_STEPS) wake();
  };

  function wake() {
    if (frame || !visible || document.hidden) return;
    frame = requestAnimationFrame(tick);
  }

  const sleep = () => {
    cancelAnimationFrame(frame);
    frame = 0;
    lastTime = 0;
    accumulator = 0;
  };

  const resetRest = () => {
    restSteps = 0;
    wake();
  };

  // Setup ------------------------------------------------------------------

  function spawn(body) {
    const margin = body.radius + body.half;
    body.x = margin + Math.random() * Math.max(0, bounds.width - margin * 2);
    body.y = -body.width - Math.random() * bounds.height * 0.3;
    body.angle = (Math.random() - 0.5) * 1.2;
    body.vx = (Math.random() - 0.5) * 200;
    body.vy = 0;
    body.spin = (Math.random() - 0.5) * 3;
    body.active = true;
  }

  const hide = (body) => {
    if (drag?.body === body) drag = null;
    body.active = false;
    body.y = -10000;
  };

  const updateBounds = () => {
    bounds = { width: root.clientWidth, height: root.clientHeight };
    bodies.forEach((body) => {
      measure(body);
      if (!body.shown) {
        hide(body);
        return;
      }
      if (!body.active) {
        if (dropped) spawn(body);
        return;
      }
      const margin = body.radius + body.half;
      body.x = Math.min(bounds.width - margin, Math.max(margin, body.x));
      body.y = Math.min(bounds.height - body.radius, body.y);
    });
    render();
    resetRest();
  };

  // Hide the static layout straight away so chips do not flash before they drop.
  root.dataset.physics = 'ready';
  bodies.forEach((body) => {
    Object.assign(body.element.style, { position: 'absolute', top: '0', left: '0', willChange: 'transform' });
    body.y = -10000;
  });
  render();

  const drop = () => {
    updateBounds();
    bodies.filter((body) => body.shown).forEach((body, index) => {
      window.setTimeout(() => {
        if (body.shown && !body.active) spawn(body);
        resetRest();
      }, index * DROP_DELAY);
    });
    // Set after scheduling so chips shown later (resize across md) drop in on their own.
    dropped = true;
  };

  // Pointer interaction ----------------------------------------------------

  const pointerPosition = (event) => {
    const rect = root.getBoundingClientRect();
    return [event.clientX - rect.left, event.clientY - rect.top];
  };

  root.addEventListener('pointerdown', (event) => {
    const element = event.target.closest('.js-hero-chip');
    const body = bodies.find((item) => item.element === element);
    if (!body?.active || event.button !== 0) return;

    event.preventDefault();
    element.setPointerCapture(event.pointerId);
    element.style.zIndex = String((layer += 1));
    element.style.cursor = 'grabbing';

    const [px, py] = pointerPosition(event);
    const dx = px - body.x;
    const dy = py - body.y;
    const cos = Math.cos(body.angle);
    const sin = Math.sin(body.angle);
    drag = {
      body,
      pointerId: event.pointerId,
      localX:    dx * cos + dy * sin,
      localY:    -dx * sin + dy * cos,
      targetX:   px,
      targetY:   py,
    };
    resetRest();
  });

  root.addEventListener('pointermove', (event) => {
    if (!drag || event.pointerId !== drag.pointerId) return;
    [drag.targetX, drag.targetY] = pointerPosition(event);
    resetRest();
  });

  const release = (event) => {
    if (!drag || event.pointerId !== drag.pointerId) return;
    drag.body.element.style.cursor = '';
    drag = null;
    resetRest();
  };
  root.addEventListener('pointerup', release);
  root.addEventListener('pointercancel', release);
  root.addEventListener('lostpointercapture', release);

  // Lifecycle --------------------------------------------------------------

  new ResizeObserver(updateBounds).observe(root);

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) resetRest();
    else sleep();
  }).observe(root);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) sleep();
    else resetRest();
  });

  const start = () => (document.fonts?.ready ?? Promise.resolve()).then(drop);
  if (document.readyState === 'complete') start();
  else window.addEventListener('load', start, { once: true });
})();
