@extends('layouts.app')

@section('title', __('Edit Lead'))
@section('page-title', __('Edit Lead') . ': ' . $lead->full_name)

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('leads.index') }}">{{ __('Leads') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('leads.show', $lead) }}">{{ $lead->full_name }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Edit') }}</li>
@endsection

@section('content')
<form action="{{ route('leads.update', $lead) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Contact Information -->
    @include('leads._partials.edit.first-name')

    <!-- Lead Classification -->
    @include('leads._partials.edit.lead-source')

    <!-- Custom Fields -->
    @php
        $customFieldDefs = \App\Models\CustomFieldDefinition::forEntity('lead');
        $cfValues = $lead->custom_fields ?? [];
    @endphp
    @if($customFieldDefs->count())
    @include('leads._partials.edit.custom-fields-cfd-slug')
    @endif

    <!-- Notes -->
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('Notes') }}</h3>
        </div>
        <div class="card-body">
            <textarea name="notes" class="form-control" rows="4" placeholder="{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Notes about the client, property interests, timeline, etc.') : __('Notes about the lead, seller situation, etc.') }}">{{ old('notes', $lead->notes) }}</textarea>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary">{{ __('Update Lead') }}</button>
    </div>
</form>
@endsection
