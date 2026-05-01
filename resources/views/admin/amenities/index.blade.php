@extends('admin.layouts.app')

@section('title', 'Amenities')
@section('page-title', 'Amenities Management')

@section('page-actions')
    <a href="{{ route('admin.amenities.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Add Amenity
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            Amenities 
            <span class="badge bg-secondary">{{ $amenities->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($amenities->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Icon</th>
                            <th>Properties</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($amenities as $amenity)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $amenity->name }}</div>
                                    @if($amenity->description)
                                        <small class="text-muted">{{ Str::limit($amenity->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($amenity->category) }}</span>
                                </td>
                                <td>
                                    @if($amenity->icon)
                                        <i class="bi bi-{{ $amenity->icon }}"></i>
                                        <small class="text-muted ms-1">{{ $amenity->icon }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $amenity->properties_count }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $amenity->is_active ? 'success' : 'secondary' }}">
                                        {{ $amenity->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $amenity->created_at->format('M j, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.amenities.show', $amenity) }}" 
                                           class="btn btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.amenities.edit', $amenity) }}" 
                                           class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure?')">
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
            
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div class="pagination-info">
                    Showing {{ $amenities->firstItem() ?? 0 }} to {{ $amenities->lastItem() ?? 0 }} 
                    of {{ $amenities->total() }} amenities
                </div>
                <div>
                    {{ $amenities->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-star text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">No Amenities Found</h5>
                <p class="text-muted">Add a new amenity to get started.</p>
                <a href="{{ route('admin.amenities.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Amenity
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 