<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        Car::truncate();

        Car::create([
            'name' => 'Toyota Corolla',
            'daily_price' => 45,
            'image_path' => null,
            'is_active' => true,
        ]);

        Car::create([
            'name' => 'Volkswagen Golf',
            'daily_price' => 50,
            'image_path' => null,
            'is_active' => true,
        ]);

        Car::create([
            'name' => 'BMW 3 Series',
            'daily_price' => 80,
            'image_path' => null,
            'is_active' => true,
        ]);
    }
}
