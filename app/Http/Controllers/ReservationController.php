<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Auth::user()
            ->reservations()
            ->with(['property.location', 'property.images' => fn ($q) => $q->primary()])
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function store(Request $request, int $id)
    {
        $property = Property::query()->available()->findOrFail($id);

        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'guest_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $checkIn = \Carbon\Carbon::parse($validated['check_in'])->startOfDay();
        $checkOut = \Carbon\Carbon::parse($validated['check_out'])->startOfDay();
        $nights = max(1, $checkIn->diffInDays($checkOut));
        $nightly = (float) $property->monthly_rent / 30;
        $total = round($nightly * $nights, 2);

        Reservation::create([
            'property_id' => $property->id,
            'user_id' => Auth::id(),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $validated['guests'],
            'total_amount' => $total,
            'currency' => $property->currency === 'KSH' ? 'KES' : $property->currency,
            'status' => 'pending',
            'guest_message' => $validated['guest_message'] ?? null,
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservation request submitted. Reference will appear in your list.');
    }
}
