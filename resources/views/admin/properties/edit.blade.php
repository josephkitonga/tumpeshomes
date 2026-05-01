@extends('admin.layouts.app')

@section('title', 'Edit Property')
@section('page-title', 'Edit Property: ' . $property->title)

@section('page-actions')
    <div class="btn-group" role="group">
        <a href="{{ route('admin.properties.show', $property) }}" class="btn btn-outline-primary">
            <i class="bi bi-eye me-1"></i>
            View Property
        </a>
        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Properties
        </a>
    </div>
@endsection

@section('content')
<form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="title" class="form-label">Property Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $property->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="property_type_id" class="form-label">Property Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('property_type_id') is-invalid @enderror" 
                                    id="property_type_id" name="property_type_id" required>
                                <option value="">Select Property Type</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('property_type_id', $property->property_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('property_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                            <select class="form-select @error('location_id') is-invalid @enderror" 
                                    id="location_id" name="location_id" required>
                                <option value="">Select Location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id', $property->location_id) == $location->id ? 'selected' : '' }}>
                                        {{ $location->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                   id="address" name="address" value="{{ old('address', $property->address) }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" required>{{ old('description', $property->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Property Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="bedrooms" class="form-label">Bedrooms <span class="text-danger">*</span></label>
                            <select class="form-select @error('bedrooms') is-invalid @enderror" 
                                    id="bedrooms" name="bedrooms" required>
                                @for($i = 0; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ old('bedrooms', $property->bedrooms) == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 0 ? '(Studio)' : ($i == 1 ? 'Bedroom' : 'Bedrooms') }}
                                    </option>
                                @endfor
                            </select>
                            @error('bedrooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="bathrooms" class="form-label">Bathrooms <span class="text-danger">*</span></label>
                            <select class="form-select @error('bathrooms') is-invalid @enderror" 
                                    id="bathrooms" name="bathrooms" required>
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ old('bathrooms', $property->bathrooms) == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ $i == 1 ? 'Bathroom' : 'Bathrooms' }}
                                    </option>
                                @endfor
                            </select>
                            @error('bathrooms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="area_sqft" class="form-label">Area (sq ft)</label>
                            <input type="number" class="form-control @error('area_sqft') is-invalid @enderror" 
                                   id="area_sqft" name="area_sqft" value="{{ old('area_sqft', $property->area_sqft) }}" min="0">
                            @error('area_sqft')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="furnished_status" class="form-label">Furnished Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('furnished_status') is-invalid @enderror" 
                                    id="furnished_status" name="furnished_status" required>
                                <option value="unfurnished" {{ old('furnished_status', $property->furnished_status) == 'unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                                <option value="semi-furnished" {{ old('furnished_status', $property->furnished_status) == 'semi-furnished' ? 'selected' : '' }}>Semi-furnished</option>
                                <option value="furnished" {{ old('furnished_status', $property->furnished_status) == 'furnished' ? 'selected' : '' }}>Furnished</option>
                            </select>
                            @error('furnished_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="floor_number" class="form-label">Floor Number</label>
                            <input type="number" class="form-control @error('floor_number') is-invalid @enderror" 
                                   id="floor_number" name="floor_number" value="{{ old('floor_number', $property->floor_number) }}" min="0">
                            @error('floor_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="total_floors" class="form-label">Total Floors</label>
                            <input type="number" class="form-control @error('total_floors') is-invalid @enderror" 
                                   id="total_floors" name="total_floors" value="{{ old('total_floors', $property->total_floors) }}" min="1">
                            @error('total_floors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="year_built" class="form-label">Year Built</label>
                            <input type="number" class="form-control @error('year_built') is-invalid @enderror" 
                                   id="year_built" name="year_built" value="{{ old('year_built', $property->year_built) }}" 
                                   min="1900" max="{{ date('Y') + 5 }}">
                            @error('year_built')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Amenities -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Amenities</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($amenities->groupBy('category') as $category => $categoryAmenities)
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary">{{ ucfirst($category) }}</h6>
                                @foreach($categoryAmenities as $amenity)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="amenity_{{ $amenity->id }}" 
                                               name="amenities[]" value="{{ $amenity->id }}"
                                               {{ in_array($amenity->id, old('amenities', $property->amenities->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="amenity_{{ $amenity->id }}">
                                            <i class="{{ $amenity->icon }} me-1"></i>
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Existing Images -->
            @if($property->images->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Current Images</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($property->images as $image)
                            <div class="col-md-3 mb-3">
                                <div class="position-relative">
                                    <img src="{{ $image->thumbnail_url }}" class="img-thumbnail" alt="{{ $image->alt_text }}">
                                    @if($image->is_primary)
                                        <span class="badge bg-primary position-absolute top-0 start-0 m-1">Primary</span>
                                    @endif
                                    <div class="form-check position-absolute bottom-0 end-0 m-1">
                                        <input class="form-check-input bg-danger" type="checkbox" 
                                               name="remove_images[]" value="{{ $image->id }}"
                                               id="remove_image_{{ $image->id }}">
                                        <label class="form-check-label text-white small" for="remove_image_{{ $image->id }}">
                                            Remove
                                        </label>
                                    </div>
                                </div>
                                <div class="small text-muted mt-1">{{ $image->original_filename }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Add New Images -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Add New Images</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="new_images" class="form-label">Upload New Images</label>
                        <input type="file" class="form-control @error('new_images.*') is-invalid @enderror" 
                               id="new_images" name="new_images[]" multiple accept="image/*">
                        <div class="form-text">You can select multiple images. Maximum 5MB per image.</div>
                        @error('new_images.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Pricing -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Pricing</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="monthly_rent" class="form-label">Monthly Rent (KSh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('monthly_rent') is-invalid @enderror" 
                               id="monthly_rent" name="monthly_rent" value="{{ old('monthly_rent', $property->monthly_rent) }}" 
                               min="0" step="0.01" required>
                        @error('monthly_rent')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="deposit" class="form-label">Deposit (KSh)</label>
                        <input type="number" class="form-control @error('deposit') is-invalid @enderror" 
                               id="deposit" name="deposit" value="{{ old('deposit', $property->deposit) }}" 
                               min="0" step="0.01">
                        @error('deposit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="service_charge" class="form-label">Service Charge (KSh)</label>
                        <input type="number" class="form-control @error('service_charge') is-invalid @enderror" 
                               id="service_charge" name="service_charge" value="{{ old('service_charge', $property->service_charge) }}" 
                               min="0" step="0.01">
                        @error('service_charge')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_negotiable" 
                               name="is_negotiable" value="1" {{ old('is_negotiable', $property->is_negotiable) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_negotiable">
                            Price is negotiable
                        </label>
                    </div>
                </div>
            </div>

            <!-- Status & Availability -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Status & Availability</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Property Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="draft" {{ old('status', $property->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="maintenance" {{ old('status', $property->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="available_from" class="form-label">Available From</label>
                        <input type="date" class="form-control @error('available_from') is-invalid @enderror" 
                               id="available_from" name="available_from" 
                               value="{{ old('available_from', $property->available_from ? $property->available_from->format('Y-m-d') : '') }}">
                        @error('available_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_featured" 
                               name="is_featured" value="1" {{ old('is_featured', $property->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">
                            Feature this property
                        </label>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="contact_name" class="form-label">Contact Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('contact_name') is-invalid @enderror" 
                               id="contact_name" name="contact_name" value="{{ old('contact_name', $property->contact_name) }}" required>
                        @error('contact_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contact_phone" class="form-label">Contact Phone <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('contact_phone') is-invalid @enderror" 
                               id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $property->contact_phone) }}" required>
                        @error('contact_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                               id="contact_email" name="contact_email" value="{{ old('contact_email', $property->contact_email) }}">
                        @error('contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="contact_type" class="form-label">Contact Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('contact_type') is-invalid @enderror" 
                                id="contact_type" name="contact_type" required>
                            <option value="owner" {{ old('contact_type', $property->contact_type) == 'owner' ? 'selected' : '' }}>Owner</option>
                            <option value="agent" {{ old('contact_type', $property->contact_type) == 'agent' ? 'selected' : '' }}>Agent</option>
                        </select>
                        @error('contact_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Hidden Field -->
            <input type="hidden" name="currency" value="KSH">

            <!-- Submit Button -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i>
                        Update Property
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Preview uploaded images
document.getElementById('new_images').addEventListener('change', function(e) {
    const files = e.target.files;
    const previewContainer = document.getElementById('image-preview');
    
    if (previewContainer) {
        previewContainer.innerHTML = '';
    }
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (!document.getElementById('image-preview')) {
                    const preview = document.createElement('div');
                    preview.id = 'image-preview';
                    preview.className = 'row mt-3';
                    document.querySelector('#new_images').parentNode.appendChild(preview);
                }
                
                const col = document.createElement('div');
                col.className = 'col-md-3 mb-2';
                col.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="height: 100px; object-fit: cover;">`;
                document.getElementById('image-preview').appendChild(col);
            };
            reader.readAsDataURL(file);
        }
    }
});

// Handle remove image checkboxes
document.querySelectorAll('input[name="remove_images[]"]').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        const imageContainer = this.closest('.col-md-3');
        if (this.checked) {
            imageContainer.style.opacity = '0.5';
            imageContainer.style.textDecoration = 'line-through';
        } else {
            imageContainer.style.opacity = '1';
            imageContainer.style.textDecoration = 'none';
        }
    });
});
</script>
@endpush 