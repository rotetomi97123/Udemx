@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Car</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form action="{{ route('admin.cars.update', $car) }}?key={{ config('app.admin_key') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label"><i class="fas fa-car"></i> Car Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $car->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="daily_price" class="form-label"><i class="fas fa-dollar-sign"></i> Daily Price</label>
                            <input type="number" class="form-control" id="daily_price" name="daily_price" value="{{ old('daily_price', $car->daily_price) }}" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label"><i class="fas fa-image"></i> Car Image</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            @if($car->image_path)
                                <small class="form-text text-muted">Leave empty to keep current image</small>
                            @endif
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ old('is_active', $car->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active"><i class="fas fa-toggle-on"></i> Active</label>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.cars.index') }}?key={{ config('app.admin_key') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update Car</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection