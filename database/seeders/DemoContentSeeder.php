<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    private const IMAGE_URLS = [
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1200&q=80',
    ];

    public function run(): void
    {
        $admin = User::where('email', 'admin@tumpheshomes.com')->first();
        $guest = User::where('email', 'guest@tumpheshomes.com')->first();

        Reservation::query()->delete();
        PropertyImage::query()->delete();
        foreach (Property::withTrashed()->cursor() as $property) {
            $property->forceDelete();
        }

        Property::factory(12)->available()->create([
            'created_by' => $admin?->id,
            'updated_by' => $admin?->id,
        ]);

        Property::factory(4)->available()->featured()->create([
            'created_by' => $admin?->id,
            'updated_by' => $admin?->id,
        ]);

        $amenities = Amenity::all();
        $imgIndex = 0;

        foreach (Property::all() as $property) {
            if ($amenities->isNotEmpty()) {
                $property->amenities()->sync(
                    $amenities->random(min(7, $amenities->count()))->pluck('id')->all()
                );
            }

            foreach (range(0, 2) as $order) {
                $url = self::IMAGE_URLS[$imgIndex % count(self::IMAGE_URLS)];
                $imgIndex++;

                PropertyImage::create([
                    'property_id' => $property->id,
                    'filename' => 'listing-'.$property->id.'-'.$order.'.jpg',
                    'original_filename' => 'photo.jpg',
                    'path' => $url,
                    'thumbnail_path' => null,
                    'alt_text' => $property->title,
                    'sort_order' => $order,
                    'is_primary' => $order === 0,
                    'mime_type' => 'image/jpeg',
                ]);
            }
        }

        if ($guest) {
            foreach (Property::available()->take(4) as $property) {
                Reservation::create([
                    'property_id' => $property->id,
                    'user_id' => $guest->id,
                    'check_in' => now()->addDays(7),
                    'check_out' => now()->addDays(10),
                    'guests' => 2,
                    'total_amount' => round(((float) $property->monthly_rent / 30) * 3, 2),
                    'currency' => 'KES',
                    'status' => fake()->randomElement(['pending', 'confirmed']),
                    'guest_message' => 'Demo reservation from seeder.',
                ]);
            }
        }
    }
}
