<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@tumpheshomes.com'],
            [
                'name' => 'Tumphes Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'guest@tumpheshomes.com'],
            [
                'name' => 'Demo Guest',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin: admin@tumpheshomes.com / password');
        $this->command->info('Guest: guest@tumpheshomes.com / password');
    }
}
