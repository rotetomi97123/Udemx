@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-primary mb-4"><i class="fas fa-calendar-check"></i> Manage Bookings</h1>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h3>{{ $bookings->count() }}</h3>
                    <p>Total Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h3>${{ number_format($bookings->sum('total_price'), 2) }}</h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h3>{{ $bookings->where('start_date', '>', now())->count() }}</h3>
                    <p>Upcoming Bookings</p>
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-list"></i> Bookings List</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th><i class="fas fa-car"></i> Car</th>
                        <th><i class="fas fa-calendar-alt"></i> Start Date</th>
                        <th><i class="fas fa-calendar-alt"></i> End Date</th>
                        <th><i class="fas fa-user"></i> Name</th>
                        <th><i class="fas fa-envelope"></i> Email</th>
                        <th><i class="fas fa-phone"></i> Phone</th>
                        <th><i class="fas fa-dollar-sign"></i> Total Price</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td><strong>{{ $booking->car->name }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}</td>
                        <td>{{ $booking->name }}</td>
                        <td>{{ $booking->email }}</td>
                        <td>{{ $booking->phone }}</td>
                        <td>${{ number_format($booking->total_price, 2) }}</td>
                        <td>
                            <form action="{{ route('admin.bookings.destroy', $booking) }}?key={{ config('app.admin_key') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection