/******/ (() => { // webpackBootstrap
/*!******************************!*\
  !*** ./resources/js/home.js ***!
  \******************************/
// Home page logic: hero slider + product list + showcase arrows
window.TPHome = function () {
  // ---- constants to match CSS ----
  var VISIBLE = 3;
  var ITEM_H = 28;
  var ITEM_GAP = 8;
  var index = 0;
  var timer = null;
  var $ = function $(sel) {
    var root = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : document;
    return root.querySelector(sel);
  };
  var $$ = function $$(sel) {
    var root = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : document;
    return Array.from(root.querySelectorAll(sel));
  };
  var initHero = function initHero() {
    var slides = $$('.hero__slide');
    var track = $('#heroTrack');
    var products = $$('.hero__product');
    if (!slides.length) return;
    var update = function update() {
      slides.forEach(function (s, i) {
        return s.classList.toggle('is-active', i === index);
      });
      products.forEach(function (p, i) {
        return p.classList.toggle('active', i === index);
      });

      // vertical list translateY
      var maxOffset = Math.max(0, slides.length - VISIBLE);
      var offset = Math.min(Math.max(index - 1, 0), maxOffset);
      var translateY = -(offset * (ITEM_H + ITEM_GAP));
      if (track) track.style.transform = "translateY(".concat(translateY, "px)");
    };
    var _goto = function _goto(i) {
      var len = slides.length;
      index = (i % len + len) % len;
      update();
    };
    var next = function next() {
      return _goto(index + 1);
    };
    var prev = function prev() {
      return _goto(index - 1);
    };

    // buttons
    var prevBtn = $('#heroPrev');
    var nextBtn = $('#heroNext');
    prevBtn && prevBtn.addEventListener('click', prev);
    nextBtn && nextBtn.addEventListener('click', next);

    // product click
    products.forEach(function (btn) {
      btn.addEventListener('click', function () {
        return _goto(+btn.dataset.index);
      });
    });

    // autoplay controls exposed globally so Blade can call on hover
    var start = function start() {
      stop();
      timer = setInterval(next, 5000);
    };
    var stop = function stop() {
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
  var initShowcase = function initShowcase() {
    var scroller = document.getElementById('showcaseScroller');
    if (!scroller) return;
    var left = document.getElementById('showcaseLeft');
    var right = document.getElementById('showcaseRight');
    left && left.addEventListener('click', function () {
      return scroller.scrollBy({
        left: -320,
        behavior: 'smooth'
      });
    });
    right && right.addEventListener('click', function () {
      return scroller.scrollBy({
        left: 320,
        behavior: 'smooth'
      });
    });
  };
  document.addEventListener('DOMContentLoaded', function () {
    initHero();
    initShowcase();
  });

  // defaults in case Blade calls before init
  return {
    start: function start() {},
    stop: function stop() {}
  };
}();
/******/ })()
;