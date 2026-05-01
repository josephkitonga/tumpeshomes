<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" >
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pata Home - Kenya's Premier Real Estate Rental Platform | Apartments, Bedsitters & Houses</title>
    
    <!-- Primary Meta Tags -->
    <meta name="title" content="PataHome - Kenya's Premier Real Estate Rental Platform | Apartments, Bedsitters & Houses">
    <meta name="description" content="Find your perfect home in Kenya. Browse bedsitters, studio apartments, 1-4 bedroom apartments, houses, and commercial properties for rent across Nairobi, Mombasa, Kisumu, and other major cities. Easy search, verified listings, and trusted agents.">
    <meta name="keywords" content="bedsitter for rent, studio apartment, 1 bedroom apartment, 2 bedroom apartment, 3 bedroom apartment, 4 bedroom house, Kenya real estate, rental properties, apartments for rent, houses for rent, property search, Nairobi rentals, Mombasa rentals, Kisumu rentals, real estate agents Kenya, affordable housing Kenya, cheap apartments Nairobi, furnished apartments Kenya">
    <meta name="author" content="PataHome">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://patahome.com/">
    <meta property="og:title" content="PataHome - Kenya's Premier Real Estate Rental Platform | Apartments, Bedsitters & Houses">
    <meta property="og:description" content="Find your perfect home in Kenya. Browse bedsitters, studio apartments, 1-4 bedroom apartments, houses, and commercial properties for rent across Nairobi, Mombasa, Kisumu, and other major cities.">
    <meta property="og:image" content="{{ asset('assets/img/logo.png') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://patahome.com/">
    <meta property="twitter:title" content="PataHome - Kenya's Premier Real Estate Rental Platform | Apartments, Bedsitters & Houses">
    <meta property="twitter:description" content="Find your perfect home in Kenya. Browse bedsitters, studio apartments, 1-4 bedroom apartments, houses, and commercial properties for rent across Nairobi, Mombasa, Kisumu, and other major cities.">
    <meta property="twitter:image" content="{{ asset('assets/img/logo.png') }}">
    
    <!-- Favicon and PWA Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://patahome.com/">
    
    <!-- Language -->
    <meta http-equiv="content-language" content="en">
    
    <link rel="stylesheet" href="{{ asset('assets/css/font-icons.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select2.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/ui-widget.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" >
  </head>
  <body>
    @include('layouts.header-inner')
    
    <!-- main body start -->
    <main>
      @yield('content')
    </main>
    
    @include('layouts.footer')
    
    <!-- JS scripts -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>

    <script src="{{ asset('assets/js/stickyHeader.js') }}"></script>
    <script src="{{ asset('assets/js/accordion.js') }}"></script>
    <script src="{{ asset('assets/js/service.js') }}"></script>
    <script src="{{ asset('assets/js/nice-select2.js') }}"></script>
    <script src="{{ asset('assets/js/search.js') }}"></script>
    <script src="{{ asset('assets/js/drawer.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/silder.js') }}"></script>
    <script src="{{ asset('assets/js/counterup.js') }}"></script>
    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/tabs.js') }}"></script>

    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/scrollUp.js') }}"></script>
    <script src="{{ asset('assets/js/smoothScroll.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/filter.js') }}"></script>
    <script src="{{ asset('assets/js/nice_checkbox.js') }}"></script>
    <script src="{{ asset('assets/js/count.js') }}"></script>
    <script src="{{ asset('assets/js/maplace.js') }}"></script>

    <script src="{{ asset('assets/js/ui-widget.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

  </body>
</html> 