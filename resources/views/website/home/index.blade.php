@extends('website.layouts.app')

@section('title', 'Building Excellence. Delivering Solutions. Creating Lasting Value.')

@php
    use App\Models\Setting;

    // Hero image (uploaded via Admin → Homepage)
    $heroSetting = Setting::get('hero_image');
    $heroSrc = ($heroSetting && file_exists(public_path($heroSetting))) ? asset($heroSetting) : null;

    // Company facts (from settings — never fabricated)
    $foundedYear = Setting::get('founded_year', '2016');
    $incorporationDate = Setting::get('incorporation_date', '2020-07-03');
    $incorporationYear = date('Y', strtotime($incorporationDate));
    $incorporationLong = date('j F Y', strtotime($incorporationDate));

    // Hero content
    $pill = Setting::get('hero_pill', "Building Tanzania's Future Since {$foundedYear}");
    $h1 = Setting::get('hero_headline_1', 'Building Excellence.');
    $h2 = Setting::get('hero_headline_2', 'Delivering Solutions.');
    $h3Prefix = Setting::get('hero_headline_3_prefix', 'Creating ');
    $h3Accent = Setting::get('hero_headline_3_accent', 'Lasting Value.');
    $heroLead = Setting::get('hero_lead', 'Quality construction, honest service and great value. We deliver world-class infrastructure, engineering and supply solutions across Tanzania.');

    $ctaPrimaryText = Setting::get('hero_cta_primary_text', 'Get a Quote');
    $ctaPrimaryUrl = Setting::get('hero_cta_primary_url', '/contact');
    $ctaSecondaryText = Setting::get('hero_cta_secondary_text', 'Our Services');
    $ctaSecondaryUrl = Setting::get('hero_cta_secondary_url', '/services');

    // Stats
    $stats = Setting::get('hero_stats');
    if (!is_array($stats) || count($stats) === 0) {
        $stats = [
            ['value' => $foundedYear, 'label' => 'Operating Since'],
            ['value' => $incorporationYear, 'label' => 'Incorporated'],
            ['value' => '7', 'label' => 'Core Services'],
        ];
    }
    $visibleStats = array_values(array_filter($stats, fn ($s) => trim((string) ($s['value'] ?? '')) !== '' || trim((string) ($s['label'] ?? '')) !== ''));
@endphp

@section('content')

{{-- ========== HERO (asymmetric editorial) ========== --}}
<section class="hero-v2">
    @if($heroSrc)
        <div class="hero-v2-bg" style="background-image: url('{{ $heroSrc }}');"></div>
    @else
        <div class="hero-v2-bg hero-v2-bg--fallback"></div>
    @endif
    <div class="hero-v2-overlay"></div>

    <div class="container">
        <div class="hero-v2-inner">
            <div class="hero-v2-left">
                @if($pill)
                    <div class="hero-v2-eyebrow">{{ $pill }}</div>
                @endif

                <h1 class="hero-v2-title">
                    @if($h1)<span class="line">{{ $h1 }}</span>@endif
                    @if($h2)<span class="line">{{ $h2 }}</span>@endif
                    @if($h3Prefix || $h3Accent)
                        <span class="line">{{ $h3Prefix }}<em>{{ $h3Accent }}</em></span>
                    @endif
                </h1>

                @if($heroLead)
                    <p class="hero-v2-lead">{{ $heroLead }}</p>
                @endif

                <div class="hero-v2-actions">
                    @if($ctaPrimaryText)
                        <a href="{{ $ctaPrimaryUrl ?: '#' }}" class="hero-v2-cta">
                            {{ $ctaPrimaryText }} <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                    @if($ctaSecondaryText)
                        <a href="{{ $ctaSecondaryUrl ?: '#' }}" class="hero-v2-cta-alt">
                            {{ $ctaSecondaryText }} <i class="fas fa-arrow-up-right-from-square"></i>
                        </a>
                    @endif
                </div>
            </div>

            @if(count($visibleStats) > 0)
                <div class="hero-v2-rail">
                    @foreach($visibleStats as $stat)
                        <div class="hero-v2-rail-item">
                            @if(!empty($stat['value']))
                                <div class="hero-v2-rail-num">{{ $stat['value'] }}</div>
                            @endif
                            @if(!empty($stat['label']))
                                <div class="hero-v2-rail-label">{{ $stat['label'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ========== TICKER (capabilities marquee) ========== --}}
<div class="ticker" aria-hidden="true">
    <div class="ticker-track">
        @foreach(['Civil Engineering', 'Building Construction', 'Mining Support', 'General Supply', 'Manpower Supply', 'Design Services', 'Property Development', 'Civil Engineering', 'Building Construction', 'Mining Support', 'General Supply', 'Manpower Supply', 'Design Services', 'Property Development'] as $cap)
            <span>{{ $cap }}</span>
            <span class="dot">◆</span>
        @endforeach
    </div>
</div>

{{-- ========== 01 — WHO WE ARE ========== --}}
<section class="ed-section">
    <div class="container">
        <div class="ed-grid">
            <aside class="ed-aside">
                <div class="ed-aside-num">01</div>
                <div class="ed-aside-label">Who We Are</div>
            </aside>

            <div class="ed-main">
                <h2 class="ed-title">
                    A registered Tanzanian contractor built on <em>integrity</em>, <em>pride</em>, and hard-won mining experience.
                </h2>

                <div class="ed-columns">
                    <p>
                        Headquartered in Tarime District, Mara Region, Kemanyanki Contractors
                        serves clients across Tanzania with end-to-end construction,
                        engineering, and supply solutions.
                    </p>
                    <p>
                        Our track record in the mining industry stretches back before formal
                        incorporation in July 2020 — giving our clients an edge in understanding
                        the unique demands of large-scale industrial and civil projects.
                    </p>
                </div>

                <div class="ed-facts">
                    <div class="ed-facts-item">
                        <span class="ed-facts-k">Founded</span>
                        <span class="ed-facts-v">{{ $foundedYear }}</span>
                    </div>
                    <div class="ed-facts-item">
                        <span class="ed-facts-k">Incorporated</span>
                        <span class="ed-facts-v">{{ $incorporationLong }}</span>
                    </div>
                    <div class="ed-facts-item">
                        <span class="ed-facts-k">BRELA</span>
                        <span class="ed-facts-v">{{ Setting::get('brela_number', '142041189') }}</span>
                    </div>
                    <div class="ed-facts-item">
                        <span class="ed-facts-k">Head Office</span>
                        <span class="ed-facts-v">Tarime · Mara</span>
                    </div>
                </div>

                @if(Route::has('about'))
                    <a href="{{ route('about') }}" class="ed-link">Read our story <i class="fas fa-arrow-right"></i></a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ========== 02 — WHAT WE DO (numbered service rows) ========== --}}
<section class="ed-section ed-section--alt">
    <div class="container">
        <div class="ed-grid">
            <aside class="ed-aside">
                <div class="ed-aside-num">02</div>
                <div class="ed-aside-label">What We Do</div>
            </aside>

            <div class="ed-main">
                <h2 class="ed-title">
                    Seven disciplines. <em>One accountable partner.</em>
                </h2>

                <div class="svc-list">
                    @forelse($services as $service)
                        @php $t = $service->translations->firstWhere('language_code', 'en'); @endphp
                        @if($t)
                            @php
                                $href = Route::has('services.show') ? route('services.show', $t->slug) : 'javascript:void(0)';
                                $desc = $t->overview ?: 'Professional delivery by Kemanyanki Contractors across Tanzania.';
                            @endphp
                            <a href="{{ $href }}" class="svc-row">
                                <span class="svc-row-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <span class="svc-row-title">{{ $t->title }}</span>
                                <span class="svc-row-desc">{{ \Illuminate\Support\Str::limit($desc, 90) }}</span>
                                <span class="svc-row-arrow">↗</span>
                            </a>
                        @endif
                    @empty
                        <div class="text-center py-5 text-muted">Services will be added by administrator.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== 03 — TRACK RECORD (dark, typographic strip) ========== --}}
