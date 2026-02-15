<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Car Rental - Find Your Perfect Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-car"></i> Car Rental</a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('admin.cars.index') }}?key={{ config('app.admin_key') }}" class="btn btn-warning btn-lg">
                    <i class="fas fa-cog"></i> Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container text-center">
            <h1><i class="fas fa-search"></i> Find Your Perfect Car</h1>
            <p>Rent the best cars for your journey at affordable prices</p>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-body">
                            <form class="row g-3" method="GET" action="{{ route('public.search') }}">
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Pick-up Date</label>
                                    <input type="date" name="from" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Return Date</label>
                                    <input type="date" name="to" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-light btn-lg w-100" type="submit">
                                        <i class="fas fa-search"></i> Search Available Cars
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features py-5 bg-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <i class="fas fa-car fa-3x text-primary mb-3"></i>
                    <h4>Wide Selection</h4>
                    <p>Choose from a variety of cars to suit your needs.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h4>Safe & Secure</h4>
                    <p>All our cars are regularly maintained and insured.</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-dollar-sign fa-3x text-warning mb-3"></i>
                    <h4>Affordable Prices</h4>
                    <p>Competitive daily rates for all budgets.</p>
                </div>
            </div>
        </div>
    </section>

    @if (session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if ($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <footer class="bg-dark text-white text-center py-4">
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
            <p>&copy; 2026 Car Rental. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
