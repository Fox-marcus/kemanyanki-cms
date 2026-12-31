@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">
                Welcome back, <strong>{{ auth()->user()->name }}</strong>.
                <small class="text-muted">({{ auth()->user()->getRoleNames()->first() ?? 'no role' }})</small>
            </p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted small mb-1">Pages</h6>
                    <h2 class="mb-0">{{ \App\Models\Page::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted small mb-1">Services</h6>
                    <h2 class="mb-0">{{ \App\Models\Service::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted small mb-1">Projects</h6>
                    <h2 class="mb-0">{{ \App\Models\Project::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted small mb-1">Inquiries</h6>
                    <h2 class="mb-0">{{ \App\Models\Inquiry::count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <p class="mb-0 text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Phase 4 will add full admin modules (Pages, Services, Projects, News, Media, Users, Settings, etc.).
                Numbers above are <strong>real DB counts</strong> — no fake data.
            </p>
        </div>
    </div>
@endsection