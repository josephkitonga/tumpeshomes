<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AmenityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $amenities = Amenity::withCount('properties')
            ->when(request('search'), function ($query) {
                $query->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('description', 'like', '%' . request('search') . '%');
            })
            ->when(request('category'), function ($query) {
                $query->where('category', request('category'));
            })
            ->when(request('status') !== null, function ($query) {
                $query->where('is_active', request('status'));
            })
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15);

        $categories = Amenity::distinct()->pluck('category')->filter()->sort();

        return view('admin.amenities.index', compact('amenities', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ['security', 'utilities', 'recreation', 'accessibility', 'services', 'other'];

        return view('admin.amenities.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        Amenity::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
            'category' => $request->category,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Amenity $amenity)
    {
        $amenity->load(['properties' => function ($query) {
            $query->with(['location', 'propertyType', 'images'])->take(10);
        }]);

        return view('admin.amenities.show', compact('amenity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Amenity $amenity)
    {
        $categories = ['security', 'utilities', 'recreation', 'accessibility', 'services', 'other'];

        return view('admin.amenities.edit', compact('amenity', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name,' . $amenity->id,
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $amenity->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
            'category' => $request->category,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Amenity $amenity)
    {
        if ($amenity->properties()->count() > 0) {
            return redirect()->route('admin.amenities.index')
                ->with('error', 'Cannot delete amenity with associated properties.');
        }

        $amenity->delete();

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity deleted successfully.');
    }
}
