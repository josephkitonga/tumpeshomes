@extends('layouts.app')

@section('content')
<div class="bg-white">
  <div class="container py-10">
    <p class="text-sm text-tumphes-light-text mb-1">{{ $properties->total() }} stays</p>
    <h1 class="text-3xl font-bold text-tumphes-text mb-8">Browse all listings</h1>

    <div class="tumphes-featured-grid">
      @forelse($properties as $property)
      <a href="{{ route('property.details', $property->id) }}" class="booking-card">
        <div class="booking-card-img-wrapper">
          @if($property->images->count() > 0)
            <img src="{{ $property->images->first()->url }}" class="booking-card-img" alt="{{ $property->title }}">
          @else
            <img src="{{ asset('assets/img/product-3/placeholder.jpg') }}" class="booking-card-img" alt="{{ $property->title }}">
          @endif
          <div class="heart-btn-circle">
            <i class="far fa-heart"></i>
          </div>
        </div>
        <div class="booking-card-body">
          <div class="property-type-tag">
            {{ $property->propertyType->name ?? 'Stay' }}
          </div>
          <h3 class="booking-card-title truncate">{{ $property->title }}</h3>
          <p class="booking-card-location">{{ $property->location->name }}, Kenya</p>
          <div class="booking-card-price-container">
            <span class="price-label-gray">From</span>
            <span class="price-value-bold">KES {{ number_format($property->monthly_rent / 30) }}</span>
            <span class="price-label-gray">/ night</span>
          </div>
        </div>
      </a>
      @empty
      <p class="text-tumphes-light-text col-span-full">No listings yet.</p>
      @endforelse
    </div>

    <div class="mt-10">
      {{ $properties->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
