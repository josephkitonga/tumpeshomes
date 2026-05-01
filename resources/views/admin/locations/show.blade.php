@extends('admin.layouts.app')

@section('title', 'Location Details')
@section('page-title', 'Location: ' . $location->name)

@section('page-actions')
    <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Locations
    </a>
    <a href="{{ route('admin.locations.edit', $location) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i>
        Edit Location
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Location Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <p class="form-control-plaintext">{{ $location->name }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Type</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-primary">{{ ucfirst($location->type) }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Parent Location</label>
                            <p class="form-control-plaintext">
                                @if($location->parent)
                                    {{ $location->parent->name }} ({{ ucfirst($location->parent->type) }})
                                @else
                                    <span class="text-muted">No parent location</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                @if($location->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($location->latitude && $location->longitude)
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Latitude</label>
                            <p class="form-control-plaintext">{{ $location->latitude }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Longitude</label>
                            <p class="form-control-plaintext">{{ $location->longitude }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Created</label>
                            <p class="form-control-plaintext">{{ $location->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Updated</label>
                            <p class="form-control-plaintext">{{ $location->updated_at->format('M d, Y h:i A') }}</p>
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
                    <span class="badge bg-primary rounded-pill">{{ $location->properties_count ?? 0 }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Child Locations</span>
                    <span class="badge bg-secondary rounded-pill">{{ $location->children->count() }}</span>
                </div>
            </div>
        </div>

        @if($location->children->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Child Locations</h6>
            </div>
            <div class="card-body">
                @foreach($location->children as $child)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <a href="{{ route('admin.locations.show', $child) }}" class="text-decoration-none">
                            {{ $child->name }}
                        </a>
                        <br>
                        <small class="text-muted">{{ ucfirst($child->type) }}</small>
                    </div>
                    <span class="badge bg-light text-dark">{{ $child->properties_count ?? 0 }} properties</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection 