<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'from' => 'required|date',
            'to' => 'required|date|after:from',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
        ]);

        $car = Car::findOrFail($data['car_id']);

        // Check availability
        $overlapExists = Booking::where('car_id', $car->id)
            ->where('start_date', '<', $data['to'])
            ->where('end_date', '>', $data['from'])
            ->exists();

        if ($overlapExists) {
            return response()->json(['error' => 'Car is not available for the selected period.'], 422);
        }

        $from = Carbon::parse($data['from']);
        $to = Carbon::parse($data['to']);
        $days = $from->diffInDays($to);
        $total = $days * $car->daily_price;

        $booking = Booking::create([
            'car_id' => $car->id,
            'start_date' => $data['from'],
            'end_date' => $data['to'],
            'name' => $data['name'],
            'email' => $data['email'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'days' => $days,
            'total_price' => $total,
        ]);

        return response()->json(['message' => 'Booking created successfully.', 'booking' => $booking], 201);
    }
}