@extends('admin.layouts.app')

@section('title', 'Properties')
@section('page-title', 'Properties Management')

@section('page-actions')
    <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Add Property
    </a>
@endsection

@section('content')
<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.properties.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Title, address, description...">
            </div>
            
            <div class="col-md-2">
                <label for="property_type_id" class="form-label">Property Type</label>
                <select class="form-select" id="property_type_id" name="property_type_id">
                    <option value="">All Types</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" {{ request('property_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="location_id" class="form-label">Location</label>
                <select class="form-select" id="location_id" name="location_id">
                    <option value="">All Locations</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-1">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <select class="form-select" id="bedrooms" name="bedrooms">
                    <option value="">Any</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ request('bedrooms') == $i ? 'selected' : '' }}>
                            {{ $i }}{{ $i == 5 ? '+' : '' }}
                        </option>
                    @endfor
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="is_featured" class="form-label">Featured</label>
                <select class="form-select" id="is_featured" name="is_featured">
                    <option value="">All</option>
                    <option value="1" {{ request('is_featured') == '1' ? 'selected' : '' }}>Featured</option>
                    <option value="0" {{ request('is_featured') == '0' ? 'selected' : '' }}>Not Featured</option>
                </select>
            </div>
            
            <div class="col-12">
                <div class="row g-2">
                    <div class="col-md-2">
                        <label for="min_price" class="form-label">Min Price (KSh)</label>
                        <input type="number" class="form-control" id="min_price" name="min_price" 
                               value="{{ request('min_price') }}" placeholder="0">
                    </div>
                    <div class="col-md-2">
                        <label for="max_price" class="form-label">Max Price (KSh)</label>
                        <input type="number" class="form-control" id="max_price" name="max_price" 
                               value="{{ request('max_price') }}" placeholder="1000000">
                    </div>
                    <div class="col-md-2">
                        <label for="sort_by" class="form-label">Sort By</label>
                        <select class="form-select" id="sort_by" name="sort_by">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                            <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                            <option value="monthly_rent" {{ request('sort_by') == 'monthly_rent' ? 'selected' : '' }}>Price</option>
                            <option value="views_count" {{ request('sort_by') == 'views_count' ? 'selected' : '' }}>Views</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="sort_order" class="form-label">Order</label>
                        <select class="form-select" id="sort_order" name="sort_order">
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>
                        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Actions -->
@if($properties->count() > 0)
<div class="card mb-4">
    <div class="card-body">
        <form id="bulk-action-form" method="POST" action="{{ route('admin.properties.bulk-action') }}">
            @csrf
            <div class="row align-items-center">
                <div class="col-md-3">
                    <select class="form-select" name="action" required>
                        <option value="">Select Action</option>
                        <option value="feature">Mark as Featured</option>
                        <option value="unfeature">Remove Featured</option>
                        <option value="available">Set Available</option>
                        <option value="rented">Set Rented</option>
                        <option value="maintenance">Set Maintenance</option>
                        <option value="draft">Set Draft</option>
                        <option value="delete" class="text-danger">Delete Selected</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-warning" onclick="return confirmBulkAction()">
                        <i class="bi bi-lightning me-1"></i>
                        Apply to Selected
                    </button>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        <span id="selected-count">0</span> properties selected
                    </small>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Properties Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            Properties 
            <span class="badge bg-secondary">{{ $properties->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($properties->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="30">
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <th>Property</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Price</th>
                            <th>Bedrooms</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                            <tr>
                                <td>
                                    <input type="checkbox" name="properties[]" value="{{ $property->id }}" 
                                           class="form-check-input property-checkbox">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($property->images->count() > 0)
                                            <img src="{{ $property->images->first()->thumbnail_url }}" 
                                                 alt="{{ $property->title }}" 
                                                 class="rounded me-2" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ Str::limit($property->title, 30) }}</div>
                                            <small class="text-muted">{{ Str::limit($property->address, 40) }}</small>
                                            @if($property->is_featured)
                                                <span class="badge bg-warning text-dark ms-1">
                                                    <i class="bi bi-star-fill"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $property->propertyType->name }}</td>
                                <td>{{ $property->location->name }}</td>
                                <td>{{ $property->formatted_rent }}</td>
                                <td>{{ $property->bedrooms }}</td>
                                <td>
                                    <span class="badge bg-{{ $property->status === 'available' ? 'success' : ($property->status === 'rented' ? 'info' : ($property->status === 'maintenance' ? 'warning' : 'secondary')) }}">
                                        {{ ucfirst($property->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ number_format($property->views_count) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $property->created_at->format('M j, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.properties.show', $property) }}" 
                                           class="btn btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.properties.edit', $property) }}" 
                                           class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.properties.toggle-featured', $property) }}" 
                                              class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning" 
                                                    title="{{ $property->is_featured ? 'Remove Featured' : 'Make Featured' }}">
                                                <i class="bi bi-star{{ $property->is_featured ? '-fill' : '' }}"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure you want to delete this property?')">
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
                    Showing {{ $properties->firstItem() ?? 0 }} to {{ $properties->lastItem() ?? 0 }} 
                    of {{ $properties->total() }} properties
                </div>
                <div>
                    {{ $properties->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">No Properties Found</h5>
                <p class="text-muted">Try adjusting your filters or add a new property.</p>
                <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Property
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const propertyCheckboxes = document.querySelectorAll('.property-checkbox');
    const selectedCountSpan = document.getElementById('selected-count');
    const bulkActionForm = document.getElementById('bulk-action-form');

    // Select all functionality
    selectAllCheckbox.addEventListener('change', function() {
        propertyCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Individual checkbox change
    propertyCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            
            // Update select all checkbox state
            const checkedCount = document.querySelectorAll('.property-checkbox:checked').length;
            selectAllCheckbox.checked = checkedCount === propertyCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < propertyCheckboxes.length;
        });
    });

    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.property-checkbox:checked').length;
        selectedCountSpan.textContent = checkedCount;
    }

    // Add selected property IDs to bulk action form
    if (bulkActionForm) {
        bulkActionForm.addEventListener('submit', function(e) {
            const checkedBoxes = document.querySelectorAll('.property-checkbox:checked');
            
            if (checkedBoxes.length === 0) {
                e.preventDefault();
                alert('Please select at least one property.');
                return false;
            }

            // Remove existing hidden inputs
            const existingInputs = bulkActionForm.querySelectorAll('input[name="properties[]"]');
            existingInputs.forEach(input => input.remove());

            // Add selected property IDs
            checkedBoxes.forEach(checkbox => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'properties[]';
                hiddenInput.value = checkbox.value;
                bulkActionForm.appendChild(hiddenInput);
            });
        });
    }
});

function confirmBulkAction() {
    const action = document.querySelector('select[name="action"]').value;
    const checkedCount = document.querySelectorAll('.property-checkbox:checked').length;
    
    if (checkedCount === 0) {
        alert('Please select at least one property.');
        return false;
    }
    
    if (action === 'delete') {
        return confirm(`Are you sure you want to delete ${checkedCount} selected properties? This action cannot be undone.`);
    }
    
    return confirm(`Are you sure you want to apply this action to ${checkedCount} selected properties?`);
}
</script>
@endpush 