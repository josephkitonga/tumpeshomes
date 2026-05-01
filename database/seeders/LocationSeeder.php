<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Counties
        $counties = [
            ['name' => 'Nairobi', 'type' => 'county'],
            ['name' => 'Mombasa', 'type' => 'county'],
            ['name' => 'Kiambu', 'type' => 'county'],
            ['name' => 'Nakuru', 'type' => 'county'],
            ['name' => 'Kisumu', 'type' => 'county'],
            ['name' => 'Machakos', 'type' => 'county'],
            ['name' => 'Kajiado', 'type' => 'county'],
        ];

        $countyIds = [];
        foreach ($counties as $county) {
            $location = Location::create([
                'name' => $county['name'],
                'slug' => Str::slug($county['name']),
                'type' => $county['type'],
                'parent_id' => null,
                'is_active' => true,
            ]);
            $countyIds[$county['name']] = $location->id;
        }

        // Areas within Nairobi
        $nairobiAreas = [
            'Westlands',
            'Karen',
            'Kilimani',
            'Lavington',
            'Runda',
            'Muthaiga',
            'Kileleshwa',
            'Spring Valley',
            'Riverside',
            'Parklands',
            'South B',
            'South C',
            'Hurlingham',
            'Gigiri',
            'Loresho',
            'Kitisuru',
            'Upperhill',
            'Ngong Road',
            'Lang\'ata'
        ];

        foreach ($nairobiAreas as $area) {
            Location::create([
                'name' => $area,
                'slug' => Str::slug($area),
                'type' => 'area',
                'parent_id' => $countyIds['Nairobi'],
                'is_active' => true,
            ]);
        }

        // Areas within Mombasa
        $mombasaAreas = [
            'Nyali',
            'Bamburi',
            'Shanzu',
            'Diani',
            'Likoni',
            'Tudor',
            'Kizingo',
            'Old Town',
            'Ganjoni',
            'Mkomani'
        ];

        foreach ($mombasaAreas as $area) {
            Location::create([
                'name' => $area,
                'slug' => Str::slug($area),
                'type' => 'area',
                'parent_id' => $countyIds['Mombasa'],
                'is_active' => true,
            ]);
        }

        // Areas within Kiambu
        $kiambuAreas = [
            'Thika',
            'Ruiru',
            'Juja',
            'Limuru',
            'Kikuyu',
            'Kiambu Town'
        ];

        foreach ($kiambuAreas as $area) {
            Location::create([
                'name' => $area,
                'slug' => Str::slug($area),
                'type' => 'area',
                'parent_id' => $countyIds['Kiambu'],
                'is_active' => true,
            ]);
        }
    }
}
