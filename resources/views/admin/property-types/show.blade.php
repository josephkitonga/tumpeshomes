@extends('admin.layouts.app')

@section('title', 'Property Type Details')
@section('page-title', 'Property Type: ' . $propertyType->name)

@section('page-actions')
    <a href="{{ route('admin.property-types.index') }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Property Types
    </a>
    <a href="{{ route('admin.property-types.edit', $propertyType) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i>
        Edit Property Type
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Property Type Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext">{{ $propertyType->name }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                @if($propertyType->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($propertyType->description)
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <p class="form-control-plaintext">{{ $propertyType->description }}</p>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Created</label>
                            <p class="form-control-plaintext">{{ $propertyType->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Updated</label>
                            <p class="form-control-plaintext">{{ $propertyType->updated_at->format('M d, Y h:i A') }}</p>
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
                    <span>Properties</span>
                    <span class="badge bg-primary rounded-pill">{{ $propertyType->properties_count ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.property-types.edit', $propertyType) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        Edit Property Type
                    </a>
                    @if($propertyType->is_active)
                        <button class="btn btn-outline-warning btn-sm" onclick="toggleStatus({{ $propertyType->id }}, false)">
                            <i class="bi bi-pause-circle me-1"></i>
                            Deactivate
                        </button>
                    @else
                        <button class="btn btn-outline-success btn-sm" onclick="toggleStatus({{ $propertyType->id }}, true)">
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
    if (confirm('Are you sure you want to ' + (status ? 'activate' : 'deactivate') + ' this property type?')) {
        // You can implement AJAX status toggle here
        console.log('Toggle status for property type ' + id + ' to ' + status);
    }
}
</script>
@endpush
@endsection 