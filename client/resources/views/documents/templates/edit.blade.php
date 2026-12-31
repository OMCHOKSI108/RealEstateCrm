@extends('layouts.app')

@section('title', __('Edit Document Template'))
@section('page-title', __('Edit Document Template'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('pipeline') }}">{{ __('Pipeline') }}</a></li>
<li class="breadcrumb-item"><a href="{{ route('document-templates.index') }}">{{ __('Document Templates') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ $template->name }}</li>
@endsection

@section('content')
@include('documents.templates._partials.edit.template-form')

{{-- Preview Modal --}}
@include('documents.templates._partials.edit.preview-modal')
@endsection

@push('scripts')
@include('documents.templates._partials.edit.insertatcursor')
@endpush
