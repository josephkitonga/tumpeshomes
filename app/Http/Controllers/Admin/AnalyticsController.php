<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Location;
use App\Models\PropertyType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard.
     */
    public function index()
    {
        // Basic stats
        $totalProperties = Property::count();
        $activeProperties = Property::where('status', 'available')->count();
        $totalUsers = User::count();
        $totalLocations = Location::count();

        // Property status distribution
        $propertyStatusStats = Property::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Properties by type
        $propertiesByType = Property::join('property_types', 'properties.property_type_id', '=', 'property_types.id')
            ->select('property_types.name', DB::raw('count(*) as count'))
            ->groupBy('property_types.name')
            ->orderBy('count', 'desc')
            ->get();

        // Properties by location (top 10)
        $propertiesByLocation = Property::join('locations', 'properties.location_id', '=', 'locations.id')
            ->select('locations.name', DB::raw('count(*) as count'))
            ->groupBy('locations.name')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get();

        // Monthly property creation trends (last 12 months)
        $monthlyTrends = Property::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Price ranges
        $priceRanges = [
            '0-20000' => Property::whereBetween('monthly_rent', [0, 20000])->count(),
            '20001-50000' => Property::whereBetween('monthly_rent', [20001, 50000])->count(),
            '50001-100000' => Property::whereBetween('monthly_rent', [50001, 100000])->count(),
            '100001-200000' => Property::whereBetween('monthly_rent', [100001, 200000])->count(),
            '200000+' => Property::where('monthly_rent', '>', 200000)->count(),
        ];

        // Most viewed properties
        $topViewedProperties = Property::with(['location', 'propertyType'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        // Recent activity
        $recentProperties = Property::with(['location', 'propertyType'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.analytics.index', compact(
            'totalProperties',
            'activeProperties',
            'totalUsers',
            'totalLocations',
            'propertyStatusStats',
            'propertiesByType',
            'propertiesByLocation',
            'monthlyTrends',
            'priceRanges',
            'topViewedProperties',
            'recentProperties'
        ));
    }
}
