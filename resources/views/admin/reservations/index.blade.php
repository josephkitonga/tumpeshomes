@extends('admin.layouts.app')

@section('title', 'Reservations')
@section('page-title', 'Reservations')

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Reference</th>
            <th>Guest</th>
            <th>Property</th>
            <th>Dates</th>
            <th>Guests</th>
            <th>Total</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($reservations as $reservation)
            <tr>
              <td class="font-monospace">{{ $reservation->reference }}</td>
              <td>{{ $reservation->user->name }}<br><small class="text-muted">{{ $reservation->user->email }}</small></td>
              <td>{{ Str::limit($reservation->property->title, 40) }}</td>
              <td>
                <small>{{ $reservation->check_in->format('Y-m-d') }} → {{ $reservation->check_out->format('Y-m-d') }}</small>
              </td>
              <td>{{ $reservation->guests }}</td>
              <td>{{ $reservation->currency }} {{ number_format($reservation->total_amount, 0) }}</td>
              <td><span class="badge bg-secondary text-capitalize">{{ $reservation->status }}</span></td>
              <td>
                <form method="post" action="{{ route('admin.reservations.update', $reservation) }}" class="d-flex gap-1 align-items-center">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="form-select form-select-sm" style="width: 120px;">
                    <option value="pending" @selected($reservation->status === 'pending')>Pending</option>
                    <option value="confirmed" @selected($reservation->status === 'confirmed')>Confirmed</option>
                    <option value="cancelled" @selected($reservation->status === 'cancelled')>Cancelled</option>
                  </select>
                  <button type="submit" class="btn btn-sm btn-primary">Save</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    {{ $reservations->links() }}
  </div>
</div>
@endsection
