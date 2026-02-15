<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Available Cars - Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .car-image {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.index') }}"><i class="fas fa-car"></i> Car Rental</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary"><i class="fas fa-list"></i> Available Cars</h1>
            <a class="btn btn-outline-secondary" href="{{ route('public.index') }}"><i class="fas fa-search"></i> New Search</a>
        </div>

        <div class="alert alert-info">
            <i class="fas fa-calendar-alt"></i> <strong>Selected Period:</strong> {{ $from }} → {{ $to }}
        </div>

        @if($cars->isEmpty())
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <h4>No cars available for this period.</h4>
                <p>Try different dates or contact us for more options.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($cars as $car)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            @if($car->image_path)
                                <img src="{{ asset('storage/' . $car->image_path) }}" class="card-img-top car-image" alt="{{ $car->name }}">
                            @else
                                <img src="https://via.placeholder.com/300x200" class="card-img-top car-image" alt="{{ $car->name }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary"><i class="fas fa-car"></i> {{ $car->name }}</h5>
                                <p class="card-text mb-2"><strong>${{ number_format($car->daily_price, 2) }} per day</strong></p>
                                <a class="btn btn-primary mt-auto" href="{{ route('public.book.form', ['car' => $car->id, 'from' => $from, 'to' => $to]) }}">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Car Rental</h5>
                    <p>Your trusted partner for car rentals.</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                    <p><i class="fas fa-envelope"></i> info@carrental.com</p>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <a href="#" class="text-white me-2"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <hr class="my-3">
            <p>&copy; 2026 Car Rental. All rights reserved. | <small><a href="{{ route('admin.cars.index') }}?key={{ config('app.admin_key') }}" class="text-white">Admin</a></small></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
