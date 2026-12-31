@extends('layouts.app')

@section('title', $property->address)
@section('page-title', $property->full_address)
@section('page-title-class', 'crm-property-title')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('properties.index') }}">{{ __('Properties') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $property->address }}</li>
@endsection

@section('content')
@php $propertyPhotos = $property->lead?->photos ?? collect(); @endphp
@if($propertyPhotos->isNotEmpty())
    @include('properties._partials.show.panel')
@endif
@include('properties._partials.show.ai-offer-strategy-btn')

{{-- ARV / CMA Worksheet --}}
@if($businessMode === 'wholesale')
@include('properties._arv_worksheet', ['property' => $property])
@else
@include('properties._cma_worksheet', ['property' => $property])
@endif

@if(auth()->user()->tenant->ai_enabled)
@include('properties._partials.show.prop-ai-modal')
@endif

@push('scripts')
@if(auth()->user()->tenant->ai_enabled)
@include('properties._partials.show.propairequest')
@endif
@endpush
@endsection
