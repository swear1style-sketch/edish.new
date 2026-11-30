<?php defined( 'ABSPATH' ) || exit; ?>
<script data-module="section-script:navigation">
(() => {
  const root = document.getElementById('navigation');
  const bar = root.querySelector('.nav__bar');
  const toggle = root.querySelector('.nav__menu');
  const menu = root.querySelector('.menu');
  const close = root.querySelector('.menu__close');
  let lastY = scrollY, turnY = scrollY, hidden = false;
  addEventListener('scroll', () => {
    const y = scrollY;
    if (y > lastY) { if (hidden) turnY = y; else if (y > 160 && y - turnY > 24) { hidden = true; bar.setAttribute('data-hidden', ''); turnY = y; } }
    else if (y < lastY) { if (!hidden) turnY = y; else if (turnY - y > 24 || y < 80) { hidden = false; bar.removeAttribute('data-hidden'); turnY = y; } }
    lastY = y;
  }, { passive: true });
  bar.addEventListener('focusin', () => { hidden = false; bar.removeAttribute('data-hidden'); });
  const open = state => {
    menu.hidden = !state; document.documentElement.style.overflow = state ? 'hidden' : ''; toggle.setAttribute('aria-expanded', String(state));
    if (state) { window.motionKit?.wheel?.stop(); close.focus(); } else { window.motionKit?.wheel?.start(); toggle.focus(); }
  };
  toggle.addEventListener('click', () => open(true));
  close.addEventListener('click', () => open(false));
  menu.addEventListener('click', event => { if (event.target.closest('a')) { menu.hidden = true; document.documentElement.style.overflow = ''; toggle.setAttribute('aria-expanded', 'false'); window.motionKit?.wheel?.start(); } });
  addEventListener('keydown', event => { if (event.key === 'Escape' && !menu.hidden) open(false); });
})();
</script>
<script data-module="section-script:hero">
(() => {
  const slide = document.querySelector('#hero .op-slide');
  const title = slide.querySelector('.op-title');
  const meta = slide.querySelector('.op-meta');
  const cap = slide.querySelector('.op-cap');
  const lines = [...title.querySelectorAll('.op-line')];
  const box = el => { let x = 0, y = 0; for (let n = el; n && n !== slide; n = n.offsetParent) { x += n.offsetLeft; y += n.offsetTop; } return { l: x, t: y, r: x + el.offsetWidth, b: y + el.offsetHeight }; };
  const hit = (a, b, gap) => a.l < b.r + gap && a.r + gap > b.l && a.t < b.b + gap && a.b + gap > b.t;
  const clash = () => { const others = [meta, cap].filter(el => el && el.offsetParent).map(box); return lines.some(line => { const a = box(line); return others.some(o => hit(a, o, 16)); }); };
  const shrink = floor => { let scale = 1; title.style.setProperty('--op-fit', 1); while (clash() && scale > floor) { scale -= 0.04; title.style.setProperty('--op-fit', scale); } };
  const fit = () => {
    meta.classList.remove('is-compact');
    shrink(0.8);
    if (clash()) { meta.classList.add('is-compact'); shrink(0.4); }
  };
  fit();
  let fitR = 0; new ResizeObserver(() => { cancelAnimationFrame(fitR); fitR = requestAnimationFrame(fit); }).observe(slide);
  document.fonts?.ready.then(fit);
})();
(() => {
  const stage = document.querySelector('#hero .op-s1');
  new IntersectionObserver(([entry]) => entry.isIntersecting ? stage.removeAttribute('data-paused') : stage.setAttribute('data-paused', '')).observe(stage);
  const slides = [...stage.querySelectorAll('.op-photo img')];
  const captions = [...stage.querySelectorAll('.op-cap li')];
  const load = img => { if (img && img.dataset.src) { img.src = img.dataset.src; img.removeAttribute('data-src'); } };
  load(slides[1]);
  if (slides.length < 2 || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  let current = 0;
  setInterval(() => {
    if (stage.hasAttribute('data-paused') || document.hidden) return;
    slides[current].classList.remove('is-on');
    current = (current + 1) % slides.length;
    load(slides[current]); load(slides[(current + 1) % slides.length]);
    slides[current].classList.add('is-on');
    captions.forEach((caption, index) => caption.classList.toggle('is-on', String(index) === slides[current].dataset.banner));
  }, 3800);
})();
(() => {
  if (!document.documentElement.hasAttribute('data-motion-live') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const hero = document.getElementById('hero');
    const s1 = hero?.querySelector('.op-s1');
    const slide = hero?.querySelector('.op-slide');
    const dim = hero?.querySelector('.op-dim');
    const card = hero?.querySelector('.op-card');
    const orb = hero?.querySelector('.op-orb');
    const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
    let hq = false;
    const updateHero = () => {
      hq = false;
      if (!hero || !s1) return;
      const h = Math.max(s1.offsetHeight, 1);
      const p = clamp(-hero.getBoundingClientRect().top / h, 0, 1);
      const ease = 1 - Math.pow(1 - p, 3);
      if (slide) slide.style.transform = `translate(${(6 * p).toFixed(2)}%, ${(-4 * p).toFixed(2)}%) scale(${(1 - .2 * p).toFixed(4)})`;
      if (dim) dim.style.opacity = (.78 * p).toFixed(3);
      if (card) card.style.transform = p >= .999 ? '' : `translateX(${(8 * (1 - ease)).toFixed(2)}vw) rotate(${(2.5 * (1 - ease)).toFixed(2)}deg)`;
      if (orb) orb.style.transform = p >= .999 ? '' : `translateX(${(60 * (1 - ease)).toFixed(2)}vw) rotate(${(300 * (1 - ease)).toFixed(1)}deg) scale(${(.4 + .6 * ease).toFixed(4)})`;
    };
    const queueHero = () => { if (!hq) { hq = true; requestAnimationFrame(updateHero); } };
    addEventListener('scroll', queueHero, { passive: true });
    addEventListener('resize', queueHero);
    updateHero();
  }
})();
</script>
<script data-module="section-script:visuals">
(() => {
  const lad = document.querySelector('#models .lad');
  if (lad) {
    const svg = lad.querySelector('.lad-path');
    const line = svg.querySelector('.lad-path__line');
    const pulse = svg.querySelector('.lad-path__pulse');
    const arrow = svg.querySelector('.lad-path__head');
    const dots = svg.querySelector('.lad-path__dots');
    const steps = [...lad.querySelectorAll('.lad-step')];
    steps.forEach((step, i) => step.style.setProperty('--si', i));
    const level = step => parseFloat(getComputedStyle(step).getPropertyValue('--lv')) || 1;
    const fit = () => {
      steps.forEach(step => { step.style.minHeight = ''; });
      if (getComputedStyle(svg).display === 'none') return false;
      steps.forEach(step => { step.style.minHeight = '0px'; });
      const natural = Math.max(...steps.map(step => step.offsetHeight));
      const rise = Math.max(48, natural * .15);
      steps.forEach(step => { step.style.minHeight = `${Math.ceil(natural + (level(step) - 1) * rise)}px`; });
      return true;
    };
    const draw = () => {
      if (!fit() || steps.length < 2) return;
      const p = steps.map(step => [step.offsetLeft + step.offsetWidth / 2, step.offsetTop]);
      const a = p[p.length - 2], b = p[p.length - 1];
      const end = [b[0] + (b[0] - a[0]) * .5, b[1] - 64];
      const pts = [[0, p[0][1] + 40], ...p, end];
      let d = `M${pts[0][0]} ${pts[0][1]}`;
      for (let i = 0; i < pts.length - 1; i++) {
        const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
        d += ` C${p1[0] + (p2[0] - p0[0]) / 6} ${p1[1] + (p2[1] - p0[1]) / 6} ${p2[0] - (p3[0] - p1[0]) / 6} ${p2[1] - (p3[1] - p1[1]) / 6} ${p2[0]} ${p2[1]}`;
      }
      line.setAttribute('d', d);
      pulse.setAttribute('d', d);
      const angle = Math.atan2(end[1] - b[1], end[0] - b[0]);
      const tip = s => `${end[0] + 13 * Math.cos(angle + s)} ${end[1] + 13 * Math.sin(angle + s)}`;
      arrow.setAttribute('d', `M${tip(2.6)} L${end[0]} ${end[1]} L${tip(-2.6)}`);
      dots.innerHTML = p.map(([x, y], i) => `<circle style="--si:${i}" cx="${x}" cy="${y}" r="5.5"/>`).join('');
    };
    let width = -1;
    let ladR = 0; new ResizeObserver(() => { cancelAnimationFrame(ladR); ladR = requestAnimationFrame(() => { if (lad.offsetWidth !== width) { width = lad.offsetWidth; draw(); } }); }).observe(lad);
    addEventListener('load', draw);
    document.fonts?.ready.then(draw);
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
      lad.setAttribute('data-armed', '');
      const reveal = () => { if (lad.getBoundingClientRect().top < innerHeight * .85) { lad.classList.add('is-in'); removeEventListener('scroll', reveal); } };
      addEventListener('scroll', reveal, { passive: true });
      reveal();
    }
  }
  const band = document.querySelector('#india .gi-band');
  if (band && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    band.setAttribute('data-armed', '');
    const reveal = () => { if (band.getBoundingClientRect().top < innerHeight * .75) { band.classList.add('is-in'); removeEventListener('scroll', reveal); } };
    addEventListener('scroll', reveal, { passive: true });
    reveal();
  }
})();
</script>
<script data-module="section-script:council">
(() => {
  const button = document.querySelector('#council .lb-toggle');
  const panel = document.getElementById('council-more');
  if (!button || !panel) return;
  const label = button.querySelector('.m-btn__label');
  const calm = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
  const refresh = () => { window.ScrollTrigger?.refresh(); dispatchEvent(new Event('resize')); };
  const open = () => {
    panel.getAnimations().forEach(animation => animation.cancel());
    panel.hidden = false;
    button.setAttribute('aria-expanded', 'true');
    label.textContent = 'Show less';
    if (!calm()) panel.animate([{ height: '0px', opacity: 0 }, { height: panel.scrollHeight + 'px', opacity: 1 }], { duration: 550, easing: 'cubic-bezier(.2, .7, .2, 1)' });
    refresh();
  };
  const close = () => {
    button.setAttribute('aria-expanded', 'false');
    label.textContent = 'Learn more';
    let finished = false;
    const done = () => { if (finished || button.getAttribute('aria-expanded') === 'true') return; finished = true; panel.hidden = true; refresh(); };
    if (calm()) return done();
    panel.animate([{ height: panel.scrollHeight + 'px', opacity: 1 }, { height: '0px', opacity: 0 }], { duration: 400, easing: 'cubic-bezier(.4, 0, .2, 1)', fill: 'forwards' }).onfinish = done;
    setTimeout(done, 450);
  };
  button.addEventListener('click', () => (panel.hidden ? open() : close()));
  document.querySelectorAll('a[href="#council-more"]').forEach(link => link.addEventListener('click', event => {
    if (panel.hidden) open();
    event.preventDefault();
    button.scrollIntoView({ behavior: calm() ? 'auto' : 'smooth', block: 'start' });
  }));
})();
</script>
<script data-module="section-script:reveals">
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const items = [];
  const group = (selector, attr) => document.querySelectorAll(selector).forEach((el, i) => { el.setAttribute(attr, ''); el.style.setProperty('--ri', i % 3); items.push(el); });
  const map = document.querySelector('#india .ia-map');
  if (map) {
    map.setAttribute('data-reveal-map', '');
    map.querySelector('.ia-land path')?.setAttribute('pathLength', '1');
    map.querySelectorAll('.ia-pins li').forEach((li, i) => li.style.setProperty('--ri', i));
    items.push(map);
  }
  const check = () => {
    for (let i = items.length - 1; i >= 0; i--) {
      if (items[i].getBoundingClientRect().top < innerHeight * .88) { items[i].classList.add('is-in'); items.splice(i, 1); }
    }
    if (!items.length) { removeEventListener('scroll', check); clearInterval(timer); }
  };
  addEventListener('scroll', check, { passive: true });
  addEventListener('resize', check);
  const timer = setInterval(check, 700);
  check();
})();
</script>
<script data-module="section-script:principles">
(() => {
  const cards = [...document.querySelectorAll('#culture .pr-card')];
  cards.forEach(card => {
    const button = card.querySelector('.pr-toggle');
    button.addEventListener('click', () => {
      const open = !card.hasAttribute('data-open');
      card.toggleAttribute('data-open', open);
      button.setAttribute('aria-expanded', String(open));
    });
  });
  const grid = document.querySelector('#culture .pr-grid');
  if (!grid || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  grid.setAttribute('data-armed', '');
  let timer;
  const reveal = () => {
    if (grid.getBoundingClientRect().top < innerHeight * .85) { grid.classList.add('is-in'); removeEventListener('scroll', reveal); clearInterval(timer); }
  };
  addEventListener('scroll', reveal, { passive: true });
  timer = setInterval(reveal, 700);
  reveal();
})();
</script>
<script data-module="section-script:approach">
(() => {
  const cv = document.getElementById('sc');
  const steps = [...document.querySelectorAll('#approach .step')];
  if (!cv || !steps.length) return;
  const labels = ['Understand', 'Design', 'Build', 'Operate', 'Evolve'];
  const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hx = h => [1, 3, 5].map(i => parseInt(h.substr(i, 2), 16));
  const P = {
    top: hx('#3E6CAD'), l: hx('#25497B'), r: hx('#18375F'),
    gt: hx('#F7CD76'), gl: hx('#DFA43F'), gr: hx('#B98428')
  };
  const mx = (a, b, t) => `rgb(${a.map((v, i) => Math.round(v + (b[i] - v) * t)).join()})`;
  const N = steps.length;
  const cubes = [];
  for (let c = 0; c < N; c++) for (let y = 0; y < 2; y++) for (let z = 0; z <= c; z++) cubes.push({ c, y, z });
  cubes.sort((a, b) => (a.c + a.y) - (b.c + b.y) || a.z - b.z);
  const cl = (v, a = 0, b = 1) => Math.max(a, Math.min(b, v));
  const lift = new Array(N).fill(0);
  let hi = 0, W = 0, H = 0, dpr = 1, on = false, raf = 0, geom = null;
  const ctx = cv.getContext('2d');
  const offCv = document.createElement('canvas');
  const offCtx = offCv.getContext('2d');

  function draw() {
    if (!W || !H) return;
    ctx.clearRect(0, 0, W, H);
    const s = Math.min(W * .9 / 6.1, H * .78 / 8.8, Math.max(8, (H - 76) / 6.6)), K = .866;
    const needTop = Math.max(3.55 * s, 3.0 * s + 64), needBot = 3.55 * s;
    const ox = W / 2 - 1.3 * s, oy = (H + needTop - needBot) / 2;
    const p = (x, y, z) => [ox + (x - y) * K * s, oy + (x + y) * .5 * s - z * s];
    geom = { p, s };

    ctx.lineWidth = 1;
    ctx.strokeStyle = 'rgba(255,255,255,.07)';
    for (let i = -5; i <= 12; i++) {
      let a = p(-5, i, 0), b = p(12, i, 0);
      ctx.beginPath(); ctx.moveTo(...a); ctx.lineTo(...b); ctx.stroke();
      a = p(i, -5, 0); b = p(i, 12, 0);
      ctx.beginPath(); ctx.moveTo(...a); ctx.lineTo(...b); ctx.stroke();
    }

    const poly = (target, pts, f, stroke) => {
      target.beginPath();
      pts.forEach((q, i) => (i ? target.lineTo(...q) : target.moveTo(...q)));
      target.closePath();
      target.fillStyle = f;
      target.fill();
      target.strokeStyle = stroke;
      target.stroke();
    };

    const drawCubes = (target, filterFn, stroke) => {
      for (const q of cubes) {
        if (!filterFn(q)) continue;
        const g = hi === q.c ? 1 : 0;
        const z = q.z + lift[q.c], x = q.c, y = q.y;
        poly(target, [p(x, y, z + 1), p(x + 1, y, z + 1), p(x + 1, y + 1, z + 1), p(x, y + 1, z + 1)], mx(P.top, P.gt, g), stroke);
        poly(target, [p(x, y + 1, z), p(x + 1, y + 1, z), p(x + 1, y + 1, z + 1), p(x, y + 1, z + 1)], mx(P.l, P.gl, g), stroke);
        poly(target, [p(x + 1, y, z), p(x + 1, y + 1, z), p(x + 1, y + 1, z + 1), p(x + 1, y, z + 1)], mx(P.r, P.gr, g), stroke);
      }
    };

    // Draw completed + active columns crisp and solid
    drawCubes(ctx, q => q.c <= hi, 'rgba(255,255,255,.2)');

    // Draw future columns offscreen so internal cube faces never x-ray through each other, then composite softly
    if (hi < N - 1) {
      offCtx.clearRect(0, 0, W, H);
      drawCubes(offCtx, q => q.c > hi, 'rgba(255,255,255,.22)');
      ctx.save();
      ctx.globalAlpha = .26;
      ctx.drawImage(offCv, 0, 0, W, H);
      ctx.restore();
    }

    const label = labels[hi];
    if (label != null) {
      const q = p(hi + .5, 1, hi + 1 + lift[hi] + .2);
      ctx.strokeStyle = '#E8B04A';
      ctx.lineWidth = 1.5;
      ctx.beginPath(); ctx.moveTo(q[0], q[1]); ctx.lineTo(q[0], q[1] - 34); ctx.stroke();
      ctx.font = '600 14px "Geist", "Geist Fallback", system-ui, sans-serif';
      const w = ctx.measureText(label).width + 24;
      const bx = cl(q[0] - w / 2, 4, W - w - 4);
      ctx.fillStyle = '#E8B04A';
      ctx.beginPath();
      ctx.roundRect ? ctx.roundRect(bx, q[1] - 62, w, 28, 14) : ctx.rect(bx, q[1] - 62, w, 28);
      ctx.fill();
      ctx.fillStyle = '#1a1405';
      ctx.fillText(label, bx + 12, q[1] - 43);
    }
  }

  const rs = () => {
    dpr = Math.min(devicePixelRatio || 1, 2);
    const r = cv.getBoundingClientRect();
    W = r.width; H = r.height;
    cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    offCv.width = cv.width; offCv.height = cv.height;
    offCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };
  const tick = () => {
    if (on) syncScroll();
    for (let i = 0; i < N; i++) lift[i] += ((hi === i ? .55 : 0) - lift[i]) * (RM ? 1 : .12);
    draw();
    if (on && !RM) { cancelAnimationFrame(raf); raf = requestAnimationFrame(tick); }
  };
  rs();
  let rsz = 0; new ResizeObserver(() => { cancelAnimationFrame(rsz); rsz = requestAnimationFrame(() => { rs(); cancelAnimationFrame(raf); tick(); }); }).observe(cv);
  new IntersectionObserver(e => {
    on = e[0].isIntersecting;
    if (on) { cancelAnimationFrame(raf); raf = requestAnimationFrame(tick); }
  }).observe(cv);

  const setActive = i => {
    if (hi === i && steps[i].classList.contains('on')) return;
    hi = i;
    steps.forEach((s, k) => s.classList.toggle('on', k === i));
    if (RM) tick();
  };
  const goTo = el => {
    if (innerWidth <= 980 && stickyEl) {
      const targetTop = scrollY + el.getBoundingClientRect().top - stickyEl.getBoundingClientRect().height - 20;
      if (window.lenis) {
        window.lenis.scrollTo(targetTop, { immediate: RM });
      } else {
        scrollTo({ top: targetTop, behavior: RM ? 'auto' : 'smooth' });
      }
      return;
    }
    if (window.lenis) {
      window.lenis.scrollTo(el, { offset: -(innerHeight * .48 - el.offsetHeight / 2), immediate: RM });
    } else {
      el.scrollIntoView({ behavior: RM ? 'auto' : 'smooth', block: 'center' });
    }
  };
  const stickyEl = document.querySelector('#approach .sticky');
  const syncScroll = () => {
    if (innerWidth <= 980 && stickyEl) {
      const stickyBottom = stickyEl.getBoundingClientRect().bottom;
      const focal = stickyBottom + 84;
      let best = 0, bestDist = Infinity;
      steps.forEach((s, i) => {
        const r = s.getBoundingClientRect();
        const d = Math.abs((r.top + 52) - focal);
        if (d < bestDist) { bestDist = d; best = i; }
      });
      setActive(best);
      return;
    }
    const focal = innerHeight * .50;
    let best = 0, bestDist = Infinity;
    steps.forEach((s, i) => {
      const r = s.getBoundingClientRect();
      const d = Math.abs((r.top + r.height / 2) - focal);
      if (d < bestDist) { bestDist = d; best = i; }
    });
    setActive(best);
  };
  let sq = false;
  addEventListener('scroll', () => {
    if (!sq) { sq = true; requestAnimationFrame(() => { sq = false; syncScroll(); }); }
  }, { passive: true });
  steps.forEach((s, i) => s.addEventListener('click', () => { setActive(i); goTo(s); }));

  cv.style.cursor = 'pointer';
  cv.addEventListener('click', e => {
    if (!geom) return;
    const r = cv.getBoundingClientRect();
    const cx = e.clientX - r.left, cy = e.clientY - r.top;
    let best = -1, bestD = Infinity;
    for (let c = 0; c < N; c++) {
      const q = geom.p(c + .5, 1, c * .5 + .5 + lift[c]);
      const d = Math.hypot(cx - q[0], cy - q[1]);
      if (d < bestD && d < geom.s * 1.8) { bestD = d; best = c; }
    }
    if (best >= 0) { setActive(best); goTo(steps[best]); }
  });
  syncScroll();
  tick();
})();
</script>
<script data-module="section-script:image-scroll">
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const items = [...document.querySelectorAll('#capabilities .ds-grid2 > .ds-tile:not(.ds-tile--link), #industries .in-photo')];
  if (!items.length) return;
  items.forEach(el => el.setAttribute('data-scroll-img', ''));
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  let queued = false;
  const update = () => {
    queued = false;
    const vh = innerHeight;
    items.forEach(el => {
      const box = el.getBoundingClientRect();
      const grid = (el.closest('.ds-grid2, .in-grid') || el).getBoundingClientRect();
      const lag = clamp((box.left - grid.left) / Math.max(grid.width, 1), 0, 1) * .34;
      const raw = (vh - box.top) / (vh * .62);
      const p = clamp((raw - lag) / (1 - lag), 0, 1);
      const par = clamp((box.top + box.height / 2 - vh / 2) / (vh / 2 + box.height / 2), -1, 1);
      el.style.setProperty('--p', p.toFixed(3));
      el.style.setProperty('--par', par.toFixed(3));
    });
  };
  const queue = () => { if (!queued) { queued = true; requestAnimationFrame(update); } };
  addEventListener('scroll', queue, { passive: true });
  addEventListener('resize', queue);
  update();
})();
</script>
<script data-module="section-script:case-studies">
(() => {
  const slide = document.querySelector('#case-studies .cs-slide');
  if (!slide) return;
  const rm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const counters = [...slide.querySelectorAll('[data-count]')];
  let animated = false;
  const run = () => {
    if (animated) return;
    animated = true;
    slide.classList.add('is-in');
    if (rm) return;
    counters.forEach((el, idx) => {
      const target = Number(el.dataset.count);
      if (!Number.isFinite(target) || target <= 0) return;
      const start = performance.now() + idx * 70;
      const dur = 900;
      const step = now => {
        if (now < start) return requestAnimationFrame(step);
        const t = Math.min(1, (now - start) / dur);
        const eased = 1 - Math.pow(1 - t, 3);
        el.textContent = String(Math.round(target * eased));
        if (t < 1) requestAnimationFrame(step); else el.textContent = String(target);
      };
      el.textContent = '0';
      requestAnimationFrame(step);
    });
  };
  if (rm || slide.getBoundingClientRect().top < innerHeight * .9) {
    run();
  } else {
    const io = new IntersectionObserver(entries => {
      if (entries.some(e => e.isIntersecting)) { io.disconnect(); run(); }
    }, { threshold: .03, rootMargin: '0px 0px -4% 0px' });
    io.observe(slide);
  }
  slide.querySelectorAll('.cs-more').forEach(d => d.addEventListener('toggle', () => window.refreshScroll?.()));
})();
</script>
<script data-module="section-script:india">
(() => {
  const map = document.querySelector('#india .ia-map');
  if (!map) return;
  const pins = [...map.querySelectorAll('.ia-pin')];
  const city = map.querySelector('.ia-read__city');
  const note = map.querySelector('.ia-read__note');
  pins.forEach(pin => pin.addEventListener('click', () => {
    pins.forEach(other => other.setAttribute('aria-pressed', String(other === pin)));
    city.textContent = pin.textContent;
    note.textContent = pin.dataset.note || '';
  }));
})();
</script>
<script data-module="motion-engine">
(() => {
const live = document.documentElement.hasAttribute('data-motion-live');
const measures = new Set();
let queued = false;
const run = fn => { try { fn(); } catch (error) { console.error('[motion-engine] measure failed', error); } };
const remeasure = () => {
if (queued) return;
queued = true;
requestAnimationFrame(() => { queued = false; measures.forEach(run); realign(); });
};
const realign = () => document.getAnimations().forEach(animation => {
if (animation.timeline && animation.timeline !== document.timeline && animation.playState === 'running') { animation.pause(); animation.play(); }
});
window.motionKit = {
live,
box(element) {
if (!(element instanceof HTMLElement)) { const r = element.getBoundingClientRect(); return { x: r.left + scrollX, y: r.top + scrollY, w: r.width, h: r.height }; }
let x = 0, y = 0, node = element;
while (node) { x += node.offsetLeft; y += node.offsetTop; node = node.offsetParent; }
return { x, y, w: element.offsetWidth, h: element.offsetHeight };
},
set(element, vars) { for (const [name, value] of Object.entries(vars)) element.style.setProperty(name, String(value)); },
measure(fn) { if (!live) return; measures.add(fn); run(fn); },
scene(id, fn) {
if (!live) return;
try { fn(); } catch (error) {
console.error(`[motion-engine] scene ${id} failed; its section stays static`, error);
document.querySelector(`style[data-module="scene:${id}"]`)?.setAttribute('media', 'not all');
}
}
};
if (!live) { window.motionReady = Promise.resolve(); return; }
const number = () => document.querySelectorAll('[data-items]').forEach(group => {
let items;
try { items = [...group.querySelectorAll(group.getAttribute('data-items'))]; } catch { return; }
items.forEach((item, index) => { item.style.setProperty('--i', index); item.style.setProperty('--n', items.length); });
});
number();
measures.add(number);
requestAnimationFrame(realign);
new ResizeObserver(remeasure).observe(document.body);
document.fonts?.ready.then(remeasure);
addEventListener('load', remeasure);
window.motionReady = (document.fonts?.ready ?? Promise.resolve()).then(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
})();
(() => {
const kit = window.motionKit;
if (!kit.live || !matchMedia('(pointer: fine)').matches) return;
let target = scrollY, current = scrollY, last = 0, running = false, paused = false;
const inner = (node, dy) => {
for (; node && node !== document.body && node !== document.documentElement; node = node.parentElement) {
if (!/(auto|scroll)/.test(getComputedStyle(node).overflowY) || node.scrollHeight <= node.clientHeight) continue;
if (dy > 0 ? node.scrollTop + node.clientHeight < node.scrollHeight - 1 : node.scrollTop > 0) return true;
}
return false;
};
const step = now => {
current += (target - current) * (1 - Math.exp(-5.3 * Math.min(0.05, (now - last) / 1000)));
last = now;
if (Math.abs(target - current) < 0.5) current = target;
scrollTo({ top: current, behavior: 'instant' });
if (current !== target) requestAnimationFrame(step); else running = false;
};
addEventListener('wheel', event => {
if (paused || event.ctrlKey || Math.abs(event.deltaX) > Math.abs(event.deltaY) || inner(event.target, event.deltaY)) return;
event.preventDefault();
if (!running) target = current = scrollY;
const unit = event.deltaMode === 1 ? 40 : event.deltaMode === 2 ? innerHeight : 1;
target = Math.max(0, Math.min(document.documentElement.scrollHeight - innerHeight, target + event.deltaY * unit * 0.95));
if (!running) { running = true; last = performance.now(); requestAnimationFrame(step); }
}, { passive: false });
kit.wheel = { stop() { paused = true; }, start() { paused = false; } };
})();
(() => {
const kit = window.motionKit;
if (!kit.live) return;
const at = element => {
const own = /^(\d{1,3}(?:\.\d+)?)%$/.exec((element.getAttribute('data-enter') || '').trim());
return own && +own[1] <= 100 ? own[1] / 100 : 0.88;
};
let pending = [...document.querySelectorAll('[data-motion]')].map(element => ({ element, y: 0, at: at(element) }));
let queued = false;
const check = () => {
queued = false;
pending = pending.filter(item => {
if (item.y > scrollY + innerHeight * item.at) return true;
item.element.classList.add('is-in');
return false;
});
};
const queue = () => { if (!queued) { queued = true; requestAnimationFrame(check); } };
kit.measure(() => { pending.forEach(item => { item.y = kit.box(item.element).y; }); queue(); });
addEventListener('scroll', queue, { passive: true });
})();
(() => {
if (!window.motionKit.live) return;
const sheet = new CSSStyleSheet();
sheet.replaceSync('[data-motion-paused],[data-motion-paused]::before,[data-motion-paused]::after{animation-play-state:paused!important}');
document.adoptedStyleSheets = [...document.adoptedStyleSheets, sheet];
const watch = new IntersectionObserver(entries => entries.forEach(entry => entry.target.toggleAttribute('data-motion-paused', !entry.isIntersecting)));
const watched = new WeakSet();
const scan = () => document.getAnimations().forEach(animation => {
const element = animation.effect?.target;
if (!element || watched.has(element) || animation.effect.getTiming().iterations !== Infinity || animation.timeline !== document.timeline) return;
watched.add(element);
watch.observe(element);
});
scan();
addEventListener('load', scan);
let due = false;
document.addEventListener('animationstart', () => { if (!due) { due = true; requestAnimationFrame(() => { due = false; scan(); }); } }, true);
})();
(() => {
const kit = window.motionKit;
kit.track = () => {};
if (!kit.live) return;
const named = { top: 0, center: 0.5, bottom: 1 };
const point = text => text.trim().split(/\s+/).map(word => named[word] ?? parseFloat(word) / 100);
kit.track = (element, start, end, fn) => {
const [s0, v0] = point(start), [s1, v1] = point(end);
let queued = false;
const run = () => {
queued = false;
const box = element.getBoundingClientRect(), vh = innerHeight;
const d0 = box.top + box.height * s0 - vh * v0, d1 = box.top + box.height * s1 - vh * v1;
fn(d1 === d0 ? (d0 <= 0 ? 1 : 0) : Math.min(1, Math.max(0, -d0 / (d1 - d0))));
};
addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(run); } }, { passive: true });
kit.measure(run);
};
})();
</script>
<script data-module="scene-script:culture">
motionKit.scene('culture', () => {
  const section = document.getElementById('culture');
  const gaps = section.querySelectorAll('.mt-gap');
  motionKit.measure(() => {
    gaps.forEach(gap => {
      const chip = gap.querySelector('.mt-chip');
      const after = gap.parentElement.querySelector('.mt-after');
      const gapWidth = gap.offsetWidth;
      gap.style.setProperty('--gap-w', `${gapWidth}px`);
      if (after) {
        after.style.setProperty('--after-x', `${-gapWidth}px`);
      }
      if (chip) {
        chip.style.setProperty('--chip-x', `${-gapWidth * 0.5}px`);
        chip.style.setProperty('--chip-y', `${-Math.max(gapWidth * 1.2, 50)}px`);
      }
    });
  });
});
</script>
<script data-module="scene-script:capabilities">
motionKit.scene('capabilities', () => {
  const grid = document.querySelector('#capabilities .ds-grid');
  const tiles = [...grid.querySelectorAll('.ds-tile')];
  motionKit.measure(() => {
    const height = grid.offsetHeight, view = innerHeight;
    motionKit.set(grid, { '--capabilities-end': height > view ? '98vh' : height > view * 0.8 ? '62vh' : 'calc(50% - 2vh)' });
    const centreY = Math.min(grid.clientHeight, view * 0.9) / 2;
    tiles.forEach(tile => motionKit.set(tile, {
      '--capabilities-x': `${grid.clientWidth / 2 - (tile.offsetLeft + tile.offsetWidth / 2)}px`,
      '--capabilities-y': `${centreY - (tile.offsetTop + tile.offsetHeight / 2)}px`,
      '--capabilities-s': Math.min(1, 210 / tile.offsetWidth, 240 / tile.offsetHeight)
    }));
  });
});
</script>
<script data-module="scene-script:faq">
motionKit.scene('faq', () => {
  const section = document.getElementById('faq');
  const rail = section.querySelector('.fq-rail');
  const ball = section.querySelector('.fq-ball');
  motionKit.measure(() => {
    const travel = Math.max(0, rail.clientHeight - ball.offsetHeight);
    motionKit.set(ball, { '--faq-travel': `${travel}px`, '--faq-turn': `${travel / (Math.PI * ball.offsetWidth) * 360}deg` });
  });
});
</script>
<script data-module="scene-script:contact">
motionKit.scene('contact', () => {
  const run = document.querySelector('#contact .ct-run');
  const title = run.querySelector('.ct-title');
  motionKit.measure(() => motionKit.set(run, { '--contact-travel': `${title.offsetWidth - run.clientWidth}px`, '--contact-line': title.offsetWidth / run.clientWidth }));
});
</script>
