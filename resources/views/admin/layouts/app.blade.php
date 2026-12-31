<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Kemanyanki Contractors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #F5F6F7; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .navbar-admin { background: #14283F; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .navbar-admin .navbar-brand, .navbar-admin .nav-link, .navbar-admin .navbar-text { color: #fff !important; }
        .admin-content { padding: 2rem; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.06); border-radius: 12px; }
        .btn-primary { background: #14283F; border-color: #14283F; }
        .btn-primary:hover { background: #1d3557; border-color: #1d3557; }
        .btn-outline-light:hover { background: #fff; color: #14283F; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-admin navbar-expand-lg px-3">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-hard-hat me-2"></i> Kemanyanki Admin
        </a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="{{ route('admin.profile.edit') }}" class="navbar-text small d-none d-md-inline text-decoration-none text-white"><i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name ?? 'Guest' }}</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="admin-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>