<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ setting('site.title') ?? 'Technoplus Engineering' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- ✅ Use Laravel Mix instead of Vite --}}
  <link rel="stylesheet" href="{{ mix('css/Header.css') }}">
  <link rel="stylesheet" href="{{ mix('css/Footer.css') }}">
  <link rel="stylesheet" href="{{ mix('css/app.css') }}">

  {{-- Font Awesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  {{-- JS bundles --}}
  <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body>
  {{-- Header --}}
  @include('partials.header')

  {{-- Main Content --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('partials.footer')
</body>
</html>
