@extends('layouts.app')

@section('content')
<div class="bg-white">
  <!-- Title & Actions Header -->
  <div class="container py-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl md:text-3xl font-bold text-tumphes-text">{{ $property->title }}</h1>
        <div class="flex items-center gap-2 mt-2 text-sm font-semibold underline">
          <a href="#">{{ $property->location->name }}, Kenya</a>
        </div>
      </div>
      <div class="flex items-center gap-4 text-sm font-semibold">
        <button class="flex items-center gap-2 hover:bg-gray-100 p-2 rounded-lg transition-colors">
          <i class="fas fa-upload"></i> Share
        </button>
        <button class="flex items-center gap-2 hover:bg-gray-100 p-2 rounded-lg transition-colors">
          <i class="far fa-heart"></i> Save
        </button>
      </div>
    </div>
  </div>

  <!-- Airbnb Gallery Grid -->
  <div class="container">
    <div class="airbnb-gallery">
      @php
        $images = $property->images;
        $count = $images->count();
        // Fallback placeholder images
        $placeholders = [
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=600&q=80'
        ];
      @endphp
      
      <div class="airbnb-gallery-main">
        <img src="{{ $count > 0 ? $images[0]->url : $placeholders[0] }}" alt="{{ $property->title }}">
      </div>
      
      <div class="hidden md:block">
        <img src="{{ $count > 1 ? $images[1]->url : $placeholders[1] }}" alt="{{ $property->title }}">
      </div>
      <div class="hidden md:block">
        <img src="{{ $count > 2 ? $images[2]->url : $placeholders[2] }}" alt="{{ $property->title }}">
      </div>
      <div class="hidden md:block">
        <img src="{{ $count > 3 ? $images[3]->url : $placeholders[3] }}" alt="{{ $property->title }}">
      </div>
      <div class="hidden md:block">
        <img src="{{ $count > 4 ? $images[4]->url : $placeholders[4] }}" alt="{{ $property->title }}">
      </div>
      
      <button class="show-all-photos">
        <i class="fas fa-th"></i> Show all photos
      </button>
    </div>
  </div>

  <div class="container py-12">
    <div class="flex flex-col lg:flex-row gap-12 xl:gap-24">
      <!-- Left Content -->
      <div class="flex-1">
        <div class="border-b border-gray-200 pb-8 mb-8">
          <h2 class="text-xl font-bold">Entire rental unit in {{ $property->location->name }}, Kenya</h2>
          <p class="text-tumphes-light-text mt-1">
            9 guests · 3 bedrooms · 3 beds · 3 baths
          </p>
        </div>

        <!-- Guest Favorite Badge -->
        <div class="guest-favorite-container">
          <div class="guest-favorite-left">
            <div class="guest-favorite-icons">
              <i class="fas fa-award"></i>
            </div>
            <div class="guest-favorite-text">
              One of the most loved homes on<br>Tumphes, according to guests
            </div>
          </div>
          <div class="guest-favorite-right">
            <div>
              <span class="rating-score">5.0</span>
              <span class="rating-stars">★★★★★</span>
            </div>
            <div class="border-l border-gray-300 h-10"></div>
            <div>
              <span class="review-count">7</span>
              <span class="review-label">Reviews</span>
            </div>
          </div>
        </div>

        <!-- Host Section -->
        <div class="host-profile border-b border-gray-200 pb-8 mb-8">
          <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80" class="host-avatar" alt="Host">
          <div class="host-meta">
            <h4>Hosted by {{ $property->user->name ?? 'Pwani Luxury' }}</h4>
            <p>Superhost · 7 years hosting</p>
          </div>
        </div>

        <!-- Highlights -->
        <div class="space-y-6 border-b border-gray-200 pb-8 mb-8">
          <div class="flex gap-4">
            <i class="fas fa-trophy text-2xl mt-1"></i>
            <div>
              <h5 class="font-bold">Top 10% of homes</h5>
              <p class="text-tumphes-light-text text-sm">This home is highly ranked based on ratings, reviews, and reliability.</p>
            </div>
          </div>
          <div class="flex gap-4">
            <i class="fas fa-umbrella-beach text-2xl mt-1"></i>
            <div>
              <h5 class="font-bold">On the beach</h5>
              <p class="text-tumphes-light-text text-sm">This home is right on Jomo Kenyatta Public Beach.</p>
            </div>
          </div>
          <div class="flex gap-4">
            <i class="fas fa-home text-2xl mt-1"></i>
            <div>
              <h5 class="font-bold">Outdoor entertainment</h5>
              <p class="text-tumphes-light-text text-sm">The sun beds, pool, alfresco dining, and outdoor seating are great for summer trips.</p>
            </div>
          </div>
        </div>

        <!-- Description -->
        <div class="border-b border-gray-200 pb-12 mb-12">
          <h3 class="text-xl font-bold mb-4">About this place</h3>
          <div class="text-tumphes-text leading-relaxed text-[16px] space-y-4">
            @if($property->description)
              {!! nl2br(e($property->description)) !!}
            @else
              Welcome to this stunning property located in the heart of {{ $property->location->name }}. This beautifully designed space offers a perfect blend of comfort and style, making it an ideal choice for your next stay in Kenya. Enjoy spacious rooms, modern amenities, and easy access to local attractions.
            @endif
          </div>
          <button class="mt-6 font-bold underline flex items-center gap-1">
            Show more <i class="fas fa-chevron-right text-xs"></i>
          </button>
        </div>

        <!-- Where you'll sleep -->
        <div class="border-b border-gray-200 pb-12 mb-12">
          <h3 class="text-xl font-bold mb-6">Where you'll sleep</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-[800px]">
            <div class="p-6 border border-gray-200 rounded-2xl space-y-4">
              <div class="aspect-[3/2] overflow-hidden rounded-xl bg-gray-100">
                <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=600&q=80" class="object-cover w-full h-full" alt="Bedroom 1">
              </div>
              <div>
                <h5 class="font-bold">Bedroom 1</h5>
                <p class="text-sm text-tumphes-light-text">1 king bed</p>
              </div>
            </div>
            <div class="p-6 border border-gray-200 rounded-2xl space-y-4">
              <div class="aspect-[3/2] overflow-hidden rounded-xl bg-gray-100">
                <img src="https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=600&q=80" class="object-cover w-full h-full" alt="Bedroom 2">
              </div>
              <div>
                <h5 class="font-bold">Bedroom 2</h5>
                <p class="text-sm text-tumphes-light-text">2 queen beds</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Amenities -->
        <div class="pb-12">
          <h3 class="text-xl font-bold mb-6">What this place offers</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6">
            @php
              $iconMap = [
                  'CCTV' => 'fa-video',
                  'Parking' => 'fa-car',
                  'Elevator' => 'fa-arrow-up-from-bracket',
                  'Fans' => 'fa-fan',
                  'Water' => 'fa-faucet',
                  'Solar' => 'fa-solar-panel',
                  'Garbage' => 'fa-trash-alt',
                  'WiFi' => 'fa-wifi',
                  'Kitchen' => 'fa-utensils',
                  'TV' => 'fa-tv'
              ];
            @endphp
            @foreach($property->amenities->take(10) as $amenity)
              @php
                $icon = 'fa-check';
                foreach($iconMap as $key => $val) {
                  if(str_contains(strtolower($amenity->name), strtolower($key))) {
                    $icon = $val;
                    break;
                  }
                }
              @endphp
              <div class="flex items-center gap-4 text-tumphes-text">
                <div class="w-6 text-center">
                  <i class="fas {{ $icon }} text-xl text-gray-700"></i>
                </div>
                <span class="text-[16px]">{{ $amenity->name }}</span>
              </div>
            @endforeach
          </div>
          <button class="mt-10 border border-black px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition-colors">
            Show all {{ $property->amenities->count() }} amenities
          </button>
        </div>
      </div>

      <!-- Right Sidebar (Booking Widget) -->
      <div class="w-full lg:w-[460px]">
        <div class="free-cancel-tag flex items-center justify-between mb-4">
          <span>Prices include all fees</span>
          <i class="fas fa-tag text-tumphes-primary"></i>
        </div>

        <div class="airbnb-booking-card">
          <div class="booking-price-row">
            <b>KSh {{ number_format($property->monthly_rent / 30) }}</b>
            <span>/ night</span>
          </div>

          @auth
          <form method="post" action="{{ route('property.reserve.store', $property->id) }}" class="space-y-4">
            @csrf
            <div class="booking-inputs-box">
              <div class="inputs-row">
                <div class="input-col">
                  <label class="input-label" for="check_in">Check-in</label>
                  <input type="date" name="check_in" id="check_in" class="input-val w-full border-0 bg-transparent p-0 mt-1" value="{{ old('check_in', now()->addDay()->format('Y-m-d')) }}" required>
                </div>
                <div class="input-col">
                  <label class="input-label" for="check_out">Checkout</label>
                  <input type="date" name="check_out" id="check_out" class="input-val w-full border-0 bg-transparent p-0 mt-1" value="{{ old('check_out', now()->addDays(3)->format('Y-m-d')) }}" required>
                </div>
              </div>
              <div class="guest-input">
                <div class="w-full">
                  <label class="input-label" for="guests">Guests</label>
                  <select name="guests" id="guests" class="input-val w-full border-0 bg-transparent p-0 mt-1 font-semibold">
                    @for ($g = 1; $g <= 12; $g++)
                      <option value="{{ $g }}" @selected((int) old('guests', 1) === $g)>{{ $g }} guest{{ $g > 1 ? 's' : '' }}</option>
                    @endfor
                  </select>
                </div>
              </div>
            </div>
            <div>
              <label class="input-label text-tumphes-light-text" for="guest_message">Message (optional)</label>
              <textarea name="guest_message" id="guest_message" rows="2" class="w-full mt-1 text-sm border border-tumphes-border rounded-lg p-2" placeholder="Tell the host about your trip">{{ old('guest_message') }}</textarea>
            </div>
            @if ($errors->any())
              <div class="text-sm text-red-600">{{ $errors->first() }}</div>
            @endif
            <button type="submit" class="airbnb-reserve-btn">Reserve</button>
          </form>
          @else
          <div class="booking-inputs-box mb-4">
            <p class="text-sm text-tumphes-light-text px-3 py-2">Sign in to request a reservation.</p>
          </div>
          <a href="{{ route('login') }}" class="airbnb-reserve-btn airbnb-reserve-btn--link">Sign in to reserve</a>
          @endauth
          <p class="text-center text-sm text-tumphes-light-text mt-4">You won't be charged yet</p>
          
          <div class="mt-6 pt-6 border-t border-gray-200 flex flex-col gap-3 text-sm">
             <p class="text-tumphes-light-text">Estimated total is calculated from nightly rate × nights after you submit dates.</p>
          </div>
        </div>

        <div class="mt-6 text-center">
          <a href="#" class="text-tumphes-light-text underline text-sm flex items-center justify-center gap-2">
            <i class="fas fa-flag"></i> Report this listing
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection