/******/ (() => { // webpackBootstrap
/*!********************************!*\
  !*** ./resources/js/header.js ***!
  \********************************/
document.addEventListener('DOMContentLoaded', function () {
  var nav = document.getElementById('tpNav');
  var logo = document.getElementById('tpLogo');
  if (!nav || !logo) return;
  var whiteLogo = logo.getAttribute('data-white');
  var blackLogo = logo.getAttribute('data-black');
  var onScroll = function onScroll() {
    var scrolled = window.scrollY > 50;
    if (scrolled) {
      nav.classList.add('tp-nav--scrolled');
      logo.src = blackLogo;
    } else {
      nav.classList.remove('tp-nav--scrolled');
      logo.src = whiteLogo;
    }
  };
  onScroll();
  window.addEventListener('scroll', onScroll, {
    passive: true
  });
});
/******/ })()
;