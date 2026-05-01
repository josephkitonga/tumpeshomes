<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = [
            // Security
            ['name' => 'Security Guard', 'category' => 'security', 'icon' => 'bi-shield-check'],
            ['name' => 'CCTV Surveillance', 'category' => 'security', 'icon' => 'bi-camera-video'],
            ['name' => 'Electric Fence', 'category' => 'security', 'icon' => 'bi-lightning'],
            ['name' => 'Gated Community', 'category' => 'security', 'icon' => 'bi-gate'],

            // Parking
            ['name' => 'Parking Space', 'category' => 'parking', 'icon' => 'bi-car-front'],
            ['name' => 'Covered Parking', 'category' => 'parking', 'icon' => 'bi-building'],
            ['name' => 'Visitor Parking', 'category' => 'parking', 'icon' => 'bi-p-circle'],

            // Recreation
            ['name' => 'Swimming Pool', 'category' => 'recreation', 'icon' => 'bi-water'],
            ['name' => 'Gym/Fitness Center', 'category' => 'recreation', 'icon' => 'bi-heart-pulse'],
            ['name' => 'Children Playground', 'category' => 'recreation', 'icon' => 'bi-balloon'],
            ['name' => 'Tennis Court', 'category' => 'recreation', 'icon' => 'bi-circle'],
            ['name' => 'Basketball Court', 'category' => 'recreation', 'icon' => 'bi-circle'],
            ['name' => 'Garden/Green Space', 'category' => 'recreation', 'icon' => 'bi-tree'],

            // Utilities
            ['name' => 'Backup Generator', 'category' => 'utilities', 'icon' => 'bi-lightning-charge'],
            ['name' => 'Water Storage Tank', 'category' => 'utilities', 'icon' => 'bi-droplet'],
            ['name' => 'Solar Water Heating', 'category' => 'utilities', 'icon' => 'bi-sun'],
            ['name' => 'Fiber Internet Ready', 'category' => 'utilities', 'icon' => 'bi-wifi'],
            ['name' => 'Elevator/Lift', 'category' => 'utilities', 'icon' => 'bi-arrow-up-square'],
            ['name' => 'Intercom System', 'category' => 'utilities', 'icon' => 'bi-telephone'],

            // Services
            ['name' => 'Housekeeping', 'category' => 'services', 'icon' => 'bi-house-gear'],
            ['name' => 'Laundry Service', 'category' => 'services', 'icon' => 'bi-basket'],
            ['name' => 'Garbage Collection', 'category' => 'services', 'icon' => 'bi-trash'],
            ['name' => 'Maintenance Service', 'category' => 'services', 'icon' => 'bi-tools'],

            // Accessibility
            ['name' => 'Wheelchair Accessible', 'category' => 'accessibility', 'icon' => 'bi-universal-access'],
            ['name' => 'Ground Floor Unit', 'category' => 'accessibility', 'icon' => 'bi-building'],

            // Kitchen & Appliances
            ['name' => 'Fitted Kitchen', 'category' => 'kitchen', 'icon' => 'bi-house-door'],
            ['name' => 'Refrigerator', 'category' => 'kitchen', 'icon' => 'bi-snow'],
            ['name' => 'Microwave', 'category' => 'kitchen', 'icon' => 'bi-square'],
            ['name' => 'Washing Machine', 'category' => 'kitchen', 'icon' => 'bi-circle'],

            // Climate
            ['name' => 'Air Conditioning', 'category' => 'climate', 'icon' => 'bi-snow2'],
            ['name' => 'Ceiling Fans', 'category' => 'climate', 'icon' => 'bi-fan'],

            // Location
            ['name' => 'Near Shopping Mall', 'category' => 'location', 'icon' => 'bi-shop'],
            ['name' => 'Near School', 'category' => 'location', 'icon' => 'bi-mortarboard'],
            ['name' => 'Near Hospital', 'category' => 'location', 'icon' => 'bi-hospital'],
            ['name' => 'Public Transport Access', 'category' => 'location', 'icon' => 'bi-bus-front'],
        ];

        foreach ($amenities as $amenity) {
            Amenity::create([
                'name' => $amenity['name'],
                'slug' => Str::slug($amenity['name']),
                'category' => $amenity['category'],
                'icon' => $amenity['icon'],
                'is_active' => true,
            ]);
        }
    }
}
