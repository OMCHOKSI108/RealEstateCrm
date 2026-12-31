@extends('layouts.app')

@section('title', (($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction:') : __('Deal:')) . ' ' . ($deal->lead->full_name ?? $deal->title))
@section('page-title', ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Details') : __('Deal Details'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('pipeline') }}">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transactions') : __('Pipeline') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $deal->lead->full_name ?? $deal->title }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- AI Briefing (auto-loads) -->
        @if(auth()->user()->tenant->ai_enabled && auth()->user()->tenant->ai_briefings_enabled)
        @include('deals._partials.show.deal-briefing-card')
        @endif

        <!-- Deal Info Card -->
        @include('deals._partials.show.ai-analyze-btn')

        <!-- Buyer Matches -->
        @if($deal->buyerMatches->count())
        @include('deals._partials.show.panel-2')
        @endif

        <!-- Documents -->
        @include('deals._partials.show.document')

        <!-- Activity Log -->
        @include('deals._partials.show.activity-section')
        @if(($businessMode ?? 'wholesale') === 'realestate')
            @include('deals._transaction_checklist', ['deal' => $deal])
            @include('deals._offers', ['deal' => $deal])
        @endif
    </div>

    <div class="col-md-4">
        <!-- Lead & Property Context -->
        @if($deal->lead)
        @include('deals._partials.show.panel')
        @endif

        <!-- Stage Management -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Change Stage') }}</h3>
            </div>
            <div class="card-body">
                <form id="stage-form">
                    <select name="stage" class="form-select mb-2" id="stage-select">
                        @foreach(\App\Models\Deal::stageLabels() as $key => $label)
                            <option value="{{ $key }}" {{ $deal->stage === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">{{ __('Update Stage') }}</button>
                </form>
            </div>
        </div>

        <!-- Edit Deal -->
        @include('deals._partials.show.deal-edit-form')

        @if($businessMode === 'realestate')
        @include('deals._commission_calculator', ['deal' => $deal])
        @endif
    </div>
</div>

@if(auth()->user()->tenant->ai_enabled)
<!-- AI Result Modal -->
@include('deals._partials.show.deal-ai-modal')
@endif

@push('scripts')
@include('deals._partials.show.script-2')
@endpush
@if(($businessMode ?? 'wholesale') === 'realestate' && auth()->user()->tenant->ai_enabled)
@include('deals._marketing_kit_modal')
@push('scripts')
@include('deals._partials.show.script')
@endpush
@endif
@endsection
