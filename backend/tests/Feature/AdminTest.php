<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Car;
use App\Models\Booking;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private $adminKey;

    public function setUp(): void
    {
        parent::setUp();
        $this->adminKey = config('app.admin_key');
    }

    public function test_admin_cars_index()
    {
        Car::factory()->count(3)->create();

        $response = $this->get("/admin/cars?key={$this->adminKey}");

        $response->assertStatus(200);
        $response->assertViewHas('cars', function ($cars) {
            return $cars->count() === 3;
        });
    }

    public function test_admin_create_car()
    {
        $data = [
            'name' => 'New Car',
            'daily_price' => 100,
            'is_active' => '1',
            'image' => \Illuminate\Http\UploadedFile::fake()->image('car.jpg'),
        ];

        $response = $this->post("/admin/cars?key={$this->adminKey}", $data);

        $response->assertRedirect("/admin/cars?key={$this->adminKey}");
        $this->assertDatabaseHas('cars', [
            'name' => 'New Car',
            'daily_price' => 100,
            'is_active' => true,
        ]);
    }

    public function test_admin_bookings_index()
    {
        Booking::factory()->count(2)->create();

        $response = $this->get("/admin/bookings?key={$this->adminKey}");

        $response->assertStatus(200);
        $response->assertViewHas('bookings', function ($bookings) {
            return $bookings->count() === 2;
        });
    }

    public function test_deactivate_car_with_future_booking()
    {
        $car = Car::factory()->create(['is_active' => true]);
        Booking::factory()->create([
            'car_id' => $car->id,
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
        ]);

        $response = $this->delete("/admin/cars/{$car->id}?key={$this->adminKey}");

        $response->assertRedirect("/admin/cars?key={$this->adminKey}");
        $response->assertSessionHas('error');
        $car->refresh();
        $this->assertTrue($car->is_active);
    }
}