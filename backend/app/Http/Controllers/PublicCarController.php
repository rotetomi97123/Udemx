<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class PublicCarController extends Controller
{
    public function index()
    {
        return view('public.index');
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after:from'],
        ]);

        $from = $data['from'];
        $to   = $data['to'];

        $cars = Car::query()
            ->where('is_active', true)
            ->whereDoesntHave('bookings', function ($q) use ($from, $to) {
                $q->where('start_date', '<', $to)
                  ->where('end_date', '>', $from);
            })
            ->orderBy('daily_price')
            ->get();

        return view('public.results', [
            'cars' => $cars,
            'from' => $from,
            'to'   => $to,
        ]);
    }
    
public function showBookingForm(Request $request, Car $car)
{
    $data = $request->validate([
        'from' => ['required', 'date'],
        'to'   => ['required', 'date', 'after:from'],
    ]);

    $from = Carbon::parse($data['from']);
    $to   = Carbon::parse($data['to']);

    $days = $from->diffInDays($to);
    $total = $days * $car->daily_price;

    return view('public.book', [
        'car' => $car,
        'from' => $from->toDateString(),
        'to' => $to->toDateString(),
        'days' => $days,
        'total' => $total,
    ]);
}

public function storeBooking(Request $request, Car $car)
{
    $data = $request->validate([
        'from' => ['required', 'date'],
        'to'   => ['required', 'date', 'after:from'],
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'address' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:50'],
    ]);

    $from = Carbon::parse($data['from'])->toDateString();
    $to   = Carbon::parse($data['to'])->toDateString();

    $overlapExists = Booking::where('car_id', $car->id)
        ->where('start_date', '<', $to)
        ->where('end_date', '>', $from)
        ->exists();

    if ($overlapExists) {
        return back()
            ->withInput()
            ->withErrors(['from' => 'This car is already booked for the selected period.']);
    }

    $days = Carbon::parse($from)->diffInDays(Carbon::parse($to));
    $total = $days * $car->daily_price;

    Booking::create([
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

    return redirect()->route('public.index')->with('success', 'Foglalás sikeres!');
}
}
