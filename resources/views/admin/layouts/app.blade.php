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
        body { background: #F5F6F7; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; min-height: 100vh; }
        .navbar-admin { background: #14283F; box-shadow: 0 2px 8px rgba(0,0,0,.1); height: 56px; position: sticky; top: 0; z-index: 1030; }
        .navbar-admin .navbar-brand, .navbar-admin .nav-link, .navbar-admin .navbar-text { color: #fff !important; }
        .admin-container { display: flex; min-height: calc(100vh - 56px); }
        .admin-sidebar { width: 250px; background: #14283F; flex-shrink: 0; overflow-y: auto; }
        .admin-sidebar .nav-link { color: rgba(255,255,255,.85); font-size: .9rem; padding: .55rem 1rem; border-radius: 6px; margin: 0 .75rem; display: flex; align-items: center; gap: .5rem; }
        .admin-sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .admin-sidebar .nav-link.active { background: #D68B32; color: #fff; font-weight: 500; }
        .admin-sidebar .sidebar-heading { color: rgba(255,255,255,.45); font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; padding: 1rem 1.5rem .5rem; font-weight: 600; }
        .admin-main { flex: 1; padding: 2rem; overflow-x: auto; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.06); border-radius: 12px; }
        .btn-primary { background: #14283F; border-color: #14283F; }
        .btn-primary:hover { background: #1d3557; border-color: #1d3557; }
        .btn-outline-light:hover { background: #fff; color: #14283F; }
        .table { font-size: .9rem; }
        .table > thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .5px; color: #6c757d; font-weight: 600; }
        @media (max-width: 991px) {
            .admin-sidebar { position: fixed; top: 56px; left: 0; bottom: 0; z-index: 1040; transform: translateX(-100%); transition: transform .2s; }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { padding: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-admin navbar-expand-lg px-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-light d-lg-none" id="sidebarToggle" type="button">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand fw-bold mb-0" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-hard-hat me-2"></i> Kemanyanki Admin
            </a>
        </div>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="{{ route('admin.profile.edit') }}"
               class="navbar-text small d-none d-md-inline text-decoration-none text-white">
                <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name ?? 'Guest' }}
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline mb-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="admin-container">
        @include('admin.layouts.partials.sidebar')

        <main class="admin-main">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('adminSidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>