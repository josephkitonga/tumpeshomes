<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample properties
        Property::factory(25)->create();

        // Create some featured properties
        Property::factory(5)->featured()->create();

        // Attach random amenities to properties
        $properties = Property::all();
        $amenities = Amenity::all();

        foreach ($properties as $property) {
            $randomAmenities = $amenities->random(rand(3, 8));
            $property->amenities()->attach($randomAmenities);
        }

        $this->command->info('Sample properties created successfully!');
    }
}
