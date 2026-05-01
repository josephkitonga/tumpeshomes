@extends('admin.layouts.app')

@section('title', 'Amenity Details')
@section('page-title', 'Amenity: ' . $amenity->name)

@section('page-actions')
    <a href="{{ route('admin.amenities.index') }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Amenities
    </a>
    <a href="{{ route('admin.amenities.edit', $amenity) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i>
        Edit Amenity
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 d-flex align-items-center">
                    @if($amenity->icon)
                        <i class="bi {{ $amenity->icon }} me-2"></i>
                    @endif
                    Amenity Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext d-flex align-items-center">
                                @if($amenity->icon)
                                    <i class="bi {{ $amenity->icon }} me-2 text-primary"></i>
                                @endif
                                {{ $amenity->name }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info">{{ ucfirst($amenity->category) }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Icon</label>
                            <p class="form-control-plaintext">
                                @if($amenity->icon)
                                    <code>{{ $amenity->icon }}</code>
                                    <i class="bi {{ $amenity->icon }} ms-2 text-primary"></i>
                                @else
                                    <span class="text-muted">No icon</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                @if($amenity->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($amenity->description)
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <p class="form-control-plaintext">{{ $amenity->description }}</p>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Created</label>
                            <p class="form-control-plaintext">{{ $amenity->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Updated</label>
                            <p class="form-control-plaintext">{{ $amenity->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Statistics</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Properties Using</span>
                    <span class="badge bg-primary rounded-pill">{{ $amenity->properties_count ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Category Info</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    @php
                        $categoryColors = [
                            'security' => 'text-success',
                            'utilities' => 'text-primary',
                            'recreation' => 'text-warning',
                            'transport' => 'text-info',
                            'convenience' => 'text-secondary',
                            'other' => 'text-muted'
                        ];
                        $categoryIcons = [
                            'security' => 'bi-shield-check',
                            'utilities' => 'bi-lightning-charge',
                            'recreation' => 'bi-controller',
                            'transport' => 'bi-car-front',
                            'convenience' => 'bi-bag-check',
                            'other' => 'bi-three-dots'
                        ];
                    @endphp
                    <i class="bi {{ $categoryIcons[$amenity->category] ?? 'bi-three-dots' }} {{ $categoryColors[$amenity->category] ?? 'text-muted' }}" style="font-size: 2rem;"></i>
                    <h6 class="mt-2">{{ ucfirst($amenity->category) }}</h6>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.amenities.edit', $amenity) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        Edit Amenity
                    </a>
                    @if($amenity->is_active)
                        <button class="btn btn-outline-warning btn-sm" onclick="toggleStatus({{ $amenity->id }}, false)">
                            <i class="bi bi-pause-circle me-1"></i>
                            Deactivate
                        </button>
                    @else
                        <button class="btn btn-outline-success btn-sm" onclick="toggleStatus({{ $amenity->id }}, true)">
                            <i class="bi bi-play-circle me-1"></i>
                            Activate
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleStatus(id, status) {
    if (confirm('Are you sure you want to ' + (status ? 'activate' : 'deactivate') + ' this amenity?')) {
        // You can implement AJAX status toggle here
        console.log('Toggle status for amenity ' + id + ' to ' + status);
    }
}
</script>
@endpush
@endsection 