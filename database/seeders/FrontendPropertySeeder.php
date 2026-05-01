<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FrontendPropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get property types and locations
        $apartmentType = PropertyType::where('name', 'Apartment')->first();
        $houseType = PropertyType::where('name', 'House')->first();
        $villaType = PropertyType::where('name', 'Villa')->first();

        $kilimaniLocation = Location::where('name', 'Kilimani')->first();
        $karenLocation = Location::where('name', 'Karen')->first();
        $westlandsLocation = Location::where('name', 'Westlands')->first();
        $lavingtonLocation = Location::where('name', 'Lavington')->first();
        $rundaLocation = Location::where('name', 'Runda')->first();
        $kileleshwaLocation = Location::where('name', 'Kileleshwa')->first();

        // Featured properties for the home page
        $featuredProperties = [
            [
                'title' => 'New Apartment Nice View',
                'description' => 'Beautiful Huge 1 Family House In Heart Of Westbury. Newly Renovated With New Wood flooring, granite countertops, and modern amenities. This stunning apartment offers panoramic city views and is perfect for both families and young professionals.',
                'property_type_id' => $apartmentType->id,
                'location_id' => $kilimaniLocation->id,
                'address' => 'Kilimani Road, Opposite Yaya Centre',
                'monthly_rent' => 75000,
                'deposit' => 150000,
                'service_charge' => 5000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1450,
                'furnished_status' => 'furnished',
                'floor_number' => 5,
                'total_floors' => 12,
                'year_built' => 2020,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => true,
                'contact_name' => 'William Seklo',
                'contact_phone' => '+254722123456',
                'contact_email' => 'william.seklo@patahome.com',
                'contact_type' => 'agent',
                'views_count' => 245,
                'images' => [
                    'assets/img/product-3/1.jpg',
                    'assets/img/img-slide/31.jpg',
                    'assets/img/img-slide/32.jpg',
                    'assets/img/img-slide/33.jpg'
                ]
            ],
            [
                'title' => 'Modern Apartment With Pool',
                'description' => 'Luxurious modern apartment featuring a stunning swimming pool, gym facilities, and 24/7 security. Located in the prestigious Karen area with easy access to shopping centers, international schools, and recreational facilities.',
                'property_type_id' => $apartmentType->id,
                'location_id' => $karenLocation->id,
                'address' => 'Karen Hardy, Near Galleria Shopping Mall',
                'monthly_rent' => 120000,
                'deposit' => 240000,
                'service_charge' => 8000,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2200,
                'furnished_status' => 'semi-furnished',
                'floor_number' => 3,
                'total_floors' => 8,
                'year_built' => 2019,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => false,
                'contact_name' => 'Sarah Johnson',
                'contact_phone' => '+254733234567',
                'contact_email' => 'sarah.johnson@patahome.com',
                'contact_type' => 'agent',
                'views_count' => 189,
                'images' => [
                    'assets/img/product-3/2.jpg',
                    'assets/img/img-slide/34.jpg',
                    'assets/img/img-slide/35.jpg'
                ]
            ],
            [
                'title' => 'Executive Villa in Runda',
                'description' => 'Spacious executive villa in the quiet neighborhood of Runda. Features include a large garden, modern kitchen, master bedroom with walk-in closet, and staff quarters. Perfect for families seeking tranquility and luxury.',
                'property_type_id' => $villaType->id,
                'location_id' => $rundaLocation->id,
                'address' => 'Runda Grove, Off Runda Drive',
                'monthly_rent' => 350000,
                'deposit' => 700000,
                'service_charge' => 15000,
                'bedrooms' => 5,
                'bathrooms' => 4,
                'area_sqft' => 4500,
                'furnished_status' => 'unfurnished',
                'year_built' => 2018,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => true,
                'contact_name' => 'Michael Thompson',
                'contact_phone' => '+254744345678',
                'contact_email' => 'michael.thompson@patahome.com',
                'contact_type' => 'owner',
                'views_count' => 156,
                'images' => [
                    'assets/img/product-3/3.jpg'
                ]
            ],
            [
                'title' => 'Luxury Apartment in Kilimani',
                'description' => 'This beautifully designed modern apartment offers the perfect blend of comfort and luxury in the heart of Kilimani. Featuring spacious rooms with natural light, modern finishes, and premium amenities, this property provides an exceptional living experience in one of Nairobi\'s most sought-after neighborhoods. The apartment includes a fully equipped modern kitchen with granite countertops, a spacious living area perfect for entertaining, and bedrooms with built-in wardrobes. The building offers 24/7 security, backup generator, borehole water, and ample parking space.',
                'property_type_id' => $apartmentType->id,
                'location_id' => $kilimaniLocation->id,
                'address' => 'Argwings Kodhek Road, Near Yaya Centre',
                'monthly_rent' => 85000,
                'deposit' => 170000,
                'service_charge' => 6000,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1200,
                'furnished_status' => 'furnished',
                'floor_number' => 8,
                'total_floors' => 15,
                'year_built' => 2020,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => false,
                'contact_name' => 'David Mwangi',
                'contact_phone' => '+254755456789',
                'contact_email' => 'david.mwangi@patahome.com',
                'contact_type' => 'agent',
                'views_count' => 387,
                'images' => [
                    'assets/img/img-slide/31.jpg',
                    'assets/img/img-slide/32.jpg',
                    'assets/img/img-slide/33.jpg',
                    'assets/img/img-slide/34.jpg',
                    'assets/img/img-slide/35.jpg'
                ]
            ],
            [
                'title' => 'Elegant Townhouse in Lavington',
                'description' => 'Beautifully maintained townhouse in the serene Lavington area. Features include a modern kitchen, spacious dining area, three bedrooms with en-suite bathrooms, a study room, and a well-manicured garden. The property is within a gated community with excellent security.',
                'property_type_id' => $houseType->id,
                'location_id' => $lavingtonLocation->id,
                'address' => 'Lavington Green, Off James Gichuru Road',
                'monthly_rent' => 180000,
                'deposit' => 360000,
                'service_charge' => 10000,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2800,
                'furnished_status' => 'semi-furnished',
                'year_built' => 2017,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => true,
                'contact_name' => 'Grace Wanjiku',
                'contact_phone' => '+254766567890',
                'contact_email' => 'grace.wanjiku@patahome.com',
                'contact_type' => 'owner',
                'views_count' => 298,
                'images' => [
                    'assets/img/product-3/4.jpg'
                ]
            ],
            [
                'title' => 'Modern Studio in Westlands',
                'description' => 'Compact and stylish studio apartment in the heart of Westlands. Perfect for young professionals and students. Features include a modern kitchenette, high-speed internet, 24/7 security, and proximity to shopping malls, restaurants, and public transport.',
                'property_type_id' => PropertyType::where('name', 'Studio')->first()->id,
                'location_id' => $westlandsLocation->id,
                'address' => 'Westlands Square, Opposite Sarit Centre',
                'monthly_rent' => 45000,
                'deposit' => 90000,
                'service_charge' => 3000,
                'bedrooms' => 0,
                'bathrooms' => 1,
                'area_sqft' => 650,
                'furnished_status' => 'furnished',
                'floor_number' => 12,
                'total_floors' => 20,
                'year_built' => 2021,
                'status' => 'available',
                'is_featured' => true,
                'is_negotiable' => false,
                'contact_name' => 'Peter Kamau',
                'contact_phone' => '+254777678901',
                'contact_email' => 'peter.kamau@patahome.com',
                'contact_type' => 'agent',
                'views_count' => 423,
                'images' => [
                    'assets/img/product-3/5.jpg'
                ]
            ]
        ];

        // Create properties
        foreach ($featuredProperties as $index => $propertyData) {
            $images = $propertyData['images'];
            unset($propertyData['images']);

            $propertyData['slug'] = Str::slug($propertyData['title'] . '-' . ($index + 1));
            $propertyData['currency'] = 'KSH';
            $propertyData['available_from'] = now()->addDays(rand(1, 30));

            $property = Property::create($propertyData);

            // Add some amenities to each property
            $amenityCategories = [
                'security' => ['Security Guard', 'CCTV Surveillance', 'Gated Community'],
                'parking' => ['Parking Space', 'Covered Parking'],
                'recreation' => ['Swimming Pool', 'Gym/Fitness Center', 'Garden/Green Space'],
                'utilities' => ['Backup Generator', 'Water Storage Tank', 'Fiber Internet Ready', 'Elevator/Lift'],
                'services' => ['Housekeeping', 'Garbage Collection', 'Maintenance Service'],
                'kitchen' => ['Fitted Kitchen', 'Refrigerator'],
                'climate' => ['Air Conditioning', 'Ceiling Fans']
            ];

            $selectedAmenities = collect();
            foreach ($amenityCategories as $category => $amenityNames) {
                $categoryAmenities = Amenity::whereIn('name', $amenityNames)->get();
                $randomCount = rand(1, min(3, $categoryAmenities->count()));
                $selectedAmenities = $selectedAmenities->merge($categoryAmenities->random($randomCount));
            }

            $property->amenities()->attach($selectedAmenities->pluck('id')->toArray());

            // Create property images
            foreach ($images as $imageIndex => $imagePath) {
                PropertyImage::create([
                    'property_id' => $property->id,
                    'filename' => basename($imagePath),
                    'original_filename' => basename($imagePath),
                    'path' => $imagePath,
                    'alt_text' => $property->title . ' - Image ' . ($imageIndex + 1),
                    'sort_order' => $imageIndex,
                    'is_primary' => $imageIndex === 0,
                    'mime_type' => 'image/jpeg',
                    'file_size' => rand(500000, 2000000), // Random file size
                    'width' => 800,
                    'height' => 600,
                ]);
            }
        }

        $this->command->info('Frontend properties created successfully!');
    }
}
