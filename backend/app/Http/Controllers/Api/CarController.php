<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);

        $from = $request->from;
        $to = $request->to;

        $cars = Car::where('is_active', true)
            ->whereDoesntHave('bookings', function ($q) use ($from, $to) {
                $q->where('start_date', '<', $to)
                  ->where('end_date', '>', $from);
            })
            ->orderBy('daily_price')
            ->get(['id', 'name', 'daily_price', 'image_path']);

        return response()->json($cars);
    }
}