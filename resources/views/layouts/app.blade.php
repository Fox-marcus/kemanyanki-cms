<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Kemanyanki" height="60">
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Nyumbani</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Kuhusu</a></li>
                    <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Huduma</a></li>
                    <li><a href="{{ route('projects') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">Miradi</a></li>
                    <li><a href="{{ route('news') }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">Habari</a></li>
                    <li><a href="{{ route('csr') }}" class="{{ request()->routeIs('csr') ? 'active' : '' }}">CSR</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Wasiliana</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="{{ route('contact') }}" class="btn">Wasiliana</a>
                <div class="mobile-toggle"><i class="fas fa-bars"></i></div>
            </div>
        </div>
    </div>
</header>