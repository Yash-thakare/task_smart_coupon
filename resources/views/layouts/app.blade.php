<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SmartCoupon Shop')</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5; font-family:sans-serif;">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary px-4 py-2">
        <a class="navbar-brand" href="{{ route('products.index') }}">
            🛍 SmartCoupon
        </a>

        <div class="ms-auto">
            @if(session('is_premium'))
            <span class="badge bg-warning text-dark">Premium</span>
            @endif

            <a href="{{ route('cart.index') }}" class="btn btn-light btn-sm ms-2">
                🛒 Cart ({{ count(session('cart', [])) }})
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')

</body>

</html>