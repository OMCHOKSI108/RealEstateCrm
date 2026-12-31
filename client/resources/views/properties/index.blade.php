@extends('layouts.app')

@section('title', __('Properties'))
@section('page-title', __('Properties'))

@section('content')
<div class="editorial-intro">
    <div>
        <span class="editorial-kicker">{{ __('The property collection') }} · {{ number_format($properties->total()) }}</span>
        <h2>{{ __('Places with') }} <em>{{ __('possibility.') }}</em></h2>
    </div>
    <p>{{ __('Explore your portfolio. Every address, every detail, all in one considered view.') }}</p>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('All Properties') }}</h3>
    </div>
    @include('properties._partials.index.property-search')
    @include('properties._partials.index.panel-2')
    <details class="editorial-details">
    <summary>{{ __('Detailed financial view') }}</summary>
    @include('properties._partials.index.panel')
    </details>
    <div class="card-footer d-flex align-items-center">
        <p class="m-0 text-secondary">{{ __('Showing') }} <span>{{ $properties->firstItem() ?? 0 }}</span> {{ __('to') }} <span>{{ $properties->lastItem() ?? 0 }}</span> {{ __('of') }} <span>{{ $properties->total() }}</span> {{ __('entries') }}</p>
        <div class="ms-auto">
            {{ $properties->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
