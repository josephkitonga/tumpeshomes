@extends('admin.layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Properties</h5>
                        <h3 class="mb-0">{{ number_format($totalProperties) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-building" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Available</h5>
                        <h3 class="mb-0">{{ number_format($activeProperties) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Users</h5>
                        <h3 class="mb-0">{{ number_format($totalUsers) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Locations</h5>
                        <h3 class="mb-0">{{ number_format($totalLocations) }}</h3>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-geo-alt" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Property Status Distribution -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Property Status Distribution</h5>
            </div>
            <div class="card-body">
                @if($propertyStatusStats->count() > 0)
                    @foreach($propertyStatusStats as $status => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-{{ $status === 'available' ? 'success' : ($status === 'rented' ? 'info' : ($status === 'maintenance' ? 'warning' : 'secondary')) }}">
                                {{ ucfirst($status) }}
                            </span>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-{{ $status === 'available' ? 'success' : ($status === 'rented' ? 'info' : ($status === 'maintenance' ? 'warning' : 'secondary')) }}" 
                                         style="width: {{ ($count / $totalProperties) * 100 }}%">
                                        {{ number_format(($count / $totalProperties) * 100, 1) }}%
                                    </div>
                                </div>
                            </div>
                            <span class="fw-bold">{{ $count }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No data available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Properties by Type -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Properties by Type</h5>
            </div>
            <div class="card-body">
                @if($propertiesByType->count() > 0)
                    @foreach($propertiesByType as $type)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $type->name }}</span>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-primary" 
                                         style="width: {{ ($type->count / $totalProperties) * 100 }}%">
                                        {{ number_format(($type->count / $totalProperties) * 100, 1) }}%
                                    </div>
                                </div>
                            </div>
                            <span class="fw-bold">{{ $type->count }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Price Range Distribution -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Price Range Distribution</h5>
            </div>
            <div class="card-body">
                @foreach($priceRanges as $range => $count)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>KSh {{ $range }}</span>
                        <div class="flex-grow-1 mx-3">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" 
                                     style="width: {{ $totalProperties > 0 ? ($count / $totalProperties) * 100 : 0 }}%">
                                    {{ $totalProperties > 0 ? number_format(($count / $totalProperties) * 100, 1) : 0 }}%
                                </div>
                            </div>
                        </div>
                        <span class="fw-bold">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Top Locations -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Top Locations</h5>
            </div>
            <div class="card-body">
                @if($propertiesByLocation->count() > 0)
                    @foreach($propertiesByLocation as $location)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $location->name }}</span>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" 
                                         style="width: {{ ($location->count / $totalProperties) * 100 }}%">
                                        {{ number_format(($location->count / $totalProperties) * 100, 1) }}%
                                    </div>
                                </div>
                            </div>
                            <span class="fw-bold">{{ $location->count }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Most Viewed Properties -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Most Viewed Properties</h5>
            </div>
            <div class="card-body">
                @if($topViewedProperties->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($topViewedProperties as $property)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">{{ Str::limit($property->title, 30) }}</div>
                                    <small class="text-muted">{{ $property->location->name }} • {{ $property->propertyType->name }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ number_format($property->views_count) }} views</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">No data available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Properties -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Properties</h5>
            </div>
            <div class="card-body">
                @if($recentProperties->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentProperties as $property)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">{{ Str::limit($property->title, 30) }}</div>
                                    <small class="text-muted">{{ $property->location->name }} • {{ $property->propertyType->name }}</small>
                                </div>
                                <small class="text-muted">{{ $property->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center">No data available</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 