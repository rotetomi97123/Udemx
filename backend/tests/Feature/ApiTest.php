<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Car;
use App\Models\Booking;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_available_cars_api()
    {
        $car1 = Car::factory()->create(['is_active' => true]);
        $car2 = Car::factory()->create(['is_active' => true]);

        Booking::factory()->create([
            'car_id' => $car1->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
        ]);

        $response = $this->getJson('/api/cars?from=2026-02-20&to=2026-02-22');

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertEquals($car2->id, $data[0]['id']);
    }

    public function test_create_booking_api()
    {
        $car = Car::factory()->create(['is_active' => true]);

        $data = [
            'car_id' => $car->id,
            'from' => '2026-02-20',
            'to' => '2026-02-22',
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'address' => '456 Elm St',
            'phone' => '098-765-4321',
        ];

        $response = $this->postJson('/api/bookings', $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('bookings', [
            'car_id' => $car->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
            'name' => 'Jane Doe',
        ]);
    }

    public function test_create_booking_api_conflict()
    {
        $car = Car::factory()->create(['is_active' => true]);

        Booking::factory()->create([
            'car_id' => $car->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
        ]);

        $data = [
            'car_id' => $car->id,
            'from' => '2026-02-21',
            'to' => '2026-02-23',
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'address' => '456 Elm St',
            'phone' => '098-765-4321',
        ];

        $response = $this->postJson('/api/bookings', $data);

        $response->assertStatus(422);
        $response->assertJson(['error' => 'Car is not available for the selected period.']);
    }
}