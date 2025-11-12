@extends('layouts.app')

{{-- Page-specific assets (Laravel Mix) --}}
<link rel="stylesheet" href="{{ mix('css/home.css') }}">
<script src="{{ mix('js/home.js') }}" defer></script>

@section('content')
  {{-- HERO / SLIDER --}}
  <section class="hero" id="hero" onmouseenter="TPHome.stop()" onmouseleave="TPHome.start()">

    {{-- Slides (set your hero images + headlines here) --}}
    @php
      $slides = [
        ['img' => asset('assets/hero.jpg'), 'headline' => 'Smart Automation for Modern Businesses', 'product' => 'Technoplus Kiosk Pro'],
        ['img' => asset('assets/hero.jpg'), 'headline' => 'Smart Automation for Modern Businesses', 'product' => 'Technoplus Kiosk Pro'],
        ['img' => asset('assets/hero.jpg'), 'headline' => 'Smart Automation for Modern Businesses', 'product' => 'Technoplus Kiosk Pro'],
        ['img' => asset('assets/hero.jpg'), 'headline' => 'Smart Automation for Modern Businesses', 'product' => 'Technoplus Kiosk Pro'],
        ['img' => asset('assets/hero.jpg'), 'headline' => 'Smart Automation for Modern Businesses', 'product' => 'Technoplus Kiosk Pro'],
      ];
    @endphp

    @foreach ($slides as $i => $s)
      <div class="hero__slide {{ $i===0 ? 'is-active' : '' }}"
           style="background-image:url('{{ $s['img'] }}')"
           data-index="{{ $i }}">
        <div class="hero__content">
          <h1>{{ $s['headline'] }}</h1>
          <div class="hero__cta">
            <a href="#learn" class="btn ghost">Learn More</a>
            <a href="#buy" class="btn solid">Buy Now</a>
          </div>
        </div>
      </div>
    @endforeach

    {{-- nav arrows --}}
    <button class="hero__arrow hero__arrow--left" aria-label="Previous" id="heroPrev">‹</button>
    <button class="hero__arrow hero__arrow--right" aria-label="Next" id="heroNext">›</button>

    {{-- bottom-center product list (vertical, auto-scroll, 3 visible) --}}
    <div class="hero__products">
      <div class="hero__track" id="heroTrack">
        @foreach ($slides as $i => $s)
          <button class="hero__product {{ $i===0 ? 'active' : '' }}"
                  data-index="{{ $i }}"
                  aria-label="Go to {{ $s['product'] }}">
            {{ $s['product'] }}
          </button>
        @endforeach
      </div>
    </div>
  </section>

  {{-- STRIP / BAND under hero --}}
  <section class="tp-band">
    <div class="tp-band__inner">
      {{-- optional content --}}
    </div>
  </section>

  {{-- FEATURE GRID SECTION --}}
  <section class="tp-grid">
    <div class="tp-grid__inner">
      <div class="tp-grid__item">Product 01</div>
      <div class="tp-grid__item">Product 02</div>
      <div class="tp-grid__item">Product 03</div>
      <div class="tp-grid__item">Product 04</div>
    </div>
  </section>

  {{-- CUSTOMER SHOWCASE --}}
  <section class="tp-showcase" id="showcase">
    <div class="tp-showcase__inner">
      <div class="tp-showcase__header">
        <h3>Discover Our Customer Showcase</h3>
        <p>Our Customers, Our Pride</p>
      </div>

      <div class="tp-showcase__scroller" id="showcaseScroller">
        @foreach (range(1,6) as $n)
          <article class="tp-showcase__card"></article>
        @endforeach
      </div>

      <button class="tp-showcase__arrow left" aria-label="Scroll left" id="showcaseLeft">‹</button>
      <button class="tp-showcase__arrow right" aria-label="Scroll right" id="showcaseRight">›</button>
    </div>
  </section>

  {{-- CATEGORIES --}}
  <section class="tp-categories" id="categories">
    <div class="tp-categories__inner">
      <h3 class="tp-categories__title">Explore Technoplus Products in Different Fields</h3>

      <div class="tp-categories__grid">
        {{-- Automation & Vending --}}
        <a class="tp-cat" href="#automation" aria-label="Automation & Vending Solutions">
          <div class="tp-cat__card" style="background-image:url('{{ asset('assets/hero.jpg') }}')">
            <div class="tp-cat__overlay">
              <h4 class="tp-cat__title">Automation & Vending</h4>
              <p class="tp-cat__sub">Smart kiosks, POS and vending solutions</p>
              <span class="tp-cat__cta">Learn More ›</span>
            </div>
          </div>
        </a>

        {{-- Security & Smart Living --}}
        <a class="tp-cat" href="#security" aria-label="Security & Smart Living">
          <div class="tp-cat__card" style="background-image:url('{{ asset('assets/hero.jpg') }}')">
            <div class="tp-cat__overlay">
              <h4 class="tp-cat__title">Security & Smart Living</h4>
              <p class="tp-cat__sub">CCTV, access control, and smart home</p>
              <span class="tp-cat__cta">Learn More ›</span>
            </div>
          </div>
        </a>

        {{-- Agriculture & Outdoor --}}
        <a class="tp-cat" href="#agri" aria-label="Agriculture & Outdoor Solutions">
          <div class="tp-cat__card" style="background-image:url('{{ asset('assets/hero.jpg') }}')">
            <div class="tp-cat__overlay">
              <h4 class="tp-cat__title">Agriculture</h4>
              <p class="tp-cat__sub">Efficient and intelligent agri solutions</p>
              <span class="tp-cat__cta">Learn More ›</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  {{-- SUPPORT STRIP --}}
  <section class="tp-support" id="support">
    <div class="tp-support__inner">
      <h3 class="tp-support__title">Technoplus Support</h3>

      <div class="tp-support__grid">
        <a class="tp-support__item" href="#warranty">
          <span class="tp-support__icon" aria-hidden="true">
            <img src="{{ asset('assets/Icons/Warrantry.png') }}" alt="Warranty Icon">
          </span>
          <h4>Warranty</h4>
          <p>Warranty policy, protection & proof of purchase.</p>
        </a>

        <a class="tp-support__item" href="#service-centers">
          <span class="tp-support__icon" aria-hidden="true">
            <img src="{{ asset('assets/Icons/Service.png') }}" alt="Service Centers Icon">
          </span>
          <h4>Service Centers</h4>
          <p>Repair with 100% genuine official parts.</p>
        </a>

        <a class="tp-support__item" href="#contact">
          <span class="tp-support__icon" aria-hidden="true">
            <img src="{{ asset('assets/Icons/Contact.png') }}" alt="Contact Icon">
          </span>
          <h4>Contact Us</h4>
          <p>Email or social media — reach us easily.</p>
        </a>

        <a class="tp-support__item" href="#user-guide">
          <span class="tp-support__icon" aria-hidden="true">
            <img src="{{ asset('assets/Icons/Guide.png') }}" alt="User Guide Icon">
          </span>
          <h4>User Guide</h4>
          <p>Find & download your product user guides.</p>
        </a>
      </div>
    </div>
  </section>
@endsection
