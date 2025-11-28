<style>
    .nav-link {
        position: relative;
        padding-bottom: 4px;
        transition: color 0.3s ease;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0%;
        height: 2px;
        background-color: #22c55e;
        transition: width 0.3s;
    }

    .nav-link:hover::after {
        width: 100%;
    }

    .active-nav::after {
        width: 100%;
        background-color: #22c55e;
    }
</style>

<nav id="sidebar" class="offcanvas-md offcanvas-start bg-black text-white p-3 vh-100 d-flex flex-column" tabindex="-1"
     style="width: 300px; max-width: 100%;">
    <div class="offcanvas-header d-md-none">
{{--        <h5 class="offcanvas-title text-success">{{ config('app.name') }}</h5>--}}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column align-items-start" style="height: 100%;">
        <a href="{{ url('/') }}" class="navbar-brand mb-4">
            <img src="{{ asset('/logo.png') }}" alt="{{ config('app.name') }} Logo" height="60">
        </a>

        <div class="d-flex align-items-center mb-4 ps-3 w-100">
            <div class="avatar bg-white text-black fw-bold rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 1.1rem;">
                {{ strtoupper(substr('Daniel', 0, 1) . substr('Greeson', 0, 1)) }}
            </div>
            <div class="text-white fw-semibold">
                Daniel Greeson
            </div>
        </div>

        <ul class="nav flex-column w-100 ps-3">
            <a href="{{ route('dashboard.index') }}"
               class="nav-link text-white fw-semibold ps-0 fs-5 {{ request()->is('dashboard') ? 'active-nav' : '' }}">
                Dashboard
            </a>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">Integrations</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">Manual Upload</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">FTP Automation</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">Plugins</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">Reporting</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">User Management</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6">Billing</a>
            </li>
            <li class="nav-item mt-2">
                <a href="#" class="nav-link text-white fw-semibold ps-0 fs-6 d-flex justify-content-between align-items-center">
                    Alerts
                    <span class="badge bg-danger rounded-pill ms-2">4</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- Push version to bottom --}}
    <div class="mt-auto w-100 text-center px-3 pb-3">
        <small class="text-muted">VeracityHub v1.2.3</small>
    </div>
</nav>
