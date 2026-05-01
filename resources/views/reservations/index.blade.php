@extends('layouts.app')

@section('content')
<div class="container py-12 max-w-3xl mx-auto">
  <h1 class="text-2xl font-bold text-tumphes-text mb-2">My reservations</h1>
  <p class="text-sm text-tumphes-light-text mb-8">Requests you have submitted from property pages.</p>

  @if (session('success'))
    <div class="mb-6 text-sm text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">{{ session('success') }}</div>
  @endif

  <div class="space-y-4">
    @forelse($reservations as $reservation)
      <div class="border border-tumphes-border rounded-xl p-5 bg-white shadow-sm">
        <div class="flex flex-wrap justify-between gap-2 mb-2">
          <span class="text-xs font-bold uppercase tracking-wider text-tumphes-light-text">Reference</span>
          <span class="font-mono font-semibold text-tumphes-text">{{ $reservation->reference }}</span>
        </div>
        <h2 class="text-lg font-bold text-tumphes-text">
          <a href="{{ route('property.details', $reservation->property->id) }}" class="hover:underline">
            {{ $reservation->property->title }}
          </a>
        </h2>
        <p class="text-sm text-tumphes-light-text">{{ $reservation->property->location->name }}, Kenya</p>
        <div class="mt-3 flex flex-wrap gap-4 text-sm text-tumphes-text">
          <span><strong>Check-in</strong> {{ $reservation->check_in->format('M j, Y') }}</span>
          <span><strong>Checkout</strong> {{ $reservation->check_out->format('M j, Y') }}</span>
          <span><strong>Guests</strong> {{ $reservation->guests }}</span>
        </div>
        <div class="mt-3 flex flex-wrap justify-between items-center gap-2">
          <span class="text-sm capitalize px-2 py-1 rounded bg-gray-100 text-tumphes-text">{{ $reservation->status }}</span>
          <span class="font-bold">{{ $reservation->currency }} {{ number_format($reservation->total_amount, 0) }}</span>
        </div>
      </div>
    @empty
      <p class="text-tumphes-light-text">You have no reservations yet. Browse <a href="{{ route('stays') }}" class="text-tumphes-primary underline">all stays</a> to book.</p>
    @endforelse
  </div>

  <div class="mt-8">
    {{ $reservations->links() }}
  </div>
</div>
@endsection
