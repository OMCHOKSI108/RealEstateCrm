@extends('layouts.app')

@section('title', __('Edit Workflow') . ' - ' . $workflow->name)
@section('page-title', $workflow->name)

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('workflows.index') }}">{{ __('Workflows') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Edit') }}</li>
@endsection

@push('styles')
@include('workflows._partials.edit.panel')
@endpush

@section('content')
{{-- Workflow Details Card --}}
@include('workflows._partials.edit.trigger-type')

{{-- Steps Builder Card --}}
@include('workflows._partials.edit.step-count')

{{-- Merge Fields Reference --}}
@include('workflows._partials.edit.merge-fields-ref')

{{-- Add Step Modal --}}
<div class="modal modal-blur fade" id="add-step-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="step-modal-title">{{ __('Add Step') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-step-id" value="">

                @include('workflows._partials.edit.type-action')

                {{-- Action Config --}}
                @include('workflows._partials.edit.action-config')

                {{-- Condition Config --}}
                @include('workflows._partials.edit.condition-config')

                {{-- Delay Config --}}
                @include('workflows._partials.edit.delay-config')
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-primary" id="save-step-btn">{{ __('Add Step') }}</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@include('workflows._partials.edit.script')
@endpush
@endsection
