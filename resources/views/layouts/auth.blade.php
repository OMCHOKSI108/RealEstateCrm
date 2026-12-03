@php
    $brandingTenant = $brandingTenant ?? null;
    $brandName = $brandingTenant?->branding_name;
    $brandLogo = $brandingTenant?->logo_path;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>@yield('title', __('Login'))@if($brandName) - {{ $brandName }}@endif</title>
    @if($brandLogo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $brandLogo) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    @stack('styles')
    @if(file_exists(public_path('build/manifest.json')))
        @vite('resources/css/app.css')
    @endif
    <link rel="stylesheet" href="{{ asset('css/crm-theme.css') }}">
    @include('layouts._company-theme', ['themeColor' => $brandingTenant?->theme_color])
</head>
<body class="crm-auth d-flex flex-column">
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" defer></script>
    <main class="page page-center">
        <div class="container container-tight py-4">
            @if($brandName || $brandLogo)
            <div class="text-center mb-4">
                <a href="{{ url('/') }}">
                    @if($brandLogo)
                        <img src="{{ asset('storage/' . $brandLogo) }}" alt="" style="max-height: 60px; max-width: 280px;">
                    @endif
                    @if($brandName)
                        <span class="d-block mt-2 fw-semibold">{{ $brandName }}</span>
                    @endif
                </a>
            </div>
            @endif
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>
