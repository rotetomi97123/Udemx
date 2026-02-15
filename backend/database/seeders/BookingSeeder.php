<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Car;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $cars = Car::all();

        if ($cars->isEmpty()) {
            return;
        }

        Booking::create([
            'car_id' => $cars->first()->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'address' => '123 Main St',
            'phone' => '123-456-7890',
            'days' => 2,
            'total_price' => 90, // assuming daily price 45
        ]);

        if ($cars->count() > 1) {
            Booking::create([
                'car_id' => $cars->skip(1)->first()->id,
                'start_date' => '2026-02-25',
                'end_date' => '2026-02-27',
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'address' => '456 Elm St',
                'phone' => '098-765-4321',
                'days' => 2,
                'total_price' => 100, // assuming daily price 50
            ]);
        }
    }
}