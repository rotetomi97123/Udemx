<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Services\BookingService;

class AdminBookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }
    public function index()
    {
        $bookings = Booking::with('car')->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function destroy($id)
    {
        $this->bookingService->deleteBooking($id);

        return redirect()->route('admin.bookings.index', ['key' => config('app.admin_key')])->with('success', 'Booking deleted successfully.');
    }
}
