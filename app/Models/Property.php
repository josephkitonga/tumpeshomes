<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'slug',
        'property_type_id',
        'location_id',
        'address',
        'latitude',
        'longitude',
        'monthly_rent',
        'deposit',
        'service_charge',
        'currency',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'furnished_status',
        'floor_number',
        'total_floors',
        'year_built',
        'status',
        'available_from',
        'is_featured',
        'is_negotiable',
        'contact_name',
        'contact_phone',
        'contact_email',
        'contact_type',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'views_count',
        'last_viewed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'monthly_rent' => 'decimal:2',
        'deposit' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'area_sqft' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_negotiable' => 'boolean',
        'available_from' => 'date',
        'last_viewed_at' => 'datetime',
        'meta_keywords' => 'array',
        'views_count' => 'integer',
    ];

    protected $dates = [
        'available_from',
        'last_viewed_at',
    ];

    /**
     * Get the property type.
     */
    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    /**
     * Get the location.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get all images for this property.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->ordered();
    }

    /**
     * Get the primary image.
     */
    public function primaryImage(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->primary();
    }

    /**
     * Get the amenities for this property.
     */
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'property_amenity')->withTimestamps();
    }

    /**
     * Get the user who created this property.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this property.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope a query to only include available properties.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope a query to only include featured properties.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to filter by property type.
     */
    public function scopeOfType($query, $typeId)
    {
        return $query->where('property_type_id', $typeId);
    }

    /**
     * Scope a query to filter by location.
     */
    public function scopeInLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    /**
     * Scope a query to filter by price range.
     */
    public function scopePriceRange($query, $minPrice = null, $maxPrice = null)
    {
        if ($minPrice) {
            $query->where('monthly_rent', '>=', $minPrice);
        }
        if ($maxPrice) {
            $query->where('monthly_rent', '<=', $maxPrice);
        }

        return $query;
    }

    /**
     * Scope a query to filter by bedrooms.
     */
    public function scopeWithBedrooms($query, $bedrooms)
    {
        return $query->where('bedrooms', $bedrooms);
    }

    /**
     * Scope a query to search by title and description.
     */
    public function scopeSearch($query, $searchTerm)
    {
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('title', 'like', '%'.$searchTerm.'%')
                ->orWhere('description', 'like', '%'.$searchTerm.'%')
                ->orWhere('address', 'like', '%'.$searchTerm.'%');
        });
    }

    /**
     * Get the formatted monthly rent.
     */
    public function getFormattedRentAttribute(): string
    {
        return $this->currency.' '.number_format($this->monthly_rent, 0);
    }

    /**
     * Get the property's primary image URL.
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        $primaryImage = $this->images()->primary()->first();

        return $primaryImage ? $primaryImage->url : asset('images/property-placeholder.jpg');
    }

    /**
     * Get the property's summary for listings.
     */
    public function getSummaryAttribute(): string
    {
        return Str::limit($this->description, 150);
    }

    /**
     * Increment the views count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
        $this->update(['last_viewed_at' => now()]);
    }

    /**
     * Check if property is available.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($property) {
            if (empty($property->slug)) {
                $property->slug = Str::slug($property->title);
            }
        });

        static::updating(function ($property) {
            if ($property->isDirty('title') && empty($property->slug)) {
                $property->slug = Str::slug($property->title);
            }
        });
    }
}
