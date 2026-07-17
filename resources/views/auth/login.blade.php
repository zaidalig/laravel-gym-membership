<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gym Membership</title>
    <link rel="stylesheet" href="{{ asset_cdn('fontawesome', 'vendor/fontawesome/css/all.min.css') }}">
    <link href="{{ asset_cdn('bootstrap_css', 'vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<main class="auth-page">
    <div class="auth-panel shadow-sm">
        <div class="mb-4">
            <div class="brand-mark mb-3"><i class="fa-solid fa-dumbbell"></i></div>
            <h1 class="h3 fw-bold">Gym Membership Login</h1>
            <p class="text-muted mb-0">Members, plans, classes, check-ins, and payments.</p>
        </div>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}">@csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', 'owner@example.com') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
                <div class="form-text">Demo password: <strong>password</strong></div>
            </div>
            <button class="btn btn-primary w-100 fw-semibold" type="submit">Login</button>
        </form>
        <div class="mt-4 small text-muted">
            <div><i class="fa-solid fa-user-tie me-1"></i> owner@example.com</div>
            <div><i class="fa-solid fa-person-running me-1"></i> trainer@example.com</div>
            <div><i class="fa-solid fa-headset me-1"></i> receptionist@example.com</div>
            <div><i class="fa-solid fa-eye-slash me-1"></i> viewer@example.com (inactive)</div>
        </div>
    </div>
</main>
</body>
</html>
