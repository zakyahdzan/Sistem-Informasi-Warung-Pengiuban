<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin Restaurant',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Call other seeders
        $this->call([
            MejaSeeder::class,
            MenuSeeder::class,
            ProfilUsahaSeeder::class,
            ReservationSeeder::class,
        ]);

        $this->command->info('🎉 All seeders completed successfully!');
    }
}

