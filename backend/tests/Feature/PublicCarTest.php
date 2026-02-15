<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Car;
use App\Models\Booking;

class PublicCarTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_available_cars()
    {
        // Create cars
        $car1 = Car::factory()->create(['is_active' => true]);
        $car2 = Car::factory()->create(['is_active' => true]);

        // Create booking for car1 overlapping the search period
        Booking::factory()->create([
            'car_id' => $car1->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
        ]);

        // Search for 2026-02-20 to 2026-02-22
        $response = $this->get('/search?from=2026-02-20&to=2026-02-22');

        $response->assertStatus(200);
        $response->assertViewHas('cars');
        $cars = $response->viewData('cars');

        // Only car2 should be available
        $this->assertCount(1, $cars);
        $this->assertEquals($car2->id, $cars->first()->id);
    }

    public function test_booking_creation()
    {
        $car = Car::factory()->create(['is_active' => true]);

        $data = [
            'from' => '2026-02-20',
            'to' => '2026-02-22',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'address' => '123 Main St',
            'phone' => '123-456-7890',
        ];

        $response = $this->post("/cars/{$car->id}/book", $data);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'car_id' => $car->id,
            'start_date' => '2026-02-20',
            'end_date' => '2026-02-22',
            'name' => 'John Doe',
        ]);
    }
}