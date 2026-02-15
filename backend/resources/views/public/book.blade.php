<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Car - Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.index') }}"><i class="fas fa-car"></i> Car Rental</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Book Your Car</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('public.search', ['from' => $from, 'to' => $to]) }}" class="btn btn-link mb-3"><i class="fas fa-arrow-left"></i> Back to Results</a>

                        <h4 class="text-primary mb-3"><i class="fas fa-car"></i> {{ $car->name }}</h4>
                        <div class="alert alert-info">
                            <i class="fas fa-calendar-alt"></i> <strong>Booking Period:</strong> {{ $from }} → {{ $to }}<br>
                            <i class="fas fa-clock"></i> <strong>Days:</strong> {{ $days }}<br>
                            <i class="fas fa-dollar-sign"></i> <strong>Daily Rate:</strong> ${{ number_format($car->daily_price, 2) }}<br>
                            <i class="fas fa-calculator"></i> <strong>Total Price:</strong> ${{ number_format($total, 2) }}
                        </div>

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('public.book.store', $car) }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="from" value="{{ $from }}">
                            <input type="hidden" name="to" value="{{ $to }}">

                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-user"></i> Full Name</label>
                                <input class="form-control" name="name" value="{{ old('name') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
                                <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                                <input class="form-control" name="address" value="{{ old('address') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><i class="fas fa-phone"></i> Phone Number</label>
                                <input class="form-control" name="phone" value="{{ old('phone') }}" required>
                            </div>

                            <div class="col-12">
                                <button class="btn btn-success btn-lg w-100" type="submit">
                                    <i class="fas fa-check"></i> Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
