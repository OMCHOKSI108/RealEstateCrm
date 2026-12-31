@extends('layouts.app')

@section('title', ($businessMode ?? 'wholesale') === 'realestate' ? __('Transactions') : __('Pipeline'))
@section('page-title', ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Pipeline') : __('Deal Pipeline'))

@push('styles')
@include('deals._partials.pipeline.style')
@endpush

@section('content')
{{-- Filters --}}
<div class="pipeline-filters">
    <div class="input-icon" style="max-width: 220px;">
        <span class="input-icon-addon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7"/><line x1="21" y1="21" x2="15" y2="15"/></svg>
        </span>
        <label for="pipeline-search" class="visually-hidden">{{ __('Search deals') }}</label>
        <input type="text" id="pipeline-search" class="form-control" placeholder="{{ __('Search deals...') }}" value="{{ request('search') }}">
    </div>
    @if(auth()->user()->isAdmin() && $agents->count() > 1)
    <label for="pipeline-agent-filter" class="visually-hidden">{{ __('Filter by agent') }}</label>
    <select id="pipeline-agent-filter" class="form-select">
        <option value="">{{ __('All Agents') }}</option>
        @foreach($agents as $agent)
            <option value="{{ $agent->id }}" {{ request('agent') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
        @endforeach
    </select>
    @endif
    <a href="{{ route('deals.export', request()->query()) }}" class="btn btn-outline-secondary btn-sm ms-auto">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/><polyline points="7 11 12 16 17 11"/><line x1="12" y1="4" x2="12" y2="16"/></svg>
        {{ __('Export CSV') }}
    </a>
    <div class="text-secondary" style="font-size: 0.8rem;">
        @php $totalDeals = collect($deals)->flatten()->count(); @endphp
        {{ $totalDeals }} {{ Str::plural('deal', $totalDeals) }} {{ __('in pipeline') }}
    </div>
</div>

<x-saved-views-bar entity-type="deals" />

{{-- Accordion Pipeline --}}
<div id="pipeline">
    @foreach($stages as $stageKey => $stageLabel)
    @php
        $stageDeals = $deals[$stageKey] ?? collect();
        $stageTotal = $stageDeals->sum('contract_price');
        $stageFees = $stageDeals->sum($businessMode === 'realestate' ? 'total_commission' : 'assignment_fee');
    @endphp
    <div class="stage-row" data-stage="{{ $stageKey }}">
        <div class="stage-header">
            <svg class="stage-chevron" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="9 6 15 12 9 18"/></svg>
            <span class="stage-name crm-pipeline-label" data-pipeline-status="{{ $stageKey }}">{{ $stageLabel }}</span>
            <div class="stage-stats">
                @if($stageTotal > 0)
                    <span>{{ Fmt::currency($stageTotal, 0) }}</span>
                @endif
                @if($stageFees > 0)
                    <span class="text-success">{{ Fmt::currency($stageFees, 0) }} {{ $modeTerms['fee_label'] }}</span>
                @endif
                <span class="badge bg-secondary-lt">{{ $stageDeals->count() }}</span>
                @php
                    $staleDealCount = $stageDeals->filter(function($d) {
                        return $d->stage_changed_at && (int) now()->diffInDays($d->stage_changed_at, true) > 5;
                    })->count();
                @endphp
                @if($staleDealCount > 0)
                <span class="badge bg-{{ $staleDealCount > 3 ? 'red' : 'yellow' }}-lt" title="{{ __(':count deal(s) need attention', ['count' => $staleDealCount]) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 001.84-2.75l-7.1-12.25a2 2 0 00-3.5 0l-7.1 12.25a2 2 0 001.75 2.75"/></svg>
                    {{ $staleDealCount }}
                </span>
                @endif
            </div>
        </div>
        <div class="stage-cards">
            <div class="stage-cards-grid" data-stage="{{ $stageKey }}">
                @forelse($stageDeals as $deal)
                @php $daysInStage = $deal->stage_changed_at ? (int) now()->diffInDays($deal->stage_changed_at, true) : 0; @endphp
                <div class="deal-card {{ $daysInStage > 10 ? 'deal-age-critical' : ($daysInStage > 5 ? 'deal-age-warning' : '') }}" data-deal-id="{{ $deal->id }}">
                    <button class="btn btn-ghost-secondary btn-icon btn-sm quick-edit-btn" data-deal-id="{{ $deal->id }}" title="{{ __('Quick Edit') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0-2.97-2.97l-8.415 8.385v3h3l8.385-8.415z"/><path d="M16 5l3 3"/></svg>
                    </button>
                    <div class="deal-card-drag" draggable="true" title="{{ __('Drag to move stage') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="5" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="19" r="1"/></svg>
                    </div>
                    <div class="deal-card-body" data-deal-id="{{ $deal->id }}">
                        <div class="deal-card-title">{{ $deal->lead->full_name ?? $deal->title }}</div>
                        <div class="deal-card-meta">
                            @if($deal->lead && $deal->lead->property)
                                {{ $deal->lead->property->address ?? '' }}<br>
                            @endif
                            @if($deal->contract_price)
                                {{ __('Contract:') }} <span data-field="contract_price" data-raw-value="{{ $deal->contract_price }}">{{ Fmt::currency($deal->contract_price, 0) }}</span>
                            @endif
                            @if($businessMode === 'wholesale' && $deal->assignment_fee)
                                &middot; {{ __('Fee:') }} <span data-field="assignment_fee" data-raw-value="{{ $deal->assignment_fee }}">{{ Fmt::currency($deal->assignment_fee, 0) }}</span>
                            @elseif($businessMode === 'realestate' && $deal->total_commission)
                                &middot; {{ __('Comm:') }} <span data-field="total_commission" data-raw-value="{{ $deal->total_commission }}">{{ Fmt::currency($deal->total_commission, 0) }}</span>
                            @endif
                            @if($deal->contract_price || ($businessMode === 'wholesale' ? $deal->assignment_fee : $deal->total_commission))<br>@endif
                            @if($deal->stage === 'under_contract' && $deal->due_diligence_end_date)
                                <span class="badge {{ $deal->is_due_diligence_urgent ? 'bg-red-lt' : 'bg-cyan-lt' }} mt-1" style="color:#fff;">
                                    {{ __('DD:') }} {{ $deal->due_diligence_days_remaining }}{{ __('d left') }}
                                </span><br>
                            @endif
                            <span>{{ $deal->agent->name ?? '' }}</span>
                            &middot; <span class="deal-age-badge {{ $daysInStage > 10 ? 'critical' : ($daysInStage > 5 ? 'warning' : '') }}">{{ $daysInStage }}{{ __('d in stage') }}</span>
                        </div>
                    </div>
                    <div class="dropdown move-dropdown">
                        <button class="btn btn-sm btn-ghost-secondary btn-icon" data-bs-toggle="dropdown" aria-label="{{ __('Move to') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12h14"/><path d="M15 16l4 -4"/><path d="M15 8l4 4"/></svg>
                            <span class="visually-hidden">{{ __('Move to') }}</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            @foreach($stages as $moveStageKey => $moveStageLabel)
                                @if($moveStageKey !== $stageKey)
                                    <a href="#" class="dropdown-item move-deal-btn" data-deal-id="{{ $deal->id }}" data-stage="{{ $moveStageKey }}">{{ $moveStageLabel }}</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @empty
                <div class="stage-empty">{{ __('No deals in this stage') }}</div>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Slide-over Panel -->
<div class="slide-over-backdrop" id="dealBackdrop"></div>
<div class="slide-over" id="dealPanel">
    <div class="d-flex justify-content-between mb-3">
        <h3 id="panel-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Details') : __('Deal Details') }}</h3>
        <button class="btn btn-ghost-secondary btn-sm" id="panel-close" aria-label="{{ __('Close panel') }}">&times;</button>
    </div>
    <div id="panel-content">
        <p class="text-secondary">{{ __('Loading...') }}</p>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

@push('scripts')
@include('deals._partials.pipeline.script')
@endpush

@if(auth()->user()->tenant->ai_enabled)
<!-- Pipeline AI Modal -->
<div class="modal modal-blur fade" id="pipeline-ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="p-ai-modal-title">{{ __('AI Assistant') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="p-ai-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is thinking...') }}</p>
                </div>
                <div id="p-ai-result" style="display: none;">
                    <div style="line-height: 1.6;" id="p-ai-text"></div>
                </div>
                <div id="p-ai-error" class="alert alert-danger" style="display: none;"></div>
                <div id="p-ai-actions" class="mt-3" style="display:none;">
                    <h4 class="mb-2">{{ __('Recommended Actions') }}</h4>
                    <div id="p-ai-actions-list"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-primary" id="p-ai-copy-btn" style="display: none;" onclick="navigator.clipboard.writeText(window._pipelineAiText||'').then(()=>{this.textContent='{{ __('Copied!') }}';setTimeout(()=>{this.textContent='{{ __('Copy to Clipboard') }}'},2000)})">{{ __('Copy to Clipboard') }}</button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection
