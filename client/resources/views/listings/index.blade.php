@extends('layouts.app')

@section('title', __('Listings'))
@section('page-title', __('Listings'))

@section('content')
{{-- KPI Cards --}}
@include('listings._partials.index.panel')

{{-- Listings Table --}}
@include('listings._partials.index.stage')
@endsection
