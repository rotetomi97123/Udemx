<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;

class BookingService
{
    public function createBooking(array $data, Car $car)
    {
        $from = Carbon::parse($data['from'])->toDateString();
        $to = Carbon::parse($data['to'])->toDateString();

        $overlapExists = Booking::where('car_id', $car->id)
            ->where('start_date', '<', $to)
            ->where('end_date', '>', $from)
            ->exists();

        if ($overlapExists) {
            throw new \Exception('This car is already booked for the selected period.');
        }

        $days = Carbon::parse($from)->diffInDays(Carbon::parse($to));
        $total = $days * $car->daily_price;

        return Booking::create([
            'car_id' => $car->id,
            'start_date' => $from,
            'end_date' => $to,
            'name' => $data['name'],
            'email' => $data['email'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'days' => $days,
            'total_price' => $total,
        ]);
    }

    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
    }
}