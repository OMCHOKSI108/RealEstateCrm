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
    @include('layouts._fonts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    @stack('styles')
    @if(file_exists(public_path('build/manifest.json')))
        @vite('resources/css/app.css')
    @endif
    <link rel="stylesheet" href="{{ asset('css/crm-theme.css') }}?v={{ filemtime(public_path('css/crm-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}?v={{ filemtime(public_path('css/editorial.css')) }}">
    @include('layouts._company-theme', ['themeColor' => $brandingTenant?->theme_color])
</head>
@php $showEditorialStory = request()->routeIs('login', 'register', 'password.*'); @endphp
<body class="crm-auth {{ $showEditorialStory ? 'crm-auth-editorial' : 'd-flex flex-column' }}">
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" defer></script>
    @if($showEditorialStory)
        <aside class="crm-auth-story" aria-label="{{ __('A sense of place') }}">
            @include('layouts._editorial-photograph')
            <div class="crm-auth-story-copy">
                <span class="editorial-kicker mb-3">{{ __('Real estate, thoughtfully managed') }}</span>
                <h2>{{ __('A sense of place.') }}<br><em>{{ __('Room to grow.') }}</em></h2>
                <small>{{ __('Architecture & landscape') }} · <a href="https://unsplash.com/photos/sHaEWugVo9s" target="_blank" rel="noopener noreferrer">{{ __('Photography by Alex Geerts / Unsplash') }}</a></small>
            </div>
        </aside>
    @endif
    <main class="page page-center">
        <div class="container @yield('auth-container-class', 'container-tight') py-4">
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
