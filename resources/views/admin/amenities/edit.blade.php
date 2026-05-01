@extends('admin.layouts.app')

@section('title', 'Edit Amenity')
@section('page-title', 'Edit Amenity: ' . $amenity->name)

@section('page-actions')
    <a href="{{ route('admin.amenities.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Amenities
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Amenity Information</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.amenities.update', $amenity) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $amenity->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="security" {{ old('category', $amenity->category) == 'security' ? 'selected' : '' }}>Security</option>
                            <option value="utilities" {{ old('category', $amenity->category) == 'utilities' ? 'selected' : '' }}>Utilities</option>
                            <option value="recreation" {{ old('category', $amenity->category) == 'recreation' ? 'selected' : '' }}>Recreation</option>
                            <option value="transport" {{ old('category', $amenity->category) == 'transport' ? 'selected' : '' }}>Transport</option>
                            <option value="convenience" {{ old('category', $amenity->category) == 'convenience' ? 'selected' : '' }}>Convenience</option>
                            <option value="other" {{ old('category', $amenity->category) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Bootstrap Icon)</label>
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" value="{{ old('icon', $amenity->icon) }}" 
                               placeholder="e.g., bi-shield-check">
                        <div class="form-text">Enter Bootstrap icon class (e.g., bi-shield-check, bi-wifi, bi-car-front)</div>
                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $amenity->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3" 
                          placeholder="Enter amenity description">{{ old('description', $amenity->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.amenities.index') }}" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Update Amenity
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 