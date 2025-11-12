<footer class="tp-footer">
  {{-- App section --}}
  <div class="tp-footer__app">
    <h3>Experience Our Technoplus App Soon</h3>
    <button class="tp-footer__button">Download Soon</button>
  </div>

  <hr class="tp-footer__divider" />

  {{-- Footer links --}}
  <div class="tp-footer__links">
    <div class="tp-footer__col">
      <h4>Service and Repair</h4>
      <a href="#support">Technoplus Support</a>
      <a href="#verify">Verify Product</a>
      <a href="#warranty">Register Warranty</a>
      <a href="#repair">Book a Repair</a>
      <a href="#portal">My Service Portal</a>
    </div>

    <div class="tp-footer__col">
      <h4>Products & Solutions</h4>
      <a href="#products">Products</a>
      <a href="#solutions">Solutions</a>
      <a href="#gallery">Gallery</a>
      <a href="#where-to-buy">Where to Buy</a>
      <a href="#support">Support</a>
    </div>

    <div class="tp-footer__col">
      <h4>Company</h4>
      <a href="#about">About Us</a>
      <a href="#contact">Contact</a>
      <a href="#careers">Careers</a>
      <a href="#news">News</a>
      <a href="#privacy">Privacy Policy</a>
    </div>

    {{-- Subscribe section --}}
    <div class="tp-footer__subscribe">
      <h4>Subscribe</h4>
      <p>Get the latest news from Technoplus</p>

      <div class="tp-footer__email">
        <input type="email" placeholder="Your email address">
        <button>✉️</button>
      </div>

      <div class="tp-footer__socials">
        {{-- Font Awesome or icons from CDN --}}
        <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="https://twitter.com" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
  </div>

  <hr class="tp-footer__divider" />

  {{-- Bottom section --}}
  <div class="tp-footer__bottom">
    <div class="tp-footer__left">
      <img src="{{ asset('assets/WhiteLogo.png') }}" alt="Technoplus Logo">
      <p>
        Since 2008.<br>
        ©{{ date('Y') }} Technoplus Engineering. All rights reserved.
      </p>
    </div>
    <div class="tp-footer__right">
      <a href="#feedback">Feedback on web experience</a>
    </div>
  </div>
</footer>
