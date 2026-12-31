@php
    $companyLogo = \App\Models\Setting::get('company_logo', 'images/brand/logo-full.png');
    $companyShort = \App\Models\Setting::get('company_short_name', 'Kemanyanki Contractors');
@endphp

<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg">

            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset($companyLogo) }}" alt="{{ $companyShort }}" class="brand-logo"
                     onerror="this.style.display='none'">
                <span class="brand-stack">
                    <span class="brand-name">Kemanyanki</span>
                    <span class="brand-sub">Contractors · Manpower · Supply</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    @if(Route::has('about'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                        </li>
                    @endif
                    @if(Route::has('services.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a>
                        </li>
                    @endif
                    @if(Route::has('projects.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a>
                        </li>
                    @endif
                    @if(Route::has('testimonials'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('testimonials') ? 'active' : '' }}" href="{{ route('testimonials') }}">Testimonials</a>
                        </li>
                    @endif
                    @if(Route::has('news.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">News</a>
                        </li>
                    @endif
                    @if(Route::has('careers.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('careers.*') ? 'active' : '' }}" href="{{ route('careers.index') }}">Careers</a>
                        </li>
                    @endif
                    @if(Route::has('contact'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                        </li>
                    @endif
                </ul>

                @if(Route::has('contact'))
                    <a href="{{ route('contact') }}" class="btn btn-quote d-none d-lg-inline-flex">
                        <i class="fas fa-phone"></i> Get a Quote
                    </a>
                @endif
            </div>
        </nav>
    </div>
</header>