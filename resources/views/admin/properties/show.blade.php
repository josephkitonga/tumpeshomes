@extends('admin.layouts.app')

@section('title', 'Property Details')
@section('page-title', $property->title)

@section('page-actions')
    <div class="btn-group" role="group">
        <a href="{{ route('admin.properties.edit', $property) }}" class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i>
            Edit Property
        </a>
        <form method="POST" action="{{ route('admin.properties.toggle-featured', $property) }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-{{ $property->is_featured ? 'warning' : 'outline-warning' }}">
                <i class="bi bi-star{{ $property->is_featured ? '-fill' : '' }} me-1"></i>
                {{ $property->is_featured ? 'Remove Featured' : 'Make Featured' }}
            </button>
        </form>
        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to List
        </a>
    </div>
@endsection

@section('content')
<div class="row">
    <!-- Property Images -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Property Images</h5>
            </div>
            <div class="card-body">
                @if($property->images->count() > 0)
                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($property->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ $image->url }}" class="d-block w-100" alt="{{ $image->alt_text }}" 
                                         style="height: 400px; object-fit: cover;">
                                    @if($image->caption)
                                        <div class="carousel-caption d-none d-md-block">
                                            <p>{{ $image->caption }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($property->images->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>
                    
                    <!-- Image Thumbnails -->
                    <div class="row mt-3">
                        @foreach($property->images as $image)
                            <div class="col-md-2 mb-2">
                                <img src="{{ $image->thumbnail_url }}" class="img-thumbnail" alt="{{ $image->alt_text }}">
                                @if($image->is_primary)
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-1">Primary</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-muted">No Images</h5>
                        <p class="text-muted">No images have been uploaded for this property.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Property Description -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Description</h5>
            </div>
            <div class="card-body">
                <p>{{ $property->description }}</p>
            </div>
        </div>

        <!-- Amenities -->
        @if($property->amenities->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Amenities</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($property->amenities->groupBy('category') as $category => $amenities)
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">{{ ucfirst($category) }}</h6>
                            @foreach($amenities as $amenity)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="{{ $amenity->icon }} me-2 text-success"></i>
                                    <span>{{ $amenity->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Property Details Sidebar -->
    <div class="col-lg-4">
        <!-- Basic Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Property Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td>{{ $property->propertyType->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Location:</strong></td>
                        <td>{{ $property->location->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td>{{ $property->address }}</td>
                    </tr>
                    <tr>
                        <td><strong>Monthly Rent:</strong></td>
                        <td class="text-success fw-bold">{{ $property->formatted_rent }}</td>
                    </tr>
                    @if($property->deposit)
                    <tr>
                        <td><strong>Deposit:</strong></td>
                        <td>{{ $property->currency }} {{ number_format($property->deposit) }}</td>
                    </tr>
                    @endif
                    @if($property->service_charge)
                    <tr>
                        <td><strong>Service Charge:</strong></td>
                        <td>{{ $property->currency }} {{ number_format($property->service_charge) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Bedrooms:</strong></td>
                        <td>{{ $property->bedrooms }}</td>
                    </tr>
                    <tr>
                        <td><strong>Bathrooms:</strong></td>
                        <td>{{ $property->bathrooms }}</td>
                    </tr>
                    @if($property->area_sqft)
                    <tr>
                        <td><strong>Area:</strong></td>
                        <td>{{ number_format($property->area_sqft) }} sq ft</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Furnished:</strong></td>
                        <td>{{ ucfirst(str_replace('-', ' ', $property->furnished_status)) }}</td>
                    </tr>
                    @if($property->floor_number)
                    <tr>
                        <td><strong>Floor:</strong></td>
                        <td>{{ $property->floor_number }}{{ $property->total_floors ? ' of ' . $property->total_floors : '' }}</td>
                    </tr>
                    @endif
                    @if($property->year_built)
                    <tr>
                        <td><strong>Year Built:</strong></td>
                        <td>{{ $property->year_built }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Status & Availability -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Status & Availability</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-{{ $property->status === 'available' ? 'success' : ($property->status === 'rented' ? 'info' : ($property->status === 'maintenance' ? 'warning' : 'secondary')) }} fs-6">
                        {{ ucfirst($property->status) }}
                    </span>
                    @if($property->is_featured)
                        <span class="badge bg-warning text-dark fs-6 ms-2">
                            <i class="bi bi-star-fill"></i> Featured
                        </span>
                    @endif
                    @if($property->is_negotiable)
                        <span class="badge bg-info fs-6 ms-2">Negotiable</span>
                    @endif
                </div>
                @if($property->available_from)
                    <p><strong>Available From:</strong> {{ $property->available_from->format('M j, Y') }}</p>
                @endif
                <p><strong>Views:</strong> {{ number_format($property->views_count) }}</p>
                @if($property->last_viewed_at)
                    <p><strong>Last Viewed:</strong> {{ $property->last_viewed_at->diffForHumans() }}</p>
                @endif
            </div>
        </div>

        <!-- Contact Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Contact Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $property->contact_name }}</p>
                <p><strong>Phone:</strong> {{ $property->contact_phone }}</p>
                @if($property->contact_email)
                    <p><strong>Email:</strong> {{ $property->contact_email }}</p>
                @endif
                <p><strong>Type:</strong> {{ ucfirst($property->contact_type) }}</p>
            </div>
        </div>

        <!-- Management Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Management</h5>
            </div>
            <div class="card-body">
                <p><strong>Created:</strong> {{ $property->created_at->format('M j, Y g:i A') }}</p>
                @if($property->creator)
                    <p><strong>Created By:</strong> {{ $property->creator->name }}</p>
                @endif
                <p><strong>Updated:</strong> {{ $property->updated_at->format('M j, Y g:i A') }}</p>
                @if($property->updater)
                    <p><strong>Updated By:</strong> {{ $property->updater->name }}</p>
                @endif
                <p><strong>Slug:</strong> <code>{{ $property->slug }}</code></p>
            </div>
        </div>
    </div>
</div>
@endsection 