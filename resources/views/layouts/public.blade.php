<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to VeracityHub</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons (for bottom nav) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Base styles -->
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            margin: 0;
            background-color: #FDFDFC; /* light page background */
            color: #1b1b18;
        }
        .dark body { background-color: #0a0a0a; color: #ededec; }
        .shadow { box-shadow: 0 0 1px 0 rgba(0,0,0,0.03), 0 1px 2px 0 rgba(0,0,0,0.06); }
        .rounded { border-radius: 0.25rem; }

        /* Dark, subtle gradient header (so the white logo pops) */
        .vh-nav {
            background: linear-gradient(90deg, #0b1020 0%, #0d1326 40%, #0e162c 100%);
        }
        .vh-nav .nav-link { color: rgba(255,255,255,.8); }
        .vh-nav .nav-link:hover,
        .vh-nav .nav-link:focus { color: #fff; }
        .vh-nav .nav-link.active {
            color: #fff; position: relative;
        }
        .vh-nav .nav-link.active::after {
            content: ""; position: absolute; left: .5rem; right: .5rem; bottom: .35rem;
            height: 2px; border-radius: 2px; background: #5ec8ff; opacity: .9;
        }
        .vh-signin {
            background: #5ec8ff; border: none; color: #081420;
        }
        .vh-signin:hover { background: #7ad3ff; color: #081420; }

        /* Dark mobile bottom nav to match header */
        .vh-bottom-nav {
            background: linear-gradient(180deg, #0e162c 0%, #0b1020 100%);
        }
        .vh-bottom-nav .nav-link { color: rgba(255,255,255,.85); }
        .vh-bottom-nav .nav-link.active {
            background: rgba(255,255,255,.08); color: #fff;
        }
        .vh-bottom-nav i { display: block; font-size: 1.1rem; }
        .vh-bottom-nav .small { font-size: .72rem; line-height: 1; }

        /* Mobile gutters & space for fixed bottom nav */
        @media (max-width: 575.98px) {
            .gutter-mobile { --bs-gutter-x: 1.25rem; }
            main { padding-bottom: 72px; } /* height of bottom nav */
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">

<!-- Site Header -->
<header class="vh-nav border-bottom border-dark-subtle shadow-sm sticky-top" style="background-color: #000000 !important;">
    <nav class="navbar navbar-expand-lg navbar-dark container px-3 px-sm-4" style="background-color: #000000 !important;">
        <a class="navbar-brand d-flex align-items-center py-2" href="{{ url('/') }}">
            <img src="/logo.png" alt="VeracityHub" height="44" class="me-2">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="mainNav" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
{{--                <li class="nav-item">--}}
{{--                    <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ url('/products') }}">Products</a>--}}
{{--                </li>--}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('docs*') ? 'active' : '' }}" href="{{ url('/v2/docs/phone-verify') }}">Docs</a>
                </li>
{{--                <li class="nav-item">--}}
{{--                    <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>--}}
{{--                </li>--}}
{{--                <li class="nav-item ms-lg-3">--}}
{{--                    <a class="btn vh-signin px-3 py-2 rounded-2" href="{{ url('/signin') }}">Sign In</a>--}}
{{--                </li>--}}
            </ul>
        </div>
    </nav>
</header>

<!-- Content Container -->
<main class="container flex-grow-1 py-4 py-sm-5 px-3 px-sm-0">
    <div class="row gutter-mobile g-3 g-sm-4">
        <div class="col-12">
            @yield('content')
        </div>
    </div>
</main>

{{--<!-- Mobile App-Style Bottom Navigation (xs/sm only) -->--}}
{{--<nav class="navbar d-sm-none navbar-dark vh-bottom-nav border-top border-dark-subtle fixed-bottom">--}}
{{--    <ul class="nav nav-pills nav-fill w-100">--}}
{{--        <li class="nav-item">--}}
{{--            <a class="nav-link py-2 {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">--}}
{{--                <i class="bi bi-house"></i>--}}
{{--                <div class="small">Home</div>--}}
{{--            </a>--}}
{{--        </li>--}}
{{--        <li class="nav-item">--}}
{{--            <a class="nav-link py-2 {{ request()->is('search*') ? 'active' : '' }}" href="{{ url('/search') }}">--}}
{{--                <i class="bi bi-search"></i>--}}
{{--                <div class="small">Search</div>--}}
{{--            </a>--}}
{{--        </li>--}}
{{--        <li class="nav-item">--}}
{{--            <a class="nav-link py-2 {{ request()->is('account*') ? 'active' : '' }}" href="{{ url('/account') }}">--}}
{{--                <i class="bi bi-person"></i>--}}
{{--                <div class="small">Account</div>--}}
{{--            </a>--}}
{{--        </li>--}}
{{--        <li class="nav-item">--}}
{{--            <a class="nav-link py-2 {{ request()->is('menu*') ? 'active' : '' }}" href="{{ url('/menu') }}">--}}
{{--                <i class="bi bi-list"></i>--}}
{{--                <div class="small">Menu</div>--}}
{{--            </a>--}}
{{--        </li>--}}
{{--    </ul>--}}
{{--</nav>--}}

<footer class="text-center py-4 text-muted">
    <p class="mb-0">
        &copy; VeracityHub {{ date('Y') }} |
        <a href="{{ route('terms') }}">Terms of Use</a> |
        <a href="{{ route('privacy') }}">Privacy Policy</a>
    </p>
</footer>

<!-- Bootstrap 5 JS (Bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>
