document.addEventListener('DOMContentLoaded', () => {
  const nav = document.getElementById('tpNav');
  const logo = document.getElementById('tpLogo');
  if (!nav || !logo) return;

  const whiteLogo = logo.getAttribute('data-white');
  const blackLogo = logo.getAttribute('data-black');

  const onScroll = () => {
    const scrolled = window.scrollY > 50;
    if (scrolled) {
      nav.classList.add('tp-nav--scrolled');
      logo.src = blackLogo;
    } else {
      nav.classList.remove('tp-nav--scrolled');
      logo.src = whiteLogo;
    }
  };

  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
});
