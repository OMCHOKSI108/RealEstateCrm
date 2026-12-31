@extends('layouts.auth')

@section('title', __('Server Requirements'))

@section('content')
<div class="card card-md">
    <div class="card-body">
        <h2 class="mb-2 text-dark">{{ __('Server Requirements') }}</h2>
        <p class="text-secondary mb-4">{{ __('RRRGroupCRM checks your server to make sure everything is ready.') }}</p>

        @include('install._stepper', ['currentStep' => 2])

        @if($installContext['served_from_public'])
            <div class="alert alert-warning mb-4 text-dark" style="border: 1px solid rgba(0,0,0,0.12); background: #fff3cd;">
                <h4 class="alert-title">{{ __('Public URL detected') }}</h4>
                <p class="mb-2">{{ __('You are opening the installer through a URL that contains /public. That is acceptable for testing, but your final site URL should not include /public.') }}</p>
                <p class="mb-0">{{ __('The installer will save APP_URL as:') }} <code class="text-dark">{{ $installContext['detected_app_url'] }}</code></p>
            </div>
        @endif

        <div class="alert alert-info mb-4">
            <h4 class="alert-title">{{ __('Detected install path') }}</h4>
            <p class="mb-1">{{ __('Current base path:') }} <code>{{ $installContext['display_base_path'] }}</code></p>
            <p class="mb-0">{{ __('APP_URL will be saved as:') }} <code>{{ $installContext['detected_app_url'] }}</code></p>
        </div>

        {{-- Overall progress --}}
        @php
            $totalPassed = $reqPassed + $envPassed + $permPassed;
            $totalChecks = $reqTotal + $envTotal + $permTotal;
            $pct = $totalChecks > 0 ? round(($totalPassed / $totalChecks) * 100) : 0;
        @endphp
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-dark fw-bold">{{ __('Overall') }}</span>
                <span class="text-dark fw-bold">{{ $totalPassed }}/{{ $totalChecks }}</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar {{ $allPassed ? 'bg-green' : 'bg-yellow' }}" style="width: {{ $pct }}%" role="progressbar"></div>
            </div>
        </div>

        {{-- PHP Extensions --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="text-dark mb-0">{{ __('PHP Extensions') }}</h4>
            <span class="badge {{ $reqPassed === $reqTotal ? 'bg-green-lt' : 'bg-yellow-lt' }}">{{ $reqPassed }}/{{ $reqTotal }}</span>
        </div>
        @include('install._partials.requirements.panel-6')

        {{-- Fix instructions for missing extensions --}}
        @php
            $missingExts = array_filter($requirements, fn ($r) => !$r['passed'] && $r['ext']);
        @endphp
        @if(count($missingExts) > 0)
            @include('install._partials.requirements.panel-5')
        @endif

        {{-- Installer Environment --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="text-dark mb-0">{{ __('Installer Environment') }}</h4>
            <span class="badge {{ $envPassed === $envTotal ? 'bg-green-lt' : 'bg-yellow-lt' }}">{{ $envPassed }}/{{ $envTotal }}</span>
        </div>
        @include('install._partials.requirements.panel-4')

        @php
            $failedEnvChecks = array_filter($environmentChecks, fn ($check) => $check['required'] && !$check['passed']);
        @endphp
        @if(count($failedEnvChecks) > 0)
            <div class="alert alert-warning mb-4 text-dark" style="border: 1px solid rgba(0,0,0,0.12); background: #fff3cd;">
                <h4 class="alert-title">{{ __('How to fix installer environment issues') }}</h4>
                <ul class="mb-0">
                    @foreach($failedEnvChecks as $check)
                        <li>
                            <strong>{{ $check['name'] }}:</strong> {{ $check['detail'] }}
                            @if(!empty($check['remediation']))
                                <div class="mt-1">{{ $check['remediation'] }}</div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $failedPermissionChecks = array_filter($permissionChecks, fn ($check) => !$check['passed']);
            $failedFolders = array_map(fn ($check) => $check['name'], $failedPermissionChecks);
        @endphp
        @if(count($failedEnvChecks) > 0 || count($failedPermissionChecks) > 0)
            @include('install._partials.requirements.panel-3')
        @endif

        {{-- Folder Permissions --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h4 class="text-dark mb-0">{{ __('Folder Permissions') }}</h4>
            <span class="badge {{ $permPassed === $permTotal ? 'bg-green-lt' : 'bg-yellow-lt' }}">{{ $permPassed }}/{{ $permTotal }}</span>
        </div>
        @include('install._partials.requirements.panel-2')

        <div class="alert alert-secondary mb-4">
            <h4 class="alert-title">{{ __('Deployment guidance') }}</h4>
            @if($installContext['is_subdirectory'])
                <p class="mb-2">{{ __('Subdirectory install detected. Keep your public URL rooted at :path and do not publish a final APP_URL that ends in /public.', ['path' => $installContext['display_base_path']]) }}</p>
            @else
                <p class="mb-2">{{ __('Root install detected. The recommended production setup is still to point your domain or virtual host at the public/ directory when possible.') }}</p>
            @endif
            <p class="mb-0">{{ __('For shared hosting and evaluation environments, use the root bootstrap files included with the package or follow the explicit subfolder examples in INSTALLATION.md.') }}</p>
        </div>

        {{-- Actions --}}
        @include('install._partials.requirements.panel')

        {{-- Server info --}}
        <div class="mt-4 pt-3 border-top">
            <div class="row text-secondary" style="font-size: 13px;">
                <div class="col-auto"><strong>PHP:</strong> {{ PHP_VERSION }}</div>
                <div class="col-auto"><strong>{{ __('Server:') }}</strong> {{ $_SERVER['SERVER_SOFTWARE'] ?? __('Unknown') }}</div>
                <div class="col-auto"><strong>{{ __('OS:') }}</strong> {{ PHP_OS }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
