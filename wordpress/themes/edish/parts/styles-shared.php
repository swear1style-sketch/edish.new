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
