<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PropertyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'filename',
        'original_filename',
        'path',
        'thumbnail_path',
        'alt_text',
        'caption',
        'sort_order',
        'is_primary',
        'mime_type',
        'file_size',
        'width',
        'height',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    /**
     * Get the property that owns the image.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Get the full URL for the image.
     */
    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://')) {
            return $this->path;
        }

        // If the path starts with 'assets/', it's a public asset
        if (str_starts_with($this->path, 'assets/')) {
            return asset($this->path);
        }

        // Otherwise, it's a storage file - ensure we get the full URL
        $storageUrl = Storage::url($this->path);

        // If Storage::url() returns a relative path, make it absolute
        if (str_starts_with($storageUrl, '/')) {
            return url($storageUrl);
        }

        return $storageUrl;
    }

    /**
     * Get the full URL for the thumbnail.
     */
    public function getThumbnailUrlAttribute(): string
    {
        // If we have a thumbnail path
        if ($this->thumbnail_path) {
            if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
                return $this->thumbnail_path;
            }

            // If the thumbnail path starts with 'assets/', it's a public asset
            if (str_starts_with($this->thumbnail_path, 'assets/')) {
                return asset($this->thumbnail_path);
            }

            // Otherwise, it's a storage file - ensure we get the full URL
            $thumbnailUrl = Storage::url($this->thumbnail_path);

            // If Storage::url() returns a relative path, make it absolute
            if (str_starts_with($thumbnailUrl, '/')) {
                return url($thumbnailUrl);
            }

            return $thumbnailUrl;
        }

        // Fall back to the main image URL
        return $this->url;
    }

    /**
     * Scope a query to only include primary images.
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope a query to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * Get the file size in a human readable format.
     */
    public function getHumanFileSizeAttribute(): string
    {
        if (! $this->file_size) {
            return 'Unknown';
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
