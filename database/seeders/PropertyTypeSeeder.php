<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propertyTypes = [
            [
                'name' => 'Apartment',
                'description' => 'Multi-unit residential buildings with individual units for rent',
            ],
            [
                'name' => 'House',
                'description' => 'Single-family detached homes for rent',
            ],
            [
                'name' => 'Villa',
                'description' => 'Luxury standalone houses with premium amenities',
            ],
            [
                'name' => 'Studio',
                'description' => 'Single-room living spaces ideal for individuals',
            ],
            [
                'name' => 'Commercial',
                'description' => 'Office spaces, shops, and commercial properties',
            ],
            [
                'name' => 'Townhouse',
                'description' => 'Multi-level homes sharing walls with neighboring units',
            ],
            [
                'name' => 'Penthouse',
                'description' => 'Luxury apartments on the top floors of buildings',
            ],
        ];

        foreach ($propertyTypes as $type) {
            PropertyType::create([
                'name' => $type['name'],
                'slug' => Str::slug($type['name']),
                'description' => $type['description'],
                'is_active' => true,
            ]);
        }
    }
}
