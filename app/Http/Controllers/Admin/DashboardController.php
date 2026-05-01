<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Get key statistics
        $stats = [
            'total_properties' => Property::count(),
            'available_properties' => Property::where('status', 'available')->count(),
            'rented_properties' => Property::where('status', 'rented')->count(),
            'featured_properties' => Property::where('is_featured', true)->count(),
            'draft_properties' => Property::where('status', 'draft')->count(),
            'maintenance_properties' => Property::where('status', 'maintenance')->count(),
        ];

        // Recent properties
        $recentProperties = Property::with(['propertyType', 'location'])
            ->latest()
            ->limit(5)
            ->get();

        // Properties by type
        $propertiesByType = PropertyType::withCount('properties')
            ->having('properties_count', '>', 0)
            ->get();

        // Properties by location (top 10)
        $propertiesByLocation = Location::withCount('properties')
            ->having('properties_count', '>', 0)
            ->orderByDesc('properties_count')
            ->limit(10)
            ->get();

        // Monthly property creation trend (last 12 months)
        $monthlyTrend = Property::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Price range distribution
        $priceRanges = [
            '0-25000' => Property::whereBetween('monthly_rent', [0, 25000])->count(),
            '25001-50000' => Property::whereBetween('monthly_rent', [25001, 50000])->count(),
            '50001-100000' => Property::whereBetween('monthly_rent', [50001, 100000])->count(),
            '100001-200000' => Property::whereBetween('monthly_rent', [100001, 200000])->count(),
            '200000+' => Property::where('monthly_rent', '>', 200000)->count(),
        ];

        // Most viewed properties
        $mostViewedProperties = Property::with(['propertyType', 'location'])
            ->where('views_count', '>', 0)
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentProperties',
            'propertiesByType',
            'propertiesByLocation',
            'monthlyTrend',
            'priceRanges',
            'mostViewedProperties'
        ));
    }
}
