<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Registration Complete') }} - {{ $tenant->name }}</title>
    @include('layouts._fonts')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/crm-theme.css') }}?v={{ filemtime(public_path('css/crm-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}?v={{ filemtime(public_path('css/editorial.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/buyer-portal.css') }}?v={{ filemtime(public_path('css/buyer-portal.css')) }}">
    @include('layouts._company-theme', ['themeColor' => $tenant->theme_color])
</head>
<body class="bp-editorial bp-confirmation">
    <div class="main-content">
        <div class="confirmation-card">
            @if($tenant->logo_path)
                <img src="{{ asset('storage/' . $tenant->logo_path) }}" alt="{{ $tenant->name }}" style="max-height: 48px; max-width: 180px; margin-bottom: 1.5rem;">
            @endif

            <div class="confirmation-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <h1>{{ __('Registration Complete!') }}</h1>
            @if(\App\Services\BusinessModeService::isRealEstate($tenant))
            <p>{{ __('Thank you for registering with :company. We will review your preferences and reach out when listings matching your criteria become available.', ['company' => $tenant->name]) }}</p>
            @else
            <p>{{ __('Thank you for registering as a buyer with :company. We will review your information and reach out when properties matching your criteria become available.', ['company' => $tenant->name]) }}</p>
            @endif

            <div class="mt-4">
                <a href="{{ route('buyer-portal.show', $tenant->slug) }}#properties" class="btn btn-portal">
                    {{ \App\Services\BusinessModeService::isRealEstate($tenant) ? __('View Listings') : __('View Properties') }}
                </a>
            </div>
        </div>
    </div>

    <div class="bp-footer">
        <p class="mb-0">&copy; {{ date('Y') }} {{ $tenant->name }}. {{ __('All rights reserved.') }}</p>
    </div>
</body>
</html>
