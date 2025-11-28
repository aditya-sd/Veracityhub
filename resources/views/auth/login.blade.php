<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>VeracityHub – Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons (optional for social logos) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --vh-green: #22c55e;
            --vh-border: #e5e7eb;
            --vh-input-bg: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Nunito", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: #f9fafb;
            color: #111827;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 24px;
        }

        .auth-card {
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06);
            padding: 32px 32px 28px;
            border: 1px solid #f3f4f6;
        }

        .brand-logo {
            height: 38px;
        }

        .auth-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-top: 18px;
            margin-bottom: 4px;
            text-align: center;
        }

        .auth-subtitle {
            font-size: 0.9rem;
            color: #6b7280;
            text-align: center;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 4px;
        }

        .form-control {
            border-radius: 999px;
            border-color: var(--vh-border);
            padding: 0.6rem 0.9rem;
            font-size: 0.9rem;
            background-color: var(--vh-input-bg);
        }

        .form-control:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.35);
        }

        .btn-primary-vh {
            background-color: var(--vh-green);
            border-color: var(--vh-green);
            border-radius: 999px;
            font-weight: 600;
            padding: 0.65rem 1rem;
            font-size: 0.95rem;
        }

        .btn-primary-vh:hover {
            filter: brightness(1.05);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 18px 0;
        }

        .divider hr {
            flex: 1;
            border-top: 1px solid #e5e7eb;
            margin: 0;
        }

        .divider span {
            padding: 0 10px;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #9ca3af;
            letter-spacing: 0.08em;
        }

        .social-btn {
            border-radius: 999px;
            border-color: #e5e7eb;
            font-size: 0.86rem;
            font-weight: 500;
            padding: 0.55rem 0.9rem;
            background-color: #ffffff;
        }

        .social-btn i {
            font-size: 1rem;
        }

        .social-btn span {
            margin-left: 8px;
        }

        .social-btn:hover {
            background-color: #f9fafb;
        }

        .auth-footer {
            text-align: center;
            font-size: 0.85rem;
            margin-top: 18px;
            color: #6b7280;
        }

        .auth-footer a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .forgot-link {
            font-size: 0.82rem;
            text-decoration: none;
            color: #6b7280;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .form-check-label {
            font-size: 0.82rem;
            color: #4b5563;
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">

        {{-- Logo --}}
        <div class="text-center mb-2">
            {{-- Replace src with your actual logo path --}}
            <img src="/assets/logo.png" alt="VeracityHub" class="brand-logo">
        </div>

        <h1 class="auth-title">Sign in to your account</h1>
        <p class="auth-subtitle">Welcome back. Continue where you left off.</p>

        {{-- Email / Password Login --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Work Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="you@example.com">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label for="password" class="form-label">Password</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••">
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary-vh w-100">
                Sign In
            </button>
        </form>

        {{-- Divider --}}
        <div class="divider">
            <hr>
            <span>Or continue with</span>
            <hr>
        </div>

        {{-- Social Login Buttons --}}
        <div class="d-grid gap-2">
            <a href="{{ route('oauth.redirect', ['provider' => 'google']) }}" class="btn social-btn w-100">
                <i class="bi bi-google"></i>
                <span>Sign in with Google</span>
            </a>

            <a href="{{ route('oauth.redirect', ['provider' => 'linkedin']) }}" class="btn social-btn w-100">
                <i class="bi bi-linkedin"></i>
                <span>Sign in with LinkedIn</span>
            </a>

            <a href="{{ route('oauth.redirect', ['provider' => 'github']) }}" class="btn social-btn w-100">
                <i class="bi bi-github"></i>
                <span>Sign in with GitHub</span>
            </a>
        </div>

        <div class="auth-footer">
            Don’t have an account?
            <a href="{{ route('register') }}">Create one</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
