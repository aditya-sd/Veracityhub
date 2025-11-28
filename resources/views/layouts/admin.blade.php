<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','VeracityHub')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons (optional) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Flatpickr (date picker) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- DataTables (Bootstrap 5 styling) --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/dt-2.1.8/r-3.0.3/datatables.min.css"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Science+Gothic:wght@100..900&family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/layouts.admin.css" />

    <style>
        :root{
            --vh-green:#22c55e;
            --vh-blue:#10b981;

            --font-sans: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI",
            system-ui, -system-ui, sans-serif;
            --font-mono: "Space Mono", ui-monospace, SFMonoText, Menlo, Monaco,
            Consolas, "Liberation Mono", "Courier New", monospace;
            --font-display: "Science Gothic", "Plus Jakarta Sans", system-ui, sans-serif;
        }

        /* Global typography */
        html, body {
            font-family: var(--font-sans);
        }

        /* Make sure common elements inherit the base font */
        body,
        h1, h2, h3, h4, h5, h6,
        p, span, small,
        a, button,
        label,
        input, select, textarea,
        li, dd, dt {
            font-family: inherit;
        }

        /* Optional: use Space Mono for code blocks */
        code, pre, kbd, samp {
            font-family: var(--font-mono);
        }

        /* Optional: use Science Gothic for big display headings */
        .display-heading,
        .hero-title {
            font-family: var(--font-display);
        }

        body{ background:#f7f7f8; }
        .sidebar{ width:260px; background:#ffffff; border-right:1px solid #ececec; }
        .sidebar .nav-link{ color:#475569; font-weight:600; border-radius:.5rem; }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover{ background:#f1f5f9; color:#111827; }
        .kpi-card .dot{ width:10px; height:10px; border-radius:50%; display:inline-block; margin-left:.35rem; background:var(--vh-green); }
        .pill{border-radius:999px;padding:.2rem .6rem;font-weight:700}
        .up{background: #dbfbe7;color: #22c15d
        }
        .down{background:#fee2e2;color:#dc2626}
        .degraded{background:#fff7ed;color:#9a3412}
        .tiny{font-size:.825rem}
        .card-soft{ border:1px solid #eef0f3; }
        .chart-card{ min-height:340px; }

        .plus-jakarta-sans-regular {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-optical-sizing: auto;
            font-weight: 400;
            font-style: normal;
        }

        .plus-jakarta-sans-bold {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 700;
            font-style: normal;
        }

        .plus-jakarta-sans-regular-italic {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 400;
            font-style: italic;
        }

        .plus-jakarta-sans-bold-italic {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 700;
            font-style: italic;
        }

        /* Mobile Drawer Base */
      #sidebar {
      width: 260px;
      background: #ffffff;
      border-right: 1px solid #ececec;
    }

     /* Mobile behavior */
    @media (max-width: 768px) {
    #sidebar {
        position: fixed;
        top: 0;
        left: -260px;
        height: 100vh;
        z-index: 1050;
        transition: left 0.3s ease;
    }

    #sidebar.open {
        left: 0;
    }

    #sidebarOverlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        backdrop-filter: blur(2px);
        z-index: 1040;
        display: none;
    }

    #sidebarOverlay.show {
        display: block;
    }
     }

    </style>

    @stack('styles')
</head>
<body>

{{-- Top Bar --}}
<nav class="navbar navbar-expand-md bg-white border-bottom sticky-top w-100">
    <div class="container-fluid">
        <div class="d-flex align-items-center flex-shrink-0">
         <!-- Mobile Toggle Button -->
         <button class="btn d-md-none me-2" id="sidebarToggle">
           <i class="bi bi-list fs-3"></i>
         </button>

         <a class="navbar-brand d-flex align-items-center" href="{{ url('/dashboard') }}">
        <img src="/assets/logo.png" alt="VeracityHub" height="37" class="me-2">
        </a>
    </div>
        

        {{-- Search Box --}}
        <form class="d-none d-md-block flex-grow-1 mx-3" role="search">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input class="form-control" type="search" placeholder="Search…" aria-label="Search">
            </div>
        </form>

        <ul class="navbar-nav ms-auto align-items-center gap-3">
            {{-- Alert Bell --}}
            <li class="nav-item position-relative">
                <a href="#" class="nav-link position-relative">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size: 0.65rem; transform: translate(-40%, 20%);">
                        3
                        <span class="visually-hidden">unread alerts</span>
                    </span>
                </a>
            </li>

            {{-- User Dropdown --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                    <img src="https://i.pravatar.cc/40" class="rounded-circle me-2" width="32" height="32" alt="">
                    <span class="fw-semibold">Amanda Smith</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><a class="dropdown-item" href="#">Help</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<div class="d-flex">
    {{-- Sidebar --}}
    <aside class="sidebar flex-column" id="sidebar">
        <nav class="nav flex-column gap-1 flex-grow-1 overflow-auto p-3">

            <a class="nav-link @yield('nav.dashboard')" href="{{ route('dashboard.index') }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
             <a href="{{ route('superAdmin.companies.index') }}"
            class="nav-link {{ request()->is('superAdmin/companies*') ? 'fw-bold' : '' }}">
                 <i class="bi bi-building me-2"></i>Companies</a>
            <a class="nav-link" href="#"><i class="bi bi-graph-up me-2"></i>Reports</a>
            <a class="nav-link" href="#"><i class="bi bi-credit-card me-2"></i>Billing & Payments</a>
            <a class="nav-link" href="#"><i class="bi bi-life-preserver me-2"></i>Support</a>

            <div class="small text-uppercase mt-3 mb-1 text-muted">Projects</div>
            <a class="nav-link" href="#"><i class="bi bi-kanban me-2"></i>Projects</a>
            <a class="nav-link" href="#"><i class="bi bi-key me-2"></i>API Keys</a>
            <a class="nav-link" href="#"><i class="bi bi-file-earmark-arrow-up me-2"></i>File Upload Flow</a>

        </nav>

        {{-- Footer stays visible ALWAYS --}}
        <div class="sidebar-footer p-3 border-top small text-muted">
            <div>&copy; {{ date('Y') }} VeracityHub</div>
            <a href="#" class="d-block link-secondary text-decoration-none">Privacy Policy</a>
            <a href="#" class="d-block link-secondary text-decoration-none">Terms & Conditions</a>
        </div>
    </aside>
    <div id="sidebarOverlay"></div>

    {{-- Main --}}
    <main class="flex-fill">
        <div class="container-fluid p-4">
            @yield('content')
        </div>
    </main>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>

{{-- Flatpickr --}}
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

{{-- DataTables (with Bootstrap 5) --}}
<script src="https://cdn.datatables.net/v/bs5/dt-2.1.8/r-3.0.3/datatables.min.js"></script>

<script>
    // Global date picker (header)
    flatpickr("#globalDatePicker", {
        mode: "range",
        altInput: true,
        altFormat: "M j, Y",
        dateFormat: "Y-m-d"
    });
</script>

<script>
document.getElementById("sidebarToggle").addEventListener("click", () => {
    document.getElementById("sidebar").classList.add("open");
    document.getElementById("sidebarOverlay").classList.add("show");
});

document.getElementById("sidebarOverlay").addEventListener("click", () => {
    document.getElementById("sidebar").classList.remove("open");
    document.getElementById("sidebarOverlay").classList.remove("show");
});
</script>

@stack('scripts')
</body>
</html>
