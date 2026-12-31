@extends('layouts.app')

@section('title', __('Generate Document'))
@section('page-title', __('Generate Document'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('pipeline') }}">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transactions') : __('Pipeline') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('deals.show', $deal) }}">{{ $deal->title ?? $deal->lead->full_name ?? ($modeTerms['deal_label'] ?? __('Deal')) }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Generate Document') }}</li>
@endsection

@section('content')
<div class="row">
    @include('documents._partials.generate.generate-form')

    @include('documents._partials.generate.panel')
</div>
@endsection

@push('scripts')
@include('documents._partials.generate.loadpreview')
@endpush
