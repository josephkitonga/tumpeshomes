@extends('admin.layouts.app')

@section('title', 'Locations')
@section('page-title', 'Locations Management')

@section('page-actions')
    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Add Location
    </a>
@endsection

@section('content')
<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.locations.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Search locations...">
            </div>
            
            <div class="col-md-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">All Types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search me-1"></i>
                    Filter
                </button>
                <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Locations Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            Locations 
            <span class="badge bg-secondary">{{ $locations->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($locations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Parent</th>
                            <th>Properties</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locations as $location)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $location->name }}</div>
                                    @if($location->latitude && $location->longitude)
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $location->latitude }}, {{ $location->longitude }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($location->type) }}</span>
                                </td>
                                <td>
                                    {{ $location->parent ? $location->parent->name : '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $location->properties_count }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $location->is_active ? 'success' : 'secondary' }}">
                                        {{ $location->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $location->created_at->format('M j, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.locations.show', $location) }}" 
                                           class="btn btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.locations.edit', $location) }}" 
                                           class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure you want to delete this location?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div class="pagination-info">
                    Showing {{ $locations->firstItem() ?? 0 }} to {{ $locations->lastItem() ?? 0 }} 
                    of {{ $locations->total() }} locations
                </div>
                <div>
                    {{ $locations->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-geo-alt text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">No Locations Found</h5>
                <p class="text-muted">Try adjusting your filters or add a new location.</p>
                <a href="{{ route('admin.locations.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Location
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 