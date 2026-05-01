<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /**
     * Display the home page with featured properties.
     */
    public function home()
    {
        // Get featured properties for the home page
        $featuredProperties = Property::with(['propertyType', 'location', 'images' => function ($q) {
            $q->primary();
        }])
            ->featured()
            ->available()
            ->limit(6)
            ->get();

        // Get all available properties for listing section
        $recentProperties = Property::with(['propertyType', 'location', 'images' => function ($q) {
            $q->primary();
        }])
            ->available()
            ->latest()
            ->limit(6)
            ->get();

        // Get property types with property counts (only those with available properties)
        $propertyTypes = PropertyType::active()
            ->whereHas('properties', function ($query) {
                $query->available();
            })
            ->withCount(['properties' => function ($query) {
                $query->available();
            }])
            ->orderBy('properties_count', 'desc')
            ->get();

        // Get locations with property counts (only counties/areas with available properties)
        $counties = Location::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->whereHas('properties', function ($q) {
                    $q->available();
                });
            }])
            ->withCount(['properties' => function ($query) {
                $query->available();
            }])
            ->get()
            ->map(function ($county) {
                // Count properties in sub-locations if no direct properties
                if ($county->properties_count == 0) {
                    $county->properties_count = $county->children->sum(function ($child) {
                        return $child->properties()->available()->count();
                    });
                }

                return $county;
            })
            ->filter(function ($county) {
                return $county->properties_count > 0;
            })
            ->sortByDesc('properties_count')
            ->values();

        // Get areas (sub-locations) with property counts
        $locations = Location::whereNotNull('parent_id')
            ->whereHas('properties', function ($query) {
                $query->available();
            })
            ->with('parent')
            ->withCount(['properties' => function ($query) {
                $query->available();
            }])
            ->orderBy('properties_count', 'desc')
            ->get();

        // Get popular sub-locations (top 10) for the dropdown
        $popularAreas = $locations->take(10);

        // Get available bedroom options from actual properties
        $availableBedrooms = Property::available()
            ->select('bedrooms')
            ->groupBy('bedrooms')
            ->orderBy('bedrooms')
            ->pluck('bedrooms')
            ->toArray();

        // Get price range from actual properties
        $priceStats = Property::available()
            ->selectRaw('MIN(monthly_rent) as min_price, MAX(monthly_rent) as max_price')
            ->first();

        // Set dynamic price range with some padding
        $minPrice = $priceStats->min_price ? floor($priceStats->min_price / 1000) * 1000 : 10000;
        $maxPrice = $priceStats->max_price ? ceil($priceStats->max_price / 10000) * 10000 : 500000;

        // Get popular price ranges based on actual data distribution
        $priceRanges = [
            'budget' => [
                'label' => 'Budget Friendly',
                'min' => $minPrice,
                'max' => $minPrice + (($maxPrice - $minPrice) * 0.3),
                'count' => Property::available()->whereBetween('monthly_rent', [$minPrice, $minPrice + (($maxPrice - $minPrice) * 0.3)])->count(),
            ],
            'mid' => [
                'label' => 'Mid Range',
                'min' => $minPrice + (($maxPrice - $minPrice) * 0.3),
                'max' => $minPrice + (($maxPrice - $minPrice) * 0.7),
                'count' => Property::available()->whereBetween('monthly_rent', [$minPrice + (($maxPrice - $minPrice) * 0.3), $minPrice + (($maxPrice - $minPrice) * 0.7)])->count(),
            ],
            'premium' => [
                'label' => 'Premium',
                'min' => $minPrice + (($maxPrice - $minPrice) * 0.7),
                'max' => $maxPrice,
                'count' => Property::available()->whereBetween('monthly_rent', [$minPrice + (($maxPrice - $minPrice) * 0.7), $maxPrice])->count(),
            ],
        ];

        // Get total available properties count
        $totalProperties = Property::available()->count();

        return view('home', compact(
            'featuredProperties',
            'recentProperties',
            'propertyTypes',
            'locations',
            'counties',
            'availableBedrooms',
            'minPrice',
            'maxPrice',
            'priceRanges',
            'totalProperties',
            'popularAreas'
        ));
    }

    /**
     * Display property details.
     */
    public function propertyDetails($id)
    {
        $property = Property::with([
            'propertyType',
            'location.parent',
            'amenities',
            'images' => function ($q) {
                $q->ordered();
            },
        ])
            ->findOrFail($id);

        // Increment views count
        $property->incrementViews();

        // Get related properties
        $relatedProperties = Property::with(['propertyType', 'location', 'images' => function ($q) {
            $q->primary();
        }])
            ->where('id', '!=', $property->id)
            ->where(function ($query) use ($property) {
                $query->where('property_type_id', $property->property_type_id)
                    ->orWhere('location_id', $property->location_id);
            })
            ->available()
            ->limit(6)
            ->get();

        return view('property-details', compact('property', 'relatedProperties'));
    }

    /**
     * Handle property search from the homepage form.
     */
    public function search(Request $request)
    {
        $query = Property::with(['propertyType', 'location.parent', 'images' => function ($q) {
            $q->primary();
        }])
            ->available();

        // Search by keyword
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%'.$searchTerm.'%')
                    ->orWhere('description', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('location', function ($locationQuery) use ($searchTerm) {
                        $locationQuery->where('name', 'like', '%'.$searchTerm.'%')
                            ->orWhereHas('parent', function ($parentQuery) use ($searchTerm) {
                                $parentQuery->where('name', 'like', '%'.$searchTerm.'%');
                            });
                    });
            });
        }

        // Filter by property types (multiple)
        if ($request->filled('types')) {
            $query->whereIn('property_type_id', $request->types);
        }

        // Filter by price range
        if ($request->filled('price_range')) {
            switch ($request->price_range) {
                case 'low':
                    $query->whereBetween('monthly_rent', [0, 2000 * 30]);
                    break;
                case 'medium':
                    $query->whereBetween('monthly_rent', [2000 * 30, 10000 * 30]);
                    break;
                case 'high':
                    $query->where('monthly_rent', '>=', 10000 * 30);
                    break;
            }
        }

        // Filter by location
        if ($request->filled('location')) {
            $locationName = $request->location;
            $query->whereHas('location', function ($q) use ($locationName) {
                $q->where('name', $locationName)
                    ->orWhereHas('parent', function ($parentQuery) use ($locationName) {
                        $parentQuery->where('name', $locationName);
                    });
            });
        }

        // Filter by bedrooms
        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == 5) {
                $query->where('bedrooms', '>=', 5);
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        // Apply sorting
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('monthly_rent', 'asc');
                break;
            case 'price_high':
                $query->orderBy('monthly_rent', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            default:
                $query->orderBy('is_featured', 'desc')->latest();
                break;
        }

        // Handle pagination
        $perPage = $request->get('per_page', 12);
        $properties = $query->paginate($perPage);

        // Get filter options for sidebar
        $propertyTypes = PropertyType::active()
            ->withCount('properties')
            ->get();

        $locations = Location::whereNotNull('parent_id')
            ->with('parent')
            ->orderBy('name')
            ->get();

        return view('property-search', compact('properties', 'propertyTypes', 'locations'));
    }

    /**
     * Handle AJAX property search requests.
     */
    public function searchAjax(Request $request)
    {
        $query = Property::with(['propertyType', 'location.parent', 'images' => function ($q) {
            $q->primary();
        }])
            ->available();

        // Apply the same search logic as the regular search method
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', '%'.$searchTerm.'%')
                    ->orWhere('description', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('location', function ($locationQuery) use ($searchTerm) {
                        $locationQuery->where('name', 'like', '%'.$searchTerm.'%')
                            ->orWhereHas('parent', function ($parentQuery) use ($searchTerm) {
                                $parentQuery->where('name', 'like', '%'.$searchTerm.'%');
                            });
                    });
            });
        }

        if ($request->filled('property_type')) {
            $query->whereHas('propertyType', function ($q) use ($request) {
                $q->where('name', $request->property_type);
            });
        }

        if ($request->filled('location')) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('name', $request->location)
                    ->orWhereHas('parent', function ($parentQuery) use ($request) {
                        $parentQuery->where('name', $request->location);
                    });
            });
        }

        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == 5) {
                $query->where('bedrooms', '>=', 5);
            } elseif ($request->bedrooms == 0) {
                $query->where('bedrooms', 0); // Studio
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        if ($request->filled('min_price') && $request->filled('max_price')) {
            // Assuming input is per-night
            $query->whereBetween('monthly_rent', [$request->min_price * 30, $request->max_price * 30]);
        }

        // Get properties
        $properties = $query->orderBy('is_featured', 'desc')->latest()->limit(20)->get();

        // Transform properties for JSON response
        $propertiesData = $properties->map(function ($property) {
            return [
                'id' => $property->id,
                'title' => $property->title,
                'monthly_rent' => number_format($property->monthly_rent),
                'price_per_night' => number_format($property->monthly_rent / 30),
                'currency' => $property->currency,
                'bedrooms' => $property->bedrooms,
                'bathrooms' => $property->bathrooms,
                'area_sqft' => $property->area_sqft ? number_format($property->area_sqft) : null,
                'location' => $property->location->full_name ?? $property->location->name,
                'property_type' => $property->propertyType->name,
                'is_featured' => $property->is_featured,
                'url' => route('property.details', $property->id),
                'image_url' => $property->images->count() > 0
                    ? asset($property->images->first()->path)
                    : asset('assets/img/product-3/placeholder.jpg'),
            ];
        });

        return response()->json([
            'success' => true,
            'properties' => $propertiesData,
            'total' => $properties->count(),
            'message' => $properties->count() > 0
                ? "Found {$properties->count()} properties"
                : 'No properties found matching your criteria.',
        ]);
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Paginated listing of all available stays (CMS-driven catalogue).
     */
    public function stays(Request $request)
    {
        $properties = Property::with(['propertyType', 'location', 'images' => function ($q) {
            $q->ordered();
        }])
            ->available()
            ->latest()
            ->paginate($request->integer('per_page', 12));

        return view('stays', compact('properties'));
    }
}
