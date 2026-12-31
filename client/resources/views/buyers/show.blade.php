@extends('layouts.app')

@section('title', $buyer->full_name)
@section('page-title', $buyer->full_name)

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('buyers.index') }}">{{ $modeTerms['buyer_label'] ?? __('Buyers') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $buyer->full_name }}</li>
@endsection

@section('content')
<div class="row row-deck row-cards">
    {{-- AI Briefing (auto-loads) --}}
    @if(auth()->user()->tenant->ai_enabled && auth()->user()->tenant->ai_briefings_enabled)
    @include('buyers._partials.show.buyer-briefing-card')
    @endif

    {{-- Buyer Information --}}
    @include('buyers._partials.show.toggle-notes')


    {{-- Buyer Verification & Score --}}
    @include('buyers._verification_card', ['buyer' => $buyer])

    {{-- Investment Criteria --}}
    @include('buyers._partials.show.panel-2')

    {{-- Deal Matches --}}
    @include('buyers._partials.show.panel')
</div>

@if(auth()->user()->tenant->ai_enabled)
@push('scripts')
@include('buyers._partials.show.renderbriefinglinks')
@endpush
@endif
@endsection
