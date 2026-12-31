<aside class="admin-sidebar" id="adminSidebar">
    <nav class="nav flex-column py-3">
        <div class="sidebar-heading">Overview</div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt fa-fw"></i> Dashboard
        </a>

        @php
            $sidebarGroups = [
                'Content' => [
                    ['permission' => 'pages.view',         'route' => 'admin.pages.index',         'pattern' => 'admin.pages.*',         'label' => 'Pages',            'icon' => 'fa-file-alt'],
                    ['permission' => 'services.view',      'route' => 'admin.services.index',      'pattern' => 'admin.services.*',      'label' => 'Services',         'icon' => 'fa-briefcase'],
                    ['permission' => 'projects.view',      'route' => 'admin.projects.index',      'pattern' => 'admin.projects.*',      'label' => 'Projects',         'icon' => 'fa-hard-hat'],
                    ['permission' => 'news.view',          'route' => 'admin.news.index',          'pattern' => 'admin.news.*',          'label' => 'News',             'icon' => 'fa-newspaper'],
                    ['permission' => 'industries.view',    'route' => 'admin.industries.index',    'pattern' => 'admin.industries.*',    'label' => 'Industries',       'icon' => 'fa-industry'],
                    ['permission' => 'clients.view',       'route' => 'admin.clients.index',       'pattern' => 'admin.clients.*',       'label' => 'Clients & Partners','icon' => 'fa-handshake'],
                    ['permission' => 'team.view',          'route' => 'admin.team.index',          'pattern' => 'admin.team.*',          'label' => 'Team',             'icon' => 'fa-users'],
                    ['permission' => 'testimonials.view',  'route' => 'admin.testimonials.index',  'pattern' => 'admin.testimonials.*',  'label' => 'Testimonials',     'icon' => 'fa-comment-dots'],
                    ['permission' => 'certifications.view','route' => 'admin.certifications.index','pattern' => 'admin.certifications.*','label' => 'Certifications',   'icon' => 'fa-certificate'],
                    ['permission' => 'media.view',         'route' => 'admin.media.index',         'pattern' => 'admin.media.*',         'label' => 'Media Library',    'icon' => 'fa-photo-film'],
                ],
                'Operations' => [
                    ['permission' => 'careers.view',       'route' => 'admin.careers.index',       'pattern' => 'admin.careers.*',       'label' => 'Careers',          'icon' => 'fa-user-tie'],
                    ['permission' => 'applications.view',  'route' => 'admin.applications.index',  'pattern' => 'admin.applications.*',  'label' => 'Applications',     'icon' => 'fa-id-badge'],
                    ['permission' => 'inquiries.view',     'route' => 'admin.inquiries.index',     'pattern' => 'admin.inquiries.*',     'label' => 'Inquiries',        'icon' => 'fa-envelope'],
                    ['permission' => 'documents.view',     'route' => 'admin.documents.index',     'pattern' => 'admin.documents.*',     'label' => 'Documents',        'icon' => 'fa-file-pdf'],
                    ['permission' => 'hse.manage',         'route' => 'admin.hse.index',           'pattern' => 'admin.hse.*',           'label' => 'HSE Content',      'icon' => 'fa-shield-halved'],
                    ['permission' => 'quality.manage',     'route' => 'admin.quality.index',       'pattern' => 'admin.quality.*',       'label' => 'Quality Assurance','icon' => 'fa-award'],
                ],
                'Administration' => [
                    ['permission' => 'users.view',         'route' => 'admin.users.index',         'pattern' => 'admin.users.*',         'label' => 'Users',            'icon' => 'fa-user-cog'],
                    ['permission' => 'roles.view',         'route' => 'admin.roles.index',         'pattern' => 'admin.roles.*',         'label' => 'Roles & Permissions','icon' => 'fa-user-shield'],
                    ['permission' => 'menus.manage',       'route' => 'admin.menus.index',         'pattern' => 'admin.menus.*',         'label' => 'Navigation Menus', 'icon' => 'fa-bars'],
                    ['permission' => 'settings.view',      'route' => 'admin.settings.index',      'pattern' => 'admin.settings.*',      'label' => 'Settings',         'icon' => 'fa-cog'],
                    ['permission' => 'seo.manage',         'route' => 'admin.seo.index',           'pattern' => 'admin.seo.*',           'label' => 'SEO',              'icon' => 'fa-magnifying-glass'],
                    ['permission' => 'audit.view',         'route' => 'admin.audit.index',         'pattern' => 'admin.audit.*',         'label' => 'Audit Logs',       'icon' => 'fa-history'],
                ],
            ];
        @endphp

        @foreach($sidebarGroups as $heading => $links)
            @php
                $visibleLinks = [];
                foreach ($links as $link) {
                    if (\Illuminate\Support\Facades\Route::has($link['route']) && auth()->user()->can($link['permission'])) {
                        $visibleLinks[] = $link;
                    }
                }
            @endphp

            @if(count($visibleLinks) > 0)
                <div class="sidebar-heading mt-3">{{ $heading }}</div>
                @foreach($visibleLinks as $link)
                    <a class="nav-link {{ request()->routeIs($link['pattern']) ? 'active' : '' }}"
                       href="{{ route($link['route']) }}">
                        <i class="fas {{ $link['icon'] }} fa-fw"></i> {{ $link['label'] }}
                    </a>
                @endforeach
            @endif
        @endforeach

        <div class="sidebar-heading mt-3">Account</div>
        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
           href="{{ route('admin.profile.edit') }}">
            <i class="fas fa-user fa-fw"></i> Profile
        </a>
        <a class="nav-link {{ request()->routeIs('admin.2fa.*') ? 'active' : '' }}"
           href="{{ route('admin.2fa.index') }}">
            <i class="fas fa-shield-halved fa-fw"></i> Two-Factor Auth
            @if(auth()->user()->two_factor_confirmed_at)
                <i class="fas fa-check-circle ms-auto text-success small"></i>
            @endif
        </a>
    </nav>
</aside>