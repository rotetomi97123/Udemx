@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary"><i class="fas fa-car"></i> Manage Cars</h1>
        <a href="{{ route('admin.cars.create') }}?key={{ config('app.admin_key') }}" class="btn btn-success"><i class="fas fa-plus"></i> Add New Car</a>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h3>{{ $cars->count() }}</h3>
                    <p>Total Cars</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h3>{{ $cars->where('is_active', true)->count() }}</h3>
                    <p>Active Cars</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h3>{{ $cars->where('is_active', false)->count() }}</h3>
                    <p>Inactive Cars</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h3>${{ number_format($cars->where('is_active', true)->sum('daily_price') / max($cars->where('is_active', true)->count(), 1), 2) }}</h3>
                    <p>Avg Daily Price</p>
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
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <div class="card shadow">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-list"></i> Cars List</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th><i class="fas fa-car"></i> Name</th>
                        <th><i class="fas fa-dollar-sign"></i> Daily Price</th>
                        <th><i class="fas fa-image"></i> Image</th>
                        <th><i class="fas fa-toggle-on"></i> Status</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cars as $car)
                    <tr>
                        <td>{{ $car->id }}</td>
                        <td><strong>{{ $car->name }}</strong></td>
                        <td>${{ number_format($car->daily_price, 2) }}</td>
                        <td>
                            <img src="{{ $car->image_path ? asset('storage/' . $car->image_path) : 'https://via.placeholder.com/60' }}"
                                 alt="{{ $car->name }}"
                                 class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                        </td>
                        <td>
                            @if($car->is_active)
                                <span class="badge bg-success"><i class="fas fa-check"></i> Active</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-times"></i> Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.cars.edit', $car) }}?key={{ config('app.admin_key') }}" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('admin.cars.destroy', $car) }}?key={{ config('app.admin_key') }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm {{ $car->is_active ? 'btn-danger' : 'btn-success' }}">
                                    <i class="fas fa-{{ $car->is_active ? 'ban' : 'check' }}"></i> {{ $car->is_active ? 'Deactivate' : 'Activate' }}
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

@section('styles')
<style>
    .car-image-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: block;
        margin: 0 auto;
    }
</style>
@endsection