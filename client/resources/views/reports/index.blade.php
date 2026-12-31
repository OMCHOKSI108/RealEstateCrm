@extends('layouts.app')

@section('title', __('Reports'))
@section('page-title', __('Reports'))

@section('breadcrumbs')
<li class="breadcrumb-item active" aria-current="page">{{ __('Reports') }}</li>
@endsection

@section('content')
<!-- PDF Export Buttons -->
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('reports.pdf.leads') }}?from={{ $from }}&to={{ $to }}" class="btn btn-outline-primary" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9.5 14.5l2.5 2.5l2.5 -2.5"/></svg>
        {{ __('Lead Report PDF') }}
    </a>
    <a href="{{ route('reports.pdf.pipeline') }}?from={{ $from }}&to={{ $to }}" class="btn btn-outline-primary" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9.5 14.5l2.5 2.5l2.5 -2.5"/></svg>
        {{ __('Pipeline Report PDF') }}
    </a>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('reports.pdf.team') }}?from={{ $from }}&to={{ $to }}" class="btn btn-outline-primary" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M12 17v-6"/><path d="M9.5 14.5l2.5 2.5l2.5 -2.5"/></svg>
        {{ __('Team Report PDF') }}
    </a>
    @endif
</div>

<!-- Filters -->
@include('reports._partials.index.from')

<!-- KPI Cards -->
@include('reports._partials.index.panel-7')

<!-- Conversion Funnel -->
@include('reports._partials.index.panel-6')

<!-- Pipeline Bottleneck -->
@if(auth()->user()->isAdmin() && $pipelineBottleneck->count())
@include('reports._partials.index.panel-5')
@endif

<!-- Team Performance Leaderboard -->
@if(auth()->user()->isAdmin() && count($teamPerformance))
@include('reports._partials.index.panel-4')
@endif

<!-- Lead Source ROI -->
@if(auth()->user()->isAdmin() && count($leadSourceROI))
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Lead Source ROI') }}</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>{{ __('Source') }}</th><th>{{ __('Leads') }}</th><th>{{ __('Closed Deals') }}</th><th>{{ __('Monthly Budget') }}</th><th>{{ __('Cost/Lead') }}</th><th>{{ __('Cost/Deal') }}</th></tr>
            </thead>
            <tbody>
                @foreach($leadSourceROI as $row)
                <tr>
                    <td>{{ __(ucwords(str_replace('_', ' ', $row->source))) }}</td>
                    <td>{{ $row->leads }}</td>
                    <td>{{ $row->closed }}</td>
                    <td>{{ Fmt::currency($row->budget) }}</td>
                    <td>{{ $row->cost_per_lead > 0 ? Fmt::currency($row->cost_per_lead) : '-' }}</td>
                    <td>{{ $row->cost_per_deal > 0 ? Fmt::currency($row->cost_per_deal) : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Leads by Source -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Leads by Source') }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.exportLeadsBySource', ['from' => $from, 'to' => $to]) }}" class="btn btn-outline-secondary btn-sm">{{ __('Export CSV') }}</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>{{ __('Source') }}</th><th>{{ __('Count') }}</th><th>{{ __('Percentage') }}</th></tr>
            </thead>
            <tbody>
                @foreach($leadsBySource as $source)
                <tr>
                    <td>{{ __(ucwords(str_replace('_', ' ', $source->lead_source))) }}</td>
                    <td>{{ $source->count }}</td>
                    <td>{{ $totalLeads > 0 ? round(($source->count / $totalLeads) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Top Agents -->
@if(auth()->user()->isAdmin() && count($topAgents))
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Top Performing Agents') }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.exportTopAgents', ['from' => $from, 'to' => $to]) }}" class="btn btn-outline-secondary btn-sm">{{ __('Export CSV') }}</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>{{ __('Agent') }}</th><th>{{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Closed') }}</th><th>{{ __('Total') }} {{ $modeTerms['money_label'] ?? __('Fees') }}</th></tr>
            </thead>
            <tbody>
                @foreach($topAgents as $row)
                <tr>
                    <td>{{ $row->agent->name ?? '-' }}</td>
                    <td>{{ $row->deals_closed }}</td>
                    <td>{{ Fmt::currency($row->total_fees) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- List Stacking Effectiveness (wholesale only) -->
@if(auth()->user()->isAdmin() && ($businessMode ?? 'wholesale') === 'wholesale')
@include('reports._partials.index.panel-3')
@endif

<!-- Buyer Match Rate -->
@if(auth()->user()->isAdmin() && !empty($buyerMatchRate) && $buyerMatchRate['totalMatches'] > 0)
@include('reports._partials.index.panel-2')
@endif

<!-- Conversion Trend -->
@if(count($conversionTrend))
@include('reports._partials.index.panel')
@endif

<!-- Lead-to-Close Velocity -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Lead-to-Close Velocity') }}</h3>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="subheader">{{ __('Average Days') }}</div>
                <div class="h1 mb-0">{{ $leadVelocity->avg }}</div>
                <div class="text-secondary small">{{ __('lead to close') }}</div>
            </div>
            <div class="col-md-4">
                <div class="subheader">{{ __('Fastest') }}</div>
                <div class="h2 text-green mb-0">{{ $leadVelocity->min }}</div>
                <div class="text-secondary small">{{ __('days') }}</div>
            </div>
            <div class="col-md-4">
                <div class="subheader">{{ __('Slowest') }}</div>
                <div class="h2 text-red mb-0">{{ $leadVelocity->max }}</div>
                <div class="text-secondary small">{{ __('days') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Agent Comparison Chart (admin only) -->
@if(auth()->user()->isAdmin() && count($agentComparison))
<div class="card mb-3" aria-label="{{ __('Agent comparison chart showing deals closed by each agent') }}">
    <div class="card-header">
        <h3 class="card-title">{{ __('Agent Comparison') }}</h3>
    </div>
    <div class="card-body">
        @foreach($agentComparison as $ac)
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <strong>{{ $ac->name }}</strong>
                <span>{{ $ac->closed }} {{ __('deals') }} &middot; {{ Fmt::currency($ac->fees) }}</span>
            </div>
            <div class="progress progress-sm" role="progressbar" aria-label="{{ $ac->name . ': ' . $ac->closed . ' ' . __('deals') }}">
                @php $maxClosed = collect($agentComparison)->max('closed'); @endphp
                <div class="progress-bar bg-primary" style="width: {{ $maxClosed > 0 ? round(($ac->closed / $maxClosed) * 100) : 0 }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="visually-hidden" aria-label="{{ __('Chart data summary') }}">
        <p>{{ __('See the data tables below for detailed numbers.') }}</p>
    </div>
</div>
@endif
@endsection
