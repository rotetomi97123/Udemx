<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminCarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = \App\Models\Car::all();
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'daily_price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('images', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        \App\Models\Car::create($data);

        return redirect()->route('admin.cars.index', ['key' => config('app.admin_key')])->with('success', 'Car created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = \App\Models\Car::findOrFail($id);
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'daily_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('images', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $car = \App\Models\Car::findOrFail($id);
        $car->update($data);

        return redirect()->route('admin.cars.index', ['key' => config('app.admin_key')])->with('success', 'Car updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = \App\Models\Car::findOrFail($id);

        if ($car->is_active) {
            // Deactivating: check for future bookings
            $futureBookings = $car->bookings()->where('start_date', '>', now())->count();
            if ($futureBookings > 0) {
                return redirect()->route('admin.cars.index', ['key' => config('app.admin_key')])->with('error', 'Cannot deactivate car with future bookings.');
            }
        }

        $car->update(['is_active' => !$car->is_active]);

        $action = $car->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.cars.index', ['key' => config('app.admin_key')])->with('success', "Car {$action} successfully.");
    }
}
