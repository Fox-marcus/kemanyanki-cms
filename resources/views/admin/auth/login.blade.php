<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Kemanyanki Contractors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #14283F 0%, #0E2342 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 1rem;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            max-width: 420px;
            width: 100%;
            padding: 3rem 2.5rem;
            border-top: 4px solid #D68B32;
        }
        .login-logo { text-align: center; margin-bottom: 1.5rem; }
        .login-logo img { height: 80px; width: auto; }
        .login-title { text-align: center; color: #14283F; font-weight: 700; margin-bottom: 0.25rem; font-size: 1.5rem; }
        .login-subtitle { text-align: center; color: #6c757d; font-size: 0.9rem; margin-bottom: 2rem; }
        .form-label { color: #252A30; font-weight: 500; font-size: 0.9rem; }
        .form-control { border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 0.75rem 1rem; }
        .form-control:focus { border-color: #D68B32; box-shadow: 0 0 0 0.2rem rgba(214, 139, 50, 0.15); }
        .btn-login {
            background: #14283F; color: #fff; border: none; border-radius: 8px;
            padding: 0.75rem 1rem; font-weight: 600; width: 100%;
        }
        .btn-login:hover { background: #1d3557; color: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <img src="{{ asset('images/brand/logo-full.png') }}" alt="Kemanyanki Contractors" onerror="this.style.display='none'">
        </div>
        <h1 class="login-title">Admin Panel</h1>
        <p class="login-subtitle">Sign in to your account</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                       required autocomplete="current-password">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input" value="1">
                <label for="remember" class="form-check-label small">Remember me</label>
            </div>
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> Sign In
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('admin.password.request') }}" class="text-decoration-none small"><i class="fas fa-key me-1"></i> Forgot your password?</a>
        </div>
    </div>
</body>
</html>