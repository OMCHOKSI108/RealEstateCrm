<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tenant->buyer_portal_headline ?? $tenant->name . ' - ' . __('Available Properties') }}</title>
    @include('layouts._fonts')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/crm-theme.css') }}?v={{ filemtime(public_path('css/crm-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}?v={{ filemtime(public_path('css/editorial.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/buyer-portal.css') }}?v={{ filemtime(public_path('css/buyer-portal.css')) }}">
    @include('layouts._company-theme', ['themeColor' => $tenant->theme_color])
</head>
<body class="bp-editorial">
    <a class="visually-hidden-focusable bp-skip" href="#properties">{{ __('Skip to properties') }}</a>
    <header class="bp-navigation container">
        <a href="{{ route('buyer-portal.show', $tenant->slug) }}" class="bp-wordmark">{{ $tenant->branding_name ?: $tenant->name }}</a>
        <nav aria-label="{{ __('Main navigation') }}">
            <a href="#properties">{{ __('Properties') }}</a>
            <a href="#register">{{ __('Get in touch') }} <span aria-hidden="true">↗</span></a>
        </nav>
    </header>
    @php $isRE = ($tenant->business_mode ?? 'wholesale') === 'realestate'; @endphp
    @include('buyer-portal._partials.show.portal-headline')

    <div class="container py-5">
        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
            </div>
        @endif

        {{-- Available Properties Section --}}
        <div class="bp-section-heading" id="properties">
            <div><span class="editorial-kicker">{{ __('The collection') }}</span><h2 class="section-heading">{{ __('Available') }} <em>{{ __('properties.') }}</em></h2></div>
            <span class="editorial-kicker">{{ $properties->count() }} {{ __('properties') }}</span>
        </div>

        @if($properties->count() > 0)
            {{-- Filter Bar --}}
            @include('buyer-portal._partials.show.filter-search')

            @include('buyer-portal._partials.show.property-grid')

            <p class="text-muted text-center mt-3" id="no-results" style="display: none;">
                {{ __('No properties match your filters. Try adjusting your search criteria.') }}
            </p>
        @else
            <div class="bp-empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/></svg>
                <h5>{{ __('No Properties Available Yet') }}</h5>
                <p>{{ $isRE ? __('Check back soon for new listings. Register below to be notified when properties become available.') : __('Check back soon for new investment opportunities. Register below to be notified when properties become available.') }}</p>
            </div>
        @endif

        {{-- Registration Form --}}
        @include('buyer-portal._partials.show.register')
    </div>

    {{-- Footer --}}
    <div class="bp-footer">
        <div class="container bp-footer-inner">
            <span class="bp-wordmark">{{ $tenant->branding_name ?: $tenant->name }}</span>
            <p class="mb-0">&copy; {{ date('Y') }} {{ $tenant->name }}. {{ __('All rights reserved.') }}</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('buyer-portal._partials.show.applyfilters')
</body>
</html>
