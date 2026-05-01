<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePropertyRequest;
use App\Http\Requests\Admin\UpdatePropertyRequest;
use App\Models\Amenity;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Property::with(['propertyType', 'location', 'images' => function ($q) {
            $q->primary();
        }]);

        // Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('address', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->property_type_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('min_price')) {
            $query->where('monthly_rent', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('monthly_rent', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', $request->bedrooms);
        }

        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->boolean('is_featured'));
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $properties = $query->paginate(15)->appends(request()->query());

        // Get filter options
        $propertyTypes = PropertyType::active()->get();
        $locations = Location::active()->get();
        $statuses = ['available', 'rented', 'maintenance', 'draft'];

        return view('admin.properties.index', compact(
            'properties',
            'propertyTypes',
            'locations',
            'statuses'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $propertyTypes = PropertyType::active()->get();
        $locations = Location::active()->get();
        $amenities = Amenity::active()->get();

        return view('admin.properties.create', compact(
            'propertyTypes',
            'locations',
            'amenities'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePropertyRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            $property = Property::create($data);

            // Attach amenities
            if ($request->has('amenities')) {
                $property->amenities()->attach($request->amenities);
            }

            // Handle image uploads
            if ($request->hasFile('images')) {
                $this->handleImageUploads($property, $request->file('images'));
            }

            DB::commit();

            return redirect()
                ->route('admin.properties.show', $property)
                ->with('success', 'Property created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to create property: '.$e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        $property->load([
            'propertyType',
            'location',
            'amenities',
            'images' => function ($q) {
                $q->ordered();
            },
            'creator',
            'updater',
        ]);

        return view('admin.properties.show', compact('property'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        $property->load(['amenities', 'images' => function ($q) {
            $q->ordered();
        }]);

        $propertyTypes = PropertyType::active()->get();
        $locations = Location::active()->get();
        $amenities = Amenity::active()->get();

        return view('admin.properties.edit', compact(
            'property',
            'propertyTypes',
            'locations',
            'amenities'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePropertyRequest $request, Property $property)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['updated_by'] = auth()->id();

            // Update slug if title changed
            if ($property->title !== $data['title']) {
                $data['slug'] = Str::slug($data['title']);
            }

            $property->update($data);

            // Sync amenities
            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            } else {
                $property->amenities()->detach();
            }

            // Handle image removals
            if ($request->has('remove_images')) {
                $this->removeImages($request->remove_images);
            }

            // Handle new image uploads
            if ($request->hasFile('new_images')) {
                $this->handleImageUploads($property, $request->file('new_images'));
            }

            DB::commit();

            return redirect()
                ->route('admin.properties.show', $property)
                ->with('success', 'Property updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Failed to update property: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        try {
            // Delete all associated images
            foreach ($property->images as $image) {
                Storage::disk('public')->delete([$image->path, $image->thumbnail_path]);
            }

            $property->delete();

            return redirect()
                ->route('admin.properties.index')
                ->with('success', 'Property deleted successfully!');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete property: '.$e->getMessage());
        }
    }

    /**
     * Handle image uploads for a property.
     */
    private function handleImageUploads(Property $property, array $images)
    {
        $isFirstImage = $property->images()->count() === 0;

        foreach ($images as $index => $image) {
            $filename = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $path = 'properties/'.$property->id.'/'.$filename;
            $thumbnailPath = 'properties/'.$property->id.'/thumbnails/'.$filename;

            // Store original image on public disk
            Storage::disk('public')->put($path, file_get_contents($image));

            // Create thumbnail
            $manager = new ImageManager(new Driver);
            $thumbnailImage = $manager->read($image)->cover(300, 200);
            Storage::disk('public')->put($thumbnailPath, $thumbnailImage->encode());

            // Get image dimensions
            $imageInfo = getimagesize($image);

            PropertyImage::create([
                'property_id' => $property->id,
                'filename' => $filename,
                'original_filename' => $image->getClientOriginalName(),
                'path' => $path,
                'thumbnail_path' => $thumbnailPath,
                'sort_order' => $index,
                'is_primary' => $isFirstImage && $index === 0,
                'mime_type' => $image->getMimeType(),
                'file_size' => $image->getSize(),
                'width' => $imageInfo[0] ?? null,
                'height' => $imageInfo[1] ?? null,
            ]);
        }
    }

    /**
     * Remove images by IDs.
     */
    private function removeImages(array $imageIds)
    {
        $images = PropertyImage::whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            Storage::disk('public')->delete([$image->path, $image->thumbnail_path]);
            $image->delete();
        }
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured(Property $property)
    {
        $property->update([
            'is_featured' => ! $property->is_featured,
            'updated_by' => auth()->id(),
        ]);

        $status = $property->is_featured ? 'featured' : 'unfeatured';

        return back()->with('success', "Property {$status} successfully!");
    }

    /**
     * Bulk actions.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,feature,unfeature,available,rented,maintenance,draft',
            'properties' => 'required|array',
            'properties.*' => 'exists:properties,id',
        ]);

        $properties = Property::whereIn('id', $request->properties);

        switch ($request->action) {
            case 'delete':
                $properties->delete();
                $message = 'Properties deleted successfully!';
                break;
            case 'feature':
                $properties->update(['is_featured' => true, 'updated_by' => auth()->id()]);
                $message = 'Properties featured successfully!';
                break;
            case 'unfeature':
                $properties->update(['is_featured' => false, 'updated_by' => auth()->id()]);
                $message = 'Properties unfeatured successfully!';
                break;
            default:
                $properties->update(['status' => $request->action, 'updated_by' => auth()->id()]);
                $message = "Properties status updated to {$request->action} successfully!";
        }

        return back()->with('success', $message);
    }
}
