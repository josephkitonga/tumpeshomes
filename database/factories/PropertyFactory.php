<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $propertyTypes = [
            'apartment' => ['Executive 2-Bedroom Apartment', 'Modern 3-Bedroom Apartment', 'Luxury 1-Bedroom Apartment'],
            'house' => ['Spacious 4-Bedroom House', 'Family 3-Bedroom House', 'Cozy 2-Bedroom House'],
            'villa' => ['Luxury 5-Bedroom Villa', 'Executive 4-Bedroom Villa', 'Premium 3-Bedroom Villa'],
            'studio' => ['Modern Studio Apartment', 'Cozy Studio Unit', 'Executive Studio'],
        ];

        $areas = [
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
            'Kitisuru'
        ];

        $descriptions = [
            'apartment' => 'This modern apartment features contemporary finishes, ample natural light, and easy access to shopping centers and business districts.',
            'house' => 'A beautiful family home with a well-maintained garden, secure compound, and spacious rooms perfect for comfortable living.',
            'villa' => 'An elegant villa offering luxury living with premium amenities, landscaped gardens, and exclusive access to recreational facilities.',
            'studio' => 'A perfectly designed studio with efficient use of space, modern fixtures, and convenient location for young professionals.',
        ];

        $propertyTypeId = PropertyType::inRandomOrder()->first()->id;
        $propertyType = PropertyType::find($propertyTypeId);
        $locationId = Location::where('type', 'area')->inRandomOrder()->first()->id;

        $typeKey = strtolower($propertyType->name);
        if (!isset($propertyTypes[$typeKey])) {
            $typeKey = 'apartment';
        }

        $bedrooms = match ($typeKey) {
            'studio' => 0,
            'apartment' => $this->faker->numberBetween(1, 4),
            'house' => $this->faker->numberBetween(2, 5),
            'villa' => $this->faker->numberBetween(3, 6),
            default => $this->faker->numberBetween(1, 4)
        };

        $baseRent = match ($typeKey) {
            'studio' => $this->faker->numberBetween(15000, 35000),
            'apartment' => $this->faker->numberBetween(25000, 120000),
            'house' => $this->faker->numberBetween(40000, 200000),
            'villa' => $this->faker->numberBetween(80000, 500000),
            default => $this->faker->numberBetween(25000, 100000)
        };

        return [
            'title' => $this->faker->randomElement($propertyTypes[$typeKey]) . ' in ' . $this->faker->randomElement($areas),
            'description' => $descriptions[$typeKey] . ' ' . $this->faker->sentence(20),
            'slug' => $this->faker->unique()->slug(),
            'property_type_id' => $propertyTypeId,
            'location_id' => $locationId,
            'address' => $this->faker->streetAddress(),
            'monthly_rent' => $baseRent,
            'deposit' => $baseRent * $this->faker->randomFloat(1, 0.5, 2.0),
            'service_charge' => $this->faker->optional(0.7)->numberBetween(2000, 15000),
            'currency' => 'KSH',
            'bedrooms' => $bedrooms,
            'bathrooms' => $bedrooms > 0 ? $this->faker->numberBetween(1, min($bedrooms + 1, 4)) : 1,
            'area_sqft' => $this->faker->numberBetween(400, 3000),
            'furnished_status' => $this->faker->randomElement(['furnished', 'semi-furnished', 'unfurnished']),
            'floor_number' => $this->faker->optional(0.8)->numberBetween(0, 15),
            'total_floors' => $this->faker->optional(0.8)->numberBetween(1, 20),
            'year_built' => $this->faker->optional(0.6)->numberBetween(1990, 2024),
            'status' => $this->faker->randomElement(['available', 'available', 'available', 'rented', 'maintenance']),
            'available_from' => $this->faker->optional(0.8)->dateTimeBetween('now', '+6 months'),
            'is_featured' => $this->faker->boolean(20), // 20% chance of being featured
            'is_negotiable' => $this->faker->boolean(40),
            'contact_name' => $this->faker->name(),
            'contact_phone' => '+254' . $this->faker->numberBetween(700000000, 799999999),
            'contact_email' => $this->faker->optional(0.8)->safeEmail(),
            'contact_type' => $this->faker->randomElement(['owner', 'agent']),
            'views_count' => $this->faker->numberBetween(0, 1500),
            'last_viewed_at' => $this->faker->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Indicate that the property is featured.
     */
    public function featured(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the property is available.
     */
    public function available(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Indicate that the property is rented.
     */
    public function rented(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'rented',
        ]);
    }
}
