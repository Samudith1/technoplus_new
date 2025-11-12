// Home page logic: hero slider + product list + showcase arrows
window.TPHome = (() => {
  // ---- constants to match CSS ----
  const VISIBLE = 3;
  const ITEM_H = 28;
  const ITEM_GAP = 8;

  let index = 0;
  let timer = null;

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const initHero = () => {
    const slides = $$('.hero__slide');
    const track = $('#heroTrack');
    const products = $$('.hero__product');

    if (!slides.length) return;

    const update = () => {
      slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
      products.forEach((p, i) => p.classList.toggle('active', i === index));

      // vertical list translateY
      const maxOffset = Math.max(0, slides.length - VISIBLE);
      const offset = Math.min(Math.max(index - 1, 0), maxOffset);
      const translateY = -(offset * (ITEM_H + ITEM_GAP));
      if (track) track.style.transform = `translateY(${translateY}px)`;
    };

    const goto = (i) => {
      const len = slides.length;
      index = ((i % len) + len) % len;
      update();
    };

    const next = () => goto(index + 1);
    const prev = () => goto(index - 1);

    // buttons
    const prevBtn = $('#heroPrev');
    const nextBtn = $('#heroNext');
    prevBtn && prevBtn.addEventListener('click', prev);
    nextBtn && nextBtn.addEventListener('click', next);

    // product click
    products.forEach((btn) => {
      btn.addEventListener('click', () => goto(+btn.dataset.index));
    });

    // autoplay controls exposed globally so Blade can call on hover
    const start = () => {
      stop();
      timer = setInterval(next, 5000);
    };
    const stop = () => {
      if (timer) clearInterval(timer);
      timer = null;
    };

    // initial
    update();
    start();

    // expose for <section onmouseenter / onmouseleave>
    window.TPHome.start = start;
    window.TPHome.stop = stop;
  };

  const initShowcase = () => {
    const scroller = document.getElementById('showcaseScroller');
    if (!scroller) return;
    const left = document.getElementById('showcaseLeft');
    const right = document.getElementById('showcaseRight');
    left && left.addEventListener('click', () => scroller.scrollBy({ left: -320, behavior: 'smooth' }));
    right && right.addEventListener('click', () => scroller.scrollBy({ left: 320, behavior: 'smooth' }));
  };

  document.addEventListener('DOMContentLoaded', () => {
    initHero();
    initShowcase();
  });

  // defaults in case Blade calls before init
  return {
    start: () => {},
    stop: () => {}
  };
})();
