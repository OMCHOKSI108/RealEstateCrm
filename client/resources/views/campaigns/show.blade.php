@extends('layouts.app')

@section('title', $campaign->name)
@section('page-title', $campaign->name)

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}">{{ __('Campaigns') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $campaign->name }}</li>
@endsection

@php
    $statusColors = [
        'draft' => 'bg-secondary',
        'active' => 'bg-green',
        'paused' => 'bg-yellow',
        'completed' => 'bg-blue',
    ];

    $typeColors = [
        'direct_mail' => 'bg-purple-lt',
        'ppc' => 'bg-orange-lt',
        'cold_call' => 'bg-cyan-lt',
        'bandit_sign' => 'bg-lime-lt',
        'seo' => 'bg-blue-lt',
        'social' => 'bg-pink-lt',
        'email' => 'bg-azure-lt',
        'ringless_voicemail' => 'bg-teal-lt',
        'other' => 'bg-secondary-lt',
    ];
@endphp

@section('content')
{{-- Campaign Header --}}
@include('campaigns._partials.show.campaign-ai-insights-btn')

{{-- KPI Cards Row --}}
@include('campaigns._partials.show.panel-2')

<div class="row mb-3">
    {{-- Charts Column --}}
    @include('campaigns._partials.show.chart-status')

    {{-- Sidebar --}}
    @include('campaigns._partials.show.panel')
</div>

@if(auth()->user()->tenant->ai_enabled)
{{-- AI Campaign Insights Modal --}}
@include('campaigns._partials.show.campaign-ai-modal')
@endif

@push('scripts')
@include('campaigns._partials.show.lead-status-breakdown-donut')

@if(auth()->user()->tenant->ai_enabled)
@include('campaigns._partials.show.showcampaignailoading')
@endif
@endpush
@endsection
