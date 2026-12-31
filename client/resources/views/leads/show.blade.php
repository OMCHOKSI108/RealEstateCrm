@extends('layouts.app')

@section('title', $lead->full_name)
@section('page-title', $lead->full_name)

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">{{ __('Leads') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $lead->full_name }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- AI Briefing (auto-loads) -->
        @if(auth()->user()->tenant->ai_enabled && auth()->user()->tenant->ai_briefings_enabled)
        @include('leads._partials.show.ai-briefing-card')
        @endif

        <!-- Lead Info Card -->
        @include('leads._partials.show.panel-3')

        <!-- Property Section -->
        <div id="property-details"></div>
        @include('leads._property_form')

        <!-- Photos Section -->
        @include('leads._photos')

        <!-- Log Activity Form -->
        @include('leads._partials.show.section-log-activity')

        <!-- Activity Timeline -->
        @include('leads._partials.show.activity-section')
    </div>

    <div class="col-md-4">
        <!-- Claim Notification Banner -->
        <div id="claim-alert" class="alert alert-success alert-dismissible d-none mb-3" role="alert">
            <div class="d-flex">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                </div>
                <div id="claim-alert-message"></div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>

        <!-- Associated Deals -->
        @if($lead->deals->count())
        @include('leads._partials.show.panel-2')
        @endif

        <!-- Quick Actions -->
        @include('leads._partials.show.claim-lead-btn')

        <!-- Add Task Form -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Add Task') }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('leads.tasks.store', $lead) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="{{ __('Task title') }}" required>
                    </div>
                    <div class="mb-2">
                        <input type="date" name="due_date" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">{{ __('Add Task') }}</button>
                </form>
            </div>
        </div>

        <!-- Tasks List -->
        @include('leads._partials.show.ai-suggest-tasks-btn')
        <!-- Sequence Enrollments -->
        @if($lead->sequenceEnrollments->count())
        @include('leads._partials.show.progress-bar')
        @endif

        <!-- Assignment History -->
        @if(isset($assignmentHistory) && $assignmentHistory->isNotEmpty())
        @include('leads._partials.show.panel')
        @endif
    </div>
</div>
<!-- AI Result Modal -->
@if(auth()->user()->tenant->ai_enabled)
@include('leads._partials.show.ai-modal')
@endif

@push('scripts')
@include('leads._partials.show.script')
@endpush

@if($lead->email && !$lead->do_not_contact)
<!-- Send Email Modal -->
@include('leads._partials.show.sendemailmodal')
@endif
@endsection
