<?php defined( 'ABSPATH' ) || exit; ?>
<style>
/* cyrillic-ext */
@font-face {
  font-family: 'Geist';
  font-style: normal;
  font-weight: 400 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/geist/v5/gyByhwUxId8gMEwRGFWfOw.woff2) format('woff2');
  unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
}
/* cyrillic */
@font-face {
  font-family: 'Geist';
  font-style: normal;
  font-weight: 400 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/geist/v5/gyByhwUxId8gMEwYGFWfOw.woff2) format('woff2');
  unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
}
/* vietnamese */
@font-face {
  font-family: 'Geist';
  font-style: normal;
  font-weight: 400 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/geist/v5/gyByhwUxId8gMEwTGFWfOw.woff2) format('woff2');
  unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
}
/* latin-ext */
@font-face {
  font-family: 'Geist';
  font-style: normal;
  font-weight: 400 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/geist/v5/gyByhwUxId8gMEwSGFWfOw.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
/* latin */
@font-face {
  font-family: 'Geist';
  font-style: normal;
  font-weight: 400 600;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/geist/v5/gyByhwUxId8gMEwcGFU.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
</style>
<style data-module="layers">
@layer tokens, base, atoms, layout, sections, scenes;
</style>
<style data-module="tokens">
@layer tokens {
:root {
  --color-1: #ffffff;
  --color-2: #1d2e48;
  --color-3: #1d2e48;
  --color-4: color-mix(in srgb, #6b7585 9%, #fafaf8);
  --color-5: #cca04a;
  --color-6: #6b7585;
  --color-7: color-mix(in srgb, #cca04a 70%, #1d2e48);
  --color-8: #fafaf8;
  --font-1: "Geist", "Geist Fallback", system-ui, Arial, sans-serif;
  --radius-1: 999px;
  --shadow-1: 0 40px 90px -50px color-mix(in srgb, var(--color-3) 60%, transparent);
  --shadow-2: 0 40px 80px -30px color-mix(in srgb, var(--color-3) 45%, transparent);
  --space-1: clamp(20px, 3vw, 44px);
  --space-2: clamp(12px, 3.2vw, 48px);
  --space-3: clamp(40px, 7vw, 112px);
}
}
</style>
<style data-module="base">
@layer base {
@font-face { font-family: "Geist Fallback"; src: local("Arial Bold"), local("Arial-BoldMT"), local("Helvetica Bold"); font-weight: 550 799; size-adjust: 100.4%; ascent-override: 100.6%; descent-override: 29.9%; line-gap-override: 0%; }
@font-face { font-family: "Geist Fallback"; src: local("Arial"), local("ArialMT"), local("Helvetica"); font-weight: 100 549; size-adjust: 104.8%; ascent-override: 96.4%; descent-override: 28.6%; line-gap-override: 0%; }
*, *::before, *::after { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; background: var(--color-4); }
body {
  margin: 0; min-height: 100vh; overflow-x: clip;
  font-family: var(--font-1); font-size: 16px; line-height: 1.55; font-weight: 400;
  color: var(--color-2);
}
body::before {
  content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
  background:
    radial-gradient(circle at 64% 42%, transparent 0 calc(44vmax - 1px), color-mix(in srgb, var(--color-1) 60%, transparent) calc(44vmax - 1px) 44vmax, transparent calc(44vmax + 1px)),
    radial-gradient(circle at 22% 78%, transparent 0 calc(30vmax - 1px), color-mix(in srgb, var(--color-1) 45%, transparent) calc(30vmax - 1px) 30vmax, transparent calc(30vmax + 1px)),
    radial-gradient(55% 45% at 78% 18%, color-mix(in srgb, var(--color-1) 70%, transparent), transparent 70%),
    radial-gradient(60% 55% at 12% 88%, color-mix(in srgb, var(--color-3) 14%, transparent), transparent 72%),
    radial-gradient(40% 40% at 40% 55%, color-mix(in srgb, var(--color-8) 70%, transparent), transparent 70%),
    linear-gradient(165deg, var(--color-8), var(--color-4) 45%, color-mix(in srgb, var(--color-3) 18%, var(--color-4)));
}
img { display: block; max-width: 100%; }
h1, h2, h3, p, ul, ol, figure, blockquote, dl, dd { margin: 0; }
ul, ol { padding: 0; list-style: none; }
a { color: inherit; text-decoration: none; }
button, input, select, textarea { font: inherit; color: inherit; }
sup { font-size: .32em; vertical-align: top; position: relative; top: .35em; letter-spacing: 0; margin-left: .04em; }
:focus-visible { outline: 2px solid var(--color-7); outline-offset: 3px; }
.sr-only { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip-path: inset(50%); white-space: nowrap; border: 0; }
}
</style>
<style data-module="system">
@layer atoms {
.m-text { font-family: var(--font-1); font-size: 16px; line-height: 1.55; font-weight: 400; letter-spacing: -0.005em; text-transform: none; font-style: normal; }

.m-text-2 { font-family: var(--font-1); font-size: clamp(56px, 10vw, 150px); line-height: .86; font-weight: 500; letter-spacing: -0.065em; text-transform: none; font-style: normal; }

.m-text-3 { font-family: var(--font-1); font-size: clamp(42px, 6.4vw, 96px); line-height: .92; font-weight: 500; letter-spacing: -0.055em; text-transform: none; font-style: normal; }

.m-text-4 { font-family: var(--font-1); font-size: 13px; line-height: 1.35; font-weight: 500; letter-spacing: 0; text-transform: none; font-style: normal; }

.m-text-5 { font-family: var(--font-1); font-size: clamp(18px, 1.5vw, 21px); line-height: 1.38; font-weight: 400; letter-spacing: -0.015em; text-transform: none; font-style: normal; }

.m-text-6 { font-family: var(--font-1); font-size: clamp(21px, 1.9vw, 27px); line-height: 1.08; font-weight: 500; letter-spacing: -0.035em; text-transform: none; font-style: normal; }

.m-text-7 { font-family: var(--font-1); font-size: clamp(28px, 3.5vw, 50px); line-height: 1.04; font-weight: 500; letter-spacing: -0.045em; text-transform: none; font-style: normal; }

.m-btn, .m-btn-2 {
  display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 24px; overflow: hidden;
  border: 0; border-radius: var(--radius-1); cursor: pointer;
  font-family: var(--font-1); font-size: 15px; line-height: 1; font-weight: 500; letter-spacing: -0.01em; text-transform: none; font-style: normal; white-space: nowrap;
}
.m-btn { background: var(--color-2); color: var(--color-1); }
.m-btn__label { display: block; }

.m-btn-2 { background: var(--color-5); color: var(--color-2); }

@keyframes m-streak-label { 0% { transform: none; } 44% { transform: translateX(140%) skewX(-24deg); } 45% { transform: translateX(-140%) skewX(-24deg); } 100% { transform: none; } }
@media (hover: hover) {
  .m-btn:hover .m-btn__label, .m-btn-2:hover .m-btn__label { animation: m-streak-label .55s cubic-bezier(.6, 0, .2, 1); }
}

.m-link {
  display: inline; padding-bottom: 2px; color: inherit;
  font-family: var(--font-1); font-size: 15px; line-height: 1.3; font-weight: 500; letter-spacing: -0.01em; text-transform: none; font-style: normal;
  background: linear-gradient(currentColor, currentColor) 0 100% / 100% 1px no-repeat;
}
@keyframes m-streak-line { 0% { background-position: 0 100%; background-size: 100% 1px; } 45% { background-position: 100% 100%; background-size: 0 1px; } 46% { background-position: 0 100%; background-size: 0 1px; } 100% { background-position: 0 100%; background-size: 100% 1px; } }
@media (hover: hover) { .m-link:hover { animation: m-streak-line .6s cubic-bezier(.6, 0, .2, 1); } }

.m-iconbtn {
  position: relative; display: inline-grid; place-items: center; width: 44px; height: 44px; padding: 0; flex: none;
  border: 1px solid currentColor; border-radius: 50%; background: transparent; color: inherit; cursor: pointer; isolation: isolate;
}
.m-iconbtn::before { content: ""; position: absolute; inset: -1px; z-index: -1; border-radius: 50%; background: var(--color-2); transform: scale(0); transition: transform .35s cubic-bezier(.6, 0, .2, 1); }
.m-iconbtn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.5; transition: color .35s; }
@media (hover: hover) { .m-iconbtn:hover::before { transform: scale(1); } .m-iconbtn:hover svg { color: var(--color-1); } }

.m-badge {
  display: inline-block; padding: 6px 11px; border-radius: var(--radius-1); background: var(--color-1); color: var(--color-2);
  font-family: var(--font-1); font-size: 13px; line-height: 1.2; font-weight: 500; letter-spacing: -0.005em; text-transform: none; font-style: normal;
}

.m-slide, .m-slide-2, .m-slide-3 { position: relative; box-shadow: var(--shadow-1); }
.m-slide { background: var(--color-1); color: var(--color-2); }
.m-slide::before, .m-slide::after, .m-slide-2::before, .m-slide-2::after, .m-slide-3::before, .m-slide-3::after {
  content: none; position: absolute; width: 13px; height: 13px; pointer-events: none; z-index: 3; opacity: .7;
  background: linear-gradient(currentColor, currentColor) center / 100% 1px no-repeat, linear-gradient(currentColor, currentColor) center / 1px 100% no-repeat;
}
.m-slide::before, .m-slide-2::before, .m-slide-3::before { top: 16px; right: 16px; }
.m-slide::after, .m-slide-2::after, .m-slide-3::after { bottom: 16px; left: 16px; }

.m-slide-2 { background: var(--color-3); color: var(--color-1); }
.m-slide-2 :focus-visible { outline-color: var(--color-1); }

.m-slide-3 { background: linear-gradient(140deg, var(--color-1), var(--color-8) 55%, var(--color-4)); color: var(--color-2); }

.m-orb {
  display: block; aspect-ratio: 1; border-radius: 50%;
  background: radial-gradient(circle at 32% 28%, var(--color-1) 0 7%, var(--color-8) 26%, var(--color-5) 76%, color-mix(in srgb, var(--color-5) 82%, var(--color-3)) 100%);
  box-shadow: var(--shadow-2);
}

.brand-lockup { display: block; aspect-ratio: 860 / 182; overflow: visible; }
.brand-lockup svg { display: block; width: 100%; height: 100%; }
.brand-lockup .bl-ink { fill: var(--color-2); }
.brand-lockup .bl-sub { fill: var(--color-6); }
.m-slide-2 .brand-lockup .bl-ink { fill: var(--color-1); }
.m-slide-2 .brand-lockup .bl-sub { fill: #9FB0C8; }

.m-chip { display: block; aspect-ratio: 1; width: 1em; height: auto; border-radius: 50%; object-fit: cover; filter: saturate(.5); }

.m-field { display: grid; gap: 6px; }
.m-field__label { font-family: var(--font-1); font-size: 13px; line-height: 1.35; font-weight: 500; letter-spacing: 0; text-transform: none; font-style: normal; color: var(--color-6); }
.m-field input, .m-field select, .m-field textarea {
  width: 100%; min-height: 48px; padding: 12px 14px; border: 1px solid color-mix(in srgb, var(--color-2) 35%, transparent); border-radius: 0; background: var(--color-8); color: var(--color-2);
  font-family: var(--font-1); font-size: 16px; line-height: 1.4; font-weight: 400; letter-spacing: -0.005em; text-transform: none; font-style: normal;
}
.m-field textarea { min-height: 112px; resize: vertical; }
.m-field input[type="file"] { padding: 11px 14px; cursor: pointer; }
.m-field :focus-visible { outline-offset: 0; border-color: var(--color-7); }
}
</style>
<style data-module="layout">
@layer layout {
main { overflow-x: clip; }
.l-sec { position: relative; padding-inline: var(--space-2); margin-top: var(--space-3); }
}
</style>
<style data-module="section:navigation">
@layer sections {
#navigation { position: fixed; inset: 0 0 auto 0; z-index: 50; pointer-events: none; }
#navigation .nav__bar {
  pointer-events: auto; margin: 12px var(--space-2) 0; height: 56px; padding: 0 8px 0 20px;
  display: flex; align-items: center; gap: 24px;
  background: color-mix(in srgb, var(--color-8) 94%, transparent); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
  border-radius: var(--radius-1); box-shadow: var(--shadow-1);
  transition: transform .45s cubic-bezier(.6, 0, .2, 1);
}
#navigation .nav__bar[data-hidden] { transform: translateY(calc(-100% - 16px)); }
#navigation .nav__logo { flex: none; height: 42px; }
#navigation .nav__line { color: var(--color-6); white-space: nowrap; }
#navigation .nav__links { display: flex; gap: 22px; margin-left: auto; }
#navigation .nav__links .m-link { background-size: 0 1px; }
#navigation .nav__cta { min-height: 40px; padding: 0 18px; }
#navigation .nav__menu { display: none; }
#navigation .menu {
  pointer-events: auto; position: fixed; inset: 0; z-index: 2; padding: 84px var(--space-2) var(--space-2); overflow-y: auto;
  background: var(--color-3); color: var(--color-1);
}
#navigation .menu[hidden] { display: none; }
#navigation .menu__close { position: absolute; top: 18px; right: var(--space-2); }
#navigation .menu__mark { position: absolute; top: 26px; left: var(--space-2); width: 26px; height: auto; }
#navigation .menu__links { display: grid; gap: 4px; }
#navigation .menu__links a { display: block; padding: 6px 0; font-size: clamp(40px, 12vw, 64px); line-height: 1; }
#navigation .menu__cta { margin-top: 32px; }
@media (max-width: 1360px) { #navigation .nav__line { display: none; } }
@media (min-width: 901px) and (max-width: 1180px) {
  #navigation .nav__bar { gap: 16px; }
  #navigation .nav__links { gap: 15px; }
  #navigation .nav__links .m-link { font-size: 14px; }
}
@media (max-width: 900px) {
  #navigation .nav__links, #navigation .nav__cta { display: none; }
  #navigation .nav__menu { display: inline-grid; margin-left: auto; }
  #navigation .nav__bar { padding: 0 6px 0 14px; gap: 12px; }
  #navigation .nav__logo { height: clamp(32px, 8.2vw, 40px); }
}
}
</style>
<style data-module="section:hero">
@layer sections {
#hero { position: relative; }
#hero .op-s1 { position: sticky; top: 0; height: 100svh; padding: 84px var(--space-2) var(--space-2); }
#hero .op-ground {
  position: absolute; inset: 0; pointer-events: none;
  background: linear-gradient(180deg, color-mix(in srgb, var(--color-3) 30%, transparent), color-mix(in srgb, var(--color-3) 10%, transparent) 70%, transparent);
}
#hero .op-frame { position: relative; height: 100%; }
#hero .op-slide { position: relative; height: 100%; overflow: hidden; container-type: inline-size; }
#hero .op-photo { position: absolute; inset: 0 42% 0 0; overflow: hidden; }
#hero .op-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 30% 60%; filter: saturate(.35) contrast(1.1) brightness(.85); }
#hero .op-photo img, #hero .op-cap li { opacity: 0; transition: opacity 1.2s ease; }
#hero .op-photo img.is-on, #hero .op-cap li.is-on { opacity: 1; }
#hero .op-photo::after {
  content: ""; position: absolute; inset: 0;
  background: linear-gradient(90deg, color-mix(in srgb, var(--color-3) 58%, transparent) 0%, color-mix(in srgb, var(--color-3) 66%, transparent) 70%, var(--color-3) 100%);
}
#hero .op-dim { position: absolute; inset: 0; z-index: 4; background: var(--color-3); opacity: 0; pointer-events: none; }
#hero .op-ring {
  position: absolute; z-index: 1; width: 64cqw; aspect-ratio: 1; left: 50%; top: 50%; margin: -32cqw 0 0 -24cqw;
  border: 1px solid color-mix(in srgb, var(--color-1) 28%, transparent); border-radius: 50%; pointer-events: none;
}
#hero .op-ring__orb { position: absolute; width: 4.6cqw; left: 50%; top: 0; margin: -2.3cqw 0 0 -2.3cqw; }
#hero .op-title { position: absolute; z-index: 2; left: 5.5%; top: 14%; right: 3%; color: var(--color-1); font-size: calc(10.4cqw * var(--op-fit, 1)); }
#hero .op-line { display: block; width: max-content; max-width: 100%; font-size: min(1em, calc(86cqw / (var(--len) * .52))); }
#hero .op-line--2 { margin-left: 2.7em; color: var(--color-5); }
#hero .op-line--3 { margin-left: 1.25em; }
#hero .op-line__in { display: block; }
#hero .op-meta { position: absolute; z-index: 2; right: var(--space-1); bottom: var(--space-1); width: min(400px, 36%); display: grid; gap: 22px; }
#hero .op-meta .m-text-5 { color: var(--color-1); }
#hero .op-meta .op-tag { color: var(--color-5); }
#hero .op-meta .op-more { color: color-mix(in srgb, var(--color-1) 78%, transparent); }
#hero .op-meta.is-compact .op-more { display: none; }
@media (max-height: 480px) { #hero .op-meta .op-tag { display: none; } }
#hero .op-cap { position: absolute; z-index: 2; left: var(--space-1); bottom: var(--space-1); width: min(320px, 34%); display: grid; color: var(--color-1); }
#hero .op-cap li { grid-area: 1 / 1; align-self: end; display: grid; gap: 4px; padding-left: 14px; border-left: 2px solid var(--color-5); }
#hero .op-cap .m-text-4 { color: var(--color-5); }
#hero .op-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 24px; }
#hero .op-actions .m-btn-2 { min-height: 53px; padding: 0 27px; font-size: 16.5px; }
#hero .op-s2 { position: relative; z-index: 2; min-height: 100svh; padding: 84px var(--space-2) var(--space-2); display: flex; overflow-x: clip; }
#hero .op-card {
  position: relative; width: 74%; min-height: calc(100svh - 84px - var(--space-2)); padding: var(--space-1);
  display: grid; grid-template-rows: auto minmax(120px, 1fr) auto; gap: 24px; container-type: inline-size;
}
#hero .op-title2 { position: relative; z-index: 2; font-size: min(15cqw, calc(92cqw / (var(--len) * .5))); }
#hero .op-orb { position: absolute; z-index: 1; width: clamp(220px, 27vw, 400px); right: -9%; top: 27%; }
#hero .op-chip { position: relative; z-index: 2; grid-row: 2; align-self: center; justify-self: center; font-size: clamp(72px, 7vw, 104px); }
#hero .op-cols { position: relative; z-index: 2; grid-row: 3; display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px 28px; max-width: 660px; }
#hero .op-cols .m-text { color: var(--color-6); }
#hero .op-cols .m-link { grid-column: 1 / -1; justify-self: start; }
#hero .op-cols .op-close { grid-column: 1 / -1; }
#hero .op-cols .op-quote { grid-column: 1 / -1; padding-top: 18px; border-top: 1px solid var(--color-5); color: var(--color-2); }
@media (max-width: 767px) {
  #hero .op-s1 { padding-top: 76px; }
  #hero .op-photo { inset: 0 0 46% 0; }
  #hero .op-photo::after { background: linear-gradient(180deg, color-mix(in srgb, var(--color-3) 30%, transparent), color-mix(in srgb, var(--color-3) 64%, transparent) 42%, color-mix(in srgb, var(--color-3) 72%, transparent) 75%, var(--color-3)); }
  #hero .op-ring { width: 120cqw; margin: -60cqw 0 0 -70cqw; top: 46%; }
  #hero .op-ring__orb { width: 9cqw; margin: -4.5cqw 0 0 -4.5cqw; }
  #hero .op-title { top: 30%; left: 6%; font-size: calc(15.5cqw * var(--op-fit, 1)); }
  #hero .op-line { font-size: min(1em, calc(88cqw / (var(--len) * .52))); }
  #hero .op-line--2 { margin-left: 1.3em; }
  #hero .op-line--3 { margin-left: .6em; }
  #hero .op-meta { left: var(--space-1); width: auto; gap: 14px; }
  #hero .op-meta .op-more { display: none; }
  #hero .op-cap { top: var(--space-1); bottom: auto; right: var(--space-1); width: auto; }
  #hero .op-cap li { align-self: start; }
  #hero .op-s2 { padding-top: 76px; }
  #hero .op-card { width: 100%; min-height: calc(100svh - 76px - var(--space-2)); }
  #hero .op-title2 { font-size: min(19cqw, calc(92cqw / (var(--len) * .5))); }
  #hero .op-card { padding-bottom: 44px; }
  #hero .op-orb { width: 62vw; right: -22%; top: 19%; }
  #hero .op-chip { font-size: 64px; justify-self: start; }
  #hero .op-cols { grid-template-columns: 1fr; }
}
@media (prefers-reduced-motion: no-preference) {
  @keyframes op-frame-in { from { clip-path: inset(3% 2.5% 3% 2.5%); } to { clip-path: inset(0); } }
  @keyframes op-line-in { from { transform: translateX(-.45em); } to { transform: none; } }
  @keyframes op-orbit { to { transform: rotate(360deg); } }
  @keyframes op-pan { from { transform: scale(1.04) translateX(0); } to { transform: scale(1.12) translateX(-3%); } }
  #hero .op-frame { animation: op-frame-in 1s cubic-bezier(.2, .7, .1, 1) backwards; }
  #hero .op-line__in { animation: op-line-in 1s cubic-bezier(.2, .7, .1, 1) backwards; }
  #hero .op-line--2 .op-line__in { animation-delay: .08s; }
  #hero .op-line--3 .op-line__in { animation-delay: .16s; }
  #hero .op-ring { animation: op-orbit 26s linear infinite; }
  #hero .op-photo img { animation: op-pan 9s ease-in-out infinite alternate; }
  #hero .op-s1[data-paused] .op-ring, #hero .op-s1[data-paused] .op-photo img { animation-play-state: paused; }
}
}
</style>
<style data-module="section:culture">
@layer sections {
#culture { position: relative; overflow: hidden; }
#culture .mt-slide { width: min(100%, 1180px); margin-left: auto; display: grid; grid-template-columns: minmax(240px, 30%) 1fr; min-height: 620px; }
#culture .mt-side { position: relative; overflow: hidden; padding: var(--space-1); display: flex; flex-direction: column; justify-content: flex-end; background: linear-gradient(165deg, var(--color-8), var(--color-4)); }
#culture .mt-orb { display: none; }
#culture .mt-steps { position: relative; display: grid; gap: 22px; }
#culture .mt-steps li { display: grid; grid-template-columns: 30px 1fr; gap: 6px 10px; }
#culture .mt-num { grid-row: span 2; padding-top: 5px; color: var(--color-6); }
#culture .mt-steps .m-text { color: var(--color-6); font-size: 15px; }
#culture .mt-main { padding: calc(var(--space-1) + 12px) var(--space-1) var(--space-1) clamp(24px, 4vw, 64px); display: grid; grid-template-rows: auto auto; align-content: start; gap: 48px; }
#culture .mt-title { font-size: clamp(34px, 6.1vw, 92px); }
#culture .mt-row { display: block; white-space: nowrap; }
#culture .mt-row:nth-child(2) { padding-left: 1.3em; }
#culture .mt-row:nth-child(3) { padding-left: .55em; }
#culture .mt-gap { display: inline-flex; align-items: center; justify-content: center; vertical-align: -0.06em; width: 1.05em; margin: 0 0.08em; line-height: 1; }
#culture .mt-chip { width: 0.88em; height: 0.88em; aspect-ratio: 1; border-radius: 50%; object-fit: cover; display: block; vertical-align: middle; will-change: transform, opacity; }
#culture .mt-after { display: inline-block; will-change: transform; }
#culture .mt-foot { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px 40px; }
#culture .mt-foot .m-text-5 { max-width: 470px; }
#culture .mt-copy { display: grid; gap: 14px; max-width: 560px; }
#culture .mt-copy .m-text { color: var(--color-6); }
@media (max-width: 860px) {
  #culture .mt-slide { grid-template-columns: 1fr; min-height: 0; }
  #culture .mt-side { order: 2; padding-top: 140px; }
  #culture .mt-orb { width: 120px; left: auto; right: var(--space-1); top: var(--space-1); }
  #culture .mt-title { font-size: clamp(28px, 8.2vw, 56px); }
  #culture .mt-main { padding: 36px var(--space-1) var(--space-1); gap: 32px; }
  #culture .mt-foot { flex-direction: column; align-items: flex-start; }
}
}
</style>
<style data-module="section:capabilities">
@layer sections {
#capabilities .ds-slide { padding: var(--space-1); container-type: inline-size; }
#capabilities .ds-title .ds-break { flex-basis: 100%; height: 0; }
#capabilities .ds-title { display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 0 .3em; padding: 18px 0 clamp(28px, 4vw, 56px); font-size: calc(min(9.6cqw, calc(88cqw / (var(--len) * .34))) * .95); }
#capabilities .ds-grid {
  position: relative; display: grid; gap: clamp(10px, 1.3vw, 18px);
  grid-template-columns: repeat(6, 1fr); grid-auto-rows: clamp(110px, 11.5vw, 150px);
  grid-template-areas:
    "lift mark run run copy ride"
    "swim swim run run copy ride"
    "swim swim run run kit ride"
    "note note court court link .";
}
#capabilities .ds-tile { position: relative; overflow: hidden; background: var(--color-8); }
#capabilities .ds-tile img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.45) contrast(1.04); }
#capabilities .ds-tile .m-badge { position: absolute; left: 10px; bottom: 10px; }
#capabilities .ds-tile--lift { grid-area: lift; }
#capabilities .ds-tile--mark { grid-area: mark; display: grid; place-items: center; color: var(--color-6); }
#capabilities .ds-tile--mark svg { width: 22px; height: 22px; stroke: currentColor; stroke-width: 1.2; fill: none; }
#capabilities .ds-tile--run { grid-area: run; }
#capabilities .ds-tile--ride { grid-area: ride; }
#capabilities .ds-tile--swim { grid-area: swim; }
#capabilities .ds-tile--kit { grid-area: kit; }
#capabilities .ds-tile--court { grid-area: court; }
#capabilities .ds-tile--link { grid-area: link; display: grid; align-content: space-between; padding: 14px; background: color-mix(in srgb, var(--color-5) 35%, var(--color-8)); }
#capabilities .ds-tile--link svg { width: 52px; height: 52px; stroke: var(--color-2); stroke-width: 1; fill: none; }
#capabilities .ds-copy { grid-area: copy; display: grid; align-content: start; gap: 12px; padding-top: 4px; position: relative; z-index: 9; background: var(--color-1); }
#capabilities .ds-copy .m-text { font-size: 14px; color: var(--color-6); }
#capabilities .ds-note { grid-area: note; align-self: end; max-width: 380px; }
#capabilities .ds-pillars { display: grid; grid-template-columns: 1fr 1fr; gap: 40px clamp(24px, 4vw, 64px); padding-top: clamp(48px, 6vw, 88px); }
#capabilities .ds-pillar { display: grid; gap: 14px; align-content: start; }
#capabilities .ds-pillar > .m-text { color: var(--color-6); max-width: 520px; }
#capabilities .ds-list { display: grid; margin-top: 8px; border-top: 1px solid var(--color-5); }
#capabilities .ds-list li { display: grid; grid-template-columns: 34px 1fr; gap: 2px 10px; padding: 14px 0; border-bottom: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent); }
#capabilities .ds-list .m-text-4 { grid-row: span 2; padding-top: 3px; color: var(--color-6); }
#capabilities .ds-list h4 { margin: 0; font-weight: 500; }
#capabilities .ds-list p { font-size: 15px; color: var(--color-6); }
#capabilities .ds-pillar .ds-caveat { font-size: 14px; padding-top: 6px; }
@media (hover: hover) { #capabilities .ds-tile--link:hover { background: var(--color-5); } }
@media (max-width: 860px) {
  #capabilities .ds-title { flex-wrap: wrap; justify-content: flex-start; gap: 0 .3em; font-size: 11cqw; }
  #capabilities .ds-grid {
    grid-template-columns: 1fr 1fr; grid-auto-rows: 118px;
    grid-template-areas: "run run" "run run" "lift mark" "swim swim" "ride kit" "ride link" "court court" "copy copy" "note note";
  }
  #capabilities .ds-copy, #capabilities .ds-note { padding-top: 12px; }
  #capabilities .ds-grid > .ds-copy, #capabilities .ds-grid > .ds-note { grid-row: auto; }
  #capabilities .ds-pillars { grid-template-columns: 1fr; }
}
}
</style>
<style data-module="section:process">
@layer sections {
#council .lb-slide { width: min(100%, 1180px); margin-left: auto; padding: max(var(--space-1), 40px) var(--space-1); display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr); gap: 32px; align-items: center; }
#council .lb-text { display: grid; gap: 22px; align-content: start; justify-items: start; padding: 18px 0; }
#council .lb-text .m-text { color: var(--color-5); max-width: 420px; }
#council .lb-stage { position: relative; width: min(100%, 600px); margin-block: clamp(16px, 2.2vw, 28px); justify-self: center; aspect-ratio: 1; container-type: inline-size; }
#council .lb-lens { position: absolute; inset: 22cqw; overflow: hidden; clip-path: circle(50% at 50% 50%); }
#council .lb-lens img { width: 100%; height: 100%; object-fit: cover; object-position: 40% 50%; filter: saturate(.5); }
#council .lb-ring { position: absolute; inset: 8cqw; width: 84cqw; height: 84cqw; overflow: visible; }
#council .lb-ring circle { fill: none; stroke: color-mix(in srgb, var(--color-1) 35%, transparent); stroke-width: 1; vector-effect: non-scaling-stroke; stroke-dasharray: 1; stroke-dashoffset: 0; }
#council .lb-note {
  position: absolute; left: 50%; top: 50%; width: 30cqw; padding: 10px 12px; display: grid; gap: 4px;
  background: var(--color-3); transform-origin: 0 0;
  transform: rotate(var(--a)) translateX(42cqw) rotate(calc(var(--a) * -1)) translate(-50%, -50%);
}
#council .lb-note .m-text-6 { font-size: clamp(17px, 1.6vw, 22px); }
#council .lb-note .m-text-4 { color: var(--color-5); }
#council .lb-more { grid-column: 1 / -1; display: grid; grid-template-columns: 1fr 1fr; gap: 32px clamp(24px, 4vw, 64px); margin-top: 16px; padding-top: 32px; border-top: 1px solid color-mix(in srgb, var(--color-1) 25%, transparent); }
#council .lb-more > div { display: grid; gap: 16px; align-content: start; }
#council .lb-more .m-text { color: color-mix(in srgb, var(--color-1) 78%, transparent); }
#council .lb-list { display: grid; border-top: 1px solid color-mix(in srgb, var(--color-1) 25%, transparent); }
#council .lb-list--2 { grid-template-columns: 1fr 1fr; column-gap: 24px; }
#council .lb-list li { padding: 10px 0; border-bottom: 1px solid color-mix(in srgb, var(--color-1) 14%, transparent); }
#council .lb-list--2 li { color: var(--color-1); }
#council .lb-more .lb-close { grid-column: 1 / -1; max-width: 640px; color: var(--color-5); }
@media (max-width: 860px) {
  #council .lb-slide { grid-template-columns: 1fr; padding: var(--space-1); }
  #council .lb-stage { width: 100%; margin-block: 0; aspect-ratio: auto; display: grid; gap: 16px; }
  #council .lb-lens { position: relative; inset: auto; width: 76cqw; aspect-ratio: 1; margin: 12cqw auto; }
  #council .lb-ring { inset: 0 auto auto 4cqw; }
  #council .lb-notes { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  #council .lb-more, #council .lb-list--2 { grid-template-columns: 1fr; }
  #council .lb-note { position: static; width: auto; transform: none; padding: 12px 0 0; border-top: 1px solid color-mix(in srgb, var(--color-1) 30%, transparent); }
}
}
</style>
<style data-module="section:growth">
@layer sections {
#approach { padding-inline: 0; background: linear-gradient(170deg, #162640, #091529); color: var(--color-1); box-shadow: var(--shadow-1); }
#approach .wk-stage { max-width: 1200px; margin: 0 auto; padding: clamp(72px, 8vw, 128px) var(--space-2); display: grid; grid-template-columns: minmax(0, 1fr); gap: clamp(28px, 4vw, 52px); }
#approach .wk-head { display: grid; grid-template-columns: 1fr; gap: 20px; max-width: 760px; }
#approach .wk-head h2 { color: var(--color-1); }
#approach .wk-intro { display: grid; gap: 12px; max-width: 680px; }
#approach .wk-intro .m-text-5 { color: #dce4f0; }
#approach .wk-intro .m-text-6 { color: var(--color-5); }
#approach .story { display: grid; grid-template-columns: 1.05fr .95fr; gap: clamp(28px, 5vw, 72px); align-items: start; }
#approach .sticky { position: sticky; top: 96px; height: calc(100vh - 140px); max-height: 660px; }
#approach .sticky canvas { width: 100%; height: 100%; display: block; }
#approach .steps { min-width: 0; padding: 10vh 0 18vh; }
#approach .step { min-height: clamp(290px, 44vh, 420px); padding: 28px 0; display: flex; flex-direction: column; justify-content: center; opacity: .28; transition: opacity .5s; cursor: pointer; }
#approach .step.on { opacity: 1; }
#approach .step i { font: 500 13px/1 var(--font-1); letter-spacing: .14em; text-transform: uppercase; color: var(--color-5); font-style: normal; }
#approach .step h3 { font-size: clamp(32px, 3.6vw, 48px); line-height: 1.04; letter-spacing: -.04em; font-weight: 500; margin: 10px 0 14px; color: var(--color-1); }
#approach .tag { display: inline-block; border: 1px solid #E8B04A; color: #E8B04A; border-radius: 999px; padding: 3px 14px; font-size: 13px; font-weight: 500; margin-bottom: 18px; align-self: flex-start; }
#approach .step p { color: #B5C3D8; margin: 0; max-width: 30em; font-size: 17px; line-height: 1.55; }
@media (max-width: 980px) {
  #approach .story { grid-template-columns: 1fr; gap: 0; }
  #approach .sticky { top: 0; height: 276px; z-index: 3; background: #101e36; border-bottom: 1px solid rgba(255,255,255,.08); margin: 0 calc(var(--space-2) * -1); padding: 72px var(--space-2) 8px; }
  #approach .steps { padding: 12px 0 46vh; }
  #approach .step { min-height: 36vh; padding: 20px 0 36px; justify-content: flex-start; }
}
@media (prefers-reduced-motion: reduce) {
  #approach .step { opacity: 1; }
}
}
</style>
<style data-module="section:brief">
@layer sections {
/* Industries: six image-led cards */
#industries .mb-slide { width: min(100%, 1180px); margin-left: auto; padding: var(--space-1); overflow: hidden; }
#industries .mb-head { position: relative; display: grid; grid-template-columns: 1fr; gap: 16px 48px; align-items: start; padding: 18px 0 clamp(28px, 3.6vw, 48px); }
#industries .mb-head .m-text-5 { color: var(--color-6); max-width: 680px; }
#industries .mb-head .m-text-3 { font-size: clamp(36px, 4.6vw, 72px); }
#industries .in-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(16px, 1.8vw, 24px); }
#industries .in-card { position: relative; display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 6px 12px; align-content: start; padding-bottom: 12px; border-bottom: 1px solid color-mix(in srgb, var(--color-5) 35%, transparent); }
#industries .in-photo { grid-column: 1 / -1; aspect-ratio: 10 / 7; overflow: hidden; margin-bottom: 10px; background: var(--color-4); }
#industries .in-photo img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.55) contrast(1.04); transition: transform .8s cubic-bezier(.2, .7, .2, 1), filter .5s; }
#industries .in-num { padding-top: .3em; color: var(--color-7); }
#industries .in-card h3 { font-size: clamp(19px, 1.6vw, 23px); }
#industries .in-card .m-text { grid-column: 2; color: var(--color-6); }
#industries .in-scope { grid-column: 2; margin-top: 6px; padding-top: 8px; border-top: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent); font-size: 12px; letter-spacing: .04em; color: var(--color-7); }
#industries .in-foot { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px 28px; margin-top: clamp(28px, 3.6vw, 44px); padding-top: 20px; border-top: 1px solid color-mix(in srgb, var(--color-5) 45%, transparent); }
#industries .in-foot .m-text { color: var(--color-6); max-width: 620px; font-size: 15px; }
@media (hover: hover) { #industries .in-card:hover .in-photo img { transform: scale(1.04); filter: saturate(.85) contrast(1.04); } }
@media (max-width: 960px) { #industries .in-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 560px) { #industries .in-grid { grid-template-columns: 1fr; } }

/* What we build: two visual panels with expandable detail */
#capabilities .ds-pillar { gap: 12px; }
#capabilities .ds-panel { position: relative; aspect-ratio: 3 / 2; overflow: hidden; margin-bottom: 8px; background: var(--color-4); }
#capabilities .ds-panel img { width: 100%; height: 100%; object-fit: cover; filter: saturate(.5) contrast(1.04); }
#capabilities .ds-panel__num { position: absolute; left: 14px; top: 14px; padding: 6px 10px; background: var(--color-3); color: var(--color-5); }
#capabilities .ds-more { border-top: 1px solid var(--color-5); border-bottom: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent); }
#capabilities .ds-more summary { list-style: none; display: flex; justify-content: space-between; gap: 20px; padding: 14px 0; cursor: pointer; color: var(--color-2); letter-spacing: .01em; }
#capabilities .ds-more summary::-webkit-details-marker { display: none; }
#capabilities .ds-more summary::after { content: ""; flex: none; width: 13px; height: 13px; margin-top: .15em; background: linear-gradient(currentColor, currentColor) center / 100% 1px no-repeat, linear-gradient(currentColor, currentColor) center / 1px 100% no-repeat; transition: transform .3s; }
#capabilities .ds-more[open] summary::after { transform: rotate(45deg); }
#capabilities .ds-more .ds-list { margin-top: 0; }
#capabilities .ds-more .ds-list li:last-child { border-bottom: 0; }

/* How we build: capability-growth ladder (alternative starting points) */
#models .lad { position: relative; display: grid; grid-template-columns: 1fr; gap: clamp(16px, 2vw, 28px); align-items: end; }
#models .lad-steps { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; align-items: end; }
#models .lad-step { position: relative; display: flex; flex-direction: column; gap: 12px; padding: 20px 16px 18px; min-height: calc(230px + var(--lv) * 46px); background: var(--color-8); border-top: 3px solid var(--color-5); }
#models .lad-step::before { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: calc(var(--lv) * 9px); background: color-mix(in srgb, var(--color-5) 28%, transparent); }
#models .lad-step .m-text { font-size: 15px; color: var(--color-6); }
#models .lad-step .m-link { margin-top: auto; margin-bottom: calc(var(--lv) * 9px); align-self: flex-start; font-size: 14px; }
#models .lad-step h3 { font-size: clamp(19px, 1.5vw, 22px); }
#models .lad-tag { font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: var(--color-7); }
#models .lad-step--featured { background: var(--color-3); color: var(--color-1); }
#models .lad-step--featured .m-text, #models .lad-step--featured .lad-tag { color: var(--color-5); }
#models .lad-step--featured :focus-visible { outline-color: var(--color-1); }
#models .lad-alt { display: flex; flex-direction: column; gap: 12px; padding: 20px 16px 18px; min-height: 260px; border: 1px dashed color-mix(in srgb, var(--color-2) 40%, transparent); }
#models .lad-alt .m-text { font-size: 15px; color: var(--color-6); }
#models .lad-alt .m-link { margin-top: auto; align-self: flex-start; font-size: 14px; }
#models .fw { position: relative; display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 24px clamp(24px, 4vw, 64px); margin-top: clamp(40px, 5vw, 72px); padding-top: clamp(28px, 3vw, 40px); border-top: 1px solid var(--color-5); }
#models .fw-head { display: grid; gap: 14px; align-content: start; }
#models .fw-label { font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: var(--color-7); }
#models .fw-list { display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px; }
#models .fw-list li { display: grid; grid-template-columns: 30px 1fr; gap: 10px; padding: 12px 0; border-bottom: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent); }
#models .fw-list .m-text-4 { padding-top: 3px; color: var(--color-7); }
#models .fw-list .m-text { font-size: 15px; }
@media (max-width: 1100px) { #models .lad { grid-template-columns: 1fr; } #models .lad-alt { min-height: 0; } }
@media (max-width: 860px) {
  #models .lad-steps { grid-template-columns: 1fr; }
  #models .lad-step { min-height: 0; padding-left: calc(16px + var(--lv) * 10px); }
  #models .lad-step::before { top: 0; right: auto; height: auto; width: calc(var(--lv) * 10px); }
  #models .lad-step .m-link { margin-bottom: 0; }
  #models .fw, #models .fw-list { grid-template-columns: 1fr; }
}

/* Expert Council: Edish at the centre of the specialist network */
#council .lb-stage--net .lb-lens { background: color-mix(in srgb, var(--color-1) 7%, var(--color-3)); }
#council .lb-stage--net .lb-lens img { object-fit: contain; padding: 22%; filter: none; }
#council .lb-stage--net .lb-note { width: 23cqw; padding: 9px 10px; text-align: center; border: 1px solid color-mix(in srgb, var(--color-5) 45%, transparent); }
#council .lb-stage--net .lb-note .m-text-4 { color: var(--color-1); font-size: clamp(11px, 1vw, 13px); }
#council .lb-flow { display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px; border-top: 1px solid color-mix(in srgb, var(--color-1) 25%, transparent); }
#council .lb-flow li { display: grid; grid-template-columns: 28px 1fr; gap: 2px 8px; padding: 12px 0; border-bottom: 1px solid color-mix(in srgb, var(--color-1) 14%, transparent); }
#council .lb-flow .m-text-4 { grid-row: span 2; padding-top: 3px; color: var(--color-5); }
#council .lb-flow strong { color: var(--color-1); font-weight: 500; }
#council .lb-flow p { font-size: 14px; }
#council .lb-more > div > .m-text-5 { color: color-mix(in srgb, var(--color-1) 85%, transparent); }
@media (max-width: 860px) {
  #council .lb-stage--net .lb-note { width: auto; text-align: left; border: 0; border-top: 1px solid color-mix(in srgb, var(--color-1) 30%, transparent); }
  #council .lb-stage--net .lb-lens { width: 56cqw; margin: 8cqw auto; }
  #council .lb-stage--net .lb-ring { inset: 0 auto auto 14cqw; width: 72cqw; height: 72cqw; }
  #council .lb-flow { grid-template-columns: 1fr; }
}

/* Culture: symbol, short expression, practical behaviour */
#culture .mt-steps { gap: 18px; }
#culture .mt-steps li { grid-template-columns: 34px 1fr; gap: 2px 12px; }
#culture .mt-sym { grid-row: span 3; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: var(--color-3); color: var(--color-5); }
#culture .mt-sym svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.4; stroke-linejoin: round; stroke-linecap: round; }
#culture .mt-steps h3 { font-size: clamp(18px, 1.5vw, 21px); }
#culture .mt-steps .mt-say { color: var(--color-7); font-weight: 500; font-size: 15px; }
#culture .mt-steps .m-text:not(.mt-say) { font-size: 14px; }

/* India talent ecosystems map */
#india .ia-slide { width: min(100%, 1180px); padding: var(--space-1); display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 32px clamp(24px, 4vw, 64px); align-items: center; }
#india .ia-text { display: grid; gap: 22px; align-content: start; padding: 18px 0; }
#india .ia-text .m-text-3 { font-size: clamp(36px, 4.6vw, 72px); }
#india .ia-text .m-text-5 { color: color-mix(in srgb, var(--color-1) 80%, transparent); max-width: 460px; }
#india .ia-list { display: grid; border-top: 1px solid color-mix(in srgb, var(--color-1) 25%, transparent); }
#india .ia-list li { display: flex; gap: 12px; align-items: baseline; padding: 10px 0; border-bottom: 1px solid color-mix(in srgb, var(--color-1) 14%, transparent); }
#india .ia-list li::before { content: ""; flex: none; width: 6px; height: 6px; border-radius: 50%; background: var(--color-5); transform: translateY(-2px); }
#india .ia-fine { color: var(--color-5); max-width: 460px; }
#india .ia-map { position: relative; width: min(100%, 520px); justify-self: center; }
#india .ia-land { position: relative; display: block; width: 100%; height: auto; aspect-ratio: 558 / 620; }
#india .ia-pins { position: absolute; inset: 0 0 auto 0; aspect-ratio: 558 / 620; }
#india .ia-land path { fill: color-mix(in srgb, var(--color-1) 7%, transparent); stroke: color-mix(in srgb, var(--color-5) 70%, transparent); stroke-width: 1.2; stroke-linejoin: round; vector-effect: non-scaling-stroke; }
#india .ia-pins li { position: absolute; left: var(--x); top: var(--y); }
#india .ia-pin { position: relative; display: block; transform: translate(-7px, -50%); padding: 4px 8px 4px 20px; border: 0; background: transparent; color: color-mix(in srgb, var(--color-1) 80%, transparent); font: 500 13px/1.2 var(--font-1); white-space: nowrap; cursor: pointer; }
#india .ia-pin::before { content: ""; position: absolute; left: 2px; top: 50%; width: 10px; height: 10px; margin-top: -5px; border-radius: 50%; background: var(--color-5); box-shadow: 0 0 0 4px color-mix(in srgb, var(--color-5) 22%, transparent); transition: transform .3s, box-shadow .3s; }
#india .ia-pin--left { transform: translate(calc(-100% + 7px), -50%); padding: 4px 20px 4px 8px; }
#india .ia-pin--left::before { left: auto; right: 2px; }
#india .ia-pin[aria-pressed="true"] { color: var(--color-1); }
#india .ia-pin[aria-pressed="true"]::before { transform: scale(1.3); box-shadow: 0 0 0 8px color-mix(in srgb, var(--color-5) 30%, transparent); }
@media (hover: hover) { #india .ia-pin:hover { color: var(--color-1); } }
#india .ia-pin:focus-visible { outline-color: var(--color-1); }
#india .ia-read { position: relative; margin-top: 16px; width: 100%; display: grid; gap: 6px; padding: 14px 16px; background: color-mix(in srgb, var(--color-1) 8%, var(--color-3)); border-top: 2px solid var(--color-5); }
#india .ia-read__note { font-size: 14px; color: color-mix(in srgb, var(--color-1) 78%, transparent); }
#india .ia-read__note:empty { display: none; }
@media (max-width: 860px) {
  #india .ia-slide { grid-template-columns: 1fr; }
}
@media (max-width: 520px) {
  #india .ia-pin { font-size: 11.5px; padding: 3px 6px 3px 17px; }
  #india .ia-pin--left { padding: 3px 17px 3px 6px; }
}
}
</style>
<style data-module="section:visuals">
@layer sections {
#india .gi-india-shape { fill: color-mix(in srgb, var(--color-5) 38%, transparent); stroke: var(--color-5); stroke-width: .9; stroke-linejoin: round; filter: drop-shadow(0 0 6px color-mix(in srgb, var(--color-5) 70%, transparent)); }
/* Pillar 02: service areas as a tagged photo grid, matching Pillar 01 */
#capabilities .ds-grid2 { display: grid; gap: clamp(10px, 1.3vw, 18px); grid-template-columns: repeat(6, 1fr); grid-auto-rows: clamp(110px, 11.5vw, 150px); grid-template-areas: "fin fin leg leg hr hr" "fin fin risk risk hr hr" "biz biz risk risk link link"; }
#capabilities .g2-fin { grid-area: fin; } #capabilities .g2-leg { grid-area: leg; } #capabilities .g2-risk { grid-area: risk; } #capabilities .g2-hr { grid-area: hr; } #capabilities .g2-biz { grid-area: biz; } #capabilities .g2-link { grid-area: link; }
@media (max-width: 860px) { #capabilities .ds-grid2 { grid-template-columns: 1fr 1fr; grid-auto-rows: 118px; grid-template-areas: "fin fin" "fin fin" "leg hr" "risk risk" "biz link"; } }
/* Culture: the six principles in sandstone, ivory and champagne bronze */
#culture { --pr-ivory: #f8f2e8; --pr-sand: #ecdcc2; --pr-stone: #dcc49e; --pr-bronze: #9c7440; --pr-champ: #c9a66b; --pr-ink: #3a2b1c; }
#culture .pr-slide { width: min(100%, 1180px); margin-left: auto; padding: var(--space-1); display: grid; gap: clamp(32px, 4vw, 56px); background: linear-gradient(165deg, var(--pr-ivory), #f3e8d6 55%, var(--pr-sand)); color: var(--pr-ink); }
#culture .pr-head { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px clamp(24px, 4vw, 64px); align-items: end; padding-top: 18px; }
#culture .pr-head .mt-title { font-size: clamp(40px, 5.4vw, 84px); color: var(--pr-ink); text-wrap: balance; }
#culture .pr-intro { display: grid; gap: 14px; }
#culture .pr-intro .m-text { color: color-mix(in srgb, var(--pr-ink) 70%, transparent); }
#culture .pr-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(12px, 1.4vw, 18px); }
#culture .pr-card { position: relative; overflow: hidden; background: linear-gradient(180deg, #fcf8f1, var(--pr-sand)); border: 1px solid color-mix(in srgb, var(--pr-bronze) 30%, transparent); box-shadow: 0 24px 40px -32px color-mix(in srgb, var(--pr-bronze) 75%, transparent); transition: transform .45s cubic-bezier(.2, .7, .2, 1), box-shadow .45s; }
#culture .pr-toggle { all: unset; box-sizing: border-box; display: grid; grid-template-columns: minmax(0, 1fr); gap: 6px; width: 100%; min-width: 0; padding: 16px 18px 20px; cursor: pointer; }
#culture .pr-toggle:focus-visible { outline: 2px solid var(--pr-bronze); outline-offset: -4px; }
#culture .pr-art { display: grid; place-items: center; aspect-ratio: 16 / 10; margin-bottom: 10px; background: radial-gradient(70% 70% at 50% 45%, #fffaf2, color-mix(in srgb, var(--pr-stone) 45%, transparent)); border-bottom: 1px solid color-mix(in srgb, var(--pr-bronze) 25%, transparent); }
#culture .pr-art svg { width: 82%; height: auto; overflow: visible; }
#culture .pr-art svg :is(path, line, circle, ellipse) { fill: none; stroke: var(--pr-bronze); stroke-width: 1.3; stroke-linecap: round; stroke-linejoin: round; }
#culture .pr-art svg .f { fill: color-mix(in srgb, var(--pr-stone) 55%, transparent); }
#culture .pr-art svg .t { stroke-width: .8; stroke: color-mix(in srgb, var(--pr-bronze) 70%, transparent); }
#culture .pr-art svg .g { stroke-width: .9; }
#culture .pr-art svg .a { stroke: var(--pr-champ); fill: color-mix(in srgb, var(--pr-champ) 40%, transparent); }
#culture .pr-art svg .a2 { fill: color-mix(in srgb, var(--pr-champ) 55%, #fff); }
#culture .pr-art svg :is(.pr-sweep, .pr-pupils, .pr-hands, .pr-flame, .pr-wheel, .pr-lift) { transform-box: fill-box; transition: rotate 1.2s cubic-bezier(.2, .7, .2, 1), translate .8s cubic-bezier(.2, .7, .2, 1), scale .8s cubic-bezier(.2, .7, .2, 1); }
#culture .pr-sweep { transform-origin: 100% 100%; }
#culture .pr-hands, #culture .pr-wheel { transform-origin: center; }
#culture .pr-flame { transform-origin: 50% 100%; }
#culture .pr-top { display: flex; align-items: baseline; gap: 10px; }
#culture .pr-num { color: var(--pr-bronze); }
#culture .pr-name { color: var(--pr-ink); }
#culture .pr-plus { margin-left: auto; align-self: center; width: 13px; height: 13px; color: var(--pr-bronze); background: linear-gradient(currentColor, currentColor) center / 100% 1px no-repeat, linear-gradient(currentColor, currentColor) center / 1px 100% no-repeat; transition: transform .35s; }
#culture .pr-say { color: var(--pr-bronze); font-weight: 500; }
#culture .pr-more { position: absolute; inset: 0; display: flex; align-items: flex-end; background: linear-gradient(180deg, color-mix(in srgb, var(--pr-ivory) 94%, transparent), var(--pr-ivory)); translate: 0 101%; transition: translate .55s cubic-bezier(.2, .7, .2, 1); pointer-events: none; }
#culture .pr-more__in { width: 100%; padding: 20px 18px 22px; border-top: 2px solid var(--pr-champ); display: grid; gap: 14px; }
#culture .pr-more__name { color: var(--pr-ink); }
#culture .pr-more dl { display: grid; gap: 12px; margin: 0; }
#culture .pr-more dt { color: var(--pr-bronze); font-size: 11px; letter-spacing: .12em; text-transform: uppercase; }
#culture .pr-more dd { margin: 3px 0 0; color: var(--pr-ink); font-size: 15px; }
#culture .pr-card[data-open] .pr-more { translate: 0 0; }
#culture .pr-card[data-open] .pr-plus { transform: rotate(45deg); }
#culture .pr-foot { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: 32px clamp(24px, 4vw, 64px); padding-top: 28px; border-top: 1px solid color-mix(in srgb, var(--pr-bronze) 35%, transparent); }
#culture .pr-message { font-size: clamp(20px, 1.8vw, 26px); line-height: 1.3; color: color-mix(in srgb, var(--pr-ink) 80%, transparent); }
#culture .pr-message span { display: block; }
#culture .pr-message b { font-weight: 500; color: var(--pr-bronze); }
#culture .pr-close { display: grid; gap: 22px; justify-items: start; align-content: end; }
#culture .pr-close .m-text-6 { color: var(--pr-ink); }
#culture .pr-close .m-btn { background: var(--pr-ink); color: var(--pr-ivory); }
@media (hover: hover) and (min-width: 861px) {
  #culture .pr-card:hover { transform: translateY(-6px); box-shadow: 0 30px 50px -30px color-mix(in srgb, var(--pr-bronze) 85%, transparent), 0 0 0 1px color-mix(in srgb, var(--pr-champ) 60%, transparent); }
  #culture .pr-card:hover .pr-more { translate: 0 0; }
  #culture .pr-card:hover .pr-plus { transform: rotate(45deg); }
}
@media (prefers-reduced-motion: no-preference) {
  #culture .pr-card:hover .pr-sweep, #culture .pr-card[data-open] .pr-sweep { rotate: 26deg; }
  #culture .pr-card:hover .pr-pupils, #culture .pr-card[data-open] .pr-pupils { translate: 3px -1px; }
  #culture .pr-card:hover .pr-hands, #culture .pr-card[data-open] .pr-hands { scale: .94; }
  #culture .pr-card:hover .pr-wheel, #culture .pr-card[data-open] .pr-wheel { animation: pr-turn 14s linear infinite; }
  #culture .pr-card:hover .pr-lift, #culture .pr-card[data-open] .pr-lift { translate: -5px -7px; rotate: -6deg; }
  #culture .pr-flame { animation: pr-flicker 2.6s ease-in-out infinite; }
  #culture .pr-grid[data-armed] .pr-card { opacity: 0; translate: 0 28px; }
  #culture .pr-grid[data-armed].is-in .pr-card { animation: pr-in .8s cubic-bezier(.2, .7, .2, 1) calc(var(--pi) * .1s) both; }
  #culture .pr-grid[data-armed] .pr-art svg :is(path, line, circle, ellipse) { stroke-dasharray: 1; stroke-dashoffset: 1; fill-opacity: 0; }
  #culture .pr-grid[data-armed].is-in .pr-art svg :is(path, line, circle, ellipse) { animation: pr-draw 1.8s cubic-bezier(.6, 0, .2, 1) calc(.25s + var(--pi) * .1s) forwards, pr-fill .9s ease calc(1.3s + var(--pi) * .1s) forwards; }
  @keyframes pr-in { to { opacity: 1; translate: 0 0; } }
  @keyframes pr-draw { to { stroke-dashoffset: 0; } }
  @keyframes pr-fill { to { fill-opacity: 1; } }
  @keyframes pr-turn { to { rotate: 360deg; } }
  @keyframes pr-flicker { 0%, 100% { scale: 1 1; } 40% { scale: .94 1.06; } 70% { scale: 1.04 .97; } }
}
@media (max-width: 1100px) and (min-width: 861px) { #culture .pr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 860px) {
  #culture .pr-head, #culture .pr-foot { grid-template-columns: 1fr; }
  #culture .pr-grid { grid-template-columns: 1fr; }
  #culture .pr-art { aspect-ratio: 16 / 9; }
  #culture .pr-more { position: static; translate: none; display: grid; grid-template-rows: 0fr; align-items: stretch; background: none; pointer-events: auto; transition: grid-template-rows .45s cubic-bezier(.2, .7, .2, 1); }
  #culture .pr-more__in { overflow: hidden; min-height: 0; padding: 0 18px; border-top: 0; }
  #culture .pr-more__name { display: none; }
  #culture .pr-card[data-open] .pr-more { grid-template-rows: 1fr; }
  #culture .pr-card[data-open] .pr-more__in { padding-bottom: 20px; }
}
/* Reveal animations for image sections that were static */
[data-reveal] { clip-path: inset(100% 0 0 0); }
[data-reveal] img { scale: 1.16; }
[data-reveal].is-in { animation: rv-wipe 1.05s cubic-bezier(.7, 0, .2, 1) calc(var(--ri, 0) * .12s) both; }
[data-reveal].is-in img { animation: rv-zoom 1.7s cubic-bezier(.2, .7, .2, 1) calc(var(--ri, 0) * .12s) both; }
@keyframes rv-wipe { from { clip-path: inset(100% 0 0 0); } to { clip-path: inset(0 0 0 0); } }
@keyframes rv-zoom { from { scale: 1.16; } to { scale: 1; } }
#india .ia-map[data-reveal-map] .ia-land path { stroke-dasharray: 1; stroke-dashoffset: 1; fill-opacity: 0; }
#india .ia-map[data-reveal-map] .ia-pins li { opacity: 0; scale: .4; }
#india .ia-map[data-reveal-map] .ia-read { opacity: 0; translate: 0 12px; }
#india .ia-map[data-reveal-map].is-in .ia-land path { animation: rv-draw 2.4s cubic-bezier(.6, 0, .2, 1) forwards, rv-fill .9s ease 1.8s forwards; }
#india .ia-map[data-reveal-map].is-in .ia-pins li { animation: rv-pop .5s cubic-bezier(.3, 1.6, .5, 1) calc(1.4s + var(--ri, 0) * .12s) forwards; }
#india .ia-map[data-reveal-map].is-in .ia-read { animation: rv-rise .6s ease 2.3s forwards; }
@keyframes rv-draw { to { stroke-dashoffset: 0; } }
@keyframes rv-fill { to { fill-opacity: 1; } }
@keyframes rv-pop { to { opacity: 1; scale: 1; } }
@keyframes rv-rise { to { opacity: 1; translate: 0 0; } }
#culture .mt-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; }
#culture .mt-head .mt-row { padding-left: 0; }
#culture .mt-orbs { position: relative; flex: none; font-size: clamp(34px, 6.1vw, 92px); width: 1.9em; height: 2.3em; margin-right: .2em; }
#culture .mt-orbs img { position: absolute; left: calc(var(--k) * .48em); top: calc(var(--k) * .68em); width: .98em; height: .98em; box-shadow: 0 0 0 4px var(--color-1), 0 14px 26px -14px color-mix(in srgb, var(--color-3) 60%, transparent); }
@media (prefers-reduced-motion: no-preference) {
  @supports (animation-timeline: view()) {
    #culture .mt-orbs img { animation: culture-orb-in linear both; animation-timeline: view(); animation-range: entry calc(10% + var(--k) * 12%) cover calc(32% + var(--k) * 8%); }
    @keyframes culture-orb-in { from { translate: 0 -40px; rotate: -120deg; scale: .5; opacity: 0; } to { translate: 0 0; rotate: 0deg; scale: 1; opacity: 1; } }
  }
}
@media (max-width: 860px) { #culture .mt-orbs { font-size: clamp(42px, 12vw, 64px); } }
#council .lb-toggle { grid-column: 1 / -1; justify-self: start; gap: 10px; }
#council .lb-toggle svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; transition: transform .35s; }
#council .lb-toggle[aria-expanded="true"] svg { transform: rotate(180deg); }
#council .lb-more[hidden] { display: none; }
#council .lb-more { overflow: hidden; }
/* One navy/gold photographic grade across the page */
#industries .in-photo { position: relative; isolation: isolate; }
:is(#industries .in-photo, #capabilities .ds-tile:not(.ds-tile--mark):not(.ds-tile--link), #capabilities .ds-panel)::after {
  content: ""; position: absolute; inset: 0; z-index: 1; pointer-events: none;
  background: linear-gradient(165deg, color-mix(in srgb, var(--color-5) 26%, transparent), transparent 42%, color-mix(in srgb, var(--color-3) 62%, transparent));
  mix-blend-mode: multiply; transition: opacity .5s;
}
:is(#industries .in-photo, #capabilities .ds-tile, #capabilities .ds-panel) img { filter: grayscale(.25) sepia(.22) saturate(.85) contrast(1.06); }
#hero .op-photo img { filter: grayscale(.3) sepia(.2) saturate(.75) contrast(1.08) brightness(.88); }
#capabilities .ds-tile .m-badge, #capabilities .ds-panel__num { z-index: 2; }
@media (hover: hover) { #industries .in-card:hover .in-photo::after { opacity: .55; } #industries .in-card:hover .in-photo img { filter: grayscale(0) sepia(.12) saturate(1) contrast(1.06); } }

/* Capability growth: a glowing path rising across the ladder */
#models .lad-path { position: absolute; left: 0; top: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; z-index: 2; }
#models .lad-path__line, #models .lad-path__head { fill: none; stroke: var(--color-5); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; filter: drop-shadow(0 0 5px color-mix(in srgb, var(--color-5) 80%, transparent)); }
#models .lad-path__pulse { fill: none; stroke: var(--color-1); stroke-width: 3.5; stroke-linecap: round; stroke-dasharray: .045 .955; stroke-dashoffset: 1.05; opacity: 0; filter: drop-shadow(0 0 3px var(--color-1)) drop-shadow(0 0 8px var(--color-5)); }
#models .lad-path__dots circle { fill: var(--color-1); stroke: var(--color-5); stroke-width: 2.5; filter: drop-shadow(0 0 7px var(--color-5)); transform-box: fill-box; transform-origin: center; }
#models .lad-step { transition: transform .45s cubic-bezier(.2, .7, .2, 1), box-shadow .45s; }
#models .lad-step::before { transition: background .45s; }
@media (hover: hover) {
  #models .lad-step:hover { transform: translateY(-8px); box-shadow: 0 26px 44px -26px color-mix(in srgb, var(--color-3) 55%, transparent), 0 0 0 1px color-mix(in srgb, var(--color-5) 55%, transparent); }
  #models .lad-step:hover::before { background: color-mix(in srgb, var(--color-5) 55%, transparent); }
}
#models .lad[data-armed] .lad-step { clip-path: inset(100% 0 0 0); translate: 0 32px; }
#models .lad[data-armed].is-in .lad-step { animation: lad-rise .9s cubic-bezier(.2, .8, .2, 1) calc(var(--si, 0) * .14s) both; }
#models .lad[data-armed] .lad-path__line { stroke-dasharray: 1; stroke-dashoffset: 1; }
#models .lad[data-armed].is-in .lad-path__line { animation: lad-draw 1.7s cubic-bezier(.6, 0, .2, 1) .55s forwards; }
#models .lad[data-armed] .lad-path__head { opacity: 0; }
#models .lad[data-armed].is-in .lad-path__head { animation: lad-fade .4s ease 2.1s forwards; }
#models .lad[data-armed] .lad-path__dots circle { transform: scale(0); }
#models .lad[data-armed].is-in .lad-path__dots circle { animation: lad-pop .55s cubic-bezier(.3, 1.6, .5, 1) calc(.7s + var(--si, 0) * .27s) forwards, lad-glow 2.8s ease-in-out calc(2.6s + var(--si, 0) * .3s) infinite; }
#models .lad[data-armed].is-in .lad-path__pulse { animation: lad-travel 3.4s linear 2.4s infinite; }
@keyframes lad-rise { from { clip-path: inset(100% 0 0 0); translate: 0 32px; } to { clip-path: inset(-80px -80px -80px -80px); translate: 0 0; } }
@keyframes lad-draw { to { stroke-dashoffset: 0; } }
@keyframes lad-fade { to { opacity: 1; } }
@keyframes lad-pop { to { transform: scale(1); } }
@keyframes lad-glow { 0%, 100% { filter: drop-shadow(0 0 5px var(--color-5)); } 50% { filter: drop-shadow(0 0 14px var(--color-5)); } }
@keyframes lad-travel { 0% { stroke-dashoffset: 1.05; opacity: 0; } 8% { opacity: 1; } 88% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 0; } }
@media (max-width: 1100px) { #models .lad-path { display: none; } }

/* Expert ecosystem: people connected to Edish at the centre */
#council .lb-spokes { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; }
#council .lb-spokes line { stroke: var(--color-5); stroke-width: 1.4; vector-effect: non-scaling-stroke; opacity: .75; filter: drop-shadow(0 0 4px var(--color-5)); }
#council .lb-stage--net .lb-note { display: grid; justify-items: center; gap: 7px; padding: 8px 8px 10px; }
#council .lb-icon { display: grid; place-items: center; width: 10cqw; height: 10cqw; border-radius: 50%; background: color-mix(in srgb, var(--color-1) 6%, var(--color-3)); border: 1.5px solid var(--color-5); box-shadow: 0 0 0 4px color-mix(in srgb, var(--color-5) 16%, transparent), 0 0 24px color-mix(in srgb, var(--color-5) 40%, transparent); color: var(--color-5); transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s; }
#council .lb-icon svg { width: 54%; height: 54%; fill: none; stroke: currentColor; stroke-width: 1.4; stroke-linecap: round; stroke-linejoin: round; }
@media (hover: hover) { #council .lb-note:hover .lb-icon { transform: scale(1.08); box-shadow: 0 0 0 6px color-mix(in srgb, var(--color-5) 22%, transparent), 0 0 34px color-mix(in srgb, var(--color-5) 60%, transparent); } }
@media (max-width: 860px) {
  #council .lb-spokes { display: none; }
  #council .lb-stage--net .lb-note { grid-template-columns: 44px 1fr; justify-items: start; align-items: center; gap: 10px; padding-top: 12px; }
  #council .lb-icon { width: 44px; height: 44px; }
}

/* Global-to-India: demand from around the world arriving in India */
#india .gi-band { grid-column: 1 / -1; padding-bottom: clamp(16px, 2vw, 28px); border-bottom: 1px solid color-mix(in srgb, var(--color-1) 14%, transparent); }
#india .gi-svg { display: block; width: 100%; height: auto; overflow: visible; }
#india .gi-land { fill: none; stroke: color-mix(in srgb, var(--color-1) 28%, transparent); stroke-width: 3.4; stroke-linecap: round; }
#india .gi-india { fill: none; stroke: var(--color-5); stroke-width: 3.8; stroke-linecap: round; filter: drop-shadow(0 0 4px var(--color-5)); }
#india .gi-arcs path { fill: none; stroke: var(--color-5); stroke-width: 1.6; stroke-linecap: round; filter: drop-shadow(0 0 4px var(--color-5)); stroke-dasharray: 1; stroke-dashoffset: 0; }
#india .gi-nodes circle { fill: var(--color-1); filter: drop-shadow(0 0 4px var(--color-1)); }
#india .gi-hub { fill: var(--color-5); filter: drop-shadow(0 0 8px var(--color-5)); }
#india .gi-hub-ring { fill: none; stroke: var(--color-5); stroke-width: 1.5; transform-box: fill-box; transform-origin: center; }
#india .gi-band[data-armed] .gi-arcs path { stroke-dashoffset: 1; }
#india .gi-band[data-armed].is-in .gi-arcs path { animation: gi-draw 2.2s var(--d) cubic-bezier(.6, 0, .2, 1) forwards; }
#india .gi-band[data-armed].is-in .gi-hub-ring { animation: gi-pulse 2.6s ease-out infinite; }
@keyframes gi-draw { to { stroke-dashoffset: 0; } }
@keyframes gi-pulse { 0% { transform: scale(.4); opacity: 1; } 100% { transform: scale(2.2); opacity: 0; } }
/* Shared section eyebrow kicker */
.m-kicker { display: inline-flex; align-items: center; gap: 9px; margin-bottom: 12px; color: var(--color-7); font-size: 12px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
.m-kicker::before { content: ""; flex: none; width: 6px; height: 6px; rotate: 45deg; background: var(--color-5); }

/* What we build: Offerings collage belongs strictly to Pillar 01 & Pillar 02 */
#capabilities .ds-intro { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 40px; max-width: 920px; padding-bottom: clamp(36px, 4.5vw, 64px); align-items: start; }
#capabilities .ds-intro .m-text { color: var(--color-6); }
#capabilities .ds-intro__foot { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; gap: 10px 18px; padding-top: 6px; }
#capabilities .ds-intro__foot span { font-size: 14px; color: var(--color-6); }
#capabilities .ds-pillars { grid-template-columns: 1fr; gap: clamp(56px, 7vw, 96px); padding-top: 0; }
#capabilities .ds-phead { display: grid; grid-template-columns: auto 1fr; gap: 6px 22px; align-items: end; padding-top: 20px; border-top: 3px solid var(--color-5); margin-bottom: clamp(20px, 2.4vw, 32px); }
#capabilities .ds-pnum { grid-row: span 2; font-size: clamp(56px, 7vw, 104px); line-height: .78; font-weight: 500; letter-spacing: -.06em; color: var(--color-5); }
#capabilities .ds-phead h3 { font-size: clamp(28px, 3.2vw, 46px); line-height: 1; letter-spacing: -.045em; }
#capabilities .ds-phead .m-text { color: var(--color-6); max-width: 640px; }
#capabilities .ds-grid { grid-template-areas: "run run lift mark court court" "run run swim swim court court" "run run swim swim kit kit" "note note note link kit kit"; }
#capabilities .ds-pillar .ds-more { margin-top: 20px; }
#capabilities .ds-duo { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(10px, 1.3vw, 18px); }
#capabilities .ds-duo .ds-panel { margin: 0; }
#capabilities .ds-duo .m-badge { position: absolute; left: 10px; bottom: 10px; z-index: 2; }
@media (max-width: 860px) {
  #capabilities .ds-intro, #capabilities .ds-duo { grid-template-columns: 1fr; }
  #capabilities .ds-pnum { align-self: start; font-size: 56px; }
  #capabilities .ds-grid { grid-template-areas: "run run" "run run" "lift mark" "swim swim" "kit link" "court court" "note note"; }
}
/* Philosophy orb: copperplate engraving of the Samrat Yantra, Jantar Mantar */
#hero .op-yantra { position: absolute; inset: 0; width: 100%; height: 100%; }
#hero .op-yantra path, #hero .op-yantra circle { fill: none; stroke-linecap: round; stroke-linejoin: round; }
#hero .op-yantra__line { stroke: color-mix(in srgb, var(--color-3) 62%, transparent); stroke-width: .55; }
#hero .op-yantra__fine { stroke: color-mix(in srgb, var(--color-3) 48%, transparent); stroke-width: .35; }
#hero .op-yantra__hatch { stroke: color-mix(in srgb, var(--color-3) 26%, transparent); stroke-width: .28; }
#hero .op-yantra__shadow { stroke: color-mix(in srgb, var(--color-3) 70%, transparent); stroke-width: .8; }
#hero .op-trio { position: relative; display: flex; align-items: center; gap: .28em; font-size: clamp(56px, 5vw, 72px); }
#hero .op-trio::before { content: ""; position: absolute; left: .5em; right: .5em; top: 50%; height: 1px; background: color-mix(in srgb, var(--color-5) 70%, transparent); }
#hero .op-trio__ico { position: relative; display: grid; place-items: center; width: 1em; height: 1em; border-radius: 50%; background: var(--color-3); color: var(--color-5); border: 1.5px solid var(--color-5); box-shadow: 0 0 0 4px color-mix(in srgb, var(--color-5) 16%, transparent), 0 0 22px color-mix(in srgb, var(--color-5) 35%, transparent); }
#hero .op-trio__ico svg { width: 50%; height: 50%; fill: none; stroke: currentColor; stroke-width: 1.4; stroke-linecap: round; stroke-linejoin: round; }
@media (max-width: 860px) { #hero .op-trio { font-size: 52px; } }
@media (max-width: 860px) { #hero .op-yantra { transform: scaleX(-1); } }
/* Scroll-linked image reveals: an inset rounded window widens to the full frame, the photo settles and warms into the grade */
[data-scroll-img] { clip-path: inset(calc((1 - var(--p, 1)) * 14%) calc((1 - var(--p, 1)) * 10%) round calc((1 - var(--p, 1)) * 36px)); }
:is(#industries, #capabilities) [data-scroll-img] img { translate: 0 calc(var(--par, 0) * 4%); scale: calc(1.28 - var(--p, 1) * .28); filter: grayscale(calc(.25 + (1 - var(--p, 1)) * .75)) sepia(.22) saturate(.85) contrast(1.06) brightness(calc(.82 + var(--p, 1) * .18)); }
:is(#industries, #capabilities) [data-scroll-img]::after { opacity: calc(1.5 - var(--p, 1) * .5); }
/* Engineering & technology: themed image tags */
#capabilities :is(.ds-tile, .ds-duo .ds-panel) .m-badge { display: inline-flex; align-items: center; gap: 8px; padding: 7px 12px 7px 10px; border-radius: 2px; background: color-mix(in srgb, var(--color-3) 86%, transparent); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); border: 1px solid color-mix(in srgb, var(--color-5) 55%, transparent); color: var(--color-1); font-size: 11px; font-weight: 500; letter-spacing: .1em; line-height: 1; text-transform: uppercase; box-shadow: 0 10px 20px -12px var(--color-3); }
#capabilities :is(.ds-tile, .ds-duo .ds-panel) .m-badge::before { content: ""; flex: none; width: 6px; height: 6px; rotate: 45deg; background: var(--color-5); box-shadow: 0 0 6px var(--color-5); }
/* Philosophy card: keep the text columns clear of the orb at every desktop width */
@media (min-width: 861px) {
  #hero .op-card { --ow: clamp(220px, 27vw, 400px); }
  #hero .op-orb { width: var(--ow); }
  #hero .op-cols { max-width: min(660px, calc(109cqw + var(--space-1) - var(--ow) - 48px)); }
}
@media (min-width: 861px) and (max-width: 1280px) { #hero .op-card { --ow: clamp(200px, 21vw, 280px); } }
@media (max-width: 860px) {
  #capabilities :is(.ds-tile, .ds-duo .ds-panel) .m-badge { left: 8px; bottom: 8px; max-width: calc(100% - 16px); padding: 6px 8px; gap: 6px; font-size: 9.5px; letter-spacing: .06em; line-height: 1.25; }
  #capabilities :is(.ds-tile, .ds-duo .ds-panel) .m-badge::before { width: 5px; height: 5px; }
}
/* Council details: six steps lead as a precise card grid; the network note follows */
#council .lb-more { grid-template-columns: 1fr; gap: clamp(24px, 3vw, 36px); }
#council .lb-more > div:first-child { gap: 22px; }
#council .lb-more > div:first-child > h3 { font-size: clamp(26px, 2.6vw, 36px); letter-spacing: -0.035em; }
#council .lb-flow { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; border-top: 0; }
#council .lb-flow li { display: grid; grid-template-columns: 1fr; grid-template-rows: auto auto 1fr; align-content: start; gap: 8px; padding: 20px 22px 22px; border: 0; border-top: 2px solid var(--color-5); background: color-mix(in srgb, var(--color-1) 4%, transparent); }
#council .lb-flow .m-text-4 { grid-row: auto; padding: 0; font-size: 22px; font-weight: 500; letter-spacing: -0.02em; line-height: 1; color: var(--color-5); }
#council .lb-flow strong { font-size: 18px; }
#council .lb-flow p { margin: 0; font-size: 14.5px; line-height: 1.5; }
#council .lb-more > div:nth-child(2) { max-width: 860px; padding-top: clamp(22px, 2.6vw, 30px); border-top: 1px solid color-mix(in srgb, var(--color-1) 18%, transparent); }
@media (max-width: 1024px) { #council .lb-flow { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { #council .lb-flow { grid-template-columns: 1fr; } }
/* Philosophy: authentic Konark Sun Temple wheel and the Edish philosophy copy */
@media (min-width: 861px) {
  #hero .op-card { --ow: clamp(250px, 30vw, 440px); }
  #hero .op-lede { max-width: min(660px, calc(109cqw + var(--space-1) - var(--ow) - 48px)); }
}
@media (min-width: 861px) and (max-width: 1280px) { #hero .op-card { --ow: clamp(220px, 24vw, 300px); } }
#hero .op-orb { display: block; aspect-ratio: 1; background: transparent; border-radius: 0; box-shadow: none; }
#hero .op-orb::before { content: ""; position: absolute; inset: -6%; z-index: 0; border-radius: 50%; background: radial-gradient(circle, rgba(232, 178, 72, .38) 0%, rgba(232, 178, 72, .14) 52%, transparent 72%); pointer-events: none; }
#hero .op-orb img { position: relative; z-index: 1; display: block; width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 28px 36px rgba(38, 22, 6, .42)); }
@media (prefers-reduced-motion: no-preference) {
  #hero .op-orb::before { animation: wh-glow 5s ease-in-out infinite; }
  #hero .op-orb img { animation: wh-turn 120s linear infinite; }
  @keyframes wh-glow { 0%, 100% { opacity: .82; transform: scale(.98); } 50% { opacity: 1; transform: scale(1.03); } }
  @keyframes wh-turn { to { rotate: 360deg; } }
}
#hero .op-lede { position: relative; z-index: 2; grid-row: 2; align-self: center; color: var(--color-2); max-width: 660px; }
#hero .op-cols { align-items: start; }
#hero .op-force { position: relative; z-index: 1; display: grid; gap: 6px; align-content: start; }
#hero .op-ico { display: grid; place-items: center; width: 52px; height: 52px; margin-bottom: 8px; border-radius: 50%; background: #241b12; color: #e3ad4a; border: 1.5px solid #c99a3e; box-shadow: 0 0 0 5px color-mix(in srgb, #c99a3e 16%, transparent), 0 12px 22px -12px #241b12; }
#hero .op-ico svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
#hero .op-cols { position: relative; }
#hero .op-cols::before { content: ""; position: absolute; top: 26px; left: 26px; width: calc((100% - 56px) / 3 * 2 + 56px); height: 1px; background: linear-gradient(90deg, #c99a3e, color-mix(in srgb, #c99a3e 50%, transparent), #c99a3e); }
#hero .op-name { color: var(--color-2); }
#hero .op-def { color: var(--color-2); font-weight: 500; font-size: 15px; }
#hero .op-more { color: var(--color-6); font-size: 14px; line-height: 1.5; }
#hero .op-cols .op-spokes { grid-column: 1 / -1; color: var(--color-6); padding-top: 4px; }
#hero .op-cols .op-close { color: var(--color-6); }
@media (max-width: 860px) { #hero .op-card { width: 100%; min-width: 0; grid-template-rows: auto; min-height: 0; overflow-x: clip; } #hero .op-lede { grid-row: auto; order: 2; } #hero .op-orb { position: relative; inset: auto; width: min(280px, 72vw); justify-self: center; margin: 4px 0; order: 3; } #hero .op-cols { grid-row: auto; order: 4; } #hero .op-cols::before { display: none; } }
/* Clear, clickable expand controls */
.x-plus { display: inline-flex; align-items: center; gap: 8px; flex: none; padding: 4px 4px 4px 12px; border: 1px solid color-mix(in srgb, var(--x-c, #c99a3e) 65%, transparent); border-radius: 999px; color: var(--x-ink, var(--color-2)); font: 600 10.5px/1 var(--font-1); letter-spacing: .14em; text-transform: uppercase; white-space: nowrap; transition: background-color .3s, color .3s, border-color .3s; }
.x-plus i { position: relative; flex: none; width: 24px; height: 24px; border-radius: 50%; background: var(--x-c, #c99a3e); transition: transform .35s cubic-bezier(.2, .7, .2, 1); }
.x-plus i::before, .x-plus i::after { content: ""; position: absolute; left: 50%; top: 50%; width: 10px; height: 1.6px; margin: -.8px 0 0 -5px; border-radius: 1px; background: #fff; }
.x-plus i::after { rotate: 90deg; }
:is(summary, .pr-toggle):hover .x-plus { background-color: var(--x-c, #c99a3e); color: #fff; }
:is(summary, .pr-toggle):hover .x-plus i { background: var(--x-ink, var(--color-2)); }
details[open] > summary .x-plus i, .pr-card[data-open] .x-plus i { transform: rotate(45deg); }
@media (prefers-reduced-motion: no-preference) {
  .x-plus i { animation: x-breathe 2.8s ease-in-out infinite; }
  details[open] > summary .x-plus i, .pr-card[data-open] .x-plus i { animation: none; }
  @keyframes x-breathe { 0%, 100% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--x-c, #c99a3e) 50%, transparent); } 55% { box-shadow: 0 0 0 7px color-mix(in srgb, var(--x-c, #c99a3e) 0%, transparent); } }
}
#capabilities .ds-more summary { align-items: center; }
#capabilities .ds-more summary::after { display: none; }
#capabilities .ds-more__label { min-width: 0; }
#culture .x-plus { --x-c: #9c7440; --x-ink: #3a2b1c; }
#culture .pr-plus.x-plus { width: auto; height: auto; background: transparent; padding: 3px 3px 3px 10px; font-size: 10px; }
#culture .pr-card .pr-plus.x-plus { transform: none; }
#culture .pr-card:hover .pr-plus.x-plus, #culture .pr-card[data-open] .pr-plus.x-plus { background-color: var(--x-c); color: #fff; }
#culture .pr-plus.x-plus i { width: 22px; height: 22px; }
#faq .fq-item summary { align-items: center; }
#faq .fq-item summary::after { width: 30px; height: 30px; margin-top: 0; border: 1px solid #c99a3e; border-radius: 50%; color: #9a6f1e; background: linear-gradient(currentColor, currentColor) center / 11px 1.5px no-repeat, linear-gradient(currentColor, currentColor) center / 1.5px 11px no-repeat; transition: transform .3s, background-color .3s, color .3s; }
#faq .fq-item summary:hover::after { background-color: #c99a3e; color: #fff; }
@media (max-width: 560px) { .x-plus > span { display: none; } .x-plus { padding: 3px; } }
}
</style>
<style data-module="section:models">
@layer sections {
:is(#models, #industries) .mb-slide { width: min(100%, 1180px); margin-left: auto; padding: var(--space-1); overflow: hidden; }
:is(#models, #industries) .mb-ring { position: absolute; width: min(560px, 80vw); left: -14%; bottom: -30%; pointer-events: none; }
:is(#models, #industries) .mb-ring circle { fill: none; stroke: var(--color-5); stroke-width: 1; vector-effect: non-scaling-stroke; stroke-dasharray: 1; stroke-dashoffset: 0; }
:is(#models, #industries) .mb-head { position: relative; display: grid; grid-template-columns: 1fr; gap: 20px 48px; align-items: start; padding: 18px 0 clamp(32px, 4vw, 56px); }
:is(#models, #industries) .mb-head .m-text-5 { color: var(--color-6); max-width: 680px; }
:is(#models, #industries) .mb-plans { position: relative; display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid var(--color-5); }
:is(#models, #industries) .mb-plan { display: flex; flex-direction: column; gap: 18px; padding: 24px; background: var(--color-1); }
:is(#models, #industries) .mb-plan + .mb-plan { border-left: 1px solid var(--color-5); }
:is(#models, #industries) .mb-plan:nth-child(3n+1) { border-left: 0; }
:is(#models, #industries) .mb-plan:nth-child(n+4) { border-top: 1px solid var(--color-5); }
:is(#models, #industries) .mb-plan .m-link { align-self: flex-start; }
:is(#models, #industries) .mb-note { position: relative; display: grid; gap: 12px; max-width: 680px; padding-top: clamp(28px, 4vw, 48px); }
:is(#models, #industries) .mb-note .m-text { color: var(--color-6); }
#industries .mb-plan { background: transparent; }
#industries .mb-head .m-text-3 { font-size: clamp(36px, 4.6vw, 72px); }
:is(#models, #industries) .mb-plan--featured { background: var(--color-3); color: var(--color-1); border-left-color: var(--color-3); }
:is(#models, #industries) .mb-plan--featured :focus-visible { outline-color: var(--color-1); }
:is(#models, #industries) .mb-price { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
#models .mb-price .m-text-4 { font-size: 12px; line-height: 1; font-weight: 500; letter-spacing: .14em; text-transform: uppercase; color: var(--color-7); }
#models .mb-plan--featured .mb-price .m-text-4 { color: var(--color-5); }
:is(#models, #industries) .mb-price .m-text-3 { font-size: clamp(34px, 3.3vw, 48px); line-height: 1; white-space: nowrap; }
:is(#models, #industries) .mb-head h2 { text-wrap: balance; }
@media (min-width: 861px) { :is(#models, #industries) .mb-plan h3 { min-height: 2.16em; } }
#models .mb-plan h3 { min-height: 0; }
:is(#models, #industries) .mb-for { color: var(--color-6); }
:is(#models, #industries) .mb-plan--featured .mb-for { color: var(--color-5); }
:is(#models, #industries) .mb-inc { display: grid; margin-bottom: auto; }
:is(#models, #industries) .mb-inc li { padding: 10px 0; border-top: 1px solid color-mix(in srgb, currentColor 18%, transparent); font-size: 15px; }
:is(#models, #industries) .mb-plan .m-btn, :is(#models, #industries) .mb-plan .m-btn-2 { align-self: flex-start; }
@media (max-width: 860px) {
  :is(#models, #industries) .mb-head { grid-template-columns: 1fr; }
  :is(#models, #industries) .mb-plans { grid-template-columns: 1fr; }
  :is(#models, #industries) .mb-plan + .mb-plan { border-left: 0; border-top: 1px solid var(--color-5); }
}
}
</style>
<style data-module="section:case-studies">
@layer sections {
#case-studies .cs-slide { width: min(100%, 1180px); margin-left: auto; padding: var(--space-1); overflow: hidden; }
#case-studies .cs-head { display: grid; grid-template-columns: 1.15fr .85fr; gap: 20px clamp(24px, 4vw, 56px); align-items: end; padding: 18px 0 clamp(28px, 3.8vw, 48px); }
#case-studies .cs-head__sub { display: grid; gap: 16px; align-content: end; }
#case-studies .cs-head__sub .m-text-5 { color: var(--color-6); }
#case-studies .cs-rule { height: 1px; background: linear-gradient(90deg, var(--color-5), color-mix(in srgb, var(--color-2) 16%, transparent)); transform-origin: 0 50%; transform: scaleX(0); transition: transform 1.1s cubic-bezier(.2, .8, .2, 1); }
#case-studies .cs-slide.is-in .cs-rule { transform: scaleX(1); }
#case-studies .cs-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(14px, 1.8vw, 22px); align-items: stretch; }
#case-studies .cs-card {
  position: relative; min-width: 0; display: flex; flex-direction: column; gap: 18px;
  padding: clamp(20px, 2.2vw, 28px);
  background: var(--color-8);
  border: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  box-shadow: var(--shadow-1);
  transition: transform .45s cubic-bezier(.2, .7, .2, 1), box-shadow .45s, border-color .45s;
}
#case-studies .cs-card__bar {
  position: absolute; left: 0; right: 0; top: 0; height: 3px;
  background: linear-gradient(90deg, var(--color-5), var(--color-7));
  transform-origin: 0 50%; transform: scaleX(0);
  transition: transform .95s cubic-bezier(.2, .8, .2, 1) calc(var(--i, 0) * .14s + .15s);
}
#case-studies .cs-slide.is-in .cs-card__bar { transform: scaleX(1); }
#case-studies .cs-card--featured { background: var(--color-3); color: var(--color-1); border-color: var(--color-3); }
#case-studies .cs-card--featured .cs-card__bar { background: var(--color-5); }
#case-studies .cs-card--featured :focus-visible { outline-color: var(--color-1); }
#case-studies .cs-meta { display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; color: var(--color-7); }
#case-studies .cs-card--featured .cs-meta { color: var(--color-5); }
#case-studies .cs-pill { padding: 4px 10px; border: 1px solid color-mix(in srgb, var(--color-5) 55%, transparent); border-radius: var(--radius-1); white-space: nowrap; }
#case-studies .cs-card h3 { margin: 0; font-size: clamp(20px, 1.75vw, 24px); line-height: 1.15; letter-spacing: -.03em; }
#case-studies .cs-kpis {
  display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 14px 0;
  border-top: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent);
  border-bottom: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent);
}
#case-studies .cs-card--featured .cs-kpis { border-color: color-mix(in srgb, var(--color-1) 18%, transparent); }
#case-studies .cs-kpi { min-width: 0; display: grid; gap: 3px; }
#case-studies .cs-kpi strong { font-size: clamp(28px, 2.5vw, 38px); line-height: 1; font-weight: 500; letter-spacing: -.045em; font-variant-numeric: tabular-nums; color: var(--color-2); }
#case-studies .cs-card--featured .cs-kpi strong { color: var(--color-5); }
#case-studies .cs-card:nth-child(2) { --i: 1; }
#case-studies .cs-card:nth-child(3) { --i: 2; }
#case-studies .cs-kpi > span { font-size: 12.5px; line-height: 1.3; color: var(--color-6); }
#case-studies .cs-card--featured .cs-kpi > span { color: color-mix(in srgb, var(--color-1) 76%, transparent); }
#case-studies .cs-trace { display: block; width: 100%; height: 28px; overflow: visible; }
#case-studies .cs-trace__line { fill: none; stroke: var(--color-5); stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1.05; stroke-dashoffset: 1.05; transition: stroke-dashoffset .85s cubic-bezier(.5, 0, .2, 1) calc(var(--i, 0) * .1s + .15s); }
#case-studies .cs-trace__dots circle { fill: var(--color-1); stroke: var(--color-5); stroke-width: 1.8; transform-box: fill-box; transform-origin: center; transform: scale(0); transition: transform .4s cubic-bezier(.3, 1.6, .5, 1) calc(var(--i, 0) * .1s + .45s); }
#case-studies .cs-card--featured .cs-trace__dots circle { fill: var(--color-3); }
#case-studies .cs-slide.is-in .cs-trace__line { stroke-dashoffset: 0; }
#case-studies .cs-slide.is-in .cs-trace__dots circle { transform: scale(1); }
#case-studies .cs-specs { display: grid; gap: 12px; margin: 0; }
#case-studies .cs-specs > div { display: grid; gap: 3px; }
#case-studies .cs-specs dt { font-size: 11px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--color-7); }
#case-studies .cs-card--featured .cs-specs dt { color: var(--color-5); }
#case-studies .cs-specs dd { margin: 0; font-size: 14.5px; line-height: 1.5; color: var(--color-6); }
#case-studies .cs-card--featured .cs-specs dd { color: color-mix(in srgb, var(--color-1) 82%, transparent); }
#case-studies .cs-more { margin-top: auto; border-top: 1px solid color-mix(in srgb, var(--color-5) 55%, transparent); }
#case-studies .cs-more summary { list-style: none; display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 13px 0 2px; cursor: pointer; font-size: 13.5px; font-weight: 500; color: var(--color-2); }
#case-studies .cs-more summary::-webkit-details-marker { display: none; }
#case-studies .cs-card--featured .cs-more summary { color: var(--color-1); }
#case-studies .cs-card--featured .x-plus { --x-c: #cca04a; --x-ink: #ffffff; }
#case-studies .cs-card--featured details[open] > summary .x-plus { border-color: var(--color-5); }
#case-studies .cs-card--featured summary:hover .x-plus i { background: var(--color-3); }
#case-studies .cs-more__body { display: grid; gap: 12px; padding-top: 12px; animation: cs-unfold .35s cubic-bezier(.2, .7, .2, 1); }
@keyframes cs-unfold { from { opacity: 0; translate: 0 -6px; } to { opacity: 1; translate: 0 0; } }
#case-studies .cs-checks { display: grid; gap: 8px; }
#case-studies .cs-checks li { position: relative; padding-left: 16px; font-size: 13.5px; line-height: 1.45; color: var(--color-6); }
#case-studies .cs-card--featured .cs-checks li { color: color-mix(in srgb, var(--color-1) 82%, transparent); }
#case-studies .cs-checks li::before { content: ""; position: absolute; left: 0; top: .55em; width: 6px; height: 6px; border-radius: 50%; background: var(--color-5); }
#case-studies .cs-tagnote { font-size: 12px; font-style: italic; color: var(--color-6); }
#case-studies .cs-card--featured .cs-tagnote { color: color-mix(in srgb, var(--color-5) 85%, transparent); }
#case-studies .cs-foot {
  display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 18px 28px;
  margin-top: clamp(28px, 3.6vw, 44px); padding: 20px 24px;
  background: var(--color-4); border-left: 3px solid var(--color-5);
}
#case-studies .cs-foot__copy { display: grid; gap: 4px; max-width: 680px; }
#case-studies .cs-status { display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--color-7); }
#case-studies .cs-status i { width: 8px; height: 8px; border-radius: 50%; background: var(--color-5); box-shadow: 0 0 0 4px color-mix(in srgb, var(--color-5) 24%, transparent); }
#case-studies .cs-foot .m-text { font-size: 14.5px; color: var(--color-6); }
@media (hover: hover) {
  #case-studies .cs-card:hover { transform: translateY(-6px); border-color: color-mix(in srgb, var(--color-5) 55%, transparent); box-shadow: var(--shadow-2); }
}
@media (max-width: 1024px) {
  #case-studies .cs-head { grid-template-columns: 1fr; align-items: start; }
  #case-studies .cs-grid { grid-template-columns: 1fr; }
}
@media (max-width: 560px) {
  #case-studies .cs-foot { padding: 18px; }
  #case-studies .cs-meta { flex-wrap: wrap; }
}
@media (prefers-reduced-motion: reduce) {
  #case-studies .cs-rule, #case-studies .cs-card__bar { transform: scaleX(1); transition: none; }
  #case-studies .cs-trace__line { stroke-dashoffset: 0; transition: none; }
  #case-studies .cs-trace__dots circle { transform: scale(1); transition: none; }
}
}
</style>
<style data-module="section:faq">
@layer sections {
#faq .fq-slide { width: min(100%, 1080px); padding: var(--space-1); }
#faq .fq-head { display: grid; grid-template-columns: 1fr; gap: 20px 48px; align-items: start; padding: 18px 0 clamp(32px, 4vw, 56px); }
#faq .fq-head .m-text { color: var(--color-6); max-width: 680px; }
#faq .fq-proof { display: grid; gap: clamp(36px, 5vw, 64px); padding-bottom: 20px; }
#faq .fq-pillars { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px clamp(16px, 2.4vw, 32px); }
#faq .fq-pillars li { display: grid; gap: 8px; align-content: start; padding-top: 16px; border-top: 2px solid var(--color-5); }
#faq .fq-pillars .m-text-4 { color: var(--color-6); }
#faq .fq-pillars .m-text { font-size: 15px; color: var(--color-6); }
#faq .fq-cases { display: grid; gap: 20px; }
#faq .fq-cases__head { display: grid; grid-template-columns: 1fr; gap: 12px 48px; align-items: start; }
#faq .fq-cases__head .m-text { color: var(--color-6); max-width: 680px; }
#faq .fq-cases__head h3 { font-size: clamp(30px, 3.6vw, 52px); line-height: 1; letter-spacing: -0.045em; }
#faq .fq-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(12px, 1.6vw, 20px); }
#faq .fq-card { display: flex; flex-direction: column; gap: 14px; padding: 22px; background: var(--color-1); border-top: 3px solid var(--color-3); box-shadow: var(--shadow-1); }
#faq .fq-card .fq-tag { color: var(--color-6); }
#faq .fq-card h4 { margin: 0; }
#faq .fq-card dl { display: grid; gap: 12px; margin: 0; }
#faq .fq-card dl div { display: grid; gap: 4px; padding-top: 12px; border-top: 1px solid color-mix(in srgb, var(--color-2) 12%, transparent); }
#faq .fq-card dt { color: var(--color-6); }
#faq .fq-card dd { margin: 0; font-size: 15px; }
#faq .fq-card .fq-note { margin-top: auto; padding-top: 6px; color: var(--color-6); font-style: italic; }
#faq .fq-sub { padding-top: 8px; }
@media (max-width: 1024px) { #faq .fq-pillars { grid-template-columns: 1fr 1fr; } #faq .fq-cards { grid-template-columns: 1fr; } }
@media (max-width: 860px) { #faq .fq-cases__head { grid-template-columns: 1fr; } }
@media (max-width: 520px) { #faq .fq-pillars { grid-template-columns: 1fr; } }
#faq .fq-body { display: grid; grid-template-columns: clamp(36px, 5vw, 72px) 1fr; gap: clamp(16px, 3vw, 40px); }
#faq .fq-rail { position: relative; justify-self: center; width: 1px; background: var(--color-5); }
#faq .fq-ball { position: absolute; left: 50%; top: 0; width: clamp(30px, 3.4vw, 44px); margin-left: calc(clamp(30px, 3.4vw, 44px) / -2); }
#faq .fq-ball::after { content: ""; position: absolute; inset: 10%; border-radius: 50%; border: 1.5px solid var(--color-1); border-left-color: transparent; border-right-color: transparent; }
#faq .fq-list { border-top: 1px solid var(--color-5); }
#faq .fq-item { border-bottom: 1px solid var(--color-5); }
#faq .fq-item summary { list-style: none; display: flex; justify-content: space-between; gap: 24px; padding: 20px 0; cursor: pointer; }
#faq .fq-item summary::-webkit-details-marker { display: none; }
#faq .fq-item summary::after { content: ""; flex: none; width: 13px; height: 13px; margin-top: .4em; background: linear-gradient(currentColor, currentColor) center / 100% 1px no-repeat, linear-gradient(currentColor, currentColor) center / 1px 100% no-repeat; transition: transform .3s; }
#faq .fq-item[open] summary::after { transform: rotate(45deg); }
#faq .fq-item .m-text { max-width: 640px; padding-bottom: 22px; color: var(--color-6); }
@media (max-width: 860px) { #faq .fq-head { grid-template-columns: 1fr; } #faq .fq-body { grid-template-columns: 28px 1fr; gap: 14px; } #faq .fq-ball { width: 26px; margin-left: -13px; } }
}
</style>
<style data-module="section:contact">
@layer sections {
#contact .ct-slide { padding: var(--space-1); }
#contact .ct-run { position: relative; display: flex; justify-content: flex-end; padding: 18px 0 18px; }
#contact .ct-title { font-size: clamp(34px, 5.6vw, 88px); max-width: 16ch; }
#contact .ct-line { position: absolute; left: 0; right: 0; bottom: 0; height: 1px; background: var(--color-2); transform-origin: 0 50%; }
#contact .ct-grid { display: grid; grid-template-columns: 1fr minmax(0, 560px); gap: 40px 64px; padding-top: clamp(32px, 4vw, 56px); }
#contact .ct-side { display: grid; gap: 32px; align-content: start; }
#contact .ct-hint { color: var(--color-6); font-size: 14px; }
#contact .ct-info { display: grid; grid-template-columns: 1fr 1fr; gap: 28px 32px; align-content: start; }
#contact .ct-info dt { color: var(--color-6); margin-bottom: 6px; }
#contact .ct-info dd { margin: 0; }
#contact .ct-form { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
#contact .ct-form .ct-wide, #contact .ct-form .ct-send { grid-column: 1 / -1; }
#contact .ct-send { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 24px; }
#contact .ct-status { color: var(--color-6); }
@media (max-width: 860px) {
  #contact .ct-title { font-size: 10vw; }
  #contact .ct-grid, #contact .ct-info, #contact .ct-form { grid-template-columns: 1fr; }
}
}
</style>
<style data-module="section:footer">
@layer sections {
#footer { padding: var(--space-3) var(--space-2) var(--space-2); }
#footer .ft-slide { padding: var(--space-1); container-type: inline-size; overflow: hidden; }
#footer .ft-word { pointer-events: none; width: min(100%, 760px); margin: 18px 0 clamp(28px, 4vw, 56px); }
#footer .ft-cols { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 28px 32px; padding-top: 24px; border-top: 1px solid color-mix(in srgb, var(--color-1) 25%, transparent); }
#footer .ft-cols .m-text, #footer .ft-cols .m-text-4 { color: var(--color-5); }
#footer .ft-cols ul { display: grid; gap: 8px; align-content: start; }
#footer .ft-legal { align-self: end; }
@media (max-width: 860px) { #footer .ft-cols { grid-template-columns: 1fr 1fr; } #footer .ft-cols > .m-text { grid-column: 1 / -1; } }
}
</style>
<style data-module="motion">
@layer scenes {
[data-motion-live] [data-motion~="rise"][data-items=":scope > li"] > li { animation-name: motion-rise-scope-li-li-translate, motion-rise-scope-li-li-opacity; animation-duration: 0.8s; animation-delay: calc(0s + 0.09s * var(--i)); animation-timing-function: cubic-bezier(0.25, 1, 0.5, 1); animation-fill-mode: both; animation-play-state: paused; transform: none; }
[data-motion-live] [data-motion~="rise"][data-items=":scope > li"].is-in > li { animation-play-state: running; }
[data-motion-live] [data-motion~="rise"][data-items=":scope > .mb-plan"] > .mb-plan { animation-name: motion-rise-scope-li-li-translate, motion-rise-scope-li-li-opacity; animation-duration: 0.8s; animation-delay: calc(0s + 0.09s * var(--i)); animation-timing-function: cubic-bezier(0.25, 1, 0.5, 1); animation-fill-mode: both; animation-play-state: paused; transform: none; }
[data-motion-live] [data-motion~="rise"][data-items=":scope > .mb-plan"].is-in > .mb-plan { animation-play-state: running; }
[data-motion-live] [data-motion~="rise"][data-items=":scope > *"] > * { animation-name: motion-rise-scope-li-li-translate, motion-rise-scope-li-li-opacity; animation-duration: 0.8s; animation-delay: calc(0s + 0.09s * var(--i)); animation-timing-function: cubic-bezier(0.25, 1, 0.5, 1); animation-fill-mode: both; animation-play-state: paused; transform: none; }
[data-motion-live] [data-motion~="rise"][data-items=":scope > *"].is-in > * { animation-play-state: running; }
[data-motion-live] :is(#models, #industries) .mb-slide { overflow-x: clip; overflow-y: clip; }
[data-motion-live] [data-motion~="orbit"] { view-timeline: --motion-orbit block; view-timeline-inset: 0; animation-name: motion-orbit-rotate; animation-timeline: --motion-orbit; animation-range: cover 0% cover 100%; animation-timing-function: linear; animation-fill-mode: both; transform: none; }
[data-motion-live] [data-motion~="orbit"] > circle { animation-name: motion-orbit-circle-strokedashoffset; animation-timeline: --motion-orbit; animation-range: cover calc(5% * var(--i)) cover calc(45% + 5% * var(--i)); animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); animation-fill-mode: both; }
@keyframes motion-rise-scope-li-li-translate { 0% { translate: 0px 32px; } 100% { translate: 0px 0px; } }
@keyframes motion-rise-scope-li-li-opacity { 0% { opacity: 0; } 100% { opacity: 1; } }
@keyframes motion-orbit-rotate { 0% { rotate: -24deg; } 100% { rotate: 24deg; } }
@keyframes motion-orbit-circle-strokedashoffset { 0% { stroke-dashoffset: 1px; } 100% { stroke-dashoffset: 0px; } }
[data-motion-live] [data-motion~="streak"] { --motion-streak-dir: 1; transform-origin: 100% 50%; animation-name: motion-streak, motion-streak-fade; animation-duration: 1s, 0.35s; animation-timing-function: linear(0, 0.15865, 0.29149, 0.40301, 0.49686, 0.57601, 0.64291, 0.69955, 0.74757, 0.78832, 0.82292, 0.85229, 0.87721, 0.89831, 0.91615, 0.93119, 0.94384, 0.95442, 0.96324, 0.97054, 0.97656, 0.98149, 0.98549, 0.98871, 0.99129, 0.99333, 0.99494, 0.99619, 0.99715, 0.99788, 0.99844, 0.99885, 0.99917, 0.9994, 0.99958, 0.99971, 0.9998, 0.99988, 0.99993, 0.99997, 1), linear; animation-fill-mode: both; animation-play-state: paused; }
[data-motion-live] [data-motion~="streak"][data-from="left"] { --motion-streak-dir: -1; transform-origin: 0% 50%; }
[data-motion-live] [data-motion~="streak"].is-in { animation-play-state: running; }
[data-motion-live] [data-motion~="focus"] { animation-name: motion-focus; animation-duration: 1.2s; animation-timing-function: linear(0, 0.09631, 0.18549, 0.26791, 0.3439, 0.41382, 0.47799, 0.53675, 0.5904, 0.63925, 0.68359, 0.72372, 0.7599, 0.79241, 0.82149, 0.84741, 0.8704, 0.89069, 0.90849, 0.92403, 0.9375, 0.94909, 0.95899, 0.96737, 0.9744, 0.98022, 0.98499, 0.98884, 0.9919, 0.99428, 0.99609, 0.99744, 0.9984, 0.99906, 0.99949, 0.99976, 0.9999, 0.99997, 0.99999, 1, 1); animation-fill-mode: both; animation-play-state: paused; }
[data-motion-live] [data-motion~="focus"].is-in { animation-play-state: running; }
@media (min-width: 1024px) and (hover: hover) {
  [data-motion-live] [data-motion~="focus"] { animation-name: motion-focus, motion-focus-blur; animation-fill-mode: both, backwards; }
}
@keyframes motion-streak { 0% { transform: translateX(calc(var(--motion-streak-dir) * min(22vw, 320px))) skewX(calc(var(--motion-streak-dir) * -20deg)) scaleX(1.15); } 100% { transform: translateX(0px) skewX(0deg) scaleX(1); } }
@keyframes motion-streak-fade { 0% { opacity: 0; } 100% { opacity: 1; } }
@keyframes motion-focus { 0% { scale: 1.14; } 100% { scale: 1; } }
@keyframes motion-focus-blur { 0% { filter: blur(14px); } 100% { filter: blur(0px); } }
}
</style>
<style data-module="scene:hero">
@layer scenes {
[data-motion-live] #hero { view-timeline: --hero block; }
[data-motion-live] #hero :is(.op-line, .op-meta, .op-photo, .op-slide, .op-dim, .op-ground, .op-card, .op-title2, .op-orb) { animation-timeline: --hero; animation-fill-mode: both; animation-timing-function: linear; }
[data-motion-live] #hero .op-line { animation-name: hero-line, hero-line-fade; animation-timing-function: cubic-bezier(0.3333, 0, 0.6667, 0.3333), linear; --hero-x: -60vw; --hero-skew: 24deg; transform-origin: 100% 50%; }
[data-motion-live] #hero .op-line--1 { animation-range: contain 0svh contain 70svh, contain 50svh contain 70svh; }
[data-motion-live] #hero .op-line--2 { animation-range: contain 3svh contain 69svh, contain 50svh contain 70svh; --hero-x: 55vw; --hero-skew: -24deg; transform-origin: 0% 50%; }
[data-motion-live] #hero .op-line--3 { animation-range: contain 6svh contain 68svh, contain 50svh contain 70svh; --hero-x: -75vw; }
[data-motion-live] #hero .op-meta { animation-name: hero-meta; animation-range: contain 0svh contain 35svh; }
[data-motion-live] #hero .op-photo { animation-name: hero-photo; animation-range: contain 0svh contain 100svh; }
[data-motion-live] #hero .op-ring { animation-name: op-orbit, hero-ring; animation-duration: 26s, auto; animation-timing-function: linear; animation-iteration-count: infinite, 1; animation-timeline: auto, --hero; animation-range: normal, contain 0svh contain 50svh; animation-fill-mode: none, both; animation-play-state: running; }
[data-motion-live] #hero .op-s1[data-paused] .op-ring { animation-play-state: paused, running; }
[data-motion-live] #hero .op-slide { animation-name: hero-slide; animation-range: contain 0svh contain 100svh; animation-timing-function: cubic-bezier(0.3333, 0, 0.6667, 0.3333); }
[data-motion-live] #hero .op-dim { animation-name: hero-dim; animation-range: contain 0svh contain 100svh; }
[data-motion-live] #hero .op-ground { animation-name: hero-ground; animation-range: contain 0svh contain 100svh; }
[data-motion-live] #hero .op-card { animation-name: hero-card; animation-range: contain 0svh contain 100svh; animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); }
[data-motion-live] #hero .op-title2 { animation-name: hero-title2; animation-range: contain 20svh contain 100svh; animation-timing-function: linear(0, 0.15865, 0.29149, 0.40301, 0.49686, 0.57601, 0.64291, 0.69955, 0.74757, 0.78832, 0.82292, 0.85229, 0.87721, 0.89831, 0.91615, 0.93119, 0.94384, 0.95442, 0.96324, 0.97054, 0.97656, 0.98149, 0.98549, 0.98871, 0.99129, 0.99333, 0.99494, 0.99619, 0.99715, 0.99788, 0.99844, 0.99885, 0.99917, 0.9994, 0.99958, 0.99971, 0.9998, 0.99988, 0.99993, 0.99997, 1); transform-origin: 0% 50%; }
[data-motion-live] #hero .op-orb { animation-name: hero-orb; animation-range: contain 0svh contain 100svh; animation-timing-function: linear(0, 0.09631, 0.18549, 0.26791, 0.3439, 0.41382, 0.47799, 0.53675, 0.5904, 0.63925, 0.68359, 0.72372, 0.7599, 0.79241, 0.82149, 0.84741, 0.8704, 0.89069, 0.90849, 0.92403, 0.9375, 0.94909, 0.95899, 0.96737, 0.9744, 0.98022, 0.98499, 0.98884, 0.9919, 0.99428, 0.99609, 0.99744, 0.9984, 0.99906, 0.99949, 0.99976, 0.9999, 0.99997, 0.99999, 1, 1); }
@media (min-width: 1024px) and (hover: hover) {
  [data-motion-live] #hero .op-photo { animation-name: hero-photo, hero-photo-blur; }
}
@keyframes hero-line { 0% { transform: translateX(0px) skewX(0deg) scaleX(1); } 100% { transform: translateX(var(--hero-x)) skewX(var(--hero-skew)) scaleX(1.25); } }
@keyframes hero-line-fade { 0% { opacity: 1; } 100% { opacity: 0; } }
@keyframes hero-meta { 0% { translate: 0px 0px; opacity: 1; } 100% { translate: 0px -40px; opacity: 0; } }
@keyframes hero-photo { 0% { translate: 0% 0%; scale: 1; } 100% { translate: -6% 0%; scale: 1.3; } }
@keyframes hero-photo-blur { 0% { filter: blur(0px); } 100% { filter: blur(10px); } }
@keyframes hero-ring { 0% { opacity: 1; } 100% { opacity: 0; } }
@keyframes hero-slide { 0% { translate: 0% 0%; scale: 1; } 100% { translate: 6% -4%; scale: 0.8; } }
@keyframes hero-dim { 0% { opacity: 0; } 100% { opacity: 0.78; } }
@keyframes hero-ground { 0% { opacity: 1; } 100% { opacity: 0; } }
@keyframes hero-card { 0% { translate: 8vw 0px; rotate: 2.5deg; } 100% { translate: 0px 0px; rotate: 0deg; } }
@keyframes hero-title2 { 0% { transform: translateX(35vw) skewX(-24deg) scaleX(1.3); } 100% { transform: translateX(0px) skewX(0deg) scaleX(1); } }
@keyframes hero-orb { 0% { translate: 60vw 0px; rotate: 300deg; scale: 0.4; } 100% { translate: 0px 0px; rotate: 0deg; scale: 1; } }
}
</style>
<style data-module="scene:culture">
@layer scenes {
[data-motion-live] { --ease-power2-inout: linear(0, 0.0001, 0.0005, 0.0017, 0.004, 0.0078, 0.0135, 0.0214, 0.032, 0.0456, 0.0625, 0.0832, 0.108, 0.1373, 0.1715, 0.2109, 0.256, 0.3071, 0.3645, 0.4287, 0.5, 0.5713, 0.6355, 0.6929, 0.744, 0.7891, 0.8285, 0.8627, 0.892, 0.9168, 0.9375, 0.9544, 0.968, 0.9786, 0.9865, 0.9922, 0.996, 0.9983, 0.9995, 0.9999, 1); }
[data-motion-live] #culture-title { view-timeline: --culture-t1 block; view-timeline-inset: 0; }
[data-motion-live] #culture-title > span:nth-of-type(-n+2) > .mt-after,
[data-motion-live] #culture-title > span:nth-of-type(-n+3) > .mt-gap > .mt-chip {
  animation-timeline: --culture-t1;
  animation-fill-mode: both;
}
[data-motion-live] #culture-title > span:nth-of-type(1) > .mt-after {
  animation-name: culture-after-slide;
  animation-range: cover 8vh cover 34vh;
  animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1);
}
[data-motion-live] #culture-title > span:nth-of-type(1) > .mt-gap > .mt-chip {
  animation-name: culture-chip-enter;
  animation-range: cover 9vh cover 48vh;
  animation-timing-function: var(--ease-power2-inout);
}
[data-motion-live] #culture-title > span:nth-of-type(2) > .mt-after {
  animation-name: culture-after-slide;
  animation-range: cover 16vh cover 42vh;
  animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1);
}
[data-motion-live] #culture-title > span:nth-of-type(2) > .mt-gap > .mt-chip {
  animation-name: culture-chip-enter;
  animation-range: cover 17vh cover 56vh;
  animation-timing-function: var(--ease-power2-inout);
}
[data-motion-live] #culture-title > span:nth-of-type(3) > .mt-gap > .mt-chip {
  animation-name: culture-chip-enter;
  animation-range: cover 25vh cover 64vh;
  animation-timing-function: var(--ease-power2-inout);
}

@keyframes culture-after-slide {
  0% { translate: var(--after-x, -1.05em) 0px; }
  100% { translate: 0px 0px; }
}

@keyframes culture-chip-enter {
  0% {
    translate: var(--chip-x, -0.5em) var(--chip-y, -1.2em);
    rotate: -300deg;
    scale: 0.45;
    opacity: 0;
  }
  20% {
    opacity: 1;
  }
  100% {
    translate: 0px 0px;
    rotate: 0deg;
    scale: 1;
    opacity: 1;
  }
}
}
</style>
<style data-module="scene:capabilities">
@layer scenes {
[data-motion-live] #capabilities .ds-grid { view-timeline: --capabilities-deal block; }
[data-motion-live] #capabilities .ds-grid > .ds-tile {
  --capabilities-t: calc((var(--n) - 1) * 0.07 + 0.5);
  z-index: calc(var(--n) - var(--i));
  animation-name: capabilities-deal; animation-timeline: --capabilities-deal; animation-fill-mode: both; animation-timing-function: linear(0, 0.0001, 0.0005, 0.0017, 0.004, 0.0078, 0.0135, 0.0214, 0.032, 0.0456, 0.0625, 0.0832, 0.108, 0.1373, 0.1715, 0.2109, 0.256, 0.3071, 0.3645, 0.4287, 0.5, 0.5713, 0.6355, 0.6929, 0.744, 0.7891, 0.8285, 0.8627, 0.892, 0.9168, 0.9375, 0.9544, 0.968, 0.9786, 0.9865, 0.9922, 0.996, 0.9983, 0.9995, 0.9999, 1);
  animation-range: cover calc(12vh + (var(--capabilities-end, 62vh) - 12vh) * var(--i) * 0.07 / var(--capabilities-t)) cover calc(12vh + (var(--capabilities-end, 62vh) - 12vh) * (var(--i) * 0.07 + 0.5) / var(--capabilities-t));
}
@keyframes capabilities-deal { 0% { translate: var(--capabilities-x, 0px) var(--capabilities-y, 0px); rotate: var(--capabilities-tilt, 0deg); scale: var(--capabilities-s, 1); } 100% { translate: 0px 0px; rotate: 0deg; scale: 1; } }
}
</style>
<style data-module="scene:process">
@property --process-a { syntax: '<angle>'; inherits: false; initial-value: 0deg; }
@layer scenes {
[data-motion-live] #council .lb-stage { view-timeline: --process-t1 block; view-timeline-inset: 0; }
[data-motion-live] #council .lb-lens, [data-motion-live] #council .lb-lens > img, [data-motion-live] #council .lb-ring, [data-motion-live] #council .lb-ring > circle, [data-motion-live] #council .lb-notes > li { animation-timeline: --process-t1; animation-fill-mode: both; }
[data-motion-live] #council .lb-lens { animation-name: lab-div-lb-lens-clippath; animation-timing-function: cubic-bezier(0.65, 0, 0.35, 1); }
[data-motion-live] #council .lb-lens > img { animation-name: lab-div-lb-lens-img-scale; animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); transform: none; }
[data-motion-live] #council .lb-ring { animation-name: lab-svg-lb-ring-rotate; animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); transform: none; }
[data-motion-live] #council .lb-ring > circle { animation-name: lab-svg-lb-ring-circle-strokedashoffset; animation-timing-function: linear; }
[data-motion-live] #council .lb-notes > li { animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); }
@keyframes lab-div-lb-lens-clippath { 0% { clip-path: circle(7% at 50% 50%); } 100% { clip-path: circle(50% at 50% 50%); } }
@keyframes lab-div-lb-lens-img-scale { 0% { scale: 1.5; } 100% { scale: 1; } }
@keyframes lab-svg-lb-ring-rotate { 0% { rotate: -140deg; } 100% { rotate: 0deg; } }
@keyframes lab-svg-lb-ring-circle-strokedashoffset { 0% { stroke-dashoffset: 1px; } 99.998% { stroke-dashoffset: 0.0002px; } 100% { stroke-dashoffset: 0px; } }
@keyframes lab-note-round { 0% { --process-a: -90deg; } 100% { --process-a: var(--a); } }
@keyframes lab-li-lb-note-opacity { 0% { opacity: 0; } 100% { opacity: 1; } }
@keyframes lab-li-lb-note-translate { 0% { translate: 48px 0px; } 100% { translate: 0px 0px; } }
@media (min-width: 861px) {
  [data-motion-live] #council .lb-lens, [data-motion-live] #council .lb-lens > img, [data-motion-live] #council .lb-ring { animation-range: cover 12vh cover calc(46.2963% - 3.7407vh); }
  [data-motion-live] #council .lb-ring > circle { animation-range: cover 12vh cover calc(27.7778% + 2.5556vh); }
  [data-motion-live] #council .lb-notes > li { animation-range: cover calc(9.2593% + 2.7777% * var(--i) + 8.8519vh - 0.9445vh * var(--i)) cover calc(41.6667% + 2.7777% * var(--i) - 2.1667vh - 0.9444vh * var(--i)); animation-name: lab-note-round, lab-li-lb-note-opacity; transform: rotate(var(--process-a)) translateX(42cqw) rotate(calc(var(--process-a) * -1)) translate(-50%, -50%); }
}
@media (max-width: 860px) {
  [data-motion-live] #council .lb-lens, [data-motion-live] #council .lb-lens > img, [data-motion-live] #council .lb-ring { animation-range: cover 12vh cover calc(43.8596% - 2.9123vh); }
  [data-motion-live] #council .lb-ring > circle { animation-range: cover 12vh cover calc(26.3158% + 3.0526vh); }
  [data-motion-live] #council .lb-notes > li { animation-name: lab-li-lb-note-translate, lab-li-lb-note-opacity; animation-range: cover calc(19.7368% + 3.5088% * var(--i) + 5.2895vh - 1.193vh * var(--i)) cover calc(39.4737% + 3.5088% * var(--i) - 1.4211vh - 1.1929vh * var(--i)); transform: none; }
}
}
</style>
<style data-module="scene:faq">
@layer scenes {
[data-motion-live] #faq .fq-list { view-timeline: --faq-list block; }
[data-motion-live] #faq { timeline-scope: --faq-list; }
[data-motion-live] #faq .fq-ball { animation-name: faq-roll; animation-timeline: --faq-list; animation-range: cover 28vh cover calc(100% - 72vh); animation-timing-function: linear; animation-fill-mode: both; }
@keyframes faq-roll { 0% { translate: 0px 0px; rotate: 0deg; } 100% { translate: 0px var(--faq-travel, 0px); rotate: var(--faq-turn, 0deg); } }
}
</style>
<style data-module="scene:contact">
@layer scenes {
[data-motion-live] #contact .ct-run { view-timeline: --contact-run block; }
[data-motion-live] #contact .ct-line, [data-motion-live] #contact-title { animation-timeline: --contact-run; animation-range: cover 8vh cover 62vh; animation-fill-mode: both; animation-timing-function: linear(0, 0.0001, 0.0005, 0.0017, 0.004, 0.0078, 0.0135, 0.0214, 0.032, 0.0456, 0.0625, 0.0832, 0.108, 0.1373, 0.1715, 0.2109, 0.256, 0.3071, 0.3645, 0.4287, 0.5, 0.5713, 0.6355, 0.6929, 0.744, 0.7891, 0.8285, 0.8627, 0.892, 0.9168, 0.9375, 0.9544, 0.968, 0.9786, 0.9865, 0.9922, 0.996, 0.9983, 0.9995, 0.9999, 1); }
[data-motion-live] #contact .ct-line { animation-name: contact-line; }
[data-motion-live] #contact-title { animation-name: contact-title; }
@keyframes contact-line { 0% { scale: var(--contact-line, 1) 1; } 100% { scale: 1 1; } }
@keyframes contact-title { 0% { translate: var(--contact-travel, 0px) 0px; transform: skewX(-16deg); } 100% { translate: 0px 0px; transform: skewX(0deg); } }
}
</style>
