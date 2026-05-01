@extends('layouts.app')

@section('content')
<div class="bg-white">
  <!-- Filter Bar -->
  <div class="sticky top-[80px] bg-white z-[900] border-b border-gray-200">
    <div class="container px-6 lg:px-12">
      <div class="filter-pills">
        <div class="filter-pill active">Type of place</div>
        <div class="filter-pill">Price</div>
        <div class="filter-pill">Rooms and bedrooms</div>
        <div class="filter-pill">Amenities</div>
        <div class="filter-pill ml-auto border-gray-300 font-bold">
           <i class="fas fa-sliders-h mr-2"></i> Filters
        </div>
      </div>
    </div>
  </div>

  <div class="container px-6 lg:px-12 py-8">
    <!-- Results Header -->
    <div class="mb-10">
      <p class="text-sm text-tumphes-light-text mb-1">{{ $properties->total() }} stays</p>
      <h1 class="text-3xl font-bold text-tumphes-text">Stays in {{ request('location') ?? 'Kenya' }}</h1>
    </div>

    <!-- Results Grid -->
    <div class="results-grid">
      @forelse($properties as $property)
      <a href="{{ route('property.details', $property->id) }}" class="booking-card group border-none shadow-none">
        <div class="booking-card-img-wrapper rounded-xl">
          @if($property->images->count() > 0)
            <img src="{{ $property->images->first()?->url ?? asset('assets/img/product-3/placeholder.jpg') }}" class="booking-card-img transition-transform duration-500 group-hover:scale-105" alt="{{ $property->title }}">
          @else
            <img src="{{ asset('assets/img/product-3/placeholder.jpg') }}" class="booking-card-img" alt="{{ $property->title }}">
          @endif
          <div class="heart-btn-circle">
            <i class="far fa-heart"></i>
          </div>
        </div>
        <div class="booking-card-body px-0 pt-3">
          <div class="flex justify-between items-start">
            <h3 class="booking-card-title truncate text-[15px] font-bold">{{ $property->location->name }}, Kenya</h3>
            <div class="flex items-center gap-1 text-sm font-light">
              <i class="fas fa-star text-[10px]"></i>
              <span>4.95</span>
            </div>
          </div>
          <p class="text-tumphes-light-text text-[15px]">Added {{ $property->created_at->diffForHumans() }}</p>
          <p class="text-tumphes-light-text text-[15px]">Available now</p>
          <div class="mt-2">
            <span class="font-bold text-[15px]">KSh {{ number_format($property->monthly_rent / 30) }}</span>
            <span class="font-light text-[15px]">night</span>
          </div>
        </div>
      </a>
      @empty
      <div class="col-span-full py-20 text-center">
        <div class="mb-6">
          <i class="fas fa-search text-5xl text-gray-200"></i>
        </div>
        <h2 class="text-2xl font-bold mb-2">No stays found</h2>
        <p class="text-tumphes-light-text">Try adjusting your filters or searching in a different area.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block px-8 py-3 border border-black rounded-lg font-bold hover:bg-gray-50 transition-colors">Clear all filters</a>
      </div>
      @endforelse
    </div>

    @if($properties->hasPages())
    <div class="flex justify-center mt-16 pb-20">
      {{ $properties->withQueryString()->links() }}
    </div>
    @endif
  </div>
</div>

<!-- Floating Map Button -->
<div class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[1000]">
  <button class="map-floating-btn">
    Show map <i class="fas fa-map"></i>
  </button>
</div>
@endsection