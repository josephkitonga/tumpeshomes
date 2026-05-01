@extends('layouts.app')

@section('content')
<!-- Hero Section (Clean) -->
<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">Find your next stay</h1>
    <p class="hero-subtitle">Search deals on hotels, homes, and much more...</p>
    
    <!-- Search Bar -->
    <form action="{{ route('property.search') }}" method="GET" class="booking-search-bar">
      <div class="search-input-group">
        <i class="fas fa-bed"></i>
        <input type="text" name="location" placeholder="Where are you going?" value="{{ request('location') }}">
      </div>
      <div class="search-input-group">
        <i class="far fa-calendar-alt"></i>
        <input type="text" placeholder="Check-in — Check-out" readonly>
      </div>
      <div class="search-input-group">
        <i class="fas fa-user-friends"></i>
        <input type="text" placeholder="2 adults · 1 room" readonly>
      </div>
      <button type="submit" class="booking-search-btn">Search</button>
    </form>
  </div>
</section>

<main class="container pb-20">
  <!-- Offers Section -->
  <div class="mt-12">
    <h2 class="text-2xl font-bold mb-1">Offers</h2>
    <p class="text-sm text-tumphes-light-text mb-6">Promotions, deals and special offers for you</p>
    
    <div class="offer-card">
      <div class="offer-content">
        <div class="offer-badge">Limited Time Offer</div>
        <h3 class="offer-title">No catch. Just getaways.</h3>
        <p class="offer-subtitle">Save 15% or more when you book and stay before Oct 1, 2026. Explore Kenya's best stays for less.</p>
        <a href="#" class="offer-btn">Find Getaway Deals</a>
      </div>
      <div class="offer-image-wrapper hidden md:block">
        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80" class="offer-image" alt="Offer">
      </div>
    </div>
  </div>

  <!-- Browse by property type -->
  <div class="mt-16">
    <h2 class="text-2xl font-bold">Browse by property type</h2>
    <p class="text-sm text-tumphes-light-text mb-6">Stay in style for your next trip</p>
    
    <div class="property-type-scroll">
      @php
        $types = [
            ['name' => 'Hotels', 'img' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80'],
            ['name' => 'Apartments', 'img' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=80'],
            ['name' => 'Villas', 'img' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80'],
            ['name' => 'Resorts', 'img' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80'],
            ['name' => 'Cabins', 'img' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80'],
            ['name' => 'Cottages', 'img' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=600&q=80'],
        ];
      @endphp
      @foreach($types as $type)
      <div class="type-card group">
        <div class="type-image-wrapper">
          <img src="{{ $type['img'] }}" class="type-image" alt="{{ $type['name'] }}">
        </div>
        <div class="type-overlay">
          <h4 class="type-title">{{ $type['name'] }}</h4>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Homes guests love Section -->
  <div class="mt-16">
    <h2 class="text-2xl font-bold mb-6">Homes guests love</h2>
    <div class="tumphes-featured-grid">
      @forelse($featuredProperties as $property)
      <a href="{{ route('property.details', $property->id) }}" class="booking-card">
        <div class="booking-card-img-wrapper">
          @if($property->images->count() > 0)
            <img src="{{ $property->images->first()?->url ?? asset('assets/img/product-3/placeholder.jpg') }}" class="booking-card-img" alt="{{ $property->title }}">
          @else
            <img src="{{ asset('assets/img/product-3/placeholder.jpg') }}" class="booking-card-img" alt="{{ $property->title }}">
          @endif
          <div class="heart-btn-circle">
            <i class="far fa-heart"></i>
          </div>
        </div>
        <div class="booking-card-body">
          <div class="property-type-tag">
            Guest accommodation <i class="fas fa-thumbs-up thumbs-up-icon"></i>
          </div>
          <h3 class="booking-card-title truncate">{{ $property->title }}</h3>
          <p class="booking-card-location">{{ $property->location->name }}, Kenya</p>
          
          <div class="rating-container">
            <div class="rating-box">9.3</div>
            <div class="rating-info">
              <span class="rating-label">Superb</span>
              <span class="rating-count">166 reviews</span>
            </div>
          </div>

          <div class="distance-info">
            <i class="fas fa-map-marker-alt text-xs"></i>
            <span>19.3 km from centre</span>
          </div>

          <div class="booking-card-price-container">
            <span class="price-label-gray">Starting from</span>
            <span class="price-value-bold">KES {{ number_format($property->monthly_rent / 30) }}</span>
          </div>
        </div>
      </a>
      @empty
      <div class="col-span-full py-10 text-center">
        <h2 class="text-xl font-semibold">No properties featured</h2>
      </div>
      @endforelse
    </div>
  </div>
</main>
@endsection