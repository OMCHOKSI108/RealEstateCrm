@extends('layouts.app')

@section('title', __('Create Document Template'))
@section('page-title', __('Create Document Template'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('pipeline') }}">{{ __('Pipeline') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('document-templates.index') }}">{{ __('Document Templates') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Create') }}</li>
@endsection

@section('content')
@include('documents.templates._partials.create.template-form')

{{-- Preview Modal --}}
@include('documents.templates._partials.create.preview-modal')
@endsection

@push('scripts')
@include('documents.templates._partials.create.script')
@endpush
