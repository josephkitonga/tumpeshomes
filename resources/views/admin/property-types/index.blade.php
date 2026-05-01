@extends('admin.layouts.app')

@section('title', 'Property Types')
@section('page-title', 'Property Types Management')

@section('page-actions')
    <a href="{{ route('admin.property-types.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Add Property Type
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            Property Types 
            <span class="badge bg-secondary">{{ $propertyTypes->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($propertyTypes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Properties</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($propertyTypes as $propertyType)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $propertyType->name }}</div>
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($propertyType->description, 50) ?: '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $propertyType->properties_count }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $propertyType->is_active ? 'success' : 'secondary' }}">
                                        {{ $propertyType->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $propertyType->created_at->format('M j, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.property-types.show', $propertyType) }}" 
                                           class="btn btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.property-types.edit', $propertyType) }}" 
                                           class="btn btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.property-types.destroy', $propertyType) }}" 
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
                    Showing {{ $propertyTypes->firstItem() ?? 0 }} to {{ $propertyTypes->lastItem() ?? 0 }} 
                    of {{ $propertyTypes->total() }} property types
                </div>
                <div>
                    {{ $propertyTypes->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-tags text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">No Property Types Found</h5>
                <p class="text-muted">Add a new property type to get started.</p>
                <a href="{{ route('admin.property-types.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Property Type
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 