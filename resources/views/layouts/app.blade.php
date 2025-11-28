<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Bootstrap Icons (if needed) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Flatpickr DARK Theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    <!-- Custom Styles -->
    <style>
        body {
            font-family: "Space Mono", monospace;
            background-color: #0f0f0f;
            color: #ffffff;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            color: #ffffff;
        }

        .space-mono-regular {
            font-family: "Space Mono", monospace;
            font-weight: 400;
            font-style: normal;
        }

        .space-mono-bold {
            font-family: "Space Mono", monospace;
            font-weight: 700;
            font-style: normal;
        }

        .space-mono-regular-italic {
            font-family: "Space Mono", monospace;
            font-weight: 400;
            font-style: italic;
        }

        .space-mono-bold-italic {
            font-family: "Space Mono", monospace;
            font-weight: 700;
            font-style: italic;
        }


        .card {
            font-weight: 500;
            background-color: #1a1a1a;
            border-radius: 12px;
            border: 1px solid #2c2c2c;
        }

        .text-success {
            color: #22c55e !important;
        }

        .text-danger {
            color: #ef4444 !important;
        }

        .badge.bg-success {
            background-color: #22c55e !important;
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .badge.bg-success:hover {
            filter: brightness(1.2);
        }

        .shadow-sm {
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.2);
        }

        .small {
            font-size: 0.85rem;
        }

        .h4 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .fixed-height-card .card {
            height: 500px;
            overflow-y: auto;
        }

        nav .nav-link {
            font-size: 1rem;
            line-height: 1.5;
            margin-left: 0;
        }

        nav .nav-item {
            margin-bottom: 0.25rem;
        }
    </style>
</head>
<body>

<!-- Top Navbar (Mobile) -->
<nav class="navbar navbar-dark bg-black d-md-none px-3">
    <div class="d-flex justify-content-between align-items-center w-100">
        <a href="{{ url('/') }}" class="navbar-brand mb-0">
            <img src="{{ asset('/logo.png') }}" alt="{{ config('app.name') }} Logo" height="60">
        </a>

        <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>

<div class="d-flex">
    <!-- Sidebar (Desktop & Offcanvas Mobile) -->
    @include('components.nav._main_nav')

    <!-- Main Content + Footer -->
    <div class="flex-fill d-flex flex-column min-vh-100">
        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>

        <footer class="bg-black text-white border-top py-3 px-4 small text-center text-md-start">
            <div class="row">
                <div class="col-md-8 d-flex flex-wrap justify-content-center justify-content-md-start gap-3">
                    <a href="/privacy-policy" class="text-decoration-none text-white">Privacy Policy</a>&nbsp;|
                    <a href="/terms-and-conditions" class="text-decoration-none text-white">Terms & Conditions</a>&nbsp;|
                    <a href="/ccpa" class="text-decoration-none text-white">CCPA</a>
                </div>
                <div class="col-md-4 text-center text-md-end text-white mt-2 mt-md-0">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</div>


<!-- jQuery (CDN) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('js/dashboard.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

@stack('scripts')

</body>
</html>
