<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Kemanyanki Contractors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: linear-gradient(135deg, #14283F 0%, #0E2342 100%); padding: 1rem;
               font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .login-card { background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.4);
                      max-width: 420px; width: 100%; padding: 3rem 2.5rem; border-top: 4px solid #D68B32; }
        .login-title { text-align: center; color: #14283F; font-weight: 700; margin-bottom: 0.25rem; font-size: 1.5rem; }
        .login-subtitle { text-align: center; color: #6c757d; font-size: 0.9rem; margin-bottom: 2rem; }
        .form-label { color: #252A30; font-weight: 500; font-size: 0.9rem; }
        .form-control { border: 1.5px solid #e0e0e0; border-radius: 8px; padding: 0.75rem 1rem; }
        .form-control:focus { border-color: #D68B32; box-shadow: 0 0 0 0.2rem rgba(214,139,50,0.15); }
        .btn-primary-navy { background: #14283F; color: #fff; border: none; border-radius: 8px;
                            padding: 0.75rem 1rem; font-weight: 600; width: 100%; }
        .btn-primary-navy:hover { background: #1d3557; color: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1 class="login-title">Set New Password</h1>
        <p class="login-subtitle">Enter your new password below.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email', $email) }}" required readonly>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" name="password" id="password" class="form-control"
                       required minlength="8" autocomplete="new-password">
                <small class="text-muted">Minimum 8 characters.</small>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control" required minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary-navy">
                <i class="fas fa-check me-2"></i> Reset Password
            </button>
        </form>
    </div>
</body>
</html>