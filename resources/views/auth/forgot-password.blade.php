<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>VeracityHub – Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --vh-green: #22c55e;
            --vh-border: #e5e7eb;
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
        .auth-wrapper { width: 100%; max-width: 420px; padding: 24px; }
        .auth-card {
            background-color: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(15,23,42,.06);
            padding: 32px 32px 28px;
            border: 1px solid #f3f4f6;
        }
        .brand-logo { height: 38px; }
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
        }
        .form-control:focus {
            border-color: var(--vh-green);
            box-shadow: 0 0 0 1px rgba(34,197,94,.35);
        }
        .btn-primary-vh {
            background-color: var(--vh-green);
            border-color: var(--vh-green);
            border-radius: 999px;
            font-weight: 600;
            padding: 0.65rem 1rem;
            font-size: 0.95rem;
        }
        .btn-primary-vh:hover { filter: brightness(1.05); }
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
        .auth-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-2">
            <img src="/assets/logo.png" alt="VeracityHub" class="brand-logo">
        </div>

        <h1 class="auth-title">Forgot your password?</h1>
        <p class="auth-subtitle">
            Enter the email associated with your account and we’ll send a reset link.
        </p>

        @if (session('status'))
            <div class="alert alert-success small py-2">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Work Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autofocus
                       placeholder="you@example.com">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary-vh w-100">
                Send reset link
            </button>
        </form>

        <div class="auth-footer">
            Remembered your password?
            <a href="{{ route('login') }}">Back to sign in</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
