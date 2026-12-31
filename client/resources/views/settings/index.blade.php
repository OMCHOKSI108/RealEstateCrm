@extends('layouts.app')

@section('title', __('Settings'))
@section('page-title', __('Settings'))

@section('breadcrumbs')
<li class="breadcrumb-item active" aria-current="page">{{ __('Settings') }}</li>
@endsection

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <p class="text-secondary mb-0">{{ __('Manage your company branding, users, roles, and workspace preferences.') }}</p>
    <a href="{{ route('onboarding.index') }}" class="btn btn-sm">{{ __('Workspace setup') }}</a>
</div>
<div class="row">
    @include('settings._partials.index.panel-6')
    <div class="col-md-9 col-lg-10">
        <div class="card">
            <div class="card-body">
                <div class="tab-content">
            <!-- General Tab -->
            @include('settings._partials.index.tab-general')

            <!-- Team Tab -->
            @include('settings._partials.index.tab-team')

            <!-- Distribution Tab -->
            @include('settings._partials.index.tab-distribution')

            <!-- Lead Source Costs Tab -->
            @include('settings._partials.index.tab-lead-costs')
            <!-- Custom Fields Tab -->
            @include('settings._partials.index.tab-custom-fields')

            <!-- API Tab -->
            <div class="tab-pane" id="tab-api">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">{{ __('API Access') }}</h4>
                        <p class="text-secondary mb-0">{{ __($businessMode === 'realestate' ? 'Use the API to receive leads from external sources like Zapier, landing pages, IDX feeds, MLS integrations, and more.' : 'Use the API to receive leads from external sources like Zapier, landing pages, PPC campaigns, skip tracing tools, and more.') }}</p>
                    </div>
                    <a href="{{ route('api-docs.index') }}" class="btn btn-outline-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
                        {{ __('Full API Documentation') }}
                    </a>
                </div>

                @include('settings._partials.index.api-key-input')
            </div>

            <!-- AI Tab -->
            @include('settings._partials.index.tab-ai')

            <!-- Compliance Tab -->
            @include('settings._partials.index.tab-compliance')

            <!-- Plugins Tab -->
            <div class="tab-pane" id="tab-plugins">
                <div class="row row-cards">
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('Plugin Management') }}</h4>
                        <p class="text-secondary">{{ __('Install, activate, and manage plugins to extend your CRM\'s functionality by uploading plugin ZIP files.') }}</p>
                        <a href="{{ route('plugins.index') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h10v6a3 3 0 0 1 -3 3h-4a3 3 0 0 1 -3 -3z"/><line x1="9" y1="3" x2="9" y2="7"/><line x1="15" y1="3" x2="15" y2="7"/><path d="M12 16v2a2 2 0 0 0 2 2h0a2 2 0 0 0 2 -2"/></svg>
                            {{ __('Manage Plugins') }}
                        </a>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('Plugin Development') }}</h4>
                        <p class="text-secondary">{{ __('Build custom plugins to extend your CRM. See the plugin developer documentation for the hook system, custom routes, dashboard widgets, and more.') }}</p>
                        <p class="text-secondary small">{{ __('See docs/plugin-development.md in the project root for details.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Email Tab -->
            <div class="tab-pane" id="tab-email">
                @include('settings.partials.email')

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">{{ __('Email Templates') }}</h4>
                        <p class="text-secondary mb-0">{{ __('Create and manage reusable email templates for sequences and manual outreach.') }}</p>
                    </div>
                    <a href="{{ route('email-templates.index') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M3 7l9 6l9 -6"/></svg>
                        {{ __('Manage Email Templates') }}
                    </a>
                </div>
            </div>

            <!-- Notifications Tab -->
            <div class="tab-pane" id="tab-notifications">
                @include('settings.partials.notifications')
            </div>

            <!-- Webhooks Tab -->
            @include('settings._partials.index.tab-webhooks')

            <!-- Buyer Portal Tab -->
            <div class="tab-pane" id="tab-buyer-portal">
                @include('settings.partials._buyer_portal_tab')
            </div>

            <!-- Languages Tab -->
            @include('settings._partials.index.tab-languages')

            <!-- System Tab -->
            @include('settings._partials.index.tab-system')

            <!-- Integrations Tab -->
            @include('settings._partials.index.tab-integrations')

            <!-- Storage Tab -->
            @include('settings._partials.index.tab-storage')

            <!-- Backups Tab -->
            <div class="tab-pane" id="tab-backups">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">{{ __('Database Backups') }}</h4>
                        <p class="text-secondary mb-0">{{ __('Create, download, and manage database backups. Old backups are automatically cleaned up daily.') }}</p>
                    </div>
                    <button class="btn btn-primary" id="backup-create-btn" onclick="createBackup()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2"/><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M14 4l0 4l-6 0l0 -4"/></svg>
                        {{ __('Create Backup Now') }}
                    </button>
                </div>

                <div id="backup-feedback" class="mb-3" style="display:none;"></div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Available Backups') }}</h3>
                    </div>
                    <div class="card-body p-0" id="backup-list">
                        <div class="p-4 text-center text-secondary">{{ __('Loading...') }}</div>
                    </div>
                </div>
            </div>

            <!-- GDPR Tab -->
            <div class="tab-pane" id="tab-gdpr">
                @include('settings.gdpr')
            </div>
            <div class="tab-pane" id="tab-factory-reset">
                @include('settings.factory-reset')
            </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="system-action-overlay" class="system-action-overlay d-none" aria-hidden="true">
    <div class="system-action-overlay__panel">
        <div class="system-action-spinner" aria-hidden="true"></div>
        <div id="system-action-overlay-title" class="fw-bold mb-2">{{ __('Please Wait') }}</div>
        <div id="system-action-overlay-message" class="text-secondary mb-2">{{ __('A system action is currently running. Please keep this page open until it finishes.') }}</div>
        <div id="system-action-overlay-details" class="small text-secondary mb-2 d-none"></div>
        <div class="small text-secondary">{{ __('The page will return to Settings when the action completes or fails.') }}</div>
    </div>
</div>
@endsection

@push('scripts')
@include('settings._partials.index.script')
@include('settings._partials.index.style')
@endpush


