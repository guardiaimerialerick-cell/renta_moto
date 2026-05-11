<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@motorent.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Motorcycle::create([
            'brand' => 'Yamaha',
            'model' => 'R6',
            'engine_cc' => '600cc',
            'license_plate' => 'YAM-R6',
            'price_per_day' => 800,
        ]);

        \App\Models\Motorcycle::create([
            'brand' => 'Kawasaki',
            'model' => 'Ninja',
            'engine_cc' => '650cc',
            'license_plate' => 'KAW-NIN',
            'price_per_day' => 750,
        ]);

        \App\Models\Motorcycle::create([
            'brand' => 'BMW',
            'model' => 'S1000',
            'engine_cc' => '1000cc',
            'license_plate' => 'BMW-S1K',
            'price_per_day' => 1200,
        ]);

        \App\Models\Motorcycle::create([
            'brand' => 'Ducati',
            'model' => 'Panigale',
            'engine_cc' => '1100cc',
            'license_plate' => 'DUC-PAN',
            'price_per_day' => 1500,
        ]);
    }

}
