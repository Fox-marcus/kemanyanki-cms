<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kemanyanki Contractors') | {{ \App\Models\Setting::get('company_short_name', 'Kemanyanki Contractors') }}</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('default_meta_description', 'Kemanyanki Contractors — construction, civil engineering, manpower, general supply and mining support services in Tanzania.'))">
    <meta name="robots" content="index, follow">

    <link rel="icon" href="{{ asset(\App\Models\Setting::get('company_favicon', 'images/brand/favicon-32x32.png')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/website.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    @include('website.layouts.partials.header')

    <main>
        @yield('content')
    </main>

    @include('website.layouts.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>