@extends('layouts.app')

@section('title', __('Open House Details'))
@section('page-title', __('Open House Details'))

@section('content')
<div class="row">
    @include('open-houses._partials.show.attendee-form')

    @include('open-houses._partials.show.panel')
</div>

@push('scripts')
@include('open-houses._partials.show.escapehtml')
@endpush
@endsection
