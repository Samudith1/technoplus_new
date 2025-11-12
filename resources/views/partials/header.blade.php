@php
  // Detect home route if $isHome wasn't passed from controller
  $isHome = $isHome ?? request()->is('/');
@endphp

<header class="tp-nav {{ $isHome ? '' : 'tp-nav--scrolled' }}">
  <div class="tp-nav__inner">

    <a href="{{ url('/') }}" class="tp-nav__brand">
      <img
        id="tpLogo"
        src="{{ $isHome ? asset('assets/WhiteLogo.png') : asset('assets/BlackLogo.png') }}"
        data-white="{{ asset('assets/WhiteLogo.png') }}"
        data-black="{{ asset('assets/BlackLogo.png') }}"
        alt="Technoplus Logo"
      />
    </a>

    <nav class="tp-nav__links">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/product') }}">Products</a>
      <a href="{{ url('/gallery') }}">Our Gallery</a>
      <a href="{{ url('/where-to-buy') }}">Where to Buy</a>
      <a href="{{ url('/support') }}">Support</a>
      <a href="{{ url('/about') }}">About Us</a>
    </nav>

    <div class="tp-nav__actions"></div>
  </div>
</header>

{{-- Only load the scroll/Logo-swap script on home page --}}
@if ($isHome)
  <script src="{{ mix('js/header.js') }}" defer></script>
@endif
