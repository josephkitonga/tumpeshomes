@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Properties
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($stats['total_properties']) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Available Properties
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($stats['available_properties']) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Rented Properties
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($stats['rented_properties']) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-house-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Featured Properties
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ number_format($stats['featured_properties']) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-star fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Properties -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Recent Properties</h6>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                @if($recentProperties->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentProperties as $property)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $property->title }}</h6>
                                    <p class="mb-1 text-muted small">
                                        {{ $property->propertyType->name }} in {{ $property->location->name }}
                                    </p>
                                    <small class="text-muted">{{ $property->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $property->status === 'available' ? 'success' : ($property->status === 'rented' ? 'info' : 'warning') }}">
                                        {{ ucfirst($property->status) }}
                                    </span>
                                    <div class="small text-muted">{{ $property->formatted_rent }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-4">No properties found.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Properties by Type -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Properties by Type</h6>
            </div>
            <div class="card-body">
                @if($propertiesByType->count() > 0)
                    @foreach($propertiesByType as $type)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>{{ $type->name }}</span>
                            <div>
                                <span class="badge bg-primary">{{ $type->properties_count }}</span>
                            </div>
                        </div>
                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: {{ ($type->properties_count / $stats['total_properties']) * 100 }}%">
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">No data available.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Locations -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top Locations</h6>
            </div>
            <div class="card-body">
                @if($propertiesByLocation->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Location</th>
                                    <th class="text-end">Properties</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($propertiesByLocation as $location)
                                    <tr>
                                        <td>{{ $location->name }}</td>
                                        <td class="text-end">
                                            <span class="badge bg-secondary">{{ $location->properties_count }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No data available.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Price Range Distribution -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Price Range Distribution</h6>
            </div>
            <div class="card-body">
                @foreach($priceRanges as $range => $count)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small">KSh {{ str_replace('-', ' - ', $range) }}</span>
                        <span class="badge bg-info">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($mostViewedProperties->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Most Viewed Properties</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Property</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Views</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mostViewedProperties as $property)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.properties.show', $property) }}" 
                                           class="text-decoration-none">
                                            {{ $property->title }}
                                        </a>
                                    </td>
                                    <td>{{ $property->propertyType->name }}</td>
                                    <td>{{ $property->location->name }}</td>
                                    <td>{{ $property->formatted_rent }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ number_format($property->views_count) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $property->status === 'available' ? 'success' : ($property->status === 'rented' ? 'info' : 'warning') }}">
                                            {{ ucfirst($property->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
</style>
@endpush 