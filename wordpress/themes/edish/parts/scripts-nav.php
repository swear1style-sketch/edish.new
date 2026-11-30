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
