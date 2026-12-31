@extends('layouts.app')

@section('title', __('Dashboard'))
@section('page-title')
    {{ __('Good') }} {{ now()->hour < 12 ? __('morning') : (now()->hour < 17 ? __('afternoon') : __('evening')) }}, {{ explode(' ', auth()->user()->name)[0] }}
@endsection

@section('content')
<div class="editorial-dashboard-note">
    <p>{{ __('A considered view of your business. Follow your relationships, properties, and the opportunities taking shape.') }}</p>
    <span class="editorial-kicker">{{ now()->timezone(auth()->user()->tenant->timezone ?? 'UTC')->format('d F Y') }}</span>
</div>
@if($totalLeads === 0 && $activeDeals === 0)
<div class="card mb-4">
    <div class="card-body">
        <h2 class="card-title mb-2">{{ __('Your workspace starts here') }}</h2>
        <p class="text-secondary">{{ __('Your leads and deals will appear here as you add them.') }}</p>
        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()->canManageLeads())
                <a href="{{ route('leads.create') }}" class="btn btn-primary">{{ __('Add your first lead') }}</a>
            @endif
            @if(auth()->user()->isAdmin())
                <a href="{{ route('settings.index', ['tab' => 'team']) }}" class="btn">{{ __('Manage users') }}</a>
                <a href="{{ route('settings.index', ['tab' => 'general']) }}" class="btn">{{ __('Company settings') }}</a>
            @endif
        </div>
    </div>
</div>
@endif
@include('dashboard._partials.index.panel')

<!-- Primary KPI Cards -->
<div data-widget-section="kpi-cards">
<x-dashboard.kpi-cards
    :totalLeads="$totalLeads"
    :leadsThisMonth="$leadsThisMonth"
    :activeDeals="$activeDeals"
    :totalPipelineValue="$totalPipelineValue"
    :closedThisMonth="$closedThisMonth"
    :feesThisMonth="$feesThisMonth"
    :hotLeads="$hotLeads"
    :overdueTasks="$overdueTasks"
/>
</div>

<!-- Charts Row -->
@include('dashboard._partials.index.chart-monthly')

<!-- Pipeline Value + Recent Leads + Upcoming Tasks -->
<div class="row row-deck row-cards" data-widget-section="pipeline-recent-tasks">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header border-0">
                <h3 class="card-title">{{ $modeTerms['pipeline_label'] ?? __('Pipeline') }} {{ __('by Stage') }}</h3>
            </div>
            <div class="card-body pt-0" id="pipeline-value">
                <p class="text-secondary">{{ __('Loading...') }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <x-dashboard.recent-leads :recentLeads="$recentLeads" />
    </div>
    <div class="col-lg-4">
        <x-dashboard.upcoming-tasks :upcomingTasks="$upcomingTasks" />
    </div>
</div>

<!-- Goal Progress Widget -->
<div data-widget-section="goals">
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-6">
        <x-dashboard.goals />
    </div>
</div>
</div>

<!-- Lead Source ROI + Pipeline Bottleneck + Team Leaderboard (Admin only) -->
@if(auth()->user()->isAdmin())
<div data-widget-section="roi-bottleneck">
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-6">
        <x-dashboard.lead-source-roi />
    </div>
    <div class="col-lg-6">
        <x-dashboard.pipeline-bottleneck :pipelineBottleneck="$pipelineBottleneck" />
    </div>
</div>
</div>
<div data-widget-section="team-leaderboard">
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-12">
        <x-dashboard.team-leaderboard :teamPerformance="$teamPerformance" />
    </div>
</div>
</div>
@endif

@if(auth()->user()->isAdmin() && auth()->user()->tenant->ai_enabled)
@include('dashboard._partials.index.ai-digest-btn')
@endif

@if(auth()->user()->tenant->ai_enabled && !auth()->user()->isFieldScout())
@include('dashboard._partials.index.ai-pipeline-health-btn')
@endif

{{-- Plugin dashboard widgets --}}
@php $pluginWidgets = app(\App\Services\HookManager::class)->getDashboardWidgets(); @endphp
@foreach($pluginWidgets as $widget)
    @include($widget['view'])
@endforeach

@push('scripts')
@include('dashboard._partials.index.dashboard-widget-toggle')
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
@include('dashboard._partials.index.script')
@endpush
@endsection
