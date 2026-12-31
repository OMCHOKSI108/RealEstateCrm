@extends('layouts.app')

@section('title', __('Goals'))
@section('page-title', __('KPI Goal Tracking'))

@section('breadcrumbs')
<li class="breadcrumb-item active" aria-current="page">{{ __('Goals') }}</li>
@endsection

@section('content')
<div class="container-xl">
    @if(auth()->user()->isAdmin())
    <div class="d-flex justify-content-end gap-2 mb-3">
        @if(auth()->user()->tenant->ai_enabled)
        <button type="button" class="btn btn-outline-purple" id="btn-ai-recommend-goals">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
            {{ __('AI Recommend Goals') }}
        </button>
        @endif
        <a href="{{ route('goals.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            {{ __('Create Goal') }}
        </a>
    </div>
    @endif

    {{-- Team Goals --}}
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="3"/></svg>
                {{ __('Team Goals') }}
            </h3>
        </div>
        <div class="card-body">
            @if($teamGoals->isEmpty())
                <p class="text-secondary text-center py-3">{{ __('No team goals set.') }} @if(auth()->user()->isAdmin()) <a href="{{ route('goals.create') }}">{{ __('Create one') }}</a>@endif</p>
            @else
                <div class="row row-cards">
                    @foreach($teamGoals as $goal)
                        @include('goals._goal_card', ['goal' => $goal])
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- My Goals --}}
    @if($myGoals->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 7v5l3 3"/></svg>
                {{ __('My Goals') }}
            </h3>
        </div>
        <div class="card-body">
            <div class="row row-cards">
                @foreach($myGoals as $goal)
                    @include('goals._goal_card', ['goal' => $goal])
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Admin: All User Goals --}}
    @if(auth()->user()->isAdmin() && $allUserGoals->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                {{ __('Individual Goals') }}
            </h3>
        </div>
        <div class="card-body">
            @foreach($allUserGoals as $userId => $goals)
                @php $goalUser = $goals->first()->user; @endphp
                <h4 class="mb-3">{{ $goalUser->name ?? __('Unknown User') }}</h4>
                <div class="row row-cards mb-4">
                    @foreach($goals as $goal)
                        @include('goals._goal_card', ['goal' => $goal])
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- AI Forecast Modal --}}
@if($aiEnabled)
<div class="modal modal-blur fade" id="forecast-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Forecast') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="forecast-loading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-purple"></div>
                    <span class="text-secondary ms-2">{{ __('Generating forecast...') }}</span>
                </div>
                <div id="forecast-result" style="display:none;">
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="text-secondary small">{{ __('Projected Value') }}</div>
                            <div class="fw-bold fs-3" id="forecast-projected"></div>
                        </div>
                        <div class="col-6">
                            <div class="text-secondary small">{{ __('Est. Completion') }}</div>
                            <div class="fw-bold" id="forecast-completion"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="text-secondary small">{{ __('Daily Rate') }}</div>
                        <div id="forecast-daily-rate"></div>
                    </div>
                    <div id="forecast-ai-insight" style="display:none;">
                        <hr>
                        <div class="text-secondary small mb-1">{{ __('AI Insight') }}</div>
                        <div id="forecast-ai-text" style="line-height:1.6;"></div>
                    </div>
                </div>
                <div id="forecast-error" class="alert alert-danger" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- AI Recommend Goals Modal --}}
@if(auth()->user()->tenant->ai_enabled && auth()->user()->isAdmin())
<div class="modal modal-blur fade" id="goals-ai-modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Recommend Goals') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="goals-ai-loading" class="text-center py-4">
                    <div class="spinner-border text-purple" role="status"></div>
                    <p class="text-secondary mt-2">{{ __('AI is analyzing your metrics...') }}</p>
                </div>
                <div id="goals-ai-result" style="display: none;">
                    <div id="goals-ai-analysis" class="mb-3" style="line-height: 1.6;"></div>
                    <div id="goals-ai-cards"></div>
                </div>
                <div id="goals-ai-error" class="alert alert-danger" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Close') }}</button>
                <button type="button" class="btn btn-primary" id="goals-ai-accept-btn" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                    {{ __('Add Selected Goals') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
@include('goals._partials.index.script')
@endpush
@endsection
