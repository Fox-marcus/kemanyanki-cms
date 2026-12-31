@php
    use App\Models\Setting;
    $companyName = Setting::get('company_name', 'Kemanyanki Contractors, Manpower & General Supply Co. Limited');
    $companyShort = Setting::get('company_short_name', 'Kemanyanki Contractors');
    $tagline = Setting::get('tagline', 'Together We Can');
    $foundedYear = Setting::get('founded_year', '2016');
    $incorporationDate = Setting::get('incorporation_date', '2020-07-03');
    $email = Setting::get('contact_email');
    $phone = Setting::get('contact_phone');
    $address = Setting::get('physical_address', 'Tarime District, Mara Region, Tanzania Mainland');
    $services = \App\Models\Service::orderBy('display_order')->with('translations')->take(7)->get();
@endphp

<footer class="site-footer">

    {{-- Giant wordmark --}}
    <div class="footer-wordmark">
        <div class="container">
            <h2 class="footer-wordmark-text">KEMANYANKI</h2>
            <span class="footer-wordmark-sub">{{ $tagline }} · Est. {{ $foundedYear }}</span>
        </div>
    </div>

    {{-- Info columns --}}
    <div class="container">
        <div class="footer-grid">
            <div>
                <h6>About</h6>
                <p class="footer-about-tagline">{{ $tagline }}</p>
                <p>
                    Multi-service contractor providing construction, civil engineering,
                    manpower, general supply and mining support services across Tanzania.
                    Operating since {{ $foundedYear }} · Incorporated {{ date('F Y', strtotime($incorporationDate)) }}.
                </p>
            </div>

            <div>
                <h6>Navigate</h6>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    @if(Route::has('about'))<li><a href="{{ route('about') }}">About Us</a></li>@endif
                    @if(Route::has('services.index'))<li><a href="{{ route('services.index') }}">Services</a></li>@endif
                    @if(Route::has('projects.index'))<li><a href="{{ route('projects.index') }}">Projects</a></li>@endif
                    @if(Route::has('news.index'))<li><a href="{{ route('news.index') }}">News</a></li>@endif
                    @if(Route::has('careers.index'))<li><a href="{{ route('careers.index') }}">Careers</a></li>@endif
                    @if(Route::has('contact'))<li><a href="{{ route('contact') }}">Contact</a></li>@endif
                </ul>
            </div>

            <div>
                <h6>Services</h6>
                <ul>
                    @foreach($services as $service)
                        @php $t = $service->translations->firstWhere('language_code', 'en'); @endphp
                        @if($t)
                            <li>
                                @if(Route::has('services.show'))
                                    <a href="{{ route('services.show', $t->slug) }}">{{ $t->title }}</a>
                                @else
                                    {{ $t->title }}
                                @endif
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <div>
                <h6>Get in Touch</h6>
                <ul>
                    @if($address)
                        <li>{{ $address }}</li>
                    @endif
                    @if($email)
                        <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                    @if($phone)
                        <li><a href="tel:{{ $phone }}">{{ $phone }}</a></li>
                    @endif
                    @if(!$email && !$phone)
                        <li class="fst-italic">Contact details being updated.</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="container">
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $companyShort }} — All rights reserved</span>
            <a href="{{ route('admin.login') }}"><i class="fas fa-lock me-1"></i> Admin</a>
        </div>
    </div>

</footer>