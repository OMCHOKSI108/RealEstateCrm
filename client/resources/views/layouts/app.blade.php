@php
    $brandingTenant = auth()->user()?->tenant;
    $brandName = $brandingTenant?->branding_name;
    $brandLogo = $brandingTenant?->logo_path;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Dashboard'))@if($brandName) - {{ $brandName }}@endif</title>
    @if($brandLogo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $brandLogo) }}">
    @endif
    @include('layouts._fonts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler-vendors.min.css">
    @include('layouts._partials.app.panel-6')
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}?v={{ filemtime(public_path('css/mobile.css')) }}">
    @include('layouts._pwa')
    @stack('styles')
    @if(file_exists(public_path('build/manifest.json')))
        @vite('resources/css/app.css')
    @endif
    @include('layouts._partials.app.render-ai-markdown-to-html')
    <link rel="stylesheet" href="{{ asset('css/crm-theme.css') }}?v={{ filemtime(public_path('css/crm-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/editorial.css') }}?v={{ filemtime(public_path('css/editorial.css')) }}">
    @include('layouts._company-theme', ['themeColor' => $brandingTenant?->theme_color])
</head>
<body class="layout-fluid" data-bs-theme="{{ auth()->check() && auth()->user()->theme === 'dark' ? 'dark' : 'light' }}">
    <a href="#main-content" class="visually-hidden-focusable">{{ __('Skip to main content') }}</a>
    @if(session('impersonating'))
    <div class="alert alert-warning text-center mb-0 rounded-0">
        {{ __('You are impersonating') }} <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->tenant->name }}).
        <a href="{{ route('settings.stopImpersonation') }}" class="alert-link">{{ __('Stop Impersonation') }}</a>
    </div>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" defer></script>
    <div class="page">
        <!-- Sidebar -->
        @include('layouts._partials.app.sidebar-menu')
        <!-- Main Content -->
        <main class="page-wrapper">
            <div class="page-header d-print-none">
                <div class="container-xl">
                    @include('layouts._partials.app.global-search-wrap')
                    @hasSection('breadcrumbs')
                    <div class="row">
                        <div class="col">
                            <nav aria-label="{{ __('Breadcrumb') }}">
                                <ol class="breadcrumb">
                                    @yield('breadcrumbs')
                                </ol>
                            </nav>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="page-body">
                <div class="container-xl" id="main-content">
                    <div id="toast-container" aria-live="polite" aria-atomic="true" style="position:fixed;top:4.5rem;right:1.5rem;z-index:10500;display:flex;flex-direction:column;gap:0.5rem;max-width:400px;"></div>
                    @if(session('success'))
                    <script>document.addEventListener('DOMContentLoaded',function(){window.showToast(@json(session('success')),'success')})</script>
                    @endif
                    @if(session('error'))
                    <script>document.addEventListener('DOMContentLoaded',function(){window.showToast(@json(session('error')),'error')})</script>
                    @endif
                    @yield('content')
                </div>
            </div>
        </main>
    </div>
    @stack('scripts')
    @include('layouts._partials.app.populate-recently-viewed-dropdown')
    @include('layouts._partials.app.loadnotifications')
    @include('layouts._partials.app.panel')
    @include('layouts._partials.app.global-keyboard-shortcuts')
    {{-- Quick-Add FAB --}}
    @auth
    <style>
        #quick-add-fab .btn-primary { transition: transform var(--crm-transition), box-shadow var(--crm-transition); background: var(--fab-bg) !important; border-color: var(--fab-bg) !important; color: var(--fab-text) !important; box-shadow: 0 6px 22px rgba(var(--accent-rgb), .25) !important; }
        #quick-add-fab .btn-primary:hover { transform: scale(1.04); box-shadow: 0 12px 28px rgba(var(--accent-rgb), 0.32) !important; }
        #quick-add-fab .dropdown-item { cursor: pointer; }
    </style>
    @include('layouts._partials.app.quick-add-fab')
    @endauth
    @include('layouts._partials.app.keyboard-shortcuts-modal')
    <style>
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
    }
    .notif-unread { background: var(--bg-elevated, var(--tblr-bg-surface-secondary, #f0f6ff)); border-left: 3px solid var(--tblr-primary, #32382f); }
    </style>
    @include('layouts._broadcasting')
</body>
</html>
