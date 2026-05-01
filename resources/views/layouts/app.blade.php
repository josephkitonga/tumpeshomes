<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" >
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tumpes Homes - Premium Home Reservations | Airbnb Style Stays</title>
    
    <!-- Primary Meta Tags -->
    <meta name="title" content="Tumpes Homes - Premium Home Reservations | Airbnb Style Stays">
    <meta name="description" content="Find your perfect stay with Tumphes Homes. Browse premium homes, villas, and apartments for reservation. Experience Airbnb-style luxury across Kenya's most beautiful locations.">
    <meta name="keywords" content="Tumpes Homes, home reservation, Airbnb style Kenya, vacation rentals, luxury stays, premium apartments, Nairobi short stay, Mombasa villas">
    <meta name="author" content="Tumpes Homes">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://tumpheshomes.com/">
    <meta property="og:title" content="Tumpes Homes - Premium Home Reservations | Airbnb Style Stays">
    <meta property="og:description" content="Find your perfect stay with Tumpes Homes. Browse premium homes, villas, and apartments for reservation.">
    <meta property="og:image" content="{{ asset('assets/img/logo.png') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://tumpheshomes.com/">
    <meta property="twitter:title" content="Tumpes Homes - Premium Home Reservations | Airbnb Style Stays">
    <meta property="twitter:description" content="Find your perfect stay with Tumpes Homes. Browse premium homes, villas, and apartments for reservation.">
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
    <link rel="stylesheet" href="{{ asset('assets/css/tumphes.css') }}" >
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  </head>
  <body>
    @include('layouts.header')
    
    <!-- main body start -->
    <main>
      @yield('content')
    </main>
    
    @if(!Route::is('property.details'))
      @include('layouts.footer')
    @endif
    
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