<section class="ed-section ed-section--dark">
    <div class="container">
        <div class="ed-grid">
            <aside class="ed-aside">
                <div class="ed-aside-num">03</div>
                <div class="ed-aside-label">Track Record</div>
            </aside>

            <div class="ed-main">
                <h2 class="ed-title">
                    We don't inflate numbers. <em>We stand behind every one we publish.</em>
                </h2>

                <div class="stat-strip">
                    <div class="stat-strip-item">
                        <div class="stat-strip-num">{{ $foundedYear }}</div>
                        <div class="stat-strip-label">Operating since</div>
                    </div>
                    <div class="stat-strip-item">
                        <div class="stat-strip-num">{{ $incorporationYear }}</div>
                        <div class="stat-strip-label">Formally incorporated</div>
                    </div>
                    <div class="stat-strip-item">
                        <div class="stat-strip-num">07</div>
                        <div class="stat-strip-label">Core service lines</div>
                    </div>
                    <div class="stat-strip-item">
                        <div class="stat-strip-num">MARA</div>
                        <div class="stat-strip-label">Registered in Tarime District</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== 04 — WHY KEMANYANKI (pull quote + value rows) ========== --}}
<section class="ed-section">
    <div class="container">
        <div class="ed-grid">
            <aside class="ed-aside">
                <div class="ed-aside-num">04</div>
                <div class="ed-aside-label">Why Us</div>
            </aside>

            <div class="ed-main">
                <blockquote class="pull-quote">
                    Two words hold up every decision we make: <em>integrity</em> and <em>pride</em>.
                </blockquote>

                <div class="vals-list">
                    <div class="vals-row">
                        <span class="vals-row-num">01</span>
                        <h3 class="vals-row-title">Integrity</h3>
                        <p class="vals-row-body">We do what is right. Trust is the foundation of our business — transparency, ethical conduct, and consistency in word and deed.</p>
                    </div>
                    <div class="vals-row">
                        <span class="vals-row-num">02</span>
                        <h3 class="vals-row-title">Pride in Excellence</h3>
                        <p class="vals-row-body">We continuously improve. If you're not getting better, you're falling behind — we teach, encourage, and reward performance.</p>
                    </div>
                    <div class="vals-row">
                        <span class="vals-row-num">03</span>
                        <h3 class="vals-row-title">Safety First</h3>
                        <p class="vals-row-body">Occupational safety and health compliance across every site — because our people go home safe, every day.</p>
                    </div>
                    <div class="vals-row">
                        <span class="vals-row-num">04</span>
                        <h3 class="vals-row-title">Mining Experience</h3>
                        <p class="vals-row-body">Demonstrated track record in mining support before formal incorporation — we understand the demands of industrial sites.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== 05 — CAPABILITIES (editorial grid) ========== --}}
<section class="ed-section ed-section--alt">
    <div class="container">
        <div class="ed-grid">
            <aside class="ed-aside">
                <div class="ed-aside-num">05</div>
                <div class="ed-aside-label">Capabilities</div>
            </aside>

            <div class="ed-main">
                <h2 class="ed-title">
                    Civil works of <em>every kind and nature.</em>
                </h2>

                <div class="cap-grid">
                    @php
                        $caps = [
                            'Civil engineering works',
                            'Building construction',
                            'Mining support services',
                            'Goods & general supply',
                            'Manpower supply',
                            'Design services',
                            'Property development',
                            'Road construction & ground leveling',
                            'Tunnels, aqueducts, canals',
                            'Dams & irrigation works',
                            'River draining',
                            'Real estate development',
                        ];
                    @endphp
                    @foreach($caps as $i => $cap)
                        <div class="cap-item">
                            <span class="cap-num">C.{{ sprintf('%02d', $i + 1) }}</span>
                            <span class="cap-text">{{ $cap }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== CTA (oversized typography) ========== --}}
<section class="cta-v2">
    <div class="container">
        <div class="cta-v2-inner">
            <div class="cta-v2-eyebrow">Ready When You Are</div>
            <h2 class="cta-v2-title">
                Let's build something<br>
                <em>that lasts.</em>
            </h2>

            <div class="cta-v2-row">
                @if(Route::has('contact'))
                    <a href="{{ route('contact') }}" class="cta-v2-btn">
                        Start a project <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
                <div class="cta-v2-meta">
                    <span>Tarime District</span>
                    <span>Mara Region</span>
                    <span>Tanzania Mainland</span>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection